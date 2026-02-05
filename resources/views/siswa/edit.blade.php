<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
  <h3>Edit Data Siswa</h3>

  <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label>NIS</label>
      <input type="text" name="nis" class="form-control" value="{{ $siswa->nis }}">
    </div>

    <div class="mb-3">
      <label>Nama Siswa</label>
      <input type="text" name="nama_siswa" class="form-control" value="{{ $siswa->nama_siswa }}">
    </div>

    <div class="mb-3">
      <label>Jenis Kelamin</label>
      <select name="jenis_kelamin" class="form-control">
        <option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
        <option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Alamat</label>
      <input type="text" name="alamat" class="form-control" value="{{ $siswa->alamat }}">
    </div>

    <div class="mb-3">
      <label>No Telp</label>
      <input type="text" name="no_telp" class="form-control" value="{{ $siswa->no_telp }}">
    </div>

    <div class="mb-3">
      <label>Kelas</label>
      <select name="id_kelas" class="form-control">
        @foreach($kelas as $k)
          <option value="{{ $k->id }}"
            {{ $siswa->id_kelas == $k->id ? 'selected' : '' }}>
            {{ $k->nama_kelas }}
          </option>
        @endforeach
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>

  </form>
</div>

</body>
</html>