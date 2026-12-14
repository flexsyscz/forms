<?php declare(strict_types=1);

namespace Flexsyscz\Forms\Traits;


/**
 * Values object accepting properties it does not declare, e.g. of a form with controls added at runtime.
 */
trait DynamicValues
{
	/** @var array<string, mixed> */
	private array $_values = [];


	public function __set(string $name, mixed $value): void
	{
		$this->_values[$name] = $value;
	}


	public function __isset(string $name): bool
	{
		return isset($this->_values[$name]);
	}


	public function __get(string $name): mixed
	{
		return $this->_values[$name] ?? null;
	}


	public function __unset(string $name): void
	{
		unset($this->_values[$name]);
	}


	/**
	 * Returns the accessible declared properties together with the dynamic ones, which get_object_vars() does not see.
	 * @return array<string, mixed>
	 */
	public function toArray(): array
	{
		$values = $this->_values;
		foreach ((new \ReflectionObject($this))->getProperties(\ReflectionProperty::IS_PUBLIC) as $property) {
			if (!$property->isStatic() && $property->isInitialized($this)) {
				$values[$property->getName()] = $property->getValue($this);
			}
		}

		return $values;
	}
}
