@props([
  'label',
  'tone' => 'red',
])

<span class="mk-wiki-badge mk-wiki-badge--{{ $tone }}">
  {{ $label }}
</span>
