<?php

if (!function_exists('placeholders'))
{
	/**
	 * Parse and replace placeholders in text
	 *
	 * @param  string  $text
	 * @param  array  $placeholders
	 * @return string
	 */
	function placeholders(string $text, array $placeholders = []): string
	{
		return app(\Rdcstarr\Placeholders\Placeholders::class)->parse($text, $placeholders);
	}
}

if (!function_exists('set_placeholder'))
{
	/**
	 * Add custom placeholder(s)
	 *
	 * @param  string|array  $key
	 * @param  mixed  $value
	 * @return void
	 */
	function set_placeholder(string|array $key, mixed $value = ''): void
	{
		is_array($key)
			? \Rdcstarr\Placeholders\Placeholders::setCustomPlaceholders($key)
			: \Rdcstarr\Placeholders\Placeholders::addCustomPlaceholder($key, $value);
	}
}

if (!function_exists('stringable_placeholder'))
{
	/**
	 * Register a handler to convert objects to strings
	 *
	 * @param  string  $class
	 * @param  callable  $handler
	 * @return void
	 */
	function stringable_placeholder(string $class, callable $handler): void
	{
		\Rdcstarr\Placeholders\Placeholders::stringable($class, $handler);
	}
}
