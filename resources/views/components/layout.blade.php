@props(['title', 'description' => null, 'image' => null, 'canonical' => null, 'noindex' => false, 'schema' => [], 'hasForm' => false])
@php
    use App\Models\Category;
    use App\Models\Setting;
    use App\Models\Testimonial;
    use App\Support\Site;

    $current = app(Site::class)->category();
    $categories = Category::published()->get();
    $brand = Setting::get('brand_name', 'Property Quote Deals');
    $phone = Setting::get('phone');
    $email = Setting::get('email');
    $availability = Setting::get('availability_text');
    $gtm = Setting::get('gtm_id');
    $pixel = Setting::get('meta_pixel_id');
    $adsId = preg_match('/^AW-\d{8,12}$/', (string) Setting::get('google_ads_id')) ? Setting::get('google_ads_id') : null;
    $canonical ??= url()->current();
    // A temporary main host must not compete with the site that still owns the root domain.
    $noindex = $noindex || (! $current && config('site.main_subdomain'));
    $image = asset(($image ?: ($current?->image ?: 'images/home-hero')).'-960.webp');
    $quoteHref = $hasForm ? '#quote' : null;
    $hasReviews = Testimonial::where('is_published', true)->when($current, fn ($q) => $q->where('category_id', $current->id))->exists();
    $areaLinks = \App\Models\Area::where('is_published', true)->where('category_id', $current?->id)->orderBy('sort')->get();
    $schema = array_merge([[
        '@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $brand, 'url' => Site::main(),
        'logo' => Site::main('images/logo.webp'), 'areaServed' => 'IE',
    ] + array_filter(['email' => $email, 'telephone' => $phone])], $schema);
@endphp
<!DOCTYPE html>
<html lang="en-IE" data-site-domain="{{ config('site.domain') }}" data-cookie-domain="{{ config('site.cookie_domain') }}">
<head>
    <meta charset="utf-8">
    <script>document.documentElement.classList.add('js')</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @if ($description)<meta name="description" content="{{ $description }}">@endif
    @if ($noindex)<meta name="robots" content="noindex, nofollow">@else<link rel="canonical" href="{{ $canonical }}">@endif
    <link rel="icon" href="{{ asset('images/favicon.webp') }}" type="image/webp">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brand }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:locale" content="en_IE">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#ffffff">
    @foreach ($schema as $block)
        <script type="application/ld+json">{!! json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @endforeach
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('consent', 'default', (function () {
            var s = /(?:^|; )pqd_consent=granted/.test(document.cookie) ? 'granted' : 'denied';
            return { ad_storage: s, ad_user_data: s, ad_personalization: s, analytics_storage: s };
        })());
    </script>
    @if ($adsId)
        {{-- Google Ads tag (gtag.js), loaded by the site. Consent Mode above keeps it cookieless until the visitor accepts. --}}
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $adsId }}"></script>
        <script>gtag('js', new Date()); gtag('config', '{{ $adsId }}');</script>
    @endif
    @if ($pixel)
        {{-- Meta Pixel, loaded by the site (not GTM). The queue below holds PageView/Lead; fbevents.js is only fetched once the visitor has accepted cookies. --}}
        <script>
            (function (w, d) {
                if (w.fbq) return;
                var n = w.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); };
                if (!w._fbq) w._fbq = n;
                n.push = n; n.loaded = true; n.version = '2.0'; n.queue = [];
                w.pqdLoadMeta = function () {
                    if (w.__pqdMeta) return;
                    w.__pqdMeta = 1;
                    var t = d.createElement('script');
                    t.async = true; t.src = 'https://connect.facebook.net/en_US/fbevents.js';
                    d.head.appendChild(t);
                };
                n('init', '{{ preg_replace('/\D/', '', $pixel) }}');
                n('track', 'PageView');
                if (/(?:^|; )pqd_consent=granted/.test(d.cookie)) w.pqdLoadMeta();
            })(window, document);
        </script>
    @endif
    {{ $head ?? '' }}
    @if ($gtm)
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@js($gtm));</script>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="theme-{{ $current?->accent ?? 'main' }}" x-data="{ menu: false, modal: false }" @keydown.escape.window="menu = false; modal = false">
    @if ($gtm)<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>@endif
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:m-2 focus:btn-navy">Skip to content</a>

    @if ($availability)<p class="bg-navy px-5 py-2 text-center text-sm text-white">{{ $availability }}</p>@endif

    @php($menu = ['Home' => Site::main()] + $categories->mapWithKeys(fn ($c) => [($c->content['nav_label'] ?? $c->name) => $c->url()])->all() + ['FAQs' => url('/faqs'), 'About' => Site::main('about'), 'Contact' => Site::main('contact')])
    <header class="sticky top-0 z-30 border-b border-line bg-white">
        <div class="wrap !max-w-7xl flex items-center justify-between gap-3 py-2.5 xl:gap-4 2xl:gap-6">
            <a href="{{ Site::main() }}" class="shrink-0"><x-logo /><span class="sr-only">{{ $brand }} home</span></a>
            <nav aria-label="Main" class="hidden xl:flex items-center gap-0.5 whitespace-nowrap text-sm font-medium text-navy">
                @foreach ($menu as $label => $href)
                    <a href="{{ $href }}" @class(['rounded-full px-2.5 py-2.5 hover:bg-mist 2xl:px-3', 'bg-mist font-bold' => ($current?->content['nav_label'] ?? $current?->name) === $label]) @if (($current?->content['nav_label'] ?? $current?->name) === $label) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex items-center gap-2">
                @if ($phone)<a class="hidden items-center gap-2 py-2 pr-1 font-bold whitespace-nowrap text-navy 2xl:flex" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}"><span class="grid size-9 place-items-center rounded-full bg-mist"><x-icon name="phone" class="size-[18px]" /></span>{{ $phone }}</a>
                    <a class="hidden size-11 place-items-center rounded-full border border-line text-navy hover:bg-mist sm:grid 2xl:hidden" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" aria-label="Call {{ $phone }}"><x-icon name="phone" class="size-5" /></a>@endif
                @if ($quoteHref)
                    <a href="{{ $quoteHref }}" class="btn-accent !min-h-11 !px-4 !py-2 !text-sm whitespace-nowrap"><span>Get <span class="hidden sm:inline">My Free </span>Quotes</span> <x-icon name="arrow" class="hidden size-4 sm:block" /></a>
                @else
                    <button type="button" class="btn-accent !min-h-11 !px-4 !py-2 !text-sm whitespace-nowrap" @click="modal = true"><span>Get <span class="hidden sm:inline">My Free </span>Quotes</span> <x-icon name="arrow" class="hidden size-4 sm:block" /></button>
                @endif
                <button type="button" class="xl:hidden rounded-ui border border-line p-2 min-h-11 min-w-11 text-navy" @click="menu = !menu" :aria-expanded="menu" aria-controls="mobile-menu">
                    <span class="sr-only">Menu</span>
                    <svg class="size-6 mx-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>
        <nav id="mobile-menu" aria-label="Mobile" class="xl:hidden border-t border-line" x-show="menu" x-cloak>
            <div class="wrap flex flex-col divide-y divide-line py-2 text-lg text-navy">
                @foreach ($menu as $label => $href)<a class="py-4" href="{{ $href }}">{{ $label }}</a>@endforeach
                @if ($phone)<a class="py-4 font-bold" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">Call {{ $phone }}</a>@endif
            </div>
        </nav>
    </header>

    <main id="main">{{ $slot }}</main>

    <footer @class(['bg-navy text-white/80 text-[0.95rem]', 'pb-20 lg:pb-0' => $hasForm])>
        <div class="wrap grid gap-10 py-16 sm:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr]">
            <div>
                <x-logo :dark="true" class="mb-5" />
                <p class="max-w-sm leading-7">{{ $brand }} is a quote-matching service. We put you in touch with independent local companies and don't carry out the work ourselves. Any agreement is between you and the company you choose. Prices and availability are set by each company.</p>
            </div>
            @php($link = 'inline-block py-2 hover:text-white hover:underline underline-offset-4')
            <div>
                <p class="mb-2 font-display text-lg font-bold text-white">Services</p>
                <ul>
                    @foreach ($categories as $c)<li><a class="{{ $link }}" href="{{ $c->url() }}">{{ $c->name }}</a></li>@endforeach
                    @if ($current?->services()->where('is_published', true)->exists())<li><a class="{{ $link }}" href="{{ url('/services') }}">All {{ strtolower($current->name) }} services</a></li>@endif
                </ul>
                @if ($areaLinks->isNotEmpty())
                    <p class="mt-5 mb-2 font-display text-lg font-bold text-white">Areas</p>
                    <ul>@foreach ($areaLinks as $a)<li><a class="{{ $link }}" href="{{ url('/areas/'.$a->slug) }}">{{ $a->name }}</a></li>@endforeach</ul>
                @endif
            </div>
            <div>
                <p class="mb-2 font-display text-lg font-bold text-white">Contact</p>
                <ul>
                    @if ($phone)<li><a class="{{ $link }}" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">{{ $phone }}</a></li>@endif
                    @if ($email)<li><a class="{{ $link }}" href="mailto:{{ $email }}">{{ $email }}</a></li>@endif
                    @if (Setting::get('address'))<li class="whitespace-pre-line py-2">{{ Setting::get('address') }}</li>@endif
                    <li><a class="{{ $link }}" href="{{ Site::main('contact') }}">Contact us</a></li>
                    <li><a class="{{ $link }}" href="{{ url('/faqs') }}">FAQs</a></li>
                    @if ($hasReviews)<li><a class="{{ $link }}" href="{{ url('/reviews') }}">Reviews</a></li>@endif
                </ul>
            </div>
            <div>
                <p class="mb-2 font-display text-lg font-bold text-white">Legal</p>
                <ul>
                    <li><a class="{{ $link }}" href="{{ Site::main('privacy-policy') }}">Privacy Policy</a></li>
                    <li><a class="{{ $link }}" href="{{ Site::main('terms') }}">Terms and Conditions</a></li>
                    <li><button type="button" class="{{ $link }} cursor-pointer" onclick="window.dispatchEvent(new CustomEvent('cookie-settings'))">Cookie settings</button></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/15"><p class="wrap py-5 text-sm">© {{ date('Y') }} {{ Setting::get('legal_name', $brand) }}</p></div>
    </footer>

    @if ($hasForm)
        {{-- Phones: keep the way back to the form in reach once it has scrolled off. --}}
        <div x-data="stickyCta" x-show="show" x-cloak class="fixed inset-x-0 bottom-0 z-40 flex gap-2 border-t border-line bg-white p-3 lg:hidden">
            @if ($phone)<a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="btn-outline flex-1">Call Now</a>@endif
            <a href="#quote" class="btn-accent flex-[2]">Get My Free Quotes</a>
        </div>
    @else
        <div class="fixed inset-0 z-40 overflow-y-auto bg-navy/80 p-3 sm:p-8" x-show="modal" x-cloak x-trap.noscroll="modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
            <div class="panel mx-auto max-w-xl" @click.outside="modal = false">
                <div class="mb-4 flex items-start justify-between gap-4">
                    <h2 id="modal-title" class="!text-2xl">{{ $current ? $current->content['form_heading'] : 'What do you need help with?' }}</h2>
                    <button type="button" class="btn-outline !min-h-11 !px-3 !py-2 !text-sm" @click="modal = false">Close</button>
                </div>
                @if ($current)
                    <x-enquiry-form :category="$current" prefix="modal" />
                @else
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($categories as $c)<a class="btn-{{ $c->accent }}" href="{{ $c->url() }}#quote">{{ $c->content['quote_label'] }}</a>@endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div x-data="consent" x-show="open" x-cloak @cookie-settings.window="open = true" class="fixed inset-x-0 bottom-0 z-50 border-t border-line bg-white px-3 py-2.5 shadow-2xl sm:inset-x-auto sm:bottom-3 sm:left-3 sm:max-w-xs sm:rounded-panel sm:border sm:p-4" role="region" aria-label="Cookie consent">
        <p class="text-xs leading-5">Essential cookies run the forms. Analytics and ads cookies only if you accept. <a class="underline" href="{{ Site::main('privacy-policy') }}">Privacy Policy</a></p>
        <div class="mt-2 grid grid-cols-2 gap-2">
            <button type="button" class="btn-outline !min-h-11 !py-1.5 !text-sm" @click="choose(false)">Reject</button>
            <button type="button" class="btn-navy !min-h-11 !py-1.5 !text-sm" @click="choose(true)">Accept</button>
        </div>
    </div>
</body>
</html>
