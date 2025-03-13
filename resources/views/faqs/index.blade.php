@extends('base', [
    'title' => __('Foire aux questions'),
    'page_name' => __('Foire aux questions'),
    'breadcrumbs' => [__('FAQs')],
])

@section("content")
	<div class="col-sm-12">
		<div class="card">
			<div class="card-header">
				<small>@lang("Vous pouvez réorganiser les éléments en les déplaçant via toutes les colonnes, sauf la dernière.")</small>
				<div class="text-end">
					<a href="{{ route('faqs.edit') }}" class="btn btn-primary">@lang("Ajouter une FAQ")</a>
				</div>
			</div>
			<div class="card-body">
				<div class="dt-responsive table-responsive">
					<table id="full-row-reorder" class="table table-striped table-bordered nowrap">
						<thead>
						<tr>
							<th>@lang("Ordre")</th>
							<th>@lang("Question")</th>
							<th>@lang("Catégorie")</th>
							<th>@lang("Statut")</th>
							<th></th>
						</tr>
						</thead>
						<tbody>
						@foreach($faqs as $key => $faq)
							<tr data-order="{{$faq->order}}" id="{{$faq->id}}">
								<td>{{++$key}} </td>
								<td>{{$faq->question}}</td>
								<td>
									{{$faq->category}}
								</td>
								<td>
									<div class="form-check form-switch custom-switch-v1 mb-2">
										<input type="checkbox" class="form-check-input input-success" id="{{$faq->id}}" @checked($faq->is_active)>
										<label class="form-check-label" for="{{$faq->id}}">
											{{$faq->is_active ? __('Actif') : __('Inactif')}}
										</label>
									</div>
								</td>
								<td class="text-center">
								<span id="btnGroupDrop1" type="button" class=""
											data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<i class="ph-duotone ph-dots-three-outline"></i>
								</span>
									<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
										<x-show-dropdown-item route="{{ route('faqs.show', $faq) }}"/>
										<x-edit-dropdown-item route="{{ route('faqs.edit', $faq) }}"/>
										<x-delete-dropdown-item
											onclick="showDeleteModal('{{ route('faqs.destroy', $faq) }}')"/>
										{{--										<x-dropdown-item :content="__('Ajouter un programme')" icon="ph-duotone ph-list-plus"--}}
										{{--																		 route="{{ route('programs.create', ['church' => $church]) }}"/>--}}
									</div>
								</td>
							</tr>
						@endforeach
						</tbody>
						<tfoot>
						<tr>
							<th>@lang("Ordre")</th>
							<th>@lang("Question")</th>
							<th>@lang("Catégorie")</th>
							<th>@lang("Statut")</th>
							<th></th>
						</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('script')
	@include('partials._dt-scripts')
	<script src="{{asset('assets/js/plugins/dataTables.rowReorder.min.js')}}"></script>

	<script>
		let myTable = $('#full-row-reorder').DataTable({
			rowReorder: {
				selector: 'td:not(:nth-last-child(-n+2))'
			},
			pageLength: 50
		})

		myTable.on('row-reordered', function (e, diff, edit) {
			let updatedFaqs = [];

			diff.forEach(change => {
				let row = myTable.row(change.node);
				let id = $(row.node()).attr("id"); // Récupère l'ID de la FAQ
				updatedFaqs.push({
					id: id,
					order: change.newData // Nouveau rang après déplacement
				});
			});

			if (updatedFaqs.length > 0) {
				$.ajax({
					url: "{{ route('faqs.update-order') }}",
					type: "POST",
					data: {
						faqs: updatedFaqs,
						_token: "{{ csrf_token() }}" // Ajoute le token CSRF pour Laravel
					},
					success: function (response) {
						notify('{{ __('Super!') }}', response.message, 'success', '{{ asset("assets/images/notification/success.png") }}')
					},
					error: function () {
						notify('{{ __('Oups!') }}', '{{ __("Une erreur est survenue. Veuillez réessayer.") }}', 'danger', '{{ asset("assets/images/notification/danger.png") }}')
					}
				});
			}
		});

		$(document).ready(function () {
			$(".form-check-input").on("change", function (event) {

				let url = '{{route("faqs.update-status", ['faq' => 'param'])}}';
				let checkbox = $(this);
				let faqId = checkbox.attr("id");
				let isActive = checkbox.prop("checked") ? 1 : 0;
				let label = checkbox.siblings("label"); // Sélection du label à mettre à jour

				$.ajax({
					url: url.replace('param', faqId), // Remplace par l'URL de ton endpoint
					type: "POST",
					data: {
						id: faqId,
						is_active: isActive,
						_token: "{{ csrf_token() }}" // Ajoute le token CSRF pour Laravel
					},
					success: function (response) {
						label.text(response.status); // Met à jour le texte du label (Actif/Inactif)
						notify('{{ __('Super!') }}', '{{__("Statut mis à jour avec succès")}}' + ' !', 'success', '{{ asset("assets/images/notification/success.png") }}')
					},
					error: function () {
						// En cas d'erreur, on remet la case à son état initial
						checkbox.prop("checked", !isActive);
						notify('{{ __('Oups!') }}', '{{ __("Une erreur est survenue. Veuillez réessayer.") }}', 'danger', '{{ asset("assets/images/notification/danger.png") }}')
					}
				});
			});
		});


	</script>
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/rowReorder.bootstrap5.min.css') }}">
@endsection
