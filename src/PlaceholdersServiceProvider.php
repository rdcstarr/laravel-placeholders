<?php

namespace Rdcstarr\Placeholders;

use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class PlaceholdersServiceProvider extends PackageServiceProvider
{
	/*
	 * This class is a Package Service Provider
	 *
	 * More info: https://github.com/spatie/laravel-package-tools
	 */
	public function configurePackage(Package $package): void
	{
		$package
			->name('laravel-placeholders')
			->hasConfigFile()
			->hasInstallCommand(function (InstallCommand $command)
			{
				$command
					->publishConfigFile();
			});
	}

	public function packageRegistered(): void
	{
		// Register the Placeholders singleton
		$this->app->singleton(Placeholders::class, fn($app) => new Placeholders());

		// Register alias for easier access
		$this->app->alias(Placeholders::class, 'placeholders');
	}
}
