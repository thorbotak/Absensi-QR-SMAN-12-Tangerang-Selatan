@extends('layouts.main')

@section('container')
<div class="page-header">
   <div>
      <h1 class="page-title">Registrasi Guru</h1>
      <p class="page-subtitle">Buat akun baru untuk guru.</p>
   </div>
</div>

@include('partials.flash')

<div class="panel">
   <form action="/registerGuru" method="post" class="form-grid">
      @csrf
      <label for="name" class="form-label">Nama lengkap</label>
      <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>

      <label for="email" class="form-label">Email</label>
      <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required>

      <label for="nomor" class="form-label">NIP</label>
      <input type="text" name="nomor" id="nomor" class="form-control @error('nomor') is-invalid @enderror" value="{{ old('nomor') }}" required>

      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">

      <label for="password2" class="form-label">Konfirmasi password</label>
      <input type="password" name="password2" id="password2" class="form-control" required autocomplete="new-password">

      <div class="form-actions">
         <button class="btn btn-primary" type="submit">Registrasi</button>
         <a href="/managementUser/guru" class="btn btn-outline-primary">Batal</a>
      </div>
   </form>
</div>
@endsection
