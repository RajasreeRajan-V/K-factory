<?php

namespace App\Http\Controllers\Admin;

// use App\Http\Controllers\Controller;

use App\Http\Requests\StoreAdvertisement;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateAdvertisementRequest;
use Illuminate\Support\Facades\Storage;


class AdvertisementController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
    $query = Advertisement::query();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where('title', 'like', "%{$search}%")
              ->orWhere('tagline', 'like', "%{$search}%")
              ->orWhere('tagline1', 'like', "%{$search}%");
            //   ->orWhere('desc', 'like', "%{$search}%");
    }

    $ads = $query->get(); 
        return view("admin.admin_advertisements", compact("ads"));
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
    public function store(StoreAdvertisement $request)
    {
       $data = $request->validated();

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $request->file('background_image')->store('ads', 'public');
        }

        Advertisement::create($data);

        return redirect()->back()->with('success', 'Ad Created successfully!');
    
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
        $ads = Advertisement::all();
        return view("admin.admin_advertisements", compact("ads"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdvertisementRequest $request, string $id)
    {
        $ads = Advertisement::findOrFail($id);
        $data = $request->validated();
        if ($request->hasFile('background_image') && $request->file('background_image')->isValid()) 
            {
            // Delete old image if exists
                if ($ads->background_image && Storage::disk('public')->exists($ads->background_image)) {
                    Storage::disk('public')->delete($ads->background_image);
                }

                $data['background_image'] = $request->file('background_image')->store('ads', 'public');
            }

        $ads->update($data);

        return redirect()->back()->with('success', 'Ad updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $ads = Advertisement::findOrFail($id);

        if ($ads->background_image && Storage::disk('public')->exists($ads->background_image)) {
            Storage::disk('public')->delete($ads->background_image);
        }

        $ads->delete();

        return redirect()->back()->with('success', 'Ad deleted successfully!');
    }
}
