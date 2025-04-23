<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
	<meta charset="UTF-8">
	<meta name="viewport"
				content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>{{ env('APP_NAME') }}</title>
	<style>
		body {
			font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", "Noto Sans", "Liberation Sans", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
			font-weight: 400;
		}

		.card {
			--bs-card-spacer-y: 1rem;
			--bs-card-spacer-x: 1rem;
			--bs-card-title-spacer-y: 0.5rem;
			--bs-card-border-width: 1px;
			--bs-card-border-color: rgba(0, 0, 0, 0.175);
			--bs-card-border-radius: 0.375rem;
			--bs-card-inner-border-radius: calc(0.375rem - 1px);
			--bs-card-cap-padding-y: 0.5rem;
			--bs-card-cap-padding-x: 1rem;
			--bs-card-cap-bg: rgba(33, 37, 41, 0.03);
			--bs-card-bg: #fff;
			--bs-card-img-overlay-padding: 1rem;
			--bs-card-group-margin: 0.75rem;
			position: relative;
			display: flex;
			flex-direction: column;
			min-width: 0;
			height: auto;
			color: #212529;
			word-wrap: break-word;
			background-color: #fff;
			background-clip: border-box;
			border: 1px solid rgba(0, 0, 0, 0.175);
			border-radius: var(--bs-card-border-radius);
		}

		.card-body {
			flex: 1 1 auto;
			padding: var(--bs-card-spacer-y) var(--bs-card-spacer-x);
			color: var(--bs-card-color)
		}

		.mail-details .indent-text {
			text-align: justify;
		}

		.mail-details hr {
			opacity: 0.04;
		}

		@media (max-width: 576px) {
			.card {
				margin-bottom: 20px;
			}

			.card .card-header {
				padding: 20px;
			}

			.card .card-header h5, .card .card-header .h5 {
				font-size: 0.875rem;
			}

			.card .card-body {
				padding: 20px;
			}
		}

		.text-muted {
			--bs-text-opacity: 1;
			color: rgba(33, 37, 41, 0.75);
		!important
		}

		.text-sm {
			font-size: .875rem
		}

		hr {
			margin: 1rem 0;
			color: inherit;
			border: 0;
			border-top: 1px solid;
			opacity: .25
		}

	</style>

</head>
<body>
<div class="card">
	<div class="card-body scroll-block">
		<div class="mail-details">
			<h4><b>{{ $title ?? "Mail title" }}</b></h4>
			@isset($fullName)
				<h5 class="mt-4 mb-3">{{__("Cher(e)", locale: $locale?->value)}} {{ $fullName }},</h5>
			@endisset
			@isset($content)
				<p class="text-muted indent-text">
					{!! $content
	//??
	//"Lorem Ipsum is simply dummy text of the printing and
	//				<b>typesetting industry</b>. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,
	//				when an unknown printer took a galley of type and scrambled it to make a type <b>specimen book</b>. It has
	//				survived not only five centuries, but also the leap into electronic typesetting, remaining essentially
	//				unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages,
	//				 and more recently with desktop publishing software like <abbr title='Aldus PageMaker' class='initialism'>
	//				 Aldus PageMaker</abbr> including versions of Lorem Ipsum."
					 !!}

					@endisset

				</p>
				@yield("content")
				<p class="mt-3 mb-0">{{__("Chaleureusement en Christ", locale:  $locale?->camelLowerName())}},</p>
				<h5 class="mb-4">{{ $church ?? env("CHURCH_NAME") }}.</h5>
				<span class="text-sm">{!! $more ?? "" !!}</span>
				@if(false)
					<hr class="my-3">
					<h5 class="mb-3"><b><i class="ti ti-paperclip me-2"></i> 3 Attachments</b></h5>
					<ul class="list-inline">
						<li class="list-inline-item">
							<div class="card bg-body border">
								<div class="card-body p-3">
									<div class="media align-items-center">
										<div class="media-body me-2">
											<h5 class="mb-0 text-truncate">table_denar.pdf </h5>
										</div>
										<a href="#" class="avtar avtar-xs btn-link-secondary text-secondary">
											<i class="ti ti-download f-16"></i>
										</a>
									</div>
								</div>
							</div>
						</li>
						<li class="list-inline-item">
							<div class="card bg-body border">
								<div class="card-body p-3">
									<div class="media align-items-center">
										<div class="media-body me-2">
											<h5 class="mb-0 text-truncate">handmade.mp2</h5>
										</div>
										<a href="#" class="avtar avtar-xs btn-link-secondary text-secondary">
											<i class="ti ti-download f-16"></i>
										</a>
									</div>
								</div>
							</div>
						</li>
					</ul>
				@endif
				<hr class="my-3">
		</div>
		<span class="text-sm">{{__("Ce message est envoyé automatiquement, merci de ne par y répondre", locale:  $locale?->value ?? null)}}.</span>
	</div>
</div>
</body>
</html>
