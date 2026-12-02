@extends('layouts.main')

@section('container')
@php($k = $kelas[0])
<div class="page-header">
   <div>
      <h1 class="page-title">Edit Kelas</h1>
      <p class="page-subtitle">ID Kelas <span class="id-pill">{{ $k->id }}</span></p>
   </div>
</div>

@include('partials.flash')

<div class="panel">
   <form method="GET" action="{{ route('updateKelas', ['id' => base64_encode($id)]) }}" class="form-grid">
      <label for="guru" class="form-label">Pengajar</label>
      <input type="text" class="form-control" id="guru" name="guru" value="{{ $k->guru }}" readonly>

      <label for="tahun_ajaran" class="form-label">Tahun ajaran</label>
      <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" value="{{ $k->tahun_ajaran }}" readonly>

      <label for="ruang" class="form-label">Kelas</label>
      <select id="ruang" class="form-select" name="ruang">
         @include('partials.options.kelas', ['selected' => old('ruang', $k->ruang)])
      </select>

      <label for="pelajaran" class="form-label">Mata pelajaran</label>
      <select id="pelajaran" class="form-select" name="pelajaran">
         @include('partials.options.pelajaran', ['selected' => old('pelajaran', $k->pelajaran)])
      </select>

      <label for="hari" class="form-label">Hari</label>
      <select id="hari" class="form-select" name="hari">
         @include('partials.options.hari', ['selected' => old('hari', $k->hari)])
      </select>

      <label for="waktu" class="form-label">Waktu mulai</label>
      <input type="time" class="form-control" id="waktu" name="waktu" value="{{ old('waktu', substr($k->waktu, 0, 5)) }}">

      <div class="form-actions">
         <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
         <a href="/daftarKelas" class="btn btn-outline-primary">Batal</a>
      </div>
   </form>
</div>
@endsection
