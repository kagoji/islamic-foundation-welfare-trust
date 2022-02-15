<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateMemberLoanInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member_loan_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('loan_member_id');
            $table->string('loan_member_name');
            $table->date('loan_start_date');
            $table->date('loan_end_date')->nullable();
            $table->float('total_loan_amount');
            $table->float('total_emi_count');
            $table->float('loan_emi_amount');
            $table->date('loan_fiscale_year');
            $table->string('load_description');
            $table->enum('loan_status',['paid', 'due']);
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
        Schema::dropIfExists('member_loan_infos');
    }
}
