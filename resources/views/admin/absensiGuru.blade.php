@extends('layouts.main')

@section('container')
@php
   $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
   // Hitung kehadiran (agenda berstatus hadir) per guru per bulan dalam satu query.
   $hadir = \App\Models\Agenda::where('kehadiran', 'hadir')
      ->where('tahun_ajaran', $tahunAjaran)
      ->get()
      ->groupBy('guru')
      ->map(fn ($rows) => $rows->countBy(fn ($r) => (int) date('n', strtotime($r->tanggal))));
@endphp

<div class="page-header">
   <div>
      <h1 class="page-title">Rekap Absensi Guru</h1>
      <p class="page-subtitle">Jumlah kehadiran mengajar per bulan (dari agenda kelas)<span class="sep">·</span>Tahun ajaran {{ $tahunAjaran }}</p>
   </div>
   <div class="page-actions">
      <a class="btn btn-primary" href="{{ route('absensiGuruCetak') }}" target="_blank"><i class="bi bi-printer"></i>Cetak Rekap</a>
   </div>
</div>

<div class="panel panel-flush">
   <div class="panel-header">
      <h2 class="panel-title">Kehadiran guru</h2>
   </div>
   <div class="table-wrap">
      <table class="table-app">
         <thead>
            <tr>
               <th class="col-no">No</th>
               <th style="min-width:210px">Nama Guru</th>
               @foreach ($month as $i)
                  <th class="col-num">{{ $namaBulan[$i] }}</th>
               @endforeach
               <th class="col-num">Total</th>
            </tr>
         </thead>
         <tbody>
            @forelse ($guru as $item)
               @php($perBulan = $hadir->get($item->name, collect()))
               <tr>
                  <td class="col-no">{{ $loop->iteration }}</td>
                  <td><strong>{{ $item->name }}</strong><span class="cell-sub">NIP {{ $item->nomor }}</span></td>
                  @foreach ($month as $i)
                     @php($n = $perBulan->get($i, 0))
                     <td class="col-num {{ $n ? '' : 'text-muted' }}">{{ $n }}</td>
                  @endforeach
                  <td class="col-num"><strong>{{ $perBulan->sum() }}</strong></td>
               </tr>
            @empty
               <tr><td colspan="{{ count($month) + 3 }}" class="empty">Tidak ada data guru.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
@endsection
