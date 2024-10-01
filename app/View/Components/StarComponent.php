<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StarComponent extends Component
{
	private const TEXT_WARNING = 'text-warning';

	private const HALF_STAR_WARNING_TEXT = 'half-star-alt text-warning';

	private const TEXT_MUTED = 'text-muted';

	public array $classes = [];

	public bool $hasClasses = false;

	public function __construct(public readonly ?float $count, public readonly bool $showCount = true)
	{
		if ($this->hasClasses = !is_null($count)) {
			$this->classes = [
				0 => $this->getClass(.5),
				1 => $this->getClass(1.5),
				2 => $this->getClass(2.5),
				3 => $this->getClass(3.5),
				4 => $this->getClass(4.5),
			];
		}
	}

	private function getClass(float $minValue): string
	{
		return $this->count >= $minValue ? ($this->count === $minValue ? static::HALF_STAR_WARNING_TEXT : self::TEXT_WARNING) : self::TEXT_MUTED;
	}

	public function render(): View
	{
		return view('components.star-component');
	}
}
