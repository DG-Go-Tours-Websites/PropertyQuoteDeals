<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\Images;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        return view('admin.media', ['items' => Media::latest()->paginate(24)]);
    }

    public function store(Request $request, Images $images)
    {
        $data = $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,webp|max:8192',
            'alt' => 'required|string|max:200',
            'credit' => 'required|string|max:300',
        ]);
        Media::create(['path' => $images->store($request->file('file')), 'alt' => $data['alt'], 'credit' => $data['credit']]);

        return back()->with('status', 'Image uploaded.');
    }

    public function destroy(Media $media, Images $images)
    {
        $images->delete($media->path);
        $media->delete();

        return back()->with('status', 'Image deleted.');
    }
}
