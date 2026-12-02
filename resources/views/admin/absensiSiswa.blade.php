@extends('layouts.main')

@section('container')
<div class="page-header">
   <div>
      <h1 class="page-title">Absensi Siswa</h1>
      <p class="page-subtitle">Pilih kelas untuk melihat rekap dan memperbaiki absensi siswa, termasuk pertemuan yang sudah lewat.</p>
   </div>
</div>

<div class="toolbar">
   <form method="GET" action="{{ route('absensiSiswa') }}">
      <input name="cari" type="text" class="form-control" placeholder="Cari pelajaran, kelas, atau guru" value="{{ $cari }}" aria-label="Cari kelas">
      <button type="submit" class="btn btn-outline-primary">Cari</button>
   </form>
</div>

@if ($cari !== '')
   <div class="d-flex gap-2 flex-wrap mb-3">
      <span class="chip">Pencarian: “{{ $cari }}” <a href="{{ route('absensiSiswa') }}" title="Hapus pencarian"><i class="bi bi-x-lg"></i></a></span>
   </div>
@endif

<div class="panel panel-flush">
   <div class="panel-header">
      <div>
         <h2 class="panel-title">Semua kelas</h2>
         <p class="panel-desc">Guru hanya dapat mengubah absensi hari ini. Perubahan absensi hari yang sudah lewat dilakukan oleh admin dari halaman ini.</p>
      </div>
   </div>
   <div class="table-wrap">
      <table class="table-app">
         <thead>
            <tr>
               <th class="col-no">No</th>
               <th>ID Kelas</th>
               <th>Mata Pelajaran</th>
               <th>Kelas</th>
               <th>Pengajar</th>
               <th>Jadwal</th>
               <th>Tahun Ajaran</th>
               <th class="col-actions">Aksi</th>
            </tr>
         </thead>
         <tbody>
            @forelse ($kelas as $item)
               <tr>
                  <td class="col-no">{{ $loop->iteration }}</td>
                  <td><span class="id-pill">{{ $item->id }}</span></td>
                  <td><strong>{{ $item->pelajaran }}</strong></td>
                  <td>{{ $item->ruang }}</td>
                  <td>{{ $item->guru }}</td>
                  <td>{{ $item->hari }}, {{ str_replace(':', '.', substr($item->waktu, 0, 5)) }}</td>
                  <td>{{ $item->tahun_ajaran }}</td>
                  <td class="col-actions">
                     <a class="btn btn-outline-primary btn-sm" href="{{ route('daftarSiswa', ['id' => base64_encode($item->id)]) }}"><i class="bi bi-table"></i>Rekap</a>
                  </td>
               </tr>
            @empty
               <tr><td colspan="8" class="empty">{{ $cari !== '' ? 'Tidak ada kelas yang cocok.' : 'Belum ada kelas.' }}</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
@endsection
