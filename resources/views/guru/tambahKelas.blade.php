@extends('layouts.main')

@section('container')
<div class="page-header">
   <div>
      <h1 class="page-title">Tambah Kelas</h1>
      <p class="page-subtitle">Buat jadwal kelas baru untuk tahun ajaran {{ $tahunAjaran }}.</p>
   </div>
</div>

@include('partials.flash')

<div class="panel">
   <form method="GET" action="{{ route('tambahKelasSubmit') }}" class="form-grid">
      <label for="guru" class="form-label">Pengajar</label>
      <input type="text" class="form-control" id="guru" name="guru" value="{{ $name }}" readonly>

      <label for="tahun_ajaran" class="form-label">Tahun ajaran</label>
      <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" value="{{ $tahunAjaran }}" readonly>

      <label for="ruang" class="form-label">Kelas</label>
      <select id="ruang" class="form-select" name="ruang">
         <option value="Pilih Kelas!">Pilih kelas</option>
         @include('partials.options.kelas', ['selected' => old('ruang')])
      </select>

      <label for="pelajaran" class="form-label">Mata pelajaran</label>
      <select id="pelajaran" class="form-select" name="pelajaran">
         <option value="Pilih Pelajaran!">Pilih mata pelajaran</option>
         @include('partials.options.pelajaran', ['selected' => old('pelajaran')])
      </select>

      <label for="hari" class="form-label">Hari</label>
      <select id="hari" class="form-select" name="hari">
         <option value="Pilih Hari!">Pilih hari</option>
         @include('partials.options.hari', ['selected' => old('hari')])
      </select>

      <label for="waktu" class="form-label">Waktu mulai</label>
      <input type="time" class="form-control" id="waktu" name="waktu" value="{{ old('waktu') }}">

      <div class="form-actions">
         <button type="submit" class="btn btn-primary">Simpan</button>
         <a href="/daftarKelas" class="btn btn-outline-primary">Batal</a>
      </div>
   </form>
</div>
@endsection
