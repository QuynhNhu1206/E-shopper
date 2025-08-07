<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\products;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = products::all();
        return view('frontend/sendMail/home', compact('products'));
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
        $products = products::findOrFail($id);
        return view('frontend/product/product-detail', compact('products'));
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
    public function search(Request $request)
{
    $info = $request->input('search');

    $products = products::where('name', 'like', '%' . $info . '%')->get();

    if (request()->is('frontend/shop*')) {
        return view('frontend.product.product', compact('products', 'info'));
    } else {
        return view('frontend.sendMail.home', compact('products', 'info'));
    }

}


    public function SaveCart(Request $request)
    {
        $id = $request->id;

        $productDB = products::find($id);
        if (!$productDB) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm không tồn tại'
            ], 404);
        }


        $images = json_decode($productDB->image, true);
        $imagePath = $images && isset($images[0]) ? 'hinh85_' . $images[0] : 'default.jpg';

        $cart = session()->get('cart', []);
        $product = [
            'id' => $productDB->id,
            'img' => asset('upload/product/' . $productDB->id_user . '/' . $imagePath),
            'name' => $productDB->name,
            'price' => $productDB->price,
            'quantity' => 1,
        ];

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += 1;
        } else {
            $cart[$id] = $product;
        }

        session()->put('cart', $cart);

        $totalQuantity = array_sum(array_column($cart, 'quantity'));

        return response()->json([
            'success' => true,
            'total_quantity' => $totalQuantity,
            'cart' => $cart
        ]);
    }
}
