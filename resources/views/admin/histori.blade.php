@extends('admin.layout')
@section('title', 'Histori')
@section('page_title', 'Histori Penggunaan Sistem')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Pengguna</th>
                        <th>Hasil Rekomendasi</th>
                        <th>Nilai Skor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $h)
                    <tr>
                        <td>{{ $h->created_at->format('d M Y, H:i') }}</td>
                        <td>{{ $h->user->name }}</td>
                        <td><span class="badge bg-success">{{ $h->penginapan->nama_penginapan }}</span></td>
                        <td>{{ number_format($h->nilai_rekomendasi, 4) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted p-4">Belum ada aktivitas pencarian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
