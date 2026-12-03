<x-mail::message>

{{now()->format("Y-m-d H:i")}} órakor  {{$contact->name}} nevű személy rákattitott a kapcsolatfelvételi űrlapra és aza alábbi adatokat adta meg.

Név: {{$contact->name}}
email cím: {{$contact->email}}
Telefonszám:{{$contact->phone}}
<br>
Milyen élethelyzetben kér segtséget: {{__("situation.".$contact->situation)}}
br
Egyéb közölnivalója: {{$contact->message}}

(Érdemes a felvenni a kapcsoaltot az érdeklődővel 24 órán belól vagyis)
 {{date("Y-m-d H:i:s", strtotime("+1 day") )}} időpontig
 <br>

 {{now()->addDay()->format("Y-m-d H:i")}}

<br>
{{now()->addDay()->locale(config("app.locale"))->translatedFormat("Y-m-d -l H:i")}}


<x-mail::button :url="'mailto:'.$contact->email">
Kattint ide ha e-mailben írni akarsz az érdeklődőnek</x-mail::button>

{{-- {{ config('app.name') }} --}}


</x-mail::message>
