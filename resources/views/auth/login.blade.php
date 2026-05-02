@extends('layouts.main')
@php $layout = 'public'; @endphp
@section('title','Login')
@section('content')

<div class="pub-wrap">
  <div class="pub-card">
    <div class="pub-logo" style="max-width: 100px; margin: 0 auto;">
      <img src="{{ asset('images/E1.png') }}" alt="DUMAS Logo" class="logo-img" style="width: 100%; height: auto;">
      
      <h1 style="font-size: 1.5em;">DUMAS</h1>
      <p style="font-size: 1em;">Sistem Pengaduan Masyarakat</p>
    </div>

    @if(session('success'))
      <div class="alert alert--ok"><i class="fas fa-check-circle"></i><span>{{ session('success') }}</span></div>
    @endif
    @if(session('error'))
      <div class="alert alert--err"><i class="fas fa-exclamation-circle"></i><span>{{ session('error') }}</span></div>
    @endif
    @if($errors->any())
      <ul class="err-list">
        @foreach($errors->all() as $e)<li><i class="fas fa-exclamation-triangle"></i>{{ $e }}</li>@endforeach
      </ul>
    @endif

    <form action="{{ route('login') }}" method="POST">
      @csrf
      <div class="fg">
        <label>Email <span class="req">*</span></label>
        <input type="email" name="email" class="fc" placeholder="contoh@email.com" value="{{ old('email') }}" required autocomplete="off">
      </div>
      <div class="fg">
        <label>Password <span class="req">*</span></label>
        <input type="password" name="password" class="fc" placeholder="••••••••" required>
      </div>
      <div class="fg" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
        <label style="display:flex;align-items:center;gap:7px;margin-bottom:0;cursor:pointer;font-weight:400">
          <input type="checkbox" name="remember" style="width:15px;height:15px;accent-color:var(--clr-red)"> Ingat Saya
        </label>
      </div>
      <button type="submit" class="btn btn-red btn-lg btn-block"><i class="fas fa-sign-in-alt"></i> Login</button>
    </form>

    <div class="pub-footer">
      Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a><br><br>
    
    </div>
  </div>
</div>
@endSection
