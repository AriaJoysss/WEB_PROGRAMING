<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Artikel</title>
    <style>
        .container {
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
            font-family: Arial, sans-serif;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 6px 0 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        img {
            max-width: 180px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        button, a.btn {
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
        }
        button {
            background: #007bff;
            border: none;
            color: white;
            cursor: pointer;
        }
        button:hover { background: #0056b3; }
        a.btn { background: #777; color: white; }
        a.btn:hover { background: #555; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Artikel</h2>

    <form action="{{ url('indo_techno/edit/'.$id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Judul Artikel:</label>
        <input type="text" name="judul" value="{{ $artikel['judul'] }}" required>

        <label>Kategori:</label>
        <input type="text" name="kategori" value="{{ $artikel['kategori'] }}" required>

        <label>Isi Artikel:</label>
        <textarea name="isi" rows="6" required>{{ $artikel['isi'] }}</textarea>

        <label>Gambar Saat Ini:</label><br>
        @if(!empty($artikel['gambar']))
            <img src="{{ asset('storage/' . $artikel['gambar']) }}" alt="Gambar Artikel">
        @else
            <p><i>Tidak ada gambar</i></p>
        @endif
        <br>

        <label>Upload Gambar Baru (opsional):</label>
        <input type="file" name="gambar" accept="image/*">

        <button type="submit">Update</button>
        <a href="{{ url('indo_techno') }}" class="btn">Kembali</a>
    </form>
</div>

</body>
</html>
