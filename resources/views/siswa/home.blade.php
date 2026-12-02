@extends('layouts.main')

@section('container')
@php($sekarang = \Illuminate\Support\Carbon::now()->addHours(7)->locale('id'))
<div class="page-header">
   <div>
      <h1 class="page-title">Kelas Hari Ini</h1>
      <p class="page-subtitle">{{ $sekarang->translatedFormat('l, j F Y') }}</p>
   </div>
</div>

@include('partials.flash', ['successType' => 'info'])

<div class="panel panel-flush">
   <div class="panel-header">
      <div>
         <h2 class="panel-title">Jadwal absensi Anda</h2>
         <p class="panel-desc">Pilih kelas lalu scan QR Code yang ditampilkan guru.</p>
      </div>
   </div>
   <div class="table-wrap">
      <table class="table-app">
         <thead>
            <tr>
               <th class="col-no">No</th>
               <th>Mata Pelajaran</th>
               <th>Kelas</th>
               <th>Pengajar</th>
               <th>Waktu</th>
               <th class="col-actions">Aksi</th>
            </tr>
         </thead>
         <tbody>
            @forelse ($kelaskuHariIni as $item)
               <tr>
                  <td class="col-no">{{ $loop->iteration }}</td>
                  <td><strong>{{ $item->pelajaran }}</strong><span class="cell-sub">ID Kelas {{ $item->id }}</span></td>
                  <td>{{ $item->ruang }}</td>
                  <td>{{ $item->guru }}</td>
                  <td>{{ $item->hari }}, {{ str_replace(':', '.', substr($item->waktu, 0, 5)) }}</td>
                  <td class="col-actions">
                     <a class="btn btn-primary btn-sm" href="{{ route('scan', ['id_kelas' => base64_encode($item->id)]) }}">
                        <i class="bi bi-qr-code-scan"></i>Scan QR
                     </a>
                  </td>
               </tr>
            @empty
               <tr><td colspan="6" class="empty"><i class="bi bi-calendar2-x d-block fs-3 mb-1"></i>Tidak ada kelas hari ini.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
@endsection
