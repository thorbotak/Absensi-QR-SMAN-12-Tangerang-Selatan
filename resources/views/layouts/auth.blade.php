<!DOCTYPE html>
<html lang="id">
<head>
   @include('layouts.head')
</head>
<body>
   <main class="auth-page">
      <div class="auth-card">
         <img class="auth-logo" src="{{ asset('admintemplate/img/sman12tangsel.png') }}" alt="Logo SMAN 12 Tangerang Selatan">
         <h1 class="auth-title">Sistem Informasi Absensi Siswa<br>Berbasis QR Code</h1>
         <p class="auth-subtitle">SMA Negeri 12 Tangerang Selatan</p>
         <div class="auth-divider"></div>
         @yield('content')
      </div>
   </main>
   <script src="{{ asset('admintemplate/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
