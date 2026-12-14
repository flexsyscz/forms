<?php

declare(strict_types=1);

namespace Tests\Forms;

use Flexsyscz\Forms\FormValues;
use Flexsyscz\Forms\InvalidArgumentException;
use Nextras\Dbal\Utils\DateTimeImmutable;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/../bootstrap.php';


/**
 * @testCase
 */
class FormValuesTest extends TestCase
{
	public function testDefaultFormats(): void
	{
		$dateTime = FormValues::toDateTime('1. 2. 2025');
		Assert::type(DateTimeImmutable::class, $dateTime);
		Assert::same('2025-02-01 00:00:00', $dateTime->format('Y-m-d H:i:s'));

		Assert::same('2025-02-01 10:05:00', FormValues::toDateTime('1. 2. 2025 10:05')->format('Y-m-d H:i:s'));
		Assert::same('2025-02-01 10:05:30', FormValues::toDateTime('1. 2. 2025 10:05:30')->format('Y-m-d H:i:s'));
		Assert::same('2024-12-31 00:00:00', FormValues::toDateTime('31. 12. 2024')->format('Y-m-d H:i:s'));
	}


	public function testCustomFormat(): void
	{
		Assert::same('2025-02-01 00:00:00', FormValues::toDateTime('2025-02-01', '!Y-m-d')->format('Y-m-d H:i:s'));

		Assert::exception(
			fn() => FormValues::toDateTime('1. 2. 2025', '!Y-m-d'),
			InvalidArgumentException::class,
		);
	}


	public function testInvalidValues(): void
	{
		foreach (['', 'abc', '1. 2.', '1. 2. 2025 abc', '31. 2. 2025', '1. 13. 2025', '1. 2. 2025 25:00'] as $value) {
			Assert::exception(
				fn() => FormValues::toDateTime($value),
				InvalidArgumentException::class,
				"Cannot create instance from value $value.",
			);
		}
	}
}

(new FormValuesTest)->run();
