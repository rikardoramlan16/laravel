<div class="col-md-9 col-lg-10 d-flex justify-content-center align-items-center p-5">
    <div class="card shadow-lg border-0 w-75">
        <div class="card-body text-center p-5">
            @if(Session::has('id'))
                <h1 class="fw-bold mb-4 text-uppercase text-primary">
                    Selamat Datang di Aplikasi Perpustakaan
                </h1>

                @if(Session::get('level') == 1)
                    <div class="p-4 mb-4 rounded bg-danger text-white">
                        <h2 class="fw-bold">ADMIN</h2>
                        <p class="fs-5 mb-0">Anda memiliki akses penuh ke sistem.</p>
                    </div>
                @elseif(Session::get('level') == 2)
                    <div class="p-4 mb-4 rounded bg-warning text-dark">
                        <h2 class="fw-bold">PETUGAS</h2>
                        <p class="fs-5 mb-0">Anda dapat mengelola data dan melayani anggota.</p>
                    </div>
                @elseif(Session::get('level') == 3)
                    <div class="p-4 mb-4 rounded bg-success text-white">
                        <h2 class="fw-bold">ANGGOTA</h2>
                        <p class="fs-5 mb-0">Anda dapat meminjam dan melihat koleksi buku.</p>
                    </div>
                @elseif(Session::get('level') == 4)
                    <div class="p-4 mb-4 rounded bg-success text-white">
                        <h2 class="fw-bold">MANAGER</h2>
                        <p class="fs-5 mb-0">Anda dapat melihat laporan buku.</p>
                    </div>
                @else
                    <div class="p-4 mb-4 rounded bg-secondary text-white">
                        <h2 class="fw-bold">TAMU</h2>
                        <p class="fs-5 mb-0">Anda memiliki akses terbatas.</p>
                    </div>
                @endif

            @else
                <h1 class="fw-bold mb-4 text-uppercase text-primary">
                    Selamat Datang di Aplikasi Perpustakaan
                </h1>
                <p class="fs-5 mb-4">Silakan login terlebih dahulu untuk melanjutkan.</p>
                <a href="/login" class="btn btn-primary px-4 py-2">Login</a>
            @endif
        </div>
    </div>
</div>
