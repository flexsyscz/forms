<?php
declare(strict_types=1);

namespace Flexsyscz\Forms;

use Nextras\Dbal\Utils\DateTimeImmutable;


class FormValues
{
	public static function toDateTime(string $value, ?string $format = null): DateTimeImmutable
	{
		// "!" resets the fields missing in the value (time of the date only format) instead of using the current time
		$formats = $format ? [$format] : [
			'!j. n. Y',
			'!j. n. Y H:i',
			'!j. n. Y H:i:s',
		];

		foreach ($formats as $item) {
			$dateTime = DateTimeImmutable::createFromFormat($item, $value);
			if ($dateTime && !self::hasParseWarnings()) {
				return new DateTimeImmutable($dateTime->format('Y-m-d H:i:s'));
			}
		}

		throw new InvalidArgumentException(sprintf('Cannot create instance from value %s.', $value));
	}


	/**
	 * Warnings of the last parsing, e.g. an overflowing date like 31. 2. which would be moved to March.
	 */
	private static function hasParseWarnings(): bool
	{
		$errors = DateTimeImmutable::getLastErrors();

		// PHP 8.2+ returns false when there are no warnings or errors
		return $errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0);
	}
}
