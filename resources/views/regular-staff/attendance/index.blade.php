@extends('layouts.main')

@section('title', 'My Attendance')
@section('breadcrumb', 'Dashboard / My Attendance')
@section('page_title', 'My Attendance')

@section('content')
  <style>
    .rs-att-page {
      font-family: 'Frutiger', sans-serif;
    }

    .rs-att-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .rs-att-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .rs-att-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .rs-att-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div id="rsAttRoot" class="rs-att-page space-y-5 text-[#1E293B] overflow-x-hidden">
    {{-- =================================================================== --}}
    {{-- 1. PAGE HEADER                                                      --}}
    {{-- =================================================================== --}}
    <header class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">My Attendance</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Personal Attendance Log &bull; Demonstration Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            View your daily attendance records, monitor working hours, and submit correction requests when necessary.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-md inline-flex items-center gap-2 text-xs font-semibold text-[#0B2A5B]">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span id="rsAttCurrentDate">Wednesday, December 16, 2026</span>
          </div>

          <button
            type="button"
            data-action="export-csv"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="download" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Export My Attendance</span>
          </button>

          <button
            type="button"
            data-action="refresh-attendance"
            class="px-3 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
            <span>Refresh</span>
          </button>
        </div>
      </div>
    </header>

    {{-- =================================================================== --}}
    {{-- 2. ATTENDANCE SUMMARY CARDS (CURRENT MONTH)                         --}}
    {{-- =================================================================== --}}
    <section aria-label="Attendance Summary" class="space-y-2.5">
      <div class="flex items-center justify-between gap-2">
        <span class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Monthly Summary</span>
        <span id="rsAttSummaryPeriodLabel" class="text-[11px] font-semibold text-[#0041A5]">Reporting Period: December 2026</span>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-emerald-600 p-4 shadow-xs flex items-center justify-between gap-3">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Present Days</p>
            <p id="rsAttPresentCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-emerald-700 font-medium mt-0.5">On-time days in December</p>
          </div>
          <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
            <i data-lucide="user-check" class="w-5 h-5"></i>
          </div>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-rose-600 p-4 shadow-xs flex items-center justify-between gap-3">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Absent Days</p>
            <p id="rsAttAbsentCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-rose-700 font-medium mt-0.5">Unrecorded days in December</p>
          </div>
          <div class="w-10 h-10 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 flex items-center justify-center shrink-0">
            <i data-lucide="user-x" class="w-5 h-5"></i>
          </div>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#F59E0B] p-4 shadow-xs flex items-center justify-between gap-3">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Late Days</p>
            <p id="rsAttLateCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-amber-800 font-medium mt-0.5">Tardy arrivals in December</p>
          </div>
          <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
            <i data-lucide="clock-alert" class="w-5 h-5"></i>
          </div>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#0041A5] p-4 shadow-xs flex items-center justify-between gap-3">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Total Working Hours</p>
            <p id="rsAttTotalHours" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0.0 hrs</p>
            <p class="text-[11px] text-[#0041A5] font-medium mt-0.5">Logged hours in December</p>
          </div>
          <div class="w-10 h-10 rounded-lg bg-blue-50 border border-blue-200 text-[#0041A5] flex items-center justify-center shrink-0">
            <i data-lucide="timer" class="w-5 h-5"></i>
          </div>
        </div>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 3. ATTENDANCE FILTERS                                               --}}
    {{-- =================================================================== --}}
    <section aria-label="Attendance Filters" class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Attendance Filters</h2>
        </div>
        <span id="rsAttActiveFilterSummary" class="text-[11px] font-semibold text-[#64748B]">All Dates &bull; All Statuses</span>
      </div>

      <form id="rsAttFilterForm" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          {{-- Date From --}}
          <div class="lg:col-span-2">
            <label for="rsAttDateFrom" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date From
            </label>
            <input
              type="date"
              id="rsAttDateFrom"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition tabular-nums"
            >
          </div>

          {{-- Date To --}}
          <div class="lg:col-span-2">
            <label for="rsAttDateTo" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date To
            </label>
            <input
              type="date"
              id="rsAttDateTo"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition tabular-nums"
            >
          </div>

          {{-- Attendance Status --}}
          <div class="lg:col-span-3">
            <label for="rsAttStatusFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Attendance Status
            </label>
            <select
              id="rsAttStatusFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Statuses" selected>All Statuses</option>
              <option value="Present">Present</option>
              <option value="Absent">Absent</option>
              <option value="Late">Late</option>
              <option value="On Leave">On Leave</option>
            </select>
          </div>

          {{-- Search by Attendance Date --}}
          <div class="sm:col-span-2 lg:col-span-3">
            <label for="rsAttDateSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Attendance Date
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="rsAttDateSearch"
                placeholder="e.g., 2026-12-16 or Dec 16"
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>

          {{-- Rows per Page --}}
          <div class="lg:col-span-2">
            <label for="rsAttPageSizeSelect" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Rows per Page
            </label>
            <select
              id="rsAttPageSizeSelect"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="5" selected>5 rows</option>
              <option value="10">10 rows</option>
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
    {{-- 4. ATTENDANCE RECORDS TABLE & PAGINATION                            --}}
    {{-- =================================================================== --}}
    <section aria-label="Attendance Records Table" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="calendar-check-2" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Attendance Records</h2>
        </div>
        <span id="rsAttShowingSummary" class="text-[11px] font-semibold text-[#64748B] tabular-nums">Showing 0 of 0 records</span>
      </div>

      <div class="overflow-x-auto rs-att-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="attendanceDate" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Attendance Date</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="day" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Day</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="timeIn" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Time In</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="timeOut" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Time Out</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="hours" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Total Working Hours</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="status" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Attendance Status</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="rsAttTableBody" class="divide-y divide-slate-100"></tbody>
        </table>
      </div>

      {{-- Pagination Footer --}}
      <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <p id="rsAttPaginationInfo" class="text-[11px] font-medium text-[#64748B] tabular-nums">Page 1 of 1</p>
        <div id="rsAttPaginationControls" class="flex items-center gap-1.5"></div>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 5. CORRECTION REQUEST HISTORY                                       --}}
    {{-- =================================================================== --}}
    <section aria-label="Correction Request History" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="file-edit" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Correction Request History</h2>
        </div>
        <span id="rsAttCorrectionsCount" class="text-[11px] font-semibold text-[#64748B] tabular-nums">0 requests</span>
      </div>

      <div class="overflow-x-auto rs-att-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">Attendance Date</th>
              <th class="py-3 px-4">Request Date</th>
              <th class="py-3 px-4">Correction Details</th>
              <th class="py-3 px-4">Reason</th>
              <th class="py-3 px-4">Request Status</th>
            </tr>
          </thead>
          <tbody id="rsAttCorrectionsTableBody" class="divide-y divide-slate-100"></tbody>
        </table>
      </div>
    </section>
  </div>

  {{-- ===================================================================== --}}
  {{-- 6. ATTENDANCE DETAILS MODAL                                           --}}
  {{-- ===================================================================== --}}
  <div id="rsAttDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rsAttDetailsModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-details-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="rsAttDetailsModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Attendance Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Daily attendance log summary for your account.</p>
          </div>
          <button
            type="button"
            data-action="close-details-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Attendance Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto rs-att-scroll">
          <div class="flex items-start justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Attendance Date</p>
              <p id="rsAttDetailDate" class="text-sm font-bold text-[#0B2A5B] mt-0.5"></p>
            </div>
            <span id="rsAttDetailStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border shrink-0"></span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Day</p>
              <p id="rsAttDetailDay" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Attendance Status</p>
              <p id="rsAttDetailStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Time In</p>
              <p id="rsAttDetailTimeIn" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Time Out</p>
              <p id="rsAttDetailTimeOut" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Total Working Hours</p>
              <p id="rsAttDetailHours" class="font-bold text-[#0041A5] mt-0.5 tabular-nums"></p>
            </div>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Remarks</p>
            <p id="rsAttDetailRemarks" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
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
  {{-- 7. CORRECTION REQUEST MODAL                                           --}}
  {{-- ===================================================================== --}}
  <div id="rsAttCorrectionModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rsAttCorrectionModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-correction-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="rsAttCorrectionModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Request Attendance Correction</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Submit a correction request for review. Original attendance logs remain unchanged.</p>
          </div>
          <button
            type="button"
            data-action="close-correction-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Correction Request modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <form id="rsAttCorrectionForm" novalidate>
          <div class="p-5 space-y-3.5 text-xs max-h-[75vh] overflow-y-auto rs-att-scroll">
            <input type="hidden" id="rsCorrRecordId">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label for="rsCorrAttendanceDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Attendance Date
                </label>
                <input
                  type="text"
                  id="rsCorrAttendanceDate"
                  readonly
                  class="w-full px-3 py-2 text-xs font-semibold text-[#0B2A5B] bg-slate-100 border border-slate-300 rounded-md"
                >
              </div>

              <div>
                <label for="rsCorrCurrentStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Current Attendance Status
                </label>
                <input
                  type="text"
                  id="rsCorrCurrentStatus"
                  readonly
                  class="w-full px-3 py-2 text-xs font-semibold text-[#475569] bg-slate-100 border border-slate-300 rounded-md"
                >
              </div>
            </div>

            <div>
              <label for="rsCorrRequestedStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Requested Attendance Status <span class="text-rose-600">*</span>
              </label>
              <select
                id="rsCorrRequestedStatus"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
                <option value="">Select requested status</option>
                <option value="Present">Present</option>
                <option value="Late">Late</option>
                <option value="On Leave">On Leave</option>
                <option value="Absent">Absent</option>
              </select>
              <p id="rsCorrStatusError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">Please select a requested attendance status.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label for="rsCorrRequestedTimeIn" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Requested Time In
                </label>
                <input
                  type="text"
                  id="rsCorrRequestedTimeIn"
                  placeholder="e.g., 08:00 AM"
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition tabular-nums"
                >
              </div>

              <div>
                <label for="rsCorrRequestedTimeOut" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Requested Time Out
                </label>
                <input
                  type="text"
                  id="rsCorrRequestedTimeOut"
                  placeholder="e.g., 05:00 PM"
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition tabular-nums"
                >
              </div>
            </div>

            <div>
              <label for="rsCorrReason" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Reason for Correction <span class="text-rose-600">*</span>
              </label>
              <textarea
                id="rsCorrReason"
                rows="3"
                placeholder="Explain why an attendance correction is requested (e.g., official field errand or log omission)..."
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              ></textarea>
              <p id="rsCorrReasonError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">Please provide a reason for the correction request.</p>
            </div>
          </div>

          <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
            <button
              type="button"
              data-action="close-correction-modal"
              class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-[#475569] border border-slate-300 text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="send" class="w-3.5 h-3.5"></i>
              <span>Submit Request</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 8. CONFIRMATION DIALOG MODAL                                          --}}
  {{-- ===================================================================== --}}
  <div id="rsAttConfirmModal" class="fixed inset-0 z-[55] hidden overflow-y-auto" aria-labelledby="rsAttConfirmModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 transition-opacity" data-action="cancel-confirm"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-md rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="help-circle" class="w-4 h-4 text-[#0041A5]"></i>
            <h3 id="rsAttConfirmModalTitle" class="text-sm font-bold text-[#0B2A5B]">Confirm Correction Request</h3>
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
          <p class="text-[#1E293B] leading-relaxed font-medium">
            Submit this attendance correction request for review? Your original attendance record will remain unchanged until reviewed.
          </p>
          <div id="rsAttConfirmSummary" class="bg-slate-50 p-3 rounded-lg border border-slate-200 space-y-1 text-[11px] text-[#475569]"></div>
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
            data-action="proceed-confirm"
            class="px-4 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Confirm &amp; Submit
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 9. TOAST NOTIFICATION CONTAINER                                       --}}
  {{-- ===================================================================== --}}
  <div id="rsAttToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    (function () {
      'use strict';

      /* -------------------------------------------------------------------
       * 1. STATE & PERSONAL ATTENDANCE DATA
       * ------------------------------------------------------------------- */
      const STATE = {
        referenceDate: '2026-12-16',
        summaryMonthPrefix: '2026-12',
        summaryMonthLabel: 'December 2026',
        filters: {
          dateFrom: '',
          dateTo: '',
          status: 'All Statuses',
          dateSearch: '',
        },
        sort: {
          field: 'attendanceDate',
          direction: 'desc',
        },
        pagination: {
          currentPage: 1,
          pageSize: 5,
        },
        draftCorrection: null,
        records: [
          {
            id: 'ATT-1201',
            attendanceDate: '2026-12-01',
            day: 'Tuesday',
            timeIn: '07:54 AM',
            timeOut: '05:02 PM',
            hours: 8.0,
            status: 'Present',
            remarks: 'Regular office hours recorded.',
          },
          {
            id: 'ATT-1202',
            attendanceDate: '2026-12-02',
            day: 'Wednesday',
            timeIn: '07:58 AM',
            timeOut: '05:05 PM',
            hours: 8.0,
            status: 'Present',
            remarks: 'Regular office hours recorded.',
          },
          {
            id: 'ATT-1203',
            attendanceDate: '2026-12-03',
            day: 'Thursday',
            timeIn: '—',
            timeOut: '—',
            hours: 0.0,
            status: 'On Leave',
            remarks: 'Approved Sick Leave (1 day).',
          },
          {
            id: 'ATT-1204',
            attendanceDate: '2026-12-04',
            day: 'Friday',
            timeIn: '08:22 AM',
            timeOut: '05:01 PM',
            hours: 7.5,
            status: 'Late',
            remarks: 'Arrived after 08:00 AM grace period.',
          },
          {
            id: 'ATT-1207',
            attendanceDate: '2026-12-07',
            day: 'Monday',
            timeIn: '07:49 AM',
            timeOut: '05:10 PM',
            hours: 8.0,
            status: 'Present',
            remarks: 'Regular office hours recorded.',
          },
          {
            id: 'ATT-1208',
            attendanceDate: '2026-12-08',
            day: 'Tuesday',
            timeIn: '07:55 AM',
            timeOut: '05:00 PM',
            hours: 8.0,
            status: 'Present',
            remarks: 'Regular office hours recorded.',
          },
          {
            id: 'ATT-1209',
            attendanceDate: '2026-12-09',
            day: 'Wednesday',
            timeIn: '—',
            timeOut: '—',
            hours: 0.0,
            status: 'Absent',
            remarks: 'No time log recorded for this date.',
          },
          {
            id: 'ATT-1210',
            attendanceDate: '2026-12-10',
            day: 'Thursday',
            timeIn: '08:16 AM',
            timeOut: '05:04 PM',
            hours: 7.5,
            status: 'Late',
            remarks: 'Logged in past scheduled start time.',
          },
          {
            id: 'ATT-1211',
            attendanceDate: '2026-12-11',
            day: 'Friday',
            timeIn: '07:52 AM',
            timeOut: '05:08 PM',
            hours: 8.0,
            status: 'Present',
            remarks: 'Regular office hours recorded.',
          },
          {
            id: 'ATT-1214',
            attendanceDate: '2026-12-14',
            day: 'Monday',
            timeIn: '07:50 AM',
            timeOut: '05:00 PM',
            hours: 8.0,
            status: 'Present',
            remarks: 'Regular office hours recorded.',
          },
          {
            id: 'ATT-1215',
            attendanceDate: '2026-12-15',
            day: 'Tuesday',
            timeIn: '07:57 AM',
            timeOut: '05:04 PM',
            hours: 8.0,
            status: 'Present',
            remarks: 'Regular office hours recorded.',
          },
          {
            id: 'ATT-1216',
            attendanceDate: '2026-12-16',
            day: 'Wednesday',
            timeIn: '07:51 AM',
            timeOut: '05:03 PM',
            hours: 8.0,
            status: 'Present',
            remarks: 'Current day attendance log.',
          },
        ],
        correctionRequests: [
          {
            id: 'COR-501',
            attendanceDate: '2026-12-09',
            requestDate: '2026-12-10',
            correctionDetails: 'Status: Absent -> Present (Time In: 08:00 AM, Time Out: 05:00 PM)',
            reason: 'Attended official field document verification in Dumaguete City without access to terminal.',
            status: 'Pending Review',
          },
          {
            id: 'COR-502',
            attendanceDate: '2026-12-04',
            requestDate: '2026-12-05',
            correctionDetails: 'Status: Late -> Present (Time In: 07:55 AM, Time Out: 05:01 PM)',
            reason: 'Early arrival noted on regional records log sheet.',
            status: 'Approved',
          },
          {
            id: 'COR-503',
            attendanceDate: '2026-12-02',
            requestDate: '2026-12-03',
            correctionDetails: 'Time Out: 05:05 PM -> 05:30 PM',
            reason: 'Extended stay for records batch sorting.',
            status: 'Rejected',
          },
        ],
      };

      /* -------------------------------------------------------------------
       * 2. BADGE MAPS & UTILITIES
       * ------------------------------------------------------------------- */
      const ATTENDANCE_STATUS_BADGE = {
        Present: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        Absent: 'bg-rose-50 text-rose-700 border-rose-200',
        Late: 'bg-amber-50 text-amber-800 border-amber-200',
        'On Leave': 'bg-blue-50 text-[#0041A5] border-blue-200',
      };

      const CORRECTION_STATUS_BADGE = {
        'Pending Review': 'bg-amber-50 text-amber-800 border-amber-200',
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
        formatHours(val) {
          const num = Number(val);
          return Number.isFinite(num) ? `${num.toFixed(1)} hrs` : '0.0 hrs';
        },
        renderAttendanceBadge(status) {
          const cls = ATTENDANCE_STATUS_BADGE[status] || ATTENDANCE_STATUS_BADGE.Present;
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${cls}">${this.escapeHtml(status)}</span>`;
        },
        renderCorrectionBadge(status) {
          const cls = CORRECTION_STATUS_BADGE[status] || CORRECTION_STATUS_BADGE['Pending Review'];
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${cls}">${this.escapeHtml(status)}</span>`;
        },
        refreshIcons() {
          if (window.lucide) window.lucide.createIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 3. FILTERING, SORTING & SUMMARY CALCULATIONS
       * ------------------------------------------------------------------- */
      function getFilteredAndSortedRecords() {
        const from = STATE.filters.dateFrom || '';
        const to = STATE.filters.dateTo || '';
        const statusFilter = STATE.filters.status || 'All Statuses';
        const q = (STATE.filters.dateSearch || '').trim().toLowerCase();

        const filtered = STATE.records.filter((rec) => {
          if (from && rec.attendanceDate < from) return false;
          if (to && rec.attendanceDate > to) return false;
          if (statusFilter !== 'All Statuses' && rec.status !== statusFilter) return false;

          if (q) {
            const shortFmt = Utils.formatShortDate(rec.attendanceDate).toLowerCase();
            const longFmt = Utils.formatLongDate(rec.attendanceDate).toLowerCase();
            const dayFmt = String(rec.day || '').toLowerCase();
            const isoFmt = String(rec.attendanceDate || '').toLowerCase();
            if (!isoFmt.includes(q) && !shortFmt.includes(q) && !longFmt.includes(q) && !dayFmt.includes(q)) {
              return false;
            }
          }
          return true;
        });

        const { field, direction } = STATE.sort;
        const mult = direction === 'asc' ? 1 : -1;

        filtered.sort((a, b) => {
          if (field === 'hours') {
            return ((Number(a.hours) || 0) - (Number(b.hours) || 0)) * mult;
          }
          return String(a[field] ?? '').localeCompare(String(b[field] ?? '')) * mult;
        });

        return filtered;
      }

      function updateFilterSummaryLabel() {
        const el = document.getElementById('rsAttActiveFilterSummary');
        if (!el) return;

        const parts = [];
        if (STATE.filters.dateFrom || STATE.filters.dateTo) {
          parts.push(`Range: ${STATE.filters.dateFrom || 'Start'} to ${STATE.filters.dateTo || 'End'}`);
        } else {
          parts.push('All Dates');
        }

        parts.push(STATE.filters.status);

        if (STATE.filters.dateSearch.trim()) {
          parts.push(`Date Search: "${STATE.filters.dateSearch.trim()}"`);
        }

        el.textContent = parts.join(' • ');
      }

      /* -------------------------------------------------------------------
       * 4. RENDERERS
       * ------------------------------------------------------------------- */
      const Renderer = {
        headerAndPeriod() {
          const dateEl = document.getElementById('rsAttCurrentDate');
          if (dateEl) dateEl.textContent = Utils.formatLongDate(STATE.referenceDate);

          const periodEl = document.getElementById('rsAttSummaryPeriodLabel');
          if (periodEl) periodEl.textContent = `Reporting Period: ${STATE.summaryMonthLabel}`;
        },

        summaryCards() {
          // Summary figures represent the authenticated staff member's current month records
          const monthRecords = STATE.records.filter((r) => r.attendanceDate.startsWith(STATE.summaryMonthPrefix));
          const presentDays = monthRecords.filter((r) => r.status === 'Present').length;
          const absentDays = monthRecords.filter((r) => r.status === 'Absent').length;
          const lateDays = monthRecords.filter((r) => r.status === 'Late').length;
          const totalHours = monthRecords.reduce((sum, r) => sum + (Number(r.hours) || 0), 0);

          const presentEl = document.getElementById('rsAttPresentCount');
          const absentEl = document.getElementById('rsAttAbsentCount');
          const lateEl = document.getElementById('rsAttLateCount');
          const hoursEl = document.getElementById('rsAttTotalHours');

          if (presentEl) presentEl.textContent = String(presentDays);
          if (absentEl) absentEl.textContent = String(absentDays);
          if (lateEl) lateEl.textContent = String(lateDays);
          if (hoursEl) hoursEl.textContent = Utils.formatHours(totalHours);
        },

        tableAndPagination() {
          const tbody = document.getElementById('rsAttTableBody');
          const showingEl = document.getElementById('rsAttShowingSummary');
          const pageInfoEl = document.getElementById('rsAttPaginationInfo');
          const controlsEl = document.getElementById('rsAttPaginationControls');
          if (!tbody) return;

          const items = getFilteredAndSortedRecords();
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
            const rangeText = totalFiltered === 0 ? 0 : `${startIdx + 1}–${endIdx}`;
            showingEl.textContent = `Showing ${rangeText} of ${totalFiltered} ${totalFiltered === 1 ? 'record' : 'records'}`;
          }

          if (!pageItems.length) {
            tbody.innerHTML = `
              <tr>
                <td colspan="7" class="py-10 px-4 text-center">
                  <div class="max-w-sm mx-auto space-y-1">
                    <p class="text-xs font-bold text-[#0B2A5B]">No attendance records match your filters</p>
                    <p class="text-[11px] text-[#64748B]">Try adjusting your date range, status filter, or date search, or click Clear Filters.</p>
                  </div>
                </td>
              </tr>
            `;
          } else {
            tbody.innerHTML = pageItems.map((rec) => `
              <tr class="hover:bg-slate-50/70">
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(rec.attendanceDate))}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${Utils.escapeHtml(rec.day)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${Utils.escapeHtml(rec.timeIn)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${Utils.escapeHtml(rec.timeOut)}</td>
                <td class="py-3 px-4 font-semibold text-[#0B2A5B] whitespace-nowrap tabular-nums">${Utils.escapeHtml(Utils.formatHours(rec.hours))}</td>
                <td class="py-3 px-4 whitespace-nowrap">${Utils.renderAttendanceBadge(rec.status)}</td>
                <td class="py-3 px-4 text-right whitespace-nowrap">
                  <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                    <button
                      type="button"
                      data-action="view-attendance"
                      data-record-id="${Utils.escapeHtml(rec.id)}"
                      class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0041A5] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                    >
                      <i data-lucide="eye" class="w-3 h-3"></i>
                      <span>View Details</span>
                    </button>
                    <button
                      type="button"
                      data-action="open-correction"
                      data-record-id="${Utils.escapeHtml(rec.id)}"
                      class="px-2.5 py-1 bg-white hover:bg-blue-50 text-[#0B2A5B] border border-slate-300 hover:border-[#0041A5] rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                    >
                      <i data-lucide="file-edit" class="w-3 h-3 text-[#0041A5]"></i>
                      <span>Request Correction</span>
                    </button>
                  </div>
                </td>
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

        correctionsTable() {
          const tbody = document.getElementById('rsAttCorrectionsTableBody');
          const countEl = document.getElementById('rsAttCorrectionsCount');
          if (!tbody) return;

          if (countEl) {
            const n = STATE.correctionRequests.length;
            countEl.textContent = `${n} ${n === 1 ? 'request' : 'requests'}`;
          }

          if (!STATE.correctionRequests.length) {
            tbody.innerHTML = `
              <tr>
                <td colspan="5" class="py-8 px-4 text-center text-xs text-[#64748B]">
                  No attendance correction requests submitted yet.
                </td>
              </tr>
            `;
            return;
          }

          tbody.innerHTML = STATE.correctionRequests.map((req) => `
            <tr class="hover:bg-slate-50/70">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(req.attendanceDate))}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(req.requestDate))}</td>
              <td class="py-3 px-4 font-medium text-[#0B2A5B]">${Utils.escapeHtml(req.correctionDetails)}</td>
              <td class="py-3 px-4 text-[#475569]">${Utils.escapeHtml(req.reason)}</td>
              <td class="py-3 px-4 whitespace-nowrap">${Utils.renderCorrectionBadge(req.status)}</td>
            </tr>
          `).join('');
        },

        all() {
          this.headerAndPeriod();
          this.summaryCards();
          updateFilterSummaryLabel();
          this.tableAndPagination();
          this.correctionsTable();
          Utils.refreshIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 5. MODALS, VALIDATION, CONFIRMATION, CSV EXPORT & TOASTS
       * ------------------------------------------------------------------- */
      const DetailsModal = {
        open(recordId) {
          const rec = STATE.records.find((r) => r.id === recordId);
          if (!rec) return;

          document.getElementById('rsAttDetailDate').textContent = Utils.formatLongDate(rec.attendanceDate);
          document.getElementById('rsAttDetailDay').textContent = rec.day;
          document.getElementById('rsAttDetailStatusText').textContent = rec.status;
          document.getElementById('rsAttDetailTimeIn').textContent = rec.timeIn;
          document.getElementById('rsAttDetailTimeOut').textContent = rec.timeOut;
          document.getElementById('rsAttDetailHours').textContent = Utils.formatHours(rec.hours);
          document.getElementById('rsAttDetailRemarks').textContent = rec.remarks || 'No remarks recorded.';

          const badge = document.getElementById('rsAttDetailStatusBadge');
          if (badge) {
            const cls = ATTENDANCE_STATUS_BADGE[rec.status] || ATTENDANCE_STATUS_BADGE.Present;
            badge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border shrink-0 ${cls}`;
            badge.textContent = rec.status;
          }

          const modal = document.getElementById('rsAttDetailsModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          const modal = document.getElementById('rsAttDetailsModal');
          if (modal) modal.classList.add('hidden');
          if (
            document.getElementById('rsAttCorrectionModal')?.classList.contains('hidden') &&
            document.getElementById('rsAttConfirmModal')?.classList.contains('hidden')
          ) {
            document.body.classList.remove('overflow-hidden');
          }
        },
      };

      const CorrectionModal = {
        clearValidationErrors() {
          document.getElementById('rsCorrStatusError')?.classList.add('hidden');
          document.getElementById('rsCorrReasonError')?.classList.add('hidden');
          document.getElementById('rsCorrRequestedStatus')?.classList.remove('border-rose-500');
          document.getElementById('rsCorrReason')?.classList.remove('border-rose-500');
        },

        open(recordId) {
          const rec = STATE.records.find((r) => r.id === recordId);
          if (!rec) return;

          this.clearValidationErrors();

          document.getElementById('rsCorrRecordId').value = rec.id;
          document.getElementById('rsCorrAttendanceDate').value = `${Utils.formatShortDate(rec.attendanceDate)} (${rec.attendanceDate})`;
          document.getElementById('rsCorrCurrentStatus').value = rec.status;
          document.getElementById('rsCorrRequestedStatus').value = '';
          document.getElementById('rsCorrRequestedTimeIn').value = rec.timeIn && rec.timeIn !== '—' ? rec.timeIn : '';
          document.getElementById('rsCorrRequestedTimeOut').value = rec.timeOut && rec.timeOut !== '—' ? rec.timeOut : '';
          document.getElementById('rsCorrReason').value = '';

          const modal = document.getElementById('rsAttCorrectionModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          const modal = document.getElementById('rsAttCorrectionModal');
          if (modal) modal.classList.add('hidden');
          if (
            document.getElementById('rsAttDetailsModal')?.classList.contains('hidden') &&
            document.getElementById('rsAttConfirmModal')?.classList.contains('hidden')
          ) {
            document.body.classList.remove('overflow-hidden');
          }
        },

        validateAndStage() {
          this.clearValidationErrors();

          const recordId = document.getElementById('rsCorrRecordId')?.value || '';
          const rec = STATE.records.find((r) => r.id === recordId);
          if (!rec) return;

          const requestedStatus = document.getElementById('rsCorrRequestedStatus')?.value.trim() || '';
          const requestedTimeIn = document.getElementById('rsCorrRequestedTimeIn')?.value.trim() || '';
          const requestedTimeOut = document.getElementById('rsCorrRequestedTimeOut')?.value.trim() || '';
          const reason = document.getElementById('rsCorrReason')?.value.trim() || '';

          let valid = true;

          if (!requestedStatus) {
            valid = false;
            document.getElementById('rsCorrStatusError')?.classList.remove('hidden');
            document.getElementById('rsCorrRequestedStatus')?.classList.add('border-rose-500');
          }

          if (!reason) {
            valid = false;
            document.getElementById('rsCorrReasonError')?.classList.remove('hidden');
            document.getElementById('rsCorrReason')?.classList.add('border-rose-500');
          }

          if (!valid) {
            showToast('Please complete all required correction request fields.', 'info');
            return;
          }

          const timeParts = [];
          if (requestedTimeIn) timeParts.push(`Time In: ${requestedTimeIn}`);
          if (requestedTimeOut) timeParts.push(`Time Out: ${requestedTimeOut}`);
          const timeSuffix = timeParts.length ? ` (${timeParts.join(', ')})` : '';
          const correctionDetails = `Status: ${rec.status} -> ${requestedStatus}${timeSuffix}`;

          STATE.draftCorrection = {
            recordId: rec.id,
            attendanceDate: rec.attendanceDate,
            currentStatus: rec.status,
            requestedStatus,
            requestedTimeIn: requestedTimeIn || '—',
            requestedTimeOut: requestedTimeOut || '—',
            correctionDetails,
            reason,
          };

          ConfirmDialog.open(STATE.draftCorrection);
        },
      };

      const ConfirmDialog = {
        open(draft) {
          const summaryEl = document.getElementById('rsAttConfirmSummary');
          if (summaryEl && draft) {
            summaryEl.innerHTML = `
              <p><span class="font-bold text-[#0B2A5B]">Attendance Date:</span> ${Utils.escapeHtml(Utils.formatShortDate(draft.attendanceDate))}</p>
              <p><span class="font-bold text-[#0B2A5B]">Correction:</span> ${Utils.escapeHtml(draft.correctionDetails)}</p>
              <p><span class="font-bold text-[#0B2A5B]">Reason:</span> ${Utils.escapeHtml(draft.reason)}</p>
            `;
          }

          const modal = document.getElementById('rsAttConfirmModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          STATE.draftCorrection = null;
          const modal = document.getElementById('rsAttConfirmModal');
          if (modal) modal.classList.add('hidden');
          if (
            document.getElementById('rsAttDetailsModal')?.classList.contains('hidden') &&
            document.getElementById('rsAttCorrectionModal')?.classList.contains('hidden')
          ) {
            document.body.classList.remove('overflow-hidden');
          }
        },

        proceed() {
          if (!STATE.draftCorrection) return;
          const draft = STATE.draftCorrection;

          // Do not mutate original attendance record; append to correction request history as Pending Review
          const newRequest = {
            id: `COR-${Math.floor(600 + Math.random() * 399)}`,
            attendanceDate: draft.attendanceDate,
            requestDate: STATE.referenceDate,
            correctionDetails: draft.correctionDetails,
            reason: draft.reason,
            status: 'Pending Review',
          };

          STATE.correctionRequests.unshift(newRequest);

          this.close();
          CorrectionModal.close();
          Renderer.correctionsTable();
          Utils.refreshIcons();

          showToast(
            `Correction request for ${Utils.formatShortDate(draft.attendanceDate)} submitted (Pending Review).`,
            'success'
          );
        },
      };

      function exportFilteredCsv() {
        const rows = getFilteredAndSortedRecords();
        if (!rows.length) {
          showToast('No attendance records available to export for the current filters.', 'info');
          return;
        }

        const headers = [
          'Attendance Date',
          'Day',
          'Time In',
          'Time Out',
          'Total Working Hours',
          'Attendance Status',
          'Remarks',
        ];

        const csvEscape = (val) => {
          const str = String(val ?? '');
          return `"${str.replace(/"/g, '""')}"`;
        };

        const lines = [
          headers.map(csvEscape).join(','),
          ...rows.map((r) =>
            [
              r.attendanceDate,
              r.day,
              r.timeIn,
              r.timeOut,
              Number(r.hours || 0).toFixed(1),
              r.status,
              r.remarks || '',
            ]
              .map(csvEscape)
              .join(',')
          ),
        ];

        const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `tesda-nir-my-attendance-${STATE.referenceDate}.csv`;
        document.body.appendChild(link);
        link.click();
        link.remove();

        setTimeout(() => URL.revokeObjectURL(url), 1000);
        showToast(`Exported ${rows.length} attendance ${rows.length === 1 ? 'record' : 'records'} to CSV.`, 'success');
      }

      function showToast(message, type = 'info') {
        const container = document.getElementById('rsAttToastContainer');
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
        STATE.filters.dateFrom = document.getElementById('rsAttDateFrom')?.value || '';
        STATE.filters.dateTo = document.getElementById('rsAttDateTo')?.value || '';
        STATE.filters.status = document.getElementById('rsAttStatusFilter')?.value || 'All Statuses';
        STATE.filters.dateSearch = document.getElementById('rsAttDateSearch')?.value || '';
      }

      function clearFilters() {
        const fromEl = document.getElementById('rsAttDateFrom');
        const toEl = document.getElementById('rsAttDateTo');
        const statusEl = document.getElementById('rsAttStatusFilter');
        const searchEl = document.getElementById('rsAttDateSearch');

        if (fromEl) fromEl.value = '';
        if (toEl) toEl.value = '';
        if (statusEl) statusEl.value = 'All Statuses';
        if (searchEl) searchEl.value = '';

        STATE.filters = {
          dateFrom: '',
          dateTo: '',
          status: 'All Statuses',
          dateSearch: '',
        };
        STATE.pagination.currentPage = 1;
        Renderer.all();
        showToast('Attendance filters cleared.', 'info');
      }

      document.getElementById('rsAttFilterForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        syncFiltersFromInputs();
        STATE.pagination.currentPage = 1;
        Renderer.all();
        showToast('Attendance filters applied.', 'info');
      });

      document.getElementById('rsAttDateSearch')?.addEventListener('input', () => {
        syncFiltersFromInputs();
        STATE.pagination.currentPage = 1;
        updateFilterSummaryLabel();
        Renderer.tableAndPagination();
      });

      document.getElementById('rsAttPageSizeSelect')?.addEventListener('change', (event) => {
        STATE.pagination.pageSize = Number(event.target.value) || 5;
        STATE.pagination.currentPage = 1;
        Renderer.tableAndPagination();
      });

      document.getElementById('rsAttCorrectionForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        CorrectionModal.validateAndStage();
      });

      document.addEventListener('click', (event) => {
        const actionEl = event.target.closest('[data-action]');
        if (!actionEl) return;

        const action = actionEl.getAttribute('data-action');
        if (action === 'refresh-attendance') {
          Renderer.all();
          showToast('My Attendance refreshed.', 'info');
        } else if (action === 'export-csv') {
          exportFilteredCsv();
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
        } else if (action === 'view-attendance') {
          DetailsModal.open(actionEl.getAttribute('data-record-id'));
        } else if (action === 'close-details-modal') {
          DetailsModal.close();
        } else if (action === 'open-correction') {
          CorrectionModal.open(actionEl.getAttribute('data-record-id'));
        } else if (action === 'close-correction-modal') {
          CorrectionModal.close();
        } else if (action === 'cancel-confirm') {
          ConfirmDialog.close();
        } else if (action === 'proceed-confirm') {
          ConfirmDialog.proceed();
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          if (!document.getElementById('rsAttConfirmModal')?.classList.contains('hidden')) {
            ConfirmDialog.close();
          } else if (!document.getElementById('rsAttCorrectionModal')?.classList.contains('hidden')) {
            CorrectionModal.close();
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