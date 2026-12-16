@extends('layouts.main')

@section('title', 'Leave Management')
@section('breadcrumb', 'Dashboard / Leave Management')
@section('page_title', 'Leave Management')

@section('content')
  <style>
    .hr-lv-page {
      font-family: 'Frutiger', sans-serif;
    }

    .hr-lv-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .hr-lv-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .hr-lv-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .hr-lv-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div class="hr-lv-page space-y-5 text-[#1E293B] overflow-x-hidden">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Leave Management</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Demonstration Leave Records</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Manage personnel leave requests, monitor request statuses, and maintain leave records.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            onclick="refreshHrLeaveRecords()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            onclick="exportHrLeaveFilteredCsv()"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="download" class="w-3.5 h-3.5"></i>
            <span>Export Report</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. LEAVE SUMMARY CARDS                                                -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5 sm:gap-4">
      <!-- 1. Total Leave Requests -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0B2A5B] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Total Leave Requests</p>
            <p id="hrLvCardTotal" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">All filed leave applications</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-slate-100 text-[#0B2A5B] flex items-center justify-center shrink-0">
            <i data-lucide="calendar-days" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- 2. Pending Requests -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Pending Requests</p>
            <p id="hrLvCardPending" class="text-2xl font-bold text-amber-700 mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">Awaiting review action</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
            <i data-lucide="clock" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- 3. Approved Requests -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-emerald-600 p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Approved Requests</p>
            <p id="hrLvCardApproved" class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">Cleared leave requests</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- 4. Rejected Requests -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-rose-600 p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Rejected Requests</p>
            <p id="hrLvCardRejected" class="text-2xl font-bold text-rose-700 mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">Declined leave requests</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
            <i data-lucide="x-circle" class="w-4 h-4"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. LEAVE REQUEST FILTERS                                              -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Leave Request Filters</h2>
        </div>
        <span id="hrLvFilterStatusLabel" class="text-[11px] font-semibold text-[#64748B]">All Types • All Statuses • All Dates • All Employment Types</span>
      </div>

      <form id="hrLeaveFilterForm" onsubmit="event.preventDefault(); applyHrLeaveFilters();" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          <!-- Search Personnel by Name or Employee Number -->
          <div class="sm:col-span-2 lg:col-span-4">
            <label for="hrLvFilterSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Personnel
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="hrLvFilterSearch"
                placeholder="Search by name or employee number..."
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>

          <!-- Leave Type -->
          <div class="lg:col-span-2">
            <label for="hrLvFilterLeaveType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Leave Type
            </label>
            <select
              id="hrLvFilterLeaveType"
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

          <!-- Request Status -->
          <div class="lg:col-span-2">
            <label for="hrLvFilterStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Request Status
            </label>
            <select
              id="hrLvFilterStatus"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Statuses" selected>All Statuses</option>
              <option value="Pending">Pending</option>
              <option value="Approved">Approved</option>
              <option value="Rejected">Rejected</option>
            </select>
          </div>

          <!-- Date Filed -->
          <div class="lg:col-span-2">
            <label for="hrLvFilterDateFiled" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date Filed
            </label>
            <select
              id="hrLvFilterDateFiled"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Dates" selected>All Dates</option>
              <option value="Today">Today</option>
              <option value="This Week">This Week</option>
              <option value="This Month">This Month</option>
            </select>
          </div>

          <!-- Employment Type -->
          <div class="lg:col-span-2">
            <label for="hrLvFilterEmpType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Employment Type
            </label>
            <select
              id="hrLvFilterEmpType"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Types" selected>All Types</option>
              <option value="Permanent">Permanent</option>
              <option value="Casual">Casual</option>
              <option value="Contract of Service (COS)">Contract of Service (COS)</option>
              <option value="Job Order (JO)">Job Order (JO)</option>
            </select>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
          <button
            type="button"
            onclick="clearHrLeaveFilters()"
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
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="clipboard-list" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Leave Requests</h2>
          <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#475569] border border-slate-200">
            Demonstration Data
          </span>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 text-xs">
          <span id="hrLvResultSummary" class="text-[11px] font-semibold text-[#64748B]">Showing 0 requests</span>
          <button
            type="button"
            onclick="toggleHrLeaveSort('personnelName')"
            class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="arrow-up-down" class="w-3 h-3 text-[#0041A5]"></i>
            <span id="hrLvSortLabel">Sort: Name (A–Z)</span>
          </button>
        </div>
      </div>

      <div class="overflow-x-auto hr-lv-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrLeaveSort('personnelName')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Personnel Name</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrLeaveSort('employeeNumber')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Employee Number</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrLeaveSort('employmentType')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Employment Type</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrLeaveSort('leaveType')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Leave Type</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrLeaveSort('startDate')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Inclusive Dates</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrLeaveSort('days')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Number of Days</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrLeaveSort('dateFiled')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Date Filed</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrLeaveSort('status')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Status</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="hrLeaveTableBody" class="divide-y divide-slate-100">
            <!-- Populated via JavaScript -->
          </tbody>
        </table>
      </div>

      <!-- Pagination Bar -->
      <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <p id="hrLvPaginationText" class="text-[11px] text-[#64748B]">Page 1 of 1</p>

        <div class="flex items-center gap-1.5">
          <button
            type="button"
            id="hrLvPrevPageBtn"
            onclick="changeHrLeavePage(hrLvCurrentPage - 1)"
            class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 disabled:opacity-45 disabled:pointer-events-none text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Previous</span>
          </button>

          <div id="hrLvPageButtons" class="flex items-center gap-1"></div>

          <button
            type="button"
            id="hrLvNextPageBtn"
            onclick="changeHrLeavePage(hrLvCurrentPage + 1)"
            class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 disabled:opacity-45 disabled:pointer-events-none text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <span>Next</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 5. LEAVE RECORDS HISTORY SECTION                                      -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex items-center gap-2">
          <i data-lucide="history" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Leave Records History</h2>
          <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#475569] border border-slate-200">
            Request Log
          </span>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
          <!-- History Status Tabs -->
          <div class="inline-flex flex-wrap rounded-md border border-slate-200 bg-white p-0.5 text-[11px] font-semibold" role="tablist">
            <button
              type="button"
              data-hr-hist-tab="All"
              onclick="setHrLeaveHistoryTab('All')"
              class="hr-lv-hist-tab px-2.5 py-1 rounded transition cursor-pointer bg-[#0041A5] text-white"
            >
              All History
            </button>
            <button
              type="button"
              data-hr-hist-tab="Approved"
              onclick="setHrLeaveHistoryTab('Approved')"
              class="hr-lv-hist-tab px-2.5 py-1 rounded transition cursor-pointer text-[#475569] hover:text-[#0B2A5B]"
            >
              Approved
            </button>
            <button
              type="button"
              data-hr-hist-tab="Rejected"
              onclick="setHrLeaveHistoryTab('Rejected')"
              class="hr-lv-hist-tab px-2.5 py-1 rounded transition cursor-pointer text-[#475569] hover:text-[#0B2A5B]"
            >
              Rejected
            </button>
            <button
              type="button"
              data-hr-hist-tab="Pending"
              onclick="setHrLeaveHistoryTab('Pending')"
              class="hr-lv-hist-tab px-2.5 py-1 rounded transition cursor-pointer text-[#475569] hover:text-[#0B2A5B]"
            >
              Pending
            </button>
          </div>

          <!-- History Search -->
          <div class="relative min-w-[220px]">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </span>
            <input
              type="text"
              id="hrLvHistorySearch"
              oninput="renderHrLeaveHistory()"
              placeholder="Search history by name, emp #, or type..."
              class="w-full pl-8 pr-3 py-1.5 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
            >
          </div>
        </div>
      </div>

      <div class="overflow-x-auto hr-lv-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-2.5 px-4">Personnel Name</th>
              <th class="py-2.5 px-4">Employee Number</th>
              <th class="py-2.5 px-4">Leave Type</th>
              <th class="py-2.5 px-4">Inclusive Dates</th>
              <th class="py-2.5 px-4">Date Filed</th>
              <th class="py-2.5 px-4">Status</th>
              <th class="py-2.5 px-4 text-right">Details</th>
            </tr>
          </thead>
          <tbody id="hrLeaveHistoryBody" class="divide-y divide-slate-100">
            <!-- Populated via JavaScript -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 6. LEAVE REQUEST DETAILS MODAL                                        -->
  <!-- ===================================================================== -->
  <div id="hrLeaveDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="hrLvDetailsTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeHrLeaveDetailsModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="hrLvDetailsTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Leave Request Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Complete leave application summary.</p>
          </div>
          <button
            type="button"
            onclick="closeHrLeaveDetailsModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Leave Request Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto hr-lv-scroll">
          <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Personnel Name</p>
              <p id="hrLvDetailName" class="text-sm font-bold text-[#0B2A5B] mt-0.5"></p>
              <p id="hrLvDetailEmpNo" class="text-[11px] text-[#64748B] tabular-nums"></p>
            </div>
            <span id="hrLvDetailStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Employment Type</p>
              <p id="hrLvDetailEmpType" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Leave Type</p>
              <p id="hrLvDetailLeaveType" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Inclusive Start Date</p>
              <p id="hrLvDetailStartDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Inclusive End Date</p>
              <p id="hrLvDetailEndDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Number of Days</p>
              <p id="hrLvDetailDays" class="font-bold text-[#0041A5] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Date Filed</p>
              <p id="hrLvDetailDateFiled" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Current Status</p>
              <p id="hrLvDetailStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Remarks</p>
            <p id="hrLvDetailRemarks" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
          <button
            type="button"
            onclick="closeHrLeaveDetailsModal()"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 7. REVIEW / APPROVE / REJECT LEAVE REQUEST MODAL                      -->
  <!-- ===================================================================== -->
  <div id="hrLeaveReviewModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="hrLvReviewTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeHrLeaveReviewModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="hrLvReviewTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Review Leave Request</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Verify request details before approving or rejecting.</p>
          </div>
          <button
            type="button"
            onclick="closeHrLeaveReviewModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Review modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto hr-lv-scroll">
          <input type="hidden" id="hrLvReviewRecordId">

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80 space-y-1.5">
            <div class="flex items-center justify-between gap-2">
              <p id="hrLvReviewName" class="text-sm font-bold text-[#0B2A5B]"></p>
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                Pending
              </span>
            </div>
            <p id="hrLvReviewMeta" class="text-[11px] text-[#64748B]"></p>
            <p id="hrLvReviewDates" class="text-xs font-semibold text-[#1E293B] pt-1"></p>
            <p id="hrLvReviewRemarks" class="text-[11px] text-[#475569]"></p>
          </div>

          <div id="hrLvReviewError" class="hidden p-3 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-[11px] font-medium"></div>

          <!-- Rejection Reason Input -->
          <div id="hrLvRejectReasonSection" class="hidden space-y-1.5">
            <label for="hrLvRejectionReasonInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
              Rejection Reason <span class="text-rose-600">*</span>
            </label>
            <textarea
              id="hrLvRejectionReasonInput"
              rows="3"
              placeholder="Enter required reason for rejecting this leave request..."
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
            ></textarea>
          </div>

          <!-- Confirmation Banner -->
          <div id="hrLvConfirmPrompt" class="hidden p-3 rounded-md bg-amber-50 border border-amber-200 text-amber-900 text-[11px]">
            <p id="hrLvConfirmPromptTitle" class="font-bold"></p>
            <p id="hrLvConfirmPromptText" class="mt-0.5"></p>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-end gap-2">
          <button
            type="button"
            onclick="closeHrLeaveReviewModal()"
            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Cancel
          </button>

          <button
            type="button"
            onclick="prepareHrLeaveRejection()"
            class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="x" class="w-3.5 h-3.5"></i>
            <span>Reject</span>
          </button>

          <button
            type="button"
            onclick="prepareHrLeaveApproval()"
            class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="check" class="w-3.5 h-3.5"></i>
            <span>Approve</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 8. TOAST NOTIFICATION CONTAINER                                       -->
  <!-- ===================================================================== -->
  <div id="hrLvToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    const HR_LEAVE_REFERENCE_TODAY = '2026-12-16';

    const HR_LEAVE_SEED = [
      {
        id: 'LV-2026-001',
        personnelName: 'Roberto G. Villanueva',
        employeeNumber: 'TESDA-NIR-0104',
        employmentType: 'Permanent',
        leaveType: 'Vacation Leave',
        startDate: '2026-12-21',
        endDate: '2026-12-23',
        days: 3,
        dateFiled: '2026-12-16',
        status: 'Pending',
        remarks: 'Year-end family travel arrangement.'
      },
      {
        id: 'LV-2026-002',
        personnelName: 'Engr. Maria Lourdes Santos',
        employeeNumber: 'TESDA-NIR-0108',
        employmentType: 'Permanent',
        leaveType: 'Sick Leave',
        startDate: '2026-12-14',
        endDate: '2026-12-15',
        days: 2,
        dateFiled: '2026-12-14',
        status: 'Approved',
        remarks: 'Approved by authorized office signatory.'
      },
      {
        id: 'LV-2026-003',
        personnelName: 'Rowena S. Magbanua',
        employeeNumber: 'TESDA-NIR-0218',
        employmentType: 'Permanent',
        leaveType: 'Special Privilege Leave',
        startDate: '2026-12-18',
        endDate: '2026-12-18',
        days: 1,
        dateFiled: '2026-12-15',
        status: 'Pending',
        remarks: 'Personal milestone observance.'
      },
      {
        id: 'LV-2026-004',
        personnelName: 'Juan Miguel Dela Cruz',
        employeeNumber: 'TESDA-NIR-0211',
        employmentType: 'Permanent',
        leaveType: 'Vacation Leave',
        startDate: '2026-12-07',
        endDate: '2026-12-09',
        days: 3,
        dateFiled: '2026-12-02',
        status: 'Approved',
        remarks: 'Completed scheduled deliverables prior to leave.'
      },
      {
        id: 'LV-2026-005',
        personnelName: 'Angela Mae T. Navarro',
        employeeNumber: 'TESDA-NIR-0225',
        employmentType: 'Contract of Service (COS)',
        leaveType: 'Other',
        startDate: '2026-12-16',
        endDate: '2026-12-16',
        days: 1,
        dateFiled: '2026-12-16',
        status: 'Approved',
        remarks: 'Personal errand filed and cleared.'
      },
      {
        id: 'LV-2026-006',
        personnelName: 'Clarissa M. Mendoza',
        employeeNumber: 'TESDA-NIR-0302',
        employmentType: 'Permanent',
        leaveType: 'Vacation Leave',
        startDate: '2026-12-28',
        endDate: '2026-12-30',
        days: 3,
        dateFiled: '2026-12-11',
        status: 'Pending',
        remarks: 'Requested holiday leave schedule.'
      },
      {
        id: 'LV-2026-007',
        personnelName: 'Carlos Eduardo Lim',
        employeeNumber: 'TESDA-NIR-0309',
        employmentType: 'Job Order (JO)',
        leaveType: 'Other',
        startDate: '2026-12-15',
        endDate: '2026-12-15',
        days: 1,
        dateFiled: '2026-12-15',
        status: 'Approved',
        remarks: 'Approved absence notice.'
      },
      {
        id: 'LV-2026-008',
        personnelName: 'Derrick John P. Alcala',
        employeeNumber: 'TESDA-NIR-0317',
        employmentType: 'Casual',
        leaveType: 'Vacation Leave',
        startDate: '2026-11-25',
        endDate: '2026-11-27',
        days: 3,
        dateFiled: '2026-11-20',
        status: 'Rejected',
        remarks: 'Rejected: Peak reporting schedule conflict.'
      },
      {
        id: 'LV-2026-009',
        personnelName: 'Ana Patricia Reyes',
        employeeNumber: 'TESDA-NIR-0312',
        employmentType: 'Contract of Service (COS)',
        leaveType: 'Paternity Leave',
        startDate: '2026-11-10',
        endDate: '2026-11-16',
        days: 7,
        dateFiled: '2026-11-04',
        status: 'Approved',
        remarks: 'Recorded leave period.'
      },
      {
        id: 'LV-2026-010',
        personnelName: 'Ma. Theresa Bautista Velasco',
        employeeNumber: 'TESDA-NIR-0234',
        employmentType: 'Permanent',
        leaveType: 'Maternity Leave',
        startDate: '2026-10-05',
        endDate: '2026-11-20',
        days: 47,
        dateFiled: '2026-09-22',
        status: 'Approved',
        remarks: 'Recorded maternity leave duration.'
      }
    ];

    const HR_LV_PAGE_SIZE = 6;

    let hrLeaveRecords = HR_LEAVE_SEED.map((item) => ({ ...item }));
    let hrFilteredLeave = [];
    let hrLvCurrentPage = 1;
    let hrLvSortField = 'personnelName';
    let hrLvSortAsc = true;
    let hrLvHistoryTab = 'All';
    let hrLvPendingConfirmAction = null;

    function escapeHrLvHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function formatHrLvDate(isoStr) {
      if (!isoStr) return '—';
      const parts = isoStr.split('-');
      if (parts.length !== 3) return isoStr;
      const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      if (Number.isNaN(d.getTime())) return isoStr;
      return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function formatHrLvInclusiveDates(startIso, endIso) {
      if (!startIso && !endIso) return '—';
      if (startIso === endIso) return formatHrLvDate(startIso);
      return `${formatHrLvDate(startIso)} – ${formatHrLvDate(endIso)}`;
    }

    function getHrLvStatusBadgeHtml(status) {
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

    function updateHrLeaveSummaryCards() {
      const total = hrLeaveRecords.length;
      const pending = hrLeaveRecords.filter((r) => r.status === 'Pending').length;
      const approved = hrLeaveRecords.filter((r) => r.status === 'Approved').length;
      const rejected = hrLeaveRecords.filter((r) => r.status === 'Rejected').length;

      const totalEl = document.getElementById('hrLvCardTotal');
      const pendingEl = document.getElementById('hrLvCardPending');
      const approvedEl = document.getElementById('hrLvCardApproved');
      const rejectedEl = document.getElementById('hrLvCardRejected');

      if (totalEl) totalEl.textContent = String(total);
      if (pendingEl) pendingEl.textContent = String(pending);
      if (approvedEl) approvedEl.textContent = String(approved);
      if (rejectedEl) rejectedEl.textContent = String(rejected);
    }

    function getHrLvFilters() {
      return {
        search: (document.getElementById('hrLvFilterSearch')?.value || '').trim().toLowerCase(),
        leaveType: document.getElementById('hrLvFilterLeaveType')?.value || 'All Types',
        status: document.getElementById('hrLvFilterStatus')?.value || 'All Statuses',
        dateFiled: document.getElementById('hrLvFilterDateFiled')?.value || 'All Dates',
        employmentType: document.getElementById('hrLvFilterEmpType')?.value || 'All Types'
      };
    }

    function updateHrLvFilterLabel(filters) {
      const labelEl = document.getElementById('hrLvFilterStatusLabel');
      if (!labelEl) return;

      const parts = [
        filters.leaveType === 'All Types' ? 'All Types' : filters.leaveType,
        filters.status === 'All Statuses' ? 'All Statuses' : filters.status,
        filters.dateFiled === 'All Dates' ? 'All Dates' : filters.dateFiled,
        filters.employmentType === 'All Types' ? 'All Employment Types' : filters.employmentType
      ];
      const searchPart = filters.search ? ` • Search: "${filters.search}"` : '';
      labelEl.textContent = `${parts.join(' • ')}${searchPart}`;
    }

    function matchesDateFiledFilter(dateFiledIso, filterVal) {
      if (!filterVal || filterVal === 'All Dates') return true;
      if (!dateFiledIso) return false;

      if (filterVal === 'Today') {
        return dateFiledIso === HR_LEAVE_REFERENCE_TODAY;
      }

      const refParts = HR_LEAVE_REFERENCE_TODAY.split('-');
      const refDate = new Date(Number(refParts[0]), Number(refParts[1]) - 1, Number(refParts[2]));
      const filedParts = dateFiledIso.split('-');
      const filedDate = new Date(Number(filedParts[0]), Number(filedParts[1]) - 1, Number(filedParts[2]));

      if (Number.isNaN(refDate.getTime()) || Number.isNaN(filedDate.getTime())) return true;

      if (filterVal === 'This Month') {
        return (
          filedDate.getFullYear() === refDate.getFullYear() &&
          filedDate.getMonth() === refDate.getMonth()
        );
      }

      if (filterVal === 'This Week') {
        const dayOfWeek = refDate.getDay(); // 0 (Sun) .. 6 (Sat)
        const startOfWeek = new Date(refDate);
        startOfWeek.setDate(refDate.getDate() - dayOfWeek);
        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(startOfWeek.getDate() + 6);
        return filedDate >= startOfWeek && filedDate <= endOfWeek;
      }

      return true;
    }

    function sortHrLeaveList(list) {
      const sorted = [...list];
      sorted.sort((a, b) => {
        let cmp = 0;
        if (hrLvSortField === 'days') {
          cmp = Number(a.days || 0) - Number(b.days || 0);
        } else {
          const valA = String(a[hrLvSortField] ?? '').toLowerCase();
          const valB = String(b[hrLvSortField] ?? '').toLowerCase();
          cmp = valA.localeCompare(valB);
        }
        if (cmp === 0) {
          cmp = a.personnelName.localeCompare(b.personnelName);
        }
        return hrLvSortAsc ? cmp : -cmp;
      });
      return sorted;
    }

    function toggleHrLeaveSort(field) {
      if (hrLvSortField === field) {
        hrLvSortAsc = !hrLvSortAsc;
      } else {
        hrLvSortField = field;
        hrLvSortAsc = true;
      }

      const labels = {
        personnelName: 'Name',
        employeeNumber: 'Emp #',
        employmentType: 'Emp Type',
        leaveType: 'Leave Type',
        startDate: 'Dates',
        days: 'Days',
        dateFiled: 'Date Filed',
        status: 'Status'
      };
      const labelEl = document.getElementById('hrLvSortLabel');
      if (labelEl) {
        const dir = hrLvSortAsc
          ? (field === 'days' ? 'Low–High' : 'A–Z')
          : (field === 'days' ? 'High–Low' : 'Z–A');
        labelEl.textContent = `Sort: ${labels[field] || field} (${dir})`;
      }

      hrFilteredLeave = sortHrLeaveList(hrFilteredLeave);
      renderHrLeaveTable();
    }

    function computeFilteredLeave() {
      const filters = getHrLvFilters();
      updateHrLvFilterLabel(filters);

      const matched = hrLeaveRecords.filter((rec) => {
        if (filters.leaveType !== 'All Types' && rec.leaveType !== filters.leaveType) return false;
        if (filters.status !== 'All Statuses' && rec.status !== filters.status) return false;
        if (filters.employmentType !== 'All Types' && rec.employmentType !== filters.employmentType) return false;
        if (!matchesDateFiledFilter(rec.dateFiled, filters.dateFiled)) return false;

        if (filters.search) {
          const nameMatch = (rec.personnelName || '').toLowerCase().includes(filters.search);
          const empMatch = (rec.employeeNumber || '').toLowerCase().includes(filters.search);
          if (!nameMatch && !empMatch) return false;
        }

        return true;
      });

      hrFilteredLeave = sortHrLeaveList(matched);
    }

    function applyHrLeaveFilters(resetPage = true) {
      if (resetPage) hrLvCurrentPage = 1;
      computeFilteredLeave();
      renderHrLeaveTable();
    }

    function clearHrLeaveFilters() {
      const searchEl = document.getElementById('hrLvFilterSearch');
      const typeEl = document.getElementById('hrLvFilterLeaveType');
      const statusEl = document.getElementById('hrLvFilterStatus');
      const dateEl = document.getElementById('hrLvFilterDateFiled');
      const empTypeEl = document.getElementById('hrLvFilterEmpType');

      if (searchEl) searchEl.value = '';
      if (typeEl) typeEl.value = 'All Types';
      if (statusEl) statusEl.value = 'All Statuses';
      if (dateEl) dateEl.value = 'All Dates';
      if (empTypeEl) empTypeEl.value = 'All Types';

      hrLvCurrentPage = 1;
      computeFilteredLeave();
      renderHrLeaveTable();
      showHrLvToast('Leave request filters cleared.', 'info');
    }

    function refreshHrLeaveRecords() {
      updateHrLeaveSummaryCards();
      computeFilteredLeave();
      renderHrLeaveTable();
      renderHrLeaveHistory();
      showHrLvToast('Leave requests and summary counts refreshed.', 'info');
    }

    function changeHrLeavePage(page) {
      const totalPages = Math.max(1, Math.ceil(hrFilteredLeave.length / HR_LV_PAGE_SIZE));
      if (page < 1 || page > totalPages) return;
      hrLvCurrentPage = page;
      renderHrLeaveTable();
    }

    function buildHrLeaveActionsHtml(rec) {
      const safeId = escapeHrLvHtml(rec.id);
      const viewBtn = `
        <button
          type="button"
          onclick="openHrLeaveDetailsModal('${safeId}')"
          class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0B2A5B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
        >
          <i data-lucide="eye" class="w-3 h-3 text-[#0041A5]"></i>
          <span>View Details</span>
        </button>
      `;

      if (rec.status !== 'Pending') {
        return `<div class="inline-flex items-center justify-end gap-1.5">${viewBtn}</div>`;
      }

      return `
        <div class="inline-flex items-center justify-end gap-1.5">
          ${viewBtn}
          <button
            type="button"
            onclick="openHrLeaveReviewModal('${safeId}', 'review')"
            class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0041A5] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="file-search" class="w-3 h-3"></i>
            <span>Review Request</span>
          </button>
          <button
            type="button"
            onclick="openHrLeaveReviewModal('${safeId}', 'approve')"
            class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="check" class="w-3 h-3"></i>
            <span>Approve</span>
          </button>
          <button
            type="button"
            onclick="openHrLeaveReviewModal('${safeId}', 'reject')"
            class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="x" class="w-3 h-3"></i>
            <span>Reject</span>
          </button>
        </div>
      `;
    }

    function renderHrLeaveTable() {
      const tbody = document.getElementById('hrLeaveTableBody');
      const summaryEl = document.getElementById('hrLvResultSummary');
      const pageTextEl = document.getElementById('hrLvPaginationText');
      const pageBtnsEl = document.getElementById('hrLvPageButtons');
      const prevBtn = document.getElementById('hrLvPrevPageBtn');
      const nextBtn = document.getElementById('hrLvNextPageBtn');

      if (!tbody) return;

      const totalCount = hrFilteredLeave.length;
      const totalPages = Math.max(1, Math.ceil(totalCount / HR_LV_PAGE_SIZE));
      if (hrLvCurrentPage > totalPages) hrLvCurrentPage = totalPages;

      const startIdx = (hrLvCurrentPage - 1) * HR_LV_PAGE_SIZE;
      const pageRows = hrFilteredLeave.slice(startIdx, startIdx + HR_LV_PAGE_SIZE);

      if (summaryEl) {
        summaryEl.textContent = `Showing ${totalCount} ${totalCount === 1 ? 'request' : 'requests'}`;
      }

      if (totalCount === 0) {
        if (pageTextEl) pageTextEl.textContent = 'Page 0 of 0';
        if (prevBtn) prevBtn.disabled = true;
        if (nextBtn) nextBtn.disabled = true;
        if (pageBtnsEl) pageBtnsEl.innerHTML = '';

        tbody.innerHTML = `
          <tr>
            <td colspan="9" class="py-10 px-4 text-center">
              <div class="max-w-sm mx-auto space-y-1.5">
                <p class="text-xs font-bold text-[#0B2A5B]">No leave requests match the selected filters</p>
                <p class="text-[11px] text-[#64748B]">
                  Adjust your search or filter selections, or click Clear Filters to view all leave requests.
                </p>
              </div>
            </td>
          </tr>
        `;
        if (window.lucide) lucide.createIcons();
        return;
      }

      const showFrom = startIdx + 1;
      const showTo = Math.min(startIdx + HR_LV_PAGE_SIZE, totalCount);
      if (pageTextEl) {
        pageTextEl.textContent = `Showing ${showFrom}–${showTo} of ${totalCount} • Page ${hrLvCurrentPage} of ${totalPages}`;
      }
      if (prevBtn) prevBtn.disabled = hrLvCurrentPage <= 1;
      if (nextBtn) nextBtn.disabled = hrLvCurrentPage >= totalPages;

      if (pageBtnsEl) {
        let btns = '';
        for (let p = 1; p <= totalPages; p++) {
          const isActive = p === hrLvCurrentPage;
          btns += `
            <button
              type="button"
              onclick="changeHrLeavePage(${p})"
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
          const daysText = `${Number(rec.days || 0)} ${Number(rec.days) === 1 ? 'day' : 'days'}`;
          return `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeHrLvHtml(rec.personnelName)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrLvHtml(rec.employeeNumber)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrLvHtml(rec.employmentType)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrLvHtml(rec.leaveType)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrLvHtml(formatHrLvInclusiveDates(rec.startDate, rec.endDate))}</td>
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap tabular-nums">${escapeHrLvHtml(daysText)}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${escapeHrLvHtml(formatHrLvDate(rec.dateFiled))}</td>
              <td class="py-3 px-4 whitespace-nowrap">${getHrLvStatusBadgeHtml(rec.status)}</td>
              <td class="py-3 px-4 text-right whitespace-nowrap">${buildHrLeaveActionsHtml(rec)}</td>
            </tr>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    function setHrLeaveHistoryTab(tabName) {
      hrLvHistoryTab = tabName;
      document.querySelectorAll('.hr-lv-hist-tab').forEach((btn) => {
        const isSelected = btn.getAttribute('data-hr-hist-tab') === tabName;
        if (isSelected) {
          btn.className = 'hr-lv-hist-tab px-2.5 py-1 rounded transition cursor-pointer bg-[#0041A5] text-white';
        } else {
          btn.className = 'hr-lv-hist-tab px-2.5 py-1 rounded transition cursor-pointer text-[#475569] hover:text-[#0B2A5B]';
        }
      });
      renderHrLeaveHistory();
    }

    function renderHrLeaveHistory() {
      const tbody = document.getElementById('hrLeaveHistoryBody');
      if (!tbody) return;

      const query = (document.getElementById('hrLvHistorySearch')?.value || '').trim().toLowerCase();

      const items = hrLeaveRecords.filter((rec) => {
        if (hrLvHistoryTab !== 'All' && rec.status !== hrLvHistoryTab) return false;
        if (query) {
          const hay = `${rec.personnelName} ${rec.employeeNumber} ${rec.leaveType} ${rec.status}`.toLowerCase();
          if (!hay.includes(query)) return false;
        }
        return true;
      });

      if (!items.length) {
        tbody.innerHTML = `
          <tr>
            <td colspan="7" class="py-7 px-4 text-center text-xs text-[#64748B]">
              No leave history records match the selected tab or search query.
            </td>
          </tr>
        `;
        return;
      }

      tbody.innerHTML = items
        .map((rec) => {
          const safeId = escapeHrLvHtml(rec.id);
          return `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-2.5 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeHrLvHtml(rec.personnelName)}</td>
              <td class="py-2.5 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrLvHtml(rec.employeeNumber)}</td>
              <td class="py-2.5 px-4 text-[#475569] whitespace-nowrap">${escapeHrLvHtml(rec.leaveType)}</td>
              <td class="py-2.5 px-4 text-[#475569] whitespace-nowrap">${escapeHrLvHtml(formatHrLvInclusiveDates(rec.startDate, rec.endDate))}</td>
              <td class="py-2.5 px-4 text-[#64748B] whitespace-nowrap">${escapeHrLvHtml(formatHrLvDate(rec.dateFiled))}</td>
              <td class="py-2.5 px-4 whitespace-nowrap">${getHrLvStatusBadgeHtml(rec.status)}</td>
              <td class="py-2.5 px-4 text-right whitespace-nowrap">
                <button
                  type="button"
                  onclick="openHrLeaveDetailsModal('${safeId}')"
                  class="px-2 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0041A5] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="eye" class="w-3 h-3"></i>
                  <span>View</span>
                </button>
              </td>
            </tr>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    function openHrLeaveDetailsModal(recordId) {
      const rec = hrLeaveRecords.find((r) => r.id === recordId);
      if (!rec) return;

      document.getElementById('hrLvDetailName').textContent = rec.personnelName;
      document.getElementById('hrLvDetailEmpNo').textContent = `Employee Number: ${rec.employeeNumber}`;
      document.getElementById('hrLvDetailEmpType').textContent = rec.employmentType;
      document.getElementById('hrLvDetailLeaveType').textContent = rec.leaveType;
      document.getElementById('hrLvDetailStartDate').textContent = formatHrLvDate(rec.startDate);
      document.getElementById('hrLvDetailEndDate').textContent = formatHrLvDate(rec.endDate);
      document.getElementById('hrLvDetailDays').textContent = `${Number(rec.days || 0)} ${Number(rec.days) === 1 ? 'day' : 'days'}`;
      document.getElementById('hrLvDetailDateFiled').textContent = formatHrLvDate(rec.dateFiled);
      document.getElementById('hrLvDetailStatusText').textContent = rec.status;
      document.getElementById('hrLvDetailRemarks').textContent = rec.remarks || 'No remarks provided.';

      const badgeEl = document.getElementById('hrLvDetailStatusBadge');
      if (badgeEl) {
        if (rec.status === 'Approved') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
        } else if (rec.status === 'Rejected') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200';
        } else {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200';
        }
        badgeEl.textContent = rec.status;
      }

      const modal = document.getElementById('hrLeaveDetailsModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    function closeHrLeaveDetailsModal() {
      const modal = document.getElementById('hrLeaveDetailsModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    function resetReviewPromptState() {
      hrLvPendingConfirmAction = null;
      const errBox = document.getElementById('hrLvReviewError');
      const promptBox = document.getElementById('hrLvConfirmPrompt');
      if (errBox) {
        errBox.classList.add('hidden');
        errBox.textContent = '';
      }
      if (promptBox) {
        promptBox.classList.add('hidden');
      }
    }

    function openHrLeaveReviewModal(recordId, mode = 'review') {
      const rec = hrLeaveRecords.find((r) => r.id === recordId);
      if (!rec || rec.status !== 'Pending') return;

      document.getElementById('hrLvReviewRecordId').value = rec.id;
      document.getElementById('hrLvReviewName').textContent = rec.personnelName;
      document.getElementById('hrLvReviewMeta').textContent = `${rec.employeeNumber} • ${rec.employmentType} • ${rec.leaveType}`;
      document.getElementById('hrLvReviewDates').textContent = `Inclusive Dates: ${formatHrLvInclusiveDates(rec.startDate, rec.endDate)} (${rec.days} ${rec.days === 1 ? 'day' : 'days'}) • Filed ${formatHrLvDate(rec.dateFiled)}`;
      document.getElementById('hrLvReviewRemarks').textContent = `Remarks: ${rec.remarks || 'None'}`;

      const reasonSection = document.getElementById('hrLvRejectReasonSection');
      const reasonInput = document.getElementById('hrLvRejectionReasonInput');
      if (reasonInput) reasonInput.value = '';
      resetReviewPromptState();

      if (mode === 'reject') {
        if (reasonSection) reasonSection.classList.remove('hidden');
        prepareHrLeaveRejection();
      } else if (mode === 'approve') {
        if (reasonSection) reasonSection.classList.add('hidden');
        prepareHrLeaveApproval();
      } else {
        if (reasonSection) reasonSection.classList.add('hidden');
      }

      const modal = document.getElementById('hrLeaveReviewModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    function closeHrLeaveReviewModal() {
      const modal = document.getElementById('hrLeaveReviewModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      resetReviewPromptState();
    }

    function prepareHrLeaveApproval() {
      const recordId = document.getElementById('hrLvReviewRecordId')?.value || '';
      const rec = hrLeaveRecords.find((r) => r.id === recordId);
      if (!rec) return;

      const reasonSection = document.getElementById('hrLvRejectReasonSection');
      if (reasonSection) reasonSection.classList.add('hidden');

      const errBox = document.getElementById('hrLvReviewError');
      if (errBox) {
        errBox.classList.add('hidden');
        errBox.textContent = '';
      }

      if (hrLvPendingConfirmAction !== 'approve') {
        hrLvPendingConfirmAction = 'approve';
        const promptBox = document.getElementById('hrLvConfirmPrompt');
        const promptTitle = document.getElementById('hrLvConfirmPromptTitle');
        const promptText = document.getElementById('hrLvConfirmPromptText');
        if (promptBox && promptTitle && promptText) {
          promptTitle.textContent = 'Confirm Leave Approval';
          promptText.textContent = `Change ${rec.personnelName}'s ${rec.leaveType} request to Approved? Click Approve again to confirm.`;
          promptBox.classList.remove('hidden');
        }
        return;
      }

      rec.status = 'Approved';
      rec.remarks = rec.remarks ? `${rec.remarks} (Approved)` : 'Approved';
      updateHrLeaveSummaryCards();
      computeFilteredLeave();
      renderHrLeaveTable();
      renderHrLeaveHistory();
      closeHrLeaveReviewModal();
      showHrLvToast(`Approved leave request for ${rec.personnelName}.`, 'success');
    }

    function prepareHrLeaveRejection() {
      const recordId = document.getElementById('hrLvReviewRecordId')?.value || '';
      const rec = hrLeaveRecords.find((r) => r.id === recordId);
      if (!rec) return;

      const reasonSection = document.getElementById('hrLvRejectReasonSection');
      const reasonInput = document.getElementById('hrLvRejectionReasonInput');
      const errBox = document.getElementById('hrLvReviewError');

      if (reasonSection && reasonSection.classList.contains('hidden')) {
        reasonSection.classList.remove('hidden');
        hrLvPendingConfirmAction = null;
        const promptBox = document.getElementById('hrLvConfirmPrompt');
        if (promptBox) promptBox.classList.add('hidden');
        return;
      }

      const reason = (reasonInput?.value || '').trim();
      if (!reason) {
        hrLvPendingConfirmAction = null;
        const promptBox = document.getElementById('hrLvConfirmPrompt');
        if (promptBox) promptBox.classList.add('hidden');
        if (errBox) {
          errBox.textContent = 'Please enter a rejection reason before submitting.';
          errBox.classList.remove('hidden');
        }
        return;
      }

      if (errBox) {
        errBox.classList.add('hidden');
        errBox.textContent = '';
      }

      if (hrLvPendingConfirmAction !== 'reject') {
        hrLvPendingConfirmAction = 'reject';
        const promptBox = document.getElementById('hrLvConfirmPrompt');
        const promptTitle = document.getElementById('hrLvConfirmPromptTitle');
        const promptText = document.getElementById('hrLvConfirmPromptText');
        if (promptBox && promptTitle && promptText) {
          promptTitle.textContent = 'Confirm Leave Rejection';
          promptText.textContent = `Reject ${rec.personnelName}'s leave request with reason: "${reason}"? Click Reject again to confirm.`;
          promptBox.classList.remove('hidden');
        }
        return;
      }

      rec.status = 'Rejected';
      rec.remarks = `Rejected: ${reason}`;
      updateHrLeaveSummaryCards();
      computeFilteredLeave();
      renderHrLeaveTable();
      renderHrLeaveHistory();
      closeHrLeaveReviewModal();
      showHrLvToast(`Rejected leave request for ${rec.personnelName}.`, 'info');
    }

    function exportHrLeaveFilteredCsv() {
      computeFilteredLeave();

      const headers = [
        'Data Note',
        'Personnel Name',
        'Employee Number',
        'Employment Type',
        'Leave Type',
        'Inclusive Start Date',
        'Inclusive End Date',
        'Number of Days',
        'Date Filed',
        'Status',
        'Remarks'
      ];

      const rows = hrFilteredLeave.map((rec) => [
        'DEMONSTRATION DATA',
        rec.personnelName,
        rec.employeeNumber,
        rec.employmentType,
        rec.leaveType,
        rec.startDate,
        rec.endDate,
        Number(rec.days || 0),
        rec.dateFiled,
        rec.status,
        rec.remarks || ''
      ]);

      const escapeCsv = (val) => `"${String(val ?? '').replace(/"/g, '""')}"`;
      const csvContent = [headers, ...rows]
        .map((line) => line.map(escapeCsv).join(','))
        .join('\r\n');

      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.setAttribute('href', url);
      link.setAttribute('download', `hr-leave-requests-${HR_LEAVE_REFERENCE_TODAY}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);

      showHrLvToast(
        `Exported ${hrFilteredLeave.length} filtered leave ${hrFilteredLeave.length === 1 ? 'request' : 'requests'} to CSV.`,
        'success'
      );
    }

    function showHrLvToast(message, type = 'info') {
      const container = document.getElementById('hrLvToastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      const isSuccess = type === 'success';
      const borderClass = isSuccess ? 'border-l-4 border-l-emerald-600' : 'border-l-4 border-l-[#0041A5]';
      const iconName = isSuccess ? 'check-circle-2' : 'info';
      const iconColor = isSuccess ? 'text-emerald-700' : 'text-[#0041A5]';

      toast.className = `pointer-events-auto bg-white border border-slate-200 ${borderClass} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B]`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-4 h-4 ${iconColor} shrink-0 mt-0.5"></i>
        <p class="flex-1 leading-snug font-medium">${escapeHrLvHtml(message)}</p>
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
        closeHrLeaveDetailsModal();
        closeHrLeaveReviewModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      updateHrLeaveSummaryCards();
      computeFilteredLeave();
      renderHrLeaveTable();
      renderHrLeaveHistory();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection