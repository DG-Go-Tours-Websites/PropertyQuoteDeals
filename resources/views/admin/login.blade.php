<x-admin title="Sign in">
    <form method="post" action="{{ route('login') }}" class="card max-w-sm space-y-4">
        @csrf
        <div><label class="label" for="login">Email or username</label><input class="input" id="login" type="text" name="login" value="{{ old('login') }}" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false"></div>
        <div><label class="label" for="password">Password</label><input class="input" id="password" type="password" name="password" required autocomplete="current-password"></div>
        <label class="flex gap-2 text-sm"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <button class="btn-navy w-full">Sign in</button>
    </form>
</x-admin>
