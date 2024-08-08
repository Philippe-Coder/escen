<?php

namespace App\View\Components;

class DeleteDropdownItem extends DropdownItem
{

	public function __construct(string $route)
	{
		parent::__construct('Supprimer', 'ph-duotone ph-trash', $route);
	}
}
