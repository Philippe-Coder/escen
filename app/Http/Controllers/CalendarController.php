<?php

namespace App\Http\Controllers;

use App\Models\{Activity, Department, ImpactFamily, Room};
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\{Request, Response};
use Illuminate\View\View;
use stdClass;

/**
 * Contrôleur responsable de la gestion du calendrier d'activités.
 */
class CalendarController extends Controller
{
	/**
	 * Affiche la vue du calendrier avec les groupes d'activités.
	 *
	 * @return View La vue du calendrier avec les salles et les groupes d'activités.
	 */
	public function show(): View
	{
		$activityablesGroups = collect();

		// Récupère les départements et les impacts families et les formate pour l'affichage
		$activityablesGroups->add(
			Department::query()->orderBy('name')
				->get()->each(function ($item) {
					$item->type = 'department'; // Définit le type comme 'department'
					$item->name .= ' (Dep)'; // Ajoute une indication pour le type
				})
		)->add(
			ImpactFamily::query()->orderBy('name')
				->get()
				->each(function ($item) {
					$item->type = 'impact-family'; // Définit le type comme 'impact-family'
					$item->name .= app()->getLocale() === 'fr' ? ' (FI)' : ' (IF)'; // Ajoute une indication selon la locale
				})->values()
		);

		// Récupère toutes les salles pour les passer à la vue
		return view('calendar.calendar')
			->with('rooms', Room::query()->orderBy('name')->get())
			->with('activityablesGroups', $activityablesGroups);
	}

	/**
	 * Charge les activités selon les filtres fournis dans la requête.
	 *
	 * @param Request $request Les données de la requête.
	 * @return Response Les activités correspondant aux filtres.
	 */
	public function load(Request $request): Response
	{
		$activities = collect();

		// Vérifie si des filtres sont fournis
		if (
			$request->input('departments') !== null
			|| $request->input('impactFamilies') !== null
			|| $request->input('rooms') !== null
			|| $request->input('start') !== null
			|| $request->input('end') !== null
		) {
			$query = Activity::query();

			// Filtre par départements si fourni
			$query->when($request->input('departments') !== null, function (Builder $query) use ($request) {
				$query->orWhereRelation('activityables', function (Builder $query) use ($request) {
					$query->where('activityable_type', Department::class)
						->whereIn('activityable_id', $request->input('departments'));
				});
			});

			// Filtre par familles d'impact si fourni
			$query->when($request->input('impactFamilies') !== null, function (Builder $query) use ($request) {
				$query->orWhereRelation('activityables', function (Builder $query) use ($request) {
					$query->where('activityable_type', ImpactFamily::class)
						->whereIn('activityable_id', $request->input('impactFamilies'));
				});
			});

			// Filtre par salles si fourni
			$query->when($request->input('rooms') !== null, function (Builder $query) use ($request) {
				$query->orWhereIn('room_uuid', $request->collect('rooms')->toArray());
			});

			// Filtre par dates si fourni
			if ($request->input('start') !== null && $request->input('end') !== null) {
				$query->whereDate('date', '>=', $request->date('start'))
					->whereDate('date', '<=', $request->date('end'));
			} else {
				$query->when(
					$request->date('start') !== null,
					fn(Builder $builder) => $builder->whereDate('date', '>=', $request->date('start'))
				);

				$query->when(
					$request->date('end') !== null,
					fn(Builder $builder) => $builder->whereDate('date', '<=', $request->date('end'))
				);
			}

			// Exécute la requête pour récupérer les activités
			$activities = $query->get();

			// Formate les activités pour les renvoyer en réponse
			$activities = $activities->map(function (Activity $activity) {
				$object = new stdClass();
				$object->id = $activity->getAttribute('slug');

				/**
				 * @var Carbon $date
				 * @var Carbon $endDate
				 */
				$date = $activity->getAttribute('date');
				$endDate = $activity->getAttribute('end_datetime');

				// Remplit les détails de l'objet d'activité
				$object->startYear = $date->year;
				$object->startMonth = $date->month - 1; // Mois de 0 à 11 pour JavaScript
				$object->startDay = $date->day;
				$object->startHour = $date->hour;
				$object->startMinute = $date->minute;

				$object->endYear = $endDate?->year;
				$object->endMonth = $endDate?->month - 1; // Mois de 0 à 11 pour JavaScript
				$object->endDay = $endDate?->day;
				$object->endHour = $endDate?->hour;
				$object->endMinute = $endDate?->minute;

				$object->title = $activity->getAttribute('name');
				$object->description = $activity->getAttribute('content') ?? '-';
				$object->location = $activity->location?->getAttribute('name');

				// Détermine la couleur de l'événement
				$object->color = $this->getEventColor($activity->getAttribute('date'));

				// Ajoute le nom de la salle à l'emplacement si disponible
				if ($activity->getAttribute('room_uuid')) {
					if ($object->location !== null) {
						$object->location .= ', ';
					}
					$object->location .= $activity->room->getAttribute('name');
				}

				// Formate la date pour l'affichage
				$object->date = formatDatetimeBasedOnLocale($activity->getAttribute('date'));

				if ($activity->getAttribute('end_datetime')) {
					$object->date .= (' - ' . formatDatetimeBasedOnLocale($activity->getAttribute('end_datetime')));
				}

				// Définit le type d'événement
				$object->type = '';
				if ($activity->getAttribute('is_online')) {
					$object->type .= __('En ligne');
				}
				if ($activity->getAttribute('is_in_person')) {
					if ($object->type !== '') {
						$object->type .= ', ';
					}
					$object->type .= __('En présentiel');
				}

				// Ajoute les liens vers les réseaux sociaux
				$object->youtube = $activity->getAttribute('youtube');
				$object->facebook = $activity->getAttribute('facebook');
				$object->instagram = $activity->getAttribute('instagram');

				return $object;
			});
		}

		return __200(data: ['data' => $activities]);
	}

	/**
	 * Détermine la couleur d'un événement en fonction de sa date.
	 *
	 * @param Carbon $date La date de l'événement.
	 * @return string La classe de couleur pour l'événement.
	 */
	private function getEventColor(Carbon $date): string
	{
		$color = 'event-';

		// Définit la couleur en fonction de la date de l'événement
		if ($date->isToday()) {
			$color .= 'success'; // Couleur pour les événements du jour courant
		} elseif ($date->isPast()) {
			$color .= 'danger'; // Couleur pour les événements passés
		} else {
			$color .= 'primary'; // Couleur par défaut pour les événements futurs
		}

		return $color;
	}
}
