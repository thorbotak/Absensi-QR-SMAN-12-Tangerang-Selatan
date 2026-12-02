@extends('layouts.auth')

@section('content')
   <p class="text-center fw-semibold mb-3">Registrasi Akun Siswa</p>
   @include('partials.flash')

   <form action="/register" method="post">
      @csrf
      <div class="mb-field">
         <label for="name" class="form-label">Nama lengkap</label>
         <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                placeholder="Nama sesuai data sekolah" value="{{ old('name') }}" required autofocus>
      </div>
      <div class="mb-field">
         <label for="email" class="form-label">Email</label>
         <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                placeholder="nama@email.com" value="{{ old('email') }}" required autocomplete="username">
      </div>
      <div class="mb-field">
         <label for="nomor" class="form-label">NISN</label>
         <input type="text" name="nomor" id="nomor" class="form-control @error('nomor') is-invalid @enderror"
                placeholder="Nomor Induk Siswa Nasional" value="{{ old('nomor') }}" required inputmode="numeric">
      </div>
      <div class="mb-field">
         <label for="password" class="form-label">Password</label>
         <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="Minimal 8 karakter" required autocomplete="new-password">
      </div>
      <div class="mb-field">
         <label for="password2" class="form-label">Konfirmasi password</label>
         <input type="password" name="password2" id="password2" class="form-control"
                placeholder="Ulangi password" required autocomplete="new-password">
      </div>
      <button class="btn btn-primary w-100 mt-2" type="submit">Registrasi</button>
   </form>

   <p class="auth-footer">Sudah punya akun? <a href="/login">Login</a></p>
@endsection
