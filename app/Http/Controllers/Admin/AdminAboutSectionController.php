<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSections;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminAboutSectionController extends Controller
{
    public function index()
    {
        $abouts = AboutSections::latest()->get();
        return view('Admin.about.index', compact('abouts'));
    }

    public function create()
    {
        return view('Admin.about.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $about = new AboutSections();
        $about->title = $request->title;
        $about->content = $request->content;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/gallery'), $filename);
            $about->image_url = $filename;
        }

        $about->save();

        return redirect()->route('admin.about.index')->with('success', 'About section added successfully.');
    }

    public function edit($id)
    {
        $about = AboutSections::findOrFail($id);
        return view('Admin.about.edit', compact('about'));
    }

    public function update(Request $request, $id)
    {
        $about = AboutSections::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $about->title = $request->title;
        $about->content = $request->content;

        if ($request->hasFile('image')) {
            if ($about->image_url && file_exists(public_path('assets/img/gallery/' . $about->image_url))) {
                unlink(public_path('assets/img/gallery/' . $about->image_url));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/gallery'), $filename);
            $about->image_url = $filename;
        }

        $about->save();

        return redirect()->route('admin.about.index')->with('success', 'About section updated successfully.');
    }

    public function destroy($id)
    {
        $about = AboutSections::findOrFail($id);

        if ($about->image_url && file_exists(public_path('assets/img/gallery/' . $about->image_url))) {
            unlink(public_path('assets/img/gallery/' . $about->image_url));
        }

        $about->delete();

        return redirect()->route('admin.about.index')->with('success', 'About section deleted successfully.');
    }
     public function exportPdf()
    {
        $abouts = AboutSections::all();
        $pdf = Pdf::loadView('Admin.about.export_pdf', compact('abouts'));
        return $pdf->download('about_sections.pdf');
    }
}
