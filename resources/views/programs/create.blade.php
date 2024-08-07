@extends('base', [
	'title' => 'Ajouter un programme',
	'page_name' => 'Ajouter un programme',
	'breadcrumbs' => [
		'Programmes',
		'Ajouter'
	]
])

@section('content')
	<div class="card">
		<form action="{{ route('programs.store') }}" method="post">
			<div class="card-header text-end">
				<button class="btn btn-primary">
					Enregistrer
				</button>
			</div>
			<div class="card-body">
				@csrf
				<div class="form-group">
					<x-forms.label content="Nom du programme" for="name"/>
					<input class="form-control" name="name" id="name" placeholder="Nom du programme"
								 value="{{ old('name', $program->name) }}">
					<x-forms.error key="name"/>
				</div>

				<div class="form-group">
					<x-forms.label content="Thème du programme" for="theme"/>
					<input class="form-control" name="theme" id="theme" placeholder="Thème du programme"
								 value="{{ old('theme', $program->theme) }}">
					<x-forms.error key="theme"/>
				</div>

				<div class="form-group">
					<x-forms.label content="Type du programme" for="type"/>
					<select class="form-control" id="type">
						<option> Programme ordinaire</option>
						<option> Programme extraordinaire</option>
					</select>
					<x-forms.error key="type"/>
				</div>
			</div>
			<div class="card-footer text-end">
				<button class="btn btn-primary">
					Enregistrer
				</button>
			</div>
		</form>
	</div>
@endsection
