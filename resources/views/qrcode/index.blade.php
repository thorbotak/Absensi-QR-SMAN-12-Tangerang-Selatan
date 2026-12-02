@extends('layouts.main')

@section('container')
@php($infoKelas = \App\Models\Kelas::find($id_kelas))
<div class="page-header">
   <div>
      <h1 class="page-title">Scan QR Code: {{ $infoKelas->pelajaran ?? 'Kelas' }} @if($infoKelas)({{ $infoKelas->ruang }})@endif</h1>
      @if ($infoKelas)
         <p class="page-subtitle">{{ $infoKelas->guru }}<span class="sep">·</span>{{ $infoKelas->hari }}, {{ str_replace(':', '.', substr($infoKelas->waktu, 0, 5)) }}</p>
      @endif
   </div>
   <div class="page-actions">
      <a href="/home" class="btn btn-outline-primary"><i class="bi bi-arrow-left"></i>Kembali</a>
   </div>
</div>

@include('partials.flash', ['successType' => 'danger'])

<div class="panel">
   <div class="scan-area">
      <div id="qr-reader"></div>
      <div class="scan-caption">Area kamera (pemindai html5-qrcode)</div>
   </div>

   <form class="code-form" method="GET" action="{{ route('submitAbsen', ['id_kelas' => base64_encode($id_kelas)]) }}">
      <label for="result-input" class="form-label">Kode absensi</label>
      <input type="text" class="form-control" id="result-input" name="scan" placeholder="6 digit kode" inputmode="numeric" autocomplete="off" maxlength="6">
      <button type="submit" class="btn btn-primary">Submit</button>
   </form>
   <p class="help-text">Arahkan kamera ke QR Code yang ditampilkan guru, atau ketik 6 digit kode yang tertera di bawah QR Code.</p>
</div>

<audio id="myAudio">
   <source src="{{ asset('audio/qrcode.mp3') }}" type="audio/mpeg">
</audio>
@endsection

@push('scripts')
<script src="{{ asset('html5-qrcode.min.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
   var audio = document.getElementById("myAudio");

   function onScanSuccess(decodedText) {
      $('#result-input').val(decodedText);
      $.ajax({
         url: '/post',
         type: 'POST',
         data: { _token: '{{ csrf_token() }}', data: decodedText },
         success: function () { audio.play(); }
      });
   }

   var html5QrcodeScanner = new Html5QrcodeScanner("qr-reader", {
      fps: 10,
      qrbox: { width: 250, height: 250 },
      rememberLastUsedCamera: true,
      showTorchButtonIfSupported: true
   });
   html5QrcodeScanner.render(onScanSuccess);
</script>
@endpush
