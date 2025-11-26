<?php

namespace Rdcstarr\Placeholders\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string parse(string $text, array $placeholders = [])
 * @method static void setCustomPlaceholders(array $placeholders)
 * @method static void addCustomPlaceholder(string $key, mixed $value)
 * @method static void clearCustomPlaceholders()
 * @method static array getCustomPlaceholders()
 *
 * @see \Rdcstarr\Placeholders\Placeholders
 */
class Placeholders extends Facade
{
	protected static function getFacadeAccessor(): string
	{
		return \Rdcstarr\Placeholders\Placeholders::class;
	}
}
