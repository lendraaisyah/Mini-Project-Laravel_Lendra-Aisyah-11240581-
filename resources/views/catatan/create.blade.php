<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Catatan Cute</title>
    <style>
        body {
            font-family: 'Nunito', 'Segoe UI', sans-serif;
            background-color: #fff5f5;
            color: #5c4a4a;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }
        .card {
            background-color: #ffffff;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 8px 20px rgba(224, 169, 175, 0.3);
            width: 100%;
            max-width: 500px;
            border: 2px solid #f3d5d8;
        }
        h1 {
            color: #b8737b;
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
        }
        label {
            font-weight: bold;
            color: #7d5257;
            display: block;
            margin-bottom: 8px;
        }
        input[type="text"], input[type="date"], textarea, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #f0dfe1;
            border-radius: 12px;
            box-sizing: border-box;
            font-family: inherit;
            color: #5c4a4a;
            background-color: #fffcfc;
            margin-bottom: 20px;
            transition: border-color 0.3s;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #e0a9af;
            background-color: #ffffff;
        }
        .error-box {
            background-color: #fde8e9;
            color: #c76d77;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #c76d77;
        }
        .error-box ul {
            margin: 0;
            padding-left: 20px;
        }
        .btn-simpan {
            background-color: #e0a9af;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            box-shadow: 0 4px 6px rgba(224, 169, 175, 0.2);
        }
        .btn-simpan:hover {
            background-color: #d4969d;
        }
        .btn-kembali {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #a6626a;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-kembali:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>📝 Tambah Catatan Baru</h1>

    <!-- TUGAS 3: Error Validasi -->
    @if($errors->any())
        <div class="error-box">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/catatan" method="POST">
        @csrf
        <label>Judul Catatan</label>
        <input type="text" name="judul" placeholder="Tulis judul yang menarik..." value="{{ old('judul') }}">

        <label>Isi Catatan</label>
        <textarea name="isi" rows="4" placeholder="Tulis isi catatanmu di sini... (Minimal 10 karakter)">{{ old('isi') }}</textarea>

        <!-- TUGAS 1: Tanggal -->
        <label>Tanggal</label>
        <input type="date" name="tanggal" value="{{ old('tanggal') }}">

        <!-- TUGAS 1: Kategori -->
        <label>Kategori</label>
        <select name="kategori">
            <option value="">-- Pilih Kategori --</option>
            <option value="Akademik" {{ old('kategori') == 'Akademik' ? 'selected' : '' }}>Akademik 📚</option>
            <option value="Tugas" {{ old('kategori') == 'Tugas' ? 'selected' : '' }}>Tugas 📝</option>
            <option value="Pribadi" {{ old('kategori') == 'Pribadi' ? 'selected' : '' }}>Pribadi 👧🏻</option>
        </select>

        <button type="submit" class="btn-simpan">Simpan Catatan</button>
    </form>
    
    <a href="/catatan" class="btn-kembali">◀ Kembali ke Daftar</a>
</div>

</body>
</html>