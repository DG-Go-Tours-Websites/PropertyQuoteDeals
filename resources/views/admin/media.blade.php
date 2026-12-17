<x-admin title="Media library">
    <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="card mb-4 grid max-w-3xl gap-3">
        @csrf
        <div><label class="label" for="file">Image (JPG, PNG or WebP, up to 8 MB)</label><input class="input" id="file" type="file" name="file" required accept="image/jpeg,image/png,image/webp"></div>
        <div><label class="label" for="alt">Description (alt text)</label><input class="input" id="alt" name="alt" required></div>
        <div><label class="label" for="credit">Source and licence</label><input class="input" id="credit" name="credit" required></div>
        <div><button class="btn-navy">Upload</button></div>
    </form>
    <ul class="grid gap-3 sm:grid-cols-3 xl:grid-cols-4">
        @foreach ($items as $item)
            <li class="card text-sm">
                <img src="{{ asset($item->path.'-480.webp') }}" alt="{{ $item->alt }}" class="mb-2 aspect-[3/2] w-full object-cover" loading="lazy">
                <p class="font-semibold">{{ $item->alt }}</p><p class="text-muted">{{ $item->credit }}</p>
                <form method="post" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Delete this image?')">@csrf @method('DELETE')<button class="underline text-danger cursor-pointer">Delete</button></form>
            </li>
        @endforeach
    </ul>
    <div class="mt-4">{{ $items->links() }}</div>
</x-admin>
