<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>{{ $artikel['judul'] }} - Indo Techno</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: "Poppins", sans-serif;
        background: #eef3ef;
        margin: 0;
        padding: 0;
        transition: .3s;
    }

    nav {
        background: #0ea65d;
        padding: 14px 30px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    nav img { height:35px; }

    nav a {
        color: white;
        text-decoration: none;
        font-weight: 600;
    }
    nav a:hover { text-decoration: underline; }

    #theme-toggle {
        background:none;
        border:none;
        color:white;
        font-size:18px;
        cursor:pointer;
    }

    .container {
        max-width: 900px;
        margin: 35px auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border-left: 6px solid #0ea65d;
        animation: fade .35s ease;
    }

    @keyframes fade {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        color: #0ea65d;
        margin-top: 0;
        font-size: 28px;
        font-weight: 600;
    }

    .info {
        color: #666;
        font-size: 14px;
        margin-bottom: 18px;
    }

    .artikel-img {
        width: 100%;
        border-radius: 12px;
        margin-bottom: 20px;
        object-fit: cover;
        border: 2px solid #cde8d5;
        transition: .25s;
    }
    .artikel-img:hover { transform: scale(1.02); }

    p {
        text-align: justify;
        line-height: 1.75;
        font-size: 16px;
        color: #333;
    }

    .btn {
        display: inline-block;
        margin-top: 25px;
        padding: 10px 18px;
        background: #0ea65d;
        color: white;
        text-decoration: none;
        border-radius: 7px;
        transition: 0.25s ease;
        font-weight: 600;
    }
    .btn:hover { background: #0b8b4e; }

    /* DARK MODE */
    body.dark { background:#111; color:#eee; }
    body.dark .container { background:#222; border-left-color:#4cd18a; }
    body.dark nav { background:#0b8b4e; }
    body.dark .btn { background:#4cd18a; }
    body.dark p { color:#ddd; }
</style>
</head>

<body>

<nav>
    <a href="{{ url('/indo_techno') }}">
        <img src="{{ asset('images/indo_techno.png') }}">
    </a>

    <span style="font-weight:600;">Indo Techno</span>

    <button id="theme-toggle">🌓</button>
</nav>

<div class="container">

    <h1>{{ $artikel['judul'] }}</h1>

    <div class="info">
        Kategori: <strong>{{ $artikel['kategori'] }}</strong> • {{ $artikel['tanggal'] }}
    </div>

    @if(!empty($artikel['gambar']))
        <img src="{{ asset('storage/' . $artikel['gambar']) }}" class="artikel-img">
    @endif

    <p>{{ $artikel['isi'] }}</p>

    <a href="{{ url('/indo_techno') }}" class="btn">Kembali ke Beranda</a>

</div>

<script>
    const toggleBtn = document.getElementById('theme-toggle');
    toggleBtn.onclick = () => {
        document.body.classList.toggle('dark');
        localStorage.setItem("theme", document.body.classList.contains('dark') ? "dark" : "light");
    };
    if(localStorage.getItem("theme") === "dark"){
        document.body.classList.add("dark");
    }
</script>

</body>
</html>
