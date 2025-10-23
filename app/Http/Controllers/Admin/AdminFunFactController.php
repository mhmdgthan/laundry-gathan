<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\FunFacts;

class AdminFunFactController extends Controller
{
    public function index()
    {
        $funfacts = FunFacts::latest()->get();
        return view('Admin.fun_facts.index', compact('funfacts'));
    }

    public function create()
    {
        return view('Admin.fun_facts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'number_value' => 'required|integer|min:0',
            'icon_image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $funfact = new FunFacts();
        $funfact->title = $request->title;
        $funfact->number_value = $request->number_value;

        if ($request->hasFile('icon_image')) {
            $file = $request->file('icon_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/gallery'), $filename);
            $funfact->icon_image = $filename;
        }

        $funfact->save();

        return redirect()->route('admin.fun_facts.index')
            ->with('success', 'Fun Fact berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $funfact = FunFacts::findOrFail($id);
        return view('Admin.fun_facts.edit', compact('funfact'));
    }

    public function update(Request $request, $id)
    {
        $funfact = FunFacts::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:150',
            'number_value' => 'required|integer|min:0',
            'icon_image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $funfact->title = $request->title;
        $funfact->number_value = $request->number_value;

        if ($request->hasFile('icon_image')) {
            if ($funfact->icon_image && file_exists(public_path('assets/img/gallery/' . $funfact->icon_image))) {
                unlink(public_path('assets/img/gallery/' . $funfact->icon_image));
            }

            $file = $request->file('icon_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/gallery'), $filename);
            $funfact->icon_image = $filename;
        }

        $funfact->save();

        return redirect()->route('admin.fun_facts.index')
            ->with('success', 'Fun Fact berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $funfact = FunFacts::findOrFail($id);

        if ($funfact->icon_image && file_exists(public_path('assets/img/gallery/' . $funfact->icon_image))) {
            unlink(public_path('assets/img/gallery/' . $funfact->icon_image));
        }

        $funfact->delete();

        return redirect()->route('admin.fun_facts.index')
            ->with('success', 'Fun Fact berhasil dihapus.');
    }
     public function exportPdf()
    {
        $funfacts = FunFacts::all();
        $pdf = Pdf::loadView('Admin.fun_facts.export_pdf', compact('funfacts'));
        return $pdf->download('fun_facts.pdf');
    }
}
