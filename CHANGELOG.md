Changelog
=========

2.1 (2026-12-14)
----------------

**Upgrade notes**

- PHP is limited to 8.1 - 8.4.
- `Bootstrap5` renders different HTML, check custom styles of forms:
  - errors of a control are in `div.invalid-feedback.d-block`, each in its own `div`; previously the Bootstrap 4 classes `has-danger` of the pair and `form-control-feedback` were used and the messages were hidden by Bootstrap 5,
  - errors of the form are in `div.alert.alert-danger` instead of `ul.error`,
  - each item of a radio list and a checkbox list is in its own `div.form-check` instead of one `div.form-check` with items separated by `<br>`,
  - classes added to a control by the application are kept, previously they were replaced,
  - a button with the option `OptionButtonClass` gets that class also when it is the first button,
  - upload controls lost the Bootstrap 4 class `form-control-file`.

**Added**

- `DateTimeParser::parse()` returning `\DateTimeImmutable`.
- `Bootstrap5` can be used as an object: `$form->onRender[] = new Bootstrap5($options)`. Options replace any wrapper of `DefaultFormRenderer`, previously only some of them.
- `Bootstrap5` styles date and time controls (`addDate()`, `addTime()`, `addDateTime()`) and color pickers.
- `DynamicValues::toArray()` returning the declared and dynamic values, and `__unset()`.
- `addAddress()` has a new parameter `translationPrefix`.
- Added documentation, license and continuous integration.

**Changed**

- Autoloading follows PSR-4.
- Coding standard switched to DressCode, the code is only reformatted.

**Deprecated**

- `FormValues::toDateTime()`, use `DateTimeParser::parse()`. It will be removed in 3.0 together with the dependency on `nextras/dbal`.


2.0.3 (2026-12-14)
------------------

**Upgrade notes**

- `AddressContainer`: the zip code uses its own translation keys `<name>.zipCode.rules.required` and `<name>.zipCode.rules.maxLength`. Previously it used the keys of the street number, add the new keys to your translations.
- `FormValues::toDateTime()` throws `InvalidArgumentException` for a date that does not exist, e.g. `31. 2. 2025`. Previously it was moved to the next month.

**Fixed**

- `addAddress()` of the `Address` trait failed with *Class not found* since 2.0, and its parameter `$countries` was implicitly nullable (deprecated in PHP 8.4).
- `FormValues::toDateTime()` returns midnight for a date without time. Previously the time was the current time.


Older versions
--------------

See [commits](https://github.com/flexsyscz/forms/commits/v2.0.2).
