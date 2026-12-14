<?php declare(strict_types=1);

namespace Flexsyscz\Forms;

use DateTimeImmutable;


/**
 * Parses a date and time written in a text input.
 */
final class DateTimeParser
{
	/** "!" resets the fields missing in the value (time of the date only format) instead of using the current time */
	public const DefaultFormats = [
		'!j. n. Y',
		'!j. n. Y H:i',
		'!j. n. Y H:i:s',
	];


	/**
	 * Returns the date and time in the default timezone, the first matching format wins.
	 * A date that does not exist, e.g. 31. 2., is refused instead of being moved to the next month.
	 * @param  string|null  $format  replaces the default formats; without "!" the missing fields take the current time
	 * @throws InvalidArgumentException
	 */
	public static function parse(string $value, ?string $format = null): DateTimeImmutable
	{
		foreach ($format !== null ? [$format] : self::DefaultFormats as $item) {
			$dateTime = DateTimeImmutable::createFromFormat($item, $value);
			if ($dateTime && !self::hasParseWarnings()) {
				return $dateTime;
			}
		}

		throw new InvalidArgumentException(sprintf('Cannot create instance from value %s.', $value));
	}


	private static function hasParseWarnings(): bool
	{
		$errors = DateTimeImmutable::getLastErrors();

		// PHP 8.2+ returns false when there are no warnings or errors
		return $errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0);
	}
}
