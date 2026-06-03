<?php

use Illuminate\Support\Facades\Facade;

return array(

	'name' => env('APP_NAME', 'Laravel'),

	'env' => env('APP_ENV', 'production'),

	'debug' => (bool) env('APP_DEBUG', false),

	'url' => env('APP_URL', 'http://localhost'),

	'asset_url' => env('ASSET_URL'),

	'app_verify' => true,

	/*
	|--------------------------------------------------------------------------
	| Timezone
	|--------------------------------------------------------------------------
	*/

	'timezone' => 'Africa/Brazzaville',

	/*
	|--------------------------------------------------------------------------
	| Locale Configuration
	|--------------------------------------------------------------------------
	*/

	'locale' => env('DEFAULT_LANGUAGE', 'fr'),

	'fallback_locale' => env('FALLBACK_LANGUAGE', 'fr'),

	/*
	|--------------------------------------------------------------------------
	| Faker Locale
	|--------------------------------------------------------------------------
	*/

	'faker_locale' => 'fr_FR',

	/*
	|--------------------------------------------------------------------------
	| Encryption Key
	|--------------------------------------------------------------------------
	*/

	'key' => env('APP_KEY'),

	'cipher' => 'AES-256-CBC',

	/*
	|--------------------------------------------------------------------------
	| Maintenance Mode
	|--------------------------------------------------------------------------
	*/

	'maintenance' => array(
		'driver' => 'file',
	),

	/*
	|--------------------------------------------------------------------------
	| Providers
	|--------------------------------------------------------------------------
	*/

	'providers' => array(

		Illuminate\Auth\AuthServiceProvider::class,
		Illuminate\Broadcasting\BroadcastServiceProvider::class,
		Illuminate\Bus\BusServiceProvider::class,
		Illuminate\Cache\CacheServiceProvider::class,
		Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class,
		Illuminate\Cookie\CookieServiceProvider::class,
		Illuminate\Database\DatabaseServiceProvider::class,
		Illuminate\Encryption\EncryptionServiceProvider::class,
		Illuminate\Filesystem\FilesystemServiceProvider::class,
		Illuminate\Foundation\Providers\FoundationServiceProvider::class,
		Illuminate\Hashing\HashServiceProvider::class,
		Illuminate\Mail\MailServiceProvider::class,
		Illuminate\Notifications\NotificationServiceProvider::class,
		Illuminate\Pagination\PaginationServiceProvider::class,
		Illuminate\Pipeline\PipelineServiceProvider::class,
		Illuminate\Queue\QueueServiceProvider::class,
		Illuminate\Redis\RedisServiceProvider::class,
		Illuminate\Auth\Passwords\PasswordResetServiceProvider::class,
		Illuminate\Session\SessionServiceProvider::class,
		Illuminate\Translation\TranslationServiceProvider::class,
		Illuminate\Validation\ValidationServiceProvider::class,
		Illuminate\View\ViewServiceProvider::class,

		Laravel\Sanctum\SanctumServiceProvider::class,

		App\Providers\AppServiceProvider::class,
		App\Providers\AuthServiceProvider::class,
		App\Providers\EventServiceProvider::class,
		App\Providers\RouteServiceProvider::class,
		App\Providers\CookieConsentServiceProvider::class,
		Mews\Purifier\PurifierServiceProvider::class,
	),

	/*
	|--------------------------------------------------------------------------
	| Aliases
	|--------------------------------------------------------------------------
	*/

	'aliases' => Facade::defaultAliases()->merge(array(
		'Purifier' => Mews\Purifier\Facades\Purifier::class,
	))->toArray(),

);