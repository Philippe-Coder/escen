@php use App\Enums\PaperValidationStatutEnum; @endphp
<div class="card">
	@unless($vehicle->status === PaperValidationStatutEnum::ACCEPTED)
		<div class="card-header">
			<div class="row">
				<div class="col-6">
					<div class="d-grid">
						<button type="button" class="btn btn-primary" onclick="validate();"
										data-bs-toggle="modal" data-bs-target="#decision-modal">
							<i class="ph-duotone ph-circle-wavy-check"></i> &nbsp;{{ __('Tout valider') }}</button>
					</div>
				</div>
				<div class="col-6">
					<div class="d-grid">
						<button type="button" class="btn btn-outline-secondary" onclick="unValidate();"
										data-bs-toggle="modal" data-bs-target="#decision-modal">
							<i class="ph-duotone ph-circle-wavy-warning"></i>&nbsp;{{ __('Tout invalider') }}
						</button>
					</div>
				</div>

			</div>
		</div>
	@endunless
	<div class="card-body">
		<div class="row">
			@foreach($vehicle->papers as $paper)
				@foreach($paper->images as $image)
					<div class="col-md-6">
						<div class="card product-card">
							<div class="card-img-top">
								<a href="javascript:void(0);">
									<img src="{{Storage::url($image->image_path)}}"
											 data-lightbox="{{Storage::url($image->image_path)}}"
											 onerror="this.src='{{ asset("assets/images/empty-image.png") }}'"
											 alt="image" class="img-prod img-fluid"
											 style="width: 358px; height: 358px; overflow: hidden; object-fit: cover">
								</a>
								<div class="card-body position-absolute end-0 top-0">
									@if($paper->status === PaperValidationStatutEnum::ACCEPTED)
										<div class="form-check prod-likes">
											<input type="checkbox" class="form-check-input" checked>
											<i class="ti ti-checks f-18"></i>
										</div>
									@endif
								</div>
								<div class="btn-prod-cart card-body position-absolute end-0 bottom-0">
									<div class="btn btn-success mb-1"
											 onclick="validate('{!!
														transformStringBasedOnTokens(
															getSentence("vehicle-partial-validation-confirm-message"), [
																'paper' => $paper->type->translated()
															])
													 !!}', '{{ $paper->slug }}')"
											 data-bs-toggle="modal" data-bs-target="#decision-modal"
									>
										<i class="ph-duotone ph-circle-wavy-check"></i>
									</div>

									<div class="btn btn-danger"
											 onclick="unValidate('{!!
														transformStringBasedOnTokens(
															getSentence("vehicle-partial-unValidation-confirm-message"), [
																'paper' => $paper->type->translated()
															])
													 !!}', '{{ $paper->slug }}')"
											 data-bs-toggle="modal" data-bs-target="#decision-modal"
									>
										<i class="ph-duotone ph-circle-wavy-warning"></i>
									</div>
								</div>
								<div class="card-body">
									<a href="javascript:void(0);">
										<p class="prod-content mb-0 text-muted">
											<b>{{ $paper->type->value }}</b>
										</p>
									</a>

									<div class="d-flex align-items-center justify-content-between mt-2">
										<h4 class="mb-0 text-truncate"><b>{{$paper->status->translated()}}</b></h4>
										@if($paper->is_fresh)
											<div class="prod-color">
												<span class="bg-success"></span>
											</div>
										@endif
									</div>

									@if($paper->motif)
										<p>
											<b>@lang("Motif")</b>: <small>{!! $paper->motif !!}
											</small>
										</p>
									@endif
								</div>
							</div>
						</div>
					</div>
				@endforeach
			@endforeach
		</div>
	</div>

	@unless($vehicle->status === PaperValidationStatutEnum::ACCEPTED)
		<div class="card-footer">
			<div class="row">
				<div class="col-6">
					<div class="d-grid">
						<button type="button" class="btn btn-primary"
										onclick="validate('{{getSentence("vehicle-validation-confirm-message")->value() }}');"
										data-bs-toggle="modal" data-bs-target="#decision-modal">
							<i class="ph-duotone ph-circle-wavy-check"></i> &nbsp;{{ __('Tout valider') }}</button>
					</div>
				</div>
				<div class="col-6">
					<div class="d-grid">
						<button type="button" class="btn btn-outline-secondary"
										onclick="unValidate('{{ getSentence("vehicle-unValidation-confirm-message")->value() }}');"
										data-bs-toggle="modal" data-bs-target="#decision-modal">
							<i class="ph-duotone ph-circle-wavy-warning"></i>&nbsp;{{ __('Tout invalider') }}
						</button>
					</div>
				</div>

			</div>
		</div>
	@endunless
</div>
