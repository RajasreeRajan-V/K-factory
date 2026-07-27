<?php

// namespace App\Http\Controllers;
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Feature;
use App\Http\Requests\StoreFeatureRequest;
use App\Http\Requests\UpdateFeatureRequest;

class FeatureController 
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
    $query = Feature::query();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where('title', 'like', "%{$search}%");
            //   ->orWhere('description', 'like', "%{$search}%");
    }

    $features = $query->get();
        return view('admin.admin_feature', compact('features'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Feature::create();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFeatureRequest $request)
    {
        $data = $request->validated();
        Feature::create($data);
        return redirect()->back()->with('success', 'Feature item saved successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Feature $feature)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Feature $id)
    {
        $features = Feature::all();
        return view('admin.admin_feature', compact('features'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFeatureRequest $request, string $id)
    {   
        $data = $request->validated();
        $feature = Feature::findOrFail($id);
        $feature->update($data);
        return redirect()->back()->with('success', 'Feature item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feature = Feature::findOrFail($id);

        $feature->delete();

        return redirect()->back()->with('success', 'Feature item deleted successfully!');
    }
}
