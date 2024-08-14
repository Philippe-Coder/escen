<div class="modal fade modal-animate anim-blur modal-lg" id="previewer" tabindex="-1"
		 aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="previewer-title"></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<p>
					<object data="" id="previewer-content" type="application/pdf" width="100%" height="500px"></object>
				</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary" data-bs-dismiss="modal">{{__('Fermer')}}</button>
			</div>
		</div>
	</div>
</div>

{{--@section('script')--}}
	<script>
		function feelPreviewer(content, title = '', width = "100%", height = "500px") {
			document.getElementById('previewer-title').innerText = title;

			let previewer = document.getElementById('previewer-content');

			previewer.data = content;
			previewer.setAttribute('width', width);
			previewer.setAttribute('height', height);
		}
	</script>
{{--@endsection--}}