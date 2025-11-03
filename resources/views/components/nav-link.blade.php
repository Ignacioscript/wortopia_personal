
@props(['url' => route('home'), 'active' => false, 'icon' => null, 'mobile' => false])

@php
//    $classes = array_filter([
//        'text-white hover:underline py-2',
//        $active ? 'text-yellow-500 font-bold' : '',
//    ]);
//
//    $classesMobile = array_filter([
//        'block px-4 py-2 hover:bg-blue-700',
//        $active ? 'text-yellow-500 font-bold' : '',
//]);
//    $class = $mobile ? implode(' ', $classesMobile) : implode(' ', $classes);

    $class = $mobile ? 'block px-4 py-2 hover:bg-blue-700' :  'text-white hover:underline py-2';
    if ($active) {
        $class .= ' text-yellow-500 font-bold';
    }
@endphp

<a {{ $attributes->merge(['href' => $url, 'class' => $class]) }}>
    @if($icon)
        <i class="fa fa-{{ $icon }} mr-1"></i>
    @endif
    {{ $slot }}
</a>
