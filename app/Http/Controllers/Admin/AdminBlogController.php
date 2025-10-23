<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blogs;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminBlogController extends Controller
{
    public function index()
    {
        $blogs = Blogs::latest()->get();
        return view('Admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('Admin.blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'post_date'   => 'nullable|date',
            'author'      => 'nullable|string|max:150',
            'category_id' => 'nullable|integer',
        ]);

        $blog = new Blogs();
        $blog->title = $request->title;
        $blog->description = $request->description;
        $blog->post_date = $request->post_date;
        $blog->author = $request->author;
        $blog->category_id = $request->category_id;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/blog'), $filename);
            $blog->image = $filename;
        }

        $blog->save();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post added successfully.');
    }

    public function edit($id)
    {
        $blog = Blogs::findOrFail($id);
        return view('Admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blogs::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'post_date'   => 'nullable|date',
            'author'      => 'nullable|string|max:150',
            'category_id' => 'nullable|integer',
        ]);

        $blog->title = $request->title;
        $blog->description = $request->description;
        $blog->post_date = $request->post_date;
        $blog->author = $request->author;
        $blog->category_id = $request->category_id;

        if ($request->hasFile('image')) {
            if ($blog->image && file_exists(public_path('assets/img/blog/' . $blog->image))) {
                unlink(public_path('assets/img/blog/' . $blog->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/blog'), $filename);
            $blog->image = $filename;
        }

        $blog->save();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy($id)
    {
        $blog = Blogs::findOrFail($id);

        if ($blog->image && file_exists(public_path('assets/img/blog/' . $blog->image))) {
            unlink(public_path('assets/img/blog/' . $blog->image));
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post deleted successfully.');
    }
    public function exportPdf()
    {
        // Ambil semua data blog, diurutkan dari yang terbaru (sesuai dengan index() )
        $blogs = Blogs::latest()->get();

        // Load view 'Admin.blogs.export_pdf' dengan data blogs
        $pdf = Pdf::loadView('Admin.blogs.export_pdf', compact('blogs'));

        // Unduh file PDF dengan nama 'blogs_list.pdf'
        return $pdf->download('blogs_list.pdf');
    }
}
