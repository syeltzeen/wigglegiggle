@props(['text'])
@php
    $colors = ['#0e8a6b', '#f76c5e', '#e09a00', '#2f9bd8', '#8a5ee0'];
    $i = 0;
@endphp
<span {{ $attributes }} aria-label="{{ $text }}"><span aria-hidden="true">@foreach (mb_str_split($text) as $char)@if (trim($char) === '')&nbsp;@else<span class="group-hover-bounce inline-block" style="color: {{ $colors[$i % count($colors)] }}; animation-delay: {{ $i * 60 }}ms">{{ $char }}</span>@php $i++ @endphp@endif@endforeach</span></span>
