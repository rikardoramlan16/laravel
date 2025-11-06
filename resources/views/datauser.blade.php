<div class="container mt-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Data User</h3>
            <a href="/datauser/form" class="btn btn-light btn-sm fw-bold">
                + Tambah User
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped table-bordered align-middle mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Level</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                        <tr>
                            <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark">
                                    {{ $u->nama_level ?? '-' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/datauser/edit/{{ $u->id }}" class="btn btn-warning btn-sm me-1">
                                    Edit
                                </a>
                                <a href="/datauser/delete/{{ $u->id }}"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin mau hapus user ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        @endforeach
                        @if($users->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Tidak ada data user
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
