<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateMemberAddressMetasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member_address_metas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('meta_member_id');
            $table->string('meta_member_name');
            $table->enum('meta_member_address_key',['current_working_address', 'permanent_address', 'present_address', 'registration_working_address']);
            $table->string('meta_member_division');
            $table->bigInteger('meta_member_division_id');
            $table->string('meta_member_district');
            $table->bigInteger('meta_member_district_id');
            $table->string('meta_member_upazilla');
            $table->bigInteger('meta_member_upazilla_id');
            $table->string('meta_member_union');
            $table->bigInteger('meta_member_union_id');
            $table->string('meta_member_thana');
            $table->string('meta_member_post_office');
            $table->string('meta_member_village');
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
        Schema::dropIfExists('member_address_metas');
    }
}
