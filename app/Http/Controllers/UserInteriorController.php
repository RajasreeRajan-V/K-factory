<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Advertisement;
use App\Models\Service;
use App\Models\Feature;
use App\Models\Gallery;
use App\Models\AboutUs;


use App\Models\Product;

class UserInteriorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::take(3)->get();      
        $features = Feature::take(6)->get();       
        $ads = Advertisement::all();      
        $galleries = Gallery::take(4)->get();      

        return view('partials.welcome', compact('services','features','ads','galleries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function about()
    {
        $aboutUs = AboutUs::latest()->first();  
        $features = Feature::all();
        return view('partials.about', compact('aboutUs','features'));
    }
    public function services()
    {
        $services = Service::all();
        return view('partials.services', compact('services'));
    }
    public function gallery()
    {
        $galleries = Gallery::all();
        $ads = Advertisement::all();
        return view('partials.projects', compact('galleries','ads'));
    }

    public function single_gallery($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view('partials.singleGallery', compact('gallery'));
    }

   public function projects()
{
    $products = Product::all();
    return view('partials.product', compact('products'));
}
  public function handleSymlink()
    { 
        return view('symlink');
        
    }

    /**
     * Remove the specified resource from storage.
     */
 
}
