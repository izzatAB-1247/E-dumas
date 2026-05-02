@extends('layouts.main')
@section('title','Buat Pengaduan')
@section('content')


<nav class="pub-nav">
  <div class="pub-nav-logo"><i class="fas fa-shield-halved"></i> DUMAS</div>
  <div class="pub-nav-links">
    <a href="{{ route('pengaduan.create') }}" class="active">Buat Pengaduan</a>
    <a href="{{ route('pengaduan.track.form') }}">Lacak</a>
    @auth
      <form action="{{ route('logout') }}" method="POST" style="margin:0">@csrf
        <button type="submit" class="btn btn-outline btn-sm">Logout</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="btn btn-red btn-sm">Login</a>
    @endauth
  </div>
</nav>

<div class="pub-content">
  
  <div class="card" style="background:linear-gradient(135deg,var(--clr-red),var(--clr-red-dk));color:#fff;padding:28px;margin-bottom:20px">
    <h1 style="font-family:var(--font-head);font-size:1.4rem;margin-bottom:5px"><i class="fas fa-file-alt"></i> Buat Pengaduan Baru</h1>
    <p style="opacity:.82;font-size:.87rem">Isi seluruh formulir dengan data yang akurat dan lengkap.</p>
  </div>

  @if(session('success'))
    <div class="alert alert--ok"><i class="fas fa-check-circle"></i><span>{!! session('success') !!}</span></div>
  @endif
  @if($errors->any())
    <ul class="err-list">
      @foreach($errors->all() as $e)<li><i class="fas fa-exclamation-triangle"></i>{{ $e }}</li>@endforeach
    </ul>
  @endif

  <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

  
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-id-card"></i> Identitas Pengadu</h2></div>
      <div class="form-row">
        <div class="fg">
          <label>Nama Lengkap <span class="req">*</span></label>
          <input type="text" name="nama_pengadu" class="fc" placeholder="Nama lengkap" value="{{ old('nama_pengadu', auth()->check() ? auth()->user()->name : '') }}" required>
        </div>
        <div class="fg">
          <label>Nomor KTP / NIK <span class="req">*</span></label>
          <input type="text" name="ktp_pengadu" class="fc" placeholder="16 digit NIK" value="{{ old('ktp_pengadu') }}" required maxlength="16">
        </div>
      </div>
      {{-- BARU: Input Daerah/Tempat --}}
      <div class="fg">
        <label>Daerah/Tempat Kejadian <span class="req">*</span></label>
        <input type="text" name="daerah" class="fc @error('daerah') is-invalid @enderror" placeholder="Contoh: Surabaya, Jawa Timur" value="{{ old('daerah') }}" required maxlength="255">
        @error('daerah')
          <small style="color:#E74C3C;font-size:.85rem;margin-top:4px;display:block">{{ $message }}</small>
        @enderror
      </div>
    </div>


    <div class="card">
      <div class="card-head"><h2><i class="fas fa-folder-open"></i> Detail Kasus</h2></div>
      <div class="fg">
        <label>Judul Kasus <span class="req">*</span></label>
        <input type="text" name="kasus" class="fc" placeholder="Ringkasan singkat pengaduan" value="{{ old('kasus') }}" required maxlength="255">
      </div>
      <div class="fg">
        <label>Deskripsi Kasus <span class="req">*</span></label>
        <textarea name="deskripsi_kasus" class="fc" placeholder="Ceritakan secara lengkap: waktu, tempat, kronologi kejadian…" required style="min-height:120px">{{ old('deskripsi_kasus') }}</textarea>
      </div>
    </div>

  
    <div class="card">
      <div class="card-head"><h2><i class="fas fa-paperclip"></i> Lampiran Dokumen</h2></div>
      <div class="file-drop" onclick="document.getElementById('fileLampiran').click()">
        <input type="file" name="file_lampiran" id="fileLampiran" accept=".pdf,.jpg,.jpeg,.png">
        <i class="fas fa-cloud-upload-alt"></i>
        <p style="font-weight:600;color:#333">Klik untuk Upload</p>
        <p class="file-name"></p>
        <p>PDF, JPG, PNG — maks 5 MB</p>
      </div>
    </div>

  
    <div class="text-center mt3">
      <button type="submit" class="btn btn-red btn-lg" style="min-width:220px"><i class="fas fa-paper-plane"></i> Kirim Pengaduan</button>
    </div>

    <div class="alert alert--info mt2">
      <i class="fas fa-info-circle"></i>
      <span>Setelah dikirim Anda akan mendapatkan <strong>Nomor Kasus</strong>. Simpan nomor itu untuk melacak status pengaduan.</span>
    </div>
  </form>
</div>
@endSection