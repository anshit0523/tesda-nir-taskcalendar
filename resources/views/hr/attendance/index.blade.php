@extends('layouts.main')

@section('title', 'Attendance Management')
@section('breadcrumb', 'Dashboard / Attendance Management')
@section('page_title', 'Attendance Management')

@section('content')
  <style>
    .hr-att-page {
      font-family: 'Frutiger', sans-serif;
    }

    .hr-att-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .hr-att-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .hr-att-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .hr-att-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }

    @media print {
      body * {
        visibility: hidden;
      }
      #hrAttendancePrintableArea,
      #hrAttendancePrintableArea * {
        visibility: visible;
      }
      #hrAttendancePrintableArea {
        position: static;
        width: 100%;
        box-shadow: none !important;
        border: none !important;
      }
      .no-print {
        display: none !important;
      }
    }
  </style>

  <div class="hr-att-page space-y-5 text-[#1E293B] overflow-x-hidden">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs no-print">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Attendance Management</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Demonstration Attendance Records</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Monitor daily personnel attendance, review attendance records, and manage authorized attendance corrections across TESDA NIR.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            onclick="refreshHrAttendanceRecords()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            onclick="printHrAttendanceSummary()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="printer" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Print</span>
          </button>

          <button
            type="button"
            onclick="openHrAttendanceAdjustmentModal()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="file-edit" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Request Adjustment</span>
          </button>

          <button
            type="button"
            onclick="exportHrAttendanceFilteredCsv()"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="download" class="w-3.5 h-3.5"></i>
            <span>Export Report</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. ATTENDANCE FILTERS                                                 -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs no-print">
      <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Attendance Filters</h2>
        </div>
        <span id="hrAttFilterStatusLabel" class="text-[11px] font-semibold text-[#64748B]">Date: Dec 16, 2026 • All Types • All Statuses</span>
      </div>

      <form id="hrAttendanceFilterForm" onsubmit="event.preventDefault(); applyHrAttendanceFilters();" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          <!-- Date -->
          <div class="lg:col-span-2">
            <label for="hrAttFilterDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date
            </label>
            <input
              type="date"
              id="hrAttFilterDate"
              value="2026-12-16"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>

          <!-- Employment Type -->
          <div class="lg:col-span-3">
            <label for="hrAttFilterEmpType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Employment Type
            </label>
            <select
              id="hrAttFilterEmpType"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Permanent">Permanent</option>
              <option value="Casual">Casual</option>
              <option value="Contract of Service (COS)">Contract of Service (COS)</option>
              <option value="Job Order (JO)">Job Order (JO)</option>
            </select>
          </div>

          <!-- Attendance Status -->
          <div class="lg:col-span-3">
            <label for="hrAttFilterStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Attendance Status
            </label>
            <select
              id="hrAttFilterStatus"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Present">Present</option>
              <option value="Absent">Absent</option>
              <option value="Late">Late</option>
              <option value="On Leave">On Leave</option>
            </select>
          </div>

          <!-- Search Personnel by Name or Employee Number -->
          <div class="sm:col-span-2 lg:col-span-4">
            <label for="hrAttFilterSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Personnel
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="hrAttFilterSearch"
                placeholder="Search by name or employee number..."
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
          <button
            type="button"
            onclick="clearHrAttendanceFilters()"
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
    <!-- 3. PRINTABLE SUMMARY & ATTENDANCE RECORDS TABLE                      -->
    <!-- ===================================================================== -->
    <div id="hrAttendancePrintableArea" class="space-y-5">
      <!-- 4 Attendance Summary Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5 sm:gap-4">
        <!-- 1. Present -->
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-emerald-600 p-4 shadow-xs">
          <div class="flex items-start justify-between gap-2">
            <div>
              <p class="text-xs font-medium text-[#64748B]">Present</p>
              <p id="hrAttCardPresent" class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">0</p>
              <p class="text-[11px] text-[#64748B] mt-1">Logged on duty</p>
            </div>
            <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
              <i data-lucide="user-check" class="w-4 h-4"></i>
            </div>
          </div>
        </div>

        <!-- 2. Absent -->
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-rose-600 p-4 shadow-xs">
          <div class="flex items-start justify-between gap-2">
            <div>
              <p class="text-xs font-medium text-[#64748B]">Absent</p>
              <p id="hrAttCardAbsent" class="text-2xl font-bold text-rose-700 mt-1 tabular-nums">0</p>
              <p class="text-[11px] text-[#64748B] mt-1">No attendance log recorded</p>
            </div>
            <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
              <i data-lucide="user-x" class="w-4 h-4"></i>
            </div>
          </div>
        </div>

        <!-- 3. Late -->
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] p-4 shadow-xs">
          <div class="flex items-start justify-between gap-2">
            <div>
              <p class="text-xs font-medium text-[#64748B]">Late</p>
              <p id="hrAttCardLate" class="text-2xl font-bold text-amber-700 mt-1 tabular-nums">0</p>
              <p class="text-[11px] text-[#64748B] mt-1">Delayed time-in entry</p>
            </div>
            <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
              <i data-lucide="clock" class="w-4 h-4"></i>
            </div>
          </div>
        </div>

        <!-- 4. On Leave -->
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0041A5] p-4 shadow-xs">
          <div class="flex items-start justify-between gap-2">
            <div>
              <p class="text-xs font-medium text-[#64748B]">On Leave</p>
              <p id="hrAttCardOnLeave" class="text-2xl font-bold text-[#0041A5] mt-1 tabular-nums">0</p>
              <p class="text-[11px] text-[#64748B] mt-1">Approved leave status</p>
            </div>
            <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
              <i data-lucide="calendar-off" class="w-4 h-4"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Attendance Records Table -->
      <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="clipboard-list" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Attendance Records</h2>
            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#475569] border border-slate-200">
              Demonstration Data
            </span>
          </div>

          <div class="flex flex-wrap items-center gap-2.5 text-xs">
            <span id="hrAttResultSummary" class="text-[11px] font-semibold text-[#64748B]">Showing 0 records</span>
            <button
              type="button"
              onclick="toggleHrAttendanceSort('personnelName')"
              class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer no-print"
            >
              <i data-lucide="arrow-up-down" class="w-3 h-3 text-[#0041A5]"></i>
              <span id="hrAttSortLabel">Sort: Name (A–Z)</span>
            </button>
          </div>
        </div>

        <div class="overflow-x-auto hr-att-scroll">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleHrAttendanceSort('personnelName')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Personnel Name</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleHrAttendanceSort('employeeNumber')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Employee Number</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleHrAttendanceSort('employmentType')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Employment Type</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleHrAttendanceSort('timeIn')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Time In</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleHrAttendanceSort('timeOut')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Time Out</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleHrAttendanceSort('totalHours')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Total Hours</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleHrAttendanceSort('status')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Attendance Status</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4 text-right no-print">Actions</th>
              </tr>
            </thead>
            <tbody id="hrAttendanceTableBody" class="divide-y divide-slate-100">
              <!-- Populated via JavaScript -->
            </tbody>
          </table>
        </div>

        <!-- Pagination Bar -->
        <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs no-print">
          <p id="hrAttPaginationText" class="text-[11px] text-[#64748B]">Page 1 of 1</p>

          <div class="flex items-center gap-1.5">
            <button
              type="button"
              id="hrAttPrevPageBtn"
              onclick="changeHrAttendancePage(hrAttCurrentPage - 1)"
              class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 disabled:opacity-45 disabled:pointer-events-none text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
            >
              <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
              <span>Previous</span>
            </button>

            <div id="hrAttPageButtons" class="flex items-center gap-1"></div>

            <button
              type="button"
              id="hrAttNextPageBtn"
              onclick="changeHrAttendancePage(hrAttCurrentPage + 1)"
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
    <!-- 4. SUBMITTED ATTENDANCE ADJUSTMENT REQUESTS (PENDING REVIEW)          -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs no-print">
      <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="file-clock" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Attendance Adjustment Requests</h2>
          <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
            Correction Queue
          </span>
        </div>

        <button
          type="button"
          onclick="openHrAttendanceAdjustmentModal()"
          class="px-3 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer self-start sm:self-auto"
        >
          <i data-lucide="plus" class="w-3.5 h-3.5"></i>
          <span>New Adjustment</span>
        </button>
      </div>

      <div class="overflow-x-auto hr-att-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-2.5 px-4">Personnel Name</th>
              <th class="py-2.5 px-4">Attendance Date</th>
              <th class="py-2.5 px-4">Current Status</th>
              <th class="py-2.5 px-4">Corrected Status</th>
              <th class="py-2.5 px-4">Corrected Time In / Out</th>
              <th class="py-2.5 px-4">Reason</th>
              <th class="py-2.5 px-4 text-right">Review Status</th>
            </tr>
          </thead>
          <tbody id="hrAdjustmentQueueBody" class="divide-y divide-slate-100">
            <!-- Populated via JavaScript -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 5. ATTENDANCE DETAILS MODAL                                           -->
  <!-- ===================================================================== -->
  <div id="hrAttendanceDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="hrAttDetailsTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeHrAttendanceDetailsModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="hrAttDetailsTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Attendance Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Daily attendance record summary.</p>
          </div>
          <button
            type="button"
            onclick="closeHrAttendanceDetailsModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Attendance Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto hr-att-scroll">
          <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Personnel Name</p>
              <p id="hrAttDetailName" class="text-sm font-bold text-[#0B2A5B] mt-0.5"></p>
              <p id="hrAttDetailEmpNo" class="text-[11px] text-[#64748B] tabular-nums"></p>
            </div>
            <span id="hrAttDetailStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Employment Type</p>
              <p id="hrAttDetailEmpType" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Attendance Date</p>
              <p id="hrAttDetailDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Time In</p>
              <p id="hrAttDetailTimeIn" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Time Out</p>
              <p id="hrAttDetailTimeOut" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Total Working Hours</p>
              <p id="hrAttDetailTotalHours" class="font-bold text-[#0041A5] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Attendance Status</p>
              <p id="hrAttDetailStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-2">
          <button
            type="button"
            id="hrAttDetailAdjustBtn"
            class="px-3 py-1.5 bg-white hover:bg-slate-50 text-[#0041A5] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="file-edit" class="w-3.5 h-3.5"></i>
            <span>Request Adjustment</span>
          </button>

          <button
            type="button"
            onclick="closeHrAttendanceDetailsModal()"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 6. ATTENDANCE ADJUSTMENT MODAL                                        -->
  <!-- ===================================================================== -->
  <div id="hrAttendanceAdjustmentModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="hrAttAdjTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeHrAttendanceAdjustmentModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-xl rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="hrAttAdjTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Attendance Adjustment Request</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">
              Submitted adjustments are queued for review without altering original attendance logs.
            </p>
          </div>
          <button
            type="button"
            onclick="closeHrAttendanceAdjustmentModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Attendance Adjustment modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <form id="hrAttendanceAdjustmentForm" onsubmit="event.preventDefault(); submitHrAttendanceAdjustment();" class="p-5 space-y-3.5 text-xs max-h-[75vh] overflow-y-auto hr-att-scroll" novalidate>
          <div id="hrAdjFormErrors" class="hidden p-3 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-[11px] font-medium space-y-1"></div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label for="hrAdjPersonnelName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Personnel Name <span class="text-rose-600">*</span>
              </label>
              <input
                type="text"
                id="hrAdjPersonnelName"
                placeholder="e.g., Engr. Maria Lourdes Santos"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>

            <div>
              <label for="hrAdjDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Attendance Date <span class="text-rose-600">*</span>
              </label>
              <input
                type="date"
                id="hrAdjDate"
                value="2026-12-16"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label for="hrAdjCurrentStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Current Attendance Status <span class="text-rose-600">*</span>
              </label>
              <select
                id="hrAdjCurrentStatus"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
                <option value="">Select Current Status</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Late">Late</option>
                <option value="On Leave">On Leave</option>
              </select>
            </div>

            <div>
              <label for="hrAdjCorrectedStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Corrected Attendance Status <span class="text-rose-600">*</span>
              </label>
              <select
                id="hrAdjCorrectedStatus"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
                <option value="">Select Corrected Status</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Late">Late</option>
                <option value="On Leave">On Leave</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label for="hrAdjCorrectedTimeIn" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Corrected Time In <span class="text-slate-400 font-normal normal-case">(If applicable)</span>
              </label>
              <input
                type="text"
                id="hrAdjCorrectedTimeIn"
                placeholder="e.g., 08:00 AM"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>

            <div>
              <label for="hrAdjCorrectedTimeOut" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Corrected Time Out <span class="text-slate-400 font-normal normal-case">(If applicable)</span>
              </label>
              <input
                type="text"
                id="hrAdjCorrectedTimeOut"
                placeholder="e.g., 05:00 PM"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>
          </div>

          <div>
            <label for="hrAdjReason" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Reason for Adjustment <span class="text-rose-600">*</span>
            </label>
            <textarea
              id="hrAdjReason"
              rows="3"
              placeholder="Provide a brief explanation for this attendance correction request..."
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
            ></textarea>
          </div>

          <!-- Confirmation Step -->
          <div id="hrAdjConfirmBox" class="hidden p-3 rounded-md bg-amber-50 border border-amber-200 text-amber-900 text-[11px]">
            <p class="font-bold">Confirm Adjustment Submission</p>
            <p class="mt-0.5">
              This request will be recorded as <span class="font-bold">Pending Review</span> without modifying the original attendance log. Click <span class="font-bold">Submit Adjustment</span> again to confirm.
            </p>
          </div>

          <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
            <button
              type="button"
              onclick="closeHrAttendanceAdjustmentModal()"
              class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              id="hrAdjSubmitBtn"
              class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="send" class="w-3.5 h-3.5"></i>
              <span id="hrAdjSubmitLabel">Submit Adjustment</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 7. TOAST NOTIFICATION CONTAINER                                       -->
  <!-- ===================================================================== -->
  <div id="hrAttToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0 no-print"></div>

  <script>
    const HR_ATTENDANCE_DEFAULT_DATE = '2026-12-16';

    const HR_ATTENDANCE_RECORDS = [
      {
        id: 'HR-ATT-1216-01',
        personnelName: 'Roberto G. Villanueva',
        employeeNumber: 'TESDA-NIR-0104',
        employmentType: 'Permanent',
        attendanceDate: '2026-12-16',
        timeIn: '07:48 AM',
        timeOut: '05:05 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'HR-ATT-1216-02',
        personnelName: 'Engr. Maria Lourdes Santos',
        employeeNumber: 'TESDA-NIR-0108',
        employmentType: 'Permanent',
        attendanceDate: '2026-12-16',
        timeIn: '08:18 AM',
        timeOut: '05:12 PM',
        totalHours: 7.5,
        status: 'Late'
      },
      {
        id: 'HR-ATT-1216-03',
        personnelName: 'Rowena S. Magbanua',
        employeeNumber: 'TESDA-NIR-0218',
        employmentType: 'Permanent',
        attendanceDate: '2026-12-16',
        timeIn: '07:52 AM',
        timeOut: '05:02 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'HR-ATT-1216-04',
        personnelName: 'Juan Miguel Dela Cruz',
        employeeNumber: 'TESDA-NIR-0211',
        employmentType: 'Permanent',
        attendanceDate: '2026-12-16',
        timeIn: '07:55 AM',
        timeOut: '05:00 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'HR-ATT-1216-05',
        personnelName: 'Angela Mae T. Navarro',
        employeeNumber: 'TESDA-NIR-0225',
        employmentType: 'Contract of Service (COS)',
        attendanceDate: '2026-12-16',
        timeIn: '—',
        timeOut: '—',
        totalHours: 0.0,
        status: 'On Leave'
      },
      {
        id: 'HR-ATT-1216-06',
        personnelName: 'Clarissa M. Mendoza',
        employeeNumber: 'TESDA-NIR-0302',
        employmentType: 'Permanent',
        attendanceDate: '2026-12-16',
        timeIn: '07:45 AM',
        timeOut: '05:04 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'HR-ATT-1216-07',
        personnelName: 'Ana Patricia Reyes',
        employeeNumber: 'TESDA-NIR-0312',
        employmentType: 'Contract of Service (COS)',
        attendanceDate: '2026-12-16',
        timeIn: '07:50 AM',
        timeOut: '05:01 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'HR-ATT-1216-08',
        personnelName: 'Carlos Eduardo Lim',
        employeeNumber: 'TESDA-NIR-0309',
        employmentType: 'Job Order (JO)',
        attendanceDate: '2026-12-16',
        timeIn: '08:22 AM',
        timeOut: '05:06 PM',
        totalHours: 7.5,
        status: 'Late'
      },
      {
        id: 'HR-ATT-1216-09',
        personnelName: 'Derrick John P. Alcala',
        employeeNumber: 'TESDA-NIR-0317',
        employmentType: 'Casual',
        attendanceDate: '2026-12-16',
        timeIn: '—',
        timeOut: '—',
        totalHours: 0.0,
        status: 'Absent'
      },
      {
        id: 'HR-ATT-1215-01',
        personnelName: 'Roberto G. Villanueva',
        employeeNumber: 'TESDA-NIR-0104',
        employmentType: 'Permanent',
        attendanceDate: '2026-12-15',
        timeIn: '07:50 AM',
        timeOut: '05:00 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'HR-ATT-1215-02',
        personnelName: 'Carlos Eduardo Lim',
        employeeNumber: 'TESDA-NIR-0309',
        employmentType: 'Job Order (JO)',
        attendanceDate: '2026-12-15',
        timeIn: '—',
        timeOut: '—',
        totalHours: 0.0,
        status: 'On Leave'
      }
    ];

    const HR_ATT_PAGE_SIZE = 6;

    let hrAttendanceAdjustments = [
      {
        id: 'ADJ-001',
        personnelName: 'Engr. Maria Lourdes Santos',
        attendanceDate: '2026-12-16',
        currentStatus: 'Late',
        correctedStatus: 'Present',
        correctedTimeIn: '08:00 AM',
        correctedTimeOut: '05:12 PM',
        reason: 'Official field coordination prior to morning arrival.',
        reviewStatus: 'Pending Review'
      }
    ];

    let hrFilteredAttendance = [];
    let hrAttCurrentPage = 1;
    let hrAttSortField = 'personnelName';
    let hrAttSortAsc = true;
    let hrAdjConfirmed = false;

    function escapeHrAttHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function formatHrAttDate(isoStr) {
      if (!isoStr) return '—';
      const parts = isoStr.split('-');
      if (parts.length !== 3) return isoStr;
      const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      if (Number.isNaN(d.getTime())) return isoStr;
      return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function getHrAttStatusBadgeHtml(status) {
      switch (status) {
        case 'Present':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Present</span>';
        case 'Absent':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">Absent</span>';
        case 'Late':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Late</span>';
        case 'On Leave':
        default:
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200">On Leave</span>';
      }
    }

    function getHrAttFilters() {
      return {
        date: document.getElementById('hrAttFilterDate')?.value || '',
        employmentType: document.getElementById('hrAttFilterEmpType')?.value || 'All',
        status: document.getElementById('hrAttFilterStatus')?.value || 'All',
        search: (document.getElementById('hrAttFilterSearch')?.value || '').trim().toLowerCase()
      };
    }

    function updateHrAttFilterLabel(filters) {
      const labelEl = document.getElementById('hrAttFilterStatusLabel');
      if (!labelEl) return;

      const datePart = filters.date ? `Date: ${formatHrAttDate(filters.date)}` : 'All Dates';
      const typePart = filters.employmentType === 'All' ? 'All Types' : filters.employmentType;
      const statusPart = filters.status === 'All' ? 'All Statuses' : filters.status;
      const searchPart = filters.search ? ` • Search: "${filters.search}"` : '';

      labelEl.textContent = `${datePart} • ${typePart} • ${statusPart}${searchPart}`;
    }

    function updateHrAttSummaryCards(records) {
      const present = records.filter((r) => r.status === 'Present').length;
      const absent = records.filter((r) => r.status === 'Absent').length;
      const late = records.filter((r) => r.status === 'Late').length;
      const onLeave = records.filter((r) => r.status === 'On Leave').length;

      const pEl = document.getElementById('hrAttCardPresent');
      const aEl = document.getElementById('hrAttCardAbsent');
      const lEl = document.getElementById('hrAttCardLate');
      const oEl = document.getElementById('hrAttCardOnLeave');

      if (pEl) pEl.textContent = String(present);
      if (aEl) aEl.textContent = String(absent);
      if (lEl) lEl.textContent = String(late);
      if (oEl) oEl.textContent = String(onLeave);
    }

    function sortHrAttendanceList(list) {
      const sorted = [...list];
      sorted.sort((a, b) => {
        let cmp = 0;
        if (hrAttSortField === 'totalHours') {
          cmp = Number(a.totalHours || 0) - Number(b.totalHours || 0);
        } else {
          const valA = String(a[hrAttSortField] ?? '').toLowerCase();
          const valB = String(b[hrAttSortField] ?? '').toLowerCase();
          cmp = valA.localeCompare(valB);
        }
        if (cmp === 0) {
          cmp = a.employeeNumber.localeCompare(b.employeeNumber);
        }
        return hrAttSortAsc ? cmp : -cmp;
      });
      return sorted;
    }

    function toggleHrAttendanceSort(field) {
      if (hrAttSortField === field) {
        hrAttSortAsc = !hrAttSortAsc;
      } else {
        hrAttSortField = field;
        hrAttSortAsc = true;
      }

      const labels = {
        personnelName: 'Name',
        employeeNumber: 'Emp #',
        employmentType: 'Type',
        timeIn: 'Time In',
        timeOut: 'Time Out',
        totalHours: 'Hours',
        status: 'Status'
      };
      const labelEl = document.getElementById('hrAttSortLabel');
      if (labelEl) {
        const dir = hrAttSortAsc
          ? (field === 'totalHours' ? 'Low–High' : 'A–Z')
          : (field === 'totalHours' ? 'High–Low' : 'Z–A');
        labelEl.textContent = `Sort: ${labels[field] || field} (${dir})`;
      }

      hrFilteredAttendance = sortHrAttendanceList(hrFilteredAttendance);
      renderHrAttendanceTable();
    }

    function computeFilteredAttendance() {
      const filters = getHrAttFilters();
      updateHrAttFilterLabel(filters);

      const matched = HR_ATTENDANCE_RECORDS.filter((rec) => {
        if (filters.date && rec.attendanceDate !== filters.date) return false;
        if (filters.employmentType !== 'All' && rec.employmentType !== filters.employmentType) return false;
        if (filters.status !== 'All' && rec.status !== filters.status) return false;

        if (filters.search) {
          const nameMatch = (rec.personnelName || '').toLowerCase().includes(filters.search);
          const empMatch = (rec.employeeNumber || '').toLowerCase().includes(filters.search);
          if (!nameMatch && !empMatch) return false;
        }

        return true;
      });

      updateHrAttSummaryCards(matched);
      hrFilteredAttendance = sortHrAttendanceList(matched);
    }

    function applyHrAttendanceFilters(resetPage = true) {
      if (resetPage) hrAttCurrentPage = 1;
      computeFilteredAttendance();
      renderHrAttendanceTable();
    }

    function clearHrAttendanceFilters() {
      const dateEl = document.getElementById('hrAttFilterDate');
      const typeEl = document.getElementById('hrAttFilterEmpType');
      const statusEl = document.getElementById('hrAttFilterStatus');
      const searchEl = document.getElementById('hrAttFilterSearch');

      if (dateEl) dateEl.value = HR_ATTENDANCE_DEFAULT_DATE;
      if (typeEl) typeEl.value = 'All';
      if (statusEl) statusEl.value = 'All';
      if (searchEl) searchEl.value = '';

      hrAttCurrentPage = 1;
      computeFilteredAttendance();
      renderHrAttendanceTable();
      showHrAttToast('Attendance filters reset to defaults.', 'info');
    }

    function refreshHrAttendanceRecords() {
      computeFilteredAttendance();
      renderHrAttendanceTable();
      renderHrAdjustmentQueue();
      showHrAttToast('Attendance records refreshed.', 'info');
    }

    function changeHrAttendancePage(page) {
      const totalPages = Math.max(1, Math.ceil(hrFilteredAttendance.length / HR_ATT_PAGE_SIZE));
      if (page < 1 || page > totalPages) return;
      hrAttCurrentPage = page;
      renderHrAttendanceTable();
    }

    function renderHrAttendanceTable() {
      const tbody = document.getElementById('hrAttendanceTableBody');
      const summaryEl = document.getElementById('hrAttResultSummary');
      const pageTextEl = document.getElementById('hrAttPaginationText');
      const pageBtnsEl = document.getElementById('hrAttPageButtons');
      const prevBtn = document.getElementById('hrAttPrevPageBtn');
      const nextBtn = document.getElementById('hrAttNextPageBtn');

      if (!tbody) return;

      const totalCount = hrFilteredAttendance.length;
      const totalPages = Math.max(1, Math.ceil(totalCount / HR_ATT_PAGE_SIZE));
      if (hrAttCurrentPage > totalPages) hrAttCurrentPage = totalPages;

      const startIdx = (hrAttCurrentPage - 1) * HR_ATT_PAGE_SIZE;
      const pageRows = hrFilteredAttendance.slice(startIdx, startIdx + HR_ATT_PAGE_SIZE);

      if (summaryEl) {
        summaryEl.textContent = `Showing ${totalCount} ${totalCount === 1 ? 'record' : 'records'}`;
      }

      if (totalCount === 0) {
        if (pageTextEl) pageTextEl.textContent = 'Page 0 of 0';
        if (prevBtn) prevBtn.disabled = true;
        if (nextBtn) nextBtn.disabled = true;
        if (pageBtnsEl) pageBtnsEl.innerHTML = '';

        tbody.innerHTML = `
          <tr>
            <td colspan="8" class="py-10 px-4 text-center">
              <div class="max-w-sm mx-auto space-y-1.5">
                <p class="text-xs font-bold text-[#0B2A5B]">No attendance records match the selected filters</p>
                <p class="text-[11px] text-[#64748B]">
                  Try changing the date, employment type, or attendance status, or click Clear Filters.
                </p>
              </div>
            </td>
          </tr>
        `;
        if (window.lucide) lucide.createIcons();
        return;
      }

      const showFrom = startIdx + 1;
      const showTo = Math.min(startIdx + HR_ATT_PAGE_SIZE, totalCount);
      if (pageTextEl) {
        pageTextEl.textContent = `Showing ${showFrom}–${showTo} of ${totalCount} • Page ${hrAttCurrentPage} of ${totalPages}`;
      }
      if (prevBtn) prevBtn.disabled = hrAttCurrentPage <= 1;
      if (nextBtn) nextBtn.disabled = hrAttCurrentPage >= totalPages;

      if (pageBtnsEl) {
        let btns = '';
        for (let p = 1; p <= totalPages; p++) {
          const isActive = p === hrAttCurrentPage;
          btns += `
            <button
              type="button"
              onclick="changeHrAttendancePage(${p})"
              class="w-7 h-7 rounded-md text-[11px] font-semibold transition cursor-pointer ${
                isActive
                  ? 'bg-[#0041A5] text-white'
                  : 'bg-white border border-slate-300 text-[#475569] hover:bg-slate-50'
              }"
            >
              ${p}
            </button>
          `;
        }
        pageBtnsEl.innerHTML = btns;
      }

      tbody.innerHTML = pageRows
        .map((rec) => {
          const safeId = escapeHrAttHtml(rec.id);
          const hoursText = `${Number(rec.totalHours || 0).toFixed(1)} hrs`;
          return `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeHrAttHtml(rec.personnelName)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrAttHtml(rec.employeeNumber)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrAttHtml(rec.employmentType)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrAttHtml(rec.timeIn)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrAttHtml(rec.timeOut)}</td>
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap tabular-nums">${escapeHrAttHtml(hoursText)}</td>
              <td class="py-3 px-4 whitespace-nowrap">${getHrAttStatusBadgeHtml(rec.status)}</td>
              <td class="py-3 px-4 text-right whitespace-nowrap no-print">
                <button
                  type="button"
                  onclick="openHrAttendanceDetailsModal('${safeId}')"
                  class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0041A5] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="eye" class="w-3 h-3"></i>
                  <span>View Details</span>
                </button>
              </td>
            </tr>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    function openHrAttendanceDetailsModal(recordId) {
      const rec = HR_ATTENDANCE_RECORDS.find((r) => r.id === recordId);
      if (!rec) return;

      document.getElementById('hrAttDetailName').textContent = rec.personnelName;
      document.getElementById('hrAttDetailEmpNo').textContent = `Employee Number: ${rec.employeeNumber}`;
      document.getElementById('hrAttDetailEmpType').textContent = rec.employmentType;
      document.getElementById('hrAttDetailDate').textContent = formatHrAttDate(rec.attendanceDate);
      document.getElementById('hrAttDetailTimeIn').textContent = rec.timeIn;
      document.getElementById('hrAttDetailTimeOut').textContent = rec.timeOut;
      document.getElementById('hrAttDetailTotalHours').textContent = `${Number(rec.totalHours || 0).toFixed(1)} hours`;
      document.getElementById('hrAttDetailStatusText').textContent = rec.status;

      const badgeEl = document.getElementById('hrAttDetailStatusBadge');
      if (badgeEl) {
        if (rec.status === 'Present') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
        } else if (rec.status === 'Absent') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200';
        } else if (rec.status === 'Late') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200';
        } else {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200';
        }
        badgeEl.textContent = rec.status;
      }

      const adjBtn = document.getElementById('hrAttDetailAdjustBtn');
      if (adjBtn) {
        adjBtn.onclick = function () {
          closeHrAttendanceDetailsModal();
          openHrAttendanceAdjustmentModal({
            personnelName: rec.personnelName,
            attendanceDate: rec.attendanceDate,
            currentStatus: rec.status,
            correctedTimeIn: rec.timeIn !== '—' ? rec.timeIn : '',
            correctedTimeOut: rec.timeOut !== '—' ? rec.timeOut : ''
          });
        };
      }

      const modal = document.getElementById('hrAttendanceDetailsModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    function closeHrAttendanceDetailsModal() {
      const modal = document.getElementById('hrAttendanceDetailsModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    function resetAdjustmentConfirmation() {
      hrAdjConfirmed = false;
      const box = document.getElementById('hrAdjConfirmBox');
      const label = document.getElementById('hrAdjSubmitLabel');
      if (box) box.classList.add('hidden');
      if (label) label.textContent = 'Submit Adjustment';
    }

    function openHrAttendanceAdjustmentModal(prefill = null) {
      const errBox = document.getElementById('hrAdjFormErrors');
      if (errBox) {
        errBox.classList.add('hidden');
        errBox.innerHTML = '';
      }

      const activeFilterDate = document.getElementById('hrAttFilterDate')?.value || HR_ATTENDANCE_DEFAULT_DATE;

      document.getElementById('hrAdjPersonnelName').value = prefill?.personnelName || '';
      document.getElementById('hrAdjDate').value = prefill?.attendanceDate || activeFilterDate;
      document.getElementById('hrAdjCurrentStatus').value = prefill?.currentStatus || '';
      document.getElementById('hrAdjCorrectedStatus').value = prefill?.correctedStatus || '';
      document.getElementById('hrAdjCorrectedTimeIn').value = prefill?.correctedTimeIn || '';
      document.getElementById('hrAdjCorrectedTimeOut').value = prefill?.correctedTimeOut || '';
      document.getElementById('hrAdjReason').value = '';

      resetAdjustmentConfirmation();

      const modal = document.getElementById('hrAttendanceAdjustmentModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    function closeHrAttendanceAdjustmentModal() {
      const modal = document.getElementById('hrAttendanceAdjustmentModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      resetAdjustmentConfirmation();
    }

    function validateAdjustmentPayload(payload) {
      const errors = [];
      if (!payload.personnelName) errors.push('Personnel Name is required.');
      if (!payload.attendanceDate) errors.push('Attendance Date is required.');
      if (!payload.currentStatus) errors.push('Current Attendance Status is required.');
      if (!payload.correctedStatus) errors.push('Corrected Attendance Status is required.');
      if (!payload.reason) errors.push('Reason for Adjustment is required.');
      return errors;
    }

    function submitHrAttendanceAdjustment() {
      const payload = {
        personnelName: (document.getElementById('hrAdjPersonnelName')?.value || '').trim(),
        attendanceDate: document.getElementById('hrAdjDate')?.value || '',
        currentStatus: document.getElementById('hrAdjCurrentStatus')?.value || '',
        correctedStatus: document.getElementById('hrAdjCorrectedStatus')?.value || '',
        correctedTimeIn: (document.getElementById('hrAdjCorrectedTimeIn')?.value || '').trim(),
        correctedTimeOut: (document.getElementById('hrAdjCorrectedTimeOut')?.value || '').trim(),
        reason: (document.getElementById('hrAdjReason')?.value || '').trim()
      };

      const errors = validateAdjustmentPayload(payload);
      const errBox = document.getElementById('hrAdjFormErrors');

      if (errors.length > 0) {
        resetAdjustmentConfirmation();
        if (errBox) {
          errBox.classList.remove('hidden');
          errBox.innerHTML = errors.map((msg) => `<p>${escapeHrAttHtml(msg)}</p>`).join('');
        }
        return;
      }

      if (errBox) {
        errBox.classList.add('hidden');
        errBox.innerHTML = '';
      }

      if (!hrAdjConfirmed) {
        hrAdjConfirmed = true;
        const box = document.getElementById('hrAdjConfirmBox');
        const label = document.getElementById('hrAdjSubmitLabel');
        if (box) box.classList.remove('hidden');
        if (label) label.textContent = 'Confirm & Submit';
        return;
      }

      hrAttendanceAdjustments.unshift({
        id: `ADJ-${Date.now()}`,
        personnelName: payload.personnelName,
        attendanceDate: payload.attendanceDate,
        currentStatus: payload.currentStatus,
        correctedStatus: payload.correctedStatus,
        correctedTimeIn: payload.correctedTimeIn || '—',
        correctedTimeOut: payload.correctedTimeOut || '—',
        reason: payload.reason,
        reviewStatus: 'Pending Review'
      });

      renderHrAdjustmentQueue();
      closeHrAttendanceAdjustmentModal();
      showHrAttToast(
        `Attendance adjustment for ${payload.personnelName} submitted as Pending Review.`,
        'success'
      );
    }

    function renderHrAdjustmentQueue() {
      const tbody = document.getElementById('hrAdjustmentQueueBody');
      if (!tbody) return;

      if (!hrAttendanceAdjustments.length) {
        tbody.innerHTML = `
          <tr>
            <td colspan="7" class="py-6 px-4 text-center text-xs text-[#64748B]">
              No attendance adjustment requests submitted yet.
            </td>
          </tr>
        `;
        return;
      }

      tbody.innerHTML = hrAttendanceAdjustments
        .map((adj) => {
          const timeSummary = `${adj.correctedTimeIn} / ${adj.correctedTimeOut}`;
          return `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeHrAttHtml(adj.personnelName)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrAttHtml(formatHrAttDate(adj.attendanceDate))}</td>
              <td class="py-3 px-4 whitespace-nowrap">${getHrAttStatusBadgeHtml(adj.currentStatus)}</td>
              <td class="py-3 px-4 whitespace-nowrap">${getHrAttStatusBadgeHtml(adj.correctedStatus)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrAttHtml(timeSummary)}</td>
              <td class="py-3 px-4 text-[#475569] max-w-xs">${escapeHrAttHtml(adj.reason)}</td>
              <td class="py-3 px-4 text-right whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                  ${escapeHrAttHtml(adj.reviewStatus)}
                </span>
              </td>
            </tr>
          `;
        })
        .join('');
    }

    function exportHrAttendanceFilteredCsv() {
      computeFilteredAttendance();

      const headers = [
        'Data Note',
        'Personnel Name',
        'Employee Number',
        'Employment Type',
        'Attendance Date',
        'Time In',
        'Time Out',
        'Total Hours',
        'Attendance Status'
      ];

      const rows = hrFilteredAttendance.map((rec) => [
        'DEMONSTRATION DATA',
        rec.personnelName,
        rec.employeeNumber,
        rec.employmentType,
        rec.attendanceDate,
        rec.timeIn,
        rec.timeOut,
        Number(rec.totalHours || 0).toFixed(1),
        rec.status
      ]);

      const escapeCsv = (val) => `"${String(val ?? '').replace(/"/g, '""')}"`;
      const csvContent = [headers, ...rows]
        .map((line) => line.map(escapeCsv).join(','))
        .join('\r\n');

      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      const selectedDate = document.getElementById('hrAttFilterDate')?.value || HR_ATTENDANCE_DEFAULT_DATE;
      link.setAttribute('href', url);
      link.setAttribute('download', `hr-attendance-report-${selectedDate}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);

      showHrAttToast(
        `Exported ${hrFilteredAttendance.length} filtered attendance ${hrFilteredAttendance.length === 1 ? 'record' : 'records'} to CSV.`,
        'success'
      );
    }

    function printHrAttendanceSummary() {
      computeFilteredAttendance();
      renderHrAttendanceTable();
      showHrAttToast('Preparing attendance summary for printing.', 'info');
      setTimeout(() => window.print(), 120);
    }

    function showHrAttToast(message, type = 'info') {
      const container = document.getElementById('hrAttToastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      const isSuccess = type === 'success';
      const borderClass = isSuccess ? 'border-l-4 border-l-emerald-600' : 'border-l-4 border-l-[#0041A5]';
      const iconName = isSuccess ? 'check-circle-2' : 'info';
      const iconColor = isSuccess ? 'text-emerald-700' : 'text-[#0041A5]';

      toast.className = `pointer-events-auto bg-white border border-slate-200 ${borderClass} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B]`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-4 h-4 ${iconColor} shrink-0 mt-0.5"></i>
        <p class="flex-1 leading-snug font-medium">${escapeHrAttHtml(message)}</p>
      `;

      container.appendChild(toast);
      if (window.lucide) lucide.createIcons();

      setTimeout(() => {
        toast.classList.add('opacity-0');
        toast.classList.add('transition-opacity');
        toast.classList.add('duration-300');
        setTimeout(() => {
          if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 300);
      }, 3200);
    }

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeHrAttendanceDetailsModal();
        closeHrAttendanceAdjustmentModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      computeFilteredAttendance();
      renderHrAttendanceTable();
      renderHrAdjustmentQueue();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection