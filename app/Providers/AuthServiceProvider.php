<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\{Program};
use App\Policies\{ProgramPolicy};
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
	protected $policies = [
		Program::class => ProgramPolicy::class
	];

	public function boot(): void
	{
		$this->registerPolicies();
	}
}
