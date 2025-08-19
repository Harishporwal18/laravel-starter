<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;

class PostCollection extends Collection
{
	public function published()
	{
		return $this->filter(function ($post) {
			return !is_null($post->published_at);
		});
	}
} 