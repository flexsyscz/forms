<?php declare(strict_types=1);

namespace Tests\Forms;

use DateTimeImmutable;
use Flexsyscz\Forms\DateTimeParser;
use Flexsyscz\Forms\InvalidArgumentException;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/../bootstrap.php';


/**
 * @testCase
 */
class DateTimeParserTest extends TestCase
{
	public function testDefaultFormats(): void
	{
		$dateTime = DateTimeParser::parse('1. 2. 2025');
		Assert::same(DateTimeImmutable::class, $dateTime::class);
		Assert::same('2025-02-01 00:00:00', $dateTime->format('Y-m-d H:i:s'));
		Assert::same('Europe/Prague', $dateTime->getTimezone()->getName());

		Assert::same('2025-02-01 10:05:00', DateTimeParser::parse('1. 2. 2025 10:05')->format('Y-m-d H:i:s'));
		Assert::same('2025-02-01 10:05:30', DateTimeParser::parse('1. 2. 2025 10:05:30')->format('Y-m-d H:i:s'));
		Assert::same('2024-02-29 00:00:00', DateTimeParser::parse('29. 2. 2024')->format('Y-m-d H:i:s'));
	}


	public function testCustomFormat(): void
	{
		Assert::same('2025-02-01 00:00:00', DateTimeParser::parse('2025-02-01', '!Y-m-d')->format('Y-m-d H:i:s'));
		Assert::exception(
			fn() => DateTimeParser::parse('1. 2. 2025', '!Y-m-d'),
			InvalidArgumentException::class,
		);
	}


	public function testInvalidValues(): void
	{
		foreach (['', 'abc', '1. 2.', '1. 2. 2025 abc', '31. 2. 2025', '29. 2. 2025', '1. 13. 2025', '1. 2. 2025 25:00'] as $value) {
			Assert::exception(
				fn() => DateTimeParser::parse($value),
				InvalidArgumentException::class,
				"Cannot create instance from value $value.",
			);
		}
	}
}

(new DateTimeParserTest)->run();
