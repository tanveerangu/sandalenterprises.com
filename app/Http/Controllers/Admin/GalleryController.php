<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use App\Tarits\ImageUploadTrait;

class GalleryController extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $galleries = Gallery::with('category')->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        $categories = GalleryCategory::get();
        return view('admin.galleries.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string',
            'content' => 'nullable',
            'category_id' => 'nullable',
            'image_url' => 'required',
            'image_url.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
        ]);

        if ($request->hasFile('image_url')) {
            foreach ($request->file('image_url') as $image) {
                $imagePath = $this->uploadImage($image, 'uploads/galleries');

                Gallery::create([
                    'title' => $request->title,
                    'content' => $request->content,
                    'category_id' => $request->category_id,
                    'image_url' => $imagePath,
                ]);
            }
        }

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery images created successfully!');
    }

    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        $categories = GalleryCategory::get();
        return view('admin.galleries.edit', compact('gallery', 'categories'));
    }


    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string',
            'content' => 'nullable',
            'category_id' => 'nullable',
            'image_url.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
        ]);

        if ($request->hasFile('image_url')) {
            foreach ($request->file('image_url') as $image) {
                $imagePath = $this->uploadImage($image, 'uploads/galleries');

                // Create new Gallery records for each uploaded image
                Gallery::create([
                    'title' => $request->title,
                    'content' => $request->content,
                    'image_url' => $imagePath,
                    'category_id' => $request->category_id
                ]);
            }
        } else {
            // If no new images, just update the title of the current gallery
            $gallery->update([
                'title' => $request->title,
                'content' => $request->content,
                'category_id' => $request->category_id
            ]);
        }

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery updated successfully!');
    }




    public function delete($id)
    {
        $gallery = Gallery::where('id', $id)->first();

        if ($gallery->image_url && file_exists(public_path($gallery->image_url))) {
            unlink(public_path($gallery->image_url));
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery image Deleted successfully!');
    }

    public function multipleDelete(Request $request)
    {

        $request->validate([
            'ids' => 'required|array',
        ], [
            'ids.required' => 'Please select the item(s) to delete.',
        ]);

        $galleries = Gallery::whereIn('id', $request->ids)->get();

        foreach ($galleries as $item) {
            if ($item->image_url && file_exists(public_path($item->image_url))) {
                unlink(public_path($item->image_url));
            }
        }
        Gallery::whereIn('id', $request->ids)->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery images deleted successfully.');
    }


    public function reorder(Request $request)
    {
        foreach ($request->order as $orderData) {
            Gallery::where('id', $orderData['id'])->update(['order' => $orderData['position']]);
        }
        return redirect()->route('admin.galleries.index')->with('success', 'Gallery order updated successfully!');
    }
}
