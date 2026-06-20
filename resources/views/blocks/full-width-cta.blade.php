<x-section-container 
    class="full-width-cta-section relative overflow-hidden bg-gradient-to-br from-indigo-900 via-slate-900 to-indigo-950 text-white rounded-3xl py-16 md:py-24 shadow-2xl border border-indigo-800/30 my-12"
    ariaLabel="{{ esc_attr($title ?: __('Call to action', 'vietwebdev')) }}"
>
    <!-- Background glow accents for premium aesthetics -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-violet-600/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-3xl mx-auto text-center space-y-6">
        @if(!empty($title))
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-white via-indigo-100 to-violet-200 leading-tight">
                {!! esc_html($title) !!}
            </h2>
        @endif

        @if(!empty($text))
            <p class="text-base sm:text-lg md:text-xl text-slate-300 font-normal leading-relaxed max-w-2xl mx-auto">
                {!! esc_html($text) !!}
            </p>
        @endif

        @include('partials.button')
    </div>
</x-section-container>
