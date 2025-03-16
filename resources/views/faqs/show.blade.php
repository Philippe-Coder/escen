@extends("base", [
    'title' => __('Foire aux questions'),
    'page_name' => __('Détails d\'une question'),
    'breadcrumbs' => [
			[
				"text" =>__('FAQs'),
				 "url" => route("faqs.index")
				 ],
			__('Détails d\'une question')
			],
])

@section("content")
	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route("faqs.edit", $faq) }}" class="btn btn-primary">@lang("Modifier")</a>
		</div>
		<div class="card-body row">

			<div class="form-group col-12">
				<x-forms.label :content="__('Question')" for="question" :required="0"/>
				<textarea class="form-control" id="question" readonly>{{$faq->question}}</textarea>
			</div>

			<div class="form-group col-12">
				<x-forms.label :content="__('Réponse')" for="answer" :required="0"/>
				<textarea class="form-control" id="answer" readonly>{{$faq->answer}}</textarea>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Catégorie de la question')" for="category" :required="0"/>
				<input class="form-control" id="category" value="{{ $faq->category }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Ordre de la question')" for="order" :required="0"/>
				<input class="form-control" id="order" value="{{ old('order', $faq->order) }}" readonly>
			</div>

			<div class="form-group col-12">
				<label class="form-label">@lang("Statut"):</label>

				<div class="col-sm-9">
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="is_active" @checked($faq->is_active) disabled>
						<label class="form-check-label" for="active"> @lang("Actif") </label>
					</div>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="is_active" @checked(!$faq->is_active) disabled>
						<label class="form-check-label" for="inactive"> @lang("Inactif")</label>
					</div>
				</div>

			</div>
		</div>
		<div class="card-footer text-end">
			<a href="{{ route("faqs.edit", $faq) }}" class="btn btn-primary">@lang("Modifier")</a>
		</div>
	</div>
@endsection
