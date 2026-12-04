@extends("layout")


@section("content1")


<h2>{{__("Create your personal space")}}</h2>
<div>{{__("A safe, confidential place to track your personal growth.")}}</div>


<form action="{{route("register.store")}}" method="POST">
@csrf

 @csrf
    
    <label for="name">{{__("Give your firstname")}}</label>
    <input type="text" name="name" id="name" value="{{old("name")}}"  placeholder="First name">
    @error('name')
        <div>{{$message}}</div>
    @enderror

<br>
    <label for="email">{{__("Your email address")}}</label>
    <input type="email" name="email" value="{{old("email")}}" placeholder="{{__("Your email address")}}">
      @error('email')
        <div>{{$message}}</div>
    @enderror
<br>

      <label for="phone">{{__("Your phone number")}}</label>
    <input type="number" name="phone" value="{{old("phone")}}" placeholder="705662676">
      @error('phone')
        <div>{{$message}}</div>
    @enderror
<br>

<label for="password">{{__("Give your password")}}</label>
<input type="password" name="password" id="password">
 @error('phone')
        <div>{{$message}}</div>
    @enderror
<br>
<label for="password_confirmation">{{__("Confirmed your password")}}</label>
<input type="password" name="password_confirmation" id="password_confrirmation">
<br>
<button>{{__("Start my journey")}}</button>



</form>




@endsection