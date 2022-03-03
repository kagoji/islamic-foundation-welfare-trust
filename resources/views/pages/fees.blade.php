<div role="tabpanel" class="tab-pane fade" id="fees" aria-labelledby="fees-tab">
    <form action="{{ url($prefix.'/member/profile/fees', $member_id) }}" class="form-horizontal form-label-left"
        method="POST">
        @csrf
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-book"></i> Fees Information</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="member_monthly_fees_start_date"
                                class="control-label col-md-4 col-sm-4 col-xs-12">Fees Payment Year</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <fieldset>
                                    <div class="control-group">
                                        <div class="controls">
                                            <div class="input-prepend input-group">
                                                <span class="add-on input-group-addon"><i
                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                <input type="text" class="form-control"
                                                    id="memberFeesYear"
                                                    name="fees_payment_year"
                                                    placeholder="Fees Payment Month">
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
                                for="last-name">Payment Method
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                <div class="radio">
                                    <label class="hover">
                                        <div class="iradio_flat-green hover" style="position: relative;">
                                            <input type="radio" class="flat" name="fees_payment_way"
                                                value="direct"
                                                style="position: absolute; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                        </div> Direct
                                    </label>
                                </div>
                                <div class="radio">
                                    <label class="hover">
                                        <div class="iradio_flat-green hover" style="position: relative;">
                                            <input type="radio" class="flat" name="member_type"
                                                value="online"
                                                style="position: absolute; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                        </div> Online
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="traning_center_name">Fees Leadger Number
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" id="traning_center_name" name="fees_leadger_number"
                                    required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                    data-parsley-id="5">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                for="traning_center_name">Member fee amount
                                <span class="required">*</span>
                            </label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" id="traning_center_name" name="fees_payment_amount"
                                    required="required"
                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                    data-parsley-id="5" placeholder="Member fee amount">
                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="member_monthly_fees_start_date"
                                class="control-label col-md-4 col-sm-4 col-xs-12">Fees Paid Date</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <fieldset>
                                    <div class="control-group">
                                        <div class="controls">
                                            <div class="input-prepend input-group">
                                                <span class="add-on input-group-addon"><i
                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                <input type="text" class="form-control" id="feesPaidDate"
                                                    name="fees_paid_date">
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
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