<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // ✅ user relation
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // ✅ main fields
            $table->string('name');
            $table->string('owner_name')->nullable();
            $table->string('location')->nullable();     // ✅ add because your controller uses it
            $table->integer('project_year')->nullable();   // ✅ add because your form/controller uses it

            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->default('Completed');

            // ✅ NEW DATE FIELDS
            $table->date('date_started')->nullable();
            $table->date('date_completed')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};