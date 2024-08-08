<div class="page-header">
	<div class="page-block">
		<div class="row align-items-center">
			<div class="col-md-12">
				<ul class="breadcrumb">
					<li class="breadcrumb-item"><a href="">Accueil</a></li>
					@foreach($breadcrumbs as $breadcrumb)
{{--						@dd($breadcrumbs)--}}
						@if($loop->last)
							<li class="breadcrumb-item" aria-current="page">{{ $breadcrumb }}</li>
						@else
							<li class="breadcrumb-item">
								<a
									href="@isset($breadcrumb['url']) {{$breadcrumb['url']}} @else javascript:void(0); @endisset">
									@isset($breadcrumb['text'])
										{{$breadcrumb['text']}}
									@else
										{{ $breadcrumb }}
									@endisset
								</a>
							</li>
						@endif
					@endforeach
				</ul>
			</div>
			<div class="col-md-12">
				<div class="page-header-title">
					<h2 class="mb-0">{{ $page_name ?? 'Sample Page' }}</h2>
				</div>
			</div>
		</div>
	</div>
</div>
