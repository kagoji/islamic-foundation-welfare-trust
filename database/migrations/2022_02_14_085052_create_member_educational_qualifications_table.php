<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMemberEducationalQualificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member_educational_qualifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('education_member_id');
            $table->string('education_member_name');
            $table->string('education_exam_name');
            $table->string('education_exam_board_or_university');
            $table->string('exam_passed_year');
            $table->string('exam_result');
            $table->string('created_by');
            $table->bigInteger('created_id');
            $table->string('created_district');
            $table->bigInteger('created_district_id');
            $table->softDeletes();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('member_educational_qualifications');
    }
}
