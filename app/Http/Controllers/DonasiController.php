<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donasi;

class DonasiController extends Controller
{
    // TAMPILKAN FORM
    public function create()
    {
        // resources/views/user-role/donasi/form/bankbsi.blade.php
        return view('user-role.donasi.form.bankbsi');
    }

    // PROSES SIMPAN DATA
    public function store(Request $request)
    {
        // 1. Validasi data
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'image_proof' => 'required|file|image|max:2048', // karena ini file
        ]);

        // 2. Simpan bukti transfer (sederhana dulu)
        $path = $request->file('image_proof')->store('bukti-transfer', 'public');

        // 3. Simpan ke database
        Donasi::create([
            'nama'        => $validated['nama'],
            'image_proof' => $path,
            'anonimus'    => $request->has('anonimus'), // checkbox
        ]);

        // 4. Pindah ke halaman 'confirm'
        return redirect()
            ->route('donasi.confirm')
            ->with('success', 'Donasi berhasil dikirim!');
    }

    // HALAMAN CONFIRM
    public function confirm()
    {
        // resources/views/user-role/donasi/form/confirm.blade.php
        return view('user-role.donasi.form.confirm');
    }
}
