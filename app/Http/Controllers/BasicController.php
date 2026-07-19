<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use Illuminate\Http\Request;

class BasicController extends Controller
{
    public function index(){
        return view('static.home');
    }

    public function contact(){
        return view('static.contact');
    }

    public function about(){
        return view('static.about');
    }

    // public function submit(Request $request){
    //     $request->validate([
    //         'name' => 'required|min:2|max:100',
    //         'email' => ['required', 'min:2', 'max:100', 'email'],
    //         'subject' => 'required',
    //         'message' => 'required'
    //     ]);
    // }

    public function submit(ContactRequest $request){
        //$validatedData = $request->validated();

        $message = new Message();
        $message->name = $request->input('name');
        $message->email = $request->input('email');
        $message->subject = $request->input('subject');
        $message->text = $request->input('message');
        $message->save();

        return redirect()->route('home');
    }

}
