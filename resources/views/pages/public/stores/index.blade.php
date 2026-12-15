<x-layouts.app title="Stores">
    <div class="container container-wide py-5">
        <h1 class="section-title">Stores on Wishly</h1>
        <p class="lead-muted mb-4">Independent gift shops across Jordan, each one reviewed by our team.</p>
        @if($stores->isEmpty())
            <x-empty icon="shop" title="No stores yet" text="New stores are joining soon." />
        @else
            <div class="row g-3">
                @foreach($stores as $store)
                    <div class="col-sm-6 col-lg-4">@include('pages.public.stores._card', ['store' => $store])</div>
                @endforeach
            </div>
            <div class="mt-4">{{ $stores->links() }}</div>
        @endif
    </div>
</x-layouts.app>
