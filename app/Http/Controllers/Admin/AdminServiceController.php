<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Services;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminServiceController extends Controller
{
    public function index()
    {
        $services = Services::latest()->get();
        return view('Admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('Admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:150',
            'content'   => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $service = new Services();
        $service->name = $request->name;
        $service->slug = Str::slug($request->name);
        $service->content = $request->content;
        $service->author_id = auth()->id();

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/gallery'), $filename);
            $service->thumbnail = $filename;
        }

        $service->save();

        return redirect()->route('admin.services.index')->with('success', 'Service added successfully.');
    }

    public function edit($id)
    {
        $service = Services::findOrFail($id);
        return view('Admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Services::findOrFail($id);

        $request->validate([
            'name'      => 'required|string|max:150',
            'content'   => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $service->name = $request->name;
        $service->slug = Str::slug($request->name);
        $service->content = $request->content;

        if ($request->hasFile('thumbnail')) {
            if ($service->thumbnail && file_exists(public_path('assets/img/gallery/' . $service->thumbnail))) {
                unlink(public_path('assets/img/gallery/' . $service->thumbnail));
            }

            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/gallery'), $filename);
            $service->thumbnail = $filename;
        }

        $service->save();

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy($id)
    {
        $service = Services::findOrFail($id);

        if ($service->thumbnail && file_exists(public_path('assets/img/gallery/' . $service->thumbnail))) {
            unlink(public_path('assets/img/gallery/' . $service->thumbnail));
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
    public function exportPdf()
{
    // Sesuaikan nama model di sini
    $services = Services::latest()->get(); 

    $pdf = Pdf::loadView('Admin.services.export_pdf', compact('services'));
    return $pdf->download('services_list.pdf');
}
}
