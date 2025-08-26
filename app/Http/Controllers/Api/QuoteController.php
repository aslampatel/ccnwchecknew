<?php

namespace App\Http\Controllers\Api;
use Validator;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Quote;
// use App\Http\Requests\Api\QuoteRequest;
class QuoteController extends Controller
{
    //

    public function postQuote(Request $request){


        $API_KEY = env("WP_API_REQUEST_KEY", "DEFAULT_VALUE");

        // if(!$request->secure()){
        //     return response()->json(["message"=>"Request is Insecure"], 403);
        // }

        $validator = Validator::make($request->all(), [
            "api_key" => "bail|required",
            'email' => 'required|email',
            'name' => 'required',
            'subject' => 'required',
            'message' => 'required',
            // "filename" => "required",
            // "attachment" => "required"
        ]);

        if ($validator->fails()){
            return response()->json($validator->errors(), 400);
        }

        if ($request->input("api_key")!==$API_KEY){
            return response()->json(["message"=>"Unauthorised"], 401);
        }

        $email = $request->input("email");
        $subject = $request->input("subject");
        $name = $request->input("name");
        $message = $request->input("message");
        $attachment = $request->input("attachment");
        
        $filepath = null;

        if (isset($attachment) ){
            $data = base64_decode($attachment);
            $uniqid = uniqid($email, true);
            // $extension = $request->attachment->extension();
            $extension = explode(".", $request->filename);
            $extension = $extension[count($extension)-1];
            $filepath = storage_path("attachments");
            $filepath.="/attachment-".$uniqid.".".$extension;
            file_put_contents($filepath, $data);
        }

        // $path = $request->file("attachment")->move($filepath, "/attachment-".$uniqid.".".$extension);

        $quotes = Quote::create([
            "name"=>$name,
            "subject"=>$subject,
            "email"=>$email,
            "message"=>$message,
            "filepath"=>$filepath
        ]);

        return ["message"=>"success"];
    }


    public function getQuote(){
        $quotes = Quote::all();
        return $quotes;
    }

    public function deleteQuote(Request $request){
        $quoteId = $request->input("quoteId");

        $quote = Quote::find($quoteId);
        
        if (count($quote)>0){
            $deleted = $quote->delete();
            if ($deleted){
                return ["message"=>"quote deleted"];
            }else{
                return ["message"=>"quote cannot be removed"];
            }
        
        }else{
            return ["message"=>"quote has been removed"];
        }
    }   
}
