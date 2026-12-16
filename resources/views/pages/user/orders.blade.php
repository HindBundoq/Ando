<x-layouts.app :title="__('Gifts & orders')">
    <div class="container py-5" style="max-width:980px">
        <h1 class="section-title mb-4">{{ __('Gifts & orders') }}</h1>
        <ul class="nav nav-pills gap-2 mb-4" role="tablist">
            @foreach(['sent' => ['Sent', $sent], 'contributed' => ['Gifted together', $contributed], 'received' => ['Received', $received]] as $key => [$label, $list])
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill @if($loop->first) active @endif" data-bs-toggle="pill" data-bs-target="#tab-{{ $key }}" type="button" role="tab" aria-controls="tab-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ __($label) }} <span class="badge text-bg-light ms-1">{{ $list->count() }}</span></button>
                </li>
            @endforeach
        </ul>
        <div class="tab-content">
            @foreach(['sent' => $sent, 'contributed' => $contributed, 'received' => $received] as $key => $list)
                <div class="tab-pane fade @if($loop->first) show active @endif" id="tab-{{ $key }}" role="tabpanel" tabindex="0">
                    @forelse($list as $order)
                        <a href="{{ route('orders.show', $order) }}" class="surface d-flex flex-wrap align-items-center gap-3 p-3 mb-2 text-decoration-none text-body">
                            <span class="rounded-4 overflow-hidden flex-shrink-0" style="width:64px;height:64px"><x-product-image :product="$order->product" alt="" class="w-100 h-100 object-fit-cover" /></span>
                            <span class="flex-grow-1" style="min-width:0">
                                <span class="d-block fw-semibold text-truncate">{{ __($order->product->name) }}</span>
                                <span class="small text-secondary">
                                    @if($key === 'received') {{ __('From :name', ['name' => $order->group_gift_id ? __('A group of friends') : $order->sender?->first_name]) }} @else {{ __('To :name', ['name' => $order->recipient->first_name]) }} @endif
                                    · {{ $order->number() }} · {{ ($order->paid_at ?? $order->created_at)->locale(app()->getLocale())->translatedFormat('j M Y') }}
                                </span>
                            </span>
                            <x-status-badge :status="$order->status" />
                        </a>
                    @empty
                        <x-empty icon="box2-heart" :title="__(match($key) { 'sent' => 'No gifts sent yet', 'contributed' => 'No group gifts yet', default => 'No gifts received yet' })" />
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.app>
