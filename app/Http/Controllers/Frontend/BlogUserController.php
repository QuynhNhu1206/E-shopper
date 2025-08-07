<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Models\blog;
use App\Models\comments;
use App\Models\rate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $blog = Blog::with('user')->orderBy('created_at', 'desc')->paginate(3);
        return view('frontend/blog/blog', compact('blog'));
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
        if (!Auth::check()) {
            return redirect('/frontend/login')->with('error', 'Bạn phải đăng nhập trước.');
        }
        $users = Auth::User();
        $blogs = Blog::with('user')->findOrFail($id);
        $prev = Blog::where('id', '>', $blogs->id)->orderBy('id', 'asc')->first();
        $next = Blog::where('id', '<', $blogs->id)->orderBy('id', 'desc')->first();

        $avgRate = rate::where('id_blog', $blogs->id)->avg('rate');
        $avgRate = round($avgRate);
        $userRate = rate::where('id_blog', $id)
            ->where('id_user', Auth::id())
            ->value('rate');
        $voteCount = rate::where('id_blog', $blogs->id)->count();

        //comment
        $cmts = comments::where('id_blog', $blogs->id)
            ->whereNull('parent_id')
            ->with('user', 'children.user')
            ->orderBy('created_at', 'desc')
            ->get();
       
        $totalCmt = comments::where('id_blog', $blogs->id)->count();
       
        return view('frontend/blog/blog_detail', compact('blogs', 'users', 'avgRate', 'userRate', 'voteCount', 'cmts','totalCmt','prev', 'next'));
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
    public function rate(Request $request)
    {
        // echo 1111;
        $user = Auth::user();
        $blogId = $request->input('id_blog');
        $rateValue = (int)$request->input('rate');

        $exist_rate = rate::where('id_user', $user->id)
            ->where('id_blog', $blogId)
            ->first();

        if ($exist_rate) {
            if ($exist_rate->rate != $rateValue) {
                $exist_rate->rate = $rateValue;
                $exist_rate->created_at = now();
                $exist_rate->save();
            }
        } else {
            rate::create([
                'id_user' => $user->id,
                'id_blog' => $blogId,
                'rate' => $rateValue
            ]);
        }

        $avg = rate::where('id_blog', $blogId)->avg('rate');
        $count = rate::where('id_blog', $blogId)->count();

        return response()->json([
            'avg' => round($avg),
            'count' => $count
        ]);
    }


}
