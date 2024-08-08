<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DropdownItem extends Component
{
	public ?string $route;

	public function __construct(public string $content, public string $icon, string $route)
	{
		$this->route = $route ?? 'javascript:void(0);';
	}

	public function render(): View
	{
		return view('components.dropdown-item');
	}
}
