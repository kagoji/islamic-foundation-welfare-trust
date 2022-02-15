<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateMemberLoanPaymentHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member_loan_payment_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('loan_info_id');
            $table->bigInteger('loan_payment_member_id');
            $table->string('loan_payment_member_name');
            $table->string('loan_payment_leadger_number');
            $table->date('loan_payment_year');
            $table->date('loan_payment_months');
            $table->float('loan_payment_emi_amount');
            $table->enum('loan_payment_way', ['direct', 'online']);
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
        Schema::dropIfExists('member_loan_payment_histories');
    }
}
