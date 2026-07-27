<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\AboutUs;
use App\Http\Requests\StoreAboutUsRequest;
use App\Http\Requests\UpdateAboutUsRequest;
use Illuminate\Support\Facades\Storage;

class AboutUsController 
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aboutUs = AboutUs::latest()->first();  
        return view('admin.admin_about_us', compact('aboutUs'));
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
    public function store(StoreAboutUsRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('background_image')) {
            $data['background_image'] = $request->file('background_image')->store('about_us', 'public');
        }
        AboutUs::create($data);

        return redirect()->back()->with('success', 'About Us section saved successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $aboutUs = AboutUs::findOrFail($id);
        return view('admin.admin_about_us', compact('aboutUs'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAboutUsRequest $request, string $id)
    {
    $aboutUs = AboutUs::findOrFail($id);
    
    $data = $request->validated();
      if ($request->hasFile('background_image') && $request->file('background_image')->isValid()) 
        {
        // Delete old image if exists
            if ($aboutUs->background_image && Storage::disk('public')->exists($aboutUs->background_image)) {
                Storage::disk('public')->delete($aboutUs->background_image);
            }

            $data['background_image'] = $request->file('background_image')->store('about_us', 'public');
        }

    $aboutUs->update($data);

    return redirect()->back()->with('success', 'About Us section updated successfully!');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
