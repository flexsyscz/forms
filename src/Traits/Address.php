<?php declare(strict_types=1);

namespace Flexsyscz\Forms\Traits;

use Flexsyscz\Forms\Controls\Address\AddressContainer;
use Nette\Forms\Container;


/**
 * @phpstan-require-extends Container
 */
trait Address
{
	/**
	 * @param  array<int|string, string>|null  $countries  items of the country select, without them the select is not added
	 * @param  string|null  $translationPrefix  prefix of the translation keys, the name by default
	 */
	public function addAddress(string $name, ?array $countries = null, ?string $translationPrefix = null): AddressContainer
	{
		$address = new AddressContainer($translationPrefix ?? $name, $countries);
		$this->addComponent($address, $name);

		return $address;
	}
}
