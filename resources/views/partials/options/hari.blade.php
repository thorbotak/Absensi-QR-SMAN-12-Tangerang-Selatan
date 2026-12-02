{{-- Daftar hari sekolah. Parameter: $selected (nilai terpilih, opsional) --}}
@php($selected = $selected ?? null)
@foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
   <option value="{{ $h }}" @selected($selected === $h)>{{ $h }}</option>
@endforeach
