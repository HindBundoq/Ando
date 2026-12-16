<x-layouts.merchant :locale="$locale" :title="__('merchant.apply_title')">
    <section class="merchant-container merchant-form-wrap">
        <a href="{{ route('vendor.apply', ['lang' => $locale]) }}" class="merchant-back">{{ __('merchant.back') }}</a>
        <div class="merchant-card merchant-form">
            <h1>{{ __('merchant.apply_title') }}</h1>
            <p>{{ __('merchant.apply_desc') }}</p>
            <div class="merchant-account"><i class="bi bi-person-circle" aria-hidden="true"></i><div><strong>{{ __('merchant.account') }}</strong><br><span dir="ltr">{{ auth()->user()->email }}</span></div></div>
            <form method="POST" action="{{ route('vendor.apply.store', ['lang' => $locale]) }}" enctype="multipart/form-data">
                @csrf
                <x-field name="store_name" :label="__('merchant.store_name')" :value="$store?->name" required maxlength="100" />
                <x-field name="description" type="textarea" :label="__('merchant.description')" :value="$store?->description" rows="3" maxlength="2000" />
                <div class="row g-3">
                    <div class="col-sm-6"><x-field name="phone" type="tel" :label="__('merchant.phone')" :value="$store?->phone" dir="ltr" required placeholder="+962 7X XXX XXXX" /></div>
                    <div class="col-sm-6"><x-field name="governorate" type="select" :label="__('merchant.governorate')" required>
                        <option value="">{{ __('merchant.choose') }}</option>
                        @foreach($governorates as $g)<option value="{{ $g }}" @selected(old('governorate', $store?->governorate) === $g)>{{ __('merchant.governorates.'.$g) }}</option>@endforeach
                    </x-field></div>
                </div>
                <x-field name="address" :label="__('merchant.address')" :value="$store?->address" required maxlength="255" />
                <x-field name="logo" type="file" :label="__('merchant.logo')" :help="__('merchant.logo_help')" accept="image/jpeg,image/png,image/webp" />
                <x-field name="document" type="file" :label="__('merchant.document')" :help="__('merchant.document_help')" accept=".pdf,image/jpeg,image/png" />
                <button type="submit" class="merchant-button merchant-button--primary w-100">{{ __('merchant.'.($store ? 'resubmit' : 'submit')) }}</button>
            </form>
        </div>
    </section>
</x-layouts.merchant>
