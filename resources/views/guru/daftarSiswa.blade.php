@extends('layouts.main')

@section('container')
@php
   $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
   $warna = ['Hadir' => 'is-hadir', 'Sakit' => 'is-sakit', 'Izin' => 'is-izin', 'Alfa' => 'is-alfa'];
   $rute  = ['Hadir' => 'editHadir', 'Sakit' => 'editSakit', 'Izin' => 'editIzin', 'Alfa' => 'editAlfa'];
   $idEnc = base64_encode($id);
   // Guru hanya dapat mengubah status pertemuan hari ini; pertemuan yang sudah lewat hanya oleh admin.
   $isAdmin = auth()->user()->role === 'admin';
   $tanggalHariIni = \Illuminate\Support\Carbon::now()->addHours(7)->toDateString();
   $bolehUbah = fn ($waktu) => $isAdmin || date('Y-m-d', strtotime($waktu)) === $tanggalHariIni;

   // Ambil semua absensi kelas ini sekali, lalu kelompokkan per siswa.
   $absenPerSiswa = \App\Models\Absensi::where('id_kelas', $id)
      ->whereIn('id_siswa', $siswa->pluck('id_siswa'))
      ->get()
      ->groupBy('id_siswa');
   $cariAbsen = function ($idSiswa, $waktu) use ($absenPerSiswa) {
      $tgl = date('Y-m-d', strtotime($waktu));
      return optional($absenPerSiswa->get($idSiswa))->first(fn ($a) => date('Y-m-d', strtotime($a->waktu)) === $tgl);
   };
@endphp

<div class="page-header">
   <div>
      <h1 class="page-title">Daftar Siswa: {{ $info->pelajaran }} ({{ $info->ruang }})</h1>
      <p class="page-subtitle">
         {{ $info->hari }}, {{ str_replace(':', '.', substr($info->waktu, 0, 5)) }}<span class="sep">·</span>Tahun ajaran {{ $info->tahun_ajaran }}<span class="sep">·</span>ID Kelas {{ $id }}
      </p>
   </div>
   <div class="page-actions">
      <a class="btn btn-outline-primary" href="{{ $isAdmin ? route('absensiSiswa') : route('daftarKelas') }}"><i class="bi bi-arrow-left"></i>Kembali</a>
   </div>
</div>

@include('partials.flash')

<div class="toolbar">
   <select class="form-select" aria-label="Filter bulan" onchange="window.location.href = this.value">
      <option value="{{ route('daftarSiswa', ['id' => $idEnc]) }}">Semua bulan</option>
      @foreach ($namaBulan as $no => $nama)
         <option value="{{ route('daftarSiswaFilter', ['id' => $idEnc, 'filter' => $no]) }}" @selected(isset($filter) && (int) $filter === $no)>{{ $nama }}</option>
      @endforeach
   </select>
   <form method="GET" action="{{ route('daftarSiswaSearch', ['id' => $idEnc]) }}">
      <input name="nama" type="text" class="form-control" placeholder="Cari nama siswa" value="{{ $search ?? '' }}" aria-label="Cari nama siswa">
      <button type="submit" class="btn btn-outline-primary">Cari</button>
   </form>
   <span class="spacer"></span>
   <button id="excel" type="button" class="btn btn-primary"><i class="bi bi-download"></i>Download Rekap</button>
   <button id="excel2" type="button" class="btn btn-outline-primary"><i class="bi bi-download"></i>Download Harian</button>
</div>

@if (isset($filter) || isset($search))
   <div class="d-flex gap-2 flex-wrap mb-3">
      @isset($filter)
         <span class="chip">Bulan: {{ $namaBulan[(int) $filter] ?? $filter }} <a href="{{ route('daftarSiswa', ['id' => $idEnc]) }}" title="Hapus filter"><i class="bi bi-x-lg"></i></a></span>
      @endisset
      @isset($search)
         <span class="chip">Nama: “{{ $search }}” <a href="{{ route('daftarSiswa', ['id' => $idEnc]) }}" title="Hapus pencarian"><i class="bi bi-x-lg"></i></a></span>
      @endisset
   </div>
@endif

@if (!isset($filter))
   <div class="panel panel-flush">
      <div class="panel-header">
         <div>
            <h2 class="panel-title">Rekap kehadiran</h2>
            <p class="panel-desc">Total seluruh pertemuan. H = Hadir, S = Sakit, I = Izin, A = Alfa</p>
         </div>
      </div>
      <div class="table-wrap">
         <table class="table-app">
            <thead>
               <tr>
                  <th class="col-no">No</th>
                  <th>Nama Siswa</th>
                  <th>NISN</th>
                  <th class="col-num">H</th>
                  <th class="col-num">S</th>
                  <th class="col-num">I</th>
                  <th class="col-num">A</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($siswa as $item)
                  @php($rekap = $absenPerSiswa->get($item->id_siswa, collect()))
                  <tr>
                     <td class="col-no">{{ $loop->iteration }}</td>
                     <td><strong>{{ $item->nama }}</strong></td>
                     <td class="mono">{{ $item->nomor }}</td>
                     <td class="col-num">{{ $rekap->where('status', 'Hadir')->count() }}</td>
                     <td class="col-num">{{ $rekap->where('status', 'Sakit')->count() }}</td>
                     <td class="col-num">{{ $rekap->where('status', 'Izin')->count() }}</td>
                     <td class="col-num">{{ $rekap->where('status', 'Alfa')->count() }}</td>
                  </tr>
               @empty
                  <tr><td colspan="7" class="empty">Tidak ada siswa.</td></tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endif

<div class="panel panel-flush">
   <div class="panel-header">
      <div>
         <h2 class="panel-title">Kehadiran per pertemuan</h2>
         <p class="panel-desc">
            @if ($isAdmin)
               Sebagai admin, Anda dapat mengubah status di semua pertemuan, termasuk yang sudah lewat.
            @else
               Status pertemuan hari ini dapat diubah dari pilihan di sel. Pertemuan yang sudah lewat hanya dapat diubah oleh admin <i class="bi bi-lock"></i>.
            @endif
         </p>
      </div>
   </div>
   @if (count($waktuAbsen) > 0 && count($siswa) > 0)
      <div class="table-wrap">
         <table class="table-app table-matrix">
            <thead>
               <tr>
                  <th>Nama Siswa</th>
                  @foreach ($waktuAbsen as $w)
                     <th title="{{ date('d-m-Y', strtotime($w->waktu)) }}">{{ date('d/m', strtotime($w->waktu)) }}</th>
                  @endforeach
               </tr>
            </thead>
            <tbody>
               @foreach ($siswa as $item)
                  <tr>
                     <td><strong>{{ $item->nama }}</strong><span class="cell-sub">{{ $item->nomor }}</span></td>
                     @foreach ($waktuAbsen as $w)
                        @php($rec = $cariAbsen($item->id_siswa, $w->waktu))
                        <td>
                           @if ($rec && !$bolehUbah($rec->waktu))
                              <span class="badge-status {{ $warna[$rec->status] ?? '' }}" title="Hanya admin yang dapat mengubah absensi hari yang sudah lewat">{{ $rec->status }}</span>
                           @elseif ($rec)
                              <select class="status-select {{ $warna[$rec->status] ?? '' }}" aria-label="Status {{ $item->nama }} {{ date('d/m', strtotime($w->waktu)) }}"
                                      onchange="window.location.href = this.value">
                                 @foreach ($rute as $status => $namaRute)
                                    <option value="{{ route($namaRute, ['id_siswa' => base64_encode($item->id_siswa), 'id_kelas' => $idEnc, 'waktu' => base64_encode($rec->waktu)]) }}"
                                            @selected($rec->status === $status)>{{ $status }}</option>
                                 @endforeach
                              </select>
                           @else
                              <span class="text-muted">–</span>
                           @endif
                        </td>
                     @endforeach
                  </tr>
               @endforeach
            </tbody>
         </table>
      </div>
   @else
      <div class="empty-state" style="border-top:1px solid var(--border)">
         <i class="bi bi-calendar2-week"></i>
         <p>Belum ada pertemuan{{ isset($filter) ? ' pada bulan ini' : '' }}. Pertemuan tercatat saat QR Code pertama kali dibuat di hari tersebut.</p>
      </div>
   @endif
</div>

{{-- Tabel tersembunyi untuk ekspor Excel (rekap) --}}
<div style="visibility: collapse; height: 0; overflow: hidden">
   <table id="rekap">
      <thead>
         <tr><th>Kelas : {{ $info->pelajaran }}</th></tr>
         <tr><th>Pengajar : {{ $info->guru }}</th></tr>
         <tr><th>Tahun Ajaran : {{ $info->tahun_ajaran }}</th></tr>
         <tr></tr>
         <tr>
            <th>No</th><th>NISN</th><th>Nama</th><th>Jumlah Hadir</th><th>Jumlah Sakit</th><th>Jumlah Izin</th><th>Jumlah Alfa</th>
         </tr>
      </thead>
      <tbody>
         @forelse ($siswa as $item)
            @php($rekap = $absenPerSiswa->get($item->id_siswa, collect()))
            <tr>
               <td>{{ $loop->iteration }}</td>
               <td>'{{ $item->nomor }}'</td>
               <td>{{ $item->nama }}</td>
               <td>{{ $rekap->where('status', 'Hadir')->count() }}</td>
               <td>{{ $rekap->where('status', 'Sakit')->count() }}</td>
               <td>{{ $rekap->where('status', 'Izin')->count() }}</td>
               <td>{{ $rekap->where('status', 'Alfa')->count() }}</td>
            </tr>
         @empty
            <tr><td colspan="7">Tidak ada siswa</td></tr>
         @endforelse
      </tbody>
   </table>
</div>

{{-- Tabel tersembunyi untuk ekspor Excel (harian, satu tabel per pertemuan) --}}
@foreach ($waktuAbsen as $w)
   <div style="visibility: collapse; height: 0; overflow: hidden">
      <table id="harian">
         <thead>
            <tr><th>{{ date('Y-m-d', strtotime($w->waktu)) }}</th></tr>
            <tr><th>Kelas : {{ $info->pelajaran }}</th></tr>
            <tr><th>Pengajar : {{ $info->guru }}</th></tr>
            <tr></tr>
            <tr><th>No</th><th>NISN</th><th>Nama</th><th>Status</th></tr>
         </thead>
         <tbody>
            @php($no = 1)
            @foreach ($siswa as $item)
               @php($rec = $cariAbsen($item->id_siswa, $w->waktu))
               @if ($rec)
                  <tr>
                     <td>{{ $no++ }}</td>
                     <td>'{{ $item->nomor }}'</td>
                     <td>{{ $item->nama }}</td>
                     <td>{{ $rec->status }}</td>
                  </tr>
               @endif
            @endforeach
         </tbody>
      </table>
   </div>
@endforeach
@endsection

@push('scripts')
<script src="{{ asset('admintemplate/js/table2excel.js') }}"></script>
<script>
   const pelajaran = @json($info->pelajaran);
   const kelas = @json($info->ruang);
   const tahunAjaranFormatted = @json($info->tahun_ajaran).replace("/", "-");

   document.getElementById('excel').addEventListener('click', function () {
      new Table2Excel().export(document.querySelectorAll("#rekap"), `Rekap Absen ${pelajaran} ${kelas} (${tahunAjaranFormatted})`);
   });
   document.getElementById('excel2').addEventListener('click', function () {
      new Table2Excel().export(document.querySelectorAll("#harian"), `Absen Harian ${pelajaran} ${kelas}`);
   });
</script>
@endpush
