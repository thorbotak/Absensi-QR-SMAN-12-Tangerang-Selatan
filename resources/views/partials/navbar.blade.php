@php
   $u = auth()->user();
   $inisial = $u ? collect(preg_split('/\s+/', trim($u->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') : '';
@endphp
<header class="app-topbar">
   <button type="button" class="sidebar-toggle" data-sidebar-toggle aria-label="Buka menu"><i class="bi bi-list"></i></button>
   <a href="/check" class="brand">
      <img src="{{ asset('admintemplate/img/sman12tangsel.png') }}" alt="Logo SMAN 12 Tangerang Selatan">
      <span class="brand-name">Absensi QR</span>
   </a>
   <span class="brand-school">SMAN 12 Tangerang Selatan</span>

   @auth
   <div class="dropdown user-menu">
      <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
         <span class="avatar">{{ $inisial }}</span>
         <span class="d-none d-sm-inline">{{ $u->name }}</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end">
         <li class="dropdown-header">
            <strong>{{ $u->name }}</strong>
            <span class="text-capitalize">{{ $u->role }}</span>
            <span>{{ $u->role == 'siswa' ? 'NISN' : 'NIP' }}: {{ $u->nomor }}</span>
            <span>User ID: {{ $u->id }}</span>
         </li>
         <li><hr class="dropdown-divider"></li>
         <li>
            <form action="/logout" method="post">
               @csrf
               <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
            </form>
         </li>
      </ul>
   </div>
   @endauth
</header>
