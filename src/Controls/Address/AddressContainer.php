<?php declare(strict_types=1);

namespace Flexsyscz\Forms\Controls\Address;

use Nette\Forms\Container;
use Nette\Forms\Form;


/**
 * Street, street number, city, zip code and optionally country. Labels and messages are translation keys
 * `<prefix>.<control>.label`, `<prefix>.<control>.rules.required` etc.
 * Call setMappedType(AddressValues::class) to get the values as AddressValues.
 */
class AddressContainer extends Container
{
	/**
	 * @param  string  $name  prefix of the translation keys
	 * @param  array<int|string, string>|null  $countries  items of the country select, without them the select is not added
	 */
	public function __construct(string $name, ?array $countries = null)
	{
		$this->addText('street', sprintf('%s.street.label', $name))
			->setRequired(sprintf('%s.street.rules.required', $name))
			->addRule(Form::MaxLength, sprintf('%s.street.rules.maxLength', $name), 160);

		$this->addText('streetNo', sprintf('%s.streetNo.label', $name))
			->setRequired(sprintf('%s.streetNo.rules.required', $name))
			->addRule(Form::MaxLength, sprintf('%s.streetNo.rules.maxLength', $name), 20);

		$this->addText('city', sprintf('%s.city.label', $name))
			->setRequired(sprintf('%s.city.rules.required', $name))
			->addRule(Form::MaxLength, sprintf('%s.city.rules.maxLength', $name), 100);

		$this->addText('zipCode', sprintf('%s.zipCode.label', $name))
			->setRequired(sprintf('%s.zipCode.rules.required', $name))
			->addRule(Form::MaxLength, sprintf('%s.zipCode.rules.maxLength', $name), 10);

		if ($countries) {
			$this->addSelect('country', sprintf('%s.country.label', $name))
				->setPrompt(sprintf('%s.country.prompt', $name))
				->setItems($countries)
				->setRequired(sprintf('%s.country.rules.required', $name));
		}
	}
}
