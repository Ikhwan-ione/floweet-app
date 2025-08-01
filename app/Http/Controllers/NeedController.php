<?php

namespace App\Http\Controllers;

use App\Models\Need;
use Illuminate\Http\Request;

class NeedController extends Controller
{
    /**
     * Menampilkan daftar semua kebutuhan usaha milik pengguna.
     */
    public function index()
    {
        $pendingNeeds = Need::where('user_id', auth()->id())->pending()->latest()->get();
        $completedNeeds = Need::where('user_id', auth()->id())->completed()->latest()->get();

        return view('needs.index', compact('pendingNeeds', 'completedNeeds'));
    }

    /**
     * Menampilkan form untuk membuat kebutuhan baru.
     */
    public function create()
    {
        return view('needs.create');
    }

    /**
     * Menyimpan kebutuhan baru ke dalam database.
     */
    public function store(Request $request)
    {
        // Validasi input dari form sesuai struktur tabel BARU
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        // Tambahkan user_id dari pengguna yang sedang login
        $validatedData['user_id'] = auth()->id();
        
        // Menangani checkbox 'is_completed' secara manual
        $validatedData['is_completed'] = $request->has('is_completed');

        Need::create($validatedData);

        return redirect()->route('needs.index')
                         ->with('success', 'Kebutuhan usaha berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit kebutuhan yang sudah ada.
     * Route-Model Binding akan otomatis mencari Need berdasarkan ID.
     */
    public function edit(Need $need)
    {
        // Keamanan: Pastikan user hanya bisa mengedit kebutuhannya sendiri
        if ($need->user_id !== auth()->id()) {
            abort(403, 'AKSES DITOLAK');
        }

        return view('needs.edit', compact('need'));
    }

    /**
     * Memperbarui kebutuhan yang ada di database.
     */
    public function update(Request $request, Need $need)
    {
        // Keamanan: Pastikan user hanya bisa mengupdate kebutuhannya sendiri
        if ($need->user_id !== auth()->id()) {
            abort(403, 'AKSES DITOLAK');
        }

        // Validasi input dari form sesuai struktur tabel BARU
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        // Menangani checkbox 'is_completed' secara manual
        $validatedData['is_completed'] = $request->has('is_completed');

        $need->update($validatedData);

        return redirect()->route('needs.index')
                         ->with('success', 'Kebutuhan usaha berhasil diperbarui.');
    }

    /**
     * Menghapus kebutuhan dari database.
     */
    public function destroy(Need $need)
    {
        // Keamanan: Pastikan user hanya bisa menghapus kebutuhannya sendiri
        if ($need->user_id !== auth()->id()) {
            abort(403, 'AKSES DITOLAK');
        }

        $need->delete();

        return redirect()->route('needs.index')
                         ->with('success', 'Kebutuhan usaha berhasil dihapus.');
    }
}