<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#a8324a">
<title>{{ isset($title) ? $title.' · toGift' : 'toGift · '.__('Gifts they actually wished for') }}</title>
<meta name="description" content="{{ $description ?? 'toGift helps you share wishlists, remember occasions and send the gifts people actually want, alone or together with friends.' }}">
<link rel="icon" href="{{ asset('images/logo-mark.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
@vite(['resources/scss/app.scss', 'resources/js/app.js'])
