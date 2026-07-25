@extends('admin.layout')
@section('title', 'Data Penginapan')
@section('page_title', 'Manajemen Data Penginapan')

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 15px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px);">
    <div class="card-header bg-transparent py-4 d-flex justify-content-between align-items-center border-bottom-0">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-building me-2 text-primary"></i>Daftar Penginapan</h5>

        <div class="d-flex gap-2">
            <button class="btn btn-info text-white btn-sm px-3 shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#modalAturKategori">
                <i class="bi bi-ui-checks-grid me-1"></i> Atur Kategori
            </button>
            <a href="{{ route('admin.penginapan.export') }}" class="btn btn-outline-success btn-sm px-3 shadow-sm rounded-pill">
                <i class="bi bi-download me-1"></i> Export Excel
            </a>
            <button class="btn btn-success btn-sm px-3 shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#importExcelModal">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Import Excel
            </button>
            <button class="btn btn-primary btn-sm px-3 shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addPenginapan">
                <i class="bi bi-plus-lg me-1"></i> Tambah Manual
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-4 border-bottom bg-light bg-opacity-50">
            <div class="input-group shadow-sm mb-3 mb-md-0" style="max-width: 400px; border-radius: 12px; overflow: hidden;">
                <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="searchInput" class="form-control border-0 bg-white" placeholder="Cari nama atau lokasi penginapan...">
            </div>

            <div class="d-flex align-items-center shadow-sm bg-white px-3 py-1" style="border-radius: 12px;">
                <label class="text-muted small fw-bold me-2 mb-0 text-nowrap"><i class="bi bi-funnel me-1"></i> Urutkan:</label>
                <select id="sortSelect" class="form-select form-select-sm border-0 shadow-none fw-bold text-dark" style="cursor: pointer;">
                    <option value="default">Default</option>
                    <option value="nama_asc">Nama (A - Z)</option>
                    <option value="nama_desc">Nama (Z - A)</option>
                    <option value="harga_murah">Harga (Termurah)</option>
                    <option value="harga_mahal">Harga (Termahal)</option>
                    <option value="rating_tinggi">Rating (Tertinggi)</option>
                    <option value="rating_rendah">Rating (Terendah)</option>
                </select>
            </div>
        </div>

        <div class="table-responsive" id="tabelPenginapan">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light" style="background-color: #f8f9fa;">
                    <tr>
                        <th class="ps-4 py-3 text-secondary text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Nama</th>
                        <th class="py-3 text-secondary text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Tipe Kamar</th>
                        <th class="py-3 text-secondary text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Lokasi</th>
                        <th class="py-3 text-secondary text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Harga</th>
                        <th class="py-3 text-secondary text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Rating</th>
                        <th class="pe-4 py-3 text-center text-secondary text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($penginapans as $p)
                    <tr class="hotel-row" style="transition: all 0.2s ease;"
                            data-nama="{{ strtolower($p->nama_penginapan) }}"
                            data-harga="{{ $p->harga }}"
                            data-rating="{{ $p->rating }}">

                        <td class="ps-4 py-3 fw-bold text-dark">{{ $p->nama_penginapan }}</td>
                        <td class="py-3">
                            <span class="d-block fw-bold text-secondary mb-1">{{ $p->tipe_kamar }}</span>

                            @if(empty($p->kategori_kamar))
                                <span class="badge bg-light text-muted border rounded-pill px-2 py-1" style="font-size: 0.7rem;">Belum Diatur</span>
                            @elseif($p->kategori_kamar == 'Premium')
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-2 py-1" style="font-size: 0.7rem;"><i class="bi bi-star-fill me-1"></i> Premium</span>
                            @elseif($p->kategori_kamar == 'Menengah')
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill px-2 py-1" style="font-size: 0.7rem;"><i class="bi bi-briefcase-fill me-1"></i> Menengah</span>
                            @elseif($p->kategori_kamar == 'Ekonomis')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-2 py-1" style="font-size: 0.7rem;"><i class="bi bi-wallet2 me-1"></i> Ekonomis</span>
                            @endif
                        </td>
                        <td class="py-3 text-muted">{{ $p->lokasi }}</td>
                        <td class="py-3 fw-bold">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td class="py-3"><i class="bi bi-star-fill text-warning me-1"></i> <span class="fw-bold">{{ $p->rating }}</span></td>
                        <td class="pe-4 py-3 text-center">
                            <button type="button" class="btn btn-light btn-sm text-warning rounded-circle shadow-sm border me-1" data-bs-toggle="modal" data-bs-target="#editPenginapan{{ $p->id }}" title="Edit" style="width: 35px; height: 35px;"><i class="bi bi-pencil"></i></button>
                            <form id="delete-form-{{ $p->id }}" action="{{ route('admin.penginapan.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="konfirmasiHapus({{ $p->id }})" class="btn btn-light btn-sm text-danger rounded-circle shadow-sm border" title="Hapus" style="width: 35px; height: 35px;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            Data penginapan masih kosong.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($penginapans as $p)
<div class="modal fade" id="editPenginapan{{ $p->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <form action="{{ route('admin.penginapan.update', $p->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">Edit Penginapan: {{ $p->nama_penginapan }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 text-start">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Nama Penginapan</label>
                            <input type="text" class="form-control bg-light border-0" name="nama_penginapan" value="{{ $p->nama_penginapan }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Tipe Kamar</label>
                            <input type="text" class="form-control bg-light border-0" name="tipe_kamar" value="{{ $p->tipe_kamar }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Lokasi / Area</label>
                            <input type="text" class="form-control bg-light border-0" name="lokasi" value="{{ $p->lokasi }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Harga per Malam</label>
                            <input type="number" class="form-control bg-light border-0" name="harga" value="{{ $p->harga }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Fasilitas</label>
                        <textarea class="form-control bg-light border-0" name="fasilitas" rows="3">{{ $p->fasilitas }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Rating (1-10)</label>
                            <input type="number" step="0.1" max="10" class="form-control bg-light border-0" name="rating" value="{{ $p->rating }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-white rounded-pill px-4 shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div class="modal fade" id="modalAturKategori" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <form action="{{ route('admin.penginapan.kategori') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-ui-checks-grid text-info me-2"></i>Pengaturan Kategori Kamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="alert alert-light border shadow-sm mb-4">
                        Ceklis kategori yang sesuai untuk setiap tipe kamar. Anda memegang kendali penuh di sini.
                    </div>
                    @php
                        $tipeData = \App\Models\Penginapan::select('tipe_kamar', 'kategori_kamar')->get()->unique('tipe_kamar');
                    @endphp
                    <div class="table-responsive border rounded" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light sticky-top" style="z-index: 1;">
                                <tr>
                                    <th class="ps-3">Nama Tipe Kamar</th>
                                    <th class="text-center text-success"><i class="bi bi-wallet2 me-1"></i> Ekonomis</th>
                                    <th class="text-center text-primary"><i class="bi bi-briefcase-fill me-1"></i> Menengah</th>
                                    <th class="text-center text-warning"><i class="bi bi-star-fill me-1"></i> Premium</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tipeData as $data)
                                @php
                                    $tipe = $data->tipe_kamar;
                                    $currentCats = explode(', ', $data->kategori_kamar ?? '');
                                @endphp
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary">{{ $tipe }}</td>
                                    <td class="text-center">
                                        <input class="form-check-input border-success opsi-kategori" type="checkbox" name="kategori[{{$tipe}}][]" value="Ekonomis" {{ in_array('Ekonomis', $currentCats) ? 'checked' : '' }}>
                                    </td>
                                    <td class="text-center">
                                        <input class="form-check-input border-primary opsi-kategori" type="checkbox" name="kategori[{{$tipe}}][]" value="Menengah" {{ in_array('Menengah', $currentCats) ? 'checked' : '' }}>
                                    </td>
                                    <td class="text-center">
                                        <input class="form-check-input border-warning opsi-kategori" type="checkbox" name="kategori[{{$tipe}}][]" value="Premium" {{ in_array('Premium', $currentCats) ? 'checked' : '' }}>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4 justify-content-between">
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-info text-white px-4 rounded-pill shadow-sm">Simpan Aturan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addPenginapan" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">Form Tambah Penginapan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="alert alert-info border-0 bg-info bg-opacity-10 mb-4">
                        Gunakan tombol <strong>Import Excel</strong> di halaman sebelumnya jika ingin memasukkan banyak data sekaligus secara otomatis.
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Penginapan</label>
                            <input type="text" class="form-control bg-light border-0" name="nama_penginapan" placeholder="Contoh: Villa KBF" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tipe Kamar</label>
                            <input type="text" class="form-control bg-light border-0" name="tipe_kamar" placeholder="Contoh: Deluxe Room" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Lokasi / Area</label>
                            <input type="text" class="form-control bg-light border-0" name="lokasi" placeholder="Contoh: Banjarsari" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Harga per Malam</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">Rp</span>
                                <input type="number" class="form-control bg-light border-0" name="harga" placeholder="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Fasilitas</label>
                        <textarea class="form-control bg-light border-0" name="fasilitas" rows="3" placeholder="Contoh: AC, Kolam Renang, WiFi..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Rating (1-10)</label>
                            <input type="number" step="0.1" max="10" class="form-control bg-light border-0" name="rating" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Foto Penginapan</label>
                            <input type="file" class="form-control bg-light border-0" name="foto">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Manual</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="importExcelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <form action="{{ route('admin.penginapan.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-file-earmark-excel text-success me-2"></i>Import Data Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Pilih File (.xlsx, .csv)</label>
                        <input type="file" class="form-control form-control-lg bg-light" name="file_excel" accept=".xlsx, .xls, .csv" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4 justify-content-between">
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4 rounded-pill shadow-sm"><i class="bi bi-cloud-upload me-2"></i>Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // 1. NOTIFIKASI
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2500,
                customClass: { popup: 'rounded-4 shadow-lg border-0' }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
                customClass: { popup: 'rounded-4 shadow-lg border-0' }
            });
        @endif

        // 2. FORMAT RUPIAH
        const inputHarga = document.getElementById('inputHarga');
        if (inputHarga) {
            inputHarga.addEventListener('keyup', function(e) {
                if (typeof window.formatRupiah === 'function') {
                    window.formatRupiah(e);
                }
            });
        }

        // 3. FITUR PENCARIAN & SORTIR
        const searchInput = document.getElementById('searchInput');
        const sortSelect = document.getElementById('sortSelect');
        const tableBody = document.getElementById('tableBody');

        if (searchInput && sortSelect && tableBody) {
            const rows = Array.from(document.querySelectorAll('.hotel-row'));
            const originalOrder = [...rows];

            searchInput.addEventListener('keyup', function() {
                const filter = this.value.toLowerCase();
                rows.forEach(row => {
                    const textContent = row.textContent.toLowerCase();
                    if (textContent.includes(filter)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            sortSelect.addEventListener('change', function() {
                const sortType = this.value;
                let sortedRows = [...rows];

                if (sortType === 'default') {
                    sortedRows = [...originalOrder];
                } else if (sortType === 'nama_asc') {
                    sortedRows.sort((a, b) => a.dataset.nama.localeCompare(b.dataset.nama));
                } else if (sortType === 'nama_desc') {
                    sortedRows.sort((a, b) => b.dataset.nama.localeCompare(a.dataset.nama));
                } else if (sortType === 'harga_murah') {
                    sortedRows.sort((a, b) => parseFloat(a.dataset.harga) - parseFloat(b.dataset.harga));
                } else if (sortType === 'harga_mahal') {
                    sortedRows.sort((a, b) => parseFloat(b.dataset.harga) - parseFloat(a.dataset.harga));
                } else if (sortType === 'rating_tinggi') {
                    sortedRows.sort((a, b) => parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating));
                } else if (sortType === 'rating_rendah') {
                    sortedRows.sort((a, b) => parseFloat(a.dataset.rating) - parseFloat(b.dataset.rating));
                }

                tableBody.innerHTML = '';
                sortedRows.forEach(row => tableBody.appendChild(row));
            });
        }

        // 4. LOGIKA PEMBATAS CEKLIS KATEGORI (Maksimal 1)
        const semuaCeklisKategori = document.querySelectorAll('.opsi-kategori');

        semuaCeklisKategori.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    const baris = this.closest('tr');
                    baris.querySelectorAll('.opsi-kategori').forEach(checkboxLain => {
                        if (checkboxLain !== this) {
                            checkboxLain.checked = false;
                        }
                    });
                }
            });
        });

    });

    // 5. FUNGSI KONFIRMASI HAPUS
    function konfirmasiHapus(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data penginapan ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-4 shadow-lg border-0' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endpush
