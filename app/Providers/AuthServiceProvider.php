<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\{Admin, Department, ImpactFamily, Program, Title, Trajet};
use App\Policies\{AdminPolicy, DepartmentPolicy, ImpactFamilyPolicy, ProgramPolicy, TitlePolicy, TrajetPolicy};
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
	protected $policies = [
		Program::class => ProgramPolicy::class,
		Department::class => DepartmentPolicy::class,
		ImpactFamily::class => ImpactFamilyPolicy::class,
		Title::class => TitlePolicy::class,
		Admin::class => AdminPolicy::class,
		Trajet::class => TrajetPolicy::class,
	];

	public function boot(): void
	{
		$this->registerPolicies();
	}
}
