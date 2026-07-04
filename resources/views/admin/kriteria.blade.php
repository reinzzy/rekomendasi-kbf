@extends('admin.layout')
@section('title', 'Kriteria')
@section('page_title', 'Manajemen Kriteria Rekomendasi')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 15px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px);">
            <div class="card-header bg-transparent py-4 d-flex justify-content-between align-items-center border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-list-check me-2 text-primary"></i>Daftar Kriteria KBF</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0">
                        <thead class="table-light" style="background-color: #f8f9fa;">
                            <tr>
                                <th class="ps-4 py-3 text-secondary text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Kriteria</th>
                                <th class="py-3 text-secondary text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Tipe Atribut</th>
                                <th class="py-3 text-secondary text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Bobot Ideal</th>
                                <th class="pe-4 py-3 text-center text-secondary text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kriterias as $k)
                            <tr style="transition: all 0.2s ease;">
                                <td class="ps-4 py-3 fw-bold text-dark">{{ $k->nama_kriteria }}</td>
                                <td class="py-3">
                                    <span class="badge rounded-pill {{ ($k->tipe ?? 'benefit') == 'benefit' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }} px-3 py-2" style="font-weight: 600;">
                                        {{ ucfirst($k->tipe ?? 'benefit') }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-bold fs-5 me-2 text-dark">{{ $k->bobot }}</span>
                                        <span class="text-muted">%</span>
                                    </div>
                                </td>
                                <td class="pe-4 py-3 text-center">
                                    <button class="btn btn-light btn-sm text-primary rounded-circle shadow-sm border" data-bs-toggle="modal" data-bs-target="#modalEditKriteria{{ $k->id }}" title="Sesuaikan Bobot" style="width: 35px; height: 35px;">
                                        <i class="bi bi-sliders"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> <div class="col-md-4">
        @php
            $totalBobot = $kriterias->sum('bobot');
            $isIdeal = $totalBobot == 100;
        @endphp

        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px; background: {{ $isIdeal ? 'linear-gradient(135deg, #0d6efd, #0a58ca)' : 'linear-gradient(135deg, #ffc107, #fd7e14)' }}; color: white;">
            <div class="card-body p-4 text-center">
                <div class="mb-3">
                    <i class="bi {{ $isIdeal ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }}" style="font-size: 3rem; opacity: 0.8;"></i>
                </div>
                <h6 class="text-uppercase fw-bold mb-1" style="letter-spacing: 1px; opacity: 0.9;">Total Bobot Saat Ini</h6>
                <h1 class="display-4 fw-bold mb-3">{{ $totalBobot }}<span class="fs-4">%</span></h1>

                <div class="p-3 rounded bg-white bg-opacity-25" style="backdrop-filter: blur(5px);">
                    <p class="small mb-0 fw-medium">
                        @if($isIdeal)
                            <i class="bi bi-shield-check me-1"></i> Konfigurasi bobot sudah ideal (100%). Algoritma siap berjalan akurat.
                        @else
                            <i class="bi bi-shield-exclamation me-1"></i> Total bobot harus tepat 100%. Mohon sesuaikan kembali angka di tabel.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div> </div> @foreach($kriterias as $k)
<div class="modal fade" id="modalEditKriteria{{ $k->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <form action="{{ route('admin.kriteria.update', $k->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark">Sesuaikan Bobot: <span class="text-primary">{{ $k->nama_kriteria }}</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="alert alert-light border shadow-sm mb-4">
                        <small class="text-muted d-block mb-1">Nama Kriteria:</small>
                        <span class="fw-bold text-dark">{{ $k->nama_kriteria }}</span>
                        <hr class="my-2">
                        <small class="text-muted d-block mb-1">Tipe Atribut:</small>
                        <span class="fw-bold text-dark">{{ ucfirst($k->tipe) }}</span>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Nilai Bobot (%)</label>
                        <div class="input-group input-group-lg shadow-sm" style="border-radius: 10px; overflow: hidden;">
                            <input type="number" class="form-control border-end-0 bg-light" name="bobot" value="{{ $k->bobot }}" min="1" max="100" required>
                            <span class="input-group-text bg-light border-start-0 text-muted">%</span>
                        </div>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i>Masukkan angka antara 1 hingga 100.</div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4 justify-content-between">
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            // Sesuaikan dengan fungsi alert/toast yang Anda gunakan
            window.showSuccess("{{ session('success') }}");
        @endif

        @if(session('warning'))
            alert("{{ session('warning') }}");
        @endif
    });
</script>
@endpush
