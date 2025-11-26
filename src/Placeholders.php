<?php

namespace Rdcstarr\Placeholders;

use Closure;
use Illuminate\Support\Str;
use Throwable;

class Placeholders
{
	/**
	 * Custom placeholders defined at runtime
	 */
	protected static array $customPlaceholders = [];

	/**
	 * Handlers for converting objects to strings
	 */
	protected static array $stringableHandlers = [];

	/**
	 * Parse and replace placeholders in a string with their corresponding values.
	 * Supports {{key}}, {{Key}}, and {{KEY}} formats.
	 *
	 * @param  string  $text
	 * @param  array  $placeholders
	 * @return string
	 */
	public function parse(string $text, array $placeholders = []): string
	{
		if (empty($text))
		{
			return $text;
		}

		$placeholders = array_merge(
			$this->getDefaultPlaceholders(),
			$this->getConfigPlaceholders(),
			static::$customPlaceholders,
			$placeholders
		);

		if (empty($placeholders))
		{
			return $text;
		}

		return $this->makeReplacements($text, $placeholders);
	}

	/**
	 * Make the placeholder replacements on a line.
	 * Handles Closures, stringable objects, and protects {{ }} in values.
	 *
	 * @param  string  $text
	 * @param  array  $placeholders
	 * @return string
	 */
	protected function makeReplacements(string $text, array $placeholders): string
	{
		if (empty($placeholders))
		{
			return $text;
		}

		$replacements = [];

		foreach ($placeholders as $key => $value)
		{
			if ($value instanceof Closure)
			{
				$pattern = '/<' . preg_quote((string) $key, '/') . '>(.*?)<\/' . preg_quote((string) $key, '/') . '>/s';
				$text    = preg_replace_callback($pattern, fn($matches) => $value($matches[1]), $text);
				continue;
			}

			if (is_object($value) && isset(static::$stringableHandlers[get_class($value)]))
			{
				$value = call_user_func(static::$stringableHandlers[get_class($value)], $value);
			}

			$key   = (string) $key;
			$value = (string) ($value ?? '');

			$value = str_replace('{{', '&#123;&#123;', $value);
			$value = str_replace('}}', '&#125;&#125;', $value);

			$replacements['{{' . Str::ucfirst($key) . '}}'] = Str::ucfirst($value);
			$replacements['{{' . Str::upper($key) . '}}']   = Str::upper($value);
			$replacements["{{$key}}"]                       = $value;
		}

		$result = strtr($text, $replacements);

		return str_replace(['&#123;&#123;', '&#125;&#125;'], ['{{', '}}'], $result);
	}

	/**
	 * Get default placeholders (date, time, app info).
	 * Results are cached for performance.
	 *
	 * @return array
	 */
	protected function getDefaultPlaceholders(): array
	{
		static $cache = null;

		if ($cache !== null)
		{
			return $cache;
		}

		try
		{
			$now = now();

			return $cache = [
				// Date
				'year'     => (string) $now->year,
				'month'    => (string) $now->month,
				'day'      => (string) $now->day,
				'date'     => $now->toDateString(),

				// Time
				'hour'     => (string) $now->hour,
				'minute'   => (string) $now->minute,
				'time'     => $now->format('H:i'),
				'datetime' => $now->toDateTimeString(),

				// Application
				'app_name' => (string) config('app.name', 'Laravel'),
				'app_url'  => (string) config('app.url', ''),
			];
		}
		catch (Throwable)
		{
			return $cache = [];
		}
	}

	/**
	 * Get placeholders from config file.
	 * Results are cached for performance.
	 *
	 * @return array
	 */
	protected function getConfigPlaceholders(): array
	{
		static $cache = null;

		if ($cache !== null)
		{
			return $cache;
		}

		try
		{
			return $cache = (array) config('placeholders.placeholders', []);
		}
		catch (Throwable)
		{
			return $cache = [];
		}
	}

	/**
	 * Merge multiple custom placeholders
	 *
	 * @param  array  $placeholders
	 * @return void
	 */
	public static function setCustomPlaceholders(array $placeholders): void
	{
		static::$customPlaceholders = array_merge(static::$customPlaceholders, $placeholders);
	}

	/**
	 * Add a single custom placeholder
	 *
	 * @param  string  $key
	 * @param  mixed  $value
	 * @return void
	 */
	public static function addCustomPlaceholder(string $key, mixed $value): void
	{
		static::$customPlaceholders[$key] = $value;
	}

	/**
	 * Remove all custom placeholders
	 *
	 * @return void
	 */
	public static function clearCustomPlaceholders(): void
	{
		static::$customPlaceholders = [];
	}

	/**
	 * Get all custom placeholders
	 *
	 * @return array
	 */
	public static function getCustomPlaceholders(): array
	{
		return static::$customPlaceholders;
	}

	/**
	 * Register a handler to convert objects to strings.
	 * Useful for custom value objects like Money, Date, etc.
	 *
	 * @param  string  $class
	 * @param  callable  $handler
	 * @return void
	 */
	public static function stringable(string $class, callable $handler): void
	{
		static::$stringableHandlers[$class] = $handler;
	}

	/**
	 * Get all registered stringable handlers
	 *
	 * @return array
	 */
	public static function getStringableHandlers(): array
	{
		return static::$stringableHandlers;
	}

	/**
	 * Remove all registered stringable handlers
	 *
	 * @return void
	 */
	public static function clearStringableHandlers(): void
	{
		static::$stringableHandlers = [];
	}
}
