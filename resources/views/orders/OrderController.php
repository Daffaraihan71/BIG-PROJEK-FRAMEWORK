<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    private function normalizeSizeStocks(Product $product): array
    {
        $raw = $product->size_stocks ?? ['All Size' => $product->stock];
        if (isset($raw['All Size']) && count($raw) === 1) {
            $qty = (int) $raw['All Size'];
            return [
                'S'  => $qty,
                'M'  => $qty,
                'L'  => $qty,
                'XL' => $qty,
            ];
        }

        return $raw;
    }

    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $orders = Order::with(['user', 'product'])->latest()->get();
        } else {
            $orders = Order::with('product')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        return view('orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $product = Product::with('category')->findOrFail($request->query('product_id'));
        $sizeStocks = $this->normalizeSizeStocks($product);
        $selectedSize = $request->query('size', array_key_first($sizeStocks));
        $initialQty = max(1, (int) $request->query('quantity', 1));

        return view('orders.create', compact('product', 'selectedSize', 'initialQty'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'       => 'required|exists:products,id',
            'size'             => 'required|string|max:50',
            'quantity'         => 'required|integer|min:1',
            'shipping_address' => 'required|string|max:500',
            'payment_method'   => 'required|in:Transfer Bank BCA,Transfer Bank Mandiri,QRIS,COD (Bayar di Tempat)',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $sizeStocks = $this->normalizeSizeStocks($product);
        $availableStock = $sizeStocks[$validated['size']] ?? 0;

        if ($availableStock < $validated['quantity']) {
            return back()->with('error', 'Stok ukuran ' . $validated['size'] . ' tidak mencukupi (tersisa ' . $availableStock . ' pcs).');
        }

        $isCod = $validated['payment_method'] === 'COD (Bayar di Tempat)';

        $order = Order::create([
            'user_id'          => auth()->id(),
            'product_id'       => $product->id,
            'size'             => $validated['size'],
            'quantity'         => $validated['quantity'],
            'total_price'      => $product->price * $validated['quantity'],
            'shipping_address' => $validated['shipping_address'],
            'payment_method'   => $validated['payment_method'],
            'status'           => $isCod ? 'shipped' : 'pending',
        ]);

        $sizeStocks[$validated['size']] = max(0, $availableStock - $validated['quantity']);
        $product->update([
            'size_stocks' => $sizeStocks,
            'stock'       => array_sum($sizeStocks),
        ]);

        $message = $isCod
            ? 'Pesanan COD berhasil dibuat dan langsung diproses kirim!'
            : 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran.';

        return redirect()->route('orders.show', $order->id)->with('success', $message);
    }

    public function confirmPayment(Request $request, Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Status pesanan ini sudah diperbarui.');
        }

        $request->validate([
            'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $proofPath = $order->payment_proof;
        if ($request->hasFile('payment_proof')) {
            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }
            $proofPath = $request->file('payment_proof')->store('payments', 'public');
        }

        // Otomatis langsung masuk status 'shipped' (Dikirim) setelah pembayaran dikonfirmasi
        $order->update([
            'payment_proof' => $proofPath,
            'status'        => 'shipped',
        ]);

        return redirect()->route('orders.show', $order->id)->with('success', 'Pembayaran terverifikasi! Pesanan otomatis dikirim ke alamat Anda.');
    }

    public function confirmReceived(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);

        if ($order->status !== 'shipped') {
            return back()->with('error', 'Pesanan belum dalam status dikirim.');
        }

        $order->update(['status' => 'completed']);

        return redirect()->route('orders.show', $order->id)->with('success', 'Terima kasih! Pesanan telah dikonfirmasi diterima dan selesai.');
    }

    public function show(Order $order)
    {
        abort_if(auth()->user()->role !== 'admin' && $order->user_id !== auth()->id(), 403);
        $order->load(['user', 'product']);

        return view('orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $validated = $request->validate([
            'status' => 'required|in:pending,paid,shipped,completed,cancelled',
        ]);

        if ($validated['status'] === 'cancelled' && $order->status !== 'cancelled' && $order->product) {
            $sizeStocks = $this->normalizeSizeStocks($order->product);
            if (isset($sizeStocks[$order->size])) {
                $sizeStocks[$order->size] += $order->quantity;
                $order->product->update([
                    'size_stocks' => $sizeStocks,
                    'stock'       => array_sum($sizeStocks),
                ]);
            } else {
                $order->product->increment('stock', $order->quantity);
            }
        }

        $order->update(['status' => $validated['status']]);

        return redirect()->route('orders.index')->with('success', 'Status pesanan #' . $order->id . ' diperbarui.');
    }

    public function destroy(Order $order)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        if ($order->status !== 'cancelled' && $order->product) {
            $sizeStocks = $this->normalizeSizeStocks($order->product);
            if (isset($sizeStocks[$order->size])) {
                $sizeStocks[$order->size] += $order->quantity;
                $order->product->update([
                    'size_stocks' => $sizeStocks,
                    'stock'       => array_sum($sizeStocks),
                ]);
            } else {
                $order->product->increment('stock', $order->quantity);
            }
        }

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Data pesanan berhasil dihapus.');
    }
}