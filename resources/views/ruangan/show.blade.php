<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Ruangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color: #f9f9f9;
            color: #333;
        }

        h1 {
            margin-bottom: 30px;
            color: #444;
        }

        .detail-container {
            background-color: #fff;
            border-radius: 10px;
            padding: 25px 30px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }

        .detail-item {
            margin-bottom: 15px;
        }

        .label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 18px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: background-color 0.2s;
        }

        .back-link:hover {
            background-color: #0056b3;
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

    <div class="detail-container">
        <h1>🏢 Detail Ruangan</h1>

        <div class="detail-item"><span class="label">Nama:</span> {{ $ruangan->nama }}</div>
        <div class="detail-item"><span class="label">Lokasi:</span> {{ $ruangan->lokasi }}</div>
        <div class="detail-item"><span class="label">Kapasitas:</span> {{ $ruangan->kapasitas }}</div>
        <div class="detail-item"><span class="label">Status:</span> {{ ucfirst($ruangan->status) }}</div>
        <div class="detail-item"><span class="label">Dibuat pada:</span> {{ $ruangan->created_at }}</div>
        <div class="detail-item"><span class="label">Diperbarui pada:</span> {{ $ruangan->updated_at }}</div>

        <a class="back-link" href="{{ route('ruangan.index') }}">⬅️ Kembali ke daftar ruangan</a>
    </div>
    <div class="footer">&copy; 2025 Teknik Informatika Akademik</div>

</body>
</html>
