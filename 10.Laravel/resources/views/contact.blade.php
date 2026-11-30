@extends('layout')


@section('content1')
    

<h2>{{__("Contact")}}</h2>


<form action="{{route('contact.store')}}" method="POST">
    @csrf
    
    <label for="name">{{__("What can I call you?")}}</label>
    <input type="text" name="name" id="name" value="{{old("name")}}"  placeholder="Your name">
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

<label for="situation">{{__("In what kind of life situation can I help?")}}</label>
<select name="situation" id="situation" >
@foreach ($situations as $situation)
      <option value="{{ $situation}}">  {{__('situation.'.$situation)}}     </option>  
@endforeach

</select>

@error('situation')
    <div>{{$message}}</div>
@enderror  

<br>
<label for="message">{{__("Your message to me")}}</label>
<input type="text" name="message" id="message" placeholder="{{__("If you have a message or comment to share, please write it to me here.")}}">


<button>{{__("Contact")}}</button>


</select>


</form>










@endsection