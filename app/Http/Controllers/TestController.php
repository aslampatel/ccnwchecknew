<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;

class TestController extends Controller
{
    //
    public function sendEmail(Request $request)
    {
        $email = $request->email;
        $from =  $request->from;
        $data['title'] = "This is Test Mail Tuts Make";
        if($from== ""){
            $from = "receivable@ccnw.com.au";
        }
 
        Mail::send([], [], function ($message) use($email,$from) {
            $message->to($email)
            //   ->from($from)
            ->from($from, 'Clear Choice Nationwide')
            ->replyTo($from, 'Clear Choice Nationwide')
              ->subject("CCNW test email")
              // here comes what you want
              ->setBody('<h1>Hi, welcome user!</h1>', 'text/html'); // for HTML rich messages
          });
 
        if (Mail::failures()) {
            echo "fail";
        //    return response()->Fail('Sorry! Please try again latter');
         }else{
            echo "'Great! Successfully send in your mail";
        //    return response()->success('Great! Successfully send in your mail');
         }
    }
}
