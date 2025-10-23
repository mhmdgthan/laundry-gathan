<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonials;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminTestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonials::latest()->get();
        return view('Admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('Admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_title' => 'nullable|string|max:150',
            'message' => 'required|string',
            'photo_url' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $testimonial = new Testimonials();
        $testimonial->customer_name = $request->customer_name;
        $testimonial->customer_title = $request->customer_title;
        $testimonial->message = $request->message;

        if ($request->hasFile('photo_url')) {
            $file = $request->file('photo_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/gallery'), $filename);
            $testimonial->photo_url = $filename;
        }

        $testimonial->save();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added successfully.');
    }

    public function edit($id)
    {
        $testimonial = Testimonials::findOrFail($id);
        return view('Admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonials::findOrFail($id);

        $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_title' => 'nullable|string|max:150',
            'message' => 'required|string',
            'photo_url' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $testimonial->customer_name = $request->customer_name;
        $testimonial->customer_title = $request->customer_title;
        $testimonial->message = $request->message;

        if ($request->hasFile('photo_url')) {
            if ($testimonial->photo_url && file_exists(public_path('assets/img/gallery/' . $testimonial->photo_url))) {
                unlink(public_path('assets/img/gallery/' . $testimonial->photo_url));
            }

            $file = $request->file('photo_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/gallery'), $filename);
            $testimonial->photo_url = $filename;
        }

        $testimonial->save();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy($id)
    {
        $testimonial = Testimonials::findOrFail($id);

        if ($testimonial->photo_url && file_exists(public_path('assets/img/gallery/' . $testimonial->photo_url))) {
            unlink(public_path('assets/img/gallery/' . $testimonial->photo_url));
        }

        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }
    public function exportPdf()
{
    // Sesuaikan nama model di sini
    $testimonials = \App\Models\Testimonials::latest()->get(); 

    $pdf = Pdf::loadView('Admin.testimonials.export_pdf', compact('testimonials'));
    return $pdf->download('testimonials_list.pdf');
}
}
