<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMemberWorkingExperienceHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member_working_experience_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('exp_member_id');
            $table->string('exp_member_name');
            $table->enum('exp_member_type',['khatib', 'imam', 'muazzin']);
            $table->dateTime('exp_member_start_at');
            $table->dateTime('exp_member_end_at')->nullable();
            $table->integer('exp_is_current')->default(0);
            $table->string('exp_mosque_name');
            $table->string('exp_member_division');
            $table->bigInteger('exp_member_division_id');
            $table->string('exp_member_district');
            $table->bigInteger('exp_member_district_id');
            $table->string('exp_member_upazilla');
            $table->bigInteger('exp_member_upazilla_id');
            $table->string('exp_member_union');
            $table->bigInteger('exp_member_union_id');
            $table->string('exp_member_thana');
            $table->string('exp_member_post_office');
            $table->string('exp_member_village');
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
        Schema::dropIfExists('member_working_experience_histories');
    }
}
