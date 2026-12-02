@extends('layouts.main')

@section('container')
@php
   $kelasById = collect($kelas)->keyBy('id');
   $warna = ['Hadir' => 'is-hadir', 'Sakit' => 'is-sakit', 'Izin' => 'is-izin', 'Alfa' => 'is-alfa'];
@endphp
<div class="page-header">
   <div>
      <h1 class="page-title">Riwayat Absensi</h1>
      <p class="page-subtitle">Catatan kehadiran Anda di setiap pertemuan.</p>
   </div>
</div>

<div class="stat-grid">
   @foreach ($warna as $status => $kelasCss)
      <div class="stat-card {{ $kelasCss }}">
         <span class="stat-label">{{ $status }}</span>
         <span class="stat-value">{{ collect($absensi)->where('status', $status)->count() }}</span>
      </div>
   @endforeach
</div>

<div class="panel panel-flush">
   <div class="panel-header">
      <h2 class="panel-title">Semua pertemuan</h2>
   </div>
   <div class="table-wrap">
      <table class="table-app">
         <thead>
            <tr>
               <th class="col-no">No</th>
               <th>Tanggal</th>
               <th>Mata Pelajaran</th>
               <th>Pengajar</th>
               <th>ID Kelas</th>
               <th>Status</th>
            </tr>
         </thead>
         <tbody>
            @forelse ($absensi as $item)
               @php
                  $k = $kelasById->get($item->id_kelas);
                  $waktu = \Illuminate\Support\Carbon::parse($item->waktu)->locale('id');
               @endphp
               <tr>
                  <td class="col-no">{{ $loop->iteration }}</td>
                  <td>{{ $waktu->translatedFormat('d M Y') }}<span class="cell-sub">Pukul {{ $waktu->format('H.i') }}</span></td>
                  <td><strong>{{ $k->pelajaran ?? '-' }}</strong>@if($k)<span class="cell-sub">{{ $k->ruang }}</span>@endif</td>
                  <td>{{ $k->guru ?? '-' }}</td>
                  <td><span class="id-pill">{{ $item->id_kelas }}</span></td>
                  <td><span class="badge-status {{ $warna[$item->status] ?? '' }}">{{ $item->status }}</span></td>
               </tr>
            @empty
               <tr><td colspan="6" class="empty">Belum ada riwayat absensi.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
@endsection
