<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->get();
        return view('Admin.contact.index', compact('contacts'));
    }

    public function create()
    {
        return view('Admin.contact.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'required|email|max:150',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contact = new Contact();
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->save();

        return redirect()->route('admin.contact.index')->with('success', 'Contact added successfully.');
    }

    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('Admin.contact.edit', compact('contact'));
    }

    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'required|email|max:150',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->save();

        return redirect()->route('admin.contact.index')->with('success', 'Contact updated successfully.');
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contact.index')->with('success', 'Contact deleted successfully.');
    }
    public function exportPdf()
    {
        // Ambil semua data pesan kontak
        $contacts = Contact::latest()->get();

        // Load view 'Admin.contact.export_pdf' dengan data contacts
        $pdf = Pdf::loadView('Admin.contact.export_pdf', compact('contacts'));

        // Unduh file PDF dengan nama 'contact_messages_list.pdf'
        return $pdf->download('contact_messages_list.pdf');
    }
}
