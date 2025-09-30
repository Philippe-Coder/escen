@php use App\Models\{Admin,Church,Department,ImpactFamily,Program,Title};use App\Enums\TypeRoleEnum; @endphp
<nav class="pc-sidebar">
	<div class="navbar-wrapper">
		<div class="m-header mt-3">
			<a href="{{ asset('dashboard/index.html') }}" class="b-brand text-primary">
				<img src="{{ asset('assets/images/logo-icc.png') }}" class="img-fluid logo-lg" alt="logo" style="
				max-width: 29% !important; height: auto !important; margin-left: 82px !important;">
			</a>
		</div>
		<div class="navbar-content">
			<div class="card pc-user-card">
				<div class="card-body">
					<div class="d-flex align-items-center">
						<div class="flex-shrink-0">
							<span class="avtar bg-primary text-white rounded-circle img-fluid wid-70 mb-2">
									{{ getFirstCharacters($fullName = $authenticatedUser->getFullName()) }}
							</span>
						</div>
						<div class="flex-grow-1 ms-3 me-2">
							<h6 class="mb-0">{{ $fullName }}</h6>
							<small>
								{{ $authenticatedUser->currentChurch?->name ?? $authenticatedUser->church?->name ?? 'Aucune église associé' }}
							</small>
						</div>
						<a class="btn btn-icon btn-link-secondary avtar" data-bs-toggle="collapse"
							 href="#pc_sidebar_userlink">
							<svg class="pc-icon">
								<use xlink:href="#custom-sort-outline"></use>
							</svg>
						</a>
					</div>
					<div class="collapse pc-user-links" id="pc_sidebar_userlink">
						<div class="pt-3">
							<a href="{{ route('stars.profile.show', $authenticatedUser) }}">
								<i class="ti ti-user"></i>
								<span>@lang('Mon compte')</span>
							</a>
							<a href="javascript:void(0)" onclick="logout()">
								<i class="ti ti-power"></i>
								<span>{{ __('Me déconnecter') }}</span>
							</a>
							@if($authenticatedUser->role->isAbove(TypeRoleEnum::SUPER_ADMIN))
								<a href="{{route("churches.select")}}">
									<i class="ti ti-refresh"></i>
									<span>@lang("Changer d'église")</span>
								</a>
							@endif
						</div>
					</div>
				</div>
			</div>

			<ul class="pc-navbar">

				<li class="pc-item pc-caption">
					<label>{{__("Tableau de bord")}}</label>
				</li>

				{{--	Dashboard	--}}
				<li class="pc-item">
					<a href="{{ route('dashboard') }}" class="pc-link">
						<span class="pc-micon">
							<svg class="pc-icon"> <use xlink:href="#custom-status-up"></use> </svg>
						</span>
						<span class="pc-mtext">{{__("Aperçu général")}}</span>
					</a>
				</li>

				<li class="pc-item">
					<a href="{{ route('trips.index') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ph-duotone ph-arrows-in-cardinal f-18"></i>
						</span>
						<span class="pc-mtext">{{__("Trajets")}}</span>
					</a>
				</li>

				<li class="pc-item">
					<a href="{{ route('users.index') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ph-duotone ph-users"></i>
						</span>
						<span class="pc-mtext">{{__("Utilisateurs")}}</span>
					</a>
				</li>

				<li class="pc-item">
					<a href="{{ route('calendar.show') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ph-duotone ph-calendar f-20"></i>
						</span>
						<span class="pc-mtext">{{__("Calendrier")}}</span>
					</a>
				</li>

				<li class="pc-item pc-caption">
					<label>Structure</label>
				</li>

				{{-- Églises	--}}
				@can('create', Church::class)
					<li class="pc-item pc-hasmenu">
						<a href="javascript:void(0)" class="pc-link">
							<span class="pc-micon">
								<i class="material-icons-two-tone"> home</i>
							</span>
							<span class="pc-mtext">{{ __('Églises') }}</span>
							<span class="pc-arrow"><i data-feather="chevron-right"></i></span>
						</a>
						<ul class="pc-submenu">
							<li class="pc-item"><a class="pc-link" href="{{ route('churches.index') }}">{{ __('Lister') }}</a></li>
							<li class="pc-item"><a class="pc-link" href="{{ route('churches.create') }}">{{ __('Ajouter') }}</a></li>
						</ul>
					</li>
				@endif

				{{-- Programmes	--}}
				<li class="pc-item pc-hasmenu">
					<a href="javascript:void(0)" class="pc-link">
                        <span class="pc-micon">
                            <i class="material-icons-two-tone"> calendar_today</i>
                        </span>
						<span class="pc-mtext">{{ __('Programmes') }}</span>
						<span class="pc-arrow"><i data-feather="chevron-right"></i></span>
					</a>
					<ul class="pc-submenu">
						<li class="pc-item"><a class="pc-link" href="{{ route('programs.index') }}">{{ __('Lister') }}</a></li>
						@can('create', Program::class)
							<li class="pc-item"><a class="pc-link" href="{{ route('programs.create') }}">{{ __('Ajouter') }}</a></li>
						@endcan
					</ul>
				</li>

				{{-- Activités	--}}
				<li class="pc-item pc-hasmenu">
					<a href="javascript:void(0)" class="pc-link">
						<span class="pc-micon">
								<i class="ph-duotone ph-tree-structure"></i>
						</span>
						<span class="pc-mtext">{{ __('Activités') }}</span>
						<span class="pc-arrow"><i data-feather="chevron-right"></i></span>
					</a>
					<ul class="pc-submenu">
						<li class="pc-item"><a class="pc-link" href="{{ route('activities.index') }}">{{ __('Lister') }}</a></li>
						<li class="pc-item"><a class="pc-link" href="{{ route('activities.create') }}">{{ __('Ajouter') }}</a></li>
						<li class="pc-item">
							<a class="pc-link" href="{{ route('activities.reprogrammation') }}">{{ __('Reprogrammation') }}</a>
						</li>
						<li class="pc-item">
							<a class="pc-link" href="{{ route('activities.un-validated') }}">@lang('À valider')</a>
						</li>
					</ul>
				</li>

				{{-- Départements --}}
				<li class="pc-item pc-hasmenu">
					<a href="javascript:void(0)" class="pc-link">
						<span class="pc-micon">
							<svg class="pc-icon">
								<use xlink:href="#custom-document"></use>
							</svg>
						</span>
						<span class="pc-mtext">{{ __('Départements') }}</span>
						<span class="pc-arrow"><i data-feather="chevron-right"></i></span>
					</a>
					<ul class="pc-submenu">
						<li class="pc-item"><a class="pc-link" href="{{ route('departments.index') }}">{{ __('Lister') }}</a></li>
						@can('create', Department::class)
							<li class="pc-item"><a class="pc-link" href="{{ route('departments.create') }}">{{ __('Ajouter') }}</a>
							</li>
						@endcan
					</ul>
				</li>

				{{-- Familles d'impact --}}
				<li class="pc-item pc-hasmenu">
					<a href="javascript:void(0)" class="pc-link">
						<span class="pc-micon">
							<svg class="pc-icon">
								<use xlink:href="#custom-document"></use>
							</svg>
						</span>
						<span class="pc-mtext">{{ __("Familles d'Impact") }}</span>
						<span class="pc-arrow"><i data-feather="chevron-right"></i></span>
					</a>
					<ul class="pc-submenu">
						<li class="pc-item">
							<a class="pc-link" href="{{ route('impact-families.index') }}">{{ __('Lister') }}</a>
						</li>
						@can('create', ImpactFamily::class)
							<li class="pc-item">
								<a class="pc-link" href="{{ route('impact-families.create') }}">{{ __('Ajouter') }}</a>
							</li>
						@endcan
					</ul>
				</li>

				{{--	Stars	--}}
				<li class="pc-item pc-hasmenu">
					<a href="javascript:void(0)" class="pc-link">
						<span class="pc-micon">
							<svg class="pc-icon">
								<use xlink:href="#custom-document"></use>
							</svg>
						</span>
						<span class="pc-mtext">{{ __('Stars') }}</span>
						<span class="pc-arrow"><i data-feather="chevron-right"></i></span>
					</a>
					<ul class="pc-submenu">
						<li class="pc-item"><a class="pc-link" href="{{ route('stars.index') }}">{{ __('Lister') }}</a></li>
						@can('create', Admin::class)
							<li class="pc-item"><a class="pc-link" href="{{ route('stars.create') }}">{{ __('Ajouter') }}</a></li>
						@endcan
					</ul>
				</li>


				{{--	Titres	--}}
				@can('create', Title::class)
					<li class="pc-item pc-hasmenu">
						<a href="javascript:void(0)" class="pc-link">
						<span class="pc-micon">
							<svg class="pc-icon">
									<use xlink:href="#custom-document"></use>
							</svg>
						</span>
							<span class="pc-mtext">{{ __('Titres') }}</span>
							<span class="pc-arrow"><i data-feather="chevron-right"></i></span>
						</a>
						<ul class="pc-submenu">
							<li class="pc-item"><a class="pc-link" href="{{ route('titles.index') }}">{{ __('Lister') }}</a></li>
						</ul>
					</li>
				@endcan

				<ul class="pc-navbar">
					<li class="pc-item pc-caption">
						<label>Validation</label>
					</li>

					<li class="pc-item pc-hasmenu">
						<a href="javascript:void(0)" class="pc-link">
							<span class="pc-micon">
								<svg class="pc-icon">
									<use xlink:href="#custom-add-item"></use>
								</svg>
							</span>
							<span class="pc-mtext">{{ __('Comptes') }}</span><span class="pc-arrow"><i
									data-feather="chevron-right"></i></span></a>
						<ul class="pc-submenu">
							<li class="pc-item">
								<a class="pc-link" href="{{ route('users.unverified') }}">
									{{ __('Nouvelles demandes') }}
								</a>
							</li>

							<li class="pc-item">
								<a class="pc-link" href="{{ route('users.my-verifications') }}">
									{{ __('Mes validations') }}
								</a>
							</li>
							<li class="pc-item">
								<a class="pc-link" href="{{ route('users.temporally-rejected') }}">
									{{ __('Demandes à corriger') }}
								</a>
							</li>
							<li class="pc-item">
								<a class="pc-link" href="{{ route('users.verified') }}">
									{{ __('Rejets catégoriques') }}
								</a>
							</li>
						</ul>
					</li>

					<li class="pc-item pc-hasmenu">
						<a href="javascript:void(0)" class="pc-link">
							<span class="pc-micon">
								<svg class="pc-icon">
									<use xlink:href="#custom-add-item"></use>
								</svg>
							</span>
							<span class="pc-mtext">{{ __('Véhicules') }}</span><span class="pc-arrow"><i
									data-feather="chevron-right"></i></span></a>
						<ul class="pc-submenu">
							<li class="pc-item">
								<a class="pc-link" href="{{ route('vehicles.unverified') }}">
									{{ __('Nouvelles demandes') }}
								</a>
							</li>
							<li class="pc-item">
								<a class="pc-link" href="{{ route('vehicles.my-verifications') }}">
									{{ __('Mes validations') }}
								</a>
							</li>
							<li class="pc-item">
								<a class="pc-link" href="{{ route('vehicles.temporally-rejected') }}">
									{{ __('Demandes à corriger') }}
								</a>
							</li>
							<li class="pc-item">
								<a class="pc-link" href="{{ route('vehicles.categorically-rejected') }}">
									{{ __('Rejets catégoriques') }}
								</a>
							</li>

						</ul>
					</li>


					<li class="pc-item pc-hasmenu">
						<a href="javascript:void(0)" class="pc-link">
                            <span class="pc-micon">
                                <svg class="pc-icon">
                                    <use xlink:href="#custom-add-item"></use>
                                </svg>
                            </span>
							<span class="pc-mtext">{{ __('Utilisateurs') }}</span><span class="pc-arrow"><i
									data-feather="chevron-right"></i></span></a>
						<ul class="pc-submenu">
							<li class="pc-item">
								<a class="pc-link" href="{{ route('users.unverified') }}">
									{{ __('Nouvelles demandes') }}
								</a>
							</li>
							<li class="pc-item">
								<a class="pc-link" href="{{ route('users.index') }}">
									{{ __('Liste des utilisateurs') }}
								</a>
							</li>
							<li class="pc-item">
								<a class="pc-link" href="{{ route('users.verified') }}">
									{{ __('Rejets catégoriques') }}
								</a>
							</li>
						</ul>
					</li>


				</ul>

				<ul class="pc-navbar">
					<li class="pc-item pc-caption">
						<label>@lang("Autres")</label>
					</li>


					{{--	Compagnies d'assurance	--}}
					{{--					<li class="pc-item pc-hasmenu">--}}
					{{--						<a href="javascript:void(0)" class="pc-link">--}}
					{{--						<span class="pc-micon">--}}
					{{--							<svg class="pc-icon">--}}
					{{--								<use xlink:href="#custom-document"></use>--}}
					{{--							</svg>--}}
					{{--						</span>--}}
					{{--							<span class="pc-mtext">@lang("Assurances")</span>--}}
					{{--							<span class="pc-arrow"><i data-feather="chevron-right"></i></span>--}}
					{{--						</a>--}}
					{{--						<ul class="pc-submenu">--}}
					{{--							<li class="pc-item">--}}
					{{--								<a class="pc-link" href="{{ route('insurance-companies.index') }}">{{ __('Lister') }}</a>--}}
					{{--							</li>--}}
					{{--							<li class="pc-item">--}}
					{{--								<a class="pc-link" href="{{ route('stars.create') }}">{{ __('Ajouter') }}</a>--}}
					{{--							</li>--}}
					{{--						</ul>--}}
					{{--					</li>--}}

					<li class="pc-item">
						<a href="{{ route('insurance-companies.index') }}" class="pc-link">
						<span class="pc-micon">
														<svg class="pc-icon">
															<use xlink:href="#custom-document"></use>
														</svg>
						</span>
							<span class="pc-mtext">@lang("Assurances")</span>
						</a>
					</li>

					@if($authenticatedUser->role->isAbove(TypeRoleEnum::ADMIN))
						<li class="pc-item">
							<a href="{{ route('logs.index') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ti ti-history"></i>
						</span>
								<span class="pc-mtext">{{__("Journaux")}}</span>
							</a>
						</li>
					@endif

					@if($authenticatedUser->role->isAbove(TypeRoleEnum::SUPER_ADMIN))
						<li class="pc-item">
							<a href="{{ route('faqs.index') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ph-duotone ph-circle-wavy-question"></i>
						</span>
								<span class="pc-mtext">{{__("FAQs")}}</span>
							</a>
						</li>

						<li class="pc-item">
							<a href="{{ route('messages.index') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ph-duotone ph-messenger-logo"></i>
						</span>
								<span class="pc-mtext">{{__("Messages")}}</span>
							</a>
						</li>

						<li class="pc-item">
							<a href="{{ route('cgu.show') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ph-duotone ph-newspaper-clipping"></i>
						</span>
								<span class="pc-mtext">{{__("CGU")}}</span>
							</a>
						</li>

						<li class="pc-item">
							<a href="{{ route('psc.show') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ph-duotone ph-newspaper-clipping"></i>
						</span>
								<span class="pc-mtext">{{__("PSC")}}</span>
							</a>
						</li>

						<li class="pc-item">
							<a href="{{ route('legal_notices.show') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ph-duotone ph-newspaper-clipping"></i>
						</span>
								<span class="pc-mtext">{{__("Mentions légales")}}</span>
							</a>
						</li>

						<li class="pc-item">
							<a href="{{ route('privacy_policy.show') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ph-duotone ph-newspaper-clipping"></i>
						</span>
								<span class="pc-mtext">{{__("Politique de confidentialité")}}</span>
							</a>
						</li>

						<li class="pc-item">
							<a href="{{ route('settings.index') }}" class="pc-link">
						<span class="pc-micon">
							<i class="ph-duotone ph-gear"></i>
						</span>
								<span class="pc-mtext">{{__("Paramètres")}}</span>
							</a>
						</li>
					@endif
				</ul>

				{{-- <li class="pc-item pc-caption">
	<label>Widget</label>
	<svg class="pc-icon">
		<use xlink:href="#custom-presentation-chart"></use>
	</svg>
</li>

<li class="pc-item">
	<a href="../widget/w_data.html" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-fatrows"></use>
			</svg>
		</span>
		<span class="pc-mtext">Data</span>
	</a>
</li>
<li class="pc-item">
	<a href="../widget/w_chart.html" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-presentation-chart"></use>
			</svg>
		</span>
		<span class="pc-mtext">Chart</span></a
	>
</li>
<li class="pc-item pc-caption">
	<label>UI Components</label>
	<svg class="pc-icon">
		<use xlink:href="#custom-box-1"></use>
	</svg>
</li>
<li class="pc-item">
	<a href="../elements/bc_alert.html" class="pc-link" target="_blank"
	><span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-box-1"></use>
			</svg> </span
		><span class="pc-mtext">Components</span></a
	>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link"
	><span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-mouse-circle"></use>
			</svg> </span
		><span class="pc-mtext">Icons</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../elements/icon-feather.html">Feather</a></li>
		<li class="pc-item"><a class="pc-link" href="../elements/icon-fontawesome.html">Font Awesome 5</a></li>
		<li class="pc-item"><a class="pc-link" href="../elements/icon-material.html">Material</a></li>
		<li class="pc-item"><a class="pc-link" href="../elements/icon-tabler.html">Tabler</a></li>
		<li class="pc-item"><a class="pc-link" href="../elements/icon-phosphor.html">Phosphor</a></li>
		<li class="pc-item"><a class="pc-link" href="../elements/icon-custom.html">Custom</a></li>
	</ul>
</li>

<li class="pc-item pc-caption">
	<label>Forms</label>
	<svg class="pc-icon">
		<use xlink:href="#custom-element-plus"></use>
	</svg>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-element-plus"></use>
			</svg>
		</span>
		<span class="pc-mtext">Forms Elements</span><span class="pc-arrow"><i
				data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../forms/form_elements.html">Form Basic</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form_floating.html">Form Floating</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_basic.html">Form Options</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_input_group.html">Input Groups</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_checkbox.html">Checkbox</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_radio.html">Radio</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_switch.html">Switch</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_megaoption.html">Mega option</a></li>
	</ul>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-cpu-charge"></use>
			</svg>
		</span>
		<span class="pc-mtext">Forms Plugins</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item pc-hasmenu">
			<a class="pc-link" href="#"
			>Date<span class="pc-arrow"><i data-feather="chevron-right"></i></span
				></a>
			<ul class="pc-submenu">
				<li class="pc-item"><a class="pc-link" href="../forms/form2_datepicker.html">Datepicker</a></li>
				<li class="pc-item"><a class="pc-link" href="../forms/form2_daterangepicker.html">Date Range Picker</a>
				</li>
				<li class="pc-item"><a class="pc-link" href="../forms/form2_timepicker.html">Timepicker</a></li>
			</ul>
		</li>
		<li class="pc-item pc-hasmenu">
			<a class="pc-link" href="#"
			>Select<span class="pc-arrow"><i data-feather="chevron-right"></i></span
				></a>
			<ul class="pc-submenu">
				<li class="pc-item"><a class="pc-link" href="../forms/form2_choices.html">Choices js</a></li>
			</ul>
		</li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_recaptcha.html">Google reCaptcha</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_inputmask.html">Input Masks</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_clipboard.html">Clipboard</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_nouislider.html">Nouislider</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_switchjs.html">Bootstrap Switch</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_typeahead.html">Typeahead</a></li>
	</ul>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-text-block"></use>
			</svg>
		</span>
		<span class="pc-mtext">Text Editors</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../forms/form2_tinymce.html">Tinymce</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_quill.html">Quill</a></li>
		<li class="pc-item pc-hasmenu">
			<a class="pc-link" href="#"
			>CK editor<span class="pc-arrow"><i data-feather="chevron-right"></i></span
				></a>
			<ul class="pc-submenu">
				<li class="pc-item"><a class="pc-link" href="../forms/editor-classic.html">classic</a></li>
				<li class="pc-item"><a class="pc-link" href="../forms/editor-document.html">Document</a></li>
				<li class="pc-item"><a class="pc-link" href="../forms/editor-inline.html">Inline</a></li>
				<li class="pc-item"><a class="pc-link" href="../forms/editor-balloon.html">Balloon</a></li>
			</ul>
		</li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_markdown.html">Markdown</a></li>
	</ul>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-row-vertical"></use>
			</svg>
		</span>
		<span class="pc-mtext">Form Layouts</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../forms/form2_lay-default.html">Layouts</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_lay-multicolumn.html">Multicolumn</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_lay-actionbars.html">Actionbars</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_lay-stickyactionbars.html">Sticky Action
				bars</a></li>
	</ul>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-document-upload"></use>
			</svg>
		</span>
		<span class="pc-mtext">File upload</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../forms/file-upload.html">Dropzone</a></li>
		<li class="pc-item"><a class="pc-link" href="../forms/form2_flu-uppy.html">Uppy</a></li>
	</ul>
</li>
<li class="pc-item">
	<a href="../forms/form-validation.html" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-password-check"></use>
			</svg>
		</span>
		<span class="pc-mtext">Form Validation</span></a
	>
</li>
<li class="pc-item"
><a href="../forms/image_crop.html" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-crop"></use>
			</svg>
		</span>
		<span class="pc-mtext">Image cropper</span></a
	></li
>

<li class="pc-item pc-caption">
	<label>table</label>
	<svg class="pc-icon">
		<use xlink:href="#custom-text-align-justify-center"></use>
	</svg>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-text-align-justify-center"></use>
			</svg>
		</span>
		<span class="pc-mtext">Bootstrap Table</span><span class="pc-arrow"><i
				data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../table/tbl_bootstrap.html">Basic table</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_sizing.html">Sizing table</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_border.html">Border table</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_styling.html">Styling table</a></li>
	</ul>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-keyboard"></use>
			</svg>
		</span>
		<span class="pc-mtext">Vanilla Table</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../table/tbl_dt-simple.html">Basic initialization</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_dt-dynamic-import.html">Dynamic Import</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_dt-render-column-cells.html">Render Column
				Cells</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_dt-column-manipulation.html">Column
				Manipulation</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_dt-datetime-sorting.html">Datetime Sorting</a>
		</li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_dt-methods.html">Methods</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_dt-add-rows.html">Add Rows</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_dt-fetch-api.html">Fetch API</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_dt-filters.html">Filters</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/tbl_dt-export.html">Export</a></li>
	</ul>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-graph"></use>
			</svg>
		</span>
		<span class="pc-mtext">Data table</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../table/dt_advance.html">Advance initialization</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_styling.html">Styling</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_api.html">API</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_plugin.html">Plug-in</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_sources.html">Data sources</a></li>
	</ul>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-add-item"></use>
			</svg>
		</span>
		<span class="pc-mtext">DT extensions</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../table/dt_ext_autofill.html">Autofill</a></li>
		<li class="pc-item pc-hasmenu">
			<a href="javascript:void(0)" class="pc-link"
			>Button<span class="pc-arrow"><i data-feather="chevron-right"></i></span
				></a>
			<ul class="pc-submenu">
				<li class="pc-item"><a class="pc-link" href="../table/dt_ext_basic_buttons.html">Basic button</a></li>
				<li class="pc-item"><a class="pc-link" href="../table/dt_ext_export_buttons.html">Data export</a></li>
			</ul>
		</li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_ext_col_reorder.html">Col reorder</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_ext_fixed_columns.html">Fixed columns</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_ext_fixed_header.html">Fixed header</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_ext_key_table.html">Key table</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_ext_responsive.html">Responsive</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_ext_row_reorder.html">Row reorder</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_ext_scroller.html">Scroller</a></li>
		<li class="pc-item"><a class="pc-link" href="../table/dt_ext_select.html">Select table</a></li>
	</ul>
</li>

<li class="pc-item pc-caption">
	<label>Charts &and; Maps</label>
	<svg class="pc-icon">
		<use xlink:href="#custom-graph"></use>
	</svg>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-graph"></use>
			</svg>
		</span>
		<span class="pc-mtext">Charts</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../chart/chart-apex.html">Apex Chart</a></li>
	</ul>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-shapes"></use>
			</svg>
		</span>
		<span class="pc-mtext">Maps</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../chart/map-vector.html">Vector Maps</a></li>
	</ul>
</li>

<li class="pc-item pc-caption">
	<label>Application</label>
	<svg class="pc-icon">
		<use xlink:href="#custom-shopping-bag"></use>
	</svg>
</li>
<li class="pc-item">
	<a href="../application/calendar.html" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-calendar-1"></use>
			</svg>
		</span>
		<span class="pc-mtext">Calendar</span></a
	>
</li>
<li class="pc-item">
	<a href="../application/chat.html" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-message-2"></use>
			</svg>
		</span>
		<span class="pc-mtext">Chat</span></a
	>
</li>
<li class="pc-item">
	<a href="../application/cust_customer_list.html" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-notification-status"></use>
			</svg>
		</span>
		<span class="pc-mtext">Customer</span></a
	>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-shopping-bag"></use>
			</svg>
		</span>
		<span class="pc-mtext">E-commerce</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../application/ecom_product.html">Product</a></li>
		<li class="pc-item"><a class="pc-link" href="../application/ecom_product-details.html">Product details</a>
		</li>
		<li class="pc-item"><a class="pc-link" href="../application/ecom_product-list.html">Product List</a></li>
		<li class="pc-item"><a class="pc-link" href="../application/ecom_product-add.html">Add New Product</a></li>
		<li class="pc-item"><a class="pc-link" href="../application/ecom_checkout.html">Checkout</a></li>
	</ul>
</li>
<li class="pc-item">
	<a href="../application/file-manager.html" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-document-filter"></use>
			</svg>
		</span>
		<span class="pc-mtext">File manager</span></a
	>
</li>
<li class="pc-item">
	<a href="../application/mail.html" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-direct-inbox"></use>
			</svg>
		</span>
		<span class="pc-mtext">Mail</span></a
	>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-user-square"></use>
			</svg>
		</span>
		<span class="pc-mtext">Users</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../application/account-profile.html">Account Profile</a></li>
		<li class="pc-item"><a class="pc-link" href="../application/social-media.html">Social media</a></li>
	</ul>
</li>

<li class="pc-item pc-caption">
	<label>Pages</label>
	<svg class="pc-icon">
		<use xlink:href="#custom-flag"></use>
	</svg>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-shield"></use>
			</svg>
		</span>
		<span class="pc-mtext">Authentication</span><span class="pc-arrow"><i
				data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item pc-hasmenu">
			<a href="javascript:void(0)" class="pc-link"
			>Authentication 1<span class="pc-arrow"><i data-feather="chevron-right"></i></span
				></a>
			<ul class="pc-submenu">
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/login-v1.html">Login</a></li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/register-v1.html">Register</a>
				</li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/forgot-password-v1.html">Forgot
						Password</a></li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/check-mail-v1.html">check mail</a>
				</li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/reset-password-v1.html">reset
						password</a></li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/code-verification-v1.html">code
						verification</a></li>
			</ul>
		</li>
		<li class="pc-item pc-hasmenu">
			<a href="javascript:void(0)" class="pc-link"
			>Authentication 2<span class="pc-arrow"><i data-feather="chevron-right"></i></span
				></a>
			<ul class="pc-submenu">
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/login-v2.html">Login</a></li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/register-v2.html">Register</a>
				</li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/forgot-password-v2.html">Forgot
						password</a></li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/check-mail-v2.html">check mail</a>
				</li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/reset-password-v2.html">reset
						password</a></li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/code-verification-v2.html">code
						verification</a></li>
			</ul>
		</li>
		<li class="pc-item">
			<a href="../pages/login-v3.html" target="_blank" class="pc-link">Authentication 3</a>
		</li>
	</ul>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-flag"></use>
			</svg>
		</span>
		<span class="pc-mtext">Maintenance</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/error-404.html">Error 404</a></li>
		<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/error-500.html">Error 500</a></li>
		<li class="pc-item pc-hasmenu">
			<a href="javascript:void(0)" class="pc-link"
			>Under construction<span class="pc-arrow"><i data-feather="chevron-right"></i></span
				></a>
			<ul class="pc-submenu">
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/under-construction-v1.html">Under
						Construction 1</a></li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/under-construction-v2.html">Under
						Construction 2</a></li>
			</ul>
		</li>
		<li class="pc-item pc-hasmenu">
			<a href="javascript:void(0)" class="pc-link"
			>Coming soon<span class="pc-arrow"><i data-feather="chevron-right"></i></span
				></a>
			<ul class="pc-submenu">
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/coming-soon-v1.html">Coming soon
						1</a></li>
				<li class="pc-item"><a class="pc-link" target="_blank" href="../pages/coming-soon-v2.html">Coming soon
						2</a></li>
			</ul>
		</li>
	</ul>
</li>
<li class="pc-item"
><a href="../pages/contact-us.html" class="pc-link" target="_blank">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-24-support"></use>
			</svg>
		</span>
		<span class="pc-mtext">Contact us</span>
	</a>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-dollar-square"></use>
			</svg>
		</span>
		<span class="pc-mtext">Price</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="../pages/price-v1.html">Price 1</a></li>
		<li class="pc-item"><a class="pc-link" href="../pages/price-v2.html">Price 2</a></li>
	</ul>
</li>
<li class="pc-item"
><a href="../pages/landing.html" class="pc-link" target="_blank"
	><span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-airplane"></use>
			</svg> </span
		><span class="pc-mtext">Landing</span></a
	>
</li>

<li class="pc-item pc-caption">
	<label>Other</label>
	<svg class="pc-icon">
		<use xlink:href="#custom-notification-status"></use>
	</svg>
</li>
<li class="pc-item pc-hasmenu">
	<a href="javascript:void(0)" class="pc-link"
	><span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-level"></use>
			</svg> </span
		><span class="pc-mtext">Menu levels</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span
		></a>
	<ul class="pc-submenu">
		<li class="pc-item"><a class="pc-link" href="javascript:void(0)">Level 2.1</a></li>
		<li class="pc-item pc-hasmenu">
			<a href="javascript:void(0)" class="pc-link"
			>Level 2.2<span class="pc-arrow"><i data-feather="chevron-right"></i></span
				></a>
			<ul class="pc-submenu">
				<li class="pc-item"><a class="pc-link" href="javascript:void(0)">Level 3.1</a></li>
				<li class="pc-item"><a class="pc-link" href="javascript:void(0)">Level 3.2</a></li>
				<li class="pc-item pc-hasmenu">
					<a href="javascript:void(0)" class="pc-link"
					>Level 3.3<span class="pc-arrow"><i data-feather="chevron-right"></i></span
						></a>
					<ul class="pc-submenu">
						<li class="pc-item"><a class="pc-link" href="javascript:void(0)">Level 4.1</a></li>
						<li class="pc-item"><a class="pc-link" href="javascript:void(0)">Level 4.2</a></li>
					</ul>
				</li>
			</ul>
		</li>
		<li class="pc-item pc-hasmenu">
			<a href="javascript:void(0)" class="pc-link"
			>Level 2.3<span class="pc-arrow"><i data-feather="chevron-right"></i></span
				></a>
			<ul class="pc-submenu">
				<li class="pc-item"><a class="pc-link" href="javascript:void(0)">Level 3.1</a></li>
				<li class="pc-item"><a class="pc-link" href="javascript:void(0)">Level 3.2</a></li>
				<li class="pc-item pc-hasmenu">
					<a href="javascript:void(0)" class="pc-link"
					>Level 3.3<span class="pc-arrow"><i data-feather="chevron-right"></i></span
						></a>
					<ul class="pc-submenu">
						<li class="pc-item"><a class="pc-link" href="javascript:void(0)">Level 4.1</a></li>
						<li class="pc-item"><a class="pc-link" href="javascript:void(0)">Level 4.2</a></li>
					</ul>
				</li>
			</ul>
		</li>
	</ul>
</li>
<li class="pc-item">
	<a href="../other/sample-page.html" class="pc-link">
		<span class="pc-micon">
			<svg class="pc-icon">
				<use xlink:href="#custom-notification-status"></use>
			</svg>
		</span>
		<span class="pc-mtext">Sample page</span></a>
</li>
--}}
			</ul>
		</div>
	</div>
</nav>
