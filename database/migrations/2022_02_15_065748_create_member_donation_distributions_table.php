<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateMemberDonationDistributionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member_donation_distributions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('donation_member_id');
            $table->string('donation_member_name');
            $table->string('donation_member_leadger_number');
            $table->float('donation_amount');
            $table->string('donation_fiscale_year');
            $table->string('donation_description');
            $table->date('donation_date');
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
        Schema::dropIfExists('member_donation_distributions');
    }
}
