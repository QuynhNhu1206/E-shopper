<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\history;
use App\Mail\MailNotify;
use App\Models\country;
class CheckoutController extends Controller
{
    public function submit(Request $request)
    {
if (!Auth::check() || $request->session()->get('order_by_guest')) {
    session()->forget('cart');
    $request->session()->forget('order_by_guest');
}
        $user = Auth::user();
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        history::create([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'id_user' => $user->id,
            'price' => $total,
        ]);

        $mailData = [
            'subject' => 'Xác nhận đơn hàng',
            'body' => 'Cảm ơn bạn đã đặt hàng. Tổng tiền: $' . number_format($total) + 2,
            'cart' => $cart
        ];

        try {
            Mail::to('leqnhu1206@gmail.com')->send(new MailNotify($mailData));
        } catch (\Exception $e) {
            return back()->with('error', 'Gửi mail thất bại: ' . $e->getMessage());
        }

        session()->forget('cart');
        return redirect()->route('frontend/home')->with('success', 'Đặt hàng thành công và mail đã gửi!');
    }

public function registerOrder(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:191',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:6',
        'password-c' => 'required|same:password',
        'phone' => 'required',
        'address' => 'required',
        'id_country' => 'nullable|integer',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'id_country' => $request->id_country,
        'password' => Hash::make($request->password),
    ]);

    Auth::login($user);

    // Gửi đơn hàng và mail luôn
    $cart = session('cart', []);
    $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

    History::create([
        'name' => $user->name,
        'email' => $user->email,
        'phone' => $user->phone,
        'id_user' => $user->id,
        'price' => $total,
    ]);

    $mailData = [
        'subject' => 'Xác nhận đơn hàng',
        'body' => 'Cảm ơn bạn đã đặt hàng. Tổng tiền: $' . number_format($total),
        'cart' => $cart
    ];

    try {
        Mail::to($user->email)->send(new MailNotify($mailData));
    } catch ( \Exception $e) {
        return back()->with('error', 'Gửi mail thất bại: ');
    }

    session()->forget('cart');
    return redirect()->route('home')->with('success', 'Đăng ký và đặt hàng thành công. Đã gửi mail cho bạn!');
}

    public function index()
    {
        $cart = session()->get('cart', []);
        $user = Auth::user();
        $countries = country::all();
        return view('frontend.checkout.checkout', compact('cart', 'countries','user'));
    }

}
