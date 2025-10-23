<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcessSteps;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminProcessStepController extends Controller
{
    public function index()
    {
        $steps = ProcessSteps::latest()->get();
        return view('Admin.process_steps.index', compact('steps'));
    }

    public function create()
    {
        return view('Admin.process_steps.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'icon_image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'order_number' => 'nullable|integer',
        ]);

        $step = new ProcessSteps();
        $step->title = $request->title;
        $step->description = $request->description;
        $step->order_number = $request->order_number;

        if ($request->hasFile('icon_image')) {
            $file = $request->file('icon_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/icon'), $filename);
            $step->icon_image = $filename;
        }

        $step->save();

        return redirect()->route('admin.process_steps.index')->with('success', 'Langkah proses berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $step = ProcessSteps::findOrFail($id);
        return view('Admin.process_steps.edit', compact('step'));
    }

    public function update(Request $request, $id)
    {
        $step = ProcessSteps::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'icon_image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'order_number' => 'nullable|integer',
        ]);

        $step->title = $request->title;
        $step->description = $request->description;
        $step->order_number = $request->order_number;

        if ($request->hasFile('icon_image')) {
            if ($step->icon_image && file_exists(public_path('assets/img/icon/' . $step->icon_image))) {
                unlink(public_path('assets/img/icon/' . $step->icon_image));
            }

            $file = $request->file('icon_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/icon'), $filename);
            $step->icon_image = $filename;
        }

        $step->save();

        return redirect()->route('admin.process_steps.index')->with('success', 'Langkah proses berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $step = ProcessSteps::findOrFail($id);

        if ($step->icon_image && file_exists(public_path('assets/img/icon/' . $step->icon_image))) {
            unlink(public_path('assets/img/icon/' . $step->icon_image));
        }

        $step->delete();

        return redirect()->route('admin.process_steps.index')->with('success', 'Langkah proses berhasil dihapus.');
    }
    public function exportPdf()
{
    // Ambil semua data steps
    $steps = ProcessSteps::orderBy('order_number')->get(); // Sesuaikan model jika namanya berbeda

    // Load view 'Admin.process_steps.export_pdf'
    $pdf = Pdf::loadView('Admin.process_steps.export_pdf', compact('steps'));

    // Unduh file PDF
    return $pdf->download('process_steps_list.pdf');
}
}
