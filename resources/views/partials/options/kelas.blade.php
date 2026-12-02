{{-- Daftar kelas. Parameter: $selected (nilai terpilih, opsional) --}}
@php
   $selected = $selected ?? null;
   $grupKelas = [
      'Kelas X'      => ['X1','X2','X3','X4','X5','X6','X7','X8','X9'],
      'Kelas XI IPA' => ['XI IPA 1','XI IPA 2','XI IPA 3','XI IPA 4','XI IPA 5','XI IPA 6'],
      'Kelas XI IPS' => ['XI IPS 1','XI IPS 2','XI IPS 3','XI IPS 4','XI IPS 5'],
      'Kelas XII IPA'=> ['XII IPA 1','XII IPA 2','XII IPA 3','XII IPA 4','XII IPA 5','XII IPA 6'],
      'Kelas XII IPS'=> ['XII IPS 1','XII IPS 2','XII IPS 3','XII IPS 4','XII IPS 5'],
   ];
@endphp
@foreach ($grupKelas as $grup => $daftar)
   <optgroup label="{{ $grup }}">
      @foreach ($daftar as $k)
         <option value="{{ $k }}" @selected($selected === $k)>{{ $k }}</option>
      @endforeach
   </optgroup>
@endforeach
