<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Indo Techno - Daftar Artikel</title>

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

    nav img { height:40px; }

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
        padding: 10px;
    }

    ul { padding: 0; }
    li { list-style: none; margin-bottom: 25px; }

    .card {
        display: flex;
        align-items: flex-start;
        gap: 18px;
        padding: 15px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        border-left: 5px solid #0ea65d;
        transition: 0.25s ease;
    }
    .card:hover {
        transform: translateY(-4px);
        box-shadow:0 6px 14px rgba(0,0,0,0.12);
    }

    .card img {
        width: 150px;
        height: 110px;
        object-fit: cover;
        border-radius: 8px;
        transition: 0.25s;
    }
    .card:hover img {
        transform: scale(1.05);
    }

    .judul {
        font-size: 18px;
        font-weight: 600;
        color: #0ea65d;
        text-decoration: none;
    }
    .judul:hover { text-decoration: underline; }

    .isi {
        margin: 7px 0;
        color: #444;
        line-height: 1.5;
        text-align: justify;
        max-width: 600px;
    }

    small { color: #666; }

    .btn-add {
        display:inline-block;
        padding: 8px 14px;
        background:#0ea65d;
        color:white;
        text-decoration:none;
        border-radius:7px;
        font-weight:600;
        margin-bottom: 18px;
        transition:0.2s;
    }
    .btn-add:hover { background:#0c8d52; }

    /* DARK MODE */
    body.dark { background:#111; color:#eee; }
    body.dark .card { background:#222; border-left-color:#4cd18a; }
    body.dark small { color:#ccc; }
    body.dark .isi { color:#ddd; }
    body.dark nav { background:#0b8b4e; }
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

<a class="btn-add" href="{{ url('indo_techno/tambah') }}">+ Tambah Artikel</a>

<form action="{{ url('indo_techno') }}" method="GET" style="margin-bottom:20px;">
    <input type="text" name="keyword" placeholder="Cari artikel..." value="{{ request('keyword') }}" style="padding:7px;">
    <button type="submit" style="padding:7px 12px;">Cari</button>
    @if(request('keyword'))
        <a href="{{ url('indo_techno') }}">Kembali</a>
    @endif
</form>

@if(count($artikel) == 0)
    <p>Belum ada artikel.</p>
@else
    <ul>
        @foreach($artikel as $id => $a)
        <li>
            <div class="card">

                @if(!empty($a['gambar']))
                    <img src="{{ asset('storage/'.$a['gambar']) }}" alt="Gambar Artikel">
                @endif

                <div>
                    <a class="judul" href="{{ url('indo_techno/artikel/'.$id) }}">{{ $a['judul'] }}</a>
                    <p class="isi">{{ Str::limit($a['isi'], 150) }}</p>
                    <small>{{ $a['kategori'] }} • {{ $a['tanggal'] }}</small><br>
                    <a href="{{ url('indo_techno/edit/'.$id) }}">Edit</a> |
                    <a href="{{ url('indo_techno/hapus/'.$id) }}" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </div>

            </div>
        </li>
        @endforeach
    </ul>
@endif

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
