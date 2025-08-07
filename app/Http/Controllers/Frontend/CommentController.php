<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\frontend\CommentRequest;
use App\Models\comments;
use Illuminate\Http\Request;
use PhpParser\Comment;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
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
    public function store(CommentRequest $request)
    {
         $data = [
            'cmt' => $request->input('message'),
            'id_blog' => $request->input('id_blog'),
            'id_user' => $request->input('id_user'),
            'avatar'=>$request->input('avt'),
            'name' => $request->input('name'),
            'level' => $request->input('level'),
             'parent_id' => $request->input('parent_id')
        ];

        $new_comments = comments::create($data);
        if ($new_comments) {
            return response()->json(
                ['success' => true, 'message' => 'Gửi đánh giá thành công',
                        'data' => $new_comments
                    ]);
        } else {
            return response()->json(['success' => false, 'message' => 'Gửi đánh giá thất bại'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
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
