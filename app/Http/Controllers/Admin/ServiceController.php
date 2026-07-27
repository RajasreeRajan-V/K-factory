<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;

class ServiceController 
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Service::query();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where('title', 'like', "%{$search}%");
            //   ->orWhere('description', 'like', "%{$search}%");
        }

    $services = $query->get();
        return view('admin.admin_services', compact('services'));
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
    public function store(StoreServiceRequest $request)
    {
        $data = $request->validated();
        Service::create($data);
        return redirect()->back()->with('success', 'Service item saved successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $id)
    {
        $services = Service::findOrFail($id);
        return view('admin.admin_services', compact('services'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServiceRequest $request,  $id)
    {
        $service = Service::findOrFail($id);
        $service->update($request->validated());
        return redirect()->back()->with('success', 'Service item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $service = Service::findOrFail($id);

        $service->delete();

        return redirect()->back()->with('success', 'service item deleted successfully!');
    }
}
