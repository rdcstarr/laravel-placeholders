<?php

return [

	/*
	|--------------------------------------------------------------------------
	| Custom Placeholders
	|--------------------------------------------------------------------------
	|
	| Define custom placeholders that will be available in all your strings.
	| Use {{placeholder_name}} syntax in your content.
	|
	| Example:
	| 'placeholders' => [
	|     'company_name' => 'My Company',
	|     'support_email' => 'support@example.com',
	|     'phone' => '+1234567890',
	| ],
	|
	| Usage:
	| "Contact us at {{support_email}} or call {{phone}}"
	| "Visit {{COMPANY_NAME}} for more info" (MY COMPANY)
	|
	| Available Formats:
	| - {{key}} - exact value (lowercase)
	| - {{Key}} - first letter uppercase
	| - {{KEY}} - all uppercase
	|
	| Security:
	| Values containing {{}} are automatically protected from being
	| interpreted as nested placeholders.
	|
	| Default Placeholders (always available):
	| Date: {{year}}, {{month}}, {{day}}, {{date}}
	| Time: {{hour}}, {{minute}}, {{time}}, {{datetime}}
	| Application: {{app_name}}, {{app_url}}
	|
	| Advanced Features:
	| - Use Closures for dynamic transformations with <tag>content</tag>
	| - Register stringable handlers for custom objects (Money, Date, etc.)
	|
	*/

	'placeholders' => [
		// Add your custom placeholders here
		// 'company_name' => env('COMPANY_NAME', 'Your Company'),
		// 'support_email' => env('SUPPORT_EMAIL', 'support@example.com'),
		// 'copyright_year' => date('Y'),
	],

];

