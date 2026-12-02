@extends('layouts.main')

@section('container')
<div class="page-header">
   <div>
      <h1 class="page-title">Daftar Kelas</h1>
      <p class="page-subtitle">Kelas yang Anda ikuti. Minta <strong>ID Kelas</strong> kepada guru untuk bergabung.</p>
   </div>
</div>

@include('partials.flash')

<div class="toolbar">
   <form method="GET" action="/tambahKelasSiswa" id="form-tambah-kelas">
      <input type="text" class="form-control" id="idkelas" name="idkelas" placeholder="Masukkan ID Kelas" required inputmode="numeric" aria-label="ID Kelas">
      <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg"></i>Tambah Kelas</button>
   </form>
</div>

<div class="panel panel-flush">
   <div class="panel-header">
      <h2 class="panel-title">Kelas saya</h2>
   </div>
   <div class="table-wrap">
      <table class="table-app">
         <thead>
            <tr>
               <th class="col-no">No</th>
               <th>ID Kelas</th>
               <th>Mata Pelajaran</th>
               <th>Kelas</th>
               <th>Pengajar</th>
               <th>Jadwal</th>
               <th class="col-actions">Aksi</th>
            </tr>
         </thead>
         <tbody>
            @forelse ($kelasku as $item)
               <tr>
                  <td class="col-no">{{ $loop->iteration }}</td>
                  <td><span class="id-pill">{{ $item->id }}</span></td>
                  <td><strong>{{ $item->pelajaran }}</strong></td>
                  <td>{{ $item->ruang }}</td>
                  <td>{{ $item->guru }}</td>
                  <td>{{ $item->hari }}, {{ str_replace(':', '.', substr($item->waktu, 0, 5)) }}</td>
                  <td class="col-actions">
                     <a class="btn btn-outline-danger btn-sm" onclick="return confirmDelete()"
                        href="{{ route('hapusKelasSiswa', ['id' => base64_encode($item->id)]) }}">
                        <i class="bi bi-trash"></i>Hapus
                     </a>
                  </td>
               </tr>
            @empty
               <tr><td colspan="7" class="empty">Anda belum bergabung ke kelas mana pun.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>

@push('scripts')
<script>
   function confirmDelete() {
      var konfirmasi = prompt("Peringatan!\nJika kelas dihapus maka seluruh riwayat absen Anda pada kelas ini akan dihapus juga.\nUntuk melanjutkan, ketik 'Konfirmasi':");
      return konfirmasi === "konfirmasi" || konfirmasi === "Konfirmasi";
   }
   document.getElementById('form-tambah-kelas').addEventListener('submit', function (e) {
      if (document.getElementById('idkelas').value.trim() === '') {
         alert('Kolom ID Kelas belum diisi!');
         e.preventDefault();
      }
   });
</script>
@endpush
@endsection
