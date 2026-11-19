<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Armada - Rental Mobil</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="container">

        <h1>Data Armada Rental Mobil</h1>

        <!-- Informasi Pengguna -->
        <div class="user-info">
            <p>
                Selamat datang,
                <strong>{{ auth()->user()->name }}</strong>
                ({{ ucfirst(auth()->user()->role) }})
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>
        </div>

        <!-- Pesan Berhasil -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tombol Tambah Armada khusus Admin -->
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('armada.create') }}" class="btn-tambah">
                + Tambah Armada
            </a>
        @endif

        <br><br>

        <!-- Tabel Armada -->
        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Plat Nomor</th>
                    <th>Merk Mobil</th>
                    <th>Tahun</th>
                    <th>Status</th>

                    @if (auth()->user()->role === 'admin')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody>

                @forelse ($armada as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->plat }}</td>

                        <td>{{ $item->merk }}</td>

                        <td>{{ $item->tahun }}</td>

                        <td>
                            {{ $item->status }}
                        </td>

                        <!-- Aksi khusus Admin -->
                        @if (auth()->user()->role === 'admin')
                            <td>
                                <a
                                    href="{{ route('armada.edit', $item->id_armada) }}"
                                    class="btn-edit"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('armada.destroy', $item->id_armada) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data Armada ini?')"
                                    style="display: inline;"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-hapus">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        @endif

                    </tr>

                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}">
                            Belum ada data Armada.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</body>
</html>
