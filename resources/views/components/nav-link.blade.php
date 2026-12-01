@props(['active' => false])

<a {{ $attributes }}
   class="block py-2 px-3 rounded-lg text-sm font-medium transition md:px-3 md:py-1.5 {{ $active ? 'bg-white/15 text-brand-orange' : 'text-white/90 hover:text-brand-orange hover:bg-white/10 md:hover:bg-transparent' }}"
   aria-current="{{ $active ? 'page' : 'false' }}">
    {{ $slot }}
</a>
