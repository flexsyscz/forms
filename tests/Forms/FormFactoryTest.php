<?php declare(strict_types=1);

namespace Tests\Forms;

use Flexsyscz\Forms\FormFactory;
use Nette\Application\UI\Form;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/../bootstrap.php';


/**
 * @testCase
 */
class FormFactoryTest extends TestCase
{
	public function testOnRender(): void
	{
		$factory = new class extends FormFactory {
			/** @var Form[] */
			public array $rendered = [];


			public function onRender(Form $form): void
			{
				$this->rendered[] = $form;
			}
		};

		$form = $factory->create();
		Assert::type(Form::class, $form);
		$form->fireRenderEvents();
		Assert::same([$form], $factory->rendered);

		$custom = [];
		$form = $factory->create(function (Form $form) use (&$custom): void {
			$custom[] = $form;
		});
		$form->fireRenderEvents();
		Assert::same([$form], $custom);
		Assert::count(1, $factory->rendered, 'the callback replaces onRender() of the factory');
	}
}

(new FormFactoryTest)->run();
