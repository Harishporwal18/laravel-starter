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
		Schema::table('comments', function (Blueprint $table) {
			$table->foreignId('user_id')->after('id')->constrained()->cascadeOnDelete();
			$table->text('body')->after('user_id');
			$table->morphs('commentable');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::table('comments', function (Blueprint $table) {
			$table->dropIndex(['commentable_type', 'commentable_id']);
			$table->dropMorphs('commentable');
			$table->dropColumn('body');
			$table->dropConstrainedForeignId('user_id');
		});
	}
}; 