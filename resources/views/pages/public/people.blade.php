<x-layouts.app :title="__($title).' · '.$profile->full_name">
    <div class="container py-5" style="max-width:760px">
        <a href="{{ route('profiles.show', $profile) }}" class="small fw-semibold"><i class="bi bi-arrow-left" aria-hidden="true"></i> {{ $profile->full_name }}</a>
        <h1 class="h2 mt-2 mb-4">{{ __($title) }}</h1>
        @forelse($people as $person)
            <a href="{{ route('profiles.show', $person) }}" class="surface d-flex align-items-center gap-3 p-3 mb-2 text-decoration-none text-body">
                <x-avatar :user="$person" :size="48" />
                <span><span class="d-block fw-semibold">{{ $person->full_name }}</span><span class="small text-secondary">{{ '@'.$person->username }}</span></span>
            </a>
        @empty
            <x-empty icon="people" :title="__('Nobody here yet')" />
        @endforelse
        <div class="mt-3">{{ $people->links() }}</div>
    </div>
</x-layouts.app>
