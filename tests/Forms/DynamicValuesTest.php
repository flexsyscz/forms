<?php declare(strict_types=1);

namespace Tests\Forms;

use Nette\Forms\Form;
use Tester\Assert;
use Tester\TestCase;
use Tests\Resources\DynamicFormValues;

require __DIR__ . '/../bootstrap.php';


/**
 * @testCase
 */
class DynamicValuesTest extends TestCase
{
	public function testMagicProperties(): void
	{
		$values = new DynamicFormValues;
		Assert::false(isset($values->title));
		Assert::null($values->title);

		$values->title = 'Book';
		Assert::true(isset($values->title));
		Assert::same('Book', $values->title);

		unset($values->title);
		Assert::false(isset($values->title));
	}


	public function testToArray(): void
	{
		$values = new DynamicFormValues('Ann');
		$values->title = 'Book';
		$values->year = null;

		Assert::same([], array_diff_key(get_object_vars($values), ['author' => true]), 'get_object_vars() does not see the dynamic values');
		Assert::same(['title' => 'Book', 'year' => null, 'author' => 'Ann'], $values->toArray());
	}


	public function testFormValues(): void
	{
		$form = new Form;
		$form->addText('author')->setDefaultValue('Ann');
		$form->addText('title')->setDefaultValue('Book');

		// filled object instead of the class name, older phpstan-nette does not infer the type of getValues(class)
		$values = new DynamicFormValues;
		Assert::same($values, $form->getValues($values));
		Assert::same(['title' => 'Book', 'author' => 'Ann'], $values->toArray());

		$form = new Form;
		$form->addText('author');
		$form->addText('title');
		$form->setDefaults($values->toArray());
		Assert::same(['author' => 'Ann', 'title' => 'Book'], $form->getValues('array'));
	}
}

(new DynamicValuesTest)->run();
