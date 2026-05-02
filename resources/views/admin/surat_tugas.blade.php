<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Surat Tugas – {{ $p->no_surat_tugas ?? $p->no_kasus }}</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'DM Sans',sans-serif;background:#f0f0f0;padding:28px}
.no-print{text-align:center;margin-bottom:18px}
.no-print button{background:#C0392B;color:#fff;border:none;padding:9px 24px;border-radius:7px;font-size:.9rem;cursor:pointer;font-family:inherit}
.no-print button:hover{background:#922B21}

.surat{max-width:680px;margin:0 auto;background:#fff;border-radius:12px;box-shadow:0 4px 18px rgba(0,0,0,.1);padding:48px 44px}

.band{background:linear-gradient(135deg,#922B21,#C0392B);margin:-48px -44px 36px;padding:26px 44px;border-radius:12px 12px 0 0;text-align:center;color:#fff}
.band h1{font-family:'Playfair Display',serif;font-size:1.5rem;letter-spacing:.8px}
.band p{font-size:.76rem;opacity:.7;margin-top:3px}

h2{font-family:'Playfair Display',serif;color:#922B21;text-align:center;font-size:1.08rem;margin-bottom:22px}

table{width:100%;margin-bottom:24px}
td{padding:8px 0;border-bottom:1px solid #eee;font-size:.89rem;vertical-align:top}
td:first-child{width:185px;font-weight:600;color:#718096}
td:nth-child(2){width:18px;color:#718096}
td:nth-child(3){color:#2D3748}

.isi-box{background:#FBF0EF;border-left:4px solid #C0392B;padding:15px 18px;border-radius:0 8px 8px 0;margin-bottom:22px}
.isi-box .lbl{font-size:.74rem;font-weight:600;color:#C0392B;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px}
.isi-box p{font-size:.87rem;color:#444;line-height:1.65}

.isi-box.amber{border-color:#E67E22;background:#FEF5E7} .isi-box.amber .lbl{color:#E67E22}

.ttd-row{display:flex;justify-content:flex-end;margin-top:48px}
.ttd{text-align:center}
.ttd .line{width:180px;height:1px;background:#333;margin:46px auto 7px}
.ttd p{font-size:.79rem;color:#718096}
.ttd .name{font-weight:600;color:#2D3748;font-size:.85rem}

.footer{text-align:center;margin-top:34px;font-size:.72rem;color:#A0AEC0}

@media print{
  body{background:#fff;padding:0}
  .no-print{display:none}
  .surat{box-shadow:none;border-radius:0;padding:40px}
  .band{margin:-40px -40px 32px;border-radius:0}
}
</style>
</head>
<body>

<div class="no-print">
  <button onclick="window.print()"><i class="fas fa-print"></i> &#128440; Cetak Surat Tugas</button>
</div>

<div class="surat">
  <div class="band">
    <h1>SURAT TUGAS</h1>
    <p>Sistem Pengaduan Masyarakat (DUMAS)</p>
  </div>

  <h2>Surat Penugasan Penanganan Pengaduan</h2>

  <table>
    <tr><td>No. Surat Tugas</td><td>:</td><td><strong>{{ $p->no_surat_tugas ?? '-' }}</strong></td></tr>
    <tr><td>No. Kasus</td>       <td>:</td><td>{{ $p->no_kasus }}</td></tr>
    <tr><td>No. Proses</td>      <td>:</td><td>{{ $p->no_proses ?? '-' }}</td></tr>
    <tr><td>Tanggal Surat</td>   <td>:</td><td>{{ ($p->tanggal_pemrosesan ?? $p->created_at)->format('d F Y') }}</td></tr>
  </table>

  <hr style="border:none;border-top:2px solid #eee;margin:22px 0">
  <h2 style="font-size:.95rem;margin-bottom:16px">Data Pengaduan</h2>

  <table>
    <tr><td>Nama Pengadu</td><td>:</td><td>{{ $p->nama_pengadu }}</td></tr>
    <tr><td>NIK / KTP</td>   <td>:</td><td>{{ $p->ktp_pengadu }}</td></tr>
    <tr><td>Judul Kasus</td> <td>:</td><td>{{ $p->kasus }}</td></tr>
    <tr><td>Prioritas</td>   <td>:</td><td>{{ $p->prioritas_label }}</td></tr>
  </table>

  <div class="isi-box">
    <div class="lbl">Deskripsi Kasus</div>
    <p>{{ $p->deskripsi_kasus }}</p>
  </div>

  @if($p->instruksi_pimpinan)
  <div class="isi-box amber">
    <div class="lbl">Instruksi Pimpinan</div>
    <p>{{ $p->instruksi_pimpinan }}</p>
  </div>
  @endif

  <div class="ttd-row">
    <div class="ttd">
      <p>Pimpinan IRBAN</p>
      <div class="line"></div>
      <p class="name">Pimpinan IRBAN</p>
      <p>NIP: 19850505-PIMP</p>
    </div>
  </div>

  <div class="footer">Dokumen dicetak pada {{ date('d M Y, H:i') }} – Sistem DUMAS</div>
</div>
</body>
</html>
