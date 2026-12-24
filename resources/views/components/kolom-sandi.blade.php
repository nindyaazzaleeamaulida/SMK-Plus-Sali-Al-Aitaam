@props(['nama', 'label', 'galat' => null, 'petunjuk' => null, 'otomatis' => 'new-password'])
<div>
    <label for="{{ $nama }}" class="label">{{ $label }}</label>
    <input id="{{ $nama }}" name="{{ $nama }}" type="password" autocomplete="{{ $otomatis }}" @class(['input', 'border-red-400' => $galat]) required>
    @if ($petunjuk)<p class="petunjuk">{{ $petunjuk }}</p>@endif
    @if ($galat)<p class="galat">{{ $galat }}</p>@endif
</div>
