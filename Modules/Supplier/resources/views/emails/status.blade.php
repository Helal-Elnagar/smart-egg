@component('mail::message')
@isset($title)
## {{ $title }}
@endisset

{{ __('Hello :name', ['name' => $name]) }}

@foreach(($lines ?? []) as $line)
{{ $line }}

@endforeach

@endcomponent
