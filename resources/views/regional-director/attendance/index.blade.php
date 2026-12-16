@extends('layouts.main')

@section('title', 'Attendance Overview')
@section('breadcrumb', 'Dashboard / Attendance Overview')
@section('page_title', 'Attendance Overview')

@section('content')
  <style>
    .rd-att-page {
      font-family: 'Frutiger', sans-serif;
    }

    .rd-att-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .rd-att-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .rd-att-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .rd-att-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }

    .rd-att-reveal {
      opacity: 0;
      transform: translateY(6px);
      transition: opacity 0.4s ease, transform 0.4s ease;
    }

    .rd-att-reveal.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
      .rd-att-reveal {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }
    }

    @media print {
      body * {
        visibility: hidden;
      }
      #rdAttendancePrintableArea,
      #rdAttendancePrintableArea * {
        visibility: visible;
      }
      #rdAttendancePrintableArea {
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

  <div class="rd-att-page space-y-5 text-[#1E293B] overflow-x-hidden">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="rd-att-reveal bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs no-print">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Attendance Overview</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Demonstration Attendance Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Monitor personnel attendance and review daily attendance summaries across TESDA NIR.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            onclick="refreshRdAttendanceRecords()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            onclick="printRdAttendanceSummary()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="printer" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Print</span>
          </button>

          <button
            type="button"
            onclick="exportRdAttendanceFilteredCsv()"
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
    <div class="rd-att-reveal bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs no-print">
      <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Attendance Filters</h2>
        </div>
        <span id="rdAttFilterStatusLabel" class="text-[11px] font-semibold text-[#64748B]">Date: Dec 16, 2026</span>
      </div>

      <form id="rdAttendanceFilterForm" onsubmit="event.preventDefault(); applyRdAttendanceFilters();" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          <!-- Date -->
          <div class="lg:col-span-3">
            <label for="rdAttFilterDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date
            </label>
            <input
              type="date"
              id="rdAttFilterDate"
              value="2026-12-16"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>

          <!-- Attendance Status -->
          <div class="lg:col-span-4">
            <label for="rdAttFilterStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Attendance Status
            </label>
            <select
              id="rdAttFilterStatus"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Present">Present</option>
              <option value="Absent">Absent</option>
              <option value="Late">Late</option>
              <option value="On Leave">On Leave</option>
            </select>
          </div>

          <!-- Search Personnel by Name or Employee ID -->
          <div class="sm:col-span-2 lg:col-span-5">
            <label for="rdAttFilterSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Personnel
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="rdAttFilterSearch"
                placeholder="Search name or employee ID..."
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
          <button
            type="button"
            onclick="clearRdAttendanceFilters()"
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
    <div id="rdAttendancePrintableArea" class="space-y-5">
      <!-- 4 Attendance Summary Cards -->
      <div class="rd-att-reveal grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Present -->
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-emerald-600 p-4 shadow-xs">
          <div class="flex items-start justify-between gap-2">
            <div>
              <p class="text-xs font-medium text-[#64748B]">Present</p>
              <p id="rdAttCardPresent" class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">0</p>
              <p class="text-[11px] text-[#64748B] mt-1">Logged on duty</p>
            </div>
            <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
              <i data-lucide="user-check" class="w-4 h-4"></i>
            </div>
          </div>
        </div>

        <!-- Absent -->
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-rose-600 p-4 shadow-xs">
          <div class="flex items-start justify-between gap-2">
            <div>
              <p class="text-xs font-medium text-[#64748B]">Absent</p>
              <p id="rdAttCardAbsent" class="text-2xl font-bold text-rose-700 mt-1 tabular-nums">0</p>
              <p class="text-[11px] text-[#64748B] mt-1">Without active log</p>
            </div>
            <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
              <i data-lucide="user-x" class="w-4 h-4"></i>
            </div>
          </div>
        </div>

        <!-- Late -->
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] p-4 shadow-xs">
          <div class="flex items-start justify-between gap-2">
            <div>
              <p class="text-xs font-medium text-[#64748B]">Late</p>
              <p id="rdAttCardLate" class="text-2xl font-bold text-amber-700 mt-1 tabular-nums">0</p>
              <p class="text-[11px] text-[#64748B] mt-1">Tardy time-in recorded</p>
            </div>
            <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
              <i data-lucide="clock" class="w-4 h-4"></i>
            </div>
          </div>
        </div>

        <!-- On Leave -->
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0041A5] p-4 shadow-xs">
          <div class="flex items-start justify-between gap-2">
            <div>
              <p class="text-xs font-medium text-[#64748B]">On Leave</p>
              <p id="rdAttCardOnLeave" class="text-2xl font-bold text-[#0041A5] mt-1 tabular-nums">0</p>
              <p class="text-[11px] text-[#64748B] mt-1">Authorized leave status</p>
            </div>
            <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
              <i data-lucide="calendar-off" class="w-4 h-4"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Attendance Records Table -->
      <div class="rd-att-reveal bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="clipboard-list" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Personnel Attendance Records</h2>
            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#475569] border border-slate-200">
              Read-Only Demo
            </span>
          </div>

          <div class="flex flex-wrap items-center gap-2.5 text-xs">
            <span id="rdAttResultSummary" class="text-[11px] font-semibold text-[#64748B]">Showing 0 records</span>
            <button
              type="button"
              onclick="toggleRdAttendanceSort('personnelName')"
              class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer no-print"
            >
              <i data-lucide="arrow-up-down" class="w-3 h-3 text-[#0041A5]"></i>
              <span id="rdAttSortLabel">Sort: Name (A–Z)</span>
            </button>
          </div>
        </div>

        <div class="overflow-x-auto rd-att-scroll">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleRdAttendanceSort('personnelName')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Personnel Name</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleRdAttendanceSort('employeeId')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Employee ID</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleRdAttendanceSort('timeIn')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Time In</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleRdAttendanceSort('timeOut')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Time Out</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleRdAttendanceSort('totalHours')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Total Hours</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4">
                  <button type="button" onclick="toggleRdAttendanceSort('status')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                    <span>Attendance Status</span>
                    <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                  </button>
                </th>
                <th class="py-3 px-4 text-right no-print">Actions</th>
              </tr>
            </thead>
            <tbody id="rdAttendanceTableBody" class="divide-y divide-slate-100">
              <!-- Populated dynamically via JavaScript -->
            </tbody>
          </table>
        </div>

        <!-- Pagination Bar -->
        <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs no-print">
          <p id="rdAttPaginationText" class="text-[11px] text-[#64748B]">Page 1 of 1</p>

          <div class="flex items-center gap-1.5">
            <button
              type="button"
              id="rdAttPrevPageBtn"
              onclick="changeRdAttendancePage(rdAttCurrentPage - 1)"
              class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 disabled:opacity-45 disabled:pointer-events-none text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
            >
              <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
              <span>Previous</span>
            </button>

            <div id="rdAttPageButtons" class="flex items-center gap-1"></div>

            <button
              type="button"
              id="rdAttNextPageBtn"
              onclick="changeRdAttendancePage(rdAttCurrentPage + 1)"
              class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 disabled:opacity-45 disabled:pointer-events-none text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
            >
              <span>Next</span>
              <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 4. ATTENDANCE DETAILS MODAL                                           -->
  <!-- ===================================================================== -->
  <div id="rdAttendanceDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rdAttModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeRdAttendanceDetailsModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <!-- Modal Header -->
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="rdAttModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Attendance Record Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Read-only demonstration attendance summary.</p>
          </div>

          <button
            type="button"
            onclick="closeRdAttendanceDetailsModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto rd-att-scroll">
          <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Personnel Name</p>
              <p id="rdAttModalName" class="text-sm font-bold text-[#0B2A5B] mt-0.5"></p>
              <p id="rdAttModalEmpId" class="text-[11px] text-[#64748B] tabular-nums"></p>
            </div>
            <span id="rdAttModalStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Attendance Date</p>
              <p id="rdAttModalDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Attendance Status</p>
              <p id="rdAttModalStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Time In</p>
              <p id="rdAttModalTimeIn" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Time Out</p>
              <p id="rdAttModalTimeOut" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Total Working Hours</p>
              <p id="rdAttModalTotalHours" class="font-bold text-[#0041A5] mt-0.5 tabular-nums"></p>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
          <button
            type="button"
            onclick="closeRdAttendanceDetailsModal()"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 5. TOAST NOTIFICATION CONTAINER                                       -->
  <!-- ===================================================================== -->
  <div id="rdAttToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0 no-print"></div>

  <script>
    const RD_ATTENDANCE_DEFAULT_DATE = '2026-12-16';

    const RD_ATTENDANCE_RECORDS = [
      {
        id: 'ATT-2026-1216-01',
        personnelName: 'Roberto G. Villanueva',
        employeeId: 'TESDA-NIR-0104',
        attendanceDate: '2026-12-16',
        timeIn: '07:48 AM',
        timeOut: '05:05 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'ATT-2026-1216-02',
        personnelName: 'Engr. Maria Lourdes Santos',
        employeeId: 'TESDA-NIR-0108',
        attendanceDate: '2026-12-16',
        timeIn: '08:18 AM',
        timeOut: '05:12 PM',
        totalHours: 7.5,
        status: 'Late'
      },
      {
        id: 'ATT-2026-1216-03',
        personnelName: 'Rowena S. Magbanua',
        employeeId: 'TESDA-NIR-0218',
        attendanceDate: '2026-12-16',
        timeIn: '07:52 AM',
        timeOut: '05:02 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'ATT-2026-1216-04',
        personnelName: 'Juan Miguel Dela Cruz',
        employeeId: 'TESDA-NIR-0211',
        attendanceDate: '2026-12-16',
        timeIn: '07:55 AM',
        timeOut: '05:00 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'ATT-2026-1216-05',
        personnelName: 'Patrick Dean M. Solis',
        employeeId: 'TESDA-NIR-0231',
        attendanceDate: '2026-12-16',
        timeIn: '08:27 AM',
        timeOut: '05:08 PM',
        totalHours: 7.5,
        status: 'Late'
      },
      {
        id: 'ATT-2026-1216-06',
        personnelName: 'Angela Mae T. Navarro',
        employeeId: 'TESDA-NIR-0225',
        attendanceDate: '2026-12-16',
        timeIn: '—',
        timeOut: '—',
        totalHours: 0.0,
        status: 'On Leave'
      },
      {
        id: 'ATT-2026-1216-07',
        personnelName: 'Clarissa M. Mendoza',
        employeeId: 'TESDA-NIR-0302',
        attendanceDate: '2026-12-16',
        timeIn: '07:45 AM',
        timeOut: '05:04 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'ATT-2026-1216-08',
        personnelName: 'Ana Patricia Reyes',
        employeeId: 'TESDA-NIR-0312',
        attendanceDate: '2026-12-16',
        timeIn: '07:50 AM',
        timeOut: '05:01 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'ATT-2026-1216-09',
        personnelName: 'Carlos Eduardo Lim',
        employeeId: 'TESDA-NIR-0309',
        attendanceDate: '2026-12-16',
        timeIn: '—',
        timeOut: '—',
        totalHours: 0.0,
        status: 'On Leave'
      },
      {
        id: 'ATT-2026-1216-10',
        personnelName: 'Derrick John P. Alcala',
        employeeId: 'TESDA-NIR-0317',
        attendanceDate: '2026-12-16',
        timeIn: '—',
        timeOut: '—',
        totalHours: 0.0,
        status: 'Absent'
      },
      {
        id: 'ATT-2026-1215-01',
        personnelName: 'Roberto G. Villanueva',
        employeeId: 'TESDA-NIR-0104',
        attendanceDate: '2026-12-15',
        timeIn: '07:50 AM',
        timeOut: '05:00 PM',
        totalHours: 8.0,
        status: 'Present'
      },
      {
        id: 'ATT-2026-1215-02',
        personnelName: 'Rowena S. Magbanua',
        employeeId: 'TESDA-NIR-0218',
        attendanceDate: '2026-12-15',
        timeIn: '08:22 AM',
        timeOut: '05:06 PM',
        totalHours: 7.5,
        status: 'Late'
      },
      {
        id: 'ATT-2026-1215-03',
        personnelName: 'Clarissa M. Mendoza',
        employeeId: 'TESDA-NIR-0302',
        attendanceDate: '2026-12-15',
        timeIn: '07:49 AM',
        timeOut: '05:03 PM',
        totalHours: 8.0,
        status: 'Present'
      }
    ];

    const RD_ATT_PAGE_SIZE = 6;

    let rdAttFilteredRecords = [];
    let rdAttCurrentPage = 1;
    let rdAttSortField = 'personnelName';
    let rdAttSortAsc = true;

    function escapeRdAttHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function formatRdAttDate(isoStr) {
      if (!isoStr) return '—';
      const parts = isoStr.split('-');
      if (parts.length !== 3) return isoStr;
      const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      if (Number.isNaN(d.getTime())) return isoStr;
      return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function getRdAttStatusBadgeHtml(status) {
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

    function getRdAttFilterValues() {
      return {
        date: document.getElementById('rdAttFilterDate')?.value || '',
        status: document.getElementById('rdAttFilterStatus')?.value || 'All',
        search: (document.getElementById('rdAttFilterSearch')?.value || '').trim().toLowerCase()
      };
    }

    function updateRdAttFilterLabel(filters) {
      const labelEl = document.getElementById('rdAttFilterStatusLabel');
      if (!labelEl) return;
      const dateText = filters.date ? formatRdAttDate(filters.date) : 'All Dates';
      const statusText = filters.status !== 'All' ? ` • Status: ${filters.status}` : '';
      const searchText = filters.search ? ` • Search: "${filters.search}"` : '';
      labelEl.textContent = `Date: ${dateText}${statusText}${searchText}`;
    }

    function updateRdAttSummaryCards(records) {
      const presentCount = records.filter((r) => r.status === 'Present').length;
      const absentCount = records.filter((r) => r.status === 'Absent').length;
      const lateCount = records.filter((r) => r.status === 'Late').length;
      const onLeaveCount = records.filter((r) => r.status === 'On Leave').length;

      const presentEl = document.getElementById('rdAttCardPresent');
      const absentEl = document.getElementById('rdAttCardAbsent');
      const lateEl = document.getElementById('rdAttCardLate');
      const leaveEl = document.getElementById('rdAttCardOnLeave');

      if (presentEl) presentEl.textContent = String(presentCount);
      if (absentEl) absentEl.textContent = String(absentCount);
      if (lateEl) lateEl.textContent = String(lateCount);
      if (leaveEl) leaveEl.textContent = String(onLeaveCount);
    }

    function sortRdAttendanceList(list) {
      const sorted = [...list];
      sorted.sort((a, b) => {
        let cmp = 0;
        if (rdAttSortField === 'totalHours') {
          cmp = Number(a.totalHours || 0) - Number(b.totalHours || 0);
        } else {
          const valA = String(a[rdAttSortField] ?? '').toLowerCase();
          const valB = String(b[rdAttSortField] ?? '').toLowerCase();
          cmp = valA.localeCompare(valB);
        }
        if (cmp === 0) {
          cmp = a.employeeId.localeCompare(b.employeeId);
        }
        return rdAttSortAsc ? cmp : -cmp;
      });
      return sorted;
    }

    function toggleRdAttendanceSort(field) {
      if (rdAttSortField === field) {
        rdAttSortAsc = !rdAttSortAsc;
      } else {
        rdAttSortField = field;
        rdAttSortAsc = true;
      }

      const fieldLabels = {
        personnelName: 'Name',
        employeeId: 'ID',
        timeIn: 'Time In',
        timeOut: 'Time Out',
        totalHours: 'Hours',
        status: 'Status'
      };
      const labelEl = document.getElementById('rdAttSortLabel');
      if (labelEl) {
        const dir = rdAttSortAsc ? (field === 'totalHours' ? 'Low–High' : 'A–Z') : (field === 'totalHours' ? 'High–Low' : 'Z–A');
        labelEl.textContent = `Sort: ${fieldLabels[field] || field} (${dir})`;
      }

      rdAttFilteredRecords = sortRdAttendanceList(rdAttFilteredRecords);
      renderRdAttendanceTable();
    }

    function computeFilteredAttendance() {
      const filters = getRdAttFilterValues();
      updateRdAttFilterLabel(filters);

      const matched = RD_ATTENDANCE_RECORDS.filter((rec) => {
        if (filters.date && rec.attendanceDate !== filters.date) return false;
        if (filters.status !== 'All' && rec.status !== filters.status) return false;

        if (filters.search) {
          const nameMatch = rec.personnelName.toLowerCase().includes(filters.search);
          const idMatch = rec.employeeId.toLowerCase().includes(filters.search);
          if (!nameMatch && !idMatch) return false;
        }

        return true;
      });

      updateRdAttSummaryCards(matched);
      rdAttFilteredRecords = sortRdAttendanceList(matched);
    }

    function applyRdAttendanceFilters(resetPage = true) {
      if (resetPage) rdAttCurrentPage = 1;
      computeFilteredAttendance();
      renderRdAttendanceTable();
    }

    function clearRdAttendanceFilters() {
      const dateEl = document.getElementById('rdAttFilterDate');
      const statusEl = document.getElementById('rdAttFilterStatus');
      const searchEl = document.getElementById('rdAttFilterSearch');

      if (dateEl) dateEl.value = RD_ATTENDANCE_DEFAULT_DATE;
      if (statusEl) statusEl.value = 'All';
      if (searchEl) searchEl.value = '';

      rdAttCurrentPage = 1;
      computeFilteredAttendance();
      renderRdAttendanceTable();
      showRdAttToast('Attendance filters reset to current date defaults.', 'info');
    }

    function refreshRdAttendanceRecords() {
      computeFilteredAttendance();
      renderRdAttendanceTable();
      showRdAttToast('Attendance overview refreshed with demonstration records.', 'info');
    }

    function changeRdAttendancePage(page) {
      const totalPages = Math.max(1, Math.ceil(rdAttFilteredRecords.length / RD_ATT_PAGE_SIZE));
      if (page < 1 || page > totalPages) return;
      rdAttCurrentPage = page;
      renderRdAttendanceTable();
    }

    function renderRdAttendanceTable() {
      const tbody = document.getElementById('rdAttendanceTableBody');
      const summaryEl = document.getElementById('rdAttResultSummary');
      const pageTextEl = document.getElementById('rdAttPaginationText');
      const pageBtnsEl = document.getElementById('rdAttPageButtons');
      const prevBtn = document.getElementById('rdAttPrevPageBtn');
      const nextBtn = document.getElementById('rdAttNextPageBtn');

      if (!tbody) return;

      const totalCount = rdAttFilteredRecords.length;
      const totalPages = Math.max(1, Math.ceil(totalCount / RD_ATT_PAGE_SIZE));
      if (rdAttCurrentPage > totalPages) rdAttCurrentPage = totalPages;

      const startIdx = (rdAttCurrentPage - 1) * RD_ATT_PAGE_SIZE;
      const pageRows = rdAttFilteredRecords.slice(startIdx, startIdx + RD_ATT_PAGE_SIZE);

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
            <td colspan="7" class="py-10 px-4 text-center">
              <div class="max-w-sm mx-auto space-y-1.5">
                <p class="text-xs font-bold text-[#0B2A5B]">No attendance records match the selected filters</p>
                <p class="text-[11px] text-[#64748B]">
                  Try changing the date or attendance status filter, or click Clear Filters.
                </p>
              </div>
            </td>
          </tr>
        `;
        if (window.lucide) lucide.createIcons();
        return;
      }

      const showFrom = startIdx + 1;
      const showTo = Math.min(startIdx + RD_ATT_PAGE_SIZE, totalCount);
      if (pageTextEl) {
        pageTextEl.textContent = `Showing ${showFrom}–${showTo} of ${totalCount} • Page ${rdAttCurrentPage} of ${totalPages}`;
      }
      if (prevBtn) prevBtn.disabled = rdAttCurrentPage <= 1;
      if (nextBtn) nextBtn.disabled = rdAttCurrentPage >= totalPages;

      if (pageBtnsEl) {
        let btns = '';
        for (let p = 1; p <= totalPages; p++) {
          const isActive = p === rdAttCurrentPage;
          btns += `
            <button
              type="button"
              onclick="changeRdAttendancePage(${p})"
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
          const safeId = escapeRdAttHtml(rec.id);
          const hoursFormatted = `${Number(rec.totalHours || 0).toFixed(1)} hrs`;
          return `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeRdAttHtml(rec.personnelName)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeRdAttHtml(rec.employeeId)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeRdAttHtml(rec.timeIn)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeRdAttHtml(rec.timeOut)}</td>
              <td class="py-3 px-4 text-[#1E293B] font-semibold whitespace-nowrap tabular-nums">${escapeRdAttHtml(hoursFormatted)}</td>
              <td class="py-3 px-4 whitespace-nowrap">${getRdAttStatusBadgeHtml(rec.status)}</td>
              <td class="py-3 px-4 text-right whitespace-nowrap no-print">
                <button
                  type="button"
                  onclick="openRdAttendanceDetailsModal('${safeId}')"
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

    function openRdAttendanceDetailsModal(recordId) {
      const rec = RD_ATTENDANCE_RECORDS.find((r) => r.id === recordId);
      if (!rec) return;

      document.getElementById('rdAttModalName').textContent = rec.personnelName;
      document.getElementById('rdAttModalEmpId').textContent = `Employee ID: ${rec.employeeId}`;
      document.getElementById('rdAttModalDate').textContent = formatRdAttDate(rec.attendanceDate);
      document.getElementById('rdAttModalTimeIn').textContent = rec.timeIn;
      document.getElementById('rdAttModalTimeOut').textContent = rec.timeOut;
      document.getElementById('rdAttModalTotalHours').textContent = `${Number(rec.totalHours || 0).toFixed(1)} hours`;
      document.getElementById('rdAttModalStatusText').textContent = rec.status;

      const badgeEl = document.getElementById('rdAttModalStatusBadge');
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

      const modal = document.getElementById('rdAttendanceDetailsModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    function closeRdAttendanceDetailsModal() {
      const modal = document.getElementById('rdAttendanceDetailsModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    function exportRdAttendanceFilteredCsv() {
      computeFilteredAttendance();

      const headers = [
        'Data Note',
        'Personnel Name',
        'Employee ID',
        'Attendance Date',
        'Time In',
        'Time Out',
        'Total Hours',
        'Attendance Status'
      ];

      const rows = rdAttFilteredRecords.map((rec) => [
        'DEMONSTRATION DATA',
        rec.personnelName,
        rec.employeeId,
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
      const selectedDate = document.getElementById('rdAttFilterDate')?.value || RD_ATTENDANCE_DEFAULT_DATE;
      link.setAttribute('href', url);
      link.setAttribute('download', `demo-attendance-overview-${selectedDate}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);

      showRdAttToast(
        `Exported ${rdAttFilteredRecords.length} filtered attendance ${rdAttFilteredRecords.length === 1 ? 'record' : 'records'} to CSV.`,
        'success'
      );
    }

    function printRdAttendanceSummary() {
      computeFilteredAttendance();
      renderRdAttendanceTable();
      showRdAttToast('Preparing printable attendance summary.', 'info');
      setTimeout(() => window.print(), 120);
    }

    function showRdAttToast(message, type = 'info') {
      const container = document.getElementById('rdAttToastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      const isSuccess = type === 'success';
      const borderClass = isSuccess ? 'border-l-4 border-l-emerald-600' : 'border-l-4 border-l-[#0041A5]';
      const iconName = isSuccess ? 'check-circle-2' : 'info';
      const iconColor = isSuccess ? 'text-emerald-700' : 'text-[#0041A5]';

      toast.className = `pointer-events-auto bg-white border border-slate-200 ${borderClass} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B] transition-opacity duration-300`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-4 h-4 ${iconColor} shrink-0 mt-0.5"></i>
        <p class="flex-1 leading-snug font-medium">${escapeRdAttHtml(message)}</p>
      `;

      container.appendChild(toast);
      if (window.lucide) lucide.createIcons();

      setTimeout(() => {
        toast.classList.add('opacity-0');
        setTimeout(() => {
          if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 300);
      }, 3200);
    }

    function initRdAttendanceReveal() {
      const els = document.querySelectorAll('.rd-att-reveal');
      const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      if (prefersReduced || !('IntersectionObserver' in window)) {
        els.forEach((el) => el.classList.add('is-visible'));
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
        { threshold: 0.05 }
      );

      els.forEach((el) => {
        observer.observe(el);
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight) {
          el.classList.add('is-visible');
        }
      });
    }

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeRdAttendanceDetailsModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      initRdAttendanceReveal();
      computeFilteredAttendance();
      renderRdAttendanceTable();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection