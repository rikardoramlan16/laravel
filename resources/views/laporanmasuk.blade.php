<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Laporan Buku Masuk</h3>
        <div>
            <a href="{{ url('/laporanmasuk/print') }}" target="_blank" class="btn btn-outline-secondary me-2">
                Print
            </a>
            <a href="{{ url('/laporanmasuk/pdf') }}" class="btn btn-outline-danger me-2">
                PDF
            </a>
            <a href="{{ url('/laporanmasuk/excel') }}" class="btn btn-outline-success">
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
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Tanggal Masuk</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $l)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $l->judul }}</td>
                                <td>{{ $l->nama_penulis }}</td>
                                <td>{{ $l->tanggal_masuk }}</td>
                                <td>{{ $l->jumlah }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    Tidak ada data buku masuk ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
