<div class="modal fade modal-animate" id="decision-modal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="title-modal"></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<h5 id="decision-title"></h5>
				<p id="decision-text"></p>
				<div id="decision-group" hidden="">
					<div class="form-group">
						<x-forms.label :content="__('Type de rejet')" for="decision-type"/>
						<select class="form-select" name="type" id="decision-type">
							<option value>{{ __('Choisissez un type de décision') }}</option>
							@foreach ($types as $type)
								<option value="{{ $type->value }}">{{ $type->translated() }}</option>
							@endforeach
						</select>
					</div>
				</div>
					<div class="form-group">
						<x-forms.label :content="__('Motif de rejet du compte')" for="decision-motif"/>
						<span class="text-sm text-warning">{{ __("Ce motif sera envoyé à l'utilisateur") }}</span>
						<textarea name="motif" id="decision-motif" class="form-control"
											placeholder="{{ __('Motifs') }}">{{ old('motif') }}</textarea>
					</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary"
								data-bs-dismiss="modal">{{ __('Fermer') }}</button>
				<button type="submit"
								class="btn btn-primary shadow-2">{{ __('Appliquer ma décision') }}</button>
			</div>
		</div>
	</div>
</div>
