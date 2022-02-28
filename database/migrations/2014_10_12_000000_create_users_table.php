<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::defaultStringLength(191);
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('user_name');
            $table->enum('user_type',['administrator', 'divisional-administrator', 'district-administrator']);
            $table->string('user_mobile_number');
            $table->string('user_nid');
            $table->string('user_profile_image')->nullable();
            $table->string('email')->unique();
            $table->string('assign_division')->nullable();
            $table->bigInteger('assign_division_id')->nullable();
            $table->string('assign_district')->nullable();
            $table->bigInteger('assign_district_id')->nullable();
            $table->string('created_by')->default('system');
            $table->bigInteger('created_id');
            $table->enum('user_status',['active','pending', 'deactive']);
            $table->string('password');
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
