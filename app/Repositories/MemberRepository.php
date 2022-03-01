<?php

namespace App\Repositories;

use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Repositories\Interfaces\MemberRepositoryInterface;


class MemberRepository implements MemberRepositoryInterface
{

    public function getAllCaseManager()
    {
        return User::where('user_type','case_manager')->get();
    }

    public function getAllBlockedCaseManager()
    {
        return User::where('status','0')->get();
    }

    /**
     * Case Manger Dashboard
     */
    public function assignCasemanagerCasesCount(){

        return CaseAssignManager::where('assign_case_manager_user_id',Auth::user()->id)->count();
    }
    public function rfqCount(){

        return CaseRfqInfo::where('rfq_csm_user_id',Auth::user()->id)->where('rfq_status', 'live')->count();
    }
    public function getRecentAssignCases() {

        return CaseAssignManager::join('case_infos','case_infos.id','=','case_assign_managers.assign_case_id')
            ->where('case_assign_managers.assign_case_manager_user_id',Auth::user()->id)
            ->select('case_infos.*')
            ->orderBy('id', 'desc')
            ->latest()
            ->take(5)
            ->get();

    }
    public function getAllAssignedCases() {
        return CaseAssignManager::join('case_infos','case_infos.id','=','case_assign_managers.assign_case_id')
            ->where('case_assign_managers.assign_case_manager_user_id',Auth::user()->id)
            ->where('assign_case_manager_user_id',Auth::user()->id)
            ->select('case_infos.*')
            ->orderBy('id', 'desc')
            ->paginate(10);
    }
    public function getRecentRfqCases() {

        return CaseRfqInfo::where('rfq_csm_user_id',Auth::user()->id)->where('rfq_status', 'live')->latest()->take(5)->get();
    }

    public function getAllNewCasesList() {

        return CaseAssignManager::leftJoin('case_rfq_infos','case_assign_managers.assign_case_id','=','case_rfq_infos.rfq_case_id')
        ->join('case_infos','case_infos.id','=','case_assign_managers.assign_case_id')
        ->where('case_assign_managers.assign_case_manager_user_id',Auth::user()->id)
        ->where('case_rfq_infos.id',null)
        ->where('case_infos.case_live_status','accepted')
        ->select('case_infos.*','case_assign_managers.*')
        ->get();

    }

    public function getAllRFQList() {

        return CaseAssignManager::join('case_rfq_infos','case_assign_managers.assign_case_id','=','case_rfq_infos.rfq_case_id')
        ->where('case_assign_managers.assign_case_manager_user_id',Auth::user()->id)
        ->select('case_rfq_infos.*')
        ->orderBy('case_rfq_infos.id', 'desc')
        ->paginate(10);

    }

    public function getRFQParticipateList($rfq_id) {

        return RfqParticipateInfo::where('rfq_info_id',$rfq_id)
        ->where('rfq_participate_csm_user_id', Auth::user()->id)
        ->orderBy('rfq_participate_infos.id', 'asc')
        ->paginate(10);
    }

    public function getParticipateRFQDetails($participate_rfq_id)
    {
        return RfqParticipateInfo::join('case_rfq_infos',function($join){
            $join->on('rfq_participate_infos.rfq_info_id','=','case_rfq_infos.id');
        })
        ->where('rfq_participate_infos.id',$participate_rfq_id)
        ->select('case_rfq_infos.*','rfq_participate_infos.*','rfq_participate_infos.id as participate_rfq_id')
        ->first();
    }


    public function getAssignCaseDetails($case_id){
        return CaseAssignManager::leftJoin('case_infos','case_assign_managers.assign_case_id','=','case_infos.id')
        ->where('case_assign_managers.assign_case_manager_user_id',Auth::user()->id)
        ->where('case_assign_managers.assign_case_id',$case_id)
        ->select('case_infos.*','case_assign_managers.*', 'case_infos.id as case_id')
        ->first();
    }


    public function getCaseQuotationDetailByCaseID($case_id){
        return CaseAssignManager::leftJoin('case_infos','case_assign_managers.assign_case_id','=','case_infos.id')
        ->leftJoin('csm_submitted_quotations','case_assign_managers.assign_case_id','=','csm_submitted_quotations.csm_qt_case_id')
        ->where('case_assign_managers.assign_case_manager_user_id',Auth::user()->id)
        ->where('case_assign_managers.assign_case_id',$case_id)
        ->where('csm_submitted_quotations.csm_qt_is_current',1)
        ->where('csm_submitted_quotations.csm_qt_status','accepted')
        ->select('case_infos.*','case_assign_managers.*', 'case_infos.id as case_id','csm_submitted_quotations.*','csm_submitted_quotations.id as quotation_id')
        ->first();
    }

    public function getCaseOrderDetailByCaseID($case_id){
        return CaseAssignManager::leftJoin('case_infos','case_assign_managers.assign_case_id','=','case_infos.id')
        ->leftJoin('customer_work_orders','case_assign_managers.assign_case_id','=','customer_work_orders.cswo_case_id')
        ->where('customer_work_orders.cswo_csm_user_id',Auth::user()->id)
        ->where('customer_work_orders.cswo_case_id',$case_id)
        ->whereNotIn('customer_work_orders.cswo_status',['rejected','completed'])
        ->select('case_infos.*','case_assign_managers.*', 'case_infos.id as case_id','customer_work_orders.*','customer_work_orders.id as order_id')
        ->first();
    }

    public function getRFQOrderDetailByParticipateID($participate_rfq_id){

        return RfqParticipateInfo::leftJoin('case_rfq_infos','rfq_participate_infos.rfq_info_id','=','case_rfq_infos.id')
        ->leftJoin('vendor_work_orders','rfq_participate_infos.id','=','vendor_work_orders.vnwo_rfq_id')
        ->where('vendor_work_orders.vnwo_csm_user_id',Auth::user()->id)
        ->where('vendor_work_orders.vnwo_rfq_id',$participate_rfq_id)
        ->whereNotIn('vendor_work_orders.vnwo_status',['rejected','completed'])
        ->select('case_rfq_infos.*','rfq_participate_infos.*', 'rfq_participate_infos.id as participate_rfq_id','vendor_work_orders.*','vendor_work_orders.id as order_id')
        ->first();
    }


    public function getRFQDetailByParticipateID($participate_rfq_id){

        return RfqParticipateInfo::leftJoin('case_rfq_infos','rfq_participate_infos.rfq_info_id','=','case_rfq_infos.id')
        ->leftJoin('vendor_submitted_quotations','rfq_participate_infos.id','=','vendor_submitted_quotations.vn_qt_rfq_id')
        ->where('rfq_participate_infos.rfq_participate_csm_user_id',Auth::user()->id)
        ->where('vendor_submitted_quotations.vn_qt_rfq_id',$participate_rfq_id)
        ->where('vendor_submitted_quotations.vn_qt_is_current',1)
        ->where('vendor_submitted_quotations.vn_qt_status','accepted')
        ->select('case_rfq_infos.*','rfq_participate_infos.*', 'rfq_participate_infos.id as participate_rfq_id','vendor_submitted_quotations.*','vendor_submitted_quotations.id as quotation_id')
        ->first();
    }

    public function getRFQDetailByCaseAndQuotationID($case_id,$quotation_id){

        return RfqParticipateInfo::leftJoin('case_rfq_infos','rfq_participate_infos.rfq_info_id','=','case_rfq_infos.id')
        ->leftJoin('vendor_submitted_quotations','rfq_participate_infos.id','=','vendor_submitted_quotations.vn_qt_rfq_id')
        ->where('rfq_participate_infos.rfq_participate_case_id',$case_id)
        ->where('vendor_submitted_quotations.id',$quotation_id)
        ->where('vendor_submitted_quotations.vn_qt_is_current',1)
        ->where('vendor_submitted_quotations.vn_qt_status','accepted')
        ->select('case_rfq_infos.*','rfq_participate_infos.*', 'rfq_participate_infos.id as participate_rfq_id','vendor_submitted_quotations.*','vendor_submitted_quotations.id as quotation_id')
        ->first();
    }

    public function getCustomerOrderListByCSM() {
        return CustomerWorkOrder::where('cswo_csm_user_id',Auth::user()->id)->orderBy('customer_work_orders.id', 'desc')->paginate(10);
    }
    public function getCustomerOrderDetailsByCSM($order_id) {
        return CustomerWorkOrder::where('cswo_csm_user_id',Auth::user()->id)->where('customer_work_orders.id', $order_id)->first();
    }

    public function getVendorOrderListByCSM() {
        return VendorWorkOrder::where('vnwo_csm_user_id',Auth::user()->id)->orderBy('id', 'desc')->paginate(10);
    }
    public function getVendorOrderDetailsByCSM($order_id) {
        return VendorWorkOrder::where('vnwo_csm_user_id',Auth::user()->id)->where('id', $order_id)->first();
    }


}
