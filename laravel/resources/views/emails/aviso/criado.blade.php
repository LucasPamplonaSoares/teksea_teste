@component('mail::message')
# Novo Aviso

**{{ $aviso->title }}**  
Data: {{ \Carbon\Carbon::parse($aviso->date)->format('d/m/Y') }}

{!! $aviso->description !!}

@if($aviso->image)
@component('mail::panel')
![Imagem]({{ asset('storage/' . $aviso->image) }})
@endcomponent
@endif

@endcomponent
