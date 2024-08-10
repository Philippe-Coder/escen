<?php

namespace App\View\Components;

class DeleteDropdownItem extends DropdownItem
{

	public ?string $onclick;

	public function __construct(string $onclick)
	{
		$this->onclick = $onclick;
		parent::__construct(__('Supprimer'), 'ph-duotone ph-trash', onclick: $onclick);
	}
}
