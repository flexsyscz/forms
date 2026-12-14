<?php declare(strict_types=1);

namespace Flexsyscz\Forms;

use Nextras\Dbal\Utils\DateTimeImmutable;


/**
 * Base class of the objects the form values are mapped to.
 */
class FormValues
{
	/**
	 * @deprecated  use DateTimeParser::parse(), it returns a native \DateTimeImmutable; removed in 3.0
	 * @throws InvalidArgumentException
	 */
	public static function toDateTime(string $value, ?string $format = null): DateTimeImmutable
	{
		$dateTime = DateTimeParser::parse($value, $format ?: null);
		return new DateTimeImmutable($dateTime->format('Y-m-d H:i:s'));
	}
}
