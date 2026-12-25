<div class="magic-assistant" data-magic-assistant>
    <img class="magic-sleigh" data-magic-sleigh src="{{ asset('images/assistant/santa-flight.gif') }}" alt="" aria-hidden="true">
    <img class="magic-parcel" data-magic-parcel src="{{ asset('images/assistant/gift-parcel.webp') }}" alt="" aria-hidden="true">
    <a class="magic-mascot" href="{{ route('chat.index') }}" aria-label="{{ __('Gift ideas assistant') }}">
        <span class="magic-speech" data-magic-speech aria-hidden="true"
              data-messages="{{ json_encode([
                  __('Hi! I am your smart gift assistant!'),
                  __('Not sure what to gift? I can help!'),
                  __('Who would you like to surprise today?'),
                  __('Let us find a special gift!'),
                  __('I have wonderful gift ideas!'),
                  __('Do not be shy, ask me!'),
              ], JSON_UNESCAPED_UNICODE) }}">{{ __('Hi! I am your smart gift assistant!') }}</span>
        <img data-magic-character src="{{ asset('images/assistant/gift-mascot.png') }}"
             data-animated-src="{{ asset('images/assistant/gift-mascot.gif') }}"
             width="352" height="352" alt="">
    </a>
</div>
