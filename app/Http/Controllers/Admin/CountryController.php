<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\CountryRequest;
use App\Models\country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = country::all();
        return view('Admin/country/country', compact('countries'));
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
    public function store(CountryRequest $request)
    {
        $data = $request->all();
        if(country::create($data)){
            return redirect()->back()->with('success', __('Thêm thành công.'));
        }else{
            return redirect()->back()->withErrors(('Thêm thất bại.'));
        }
   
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
        $country = country::find($id);
        if($country->delete()){
            return redirect()->back()->with('success', __('Xóa thành công.'));
        }else{
            return redirect()->back()->withErrors(('Xóa thất bại.'));
        }
        
    }
}
