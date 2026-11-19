<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Armada</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

    <h1>Edit Data Armada</h1>

    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('armada.update', $armada->id_armada) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Plat Nomor</label>
        <input type="text" name="plat"
            value="{{ old('plat', $armada->plat) }}"
            maxlength="15" required>

        <label>Merk Kendaraan</label>
        <input type="text" name="merk"
            value="{{ old('merk', $armada->merk) }}"
            maxlength="100" required>

        <label>Tahun</label>
        <input type="number" name="tahun"
            value="{{ old('tahun', $armada->tahun) }}"
            min="1901" max="2155" required>

        <label>Status</label>
        <select name="status" required>
            <option value="Tersedia" {{ old('status', $armada->status) == 'Tersedia' ? 'selected' : '' }}>
                Tersedia
            </option>
            <option value="Disewa" {{ old('status', $armada->status) == 'Disewa' ? 'selected' : '' }}>
                Disewa
            </option>
        </select>

        <button type="submit" class="btn-tambah">
            Update
        </button>

        <a href="{{ route('armada.index') }}" class="btn-kembali">
            Kembali
        </a>
    </form>

</div>

</body>
</html>