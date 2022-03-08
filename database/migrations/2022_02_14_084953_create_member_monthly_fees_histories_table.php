<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMemberMonthlyFeesHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member_monthly_fees_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('fees_member_id');
            $table->string('fees_member_name');
            $table->string('fees_leadger_number');
            $table->integer('fees_payment_year');
            $table->integer('fees_payment_month');
            $table->float('fees_payment_amount');
            $table->enum('fees_payment_way',['direct', 'online']);
            $table->date('fees_paid_date');
            $table->enum('fees_status',['paid', 'due'])->default('paid');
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
        Schema::dropIfExists('member_monthly_fees_histories');
    }
}
