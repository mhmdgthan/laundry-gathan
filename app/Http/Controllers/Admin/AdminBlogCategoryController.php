<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategories; 
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminBlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategories::latest()->get();
        return view('Admin.blog_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('Admin.blog_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:150|unique:blog_categories,category_name',
        ]);

        BlogCategories::create([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('admin.blog_categories.index')->with('success', 'Kategori berhasil ditambahkan! ✅');
    }

    public function edit($id)
    {
        $category = BlogCategories::findOrFail($id);
        return view('Admin.blog_categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = BlogCategories::findOrFail($id);
        
        $request->validate([
            'category_name' => 'required|string|max:150|unique:blog_categories,category_name,' . $id,
        ]);

        $category->update([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('admin.blog_categories.index')->with('success', 'Kategori berhasil diperbarui! 📝');
    }
    public function destroy($id)
    {
        $category = BlogCategories::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.blog_categories.index')->with('success', 'Kategori berhasil dihapus! 🗑️');
    }
    public function exportPdf()
    {
        // Ambil semua data kategori
        $categories = BlogCategories::latest()->get();

        // Load view 'Admin.blog_categories.export_pdf' dengan data categories
        $pdf = Pdf::loadView('Admin.blog_categories.export_pdf', compact('categories'));

        // Unduh file PDF dengan nama 'blog_categories_list.pdf'
        return $pdf->download('blog_categories_list.pdf');
    }
}