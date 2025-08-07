<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\MailNotify;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Exception;
use Mail;
class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        // Router không được cùng đường dẫn với đường dẫn view, cùng thì không compact dữu liệu ra được
        return view('frontend/cart/cart', compact('cart', 'total'));
    }
    public function checkout()
        {
            $id_user = Auth::id();
            $user = User::find($id_user);
            $cart = session()->get('cart', []);
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            return view('frontend/checkout/checkout', compact('cart', 'total', 'user'));
        }

   public function getDataCountCard()
        {
            $cart = session()->get('cart', []);
            $totalQuantity = array_sum(array_column($cart, 'quantity'));

            return response()->json([
                'success' => true,
                'totalQty' => $totalQuantity
            ]);
        }

    public function updateQuantityUp(Request $request)
    {
        $id = $request->id;
        $action = $request->action;

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($action == 'plus') {
                $cart[$id]['quantity'] += 1;
            }
        }


        session(['cart' => $cart]);


        $totalQty = array_sum(array_column($cart, 'quantity'));

        $totalCart = 0;
        foreach ($cart as $item) {
            $totalCart += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'qty' => $cart[$id]['quantity'],
            'price' => $cart[$id]['price'],
            'totalQty' => $totalQty,
            'totalCart' => $totalCart
        ]);
    }

     public function updateQuantityDown(Request $request)
    {
        $id = $request->id;
        $action = $request->action;

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($action == 'minus') {
                if ($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity'] -= 1;
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Không được xóa sản phẩm cuối cùng.',
                    'qty' => 1,
                    'totalQty' => array_sum(array_column($cart, 'quantity')),
                    'totalCart' => $this->getTotalCart($cart),
                ]);
            }
            }
        }


        session(['cart' => $cart]);


        $totalQty = array_sum(array_column($cart, 'quantity'));

        $totalCart = 0;
        foreach ($cart as $item) {
            $totalCart += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'qty' => $cart[$id]['quantity'],
            'price' => $cart[$id]['price'],
            'totalQty' => array_sum(array_column($cart, 'quantity')),
            'totalCart' => $this->getTotalCart($cart)
        ]);

    }
        private function getTotalCart($cart)
        {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            return $total;
        }
     public function updateQuantityDelete(Request $request)
    {
        $id = $request->id;
        $action = $request->action;

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($action == 'minus') {

                $cart[$id]['quantity']--;


                if ($cart[$id]['quantity'] <= 0) {
                    unset($cart[$id]);
                }
            } elseif ($action == 'delete') {

                unset($cart[$id]);
            }


            session(['cart' => $cart]);


            $totalQty = array_sum(array_column($cart, 'quantity'));

            $totalCart = 0;
            foreach ($cart as $item) {
                $totalCart += $item['price'] * $item['quantity'];
            }

            return response()->json([
                'success' => true,
                'totalQty' => $totalQty,
                'totalCart' => $totalCart,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Product not found in cart.',
        ]);
    }

    public function confirmOrder(Request $request)
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return back()->with('error', 'Giỏ hàng trống!');
    }

    $data = [
        'subject' => 'Xác nhận đơn hàng',
        'body' => 'Cảm ơn bạn đã đặt hàng tại Cửa hàng Quỳnh Như. Dưới đây là thông tin đơn hàng của bạn.',
        'customer' => [
            'name' => $request->name,
            'email' => 'leqnhu1206@gmail.com',
            'phone' => $request->phone,
            'address' => $request->address,
        ],
        'cart' => $cart,
        'total' => collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']),
    ];

    //     $firstItem = reset($cart);


    //    $imgUrl = $firstItem['img'];
    // $imgRelativePath = str_replace(url('/'), '', $imgUrl);
    // $imgRelativePath = str_replace('/Quanlybanhang/public', '', $imgRelativePath);
    // $imagePath = public_path($imgRelativePath);
    //     if (!file_exists($imagePath)) {
    //     dd("Image path does not exist:", $imagePath);
    // }
    dd($data);
    try {
        Mail::to($data['customer']['email'])->send(new MailNotify($data));
        return back()->with('success', 'Đơn hàng đã được xác nhận và gửi về email!');
    } catch (\Exception $e) {
        return back()->with('error', 'Không thể gửi email: ' . $e->getMessage());
    }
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
