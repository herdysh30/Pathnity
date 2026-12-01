<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizers', function (Blueprint $table) {
            $table->id();
            $table->string('organization_name');
            $table->string('username')->nullable()->unique();
            $table->string('phone_number');
            $table->string('website')->nullable();
            $table->string('position');
            $table->string('tax_id')->nullable();
            $table->string('address');
            $table->text('description')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('avatar')->nullable();
            $table->tinyInteger('role')->default(1);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('organizer_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('organizer_sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('organizer_id')->nullable()->index()->constrained('organizers')->onDelete('cascade');
            $table->string('ip_address', 45)->nullable();
            $table->text('organizer_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizer_sessions');
        Schema::dropIfExists('organizer_password_reset_tokens');
        Schema::dropIfExists('organizers');
    }
};
