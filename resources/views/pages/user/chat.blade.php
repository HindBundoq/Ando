<x-layouts.app :title="__('Gift ideas')">
    @php($direction = app()->getLocale() === 'ar' ? 'rtl' : 'ltr')
    <section class="assistant-workspace" data-gift-assistant aria-label="{{ __('Gift ideas assistant') }}">
        <aside class="assistant-history" dir="{{ $direction }}" aria-label="{{ __('Chat history') }}">
            <details open data-assistant-history>
                <summary class="assistant-history__toggle">
                    <i class="bi bi-layout-sidebar" aria-hidden="true"></i>
                    {{ __('Chat history') }}
                </summary>
                <div class="assistant-history__brand">
                    <img src="{{ asset('images/logo-mark.svg') }}" alt="" width="34" height="34">
                    <div>
                        <strong>toGift AI</strong>
                        <span>{{ __('Gift ideas assistant') }}</span>
                    </div>
                </div>
                <a class="assistant-new-chat" href="{{ route('chat.index', ['thread' => $newThread]) }}">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    {{ __('New chat') }}
                </a>
                <h2 class="assistant-history__heading">{{ __('Chat history') }}</h2>
                <nav class="assistant-history__list" aria-label="{{ __('Chat history') }}">
                    @forelse($threads as $entry)
                        <div class="assistant-thread-row">
                        <a class="assistant-thread {{ $thread === $entry->thread_key ? 'is-current' : '' }}"
                           href="{{ route('chat.index', ['thread' => $entry->thread_key]) }}"
                           @if($thread === $entry->thread_key) aria-current="page" @endif
                           title="{{ ($entry->thread_title ?? $entry->content) }}">
                            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                            <span dir="auto">{{ \Illuminate\Support\Str::limit(($entry->thread_title ?? $entry->content), 64) }}</span>
                        </a>
                        <details class="assistant-thread-menu">
                            <summary aria-label="{{ __('Conversation options') }}"><i class="bi bi-three-dots"></i></summary>
                            <form method="POST" action="{{ route('chat.rename', ['thread' => $entry->thread_key]) }}">
                                @csrf @method('PATCH')
                                <label class="small">{{ __('Rename conversation') }}<input class="form-control form-control-sm" name="title" required maxlength="80" value="{{ \Illuminate\Support\Str::limit($entry->thread_title ?? $entry->content, 80, '') }}"></label>
                                <button class="btn btn-sm btn-light mt-1" type="submit">{{ __('Save') }}</button>
                            </form>
                            <form method="POST" action="{{ route('chat.destroy', ['thread' => $entry->thread_key]) }}" data-confirm="{{ __('Clear this conversation?') }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-light mt-2" type="submit">{{ __('Delete conversation') }}</button>
                            </form>
                        </details>
                        </div>
                    @empty
                        <p class="assistant-history__empty">{{ __('No conversations yet') }}</p>
                    @endforelse
                </nav>
            </details>
        </aside>

        <div class="assistant-main" dir="{{ $direction }}">
            <header class="assistant-toolbar">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-stars assistant-toolbar__star" aria-hidden="true"></i>
                    <h1>{{ __('Gift ideas assistant') }}</h1>
                </div>
                @if($messages->total() > 0)
                    <form method="POST" action="{{ route('chat.destroy', ['thread' => $thread]) }}" data-confirm="{{ __('Clear this conversation?') }}">
                        @csrf
                        @method('DELETE')
                        <button class="assistant-delete" type="submit" title="{{ __('Delete conversation') }}" aria-label="{{ __('Delete conversation') }}">
                            <i class="bi bi-trash3" aria-hidden="true"></i>
                        </button>
                    </form>
                @endif
            </header>

            @if($errors->hasAny(['wishlist', 'product', 'name', 'visibility', 'product_ids', 'product_ids.*', 'total_budget']))
                <div class="alert alert-danger mx-3 mt-3" role="alert">{{ $errors->first() }}</div>
            @endif
            @unless($configured)
                <div class="alert alert-warning mx-3 mt-3 mb-0">{{ __("The assistant isn't connected yet. An administrator needs to add the AI key.") }}</div>
            @endunless

            <div class="assistant-transcript" data-assistant-transcript tabindex="0" aria-label="{{ __('Conversation') }}">
                <div class="assistant-transcript__inner">
                    @if($messages->hasPages())
                        <div class="assistant-pagination">{{ $messages->links() }}</div>
                    @endif
                    @forelse($orderedMessages as $message)
                        <article class="assistant-turn assistant-turn--{{ $message->role }}" @if($loop->last) id="latest" @endif>
                            @if($message->role === 'user')
                                <div class="assistant-user-message" dir="auto">{{ $message->content }}</div>
                            @else
                                <div class="assistant-response">
                                    <span class="assistant-response__avatar" aria-hidden="true"><i class="bi bi-gift-fill"></i></span>
                                    <div class="assistant-response__body">
                                        <span class="assistant-response__name">toGift AI</span>
                                        <div class="assistant-response__text" dir="auto"
                                            @if($loop->last && $messages->onFirstPage() && session('assistant_animate')) data-assistant-type @endif>{{ $message->content }}</div>
                                        @if($message->product_ids)
                                            <div data-assistant-recommendations>
                                                <div class="row g-3 mt-2">
                                                    @foreach($message->product_ids as $id)
                                                        @if($products->has($id))
                                                            <div class="col-6 col-xl-4">
                                                                <x-discover-card :product="$products->get($id)" :wished="in_array($id, $wishedIds)" />
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                                @if(collect($message->product_ids)->contains(fn ($id) => $products->has($id) && ! in_array($id, $wishedIds)))
                                                    <details class="border rounded p-3 mt-3">
                                                        <summary>{{ __('Build a wishlist from these gifts') }}</summary>
                                                        <form method="POST" action="{{ route('chat.wishlist.store', $message->id) }}" class="mt-3">
                                                            @csrf
                                                            <label class="form-label" for="wish-name-{{ $message->id }}">{{ __('Wishlist name') }}</label>
                                                            <input class="form-control mb-2" id="wish-name-{{ $message->id }}" name="name" required maxlength="80">
                                                            @foreach($message->product_ids as $id)
                                                                @if($products->has($id) && ! in_array($id, $wishedIds))
                                                                    <label class="d-block mb-1"><input type="checkbox" name="product_ids[]" value="{{ $id }}" checked> {{ __($products->get($id)->name) }} — {{ $products->get($id)->price }} JOD</label>
                                                                @endif
                                                            @endforeach
                                                            <p class="small mt-2">{{ __('Total of all eligible gifts') }}: {{ number_format(collect($message->product_ids)->filter(fn ($id) => $products->has($id) && ! in_array($id, $wishedIds))->sum(fn ($id) => (float) $products->get($id)->price), 3) }} JOD</p>
                                                            <label class="form-label" for="wish-budget-{{ $message->id }}">{{ __('Total budget (optional)') }}</label>
                                                            <input class="form-control mb-2" id="wish-budget-{{ $message->id }}" name="total_budget" type="number" min="0" max="100000" step="0.001">
                                                            <label class="form-label" for="wish-visibility-{{ $message->id }}">{{ __('Wishlist visibility') }}</label>
                                                            <select class="form-select mb-2" id="wish-visibility-{{ $message->id }}" name="visibility">
                                                                <option value="private">{{ __('Private') }}</option>
                                                                <option value="followers">{{ __('Followers') }}</option>
                                                                <option value="public">{{ __('Public') }}</option>
                                                            </select>
                                                            <button class="btn btn-primary" type="submit">{{ __('Confirm and save wishlist') }}</button>
                                                        </form>
                                                    </details>
                                                @endif
                                                @unless(collect($message->product_ids)->every(fn ($id) => $products->has($id)))
                                                    <p class="small text-secondary mt-2 mb-0">{{ __('Some suggested gifts are no longer available.') }}</p>
                                                @endunless
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="assistant-empty">
                            <img src="{{ asset('images/logo-mark.svg') }}" alt="" width="68" height="68">
                            <h2>{{ __('What gift shall we find today?') }}</h2>
                            <p>{{ __("Describe who you're shopping for and your budget. Suggestions come from gifts on toGift.") }}</p>
                            <div class="assistant-prompts">
                                @foreach([
                                    ['bi-heart', 'A birthday gift for my sister who loves skincare, under 30 JOD'],
                                    ['bi-house-heart', 'Something for a new home, around 50 JOD'],
                                    ['bi-mortarboard', 'A graduation gift for a friend into tech'],
                                ] as [$icon, $idea])
                                    <button type="button" class="assistant-prompt" data-assistant-example @disabled(! $configured)>
                                        <i class="bi {{ $icon }}" aria-hidden="true"></i>
                                        <span>{{ __($idea) }}</span>
                                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="assistant-composer-wrap">
                <form method="POST" action="{{ route('chat.store', ['thread' => $thread]) }}" enctype="multipart/form-data" data-assistant-form>
                    @csrf
                        <input class="visually-hidden" id="gift-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" data-gift-image @disabled(! $configured)>
                        <input class="visually-hidden" id="gift-camera" type="file" accept="image/jpeg,image/png,image/webp" capture="environment" data-gift-camera @disabled(! $configured)>
                    <div class="d-flex align-items-center gap-2">
                        <img data-gift-preview hidden alt="{{ __('Image attached') }}" width="64" height="64" style="object-fit:contain">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-gift-remove hidden>{{ __('Remove image') }}</button>
                    </div>
                    <div data-camera-panel hidden class="border rounded p-2 mb-2" data-error="{{ __('Camera unavailable. Allow camera access or upload an image.') }}">
                        <video data-camera-video autoplay muted playsinline class="w-100 rounded" style="max-height:240px;object-fit:contain" aria-label="{{ __('Camera') }}"></video>
                        <p data-camera-status role="status" class="small text-danger mb-1"></p>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-camera-capture disabled>{{ __('Take photo') }}</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-camera-switch>{{ __('Switch camera') }}</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-camera-close>{{ __('Close camera') }}</button>
                        </div>
                    </div>
                    @error('personalize')<p class="small text-danger" role="alert">{{ $message }}</p>@enderror
                    @error('image')<p class="small text-danger" role="alert">{{ $message }}</p>@enderror
                    <div class="assistant-composer @error('message') has-error @enderror">
                        <details class="assistant-attachments">
                            <summary aria-label="{{ __('Attachment options') }}"><i class="bi bi-plus-lg"></i></summary>
                            <div class="assistant-attachments__menu">
                                <label class="btn btn-sm btn-outline-secondary" for="gift-image"><i class="bi bi-image"></i> {{ __('Upload image') }}</label>
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-gift-camera-open @disabled(! $configured)><i class="bi bi-camera"></i> {{ __('Camera') }}</button>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="assistant-personalize" name="personalize" value="1" @disabled(! $configured)>
                        <label class="form-check-label small" for="assistant-personalize">{{ __('Personalize this reply using my upcoming occasions and wishlist categories (shared with Gemini).') }}</label>
                    </div>
                            </div>
                        </details>
                        <label for="message" class="visually-hidden">{{ __('Your message') }}</label>
                        <textarea id="message" name="message" rows="1" dir="auto" class="assistant-input"
                                  placeholder="{{ __('Ask me about gifts…') }}" maxlength="1000" @disabled(! $configured)>{{ old('message') }}</textarea>
                        <button class="assistant-send" type="submit" data-assistant-submit title="{{ __('Send') }}" aria-label="{{ __('Send') }}" @disabled(! $configured)>
                            <i class="bi bi-arrow-up" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('message')<p class="small text-danger mt-2 mb-0" role="alert">{{ $message }}</p>@enderror
                    <p class="assistant-composer__notice">{{ __('Your messages and attached images are sent to an AI provider. Images are not saved by toGift. Do not include private information.') }}</p>
                    <p class="assistant-composer__loading" data-assistant-loading hidden role="status">
                        <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                        {{ __('Looking for gifts…') }}
                    </p>
                    <span class="visually-hidden" data-assistant-announcement data-ready="{{ __('Reply ready.') }}" role="status"></span>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
