@props(['title', 'actions' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | Admin</title>
    <link rel="icon" href="{{ asset('images/favicon.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="adm" x-data="{ menu: false }" @keydown.escape.window="menu = false">
@auth
    @php
        $isAdmin = auth()->user()->role === 'admin';
        $res = fn ($key, $label) => [$label, route('admin.resource.index', $key), 'admin/'.$key.'*'];
        $groups = [
            'Overview' => [['Dashboard', route('admin.dashboard'), 'admin'], ['Enquiries', route('admin.enquiries.index'), 'admin/enquiries*']],
            'Website content' => [$res('services', 'Services'), $res('categories', 'Service categories'), $res('areas', 'Service areas'), $res('pages', 'Pages'), $res('faqs', 'FAQs'), $res('testimonials', 'Testimonials'), ['Media library', route('admin.media.index'), 'admin/media*']],
            'Partners' => [$res('companies', 'Partner companies')],
        ];
        if ($isAdmin) {
            $groups['System'] = [$res('users', 'Admin users'), ['Settings', route('admin.settings'), 'admin/settings*'], ['Google Sheet log', route('admin.lead-sheet.edit'), 'admin/lead-sheet*']];
        }
    @endphp
    <div class="adm-shell">
        <div class="adm-scrim" x-show="menu" x-cloak @click="menu = false"></div>
        <aside class="adm-side" :class="menu && 'is-open'" aria-label="Admin">
            <div class="adm-brand"><span class="adm-mark" aria-hidden="true">PQ</span><div><p class="font-bold leading-tight">Property Quote Deals</p><p class="text-xs text-white/60">Admin</p></div></div>
            <nav class="adm-nav">
                @foreach ($groups as $group => $items)
                    <p class="adm-group">{{ $group }}</p>
                    @foreach ($items as [$label, $href, $match])
                        <a href="{{ $href }}" @class(['adm-link', 'is-active' => request()->is($match) && ! ($match === 'admin' && ! request()->is('admin'))])>{{ $label }}</a>
                    @endforeach
                @endforeach
            </nav>
            <div class="adm-user">
                <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                <p class="mb-3 truncate text-xs text-white/60">{{ auth()->user()->email }}</p>
                <div class="flex gap-2 text-sm">
                    <a class="adm-mini" href="{{ \App\Support\Site::main() }}" target="_blank" rel="noopener">View site</a>
                    <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="adm-mini cursor-pointer">Sign out</button></form>
                </div>
            </div>
        </aside>
        <div class="adm-main">
            <header class="adm-top">
                <button type="button" class="adm-burger" @click="menu = true" aria-label="Open menu">☰</button>
                <p class="font-bold">Property Quote Deals</p>
            </header>
            <main class="adm-page">
                <div class="adm-head"><h1>{{ $title }}</h1>@if ($actions)<div class="flex flex-wrap gap-2">{{ $actions }}</div>@endif</div>
                @include('admin._flash')
                {{ $slot }}
            </main>
        </div>
    </div>
@else
    <main class="mx-auto grid min-h-screen max-w-md content-center gap-6 p-5">
        <div class="text-center"><span class="adm-mark mx-auto" aria-hidden="true">PQ</span><h1 class="mt-3">{{ $title }}</h1><p class="text-sm text-muted">Property Quote Deals admin</p></div>
        @include('admin._flash')
        {{ $slot }}
    </main>
@endauth
</body>
</html>
