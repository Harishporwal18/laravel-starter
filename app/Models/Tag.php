<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphedByMany;

class Tag extends Model
{
	use HasFactory;

	protected $fillable = [
		'name',
	];

	public function posts(): MorphedByMany
	{
		return $this->morphedByMany(Post::class, 'taggable');
	}

	public function comments(): MorphedByMany
	{
		return $this->morphedByMany(Comment::class, 'taggable');
	}
}
