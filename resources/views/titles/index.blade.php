@extends('base', [
    'title' => __('Liste des titres'),
    'breadcrumbs' => [__('Titres'), __('Liste')],
    'page_name' => __('Liste des titres'),
])

@section('content')

    <div class="card">
        <div class="card-header text-end">
            <button data-pc-animate="blur" type="button" class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#title-show-modal">
                @lang('Ajouter')
            </button>
            <button data-pc-animate="blur" type="button" class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#animateModal">
                @lang('Ajouter un titre')
            </button>
        </div>
        <div class="card-body">
            <div class="dt-responsive">
                <table id="data-table" class="table table-striped table-bordered nowrap">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('Nom') }}</th>
                            <th>{{ __('Nombre de détenteurs') }}</th>
                            <th>{{ __('Date de création') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($titles as $key => $title)
                            <tr>
                                <td class="text-wrap">{{ ++$key }}</td>
                                <td class="text-wrap">{{ $title->name }}</td>
                                <td>{{ $title->holders_count . ' ' . __($title->validated_count <= 1 ? __('Détenteur') : __('Détenteurs')) }}
                                </td>
                                <td class="text-wrap">{{ formatDateBasedOnLocale($title->created_at) }}</td>
                                <td class="text-center">
                                    <span id="btnGroupDrop1" type="button" class="" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="ph-duotone ph-dots-three-outline"></i>
                                    </span>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <x-show-dropdown-item route="{{ route('stars.show', $title) }}" />
                                        <x-edit-dropdown-item route="{{ route('stars.edit', $title) }}" />
                                        <x-delete-dropdown-item
                                            onclick="showDeleteModal('{{ route('stars.destroy', $title) }}')" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>{{ __('#') }}</th>
                            <th>{{ __('Nom') }}</th>
                            <th>{{ __('Nombre de détenteurs') }}</th>
                            <th>{{ __('Date de création') }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @include('titles._form')
    @include('titles._show')
@endsection


@section('script')
    @include('partials._dt-scripts')
    <script>
        const holdersRequestUrl = '{{ '' }}';
        animatePcModal('animateModal')
        animatePcModal('title-show-modal')

        const groupes = [{
                nom: "Groupe 1",
                utilisateurs: [{
                        prenom: "Jean",
                        nom: "Dupont",
                        email: "jean.dupont@example.com",
                        telephone: "0601234567"
                    },
                    {
                        prenom: "Marie",
                        nom: "Durand",
                        email: "marie.durand@example.com",
                        telephone: "0609876543"
                    }
                ]
            },
            {
                nom: "Groupe 2",
                utilisateurs: [{
                        prenom: "Paul",
                        nom: "Martin",
                        email: "paul.martin@example.com",
                        telephone: "0612345678"
                    },
                    {
                        prenom: "Lucie",
                        nom: "Bernard",
                        email: "lucie.bernard@example.com",
                        telephone: "0698765432"
                    }
                ]
            }
        ];

        function genererGroupes() {
			const accordion = document.getElementById('accordionExample');
            groupes.forEach((groupe, index) => {
				const collapseId = `collapse${index}`;
                const headingId = `heading${index}`;
				
                const groupeHtml = `
				<div class="accordion-item">
					<h2 class="accordion-header" id="${headingId}">
						<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}" aria-expanded="false" aria-controls="${collapseId}">
							${groupe.nom}
						</button>
					</h2>
					<div id="${collapseId}" class="accordion-collapse collapse" aria-labelledby="${headingId}" data-bs-parent="#accordionExample">
						<div class="accordion-body">
							<ul class="list-group">
								${groupe.utilisateurs.map(utilisateur => `
								<li class="list-group-item">
									<strong>${utilisateur.prenom} ${utilisateur.nom}</strong><br>
									Email: ${utilisateur.email}<br>
									Téléphone: ${utilisateur.telephone}
								</li>
								`).join('')}
							</ul>
						</div>
					</div>
				</div>
				`;
                accordion.innerHTML += groupeHtml;
            });
        }


        $('#title-show-modal').on('show.bs.modal', function() {
			
            genererGroupes();


            $.get(holdersRequestUrl)
                .then(response => {
                    console.log("response: ", response)
                })
                .catch(error => {
                    console.log('error: ', error)
                });
        })

		$('#title-show-modal').on('hidden.bs.modal', function() {
			document.getElementById("accordionExample").innerHTML="";
			
        })
    </script>
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection
