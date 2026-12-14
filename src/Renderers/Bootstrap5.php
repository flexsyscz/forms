<?php declare(strict_types=1);

namespace Flexsyscz\Forms\Renderers;

use Nette\Forms\Controls\BaseControl;
use Nette\Forms\Controls\Button;
use Nette\Forms\Controls\Checkbox;
use Nette\Forms\Controls\CheckboxList;
use Nette\Forms\Controls\ColorPicker;
use Nette\Forms\Controls\DateTimeControl;
use Nette\Forms\Controls\MultiSelectBox;
use Nette\Forms\Controls\RadioList;
use Nette\Forms\Controls\SelectBox;
use Nette\Forms\Controls\TextBase;
use Nette\Forms\Controls\UploadControl;
use Nette\Forms\Form;
use Nette\Forms\Rendering\DefaultFormRenderer;


/**
 * Styles a form rendered by DefaultFormRenderer for Bootstrap 5, a label and a control in a row.
 * Call it in onRender, when all the controls are added: `$form->onRender[] = new Bootstrap5;`
 * or `Bootstrap5::make($form)`.
 *
 * Options of a control: OptionButtonClass replaces the class of a button, OptionSwitch shows a checkbox as a switch.
 */
class Bootstrap5 implements Renderer
{
	public const OptionButtonClass = 'buttonClass';
	public const OptionSwitch = 'switch';

	public const DefaultPrimaryButtonClass = 'btn btn-primary';
	public const DefaultSecondaryButtonClass = 'btn btn-outline-secondary';

	/** wrappers of DefaultFormRenderer */
	private const Wrappers = [
		'error' => [
			'container' => 'div class="alert alert-danger"',
			'item' => 'div',
		],
		'controls' => [
			'container' => 'div class="container form-controls"',
		],
		'pair' => [
			'container' => 'div class="row mb-3"',
		],
		'label' => [
			'container' => 'div class="col-sm-3 col-form-label"',
		],
		'control' => [
			'container' => 'div class="col-sm-9"',
			'description' => 'span class="form-text"',
			// d-block: the message is shown also when it is not a sibling of the invalid input, e.g. of a checkbox inside a label
			'errorcontainer' => 'div class="invalid-feedback d-block"',
			'erroritem' => 'div',
			'.error' => 'is-invalid',
		],
		'hidden' => [
			'container' => 'div class="container form-hidden-controls"',
		],
	];


	public function __construct(
		/**
		 * Wrappers of DefaultFormRenderer by group, they replace those of this class, e.g. ['pair' => ['container' => 'div class="mb-3"']];
		 * the button classes under OptionButtonClass, keys `primary` (the first button) and `secondary` (the others).
		 * @var array<string, array<string, string|null>>
		 */
		private array $options = [],
	) {
	}


	public function __invoke(Form $form): void
	{
		$this->apply($form);
	}


	public function apply(Form $form): void
	{
		$renderer = $form->getRenderer();
		if ($renderer instanceof DefaultFormRenderer) {
			$this->applyWrappers($renderer);
		}

		$primaryButtonClass = $this->options[self::OptionButtonClass]['primary'] ?? self::DefaultPrimaryButtonClass;
		$secondaryButtonClass = $this->options[self::OptionButtonClass]['secondary'] ?? self::DefaultSecondaryButtonClass;
		$usedPrimary = false;

		foreach ($form->getControls() as $control) {
			if (!$control instanceof BaseControl) {
				continue;
			}

			if ($control instanceof Button) {
				$class = $control->getOption(self::OptionButtonClass) ?? ($usedPrimary ? $secondaryButtonClass : $primaryButtonClass);
				$control->getControlPrototype()->addClass(is_string($class) ? $class : null);
				$usedPrimary = true;

			} elseif ($control instanceof TextBase || $control instanceof UploadControl || $control instanceof DateTimeControl) {
				$control->getControlPrototype()->addClass('form-control');

			} elseif ($control instanceof ColorPicker) {
				$control->getControlPrototype()->addClass('form-control form-control-color');

			} elseif ($control instanceof SelectBox || $control instanceof MultiSelectBox) {
				$control->getControlPrototype()->addClass('form-select');

			} elseif ($control instanceof Checkbox) {
				$control->getControlPrototype()->addClass('form-check-input');
				$control->getLabelPrototype()->addClass('form-check-label');
				$control->getContainerPrototype()->setName('div')->addClass($this->getCheckClass($control));

			} elseif ($control instanceof RadioList || $control instanceof CheckboxList) {
				$control->getControlPrototype()->addClass('form-check-input');
				$control->getItemLabelPrototype()->addClass('form-check-label');
				// each item in its own div instead of separating them by <br>
				$control->getSeparatorPrototype()->setName('div')->addClass($this->getCheckClass($control));
			}
		}
	}


	/**
	 * @param  array<string, array<string, string|null>>  $options  see the constructor
	 */
	public static function make(Form $form, array $options = []): void
	{
		(new self($options))->apply($form);
	}


	private function applyWrappers(DefaultFormRenderer $renderer): void
	{
		foreach ([self::Wrappers, $this->options] as $wrappers) {
			foreach ($wrappers as $group => $items) {
				if ($group === self::OptionButtonClass) {
					continue;
				}

				foreach ($items as $key => $value) {
					$renderer->wrappers[$group][$key] = $value;
				}
			}
		}
	}


	private function getCheckClass(BaseControl $control): string
	{
		return $control->getOption(self::OptionSwitch) ? 'form-check form-switch' : 'form-check';
	}
}
