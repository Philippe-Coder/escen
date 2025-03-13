@extends("base", [
    'title' => __('Foire aux questions'),
    'page_name' => __('Éditer une question'),
    'breadcrumbs' => [
			[
				"text" =>__('FAQs'),
				 "url" => route("faqs.index")
				 ],
			__('Éditer une question')
			],
])

@section("content")
	<div class="card">
		<form action="{{ route('faqs.store', ['faq' => $faq]) }}" method="post">
			@csrf
			<div class="card-header">
				<div class="text-end">
					<button type="submit" class="btn btn-primary">@lang("Enregistrer")</button>
				</div>
			</div>
			<div class="card-body row">
				<div class="form-group col-12">
					<x-forms.label :content="__('Question')" for="question"/>
					<textarea class="form-control" name="question" id="question" placeholder="{{ __('') }}"
					>{{old('question', $faq->question)}}</textarea>
					<x-forms.error key="name"/>
				</div>

				<div class="form-group col-12">
					<x-forms.label :content="__('Réponse')" for="answer"/>
					<textarea class="form-control" name="answer" id="answer" placeholder="{{ __('') }}"
					>{{old('answer', $faq->answer)}}</textarea>
					<x-forms.error key="content"/>
				</div>

				<div class="form-group col-md-6">
					<x-forms.label :content="__('Catégorie de la question')" for="category"/>
					<input class="form-control" name="category" id="category" placeholder="{{ __('Catégorie de la question') }}"
								 value="{{ old('category', $faq->category) }}">
					<x-forms.error key="category"/>
				</div>

				<div class="form-group col-md-6">
					<x-forms.label :content="__('Ordre de la question')" for="order" :required="0"/>
					<input class="form-control" name="order" id="order" placeholder="{{ __('Ordre de la question') }}"
								 value="{{ old('order', $faq->order ?? $nextOrder) }}">
					<x-forms.error key="order"/>
				</div>

				<div class="form-group col-12">
					<label class="form-label">@lang("Statut"):</label>

					<div class="col-sm-9">
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="is_active" value="1" id="active" @checked($faq->is_active)>
							<label class="form-check-label" for="active"> @lang("Actif") </label>
						</div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="is_active" value="0" id="inactive" @checked(!$faq->is_active)>
							<label class="form-check-label" for="inactive"> @lang("Inactif")</label>
						</div>
					</div>

				</div>
			</div>
			<div class="card-footer">
				<div class="text-end">
					<button type="submit" class="btn btn-primary">@lang("Enregistrer")</button>
				</div>
			</div>
		</form>
	</div>
@endsection

@section("script")
	<script src="{{ asset('assets/js/plugins/ckeditor/classic/ckeditor.js') }}"></script>
	<script src="{{ asset('assets/js/plugins/ckeditor/classic/lang/fr.js') }}"></script>

	<script>
		initTypeAheadInput('category', @json($categories));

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
			}
		}).catch((error) => {
			console.error(error);
		});

	</script>
@endsection
