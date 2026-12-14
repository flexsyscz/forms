Flexsys Forms
=============

[![Tests](https://github.com/flexsyscz/forms/actions/workflows/tests.yml/badge.svg)](https://github.com/flexsyscz/forms/actions/workflows/tests.yml)

Helper classes for [Nette Forms](https://doc.nette.org/forms):

- Bootstrap 5 styling of forms rendered by the default renderer
- form factory with a shared render callback
- address container and values objects for mapped form values
- parser of dates written in text inputs

See [CHANGELOG](CHANGELOG.md) for the list of changes.


Requirements
------------

- PHP 8.1 – 8.4
- `nette/forms` 3.2, `nette/application` 3.2


Installation
------------

```shell
composer require flexsyscz/forms
```


Bootstrap 5
-----------

`Bootstrap5` styles a form rendered by `DefaultFormRenderer`: labels and controls in a row, Bootstrap classes of all
controls, error messages and the first button as the primary one. Use it in `onRender`, when all the controls are added.

```php
use Flexsyscz\Forms\Renderers\Bootstrap5;

$form->addCheckbox('newsletter', 'Newsletter')
	->setOption(Bootstrap5::OptionSwitch, true);       // shown as a switch, works for checkbox lists and radio lists too

$form->addSubmit('save', 'Save');                      // the first button: btn btn-primary
$form->addSubmit('delete', 'Delete')
	->setOption(Bootstrap5::OptionButtonClass, 'btn btn-danger');
$form->addSubmit('cancel', 'Cancel');                  // the others: btn btn-outline-secondary

$form->onRender[] = new Bootstrap5;
```

Options replace the wrappers of `DefaultFormRenderer` by group and the default button classes:

```php
$form->onRender[] = new Bootstrap5([
	'controls' => ['container' => null],
	'pair' => ['container' => 'div class="mb-3"'],
	Bootstrap5::OptionButtonClass => ['primary' => 'btn btn-success', 'secondary' => 'btn btn-light'],
]);

Bootstrap5::make($form, $options); // the same as (new Bootstrap5($options))($form)
```

Classes added to a control by the application are kept, Bootstrap classes are added to them.


Form factory
------------

`FormFactory` creates `Nette\Application\UI\Form` and calls its `onRender()` before rendering, e.g. to apply the
Bootstrap styling to all forms of the application. A callback passed to `create()` replaces it.

```php
use Flexsyscz\Forms\FormFactory;
use Flexsyscz\Forms\Renderers\Bootstrap5;
use Nette\Application\UI\Form;

final class AppFormFactory extends FormFactory
{
	public function onRender(Form $form): void
	{
		Bootstrap5::make($form);
	}
}
```


Form values
-----------

`FormValues` is a base class of the objects the form values are mapped to, `$form->getValues(SignInFormValues::class)`.
The trait `DynamicValues` makes such an object accept the values of controls it does not declare, e.g. of a form whose
controls are added at runtime. Its `toArray()` returns the declared and dynamic values together, `get_object_vars()`
does not see the dynamic ones.

```php
use Flexsyscz\Forms\FormValues;
use Flexsyscz\Forms\Traits\DynamicValues;

class FilterFormValues extends FormValues
{
	use DynamicValues;
}

$values = $form->getValues(FilterFormValues::class);
$values->title;                         // null when the form has no such control
$form->setDefaults($values->toArray());
```


Dates
-----

`DateTimeParser::parse()` reads a date written in a text input as `\DateTimeImmutable` in the default timezone.
The default formats are `j. n. Y`, `j. n. Y H:i` and `j. n. Y H:i:s`, a date without time is midnight. A date that does
not exist, e.g. `31. 2. 2025`, throws `Flexsyscz\Forms\InvalidArgumentException`.

```php
use Flexsyscz\Forms\DateTimeParser;

DateTimeParser::parse('1. 2. 2025');            // 2025-02-01 00:00:00
DateTimeParser::parse('2025-02-01', '!Y-m-d');  // a custom format, "!" sets the missing fields to zero
```

For a date picker of the browser use `$form->addDate()` of Nette Forms, it returns `\DateTimeImmutable` itself.
`FormValues::toDateTime()` returning `Nextras\Dbal\Utils\DateTimeImmutable` is deprecated.


Address
-------

The trait `Address` adds `addAddress()` to a form or a container. It creates `AddressContainer` with required controls
street, street number, city, zip code and, when the countries are given, a country select. Labels and messages are
translation keys `<prefix>.<control>.label`, `<prefix>.<control>.rules.required`, `<prefix>.<control>.rules.maxLength`,
the country has `<prefix>.country.prompt` too. The prefix is the name of the container unless another is given.

```php
use Flexsyscz\Forms\Controls\Address\AddressValues;
use Flexsyscz\Forms\Traits\Address;

class OrderForm extends Nette\Application\UI\Form
{
	use Address;
}

$form = new OrderForm;
$form->addAddress('billingAddress', ['cz' => 'Czech Republic', 'sk' => 'Slovakia'], translationPrefix: 'forms.address')
	->setMappedType(AddressValues::class);   // the values of the container as AddressValues
```


Licenses
========

You may use Flexsys Forms under the terms of either the New BSD License
or the GNU General Public License (GPL) version 2 or 3.
