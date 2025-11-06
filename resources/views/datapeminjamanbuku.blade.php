<div class="content">
    <div class="container-xxl mt-4">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-header bg-primary text-white py-3 rounded-top-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0 fw-bold">Data Buku Dipinjam</h2>
                    <a href="/peminjaman/form" class="btn btn-light text-primary fw-semibold">
                        + Tambah Peminjaman
                    </a>
                </div>
            </div>

            <div class="card-body bg-light">
                <div class="table-responsive">
                    <table class="table table-hover align-middle bg-white rounded-3 shadow-sm">
                        <thead class="table-primary text-dark">
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Nama User</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php $no = 1; @endphp
                        @foreach($data as $d)
                            <tr>
                                <td class="fw-semibold">{{ $no++ }}</td>
                                <td>{{ $d->judul }}</td>
                                <td>{{ $d->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($d->tanggal_pinjam)->format('d M Y') }}</td>
                                <td>
                                    @if($d->tanggal_kembali)
                                        {{ \Carbon\Carbon::parse($d->tanggal_kembali)->format('d M Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($d->status == 'dipinjam')
                                        <span class="badge bg-warning text-dark px-3 py-2">Dipinjam</span>
                                    @elseif($d->status == 'kembali')
                                        <span class="badge bg-success px-3 py-2">Kembali</span>
                                    @else
                                        <span class="badge bg-secondary px-3 py-2">{{ ucfirst($d->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="/peminjaman/form/{{ $d->id }}" class="btn btn-warning btn-sm px-3">
                                            Edit
                                        </a>
                                        <a href="/peminjaman/hapus/{{ $d->id }}"
                                           class="btn btn-danger btn-sm px-3"
                                           onclick="return confirm('Yakin mau hapus data ini?')">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
