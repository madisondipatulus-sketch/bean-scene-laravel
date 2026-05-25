@extends('layouts.app')
@section('content')
<div class="container" style="padding: 100px 0; max-width: 400px;">
    <h2 style="font-family: var(--font-serif); text-align: center; margin-bottom: 30px;">Register Admin</h2>
    <form action="{{ route('register') }}" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
        @csrf
        <input type="text" name="name" placeholder="Nama Lengkap" required style="padding: 12px; border-radius: 8px; border: 1px solid #ccc;">
        <input type="email" name="email" placeholder="Email" required style="padding: 12px; border-radius: 8px; border: 1px solid #ccc;">
        <input type="password" name="password" placeholder="Password (Min 6 Karakter)" required style="padding: 12px; border-radius: 8px; border: 1px solid #ccc;">
        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required style="padding: 12px; border-radius: 8px; border: 1px solid #ccc;">
        <button type="submit" class="btn btn--gold">Daftar Akun</button>
    </form>
</div>
@endsection