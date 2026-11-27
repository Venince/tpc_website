@props([
    'name'     => 'photos',       // submitted as name[]
    'label'    => 'Photos',
    'max'      => 10,
    'hint'     => null,
    'required' => false,
    'kind'     => 'image',        // 'image' | 'video'
    'maxMb'    => 5,
])
@php
    $id      = $name . '-input';
    $isVideo = $kind === 'video';
    $noun    = $isVideo ? 'video' : 'image';
    $accept  = $isVideo ? 'video/mp4,video/webm,video/quicktime,.mov' : 'image/png,image/jpeg,image/webp';
    $hint  ??= $isVideo
        ? "MP4, WebM or MOV · max {$maxMb} MB each"
        : "PNG, JPG or WEBP · max {$maxMb} MB each";
@endphp
{{-- Drag & drop / click multi-file picker with removable previews. Keeps the real <input> in sync via DataTransfer.
     Files over the size limit are flagged, and the parent form's submit buttons stay disabled until they're removed. --}}
<div x-data="{
        files: [], previews: [], over: false,
        max: {{ (int) $max }}, kind: '{{ $kind }}', maxBytes: {{ (int) $maxMb }} * 1048576,
        build(list) {
            this.previews.forEach(p => URL.revokeObjectURL(p.url));
            this.files = list;
            this.previews = list.map(f => ({
                url: URL.createObjectURL(f), name: f.name,
                size: (f.size / 1048576).toFixed(1) + ' MB', big: f.size > this.maxBytes
            }));
            this.sync();
            this.guard();
        },
        add(list) {
            this.build([...this.files, ...Array.from(list)].filter(f => f.type.startsWith(this.kind + '/')).slice(0, this.max));
        },
        drop(i) { this.build(this.files.filter((_, idx) => idx !== i)); },
        sync() {
            const dt = new DataTransfer();
            this.files.forEach(f => dt.items.add(f));
            this.$refs.input.files = dt.files;
        },
        // Shared per-form tally: any picker with an oversized file disables the form's submit buttons
        guard() {
            const form = this.$root.closest('form');
            if (!form) return;
            form._tpcBig = form._tpcBig || {};
            form._tpcBig['{{ $name }}'] = this.previews.filter(p => p.big).length;
            const blocked = Object.values(form._tpcBig).some(n => n > 0);
            form.querySelectorAll('[type=submit]').forEach(b => {
                b.disabled = blocked;
                b.classList.toggle('opacity-50', blocked);
                b.classList.toggle('cursor-not-allowed', blocked);
                b.title = blocked ? 'Remove the files marked as too large first' : '';
            });
            if (!form._tpcGuard) {
                form._tpcGuard = true;
                form.addEventListener('submit', e => {
                    if (Object.values(form._tpcBig || {}).some(n => n > 0)) e.preventDefault();
                });
            }
        }
     }">
    <label for="{{ $id }}" @class(['ui-label', 'ui-required' => $required])>
        {{ $label }} <span class="font-normal text-ui-muted">(up to {{ $max }})</span>
    </label>

    <label for="{{ $id }}" class="ui-dropzone cursor-pointer focus-within:ring-2 focus-within:ring-brand"
           :class="over ? '!border-brand !bg-brand-50' : ''"
           @dragover.prevent="over = true" @dragleave.prevent="over = false" @drop.prevent="over = false; add($event.dataTransfer.files)">
        <x-admin.icon name="upload" class="h-6 w-6 text-gray-400" />
        <span class="font-medium text-ui-ink">Click to select or drag &amp; drop {{ $noun }}s</span>
        <span class="text-xs">{{ $hint }}</span>
        <input x-ref="input" id="{{ $id }}" type="file" name="{{ $name }}[]" accept="{{ $accept }}" multiple class="sr-only"
               @change="add($event.target.files)">
    </label>

    @error($name) <p class="ui-error" role="alert">{{ $message }}</p> @enderror
    @error($name . '.*') <p class="ui-error" role="alert">{{ $message }}</p> @enderror

    <p x-show="previews.some(p => p.big)" x-cloak class="ui-error mt-2" role="alert">
        Some {{ $noun }}s are over {{ $maxMb }} MB. Remove them (or compress them) to enable the save button.
    </p>

    <div x-show="previews.length" x-cloak class="mt-3">
        <p class="mb-2 text-xs text-ui-muted"><span x-text="previews.length"></span> {{ $noun }}<span x-show="previews.length !== 1">s</span> selected</p>
        <ul class="grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-5">
            <template x-for="(p, i) in previews" :key="p.url">
                <li class="relative aspect-square overflow-hidden rounded-lg border border-ui-line bg-ui-bg-2"
                    :class="p.big ? 'ring-2 ring-red-500' : ''">
                    @if ($isVideo)
                        <video :src="p.url + '#t=0.1'" muted playsinline preload="metadata" class="h-full w-full bg-black object-cover"></video>
                        <span class="pointer-events-none absolute inset-x-0 top-0 truncate bg-gray-900/60 px-1 py-0.5 text-[10px] text-white" x-text="p.name + ' · ' + p.size"></span>
                    @else
                        <img :src="p.url" :alt="p.name" class="h-full w-full object-cover">
                    @endif
                    <span x-show="p.big" class="absolute inset-x-0 bottom-0 bg-red-600/90 px-1 py-0.5 text-center text-[10px] font-medium text-white">Over {{ $maxMb }} MB</span>
                    <button type="button" @click="drop(i)" class="absolute right-1 top-1 grid h-6 w-6 place-items-center rounded-full bg-gray-900/70 text-white transition-colors hover:bg-red-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                            :aria-label="'Remove ' + p.name">
                        <x-admin.icon name="x" class="h-3.5 w-3.5" />
                    </button>
                </li>
            </template>
        </ul>
    </div>
</div>
