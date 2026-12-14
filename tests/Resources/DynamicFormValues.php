<?php declare(strict_types=1);

namespace Tests\Resources;

use Flexsyscz\Forms\FormValues;
use Flexsyscz\Forms\Traits\DynamicValues;


/**
 * @property mixed $title
 * @property mixed $year
 */
class DynamicFormValues extends FormValues
{
	use DynamicValues;

	public function __construct(
		public ?string $author = null,
	) {
	}
}
