@php use App\Enums\LocaleEnum; @endphp
<div class="modal fade modal-animate" id="cancelActivityModal" tabindex="-1"
		 aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">@lang("Annulation de l'activité") "<strong id="activity-name"></strong>"</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form method="post" id="activity-cancel-form">
				@method("patch") @csrf
				<div class="modal-body">
					<p class="fs-5 text-justify">
						{!! getApiSentence("activity-cancelling-alert", LocaleEnum::tryFromAppLocale(app()->getLocale())) !!}
					</p>
					<p class="text-danger fw-bold">@lang("Cette action est irréversible.")</p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">@lang("Annuler")</button>
					<button type="submit" class="btn btn-danger shadow-2">@lang("Confirmer l'annulation")</button>
				</div>
			</form>
		</div>
	</div>
</div>
