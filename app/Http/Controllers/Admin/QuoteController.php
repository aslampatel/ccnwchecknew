<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quote;
use App\Models\QuoteReply;
use Mail;
use Auth;
class QuoteController extends Controller
{
    //
    public function __construct()
    {
        // Check that the user is authorised, active, and has selected a company
        // Check that the user is authorised, active, and has selected a company
        $this->middleware(['auth', 'isActive', 'choice']);

        // Make sure only the owner, admin, and manager can access vendors
        $this->middleware('role:owner|admin|manager');  
    }

    public function index(){

    }

    public function show($quote){
        
        $quote = Quote::find($quote);
       
        return view("admin.quotes.show", compact("quote"));
    }

    public function render($quote){
        $quote = Quote::find($quote);
        return response()->download($quote->filepath);
    }

    public function reply(Request $request){
        // var_dump($request);
        $id = $request->input("id");
        $message_text = $request->input("message");
        $quote = Quote::find($id);
        if (!empty($quote)){

            Mail::send('emails.quoteReply', compact("message_text"), function ($message) use ($message_text, $quote) {            
               
                $message->to($quote->email);
                
                $message->subject($quote->subject);
            });

            if (Mail::failures()){
                return Mail::failures();
            }
            $quote->is_processed = true;
            $quote->save();

            QuoteReply::create([
                "quote_id"=>$quote->id,
                "reply"=> $message_text
            ]);
            return view("admin.quotes.show", compact("quote"))->with("success",["Email has been sent"]);
            // return redirect()->route("quotes",["quote"=>$id])->with("success",["Reply has been sent to ". $quote->email ]);
        }
        
    }
}
