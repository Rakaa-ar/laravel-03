<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->enum('role', ['admin', 'customer'])->default('customer')->after('email');
        $table->string('google_id')->nullable()->after('role');
        $table->string('github_id')->nullable()->after('google_id');
        $table->string('avatar')->nullable()->after('github_id');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'google_id', 'github_id', 'avatar']);
    });
}
};
