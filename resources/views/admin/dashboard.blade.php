@extends('layouts.app')
@section('content')
<div class="container" style="padding: 50px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-family: var(--font-serif);">Dashboard Manajemen Kopi</h2>
        <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" style="background:none; border:none; color:red; cursor:pointer; font-weight:bold;">LOGOUT</button></form>
    </div>

    @if(session('success')) <div style="background: #e6f4ea; color: #137333; padding: 15px; border-radius: 8px; margin-bottom: 20px;">{{ session('success') }}</div> @endif

    <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 40px;">
        <h3 style="margin-bottom: 20px; font-family: var(--font-serif);">+ Tambah Menu Kopi Baru</h3>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            @csrf
            <input type="text" name="nama_produk" placeholder="Nama Kopi" required style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
            <input type="number" name="harga" placeholder="Harga (Rp)" required style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
            <textarea name="deskripsi" placeholder="Deskripsi rasa kopi..." required style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; grid-column: 1 / -1; height: 80px;"></textarea>
            <input type="file" name="gambar" style="grid-column: 1 / -1;">
            <button type="submit" class="btn btn--gold" style="grid-column: 1 / -1;">Simpan ke Database</button>
        </form>
    </div>

    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        <thead>
            <tr style="background: var(--primary-coffee); color: white; text-align: left;">
                <th style="padding: 15px;">Gambar</th>
                <th style="padding: 15px;">Nama Menu</th>
                <th style="padding: 15px;">Harga</th>
                <th style="padding: 15px; width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">
                    @if($p->gambar) <img src="{{ asset('storage/products/' . $p->gambar) }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"> @else Tidak ada @endif
                </td>
                <td style="padding: 15px;"><strong>{{ $p->nama_produk }}</strong></td>
                <td style="padding: 15px;">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td style="padding: 15px; display: flex; gap: 10px;">
                    <form action="{{ route('admin.products.delete', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="background: #fce8e6; color: #c5221f; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer;">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" style="padding: 30px; text-align: center; color: var(--text-muted);">Belum ada produk kopi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection