<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $products = Product::latest()->paginate(10);

        return view('admin.admin_product', compact('products'));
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
    $validator = Validator::make($request->all(), [
        'title' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'video' => 'nullable|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime|max:51200',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withInput()
            ->withErrors($validator)
            ->with('open_create_modal', true);
    }

    if ($request->hasFile('image') && $request->hasFile('video')) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['media' => 'Please upload either an image or a video, not both.'])
            ->with('open_create_modal', true);
    }

    if (!$request->hasFile('image') && !$request->hasFile('video')) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['media' => 'Please upload at least an image or a video.'])
            ->with('open_create_modal', true);
    }

    $data = ['title' => $request->title];

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('products/images', 'public');
    }

    if ($request->hasFile('video')) {
        $data['video'] = $request->file('video')->store('products/videos', 'public');
    }

    Product::create($data);

    return redirect()->back()->with('success', 'Product created successfully.');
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
    $product = Product::findOrFail($id);
    return response()->json($product);
}

public function update(Request $request, string $id)
{
    $product = Product::findOrFail($id);

    $validator = Validator::make($request->all(), [
        'title' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'video' => 'nullable|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime|max:51200',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withInput()
            ->withErrors($validator);
    }

    // Prevent both image and video being uploaded together
    if ($request->hasFile('image') && $request->hasFile('video')) {
        return redirect()->back()
            ->withErrors(['media' => 'Please upload either an image or a video, not both.']);
    }

    $data = ['title' => $request->title];

    // Handle image update
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        // Delete old video if switching to image
        if ($product->video) {
            Storage::disk('public')->delete($product->video);
            $data['video'] = null;
        }
        $data['image'] = $request->file('image')->store('products/images', 'public');
    }

    // Handle video update
    if ($request->hasFile('video')) {
        // Delete old video if exists
        if ($product->video) {
            Storage::disk('public')->delete($product->video);
        }
        // Delete old image if switching to video
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
            $data['image'] = null;
        }
        $data['video'] = $request->file('video')->store('products/videos', 'public');
    }

    $product->update($data);

    return redirect()->back()->with('success', 'Product updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
  public function destroy(string $id)
{
    $product = Product::findOrFail($id);

    // Delete image from storage if exists
    if ($product->image && Storage::disk('public')->exists($product->image)) {
        Storage::disk('public')->delete($product->image);
    }

    // Delete video from storage if exists
    if ($product->video && Storage::disk('public')->exists($product->video)) {
        Storage::disk('public')->delete($product->video);
    }

    $product->delete();

    return redirect()->back()->with('success', 'Product deleted successfully.');
}
}
