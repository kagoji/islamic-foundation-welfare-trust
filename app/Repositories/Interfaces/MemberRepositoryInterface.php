<?php

namespace App\Repositories\Interfaces;


interface MemberRepositoryInterface
{
    public function getAllCaseManager();
    public function getAllBlockedCaseManager();

    /**
     * Case Manger Dashboard
     */
    public function assignCasemanagerCasesCount();
    public function rfqCount();
    public function getRecentAssignCases();
    public function getAllAssignedCases();
    public function getRecentRfqCases();
    public function getAllNewCasesList();
    public function getAllRFQList();
    public function getRFQParticipateList($rfq_id);
    public function getParticipateRFQDetails($participate_rfq_id);
    public function getAssignCaseDetails($case_id);
    public function getCaseQuotationDetailByCaseID($case_id);
    public function getCaseOrderDetailByCaseID($case_id);
    public function getRFQDetailByParticipateID($participate_rfq_id);
    public function getRFQDetailByCaseAndQuotationID($case_id,$quotation_id);
    public function getRFQOrderDetailByParticipateID($participate_rfq_id);
    public function getCustomerOrderListByCSM();
    public function getCustomerOrderDetailsByCSM($order_id);
    public function getVendorOrderListByCSM();
    public function getVendorOrderDetailsByCSM($order_id);



}
