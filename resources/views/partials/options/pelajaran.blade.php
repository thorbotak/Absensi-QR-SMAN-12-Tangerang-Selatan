{{-- Daftar mata pelajaran. Parameter: $selected (nilai terpilih, opsional) --}}
@php
   $selected = $selected ?? null;
   $daftarPelajaran = [
      'Kimia', 'Ekonomi', 'Fisika', 'Sejarah Indonesia', 'Biologi', 'Pendidikan Agama Islam',
      'Bahasa Inggris', 'Matematika', 'Sejarah Peminatan', 'Pendidikan Pancasila dan Kewarganegaraan',
      'Sosiologi', 'Geografi', 'Bahasa Jepang', 'Bahasa Arab', 'Prakarya dan Kewirausahaan',
      'Bahasa Indonesia', 'PJOK', 'Sejarah', 'Seni Budaya dan Keterampilan', 'PKWU',
      'Pendidikan Agama Kristen', 'Biologi Lintas Minat', 'Geografi Lintas Minat',
      'Matematika Peminatan', 'Informatika',
   ];
@endphp
@foreach ($daftarPelajaran as $p)
   <option value="{{ $p }}" @selected($selected === $p)>{{ $p }}</option>
@endforeach
