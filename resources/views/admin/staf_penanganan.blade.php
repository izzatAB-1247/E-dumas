@extends('layouts.main')
@php $layout = 'app'; @endphp
@section('title','Staf Penanganan')
@section('page_title','Staf Penanganan')
@section('content')

{{-- Custom CSS --}}
<style>
/* Override untuk card dengan class nav-card */
.card.nav-card {
  padding: 0;
}

.card.nav-card .sb-nav-label {
  font-size: 0.65rem;
  text-transform: uppercase;
  letter-spacing: 1.3px;
  opacity: 0.5;
  padding: 16px 20px 5px;
  font-weight: 600;
  color: var(--clr-g600);
}

.card.nav-card .nav-link {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 20px;
  color: var(--clr-g600);
  text-decoration: none;
  transition: all 0.2s ease;
  border-left: 3px solid transparent;
  font-size: 0.9rem;
}

.card.nav-card .nav-link:hover {
  background: var(--clr-g100);
  color: var(--clr-red);
  border-left-color: var(--clr-red);
}

.card.nav-card .nav-link.active {
  background: var(--clr-red-pale);
  color: var(--clr-red);
  border-left-color: var(--clr-red);
  font-weight: 600;
}

.card.nav-card .nav-link i {
  width: 17px;
  text-align: center;
  font-size: 0.85rem;
  opacity: 0.7;
}

.card.nav-card .nav-link.active i {
  opacity: 1;
}

/* Modal Styles */
.modal {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.5);
  animation: fadeIn 0.2s ease;
}

.modal.show {
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-content {
  background-color: #fff;
  padding: 0;
  border-radius: 12px;
  width: 90%;
  max-width: 550px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 10px 40px rgba(0,0,0,0.2);
  animation: slideUp 0.3s ease;
}

.modal-header {
  padding: 20px 24px;
  border-bottom: 1px solid #e5e7eb;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.modal-header h3 {
  margin: 0;
  font-size: 1.2rem;
  color: var(--clr-red);
}

.modal-close {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #6b7280;
  padding: 0;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 6px;
  transition: all 0.2s;
}

.modal-close:hover {
  background: #f3f4f6;
  color: #111827;
}

.modal-body {
  padding: 24px;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.status-badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 4px 10px;
  border-radius: 12px;
  font-size: 0.75rem;
  font-weight: 600;
}

.status-badge.active {
  background: #d1fae5;
  color: #065f46;
}

.status-badge.inactive {
  background: #fee2e2;
  color: #991b1b;
}
</style>

{{-- Header dengan Tombol Tambah --}}
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
  <h1 style="margin:0;font-size:1.5rem;color:var(--clr-red)">
    <i class="fas fa-users"></i> Manajemen Staf Penanganan
  </h1>
  <button onclick="openCreateModal()" class="btn btn-red">
    <i class="fas fa-plus"></i> Tambah Staf Baru
  </button>
</div>

{{-- Statistics Cards --}}
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-icon blue">
      <i class="fas fa-users"></i>
    </div>
    <div class="stat-info">
      <h3>{{ count($statsPerStaf) }}</h3>
      <p>Total Staf Aktif</p>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon red">
      <i class="fas fa-clipboard-list"></i>
    </div>
    <div class="stat-info">
      <h3>{{ $totalKasus }}</h3>
      <p>Total Kasus Ditangani</p>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple">
      <i class="fas fa-spinner"></i>
    </div>
    <div class="stat-info">
      <h3>{{ $kasusDalamProses }}</h3>
      <p>Dalam Proses</p>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green">
      <i class="fas fa-check-circle"></i>
    </div>
    <div class="stat-info">
      <h3>{{ $kasusSelesai }}</h3>
      <p>Selesai</p>
    </div>
  </div>
</div>

{{-- Chart Section --}}
<div class="card">
  <div class="card-head">
    <h2><i class="fas fa-chart-bar"></i> Grafik Distribusi Kasus per Staf</h2>
  </div>
  <div style="padding:24px">
    <canvas id="chartStafKasus" style="max-height:350px"></canvas>
  </div>
</div>

<div style="display:grid;grid-template-columns:280px 1fr;gap:18px">
  {{-- Sidebar Filter --}}
  <div>
    <div class="card nav-card">
      <div class="sb-nav-label">Filter Staf</div>
      <a href="{{ route('admin.staf-penanganan') }}" 
         class="nav-link {{ !request('staf') && !request('status') ? 'active' : '' }}">
        <i class="fas fa-list"></i> Semua Kasus
      </a>
      @foreach($allStaf as $staf)
        <a href="{{ route('admin.staf-penanganan') }}?staf={{ urlencode($staf->nama) }}" 
           class="nav-link {{ request('staf') === $staf->nama ? 'active' : '' }}">
          <i class="fas fa-user-tie"></i> {{ Str::limit($staf->nama, 25) }}
        </a>
      @endforeach
      
      <div class="sb-nav-label">Filter Status</div>
      <a href="{{ route('admin.staf-penanganan') }}?status=menunggu_verifikasi" 
         class="nav-link {{ request('status') === 'menunggu_verifikasi' ? 'active' : '' }}">
        <i class="fas fa-hourglass-half"></i> Menunggu Verifikasi
      </a>
      <a href="{{ route('admin.staf-penanganan') }}?status=diverifikasi" 
         class="nav-link {{ request('status') === 'diverifikasi' ? 'active' : '' }}">
        <i class="fas fa-check"></i> Diverifikasi
      </a>
      <a href="{{ route('admin.staf-penanganan') }}?status=dalam_proses" 
         class="nav-link {{ request('status') === 'dalam_proses' ? 'active' : '' }}">
        <i class="fas fa-spinner"></i> Dalam Proses
      </a>
      <a href="{{ route('admin.staf-penanganan') }}?status=verifikasi_pimpinan" 
         class="nav-link {{ request('status') === 'verifikasi_pimpinan' ? 'active' : '' }}">
        <i class="fas fa-user-check"></i> Verif. Pimpinan
      </a>
      <a href="{{ route('admin.staf-penanganan') }}?status=telaah" 
         class="nav-link {{ request('status') === 'telaah' ? 'active' : '' }}">
        <i class="fas fa-microscope"></i> Telaah
      </a>
      <a href="{{ route('admin.staf-penanganan') }}?status=audit_investigasi" 
         class="nav-link {{ request('status') === 'audit_investigasi' ? 'active' : '' }}">
        <i class="fas fa-magnifying-glass"></i> Audit Investigasi
      </a>
      <a href="{{ route('admin.staf-penanganan') }}?status=laporan" 
         class="nav-link {{ request('status') === 'laporan' ? 'active' : '' }}">
        <i class="fas fa-file-alt"></i> Laporan
      </a>
      <a href="{{ route('admin.staf-penanganan') }}?status=selesai" 
         class="nav-link {{ request('status') === 'selesai' ? 'active' : '' }}">
        <i class="fas fa-check-circle"></i> Selesai
      </a>
      <a href="{{ route('admin.staf-penanganan') }}?status=ditolak" 
         class="nav-link {{ request('status') === 'ditolak' ? 'active' : '' }}">
        <i class="fas fa-times-circle"></i> Ditolak
      </a>
      <a href="{{ route('admin.staf-penanganan') }}?status=ditolak_pimpinan" 
         class="nav-link {{ request('status') === 'ditolak_pimpinan' ? 'active' : '' }}">
        <i class="fas fa-ban"></i> Ditolak Pimpinan
      </a>
    </div>
  </div>

  {{-- Main Content --}}
  <div>
    {{-- Detailed Stats per Staf --}}
    <div class="card">
      <div class="card-head">
        <h2><i class="fas fa-user-tie"></i> Daftar Staf Penanganan</h2>
      </div>
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nama Staf</th>
              <th>NIP</th>
              <th>Jabatan</th>
              <th style="text-align:center">Total Kasus</th>
              <th style="text-align:center">Proses</th>
              <th style="text-align:center">Selesai</th>
              <th style="text-align:center">Status</th>
              <th style="text-align:center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($allStaf as $index => $staf)
            @php
              $stat = collect($statsPerStaf)->firstWhere('id', $staf->id);
              $totalKasus = $stat['total'] ?? 0;
              $dalamProses = $stat['dalam_proses'] ?? 0;
              $selesai = $stat['selesai'] ?? 0;
            @endphp
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>
                <strong style="color:var(--clr-red)">
                  <i class="fas fa-user"></i> {{ $staf->nama }}
                </strong>
              </td>
              <td>{{ $staf->nip ?? '-' }}</td>
              <td>{{ $staf->jabatan ?? '-' }}</td>
              <td style="text-align:center">
                <span class="badge" style="background:#3B82F6">{{ $totalKasus }}</span>
              </td>
              <td style="text-align:center">
                <span class="badge" style="background:#8B5CF6">{{ $dalamProses }}</span>
              </td>
              <td style="text-align:center">
                <span class="badge" style="background:#22C55E">{{ $selesai }}</span>
              </td>
              <td style="text-align:center">
                @if($staf->is_active)
                  <span class="status-badge active">
                    <i class="fas fa-check-circle"></i> Aktif
                  </span>
                @else
                  <span class="status-badge inactive">
                    <i class="fas fa-times-circle"></i> Nonaktif
                  </span>
                @endif
              </td>
              <td style="text-align:center">
                <div style="display:flex;gap:4px;justify-content:center">
                  <button onclick="openEditModal({{ $staf->id }}, '{{ $staf->nama }}', '{{ $staf->nip }}', '{{ $staf->jabatan }}', '{{ $staf->email }}', '{{ $staf->telepon }}', {{ $staf->is_active ? 'true' : 'false' }})" 
                          class="btn btn-blue btn-sm" title="Edit">
                    <i class="fas fa-edit"></i>
                  </button>
                  
                  <form action="{{ route('admin.staf.toggle-active', $staf->id) }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-amber btn-sm" title="{{ $staf->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                      <i class="fas fa-{{ $staf->is_active ? 'eye-slash' : 'eye' }}"></i>
                    </button>
                  </form>
                  
                  <form action="{{ route('admin.staf.destroy', $staf->id) }}" method="POST" 
                        onsubmit="return confirm('⚠️ Yakin hapus staf {{ $staf->nama }}?\n\nCatatan: Staf yang masih menangani kasus tidak dapat dihapus.')" 
                        style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-red btn-sm" title="Hapus">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="9" style="text-align:center;padding:38px;color:var(--clr-g400)">
                <i class="fas fa-users-slash" style="font-size:1.8rem;display:block;margin-bottom:8px"></i>
                Belum ada data staf penanganan.
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- Filtered Cases Table --}}
    @if($pengaduans->count() > 0)
    <div class="card">
      <div class="card-head">
        <h2><i class="fas fa-clipboard-list"></i> Daftar Kasus</h2>
        @if(request('staf'))
          <span class="badge" style="background:#3B82F6">
            Filter: {{ request('staf') }}
          </span>
        @endif
      </div>
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>No. Kasus</th>
              <th>Nama Pengadu</th>
              <th>Judul Kasus</th>
              <th>Staf Penanganan</th>
              <th>Prioritas</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th style="text-align:center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pengaduans as $p)
            <tr>
              <td>{{ $pengaduans->firstItem() + $loop->index }}</td>
              <td><strong style="color:var(--clr-red)">{{ $p->no_kasus }}</strong></td>
              <td>{{ $p->nama_pengadu }}</td>
              <td style="max-width:180px">{{ Str::limit($p->kasus, 45) }}</td>
              <td>
                @if($p->staf_penanganan && is_array($p->staf_penanganan))
                  @foreach($p->staf_penanganan as $staf)
                    <span class="badge" style="background:#3B82F6;font-size:.75rem;margin:2px">
                      {{ Str::limit($staf, 20) }}
                    </span>
                    @if(!$loop->last)<br>@endif
                  @endforeach
                @else
                  <span class="muted">-</span>
                @endif
              </td>
              <td>
                <span class="badge" style="background:{{ $p->prioritas_color }}">
                  {{ $p->prioritas_label }}
                </span>
              </td>
              <td>
                <span class="badge" style="background:{{ $p->status_color }}">
                  {{ $p->status_label }}
                </span>
              </td>
              <td>{{ $p->created_at->format('d/m/Y') }}</td>
              <td style="text-align:center">
                <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="btn btn-outline btn-sm">
                  <i class="fas fa-eye"></i> Detail
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      {{-- Pagination --}}
      @if($pengaduans->hasPages())
        <div class="pag">
          @if(!$pengaduans->onFirstPage())
            <a href="{{ $pengaduans->previousPageUrl() }}">
              <i class="fas fa-chevron-left"></i>
            </a>
          @endif
          @foreach($pengaduans->getUrlRange(1, $pengaduans->lastPage()) as $pg => $url)
            <a href="{{ $url }}" class="{{ $pengaduans->currentPage() === $pg ? 'active' : '' }}">
              {{ $pg }}
            </a>
          @endforeach
          @if($pengaduans->hasMorePages())
            <a href="{{ $pengaduans->nextPageUrl() }}">
              <i class="fas fa-chevron-right"></i>
            </a>
          @endif
        </div>
      @endif
    </div>
    @endif
  </div>
</div>

{{-- Modal Create Staf --}}
<div id="createModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3><i class="fas fa-user-plus"></i> Tambah Staf Baru</h3>
      <button class="modal-close" onclick="closeCreateModal()">&times;</button>
    </div>
    <div class="modal-body">
      <form action="{{ route('admin.staf.store') }}" method="POST">
        @csrf
        <div class="fg">
          <label>Nama Lengkap <span class="req">*</span></label>
          <input type="text" name="nama" class="fc" required placeholder="Contoh: Ir. DIDIK WAHYUDI, M.Si">
        </div>
        <div class="fg">
          <label>NIP</label>
          <input type="text" name="nip" class="fc" placeholder="Nomor Induk Pegawai">
        </div>
        <div class="fg">
          <label>Jabatan</label>
          <input type="text" name="jabatan" class="fc" placeholder="Contoh: Auditor Madya">
        </div>
        <div class="fg">
          <label>Email</label>
          <input type="email" name="email" class="fc" placeholder="email@example.com">
        </div>
        <div class="fg">
          <label>Telepon</label>
          <input type="text" name="telepon" class="fc" placeholder="08xx-xxxx-xxxx">
        </div>
        <div class="btn-row" style="margin-top:20px">
          <button type="submit" class="btn btn-green">
            <i class="fas fa-save"></i> Simpan
          </button>
          <button type="button" onclick="closeCreateModal()" class="btn btn-outline">
            <i class="fas fa-times"></i> Batal
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Modal Edit Staf --}}
<div id="editModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3><i class="fas fa-user-edit"></i> Edit Staf</h3>
      <button class="modal-close" onclick="closeEditModal()">&times;</button>
    </div>
    <div class="modal-body">
      <form id="editForm" method="POST">
        @csrf
        @method('PUT')
        <div class="fg">
          <label>Nama Lengkap <span class="req">*</span></label>
          <input type="text" id="edit_nama" name="nama" class="fc" required>
        </div>
        <div class="fg">
          <label>NIP</label>
          <input type="text" id="edit_nip" name="nip" class="fc">
        </div>
        <div class="fg">
          <label>Jabatan</label>
          <input type="text" id="edit_jabatan" name="jabatan" class="fc">
        </div>
        <div class="fg">
          <label>Email</label>
          <input type="email" id="edit_email" name="email" class="fc">
        </div>
        <div class="fg">
          <label>Telepon</label>
          <input type="text" id="edit_telepon" name="telepon" class="fc">
        </div>
        <div class="fg">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
            <input type="checkbox" id="edit_is_active" name="is_active" value="1" style="width:18px;height:18px">
            <span>Status Aktif</span>
          </label>
        </div>
        <div class="btn-row" style="margin-top:20px">
          <button type="submit" class="btn btn-green">
            <i class="fas fa-save"></i> Simpan Perubahan
          </button>
          <button type="button" onclick="closeEditModal()" class="btn btn-outline">
            <i class="fas fa-times"></i> Batal
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Chart.js Script --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Chart
document.addEventListener('DOMContentLoaded', function() {
  const ctx = document.getElementById('chartStafKasus');
  
  if (ctx) {
    const labels = @json(array_column($statsPerStaf, 'nama'));
    const dataTotal = @json(array_column($statsPerStaf, 'total'));
    const dataDalamProses = @json(array_column($statsPerStaf, 'dalam_proses'));
    const dataSelesai = @json(array_column($statsPerStaf, 'selesai'));
    const dataDitolak = @json(array_column($statsPerStaf, 'ditolak'));

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [
          {
            label: 'Total Kasus',
            data: dataTotal,
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 2
          },
          {
            label: 'Dalam Proses',
            data: dataDalamProses,
            backgroundColor: 'rgba(139, 92, 246, 0.8)',
            borderColor: 'rgba(139, 92, 246, 1)',
            borderWidth: 2
          },
          {
            label: 'Selesai',
            data: dataSelesai,
            backgroundColor: 'rgba(34, 197, 94, 0.8)',
            borderColor: 'rgba(34, 197, 94, 1)',
            borderWidth: 2
          },
          {
            label: 'Ditolak',
            data: dataDitolak,
            backgroundColor: 'rgba(239, 68, 68, 0.8)',
            borderColor: 'rgba(239, 68, 68, 1)',
            borderWidth: 2
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: {
            position: 'top',
            labels: {
              font: { size: 13, family: "'Inter', sans-serif" },
              padding: 15
            }
          },
          title: {
            display: true,
            text: 'Distribusi Kasus per Staf Penanganan',
            font: { size: 16, weight: 'bold', family: "'Inter', sans-serif" },
            padding: { top: 10, bottom: 20 }
          },
          tooltip: {
            backgroundColor: 'rgba(0, 0, 0, 0.8)',
            padding: 12,
            titleFont: { size: 14 },
            bodyFont: { size: 13 },
            callbacks: {
              label: function(context) {
                return context.dataset.label + ': ' + context.parsed.y + ' kasus';
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { stepSize: 1, font: { size: 12 } },
            grid: { color: 'rgba(0, 0, 0, 0.05)' }
          },
          x: {
            ticks: { font: { size: 11 }, maxRotation: 45, minRotation: 0 },
            grid: { display: false }
          }
        }
      }
    });
  }
});

// Modal Functions
function openCreateModal() {
  document.getElementById('createModal').classList.add('show');
}

function closeCreateModal() {
  document.getElementById('createModal').classList.remove('show');
}

function openEditModal(id, nama, nip, jabatan, email, telepon, isActive) {
  document.getElementById('editForm').action = `/admin/staf/${id}`;
  document.getElementById('edit_nama').value = nama || '';
  document.getElementById('edit_nip').value = nip || '';
  document.getElementById('edit_jabatan').value = jabatan || '';
  document.getElementById('edit_email').value = email || '';
  document.getElementById('edit_telepon').value = telepon || '';
  document.getElementById('edit_is_active').checked = isActive;
  document.getElementById('editModal').classList.add('show');
}

function closeEditModal() {
  document.getElementById('editModal').classList.remove('show');
}

// Close modal when clicking outside
window.onclick = function(event) {
  if (event.target.classList.contains('modal')) {
    event.target.classList.remove('show');
  }
}
</script>

@endsection