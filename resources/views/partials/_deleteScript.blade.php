@include('partials._deleteForm')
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
				title: 'Voulez vous supprimer cet élément ?',
				text: "Cette action sera irreversible !!!",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Oui, supprimer!',
				cancelButtonText: 'Non, annuler!',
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
