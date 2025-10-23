<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfiles;
use App\Models\Blogs;
use App\Models\BlogCategories;

class BlogController extends Controller
{
    public function index()
    {
        $company = CompanyProfiles::first(); 
        $blogs = Blogs::with('category')->orderByDesc('post_date')->get();
        $categories = BlogCategories::with('blogs')->get();
        return view('blog', compact('blogs', 'categories','company'));
    }
    public function show($id)
{   
    $company = CompanyProfiles::first(); 
    $blogs = Blogs::with('category')->findOrFail($id);
    $categories = BlogCategories::withCount('blogs')->get();
    $previous = Blogs::where('id', '<', $id)->orderBy('id', 'desc')->first();
    $next = Blogs::where('id', '>', $id)->orderBy('id', 'asc')->first();
    $recentBlogs = Blogs::latest()->take(4)->get();
    return view('blog_details', compact('blogs', 'categories', 'previous', 'next', 'recentBlogs','company'));
}

}
