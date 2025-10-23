<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mens;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminMenController extends Controller
{
    public function index()
    {
        $mens = Mens::latest()->get();
        return view('Admin.mens.index', compact('mens'));
    }

    public function create()
    {
        return view('Admin.mens.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:150',
            'email'     => 'required|email|max:150|unique:mens,email',
            'password'  => 'required|string|min:6',
            'role'      => 'required|in:admin,author,user',
            'photo_url' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status'    => 'required|in:pending,published',
        ]);

        $men = new Mens();
        $men->name = $request->name;
        $men->email = $request->email;
        $men->password = Hash::make($request->password);
        $men->role = $request->role;
        $men->status = $request->status;

        if ($request->hasFile('photo_url')) {
            $file = $request->file('photo_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/gallery'), $filename);
            $men->photo_url = $filename;
        }

        $men->save();

        return redirect()->route('admin.mens.index')->with('success', 'User added successfully.');
    }

    public function edit($id)
    {
        $men = Mens::findOrFail($id);
        return view('Admin.mens.edit', compact('men'));
    }

    public function update(Request $request, $id)
    {
        $men = Mens::findOrFail($id);

        $request->validate([
            'name'      => 'required|string|max:150',
            'email'     => 'required|email|max:150|unique:mens,email,' . $men->id,
            'password'  => 'nullable|string|min:6',
            'role'      => 'required|in:admin,author,user',
            'photo_url' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status'    => 'required|in:pending,published',
        ]);

        $men->name = $request->name;
        $men->email = $request->email;
        if ($request->filled('password')) {
            $men->password = Hash::make($request->password);
        }
        $men->role = $request->role;
        $men->status = $request->status;

        if ($request->hasFile('photo_url')) {
            if ($men->photo_url && file_exists(public_path('assets/img/gallery/' . $men->photo_url))) {
                unlink(public_path('assets/img/gallery/' . $men->photo_url));
            }

            $file = $request->file('photo_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/gallery'), $filename);
            $men->photo_url = $filename;
        }

        $men->save();

        return redirect()->route('admin.mens.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $men = Mens::findOrFail($id);

        if ($men->photo_url && file_exists(public_path('assets/img/gallery/' . $men->photo_url))) {
            unlink(public_path('assets/img/gallery/' . $men->photo_url));
        }

        $men->delete();

        return redirect()->route('admin.mens.index')->with('success', 'User deleted successfully.');
    }
    public function exportPdf()
{
    $mens = Mens::latest()->get(); 
    $pdf = Pdf::loadView('Admin.mens.export_pdf', compact('mens'));
    return $pdf->download('user_list.pdf');
}
}
