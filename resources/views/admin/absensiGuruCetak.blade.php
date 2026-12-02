@extends('layouts.print')

@section('title', 'Absensi Guru (' . $tahunAjaran . ')')

@section('content')
@php
   $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
   $hadir = \App\Models\Agenda::where('kehadiran', 'hadir')
      ->where('tahun_ajaran', $tahunAjaran)
      ->get()
      ->groupBy('guru')
      ->map(fn ($rows) => $rows->countBy(fn ($r) => (int) date('n', strtotime($r->tanggal))));
@endphp

@foreach ($month as $i)
   <div class="sheet {{ $loop->last ? '' : 'page-break' }}">
      @include('partials.kop', ['judul' => 'Absensi Guru', 'subjudul' => 'Tahun Ajaran ' . $tahunAjaran])

      <table class="meta">
         <tr><td>Bulan</td><td>: {{ $namaBulan[$i] }}</td></tr>
      </table>

      <table class="data">
         <thead>
            <tr>
               <th style="width:50px">No</th>
               <th>Nama Guru</th>
               <th style="width:200px">NIP</th>
               <th style="width:170px">Jumlah Kehadiran</th>
            </tr>
         </thead>
         <tbody>
            @forelse ($guru as $item)
               <tr>
                  <td class="c">{{ $loop->iteration }}</td>
                  <td>{{ $item->name }}</td>
                  <td class="c">{{ $item->nomor }}</td>
                  <td class="c">{{ $hadir->get($item->name, collect())->get($i, 0) }}</td>
               </tr>
            @empty
               <tr><td colspan="4" class="c">Tidak ada data</td></tr>
            @endforelse
         </tbody>
      </table>

      <div class="ttd">
         <div>Kepala Sekolah</div>
         <div class="space"></div>
         <div class="nama">Rokhmat Hidayat, M.M., M.Pd.</div>
         <div>NIP. 196910032008011012</div>
      </div>
   </div>
@endforeach
@endsection
