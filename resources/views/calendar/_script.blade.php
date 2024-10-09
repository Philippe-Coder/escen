<script>
	// (function () {
	let rooms = [];
	let departments = [];
	let impactFamilies = [];
	let start = document.getElementById('start').value;
	let end = document.getElementById('start').end;

	function getActivities() {

		const url = '{{route('calendar.load')}}';

		if (departments.length === 0 && impactFamilies.length === 0 && rooms.length === 0 && start === null && end === null)
			return;

		notify("Merci de patienter", "Requête en cours de traitement");

		$.get(url, {
			departments: departments,
			impactFamilies: impactFamilies,
			rooms: rooms,
			start: document.getElementById('start').value,
			end: document.getElementById('end').value,
		}).then(response => {
			calendar.getEvents().forEach(event => event.remove());
			response.data.forEach(element => parseIntoCalendarObject(element));
			notify(
				'@lang("Super")',
				response.data.length + ' ' + '@lang("Données chargées avec succès")',
				'success',
				'{{asset("assets/images/notification/success.png")}}'
			);
		}).catch(error => {
			console.log('error: ', error);
			notify(
				'{{__("Oups")}}',
				'{{__("Une erreur est survenue")}}',
				'danger',
				'{{asset("assets/images/notification/danger.png")}}'
			);
		});
	}

	let roomsSelect = new Choices('#rooms-select', {removeItemButton: true});
	let scopesSelect = new Choices('#scopes-select', {removeItemButton: true});

	roomsSelect.passedElement.element.addEventListener('change', () => {
		rooms.length = 0;
		const selectedOptions = [...document.getElementById('rooms-select').selectedOptions].map(option => option.value);
		rooms.push(...selectedOptions);
	});

	scopesSelect.passedElement.element.addEventListener('change', () => {
		departments.length = 0;
		impactFamilies.length = 0;
		[...document.getElementById('scopes-select').selectedOptions].map(option => {
			const [value, type] = option.value.split('.')
			if (type === 'impact-family') {
				impactFamilies.push(value);
			}
			if (type === 'department') {
				departments.push(value);
			}
		});
	});

	const calendarModal = new bootstrap.Modal('#calendar-modal');
	let calendarEvent = '';

	let calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
		headerToolbar: {
			left: 'prev,next today',
			center: 'title',
			right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
		},
		locale: '{{ app()->getLocale() }}',
		buttonText: {
			today:    "@lang("Aujourd'hui")",
			month:    '@lang("Mois")',
			week:     '@lang("Semaine")',
			day:      '@lang('Jour')',
			list:     '@lang('Liste')'
		},
		noEventsText: '@lang('Aucun événement à afficher')',
		themeSystem: 'bootstrap',
		initialDate: new Date(),
		slotDuration: '00:10:00',
		navLinks: true,
		height: 'auto',
		droppable: true,
		selectable: true,
		selectMirror: true,
		editable: false,
		dayMaxEvents: true,
		handleWindowResize: true,
		eventClick: function (info) {
			calendarEvent = info.event;
			var clickedEvent = info.event;
			const extendedProps = clickedEvent.extendedProps;
			var e_title = clickedEvent.title === undefined ? '' : clickedEvent.title;
			var e_desc = extendedProps.description === undefined ? '' : extendedProps.description;
			var e_date_start = clickedEvent.start === null ? '' : dateformat(clickedEvent.start);
			var e_date_end = clickedEvent.end === null ? '' : " <i class='text-sm'>to</i> " + dateformat(clickedEvent.end);
			e_date_end = clickedEvent.end === null ? '' : e_date_end;
			var e_venue = extendedProps.description === undefined ? '' : extendedProps.venue;

			document.getElementById('type').innerText = extendedProps.type
			let youtube = document.getElementById('youtube');
			youtube.href = extendedProps.youtube ?? 'javascript:void(0)';
			!extendedProps.youtube && (youtube.innerText = '-');

			let facebook = document.getElementById('facebook');
			facebook.href = extendedProps.facebook ?? 'javascript:void(0)';
			!extendedProps.facebook && (facebook.innerText = '-');

			let instagram = document.getElementById('instagram');
			instagram.href = extendedProps.instagram ?? 'javascript:void(0)';
			!extendedProps.instagram && (instagram.innerText = '-');
			console.log('extendedProps: ', extendedProps)
			document.querySelector('.calendar-modal-title').innerHTML = e_title;
			document.querySelector('.pc-event-title').innerHTML = e_title;
			document.querySelector('.pc-event-description').innerHTML = e_desc;
			document.querySelector('.pc-event-date').innerText = extendedProps.date;
			document.querySelector('.pc-event-venue').innerHTML = e_venue;

			calendarModal.show();
		},
		events: []
	});

	calendar.render();
	document.addEventListener('DOMContentLoaded', function () {
		var calbtn = document.querySelectorAll('.fc-toolbar-chunk');
		for (var t = 0; t < calbtn.length; t++) {
			var c = calbtn[t];
			c.children[0].classList.remove('btn-group');
			c.children[0].classList.add('d-inline-flex');
		}
	});

	let pc_event_remove = document.querySelector('#pc_event_remove');
	if (pc_event_remove) {
		pc_event_remove.addEventListener('click', function () {
			const swalWithBootstrapButtons = Swal.mixin({
				customClass: {
					confirmButton: 'btn btn-light-success',
					cancelButton: 'btn btn-light-danger'
				},
				buttonsStyling: false
			});
			swalWithBootstrapButtons
				.fire({
					title: 'Are you sure?',
					text: 'you want to delete this event?',
					icon: 'warning',
					showCancelButton: true,
					confirmButtonText: 'Yes, delete it!',
					cancelButtonText: 'No, cancel!',
					reverseButtons: true
				})
				.then((result) => {
					if (result.isConfirmed) {
						calendarEvent.remove();
						calendarModal.hide();
						swalWithBootstrapButtons.fire('Deleted!', 'Your Event has been deleted.', 'success');
					} else if (result.dismiss === Swal.DismissReason.cancel) {
						swalWithBootstrapButtons.fire('Cancelled', 'Your Event data is safe.', 'error');
					}
				});
		});
	}

	let pc_event_add = document.querySelector('#pc_event_add');
	if (pc_event_add) {
		pc_event_add.addEventListener('click', function () {
			var day = true;
			var end = null;
			var e_date_start = document.getElementById('pc-e-sdate').value === null ? '' : document.getElementById('pc-e-sdate').value;
			var e_date_end = document.getElementById('pc-e-edate').value === null ? '' : document.getElementById('pc-e-edate').value;
			if (!e_date_end == '') {
				end = new Date(e_date_end);
			}
			calendar.addEvent({
				title: document.getElementById('pc-e-title').value,
				start: new Date(e_date_start),
				end: end,
				allDay: day,
				description: document.getElementById('pc-e-description').value,
				venue: document.getElementById('pc-e-venue').value,
				className: document.getElementById('pc-e-type').value
			});
			if (pc_event_add.getAttribute('data-pc-action') == 'add') {
				Swal.fire({
					customClass: {
						confirmButton: 'btn btn-light-primary'
					},
					buttonsStyling: false,
					icon: 'success',
					title: 'Success',
					text: 'Event added successfully'
				});
			} else {
				calendarEvent.remove();
				document.getElementById('pc-e-btn-text').innerHTML = '<i class="align-text-bottom me-1 ti ti-calendar-plus"></i> Add';
				document.querySelector('#pc_event_add').setAttribute('data-pc-action', 'add');
				Swal.fire({
					customClass: {
						confirmButton: 'btn btn-light-primary'
					},
					buttonsStyling: false,
					icon: 'success',
					title: 'Success',
					text: 'Event Updated successfully'
				});
			}
		});
	}

	var pc_event_edit = document.querySelector('#pc_event_edit');
	if (pc_event_edit) {
		pc_event_edit.addEventListener('click', function () {
			let e_title = calendarEvent.title === undefined ? '' : calendarEvent.title;
			let e_desc = calendarEvent.extendedProps.description === undefined ? '' : calendarEvent.extendedProps.description;
			let e_date_start = calendarEvent.start === null ? '' : dateformat(calendarEvent.start);
			let e_date_end = calendarEvent.end === null ? '' : " <i class='text-sm'>to</i> " + dateformat(calendarEvent.end);
			e_date_end = calendarEvent.end === null ? '' : e_date_end;
			let e_venue = calendarEvent.extendedProps.description === undefined ? '' : calendarEvent.extendedProps.venue;
			let e_type = calendarEvent.classNames[0] === undefined ? '' : calendarEvent.classNames[0];

			document.getElementById('pc-e-title').value = e_title;
			document.getElementById('pc-e-venue').value = e_venue;
			document.getElementById('pc-e-description').value = e_desc;
			document.getElementById('pc-e-type').value = e_type;
			let sdt = new Date(e_date_start);
			let edt = new Date(e_date_end);
			document.getElementById('pc-e-sdate').value = sdt.getFullYear() + '-' + getRound(sdt.getMonth() + 1) + '-' + getRound(sdt.getDate());
			document.getElementById('pc-e-edate').value = edt.getFullYear() + '-' + getRound(edt.getMonth() + 1) + '-' + getRound(edt.getDate());
			document.getElementById('pc-e-btn-text').innerHTML = '<i class="align-text-bottom me-1 ti ti-calendar-stats"></i> Update';
			document.querySelector('#pc_event_add').setAttribute('data-pc-action', 'edit');
			calendarModal.hide();
		});
	}

	//  get round value
	function getRound(vale) {
		var tmp = '';
		if (vale < 10) {
			tmp = '0' + vale;
		} else {
			tmp = vale;
		}
		return tmp;
	}

	//  get date
	function dateformat(dt) {
		let mn = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
		let d = new Date(dt),
			month = '' + mn[d.getMonth()],
			day = '' + d.getDate(),
			year = d.getFullYear();
		if (month.length < 2) month = '0' + month;
		if (day.length < 2) day = '0' + day;
		return [day + ' ' + month, year].join(',');
	}

	function parseIntoCalendarObject(backendObject) {
		const parsedObject = {
			id: backendObject.id,
			title: backendObject.title,
			start: parseStartDateIntoJsDate(backendObject),
			end: parseEndDateIntoJsDate(backendObject),
			allDay: false,
			description: backendObject.description,
			venue: backendObject.location,
			className: backendObject.color,
			date: backendObject.date,
			type: backendObject.type,
			youtube: backendObject.youtube,
			facebook: backendObject.facebook,
			instagram: backendObject.instagram,
		};

		calendar.addEvent(parsedObject);
	}

	function parseStartDateIntoJsDate(backendObject) {
		return new Date(
			backendObject.startYear,
			backendObject.startMonth,
			backendObject.startDay,
			backendObject.startHour,
			backendObject.startMinute,
		);
	}

	function parseEndDateIntoJsDate(backendObject) {
		return new Date(
			backendObject.endYear,
			backendObject.endMonth,
			backendObject.endDay,
			backendObject.endHour,
			backendObject.endMinute,
		);
	}

	// })();
</script>

