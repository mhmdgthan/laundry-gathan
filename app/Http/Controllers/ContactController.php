<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CompanyProfiles;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $company = CompanyProfiles::first();
        return view('contact', compact('company'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:150',
            'email' => 'required|email',
            'subject' => 'nullable|max:255',
            'message' => 'nullable',
        ]);
        
        Contact::create($request->all());
        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim!');
    }

}