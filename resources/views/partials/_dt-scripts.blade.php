@php use App\Enums\LocaleEnum; @endphp
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="{{ asset('assets/js/plugins/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/dataTables.responsive.min.js') }}"></script>
<script>

	let total, pageTotal;
	let table = $('#dom-jquery').DataTable({
		"pageLength": 50,
		"locale": "fr"
	});

	table = $('#data-table').DataTable({
		"pageLength": 25,
		"responsive": true,
		language: {
			url: "https://cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{LocaleEnum::getLocaleFile(auth()->user()->locale)}}.json"
		}
	});

	$('#colum-render').DataTable({
		columnDefs: [
			{
				render: function (data, type, row) {
					return data + ' (' + row[3] + ')';
				},
				targets: 0
			},
			{
				visible: false,
				targets: [3]
			}
		]
	});

	$('#colum-render').DataTable({
		columnDefs: [
			{
				render: function (data, type, row) {
					return data + ' (' + row[3] + ')';
				},
				targets: 0
			},
			{
				visible: false,
				targets: [3]
			}
		]
	});

	$('#multi-table').DataTable({
		dom: '<"top"iflp<"clear">>rt<"bottom"iflp<"clear">>'
	});

	$('#complex-header').DataTable({
		columnDefs: [
			{
				visible: false,
				targets: -1
			}
		]
	});

	$('#lang-file').DataTable({
		language: {
			url: '//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/German.json'
		}
	});

	$('#setting-default').DataTable();

	let table1 = $('#row-grouping').DataTable({
		columnDefs: [
			{
				visible: false,
				targets: 2
			}
		],
		order: [[2, 'desc']],
		displayLength: 25,
		drawCallback: function (settings) {
			let api = this.api();
			let rows = api
				.rows({
					page: 'current'
				})
				.nodes();
			let last = null;

			api
				.column(2, {
					page: 'current'
				})
				.data()
				.each(function (group, i) {
					if (last !== group) {
						$(rows)
							.eq(i)
							.before('<tr class="group text-center bold text-uppercase"><td colspan="5">' + group + '</td></tr>');

						last = group;
					}
				});
		}
	});

	$('#row-grouping tbody').on('click', 'tr.group', function () {
		let currentOrder = table.order()[0];
		if (currentOrder[0] === 2 && currentOrder[1] === 'asc') {
			table.order([2, 'desc']).draw();
		} else {
			table.order([2, 'asc']).draw();
		}
	});

	$('#footer-callback').DataTable({
		footerCallback: function (row, data, start, end, display) {
			let api = this.api();

			let intVal = function (i) {
				return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
			};

			// Total over all pages
			total = api
				.column(4)
				.data()
				.reduce(function (a, b) {
					return intVal(a) + intVal(b);
				}, 0);

			// Total over this page
			pageTotal = api
				.column(4, {
					page: 'current'
				})
				.data()
				.reduce(function (a, b) {
					return intVal(a) + intVal(b);
				}, 0);

			// Update footer
			$(api.column(4).footer()).html('$' + pageTotal + ' ( $' + total + ' total)');
		}
	});

	$('#c-tool-ele').DataTable({
		dom: '<"toolbar">frtip'
	});

	$('div.toolbar').html('<b>Custom tool bar! Text/images etc.</b>');

	$('#row-callback').DataTable({
		createdRow: function (row, data, index) {
			if (data[5].replace(/[\$,]/g, '') * 1 > 150000) {
				$('td', row).eq(5).addClass('highlight');
			}
		}
	});
</script>
