@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | Admin</title>
    <link rel="icon" href="{{ asset('images/favicon.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mist" x-data="{ menu: false }">
    @auth
        @php($links = ['Dashboard' => route('admin.dashboard'), 'Enquiries' => route('admin.enquiries.index')]
            + collect(\App\Support\AdminResources::all())->except(auth()->user()->role === 'admin' ? [] : ['users'])->mapWithKeys(fn ($label, $key) => [$label => route('admin.resource.index', $key)])->all()
            + ['Media library' => route('admin.media.index')] + (auth()->user()->role === 'admin' ? ['Settings' => route('admin.settings'), 'Google Sheet log' => route('admin.lead-sheet.edit')] : []))
        <header class="bg-navy text-white">
            <div class="flex items-center justify-between gap-3 px-4 py-3">
                <p class="font-semibold">Property Quote Deals admin</p>
                <div class="flex items-center gap-2 text-sm">
                    <a class="underline" href="{{ \App\Support\Site::main() }}">View site</a>
                    <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="underline cursor-pointer">Sign out</button></form>
                    <button type="button" class="lg:hidden rounded-ui border border-white/30 px-3 py-2" @click="menu = !menu" :aria-expanded="menu">Menu</button>
                </div>
            </div>
        </header>
    @endauth
    <div class="lg:flex">
        @auth
            <nav aria-label="Admin" class="bg-white border-b border-line p-2 lg:block lg:min-h-screen lg:w-56 lg:shrink-0 lg:border-r" :class="menu ? 'block' : 'hidden'">
                @foreach ($links as $label => $href)
                    <a href="{{ $href }}" @class(['block rounded-ui px-3 py-2.5 text-sm font-medium hover:bg-mist', 'bg-mist font-semibold text-navy' => url()->current() === $href])>{{ $label }}</a>
                @endforeach
            </nav>
        @endauth
        <main class="min-w-0 flex-1 p-4 sm:p-6">
            <h1 class="!text-2xl mb-5">{{ $title }}</h1>
            @if (session('status'))<p class="mb-4 rounded-ui border border-drain bg-white p-3 text-sm font-medium" role="status">{{ session('status') }}</p>@endif
            @if ($errors->any())<ul class="mb-4 rounded-ui border border-danger bg-white p-3 text-sm text-danger" role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
            {{ $slot }}
        </main>
    </div>
</body>
</html>
