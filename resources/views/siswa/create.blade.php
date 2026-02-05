<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

  <h3>Tambah Data Siswa</h3>

  <form action="{{ route('siswa.store') }}" method="POST">
    @csrf

    <div class="mb-3">
      <label>NIS</label>
      <input type="text" name="nis" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Nama Siswa</label>
      <input type="text" name="nama_siswa" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Jenis Kelamin</label>
      <select name="jenis_kelamin" class="form-control" required>
        <option value="">-- Pilih --</option>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Alamat</label>
      <textarea name="alamat" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label>No Telp</label>
      <input type="text" name="no_telp" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Kelas</label>
      <select name="id_kelas" class="form-control" required>
        <option value="">-- Pilih Kelas --</option>
        @foreach ($kelas as $k)
          <option value="{{ $k->id }}">
            {{ $k->nama_kelas }}
          </option>
        @endforeach
      </select>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>

  </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>