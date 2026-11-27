{{--
    One tile in a news post's media grid. Must be included INSIDE the post's
    Alpine component (it calls openAt() to open the viewer).
    Inherits $photos from the parent view to know whether tile $i is a video.

    Variables: $i, $src, $class, $label, $more (optional int)
--}}
@php $isVideo = (($photos[$i]['type'] ?? 'image') === 'video'); @endphp
<button type="button" @click="openAt({{ $i }})"
        class="group relative block overflow-hidden bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-tpc-primary {{ $class }}"
        aria-label="{{ $label }}">
    @if ($isVideo)
        <video src="{{ $src }}#t=0.1" preload="metadata" muted playsinline tabindex="-1"
               class="pointer-events-none block h-full w-full bg-black object-cover"></video>
        <span class="absolute inset-0 flex items-center justify-center bg-black/20 transition group-hover:bg-black/30">
            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-black/60 text-white ring-2 ring-white/80">
                <svg class="ml-0.5 h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
            </span>
        </span>
    @else
        <img src="{{ $src }}" alt="" loading="lazy"
             class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
    @endif

    @if (($more ?? 0) > 0)
        <span class="absolute inset-0 flex items-center justify-center bg-black/55 text-2xl font-bold text-white sm:text-3xl">
            +{{ $more }}
        </span>
    @endif
</button>
