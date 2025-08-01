<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\Product; 
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // ... metode index() ...
    public function index()
    {
        $transactions = Transaction::where('user_id', auth()->id())
                                     ->with('category')
                                     ->latest()
                                     ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     * Diperbarui untuk mengirim data produk.
     */
    public function create()
    {
        $user = auth()->user();
        $categories = $user->categories()->get();
        // Mengambil daftar produk milik pengguna untuk dropdown
        $products = $user->products()->get();

        return view('transactions.create', compact('categories', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     * Diperbarui untuk mengurangi stok saat penjualan.
     */
    public function store(StoreTransactionRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['user_id'] = auth()->id();
        
        // Buat transaksi seperti biasa
        Transaction::create($validatedData);
        
        // LOGIKA BARU: Jika ini adalah transaksi penjualan, kurangi stok produk
        $category = Category::find($validatedData['category_id']);
        // Cek apakah ada produk yang dipilih dan apakah kategorinya adalah 'income'
        if ($request->filled('product_id') && optional($category)->type == 'income') {
            $product = Product::find($request->input('product_id'));
            
            // Keamanan: pastikan produk milik user yang login
            if ($product && $product->user_id == auth()->id()) {
                // Kurangi stok sebanyak yang dijual (default 1 jika tidak diisi)
                $quantitySold = $request->input('quantity_sold', 1);
                $product->decrement('quantity', $quantitySold);
            }
        }

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }
    
    public function edit(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) { abort(403); }
        $categories = auth()->user()->categories()->get();
        return view('transactions.edit', compact('transaction', 'categories'));
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) { abort(403); }
        $validatedData = $request->validated();
        $transaction->update($validatedData);
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) { abort(403); }
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}