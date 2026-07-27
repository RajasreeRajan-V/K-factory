<?php

namespace App\Http\Controllers\Admin;

// use App\Http\Controllers\Controller;

use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Http\Requests\StoreGalleryRequest;
use App\Http\Requests\UpdateGalleryRequest;
use Illuminate\Support\Facades\Storage;

class GalleryController 
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Gallery::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
                // ->orWhere('description', 'like', "%{$search}%");
        }

        $galleries = $query->get();

        return view("admin.admin_gallery", compact("galleries"));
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
    public function store(StoreGalleryRequest $request)
    {
        
        $data = $request->validated();
        if ($request->hasFile('image_path')) {
            $data['image_path'] = $request->file('image_path')->store('gallery', 'public');
        }

        Gallery::create($data);

        return redirect()->back()->with('success', 'gallery item saved successfully!');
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
    public function edit(string $id)
    {
        $galleries = Gallery::findOrFail($id);
        return view('admin.admin_gallery', compact('galleries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGalleryRequest $request, string $id)
    {
        $galleries = Gallery::findOrFail($id);
        
        $data = $request->validated();
        if ($request->hasFile('image_path') && $request->file('image_path')->isValid()) 
            {
            // Delete old image if exists
                if ($galleries->image_path && Storage::disk('public')->exists($galleries->image_path)) {
                    Storage::disk('public')->delete($galleries->image_path);
                }

                $data['image_path'] = $request->file('image_path')->store('about_us', 'public');
            }

        $galleries->update($data);

        return redirect()->back()->with('success', 'About Us section updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $galleries = Gallery::findOrFail($id);

        if ($galleries->image_path && Storage::disk('public')->exists($galleries->image_path)) {
            Storage::disk('public')->delete($galleries->image_path);
        }

        $galleries->delete();

        return redirect()->back()->with('success', 'gallery item deleted successfully!');
    }
}
