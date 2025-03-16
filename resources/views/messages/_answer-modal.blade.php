<div id="compose_mail_modal" class="modal fade compose_mail_modal" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<div class="flex-grow-1">
					<h5 class="modal-title">Réponse au message de {{ $contactMessage->name }}</h5>
				</div>
				<ul class="list-inline me-auto mb-0">
					<li class="list-inline-item align-bottom">
						<a href="#" class="avtar avtar-s btn-link-secondary" id="toggle_mail_dialog">
							<i class="ti ti-arrows-diagonal-2 f-18"></i>
						</a>
					</li>
					<li class="list-inline-item align-bottom">
						<a href="#" class="avtar avtar-s btn-link-danger" data-bs-dismiss="modal">
							<i class="ti ti-circle-x f-18"></i>
						</a>
					</li>
				</ul>
			</div>
			<div class="modal-body">
				<form action="{{ route('messages.process', $contactMessage) }}" method="post" id="process-form">
					@csrf @method("PATCH")
					<div class="form-group">
						<label class="form-label" for="exampleInputEmail1">@lang("À")</label>
						<input type="email" class="form-control" id="exampleInputEmail1" value="{{ $contactMessage->email }}"
									 readonly>
					</div>
					<div class="form-group">
						<label class="form-label" for="subject">@lang("Objet")</label>
						<input type="email" name="subject" class="form-control" id="exampleInputEmail4" placeholder="@lang("Objet")"
									 value="{{ old("subject") }}">
					</div>
					<textarea id="answer" name="answer">{{ old("answer") }}</textarea>
				</form>
			</div>
			<div class="modal-footer">
				<div class="flex-grow-1 text-end">
					<button class="btn btn-primary" data-bs-dismiss="modal" type="button"
									onclick="document.getElementById('process-form').submit()">@lang("Envoyer la réponse")</button>
				</div>
			</div>
		</div>
	</div>
</div>

