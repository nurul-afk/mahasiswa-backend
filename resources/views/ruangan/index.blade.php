<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Ruangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f9f9f9;
            color: #333;
        }

        h1, h2 {
            margin-bottom: 20px;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        form label {
            display: inline-block;
            width: 100px;
            margin-bottom: 10px;
        }

        input, select {
            padding: 8px;
            margin-bottom: 10px;
            width: 200px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button[type="submit"] {
            padding: 8px 16px;
            background-color: #007bff;
            border: none;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f1f1f1;
        }

        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-detail {
            background-color: #28a745;
            color: white;
        }

        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-hapus {
            background-color: #dc3545;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .success {
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .error {
            color: red;
            font-weight: bold;
            margin-bottom: 15px;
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

    <h1>📁 Manajemen Ruangan</h1>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    {{-- Pesan error (contoh untuk error umum seperti CSRF) --}}
    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    {{-- Form Tambah Ruangan --}}
    <form action="{{ route('ruangan.store') }}" method="POST">
        @csrf
        <div>
            <label>Nama:</label>
            <input type="text" name="nama" required>
        </div>
        <div>
            <label>Lokasi:</label>
            <input type="text" name="lokasi" required>
        </div>
        <div>
            <label>Kapasitas:</label>
            <input type="number" name="kapasitas" min="1" required>
        </div>
        <div>
            <label>Status:</label>
            <select name="status" required>
                <option value="">-- Pilih Status --</option>
                <option value="tersedia">Tersedia</option>
                <option value="tidak">Tidak Tersedia</option>
            </select>
        </div>
        <button type="submit">+ Tambah</button>
    </form>

    {{-- Daftar Ruangan --}}
    <h2>📋 Daftar Ruangan</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Lokasi</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th>Dibuat</th>
                <th>Diubah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ruangans as $i => $ruangan)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $ruangan->nama }}</td>
                    <td>{{ $ruangan->lokasi }}</td>
                    <td>{{ $ruangan->kapasitas }}</td>
                    <td>{{ ucfirst($ruangan->status) }}</td>
                    <td>{{ $ruangan->created_at }}</td>
                    <td>{{ $ruangan->updated_at }}</td>
                    <td>
                        <a href="{{ route('ruangan.show', $ruangan->id) }}" class="btn btn-detail">Detail</a>
                        <a href="{{ route('ruangan.edit', $ruangan->id) }}" class="btn btn-edit">Edit</a>

                        <form action="{{ route('ruangan.destroy', $ruangan->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">&copy; 2025 Teknik Informatika Akademik</div>

</body>
</html>
