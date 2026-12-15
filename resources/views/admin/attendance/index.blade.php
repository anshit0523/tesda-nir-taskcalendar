@extends('layouts.main')

@section('title', 'Attendance Management')
@section('breadcrumb', 'Dashboard / Attendance Management')
@section('page_title', 'Attendance Management')

@push('styles')
  <style>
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
  </style>
@endpush

@section('content')
  <!-- ===================================================================== -->
  <!-- 1. PAGE HEADER ACTION ROW                                             -->
  <!-- ===================================================================== -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2.5 border-b border-slate-200 -mt-2">
    <div>
      <h2 class="text-sm font-bold text-[#0B2A5B]">Attendance Management</h2>
      <p class="text-xs text-[#64748B] mt-0.5">
        Monitor and review personnel attendance records, daily time entries, and attendance status across <span class="font-semibold text-[#1E293B]">TESDA NIR</span>.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
      <button
        type="button"
        id="refreshAttendanceBtn"
        class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
      >
        <i data-lucide="refresh-cw" id="refreshAttendanceIcon" class="w-3.5 h-3.5 text-[#0041A5]"></i>
        <span>Refresh</span>
      </button>

      <button
        type="button"
        id="exportAttendanceCsvBtn"
        class="px-3.5 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
      >
        <i data-lucide="download" class="w-3.5 h-3.5"></i>
        <span>Export Report</span>
      </button>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 2. ATTENDANCE INFORMATION NOTICE                                      -->
  <!-- ===================================================================== -->
  <div class="mt-2.5 px-3.5 py-2 rounded-lg bg-amber-50/90 border border-amber-200 text-amber-900 text-xs flex items-start sm:items-center gap-2.5">
    <i data-lucide="info" class="w-4 h-4 text-[#F59E0B] shrink-0 mt-0.5 sm:mt-0"></i>
    <span>
      <strong>Demonstration Notice:</strong> Attendance records displayed are demonstration data. Actual attendance records will be connected to the approved biometric attendance system during backend integration.
    </span>
  </div>

  <!-- Transient Action Toast Banner -->
  <div id="attendanceToastBanner" class="hidden mt-2.5 px-4 py-2.5 rounded-lg bg-blue-50 border border-blue-200 text-[#0B2A5B] text-xs flex items-center justify-between shadow-2xs" role="status" aria-live="polite">
    <div class="flex items-center gap-2">
      <i data-lucide="check-circle-2" id="attendanceToastIcon" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
      <span id="attendanceToastMessage" class="font-medium">Attendance records updated.</span>
    </div>
    <button type="button" id="closeAttendanceToastBtn" class="text-[#0041A5] hover:text-[#0B2A5B] cursor-pointer" aria-label="Dismiss notification">
      <i data-lucide="x" class="w-3.5 h-3.5"></i>
    </button>
  </div>

  <!-- ===================================================================== -->
  <!-- 3. ATTENDANCE OVERVIEW (4 COMPACT SUMMARY CARDS)                      -->
  <!-- ===================================================================== -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-3">
    <!-- Present -->
    <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-2xs flex items-start justify-between gap-2">
      <div>
        <div class="flex items-center gap-1.5">
          <p class="text-xs font-semibold text-[#64748B]">Present</p>
          <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">Demo</span>
        </div>
        <p id="overviewCountPresent" class="text-xl font-bold text-emerald-700 mt-1">0</p>
        <p class="text-[11px] text-[#64748B] mt-0.5">Logged in on schedule</p>
      </div>
      <div class="p-2 rounded-lg bg-emerald-50 text-emerald-700 shrink-0">
        <i data-lucide="user-check" class="w-4 h-4"></i>
      </div>
    </div>

    <!-- Absent -->
    <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-2xs flex items-start justify-between gap-2">
      <div>
        <div class="flex items-center gap-1.5">
          <p class="text-xs font-semibold text-[#64748B]">Absent</p>
          <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">Demo</span>
        </div>
        <p id="overviewCountAbsent" class="text-xl font-bold text-rose-700 mt-1">0</p>
        <p class="text-[11px] text-[#64748B] mt-0.5">No daily time entry</p>
      </div>
      <div class="p-2 rounded-lg bg-rose-50 text-rose-700 shrink-0">
        <i data-lucide="user-x" class="w-4 h-4"></i>
      </div>
    </div>

    <!-- Late -->
    <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-2xs flex items-start justify-between gap-2">
      <div>
        <div class="flex items-center gap-1.5">
          <p class="text-xs font-semibold text-[#64748B]">Late</p>
          <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">Demo</span>
        </div>
        <p id="overviewCountLate" class="text-xl font-bold text-amber-600 mt-1">0</p>
        <p class="text-[11px] text-[#64748B] mt-0.5">Arrived past grace period</p>
      </div>
      <div class="p-2 rounded-lg bg-amber-50 text-amber-600 shrink-0">
        <i data-lucide="clock" class="w-4 h-4"></i>
      </div>
    </div>

    <!-- On Leave -->
    <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-2xs flex items-start justify-between gap-2">
      <div>
        <div class="flex items-center gap-1.5">
          <p class="text-xs font-semibold text-[#64748B]">On Leave</p>
          <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">Demo</span>
        </div>
        <p id="overviewCountLeave" class="text-xl font-bold text-[#0041A5] mt-1">0</p>
        <p class="text-[11px] text-[#64748B] mt-0.5">Approved leave absence</p>
      </div>
      <div class="p-2 rounded-lg bg-blue-50 text-[#0041A5] shrink-0">
        <i data-lucide="calendar-off" class="w-4 h-4"></i>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 4. ATTENDANCE FILTERS                                                 -->
  <!-- ===================================================================== -->
  <div class="bg-white rounded-lg border border-slate-200 mt-3 shadow-2xs overflow-hidden">
    <div class="px-4 py-2.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <i data-lucide="filter" class="w-3.5 h-3.5 text-[#0041A5]"></i>
        <h3 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Filter Attendance Records</h3>
      </div>
      <span class="text-[11px] text-[#64748B]">Filter demonstration entries by personnel, date, employment type, or status</span>
    </div>

    <div class="p-3.5">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search Personnel by Name -->
        <div class="sm:col-span-2 lg:col-span-4">
          <label for="filterPersonnelSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search Personnel
          </label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </div>
            <input
              type="text"
              id="filterPersonnelSearch"
              placeholder="Search employee name..."
              class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Attendance Date -->
        <div class="lg:col-span-2">
          <label for="filterAttendanceDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Attendance Date
          </label>
          <input
            type="date"
            id="filterAttendanceDate"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
        </div>

        <!-- Employment Type -->
        <div class="lg:col-span-3">
          <label for="filterEmploymentType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Employment Type
          </label>
          <select
            id="filterEmploymentType"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All</option>
            <option value="Permanent">Permanent</option>
            <option value="Casual">Casual</option>
            <option value="Contract of Service (COS)">Contract of Service (COS)</option>
            <option value="Job Order (JO)">Job Order (JO)</option>
          </select>
        </div>

        <!-- Attendance Status -->
        <div class="lg:col-span-3">
          <label for="filterAttendanceStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Attendance Status
          </label>
          <select
            id="filterAttendanceStatus"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Status</option>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
            <option value="Late">Late</option>
            <option value="On Leave">On Leave</option>
            <option value="Half Day">Half Day</option>
            <option value="Undertime">Undertime</option>
          </select>
        </div>
      </div>

      <!-- Filter Action Buttons -->
      <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
        <button
          type="button"
          id="clearAttendanceFiltersBtn"
          class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
        >
          <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
          <span>Clear Filters</span>
        </button>

        <button
          type="button"
          id="applyAttendanceFiltersBtn"
          class="px-3.5 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
        >
          <i data-lucide="check" class="w-3.5 h-3.5"></i>
          <span>Apply Filters</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 5. ATTENDANCE RECORDS TABLE                                           -->
  <!-- ===================================================================== -->
  <div class="bg-white rounded-lg border border-slate-200 overflow-hidden mt-3 shadow-2xs">
    <!-- Table Header Bar -->
    <div class="px-5 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <i data-lucide="clipboard-list" class="w-4 h-4 text-[#0041A5]"></i>
        <h3 class="text-sm font-bold text-[#0B2A5B]">Personnel Daily Attendance Records</h3>
        <span id="attendanceRecordCountBadge" class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-blue-50 text-[#0041A5] border border-blue-100">
          0 records
        </span>
      </div>

      <div class="flex items-center gap-2 text-[11px] text-[#64748B]">
        <span>Sorted by Date:</span>
        <button
          type="button"
          id="sortDateToggleBtn"
          class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-100 text-[#0B2A5B] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          title="Toggle sort order by date"
        >
          <span id="sortDateDirectionLabel">Newest First</span>
          <i data-lucide="arrow-up-down" class="w-3 h-3 text-[#0041A5]"></i>
        </button>
      </div>
    </div>

    <!-- Responsive Table Wrapper -->
    <div class="overflow-x-auto table-scroll">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50/80 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
            <th class="py-3 px-4">Employee</th>
            <th class="py-3 px-4">Employment Type</th>
            <th class="py-3 px-4">
              <button type="button" id="thSortDateBtn" class="inline-flex items-center gap-1 hover:text-[#0041A5] transition cursor-pointer font-semibold">
                <span>Date</span>
                <i data-lucide="chevrons-up-down" class="w-3 h-3"></i>
              </button>
            </th>
            <th class="py-3 px-4">Time In</th>
            <th class="py-3 px-4">Time Out</th>
            <th class="py-3 px-4">Total Hours</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody id="attendanceTableBody" class="divide-y divide-slate-100">
          <!-- Populated dynamically via JavaScript -->
        </tbody>
      </table>
    </div>

    <!-- Pagination Footer -->
    <div class="px-5 py-3 border-t border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
      <div class="flex flex-wrap items-center gap-3 text-[#64748B]">
        <span id="attendancePaginationSummary">Showing <strong class="text-[#1E293B]">0</strong> to <strong class="text-[#1E293B]">0</strong> of <strong class="text-[#1E293B]">0</strong> entries</span>
        <span class="hidden sm:inline text-slate-300">|</span>
        <div class="inline-flex items-center gap-1.5">
          <label for="attendancePageSizeSelect" class="text-[11px] font-medium text-[#64748B]">Rows:</label>
          <select
            id="attendancePageSizeSelect"
            class="px-2 py-1 text-xs font-semibold text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] transition cursor-pointer"
          >
            <option value="8" selected>8</option>
            <option value="12">12</option>
            <option value="20">20</option>
          </select>
        </div>
      </div>

      <div id="attendancePaginationControls" class="inline-flex items-center gap-1 self-start sm:self-auto" aria-label="Attendance records pagination">
        <!-- Rendered dynamically via JavaScript -->
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 6. ATTENDANCE DETAILS MODAL (READ-ONLY DEMONSTRATION)                 -->
  <!-- ===================================================================== -->
  <div id="attendanceDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="attendance-modal-title" role="dialog" aria-modal="true">
    <div id="attendanceDetailsBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0041A5] transition-all">
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-5 py-4 border-b border-slate-200 bg-slate-50/80">
          <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-lg bg-blue-50 border border-blue-100 text-[#0041A5]">
              <i data-lucide="user-check" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <h3 id="attendance-modal-title" class="text-sm font-bold text-[#0B2A5B]">Attendance Record Details</h3>
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded bg-amber-100 text-amber-900 border border-amber-200">
                  Demonstration Data
                </span>
              </div>
              <p class="text-[11px] text-[#64748B] mt-0.5">Read-only personnel daily attendance summary preview.</p>
            </div>
          </div>

          <button type="button" id="closeAttendanceModalTopBtn" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="px-5 py-4 space-y-3.5 max-h-[75vh] overflow-y-auto table-scroll text-xs">
          <!-- Demonstration Indicator Box -->
          <div class="p-2.5 rounded-lg bg-amber-50/80 border border-amber-200 text-amber-900 text-[11px] flex items-center gap-2">
            <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B] shrink-0"></i>
            <span>This record is sample demonstration data for frontend preview and is not an official Daily Time Record (DTR).</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="p-3 rounded-lg border border-slate-200 bg-white sm:col-span-2">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Employee Name</p>
              <p id="modalEmpName" class="font-bold text-[#1E293B]"></p>
            </div>

            <div class="p-3 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Employment Type</p>
              <p id="modalEmpType" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Attendance Date</p>
              <p id="modalAttDate" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Time In</p>
              <p id="modalTimeIn" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Time Out</p>
              <p id="modalTimeOut" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Total Hours</p>
              <p id="modalTotalHours" class="font-bold text-[#0B2A5B]"></p>
            </div>

            <div class="p-3 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Attendance Status</p>
              <div id="modalAttStatusBadge"></div>
            </div>
          </div>

          <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Remarks</p>
            <p id="modalAttRemarks" class="text-[#334155] leading-relaxed"></p>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-2">
          <span class="text-[11px] text-[#64748B] inline-flex items-center gap-1">
            <i data-lucide="lock" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Read-only demonstration view</span>
          </span>
          <button
            type="button"
            id="closeAttendanceModalFooterBtn"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      'use strict';

      // =========================================================================
      // 1. DEMONSTRATION ATTENDANCE RECORDS DATA
      // =========================================================================
      const DEMO_REFERENCE_DATE = '2026-12-15';

      const demonstrationRecords = [
        {
          recordId: 'ATT-DEMO-001',
          employeeName: 'Sample Personnel 01 (Dela Cruz, J.)',
          employmentType: 'Permanent',
          date: '2026-12-15',
          timeIn: '07:54 AM',
          timeOut: '05:03 PM',
          totalHours: '8h 09m',
          status: 'Present',
          remarks: 'Demonstration entry: Regular morning and afternoon biometric time logs recorded.'
        },
        {
          recordId: 'ATT-DEMO-002',
          employeeName: 'Sample Personnel 02 (Santos, M.)',
          employmentType: 'Permanent',
          date: '2026-12-15',
          timeIn: '08:22 AM',
          timeOut: '05:05 PM',
          totalHours: '7h 43m',
          status: 'Late',
          remarks: 'Demonstration entry: Morning arrival logged 22 minutes past 08:00 AM standard schedule.'
        },
        {
          recordId: 'ATT-DEMO-003',
          employeeName: 'Sample Personnel 03 (Reyes, A.)',
          employmentType: 'Casual',
          date: '2026-12-15',
          timeIn: '07:48 AM',
          timeOut: '05:01 PM',
          totalHours: '8h 13m',
          status: 'Present',
          remarks: 'Demonstration entry: Full workday attendance recorded.'
        },
        {
          recordId: 'ATT-DEMO-004',
          employeeName: 'Sample Personnel 04 (Mendoza, C.)',
          employmentType: 'Permanent',
          date: '2026-12-15',
          timeIn: '--',
          timeOut: '--',
          totalHours: '0h 00m',
          status: 'On Leave',
          remarks: 'Demonstration entry: Filed approved vacation leave for December 15, 2026.'
        },
        {
          recordId: 'ATT-DEMO-005',
          employeeName: 'Sample Personnel 05 (Bautista, E.)',
          employmentType: 'Job Order (JO)',
          date: '2026-12-15',
          timeIn: '07:59 AM',
          timeOut: '12:02 PM',
          totalHours: '4h 03m',
          status: 'Half Day',
          remarks: 'Demonstration entry: Morning session completed; afternoon half-day absence noted.'
        },
        {
          recordId: 'ATT-DEMO-006',
          employeeName: 'Sample Personnel 06 (Villanueva, R.)',
          employmentType: 'Contract of Service (COS)',
          date: '2026-12-15',
          timeIn: '08:00 AM',
          timeOut: '03:45 PM',
          totalHours: '6h 45m',
          status: 'Undertime',
          remarks: 'Demonstration entry: Early afternoon departure logged at 03:45 PM (1h 15m undertime).'
        },
        {
          recordId: 'ATT-DEMO-007',
          employeeName: 'Sample Personnel 07 (Lim, C.)',
          employmentType: 'Job Order (JO)',
          date: '2026-12-15',
          timeIn: '--',
          timeOut: '--',
          totalHours: '0h 00m',
          status: 'Absent',
          remarks: 'Demonstration entry: No biometric log or approved leave filing recorded for this date.'
        },
        {
          recordId: 'ATT-DEMO-008',
          employeeName: 'Sample Personnel 08 (Fernandez, L.)',
          employmentType: 'Permanent',
          date: '2026-12-15',
          timeIn: '07:50 AM',
          timeOut: '05:04 PM',
          totalHours: '8h 14m',
          status: 'Present',
          remarks: 'Demonstration entry: Complete daily attendance verified.'
        },
        {
          recordId: 'ATT-DEMO-009',
          employeeName: 'Sample Personnel 01 (Dela Cruz, J.)',
          employmentType: 'Permanent',
          date: '2026-12-14',
          timeIn: '07:56 AM',
          timeOut: '05:01 PM',
          totalHours: '8h 05m',
          status: 'Present',
          remarks: 'Demonstration entry: Regular workday attendance recorded.'
        },
        {
          recordId: 'ATT-DEMO-010',
          employeeName: 'Sample Personnel 02 (Santos, M.)',
          employmentType: 'Permanent',
          date: '2026-12-14',
          timeIn: '07:55 AM',
          timeOut: '05:00 PM',
          totalHours: '8h 05m',
          status: 'Present',
          remarks: 'Demonstration entry: Regular workday attendance recorded.'
        },
        {
          recordId: 'ATT-DEMO-011',
          employeeName: 'Sample Personnel 03 (Reyes, A.)',
          employmentType: 'Casual',
          date: '2026-12-14',
          timeIn: '08:16 AM',
          timeOut: '05:02 PM',
          totalHours: '7h 46m',
          status: 'Late',
          remarks: 'Demonstration entry: Arrival logged 16 minutes past 08:00 AM.'
        },
        {
          recordId: 'ATT-DEMO-012',
          employeeName: 'Sample Personnel 06 (Villanueva, R.)',
          employmentType: 'Contract of Service (COS)',
          date: '2026-12-14',
          timeIn: '07:52 AM',
          timeOut: '05:06 PM',
          totalHours: '8h 14m',
          status: 'Present',
          remarks: 'Demonstration entry: Regular workday attendance recorded.'
        }
      ];

      // =========================================================================
      // 2. FILTER, SORT, AND PAGINATION STATE
      // =========================================================================
      const activeFilters = {
        search: '',
        date: '',
        employmentType: '',
        status: ''
      };

      let sortDirection = 'desc'; // 'desc' (Newest First) | 'asc' (Oldest First)
      let currentPage = 1;
      let itemsPerPage = 8;

      const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

      // =========================================================================
      // 3. FORMATTING & BADGE HELPERS
      // =========================================================================
      function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#039;');
      }

      function formatDisplayDate(isoDate) {
        if (!isoDate) return '';
        const [y, m, d] = isoDate.split('-').map(Number);
        return `${MONTH_SHORT[m - 1]} ${String(d).padStart(2, '0')}, ${y}`;
      }

      function getInitials(name) {
        const match = name.match(/\(([^,]+)/);
        if (match && match[1]) {
          return match[1].trim().slice(0, 2).toUpperCase();
        }
        return name.slice(0, 2).toUpperCase();
      }

      function getStatusBadgeHtml(status) {
        switch (status) {
          case 'Present':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100/80 text-emerald-800"><span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>Present</span>';
          case 'Absent':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100/80 text-rose-800"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>Absent</span>';
          case 'Late':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100/80 text-amber-800"><span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>Late</span>';
          case 'On Leave':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100/80 text-[#0041A5]"><span class="w-1.5 h-1.5 rounded-full bg-[#0041A5]"></span>On Leave</span>';
          case 'Half Day':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-purple-100/80 text-purple-800"><span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>Half Day</span>';
          case 'Undertime':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-orange-100/80 text-orange-800"><span class="w-1.5 h-1.5 rounded-full bg-orange-600"></span>Undertime</span>';
          default:
            return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">${escapeHtml(status)}</span>`;
        }
      }

      // =========================================================================
      // 4. OVERVIEW SUMMARY COUNTS (DEMONSTRATION VALUES)
      // =========================================================================
      function updateOverviewCards() {
        const targetDate = activeFilters.date || DEMO_REFERENCE_DATE;
        const dateSlice = demonstrationRecords.filter((rec) => rec.date === targetDate);

        const presentCount = dateSlice.filter((r) => r.status === 'Present').length;
        const absentCount = dateSlice.filter((r) => r.status === 'Absent').length;
        const lateCount = dateSlice.filter((r) => r.status === 'Late').length;
        const leaveCount = dateSlice.filter((r) => r.status === 'On Leave').length;

        document.getElementById('overviewCountPresent').textContent = presentCount;
        document.getElementById('overviewCountAbsent').textContent = absentCount;
        document.getElementById('overviewCountLate').textContent = lateCount;
        document.getElementById('overviewCountLeave').textContent = leaveCount;
      }

      // =========================================================================
      // 5. FILTERING, SORTING, AND PAGINATION
      // =========================================================================
      function getFilteredAndSortedRecords() {
        const term = activeFilters.search.toLowerCase().trim();

        const filtered = demonstrationRecords.filter((rec) => {
          const matchSearch = !term || rec.employeeName.toLowerCase().includes(term);
          const matchDate = !activeFilters.date || rec.date === activeFilters.date;
          const matchType = !activeFilters.employmentType || rec.employmentType === activeFilters.employmentType;
          const matchStatus = !activeFilters.status || rec.status === activeFilters.status;

          return matchSearch && matchDate && matchType && matchStatus;
        });

        return filtered.sort((a, b) => {
          if (a.date === b.date) {
            return a.recordId.localeCompare(b.recordId);
          }
          return sortDirection === 'desc'
            ? b.date.localeCompare(a.date)
            : a.date.localeCompare(b.date);
        });
      }

      function renderPaginationControls(totalItems, totalPages, startIndex, endIndex) {
        const summaryEl = document.getElementById('attendancePaginationSummary');
        const controlsEl = document.getElementById('attendancePaginationControls');

        if (totalItems === 0) {
          summaryEl.innerHTML = 'Showing <strong class="text-[#1E293B]">0</strong> to <strong class="text-[#1E293B]">0</strong> of <strong class="text-[#1E293B]">0</strong> entries';
          controlsEl.innerHTML = '';
          return;
        }

        summaryEl.innerHTML = `Showing <strong class="text-[#1E293B]">${startIndex + 1}</strong> to <strong class="text-[#1E293B]">${endIndex}</strong> of <strong class="text-[#1E293B]">${totalItems}</strong> entries`;

        const prevDisabled = currentPage <= 1;
        const nextDisabled = currentPage >= totalPages;

        let html = `
          <button
            type="button"
            data-page="prev"
            ${prevDisabled ? 'disabled' : ''}
            class="px-2.5 py-1.5 rounded-md border text-[11px] font-semibold inline-flex items-center gap-1 transition ${
              prevDisabled
                ? 'bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed'
                : 'bg-white border-slate-300 text-[#1E293B] hover:bg-slate-100 hover:border-slate-400 cursor-pointer'
            }"
          >
            <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
            <span>Previous</span>
          </button>
        `;

        for (let i = 1; i <= totalPages; i++) {
          const isCurrent = i === currentPage;
          html += `
            <button
              type="button"
              data-page="${i}"
              class="min-w-[30px] px-2.5 py-1.5 rounded-md border text-[11px] font-semibold transition cursor-pointer ${
                isCurrent
                  ? 'bg-[#0041A5] border-[#0041A5] text-white shadow-2xs'
                  : 'bg-white border-slate-300 text-[#1E293B] hover:bg-slate-100 hover:border-slate-400'
              }"
            >
              ${i}
            </button>
          `;
        }

        html += `
          <button
            type="button"
            data-page="next"
            ${nextDisabled ? 'disabled' : ''}
            class="px-2.5 py-1.5 rounded-md border text-[11px] font-semibold inline-flex items-center gap-1 transition ${
              nextDisabled
                ? 'bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed'
                : 'bg-white border-slate-300 text-[#1E293B] hover:bg-slate-100 hover:border-slate-400 cursor-pointer'
            }"
          >
            <span>Next</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
          </button>
        `;

        controlsEl.innerHTML = html;
      }

      function renderAttendanceTable() {
        const tbody = document.getElementById('attendanceTableBody');
        const countBadge = document.getElementById('attendanceRecordCountBadge');
        const records = getFilteredAndSortedRecords();

        const totalItems = records.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));

        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
        const pageSlice = records.slice(startIndex, endIndex);

        countBadge.textContent = `${totalItems} ${totalItems === 1 ? 'record' : 'records'}`;

        if (totalItems === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="8" class="py-12 px-4 text-center">
                <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                  <i data-lucide="search-x" class="w-5 h-5"></i>
                </div>
                <p class="text-xs font-bold text-[#1E293B]">No Matching Attendance Records</p>
                <p class="text-[11px] text-[#64748B] mt-0.5">No demonstration attendance entries match your current filter criteria. Click "Clear Filters" to reset.</p>
              </td>
            </tr>
          `;
          renderPaginationControls(0, 1, 0, 0);
          if (window.lucide) lucide.createIcons();
          return;
        }

        tbody.innerHTML = pageSlice
          .map((rec) => `
            <tr class="hover:bg-slate-50/70 transition align-middle">
              <!-- Employee -->
              <td class="py-3 px-4 whitespace-nowrap">
                <div class="flex items-center gap-2.5">
                  <span class="w-7 h-7 rounded-lg bg-blue-50 border border-blue-200 text-[#0041A5] font-bold text-[11px] flex items-center justify-center shrink-0">
                    ${escapeHtml(getInitials(rec.employeeName))}
                  </span>
                  <span class="font-semibold text-[#1E293B]">${escapeHtml(rec.employeeName)}</span>
                </div>
              </td>

              <!-- Employment Type -->
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">
                ${escapeHtml(rec.employmentType)}
              </td>

              <!-- Date -->
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">
                ${escapeHtml(formatDisplayDate(rec.date))}
              </td>

              <!-- Time In -->
              <td class="py-3 px-4 text-[#334155] whitespace-nowrap">
                ${escapeHtml(rec.timeIn)}
              </td>

              <!-- Time Out -->
              <td class="py-3 px-4 text-[#334155] whitespace-nowrap">
                ${escapeHtml(rec.timeOut)}
              </td>

              <!-- Total Hours -->
              <td class="py-3 px-4 font-semibold text-[#0B2A5B] whitespace-nowrap">
                ${escapeHtml(rec.totalHours)}
              </td>

              <!-- Status -->
              <td class="py-3 px-4 whitespace-nowrap">
                ${getStatusBadgeHtml(rec.status)}
              </td>

              <!-- Actions -->
              <td class="py-3 px-4 text-right whitespace-nowrap">
                <button
                  type="button"
                  data-action="view-attendance"
                  data-record-id="${escapeHtml(rec.recordId)}"
                  class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#0B2A5B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="eye" class="w-3 h-3 text-[#0041A5]"></i>
                  <span>View Details</span>
                </button>
              </td>
            </tr>
          `)
          .join('');

        renderPaginationControls(totalItems, totalPages, startIndex, endIndex);
        if (window.lucide) lucide.createIcons();
      }

      // =========================================================================
      // 6. TOAST NOTIFICATION & CSV EXPORT
      // =========================================================================
      function showToast(message, isWarning = false) {
        const banner = document.getElementById('attendanceToastBanner');
        const msgEl = document.getElementById('attendanceToastMessage');
        const iconEl = document.getElementById('attendanceToastIcon');
        if (!banner || !msgEl) return;

        msgEl.textContent = message;

        if (isWarning) {
          banner.className = 'mt-2.5 px-4 py-2.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center justify-between shadow-2xs';
          if (iconEl) {
            iconEl.setAttribute('data-lucide', 'alert-circle');
            iconEl.className = 'w-4 h-4 text-[#F59E0B] shrink-0';
          }
        } else {
          banner.className = 'mt-2.5 px-4 py-2.5 rounded-lg bg-blue-50 border border-blue-200 text-[#0B2A5B] text-xs flex items-center justify-between shadow-2xs';
          if (iconEl) {
            iconEl.setAttribute('data-lucide', 'check-circle-2');
            iconEl.className = 'w-4 h-4 text-[#0041A5] shrink-0';
          }
        }

        if (window.lucide) lucide.createIcons();
      }

      function escapeCsvCell(value) {
        const str = value === null || value === undefined ? '' : String(value);
        if (/[",\n]/.test(str)) {
          return `"${str.replace(/"/g, '""')}"`;
        }
        return str;
      }

      function exportFilteredCsv() {
        const filteredRecords = getFilteredAndSortedRecords();

        if (filteredRecords.length === 0) {
          showToast('No filtered attendance records available to export.', true);
          return;
        }

        const headers = [
          'Employee Name',
          'Employment Type',
          'Date',
          'Time In',
          'Time Out',
          'Total Hours',
          'Status',
          'Remarks (Demonstration Data)'
        ];

        const csvLines = [
          '# TESDA NIR Attendance Demonstration Report (Not an Official Daily Time Record)',
          headers.map(escapeCsvCell).join(',')
        ];

        filteredRecords.forEach((rec) => {
          csvLines.push([
            rec.employeeName,
            rec.employmentType,
            rec.date,
            rec.timeIn,
            rec.timeOut,
            rec.totalHours,
            rec.status,
            rec.remarks
          ].map(escapeCsvCell).join(','));
        });

        const blob = new Blob([csvLines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', `tesda-nir-attendance-demo-${activeFilters.date || DEMO_REFERENCE_DATE}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);

        showToast(`Exported ${filteredRecords.length} demonstration attendance record(s) to CSV (prototype preview, not an official DTR).`);
      }

      // =========================================================================
      // 7. ATTENDANCE DETAILS MODAL
      // =========================================================================
      function openAttendanceDetailsModal(recordId) {
        const record = demonstrationRecords.find((item) => item.recordId === recordId);
        if (!record) return;

        document.getElementById('modalEmpName').textContent = record.employeeName;
        document.getElementById('modalEmpType').textContent = record.employmentType;
        document.getElementById('modalAttDate').textContent = formatDisplayDate(record.date);
        document.getElementById('modalTimeIn').textContent = record.timeIn;
        document.getElementById('modalTimeOut').textContent = record.timeOut;
        document.getElementById('modalTotalHours').textContent = record.totalHours;
        document.getElementById('modalAttStatusBadge').innerHTML = getStatusBadgeHtml(record.status);
        document.getElementById('modalAttRemarks').textContent = record.remarks;

        const modalEl = document.getElementById('attendanceDetailsModal');
        modalEl.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) lucide.createIcons();
      }

      function closeAttendanceDetailsModal() {
        const modalEl = document.getElementById('attendanceDetailsModal');
        if (!modalEl) return;
        modalEl.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
      }

      // =========================================================================
      // 8. FILTER ACTIONS, SORTING, AND INITIALIZATION
      // =========================================================================
      function applyFiltersFromInputs() {
        activeFilters.search = document.getElementById('filterPersonnelSearch')?.value || '';
        activeFilters.date = document.getElementById('filterAttendanceDate')?.value || '';
        activeFilters.employmentType = document.getElementById('filterEmploymentType')?.value || '';
        activeFilters.status = document.getElementById('filterAttendanceStatus')?.value || '';

        currentPage = 1;
        updateOverviewCards();
        renderAttendanceTable();
      }

      function clearAllFilters() {
        document.getElementById('filterPersonnelSearch').value = '';
        document.getElementById('filterAttendanceDate').value = '';
        document.getElementById('filterEmploymentType').value = '';
        document.getElementById('filterAttendanceStatus').value = '';

        activeFilters.search = '';
        activeFilters.date = '';
        activeFilters.employmentType = '';
        activeFilters.status = '';

        currentPage = 1;
        updateOverviewCards();
        renderAttendanceTable();
        showToast('Attendance filters cleared. Displaying all demonstration records.');
      }

      function toggleDateSort() {
        sortDirection = sortDirection === 'desc' ? 'asc' : 'desc';
        const labelEl = document.getElementById('sortDateDirectionLabel');
        if (labelEl) {
          labelEl.textContent = sortDirection === 'desc' ? 'Newest First' : 'Oldest First';
        }
        currentPage = 1;
        renderAttendanceTable();
      }

      document.addEventListener('DOMContentLoaded', function () {
        updateOverviewCards();
        renderAttendanceTable();
        if (window.lucide) lucide.createIcons();

        // Live search input + Apply / Clear filter buttons
        document.getElementById('filterPersonnelSearch')?.addEventListener('input', applyFiltersFromInputs);
        document.getElementById('applyAttendanceFiltersBtn')?.addEventListener('click', function () {
          applyFiltersFromInputs();
          showToast('Attendance filters applied to demonstration records.');
        });
        document.getElementById('clearAttendanceFiltersBtn')?.addEventListener('click', clearAllFilters);

        // Sort controls
        document.getElementById('sortDateToggleBtn')?.addEventListener('click', toggleDateSort);
        document.getElementById('thSortDateBtn')?.addEventListener('click', toggleDateSort);

        // Header actions
        document.getElementById('exportAttendanceCsvBtn')?.addEventListener('click', exportFilteredCsv);
        document.getElementById('refreshAttendanceBtn')?.addEventListener('click', function () {
          const icon = document.getElementById('refreshAttendanceIcon');
          if (icon) {
            icon.classList.add('animate-spin');
            setTimeout(() => icon.classList.remove('animate-spin'), 450);
          }
          updateOverviewCards();
          renderAttendanceTable();
          showToast('Demonstration attendance records refreshed.');
        });

        // Pagination controls
        document.getElementById('attendancePageSizeSelect')?.addEventListener('change', function (event) {
          itemsPerPage = Number(event.target.value) || 8;
          currentPage = 1;
          renderAttendanceTable();
        });

        document.getElementById('attendancePaginationControls')?.addEventListener('click', function (event) {
          const btn = event.target.closest('button[data-page]');
          if (!btn || btn.disabled) return;

          const target = btn.getAttribute('data-page');
          if (target === 'prev') {
            currentPage = Math.max(1, currentPage - 1);
          } else if (target === 'next') {
            currentPage += 1;
          } else {
            currentPage = Number(target) || 1;
          }
          renderAttendanceTable();
        });

        // View Details modal delegation
        document.getElementById('attendanceTableBody')?.addEventListener('click', function (event) {
          const btn = event.target.closest('button[data-action="view-attendance"]');
          if (!btn) return;
          const recordId = btn.getAttribute('data-record-id');
          if (recordId) openAttendanceDetailsModal(recordId);
        });

        // Modal close handlers
        document.getElementById('closeAttendanceModalTopBtn')?.addEventListener('click', closeAttendanceDetailsModal);
        document.getElementById('closeAttendanceModalFooterBtn')?.addEventListener('click', closeAttendanceDetailsModal);
        document.getElementById('attendanceDetailsBackdrop')?.addEventListener('click', closeAttendanceDetailsModal);

        document.addEventListener('keydown', function (event) {
          if (event.key === 'Escape') {
            closeAttendanceDetailsModal();
          }
        });

        // Toast dismiss
        document.getElementById('closeAttendanceToastBtn')?.addEventListener('click', function () {
          document.getElementById('attendanceToastBanner')?.classList.add('hidden');
        });
      });
    })();
  </script>
@endpush