<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscribeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Simulasi berhasil menyimpan (bisa dikembangkan ke database jika perlu)
        return back()->with('success', 'Terima kasih! Email kamu berhasil terdaftar.');
    }
}