@extends('layouts.main')

@section('container')
<div class="page-header">
   <div>
      <h1 class="page-title">Daftar Kelas</h1>
      <p class="page-subtitle">Bagikan <strong>ID Kelas</strong> kepada siswa agar mereka dapat bergabung.</p>
   </div>
   <div class="page-actions">
      <a class="btn btn-primary" href="/tambahKelas"><i class="bi bi-plus-lg"></i>Tambah Kelas</a>
   </div>
</div>

@include('partials.flash')

<div class="panel panel-flush">
   <div class="panel-header">
      <h2 class="panel-title">Kelas saya</h2>
   </div>
   <div class="table-wrap">
      <table class="table-app">
         <thead>
            <tr>
               <th class="col-no">No</th>
               <th>ID Kelas</th>
               <th>Mata Pelajaran</th>
               <th>Kelas</th>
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
                  <td>{{ $item->hari }}, {{ str_replace(':', '.', substr($item->waktu, 0, 5)) }}</td>
                  <td>{{ $item->tahun_ajaran }}</td>
                  <td class="col-actions">
                     <a class="btn btn-outline-primary btn-sm" href="{{ route('daftarSiswa', ['id' => base64_encode($item->id)]) }}"><i class="bi bi-table"></i>Rekap</a>
                     <a class="btn btn-outline-primary btn-sm" href="{{ route('editKelas', ['id' => base64_encode($item->id)]) }}"><i class="bi bi-pencil"></i>Edit</a>
                     <a class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')" href="{{ route('hapusKelas', ['id' => base64_encode($item->id)]) }}"><i class="bi bi-trash"></i>Hapus</a>
                  </td>
               </tr>
            @empty
               <tr><td colspan="7" class="empty">Anda belum memiliki kelas. Klik <strong>Tambah Kelas</strong> untuk membuat.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>

<div class="panel panel-flush">
   <div class="panel-header">
      <div>
         <h2 class="panel-title">Semua kelas</h2>
         <p class="panel-desc">Seluruh kelas yang terdaftar di sekolah.</p>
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
            </tr>
         </thead>
         <tbody>
            @forelse ($semuaKelas as $item)
               <tr>
                  <td class="col-no">{{ $loop->iteration }}</td>
                  <td><span class="id-pill">{{ $item->id }}</span></td>
                  <td>{{ $item->pelajaran }}</td>
                  <td>{{ $item->ruang }}</td>
                  <td>{{ $item->guru }}</td>
                  <td>{{ $item->hari }}, {{ str_replace(':', '.', substr($item->waktu, 0, 5)) }}</td>
               </tr>
            @empty
               <tr><td colspan="6" class="empty">Belum ada kelas.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
@endsection
