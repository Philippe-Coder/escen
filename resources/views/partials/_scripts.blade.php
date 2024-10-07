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
{{--<script src="{{ asset('assets/js/plugins/sweetalert2.all.min.js') }}"></script>--}}


<script>layout_change('light');</script>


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

@yield('script')
