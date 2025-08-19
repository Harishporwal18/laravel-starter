<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::table('taggables', function (Blueprint $table) {
			$table->foreignId('tag_id')->after('id')->constrained()->cascadeOnDelete();
			$table->morphs('taggable');
			$table->unique(['tag_id', 'taggable_type', 'taggable_id'], 'taggable_unique');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::table('taggables', function (Blueprint $table) {
			$table->dropIndex(['taggable_type', 'taggable_id']);
			$table->dropUnique('taggable_unique');
			$table->dropMorphs('taggable');
			$table->dropConstrainedForeignId('tag_id');
		});
	}
}; 