<?php

namespace App\View\Components;

class ShowDropdownItem extends DropdownItem
{
	public function __construct(string $route)
	{
		parent::__construct('Détails', 'ph-duotone ph-eye', $route);
	}
}
