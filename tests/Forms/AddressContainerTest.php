<?php declare(strict_types=1);

namespace Tests\Forms;

use Flexsyscz\Forms\Controls\Address\AddressContainer;
use Flexsyscz\Forms\Controls\Address\AddressValues;
use Nette;
use Nette\Forms\Controls\SelectBox;
use Nette\Forms\Controls\TextInput;
use Tester\Assert;
use Tester\TestCase;
use Tests\Resources\MyForm;

require __DIR__ . '/../bootstrap.php';


/**
 * @testCase
 */
class AddressContainerTest extends TestCase
{
	public function testControls(): void
	{
		$form = new MyForm;
		$address = $form->addAddress('billingAddress');

		Assert::type(AddressContainer::class, $address);
		Assert::same($address, $form->getComponent('billingAddress'));
		foreach (['street', 'streetNo', 'city', 'zipCode'] as $name) {
			Assert::type(TextInput::class, $address->getComponent($name));
		}

		Assert::null($address->getComponent('country', throw: false));

		$address = $form->addAddress('deliveryAddress', [
			'cs' => 'Czech Republic',
			'de' => 'Germany',
			'uk' => 'United Kingdom',
		]);

		$country = $address->getComponent('country');
		Assert::type(SelectBox::class, $country);
		if ($country instanceof SelectBox) {
			Assert::same(['cs' => 'Czech Republic', 'de' => 'Germany', 'uk' => 'United Kingdom'], $country->getItems());
			Assert::same('deliveryAddress.country.label', $country->getCaption());
			Assert::same('deliveryAddress.country.prompt', $country->getPrompt());
		}
	}


	public function testTranslationKeys(): void
	{
		$form = new MyForm;
		$address = $form->addAddress('billingAddress', ['cs' => 'Czech Republic']);

		foreach (['street' => 160, 'streetNo' => 20, 'city' => 100, 'zipCode' => 10] as $name => $maxLength) {
			$control = $address->getComponent($name);
			Assert::type(TextInput::class, $control);
			if ($control instanceof TextInput) {
				Assert::same("billingAddress.$name.label", $control->getCaption());
				Assert::same(
					["billingAddress.$name.rules.required", "billingAddress.$name.rules.maxLength"],
					array_map(fn(Nette\Forms\Rule $rule) => $rule->message, iterator_to_array($control->getRules())),
				);
				Assert::same($maxLength, $control->getControl()->getAttribute('maxlength'));
			}
		}
	}


	public function testTranslationPrefix(): void
	{
		$form = new MyForm;
		$address = $form->addAddress('billing', translationPrefix: 'forms.address');

		Assert::same($address, $form->getComponent('billing'));
		$street = $address->getComponent('street');
		Assert::type(TextInput::class, $street);
		if ($street instanceof TextInput) {
			Assert::same('forms.address.street.label', $street->getCaption());
		}
	}


	public function testMappedType(): void
	{
		$form = new MyForm;
		$address = $form->addAddress('address', ['cs' => 'Czech Republic'])
			->setMappedType(AddressValues::class)
			->setValues([
				'street' => 'Main',
				'streetNo' => '1',
				'city' => 'Prague',
				'zipCode' => '110 00',
				'country' => 'cs',
			]);

		Assert::equal(new AddressValues('Main', '1', 'Prague', '110 00', 'cs'), $address->getValues());

		$form = new MyForm;
		$address = $form->addAddress('address')->setMappedType(AddressValues::class);
		Assert::equal(new AddressValues('', '', '', ''), $address->getValues());
	}
}

(new AddressContainerTest)->run();
