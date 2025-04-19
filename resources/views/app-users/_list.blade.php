@php use App\Enums\UserValidationStatutEnum; @endphp
<div class="tab-pane fade" id="pills-profile" role="tabpanel" tabindex="0">
	<div class="table-responsive card bg-transparent border-0 shadow-none">
		<table class="table table-borderless file-card">
			<thead>
			<tr>
				<th>#</th>
				<th>{{__('Utilisateur')}}</th>
				<th>{{ __('Vérification') }}</th>
				<th>{{ __('Campus') }}</th>
				<th>{{ __('Famille d\'impact') }}</th>
				<th>{{ __('Département') }}</th>
				<th></th>
			</tr>
			</thead>
			<tbody>
			@forelse ($users as $key => $user)
				<tr data-searcheable-user="{{ $user->slug }}" data-name="{{ $user->getFullName() }}"
						data-phone="{{ $user->phone }}">
					<td>{{ $key + 1 }}</td>
					<td>
						<b>{{ __('Nom & prénoms') }}</b>: {{ $user->getFullName() }} <br>
						<b>{{ __('Téléphone') }}</b>: {{ $user->phone }} <br>
						<b>{{ __('Email') }}</b>: {{ $user->email }} <br>
						{{--            <b>{{ __('Couleur') }}</b>: {{ $user->color }}--}}
					</td>
					<td>
						<b>{{ __('Statut du compte') }}</b>:
						<input type="checkbox" id="{{ $user->slug }}" @checked($user->status === UserValidationStatutEnum::ACCEPTED) readonly> <br>
						<b>{{ __('Validateur') }}</b>: {{ $user->validator?->getFullName() ?? '-' }} <br>
						<b>{{ __('Date de validation') }}</b>:
						{{ $user->validated_at ? formatDatetimeBasedOnLocale($user->validated_at) :'-' }}
					</td>
					<td>
						<b>{{ __('Nom') }}</b>: {{ $user->church->name }} <br>
						<b>{{ __('Responsable') }}</b>: {{ $user->church->responsable->getFullName() }}
					</td>
					<td>
						<b>{{ __('Nom') }}</b>: {{ $user->impactFamily?->name ?? '-' }} <br>
						<b>{{ __('Responsable') }}</b>: {{ $user->impactFamily?->responsable?->getFullName() ?? '-' }}
					</td>
					<td>
						<b>{{ __('Nom') }}</b>: {{ $user->department?->name ?? '-' }} <br>
						<b>{{ __('Responsable') }}</b>: {{ $user->department?->leader?->getFullName() ?? '-' }}
					</td>
					<td>
						<x-blank-link :route="route('app-users.show', $user)"/>
					</td>
				</tr>
			@empty
				<x-empty-list/>
			@endforelse
			</tbody>
		</table>
	</div>
</div>
