@extends('layouts.main')
@php $layout = 'app'; @endphp
@section('title','Detail – '.$pengaduan->no_kasus)
@section('page_title','Detail Pengaduan')
@section('content')

@php
  // ALUR YANG BENAR: Masuk → Verifikasi Admin → Proses → Verifikasi Pimpinan → Telaah → Audit → Laporan → Selesai
  $steps  = ['menunggu_verifikasi','diverifikasi','dalam_proses','verifikasi_pimpinan','telaah','audit_investigasi','laporan','selesai'];
  $labels = ['Masuk','Verifikasi','Proses','Verif. Pimpinan','Telaah','Audit','Laporan','Selesai'];
  $curIdx = array_search($pengaduan->status, $steps);
  if($curIdx === false) $curIdx = -1;
  
  // KRITIS: Cek apakah pengaduan ditolak - MUST USE STRICT COMPARISON
  $isDitolak = ($pengaduan->status === 'ditolak_pimpinan');
@endphp

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:12px">
  <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-gray btn-sm">
    <i class="fas fa-arrow-left"></i> Kembali
  </a>
  
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <a href="{{ route('admin.pengaduan.edit', $pengaduan->id) }}" class="btn btn-blue btn-sm">
      <i class="fas fa-edit"></i> Edit Data
    </a>
    <button type="button" onclick="confirmDelete()" class="btn btn-red btn-sm">
      <i class="fas fa-trash"></i> Hapus
    </button>
  </div>
</div>

{{-- Form Delete (Hidden) --}}
<form id="deleteForm" action="{{ route('admin.pengaduan.destroy', $pengaduan->id) }}" method="POST" style="display:none">
  @csrf
  @method('DELETE')
</form>

{{-- ALERT BESAR jika pengaduan ditolak --}}
@if($isDitolak)
<div class="alert alert--error" style="margin-bottom:16px;font-size:1.05rem;border:3px solid #E74C3C">
  <i class="fas fa-ban" style="font-size:1.5rem"></i>
  <span>
    <strong style="font-size:1.1rem">⛔ PENGADUAN DITOLAK OLEH PIMPINAN</strong><br>
    Pengaduan ini telah ditolak dan <strong>TIDAK DAPAT DIPROSES LEBIH LANJUT</strong>. 
    Semua form aksi telah dinonaktifkan secara permanen.
  </span>
</div>
@endif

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
      <div class="card-head"><h2><i class="fas fa-id-card"></i> Identitas & Kasus</h2></div>
      <dl class="detail-dl">
        <dt>Nama</dt>          <dd>{{ $pengaduan->nama_pengadu }}</dd>
        <dt>KTP</dt>           <dd>{{ $pengaduan->ktp_pengadu }}</dd>
        <dt>Daerah/Tempat</dt> <dd>{{ $pengaduan->daerah ?? '-' }}</dd>
        <dt>Judul</dt>         <dd>{{ $pengaduan->kasus }}</dd>
        <dt>Prioritas</dt>     <dd><span class="badge" style="background:{{ $pengaduan->prioritas_color }}">{{ $pengaduan->prioritas_label }}</span></dd>
        
        {{-- Tampilkan Staf Penanganan (Multiple) --}}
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
      <p class="muted" style="margin-bottom:5px"><strong>Deskripsi Kasus</strong></p>
      <p style="color:#444;line-height:1.7">{{ $pengaduan->deskripsi_kasus }}</p>
      @if($pengaduan->file_lampiran)
        <hr class="divider">
        <a href="{{ asset('storage/'.$pengaduan->file_lampiran) }}" target="_blank" class="btn btn-outline btn-sm"><i class="fas fa-paperclip"></i> Lihat Lampiran</a>
      @endif
    </div>

    @if($pengaduan->instruksi_pimpinan)
    <div class="card" style="border-left:4px solid #E67E22">
      <div class="card-head"><h2><i class="fas fa-pen-fancy" style="color:#E67E22"></i> Instruksi Pimpinan</h2></div>
      <p style="color:#444">{{ $pengaduan->instruksi_pimpinan }}</p>
    </div>
    @endif

    <div class="card">
      <div class="card-head"><h2><i class="fas fa-clock-rotate-left"></i> Riwayat</h2></div>
      @if($pengaduan->catatan_verifikasi)           <p class="muted"><strong>Verifikasi Admin</strong> – {{ $pengaduan->tanggal_verifikasi?->format('d/m/Y') ?? '-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_verifikasi }}</p> @endif
      @if($pengaduan->catatan_pemrosesan)           <p class="muted"><strong>Pemrosesan</strong> – {{ $pengaduan->tanggal_pemrosesan?->format('d/m/Y') ?? '-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_pemrosesan }}</p> @endif
      @if($pengaduan->catatan_verifikasi_pimpinan)  <p class="muted"><strong>Verifikasi Pimpinan</strong> – {{ $pengaduan->tanggal_verifikasi_pimpinan?->format('d/m/Y') ?? '-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_verifikasi_pimpinan }}</p> @endif
      @if($pengaduan->catatan_telaah)               <p class="muted"><strong>Telaah</strong> – {{ $pengaduan->tanggal_telaah?->format('d/m/Y') ?? '-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_telaah }}</p> @endif
      @if($pengaduan->tlhp)                         <p class="muted"><strong>TLHP</strong></p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->tlhp }}</p> @endif
      @if($pengaduan->catatan_audit)                <p class="muted"><strong>Audit</strong> – {{ $pengaduan->tanggal_audit?->format('d/m/Y') ?? '-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->catatan_audit }}</p> @endif
      
      {{-- Tampilkan File Audit jika ada --}}
      @if($pengaduan->file_audit && is_array($pengaduan->file_audit) && count($pengaduan->file_audit) > 0)
        <hr class="divider">
        <p class="muted"><strong><i class="fas fa-paperclip"></i> File Lampiran Audit ({{ count($pengaduan->file_audit) }})</strong></p>
        <div style="display:flex;flex-direction:column;gap:8px;margin-top:8px">
          @foreach($pengaduan->file_audit as $file)
            <div style="display:flex;align-items:center;justify-content:space-between;background:#f8f9fa;padding:8px 12px;border-radius:6px">
              <a href="{{ asset('storage/'.$file) }}" target="_blank" style="color:#3B82F6;text-decoration:none;flex:1">
                <i class="fas fa-file"></i> {{ basename($file) }}
              </a>
              @if(!$isDitolak)
              <form action="{{ route('admin.pengaduan.delete-file-audit', $pengaduan->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus file ini?')">
                @csrf
                @method('DELETE')
                <input type="hidden" name="file" value="{{ $file }}">
                <button type="submit" class="btn btn-red btn-sm" style="padding:4px 8px;font-size:0.8rem">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
              @endif
            </div>
          @endforeach
        </div>
      @endif
      
      @if($pengaduan->laporan_hasil_audit)          <hr class="divider"><p class="muted"><strong>Laporan</strong> – {{ $pengaduan->tanggal_laporan?->format('d/m/Y') ?? '-' }}</p><p style="color:#444;margin-bottom:12px">{{ $pengaduan->laporan_hasil_audit }}</p> @endif
    </div>
  </div>

  <div>

    {{-- Form Pilih Staf Penanganan - DISABLED jika ditolak --}}
    <div class="card" @if($isDitolak) style="opacity:0.6;pointer-events:none" @endif>
      <div class="card-head">
        <h2><i class="fas fa-user-tie" style="color:#3B82F6"></i> Staf Penanganan</h2>
        @if($isDitolak)<span class="badge" style="background:#E74C3C">Dinonaktifkan</span>@endif
      </div>
      
      @if($pengaduan->staf_penanganan && is_array($pengaduan->staf_penanganan) && count($pengaduan->staf_penanganan) > 0)
        <div class="alert alert--info" style="margin-bottom:12px">
          <i class="fas fa-info-circle"></i>
          <span><strong>Saat ini ({{ count($pengaduan->staf_penanganan) }} orang):</strong><br>
            {{ implode(', ', $pengaduan->staf_penanganan) }}
          </span>
        </div>
      @endif
      
      @if($isDitolak)
        <div class="alert alert--error">
          <i class="fas fa-ban"></i>
          <span><strong>Form Dinonaktifkan!</strong> Pengaduan telah ditolak oleh Pimpinan.</span>
        </div>
      @else
        <form action="{{ route('admin.pengaduan.set-staf', $pengaduan->id) }}" method="POST" id="formStaf">
          @csrf
          <div class="fg">
            <label style="margin-bottom:8px"><strong>Pilih Staf (bisa lebih dari 1):</strong></label>
            <div style="display:flex;flex-direction:column;gap:8px">
              @foreach(\App\Models\Pengaduan::daftarStaf() as $value => $label)
                <label style="display:flex;align-items:center;cursor:pointer;padding:8px;background:#f8f9fa;border-radius:6px;transition:background .2s" onmouseover="this.style.background='#e9ecef'" onmouseout="this.style.background='#f8f9fa'">
                  <input 
                    type="checkbox" 
                    name="staf_penanganan[]" 
                    value="{{ $value }}"
                    {{ is_array($pengaduan->staf_penanganan) && in_array($value, $pengaduan->staf_penanganan) ? 'checked' : '' }}
                    style="margin-right:10px;width:18px;height:18px;cursor:pointer"
                  >
                  <span style="flex:1;font-size:.9rem">{{ $label }}</span>
                </label>
              @endforeach
            </div>
            @error('staf_penanganan')
              <small style="color:#E74C3C;font-size:.85rem;margin-top:6px;display:block">{{ $message }}</small>
            @enderror
          </div>
          <button type="submit" class="btn btn-blue" style="margin-top:12px;width:100%">
            <i class="fas fa-user-check"></i> Tugaskan Staf Terpilih
          </button>
        </form>
      @endif
    </div>

    {{-- Form Prioritas - DISABLED jika ditolak --}}
    <div class="card" @if($isDitolak) style="opacity:0.6;pointer-events:none" @endif>
      <div class="card-head">
        <h2><i class="fas fa-flag"></i> Atur Prioritas</h2>
        @if($isDitolak)<span class="badge" style="background:#E74C3C">Dinonaktifkan</span>@endif
      </div>
      @if($isDitolak)
        <div class="alert alert--error">
          <i class="fas fa-ban"></i>
          <span><strong>Form Dinonaktifkan!</strong> Pengaduan telah ditolak oleh Pimpinan.</span>
        </div>
      @else
        <form action="{{ route('admin.pengaduan.prioritas', $pengaduan->id) }}" method="POST" style="display:flex;gap:8px">
          @csrf
          <select name="prioritas" class="fc" style="flex:1">
            @foreach(['rendah'=>'Rendah','sedang'=>'Sedang','tinggi'=>'Tinggi','sangat_tinggi'=>'Sangat Tinggi'] as $v => $l)
              <option value="{{ $v }}" {{ $pengaduan->prioritas === $v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
          </select>
          <button type="submit" class="btn btn-amber btn-sm"><i class="fas fa-save"></i></button>
        </form>
      @endif
    </div>

    {{-- Verifikasi Admin - HANYA jika status menunggu_verifikasi DAN TIDAK DITOLAK --}}
    @if($pengaduan->status === 'menunggu_verifikasi' && !$isDitolak)
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-shield-check" style="color:#27AE60"></i> Verifikasi Admin</h2></div>
      <form action="{{ route('admin.pengaduan.verifikasi', $pengaduan->id) }}" method="POST">
        @csrf
        <div class="fg"><label>Catatan</label><textarea name="catatan" class="fc" placeholder="Catatan verifikasi…" style="min-height:65px"></textarea></div>
        <div class="btn-row">
          <button type="submit" name="action" value="approve" class="btn btn-green"><i class="fas fa-check"></i> Approve</button>
          <button type="submit" name="action" value="reject"  class="btn btn-red">  <i class="fas fa-times"></i> Tolak</button>
        </div>
      </form>
    </div>
    @endif

    {{-- Pemrosesan - HANYA jika status diverifikasi DAN TIDAK DITOLAK --}}
    @if($pengaduan->status === 'diverifikasi' && !$isDitolak)
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-cogs" style="color:#8E44AD"></i> Pemrosesan</h2></div>
      <form action="{{ route('admin.pengaduan.pemrosesan', $pengaduan->id) }}" method="POST">
        @csrf
        <div class="fg"><label>Catatan</label><textarea name="catatan" class="fc" placeholder="Catatan pemrosesan…" style="min-height:65px"></textarea></div>
        <button type="submit" class="btn btn-red"><i class="fas fa-play"></i> Mulai Pemrosesan</button>
      </form>
    </div>
    @endif

    {{-- INFO: Menunggu Verifikasi Pimpinan - HANYA jika dalam_proses DAN TIDAK DITOLAK --}}
    @if($pengaduan->status === 'dalam_proses' && !$isDitolak)
    <div class="card" style="border:2px solid #E67E22">
      <div class="card-head">
        <h2><i class="fas fa-clock" style="color:#E67E22"></i> Menunggu Verifikasi Pimpinan</h2>
        <span class="badge" style="background:#E67E22">Pending</span>
      </div>
      <div class="alert alert--info"><i class="fas fa-info-circle"></i><span>Pengaduan sedang menunggu verifikasi dari Pimpinan sebelum dapat dilanjutkan ke tahap Telaah.</span></div>
    </div>
    @endif

    {{-- Status: Ditolak Pimpinan - CARD BESAR MERAH --}}
    @if($isDitolak)
    <div class="card" style="border:3px solid #E74C3C;background:#FEE">
      <div class="card-head" style="background:#E74C3C;color:#fff;margin:-1rem -1rem 1rem -1rem;padding:1rem">
        <h2 style="color:#fff"><i class="fas fa-ban"></i> DITOLAK OLEH PIMPINAN</h2>
        <span class="badge" style="background:#8B0000;font-size:1rem">TIDAK DAPAT DIPROSES</span>
      </div>
      <div class="alert alert--error" style="margin-bottom:12px;border:2px solid #E74C3C">
        <i class="fas fa-exclamation-triangle" style="font-size:1.3rem"></i>
        <span style="font-size:1.05rem">
          <strong>PENGADUAN INI TELAH DITOLAK DAN TIDAK DAPAT DIPROSES LEBIH LANJUT.</strong><br>
          Semua form aksi telah dinonaktifkan secara permanen.
        </span>
      </div>
      <p class="muted" style="margin-bottom:5px;font-size:1rem"><strong>📋 Alasan Penolakan:</strong></p>
      <p style="color:#444;margin-bottom:12px;font-size:1.05rem;background:#fff;padding:10px;border-radius:4px;border-left:4px solid #E74C3C">
        {{ $pengaduan->catatan_verifikasi_pimpinan }}
      </p>
      <p class="muted"><strong>📅 Ditolak pada:</strong> {{ $pengaduan->tanggal_verifikasi_pimpinan?->format('d M Y, H:i') }}</p>
      @if($pengaduan->tanggal_selesai)
      <p class="muted"><strong>✅ Diselesaikan pada:</strong> {{ $pengaduan->tanggal_selesai->format('d M Y, H:i') }}</p>
      @endif
    </div>
    @endif
  
    {{-- Telaah - HANYA jika verifikasi_pimpinan DAN TIDAK DITOLAK --}}
    @if($pengaduan->status === 'verifikasi_pimpinan' && !$isDitolak)
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-microscope" style="color:#E74C3C"></i> Telaah</h2></div>
      <div class="alert alert--success" style="margin-bottom:12px"><i class="fas fa-check-circle"></i><span>Pengaduan telah diverifikasi pimpinan, siap untuk telaah.</span></div>
      <form action="{{ route('admin.pengaduan.telaah', $pengaduan->id) }}" method="POST">
        @csrf
        <div class="fg"><label>Catatan Telaah</label><textarea name="catatan" class="fc" placeholder="Hasil telaah…" style="min-height:65px"></textarea></div>
        <button type="submit" class="btn btn-red"><i class="fas fa-search"></i> Mulai Telaah</button>
      </form>
    </div>
    @endif

    {{-- Audit - HANYA jika telaah DAN TIDAK DITOLAK --}}
    @if($pengaduan->status === 'telaah' && !$isDitolak)
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-magnifying-glass-dollar" style="color:#F39C12"></i> Audit Investigasi</h2></div>
      <form action="{{ route('admin.pengaduan.audit', $pengaduan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="fg"><label>TLHP</label><textarea name="tlhp" class="fc" placeholder="Isi TLHP…" style="min-height:65px"></textarea></div>
        <div class="fg"><label>Catatan Audit</label><textarea name="catatan" class="fc" placeholder="Catatan audit…" style="min-height:65px"></textarea></div>
        
        {{-- MULTIPLE FILE UPLOAD --}}
        <div class="fg">
          <label><i class="fas fa-paperclip"></i> Upload File Audit (Multiple)</label>
          <input type="file" name="file_audit[]" class="fc" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
          <small class="muted">Bisa upload lebih dari 1 file. Format: PDF, JPG, PNG, DOC, DOCX, XLS, XLSX (Max: 10MB per file)</small>
        </div>
        
        <button type="submit" class="btn btn-red"><i class="fas fa-magnifying-glass"></i> Mulai Audit</button>
      </form>
    </div>
    @endif

    {{-- Laporan - HANYA jika audit_investigasi DAN TIDAK DITOLAK --}}
    @if($pengaduan->status === 'audit_investigasi' && !$isDitolak)
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-file-invoice" style="color:#27AE60"></i> Laporan Hasil Audit</h2></div>
      <form action="{{ route('admin.pengaduan.laporan', $pengaduan->id) }}" method="POST">
        @csrf
        <div class="fg"><label>Laporan <span class="req">*</span></label><textarea name="laporan" class="fc" placeholder="Tulis laporan lengkap…" style="min-height:100px"></textarea></div>
        <button type="submit" class="btn btn-green"><i class="fas fa-file-alt"></i> Simpan Laporan</button>
      </form>
    </div>
    @endif

    {{-- Selesaikan - HANYA jika laporan DAN TIDAK DITOLAK --}}
    @if($pengaduan->status === 'laporan' && !$isDitolak)
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-check-double" style="color:#27AE60"></i> Selesaikan Kasus</h2></div>
      <div class="alert alert--success"><i class="fas fa-info-circle"></i><span>Laporan telah selesai. Klik tombol di bawah untuk menyelesaikan kasus.</span></div>
      <form action="{{ route('admin.selesaikan', $pengaduan->id) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-green btn-lg"><i class="fas fa-check-circle"></i> Tandai Selesai</button>
      </form>
    </div>
    @endif

    {{-- Download - HANYA jika ada laporan DAN TIDAK DITOLAK --}}
    @if(in_array($pengaduan->status, ['laporan','selesai']) && !$isDitolak)
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-download"></i> Unduh / Cetak</h2></div>
      <div class="btn-row">
        <a href="{{ route('admin.pengaduan.download.laporan', $pengaduan->id) }}" class="btn btn-outline btn-sm"><i class="fas fa-file-download"></i> Unduh Laporan</a>
        <a href="{{ route('admin.surat.tugas', $pengaduan->id) }}" target="_blank" class="btn btn-outline btn-sm"><i class="fas fa-print"></i> Surat Tugas</a>
      </div>
    </div>
    @endif

  </div>
</div>

<script>
function confirmDelete() {
  if (confirm('⚠️ PERINGATAN!\n\nApakah Anda yakin ingin menghapus pengaduan ini?\n\nSemua data termasuk file lampiran akan dihapus secara permanen!\n\nProses ini TIDAK DAPAT DIBATALKAN!')) {
    if (confirm('Konfirmasi sekali lagi: Hapus pengaduan "{{ $pengaduan->no_kasus }}"?')) {
      document.getElementById('deleteForm').submit();
    }
  }
}
</script>

@endsection