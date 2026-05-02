@extends('layouts.main')
@php $layout = 'app'; @endphp
@section('title','Semua Pengaduan')
@section('page_title','Semua Pengaduan')
@section('content')


@php
  $allStats = [
    'total'               => App\Models\Pengaduan::count(),
    'menunggu_verifikasi' => App\Models\Pengaduan::where('status','menunggu_verifikasi')->count(),
    'dalam_proses'        => App\Models\Pengaduan::whereIn('status',['dalam_proses','telaah','audit_investigasi'])->count(),
    'selesai'             => App\Models\Pengaduan::where('status','selesai')->count(),
  ];
@endphp
<div class="stats-row">
  <div class="stat-card"><div class="stat-icon red"><i class="fas fa-clipboard-list"></i></div><div class="stat-info"><h3>{{ $allStats['total'] }}</h3><p>Total</p></div></div>
  <div class="stat-card"><div class="stat-icon amber"><i class="fas fa-hourglass-half"></i></div><div class="stat-info"><h3>{{ $allStats['menunggu_verifikasi'] }}</h3><p>Menunggu Verifikasi</p></div></div>
  <div class="stat-card"><div class="stat-icon purple"><i class="fas fa-spinner"></i></div><div class="stat-info"><h3>{{ $allStats['dalam_proses'] }}</h3><p>Dalam Proses</p></div></div>
  <div class="stat-card"><div class="stat-icon green"><i class="fas fa-check-circle"></i></div><div class="stat-info"><h3>{{ $allStats['selesai'] }}</h3><p>Selesai</p></div></div>
</div>


<div class="card">
  <form method="GET" action="{{ route('admin.pengaduan.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
    <div class="fg" style="flex:1;min-width:200px;margin-bottom:0">
      <label>Cari</label>
      <input type="text" name="search" class="fc" placeholder="Nama / No. Kasus / Daerah / Judul…" value="{{ request('search') }}">
    </div>
    <div class="fg" style="min-width:200px;margin-bottom:0">
      <label>Status</label>
      <select name="status" class="fc">
        <option value="">— Semua —</option>
        @foreach(['menunggu_verifikasi'=>'Menunggu Verifikasi','diverifikasi'=>'Diverifikasi','dalam_proses'=>'Dalam Proses','telaah'=>'Telaah','audit_investigasi'=>'Audit Investigasi','laporan'=>'Laporan','selesai'=>'Selesai','ditolak'=>'Ditolak'] as $v => $l)
          <option value="{{ $v }}" {{ request('status')===$v ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-red btn-sm" style="height:40px;padding:0 18px"><i class="fas fa-search"></i> Cari</button>
    @if(request('search') || request('status'))
      <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-gray btn-sm" style="height:40px;padding:0 14px"><i class="fas fa-times"></i> Reset</a>
    @endif
  </form>
</div>


<div class="card">
  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>No. Kasus</th>
          <th>Nama</th>
          <th>Daerah</th>{{-- BARU: Kolom Daerah --}}
          <th>Judul Kasus</th>
          <th>Prioritas</th>
          <th>Status</th>
          <th>Tanggal</th>
          <th style="text-align:center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pengaduans as $p)
        <tr>
          <td>{{ $pengaduans->firstItem() + $loop->index }}</td>
          <td><strong style="color:var(--clr-red)">{{ $p->no_kasus }}</strong></td>
          <td>{{ $p->nama_pengadu }}</td>
          <td>{{ $p->daerah ?? '-' }}</td>{{-- BARU: Tampilkan Daerah --}}
          <td style="max-width:180px">{{ Str::limit($p->kasus, 45) }}</td>
          <td><span class="badge" style="background:{{ $p->prioritas_color }}">{{ $p->prioritas_label }}</span></td>
          <td><span class="badge" style="background:{{ $p->status_color }}">{{ $p->status_label }}</span></td>
          <td>{{ $p->created_at->format('d/m/Y') }}</td>
          <td style="text-align:center"><a href="{{ route('admin.pengaduan.show', $p->id) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> Detail</a></td>
        </tr>
        @empty
        <tr><td colspan="9" style="text-align:center;padding:38px;color:var(--clr-g400)"><i class="fas fa-folder-open" style="font-size:1.8rem;display:block;margin-bottom:8px"></i>Tidak ditemukan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>


  @if($pengaduans->hasPages())
    <div class="pag">
      @if(!$pengaduans->onFirstPage())  <a href="{{ $pengaduans->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a> @endif
      @foreach($pengaduans->getUrlRange(1,$pengaduans->lastPage()) as $pg => $url)
        <a href="{{ $url }}" class="{{ $pengaduans->currentPage()===$pg ? 'active' : '' }}">{{ $pg }}</a>
      @endforeach
      @if($pengaduans->hasMorePages()) <a href="{{ $pengaduans->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a> @endif
    </div>
  @endif
</div>
@endSection