<x-mail::message>


<h1>MAmental</h1>

{{__("Dear")}} {{ $name }}!

{{ __("I am Angéla Mészáros, a mental health professional, and thank you for placing your trust in me.")}}

{{__("You can be sure that the")}} {{__('situation.'.$situation)}} {{__("during our supportive conversations on this topic, you may discover new directions and possibilities within yourself.")}}

{{__("I will get in touch with you within 24 hours, and we will discuss your options in detail.")}}


{{__("Best regards")}},
<br>
Mészáros Angéla (Angi)
<br>
{{__("email")}}: mamentalangi@gmail.com
<br>
{{__("phone")}}: 705662675
<br>
MAmental

<img style=" width:100px !important "  src="{{$message->embed(public_path("logo.png"))}}" alt="">

<x-mail::button url="google.hu">
Mamental honlapja</x-mail::button>
<br>
{{__("Thanks")}},<br>
{{ config('app.name') }}
</x-mail::message>
