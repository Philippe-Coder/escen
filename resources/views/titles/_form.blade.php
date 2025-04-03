<div class="modal fade modal-animate" id="animateModal" tabindex="-1"
		 aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">@lang("Éditer un titre")</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form action="{{ route('titles.store') }}" id="title-form" method="post">
					@csrf
					<x-forms.label :content="__('Intitulé du titre')" for="title"/>
					<input type="text" class="form-control" name="name" id="title" value="{{ old('title') }}" required autofocus>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
				<button type="button" class="btn btn-primary shadow-2"
								onclick="document.getElementById('title-form').submit();">@lang('Enregistrer')
				</button>
			</div>
		</div>
	</div>
</div>
