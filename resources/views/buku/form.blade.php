
<!DOCTYPE html>
<html>
<head>
    <title>Form Buku</title>
</head>
<body>

    <h1>{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}"
          method="POST">

        @csrf

        @if ($buku->exists)
            @method('PUT')
        @endif

        <p>
            <label>Kode Buku:</label><br>
            <input type="text" name="kode"
                   value="{{ old('kode', $buku->kode) }}">
        </p>

        <p>
            <label>Judul Buku:</label><br>
            <input type="text" name="judul"
                   value="{{ old('judul', $buku->judul) }}">
        </p>

        <p>
            <label>Kategori:</label><br>
            <select name="kategori_id">
                <option value="">-- Pilih Kategori --</option>

                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>

        <button type="submit">Simpan</button>
    </form>

    <p>
        <a href="{{ route('buku.index') }}">Kembali ke Daftar Buku</a>
    </p>

    <hr>
</body>
</html>
