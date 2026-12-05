@props([
    'name',
    'class' => 'h-5 w-5',
])

{!! \App\View\Components\Icons::svg($name, $class) !!}
