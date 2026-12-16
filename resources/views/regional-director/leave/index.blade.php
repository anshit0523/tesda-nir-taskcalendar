@extends('layouts.main')

@section('title', 'Leave Approvals')
@section('breadcrumb', 'Dashboard / Leave Approvals')
@section('page_title', 'Leave Approvals')

@section('content')
  <style>
    .rd-leave-page {
      font-family: 'Frutiger', sans-serif;
    }

    .table-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .table-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .table-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .table-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }

    .rd-reveal {
      opacity: 0;
      transform: translateY(8px);
      transition: opacity 0.45s ease, transform 0.45s ease;
    }

    .rd-reveal.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    .rd-progress-track {
      width: 100%;
      height: 4px;
      background-color: #E2E8F0;
      border-radius: 9999px;
      overflow: hidden;
    }

    .rd-progress-fill {
      height: 100%;
      width: 0%;
      border-radius: 9999px;
      transition: width 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @media (prefers-reduced-motion: reduce) {
      .rd-reveal,
      .rd-progress-fill {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }
    }
  </style>

  <div class="rd-leave-page space-y-5 text-[#1E293B]">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="rd-reveal bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Leave Approvals</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Demonstration Data Only</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Review and evaluate personnel leave requests requiring Regional Director approval.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            onclick="refreshRdLeaveSampleData()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            onclick="exportRdLeaveFilteredCsv()"
            class="px-3 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="download" class="w-3.5 h-3.5"></i>
            <span>Export Report</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. LEAVE REQUESTS OVERVIEW (4 SUMMARY CARDS)                          -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      <!-- Total Requests -->
      <div class="rd-reveal bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0041A5] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Total Requests</p>
            <p id="rdSummaryTotalCount" class="rd-counter text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums" data-target="0">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">Demo leave submissions</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
            <i data-lucide="file-text" class="w-4 h-4"></i>
          </div>
        </div>
        <div class="mt-3 pt-2.5 border-t border-slate-100">
          <div class="rd-progress-track">
            <div id="rdSummaryTotalBar" class="rd-progress-fill bg-[#0041A5]" data-width="100%"></div>
          </div>
        </div>
      </div>

      <!-- Pending Requests -->
      <div class="rd-reveal bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Pending Requests</p>
            <p id="rdSummaryPendingCount" class="rd-counter text-2xl font-bold text-amber-600 mt-1 tabular-nums" data-target="0">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">Awaiting director review</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <i data-lucide="clock" class="w-4 h-4"></i>
          </div>
        </div>
        <div class="mt-3 pt-2.5 border-t border-slate-100">
          <div class="rd-progress-track">
            <div id="rdSummaryPendingBar" class="rd-progress-fill bg-[#F59E0B]" data-width="0%"></div>
          </div>
        </div>
      </div>

      <!-- Approved Requests -->
      <div class="rd-reveal bg-white rounded-lg border border-slate-200 border-t-2 border-t-emerald-600 p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Approved Requests</p>
            <p id="rdSummaryApprovedCount" class="rd-counter text-2xl font-bold text-emerald-700 mt-1 tabular-nums" data-target="0">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">Cleared demonstration items</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
          </div>
        </div>
        <div class="mt-3 pt-2.5 border-t border-slate-100">
          <div class="rd-progress-track">
            <div id="rdSummaryApprovedBar" class="rd-progress-fill bg-emerald-600" data-width="0%"></div>
          </div>
        </div>
      </div>

      <!-- Rejected Requests -->
      <div class="rd-reveal bg-white rounded-lg border border-slate-200 border-t-2 border-t-rose-600 p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Rejected Requests</p>
            <p id="rdSummaryRejectedCount" class="rd-counter text-2xl font-bold text-rose-700 mt-1 tabular-nums" data-target="0">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">Returned with remarks</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
            <i data-lucide="x-circle" class="w-4 h-4"></i>
          </div>
        </div>
        <div class="mt-3 pt-2.5 border-t border-slate-100">
          <div class="rd-progress-track">
            <div id="rdSummaryRejectedBar" class="rd-progress-fill bg-rose-600" data-width="0%"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. LEAVE REQUEST FILTERS                                              -->
    <!-- ===================================================================== -->
    <div class="rd-reveal bg-white rounded-lg border border-slate-200 p-4 shadow-xs">
      <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Leave Request Filters</h2>
        </div>
        <span class="text-[11px] text-[#64748B]">Sample dataset filtering</span>
      </div>

      <form id="rdLeaveFilterForm" onsubmit="event.preventDefault(); applyRdLeaveFilters();" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search Personnel by Name -->
        <div class="lg:col-span-3">
          <label for="rdFilterName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Personnel Name
          </label>
          <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </span>
            <input
              type="text"
              id="rdFilterName"
              placeholder="Search employee name..."
              class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Leave Type -->
        <div class="lg:col-span-2">
          <label for="rdFilterLeaveType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Leave Type
          </label>
          <select
            id="rdFilterLeaveType"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Leave Types</option>
            <option value="Vacation Leave">Vacation Leave</option>
            <option value="Sick Leave">Sick Leave</option>
            <option value="Special Privilege Leave">Special Privilege Leave</option>
            <option value="Maternity Leave">Maternity Leave</option>
            <option value="Paternity Leave">Paternity Leave</option>
            <option value="Other">Other</option>
          </select>
        </div>

        <!-- Request Status -->
        <div class="lg:col-span-2">
          <label for="rdFilterStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Request Status
          </label>
          <select
            id="rdFilterStatus"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Status</option>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
          </select>
        </div>

        <!-- Division -->
        <div class="lg:col-span-3">
          <label for="rdFilterDivision" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Division
          </label>
          <select
            id="rdFilterDivision"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Divisions</option>
            <option value="Office of the Regional Director (ORD)">Office of the Regional Director (ORD)</option>
            <option value="Regulatory and Operations Division (ROD)">Regulatory and Operations Division (ROD)</option>
            <option value="Financial and Administrative Services Division (FASD)">Financial and Administrative Services Division (FASD)</option>
          </select>
        </div>

        <!-- Date Filed -->
        <div class="lg:col-span-2">
          <label for="rdFilterDateFiled" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Date Filed
          </label>
          <input
            type="date"
            id="rdFilterDateFiled"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
        </div>

        <!-- Filter Action Buttons -->
        <div class="sm:col-span-2 lg:col-span-12 flex flex-wrap items-center justify-end gap-2 pt-1">
          <button
            type="button"
            onclick="clearRdLeaveFilters()"
            class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Clear Filters</span>
          </button>

          <button
            type="submit"
            class="px-4 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
            <span>Apply Filters</span>
          </button>
        </div>
      </form>
    </div>

    <!-- ===================================================================== -->
    <!-- 4. LEAVE REQUESTS TABLE                                               -->
    <!-- ===================================================================== -->
    <div class="rd-reveal bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="clipboard-list" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Personnel Leave Requests</h2>
          <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#475569] border border-slate-200">
            Demonstration Records
          </span>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 text-xs">
          <span id="rdLeaveResultSummary" class="text-[11px] font-semibold text-[#64748B]">Showing 0 records</span>
          <button
            type="button"
            onclick="toggleRdDateSortOrder()"
            class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="arrow-up-down" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span id="rdDateSortLabel">Date Filed: Newest First</span>
          </button>
        </div>
      </div>

      <div class="overflow-x-auto table-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">Employee</th>
              <th class="py-3 px-4">Employee ID</th>
              <th class="py-3 px-4">Division</th>
              <th class="py-3 px-4">Leave Type</th>
              <th class="py-3 px-4">Inclusive Dates</th>
              <th class="py-3 px-4">Number of Days</th>
              <th class="py-3 px-4">
                <button
                  type="button"
                  onclick="toggleRdDateSortOrder()"
                  class="inline-flex items-center gap-1 text-[#64748B] hover:text-[#0B2A5B] font-semibold cursor-pointer"
                >
                  <span>Date Filed</span>
                  <i id="rdHeaderSortIcon" data-lucide="arrow-down" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="rdLeaveTableBody" class="divide-y divide-slate-100">
            <!-- Populated dynamically via JavaScript -->
          </tbody>
        </table>
      </div>

      <!-- Pagination Bar -->
      <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <p id="rdLeavePaginationText" class="text-[11px] text-[#64748B]">Page 1 of 1</p>

        <div class="flex items-center gap-1.5">
          <button
            type="button"
            id="rdLeavePrevPageBtn"
            onclick="changeRdLeavePage(rdCurrentPage - 1)"
            class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 disabled:opacity-45 disabled:pointer-events-none text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Previous</span>
          </button>

          <div id="rdLeavePageButtons" class="flex items-center gap-1"></div>

          <button
            type="button"
            id="rdLeaveNextPageBtn"
            onclick="changeRdLeavePage(rdCurrentPage + 1)"
            class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 disabled:opacity-45 disabled:pointer-events-none text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <span>Next</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 5. LEAVE REQUEST DETAILS MODAL                                        -->
  <!-- ===================================================================== -->
  <div id="rdLeaveDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rdLeaveDetailsModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeRdLeaveDetailsModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-2xl rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <!-- Modal Header -->
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <div class="flex flex-wrap items-center gap-2">
              <h3 id="rdLeaveDetailsModalTitle" class="text-sm font-bold text-[#0B2A5B]">Leave Request Details</h3>
              <span id="rdDetailStatusBadge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border"></span>
            </div>
            <p class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 rounded px-2 py-0.5 inline-flex items-center gap-1 mt-1.5 font-medium">
              <i data-lucide="alert-circle" class="w-3 h-3 text-[#F59E0B]"></i>
              <span>Demonstration record only — not an official HR or TESDA record.</span>
            </p>
          </div>

          <button
            type="button"
            onclick="closeRdLeaveDetailsModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto table-scroll">
          <!-- Employee Information -->
          <div>
            <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#0041A5] mb-2">Employee Information</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
              <div>
                <p class="text-[11px] text-[#64748B]">Employee Name</p>
                <p id="rdDetailEmployeeName" class="font-bold text-[#1E293B] mt-0.5"></p>
              </div>
              <div>
                <p class="text-[11px] text-[#64748B]">Employee ID</p>
                <p id="rdDetailEmployeeId" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
              </div>
              <div>
                <p class="text-[11px] text-[#64748B]">Division</p>
                <p id="rdDetailDivision" class="font-semibold text-[#1E293B] mt-0.5"></p>
              </div>
              <div>
                <p class="text-[11px] text-[#64748B]">Employment Type</p>
                <p id="rdDetailEmploymentType" class="font-semibold text-[#1E293B] mt-0.5"></p>
              </div>
            </div>
          </div>

          <!-- Leave Information -->
          <div>
            <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#0041A5] mb-2">Leave Information</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
              <div>
                <p class="text-[11px] text-[#64748B]">Leave Type</p>
                <p id="rdDetailLeaveType" class="font-semibold text-[#1E293B] mt-0.5"></p>
              </div>
              <div>
                <p class="text-[11px] text-[#64748B]">Date Filed</p>
                <p id="rdDetailDateFiled" class="font-semibold text-[#1E293B] mt-0.5"></p>
              </div>
              <div>
                <p class="text-[11px] text-[#64748B]">Inclusive Dates</p>
                <p id="rdDetailInclusiveDates" class="font-semibold text-[#1E293B] mt-0.5"></p>
              </div>
              <div>
                <p class="text-[11px] text-[#64748B]">Number of Requested Days</p>
                <p id="rdDetailNumDays" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
              </div>
              <div class="sm:col-span-2 pt-2 border-t border-slate-200/70">
                <p class="text-[11px] text-[#64748B]">Reason for Leave</p>
                <p id="rdDetailReason" class="text-[#1E293B] mt-0.5 leading-relaxed"></p>
              </div>
              <div class="sm:col-span-2 pt-2 border-t border-slate-200/70">
                <p class="text-[11px] text-[#64748B]">Supporting Documents</p>
                <div id="rdDetailDocuments" class="mt-1 flex flex-wrap gap-1.5"></div>
              </div>
            </div>
          </div>

          <!-- Approval Information -->
          <div>
            <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#0041A5] mb-2">Approval Information</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
              <div>
                <p class="text-[11px] text-[#64748B]">Current Approval Status</p>
                <p id="rdDetailApprovalStatus" class="font-semibold text-[#1E293B] mt-0.5"></p>
              </div>
              <div>
                <p class="text-[11px] text-[#64748B]">Previous Approver</p>
                <p id="rdDetailPreviousApprover" class="font-semibold text-[#1E293B] mt-0.5"></p>
              </div>
              <div class="sm:col-span-2">
                <p class="text-[11px] text-[#64748B]">Approval Date</p>
                <p id="rdDetailApprovalDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
              </div>
              <div id="rdDetailRejectionWrapper" class="sm:col-span-2 hidden pt-2 border-t border-rose-200">
                <p class="text-[11px] font-semibold text-rose-700">Rejection Reason</p>
                <p id="rdDetailRejectionReason" class="text-rose-800 bg-rose-50 border border-rose-200 rounded-md p-2.5 mt-1 leading-relaxed"></p>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div id="rdDetailModalFooter" class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-end gap-2">
          <!-- Populated dynamically based on request status -->
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 6. APPROVE CONFIRMATION MODAL                                         -->
  <!-- ===================================================================== -->
  <div id="rdApproveConfirmModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rdApproveModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeRdApproveModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-md rounded-lg bg-white border border-slate-200 border-t-4 border-t-emerald-600 shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-700"></i>
            <h3 id="rdApproveModalTitle" class="text-sm font-bold text-[#0B2A5B]">Confirm Leave Approval</h3>
          </div>
          <button type="button" onclick="closeRdApproveModal()" class="p-1 rounded-md text-slate-400 hover:text-slate-600 cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-3 text-xs">
          <p class="text-[#1E293B] leading-relaxed">
            Confirm approval for the following demonstration leave request?
          </p>
          <div class="bg-slate-50 border border-slate-200 rounded-md p-3 space-y-1">
            <p class="font-bold text-[#0B2A5B]" id="rdApproveTargetEmployee"></p>
            <p class="text-[11px] text-[#475569]" id="rdApproveTargetSummary"></p>
          </div>
          <p class="text-[11px] text-[#64748B]">
            This updates the local demonstration status to <span class="font-semibold text-emerald-700">Approved</span> without modifying any database or sending emails.
          </p>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
          <button
            type="button"
            onclick="closeRdApproveModal()"
            class="px-3.5 py-1.5 bg-white hover:bg-slate-100 text-[#475569] border border-slate-300 text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            id="rdConfirmApproveBtn"
            onclick="confirmRdApproveRequest()"
            class="px-4 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="check" class="w-3.5 h-3.5"></i>
            <span>Confirm Approval</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 7. REJECT CONFIRMATION MODAL (REQUIRES REASON)                        -->
  <!-- ===================================================================== -->
  <div id="rdRejectConfirmModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rdRejectModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeRdRejectModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-md rounded-lg bg-white border border-slate-200 border-t-4 border-t-rose-600 shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="x-circle" class="w-4 h-4 text-rose-700"></i>
            <h3 id="rdRejectModalTitle" class="text-sm font-bold text-[#0B2A5B]">Reject Leave Request</h3>
          </div>
          <button type="button" onclick="closeRdRejectModal()" class="p-1 rounded-md text-slate-400 hover:text-slate-600 cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <form id="rdRejectForm" onsubmit="event.preventDefault(); confirmRdRejectRequest();" class="p-5 space-y-3 text-xs">
          <div class="bg-slate-50 border border-slate-200 rounded-md p-3 space-y-0.5">
            <p class="font-bold text-[#0B2A5B]" id="rdRejectTargetEmployee"></p>
            <p class="text-[11px] text-[#475569]" id="rdRejectTargetSummary"></p>
          </div>

          <div>
            <label for="rdRejectionReasonInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#1E293B] mb-1">
              Rejection Reason <span class="text-rose-600">*</span>
            </label>
            <textarea
              id="rdRejectionReasonInput"
              rows="3"
              placeholder="Provide a clear reason for rejecting this demonstration leave request..."
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-600/15 transition"
            ></textarea>
            <p id="rdRejectionErrorText" class="text-[11px] text-rose-600 font-medium mt-1 hidden">
              Please enter a rejection reason before confirming.
            </p>
          </div>

          <div class="pt-2 flex items-center justify-end gap-2">
            <button
              type="button"
              onclick="closeRdRejectModal()"
              class="px-3.5 py-1.5 bg-white hover:bg-slate-100 text-[#475569] border border-slate-300 text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-1.5 bg-rose-700 hover:bg-rose-800 text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="x" class="w-3.5 h-3.5"></i>
              <span>Confirm Rejection</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 8. TOAST NOTIFICATION CONTAINER                                       -->
  <!-- ===================================================================== -->
  <div id="rdToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    const RD_INITIAL_LEAVE_RECORDS = [
      {
        id: 'DEMO-LV-2026-001',
        employeeName: 'Roberto G. Villanueva',
        employeeId: 'TESDA-NIR-0104',
        division: 'Office of the Regional Director (ORD)',
        employmentType: 'Permanent (SG-18)',
        leaveType: 'Vacation Leave',
        inclusiveDates: 'Dec 18 – Dec 22, 2026',
        numDays: 3,
        dateFiled: '2026-12-14',
        status: 'Pending',
        reason: 'Scheduled annual vacation and family travel in Cebu with division administrative coverage coordinated.',
        documents: ['CSC Form No. 6 (Demo).pdf', 'Division Coverage Note.pdf'],
        previousApprover: 'Chief Administrative Officer (Demo)',
        approvalDate: '—',
        rejectionReason: ''
      },
      {
        id: 'DEMO-LV-2026-002',
        employeeName: 'Rowena S. Magbanua',
        employeeId: 'TESDA-NIR-0218',
        division: 'Regulatory and Operations Division (ROD)',
        employmentType: 'Permanent (SG-16)',
        leaveType: 'Special Privilege Leave',
        inclusiveDates: 'Dec 23 – Dec 24, 2026',
        numDays: 2,
        dateFiled: '2026-12-15',
        status: 'Pending',
        reason: 'Personal milestone and holiday observance in Negros Occidental; provincial assessment schedules cleared.',
        documents: ['SPL Request Form (Demo).pdf'],
        previousApprover: 'Division Chief – ROD (Demo)',
        approvalDate: '—',
        rejectionReason: ''
      },
      {
        id: 'DEMO-LV-2026-003',
        employeeName: 'Carlos Eduardo Lim',
        employeeId: 'TESDA-NIR-0309',
        division: 'Financial and Administrative Services Division (FASD)',
        employmentType: 'Permanent (SG-15)',
        leaveType: 'Sick Leave',
        inclusiveDates: 'Dec 16, 2026',
        numDays: 1,
        dateFiled: '2026-12-16',
        status: 'Pending',
        reason: 'Outpatient medical consultation and rest advised by attending physician; voucher sign-off delegated.',
        documents: ['Medical Certificate (Demo).jpg'],
        previousApprover: 'FASD Focal Reviewer (Demo)',
        approvalDate: '—',
        rejectionReason: ''
      },
      {
        id: 'DEMO-LV-2026-004',
        employeeName: 'Clarissa M. Mendoza',
        employeeId: 'TESDA-NIR-0302',
        division: 'Financial and Administrative Services Division (FASD)',
        employmentType: 'Permanent (SG-22)',
        leaveType: 'Vacation Leave',
        inclusiveDates: 'Dec 28 – Dec 29, 2026',
        numDays: 2,
        dateFiled: '2026-12-10',
        status: 'Approved',
        reason: 'End-of-year personal leave following completion of fourth-quarter obligation schedules.',
        documents: ['CSC Form No. 6 (Demo).pdf'],
        previousApprover: 'Administrative Officer V (Demo)',
        approvalDate: '2026-12-12',
        rejectionReason: ''
      },
      {
        id: 'DEMO-LV-2026-005',
        employeeName: 'Juan Miguel Dela Cruz',
        employeeId: 'TESDA-NIR-0211',
        division: 'Regulatory and Operations Division (ROD)',
        employmentType: 'Permanent (SG-14)',
        leaveType: 'Paternity Leave',
        inclusiveDates: 'Dec 07 – Dec 15, 2026',
        numDays: 7,
        dateFiled: '2026-12-03',
        status: 'Approved',
        reason: 'Paternity leave to assist spouse and newborn in Dumaguete City.',
        documents: ['Birth Certificate Copy (Demo).pdf', 'Leave Application (Demo).pdf'],
        previousApprover: 'ROD Division Chief (Demo)',
        approvalDate: '2026-12-05',
        rejectionReason: ''
      },
      {
        id: 'DEMO-LV-2026-006',
        employeeName: 'Angela Mae T. Navarro',
        employeeId: 'TESDA-NIR-0225',
        division: 'Regulatory and Operations Division (ROD)',
        employmentType: 'Permanent (SG-16)',
        leaveType: 'Maternity Leave',
        inclusiveDates: 'Nov 16, 2026 – Feb 28, 2027',
        numDays: 105,
        dateFiled: '2026-11-04',
        status: 'Approved',
        reason: '105-day maternity leave entitlement with prenatal medical clearance attached.',
        documents: ['OB-GYN Medical Clearance (Demo).pdf', 'CSC Form No. 6 (Demo).pdf'],
        previousApprover: 'HR / Admin Reviewer (Demo)',
        approvalDate: '2026-11-09',
        rejectionReason: ''
      },
      {
        id: 'DEMO-LV-2026-007',
        employeeName: 'Engr. Maria Lourdes Santos',
        employeeId: 'TESDA-NIR-0108',
        division: 'Office of the Regional Director (ORD)',
        employmentType: 'Permanent (SG-19)',
        leaveType: 'Special Privilege Leave',
        inclusiveDates: 'Dec 17 – Dec 18, 2026',
        numDays: 2,
        dateFiled: '2026-12-11',
        status: 'Rejected',
        reason: 'Requested leave during scheduled year-end internal quality audit walkthroughs.',
        documents: ['SPL Request Form (Demo).pdf'],
        previousApprover: 'ORD Secretariat (Demo)',
        approvalDate: '2026-12-13',
        rejectionReason: 'Conflicts with scheduled ISO 9001:2015 year-end internal quality audit sessions; please reschedule after Dec 22.'
      },
      {
        id: 'DEMO-LV-2026-008',
        employeeName: 'Derrick John P. Alcala',
        employeeId: 'TESDA-NIR-0317',
        division: 'Financial and Administrative Services Division (FASD)',
        employmentType: 'Contractual / COS',
        leaveType: 'Other',
        inclusiveDates: 'Dec 15, 2026',
        numDays: 1,
        dateFiled: '2026-12-08',
        status: 'Rejected',
        reason: 'Personal errand during peak year-end inventory reconciliation.',
        documents: ['Supporting Note (Demo).pdf'],
        previousApprover: 'FASD Unit Head (Demo)',
        approvalDate: '2026-12-09',
        rejectionReason: 'Incomplete supporting details and overlapping year-end inventory schedule.'
      }
    ];

    const RD_LEAVE_PAGE_SIZE = 5;

    let rdLeaveRecords = cloneRdLeaveRecords(RD_INITIAL_LEAVE_RECORDS);
    let rdFilteredLeaveRecords = [];
    let rdCurrentPage = 1;
    let rdDateSortDesc = true;
    let rdActiveActionId = null;

    function cloneRdLeaveRecords(records) {
      return records.map((item) => ({
        ...item,
        documents: Array.isArray(item.documents) ? [...item.documents] : []
      }));
    }

    function escapeRdHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function formatRdDisplayDate(isoDateStr) {
      if (!isoDateStr) return '—';
      const parts = isoDateStr.split('-');
      if (parts.length !== 3) return isoDateStr;
      const date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      if (Number.isNaN(date.getTime())) return isoDateStr;
      return date.toLocaleDateString('en-US', {
        month: 'short',
        day: '2-digit',
        year: 'numeric'
      });
    }

    function getRdShortDivision(divisionFull) {
      if (divisionFull.includes('(ORD)')) return 'ORD';
      if (divisionFull.includes('(ROD)')) return 'ROD';
      if (divisionFull.includes('(FASD)')) return 'FASD';
      return divisionFull;
    }

    function getRdStatusBadgeHtml(status) {
      switch (status) {
        case 'Approved':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Approved</span>';
        case 'Rejected':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">Rejected</span>';
        case 'Pending':
        default:
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Pending</span>';
      }
    }

    function updateRdLeaveSummaryCards() {
      const total = rdLeaveRecords.length;
      const pending = rdLeaveRecords.filter((r) => r.status === 'Pending').length;
      const approved = rdLeaveRecords.filter((r) => r.status === 'Approved').length;
      const rejected = rdLeaveRecords.filter((r) => r.status === 'Rejected').length;

      document.getElementById('rdSummaryTotalCount').textContent = String(total);
      document.getElementById('rdSummaryPendingCount').textContent = String(pending);
      document.getElementById('rdSummaryApprovedCount').textContent = String(approved);
      document.getElementById('rdSummaryRejectedCount').textContent = String(rejected);

      const safeTotal = total > 0 ? total : 1;
      setRdBarWidth('rdSummaryTotalBar', total > 0 ? '100%' : '0%');
      setRdBarWidth('rdSummaryPendingBar', `${Math.round((pending / safeTotal) * 100)}%`);
      setRdBarWidth('rdSummaryApprovedBar', `${Math.round((approved / safeTotal) * 100)}%`);
      setRdBarWidth('rdSummaryRejectedBar', `${Math.round((rejected / safeTotal) * 100)}%`);
    }

    function setRdBarWidth(id, widthStr) {
      const el = document.getElementById(id);
      if (el) {
        el.dataset.width = widthStr;
        requestAnimationFrame(() => {
          el.style.width = widthStr;
        });
      }
    }

    function getRdActiveFilterValues() {
      return {
        name: (document.getElementById('rdFilterName')?.value || '').trim().toLowerCase(),
        leaveType: document.getElementById('rdFilterLeaveType')?.value || '',
        status: document.getElementById('rdFilterStatus')?.value || '',
        division: document.getElementById('rdFilterDivision')?.value || '',
        dateFiled: document.getElementById('rdFilterDateFiled')?.value || ''
      };
    }

    function computeFilteredAndSortedLeaveRecords() {
      const filters = getRdActiveFilterValues();

      const matched = rdLeaveRecords.filter((rec) => {
        const matchesName =
          !filters.name ||
          rec.employeeName.toLowerCase().includes(filters.name) ||
          rec.employeeId.toLowerCase().includes(filters.name);
        const matchesType = !filters.leaveType || rec.leaveType === filters.leaveType;
        const matchesStatus = !filters.status || rec.status === filters.status;
        const matchesDivision = !filters.division || rec.division === filters.division;
        const matchesDate = !filters.dateFiled || rec.dateFiled === filters.dateFiled;

        return matchesName && matchesType && matchesStatus && matchesDivision && matchesDate;
      });

      matched.sort((a, b) => {
        const cmp = a.dateFiled.localeCompare(b.dateFiled);
        if (cmp !== 0) {
          return rdDateSortDesc ? -cmp : cmp;
        }
        return a.id.localeCompare(b.id);
      });

      rdFilteredLeaveRecords = matched;
    }

    function applyRdLeaveFilters(resetPageToOne = true) {
      if (resetPageToOne) {
        rdCurrentPage = 1;
      }
      computeFilteredAndSortedLeaveRecords();
      renderRdLeaveTable();
    }

    function clearRdLeaveFilters() {
      document.getElementById('rdFilterName').value = '';
      document.getElementById('rdFilterLeaveType').value = '';
      document.getElementById('rdFilterStatus').value = '';
      document.getElementById('rdFilterDivision').value = '';
      document.getElementById('rdFilterDateFiled').value = '';
      rdCurrentPage = 1;
      computeFilteredAndSortedLeaveRecords();
      renderRdLeaveTable();
      showRdToast('Filters cleared. Showing all demonstration leave requests.', 'info');
    }

    function toggleRdDateSortOrder() {
      rdDateSortDesc = !rdDateSortDesc;
      const labelEl = document.getElementById('rdDateSortLabel');
      const headerIconEl = document.getElementById('rdHeaderSortIcon');

      if (labelEl) {
        labelEl.textContent = rdDateSortDesc ? 'Date Filed: Newest First' : 'Date Filed: Oldest First';
      }
      if (headerIconEl) {
        headerIconEl.setAttribute('data-lucide', rdDateSortDesc ? 'arrow-down' : 'arrow-up');
      }

      computeFilteredAndSortedLeaveRecords();
      renderRdLeaveTable();
      if (window.lucide) lucide.createIcons();
    }

    function changeRdLeavePage(page) {
      const totalPages = Math.max(1, Math.ceil(rdFilteredLeaveRecords.length / RD_LEAVE_PAGE_SIZE));
      if (page < 1 || page > totalPages) return;
      rdCurrentPage = page;
      renderRdLeaveTable();
    }

    function renderRdLeaveTable() {
      const tbody = document.getElementById('rdLeaveTableBody');
      const summaryEl = document.getElementById('rdLeaveResultSummary');
      const pageTextEl = document.getElementById('rdLeavePaginationText');
      const pageBtnsEl = document.getElementById('rdLeavePageButtons');
      const prevBtn = document.getElementById('rdLeavePrevPageBtn');
      const nextBtn = document.getElementById('rdLeaveNextPageBtn');

      const totalCount = rdFilteredLeaveRecords.length;
      const totalPages = Math.max(1, Math.ceil(totalCount / RD_LEAVE_PAGE_SIZE));
      if (rdCurrentPage > totalPages) rdCurrentPage = totalPages;

      const startIndex = (rdCurrentPage - 1) * RD_LEAVE_PAGE_SIZE;
      const visibleItems = rdFilteredLeaveRecords.slice(startIndex, startIndex + RD_LEAVE_PAGE_SIZE);

      summaryEl.textContent = `Showing ${totalCount} ${totalCount === 1 ? 'record' : 'records'}`;

      if (totalCount === 0) {
        pageTextEl.textContent = 'Page 0 of 0';
        prevBtn.disabled = true;
        nextBtn.disabled = true;
        pageBtnsEl.innerHTML = '';
        tbody.innerHTML = `
          <tr>
            <td colspan="9" class="py-10 px-4 text-center">
              <div class="max-w-sm mx-auto space-y-1.5">
                <p class="text-xs font-semibold text-[#0B2A5B]">No matching demonstration leave requests</p>
                <p class="text-[11px] text-[#64748B]">
                  Adjust your search keywords or filter selections, or click Clear Filters to view all sample requests.
                </p>
              </div>
            </td>
          </tr>
        `;
        if (window.lucide) lucide.createIcons();
        return;
      }

      const showFrom = startIndex + 1;
      const showTo = Math.min(startIndex + RD_LEAVE_PAGE_SIZE, totalCount);
      pageTextEl.textContent = `Showing ${showFrom}–${showTo} of ${totalCount} • Page ${rdCurrentPage} of ${totalPages}`;

      prevBtn.disabled = rdCurrentPage <= 1;
      nextBtn.disabled = rdCurrentPage >= totalPages;

      let buttonsHtml = '';
      for (let p = 1; p <= totalPages; p++) {
        const active = p === rdCurrentPage;
        buttonsHtml += `
          <button
            type="button"
            onclick="changeRdLeavePage(${p})"
            class="w-7 h-7 rounded-md text-[11px] font-semibold transition cursor-pointer ${
              active
                ? 'bg-[#0041A5] text-white'
                : 'bg-white border border-slate-300 text-[#475569] hover:bg-slate-50'
            }"
          >
            ${p}
          </button>
        `;
      }
      pageBtnsEl.innerHTML = buttonsHtml;

      tbody.innerHTML = visibleItems
        .map((rec) => {
          const isPending = rec.status === 'Pending';
          const shortDiv = getRdShortDivision(rec.division);
          const safeId = escapeRdHtml(rec.id);

          const actionButtonsHtml = isPending
            ? `
              <div class="inline-flex items-center justify-end gap-1.5">
                <button
                  type="button"
                  onclick="openRdLeaveDetailsModal('${safeId}')"
                  class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0041A5] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="eye" class="w-3 h-3"></i>
                  <span>View Details</span>
                </button>
                <button
                  type="button"
                  onclick="openRdApproveModal('${safeId}')"
                  class="px-2.5 py-1 bg-emerald-700 hover:bg-emerald-800 text-white text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="check" class="w-3 h-3"></i>
                  <span>Approve</span>
                </button>
                <button
                  type="button"
                  onclick="openRdRejectModal('${safeId}')"
                  class="px-2.5 py-1 bg-rose-700 hover:bg-rose-800 text-white text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="x" class="w-3 h-3"></i>
                  <span>Reject</span>
                </button>
              </div>
            `
            : `
              <div class="inline-flex items-center justify-end">
                <button
                  type="button"
                  onclick="openRdLeaveDetailsModal('${safeId}')"
                  class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0041A5] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="eye" class="w-3 h-3"></i>
                  <span>View Details</span>
                </button>
              </div>
            `;

          return `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeRdHtml(rec.employeeName)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeRdHtml(rec.employeeId)}</td>
              <td class="py-3 px-4 whitespace-nowrap" title="${escapeRdHtml(rec.division)}">
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#0B2A5B] border border-slate-200">
                  ${escapeRdHtml(shortDiv)}
                </span>
              </td>
              <td class="py-3 px-4 text-[#1E293B] whitespace-nowrap">${escapeRdHtml(rec.leaveType)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeRdHtml(rec.inclusiveDates)}</td>
              <td class="py-3 px-4 text-[#1E293B] font-semibold whitespace-nowrap tabular-nums">${Number(rec.numDays)} ${Number(rec.numDays) === 1 ? 'day' : 'days'}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeRdHtml(formatRdDisplayDate(rec.dateFiled))}</td>
              <td class="py-3 px-4 whitespace-nowrap">${getRdStatusBadgeHtml(rec.status)}</td>
              <td class="py-3 px-4 text-right whitespace-nowrap">${actionButtonsHtml}</td>
            </tr>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    function openRdLeaveDetailsModal(recordId) {
      const rec = rdLeaveRecords.find((r) => r.id === recordId);
      if (!rec) return;

      document.getElementById('rdLeaveDetailsModalTitle').textContent = `Leave Request — ${rec.employeeName}`;
      document.getElementById('rdDetailStatusBadge').outerHTML = `<span id="rdDetailStatusBadge">${getRdStatusBadgeHtml(rec.status).replace(/^<span[^>]*>|<\/span>$/g, '')}</span>`;
      const badgeEl = document.getElementById('rdDetailStatusBadge');
      if (rec.status === 'Approved') {
        badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
      } else if (rec.status === 'Rejected') {
        badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200';
      } else {
        badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200';
      }
      badgeEl.textContent = rec.status;

      document.getElementById('rdDetailEmployeeName').textContent = rec.employeeName;
      document.getElementById('rdDetailEmployeeId').textContent = rec.employeeId;
      document.getElementById('rdDetailDivision').textContent = rec.division;
      document.getElementById('rdDetailEmploymentType').textContent = rec.employmentType;

      document.getElementById('rdDetailLeaveType').textContent = rec.leaveType;
      document.getElementById('rdDetailDateFiled').textContent = formatRdDisplayDate(rec.dateFiled);
      document.getElementById('rdDetailInclusiveDates').textContent = rec.inclusiveDates;
      document.getElementById('rdDetailNumDays').textContent = `${Number(rec.numDays)} ${Number(rec.numDays) === 1 ? 'day' : 'days'}`;
      document.getElementById('rdDetailReason').textContent = rec.reason || '—';

      const docsEl = document.getElementById('rdDetailDocuments');
      if (rec.documents && rec.documents.length > 0) {
        docsEl.innerHTML = rec.documents
          .map(
            (doc) => `
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-medium bg-white text-[#0B2A5B] border border-slate-200">
                <i data-lucide="paperclip" class="w-3 h-3 text-[#0041A5]"></i>
                <span>${escapeRdHtml(doc)}</span>
              </span>
            `
          )
          .join('');
      } else {
        docsEl.innerHTML = '<span class="text-[11px] text-[#64748B]">No supporting documents attached.</span>';
      }

      document.getElementById('rdDetailApprovalStatus').textContent = rec.status;
      document.getElementById('rdDetailPreviousApprover').textContent = rec.previousApprover || '—';
      document.getElementById('rdDetailApprovalDate').textContent =
        rec.approvalDate && rec.approvalDate !== '—' ? formatRdDisplayDate(rec.approvalDate) : '—';

      const rejectionWrapper = document.getElementById('rdDetailRejectionWrapper');
      const rejectionReasonEl = document.getElementById('rdDetailRejectionReason');
      if (rec.status === 'Rejected' && rec.rejectionReason) {
        rejectionWrapper.classList.remove('hidden');
        rejectionReasonEl.textContent = rec.rejectionReason;
      } else {
        rejectionWrapper.classList.add('hidden');
        rejectionReasonEl.textContent = '';
      }

      const footerEl = document.getElementById('rdDetailModalFooter');
      const safeId = escapeRdHtml(rec.id);
      if (rec.status === 'Pending') {
        footerEl.innerHTML = `
          <button
            type="button"
            onclick="closeRdLeaveDetailsModal()"
            class="px-3.5 py-1.5 bg-white hover:bg-slate-100 text-[#475569] border border-slate-300 text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
          <button
            type="button"
            onclick="closeRdLeaveDetailsModal(); openRdRejectModal('${safeId}');"
            class="px-3.5 py-1.5 bg-rose-700 hover:bg-rose-800 text-white text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="x" class="w-3.5 h-3.5"></i>
            <span>Reject Request</span>
          </button>
          <button
            type="button"
            onclick="closeRdLeaveDetailsModal(); openRdApproveModal('${safeId}');"
            class="px-3.5 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="check" class="w-3.5 h-3.5"></i>
            <span>Approve Request</span>
          </button>
        `;
      } else {
        footerEl.innerHTML = `
          <button
            type="button"
            onclick="closeRdLeaveDetailsModal()"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        `;
      }

      const modal = document.getElementById('rdLeaveDetailsModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
    }

    function closeRdLeaveDetailsModal() {
      const modal = document.getElementById('rdLeaveDetailsModal');
      if (modal) modal.classList.add('hidden');
      syncRdBodyScrollLock();
    }

    function openRdApproveModal(recordId) {
      const rec = rdLeaveRecords.find((r) => r.id === recordId && r.status === 'Pending');
      if (!rec) return;

      rdActiveActionId = rec.id;
      document.getElementById('rdApproveTargetEmployee').textContent = `${rec.employeeName} (${rec.employeeId})`;
      document.getElementById('rdApproveTargetSummary').textContent =
        `${rec.leaveType} • ${rec.inclusiveDates} (${rec.numDays} ${rec.numDays === 1 ? 'day' : 'days'})`;

      const modal = document.getElementById('rdApproveConfirmModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
    }

    function closeRdApproveModal() {
      const modal = document.getElementById('rdApproveConfirmModal');
      if (modal) modal.classList.add('hidden');
      rdActiveActionId = null;
      syncRdBodyScrollLock();
    }

    function confirmRdApproveRequest() {
      if (!rdActiveActionId) return;
      const rec = rdLeaveRecords.find((r) => r.id === rdActiveActionId);
      if (!rec || rec.status !== 'Pending') {
        closeRdApproveModal();
        return;
      }

      const todayIso = new Date().toISOString().slice(0, 10);
      rec.status = 'Approved';
      rec.approvalDate = todayIso;
      rec.rejectionReason = '';

      const approvedName = rec.employeeName;
      closeRdApproveModal();
      updateRdLeaveSummaryCards();
      computeFilteredAndSortedLeaveRecords();
      renderRdLeaveTable();
      showRdToast(`Demonstration leave request for ${approvedName} marked as Approved.`, 'success');
    }

    function openRdRejectModal(recordId) {
      const rec = rdLeaveRecords.find((r) => r.id === recordId && r.status === 'Pending');
      if (!rec) return;

      rdActiveActionId = rec.id;
      document.getElementById('rdRejectTargetEmployee').textContent = `${rec.employeeName} (${rec.employeeId})`;
      document.getElementById('rdRejectTargetSummary').textContent =
        `${rec.leaveType} • ${rec.inclusiveDates} (${rec.numDays} ${rec.numDays === 1 ? 'day' : 'days'})`;

      const inputEl = document.getElementById('rdRejectionReasonInput');
      const errorEl = document.getElementById('rdRejectionErrorText');
      inputEl.value = '';
      errorEl.classList.add('hidden');

      const modal = document.getElementById('rdRejectConfirmModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
      setTimeout(() => inputEl.focus(), 50);
    }

    function closeRdRejectModal() {
      const modal = document.getElementById('rdRejectConfirmModal');
      if (modal) modal.classList.add('hidden');
      rdActiveActionId = null;
      syncRdBodyScrollLock();
    }

    function confirmRdRejectRequest() {
      if (!rdActiveActionId) return;
      const inputEl = document.getElementById('rdRejectionReasonInput');
      const errorEl = document.getElementById('rdRejectionErrorText');
      const reasonText = (inputEl.value || '').trim();

      if (!reasonText) {
        errorEl.classList.remove('hidden');
        inputEl.focus();
        return;
      }

      const rec = rdLeaveRecords.find((r) => r.id === rdActiveActionId);
      if (!rec || rec.status !== 'Pending') {
        closeRdRejectModal();
        return;
      }

      const todayIso = new Date().toISOString().slice(0, 10);
      rec.status = 'Rejected';
      rec.approvalDate = todayIso;
      rec.rejectionReason = reasonText;

      const rejectedName = rec.employeeName;
      closeRdRejectModal();
      updateRdLeaveSummaryCards();
      computeFilteredAndSortedLeaveRecords();
      renderRdLeaveTable();
      showRdToast(`Demonstration leave request for ${rejectedName} marked as Rejected.`, 'success');
    }

    function syncRdBodyScrollLock() {
      const anyOpen = [
        'rdLeaveDetailsModal',
        'rdApproveConfirmModal',
        'rdRejectConfirmModal'
      ].some((id) => {
        const el = document.getElementById(id);
        return el && !el.classList.contains('hidden');
      });

      if (!anyOpen) {
        document.body.classList.remove('overflow-hidden');
      }
    }

    function refreshRdLeaveSampleData() {
      rdLeaveRecords = cloneRdLeaveRecords(RD_INITIAL_LEAVE_RECORDS);
      rdCurrentPage = 1;
      updateRdLeaveSummaryCards();
      computeFilteredAndSortedLeaveRecords();
      renderRdLeaveTable();
      showRdToast('Demonstration sample leave records restored.', 'info');
    }

    function exportRdLeaveFilteredCsv() {
      const headers = [
        'Record Note',
        'Request ID',
        'Employee Name',
        'Employee ID',
        'Division',
        'Employment Type',
        'Leave Type',
        'Inclusive Dates',
        'Number of Days',
        'Date Filed',
        'Status',
        'Rejection Reason'
      ];

      const csvEscape = (val) => {
        const str = String(val ?? '').replace(/"/g, '""');
        return `"${str}"`;
      };

      const rows = rdFilteredLeaveRecords.map((rec) => [
        'DEMONSTRATION DATA ONLY (NOT AN OFFICIAL REPORT)',
        rec.id,
        rec.employeeName,
        rec.employeeId,
        rec.division,
        rec.employmentType,
        rec.leaveType,
        rec.inclusiveDates,
        rec.numDays,
        rec.dateFiled,
        rec.status,
        rec.rejectionReason || ''
      ]);

      const csvContent = [headers, ...rows]
        .map((row) => row.map(csvEscape).join(','))
        .join('\r\n');

      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      const stamp = new Date().toISOString().slice(0, 10);
      link.setAttribute('href', url);
      link.setAttribute('download', `demo-leave-approvals-${stamp}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);

      showRdToast(
        `Exported ${rdFilteredLeaveRecords.length} filtered demonstration ${rdFilteredLeaveRecords.length === 1 ? 'record' : 'records'} to CSV.`,
        'success'
      );
    }

    function showRdToast(message, type = 'success') {
      const container = document.getElementById('rdToastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      const isSuccess = type === 'success';
      const borderClass = isSuccess ? 'border-l-4 border-l-emerald-600' : 'border-l-4 border-l-[#0041A5]';
      const iconName = isSuccess ? 'check-circle-2' : 'info';
      const iconColor = isSuccess ? 'text-emerald-700' : 'text-[#0041A5]';

      toast.className = `pointer-events-auto bg-white border border-slate-200 ${borderClass} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B] transition-opacity duration-300`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-4 h-4 ${iconColor} shrink-0 mt-0.5"></i>
        <p class="flex-1 leading-snug font-medium">${escapeRdHtml(message)}</p>
      `;

      container.appendChild(toast);
      if (window.lucide) lucide.createIcons();

      setTimeout(() => {
        toast.classList.add('opacity-0');
        setTimeout(() => {
          if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 300);
      }, 3400);
    }

    function initRdRevealAnimations() {
      const elements = document.querySelectorAll('.rd-reveal');
      const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      if (prefersReduced || !('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-visible'));
        return;
      }

      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.06 }
      );

      elements.forEach((el) => {
        observer.observe(el);
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight) {
          el.classList.add('is-visible');
        }
      });
    }

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeRdLeaveDetailsModal();
        closeRdApproveModal();
        closeRdRejectModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      initRdRevealAnimations();
      updateRdLeaveSummaryCards();
      computeFilteredAndSortedLeaveRecords();
      renderRdLeaveTable();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection