<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{User, Post, Comment, Tag};

class DatabaseSeeder extends Seeder
{
	/**
	 * Seed the application's database.
	 */
	public function run(): void
	{
		User::factory(5)->create();

		$tags = collect(['laravel', 'php', 'mysql', 'eloquent', 'testing'])
			->map(fn ($name) => Tag::firstOrCreate(['name' => $name]));

		User::all()->each(function (User $user) use ($tags) {
			Post::factory(5)->for($user)->create()->each(function (Post $post) use ($user, $tags) {
				// Attach tags
				$post->tags()->attach($tags->random(rand(1, 3))->pluck('id')->all());

				// Comments on post
				Comment::factory(rand(2, 5))->for($user)->create([
					'commentable_id' => $post->id,
					'commentable_type' => Post::class,
				]);
			});
		});
	}
}
