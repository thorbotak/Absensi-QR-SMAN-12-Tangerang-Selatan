@extends('layouts.auth')

@section('content')
   @include('partials.flash')

   <form action="/login" method="post">
      @csrf
      <div class="mb-field">
         <label for="email" class="form-label">Email</label>
         <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                placeholder="nama@email.com" value="{{ old('email') }}" required autofocus autocomplete="username">
      </div>
      <div class="mb-field">
         <label for="password" class="form-label">Password</label>
         <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="••••••••" required autocomplete="current-password">
      </div>
      <button class="btn btn-primary w-100 mt-2" type="submit">Login</button>
   </form>

   <p class="auth-footer">Belum punya akun? <a href="/register">Registrasi</a></p>
@endsection
