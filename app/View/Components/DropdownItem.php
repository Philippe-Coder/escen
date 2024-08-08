<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DropdownItem extends Component
{
	public ?string $route;

	public ?string $onclick;

	public function __construct(public string $content, public string $icon, string $route = null, string $onclick = null)
	{
		$this->route = $route ?? 'javascript:void(0);';
		$this->onclick = $onclick;
	}

	public function render(): View
	{
		return view('components.dropdown-item');
	}
}
