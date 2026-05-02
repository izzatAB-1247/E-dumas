@extends('layouts.main')
@section('title','Daftar')
@section('content')

<div class="pub-wrap">
  <div class="pub-card">
    <div class="pub-logo" style="max-width: 100px; margin: 0 auto;">
       <img src="{{ asset('images/E1.png') }}" alt="DUMAS Logo" class="logo-img" style="width: 100%; height: auto;">
      <h1>Daftar Akun</h1>
      <p>Buat akun untuk melacak pengaduan Anda</p>
    </div>

    @if($errors->any())
      <ul class="err-list">
        @foreach($errors->all() as $e)<li><i class="fas fa-exclamation-triangle"></i>{{ $e }}</li>@endforeach
      </ul>
    @endif

    <form action="{{ route('register') }}" method="POST">
      @csrf
      <div class="fg">
        <label>Nama Lengkap <span class="req">*</span></label>
        <input type="text" name="name" class="fc" placeholder="Nama Anda" value="{{ old('name') }}" required>
      </div>
      <div class="fg">
        <label>Email <span class="req">*</span></label>
        <input type="email" name="email" class="fc" placeholder="contoh@email.com" value="{{ old('email') }}" required autocomplete="off">
      </div>
      <div class="fg">
        <label>Password <span class="req">*</span></label>
        <input type="password" name="password" class="fc" placeholder="Min 6 karakter" required>
      </div>
      <div class="fg">
        <label>Ulangi Password <span class="req">*</span></label>
        <input type="password" name="password_confirmation" class="fc" placeholder="Ulangi password" required>
      </div>
      <button type="submit" class="btn btn-red btn-lg btn-block mt2"><i class="fas fa-user-plus"></i> Daftar</button>
    </form>

    <div class="pub-footer">
      Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
    </div>
  </div>
</div>
@endSection
