<?php
// database/migrations/2024_01_01_000000_create_findit_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Users table
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('student_id')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('is_admin')->default(false);
            $table->string('profile_pic')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // For Review table
        Schema::create('for_review', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('item_name');
            $table->string('contact_details');
            $table->date('date_found');
            $table->text('description');
            $table->string('photo')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        // Found Items table
        Schema::create('found_items', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('item_name');
            $table->string('contact_details');
            $table->date('date_found');
            $table->text('description');
            $table->string('photo')->nullable();
            $table->timestamp('date_approved')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('found_items');
        Schema::dropIfExists('for_review');
        Schema::dropIfExists('users');
    }
};