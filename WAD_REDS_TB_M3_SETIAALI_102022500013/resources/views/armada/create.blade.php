
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Armada</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

    <h1>Tambah Data Armada</h1>

    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('armada.store') }}" method="POST">
        @csrf

        <label>Plat Nomor</label>
        <input type="text" name="plat"
            value="{{ old('plat') }}"
            maxlength="15" required>

        <label>Merk Kendaraan</label>
        <input type="text" name="merk"
            value="{{ old('merk') }}"
            maxlength="100" required>

        <label>Tahun</label>
        <input type="number" name="tahun"
            value="{{ old('tahun') }}"
            min="1901" max="2155" required>

        <label>Status</label>
        <select name="status" required>
            <option value="">-- Pilih Status --</option>
            <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>
                Tersedia
            </option>
            <option value="Disewa" {{ old('status') == 'Disewa' ? 'selected' : '' }}>
                Disewa
            </option>
        </select>

        <button type="submit" class="btn-tambah">
            Simpan
        </button>

        <a href="{{ route('armada.index') }}" class="btn-kembali">
            Kembali
        </a>
    </form>

</div>

</body>
</html>