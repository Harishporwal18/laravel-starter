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
		Schema::table('posts', function (Blueprint $table) {
			$table->foreignId('user_id')->after('id')->constrained()->cascadeOnDelete();
			$table->string('title')->after('user_id');
			$table->text('body')->after('title');
			$table->timestamp('published_at')->nullable()->after('body');
			$table->index('title');
			$table->index(['user_id', 'created_at']);
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::table('posts', function (Blueprint $table) {
			$table->dropIndex(['title']);
			$table->dropIndex(['user_id', 'created_at']);
			$table->dropColumn(['published_at', 'body', 'title']);
			$table->dropConstrainedForeignId('user_id');
		});
	}
}; 