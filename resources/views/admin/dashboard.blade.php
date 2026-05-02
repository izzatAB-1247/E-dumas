{{-- ============================================ --}}
{{-- ADMIN DASHBOARD (admin/dashboard.blade.php) --}}
{{-- ============================================ --}}

@extends('layouts.main')
@php $layout = 'app'; @endphp
@section('title','Dashboard Admin')
@section('page_title','Dashboard')
@section('content')

<div class="stats-row">
  <div class="stat-card">
    <div class="stat-icon red"><i class="fas fa-clipboard-list"></i></div>
    <div class="stat-info"><h3>{{ $stats['total'] }}</h3><p>Total Pengaduan</p></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber"><i class="fas fa-hourglass-half"></i></div>
    <div class="stat-info"><h3>{{ $stats['menunggu_verifikasi'] }}</h3><p>Menunggu Verifikasi</p></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple"><i class="fas fa-spinner"></i></div>
    <div class="stat-info"><h3>{{ $stats['dalam_proses'] }}</h3><p>Dalam Proses</p></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
    <div class="stat-info"><h3>{{ $stats['selesai'] }}</h3><p>Selesai</p></div>
  </div>
</div>

<div class="card">
  <div class="card-head"><h2><i class="fas fa-bolt"></i> Akses Cepat</h2></div>
  <div class="btn-row">
    <a href="{{ route('admin.pengaduan.index') }}"                            class="btn btn-red">  <i class="fas fa-clipboard-list"></i> Semua Pengaduan</a>
    <a href="{{ route('admin.pengaduan.index') }}?status=menunggu_verifikasi" class="btn btn-amber"><i class="fas fa-hourglass-half"></i> Menunggu Verifikasi</a>
    <a href="{{ route('admin.pengaduan.index') }}?status=dalam_proses"        class="btn btn-outline"><i class="fas fa-clock"></i> Menunggu Verif. Pimpinan</a>
    <a href="{{ route('admin.pengaduan.index') }}?status=verifikasi_pimpinan" class="btn btn-outline"><i class="fas fa-microscope"></i> Siap Telaah</a>
    <a href="{{ route('admin.pengaduan.index') }}?status=audit_investigasi"   class="btn btn-outline"><i class="fas fa-magnifying-glass"></i> Audit</a>
  </div>
</div>

{{-- ========================================== --}}
{{-- TABEL: Menunggu Verifikasi Admin --}}
{{-- ========================================== --}}
@if($menungguVerifikasi->count())
<div class="card">
  <div class="card-head">
    <h2><i class="fas fa-hourglass-half"></i> Menunggu Verifikasi Admin</h2>
    <span class="badge" style="background:#E67E22">{{ $menungguVerifikasi->count() }} Menunggu</span>
  </div>
  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th>No. Kasus</th>
          <th>Nama Pengadu</th>
          <th>Judul Kasus</th>
          <th>Prioritas</th>
          <th>Tanggal</th>
          <th style="text-align:center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($menungguVerifikasi as $p)
        <tr>
          <td><strong style="color:var(--clr-red)">{{ $p->no_kasus }}</strong></td>
          <td>{{ $p->nama_pengadu }}</td>
          <td>{{ Str::limit($p->kasus, 50) }}</td>
          <td><span class="badge" style="background:{{ $p->prioritas_color }}">{{ $p->prioritas_label }}</span></td>
          <td>{{ $p->created_at->format('d/m/Y') }}</td>
          <td style="text-align:center">
            <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="btn btn-red btn-sm">
              <i class="fas fa-eye"></i> Verifikasi
            </a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="padding:12px;text-align:center;border-top:1px solid var(--clr-g200)">
    <a href="{{ route('admin.pengaduan.index') }}?status=menunggu_verifikasi" class="btn btn-outline btn-sm">
      <i class="fas fa-list"></i> Lihat Semua Menunggu Verifikasi
    </a>
  </div>
</div>
@endif

{{-- ========================================== --}}
{{-- TABEL: Siap Telaah (Sudah Diverifikasi Pimpinan) --}}
{{-- ========================================== --}}
@if($siapTelaah->count())
<div class="card">
  <div class="card-head">
    <h2><i class="fas fa-microscope"></i> Siap Telaah (Sudah Diverifikasi Pimpinan)</h2>
    <span class="badge" style="background:#9333EA">{{ $siapTelaah->count() }} Kasus</span>
  </div>
  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th>No. Kasus</th>
          <th>Nama Pengadu</th>
          <th>Judul Kasus</th>
          <th>Prioritas</th>
          <th>Tgl Verif. Pimpinan</th>
          <th style="text-align:center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($siapTelaah as $p)
        <tr>
          <td><strong style="color:var(--clr-red)">{{ $p->no_kasus }}</strong></td>
          <td>{{ $p->nama_pengadu }}</td>
          <td>{{ Str::limit($p->kasus, 50) }}</td>
          <td><span class="badge" style="background:{{ $p->prioritas_color }}">{{ $p->prioritas_label }}</span></td>
          <td>{{ $p->tanggal_verifikasi_pimpinan?->format('d/m/Y H:i') ?? '-' }}</td>
          <td style="text-align:center">
            <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="btn btn-purple btn-sm">
              <i class="fas fa-microscope"></i> Proses Telaah
            </a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="padding:12px;text-align:center;border-top:1px solid var(--clr-g200)">
    <a href="{{ route('admin.pengaduan.index') }}?status=verifikasi_pimpinan" class="btn btn-outline btn-sm">
      <i class="fas fa-list"></i> Lihat Semua Siap Telaah
    </a>
  </div>
</div>
@endif

{{-- ========================================== --}}
{{-- Jika tidak ada data apapun --}}
{{-- ========================================== --}}
@if($menungguVerifikasi->isEmpty() && $siapTelaah->isEmpty())
<div class="card">
  <div style="text-align:center;padding:60px 20px;color:var(--clr-g400)">
    <i class="fas fa-check-circle" style="font-size:4rem;margin-bottom:20px;display:block;opacity:0.3"></i>
    <h3 style="margin-bottom:8px;color:var(--clr-g500)">Semua Bersih!</h3>
    <p>Tidak ada pengaduan yang menunggu tindakan dari Anda saat ini.</p>
  </div>
</div>
@endif

@endSection