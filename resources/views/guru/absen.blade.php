@extends('layouts.main')

@section('container')
@php
   $info = \App\Models\Kelas::find($id);
   $warna = ['Hadir' => 'is-hadir', 'Sakit' => 'is-sakit', 'Izin' => 'is-izin', 'Alfa' => 'is-alfa'];
   $nisn = \App\Models\User::whereIn('id', collect($absensi)->pluck('id_siswa'))->pluck('nomor', 'id');
   $aktif = count($kelas) > 0;
@endphp

<div class="page-header">
   <div>
      <h1 class="page-title">Absensi Kelas: {{ $info->pelajaran ?? '' }} ({{ $info->ruang ?? '' }})</h1>
      @if ($info)
         <p class="page-subtitle">
            {{ $info->hari }}, {{ str_replace(':', '.', substr($info->waktu, 0, 5)) }}<span class="sep">·</span>Tahun ajaran {{ $info->tahun_ajaran }}<span class="sep">·</span>ID Kelas {{ $info->id }}
         </p>
      @endif
   </div>
   <div class="page-actions">
      <a href="{{ route('daftarSiswa', ['id' => base64_encode($id)]) }}" class="btn btn-outline-primary"><i class="bi bi-table"></i>Rekap Kehadiran</a>
   </div>
</div>

@include('partials.flash')

<div class="panel">
   <div class="qr-panel">
      @if ($aktif)
         <div class="qr-box">{!! QrCode::size(190)->margin(0)->generate($kelas[0]->code_absen) !!}</div>
         <div>
            <div class="qr-label">Kode absensi</div>
            <div class="qr-code">{{ $kelas[0]->code_absen }}</div>
            <div class="qr-expiry"><i class="bi bi-clock"></i>Berlaku hingga {{ str_replace(':', '.', substr($expired, 0, 5)) }} (15 menit)</div>
            <a class="btn btn-primary" href="{{ route('generateQR', ['id' => base64_encode($id)]) }}">
               <i class="bi bi-arrow-repeat"></i>Generate Ulang QR Code
            </a>
         </div>
      @else
         <div class="qr-box is-empty"><i class="bi bi-qr-code"></i>QR Code belum dibuat<br>atau sudah kedaluwarsa</div>
         <div>
            <div class="qr-label">Kode absensi</div>
            <div class="qr-code text-muted">––––––</div>
            <div class="qr-expiry text-muted">Kode berlaku 15 menit sejak dibuat.</div>
            <a class="btn btn-primary" href="{{ route('generateQR', ['id' => base64_encode($id)]) }}">
               <i class="bi bi-qr-code"></i>Generate QR Code
            </a>
         </div>
      @endif
   </div>
</div>

<div class="stat-grid">
   <div class="stat-card is-hadir"><span class="stat-label">Hadir</span><span class="stat-value">{{ $jumlahHadir }}</span></div>
   <div class="stat-card is-sakit"><span class="stat-label">Sakit</span><span class="stat-value">{{ $jumlahSakit }}</span></div>
   <div class="stat-card is-izin"><span class="stat-label">Izin</span><span class="stat-value">{{ $jumlahIzin }}</span></div>
   <div class="stat-card is-alfa"><span class="stat-label">Alfa</span><span class="stat-value">{{ $jumlahAlfa }}</span></div>
</div>

<div class="panel panel-flush">
   <div class="panel-header">
      <div>
         <h2 class="panel-title">Daftar hadir hari ini</h2>
         <p class="panel-desc">H = Hadir, S = Sakit, I = Izin, A = Alfa</p>
      </div>
   </div>
   <div class="table-wrap">
      <table class="table-app">
         <thead>
            <tr>
               <th class="col-no">No</th>
               <th>Nama Siswa</th>
               <th>Status</th>
               <th class="col-actions">Ubah Status</th>
            </tr>
         </thead>
         <tbody>
            @forelse ($absensi as $item)
               @php($params = ['id_siswa' => base64_encode($item->id_siswa), 'id_kelas' => base64_encode($id)])
               <tr>
                  <td class="col-no">{{ $loop->iteration }}</td>
                  <td><strong>{{ $item->nama }}</strong><span class="cell-sub">NISN {{ $nisn[$item->id_siswa] ?? '-' }}</span></td>
                  <td><span class="badge-status {{ $warna[$item->status] ?? '' }}">{{ $item->status }}</span></td>
                  <td class="col-actions">
                     <div class="status-actions">
                        <a class="btn-status is-hadir {{ $item->status == 'Hadir' ? 'active' : '' }}" title="Hadir" href="{{ route('setHadir', $params) }}">H</a>
                        <a class="btn-status is-sakit {{ $item->status == 'Sakit' ? 'active' : '' }}" title="Sakit" href="{{ route('setSakit', $params) }}">S</a>
                        <a class="btn-status is-izin {{ $item->status == 'Izin' ? 'active' : '' }}" title="Izin" href="{{ route('setIzin', $params) }}">I</a>
                        <a class="btn-status is-alfa {{ $item->status == 'Alfa' ? 'active' : '' }}" title="Alfa" href="{{ route('setTidakHadir', $params) }}">A</a>
                     </div>
                  </td>
               </tr>
            @empty
               <tr><td colspan="4" class="empty">Belum ada data absensi hari ini. Klik <strong>Generate QR Code</strong> untuk memulai.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
@endsection
