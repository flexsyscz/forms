<?php declare(strict_types=1);

namespace Tests\Forms;

use Flexsyscz\Forms\Renderers\Bootstrap5;
use Nette\Forms\Form;
use Nette\Forms\Rendering\DefaultFormRenderer;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/../bootstrap.php';


/**
 * @testCase
 */
class Bootstrap5RendererTest extends TestCase
{
	public function testControls(): void
	{
		$form = new Form;
		$form->addText('name', 'Name')->getControlPrototype()->addClass('my-class');
		$form->addTextArea('note', 'Note');
		$form->addUpload('file', 'File');
		$form->addDate('date', 'Date');
		$form->addColor('color', 'Color');
		$form->addSelect('select', 'Select', ['a' => 'A']);
		$form->addMultiSelect('multi', 'Multi', ['a' => 'A']);
		$form->addCheckbox('agree', 'Agree');
		$form->addCheckbox('switch', 'Switch')->setOption(Bootstrap5::OptionSwitch, true);
		$form->addRadioList('radio', 'Radio', ['a' => 'A', 'b' => 'B']);
		$form->addCheckboxList('list', 'List', ['a' => 'A', 'b' => 'B'])->setOption(Bootstrap5::OptionSwitch, true);
		$form->onRender[] = new Bootstrap5;

		$html = (string) $form;
		Assert::contains('name="name" class="my-class form-control', $html);
		Assert::contains('<textarea name="note" class="form-control', $html);
		Assert::contains('name="file" class="form-control', $html);
		Assert::contains('name="date" class="form-control"', $html);
		Assert::contains('name="color" class="form-control form-control-color"', $html);
		Assert::contains('name="select" class="form-select"', $html);
		Assert::contains('class="form-select"', explode('name="multi[]"', $html)[1]);
		Assert::contains(
			'<div class="form-check"><label class="form-check-label" for="frm-agree"><input type="checkbox" name="agree" class="form-check-input"',
			$html,
		);
		Assert::contains('<div class="form-check form-switch"><label class="form-check-label" for="frm-switch">', $html);
		Assert::contains(
			'<div class="form-check"><label class="form-check-label"><input type="radio" name="radio" class="form-check-input" value="a">A</label></div>'
			. '<div class="form-check"><label class="form-check-label"><input type="radio" name="radio" class="form-check-input" value="b">B</label></div>',
			$html,
		);
		Assert::contains('<div class="form-check form-switch"><label class="form-check-label"><input type="checkbox" name="list[]"', $html);
		Assert::notContains('<br>', $html);

		Assert::same($html, (string) $form, 'rendering again adds no classes');
	}


	public function testButtons(): void
	{
		$form = new Form;
		$form->addSubmit('save', 'Save');
		$form->addSubmit('delete', 'Delete')->setOption(Bootstrap5::OptionButtonClass, 'btn btn-danger');
		$form->addButton('back', 'Back');
		Bootstrap5::make($form);

		$html = (string) $form;
		Assert::contains('name="save" class="btn btn-primary', $html);
		Assert::contains('name="delete" class="btn btn-danger', $html);
		Assert::contains('name="back" class="btn btn-outline-secondary', $html);

		$form = new Form;
		$form->addSubmit('save', 'Save')->setOption(Bootstrap5::OptionButtonClass, 'btn btn-success');
		$form->addSubmit('next', 'Next');
		$form->onRender[] = new Bootstrap5([
			Bootstrap5::OptionButtonClass => [
				'primary' => 'btn btn-dark',
				'secondary' => 'btn btn-light',
			],
		]);

		$html = (string) $form;
		Assert::contains('name="save" class="btn btn-success', $html);
		Assert::contains('name="next" class="btn btn-light', $html);
		Assert::notContains('btn-dark', $html);
	}


	public function testErrors(): void
	{
		$form = new Form;
		$name = $form->addText('name', 'Name');
		$agree = $form->addCheckbox('agree', 'Agree');
		$form->addError('Form error');
		$name->addError('First');
		$name->addError('Second');
		$agree->addError('Must agree');
		Bootstrap5::make($form);

		$html = (string) $form;
		Assert::match('%A%<div class="alert alert-danger">%A%<div>Form error</div>%A%', $html);
		Assert::contains('class="form-control text is-invalid"', $html);
		Assert::contains('<div class="invalid-feedback d-block"><div>First</div><div>Second</div></div>', $html);
		Assert::contains('<div class="invalid-feedback d-block"><div>Must agree</div></div>', $html);
		Assert::notContains('has-danger', $html);
		Assert::notContains('form-control-feedback', $html);
	}


	public function testWrapperOptions(): void
	{
		$form = new Form;
		$form->addText('name', 'Name');
		Bootstrap5::make($form, [
			'controls' => ['container' => null],
			'pair' => ['container' => 'div class="mb-3"'],
			'control' => ['description' => 'div class="form-text"'],
		]);

		$renderer = $form->getRenderer();
		Assert::type(DefaultFormRenderer::class, $renderer);
		if ($renderer instanceof DefaultFormRenderer) {
			Assert::null($renderer->wrappers['controls']['container']);
			Assert::same('div class="mb-3"', $renderer->wrappers['pair']['container']);
			Assert::same('div class="form-text"', $renderer->wrappers['control']['description']);
			Assert::same('div class="col-sm-9"', $renderer->wrappers['control']['container']);
			Assert::same('is-invalid', $renderer->wrappers['control']['.error']);
		}

		Assert::notContains('form-controls', (string) $form);
	}
}

(new Bootstrap5RendererTest)->run();
