@extends('admin.layout')
@section('title', 'Kriteria')
@section('page_title', 'Manajemen Kriteria Rekomendasi')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Daftar Kriteria</h6>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKriteria">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Kriteria
                </button>
            </div>
            <div class="card-body">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Kriteria</th>
                            <th>Tipe</th>
                            <th>Bobot (%)</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriterias as $k)
                        <tr>
                            <td class="fw-bold">{{ $k->nama_kriteria }}</td>
                            <td>
                                <span class="badge {{ ($k->tipe ?? 'benefit') == 'benefit' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($k->tipe ?? 'benefit') }}
                                </span>
                            </td>
                            <td>{{ $k->bobot }}%</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" data-bs-target="#modalEditKriteria{{ $k->id }}" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form action="{{ route('admin.kriteria.destroy', $k->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(event)" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEditKriteria{{ $k->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content text-dark">
                                    <form action="{{ route('admin.kriteria.update', $k->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kriteria: {{ $k->nama_kriteria }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Nama Kriteria</label>
                                                <input type="text" class="form-control" name="nama_kriteria" value="{{ $k->nama_kriteria }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Tipe Kriteria</label>
                                                <select class="form-select" name="tipe" required>
                                                    <option value="benefit" {{ $k->tipe == 'benefit' ? 'selected' : '' }}>Benefit</option>
                                                    <option value="cost" {{ $k->tipe == 'cost' ? 'selected' : '' }}>Cost</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Bobot (%)</label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control" name="bobot" value="{{ $k->bobot }}" min="1" max="100" required>
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning text-white">Update Kriteria</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-primary text-white p-3 border-0 shadow-sm mb-3">
            <h5><i class="bi bi-info-circle me-2"></i>Info Bobot</h5>
            <p class="small mb-0">Total bobot saat ini: <strong>{{ $kriterias->sum('bobot') }}%</strong></p>
            <p class="small">Pastikan total seluruh bobot kriteria berjumlah 100% agar perhitungan algoritma akurat.</p>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahKriteria" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.kriteria.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kriteria Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kriteria</label>
                        <input type="text" class="form-control" name="nama_kriteria" placeholder="Contoh: Harga" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipe Kriteria</label>
                        <select class="form-select" name="tipe" required>
                            <option value="benefit">Benefit (Semakin tinggi semakin baik)</option>
                            <option value="cost">Cost (Semakin rendah semakin baik)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Bobot (%)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="bobot" min="1" max="100" required>
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Kriteria</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            window.showSuccess("{{ session('success') }}");
        @endif
    });
</script>
@endpush
