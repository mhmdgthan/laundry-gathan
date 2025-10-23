<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSections;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminHeroSectionController extends Controller
{
    public function index()
    {
        $heroes = HeroSections::latest()->get();
        return view('Admin.hero_sections.index', compact('heroes'));
    }

    public function create()
    {
        return view('Admin.hero_sections.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'image_url' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $hero = new HeroSections();
        $hero->title = $request->title;
        $hero->subtitle = $request->subtitle;
        $hero->button_text = $request->button_text;
        $hero->button_link = $request->button_link;

        if ($request->hasFile('image_url')) {
            $file = $request->file('image_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/hero'), $filename);
            $hero->image_url = $filename;
        }

        $hero->save();

        return redirect()->route('admin.hero_sections.index')->with('success', 'Hero section added successfully.');
    }

    public function edit($id)
    {
        $hero = HeroSections::findOrFail($id);
        return view('Admin.hero_sections.edit', compact('hero'));
    }

    public function update(Request $request, $id)
    {
        $hero = HeroSections::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'image_url' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $hero->title = $request->title;
        $hero->subtitle = $request->subtitle;
        $hero->button_text = $request->button_text;
        $hero->button_link = $request->button_link;

        if ($request->hasFile('image_url')) {
            if ($hero->image_url && file_exists(public_path('assets/img/hero/' . $hero->image_url))) {
                unlink(public_path('assets/img/hero/' . $hero->image_url));
            }

            $file = $request->file('image_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/hero'), $filename);
            $hero->image_url = $filename;
        }

        $hero->save();

        return redirect()->route('admin.hero_sections.index')->with('success', 'Hero section updated successfully.');
    }

    public function destroy($id)
    {
        $hero = HeroSections::findOrFail($id);

        if ($hero->image_url && file_exists(public_path('assets/img/hero/' . $hero->image_url))) {
            unlink(public_path('assets/img/hero/' . $hero->image_url));
        }

        $hero->delete();

        return redirect()->route('admin.hero_sections.index')->with('success', 'Hero section deleted successfully.');
    }
      public function exportPdf()
    {
        // Ambil semua data pesan kontak
        $heroes = HeroSections::latest()->get();

        // Load view 'Admin.contact.export_pdf' dengan data contacts
        $pdf = Pdf::loadView('Admin.hero_sections.export_pdf', compact('heroes'));

        // Unduh file PDF dengan nama 'contact_messages_list.pdf'
        return $pdf->download('hero_list.pdf');
    }
}
