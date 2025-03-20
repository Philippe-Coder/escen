@extends("base", [
    'title' => __('Messages de contact'),
    'page_name' => __('Détails d\'un message'),
    'breadcrumbs' => [
			[
				"text" =>__('Messages de contact'),
				 "url" => route("messages.index")
				 ],
			__('Détails d\'un message')
			],
])

@section("content")
	<div class="card">
		@unless($contactMessage->updated_at)
			<div class="card-header text-end">
				<button class="btn btn-primary"
								data-bs-toggle="modal" data-bs-target="#compose_mail_modal"> @lang("Répondre")
				</button>
				<a href="{{ route("messages.mark-as-process", $contactMessage) }}"
					 class="btn btn-primary">@lang("Marquer comme traité")</a>
			</div>
		@endunless
		<div class="card-body row">

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Nom de l\'expéditeur')" for="name" :required="0"/>
				<input class="form-control" id="name" value="{{ $contactMessage->name }}" readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Mail')" for="email" :required="0"/>
				<input class="form-control" id="email" value="{{ $contactMessage->email ?? "--" }}" readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Numéro de téléphone')" for="phone" :required="0"/>
				<input class="form-control" id="phone" value="{{ $contactMessage->phone ?? "--" }}" readonly>
			</div>

			<div class="form-group col-12">
				<x-forms.label :content="__('Objet')" for="subject" :required="0"/>
				<div class="form-control" id="subject" readonly>{!! $contactMessage->subject !!}</div>
			</div>

			<div class="form-group col-12">
				<x-forms.label :content="__('Message')" for="message" :required="0"/>
				<div class="form-control" id="message" readonly>{!! $contactMessage->message !!}</div>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Campus')" for="campus" :required="0"/>
				<input class="form-control" id="campus" value="{{ $contactMessage->church?->name ?? "--" }}" readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Département')" for="department" :required="0"/>
				<input class="form-control" id="department" value="{{ $contactMessage->department?->name ?? "--" }}" readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Famille d\'impact')" for="impact-family" :required="0"/>
				<input class="form-control" id="impact-family" value="{{ $contactMessage->impactFamily?->name ?? "--" }}" readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Date de soumission')" for="created_at" :required="0"/>
				<input class="form-control" id="created_at"
							 value="{{ formatDatetimeBasedOnLocale($contactMessage->created_at) }}" readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Date de traitement')" for="updated_at" :required="0"/>
				<input class="form-control" id="updated_at"
							 value="{{ $contactMessage->updated_at ? formatDatetimeBasedOnLocale($contactMessage->updated_at) : "--" }}"
							 readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Auteur de la réponse')" for="admin" :required="0"/>
				<input class="form-control" id="admin" value="{{ $contactMessage->admin?->getFullName() ?? "--" }}" readonly>
			</div>

			@if($contactMessage->answer)
				<div class="form-group col-12">
					<x-forms.label :content="__('Réponse')" for="answer" :required="0"/>
					<div type="text" class="form-control">{!! $contactMessage->answer !!}</div>
				</div>
			@endif

		</div>
		@unless($contactMessage->updated_at)
			<div class="card-footer text-end">
				<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#compose_mail_modal"> @lang("Répondre")
				</button>
				<a href="{{ route("messages.mark-as-process", $contactMessage) }}"
					 class="btn btn-primary">@lang("Marquer comme traité")</a>
			</div>
		@endunless
	</div>

	@include("messages._answer-modal")
@endsection

@section("script")
	<script src="{{ asset('assets/js/plugins/ckeditor/classic/lang/fr.js') }}"></script>

	<script>
		let toggle_mail_dialog = document.querySelector('#toggle_mail_dialog');
		let toggle_mail_modal = document.querySelector('.compose_mail_modal');
		if (toggle_mail_dialog) {
			toggle_mail_dialog.addEventListener('click', function () {
				if (toggle_mail_modal.classList.contains('modal-pos-down')) {
					toggle_mail_modal.classList.remove('modal-pos-down');
				} else {
					toggle_mail_modal.classList.add('modal-pos-down');
				}
			});
		}

		ClassicEditor.create(document.querySelector('#answer'), {
			language: '{{ app()->getLocale() }}',
			removePlugins: ['MediaEmbed', 'EasyImage', 'ImageUpload', 'CKFinder', 'Table', 'TableToolbar'],
			toolbar: {
				items: [
					'heading', '|',
					'undo', 'redo',
					'bold', 'italic', 'link', '|',
					'bulletedList', 'numberedList', '|',
					'blockQuote', '|',
				]
			},
			placeholder: '{{ __("Veuillez saisir votre réponse ici") }}',
		}).catch((error) => {
			console.error(error);
		});

	</script>
@endsection
