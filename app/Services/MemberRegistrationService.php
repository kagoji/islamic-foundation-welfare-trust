<?php

namespace App\Services;


use Exception;
use App\System;
use Illuminate\Support\Str;

use App\Model\Product\ProductMeta;
use App\Repositories\Interfaces\MemberRepositoryInterface;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;


class MemberRegistrationService{
    protected $memberRepository;

    public function __construct(MemberRepositoryInterface $memberRepository)
    {
        $this->memberRepository = $memberRepository;
    }

    
    public function createOrUpdateCaseManager($request){


        if ($request->get('password') == $request->get('confirm_password')) {
            $now=date('Y-m-d H:i:s');
            $slug=explode(' ', strtolower($request->get('name')));

            if (!empty($request->get('image_url'))) {
                $image = $request->get('image_url');
                $img_location = $image->getRealPath();
                $img_ext = $image->getClientOriginalExtension();
                $user_profile_image = \App\Admin::CaseManagerImageUpload($img_location, $request->get('email'), $img_ext);
                $user_profile_image = url('/') . '/' .$user_profile_image;
            } else {
                $user_profile_image='';
            }
            $user_insert_data=array(
                'name' => ucwords($request->get('name')),
                'name_slug' => $request->get('name'),
                'user_type' => "case_manager",
                'email' => $request->get('email'),
                'mobile_number' => $request->get('mobile_number') ?? "",
                'password' => bcrypt($request->get('password')),
                'user_profile_image' => $user_profile_image,
                'login_status' => 0,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            );
            try {
                \DB::table('users')->insert($user_insert_data);
                return ['status' => true, 'message' => 'Case Manager Created Successfully !'];
            } catch(\Exception $e) {

                return ['status' => false, 'message' => 'Something wrong !'];
            }
        } else {
            return ['status' => false, 'message' => 'Something wrong !'];
        }
    }

    public function memberRegistrationSubmitProcess($request){
        try {

            dd($request->all());
            DB::beginTransaction();

            $caseRfqInfo = new CaseRfqInfo();

            $caseInfo = CaseInfo::where('id', $request->rfq_case_id)->first();
            if ($caseInfo != null) {
                $caseRfqInfo->rfq_csm_user_id = Auth::user()->id;
                $caseRfqInfo->rfq_case_id = $request->rfq_case_id;
                $caseRfqInfo->rfq_product_id = $caseInfo->case_product_id;
                $caseRfqInfo->rfq_product_name = $caseInfo->case_product_name;
                $caseRfqInfo->rfq_product_measurement = $caseInfo->case_product_measure_unit;
                $caseRfqInfo->rfq_product_quantity = $request->rfq_product_quantity;
                $caseRfqInfo->rfq_delivery_schedule = $caseInfo->case_delivery_schedule;
                $caseRfqInfo->rfq_locked_date = $request->rfq_locked_date;
                $caseRfqInfo->rfq_shipping_address = $caseInfo->case_shipping_address;
                $caseRfqInfo->rfq_status = "live";
                $caseRfqInfo->save();

                $caseDetails = ProductMeta::where('product_model', 'case')->where('product_id',$caseInfo->id)->get();
                foreach ($caseDetails as $key => $caseDetail) {
                    $newProductMetaEntry = new ProductMeta();
                    $newProductMetaEntry->product_id = $caseRfqInfo->id;
                    $newProductMetaEntry->product_model = 'vn_rfq';
                    $newProductMetaEntry->product_meta_key = $caseDetail->product_meta_key;
                    $newProductMetaEntry->product_meta_values = $caseDetail->product_meta_values;
                    $newProductMetaEntry->product_meta_status = 1;
                    $newProductMetaEntry->save();
                }

                #Notification for all vendor
                $notification = new Notification();
                $notification->notify_user_id = -1;
                $notification->notify_sender_id = Auth::user()->id;
                $notification->notify_sender_name = Auth::user()->name;
                $notification->notify_sender_image = !empty(Auth::user()->user_profile_image) ?Auth::user()->user_profile_image:url('/assets/img/fav.png');
                $notification->notify_type = "vendor";
                $notification->notify_redirect_url = url("/vendor/rfq/live/list");
                $notification->notify_status = "unseen";
                $notification->notify_title = Auth::user()->name." added a new RFQ ".$caseRfqInfo->rfq_product_name." ".$caseRfqInfo->id;
                $notification->notify_message =Auth::user()->name." added a new RFQ ".$caseRfqInfo->rfq_product_name." ".$caseRfqInfo->id;
                $notification->notify_submitted = 0;
                $notification->save();
                \App\System::EventLogWrite('notification,Vendor RFQ Live',json_encode($notification));

                #UpdateCaseStatus

                DB::commit();
                return ['status' => true, 'message' => 'New RFQ (Request for Quotation) created successfully!'];
            } else {
                return ['status' => false, 'message' => 'Case info not found!'];
            }
        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'New RFQ (Request for Quotation) did not created!'];
        }
    }

    public function insertCustomerQuotation($request){
        try {
            DB::beginTransaction();

            $customerQuotation = new CsmSubmittedQuotation();

            $case = CaseInfo::join('case_assign_managers','case_infos.id','=','case_assign_managers.assign_case_id')
                    ->where('case_assign_managers.assign_case_manager_user_id',Auth::user()->id)
                    ->where('case_assign_managers.assign_case_id',$request->csm_qt_case_id)
                    ->select('case_infos.*','case_assign_managers.*', 'case_infos.id as case_id')
                    ->first();

            if(isset($case->case_id)){
                $customerQuotation->csm_qt_case_id = $request->csm_qt_case_id;
                $customerQuotation->csm_qt_user_id = Auth::user()->id;
                $customerQuotation->csm_qt_user_name = Auth::user()->name;
                $customerQuotation->csm_qt_cs_user_id = $case->case_cs_user_id;
                $customerQuotation->csm_qt_cs_user_name = $case->case_cs_user_name;
                $customerQuotation->csm_qt_product_id = $case->case_product_id;
                $customerQuotation->csm_qt_product_name = $case->case_product_name;
                $customerQuotation->csm_qt_product_measure_unit = $case->case_product_measure_unit;
                $customerQuotation->csm_qt_product_quantity = $case->case_product_quantity;
                $customerQuotation->csm_qt_product_unit_price = $request->csm_qt_product_unit_price;
                $customerQuotation->csm_qt_shipping_address = $case->case_shipping_address;
                $customerQuotation->csm_qt_delivery_schedule = $case->case_delivery_schedule;
                $customerQuotation->csm_qt_is_current = 1;
                $customerQuotation->csm_qt_status = "pending";
                $customerQuotation->save();

                #ProductMetas
                $productMetas = ProductMeta::where('product_id',$request->csm_qt_case_id)->where('product_model', 'case')->get();
                foreach ($productMetas as $productMeta) {
                    $vendorQuotationMeta = new ProductMeta();
                    $vendorQuotationMeta->product_id = $customerQuotation->id;
                    $vendorQuotationMeta->product_model = "csm_quotation";
                    $vendorQuotationMeta->product_meta_key = $productMeta->product_meta_key;
                    $vendorQuotationMeta->product_meta_values = $productMeta->product_meta_values;
                    $vendorQuotationMeta->product_meta_status = 1;
                    $vendorQuotationMeta->save();
                }

                #If vendor submit quotation for same rfq twice then previous vendor submitted question is current value will be 1 and Others Will be 0
                $existVendorQuotation = CsmSubmittedQuotation::where('csm_qt_case_id', $customerQuotation->csm_qt_case_id)->whereNotIn('id',[$customerQuotation->id])->update(['csm_qt_is_current'=>0]);

                 #DissCussionInsert
                $discussion = new DiscussionCsToCsm();
                $discussion->dissc_case_id = $customerQuotation->csm_qt_case_id;
                $discussion->dissc_sender_id = $customerQuotation->csm_qt_user_id;
                $discussion->dissc_message_type = 'quotation';
                $discussion->dissc_attachment_id = $customerQuotation->id;
                $discussion->dissc_message_body = "Quotation of $customerQuotation->csm_qt_product_name ";
                $discussion->save();




                //Case tracking status update
                #Update Case status
                $update = CaseInfo::where('id',$case->case_id)->update(['case_tracking_status'=>"quotation"]);

                #CaseManagerSubmitQuotationMail
                dispatch((new CaseManagerQuotationSubmitMailSendJob($customerQuotation,'Quotation from Case-manager'))->onQueue('mail_queue'));
                System::EventLogWrite('Mail Send : Quotation from Case-manager',json_encode($customerQuotation));

                DB::commit();
                return ['status' => true, 'message' => 'Quotation for customer submitted successfully!'];
            }else return ['status' => false, 'message' => 'Case not found!'];

        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'New customer case(quotation) did not created!'];
        }
    }

    public function workOrderGenerateForCustomer($qt_user,$case_id,$quotation_id){
        try {

            DB::beginTransaction();


            $case = $this->caseManageRepository->getCaseQuotationDetailByCaseID($case_id);

            if(isset($case->csm_qt_user_id)){

                $checkingOrder = $this->caseManageRepository->getCaseOrderDetailByCaseID($case_id);
                if(isset($checkingOrder->id)&&($checkingOrder->cswo_status !='rejected'))
                    throw new Exception('Case Order Already created');

                #WorkorderInsert
                $CustomerWorkOrder = new CustomerWorkOrder();
                $CustomerWorkOrder->cswo_case_id = $case_id;
                $CustomerWorkOrder->cswo_cs_user_id = $case->csm_qt_cs_user_id;
                $CustomerWorkOrder->cswo_cs_name = $case->csm_qt_cs_user_name;
                $CustomerWorkOrder->cswo_csm_user_id = $case->csm_qt_user_id;
                $CustomerWorkOrder->cswo_csm_name = $case->csm_qt_user_name;
                $CustomerWorkOrder->cswo_product_id = $case->csm_qt_product_id;
                $CustomerWorkOrder->cswo_product_name = $case->csm_qt_product_name;
                $CustomerWorkOrder->cswo_product_unit = $case->csm_qt_product_measure_unit;
                $CustomerWorkOrder->cswo_product_quantity = $case->csm_qt_product_quantity;
                $CustomerWorkOrder->cswo_product_unit_price = $case->csm_qt_product_unit_price;
                $CustomerWorkOrder->cswo_total_payable_amount = (float) ($case->csm_qt_product_unit_price*$case->csm_qt_product_quantity);
                $CustomerWorkOrder->cswo_discount_amount = 0;
                $CustomerWorkOrder->cswo_total_due_amount = $CustomerWorkOrder->cswo_total_payable_amount;
                $CustomerWorkOrder->cswo_total_paid_amount = 0;
                $CustomerWorkOrder->cswo_payment_status = 'due';
                $CustomerWorkOrder->cswo_total_chalan_count = 0;
                $CustomerWorkOrder->cswo_product_delivered_quantity = 0;
                $CustomerWorkOrder->cswo_shipping_address = $case->csm_qt_shipping_address;
                $CustomerWorkOrder->cswo_delivery_schedule = $case->csm_qt_delivery_schedule;
                $CustomerWorkOrder->cswo_status = 'accepted';
                $CustomerWorkOrder->save();

                #ProductMetas
                $productMetas = ProductMeta::where('product_id',$quotation_id)->where('product_model', 'csm_quotation')->get();
                foreach ($productMetas as $productMeta) {
                    $CustomerWorkOrderMeta = new ProductMeta();
                    $CustomerWorkOrderMeta->product_id = $CustomerWorkOrder->id;
                    $CustomerWorkOrderMeta->product_model = "cswo";
                    $CustomerWorkOrderMeta->product_meta_key = $productMeta->product_meta_key;
                    $CustomerWorkOrderMeta->product_meta_values = $productMeta->product_meta_values;
                    $CustomerWorkOrderMeta->product_meta_status = 1;
                    $CustomerWorkOrderMeta->save();
                }

                #If vendor submit quotation for same rfq twice then previous vendor submitted question is current value will be 1 and Others Will be 0
                $existVendorQuotation = CsmSubmittedQuotation::where('id', $quotation_id)->update(['csm_qt_status'=>'agreement']);

                 #DissCussionInsert
                $discussion = new DiscussionCsToCsm();
                $discussion->dissc_case_id = $case->csm_qt_case_id;
                $discussion->dissc_sender_id = $case->csm_qt_user_id;
                $discussion->dissc_message_type = 'order';
                $discussion->dissc_attachment_id = $CustomerWorkOrder->id;
                $discussion->dissc_message_body = "Purchase order of $case->csm_qt_product_name ";
                $discussion->save();


                #CustomerPOMailSend
                dispatch((new CasePurchaseOrderGenerateMailSendJob($CustomerWorkOrder,'Confirmation of Purchase Order!'))->onQueue('mail_queue'));
                System::EventLogWrite('Mail Send : Customer Purchase Order ',json_encode($CustomerWorkOrder));


                //Case tracking status update
                #Update Case status
                DB::commit();
                return ['status' => true, 'message' => 'Purchase Order of customer generated successfully!'];

            }else return ['status' => false, 'message' => 'Case not found!'];

        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Customer Work Order not created!'];
        }
    }

    public function chalanGenerateForCustomer($request){
        try {

            DB::beginTransaction();

            System::CustomLogWritter('temp','temp_request',json_encode($request));

            if (empty($request->file('attachment')))
                throw new Exception('Attachment missiong');

            $file_ext   = array('jpeg','jpg','png','gif','pdf');
            $attachment = $request->file('attachment');
            $attachment_ext = $attachment->getClientOriginalExtension();

            if (in_array($attachment_ext, $file_ext)) {

                $fileName = time().'.'.$attachment->extension();
                $upload_dir ='discussion/attachment/chalan/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                $attachment->move(public_path($upload_dir), $fileName);
                $fullpath = asset($upload_dir.$fileName);


                #GalleryUpload
                $document = new CaseDocumentGallery();
                $document->doc_case_id = $request->cs_chalan_case_id;
                $document->doc_upload_user_id = Auth::check() ? Auth::user()->id:-1;
                $document->doc_file_type = $attachment_ext=='pdf' ? 'pdf':'image';
                $document->doc_file_source =  'case';
                $document->doc_file_desc = 'Chalan uploaded by '.Auth::user()->name;
                $document->doc_file_path = $fullpath;
                $document->save();


            }else throw new Exception('File extension is not allowed');

            $case = CaseInfo::where('id', $request->cs_chalan_case_id)->first();
            $customerOrder = CustomerWorkOrder::where('id', $request->cs_chalan_order_id)->where('cswo_case_id', $request->cs_chalan_case_id)->first();

            //dd($customerOrder);

            if(!isset($customerOrder->id))
                throw new Exception('Customer Order Not Found');
            
            if($customerOrder->cswo_product_quantity<($customerOrder->cswo_product_delivered_quantity+$request->cs_chalan_product_quantity))
                throw new Exception('Chalan quantity exceed the limit.Please check again and try!');

            #ChalanInsert
            $customerChalan = new CustomerChalan();
            $customerChalan->cs_chalan_case_id = $case->id;
            $customerChalan->cs_chalan_order_id = $customerOrder->id;
            $customerChalan->cs_chalan_cs_user_id = $case->case_cs_user_id;
            $customerChalan->cs_chalan_csm_user_id = $customerOrder->cswo_csm_user_id;
            $customerChalan->cs_chalan_cs_name = $case->case_cs_user_name;
            $customerChalan->cs_chalan_csm_name = $customerOrder->cswo_csm_name;
            $customerChalan->cs_chalan_product_id = $case->case_product_id;
            $customerChalan->cs_chalan_product_name = $case->case_product_name;
            $customerChalan->cs_chalan_product_units = $customerOrder->	cswo_product_unit	;
            $customerChalan->cs_chalan_product_quantity = $request->cs_chalan_product_quantity;
            $customerChalan->cs_chalan_product_unit_price = $customerOrder->cswo_product_unit_price;
            $customerChalan->cs_chalan_delivery_product_price = $request->cs_chalan_product_quantity * $customerOrder->cswo_product_unit_price;
            $customerChalan->cs_chalan_description = $request->cs_chalan_description;
            $customerChalan->cs_chalan_shipping_address = $case->case_shipping_address;
            $customerChalan->chalan_attachment_id = $document->id ? $document->id : 0;
            $customerChalan->cs_chalan_status = 'delivered';
            $customerChalan->created_at = date('Y-m-d H:i:s',strtotime($request->chalan_created_at));
            $customerChalan->save();

            #DissCussionInsert
            $discussion = new DiscussionCsToCsm();
            $discussion->dissc_case_id = $customerChalan->cs_chalan_case_id;
            $discussion->dissc_sender_id = Auth::user()->id;
            $discussion->dissc_message_type = 'chalan';
            $discussion->dissc_attachment_id = $customerChalan->id;
            $discussion->dissc_message_body = "Chalan added of Order $customerChalan->cs_chalan_product_name ";
            $discussion->save();

            //case tracking status update
            $case->case_tracking_status = "delivery";
            $case->save();

            //customer order tracking status update
            $customerOrder->cswo_status = "delivering";
            $customerOrder->cswo_total_chalan_count = $customerOrder->cswo_total_chalan_count+1;
            $customerOrder->cswo_product_delivered_quantity = $customerOrder->cswo_product_delivered_quantity+$request->cs_chalan_product_quantity;
            $customerOrder->save();

            #CustomerChalan
            dispatch((new CaseChalanGenerateMailSendJob($customerChalan,'Delivery Chalan'))->onQueue('mail_queue'));
            System::EventLogWrite('Mail Send : Customer Delivery Chalan',json_encode($customerChalan));

            DB::commit();
            return ['status' => true, 'message' => 'Chalan created successfully!'];


        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function inserChalan($request)
    {
        try {
            DB::beginTransaction();

            $case = CaseInfo::where('id', $request->cs_chalan_case_id)->first();
            $customerOrder = CustomerWorkOrder::where('cswo_case_id', $case->id)->where('cswo_csm_user_id', Auth::user()->id)->first();

            $chalanDoc = new CaseDocumentGallery();

            if ($request->file('doc_file_path')) {
                $file = $request->file('doc_file_path');
                $path = '/chalan/';
                $fileName = time().'.'.$file->getClientOriginalName();
                $file->move(public_path($path), $fileName);

                $chalanDoc->doc_case_id = $case->id;
                $chalanDoc->doc_upload_user_id  = Auth::user()->id;
                $chalanDoc->doc_file_type = "image";
                $chalanDoc->doc_file_path = $path.$fileName;
                $chalanDoc->save();
            }


            $customerChalan = new CustomerChalan();

            $customerChalan->cs_chalan_case_id = $case->id;
            $customerChalan->cs_chalan_order_id = 1;
            $customerChalan->cs_chalan_cs_user_id = $case->case_cs_user_id;
            $customerChalan->cs_chalan_csm_user_id = Auth::user()->id;
            $customerChalan->cs_chalan_cs_name = $case->case_cs_user_name;
            $customerChalan->cs_chalan_csm_name = Auth::user()->name;
            $customerChalan->cs_chalan_product_id = $case->case_product_id;
            $customerChalan->cs_chalan_product_name = $case->case_product_name;
            $customerChalan->cs_chalan_product_units = $customerOrder->	cswo_product_unit	;
            $customerChalan->cs_chalan_product_quantity = $customerOrder->cswo_product_quantity;
            $customerChalan->cs_chalan_product_unit_price = $customerOrder->cswo_product_unit_price;
            $customerChalan->cs_chalan_delivery_product_price = $customerOrder->cswo_product_quantity * $customerOrder->cswo_product_unit_price;
            $customerChalan->cs_chalan_description = $request->cs_chalan_description;
            $customerChalan->cs_chalan_shipping_address = $case->case_shipping_address;
            $customerChalan->chalan_attachment_id = $chalanDoc->id ? $chalanDoc->id : 0;
            $customerChalan->save();

            //case tracking status update
            $case->case_tracking_status = "delivery";
            $case->save();

            //customer order tracking status update
            $customerOrder->cswo_status = "delivering";
            $customerOrder->save();

            DB::commit();
            return ['status' => true, 'message' => 'Chalan created successfully!'];

        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Chalan did not created!'];
        }
    }

    public function workOrderGenerateForVendor($qt_user,$case_id,$quotation_id){
        try {

            DB::beginTransaction();


            $rfq = $this->caseManageRepository->getRFQDetailByCaseAndQuotationID($case_id,$quotation_id);


            if(isset($rfq->vn_qt_case_id)){

                $checkingOrder = $this->caseManageRepository->getRFQOrderDetailByParticipateID($rfq->vn_qt_rfq_id);

                if(isset($checkingOrder->id)&&($checkingOrder->vnwo_status !='rejected'))
                    throw new Exception('RFQ Order Already created');

                #WorkorderInsert
                $VendorWorkOrder = new VendorWorkOrder();
                $VendorWorkOrder->vnwo_case_id = $case_id;
                $VendorWorkOrder->vnwo_rfq_id = $rfq->vn_qt_rfq_id;
                $VendorWorkOrder->vnwo_vn_user_id = $rfq->vn_qt_vn_user_id;
                $VendorWorkOrder->vnwo_vn_name = $rfq->vn_qt_vn_name;
                $VendorWorkOrder->vnwo_csm_user_id = $rfq->vn_qt_csm_user_id;
                $VendorWorkOrder->vnwo_csm_name = $rfq->vn_qt_csm_name;
                $VendorWorkOrder->vnwo_product_id = $rfq->vn_qt_product_id;
                $VendorWorkOrder->vnwo_product_name = $rfq->vn_qt_product_name;
                $VendorWorkOrder->vnwo_product_units = $rfq->vn_qt_product_units;
                $VendorWorkOrder->vnwo_product_quantity = $rfq->vn_qt_product_quantity;
                $VendorWorkOrder->vnwo_product_unit_price = $rfq->vn_qt_product_unit_price;
                $VendorWorkOrder->vnwo_total_payable_amount = (float) ($rfq->vn_qt_product_unit_price*$rfq->vn_qt_delivered_quantity);
                $VendorWorkOrder->vnwo_discount_amount = 0;
                $VendorWorkOrder->vnwo_total_due_amount = $VendorWorkOrder->vnwo_total_payable_amount;
                $VendorWorkOrder->vnwo_total_paid_amount = 0;
                $VendorWorkOrder->vnwo_payment_status = 'due';
                $VendorWorkOrder->vnwo_total_chalan_count = 0;
                $VendorWorkOrder->vnwo_discount_rate = 0;
                $VendorWorkOrder->vnwo_product_delivered_quantity = 0;
                $VendorWorkOrder->vnwo_product_ordered_quantity = $rfq->vn_qt_delivered_quantity;
                $VendorWorkOrder->vnwo_shipping_address = $rfq->vn_qt_shipping_address;
                $VendorWorkOrder->vnwo_delivery_schedule = $rfq->vn_qt_delivery_schedule;
                $VendorWorkOrder->vnwo_status = 'accepted';
                $VendorWorkOrder->save();

                #ProductMetas
                $productMetas = ProductMeta::where('product_id',$quotation_id)->where('product_model', 'vn_quotation')->get();
                foreach ($productMetas as $productMeta) {
                    $VendorWorkOrderMeta = new ProductMeta();
                    $VendorWorkOrderMeta->product_id = $VendorWorkOrder->id;
                    $VendorWorkOrderMeta->product_model = "vnwo";
                    $VendorWorkOrderMeta->product_meta_key = $productMeta->product_meta_key;
                    $VendorWorkOrderMeta->product_meta_values = $productMeta->product_meta_values;
                    $VendorWorkOrderMeta->product_meta_status = 1;
                    $VendorWorkOrderMeta->save();
                }

                #If vendor submit quotation for same rfq twice then previous vendor submitted question is current value will be 1 and Others Will be 0
                $existVendorQuotation = VendorSubmittedQuotation::where('id', $quotation_id)->update(['vn_qt_status'=>'agreement']);
                $existVendorParticipate = RfqParticipateInfo::where('id', $rfq->vn_qt_rfq_id)->update(['rfq_participate_tracking_status'=>'agreement']);

                 #DissCussionInsert
                $discussion = new DiscussionCsmToVendor();
                $discussion->dissc_case_id = $rfq->vn_qt_case_id;
                $discussion->dissc_rfq_id = $rfq->vn_qt_rfq_id;
                $discussion->dissc_sender_id = Auth::user()->id;
                $discussion->dissc_message_type = 'order';
                $discussion->dissc_attachment_id = $VendorWorkOrder->id;
                $discussion->dissc_message_body = "Purchase order of $rfq->vn_qt_product_name ";
                $discussion->save();


                //Case tracking status update
                #Update Case status
                DB::commit();
                return ['status' => true, 'message' => 'Purchase Order of vendor generated successfully!'];

            }else return ['status' => false, 'message' => 'RFQ not found!'];

        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function chalanGenerateForVendor($request){
        try {

            DB::beginTransaction();

            System::CustomLogWritter('temp','temp_request',json_encode($request));

            if (empty($request->file('attachment')))
                throw new Exception('Attachment missiong');

            $file_ext   = array('jpeg','jpg','png','gif','pdf');
            $attachment = $request->file('attachment');
            $attachment_ext = $attachment->getClientOriginalExtension();

            if(in_array($attachment_ext, $file_ext)) {

                $fileName = time().'.'.$attachment->extension();
                $upload_dir ='discussion/attachment/chalan/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                $attachment->move(public_path($upload_dir), $fileName);
                $fullpath = asset($upload_dir.$fileName);


                #GalleryUpload
                $document = new CaseDocumentGallery();
                $document->doc_case_id = $request->vn_chalan_case_id;
                $document->doc_rfq_id = $request->vn_chalan_rfq_id;
                $document->doc_upload_user_id = Auth::check() ? Auth::user()->id:-1;
                $document->doc_file_type = $attachment_ext=='pdf' ? 'pdf':'image';
                $document->doc_file_source =  'rfq';
                $document->doc_file_desc = 'Chalan uploaded by '.Auth::user()->name;
                $document->doc_file_path = $fullpath;
                $document->save();


            }else return redirect()->back()->with('errormessage', 'File extension is not allowed');


            $vendorOrder = VendorWorkOrder::where('id', $request->vn_chalan_order_id)->where('vnwo_case_id', $request->vn_chalan_case_id)->first();

            //dd($customerOrder);

            if(!isset($vendorOrder->id))
                throw new Exception('Vendor Order Not Found');

            #ChalanInsert
            $vendorChalan = new VendorChalan();
            $vendorChalan->vn_chalan_case_id = $vendorOrder->vnwo_case_id;
            $vendorChalan->vn_chalan_rfq_id = $vendorOrder->vnwo_rfq_id;
            $vendorChalan->vn_chalan_order_id = $vendorOrder->id;
            $vendorChalan->vn_chalan_vn_user_id = $vendorOrder->vnwo_vn_user_id;
            $vendorChalan->vn_chalan_csm_user_id = $vendorOrder->vnwo_csm_user_id;
            $vendorChalan->vn_chalan_vn_name = $vendorOrder->vnwo_vn_name;
            $vendorChalan->vn_chalan_csm_name = $vendorOrder->vnwo_csm_name;
            $vendorChalan->vn_chalan_product_id = $vendorOrder->vnwo_product_id;
            $vendorChalan->vn_chalan_product_name = $vendorOrder->vnwo_product_name;
            $vendorChalan->vn_chalan_product_units = $vendorOrder->vnwo_product_units;
            $vendorChalan->vn_chalan_product_quantity = $request->vn_chalan_product_quantity;
            $vendorChalan->vn_chalan_product_unit_price = $vendorOrder->vnwo_product_unit_price;
            $vendorChalan->vn_chalan_delivery_product_price = $request->vn_chalan_product_quantity * $vendorOrder->vnwo_product_unit_price;
            $vendorChalan->vn_chalan_description = $request->vn_chalan_description;
            $vendorChalan->vn_chalan_shipping_address = $vendorOrder->vnwo_shipping_address;
            $vendorChalan->chalan_attachment_id = $document->id ? $document->id : 0;
            $vendorChalan->vn_chalan_status = 'delivered';
            $vendorChalan->created_at = date('Y-m-d H:i:s',strtotime($request->chalan_created_at));
            $vendorChalan->save();

            #DissCussionInsert
            $discussion = new DiscussionCsmToVendor();
            $discussion->dissc_case_id = $vendorChalan->vn_chalan_case_id;
            $discussion->dissc_rfq_id = $vendorChalan->vn_chalan_rfq_id;
            $discussion->dissc_sender_id = Auth::user()->id;
            $discussion->dissc_message_type = 'chalan';
            $discussion->dissc_attachment_id = $vendorChalan->id;
            $discussion->dissc_message_body = "Chalan added of Order $vendorChalan->vn_chalan_product_name ";
            $discussion->save();

            //RFQ tracking status update
            RfqParticipateInfo::where('id',$vendorOrder->vnwo_rfq_id)->update(['rfq_participate_tracking_status'=>'delivery']);

            //Vendor order tracking status update
            $vendorOrder->vnwo_status = "delivering";
            $vendorOrder->vnwo_total_chalan_count = $vendorOrder->vnwo_total_chalan_count+1;
            $vendorOrder->vnwo_product_delivered_quantity = $vendorOrder->vnwo_product_delivered_quantity+$request->vn_chalan_product_quantity;
            $vendorOrder->save();

            DB::commit();
            return ['status' => true, 'message' => 'Chalan created successfully!'];


        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Vendor Chalan not created!'];
        }
    }

    public function customerOrderPaymentInsert($request){
        try {

            DB::beginTransaction();

            System::CustomLogWritter('temp','temp_request',json_encode($request));

            $customerOrder = CustomerWorkOrder::where('id', $request->cs_pay_order_id)->first();

            if(!isset($customerOrder->id))
                throw new Exception('Customer Order Not Found');
            
            if($customerOrder->cswo_total_payable_amount<$customerOrder->cswo_total_paid_amount+$request->cs_pay_tran_amount)
                throw new Exception('Payment amount exceed the limit.Please check again and try!');

            #CustomerPayment
            $csPayment = new CustomerPayment();
            $csPayment->cs_pay_case_id = $customerOrder->cswo_case_id;
            $csPayment->cs_pay_order_id = $request->cs_pay_order_id;
            $csPayment->cs_pay_cs_user_id = $customerOrder->cswo_cs_user_id;
            $csPayment->cs_pay_csm_user_id = $customerOrder->cswo_csm_user_id;
            $csPayment->cs_pay_cs_name = $customerOrder->cswo_cs_name;
            $csPayment->cs_pay_csm_name = $customerOrder->cswo_csm_name;
            $csPayment->cs_pay_method = $request->cs_pay_method;
            $csPayment->cs_pay_before_due_amount = $customerOrder->cswo_total_due_amount;
            $csPayment->cs_pay_tran_amount = $request->cs_pay_tran_amount;
            $csPayment->cs_pay_after_due_amount = $customerOrder->cswo_total_due_amount-$request->cs_pay_tran_amount;
            $csPayment->cs_pay_description = $request->cs_pay_description;
            $csPayment->cs_pay_status = 'paid';
            $csPayment->created_at = date('Y-m-d H:i:s',strtotime($request->payment_created_at));
            $csPayment->save();

            #DissCussionInsert
            $discussion = new DiscussionCsToCsm();
            $discussion->dissc_case_id = $customerOrder->cswo_case_id;
            $discussion->dissc_sender_id = Auth::user()->id;
            $discussion->dissc_sender_image = Auth::user()->user_profile_image;
            $discussion->dissc_message_type = 'text';
            $discussion->dissc_attachment_id = 0;
            $discussion->dissc_message_body = "$customerOrder->cswo_cs_name paid BDT ".(float)$csPayment->cs_pay_tran_amount." as Order payment on ".date('d F Y',strtotime($csPayment->created_at))." by ".Str::ucfirst($csPayment->cs_pay_method).". Order Balance is BDT $csPayment->cs_pay_after_due_amount. Thanks.";
            $discussion->save();

            //Customer order Payment update
            $customerOrder->cswo_total_due_amount = $customerOrder->cswo_total_due_amount-$request->cs_pay_tran_amount;
            $customerOrder->cswo_total_paid_amount = $customerOrder->cswo_total_paid_amount+$request->cs_pay_tran_amount;

            if($customerOrder->cswo_total_paid_amount>=$customerOrder->cswo_total_payable_amount)
                $customerOrder->cswo_payment_status = 'paid';
            $customerOrder->save();


            #CustomerPayment
            dispatch((new CaseOrderPaymentMailSendJob($csPayment,'Confirmation of Payment!'))->onQueue('mail_queue'));
            System::EventLogWrite('Mail Send : Customer Confirmation of Payment!',json_encode($csPayment));

            DB::commit();
            return ['status' => true, 'message' => 'Payment successfully!'];


        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Customer payment not added!'];
        }
    }

    public function vendorOrderPaymentInsert($request){
        try {

            DB::beginTransaction();

            $vendorOrder = VendorWorkOrder::where('id', $request->vn_pay_order_id)->first();

            if(!isset($vendorOrder->id))
                throw new Exception('Vendor Order Not Found');

            #VendorPayment
            $vnPayment = new VendorPayment();
            $vnPayment->vn_pay_case_id = $vendorOrder->vnwo_case_id;
            $vnPayment->vn_pay_rfq_id = $vendorOrder->vnwo_rfq_id;
            $vnPayment->vn_pay_order_id = $request->vn_pay_order_id;
            $vnPayment->vn_pay_vn_user_id = $vendorOrder->vnwo_vn_user_id;
            $vnPayment->vn_pay_csm_user_id = $vendorOrder->vnwo_csm_user_id;
            $vnPayment->vn_pay_vn_name = $vendorOrder->vnwo_vn_name;
            $vnPayment->vn_pay_csm_name = $vendorOrder->vnwo_csm_name;
            $vnPayment->vn_pay_method = $request->vn_pay_method;
            $vnPayment->vn_pay_before_due_amount = $vendorOrder->vnwo_total_due_amount;
            $vnPayment->vn_pay_tran_amount = $request->vn_pay_tran_amount;
            $vnPayment->vn_pay_after_due_amount = $vendorOrder->vnwo_total_due_amount-$request->vn_pay_tran_amount;
            $vnPayment->vn_pay_description = $request->vn_pay_description;
            $vnPayment->vn_pay_status = 'paid';
            $vnPayment->created_at = date('Y-m-d H:i:s',strtotime($request->payment_created_at));
            $vnPayment->save();

            #DissCussionInsert
            $discussion = new DiscussionCsmToVendor();
            $discussion->dissc_case_id = $vendorOrder->vnwo_case_id;
            $discussion->dissc_rfq_id = $vendorOrder->vnwo_rfq_id;
            $discussion->dissc_sender_id = Auth::user()->id;
            $discussion->dissc_sender_image = Auth::user()->user_profile_image;
            $discussion->dissc_message_type = 'text';
            $discussion->dissc_attachment_id = 0;
            $discussion->dissc_message_body = "$vendorOrder->vnwo_vn_name is paid BDT ".(float)$vnPayment->vn_pay_tran_amount." as Order payment on ".date('d F Y',strtotime($vnPayment->created_at))." by ".Str::ucfirst($vnPayment->vn_pay_method).". Order Balance is BDT $vnPayment->vn_pay_after_due_amount. Thanks.";
            $discussion->save();

            //Customer order Payment update
            $vendorOrder->vnwo_total_due_amount = $vendorOrder->vnwo_total_due_amount-$request->vn_pay_tran_amount;
            $vendorOrder->vnwo_total_paid_amount = $vendorOrder->vnwo_total_paid_amount+$request->vn_pay_tran_amount;

            if($vendorOrder->vnwo_total_paid_amount>=$vendorOrder->vnwo_total_payable_amount)
                $vendorOrder->vnwo_payment_status = 'paid';

            $vendorOrder->save();

            DB::commit();
            return ['status' => true, 'message' => 'Payment successfully!'];


        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Customer payment not added!'];
        }
    }
}
