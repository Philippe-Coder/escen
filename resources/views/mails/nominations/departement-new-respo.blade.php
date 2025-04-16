@php use App\Enums\LocaleEnum;use App\Models\Setting; @endphp
@extends("mails.base", [
	"title" => getSentence("impact-family-new-pilot", $locale),
	"fullName" => $fullName
])

@section("content")
	@if($locale === LocaleEnum::FR)

		<p>
			Nous avons la joie de vous informer que vous avez été enregistré(e) en tant qu’
			<strong>Hôte de Famille d’Impact</strong> <strong>{{ $impactFamilyName }}</strong>,
			<strong>{{ $address }}</strong> de <strong>{{ $churchName }}</strong> sur l’application
			<strong>Covoiturage ICC Togo</strong>.
		</p>

		<p>Ce rôle est essentiel pour faciliter :</p>
		<ul>
			<li>La coordination des trajets des membres de votre Famille d’Impact.</li>
			<li>La participation aux cultes et événements ICC.</li>
			<li>La fraternité, l'entraide et la vie communautaire dans votre zone géographique.</li>
		</ul>
		<p>
			Nous vous remercions d’avoir ouvert votre maison pour la cause du Royaume de Dieu !<br>
			Que Dieu vous bénisse et bénisse votre maison dans le nom puissant de notre Seigneur Jésus Christ !
		</p>
		<div class="alert alert-info mt-4">
			<strong>🛠 Besoin d’aide ou de support ?</strong><br>
			Contactez-nous à tout moment à l’adresse suivante :
			<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
				{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
			</a>
		</div>

		<p class="mt-3">
			Merci de votre engagement dans l’œuvre de Dieu. Que votre maison continue d’être un canal de bénédiction pour
			plusieurs !
		</p>

		<div class="alert alert-info mt-4">
			<strong>Que Dieu vous bénisse richement,</strong><br>
			L’équipe Covoiturage ICC Togo <br>
			<strong>
				<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
					{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
				</a>
			</strong>
		</div>

	@else

		<p>
			We are pleased to inform you that you have been registered as
			<strong>{{ $address }}</strong> of <strong>{{ $churchName }}</strong> on the
			<strong>ICC Togo Carpooling</strong> app.
			<strong>Impact Family Host</strong> <strong>{{ $impactFamilyName }}</strong>,
		</p>

		<p>This role is essential to facilitate:</p>
		<ul>
			<li>The coordination of rides for members of your Impact Family.</li>
			<li>Participation in ICC services and events.</li>
			<li>Fellowship, mutual support, and community life in your geographical area.</li>
		</ul>
		<p>
			We thank you for opening your home for the cause of God's Kingdom!<br>
			May God bless you and your home in the mighty name of our Lord Jesus Christ!
		</p>
		<div class="alert alert-info mt-4">
			<strong>Need help or support?</strong><br>
			Contact us anytime at the following address:
			<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
				{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org" }}
			</a>
		</div>
		<p class="mt-3">
			Thank you for your commitment to God's work. May your home continue to be a channel of blessing for many!
		</p>

		<div class="alert alert-info mt-4">
			<strong>Blessings,</strong><br>
			The ICC Togo Carpooling Team <br>
			<strong>
				<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
					{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
				</a>
			</strong>
		</div>
	@endif

@endsection
