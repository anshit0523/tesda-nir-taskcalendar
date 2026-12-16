@extends('layouts.main')

@section('title', 'My Leave Requests')
@section('breadcrumb', 'Dashboard / My Leave Requests')
@section('page_title', 'My Leave Requests')

@section('content')
  <style>
    .rs-leave-page {
      font-family: 'Frutiger', sans-serif;
    }

    .rs-leave-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .rs-leave-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .rs-leave-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .rs-leave-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div id="rsLeaveRoot" class="rs-leave-page space-y-5 text-[#1E293B] overflow-x-hidden">
    {{-- =================================================================== --}}
    {{-- 1. PAGE HEADER                                                      --}}
    {{-- =================================================================== --}}
    <header class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">My Leave Requests</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Personal Leave Portal &bull; Demonstration Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Submit leave applications, monitor request status, and review your leave request history.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-md inline-flex items-center gap-2 text-xs font-semibold text-[#0B2A5B]">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span id="rsLeaveCurrentDate">Wednesday, December 16, 2026</span>
          </div>

          <button
            type="button"
            data-action="export-csv"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="download" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Export CSV</span>
          </button>

          <button
            type="button"
            data-action="refresh-leave"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            data-action="open-apply-modal"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            <span>Apply for Leave</span>
          </button>
        </div>
      </div>
    </header>

    {{-- =================================================================== --}}
    {{-- 2. LEAVE SUMMARY CARDS                                              --}}
    {{-- =================================================================== --}}
    <section aria-label="Leave Summary" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#0B2A5B] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Total Requests</p>
          <p id="rsLeaveTotalCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-[#475569] font-medium mt-0.5">Submitted under your account</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 text-[#0B2A5B] flex items-center justify-center shrink-0">
          <i data-lucide="file-text" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#F59E0B] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Pending Requests</p>
          <p id="rsLeavePendingCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-amber-800 font-medium mt-0.5">Awaiting HR review</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
          <i data-lucide="clock" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-emerald-600 p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Approved Requests</p>
          <p id="rsLeaveApprovedCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-emerald-700 font-medium mt-0.5">Cleared leave applications</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-rose-600 p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Rejected Requests</p>
          <p id="rsLeaveRejectedCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-rose-700 font-medium mt-0.5">Not approved upon review</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 flex items-center justify-center shrink-0">
          <i data-lucide="x-circle" class="w-5 h-5"></i>
        </div>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 3. LEAVE REQUEST FILTERS                                            --}}
    {{-- =================================================================== --}}
    <section aria-label="Leave Request Filters" class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Leave Request Filters</h2>
        </div>
        <span id="rsLeaveActiveFilterSummary" class="text-[11px] font-semibold text-[#64748B]">All Types &bull; All Statuses &bull; All Dates</span>
      </div>

      <form id="rsLeaveFilterForm" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          {{-- Search by Leave Type or Reference --}}
          <div class="sm:col-span-2 lg:col-span-4">
            <label for="rsLeaveSearchInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Reference or Type
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="rsLeaveSearchInput"
                placeholder="Search by leave type or reference number..."
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>

          {{-- Leave Type --}}
          <div class="lg:col-span-3">
            <label for="rsLeaveTypeFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Leave Type
            </label>
            <select
              id="rsLeaveTypeFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Types" selected>All Types</option>
              <option value="Vacation Leave">Vacation Leave</option>
              <option value="Sick Leave">Sick Leave</option>
              <option value="Special Privilege Leave">Special Privilege Leave</option>
              <option value="Maternity Leave">Maternity Leave</option>
              <option value="Paternity Leave">Paternity Leave</option>
              <option value="Other">Other</option>
            </select>
          </div>

          {{-- Request Status --}}
          <div class="lg:col-span-2">
            <label for="rsLeaveStatusFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Request Status
            </label>
            <select
              id="rsLeaveStatusFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Statuses" selected>All Statuses</option>
              <option value="Pending">Pending</option>
              <option value="Approved">Approved</option>
              <option value="Rejected">Rejected</option>
            </select>
          </div>

          {{-- Date Filed --}}
          <div class="lg:col-span-2">
            <label for="rsLeaveDateFiledFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date Filed
            </label>
            <select
              id="rsLeaveDateFiledFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Dates" selected>All Dates</option>
              <option value="Today">Today</option>
              <option value="This Week">This Week</option>
              <option value="This Month">This Month</option>
            </select>
          </div>

          {{-- Rows per Page --}}
          <div class="lg:col-span-1">
            <label for="rsLeavePageSizeSelect" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Rows
            </label>
            <select
              id="rsLeavePageSizeSelect"
              class="w-full px-2 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="5" selected>5</option>
              <option value="10">10</option>
            </select>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
          <button
            type="button"
            data-action="clear-filters"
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
    </section>

    {{-- =================================================================== --}}
    {{-- 4. MY LEAVE REQUESTS TABLE & PAGINATION                             --}}
    {{-- =================================================================== --}}
    <section aria-label="My Leave Requests Table" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="calendar-off" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">My Leave Requests</h2>
        </div>
        <span id="rsLeaveShowingSummary" class="text-[11px] font-semibold text-[#64748B] tabular-nums">Showing 0 of 0 requests</span>
      </div>

      <div class="overflow-x-auto rs-leave-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="referenceNumber" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Reference Number</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="leaveType" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Leave Type</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="startDate" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Inclusive Dates</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="days" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Number of Days</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="dateFiled" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Date Filed</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="status" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Request Status</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="rsLeaveTableBody" class="divide-y divide-slate-100"></tbody>
        </table>
      </div>

      {{-- Pagination Footer --}}
      <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <p id="rsLeavePaginationInfo" class="text-[11px] font-medium text-[#64748B] tabular-nums">Page 1 of 1</p>
        <div id="rsLeavePaginationControls" class="flex items-center gap-1.5"></div>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 5. LEAVE REQUEST HISTORY                                            --}}
    {{-- =================================================================== --}}
    <section aria-label="Leave Request History" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="history" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Leave Request History</h2>
        </div>
        <span id="rsLeaveHistoryCount" class="text-[11px] font-semibold text-[#64748B] tabular-nums">0 entries</span>
      </div>

      <div class="overflow-x-auto rs-leave-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">Leave Type</th>
              <th class="py-3 px-4">Inclusive Dates</th>
              <th class="py-3 px-4">Date Filed</th>
              <th class="py-3 px-4">Request Status</th>
              <th class="py-3 px-4">Decision Date</th>
            </tr>
          </thead>
          <tbody id="rsLeaveHistoryTableBody" class="divide-y divide-slate-100"></tbody>
        </table>
      </div>
    </section>
  </div>

  {{-- ===================================================================== --}}
  {{-- 6. APPLY / EDIT LEAVE REQUEST MODAL                                   --}}
  {{-- ===================================================================== --}}
  <div id="rsLeaveFormModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rsLeaveFormModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-form-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="rsLeaveFormModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Apply for Leave</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Calendar day count is shown for display only; official leave rules follow HR policy.</p>
          </div>
          <button
            type="button"
            data-action="close-form-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Apply for Leave modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <form id="rsLeaveApplicationForm" novalidate>
          <div class="p-5 space-y-3.5 text-xs max-h-[75vh] overflow-y-auto rs-leave-scroll">
            <input type="hidden" id="rsLeaveEditId">

            <div>
              <label for="rsLeaveTypeInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Leave Type <span class="text-rose-600">*</span>
              </label>
              <select
                id="rsLeaveTypeInput"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
                <option value="">Select leave type</option>
                <option value="Vacation Leave">Vacation Leave</option>
                <option value="Sick Leave">Sick Leave</option>
                <option value="Special Privilege Leave">Special Privilege Leave</option>
                <option value="Maternity Leave">Maternity Leave</option>
                <option value="Paternity Leave">Paternity Leave</option>
                <option value="Other">Other</option>
              </select>
              <p id="rsLeaveTypeError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">Please select a leave type.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label for="rsLeaveStartDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Start Date <span class="text-rose-600">*</span>
                </label>
                <input
                  type="date"
                  id="rsLeaveStartDate"
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition tabular-nums"
                >
                <p id="rsLeaveStartDateError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">Please select a start date.</p>
              </div>

              <div>
                <label for="rsLeaveEndDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  End Date <span class="text-rose-600">*</span>
                </label>
                <input
                  type="date"
                  id="rsLeaveEndDate"
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition tabular-nums"
                >
                <p id="rsLeaveEndDateError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">End date must be on or after start date.</p>
              </div>
            </div>

            <div class="bg-slate-50/80 p-3 rounded-lg border border-slate-200/80 flex items-center justify-between gap-2">
              <div>
                <span class="block text-[11px] font-semibold text-[#64748B]">Number of Days (Calendar Days Display)</span>
                <span class="text-[10px] text-[#64748B]">Inclusive calendar span between selected dates</span>
              </div>
              <input
                type="text"
                id="rsLeaveDaysDisplay"
                readonly
                value="0 days"
                class="w-24 px-2.5 py-1.5 text-right text-xs font-bold text-[#0B2A5B] bg-white border border-slate-300 rounded-md tabular-nums"
              >
            </div>

            <div>
              <label for="rsLeaveReasonInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Reason for Leave <span class="text-rose-600">*</span>
              </label>
              <textarea
                id="rsLeaveReasonInput"
                rows="3"
                placeholder="State the general reason for your leave request..."
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              ></textarea>
              <p id="rsLeaveReasonError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">Please enter a reason for your leave request.</p>
            </div>

            <div>
              <label for="rsLeaveDocumentInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Supporting Document (Optional)
              </label>
              <input
                type="file"
                id="rsLeaveDocumentInput"
                class="w-full text-xs text-[#475569] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-slate-50 file:text-[#0B2A5B] hover:file:bg-slate-100 cursor-pointer"
              >
              <p id="rsLeaveExistingDocNote" class="hidden text-[11px] text-[#64748B] mt-1"></p>
            </div>
          </div>

          <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
            <button
              type="button"
              data-action="close-form-modal"
              class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-[#475569] border border-slate-300 text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              id="rsLeaveSubmitBtn"
              class="px-4 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="send" class="w-3.5 h-3.5"></i>
              <span>Submit Leave Request</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 7. LEAVE REQUEST DETAILS MODAL                                        --}}
  {{-- ===================================================================== --}}
  <div id="rsLeaveDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rsLeaveDetailsModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-details-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="rsLeaveDetailsModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Leave Request Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Submitted leave application record and review remarks.</p>
          </div>
          <button
            type="button"
            data-action="close-details-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Leave Request Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto rs-leave-scroll">
          <div class="flex items-start justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Reference Number</p>
              <p id="rsDetailRefNumber" class="text-sm font-bold text-[#0B2A5B] mt-0.5 tabular-nums"></p>
            </div>
            <span id="rsDetailStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border shrink-0"></span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Leave Type</p>
              <p id="rsDetailLeaveType" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Current Request Status</p>
              <p id="rsDetailStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Start Date</p>
              <p id="rsDetailStartDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">End Date</p>
              <p id="rsDetailEndDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Number of Days</p>
              <p id="rsDetailDays" class="font-bold text-[#0041A5] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Date Filed</p>
              <p id="rsDetailDateFiled" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Supporting Document</p>
              <p id="rsDetailDocument" class="font-medium text-[#1E293B] mt-0.5"></p>
            </div>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Reason for Leave</p>
            <p id="rsDetailReason" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>

          <div id="rsDetailRemarksBox" class="p-3.5 rounded-lg border bg-slate-50/80 border-slate-200/80">
            <p id="rsDetailRemarksLabel" class="text-[11px] font-semibold text-[#64748B]">HR Remarks</p>
            <p id="rsDetailRemarksText" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end">
          <button
            type="button"
            data-action="close-details-modal"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 8. CONFIRMATION DIALOG MODAL (SUBMIT / WITHDRAW)                    --}}
  {{-- ===================================================================== --}}
  <div id="rsLeaveConfirmModal" class="fixed inset-0 z-[55] hidden overflow-y-auto" aria-labelledby="rsLeaveConfirmModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 transition-opacity" data-action="cancel-confirm"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-md rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="help-circle" class="w-4 h-4 text-[#0041A5]"></i>
            <h3 id="rsLeaveConfirmModalTitle" class="text-sm font-bold text-[#0B2A5B]">Confirm Action</h3>
          </div>
          <button
            type="button"
            data-action="cancel-confirm"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer"
            aria-label="Close confirmation dialog"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-2.5 text-xs">
          <p id="rsLeaveConfirmMessage" class="text-[#1E293B] leading-relaxed font-medium"></p>
          <div id="rsLeaveConfirmSummary" class="bg-slate-50 p-3 rounded-lg border border-slate-200 space-y-1 text-[11px] text-[#475569]"></div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
          <button
            type="button"
            data-action="cancel-confirm"
            class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-[#475569] border border-slate-300 text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            id="rsLeaveConfirmProceedBtn"
            data-action="proceed-confirm"
            class="px-4 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Confirm
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 9. TOAST NOTIFICATION CONTAINER                                       --}}
  {{-- ===================================================================== --}}
  <div id="rsLeaveToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    (function () {
      'use strict';

      /* -------------------------------------------------------------------
       * 1. STATE & PERSONAL LEAVE REQUEST DATA
       * ------------------------------------------------------------------- */
      const STATE = {
        referenceDate: '2026-12-16',
        weekStartDate: '2026-12-14',
        weekEndDate: '2026-12-20',
        filters: {
          search: '',
          leaveType: 'All Types',
          status: 'All Statuses',
          dateFiled: 'All Dates',
        },
        sort: {
          field: 'dateFiled',
          direction: 'desc',
        },
        pagination: {
          currentPage: 1,
          pageSize: 5,
        },
        pendingAction: null,
        requests: [
          {
            id: 'LV-101',
            referenceNumber: 'LVR-2026-089',
            leaveType: 'Vacation Leave',
            startDate: '2026-12-21',
            endDate: '2026-12-23',
            days: 3,
            dateFiled: '2026-12-16',
            status: 'Pending',
            decisionDate: null,
            reason: 'Year-end family travel to Negros Oriental.',
            documentName: 'Travel_Itinerary_Summary.pdf',
            hrRemarks: null,
          },
          {
            id: 'LV-102',
            referenceNumber: 'LVR-2026-074',
            leaveType: 'Sick Leave',
            startDate: '2026-12-03',
            endDate: '2026-12-03',
            days: 1,
            dateFiled: '2026-12-03',
            status: 'Approved',
            decisionDate: '2026-12-04',
            reason: 'Personal health recovery.',
            documentName: 'Leave_Application_Form_Dec03.pdf',
            hrRemarks: 'Approved and logged on attendance record.',
          },
          {
            id: 'LV-103',
            referenceNumber: 'LVR-2026-061',
            leaveType: 'Special Privilege Leave',
            startDate: '2026-11-13',
            endDate: '2026-11-13',
            days: 1,
            dateFiled: '2026-11-06',
            status: 'Rejected',
            decisionDate: '2026-11-09',
            reason: 'Personal errand during peak filing window.',
            documentName: null,
            hrRemarks: 'Rejected: Requested date conflicted with scheduled regional filing deadline.',
          },
          {
            id: 'LV-104',
            referenceNumber: 'LVR-2026-052',
            leaveType: 'Vacation Leave',
            startDate: '2026-10-26',
            endDate: '2026-10-27',
            days: 2,
            dateFiled: '2026-10-19',
            status: 'Approved',
            decisionDate: '2026-10-21',
            reason: 'Personal family matters.',
            documentName: null,
            hrRemarks: 'Approved.',
          },
          {
            id: 'LV-105',
            referenceNumber: 'LVR-2026-091',
            leaveType: 'Other',
            startDate: '2026-12-29',
            endDate: '2026-12-29',
            days: 1,
            dateFiled: '2026-12-15',
            status: 'Pending',
            decisionDate: null,
            reason: 'Personal government ID renewal appointment.',
            documentName: 'Appointment_Confirmation.pdf',
            hrRemarks: null,
          },
        ],
      };

      /* -------------------------------------------------------------------
       * 2. BADGE MAPS & UTILITIES
       * ------------------------------------------------------------------- */
      const LEAVE_STATUS_BADGE = {
        Pending: 'bg-amber-50 text-amber-800 border-amber-200',
        Approved: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        Rejected: 'bg-rose-50 text-rose-700 border-rose-200',
      };

      const Utils = {
        escapeHtml(value) {
          return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
        },
        parseIsoDate(isoStr) {
          if (!isoStr) return null;
          const [y, m, d] = isoStr.split('-').map(Number);
          if (!y || !m || !d) return null;
          const date = new Date(y, m - 1, d);
          return Number.isNaN(date.getTime()) ? null : date;
        },
        formatShortDate(isoStr) {
          const d = this.parseIsoDate(isoStr);
          return d ? d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' }) : (isoStr || '—');
        },
        formatLongDate(isoStr) {
          const d = this.parseIsoDate(isoStr);
          return d
            ? d.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' })
            : (isoStr || '—');
        },
        formatInclusiveDates(startIso, endIso) {
          if (!startIso && !endIso) return '—';
          if (!endIso || startIso === endIso) return this.formatShortDate(startIso);
          return `${this.formatShortDate(startIso)} – ${this.formatShortDate(endIso)}`;
        },
        calculateCalendarDays(startIso, endIso) {
          const s = this.parseIsoDate(startIso);
          const e = this.parseIsoDate(endIso);
          if (!s || !e || e < s) return 0;
          const msPerDay = 1000 * 60 * 60 * 24;
          return Math.round((e - s) / msPerDay) + 1;
        },
        formatDaysLabel(days) {
          const n = Number(days) || 0;
          return `${n} ${n === 1 ? 'day' : 'days'}`;
        },
        renderStatusBadge(status) {
          const cls = LEAVE_STATUS_BADGE[status] || LEAVE_STATUS_BADGE.Pending;
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${cls}">${this.escapeHtml(status)}</span>`;
        },
        refreshIcons() {
          if (window.lucide) window.lucide.createIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 3. FILTERING & SORTING
       * ------------------------------------------------------------------- */
      function matchesDateFiledFilter(dateFiledIso, filterVal) {
        if (!filterVal || filterVal === 'All Dates') return true;
        if (!dateFiledIso) return false;

        if (filterVal === 'Today') {
          return dateFiledIso === STATE.referenceDate;
        }
        if (filterVal === 'This Week') {
          return dateFiledIso >= STATE.weekStartDate && dateFiledIso <= STATE.weekEndDate;
        }
        if (filterVal === 'This Month') {
          return dateFiledIso.startsWith(STATE.referenceDate.slice(0, 7));
        }
        return true;
      }

      function getFilteredAndSortedRequests() {
        const q = (STATE.filters.search || '').trim().toLowerCase();

        const filtered = STATE.requests.filter((req) => {
          if (STATE.filters.leaveType !== 'All Types' && req.leaveType !== STATE.filters.leaveType) return false;
          if (STATE.filters.status !== 'All Statuses' && req.status !== STATE.filters.status) return false;
          if (!matchesDateFiledFilter(req.dateFiled, STATE.filters.dateFiled)) return false;

          if (q) {
            const hay = `${req.referenceNumber} ${req.leaveType} ${req.reason}`.toLowerCase();
            if (!hay.includes(q)) return false;
          }
          return true;
        });

        const { field, direction } = STATE.sort;
        const mult = direction === 'asc' ? 1 : -1;

        filtered.sort((a, b) => {
          if (field === 'days') {
            return ((Number(a.days) || 0) - (Number(b.days) || 0)) * mult;
          }
          return String(a[field] ?? '').localeCompare(String(b[field] ?? '')) * mult;
        });

        return filtered;
      }

      function updateFilterSummaryLabel() {
        const el = document.getElementById('rsLeaveActiveFilterSummary');
        if (!el) return;

        const parts = [
          STATE.filters.leaveType,
          STATE.filters.status,
          STATE.filters.dateFiled,
        ];
        if (STATE.filters.search.trim()) {
          parts.push(`Search: "${STATE.filters.search.trim()}"`);
        }
        el.textContent = parts.join(' • ');
      }

      /* -------------------------------------------------------------------
       * 4. RENDERERS
       * ------------------------------------------------------------------- */
      const Renderer = {
        headerDate() {
          const el = document.getElementById('rsLeaveCurrentDate');
          if (el) el.textContent = Utils.formatLongDate(STATE.referenceDate);
        },

        summaryCards() {
          const total = STATE.requests.length;
          const pending = STATE.requests.filter((r) => r.status === 'Pending').length;
          const approved = STATE.requests.filter((r) => r.status === 'Approved').length;
          const rejected = STATE.requests.filter((r) => r.status === 'Rejected').length;

          const setText = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = String(val);
          };

          setText('rsLeaveTotalCount', total);
          setText('rsLeavePendingCount', pending);
          setText('rsLeaveApprovedCount', approved);
          setText('rsLeaveRejectedCount', rejected);
        },

        renderRowActions(req) {
          const viewBtn = `
            <button
              type="button"
              data-action="view-leave"
              data-request-id="${Utils.escapeHtml(req.id)}"
              class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0041A5] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
            >
              <i data-lucide="eye" class="w-3 h-3"></i>
              <span>View Details</span>
            </button>
          `;

          if (req.status === 'Pending') {
            return `
              <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                ${viewBtn}
                <button
                  type="button"
                  data-action="edit-leave"
                  data-request-id="${Utils.escapeHtml(req.id)}"
                  class="px-2.5 py-1 bg-white hover:bg-blue-50 text-[#0B2A5B] border border-slate-300 hover:border-[#0041A5] rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="pencil" class="w-3 h-3 text-[#0041A5]"></i>
                  <span>Edit</span>
                </button>
                <button
                  type="button"
                  data-action="prompt-withdraw"
                  data-request-id="${Utils.escapeHtml(req.id)}"
                  class="px-2.5 py-1 bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 hover:border-rose-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="trash-2" class="w-3 h-3"></i>
                  <span>Withdraw</span>
                </button>
              </div>
            `;
          }

          return `<div class="inline-flex items-center justify-end">${viewBtn}</div>`;
        },

        tableAndPagination() {
          const tbody = document.getElementById('rsLeaveTableBody');
          const showingEl = document.getElementById('rsLeaveShowingSummary');
          const pageInfoEl = document.getElementById('rsLeavePaginationInfo');
          const controlsEl = document.getElementById('rsLeavePaginationControls');
          if (!tbody) return;

          const items = getFilteredAndSortedRequests();
          const totalFiltered = items.length;
          const pageSize = STATE.pagination.pageSize;
          const totalPages = Math.max(1, Math.ceil(totalFiltered / pageSize));

          if (STATE.pagination.currentPage > totalPages) {
            STATE.pagination.currentPage = totalPages;
          }

          const currentPage = STATE.pagination.currentPage;
          const startIdx = (currentPage - 1) * pageSize;
          const endIdx = Math.min(startIdx + pageSize, totalFiltered);
          const pageItems = items.slice(startIdx, endIdx);

          if (showingEl) {
            const rangeStr = totalFiltered === 0 ? 0 : `${startIdx + 1}–${endIdx}`;
            showingEl.textContent = `Showing ${rangeStr} of ${totalFiltered} ${totalFiltered === 1 ? 'request' : 'requests'}`;
          }

          if (!pageItems.length) {
            tbody.innerHTML = `
              <tr>
                <td colspan="7" class="py-10 px-4 text-center">
                  <div class="max-w-sm mx-auto space-y-1">
                    <p class="text-xs font-bold text-[#0B2A5B]">No leave requests match your filters</p>
                    <p class="text-[11px] text-[#64748B]">Try adjusting your search or filter selections, or click Clear Filters.</p>
                  </div>
                </td>
              </tr>
            `;
          } else {
            tbody.innerHTML = pageItems.map((req) => `
              <tr class="hover:bg-slate-50/70">
                <td class="py-3 px-4 font-bold text-[#0B2A5B] whitespace-nowrap tabular-nums">${Utils.escapeHtml(req.referenceNumber)}</td>
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${Utils.escapeHtml(req.leaveType)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${Utils.escapeHtml(Utils.formatInclusiveDates(req.startDate, req.endDate))}</td>
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap tabular-nums">${Utils.escapeHtml(Utils.formatDaysLabel(req.days))}</td>
                <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(req.dateFiled))}</td>
                <td class="py-3 px-4 whitespace-nowrap">${Utils.renderStatusBadge(req.status)}</td>
                <td class="py-3 px-4 text-right whitespace-nowrap">${this.renderRowActions(req)}</td>
              </tr>
            `).join('');
          }

          if (pageInfoEl) {
            pageInfoEl.textContent = `Page ${currentPage} of ${totalPages}`;
          }

          if (controlsEl) {
            let btns = `
              <button
                type="button"
                data-action="page"
                data-page="${currentPage - 1}"
                ${currentPage <= 1 ? 'disabled' : ''}
                class="px-2.5 py-1 rounded-md border border-slate-300 bg-white text-[#0B2A5B] font-semibold text-[11px] disabled:opacity-40 disabled:cursor-not-allowed hover:bg-slate-50 cursor-pointer"
              >
                Previous
              </button>
            `;

            for (let p = 1; p <= totalPages; p++) {
              const activeCls = p === currentPage
                ? 'bg-[#0041A5] text-white border-[#0041A5]'
                : 'bg-white text-[#0B2A5B] border-slate-300 hover:bg-slate-50';
              btns += `
                <button
                  type="button"
                  data-action="page"
                  data-page="${p}"
                  class="px-2.5 py-1 rounded-md border font-semibold text-[11px] tabular-nums cursor-pointer ${activeCls}"
                >
                  ${p}
                </button>
              `;
            }

            btns += `
              <button
                type="button"
                data-action="page"
                data-page="${currentPage + 1}"
                ${currentPage >= totalPages ? 'disabled' : ''}
                class="px-2.5 py-1 rounded-md border border-slate-300 bg-white text-[#0B2A5B] font-semibold text-[11px] disabled:opacity-40 disabled:cursor-not-allowed hover:bg-slate-50 cursor-pointer"
              >
                Next
              </button>
            `;

            controlsEl.innerHTML = btns;
          }

          Utils.refreshIcons();
        },

        historyTable() {
          const tbody = document.getElementById('rsLeaveHistoryTableBody');
          const countEl = document.getElementById('rsLeaveHistoryCount');
          if (!tbody) return;

          const ordered = [...STATE.requests].sort((a, b) => String(b.dateFiled).localeCompare(String(a.dateFiled)));

          if (countEl) {
            const n = ordered.length;
            countEl.textContent = `${n} ${n === 1 ? 'entry' : 'entries'}`;
          }

          if (!ordered.length) {
            tbody.innerHTML = `
              <tr>
                <td colspan="5" class="py-8 px-4 text-center text-xs text-[#64748B]">
                  No leave request history available.
                </td>
              </tr>
            `;
            return;
          }

          tbody.innerHTML = ordered.map((req) => `
            <tr class="hover:bg-slate-50/70">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${Utils.escapeHtml(req.leaveType)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${Utils.escapeHtml(Utils.formatInclusiveDates(req.startDate, req.endDate))}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(req.dateFiled))}</td>
              <td class="py-3 px-4 whitespace-nowrap">${Utils.renderStatusBadge(req.status)}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${req.decisionDate ? Utils.escapeHtml(Utils.formatShortDate(req.decisionDate)) : '—'}</td>
            </tr>
          `).join('');
        },

        all() {
          this.headerDate();
          this.summaryCards();
          updateFilterSummaryLabel();
          this.tableAndPagination();
          this.historyTable();
          Utils.refreshIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 5. MODALS, VALIDATION, CONFIRMATION, CSV EXPORT & TOASTS
       * ------------------------------------------------------------------- */
      function refreshDaysDisplay() {
        const startVal = document.getElementById('rsLeaveStartDate')?.value || '';
        const endVal = document.getElementById('rsLeaveEndDate')?.value || '';
        const displayEl = document.getElementById('rsLeaveDaysDisplay');
        if (!displayEl) return;

        const days = Utils.calculateCalendarDays(startVal, endVal);
        displayEl.value = Utils.formatDaysLabel(days);
      }

      const FormModal = {
        clearErrors() {
          ['rsLeaveTypeError', 'rsLeaveStartDateError', 'rsLeaveEndDateError', 'rsLeaveReasonError'].forEach((id) => {
            document.getElementById(id)?.classList.add('hidden');
          });
          ['rsLeaveTypeInput', 'rsLeaveStartDate', 'rsLeaveEndDate', 'rsLeaveReasonInput'].forEach((id) => {
            document.getElementById(id)?.classList.remove('border-rose-500');
          });
        },

        openCreate() {
          this.clearErrors();
          document.getElementById('rsLeaveFormModalTitle').textContent = 'Apply for Leave';
          document.getElementById('rsLeaveSubmitBtn').querySelector('span').textContent = 'Submit Leave Request';
          document.getElementById('rsLeaveEditId').value = '';
          document.getElementById('rsLeaveTypeInput').value = '';
          document.getElementById('rsLeaveStartDate').value = STATE.referenceDate;
          document.getElementById('rsLeaveEndDate').value = STATE.referenceDate;
          document.getElementById('rsLeaveReasonInput').value = '';
          document.getElementById('rsLeaveDocumentInput').value = '';

          const docNote = document.getElementById('rsLeaveExistingDocNote');
          if (docNote) {
            docNote.classList.add('hidden');
            docNote.textContent = '';
          }

          refreshDaysDisplay();

          const modal = document.getElementById('rsLeaveFormModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        openEdit(requestId) {
          const req = STATE.requests.find((r) => r.id === requestId);
          if (!req || req.status !== 'Pending') return;

          this.clearErrors();
          document.getElementById('rsLeaveFormModalTitle').textContent = `Edit Leave Request (${req.referenceNumber})`;
          document.getElementById('rsLeaveSubmitBtn').querySelector('span').textContent = 'Save Changes';
          document.getElementById('rsLeaveEditId').value = req.id;
          document.getElementById('rsLeaveTypeInput').value = req.leaveType;
          document.getElementById('rsLeaveStartDate').value = req.startDate;
          document.getElementById('rsLeaveEndDate').value = req.endDate;
          document.getElementById('rsLeaveReasonInput').value = req.reason || '';
          document.getElementById('rsLeaveDocumentInput').value = '';

          const docNote = document.getElementById('rsLeaveExistingDocNote');
          if (docNote) {
            if (req.documentName) {
              docNote.textContent = `Current file: ${req.documentName} (select a new file only to replace it)`;
              docNote.classList.remove('hidden');
            } else {
              docNote.classList.add('hidden');
              docNote.textContent = '';
            }
          }

          refreshDaysDisplay();

          const modal = document.getElementById('rsLeaveFormModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          const modal = document.getElementById('rsLeaveFormModal');
          if (modal) modal.classList.add('hidden');
          if (
            document.getElementById('rsLeaveDetailsModal')?.classList.contains('hidden') &&
            document.getElementById('rsLeaveConfirmModal')?.classList.contains('hidden')
          ) {
            document.body.classList.remove('overflow-hidden');
          }
        },

        validateAndStage() {
          this.clearErrors();

          const editId = document.getElementById('rsLeaveEditId')?.value || '';
          const leaveType = document.getElementById('rsLeaveTypeInput')?.value.trim() || '';
          const startDate = document.getElementById('rsLeaveStartDate')?.value || '';
          const endDate = document.getElementById('rsLeaveEndDate')?.value || '';
          const reason = document.getElementById('rsLeaveReasonInput')?.value.trim() || '';
          const fileInput = document.getElementById('rsLeaveDocumentInput');
          const selectedFile = fileInput && fileInput.files && fileInput.files[0] ? fileInput.files[0].name : null;

          let valid = true;

          if (!leaveType) {
            valid = false;
            document.getElementById('rsLeaveTypeError')?.classList.remove('hidden');
            document.getElementById('rsLeaveTypeInput')?.classList.add('border-rose-500');
          }

          if (!startDate) {
            valid = false;
            document.getElementById('rsLeaveStartDateError')?.classList.remove('hidden');
            document.getElementById('rsLeaveStartDate')?.classList.add('border-rose-500');
          }

          const days = Utils.calculateCalendarDays(startDate, endDate);
          if (!endDate || days < 1) {
            valid = false;
            document.getElementById('rsLeaveEndDateError')?.classList.remove('hidden');
            document.getElementById('rsLeaveEndDate')?.classList.add('border-rose-500');
          }

          if (!reason) {
            valid = false;
            document.getElementById('rsLeaveReasonError')?.classList.remove('hidden');
            document.getElementById('rsLeaveReasonInput')?.classList.add('border-rose-500');
          }

          if (!valid) {
            showToast('Please complete all required leave request fields.', 'info');
            return;
          }

          const existing = editId ? STATE.requests.find((r) => r.id === editId) : null;
          const documentName = selectedFile || (existing ? existing.documentName : null);

          STATE.pendingAction = {
            mode: existing ? 'update' : 'create',
            requestId: existing ? existing.id : null,
            payload: {
              leaveType,
              startDate,
              endDate,
              days,
              reason,
              documentName,
            },
          };

          ConfirmDialog.openSubmit(STATE.pendingAction);
        },
      };

      const DetailsModal = {
        open(requestId) {
          const req = STATE.requests.find((r) => r.id === requestId);
          if (!req) return;

          document.getElementById('rsDetailRefNumber').textContent = req.referenceNumber;
          document.getElementById('rsDetailLeaveType').textContent = req.leaveType;
          document.getElementById('rsDetailStatusText').textContent = req.status;
          document.getElementById('rsDetailStartDate').textContent = Utils.formatShortDate(req.startDate);
          document.getElementById('rsDetailEndDate').textContent = Utils.formatShortDate(req.endDate);
          document.getElementById('rsDetailDays').textContent = Utils.formatDaysLabel(req.days);
          document.getElementById('rsDetailDateFiled').textContent = Utils.formatShortDate(req.dateFiled);
          document.getElementById('rsDetailDocument').textContent = req.documentName || 'None attached';
          document.getElementById('rsDetailReason').textContent = req.reason || '—';

          const badge = document.getElementById('rsDetailStatusBadge');
          if (badge) {
            const cls = LEAVE_STATUS_BADGE[req.status] || LEAVE_STATUS_BADGE.Pending;
            badge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border shrink-0 ${cls}`;
            badge.textContent = req.status;
          }

          const remarksBox = document.getElementById('rsDetailRemarksBox');
          const remarksLabel = document.getElementById('rsDetailRemarksLabel');
          const remarksText = document.getElementById('rsDetailRemarksText');

          if (remarksBox && remarksLabel && remarksText) {
            if (req.status === 'Rejected') {
              remarksBox.className = 'p-3.5 rounded-lg border bg-rose-50/70 border-rose-200';
              remarksLabel.textContent = 'Rejection Remarks';
              remarksText.textContent = req.hrRemarks || 'No rejection remarks provided.';
            } else if (req.hrRemarks) {
              remarksBox.className = 'p-3.5 rounded-lg border bg-slate-50/80 border-slate-200/80';
              remarksLabel.textContent = 'HR Remarks';
              remarksText.textContent = req.hrRemarks;
            } else {
              remarksBox.className = 'p-3.5 rounded-lg border bg-slate-50/80 border-slate-200/80';
              remarksLabel.textContent = 'HR Remarks';
              remarksText.textContent = 'Awaiting HR review.';
            }
          }

          const modal = document.getElementById('rsLeaveDetailsModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          const modal = document.getElementById('rsLeaveDetailsModal');
          if (modal) modal.classList.add('hidden');
          if (
            document.getElementById('rsLeaveFormModal')?.classList.contains('hidden') &&
            document.getElementById('rsLeaveConfirmModal')?.classList.contains('hidden')
          ) {
            document.body.classList.remove('overflow-hidden');
          }
        },
      };

      const ConfirmDialog = {
        openSubmit(actionObj) {
          const titleEl = document.getElementById('rsLeaveConfirmModalTitle');
          const msgEl = document.getElementById('rsLeaveConfirmMessage');
          const summaryEl = document.getElementById('rsLeaveConfirmSummary');
          const proceedBtn = document.getElementById('rsLeaveConfirmProceedBtn');

          const isEdit = actionObj.mode === 'update';
          if (titleEl) titleEl.textContent = isEdit ? 'Confirm Leave Request Update' : 'Confirm Leave Request Submission';
          if (msgEl) {
            msgEl.textContent = isEdit
              ? 'Save changes to this pending leave request?'
              : 'Submit this leave request for review? It will be recorded with Pending status.';
          }
          if (proceedBtn) proceedBtn.textContent = isEdit ? 'Save Changes' : 'Confirm & Submit';

          const p = actionObj.payload;
          if (summaryEl) {
            summaryEl.innerHTML = `
              <p><span class="font-bold text-[#0B2A5B]">Leave Type:</span> ${Utils.escapeHtml(p.leaveType)}</p>
              <p><span class="font-bold text-[#0B2A5B]">Inclusive Dates:</span> ${Utils.escapeHtml(Utils.formatInclusiveDates(p.startDate, p.endDate))} (${Utils.escapeHtml(Utils.formatDaysLabel(p.days))})</p>
              <p><span class="font-bold text-[#0B2A5B]">Reason:</span> ${Utils.escapeHtml(p.reason)}</p>
            `;
          }

          const modal = document.getElementById('rsLeaveConfirmModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        openWithdraw(requestId) {
          const req = STATE.requests.find((r) => r.id === requestId);
          if (!req || req.status !== 'Pending') return;

          STATE.pendingAction = {
            mode: 'withdraw',
            requestId: req.id,
          };

          const titleEl = document.getElementById('rsLeaveConfirmModalTitle');
          const msgEl = document.getElementById('rsLeaveConfirmMessage');
          const summaryEl = document.getElementById('rsLeaveConfirmSummary');
          const proceedBtn = document.getElementById('rsLeaveConfirmProceedBtn');

          if (titleEl) titleEl.textContent = 'Confirm Withdraw Leave Request';
          if (msgEl) msgEl.textContent = 'Are you sure you want to withdraw this pending leave request? This will remove it from your active requests.';
          if (proceedBtn) proceedBtn.textContent = 'Withdraw Request';

          if (summaryEl) {
            summaryEl.innerHTML = `
              <p><span class="font-bold text-[#0B2A5B]">Reference:</span> ${Utils.escapeHtml(req.referenceNumber)}</p>
              <p><span class="font-bold text-[#0B2A5B]">Leave Type:</span> ${Utils.escapeHtml(req.leaveType)}</p>
              <p><span class="font-bold text-[#0B2A5B]">Inclusive Dates:</span> ${Utils.escapeHtml(Utils.formatInclusiveDates(req.startDate, req.endDate))}</p>
            `;
          }

          const modal = document.getElementById('rsLeaveConfirmModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          STATE.pendingAction = null;
          const modal = document.getElementById('rsLeaveConfirmModal');
          if (modal) modal.classList.add('hidden');
          if (
            document.getElementById('rsLeaveFormModal')?.classList.contains('hidden') &&
            document.getElementById('rsLeaveDetailsModal')?.classList.contains('hidden')
          ) {
            document.body.classList.remove('overflow-hidden');
          }
        },

        proceed() {
          if (!STATE.pendingAction) return;
          const act = STATE.pendingAction;

          if (act.mode === 'create') {
            const nextSeq = String(100 + STATE.requests.length + Math.floor(Math.random() * 80)).padStart(3, '0');
            const newItem = {
              id: `LV-${Date.now()}`,
              referenceNumber: `LVR-2026-${nextSeq}`,
              leaveType: act.payload.leaveType,
              startDate: act.payload.startDate,
              endDate: act.payload.endDate,
              days: act.payload.days,
              dateFiled: STATE.referenceDate,
              status: 'Pending',
              decisionDate: null,
              reason: act.payload.reason,
              documentName: act.payload.documentName,
              hrRemarks: null,
            };
            STATE.requests.unshift(newItem);
            this.close();
            FormModal.close();
            Renderer.all();
            showToast(`Leave request ${newItem.referenceNumber} submitted as Pending.`, 'success');
            return;
          }

          if (act.mode === 'update') {
            const target = STATE.requests.find((r) => r.id === act.requestId);
            this.close();
            FormModal.close();
            if (target && target.status === 'Pending') {
              target.leaveType = act.payload.leaveType;
              target.startDate = act.payload.startDate;
              target.endDate = act.payload.endDate;
              target.days = act.payload.days;
              target.reason = act.payload.reason;
              target.documentName = act.payload.documentName;
              Renderer.all();
              showToast(`Leave request ${target.referenceNumber} updated.`, 'success');
            }
            return;
          }

          if (act.mode === 'withdraw') {
            const idx = STATE.requests.findIndex((r) => r.id === act.requestId);
            const target = idx >= 0 ? STATE.requests[idx] : null;
            this.close();
            if (target && target.status === 'Pending') {
              STATE.requests.splice(idx, 1);
              Renderer.all();
              showToast(`Pending leave request ${target.referenceNumber} withdrawn.`, 'success');
            }
          }
        },
      };

      function exportLeaveCsv() {
        const rows = getFilteredAndSortedRequests();
        if (!rows.length) {
          showToast('No leave requests available to export for the current filters.', 'info');
          return;
        }

        const headers = [
          'Reference Number',
          'Leave Type',
          'Start Date',
          'End Date',
          'Number of Days',
          'Date Filed',
          'Request Status',
          'Decision Date',
        ];

        const csvEscape = (val) => `"${String(val ?? '').replace(/"/g, '""')}"`;

        const lines = [
          headers.map(csvEscape).join(','),
          ...rows.map((r) =>
            [
              r.referenceNumber,
              r.leaveType,
              r.startDate,
              r.endDate,
              r.days,
              r.dateFiled,
              r.status,
              r.decisionDate || '',
            ]
              .map(csvEscape)
              .join(',')
          ),
        ];

        const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `tesda-nir-my-leave-requests-${STATE.referenceDate}.csv`;
        document.body.appendChild(link);
        link.click();
        link.remove();

        setTimeout(() => URL.revokeObjectURL(url), 1000);
        showToast(`Exported ${rows.length} leave ${rows.length === 1 ? 'request' : 'requests'} to CSV.`, 'success');
      }

      function showToast(message, type = 'info') {
        const container = document.getElementById('rsLeaveToastContainer');
        if (!container) return;

        const isSuccess = type === 'success';
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto bg-white border border-slate-200 border-l-4 ${
          isSuccess ? 'border-l-emerald-600' : 'border-l-[#0041A5]'
        } rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B]`;

        toast.innerHTML = `
          <i data-lucide="${isSuccess ? 'check-circle-2' : 'info'}" class="w-4 h-4 ${
            isSuccess ? 'text-emerald-700' : 'text-[#0041A5]'
          } shrink-0 mt-0.5"></i>
          <p class="flex-1 leading-snug font-medium">${Utils.escapeHtml(message)}</p>
        `;

        container.appendChild(toast);
        Utils.refreshIcons();

        setTimeout(() => {
          toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
          setTimeout(() => toast.remove(), 300);
        }, 3200);
      }

      /* -------------------------------------------------------------------
       * 6. EVENT LISTENERS & INITIALIZATION
       * ------------------------------------------------------------------- */
      function syncFiltersFromInputs() {
        STATE.filters.search = document.getElementById('rsLeaveSearchInput')?.value || '';
        STATE.filters.leaveType = document.getElementById('rsLeaveTypeFilter')?.value || 'All Types';
        STATE.filters.status = document.getElementById('rsLeaveStatusFilter')?.value || 'All Statuses';
        STATE.filters.dateFiled = document.getElementById('rsLeaveDateFiledFilter')?.value || 'All Dates';
      }

      function clearFilters() {
        const searchEl = document.getElementById('rsLeaveSearchInput');
        const typeEl = document.getElementById('rsLeaveTypeFilter');
        const statusEl = document.getElementById('rsLeaveStatusFilter');
        const dateEl = document.getElementById('rsLeaveDateFiledFilter');

        if (searchEl) searchEl.value = '';
        if (typeEl) typeEl.value = 'All Types';
        if (statusEl) statusEl.value = 'All Statuses';
        if (dateEl) dateEl.value = 'All Dates';

        STATE.filters = {
          search: '',
          leaveType: 'All Types',
          status: 'All Statuses',
          dateFiled: 'All Dates',
        };
        STATE.pagination.currentPage = 1;
        Renderer.all();
        showToast('Leave filters cleared.', 'info');
      }

      document.getElementById('rsLeaveFilterForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        syncFiltersFromInputs();
        STATE.pagination.currentPage = 1;
        Renderer.all();
        showToast('Leave filters applied.', 'info');
      });

      document.getElementById('rsLeaveSearchInput')?.addEventListener('input', () => {
        syncFiltersFromInputs();
        STATE.pagination.currentPage = 1;
        updateFilterSummaryLabel();
        Renderer.tableAndPagination();
      });

      document.getElementById('rsLeavePageSizeSelect')?.addEventListener('change', (event) => {
        STATE.pagination.pageSize = Number(event.target.value) || 5;
        STATE.pagination.currentPage = 1;
        Renderer.tableAndPagination();
      });

      document.getElementById('rsLeaveStartDate')?.addEventListener('change', refreshDaysDisplay);
      document.getElementById('rsLeaveEndDate')?.addEventListener('change', refreshDaysDisplay);

      document.getElementById('rsLeaveApplicationForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        FormModal.validateAndStage();
      });

      document.addEventListener('click', (event) => {
        const actionEl = event.target.closest('[data-action]');
        if (!actionEl) return;

        const action = actionEl.getAttribute('data-action');
        if (action === 'refresh-leave') {
          Renderer.all();
          showToast('My Leave Requests refreshed.', 'info');
        } else if (action === 'export-csv') {
          exportLeaveCsv();
        } else if (action === 'open-apply-modal') {
          FormModal.openCreate();
        } else if (action === 'edit-leave') {
          FormModal.openEdit(actionEl.getAttribute('data-request-id'));
        } else if (action === 'close-form-modal') {
          FormModal.close();
        } else if (action === 'view-leave') {
          DetailsModal.open(actionEl.getAttribute('data-request-id'));
        } else if (action === 'close-details-modal') {
          DetailsModal.close();
        } else if (action === 'prompt-withdraw') {
          ConfirmDialog.openWithdraw(actionEl.getAttribute('data-request-id'));
        } else if (action === 'cancel-confirm') {
          ConfirmDialog.close();
        } else if (action === 'proceed-confirm') {
          ConfirmDialog.proceed();
        } else if (action === 'clear-filters') {
          clearFilters();
        } else if (action === 'sort') {
          const field = actionEl.getAttribute('data-sort-field');
          if (!field) return;
          if (STATE.sort.field === field) {
            STATE.sort.direction = STATE.sort.direction === 'asc' ? 'desc' : 'asc';
          } else {
            STATE.sort.field = field;
            STATE.sort.direction = 'asc';
          }
          Renderer.tableAndPagination();
        } else if (action === 'page') {
          const targetPage = Number(actionEl.getAttribute('data-page'));
          if (targetPage >= 1) {
            STATE.pagination.currentPage = targetPage;
            Renderer.tableAndPagination();
          }
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          if (!document.getElementById('rsLeaveConfirmModal')?.classList.contains('hidden')) {
            ConfirmDialog.close();
          } else if (!document.getElementById('rsLeaveFormModal')?.classList.contains('hidden')) {
            FormModal.close();
          } else {
            DetailsModal.close();
          }
        }
      });

      document.addEventListener('DOMContentLoaded', () => {
        Renderer.all();
      });
    })();
  </script>
@endsection