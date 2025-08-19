<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
	/**
	 * Register any application services.
	 */
	public function register(): void
	{
		//
	}

	/**
	 * Bootstrap any application services.
	 */
	public function boot(): void
	{
		Collection::macro('mapChunked', function (int $size, callable $callback) {
			/** @var \Illuminate\Support\Collection $this */
			return $this->chunk($size)->flatMap(function ($chunk) use ($callback) {
				return $chunk->map($callback);
			});
		});

		DB::listen(function ($query) {
			logger()->debug('SQL', [
				'sql' => $query->sql,
				'bindings' => $query->bindings,
				'time_ms' => $query->time,
			]);
		});
	}
}
