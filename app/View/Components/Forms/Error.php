<?php

namespace App\View\Components\Forms;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Error extends Component
{
	public function __construct(public readonly string $key)
	{
	}

	public function render(): View|Closure|string
	{
		return view('components.forms.error');
	}
}
