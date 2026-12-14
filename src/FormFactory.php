<?php declare(strict_types=1);

namespace Flexsyscz\Forms;

use Nette;


abstract class FormFactory
{
	/**
	 * @param  callable|null  $onRender  replaces onRender() of the factory
	 */
	public function create(?callable $onRender = null): Nette\Application\UI\Form
	{
		$form = new Nette\Application\UI\Form;
		$form->onRender[] = $onRender ?? $this->onRender(...);

		return $form;
	}


	abstract public function onRender(Nette\Application\UI\Form $form): void;
}
