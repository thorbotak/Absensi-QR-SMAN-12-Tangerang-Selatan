@extends('layouts.main')

@section('container')
@php($sekarang = \Illuminate\Support\Carbon::now()->addHours(7)->locale('id'))
<div class="page-header">
   <div>
      <h1 class="page-title">Kelas Hari Ini</h1>
      <p class="page-subtitle">{{ $sekarang->translatedFormat('l, j F Y') }}</p>
   </div>
   <div class="page-actions">
      <a href="/agendaKelas/buat" class="btn btn-outline-primary"><i class="bi bi-pencil-square"></i>Isi Agenda Kelas</a>
   </div>
</div>

@include('partials.flash')

<div class="panel panel-flush">
   <div class="panel-header">
      <div>
         <h2 class="panel-title">Jadwal mengajar</h2>
         <p class="panel-desc">Buka absensi untuk menampilkan QR Code kepada siswa.</p>
      </div>
   </div>
   <div class="table-wrap">
      <table class="table-app">
         <thead>
            <tr>
               <th class="col-no">No</th>
               <th>Mata Pelajaran</th>
               <th>Kelas</th>
               <th>ID Kelas</th>
               <th>Waktu</th>
               <th class="col-actions">Aksi</th>
            </tr>
         </thead>
         <tbody>
            @forelse ($kelas as $item)
               <tr>
                  <td class="col-no">{{ $loop->iteration }}</td>
                  <td><strong>{{ $item->pelajaran }}</strong><span class="cell-sub">{{ $item->guru }}</span></td>
                  <td>{{ $item->ruang }}</td>
                  <td><span class="id-pill">{{ $item->id }}</span></td>
                  <td>{{ $item->hari }}, {{ str_replace(':', '.', substr($item->waktu, 0, 5)) }}</td>
                  <td class="col-actions">
                     <a class="btn btn-primary btn-sm" href="{{ route('absensi', ['id' => base64_encode($item->id)]) }}">
                        <i class="bi bi-qr-code"></i>Buka Absensi
                     </a>
                  </td>
               </tr>
            @empty
               <tr><td colspan="6" class="empty"><i class="bi bi-calendar2-x d-block fs-3 mb-1"></i>Tidak ada jadwal mengajar hari ini.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
@endsection
