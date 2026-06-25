<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Catatan Cute</title>
    <style>
        body {
            font-family: 'Nunito', 'Segoe UI', sans-serif;
            background-color: #fff5f5;
            color: #5c4a4a;
            margin: 0;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .container {
            background-color: #ffffff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(224, 169, 175, 0.3);
            width: 85%;
            max-width: 900px;
            border: 2px solid #f3d5d8;
        }
        h1 {
            color: #b8737b;
            text-align: center;
            margin-bottom: 25px;
            font-size: 28px;
        }
        .btn-tambah {
            display: inline-block;
            background-color: #e0a9af;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(224, 169, 175, 0.2);
        }
        .btn-tambah:hover {
            background-color: #d4969d;
            transform: translateY(-2px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid #f3d5d8;
        }
        th {
            background-color: #f6e1e3;
            color: #8c535a;
            padding: 15px;
            font-weight: bold;
        }
        td {
            padding: 15px;
            text-align: center;
            background-color: #fffdfd;
            border-bottom: 1px solid #fbf2f3;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .badge-kategori {
            background-color: #f5e6e8;
            color: #a6626a;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }
        .btn-edit {
            color: #b8737b;
            text-decoration: none;
            font-weight: bold;
            margin-right: 10px;
        }
        .btn-edit:hover {
            color: #8c535a;
            text-decoration: underline;
        }
        .btn-hapus {
            background-color: #f7e1e3;
            color: #c76d77;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.2s;
        }
        .btn-hapus:hover {
            background-color: #ebd0d3;
            color: #a84e58;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🌷 Daftar Catatan Mahasiswa 🌷</h1>
    <div style="text-align: right;">
        <a href="/catatan/create" class="btn-tambah">Tambah Catatan Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Isi Catatan</th>
                <th>Tanggal</th> <!-- -->
                <th>Kategori</th> <!-- -->
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($catatan as $index => $c)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="font-weight: bold; color: #7d5257;">{{ $c->judul }}</td>
                <td style="text-align: left;">{{ $c->isi }}</td>
                <td style="font-size: 14px; color: #9c8083;">{{ $c->tanggal }}</td> <!-- -->
                <td><span class="badge-kategori">🎀 {{ $c->kategori }}</span></td> <!-- -->
                <td>
                    <!-- -->
                    <a href="/catatan/{{ $c->id }}/edit" class="btn-edit">Edit</a>
                    
                    <form action="/catatan/{{ $c->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus" onclick="return confirm('Yakin mau hapus catatan imut ini? 🥺')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>