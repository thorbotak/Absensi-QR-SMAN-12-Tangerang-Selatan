@extends('layouts.main')

@section('container')
@php
   $daftarTanggal = collect($tanggal)->pluck('tanggal')->unique()->values();
   $daftarKelas = collect($kelas)->pluck('kelas')->unique()->values();
   $agendaGrup = \App\Models\Agenda::whereIn('tanggal', $daftarTanggal)
      ->whereIn('kelas', $daftarKelas)
      ->get()
      ->groupBy(fn ($a) => date('Y-m-d', strtotime($a->tanggal)) . '|' . $a->kelas);
   $adaData = $agendaGrup->isNotEmpty();
   $filterKelas = request('kelas', 'Semua Kelas');
   $filterTanggal = request('date');
@endphp

<div class="page-header">
   <div>
      <h1 class="page-title">Agenda Kelas</h1>
      <p class="page-subtitle">Jurnal mengajar guru<span class="sep">·</span>Tahun ajaran {{ $tahunAjaran }}</p>
   </div>
</div>

<form method="GET" action="{{ route('agendaKelasSearch') }}" class="toolbar">
   <select name="kelas" class="form-select" aria-label="Kelas">
      <option value="Semua Kelas">Semua kelas</option>
      @include('partials.options.kelas', ['selected' => $filterKelas])
   </select>
   <input type="date" name="date" class="form-control" value="{{ $filterTanggal }}" aria-label="Tanggal">
   <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i>Cari</button>
   @if (request()->routeIs('agendaKelasSearch'))
      <a href="{{ route('agendaKelas') }}" class="btn btn-link text-muted">Reset</a>
   @endif
   <span class="spacer"></span>
   <button type="submit" class="btn btn-primary" formaction="{{ route('agendaKelasCetak') }}" formtarget="_blank">
      <i class="bi bi-printer"></i>Cetak
   </button>
</form>

@if (!$adaData)
   <div class="panel">
      <div class="empty-state">
         <i class="bi bi-journal-x"></i>
         <p>Tidak ada agenda kelas untuk filter ini.</p>
      </div>
   </div>
@endif

@foreach ($daftarTanggal as $tgl)
   @php
      $kelasHariItu = $daftarKelas->filter(fn ($k) => $agendaGrup->has(date('Y-m-d', strtotime($tgl)) . '|' . $k));
   @endphp
   @continue($kelasHariItu->isEmpty())
   <div class="panel">
      <div class="panel-header">
         <h2 class="panel-title"><i class="bi bi-calendar3 me-2 text-muted"></i>{{ \Illuminate\Support\Carbon::parse($tgl)->locale('id')->translatedFormat('l, j F Y') }}</h2>
      </div>
      @foreach ($kelasHariItu as $k)
         <p class="section-label {{ $loop->first ? '' : 'mt-4' }}">{{ $k }}</p>
         <div class="table-wrap">
            <table class="table-app">
               <thead>
                  <tr>
                     <th style="width:90px">Jam Ke-</th>
                     <th>Nama Guru</th>
                     <th>Mata Pelajaran</th>
                     <th>Pokok Bahasan</th>
                     <th>Tugas / Pengayaan</th>
                     <th>Kehadiran</th>
                  </tr>
               </thead>
               <tbody>
                  @foreach ($agendaGrup->get(date('Y-m-d', strtotime($tgl)) . '|' . $k) as $item)
                     <tr>
                        <td>{{ $item->jam }}</td>
                        <td>{{ $item->guru }}</td>
                        <td>{{ $item->pelajaran }}</td>
                        <td>{{ $item->bahasan }}</td>
                        <td>{{ $item->tugas }}</td>
                        <td><span class="badge-status {{ $item->kehadiran == 'hadir' ? 'is-hadir' : 'is-alfa' }} text-capitalize">{{ $item->kehadiran }}</span></td>
                     </tr>
                  @endforeach
               </tbody>
            </table>
         </div>
      @endforeach
   </div>
@endforeach
@endsection
