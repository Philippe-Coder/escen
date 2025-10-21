<script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/fonts/custom-font.js') }}"></script>
<script src="{{ asset('assets/js/pcoded.js') }}"></script>
<script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/sweetalert2.all.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="{{ asset('assets/js/plugins/ckeditor/classic/ckeditor.js') }}"></script>
<script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/type-ahead.min.js') }}"></script>

<!-- Gestion globale des erreurs d'images -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gérer les erreurs d'images de manière globale
    document.addEventListener('error', function(e) {
        if (e.target.tagName === 'IMG') {
            // Remplacer par une image par défaut selon le contexte
            const src = e.target.src;
            if (src.includes('vehicles_images')) {
                e.target.src = '{{ asset('assets/images/vehicle.svg') }}';
            } else if (src.includes('user_profiles') || src.includes('users_id_cards')) {
                e.target.src = '{{ asset('assets/images/user/avatar-1.jpg') }}';
            } else if (src.includes('activities')) {
                e.target.src = '{{ asset('assets/images/empty-image.png') }}';
            } else {
                e.target.src = '{{ asset('assets/images/empty-image.png') }}';
            }
            // Éviter les boucles infinies
            e.target.onerror = null;
        }
    }, true);
});
</script>
{{--<script src="{{ asset('assets/js/plugins/sweetalert2.all.min.js') }}"></script>--}}


{{-- <script>layout_change_default();</script> --}}


<script>layout_theme_contrast_change('true');</script>


<script>change_box_container('false');</script>


<script>layout_caption_change('true');</script>


<script>layout_rtl_change('false');</script>


<script>preset_change("preset-3");</script>

<script>

	function changeLocale(target) {
		let localeInput = document.getElementById('locale-hidden-input');
		localeInput.value = target.getAttribute('data-locale');
		localeInput.form.submit();
	}

	function initTypeAheadInput(inputId, pluginData) {
		let element = document.getElementById(inputId);
		element.setAttribute('autocomplete', 'off');

		let newTypeAheadElement = new TypeAhead(element, pluginData);

		newTypeAheadElement.minLength = 1;
		newTypeAheadElement.classNames = {
			input: 'Typeahead-input',
			hint: 'cursor',
			selectable: 'Typeahead-selectable'
		};
	}

	let genericExamples = document.querySelectorAll('[data-trigger]');
	for (let i = 0; i < genericExamples.length; ++i) {
		let element = genericExamples[i];
		new Choices(element, {
			searchPlaceholderValue: '{{__("Rechercher dans la liste")}}',
		});
	}
</script>

<script>
	function animatePcModal(modalId) {
		let animateModal = document.getElementById(modalId);
		animateModal.addEventListener('show.bs.modal', function (event) {
			let button = event.relatedTarget;
			let recipient = button.getAttribute('data-pc-animate');
			let modalTitle = animateModal.querySelector('.modal-title');
			modalTitle.textContent = 'Animate Modal : ' + recipient;
			animateModal.classList.add('anim-' + recipient);
		});
		animateModal.addEventListener('hidden.bs.modal', function (event) {
			removeClassByPrefix(animateModal, 'anim-');
			removeClassByPrefix(document.body, 'anim-');
		});

		function removeClassByPrefix(node, prefix) {
			for (let i = 0; i < node.classList.length; i++) {
				let value = node.classList[i];
				if (value.startsWith(prefix)) {
					node.classList.remove(value);
				}
			}
		}
	}
</script>

<script>
	document.addEventListener("DOMContentLoaded", function () {
		const searchInput = document.getElementById("notification-search");
		const clearBtn = document.getElementById("clear-search");
		const cards = document.querySelectorAll(".notification-card");
		const groups = document.querySelectorAll(".group-notification");

		function filterCards(query) {
			cards.forEach(card => {
				const title = card.querySelector(".notification-title").textContent.toLowerCase();
				const content = card.querySelector(".notification-content").textContent.toLowerCase();
				const match = title.includes(query) || content.includes(query);
				card.style.display = match ? "" : "none";
			});

			// Ensuite, on masque les groupes qui n'ont aucune carte visible
			groups.forEach(group => {
				const visibleCards = group.querySelectorAll(".notification-card:not([style*='display: none'])");
				group.style.display = visibleCards.length > 0 ? "" : "none";
			});
		}

		searchInput.addEventListener("input", function () {
			const query = this.value.toLowerCase();
			filterCards(query);
			clearBtn.style.display = query.length > 0 ? "block" : "none";
		});

		clearBtn.addEventListener("click", function () {
			searchInput.value = "";
			searchInput.focus();
			filterCards("");
			clearBtn.style.display = "none";
		});
	});
</script>

@yield('script')
