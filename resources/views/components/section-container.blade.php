@props([
    'id' => null,
    'class' => '',
    'ariaLabel' => null,
])

<section 
    @if($id) id="{{ esc_attr($id) }}" @endif
    class="relative w-full py-16 md:py-24 overflow-hidden {{ $class }}"
    @if($ariaLabel) aria-label="{{ esc_attr($ariaLabel) }}" @endif
    {{ $attributes->merge(['class' => '']) }}
>
    <div class="container mx-auto px-6 md:px-12 max-w-6xl">
        {{ $slot }}
    </div>
</section>
