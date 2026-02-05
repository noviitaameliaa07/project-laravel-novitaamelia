<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Kelas</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @extends('layouts.navbar')

    @section('content')
<div class="container mt-4">

  <h3>Data Kelas</h3>

  <a href="{{ route('kelas.create') }}" class="btn btn-primary mb-3">
    Tambah Kelas
  </a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Kelas</th>
        <th>Jurusan</th>
        <th>Aksi</th>
      </tr>
    </thead>

    <tbody>
      @foreach ($data as $dt)
      <tr>
        <td>{{ $loop->iteration }}</td>

        <!-- TIDAK UBAH DATABASE -->
        <td>{{ $dt->nama_kelas }}</td>
        <td>{{ $dt->jurusan }}</td>

        <td>
          <a href="{{ route('kelas.edit', $dt->id) }}"
             class="btn btn-warning btn-sm">
            Edit
          </a>

          <form action="{{ route('kelas.destroy', $dt->id) }}"
                method="POST"
                style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin hapus?')">
              Hapus
            </button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

</div>
    @endsection
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>