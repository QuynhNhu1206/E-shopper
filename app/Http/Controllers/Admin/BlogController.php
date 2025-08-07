<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\BlogRequest;
use App\Models\blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {


        $userId = Auth::id();
        $blog = blog::with('user')->where('id_user', $userId)->get();
        return view('Admin/blog/blog', compact('blog'));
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
    public function store(BlogRequest $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors('Hãy đăng nhập trước khi sử dụng tính năng này');
        }
        $data = $request->all();
        $data['id_user'] = Auth::id();
        $file = $request->image;
        if (!empty($file)) {
            $data['image'] = $file->getClientOriginalName();
        }
        if (blog::create($data)) {
            if (!empty($file)) {
                $file->move('upload/blog/images', $file->getClientOriginalName());
            }
            return redirect()->back()->with('success', 'Thêm bài viết thành công');
        } else {
            return redirect()->back()->withErrors('Thêm bài viết thất bại');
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

        $blogs = blog::findOrFail($id);
        return view('Admin/blog/edit_blog', compact('blogs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogRequest $request, string $id)
    {
        $blogs = blog::findOrFail($id);
        $dt = $request->all();
        $file = $request->image;
        if (!empty($file)) {
            $dt['image'] = $file->getClientOriginalName();
        }
        if ($blogs->update($dt)) {
            if (!empty($file)) {
                $file->move('upload/blog/images', $file->getClientOriginalName());
            }
            return redirect('/admin/blog')->with('success', 'Cập nhật thành công');
        } else {
            return redirect()->back()->withErrors('Cập nhật thất bại');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blogs = blog::findOrFail($id);
        if ($blogs->delete()) {
            return redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return redirect()->back()->withErrors('Xóa thất bại');
        }
    }
}
