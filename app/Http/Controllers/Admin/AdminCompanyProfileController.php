<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfiles;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminCompanyProfileController extends Controller
{
    public function index()
    {
        $profiles = CompanyProfiles::latest()->get();
        return view('Admin.company_profiles.index', compact('profiles'));
    }

    public function create()
    {
        return view('Admin.company_profiles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'slogan' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'footer_text' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $profile = new CompanyProfiles();
        $profile->name = $request->name;
        $profile->slogan = $request->slogan;
        $profile->description = $request->description;
        $profile->address = $request->address;
        $profile->phone = $request->phone;
        $profile->email = $request->email;
        $profile->footer_text = $request->footer_text;

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/logo'), $filename);
            $profile->logo = $filename;
        }

        $profile->save();

        return redirect()->route('admin.company_profiles.index')->with('success', 'Company profile created successfully.');
    }

    public function edit($id)
    {
        $profile = CompanyProfiles::findOrFail($id);
        return view('Admin.company_profiles.edit', compact('profile'));
    }

    public function update(Request $request, $id)
    {
        $profile = CompanyProfiles::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:150',
            'slogan' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'footer_text' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $profile->name = $request->name;
        $profile->slogan = $request->slogan;
        $profile->description = $request->description;
        $profile->address = $request->address;
        $profile->phone = $request->phone;
        $profile->email = $request->email;
        $profile->footer_text = $request->footer_text;

        if ($request->hasFile('logo')) {
         
            if ($profile->logo && file_exists(public_path('assets/img/logo/' . $profile->logo))) {
                unlink(public_path('assets/img/logo/' . $profile->logo));
            }

            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/logo'), $filename);
            $profile->logo = $filename;
        }

        $profile->save();

        return redirect()->route('admin.company_profiles.index')->with('success', 'Company profile updated successfully.');
    }

    public function destroy($id)
    {
        $profile = CompanyProfiles::findOrFail($id);

        if ($profile->logo && file_exists(public_path('assets/img/logo/' . $profile->logo))) {
            unlink(public_path('assets/img/logo/' . $profile->logo));
        }

        $profile->delete();

        return redirect()->route('admin.company_profiles.index')->with('success', 'Company profile deleted successfully.');
    }
    public function exportPdf()
    {
        // Ambil semua data profil perusahaan
        $profiles = CompanyProfiles::latest()->get();

        // Load view 'Admin.company_profiles.export_pdf'
        $pdf = Pdf::loadView('Admin.company_profiles.export_pdf', compact('profiles'));

        // Unduh file PDF
        return $pdf->download('company_profiles_list.pdf');
    }
}
