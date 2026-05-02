@extends('layouts.main')
@php $layout = 'app'; @endphp
@section('title','Detail – '.$pengaduan->no_kasus)
@section('page_title','Detail Pengaduan (Pimpinan)')
@section('content')

@php
  $steps  = ['menunggu_verifikasi','diverifikasi','dalam_proses','verifikasi_pimpinan','telaah','audit_investigasi','laporan','selesai'];
  $labels = ['Masuk','Verifikasi','Proses','Verif. Pimpinan','Telaah','Audit','Laporan','Selesai'];
  $curIdx = array_search($pengaduan->status, $steps);
  if($curIdx === false) $curIdx = -1;
@endphp

<a href="{{ route('pimpinan.pengaduan.index') }}" class="btn btn-gray btn-sm" style="margin-bottom:16px"><i class="fas fa-arrow-left"></i> Kembali</a>


<div class="card" style="background:linear-gradient(135deg,var(--clr-red),var(--clr-red-dk));color:#fff;padding:24px 26px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div>
    <h1 style="font-family:var(--font-head);font-size:1.3rem">{{ $pengaduan->kasus }}</h1>
    <p style="opacity:.78;font-size:.82rem;margin-top:3px">{{ $pengaduan->no_kasus }}</p>
  </div>
  <span class="badge" style="background:rgba(255,255,255,.22);font-size:.83rem;padding:6px 16px">{{ $pengaduan->status_label }}</span>
</div>


<div class="card" style="padding:24px 14px 12px">
  <div class="stepper">
    @foreach($steps as $i => $st)
      @php $cls = $i < $curIdx ? 'done' : ($i === $curIdx ? 'active' : ''); @endphp
      <div class="step {{ $cls }}">
        <div class="step-circle">@if($i < $curIdx)<i class="fas fa-check"></i>@else{{ $i+1 }}@endif</div>
        <span class="step-label">{{ $labels[$i] }}</span>
      </div>
    @endforeach
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">

  <div>
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-folder-open"></i> Detail</h2></div>
      <dl class="detail-dl">
        <dt>Nama</dt>          <dd>{{ $pengaduan->nama_pengadu }}</dd>
        <dt>KTP</dt>           <dd>{{ $pengaduan->ktp_pengadu }}</dd>
        <dt>Daerah/Tempat</dt> <dd>{{ $pengaduan->daerah ?? '-' }}</dd>
        <dt>Judul</dt>         <dd>{{ $pengaduan->kasus }}</dd>
        <dt>Prioritas</dt>     <dd><span class="badge" style="background:{{ $pengaduan->prioritas_color }}">{{ $pengaduan->prioritas_label }}</span></dd>
        
        {{-- BARU: Tampilkan Staf Penanganan (Multiple) di Pimpinan --}}
        @if($pengaduan->staf_penanganan && is_array($pengaduan->staf_penanganan) && count($pengaduan->staf_penanganan) > 0)
        <dt>Staf Penanganan</dt>
        <dd>
          @foreach($pengaduan->staf_penanganan as $staf)
            <span class="badge" style="background:#3B82F6;margin-right:4px;margin-bottom:4px;display:inline-block">
              <i class="fas fa-user"></i> {{ $staf }}
            </span>
            @if(!$loop->last)<br>@endif
          @endforeach
        </dd>
        @endif
        
        <dt>Tanggal Masuk</dt> <dd>{{ $pengaduan->created_at->format('d M Y, H:i') }}</dd>
        @if($pengaduan->no_proses)      <dt>No. Proses</dt>      <dd>{{ $pengaduan->no_proses }}</dd>      @endif
        @if($pengaduan->no_surat_tugas) <dt>No. Surat Tugas</dt> <dd>{{ $pengaduan->no_surat_tugas }}</dd> @endif
        @if($pengaduan->no_pk)          <dt>No. PK</dt>          <dd>{{ $pengaduan->no_pk }}</dd>          @endif
      </dl>
      <hr class="divider">
      <p class="muted" style="margin-bottom:5px"><strong>Deskripsi</strong></p>
      <p style="color:#444;line-height:1.7">{{ $pengaduan->deskripsi_kasus }}</p>
       @if($pengaduan->file_lampiran)
        <hr class="divider">
        <a href="{{ asset('storage/'.$pengaduan->file_lampiran) }}" target="_blank" class="btn btn-outline btn-sm"><i class="fas fa-paperclip"></i> Lihat Lampiran</a>
      @endif
    </div>

   
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-clock-rotate-left"></i> Riwayat</h2></div>
      @if($pengaduan->catatan_verifikasi)           <p class="muted"><strong>Verifikasi Admin</strong> – {{ $pengaduan->tanggal_verifikasi?->format('d/m/Y')??'-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_verifikasi }}</p> @endif
      @if($pengaduan->catatan_pemrosesan)           <p class="muted"><strong>Pemrosesan</strong> – {{ $pengaduan->tanggal_pemrosesan?->format('d/m/Y')??'-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_pemrosesan }}</p> @endif
      @if($pengaduan->catatan_verifikasi_pimpinan)  <p class="muted"><strong>Verifikasi Pimpinan</strong> – {{ $pengaduan->tanggal_verifikasi_pimpinan?->format('d/m/Y')??'-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_verifikasi_pimpinan }}</p> @endif
      @if($pengaduan->catatan_telaah)               <p class="muted"><strong>Telaah</strong> – {{ $pengaduan->tanggal_telaah?->format('d/m/Y')??'-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_telaah }}</p> @endif
      @if($pengaduan->tlhp)                         <p class="muted"><strong>TLHP</strong></p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->tlhp }}</p> @endif
      @if($pengaduan->catatan_audit)                <p class="muted"><strong>Audit</strong> – {{ $pengaduan->tanggal_audit?->format('d/m/Y')??'-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_audit }}</p> @endif
      @if($pengaduan->laporan_hasil_audit)          <p class="muted"><strong>Laporan</strong> – {{ $pengaduan->tanggal_laporan?->format('d/m/Y')??'-' }}</p><p style="color:#444;margin-bottom:12px;font-weight:500">{{ $pengaduan->laporan_hasil_audit }}</p> @endif
    </div>
  </div>


  <div>

   
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-pen-fancy" style="color:#E67E22"></i> Instruksi Pimpinan</h2></div>
      @if($pengaduan->instruksi_pimpinan)
        <div class="alert alert--info" style="margin-bottom:12px"><i class="fas fa-info-circle"></i><span><strong>Saat ini:</strong> {{ $pengaduan->instruksi_pimpinan }}</span></div>
      @endif
      
      {{-- Nonaktifkan form instruksi jika sudah ditolak --}}
      @if($pengaduan->status !== 'ditolak_pimpinan')
      <form action="{{ route('pimpinan.instruksi', $pengaduan->id) }}" method="POST">
        @csrf
        <div class="fg">
          <label>Tambah / Perbarui</label>
          <textarea name="instruksi" class="fc" placeholder="Instruksi untuk tim admin…" style="min-height:75px">{{ $pengaduan->instruksi_pimpinan }}</textarea>
        </div>
        <button type="submit" class="btn btn-amber"><i class="fas fa-paper-plane"></i> Kirim Instruksi</button>
      </form>
      @else
      <div class="alert alert--error"><i class="fas fa-exclamation-triangle"></i><span>Pengaduan telah ditolak. Tidak dapat menambahkan instruksi.</span></div>
      @endif
    </div>

    {{-- Form Verifikasi Pimpinan: Muncul saat status 'dalam_proses' --}}
    @if($pengaduan->status === 'dalam_proses')
    <div class="card" style="border:2px solid #E67E22">
      <div class="card-head">
        <h2><i class="fas fa-check-circle" style="color:#E67E22"></i> Verifikasi Pimpinan</h2>
        <span class="badge" style="background:#E67E22">Menunggu Verifikasi</span>
      </div>

      <div class="alert alert--info"><i class="fas fa-info-circle"></i><span>Pengaduan dalam tahap pemrosesan dan perlu verifikasi Pimpinan sebelum dilanjutkan ke Telaah.</span></div>

      <form action="{{ route('pimpinan.verifikasi-pimpinan', $pengaduan->id) }}" method="POST" id="formVerifikasi">
        @csrf
        <div class="fg">
          <label>Catatan <span style="color:#E74C3C">*</span></label>
          <textarea name="catatan" id="catatanVerifikasi" class="fc" placeholder="Catatan verifikasi… (wajib diisi jika menolak)" style="min-height:75px"></textarea>
          <small class="muted">Catatan wajib diisi saat menolak pengaduan</small>
        </div>
        <div class="btn-row">
          <button type="submit" name="action" value="approve" class="btn btn-green btn-lg"><i class="fas fa-check"></i> Verifikasi</button>
         
        </div>
      </form>
    </div>

    <script>
      document.getElementById('btnTolak').addEventListener('click', function(e) {
        const catatan = document.getElementById('catatanVerifikasi').value.trim();
        if (catatan === '') {
          e.preventDefault();
          alert('Catatan wajib diisi saat menolak pengaduan!');
          document.getElementById('catatanVerifikasi').focus();
          return false;
        }
        
        if (!confirm('Apakah Anda yakin ingin MENOLAK pengaduan ini? Pengaduan yang ditolak tidak dapat diproses lebih lanjut.')) {
          e.preventDefault();
          return false;
        }
      });
      
      document.getElementById('formVerifikasi').addEventListener('submit', function(e) {
        const action = e.submitter.value;
        if (action === 'approve') {
          if (!confirm('Apakah Anda yakin ingin menyetujui pengaduan ini untuk dilanjutkan ke tahap Telaah?')) {
            e.preventDefault();
            return false;
          }
        }
      });
    </script>
    @endif

    {{-- Status: Diverifikasi Pimpinan (Siap Telaah) --}}
    @if($pengaduan->status === 'verifikasi_pimpinan')
    <div class="card" style="border:2px solid #27AE60">
      <div class="card-head"><h2><i class="fas fa-check-circle" style="color:#27AE60"></i> Telah Diverifikasi</h2><span class="badge" style="background:#27AE60">Diverifikasi</span></div>
      <p style="color:#444">{{ $pengaduan->catatan_verifikasi_pimpinan }}</p>
      <p class="muted mt1">{{ $pengaduan->tanggal_verifikasi_pimpinan?->format('d M Y, H:i') }}</p>
      <div class="alert alert--success" style="margin-top:12px"><i class="fas fa-info-circle"></i><span>Pengaduan telah diverifikasi dan akan dilanjutkan ke tahap Telaah oleh tim admin.</span></div>
    </div>
    @endif

    {{-- Status: Ditolak Pimpinan --}}
    @if($pengaduan->status === 'ditolak_pimpinan')
    <div class="card" style="border:2px solid #E74C3C">
      <div class="card-head"><h2><i class="fas fa-times-circle" style="color:#E74C3C"></i> Ditolak Pimpinan</h2><span class="badge" style="background:#E74C3C">Ditolak</span></div>
      <div class="alert alert--error" style="margin-bottom:12px">
        <i class="fas fa-ban"></i>
        <span><strong>Pengaduan ini telah ditolak dan tidak dapat diproses lebih lanjut.</strong></span>
      </div>
      <p class="muted" style="margin-bottom:5px"><strong>Alasan Penolakan:</strong></p>
      <p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_verifikasi_pimpinan }}</p>
      <p class="muted">Ditolak pada: {{ $pengaduan->tanggal_verifikasi_pimpinan?->format('d M Y, H:i') }}</p>
      @if($pengaduan->tanggal_selesai)
      <p class="muted">Diselesaikan pada: {{ $pengaduan->tanggal_selesai->format('d M Y, H:i') }}</p>
      @endif
    </div>
    @endif

    {{-- Status: Sedang Dalam Proses Lanjutan --}}
    @if(in_array($pengaduan->status, ['telaah', 'audit_investigasi', 'laporan']))
    <div class="card" style="border:2px solid #3B82F6">
      <div class="card-head"><h2><i class="fas fa-spinner" style="color:#3B82F6"></i> Sedang Diproses</h2><span class="badge" style="background:#3B82F6">{{ $pengaduan->status_label }}</span></div>
      <div class="alert alert--info"><i class="fas fa-info-circle"></i><span>Pengaduan sedang dalam tahap {{ $pengaduan->status_label }}.</span></div>
    </div>
    @endif

    {{-- Status: Selesai --}}
    @if($pengaduan->status === 'selesai')
    <div class="card" style="border:2px solid #27AE60">
      <div class="card-head"><h2><i class="fas fa-check-double" style="color:#27AE60"></i> Kasus Selesai</h2><span class="badge" style="background:#27AE60">Selesai</span></div>
      <div class="alert alert--success"><i class="fas fa-check-circle"></i><span>Kasus telah diselesaikan.</span></div>
      @if($pengaduan->tanggal_selesai)
        <p class="muted mt1">Diselesaikan: {{ $pengaduan->tanggal_selesai->format('d M Y, H:i') }}</p>
      @endif
    </div>
    @endif

    {{-- Download Laporan (jika sudah ada laporan dan tidak ditolak) --}}
    @if($pengaduan->laporan_hasil_audit && $pengaduan->status !== 'ditolak_pimpinan')
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-download"></i> Unduh Laporan</h2></div>
      <a href="{{ route('pimpinan.download.laporan', $pengaduan->id) }}" class="btn btn-outline"><i class="fas fa-file-download"></i> Unduh Laporan (.txt)</a>
    </div>
    @endif

  </div>
</div>
@endSection