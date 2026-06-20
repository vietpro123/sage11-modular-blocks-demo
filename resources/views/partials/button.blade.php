@if(!empty($button['is_valid']))
    <div class="cta-button-wrapper mt-8 flex justify-center">
        <a 
            href="{{ $button['url'] }}" 
            target="{{ $button['target'] }}" 
            @if(!empty($button['rel'])) rel="{{ $button['rel'] }}" @endif
            class="cta-button inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold text-white bg-indigo-600 rounded-full shadow-lg transition-all duration-300 hover:bg-indigo-700 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 hover:-translate-y-0.5 active:translate-y-0"
            aria-label="{{ sprintf(__('Call to action: %s', 'vietwebdev'), $button['label']) }}"
        >
            <span>{{ $button['label'] }}</span>
            <svg class="w-4 h-4 ml-2 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
        </a>
    </div>
@endif
