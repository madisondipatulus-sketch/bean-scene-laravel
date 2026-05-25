<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    // Halaman Utama Dashboard (Melihat semua produk)
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.dashboard', compact('products'));
    }

    // Proses Simpan Produk Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric',
            'deskripsi'   => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $input = $request->all();

        // Logika Upload Gambar
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/products', $fileName);
            $input['gambar'] = $fileName;
        }

        Product::create($input);
        return redirect()->route('admin.products')->with('success', 'Produk kopi berhasil ditambahkan!');
    }

    // Proses Update/Edit Produk
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric',
            'deskripsi'   => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $input = $request->all();

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($product->gambar && Storage::exists('public/products/' . $product->gambar)) {
                Storage::delete('public/products/' . $product->gambar);
            }

            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/products', $fileName);
            $input['gambar'] = $fileName;
        }

        $product->update($input);
        return redirect()->route('admin.products')->with('success', 'Produk kopi berhasil diperbarui!');
    }

    // Proses Hapus Produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->gambar && Storage::exists('public/products/' . $product->gambar)) {
            Storage::delete('public/products/' . $product->gambar);
        }

        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Produk kopi berhasil dihapus!');
    }
}