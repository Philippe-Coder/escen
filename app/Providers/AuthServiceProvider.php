<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\{Admin, Department, ImpactFamily, Program, Title};
use App\Policies\{AdminPolicy, DepartmentPolicy, ImpactFamilyPolicy, ProgramPolicy, TitlePolicy};
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
	protected $policies = [
		Program::class => ProgramPolicy::class,
		Department::class => DepartmentPolicy::class,
		ImpactFamily::class => ImpactFamilyPolicy::class,
		Title::class => TitlePolicy::class,
		Admin::class => AdminPolicy::class,
	];

	public function boot(): void
	{
		$this->registerPolicies();
	}
}
