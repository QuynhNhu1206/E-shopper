<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\brands;
use App\Models\category;
use App\Models\products;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    public function filter(Request $request)
{
    $query = products::query();


    if ($request->filled('name')) {
        $query->where('name', 'like', '%' . $request->name . '%');
    }


    if ($request->filled('price')) {
        [$min, $max] = explode('-', $request->price);
        $query->whereBetween('price', [(int)$min, (int)$max]);
    }


    if ($request->filled('category')) {
        $query->where('id_category', $request->category);
    }


    if ($request->filled('brand')) {
        $query->where('id_brand', $request->brand);
    }


    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

   $products = $query->paginate(6)->appends($request->all());
    $categories = category::all();
    $brands = brands::all();
    return view('frontend/product/product', compact('products', 'categories', 'brands'));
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
    public function show(string $id)
    {
        //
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
        //
    }
}
