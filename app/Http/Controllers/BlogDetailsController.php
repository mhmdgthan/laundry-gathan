<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfiles;
use App\Models\Blogs;

class BlogDetailsController extends Controller
{
    public function index($id)
    {
        $company = CompanyProfiles::first(); 
        $blog = Blogs::findOrFail($id);
        return view('blog_details', compact('company','blog'));
    }
}
