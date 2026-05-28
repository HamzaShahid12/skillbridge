<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['client', 'freelancer', 'admin'])->default('client')->after('password');
            $table->string('avatar')->nullable()->after('role');
            $table->text('bio')->nullable()->after('avatar');
            $table->decimal('hourly_rate', 8, 2)->nullable()->after('bio');
            $table->boolean('is_active')->default(true)->after('hourly_rate');
            
            $table->index(['role', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'avatar', 'bio', 'hourly_rate', 'is_active']);
            $table->dropIndex(['role', 'is_active']);
        });
    }
};