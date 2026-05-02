@extends('layouts.main')
@php $layout = 'app'; @endphp
@section('title','Edit Pengaduan – '.$pengaduan->no_kasus)
@section('page_title','Edit Pengaduan')
@section('content')

<a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}" class="btn btn-gray btn-sm" style="margin-bottom:16px">
  <i class="fas fa-arrow-left"></i> Kembali
</a>

<div class="card">
  <div class="card-head">
    <h2><i class="fas fa-edit"></i> Edit Data Pengaduan</h2>
    <span class="badge" style="background:{{ $pengaduan->status_color }}">{{ $pengaduan->status_label }}</span>
  </div>

  <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
      
      <!-- Kolom Kiri -->
      <div>
        <div class="fg">
          <label>Nama Pengadu <span class="req">*</span></label>
          <input type="text" name="nama_pengadu" class="fc @error('nama_pengadu') error @enderror" 
                 value="{{ old('nama_pengadu', $pengaduan->nama_pengadu) }}" required>
          @error('nama_pengadu')
            <small class="error-text">{{ $message }}</small>
          @enderror
        </div>

        <div class="fg">
          <label>Nomor KTP <span class="req">*</span></label>
          <input type="text" name="ktp_pengadu" class="fc @error('ktp_pengadu') error @enderror" 
                 value="{{ old('ktp_pengadu', $pengaduan->ktp_pengadu) }}" required>
          @error('ktp_pengadu')
            <small class="error-text">{{ $message }}</small>
          @enderror
        </div>

        <div class="fg">
          <label>Daerah/Tempat</label>
          <input type="text" name="daerah" class="fc @error('daerah') error @enderror" 
                 value="{{ old('daerah', $pengaduan->daerah) }}">
          @error('daerah')
            <small class="error-text">{{ $message }}</small>
          @enderror
        </div>
      </div>

      <!-- Kolom Kanan -->
      <div>
        <div class="fg">
          <label>Judul Kasus <span class="req">*</span></label>
          <input type="text" name="kasus" class="fc @error('kasus') error @enderror" 
                 value="{{ old('kasus', $pengaduan->kasus) }}" required>
          @error('kasus')
            <small class="error-text">{{ $message }}</small>
          @enderror
        </div>

        <div class="fg">
          <label>File Lampiran</label>
          @if($pengaduan->file_lampiran)
            <div class="alert alert--info" style="margin-bottom:8px">
              <i class="fas fa-file"></i>
              <span>
                File saat ini: <strong>{{ basename($pengaduan->file_lampiran) }}</strong><br>
                <small>Upload file baru untuk mengganti</small>
              </span>
            </div>
          @endif
          <input type="file" name="file_lampiran" class="fc @error('file_lampiran') error @enderror" 
                 accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
          <small class="muted">Format: PDF, JPG, PNG, DOC, DOCX (Max: 10MB)</small>
          @error('file_lampiran')
            <small class="error-text">{{ $message }}</small>
          @enderror
        </div>

        @if($pengaduan->file_lampiran)
        <div style="margin-top:8px">
          <a href="{{ asset('storage/'.$pengaduan->file_lampiran) }}" target="_blank" class="btn btn-outline btn-sm">
            <i class="fas fa-eye"></i> Lihat File Saat Ini
          </a>
        </div>
        @endif
      </div>
    </div>

    <div class="fg">
      <label>Deskripsi Kasus <span class="req">*</span></label>
      <textarea name="deskripsi_kasus" class="fc @error('deskripsi_kasus') error @enderror" 
                rows="6" required>{{ old('deskripsi_kasus', $pengaduan->deskripsi_kasus) }}</textarea>
      @error('deskripsi_kasus')
        <small class="error-text">{{ $message }}</small>
      @enderror
    </div>

    <hr class="divider">

    <div class="alert alert--info">
      <i class="fas fa-info-circle"></i>
      <span>
        <strong>Informasi Tambahan:</strong><br>
        No. Kasus: <strong>{{ $pengaduan->no_kasus }}</strong> | 
        Status: <strong>{{ $pengaduan->status_label }}</strong> | 
        Dibuat: <strong>{{ $pengaduan->created_at->format('d M Y, H:i') }}</strong>
      </span>
    </div>

    <div class="btn-row">
      <button type="submit" class="btn btn-green">
        <i class="fas fa-save"></i> Simpan Perubahan
      </button>
      <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}" class="btn btn-outline">
        <i class="fas fa-times"></i> Batal
      </a>
    </div>
  </form>
</div>

<style>
.error {
  border-color: #E74C3C;
}
.error-text {
  color: #E74C3C;
  font-size: 0.85rem;
  margin-top: 4px;
  display: block;
}
</style>

@endsection