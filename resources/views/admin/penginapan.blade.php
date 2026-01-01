@extends('admin.layout')
@section('title', 'Data Penginapan')
@section('page_title', 'Manajemen Data Penginapan')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold">Daftar Penginapan</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPenginapan">
            <i class="bi bi-plus-lg me-1"></i> Tambah Penginapan
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Tipe Kamar</th>
                        <th>Lokasi</th>
                        <th>Harga</th>
                        <th>Rating</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penginapans as $p)
                    <tr>
                        <td class="fw-bold">{{ $p->nama_penginapan }}</td>
                        <td><span class="badge bg-secondary">{{ $p->tipe_kamar }}</span></td>
                        <td>{{ $p->lokasi }}</td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td><i class="bi bi-star-fill text-warning"></i> {{ $p->rating }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted p-4">Data penginapan masih kosong.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addPenginapan" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Form Tambah Penginapan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Penginapan</label>
                            <input type="text" class="form-control" name="nama_penginapan" placeholder="Villa KBF" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tipe Kamar</label>
                            <input type="text" class="form-control" name="tipe_kamar" placeholder="Deluxe/Standard" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Lokasi</label>
                            <input type="text" class="form-control" name="lokasi" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Harga per Malam</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control" id="inputHarga" name="harga_display" placeholder="0" required>

                                <input type="hidden" name="harga" id="hargaAsli">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Fasilitas</label>
                        <textarea class="form-control" name="fasilitas" rows="3" placeholder="AC, Kolam Renang, WiFi..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Rating Awal</label>
                            <input type="number" step="0.1" max="5" class="form-control" name="rating" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Foto Penginapan</label>
                            <input type="file" class="form-control" name="foto">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Penginapan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputHarga = document.getElementById('inputHarga');
        if (inputHarga) {
            inputHarga.addEventListener('keyup', function(e) {
                window.formatRupiah(e);
            });
        }
    });
</script>
@endpush
