<?php

namespace App\Http\Controllers\Member;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\frontend\RegisterRequest;
use App\Models\country;
use App\Models\User;
use Illuminate\Http\Request;

class SignupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = country::all();
        return view('frontend/member/register', compact( 'countries'));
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
    public function store(RegisterRequest $request)
    {
       
            $data = [
            'name'     => $request->input('name'),
            'email'    => $request->input('email'),
            'address'  => $request->input('address'),
            'phone'    => $request->input('phone'),
            'level'    => 0,
            'password' => bcrypt($request->input('password')),
            'id_country' => $request->input('country')
        ];

        $file = $request->avatar;
        if (!empty($file)) {
            $data['avatar'] = $file->getClientOriginalName();
        }

        if (User::create($data)) {
            if (!empty($file)) {
                $file->move('upload/member/avatar', $file->getClientOriginalName());
            }
            return redirect(url('/frontend/login'))->with('success', __('Đăng ký tài khoản thành công'));
        } else {
            return redirect()->back()->withErrors('Đăng ký tài khoản thất bại');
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
