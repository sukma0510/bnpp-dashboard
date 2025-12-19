<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | SIKOORDES</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fa;
            margin: 0;
        }

        nav {
            width: 100%;
            background: white;
            padding: 0.75rem 2rem;
            position: fixed;
            top: 0;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        nav a {
            margin-left: 20px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        nav a:hover {
            color: #0d6efd;
        }

        .logo {
            font-weight: 700;
            color: #0d6efd;
        }

        .hero { 
    margin-top: 80px;
    height: 100vh; /* background memenuhi layar */
    padding: 0 20px;

    /* === MENENGAHKAN ELEMEN === */
    display: flex;
    flex-direction: column;
    justify-content: center; /* tengah vertikal */
    align-items: center;     /* tengah horizontal */

    text-align: center;
    background:
        linear-gradient(rgba(0,0,0,0.40), rgba(0,0,0,0.40)),
        url('{{ asset("images/bnpp2.jpg") }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: white;
}

/* === PERBESAR FONT === */
.hero h1 {
    font-size: 60px;     /* ukuran judul */
    font-weight: 700;
}

.hero p {
    font-size: 24px;     /* ukuran teks deskripsi */
    margin-top: 10px;
}

    </style>
</head>
<body>

<nav>
    <a href="#" class="logo">SIKOORDES</a>
    <div>
        <a href="{{ url('/beranda') }}">Beranda</a>
        <a href="{{ url('/cek-koordinat') }}">Cek Koordinat</a>

        @auth
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</nav>

<section class="hero">
    <h1>Sistem Informasi Koordinat Desa</h1>
    <p>Temukan data desa dan informasi koordinat di seluruh wilayah Kalimantan.</p>

    <!-- FIX: sekarang tombol bisa diklik -->
    <a href="{{ route('cek-koordinat') }}" class="btn btn-custom">
        Cek Koordinat
    </a>
</section>

</body>
</html>
