{{-- Pesan sesi & validasi. Opsional: $successType ('success' | 'danger' | 'info') --}}
@php($successType = $successType ?? 'success')
@if (session('success'))
   <div class="alert alert-{{ $successType }} alert-dismissible fade show" role="alert">
      <i class="bi {{ $successType == 'danger' ? 'bi-exclamation-circle' : 'bi-check-circle' }}"></i>
      <div>{{ session('success') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
   </div>
@endif
@if (session('error'))
   <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-circle"></i>
      <div>{{ session('error') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
   </div>
@endif
@if (session('loginError'))
   <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-circle"></i>
      <div>{{ session('loginError') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
   </div>
@endif
@if ($errors->any())
   <div class="alert alert-danger" role="alert">
      <i class="bi bi-exclamation-circle"></i>
      <ul>
         @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
         @endforeach
      </ul>
   </div>
@endif
