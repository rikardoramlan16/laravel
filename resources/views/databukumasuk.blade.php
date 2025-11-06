<div class="content">
    <div class="container-xxl mt-4">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-header bg-success text-white py-3 rounded-top-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0 fw-bold">Data Buku Masuk</h2>
                    <a href="/datamasuk/form" class="btn btn-light text-success fw-semibold">
                        + Tambah Data Masuk
                    </a>
                </div>
            </div>

            <div class="card-body bg-light">
                <div class="table-responsive">
                    <table class="table table-hover align-middle bg-white rounded-3 shadow-sm">
                        <thead class="table-success text-dark">
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Judul Buku</th>
                                <th scope="col">Jumlah</th>
                                <th scope="col">Tanggal Masuk</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php $no = 1; @endphp
                        @foreach($data as $d)
                            <tr>
                                <td class="fw-semibold">{{ $no++ }}</td>
                                <td>{{ $d->judul }}</td>
                                <td>
                                    <span class="badge bg-success px-3 py-2">{{ $d->jumlah }}</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($d->tanggal_masuk)->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="/datamasuk/form/{{ $d->id }}" class="btn btn-warning btn-sm px-3">
                                            Edit
                                        </a>
                                        <a href="/datamasuk/hapus/{{ $d->id }}"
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
