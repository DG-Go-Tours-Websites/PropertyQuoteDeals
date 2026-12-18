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
        $isAdmin = auth()->user()->hasRole("admin");
        $res = fn ($key, $label, $icon) => [$label, route('admin.resource.index', $key), 'admin/manage/'.$key.'*', $icon];
        $groups = [
            'Overview' => [['Dashboard', route('admin.dashboard'), 'admin', 'dashboard'], ['Enquiries', route('admin.enquiries.index'), 'admin/enquiries*', 'inbox']],
        ];
        $canEdit = auth()->user()->canEditContent();
        $groups += $canEdit ? [
            'Website content' => [$res('services', 'Services', 'briefcase'), $res('categories', 'Service categories', 'folder'), $res('areas', 'Service areas', 'pin'), $res('pages', 'Pages', 'page'), $res('faqs', 'FAQs', 'question'), $res('testimonials', 'Testimonials', 'chat'), ['Media library', route('admin.media.index'), 'admin/media*', 'image']],
            'Partners' => [$res('companies', 'Partner companies', 'building')],
        ] : [];
        $settingsMenu = [];
        if ($isAdmin) {
            $groups['System'] = [$res("users", "Users", "users")];
            foreach (\App\Http\Controllers\Admin\SettingsController::SECTIONS as $slug => [$sLabel, $sIcon]) {
                $settingsMenu[] = [$sLabel, route('admin.settings', $slug), $slug === 'business' ? ['admin/settings', 'admin/settings/business'] : ['admin/settings/'.$slug], $sIcon];
            }
            $settingsMenu[] = ['Google Sheet log', route('admin.lead-sheet.edit'), ['admin/lead-sheet*'], 'sheet'];
        }
        $settingsOpen = $isAdmin && (request()->is('admin/settings*') || request()->is('admin/lead-sheet*'));
    @endphp
    <div class="adm-shell">
        <div class="adm-scrim" x-show="menu" x-cloak @click="menu = false"></div>
        <aside class="adm-side" :class="menu && 'is-open'" aria-label="Admin">
            <div class="adm-brand"><a href="{{ route('admin.dashboard') }}" aria-label="Property Quote Deals admin"><x-logo dark class="!h-11 sm:!h-11"/></a></div>
            <nav class="adm-nav">
                @foreach ($groups as $group => $items)
                    <p class="adm-group">{{ $group }}</p>
                    @foreach ($items as [$label, $href, $match, $icon])
                        <a href="{{ $href }}" @class(['adm-link', 'is-active' => request()->is($match)])><x-admin-icon :name="$icon"/>{{ $label }}</a>
                    @endforeach
                    @if ($group === 'System' && $settingsMenu)
                        <div x-data="{ open: @js($settingsOpen) }">
                            <button type="button" class="adm-link w-full cursor-pointer" :class="open && 'is-parent'" @click="open = !open" :aria-expanded="open">
                                <x-admin-icon name="cog"/><span class="flex-1 text-left">Settings</span><x-admin-icon name="chevron" class="adm-chev" ::class="open && 'rotate-180'"/>
                            </button>
                            <div x-show="open" x-cloak class="adm-sub">
                                @foreach ($settingsMenu as [$label, $href, $matches, $icon])
                                    <a href="{{ $href }}" @class(['adm-link', 'is-active' => request()->is($matches)])><x-admin-icon :name="$icon"/>{{ $label }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </nav>
            <div class="adm-user">
                <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-white/60">{{ auth()->user()->email }}</p>
                <p class="mb-3 text-xs font-semibold text-pest">{{ auth()->user()->role_label }}</p>
                <div class="flex gap-2 text-sm">
                    <a class="adm-mini" href="{{ \App\Support\Site::main() }}" target="_blank" rel="noopener">View site</a>
                    <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="adm-mini cursor-pointer">Sign out</button></form>
                </div>
            </div>
        </aside>
        <div class="adm-main">
            <header class="adm-top">
                <button type="button" class="adm-burger" @click="menu = true" aria-label="Open menu">☰</button>
                <a href="{{ route('admin.dashboard') }}" aria-label="Property Quote Deals admin"><x-logo dark class="!h-9 sm:!h-9"/></a>
            </header>
            <main class="adm-page">
                <div class="adm-head"><h1>{{ $title }}</h1>@if ($actions)<div class="flex flex-wrap gap-2">{{ $actions }}</div>@endif</div>
                @include('admin._flash')
                {{ $slot }}
            </main>
        </div>
    </div>
@else
    <main class="mx-auto grid min-h-screen w-full max-w-[26rem] content-center px-4 py-10">
        <div class="rounded-panel border border-line bg-white p-6 shadow-[0_8px_30px_rgba(26,31,51,.07)] sm:p-8">
            <a href="{{ \App\Support\Site::main() }}" class="mb-6 flex justify-center" aria-label="Property Quote Deals"><x-logo class="!h-14 sm:!h-14"/></a>
            <h1 class="mb-1 text-center !text-2xl !leading-tight !tracking-tight">{{ $title }}</h1>
            <p class="mb-6 text-center text-sm text-muted">Admin area for Property Quote Deals</p>
            @include('admin._flash')
            {{ $slot }}
        </div>
    </main>
@endauth
</body>
</html>
