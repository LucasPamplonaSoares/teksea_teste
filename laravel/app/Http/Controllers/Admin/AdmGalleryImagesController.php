<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdmGalleryImagesController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('images')->latest()->get();
        return view('backend.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('backend.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'date'        => 'required|date',
            'images.*'    => 'image|mimes:jpeg,png,jpg,gif',
        ]);

        $gallery = Gallery::create([
            'title'     => $request->title,
            'date'      => $request->date,
            'user_id'   => auth()->id(),
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filePath = $image->store('gallery', 'public');

                GalleryImage::create([
                    'gallery_id' => $gallery->id,
                    'image_path'       => $filePath,
                ]);
            }
        }

        return redirect()->route('gallery.index')->with('success', 'Galeria criada com sucesso!');
    }

    public function edit(Gallery $gallery)
    {
        $images = $gallery->images; // Relacionamento hasMany
        return view('backend.gallery.edit', compact('gallery', 'images'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'date'      => 'required|date',
            'images.*'  => 'image|mimes:jpeg,png,jpg,gif',
        ]);

        $gallery->update([
            'title' => $request->title,
            'date'  => $request->date,
        ]);

        // Upload de novas imagens
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filePath = $image->store('gallery', 'public');

                GalleryImage::create([
                    'gallery_id' => $gallery->id,
                    'image_path'       => $filePath,
                ]);
            }
        }

        return redirect()->route('gallery.index')->with('success', 'Galeria atualizada com sucesso!');
    }


    public function destroy(Gallery $gallery)
    {
        foreach ($gallery->images as $image) {
            Storage::delete($image->image_path);
            $image->delete();
        }
        $gallery->delete();

        return redirect()->route('gallery.index')->with('success', 'Galeria excluída com sucesso.');
    }

    public function destroyImage(GalleryImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Imagem removida com sucesso!');
    }

}
