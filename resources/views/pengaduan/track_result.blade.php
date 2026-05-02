@extends('layouts.main')
@section('title','Status – '.$pengaduan->no_kasus)
@section('content')

<nav class="pub-nav">
  <div class="pub-nav-logo"><i class="fas fa-shield-halved"></i> DUMAS</div>
  <div class="pub-nav-links">
    <a href="{{ route('pengaduan.create') }}">Buat Pengaduan</a>
    <a href="{{ route('pengaduan.track.form') }}" class="active">Lacak</a>
    @auth
      <form action="{{ route('logout') }}" method="POST" style="margin:0">@csrf<button type="submit" class="btn btn-outline btn-sm">Logout</button></form>
    @else
      <a href="{{ route('login') }}" class="btn btn-red btn-sm">Login</a>
    @endauth
  </div>
</nav>

<div class="pub-content">

  @php
    $steps   = ['menunggu_verifikasi','diverifikasi','dalam_proses','verifikasi_pimpinan','telaah','audit_investigasi','laporan','selesai'];
    $labels  = ['Masuk','Verifikasi','Proses','Verif. Pimpinan','Telaah','Audit','Laporan','Selesai'];
    $curIdx  = array_search($pengaduan->status, $steps);
    if($curIdx === false) $curIdx = -1;
    
    // Handle status ditolak
    if($pengaduan->status === 'ditolak') {
      $curIdx = 0;
    } elseif($pengaduan->status === 'ditolak_pimpinan') {
      $curIdx = 3; // posisi setelah dalam_proses
    }
  @endphp

 
  <div class="card" style="background:linear-gradient(135deg,var(--clr-red),var(--clr-red-dk));color:#fff;padding:24px 26px;margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
    <div>
      <h1 style="font-family:var(--font-head);font-size:1.3rem">Status Pengaduan</h1>
      <p style="opacity:.78;font-size:.83rem;margin-top:3px">{{ $pengaduan->no_kasus }}</p>
    </div>
    <span class="badge" style="background:{{ $pengaduan->status_color }};font-size:.82rem;padding:6px 16px">{{ $pengaduan->status_label }}</span>
  </div>


  <div class="card" style="padding:26px 14px 14px">
    <div class="stepper">
      @foreach($steps as $i => $st)
        @php $cls = $i < $curIdx ? 'done' : ($i === $curIdx ? 'active' : ''); @endphp
        <div class="step {{ $cls }}">
          <div class="step-circle">
            @if($i < $curIdx)<i class="fas fa-check"></i>@else{{ $i+1 }}@endif
          </div>
          <span class="step-label">{{ $labels[$i] }}</span>
        </div>
      @endforeach
    </div>

    @if($pengaduan->status === 'ditolak')
      <div class="alert alert--err" style="margin-top:16px">
        <i class="fas fa-ban"></i>
        <span><strong>Pengaduan ditolak.</strong> {{ $pengaduan->catatan_verifikasi ? 'Alasan: '.$pengaduan->catatan_verifikasi : '' }}</span>
      </div>
    @endif

    @if($pengaduan->status === 'ditolak_pimpinan')
      <div class="alert alert--err" style="margin-top:16px">
        <i class="fas fa-ban"></i>
        <span><strong>Pengaduan ditolak oleh Pimpinan.</strong> {{ $pengaduan->catatan_verifikasi_pimpinan ? 'Alasan: '.$pengaduan->catatan_verifikasi_pimpinan : '' }}</span>
      </div>
    @endif
  </div>


  <div class="card">
    <div class="card-head"><h2><i class="fas fa-folder-open"></i> Detail Pengaduan</h2></div>
    <dl class="detail-dl">
      <dt>No. Kasus</dt>      <dd><strong>{{ $pengaduan->no_kasus }}</strong></dd>
      <dt>Nama</dt>           <dd>{{ $pengaduan->nama_pengadu }}</dd>
      <dt>Judul Kasus</dt>    <dd>{{ $pengaduan->kasus }}</dd>
      <dt>Prioritas</dt>      <dd><span class="badge" style="background:{{ $pengaduan->prioritas_color }}">{{ $pengaduan->prioritas_label }}</span></dd>
      <dt>Tanggal Masuk</dt>  <dd>{{ $pengaduan->created_at->format('d M Y, H:i') }}</dd>
      @if($pengaduan->no_proses)       <dt>No. Proses</dt>      <dd>{{ $pengaduan->no_proses }}</dd>       @endif
      @if($pengaduan->no_surat_tugas)  <dt>No. Surat Tugas</dt> <dd>{{ $pengaduan->no_surat_tugas }}</dd>  @endif
      @if($pengaduan->no_pk)           <dt>No. PK</dt>          <dd>{{ $pengaduan->no_pk }}</dd>           @endif
    </dl>
    <hr class="divider">
    <p class="muted" style="margin-bottom:5px"><strong>Deskripsi Kasus</strong></p>
    <p style="color:#444;line-height:1.7">{{ $pengaduan->deskripsi_kasus }}</p>
  </div>

 
  @if($pengaduan->catatan_verifikasi)
  <div class="card">
    <div class="card-head"><h2><i class="fas fa-check-circle" style="color:#27AE60"></i> Catatan Verifikasi Admin</h2></div>
    <p style="color:#444">{{ $pengaduan->catatan_verifikasi }}</p>
    @if($pengaduan->tanggal_verifikasi)<p class="muted mt1">{{ $pengaduan->tanggal_verifikasi->format('d M Y, H:i') }}</p>@endif
  </div>
  @endif

  @if($pengaduan->instruksi_pimpinan)
  <div class="card" style="border-left:4px solid #E67E22">
    <div class="card-head"><h2><i class="fas fa-pen-fancy" style="color:#E67E22"></i> Instruksi Pimpinan</h2></div>
    <p style="color:#444">{{ $pengaduan->instruksi_pimpinan }}</p>
  </div>
  @endif

  @if($pengaduan->catatan_verifikasi_pimpinan)
  <div class="card" style="border-left:4px solid {{ $pengaduan->status === 'ditolak_pimpinan' ? '#E74C3C' : '#27AE60' }}">
    <div class="card-head">
      <h2><i class="fas fa-{{ $pengaduan->status === 'ditolak_pimpinan' ? 'times' : 'check' }}-circle" style="color:{{ $pengaduan->status === 'ditolak_pimpinan' ? '#E74C3C' : '#27AE60' }}"></i>
        Verifikasi Pimpinan – {{ $pengaduan->status === 'ditolak_pimpinan' ? 'Ditolak' : 'Diverifikasi' }}
      </h2>
    </div>
    <p style="color:#444">{{ $pengaduan->catatan_verifikasi_pimpinan }}</p>
    @if($pengaduan->tanggal_verifikasi_pimpinan)<p class="muted mt1">{{ $pengaduan->tanggal_verifikasi_pimpinan->format('d M Y, H:i') }}</p>@endif
  </div>
  @endif

  @if($pengaduan->status === 'selesai')
  <div class="card" style="border-left:4px solid #27AE60">
    <div class="card-head"><h2><i class="fas fa-check-double" style="color:#27AE60"></i> Kasus Selesai</h2></div>
    <div class="alert alert--success"><i class="fas fa-check-circle"></i><span>Pengaduan Anda telah selesai diproses.</span></div>
    @if($pengaduan->tanggal_selesai)<p class="muted mt1">Diselesaikan: {{ $pengaduan->tanggal_selesai->format('d M Y, H:i') }}</p>@endif
  </div>
  @endif

  <div class="text-center mt3">
    <a href="{{ route('pengaduan.track.form') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Lacak Kasus Lain</a>
  </div>
</div>
@endSection