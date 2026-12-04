@extends('layout')


@section("content1")


<h2>{{__("Access my personal area")}}</h2>

<form action="{{route("login.store")}}" method="POST">
@csrf

 <label for="email">{{__("My email address")}}</label>
    <input type="email" name="email" value="{{old("email")}}" placeholder="{{__("My email address")}}">
    <br>
      @error('email')
        <div>{{$message}}</div>
    @enderror
<br>
<label for="password">{{__("My password")}}</label>
<input type="password" name="password" id="password">
<br>
 @error('phone')
        <div>{{$message}}</div>
    @enderror

<label for="remember">{{__("Remember me")}}</label>
<input type="checkbox" name="remember" Value="true" id="">


<button>{{__("Login")}}</button>




</form>


@endsection