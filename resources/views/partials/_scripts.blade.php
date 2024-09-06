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
		// console.log('form: ', localeInput.form)
	}

	function initTypeAheadInput(inputId, pluginData, customControlWhenNothingWasFound = null) {
		let element = document.getElementById(inputId);
		element.setAttribute('autocomplete', 'off');

		let newTypeAheadElement = new TypeAhead(element, pluginData);

		newTypeAheadElement.minLength = 1;
		newTypeAheadElement.classNames = {
			input: 'Typeahead-input',
			hint: 'cursor',
			selectable: 'Typeahead-selectable'
		};

		console.log('newTypeAheadElement: ', newTypeAheadElement);

		if (customControlWhenNothingWasFound) {
			// console.log('inputId: ', newTypeAheadElement.element);
			/*newTypeAheadElement.element.addEventListener('input', event => {
				console.log("pluginData.includes(event.target.value): ", pluginData.includes(event.target.value))
				if (pluginData.includes(event.target.value)) {
					customControlWhenNothingWasFound && customControlWhenNothingWasFound();
				}
			});*/
		}

		/*		console.log('inputId: ', newTypeAheadElement);
				newTypeAheadElement.on('typeahead:change', function (event, value) {

					console.log("ici")
					const isSuggestionSelected = pluginData.includes(value);

					if (!isSuggestionSelected) {
						console.log("Aucune suggestion n'a été choisie.");
					} else {
						console.log("Une suggestion a été sélectionnée.");
					}
				});*/
	}

	let genericExamples = document.querySelectorAll('[data-trigger]');
	for (let i = 0; i < genericExamples.length; ++i) {
		let element = genericExamples[i];
		new Choices(element, {
			searchPlaceholderValue: '{{__("Rechercher dans la liste")}}'
		});
	}
</script>

@yield('script')
