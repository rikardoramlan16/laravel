<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Laporan Peminjaman Buku</h3>
        <div>
            <a href="{{ url('/laporanpeminjaman/print') }}" target="_blank" class="btn btn-outline-secondary me-2">
                Print
            </a>
            <a href="{{ url('/laporanpeminjaman/pdf') }}" class="btn btn-outline-danger me-2">
                PDF
            </a>
            <a href="{{ url('/laporanpeminjaman/excel') }}" class="btn btn-outline-success">
                Excel
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Kategori</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $l)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $l->nama_peminjam }}</td>
                                <td>{{ $l->judul_buku }}</td>
                                <td>{{ $l->kategori ?? '-' }}</td>
                                <td>{{ $l->tanggal_pinjam }}</td>
                                <td>{{ $l->tanggal_kembali ?? '-' }}</td>
                                <td>
                                    @if($l->status == 'Dipinjam')
                                        {{ $l->status }}
                                    @elseif($l->status == 'Dikembalikan')
                                        {{ $l->status }}
                                    @else
                                        {{ $l->status }}
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Tidak ada data peminjaman ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
