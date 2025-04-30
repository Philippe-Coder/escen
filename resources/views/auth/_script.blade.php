<script>
	function toggleDropdown() {
		const dropdown = document.getElementById('dropdownMenu');
		if (dropdown.style.display === 'none') {
			dropdown.style.display = 'block';
		} else {
			dropdown.style.display = 'none';
		}
	}

	// Fermer le dropdown quand on clique ailleurs
	document.addEventListener('click', function(event) {
		const dropdownContainer = document.querySelector('.dropdown-container');
		const isClickInside = dropdownContainer.contains(event.target);

		if (!isClickInside) {
			const dropdown = document.getElementById('dropdownMenu');
			dropdown.style.display = 'none';
		}
	});

	function changeLocale(element) {
		const locale = element.getAttribute('data-locale');
		// Ajoutez ici votre logique pour changer la langue
		// Par exemple, rediriger vers une URL avec le paramètre de langue
		window.location.href = window.location.pathname + '?locale=' + locale;
	}
</script>
