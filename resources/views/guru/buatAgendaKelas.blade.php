@extends('layouts.main')

@section('container')
<div class="page-header">
   <div>
      <h1 class="page-title">Buat Agenda Kelas</h1>
      <p class="page-subtitle">Catat jurnal mengajar untuk pertemuan hari ini.</p>
   </div>
</div>

@include('partials.flash')

<div class="panel">
   <form method="GET" action="{{ route('submitAgendaKelas') }}" class="form-grid">
      <label for="tgl_tampil" class="form-label">Tanggal</label>
      <div>
         <input type="text" class="form-control" id="tgl_tampil" value="{{ date('d/m/Y', strtotime($hariIni)) }}" readonly>
         <input type="hidden" name="tgl" value="{{ $hariIni }}">
      </div>

      <label for="tahun_ajaran" class="form-label">Tahun ajaran</label>
      <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" value="{{ $tahunAjaran }}" readonly>

      <label for="jam" class="form-label">Jam ke-</label>
      <input type="text" class="form-control" id="jam" name="jam" value="{{ old('jam') }}" placeholder="Contoh: 1-3" required>

      <label for="kelas" class="form-label">Kelas</label>
      <select id="kelas" class="form-select" name="kelas">
         <option value="Pilih Kelas!">Pilih kelas</option>
         @include('partials.options.kelas', ['selected' => old('kelas')])
      </select>

      <label for="guru" class="form-label">Nama guru</label>
      <select id="guru" class="form-select" name="guru">
         <option value="Pilih Guru!">Pilih guru</option>
         @foreach ($guru as $item)
            <option value="{{ $item->name }}" @selected(old('guru') === $item->name)>{{ $item->name }}</option>
         @endforeach
      </select>

      <label for="pelajaran" class="form-label">Mata pelajaran</label>
      <select id="pelajaran" class="form-select" name="pelajaran">
         <option value="Pilih Pelajaran!">Pilih mata pelajaran</option>
         @include('partials.options.pelajaran', ['selected' => old('pelajaran')])
      </select>

      <label for="bahasan" class="form-label">Pokok bahasan</label>
      <input type="text" class="form-control" id="bahasan" name="bahasan" value="{{ old('bahasan') }}" required>

      <label for="tugas" class="form-label">Tugas / pengayaan</label>
      <input type="text" class="form-control" id="tugas" name="tugas" value="{{ old('tugas') }}" required>

      <span class="form-label">Kehadiran guru</span>
      <div class="radio-inline">
         <div class="form-check">
            <input class="form-check-input" type="radio" name="kehadiran" id="hadir" value="hadir" @checked(old('kehadiran', 'hadir') === 'hadir')>
            <label class="form-check-label" for="hadir">Hadir</label>
         </div>
         <div class="form-check">
            <input class="form-check-input" type="radio" name="kehadiran" id="tidak_hadir" value="tidak hadir" @checked(old('kehadiran') === 'tidak hadir')>
            <label class="form-check-label" for="tidak_hadir">Tidak hadir</label>
         </div>
      </div>

      <div class="form-actions">
         <button type="submit" class="btn btn-primary">Simpan</button>
         <button type="reset" class="btn btn-outline-primary">Reset</button>
      </div>
   </form>
</div>
@endsection
