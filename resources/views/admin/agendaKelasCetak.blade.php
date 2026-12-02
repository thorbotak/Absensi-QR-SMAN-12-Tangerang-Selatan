@extends('layouts.print')

@section('title', 'Rekap Agenda Kelas ' . $cetak . ' (' . $tahunAjaran . ')')

@section('content')
@php
   $daftarTanggal = collect($tanggal)->pluck('tanggal')->unique()->values();
   $daftarKelas = collect($kelas)->pluck('kelas')->unique()->values();
   $agendaGrup = \App\Models\Agenda::whereIn('tanggal', $daftarTanggal)
      ->whereIn('kelas', $daftarKelas)
      ->get()
      ->groupBy(fn ($a) => date('Y-m-d', strtotime($a->tanggal)) . '|' . $a->kelas);
   $halaman = [];
   foreach ($daftarTanggal as $tgl) {
      foreach ($daftarKelas as $k) {
         $kunci = date('Y-m-d', strtotime($tgl)) . '|' . $k;
         if ($agendaGrup->has($kunci)) $halaman[] = ['tanggal' => $tgl, 'kelas' => $k, 'agenda' => $agendaGrup->get($kunci)];
      }
   }
@endphp

@forelse ($halaman as $hal)
   <div class="sheet {{ $loop->last ? '' : 'page-break' }}">
      @include('partials.kop', ['judul' => 'Agenda Kelas', 'subjudul' => 'Tahun Ajaran ' . $tahunAjaran])

      <table class="meta">
         <tr><td>Kelas</td><td>: {{ $hal['kelas'] }}</td></tr>
         <tr><td>Hari, tanggal</td><td>: {{ \Illuminate\Support\Carbon::parse($hal['tanggal'])->locale('id')->translatedFormat('l, j F Y') }}</td></tr>
      </table>

      <table class="data">
         <thead>
            <tr>
               <th style="width:70px">Jam Ke-</th>
               <th>Nama Guru</th>
               <th>Mata Pelajaran</th>
               <th>Pokok Bahasan</th>
               <th>Tugas / Pengayaan</th>
               <th style="width:100px">Kehadiran</th>
            </tr>
         </thead>
         <tbody>
            @foreach ($hal['agenda'] as $item)
               <tr>
                  <td class="c">{{ $item->jam }}</td>
                  <td>{{ $item->guru }}</td>
                  <td>{{ $item->pelajaran }}</td>
                  <td>{{ $item->bahasan }}</td>
                  <td>{{ $item->tugas }}</td>
                  <td class="c" style="text-transform: capitalize">{{ $item->kehadiran }}</td>
               </tr>
            @endforeach
         </tbody>
      </table>

      <div class="ttd">
         <div>Kepala Sekolah</div>
         <div class="space"></div>
         <div class="nama">Rokhmat Hidayat, M.M., M.Pd.</div>
         <div>NIP. 196910032008011012</div>
      </div>
   </div>
@empty
   <div class="sheet">
      @include('partials.kop', ['judul' => 'Agenda Kelas', 'subjudul' => 'Tahun Ajaran ' . $tahunAjaran])
      <p class="empty">Tidak ada agenda kelas untuk dicetak.</p>
   </div>
@endforelse
@endsection
