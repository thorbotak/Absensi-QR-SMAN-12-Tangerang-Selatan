{{-- Kop surat sekolah untuk halaman cetak. Parameter: $judul, $subjudul (opsional) --}}
<div class="kop">
   <img src="{{ asset('admintemplate/img/sman12tangsel.png') }}" alt="Logo SMAN 12 Tangerang Selatan">
   <div class="kop-text">
      <div class="kop-school">SMA NEGERI 12 TANGERANG SELATAN</div>
      <div class="kop-tagline">Sistem Informasi Absensi Siswa Berbasis QR Code</div>
   </div>
</div>
<div class="kop-rule"></div>
<div class="doc-title">
   <h1>{{ $judul }}</h1>
   @isset($subjudul)<p>{{ $subjudul }}</p>@endisset
</div>
