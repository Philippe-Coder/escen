<div class="col-xxl-6 col-md-12">
	<div class="card">
		<div class="card-body">
			<div class="d-flex align-items-center justify-content-between mb-3">
				<h5 class="mb-0">@lang('Constitution de la flotte')</h5>
			</div>
			<div id="vehicles-repartition-loader" class="col-12 text-center my-5">
				<x-spinner/>
			</div>

			<div class="my-3">
				<div id="vehicles-repartition"></div>
			</div>
			<div class="row g-3 text-center" id="vehicles-repartition-legend">
			</div>
		</div>
		<div class="card-footer text-center">
			<div class="col-auto">
				<a href="{{ route('vehicles.verified') }}" class="btn btn-outline-primary">@lang("Voir plus")</a>
			</div>
		</div>
	</div>
</div>
