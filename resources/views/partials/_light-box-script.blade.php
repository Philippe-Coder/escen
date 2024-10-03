<script>
	var lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
	var elem = document.querySelectorAll('[data-lightbox]');
	for (var j = 0; j < elem.length; j++) {
		elem[j].addEventListener('click', function () {
			var images_path = event.target;
			if (images_path.tagName == 'DIV') {
				images_path = images_path.parentNode;
			}
			if (images_path.tagName == 'I') {
				images_path = images_path.parentNode.parentNode;
			}
			var recipient = images_path.getAttribute('data-lightbox');

			var image = document.querySelector('.modal-image');
			image.setAttribute('src', recipient);
			lightboxModal.show();
		});
	}

	function removeClassByPrefix(node, prefix) {
		for (let i = 0; i < node.classList.length; i++) {
			let value = node.classList[i];
			if (value.startsWith(prefix)) {
				node.classList.remove(value);
			}
		}
	}
</script>
