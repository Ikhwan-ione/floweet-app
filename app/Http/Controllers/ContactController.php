<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMailable; // Akan kita buat nanti

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string|max:5000',
        ]);

        // =============================================
        // ===== BAGIAN INI DIPERBARUI AGAR LEBIH AMAN =====
        // =============================================
        
        // Ambil alamat email tujuan dari .env
        $recipient = config('mail.mail_to_address');

        // Jika variabel MAIL_TO_ADDRESS tidak ada atau kosong,
        // kirim email ke alamat pengirim default sebagai cadangan.
        if (empty($recipient)) {
            $recipient = config('mail.from.address');
        }

        // Pastikan $recipient tidak kosong sebelum mengirim
        if (!empty($recipient)) {
            Mail::to($recipient)->send(new ContactFormMailable($validated));
            return back()->with('success', 'Pesan Anda telah berhasil terkirim! Kami akan segera menghubungi Anda.');
        } else {
            // Jika alamat penerima tetap kosong, kembalikan pesan error
            return back()->with('error', 'Gagal mengirim pesan. Konfigurasi email server belum lengkap.');
        }
    }
}