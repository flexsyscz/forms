<?php

declare(strict_types=1);

namespace Flexsyscz\Forms\Traits;

use Flexsyscz\Forms\Controls\Address\AddressContainer;


trait Address
{
	/**
	 * @param string[]|null $countries
	 */
	public function addAddress(string $name, ?array $countries = null): AddressContainer
	{
		$address = new AddressContainer($name, $countries);
		$this->addComponent($address, $name);

		return $address;
	}
}
