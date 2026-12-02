@extends('layouts.main')

@section('container')
@php($u = $user[0])
<div class="page-header">
   <div>
      <h1 class="page-title">Edit User</h1>
      <p class="page-subtitle">Akun {{ $role }} · User ID {{ $u->id }}</p>
   </div>
</div>

@include('partials.flash')

<div class="panel">
   <form method="GET" action="{{ route('updateUser', ['id' => base64_encode($id)]) }}" class="form-grid">
      <label for="nama" class="form-label">Nama</label>
      <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $u->name) }}">

      <label for="email" class="form-label">Email</label>
      <input type="text" class="form-control" id="email" name="email" value="{{ old('email', $u->email) }}">

      <label for="nomor" class="form-label">{{ $role == 'siswa' ? 'NISN' : 'NIP' }}</label>
      <input type="text" class="form-control" id="nomor" name="nomor" value="{{ old('nomor', $u->nomor) }}">

      <label for="password" class="form-label">Password baru</label>
      <div>
         <input type="password" class="form-control" id="password" name="password" placeholder="Isi password baru" autocomplete="new-password">
         <div class="form-hint">Kosongkan jika tidak ingin mengganti password.</div>
      </div>

      <div class="form-actions">
         <button type="submit" class="btn btn-primary">Simpan</button>
         <a class="btn btn-outline-primary" href="/managementUser/{{ $role == 'siswa' ? 'siswa' : 'guru' }}">Batal</a>
      </div>
   </form>
</div>
@endsection
