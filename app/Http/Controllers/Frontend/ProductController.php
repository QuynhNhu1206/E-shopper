<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\frontend\ProductRequest;
use App\Models\brands;
use App\Models\category;
use App\Models\products;;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Illuminate\Http\Request;



class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $id_user = Auth::id();

        $products = products::with('user')->where('id_user', $id_user)->get();
        return view('frontend/account/my-product', compact('products'));
    }

    public function shop()
    {
        $products = products::all();
        $pag = products::paginate(6);

        return view('frontend/sendMail/home', compact('products'));

    }

    /**
     * Show the form for creating a new resource.
     */

    public function FilterPrice(Request $request)
{
    $minPrice = $request->min;
    $maxPrice = $request->max;

    $products = products::whereBetween('price', [$minPrice, $maxPrice])->paginate(6);
    $html = view('frontend.product.product-list', compact('products'))->render();
    return response()->json([
        'success' => true,
        'html' => $html
    ]);
}


    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors('Hãy đăng nhập trước khi sử dụng tính năng này');
        }


        $data = $request->all();
        $data['id_user'] = Auth::id();
        $data['sale'] = (int)$request->discount;
        $id_user  = Auth::id();

        $imageNames = [];

        if ($request->hasfile('image')) {

            foreach ($request->file('image') as $file) {
                $manager = new ImageManager([
                    'driver' => 'gd'
                ]);
                $image = $manager->make($file->getPathname());


                $originalName = $file->getClientOriginalName();
                $smallName = "hinh85_" . $originalName;
                $mediumName = "hinh329_" . $originalName;

                $directory = 'upload/product/' . $id_user;

                if (!is_dir($directory)) {
                    mkdir($directory, 0755, true);
                }

                $pathOriginal = public_path($directory . '/' . $originalName);
                $pathSmall    = public_path($directory . '/' . $smallName);
                $pathMedium   = public_path($directory . '/' . $mediumName);



                $image->save($pathOriginal);
                $image->resize(85, 84)->save($pathSmall);
                $image->resize(329, 380)->save($pathMedium);

                $imageNames[] = $originalName;
            }
        }



        $product = new Products();


        $product->name = $data['name'];
        $product->price = $data['price'];
        $product->id_category = $data['category'];
        $product->id_brand = $data['brand'];
        $product->status = $data['status'];
        $product->sale = $data['discount'];
        $product->detail = $data['description'];
        $product->id_user = $data['id_user'];
        $product->image = json_encode($imageNames);
        $product->company = $data['company'];

        $product->save();

        return redirect('frontend/account/my-product')->with('success', 'Thêm sản phẩm thành công');
        }


    /**
     * Display the specified resource.
     */
    public function show()
    {
        $categories = category::all();
        $brands = brands::all();
        return view('frontend/account/add-product', compact('categories', 'brands'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categories = category::all();
        $brands = brands::all();
        $product = products::findOrFail($id);
        return view('frontend/account/edit-product', compact('categories', 'brands','product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, string $id)
{
    $data = $request->all();
    $data['id_user'] = Auth::id();
    $data['sale'] = (int)$request->discount;

    $product = Products::findOrFail($id);
    $id_user = $data['id_user'];
    $directory = 'upload/product/' . $id_user;


    $hinhcu = json_decode($product->image, true) ?? [];


    $hinhxoa = $request->input('hinhanhxoa', []);


    $hinhconlai = array_values(array_diff($hinhcu, $hinhxoa));


    $soHinhMoi = $request->hasfile('image') ? count($request->file('image')) : 0;
    if (count($hinhconlai) + $soHinhMoi > 3) {
        return redirect('frontend/account/my-product')->with('error', 'Tổng số hình ảnh không được vượt quá 3');
    }


    foreach ($hinhxoa as $tenHinh) {
        @unlink(public_path($directory.'/'.$tenHinh));
        @unlink(public_path($directory.'/hinh85_'.$tenHinh));
        @unlink(public_path($directory.'/hinh329_'.$tenHinh));
    }


    $imageNames = [];
    if ($request->hasfile('image')) {
        foreach ($request->file('image') as $file) {
            $manager = new ImageManager(['driver' => 'gd']);
            $image = $manager->make($file->getPathname());

            $originalName = uniqid() . '.' . $file->getClientOriginalExtension();
            $smallName = "hinh85_" . $originalName;
            $mediumName = "hinh329_" . $originalName;

            if (!is_dir(public_path($directory))) {
                mkdir(public_path($directory), 0755, true);
            }

            $image->save(public_path($directory . '/' . $originalName));
            $image->resize(85, 84)->save(public_path($directory . '/' . $smallName));
            $image->resize(329, 380)->save(public_path($directory . '/' . $mediumName));

            $imageNames[] = $originalName;
        }
    }


    $product->name = $data['name'];
    $product->price = $data['price'];
    $product->id_category = $data['category'];
    $product->id_brand = $data['brand'];
    $product->status = $data['status'];
    $product->sale = $data['sale'];
    $product->detail = $data['description'];
    $product->id_user = $data['id_user'];
    $product->company = $data['company'];

    $product->image = json_encode(array_merge($hinhconlai, $imageNames));
    $product->save();

    return redirect('frontend/account/my-product')->with('success', 'Cập nhật sản phẩm thành công');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = products::findOrFail($id);
        if ($product->delete()) {
            return redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return redirect()->back()->withErrors('Xóa thất bại');
        }
    }
}
