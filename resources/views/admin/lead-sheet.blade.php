<x-admin title="Google Sheet log">
    <div class="max-w-3xl space-y-4">
        <div class="card space-y-3 text-sm leading-6">
            <p>Sheet log: @if ($on)<strong class="text-drain">ON</strong> — every new enquiry is added to the sheet.@else<strong class="text-danger">OFF</strong> — enquiries are saved here but not added to the sheet until both values below are set.@endif</p>
            <p class="text-muted">Every form submission is added as a new row, with one tab per service ({{ $tabs->implode(', ') ?: 'Pest Control, Drain Cleaning' }}). All stored fields are included: contact details, the quiz answers, the consent record and every UTM and click-ID value for first and latest touch.</p>
            @if ($on)
                <p class="text-muted">Leads in the sheet: <strong>{{ $counts['synced'] ?? 0 }}</strong> · waiting: <strong>{{ $counts['pending'] ?? 0 }}</strong> · failed: <strong>{{ $counts['failed'] ?? 0 }}</strong> · from before it was connected: <strong>{{ $counts['disabled'] ?? 0 }}</strong></p>
                @if ($lastError)<p class="rounded-ui border border-danger p-3 text-danger">Last error: {{ $lastError }}</p>@endif
            @endif
        </div>

        <form method="post" action="{{ route('admin.lead-sheet.update') }}" class="card space-y-4">
            @csrf @method('PUT')
            <h2 class="!text-lg">Connection</h2>
            <p class="text-sm">Follow <code>docs/reference/LEAD_SHEET.md</code> (about 3 minutes): paste the script into the sheet, deploy it as a web app, then paste its address and your chosen secret here and into the script.</p>
            <div>
                <label class="label" for="url">Web app URL</label>
                <input class="input font-mono text-sm" id="url" name="url" value="{{ old('url', $url) }}" placeholder="https://script.google.com/macros/s/.../exec" autocomplete="off" required>
            </div>
            <div>
                <label class="label" for="secret">Secret</label>
                <input class="input font-mono text-sm" id="secret" name="secret" type="password" placeholder="{{ $on ? 'Saved. Leave blank to keep it.' : 'The same secret you put in the script' }}" autocomplete="new-password">
                <p class="mt-1 text-sm text-muted">Stored encrypted and never shown again.</p>
            </div>
            <button class="btn-navy">Save</button>
        </form>

        <div class="card space-y-3">
            <h2 class="!text-lg">Send a test row</h2>
            <p class="text-sm">Adds one labelled row to a "Connection test" tab in your sheet. Save first.</p>
            @error('test')<p class="rounded-ui border border-danger p-3 text-sm text-danger" role="alert">{{ $message }}</p>@enderror
            <form method="post" action="{{ route('admin.lead-sheet.test') }}">@csrf<button class="btn-navy" @disabled(! $on)>Send a test row</button></form>
        </div>

        @if ($on)
            <div class="card space-y-3">
                <h2 class="!text-lg">Send leads the sheet is missing</h2>
                <p class="text-sm">Leads that failed or are waiting are retried on their own every few minutes when the server's scheduled task runs. Use these to do it now.</p>
                <div class="flex flex-wrap gap-2">
                    <form method="post" action="{{ route('admin.lead-sheet.sync') }}">@csrf<button class="btn-outline">Send waiting and failed leads</button></form>
                    <form method="post" action="{{ route('admin.lead-sheet.sync') }}">@csrf<input type="hidden" name="past" value="1"><button class="btn-outline">Also send leads from before it was connected</button></form>
                </div>
                <p class="text-sm text-muted">Sends up to 25 per press. A lead already in the sheet is never added twice.</p>
            </div>
            <form method="post" action="{{ route('admin.lead-sheet.disconnect') }}" onsubmit="return confirm('Stop adding enquiries to the sheet?')">@csrf @method('DELETE')<button class="text-sm underline text-danger cursor-pointer">Disconnect the sheet</button></form>
        @endif
    </div>
</x-admin>
