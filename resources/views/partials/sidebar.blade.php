@php
   $active = $active ?? '';
   $role = auth()->user()->role ?? null;
   $menu = [
      'siswa' => [
         ['url' => '/home',             'icon' => 'bi-house-door',    'label' => 'Home',          'on' => ['home', 'absensi']],
         ['url' => '/daftarKelasSiswa', 'icon' => 'bi-journal-text',  'label' => 'Daftar Kelas',  'on' => ['daftar kelas']],
         ['url' => '/riwayatAbsen',     'icon' => 'bi-clock-history', 'label' => 'Riwayat Absen', 'on' => ['riwayat absen']],
      ],
      'guru' => [
         ['url' => '/home/guru',        'icon' => 'bi-house-door',    'label' => 'Home',          'on' => ['home']],
         ['url' => '/daftarKelas',      'icon' => 'bi-journal-text',  'label' => 'Daftar Kelas',  'on' => ['daftar kelas', 'daftar siswa', 'tambah kelas', 'edit user']],
         ['url' => '/agendaKelas/buat', 'icon' => 'bi-pencil-square', 'label' => 'Agenda Kelas',  'on' => ['agenda kelas']],
      ],
      'admin' => [
         ['url' => '/managementUser/guru', 'icon' => 'bi-people',          'label' => 'Management User', 'on' => ['management user', 'edit user']],
         ['url' => '/registerGuru',        'icon' => 'bi-person-plus',     'label' => 'Registrasi Guru', 'on' => ['register guru']],
         ['url' => '/agendaKelas',         'icon' => 'bi-journal-bookmark','label' => 'Agenda Kelas',    'on' => ['agenda kelas']],
         ['url' => '/absensiSiswa',        'icon' => 'bi-calendar2-check', 'label' => 'Absensi Siswa',   'on' => ['absensi siswa', 'daftar siswa']],
         ['url' => '/absensiGuru',         'icon' => 'bi-clipboard-check', 'label' => 'Absensi Guru',    'on' => ['absensi guru']],
      ],
   ];
@endphp
<aside class="app-sidebar">
   <ul class="nav-side">
      @foreach ($menu[$role] ?? [] as $item)
         <li>
            <a class="nav-link {{ in_array($active, $item['on']) ? 'active' : '' }}" href="{{ $item['url'] }}">
               <i class="bi {{ $item['icon'] }}"></i><span>{{ $item['label'] }}</span>
            </a>
         </li>
      @endforeach
      @auth
         <li class="nav-divider" role="separator"></li>
         <li>
            <form action="/logout" method="post" class="m-0">
               @csrf
               <button type="submit" class="nav-link"><i class="bi bi-box-arrow-left"></i><span>Logout</span></button>
            </form>
         </li>
      @endauth
   </ul>
</aside>
