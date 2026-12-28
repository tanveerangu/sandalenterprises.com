<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;

class GalleryCategoryController extends Controller
{
    public function index()
    {
        $galleryCategories =  GalleryCategory::get();
        return view('admin.galleryCategories.index', compact('galleryCategories'));
    }

    public function create()
    {
        return view('admin.galleryCategories.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string',
            'slug' => 'required|string|max:255|unique:gallery_categories,slug|regex:/^[a-z0-9-]+$/',
        ]);

        GalleryCategory::create([
            'title' => $request->title,
            'slug' => $request->slug,
        ]);

        return redirect()->route('admin.galleryCategories.index')->with('success', 'Category Created successfully!');
    }

    public function edit($slug)
    {
        $galleryCategory = GalleryCategory::where('slug', $slug)->first();
        return view('admin.galleryCategories.edit', compact('galleryCategory'));
    }

    public function update(Request $request, $slug)
    {
        $galleryCategory = GalleryCategory::where('slug', $slug)->firstOrFail();

        $request->validate([
            'title' => 'required|string',
            'slug' => 'required|string|max:255|unique:gallery_categories,slug,' . $galleryCategory->id . '|regex:/^[a-z0-9-]+$/',
        ]);

        $galleryCategory->update([
            'title' => $request->title,
            'slug' => $request->slug,
        ]);

        return redirect()->route('admin.galleryCategories.edit', $galleryCategory->slug)->with('success', 'Category updated successfully!');
    }


    public function delete($slug)
    {
        $galleryCategory = GalleryCategory::where('slug', $slug)->first();
        $galleryCategory->delete();
        return redirect()->route('admin.galleryCategories.index')->with('success', 'Category Deleted successfully!');
    }

    public function multipleDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
        ], [
            'ids.required' => 'Please select the item(s) to delete.',
        ]);

        GalleryCategory::whereIn('id', $request->ids)->delete();

        return redirect()->route('admin.galleryCategories.index')
            ->with('success', 'Selected gallery categories deleted successfully.');
    }
}
