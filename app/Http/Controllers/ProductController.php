<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('user_id', auth()->id())->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100|unique:products,sku',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        auth()->user()->products()->create($validatedData);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            abort(403, 'AKSES DITOLAK');
        }
        
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            abort(403, 'AKSES DITOLAK');
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $product->id,

            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($validatedData);

        return redirect()->route('products.edit', $product->id)->with('success', 'Detail produk berhasil diperbarui.');
    }

    /**
     * METODE BARU UNTUK MENAMBAH STOK & MEMBUAT TRANSAKSI OTOMATIS
     */
    public function addStock(Request $request, Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            abort(403, 'AKSES DITOLAK');
        }

        $validated = $request->validate(['quantity_added' => 'required|integer|min:1']);
        $quantityAdded = $validated['quantity_added'];

        // 1. Hitung total biaya pembelian stok
        $cost = $quantityAdded * $product->price;

        // 2. Cari kategori "Pembelian Stok"
        $category = Category::where('user_id', auth()->id())
                              ->where('name', 'Pembelian Stok')
                              ->where('type', 'expense')
                              ->first();
        
        // Jika kategori tidak ditemukan, buat secara otomatis
        if (!$category) {
            $category = Category::create([
                'user_id' => auth()->id(),
                'name' => 'Pembelian Stok',
                'type' => 'expense',
            ]);
        }
        
        // 3. Tambah stok produk
        $product->increment('quantity', $quantityAdded);

        // 4. Buat transaksi pengeluaran secara otomatis
        Transaction::create([
            'user_id' => auth()->id(),
            'category_id' => $category->id,
            'amount' => $cost,
            'description' => 'Pembelian stok: ' 
                          . $product->name 
                          . ' + ' . $quantityAdded,
            'transaction_date' => now(),
        ]);
        
        return back()->with('success', 'Stok berhasil ditambahkan dan transaksi pengeluaran telah dicatat.');
    }


    public function destroy(Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            abort(403, 'AKSES DITOLAK');
        }
        
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}