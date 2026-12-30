<!doctype html>
<html lang="en">

<style>
    body {
        background-color: white;
    }

    .navbar {
        background-color: #f1f3f5;
        padding: 12px 20px;
    }

    .navbar-brand {
        font-weight: bold;
        color: #212529;
    }

    .navbar .nav-link {
        color: #555;
    }

    .container {
        margin-top: 20px;
    }

    .btn-solid {
        display: inline-block;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        cursor: pointer;
    }

    .theme-success {
        background-color: #198754;
    }

    .theme-primary {
        background-color: #0d6efd;
    }

    .theme-danger {
        background-color: #dc3545;
    }

    .table {
    width: 90%;
    border-collapse: collapse;
    }

    .table th,
    .table td {
        padding: 8px;
        border-bottom: 1px solid #dee2e6;
        text-align: left;
    }
    h2.text-center {
    text-align: center;
    }
.navbar .container-fluid {
    display: flex;
    align-items: center;
    }

.navbar dialog.drawer {
    display: block;
    position: static;
    margin: 0;
    padding: 0;
    border: none;
    background: transparent;
    max-width: none;
}

.navbar .drawer-body {
    padding: 0;
}

.navbar .nav {
    display: flex;
    flex-direction: row;
    gap: 10px;
    }

.navbar .navbar-toggler {
    display: none;
    }
.navbar-brand {
    margin-right: 20px;
    text-decoration: none;
    }

.navbar .nav-link {
    padding: 8px 12px;
    text-decoration: none;
    }

.navbar .nav {
    gap: 5px;
    }
</style>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <nav class="navbar sm:navbar-expand bg-1 fg-2">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">APOTEK</a>
            <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>
            <dialog class="drawer drawer-end" id="navbarNavAltMarkup" aria-labelledby="navbarNavAltMarkupLabel">
                <div class="drawer-body">
                    <div class="nav nav-pills navbar-nav">
                        <a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a>
                        <a class="nav-link" href="{{ route('obat.index') }}">Obat</a>
                    </div>
                </div>
            </dialog>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert theme-success" role="alert">
                <div class="me-auto">
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error') || session('failed'))
            <div class="alert theme-danger" role="alert">
                <div class="me-auto">
                    <strong>Gagal!</strong> {{ session('error') ?? session('failed') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert theme-danger" role="alert">
                <strong>Gagal!</strong> Periksa kembali input berikut:
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>