<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Katalog Buku Laboratorium</title>
</head>
<body>

    <h1>Katalog Buku Laboratorium</h1>

    <p>
        Masuk sebagai {{ auth()->user()->name }}
        ({{ auth()->user()->role }})
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>

    @can('kelola-buku')
        <p>
            <a href="{{ route('buku.create') }}">Tambah Buku</a>
        </p>
    @endcan

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <h2>Pencarian Buku</h2>

    <form method="GET" action="{{ route('buku.index') }}">
        <p>
            <label for="cari">Cari berdasarkan judul:</label><br>
            <input
                type="text"
                id="cari"
                name="cari"
                value="{{ $cari }}"
                maxlength="100"
                placeholder="Masukkan judul buku..."
            >
        </p>

        <p>
            <label for="kategori_id">Pilih kategori:</label><br>
            <select name="kategori_id" id="kategori_id">
                <option value="">Semua Kategori</option>

                @foreach ($kategoris as $kategori)
                    <option
                        value="{{ $kategori->id }}"
                        {{ (string) $kategoriId === (string) $kategori->id ? 'selected' : '' }}
                    >
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>

        <button type="submit">Cari Buku</button>
        <a href="{{ route('buku.index') }}">Reset</a>
    </form>

    <h2>Daftar Buku</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Judul</th>
                <th>Kategori</th>

                @can('kelola-buku')
                    <th>Aksi</th>
                @endcan
            </tr>
        </thead>

        <tbody>
            @forelse ($bukus as $buku)
                <tr>
                    <td>{{ $buku->kode }}</td>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->kategori->nama }}</td>

                    @can('kelola-buku')
                        <td>
                            <a href="{{ route('buku.edit', $buku) }}">
                                Ubah
                            </a>

                            <form method="POST"
                                  action="{{ route('buku.destroy', $buku) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endcan
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 4 : 3 }}">
                        Buku tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
