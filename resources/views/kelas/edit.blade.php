<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Kelas</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

  <h3>Edit Data Kelas</h3>

  <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- NAMA KELAS -->
    <div class="mb-3">
      <label class="form-label">Nama Kelas</label>
      <input type="text"
             name="nama_kelas"
             class="form-control"
             value="{{ $kelas->nama_kelas }}">
    </div>

    <!-- JURUSAN -->
    <div class="mb-3">
      <label class="form-label">Jurusan</label>
      <input type="text"
             name="jurusan"
             class="form-control"
             value="{{ $kelas->jurusan }}">
    </div>

    <button type="submit" class="btn btn-primary">
      Update
    </button>

    <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
      Kembali
    </a>

  </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>