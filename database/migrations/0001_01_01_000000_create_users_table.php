<?php

use App\Models\User;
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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->integer('points')->default(0);            
            $table->rememberToken();
            $table->timestamps();
        });

        User::create([
            "name" => "Admin",
            "email" => "admin@teszt.com",
            "password" => Hash::make("admin123")
        ]);

        User::create([
            "name" => "Teszt1",
            "email" => "teszt@teszt.com",
            "password" => Hash::make("teszt123")
        ]);



    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
      
    }
};
