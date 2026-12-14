Changelog
=========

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
