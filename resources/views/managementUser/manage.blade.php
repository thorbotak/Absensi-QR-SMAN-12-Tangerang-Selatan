@extends('layouts.main')

@section('container')
@php
   $modeGuru = isset($guru);
   $users = $modeGuru ? $guru : $siswa;
@endphp
<div class="page-header">
   <div>
      <h1 class="page-title">Management User</h1>
      <p class="page-subtitle">Kelola akun {{ $modeGuru ? 'guru' : 'siswa' }} yang terdaftar.</p>
   </div>
</div>

@include('partials.flash')

<nav class="seg-tabs" aria-label="Jenis user">
   <a href="/managementUser/guru" class="{{ $modeGuru ? 'active' : '' }}">Guru</a>
   <a href="/managementUser/siswa" class="{{ $modeGuru ? '' : 'active' }}">Siswa</a>
</nav>

<div class="toolbar">
   <form method="GET" action="{{ $modeGuru ? route('managementUserGuruSearch') : route('managementUserSiswaSearch') }}">
      <input name="nama" type="text" class="form-control" placeholder="Cari nama" value="{{ $search ?? '' }}" aria-label="Cari nama">
      <button type="submit" class="btn btn-outline-primary">Cari</button>
      @isset($search)
         <a href="/managementUser/{{ $modeGuru ? 'guru' : 'siswa' }}" class="btn btn-link text-muted">Reset</a>
      @endisset
   </form>
   <span class="spacer"></span>
   @if ($modeGuru)
      <a class="btn btn-primary" href="/registerGuru"><i class="bi bi-plus-lg"></i>Registrasi Guru</a>
   @endif
</div>

<div class="panel panel-flush">
   <div class="panel-header">
      <h2 class="panel-title">Daftar {{ $modeGuru ? 'guru' : 'siswa' }} <span class="text-muted fw-normal">({{ count($users) }})</span></h2>
   </div>
   <div class="table-wrap">
      <table class="table-app">
         <thead>
            <tr>
               <th class="col-no">No</th>
               <th>Nomor ({{ $modeGuru ? 'NIP' : 'NISN' }})</th>
               <th>Nama</th>
               <th>Email</th>
               <th class="col-actions">Aksi</th>
            </tr>
         </thead>
         <tbody>
            @forelse ($users as $item)
               <tr>
                  <td class="col-no">{{ $loop->iteration }}</td>
                  <td class="mono">{{ $item->nomor }}</td>
                  <td><strong>{{ $item->name }}</strong></td>
                  <td>{{ $item->email }}</td>
                  <td class="col-actions">
                     <a class="btn btn-outline-primary btn-sm" href="{{ route('editUser', ['id' => base64_encode($item->id)]) }}"><i class="bi bi-pencil"></i>Edit</a>
                     <a class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')" href="{{ route('hapusUser', ['id' => base64_encode($item->id)]) }}"><i class="bi bi-trash"></i>Hapus</a>
                  </td>
               </tr>
            @empty
               <tr><td colspan="5" class="empty">Tidak ada user{{ isset($search) ? ' dengan nama tersebut' : '' }}.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
@endsection
