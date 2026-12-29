<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $product_categories = ProductCategory::get();
        $home_products = Product::with('images')->take(8)->get();
        $home_blogs = Blog::get();
        $testimonials = Testimonial::get();
        return view('front.index', compact('product_categories', 'home_products', 'home_blogs', 'testimonials'));
    }
    public function about()
    {
        $testimonials = Testimonial::get();
        return view('front.about', compact('testimonials'));
    }

    public function home1()
    {
        return view('front.home1', $this->index()->getData());
    }
    public function about1()
    {
        return view('front.about1', $this->about()->getData());
    }

    public function products(Request $request)
    {
        $product_categories = ProductCategory::with('products')->get();

        if ($request->has('category_id') && !empty($request->category_id)) {
            // Get the selected category
            $category = ProductCategory::with('children')->find($request->category_id);

            // Get all child (and sub-child) category IDs recursively
            $categoryIds = $this->getAllCategoryIds($category);

            // Get products where category_id is in this list
            $products = Product::with('images')->whereIn('category_id', $categoryIds)->get();
        } else {
            $products = Product::with('images')->get();
        }

        return view('front.products', compact('products', 'product_categories'));
    }

    private function getAllCategoryIds(ProductCategory $category)
    {
        $ids = [$category->id];

        foreach ($category->children as $child) {
            $ids = array_merge($ids, $this->getAllCategoryIds($child));
        }

        return $ids;
    }


    public function blogs()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->paginate(9);
        return view('front.blogs', compact('blogs'));
    }
    public function blogDetails($slug)
    {
        $blogs = Blog::where('slug', $slug)->firstOrFail();
        $latestBlogs = Blog::orderBy('created_at', 'desc')->take(6)->get();

        return view('front.blog-details', compact('blogs', 'latestBlogs'));
    }
    public function catalog()
    {
        return view('front.catalog');
    }
    public function infrastructure()
    {
        $infrastructure = Gallery::get();
        $infrastructure_categories = GalleryCategory::get();
        return view('front.infrastructure', compact('infrastructure', 'infrastructure_categories'));
    }

    public function infrastructureCategory($slug)
    {
        $infrastructure_categories = GalleryCategory::get();
        $infrastructure_category = GalleryCategory::where('slug', $slug)->with('galleries')->firstOrFail();

        return view('front.infrastructure-category', compact('infrastructure_categories', 'infrastructure_category'));
    }


    public function contact()
    {
        return view('front.contact');
    }
}
