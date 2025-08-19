<?php

namespace App\Http\Controllers;

use App\Models\{Post, Comment, Tag, User};
use Illuminate\Support\Facades\DB;

class DemoController extends Controller
{
	public function nPlusOne()
	{
		$posts = Post::all();
		$summary = $posts->map(function (Post $post) {
			return [
				'id' => $post->id,
				'title' => $post->title,
				'comments_count' => $post->comments->count(),
				'tags' => $post->tags->pluck('name')->all(),
			];
		});
		return response()->json(['posts' => $summary]);
	}

	public function eagerLoaded()
	{
		$posts = Post::with(['comments', 'tags'])->get();
		$summary = $posts->map(function (Post $post) {
			return [
				'id' => $post->id,
				'title' => $post->title,
				'comments_count' => $post->comments->count(),
				'tags' => $post->tags->pluck('name')->all(),
			];
		});
		return response()->json(['posts' => $summary]);
	}

	public function queryLog()
	{
		DB::enableQueryLog();
		$posts = Post::withCount('comments')->orderByDesc('comments_count')->take(5)->get();
		$log = DB::getQueryLog();
		return response()->json([
			'data' => $posts,
			'queries' => $log,
		]);
	}

	public function explain()
	{
		$query = Post::with('comments')->whereNotNull('published_at')->orderByDesc('published_at');
		$sql = $query->toSql();
		$bindings = $query->getBindings();
		$driver = DB::getDriverName();
		$prefix = $driver === 'sqlite' ? 'EXPLAIN QUERY PLAN ' : 'EXPLAIN ';
		$plan = DB::select($prefix . $sql, $bindings);
		return response()->json(['driver' => $driver, 'sql' => $sql, 'bindings' => $bindings, 'plan' => $plan]);
	}

	public function macros()
	{
		$firstTen = Post::query()->limit(10)->get()->mapChunked(5, function ($post) {
			return [
				'id' => $post->id,
				'is_published' => !is_null($post->published_at),
			];
		});

		return response()->json(['mapped' => $firstTen->values()]);
	}
} 