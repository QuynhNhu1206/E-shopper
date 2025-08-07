<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\MailNotify;
use Exception;
use Mail;

class MailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'subject'=> 'Cambo Tutorial Mail',
            'body' => 'Hello This is my email delivery!'
        ];
        try {
            Mail::to('leqnhu1206@gmail.com')->send(new MailNotify($data));
            return response()->json(['Great check your mail box']);
        }catch(Exception $th){
            dd(vars: $th);
            return response()->json(['sorry']);
        }
    }


}
