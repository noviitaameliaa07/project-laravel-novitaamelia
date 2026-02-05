<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@extends('layouts.navbar')

@section('content')
<div class="container mt-4">

  <h3>Data Siswa</h3>

  <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">
    Tambah Siswa
  </a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama Siswa</th>
        <th>Jenis Kelamin</th>
        <th>Alamat</th>
        <th>No Telp</th>
        <th>ID Kelas</th>
        <th>Aksi</th>
      </tr>
    </thead>

    <tbody>
      @foreach ($siswa as $dt)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $dt->nis }}</td>
        <td>{{ $dt->nama_siswa }}</td>
        @if($dt->jenis_kelamin == 'L')
            <td>Laki-laki</td>
        @else
            <td>Perempuan</td>
        @endif
        <td>{{ $dt->alamat }}</td>
        <td>{{ $dt->no_telp }}</td>
        <td>{{ $dt->kelas->nama_kelas ?? '-' }}</td>
      
        <td>
          <a href="{{ route('siswa.edit', $dt->id) }}"
             class="btn btn-warning btn-sm">
            Edit
          </a>

       <form action="{{ route('siswa.destroy', $dt->id) }}"
      method="POST"
      style="display:inline;">
    @csrf
    @method('DELETE')

    <button type="submit"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin hapus data ini?')">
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