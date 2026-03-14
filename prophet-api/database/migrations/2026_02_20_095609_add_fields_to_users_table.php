<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Purani table delete karke nayi banaye ga
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
                        $table->string('username')->unique()->nullable();
            $table->string('full_name')->nullable();
            $table->string('name')->nullable(); 
            
            $table->string('email')->unique();
            $table->string('phone_number')->nullable();
            $table->text('home_address')->nullable();
            
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('address')->nullable();
            $table->string('team_name_field')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};