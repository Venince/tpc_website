@extends('admin.layout', ['title' => 'Edit Post'])

@section('content')
    <x-admin.page-header title="Edit news post" :subtitle="$newsPost->title"
        :breadcrumbs="['News Posts' => route('admin.news-posts.index'), 'Edit' => null]">
        @include('admin.news-posts._status-badge', ['post' => $newsPost])
    </x-admin.page-header>

    <div class="mb-4">
        @if ($newsPost->isDeclined())
            <x-admin.alert type="error" title="Declined">
                {{ $newsPost->review_note ? 'Reason: ' . $newsPost->review_note : 'No reason provided.' }} Edit and save to re-submit for review.
            </x-admin.alert>
        @elseif ($newsPost->isPending())
            <x-admin.alert type="warning" title="Pending review">Saving will re-submit this post for superadmin approval.</x-admin.alert>
        @elseif ($newsPost->isApproved() && ! auth()->user()->is_super_admin)
            <x-admin.alert type="warning" title="Currently approved and live">Saving changes will un-publish this post and re-submit it for review.</x-admin.alert>
        @endif
    </div>

    <div class="space-y-4">
                {{-- Existing media lives outside the main <form> so each delete can be its own form. --}}
        @php $images = $newsPost->galleryImages; @endphp
        @if ($images->isNotEmpty())
            @php
                $videoTotal = $images->where('type', 'video')->count();
                $photoTotal = $images->count() - $videoTotal;
                $summary = collect([
                    $photoTotal ? $photoTotal . ' photo' . ($photoTotal === 1 ? '' : 's') : null,
                    $videoTotal ? $videoTotal . ' video' . ($videoTotal === 1 ? '' : 's') : null,
                ])->filter()->implode(' · ');
            @endphp
            <x-admin.card title="Current media" :description="$summary" class="">
                <ul class="grid grid-cols-3 gap-3 sm:grid-cols-4 md:grid-cols-6">
                    @foreach ($images as $image)
                        <li class="relative aspect-square overflow-hidden rounded-lg border border-ui-line bg-ui-bg-2">
                            @if ($image->isVideo())
                                <video src="{{ asset('storage/' . $image->image_path) }}#t=0.1" controls preload="metadata" playsinline
                                       class="h-full w-full bg-black object-cover"></video>
                                <span class="pointer-events-none absolute bottom-1 left-1 rounded bg-gray-900/70 px-1.5 py-0.5 text-[10px] font-medium text-white">Video</span>
                            @else
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="" class="h-full w-full object-cover" loading="lazy">
                            @endif
                            <form method="POST" action="{{ route('admin.news-posts.gallery.destroy', [$newsPost, $image]) }}"
                                  data-confirm="This {{ $image->isVideo() ? 'video' : 'photo' }} will be permanently removed."
                                  data-confirm-title="Remove this {{ $image->isVideo() ? 'video' : 'photo' }}?"
                                  data-confirm-label="Remove {{ $image->isVideo() ? 'video' : 'photo' }}"
                                  class="absolute right-1 top-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="grid h-7 w-7 place-items-center rounded-full bg-gray-900/70 text-white transition-colors hover:bg-red-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Remove {{ $image->isVideo() ? 'video' : 'photo' }}">
                                    <x-admin.icon name="trash" class="h-3.5 w-3.5" />
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </x-admin.card>
        @endif

        <form method="POST" action="{{ route('admin.news-posts.update', $newsPost) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.news-posts._form', ['newsPost' => $newsPost])

            <div class="ui-actionbar">
                <x-admin.button :href="route('admin.news-posts.index')" variant="secondary">Cancel</x-admin.button>
                <x-admin.button type="submit">{{ auth()->user()->is_super_admin ? 'Save & publish' : 'Save & re-submit' }}</x-admin.button>
            </div>
        </form>
    </div>
@endsection
