<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->string('country_id', 2)->primary();
            $table->string('country_name')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->unsignedBigInteger('location_id')->primary();
            $table->string('street_address')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('city', 30)->nullable();
            $table->string('state_province')->nullable();
            $table->string('country_id', 2)->nullable();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')->primary();
            $table->string('department_name', 30)->nullable();
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
        });

        Schema::create('job', function (Blueprint $table) {
            $table->string('job_id', 10)->primary();
            $table->string('job_title', 35)->nullable();
            $table->unsignedBigInteger('min_salary')->nullable();
            $table->unsignedBigInteger('max_salary')->nullable();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->unsignedBigInteger('employee_id')->primary();
            $table->string('first_name', 20)->nullable();
            $table->string('last_name', 25)->nullable();
            $table->string('email', 25)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->date('hire_date')->nullable();
            $table->string('job_id', 10)->nullable();
            $table->decimal('salary', 8, 2)->nullable();
            $table->decimal('commission_pct', 2, 2)->nullable();
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
        });

        Schema::create('job_grade', function (Blueprint $table) {
            $table->string('grade_level', 2)->primary();
            $table->unsignedBigInteger('lowest_sal')->nullable();
            $table->unsignedBigInteger('highest_sal')->nullable();
        });

        Schema::create('job_history', function (Blueprint $table) {
            $table->unsignedBigInteger('employee_id');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('job_id', 10)->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->primary(['employee_id', 'start_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_history');
        Schema::dropIfExists('job_grade');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('job');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('countries');
    }
};
