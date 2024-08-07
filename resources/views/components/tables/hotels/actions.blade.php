<ul class="list-inline me-auto mb-0">
	@if(!$cancel)
		<li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="Rechercher les hotels">
			<a href="#" type="button"
				 class="avtar avtar-xs btn-link-secondary btn-pc-default">
				<i class="ti ti-search f-22"></i>
			</a>
		</li>

		<li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="Annuler la demande">
			<a href="#" type="button"
				 class="avtar avtar-xs btn-link-secondary btn-pc-default"
				 data-bs-toggle="modal" data-pc-animate="blur"
				 data-bs-target="#demandeCancelModal"
				 onclick="handeDemandeCancelClick('{{ route('demandes.cancel', $demande) }}')"
			>
				<i class="material-icons-two-tone"> cancel</i>
			</a>
		</li>
	@else
		<li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="Annuler la demande">
			<a href="#" type="button"
				 class="avtar avtar-xs btn-link-secondary btn-pc-default"
				 data-bs-toggle="modal" data-pc-animate="blur"
				 data-bs-target="#demandeCancelModal"
				 onclick="handeDemandeRestoreClick('{{ route('demandes.restore', $demande) }}')"
			>
				<i class="material-icons-two-tone"> cancel</i>
			</a>
		</li>
	@endif
</ul>