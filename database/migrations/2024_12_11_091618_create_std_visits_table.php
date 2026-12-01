<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStdVisitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('std_visits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_transformation_id')->references('id')->on('std_center_transformations')->onDelete('cascade');
            $table->string('clinic_name');
            $table->string('doctor_name');
            $table->date('date');
            $table->integer('visit_type'); //1 for add consultation  2 for transformation
            $table->string('medicines')->nullable(); //if visit_type=1
            $table->text('consultation')->nullable(); //if visit_type=1
            $table->string('status')->nullable(); //if visit_type=1
            $table->string('case_follow_up_procedures')->nullable(); //if visit_type=1
            $table->string('tests_required_for_follow_up')->nullable(); //if visit_type=1
            $table->integer('next_visit')->nullable(); //if visit_type=1
            $table->date('next_visit_date')->nullable();
            $table->string('transformation_clinic_name')->nullable(); //if visit_type=2
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('std_visits');
    }
}
