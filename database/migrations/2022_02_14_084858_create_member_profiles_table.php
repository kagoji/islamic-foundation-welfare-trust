<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateMemberProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member_profiles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('member_name');
            $table->enum('member_type',['khatib', 'imam', 'muazzin']);
            $table->string('member_profile_image')->nullable();
            $table->string('member_number');
            $table->date('member_registration_date');
            $table->string('member_registration_division');
            $table->bigInteger('member_registration_division_id');
            $table->string('member_registration_district');
            $table->bigInteger('member_registration_district_id');
            $table->string('member_registration_upazilla');
            $table->bigInteger('member_registration_upazilla_id');
            $table->string('member_registration_union');
            $table->bigInteger('member_registration_union_id');
            $table->string('current_work_mosque_name');
            $table->string('membership_registration_mosque_name');
            $table->string('member_nid');
            $table->string('member_mobile_number');
            $table->enum('member_social_account',['facebook', 'twitter'])->nullable();
            $table->string('member_social_account_link')->nullable();
            $table->enum('member_education_type',['kaomi', 'alia', 'general', 'hifz', 'kariyana'])->nullable();
            $table->boolean('member_is_trained_up')->default(0)->comment('0 not trained, 1 trained');
            $table->string('traning_center_name')->nullable();
            $table->string('training_team_number')->nullable();
            $table->string('training_roll_number')->nullable();
            $table->date('member_monthly_fees_start_date')->nullable();
            $table->float('member_monthly_fees_amount')->default(0);
            $table->enum('membership_status',['active', 'deactive', 'pending'])->default('active');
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
        Schema::dropIfExists('member_profiles');
    }
}
