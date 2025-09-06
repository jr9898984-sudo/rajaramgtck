<div class="modal fade" id="viewAllModal" tabindex="-1" role="dialog" aria-labelledby="viewAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewAllModalLabel">Employee Details</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0" style="background:#f1f5f9;">
                <div id="salarySlipRoot" class="salary-slip-wrapper p-4 p-md-5">
                    <div class="ss-header mb-4 pb-3 border-bottom">
                        <h2 class="ss-title mb-1">Salary Slip <small id="salarySlipPeriod" class="text-muted"></small></h2>
                        <p class="ss-company text-muted mb-0" id="salarySlipCompany">GreenTick HR</p>
                    </div>
                    <div class="row g-4" id="earnDedGrid">
                        <div class="col-md-6">
                            <h3 class="ss-section-title earnings">Earnings</h3>
                            <ul class="ss-list" id="earningsList"></ul>
                        </div>
                        <div class="col-md-6">
                            <h3 class="ss-section-title deductions">Deductions</h3>
                            <ul class="ss-list" id="deductionsList"></ul>
                        </div>
                    </div>
                    <div class="ss-netpay border-top mt-4 pt-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h3 class="m-0 fw-bold">Net Payable</h3>
                            <div class="ss-net-value" id="netPayValue">₹0.00</div>
                        </div>
                    </div>
                    <div class="row g-3 mt-4" id="otherInfoGrid"><!-- dynamic paragraphs --></div>
                    <div class="text-center mt-4">
                        <button class="btn btn-danger px-4" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>

                <!-- Hidden legacy placeholders to avoid breaking older scripts -->
                <div class="d-none">
                    <div id="salaryComponentGrid"></div>
                    <table class="table"><tbody id="employeeInfo"></tbody></table>
                    <table class="table"><tbody id="detailsTable"></tbody></table>
                    <div id="summaryGross"></div><div id="summaryDeductions"></div><div id="summaryNet"></div><div id="summaryPaymentDate"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* Additional small overrides if needed */
#viewAllModal .modal-dialog { max-width: 1200px; }
#viewAllModal .modal-body { max-height: calc(100vh - 140px); overflow-y:auto; }
/* Salary slip custom styles (Bootstrap based) */
#salarySlipRoot{background:#ffffff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06),0 1px 2px rgba(0,0,0,.04);}
.ss-title{font-size:28px;font-weight:700;color:#1f2937;}
.ss-section-title{font-size:16px;font-weight:600;letter-spacing:.3px;padding-bottom:6px;margin-bottom:10px;border-bottom:1px solid #e5e7eb;}
.ss-section-title.earnings{color:#047857;border-color:#d1fae5}
.ss-section-title.deductions{color:#b91c1c;border-color:#fee2e2}
.ss-list{list-style:none;margin:0;padding:0;font-size:13px;}
.ss-list li{display:flex;justify-content:space-between;padding:2px 0;border-bottom:1px dotted #e5e7eb;}
.ss-list li:last-child{border-bottom:none;}
.ss-list span:last-child{text-align:right;min-width:90px;padding-left:8px;font-variant-numeric:tabular-nums;}
.ss-netpay h3{font-size:18px;}
.ss-net-value{font-size:20px;font-weight:700;color:#047857;}
#otherInfoGrid p{font-size:13px;margin:0;line-height:1.25;background:#f9fafb;border:1px solid #e5e7eb;padding:8px 10px;border-radius:6px;font-weight:500;}
#otherInfoGrid p strong{display:inline-block;font-weight:600;margin-right:4px;color:#111827;}
@media (max-width:575px){.ss-title{font-size:22px}.ss-net-value{font-size:18px}}
</style>
@endpush
