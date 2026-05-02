@extends('layouts.main')
@section('title','Lacak Pengaduan')
@section('content')

<nav class="pub-nav">
  <div class="pub-nav-logo"><i class="fas fa-shield-halved"></i> DUMAS</div>
  <div class="pub-nav-links">
    <a href="{{ route('pengaduan.create') }}">Buat Pengaduan</a>
   
    @auth
      <form action="{{ route('logout') }}" method="POST" style="margin:0">@csrf<button type="submit" class="btn btn-outline btn-sm">Logout</button></form>
    @else
      <a href="{{ route('login') }}" class="btn btn-red btn-sm">Login</a>
    @endauth
  </div>
</nav>

<div class="pub-content">
  <div class="card" style="background:linear-gradient(135deg,var(--clr-red),var(--clr-red-dk));color:#fff;padding:28px;margin-bottom:20px">
    <h1 style="font-family:var(--font-head);font-size:1.4rem;margin-bottom:5px"><i class="fas fa-search"></i> Lacak Status Pengaduan</h1>
    <p style="opacity:.82;font-size:.87rem">Masukkan nomor kasus yang Anda terima saat pengaduan berhasil dikirim.</p>
  </div>

  @if(session('error'))
    <div class="alert alert--err"><i class="fas fa-exclamation-circle"></i><span>{{ session('error') }}</span></div>
  @endif

  <div class="card">
    <form action="{{ route('pengaduan.track.form') }}" method="POST">
      @csrf
      <div class="fg">
        <label>Nomor Kasus <span class="req">*</span></label>
        <input type="text" name="no_kasus" class="fc" placeholder="Contoh: DUMAS-2025-00001" style="font-size:1rem;padding:11px 14px" required>
      </div>
      <button type="submit" class="btn btn-red btn-lg btn-block mt2"><i class="fas fa-search"></i> Cari Status</button>
    </form>
  </div>

  <div class="alert alert--info mt2">
    <i class="fas fa-info-circle"></i>
    <span>Format nomor kasus: <strong>DUMAS-TAHUN-NNNNN</strong></span>
  </div>
</div>
@endSection
