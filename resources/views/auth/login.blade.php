@extends('layouts.app')
@section('content')
<div class="container" style="padding: 100px 0; max-width: 400px;">
    <h2 style="font-family: var(--font-serif); text-align: center; margin-bottom: 30px;">Login Admin</h2>
    @if($errors->any()) <p style="color: red;">{{ $errors->first() }}</p> @endif
    <form action="{{ route('login') }}" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
        @csrf
        <input type="email" name="email" placeholder="Email" required style="padding: 12px; border-radius: 8px; border: 1px solid #ccc;">
        <input type="password" name="password" placeholder="Password" required style="padding: 12px; border-radius: 8px; border: 1px solid #ccc;">
        <button type="submit" class="btn btn--gold">Masuk</button>
    </form>
    <p style="text-align: center; margin-top: 15px; font-size: 0.9rem;">Belum punya akun? <a href="{{ route('register') }}" style="color: var(--gold);">Register</a></p>
</div>
@endsection