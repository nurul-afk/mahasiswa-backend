<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Ruangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color: #f9f9f9;
        }

        h1 {
            margin-bottom: 30px;
            color: #444;
        }

        form {
            background-color: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            max-width: 500px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }

        input, select {
            padding: 10px;
            width: 100%;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            margin-top: 25px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #555;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .footer {
        text-align: center;
        margin-top: 40px;
        font-size: 14px;
        color: #666;
    }
    </style>
</head>
<body>

    <h1>✏️ Edit Data Ruangan</h1>

    <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nama">Nama Ruangan:</label>
        <input type="text" name="nama" id="nama" value="{{ $ruangan->nama }}" required>

        <label for="lokasi">Lokasi:</label>
        <input type="text" name="lokasi" id="lokasi" value="{{ $ruangan->lokasi }}" required>

        <label for="kapasitas">Kapasitas:</label>
        <input type="number" name="kapasitas" id="kapasitas" value="{{ $ruangan->kapasitas }}" required>

        <label for="status">Status:</label>
        <select name="status" id="status" required>
            <option value="tersedia" {{ $ruangan->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="tidak" {{ $ruangan->status == 'tidak' ? 'selected' : '' }}>Tidak Tersedia</option>
        </select>

        <button type="submit">💾 Simpan Perubahan</button>
    </form>

    <a class="back-link" href="{{ route('ruangan.index') }}">⬅️ Kembali ke Daftar Ruangan</a>
        <div class="footer">&copy; 2025 Teknik Informatika Akademik</div>
</body>
</html>
