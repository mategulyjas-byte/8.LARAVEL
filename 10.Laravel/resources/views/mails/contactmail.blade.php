<x-mail::message>


<h1>MAmental</h1>

{{__("Dear")}} {{ $name }}!

{{ __("I am Angéla Mészáros, a mental health professional, and thank you for placing your trust in me.")}}

{{__("You can be sure that the")}} {{__('situation.'.$situation)}} {{__("during our supportive conversations on this topic, you may discover new directions and possibilities within yourself.")}}

{{__("I will get in touch with you within 24 hours, and we will discuss your options in detail.")}}


{{__("Best regards,")}}
Mészáros Angéla (Angi)
MAmental

<img  src="{{$message->embed(public_path("logo.png"))}}" alt="">

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
