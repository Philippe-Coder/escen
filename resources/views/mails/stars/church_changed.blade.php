@php use App\Enums\LocaleEnum; @endphp
@extends("mails.base", [
	"title" => "",
	"fullName" => $userName,
	"locale" => $locale
])

@section("content")
	@if($locale === LocaleEnum::FR)
		<p>
			Nous vous informons que votre Église locale de rattachement a été modifiée.
		</p>
		<p>
			Vous êtes désormais rattaché(e) à l’Église locale suivante :
		</p>
		<p>
			<strong>Nom de l’Église :</strong> {{ $newChurch->name }}<br>
			<strong>Adresse :</strong> {{ $newChurch->address }}<br>
			<strong>Berger (Responsable) :</strong> {{ $newChurch->responsable?->getFullName() }}<br>
			<strong>Contact :</strong>
			@if($newChurch->phone)
				<a href="tel:{{$newChurch->phone}}">{{$newChurch->phone}}</a> @if($newChurch->email) / @endif
			@endif

			@if($newChurch->email)
				<a href="mailto:{{$newChurch->email}}">{{$newChurch->email}}</a>
			@endif
		</p>
		<p>
			Ce changement peut faire suite à un ajustement administratif, géographique ou à une demande spécifique.
		</p>
		<p>
			Nous vous encourageons à prendre contact avec votre nouveau Berger et à continuer à servir et grandir dans l’unité, la joie et l’impact.
		</p>
		<p>
			Que le Seigneur vous accompagne dans cette nouvelle étape !
		</p>

	@else
		<p>
			We would like to inform you that your assigned local church has been updated.
		</p>
		<p>
			You are now affiliated with the following local church:
		</p>
		<p>
			<strong>Church Name:</strong> {{ $newChurch->name }}<br>
			<strong>Address:</strong> {{ $newChurch->address }}<br>
			<strong>Pastor (Leader):</strong> {{ $newChurch->responsable?->getFullName() }}<br>
			<strong>Contact:</strong>
			@if($newChurch->phone)
				<a href="tel:{{$newChurch->phone}}">{{$newChurch->phone}}</a> @if($newChurch->email) / @endif
			@endif

			@if($newChurch->email)
				<a href="mailto:{{$newChurch->email}}">{{$newChurch->email}}</a>
			@endif
		</p>
		<p>
			This change may result from an administrative adjustment, a geographical update, or a specific request.
		</p>
		<p>
			We encourage you to get in touch with your new Pastor and continue to serve and grow in unity, joy, and impact.
		</p>
		<p>
			May the Lord guide you in this new chapter!
		</p>
	@endif
@endsection
