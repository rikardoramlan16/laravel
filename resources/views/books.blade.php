<div class="content">
    <div class="container-xxl mt-4">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-header bg-primary text-white py-3 rounded-top-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0 fw-bold"> Daftar Buku</h2>
                    <a href="/databuku/form" class="btn btn-light text-primary fw-semibold">
                        + Tambah Buku
                    </a>
                </div>
            </div>

            <div class="card-body bg-light">
                <div class="table-responsive">
                    <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
                        <thead class="table-primary">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Penerbit</th>
                            <th scope="col">Tahun</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Foto</th>
                            <th scope="col">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($buku as $b)
                            <tr>
                                <td class="fw-semibold">{{ $loop->iteration }}</td>
                                <td>{{ $b->judul }}</td>
                                <td>{{ $b->nama_penulis }}</td>
                                <td>{{ $b->nama_penerbit }}</td>
                                <td>{{ $b->tahun }}</td>
                                <td>
                                    <span class="badge bg-success px-3 py-2">{{ $b->stok }}</span>
                                </td>
                                <td>{{ $b->nama_kategori }}</td>
                                <td>
                                    @if($b->foto)
                                        <img src="{{ asset('storage/'.$b->foto) }}" width="80" class="img-thumbnail rounded-3 shadow-sm">
                                    @else
                                        <span class="text-muted fst-italic">Tidak ada</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="/databuku/form/{{ $b->id }}" class="btn btn-sm btn-warning px-3">
                                            Edit
                                        </a>
                                        <a href="/databuku/delete/{{ $b->id }}" class="btn btn-sm btn-danger px-3"
                                           onclick="return confirm('Yakin mau hapus buku ini?')">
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