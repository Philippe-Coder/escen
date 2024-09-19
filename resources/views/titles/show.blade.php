@php use Illuminate\Support\Str; @endphp
@extends('base', [
	'title' => __("Détails d'un titre"),
	'breadcrumbs' => [
		[
			'url' => route('titles.index'),
			'text' => __('Titres')
	],
		$title->name,
		__('Détails')
	],
	'page_name' => __("Détails d'un titre"),
])

@section('content')
	<div class="card">
		<form action="{{ route('titles.update', $title) }}" method="post">
			@csrf @method('put')
			<div class="card-header text-end">
				<button class="btn btn-primary">@lang('Modifier')</button>
			</div>
			<div class="card-body row">
				<div class="form-group col-md-6">
					<x-forms.label :content="__('Intitulé du titre')" for="name"/>
					<input type="text" class="form-control" id="name" name="name" value="{{ $title->name }}">
				</div>

				<div class="form-group col-md-6">
					<x-forms.label :content="__('Date d\'ajout du titre')" for="date"/>
					<input type="text" class="form-control" id="date" readonly
								 value="{{ formatDateBasedOnLocale($title->created_at) }}">
				</div>

				<h5>@lang("Liste des détenteurs")</h5>
				<hr class="col-12">
				<div class="accordion" id="holder-accordion">
					@forelse($title->holders->groupBy('church.name') as $holdersGroupName => $holdersGroup)
						<div class="accordion-item">
							<h2 class="accordion-header" id="heading{{$sluggedHoldersGroup = Str::slug($holdersGroupName)}}">
								<button class="accordion-button" type="button" data-bs-toggle="collapse"
												data-bs-target="#collapse{{$sluggedHoldersGroup}}" aria-expanded="true"
												aria-controls="collapse{{$sluggedHoldersGroup}}">
									{{ $holdersGroupName }}
								</button>
							</h2>
							<div id="collapse{{$sluggedHoldersGroup}}" class="accordion-collapse collapse show"
									 aria-labelledby="heading{{$sluggedHoldersGroup}}"
									 data-bs-parent="#holder-accordion">
								<div class="accordion-body">
									<div class="table-responsive table-hover">
										<table class="table mb-0">
											<thead hidden="">
											<tr>
												<th>MEMBER</th>
												<th>MEMBER</th>
												<th class="text-end">STATUS</th>
												<th></th>
											</tr>
											</thead>
											<tbody>
											@forelse($holdersGroup as $holder)
												<tr>
													<td>
														<div class="row">
															<div class="col">
																<h5 class="mb-0">{{ $holder->getFullName() }}</h5>
																<p class="text-muted f-12 mb-0">{{ $holder->email }}</p>
															</div>
														</div>
													</td>
													<td>
														{{ $holder->phone }}
													</td>
													<td class="text-end">
														<a href="{{ route('stars.show', $holder) }}" class="avtar avtar-s btn-link-secondary">
															<i class="ti ti-external-link f-18"></i>
														</a>
													</td>
												</tr>
											@empty
												<x-empty-table/>
											@endforelse
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					@empty
						<x-empty-list :messageResource="__('Aucun utilisateur ne détient encore ce titre')"/>
					@endforelse
				</div>
			</div>
		</form>
	</div>
@endsection
