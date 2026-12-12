@extends('layouts.app')

@section('title', 'Daftar Pelanggan - Sistem Informasi Salon')

@section('content')
    <div class="row align-items-center g-3 mb-4">
        <div class="col-lg-8">
            <h1 class="h3 fw-bold mb-1" style="color: var(--salon-pink-dark);">
                Sistem Informasi Data Pelanggan Salon
            </h1>
            <p class="text-muted mb-0">
                Kelola pencatatan data pelanggan salon dengan rapi, cepat, dan mudah dicari.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('pelanggan.create') }}" class="btn btn-salon px-4 py-2 shadow-sm">
                <i class="bi bi-plus-circle me-1"></i>Tambah Pelanggan
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-lg-3">
            <div class="salon-stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Pelanggan</div>
                    <div class="fs-3 fw-bold" style="color: var(--salon-pink-primary);">{{ $totalPelanggan }}</div>
                </div>
                <span class="badge rounded-pill badge-pink px-3 py-2 fs-6">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
        </div>

        <div class="col-md-8 col-lg-9">
            <div class="salon-card p-3 h-100 d-flex align-items-center">
                <form action="{{ route('pelanggan.index') }}" method="GET" class="w-100">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ $search }}"
                                    class="form-control border-start-0"
                                    placeholder="Cari nama, no. HP, layanan, jenis kelamin, atau alamat..."
                                >
                            </div>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-salon">
                                Cari
                            </button>
                            @if ($search !== '')
                                <a href="{{ route('pelanggan.index') }}" class="btn btn-salon-outline ms-1">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="salon-card overflow-hidden">
        <div class="card-header bg-white border-bottom px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="h6 fw-bold mb-0" style="color: var(--salon-pink-dark);">
                <i class="bi bi-table me-2"></i>Daftar Pelanggan Salon
            </h2>
            @if ($search !== '')
                <span class="badge badge-pink rounded-pill px-3 py-2">
                    Hasil pencarian "{{ $search }}": {{ $pelanggans->total() }} data
                </span>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-salon align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 60px;">No</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Layanan</th>
                        <th>Tanggal Daftar</th>
                        <th class="text-center pe-4" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggans as $pelanggan)
                        <tr>
                            <td class="ps-4 fw-semibold text-muted">
                                {{ $pelanggans->firstItem() + $loop->index }}
                            </td>
                            <td class="fw-semibold">{{ $pelanggan->nama }}</td>
                            <td>
                                @if ($pelanggan->jenis_kelamin === 'Perempuan')
                                    <span class="badge rounded-pill badge-pink px-3 py-1">
                                        Perempuan
                                    </span>
                                @else
                                    <span class="badge rounded-pill badge-blue-soft px-3 py-1">
                                        {{ $pelanggan->jenis_kelamin }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $pelanggan->no_hp }}</td>
                            <td style="min-width: 190px;">{{ $pelanggan->alamat }}</td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1">
                                    {{ $pelanggan->layanan }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                {{ $pelanggan->tanggal_daftar->format('d/m/Y') }}
                            </td>
                            <td class="text-center pe-4 text-nowrap">
                                <a href="{{ route('pelanggan.edit', $pelanggan) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-action="{{ route('pelanggan.destroy', $pelanggan) }}"
                                    data-nama="{{ $pelanggan->nama }}"
                                >
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2" style="color: var(--salon-pink-mid);"></i>
                                @if ($search !== '')
                                    Data pelanggan untuk kata kunci <strong>"{{ $search }}"</strong> tidak ditemukan.
                                @else
                                    Belum ada data pelanggan yang tercatat.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pelanggans->hasPages())
            <div class="card-footer bg-white border-top px-4 py-3 d-flex justify-content-end">
                {{ $pelanggans->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-3">
                    Apakah Anda yakin ingin menghapus data pelanggan <strong id="deleteCustomerName"></strong>? Tindakan ini tidak dapat dibatalkan.
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const action = button.getAttribute('data-action');
            const nama = button.getAttribute('data-nama');

            document.getElementById('deleteForm').setAttribute('action', action);
            document.getElementById('deleteCustomerName').textContent = nama;
        });
    }
</script>
@endpush
