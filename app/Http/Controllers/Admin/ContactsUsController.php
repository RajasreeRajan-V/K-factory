<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
class ContactsUsController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Contact::query();

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('subject', 'like', "%{$search}%")
              ->orWhere('message', 'like', "%{$search}%");
        });
    }

    // 10 records per page and preserve query string
    $contacts = $query->latest()
                      ->paginate(10)
                      ->withQueryString();

    return view('admin.admin_contactUs', compact('contacts'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
   public function show($id)
    {
        $contact = Contact::findOrFail($id);

        if ($contact->status === 'pending') {
            $contact->status = 'read';
            $contact->save();
        }

        return response()->json($contact);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contactUs.index')
                        ->with('success', 'Contact deleted successfully.');
    }


    public function reply(Request $request)
    {
        $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'message' => 'required|string|max:5000',
        ]);

        $contact = Contact::findOrFail($request->contact_id);
        $contact->reply = $request->message;

        // Send email (example)
        Mail::raw($request->message, function($mail) use ($contact) {
            $mail->to($contact->email)
                ->subject("Reply from K-Factory Interiors");
        });
        $contact->save();
        return redirect()->back()->with('success', 'Reply sent successfully.');
    }
}
