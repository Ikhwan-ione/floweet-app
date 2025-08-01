@props(['href'])

<a 
    {{ $attributes->merge([
        'href' => $href,
        'class' => 'block px-4 py-2 text-sm text-red-500 hover:bg-red-50 hover:text-red-600 transition rounded-md'
    ]) }}>
    {{ $slot }}
</a>