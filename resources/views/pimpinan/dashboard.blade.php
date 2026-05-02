@extends('layouts.main')
@php $layout = 'app'; @endphp
@section('title','Dashboard Pimpinan')
@section('page_title','Dashboard Pimpinan')
@section('content')

<div class="stats-row">
  <div class="stat-card"><div class="stat-icon red">   <i class="fas fa-clipboard-list"></i></div><div class="stat-info"><h3>{{ $stats['total'] }}</h3><p>Total Pengaduan</p></div></div>
  <div class="stat-card"><div class="stat-icon amber"> <i class="fas fa-stamp"></i></div>   <div class="stat-info"><h3>{{ $stats['menunggu_sahkan'] }}</h3><p>Menunggu Pengesahan</p></div></div>
  <div class="stat-card"><div class="stat-icon blue">  <i class="fas fa-spinner"></i></div>     <div class="stat-info"><h3>{{ $stats['dalam_proses'] }}</h3><p>Dalam Proses</p></div></div>
  <div class="stat-card"><div class="stat-icon green"> <i class="fas fa-check-circle"></i></div><div class="stat-info"><h3>{{ $stats['selesai'] }}</h3><p>Selesai</p></div></div>
</div>

{{-- PERUBAHAN: Ambil pengaduan dengan status 'dalam_proses' (bukan 'laporan') --}}
@php $menunggu = App\Models\Pengaduan::where('status','dalam_proses')->get(); @endphp

<div class="card">
  <div class="card-head">
    <h2><i class="fas fa-stamp"></i> Menunggu Pengesahan</h2>
    @if($menunggu->count()) <span class="badge" style="background:#E67E22">{{ $menunggu->count() }} Menunggu</span> @endif
  </div>

  @if($menunggu->isEmpty())
    <p class="muted text-center" style="padding:28px 0">Tidak ada pengaduan yang menunggu pengesahan.</p>
  @else
    <div class="tbl-wrap">
      <table>
        <thead><tr><th>No. Kasus</th><th>Nama</th><th>Judul</th><th>Prioritas</th><th>Tgl Proses</th><th style="text-align:center">Aksi</th></tr></thead>
        <tbody>
          @foreach($menunggu as $p)
          <tr>
            <td><strong style="color:var(--clr-red)">{{ $p->no_kasus }}</strong></td>
            <td>{{ $p->nama_pengadu }}</td>
            <td>{{ Str::limit($p->kasus, 55) }}</td>
            <td><span class="badge" style="background:{{ $p->prioritas_color }}">{{ $p->prioritas_label }}</span></td>
            <td>{{ $p->tanggal_pemrosesan?->format('d/m/Y') ?? '-' }}</td>
            <td style="text-align:center"><a href="{{ route('pimpinan.pengaduan.show', $p->id) }}" class="btn btn-red btn-sm"><i class="fas fa-eye"></i> Review</a></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>

{{-- Tambahan: Pengaduan yang sudah disahkan dan sedang dalam proses lanjutan --}}
@php $sedangProses = App\Models\Pengaduan::whereIn('status',['disahkan_pimpinan','telaah','audit_investigasi','laporan'])->orderByDesc('updated_at')->limit(10)->get(); @endphp

@if($sedangProses->count())
<div class="card">
  <div class="card-head">
    <h2><i class="fas fa-spinner"></i> Sedang Diproses</h2>
    <span class="badge" style="background:#3B82F6">{{ $sedangProses->count() }} Kasus</span>
  </div>
  <div class="tbl-wrap">
    <table>
      <thead><tr><th>No. Kasus</th><th>Nama</th><th>Judul</th><th>Status</th><th>Prioritas</th><th style="text-align:center">Aksi</th></tr></thead>
      <tbody>
        @foreach($sedangProses as $p)
        <tr>
          <td><strong style="color:var(--clr-red)">{{ $p->no_kasus }}</strong></td>
          <td>{{ $p->nama_pengadu }}</td>
          <td>{{ Str::limit($p->kasus, 45) }}</td>
          <td><span class="badge" style="background:{{ $p->status_color }}">{{ $p->status_label }}</span></td>
          <td><span class="badge" style="background:{{ $p->prioritas_color }}">{{ $p->prioritas_label }}</span></td>
          <td style="text-align:center"><a href="{{ route('pimpinan.pengaduan.show', $p->id) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> Lihat</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endif

@endSection