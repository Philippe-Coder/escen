<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;

class EditDropdownItem extends DropdownItem
{
	public function __construct(string $route)
	{
		parent::__construct(__('Modifier'), 'ph-duotone ph-pen-nib', $route);
	}
}
