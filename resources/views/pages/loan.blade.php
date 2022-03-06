<div role="tabpanel" class="tab-pane fade" id="loan" aria-labelledby="loan-tab">
    <form action="{{ url($prefix.'/member/profile/loan', $member_id) }}" class="form-horizontal form-label-left"
        method="POST">
        @csrf
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-book"></i> Loan Information</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="member_monthly_fees_start_date"
                                class="control-label col-md-4 col-sm-4 col-xs-12">Loan Start Date</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <fieldset>
                                    <div class="control-group">
                                        <div class="controls">
                                            <div class="input-prepend input-group">
                                                <span class="add-on input-group-addon"><i
                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                <input type="text" name="loan_start_date" id="loanStartDate"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="member_monthly_fees_start_date"
                                class="control-label col-md-4 col-sm-4 col-xs-12">Loan End Date</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <fieldset>
                                    <div class="control-group">
                                        <div class="controls">
                                            <div class="input-prepend input-group">
                                                <span class="add-on input-group-addon"><i
                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                <input type="text" class="form-control" id="loanEndDate"
                                                    aria-describedby="loanEndDate"
                                                    name="loan_end_date">
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="loan_fiscale_year">Fiscale Year
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                <input type="text" name="loan_fiscale_year[]" required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                    id="fiscaleStart" placeholder="Fiscale Start">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                <span class="dividor">/</span>
                                <input type="text" name="loan_fiscale_year[]" required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success" id="fiscaleEnd"
                                    placeholder="Fiscale End">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="training_roll_number">Total EMI Count
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" id="total_emi_count" name="total_emi_count"
                                    required="required" class="form-control parsley-success"
                                    data-parsley-id="5">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="training_roll_number">Loan Description
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <textarea class="form-control" name="loan_description" id="" cols="30" rows="3" placeholder="Loan description"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="loan_emi_amount">Loan EMI Amount
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" id="loan_emi_amount" name="loan_emi_amount"
                                    required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                    data-parsley-id="5">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-book"></i>Loan Histroy</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="member_monthly_fees_start_date"
                                class="control-label col-md-4 col-sm-4 col-xs-12">Loan Payment
                                Way</label>
                            <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                <div class="radio">
                                    <label class="">
                                        <div class="iradio_flat-green hover" style="position: relative;">
                                            <div class="iradio_flat-green" style="position: relative;">
                                                <input type="radio" class="flat"
                                                    name="loan_payment_way"
                                                    value="direct"
                                                    style="position: absolute; opacity: 0;">
                                                    <ins
                                                    class="iCheck-helper"
                                                    style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                            </div>
                                            <ins class="iCheck-helper"
                                                style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                        </div> Direct
                                    </label>
                                </div>
                                <div class="radio">
                                    <label class="">
                                        <div class="iradio_flat-green hover" style="position: relative;">
                                            <div class="iradio_flat-green" style="position: relative;">
                                                <input type="radio" class="flat"
                                                    name="loan_payment_way"
                                                    value="online"
                                                    style="position: absolute; opacity: 0;"><ins
                                                    class="iCheck-helper"
                                                    style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                            </div><ins class="iCheck-helper"
                                                style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                        </div> Online
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="loan_payment_leadger_number">Payment Leadger Number
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" id="loan_payment_leadger_number" name="loan_payment_leadger_number"
                                    required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                    placeholder="Fees Payment Emi Amount">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="loan_payment_emi_amount">Loan Payment Histroy Emi Amount
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" id="loan_payment_emi_amount" name="loan_payment_emi_amount"
                                    required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                    placeholder="Fees Payment Emi Amount">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <div class="ln_solid"></div>
        <div class="form-group">
            <div class="col-md-8 col-sm-8 col-xs-12 col-md-offset-3">
                <button class="btn btn-primary" type="button">Cancel</button>
                <button class="btn btn-primary" type="reset">Reset</button>
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </div>

    </form>
</div>