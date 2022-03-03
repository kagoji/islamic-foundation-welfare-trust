<div role="tabpanel" class="tab-pane fade" id="donation" aria-labelledby="donation-tab">
    <form action="{{ url($prefix.'/member/profile/donation', $member_id) }}" class="form-horizontal form-label-left" method="POST">
        @csrf
       
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-book"></i> Donation Information</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="training_roll_number">Donation Leadger Number
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" id="donation_member_leadger_number" name="donation_member_leadger_number"
                                    required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                    placeholder="Fees Payment Emi Amount">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="training_roll_number">Fiscale Year
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                <input type="text" name="donation_fiscale_year[]" required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                    id="fiscaleStart2" placeholder="Fiscale Start">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                <span class="dividor">/</span>
                                <input type="text" name="donation_fiscale_year[]" required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                    id="fiscaleEnd2" placeholder="Fiscale End">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="member_monthly_fees_start_date"
                                class="control-label col-md-4 col-sm-4 col-xs-12">Donation Date</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <fieldset>
                                    <div class="control-group">
                                        <div class="controls">
                                            <div class="controls">
                                                <div class="input-prepend input-group">
                                                    <span class="add-on input-group-addon"><i
                                                            class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                    <input type="text" class="form-control"
                                                        id="donationDate" name="donation_date">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="training_roll_number">Donation Amount
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" id="donation_amount" name="donation_amount"
                                    required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success"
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
                                for="training_roll_number">Donation Description
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <textarea class="form-control" name="donation_description" id="donation_description" cols="30" rows="3" placeholder="Donation description"></textarea>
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
            </div>
        </div>
    </form>
</div>