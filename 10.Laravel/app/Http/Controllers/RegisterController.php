<?php

namespace App\Http\Controllers;

use App\Mail\RegisterMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use function Illuminate\Database\Eloquent\update;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title=__("Registration");

        return view("register", compact("title"));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    
    $validated= $request->validate([
     
    "name"=>"required|min:1|max:60",
    "email"=>"required|email|unique:users,email",
    "phone"=>"required|unique:users,phone|digits_between:4,30",
    "password"=>"required|confirmed|min:1|max:60",
]);

    $user=User::create($validated);

    $user->emailvalidated_token=Str::random(20);

    $user->save();

    Mail::to($user->email)->send( new RegisterMail($user->emailvalidated_token, $user->name));

    }


public function emailValdate($emailvalidated_token){

$user= User::where("emailvalidated_token",$emailvalidated_token)->first();

if (!$user) {
    abort(404);
}


if($user->email_verified_at){
    abort("405");
}

else{ $user->update(["email_verified_at"=>now(), "emailvalidated_token"=>Str::random(30)]);}


return($user->emailvalidated_token);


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
