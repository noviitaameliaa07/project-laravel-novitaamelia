<!DOCTYPE html>
<html>
<head>
    <title>Data Kelas & Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">SMKN 1 KAWALI</a>

        <div>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('siswa*') ? 'active' : '' }}"
                       href="{{ route('siswa.index') }}">
                        Data Siswa
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('kelas*') ? 'active' : '' }}"
                       href="{{ route('kelas.index') }}">
                        Data Kelas
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>