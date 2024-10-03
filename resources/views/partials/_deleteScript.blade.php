@include('partials._deleteForm')
<script src="{{ asset('assets/js/plugins/sweetalert2.all.min.js') }}"></script>
<script>
	const swalWithBootstrapButtons = Swal.mixin({
		customClass: {
			confirmButton: 'btn btn-success',
			cancelButton: 'btn btn-danger'
		},
		buttonsStyling: false
	});

	function showDeleteModal(action) {
		swalWithBootstrapButtons
			.fire({
				title: "{{ __('Voulez vous supprimer cet élément?')}}",
				text: "{{__("Cette action sera irreversible !!!")}}",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: "{{__('Oui, supprimer!')}}",
				cancelButtonText: "{{__('Non, annuler!')}}",
				reverseButtons: true
			})
			.then((result) => {
				if (result.isConfirmed) {
					let deleteForm = document.getElementById('deleteForm');
					deleteForm.setAttribute('action', action);
					deleteForm.submit();
				}
			});
	}
</script>
