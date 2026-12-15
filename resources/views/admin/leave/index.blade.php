@extends('layouts.main')

@section('title', 'Leave Request Management')
@section('breadcrumb', 'Dashboard / Leave Request Management')
@section('page_title', 'Leave Request Management')

@push('styles')
  <style>
    .table-scroll::-webkit-scrollbar,
    .content-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .table-scroll::-webkit-scrollbar-track,
    .content-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }
    .table-scroll::-webkit-scrollbar-thumb,
    .content-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }
    .table-scroll::-webkit-scrollbar-thumb:hover,
    .content-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
@endpush

@section('content')
  <!-- Independent Scrollable Content Container (Keeps Sidebar Steady) -->
  <div class="h-[calc(100vh-5.5rem)] overflow-y-auto pr-1.5 content-scroll">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER ACTION ROW                                             -->
    <!-- ===================================================================== -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2.5 border-b border-slate-200">
      <div>
        <h2 class="text-sm font-bold text-[#0B2A5B]">Leave Request Management</h2>
        <p class="text-xs text-[#64748B] mt-0.5">
          Review and monitor personnel leave applications, approval status, and leave records across <span class="font-semibold text-[#1E293B]">TESDA NIR</span>.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2 shrink-0">
        <button
          type="button"
          id="refreshLeaveBtn"
          class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
        >
          <i data-lucide="refresh-cw" id="refreshLeaveIcon" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          <span>Refresh</span>
        </button>

        <button
          type="button"
          id="exportLeaveCsvBtn"
          class="px-3.5 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
        >
          <i data-lucide="download" class="w-3.5 h-3.5"></i>
          <span>Export Report</span>
        </button>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. PROTOTYPE DEMONSTRATION NOTICE                                     -->
    <!-- ===================================================================== -->
    <div class="mt-2.5 px-3.5 py-2 rounded-lg bg-amber-50/90 border border-amber-200 text-amber-900 text-xs flex items-start sm:items-center gap-2.5">
      <i data-lucide="info" class="w-4 h-4 text-[#F59E0B] shrink-0 mt-0.5 sm:mt-0"></i>
      <span>
        <strong>Demonstration Notice:</strong> All leave applications, summary figures, and approval actions shown on this page are fictional sample data for frontend prototype review only.
      </span>
    </div>

    <!-- Transient Feedback Toast Banner -->
    <div id="leaveToastBanner" class="hidden mt-2.5 px-4 py-2.5 rounded-lg bg-blue-50 border border-blue-200 text-[#0B2A5B] text-xs flex items-center justify-between shadow-2xs" role="status" aria-live="polite">
      <div class="flex items-center gap-2">
        <i data-lucide="check-circle-2" id="leaveToastIcon" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
        <span id="leaveToastMessage" class="font-medium">Leave records updated.</span>
      </div>
      <button type="button" id="closeLeaveToastBtn" class="text-[#0041A5] hover:text-[#0B2A5B] cursor-pointer" aria-label="Dismiss notification">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
      </button>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. LEAVE REQUEST OVERVIEW (4 COMPACT SUMMARY CARDS)                   -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-3">
      <!-- Total Requests -->
      <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-2xs flex items-start justify-between gap-2">
        <div>
          <div class="flex items-center gap-1.5">
            <p class="text-xs font-semibold text-[#64748B]">Total Requests</p>
            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">Demo</span>
          </div>
          <p id="overviewTotalRequests" class="text-xl font-bold text-[#0B2A5B] mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-0.5">Sample leave applications</p>
        </div>
        <div class="p-2 rounded-lg bg-blue-50 text-[#0041A5] shrink-0">
          <i data-lucide="file-text" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Pending Requests -->
      <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-2xs flex items-start justify-between gap-2">
        <div>
          <div class="flex items-center gap-1.5">
            <p class="text-xs font-semibold text-[#64748B]">Pending Requests</p>
            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">Demo</span>
          </div>
          <p id="overviewPendingRequests" class="text-xl font-bold text-amber-600 mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-0.5">Awaiting administrative action</p>
        </div>
        <div class="p-2 rounded-lg bg-amber-50 text-amber-600 shrink-0">
          <i data-lucide="clock" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Approved Requests -->
      <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-2xs flex items-start justify-between gap-2">
        <div>
          <div class="flex items-center gap-1.5">
            <p class="text-xs font-semibold text-[#64748B]">Approved Requests</p>
            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">Demo</span>
          </div>
          <p id="overviewApprovedRequests" class="text-xl font-bold text-emerald-700 mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-0.5">Cleared leave applications</p>
        </div>
        <div class="p-2 rounded-lg bg-emerald-50 text-emerald-700 shrink-0">
          <i data-lucide="check-circle-2" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Rejected Requests -->
      <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-2xs flex items-start justify-between gap-2">
        <div>
          <div class="flex items-center gap-1.5">
            <p class="text-xs font-semibold text-[#64748B]">Rejected Requests</p>
            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600">Demo</span>
          </div>
          <p id="overviewRejectedRequests" class="text-xl font-bold text-rose-700 mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-0.5">Disapproved applications</p>
        </div>
        <div class="p-2 rounded-lg bg-rose-50 text-rose-700 shrink-0">
          <i data-lucide="x-circle" class="w-4 h-4"></i>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 4. SEARCH AND FILTERS                                                 -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 mt-3 shadow-2xs overflow-hidden">
      <div class="px-4 py-2.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <i data-lucide="filter" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          <h3 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Search &amp; Filter Leave Requests</h3>
        </div>
        <span class="text-[11px] text-[#64748B]">Filter demonstration records by employee, leave type, status, division, or date filed</span>
      </div>

      <div class="p-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          <!-- Search by Employee Name or Employee ID -->
          <div class="sm:col-span-2 lg:col-span-4">
            <label for="filterLeaveSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Employee
            </label>
            <div class="relative">
              <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </div>
              <input
                type="text"
                id="filterLeaveSearch"
                placeholder="Employee name or ID..."
                class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>

          <!-- Leave Type -->
          <div class="lg:col-span-4">
            <label for="filterLeaveType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Leave Type
            </label>
            <select
              id="filterLeaveType"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="">All Leave Types</option>
              <option value="Vacation Leave">Vacation Leave</option>
              <option value="Sick Leave">Sick Leave</option>
              <option value="Special Privilege Leave">Special Privilege Leave</option>
              <option value="Maternity Leave">Maternity Leave</option>
              <option value="Paternity Leave">Paternity Leave</option>
              <option value="Forced / Mandatory Leave">Forced / Mandatory Leave</option>
              <option value="Solo Parent Leave">Solo Parent Leave</option>
              <option value="Study Leave">Study Leave</option>
            </select>
          </div>

          <!-- Status -->
          <div class="lg:col-span-4">
            <label for="filterLeaveStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Status
            </label>
            <select
              id="filterLeaveStatus"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="">All Statuses</option>
              <option value="Pending">Pending</option>
              <option value="Approved">Approved</option>
              <option value="Rejected">Rejected</option>
              <option value="Cancelled">Cancelled</option>
            </select>
          </div>

          <!-- Division -->
          <div class="sm:col-span-2 lg:col-span-6">
            <label for="filterLeaveDivision" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Division
            </label>
            <select
              id="filterLeaveDivision"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="">All Divisions</option>
              <option value="Office of the Regional Director (ORD)">Office of the Regional Director (ORD)</option>
              <option value="Regulatory and Operations Division (ROD)">Regulatory and Operations Division (ROD)</option>
              <option value="Financial and Administrative Services Division (FASD)">Financial and Administrative Services Division (FASD)</option>
            </select>
          </div>

          <!-- Date Filed: Start Date -->
          <div class="lg:col-span-3">
            <label for="filterDateFiledStart" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date Filed (From)
            </label>
            <input
              type="date"
              id="filterDateFiledStart"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>

          <!-- Date Filed: End Date -->
          <div class="lg:col-span-3">
            <label for="filterDateFiledEnd" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date Filed (To)
            </label>
            <input
              type="date"
              id="filterDateFiledEnd"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Filter Action Buttons -->
        <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
          <button
            type="button"
            id="clearLeaveFiltersBtn"
            class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Clear Filters</span>
          </button>

          <button
            type="button"
            id="applyLeaveFiltersBtn"
            class="px-3.5 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
          >
            <i data-lucide="check" class="w-3.5 h-3.5"></i>
            <span>Apply Filters</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 5. LEAVE REQUESTS TABLE                                               -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden mt-3 mb-4 shadow-2xs">
      <!-- Table Header Bar -->
      <div class="px-5 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="clipboard-check" class="w-4 h-4 text-[#0041A5]"></i>
          <h3 class="text-sm font-bold text-[#0B2A5B]">Personnel Leave Applications</h3>
          <span id="leaveRecordCountBadge" class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-blue-50 text-[#0041A5] border border-blue-100">
            0 requests
          </span>
        </div>

        <span class="text-[11px] text-[#64748B]">Showing demonstration leave records</span>
      </div>

      <!-- Responsive Table Wrapper -->
      <div class="overflow-x-auto table-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">Employee</th>
              <th class="py-3 px-4">Leave Type</th>
              <th class="py-3 px-4">Inclusive Dates</th>
              <th class="py-3 px-4">Number of Days</th>
              <th class="py-3 px-4">Date Filed</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="leaveTableBody" class="divide-y divide-slate-100">
            <!-- Rendered dynamically via JavaScript -->
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div class="px-5 py-3 border-t border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-3 text-[#64748B]">
          <span id="leavePaginationSummary">Showing <strong class="text-[#1E293B]">0</strong> to <strong class="text-[#1E293B]">0</strong> of <strong class="text-[#1E293B]">0</strong> entries</span>
          <span class="hidden sm:inline text-slate-300">|</span>
          <div class="inline-flex items-center gap-1.5">
            <label for="leavePageSizeSelect" class="text-[11px] font-medium text-[#64748B]">Records per page:</label>
            <select
              id="leavePageSizeSelect"
              class="px-2 py-1 text-xs font-semibold text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] transition cursor-pointer"
            >
              <option value="6" selected>6</option>
              <option value="10">10</option>
              <option value="15">15</option>
            </select>
          </div>
        </div>

        <div id="leavePaginationControls" class="inline-flex items-center gap-1 self-start sm:self-auto" aria-label="Leave requests pagination">
          <!-- Rendered dynamically via JavaScript -->
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 6. LEAVE REQUEST DETAILS MODAL                                        -->
  <!-- ===================================================================== -->
  <div id="leaveDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="leave-details-title" role="dialog" aria-modal="true">
    <div id="leaveDetailsBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-2xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0041A5] transition-all">
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-5 py-4 border-b border-slate-200 bg-slate-50/80">
          <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-lg bg-blue-50 border border-blue-100 text-[#0041A5]">
              <i data-lucide="file-text" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <h3 id="leave-details-title" class="text-sm font-bold text-[#0B2A5B]">Leave Request Details</h3>
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded bg-amber-100 text-amber-900 border border-amber-200">
                  Demonstration Data
                </span>
              </div>
              <p class="text-[11px] text-[#64748B] mt-0.5">Complete summary of the selected sample leave application.</p>
            </div>
          </div>

          <button type="button" id="closeLeaveDetailsTopBtn" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="px-5 py-4 space-y-4 max-h-[75vh] overflow-y-auto table-scroll text-xs">
          <!-- Demonstration Notice -->
          <div class="p-2.5 rounded-lg bg-amber-50/80 border border-amber-200 text-amber-900 text-[11px] flex items-center gap-2">
            <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B] shrink-0"></i>
            <span>This leave application is fictional demonstration data for prototype preview only.</span>
          </div>

          <!-- Section A: Employee Information -->
          <div>
            <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B] mb-2 flex items-center gap-1.5">
              <i data-lucide="user" class="w-3.5 h-3.5 text-[#0041A5]"></i>
              <span>Employee Information</span>
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Employee Name</p>
                <p id="detailEmpName" class="font-bold text-[#1E293B]"></p>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Employee ID</p>
                <p id="detailEmpId" class="font-mono font-bold text-[#0B2A5B]"></p>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Division</p>
                <p id="detailEmpDivision" class="font-semibold text-[#1E293B]"></p>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Employment Type</p>
                <p id="detailEmpType" class="font-semibold text-[#1E293B]"></p>
              </div>
            </div>
          </div>

          <!-- Section B: Leave Information -->
          <div>
            <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B] mb-2 flex items-center gap-1.5">
              <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#0041A5]"></i>
              <span>Leave Information</span>
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Leave Type</p>
                <p id="detailLeaveType" class="font-bold text-[#1E293B]"></p>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Inclusive Dates</p>
                <p id="detailInclusiveDates" class="font-semibold text-[#1E293B]"></p>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Number of Days</p>
                <p id="detailNumDays" class="font-bold text-[#0B2A5B]"></p>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Date Filed</p>
                <p id="detailDateFiled" class="font-semibold text-[#1E293B]"></p>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-slate-50/70 sm:col-span-2">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Reason for Leave</p>
                <p id="detailReason" class="text-[#334155] leading-relaxed"></p>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-white sm:col-span-2">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Supporting Documents (Demonstration Attachment)</p>
                <div id="detailDocumentsContainer"></div>
              </div>
            </div>
          </div>

          <!-- Section C: Approval Information -->
          <div>
            <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B] mb-2 flex items-center gap-1.5">
              <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#0041A5]"></i>
              <span>Approval Information</span>
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Current Status</p>
                <div id="detailStatusBadge"></div>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Approver</p>
                <p id="detailApprover" class="font-semibold text-[#1E293B]"></p>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Approval Date</p>
                <p id="detailApprovalDate" class="font-semibold text-[#1E293B]"></p>
              </div>

              <div class="p-2.5 rounded-lg border border-slate-200 bg-slate-50/70 sm:col-span-3">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-0.5">Remarks</p>
                <p id="detailRemarks" class="text-[#334155] leading-relaxed"></p>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-2">
          <span class="text-[11px] text-[#64748B]">Frontend prototype demonstration record</span>
          <button
            type="button"
            id="closeLeaveDetailsFooterBtn"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 7. APPROVE CONFIRMATION MODAL                                         -->
  <!-- ===================================================================== -->
  <div id="approveLeaveModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="approve-modal-title" role="dialog" aria-modal="true">
    <div id="approveLeaveBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-emerald-600 transition-all">
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-5 py-4 border-b border-slate-200 bg-slate-50/80">
          <div class="flex items-center gap-3">
            <div class="p-2 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-700">
              <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            </div>
            <div>
              <h3 id="approve-modal-title" class="text-sm font-bold text-[#0B2A5B]">Approve Leave Request</h3>
              <p class="text-[11px] text-[#64748B] mt-0.5">Confirm approval of this demonstration leave application.</p>
            </div>
          </div>

          <button type="button" id="closeApproveModalTopBtn" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="px-5 py-4 space-y-3 text-xs">
          <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-1.5">
            <div class="flex items-center justify-between gap-2">
              <span class="text-[#64748B]">Employee:</span>
              <span id="approveModalEmpName" class="font-bold text-[#1E293B]"></span>
            </div>
            <div class="flex items-center justify-between gap-2">
              <span class="text-[#64748B]">Leave Type:</span>
              <span id="approveModalLeaveType" class="font-semibold text-[#1E293B]"></span>
            </div>
            <div class="flex items-center justify-between gap-2">
              <span class="text-[#64748B]">Inclusive Dates:</span>
              <span id="approveModalDates" class="font-semibold text-[#1E293B]"></span>
            </div>
            <div class="flex items-center justify-between gap-2">
              <span class="text-[#64748B]">Duration:</span>
              <span id="approveModalDays" class="font-bold text-[#0B2A5B]"></span>
            </div>
          </div>

          <div>
            <label for="approveRemarksInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Approval Remarks (Optional)
            </label>
            <textarea
              id="approveRemarksInput"
              rows="2"
              placeholder="Optional administrative remarks..."
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            ></textarea>
          </div>

          <p class="text-[11px] text-[#64748B]">
            This action updates the sample request status to <strong>Approved</strong> in the frontend prototype only. No leave credits are deducted and no emails are sent.
          </p>
        </div>

        <!-- Modal Footer -->
        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
          <button
            type="button"
            id="cancelApproveModalBtn"
            class="px-3.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#475569] text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            id="confirmApproveLeaveBtn"
            class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
          >
            <i data-lucide="check" class="w-3.5 h-3.5"></i>
            <span>Confirm Approval</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 8. REJECT CONFIRMATION MODAL (REQUIRED REASON)                        -->
  <!-- ===================================================================== -->
  <div id="rejectLeaveModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="reject-modal-title" role="dialog" aria-modal="true">
    <div id="rejectLeaveBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-rose-600 transition-all">
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-5 py-4 border-b border-slate-200 bg-slate-50/80">
          <div class="flex items-center gap-3">
            <div class="p-2 rounded-lg bg-rose-50 border border-rose-100 text-rose-700">
              <i data-lucide="x-circle" class="w-5 h-5"></i>
            </div>
            <div>
              <h3 id="reject-modal-title" class="text-sm font-bold text-[#0B2A5B]">Reject Leave Request</h3>
              <p class="text-[11px] text-[#64748B] mt-0.5">Provide a rejection reason to disapprove this sample request.</p>
            </div>
          </div>

          <button type="button" id="closeRejectModalTopBtn" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="px-5 py-4 space-y-3 text-xs">
          <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-1.5">
            <div class="flex items-center justify-between gap-2">
              <span class="text-[#64748B]">Employee:</span>
              <span id="rejectModalEmpName" class="font-bold text-[#1E293B]"></span>
            </div>
            <div class="flex items-center justify-between gap-2">
              <span class="text-[#64748B]">Leave Type:</span>
              <span id="rejectModalLeaveType" class="font-semibold text-[#1E293B]"></span>
            </div>
            <div class="flex items-center justify-between gap-2">
              <span class="text-[#64748B]">Inclusive Dates:</span>
              <span id="rejectModalDates" class="font-semibold text-[#1E293B]"></span>
            </div>
          </div>

          <div>
            <label for="rejectReasonInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Reason for Rejection <span class="text-rose-600">*</span>
            </label>
            <textarea
              id="rejectReasonInput"
              rows="3"
              required
              placeholder="Enter reason for rejecting this leave application..."
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-600/15 transition"
            ></textarea>
            <p id="rejectReasonError" class="hidden text-[11px] font-semibold text-rose-600 mt-1">
              Please enter a rejection reason before confirming.
            </p>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
          <button
            type="button"
            id="cancelRejectModalBtn"
            class="px-3.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#475569] text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            id="confirmRejectLeaveBtn"
            class="px-4 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
          >
            <i data-lucide="x" class="w-3.5 h-3.5"></i>
            <span>Confirm Rejection</span>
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
      // 1. FICTIONAL DEMONSTRATION LEAVE REQUEST RECORDS
      // =========================================================================
      const DEMO_CURRENT_DATE = '2026-12-16';

      const demonstrationLeaveRequests = [
        {
          requestId: 'LR-DEMO-001',
          employeeName: 'Sample Employee 01 (Ramos, K.)',
          employeeId: 'NIR-DEMO-201',
          division: 'Regulatory and Operations Division (ROD)',
          divisionShort: 'ROD',
          employmentType: 'Permanent',
          leaveType: 'Vacation Leave',
          inclusiveDates: 'Dec 21, 2026 – Dec 23, 2026',
          numberOfDays: 3,
          dateFiled: '2026-12-14',
          reason: 'Demonstration entry: Planned year-end family travel within Negros Island.',
          supportingDocument: 'Sample_Leave_Form_01.pdf (Demonstration Attachment Only)',
          status: 'Pending',
          approver: 'Pending Review',
          approvalDate: '--',
          remarks: 'Awaiting administrative evaluation.'
        },
        {
          requestId: 'LR-DEMO-002',
          employeeName: 'Sample Employee 02 (Navarro, D.)',
          employeeId: 'NIR-DEMO-202',
          division: 'Financial and Administrative Services Division (FASD)',
          divisionShort: 'FASD',
          employmentType: 'Permanent',
          leaveType: 'Sick Leave',
          inclusiveDates: 'Dec 15, 2026 – Dec 16, 2026',
          numberOfDays: 2,
          dateFiled: '2026-12-15',
          reason: 'Demonstration entry: Medical consultation and prescribed rest due to seasonal flu.',
          supportingDocument: 'Sample_Medical_Certificate_02.pdf (Demonstration Attachment Only)',
          status: 'Pending',
          approver: 'Pending Review',
          approvalDate: '--',
          remarks: 'Awaiting administrative evaluation.'
        },
        {
          requestId: 'LR-DEMO-003',
          employeeName: 'Sample Employee 03 (Castillo, P.)',
          employeeId: 'NIR-DEMO-203',
          division: 'Office of the Regional Director (ORD)',
          divisionShort: 'ORD',
          employmentType: 'Permanent',
          leaveType: 'Special Privilege Leave',
          inclusiveDates: 'Dec 18, 2026',
          numberOfDays: 1,
          dateFiled: '2026-12-11',
          reason: 'Demonstration entry: Attending a personal family milestone event.',
          supportingDocument: 'None attached (Demonstration Record)',
          status: 'Approved',
          approver: 'Sample Admin Reviewer (ORD)',
          approvalDate: '2026-12-12',
          remarks: 'Demonstration entry: Approved with skeletal workforce coverage confirmed.'
        },
        {
          requestId: 'LR-DEMO-004',
          employeeName: 'Sample Employee 04 (Aguilar, T.)',
          employeeId: 'NIR-DEMO-204',
          division: 'Regulatory and Operations Division (ROD)',
          divisionShort: 'ROD',
          employmentType: 'Permanent',
          leaveType: 'Vacation Leave',
          inclusiveDates: 'Dec 10, 2026 – Dec 11, 2026',
          numberOfDays: 2,
          dateFiled: '2026-12-04',
          reason: 'Demonstration entry: Personal errands and household matters.',
          supportingDocument: 'Sample_Leave_Form_04.pdf (Demonstration Attachment Only)',
          status: 'Rejected',
          approver: 'Sample Admin Reviewer (ROD)',
          approvalDate: '2026-12-06',
          remarks: 'Demonstration entry: Disapproved due to scheduled regional UTPRAS compliance audit on requested dates.'
        },
        {
          requestId: 'LR-DEMO-005',
          employeeName: 'Sample Employee 05 (Soriano, L.)',
          employeeId: 'NIR-DEMO-205',
          division: 'Financial and Administrative Services Division (FASD)',
          divisionShort: 'FASD',
          employmentType: 'Permanent',
          leaveType: 'Maternity Leave',
          inclusiveDates: 'Jan 04, 2027 – Apr 18, 2027',
          numberOfDays: 105,
          dateFiled: '2026-12-10',
          reason: 'Demonstration entry: Expanded maternity leave application prior to expected delivery date.',
          supportingDocument: 'Sample_OB_Clearance_05.pdf (Demonstration Attachment Only)',
          status: 'Pending',
          approver: 'Pending Review',
          approvalDate: '--',
          remarks: 'Awaiting administrative evaluation.'
        },
        {
          requestId: 'LR-DEMO-006',
          employeeName: 'Sample Employee 06 (Gomez, R.)',
          employeeId: 'NIR-DEMO-206',
          division: 'Regulatory and Operations Division (ROD)',
          divisionShort: 'ROD',
          employmentType: 'Permanent',
          leaveType: 'Paternity Leave',
          inclusiveDates: 'Dec 07, 2026 – Dec 15, 2026',
          numberOfDays: 7,
          dateFiled: '2026-12-07',
          reason: 'Demonstration entry: Paternity leave following birth of child.',
          supportingDocument: 'Sample_Birth_Notification_06.pdf (Demonstration Attachment Only)',
          status: 'Approved',
          approver: 'Sample Admin Reviewer (ROD)',
          approvalDate: '2026-12-07',
          remarks: 'Demonstration entry: Approved per civil service guidelines.'
        },
        {
          requestId: 'LR-DEMO-007',
          employeeName: 'Sample Employee 07 (Pascual, H.)',
          employeeId: 'NIR-DEMO-207',
          division: 'Office of the Regional Director (ORD)',
          divisionShort: 'ORD',
          employmentType: 'Casual',
          leaveType: 'Sick Leave',
          inclusiveDates: 'Dec 09, 2026',
          numberOfDays: 1,
          dateFiled: '2026-12-08',
          reason: 'Demonstration entry: Scheduled dental procedure.',
          supportingDocument: 'None attached (Demonstration Record)',
          status: 'Cancelled',
          approver: 'Withdrawn by Applicant',
          approvalDate: '2026-12-08',
          remarks: 'Demonstration entry: Cancelled by employee after dental appointment was rescheduled.'
        },
        {
          requestId: 'LR-DEMO-008',
          employeeName: 'Sample Employee 08 (Diaz, V.)',
          employeeId: 'NIR-DEMO-208',
          division: 'Financial and Administrative Services Division (FASD)',
          divisionShort: 'FASD',
          employmentType: 'Permanent',
          leaveType: 'Forced / Mandatory Leave',
          inclusiveDates: 'Dec 28, 2026 – Dec 29, 2026',
          numberOfDays: 2,
          dateFiled: '2026-12-13',
          reason: 'Demonstration entry: Mandatory annual leave scheduling.',
          supportingDocument: 'Sample_Mandatory_Leave_Form_08.pdf (Demonstration Attachment Only)',
          status: 'Pending',
          approver: 'Pending Review',
          approvalDate: '--',
          remarks: 'Awaiting administrative evaluation.'
        },
        {
          requestId: 'LR-DEMO-009',
          employeeName: 'Sample Employee 09 (Ocampo, N.)',
          employeeId: 'NIR-DEMO-209',
          division: 'Regulatory and Operations Division (ROD)',
          divisionShort: 'ROD',
          employmentType: 'Permanent',
          leaveType: 'Solo Parent Leave',
          inclusiveDates: 'Dec 03, 2026',
          numberOfDays: 1,
          dateFiled: '2026-11-28',
          reason: 'Demonstration entry: Attending child’s school parent-teacher conference.',
          supportingDocument: 'Sample_Solo_Parent_ID_09.pdf (Demonstration Attachment Only)',
          status: 'Approved',
          approver: 'Sample Admin Reviewer (ROD)',
          approvalDate: '2026-11-30',
          remarks: 'Demonstration entry: Approved.'
        }
      ];

      // =========================================================================
      // 2. FILTER, PAGINATION, AND MODAL STATE
      // =========================================================================
      const activeFilters = {
        search: '',
        leaveType: '',
        status: '',
        division: '',
        dateStart: '',
        dateEnd: ''
      };

      let currentPage = 1;
      let itemsPerPage = 6;
      let selectedActionRequestId = null;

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
        if (!isoDate || isoDate === '--') return '--';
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
          case 'Pending':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100/80 text-amber-800"><span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>Pending</span>';
          case 'Approved':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100/80 text-emerald-800"><span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>Approved</span>';
          case 'Rejected':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100/80 text-rose-800"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>Rejected</span>';
          case 'Cancelled':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200/80 text-slate-700"><span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>Cancelled</span>';
          default:
            return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">${escapeHtml(status)}</span>`;
        }
      }

      // =========================================================================
      // 4. UPDATE SUMMARY OVERVIEW COUNTS
      // =========================================================================
      function updateOverviewCards() {
        const total = demonstrationLeaveRequests.length;
        const pending = demonstrationLeaveRequests.filter((r) => r.status === 'Pending').length;
        const approved = demonstrationLeaveRequests.filter((r) => r.status === 'Approved').length;
        const rejected = demonstrationLeaveRequests.filter((r) => r.status === 'Rejected').length;

        document.getElementById('overviewTotalRequests').textContent = total;
        document.getElementById('overviewPendingRequests').textContent = pending;
        document.getElementById('overviewApprovedRequests').textContent = approved;
        document.getElementById('overviewRejectedRequests').textContent = rejected;
      }

      // =========================================================================
      // 5. FILTERING, TABLE RENDERING, AND PAGINATION
      // =========================================================================
      function getFilteredLeaveRequests() {
        const term = activeFilters.search.toLowerCase().trim();

        return demonstrationLeaveRequests
          .filter((rec) => {
            const matchSearch =
              !term ||
              rec.employeeName.toLowerCase().includes(term) ||
              rec.employeeId.toLowerCase().includes(term);

            const matchType = !activeFilters.leaveType || rec.leaveType === activeFilters.leaveType;
            const matchStatus = !activeFilters.status || rec.status === activeFilters.status;
            const matchDivision = !activeFilters.division || rec.division === activeFilters.division;
            const matchStart = !activeFilters.dateStart || rec.dateFiled >= activeFilters.dateStart;
            const matchEnd = !activeFilters.dateEnd || rec.dateFiled <= activeFilters.dateEnd;

            return matchSearch && matchType && matchStatus && matchDivision && matchStart && matchEnd;
          })
          .sort((a, b) => b.dateFiled.localeCompare(a.dateFiled));
      }

      function renderPaginationControls(totalItems, totalPages, startIndex, endIndex) {
        const summaryEl = document.getElementById('leavePaginationSummary');
        const controlsEl = document.getElementById('leavePaginationControls');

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

      function renderLeaveTable() {
        const tbody = document.getElementById('leaveTableBody');
        const countBadge = document.getElementById('leaveRecordCountBadge');
        const filtered = getFilteredLeaveRequests();

        const totalItems = filtered.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));

        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
        const pageSlice = filtered.slice(startIndex, endIndex);

        countBadge.textContent = `${totalItems} ${totalItems === 1 ? 'request' : 'requests'}`;

        if (totalItems === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="7" class="py-12 px-4 text-center">
                <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                  <i data-lucide="search-x" class="w-5 h-5"></i>
                </div>
                <p class="text-xs font-bold text-[#1E293B]">No Matching Leave Requests</p>
                <p class="text-[11px] text-[#64748B] mt-0.5">No demonstration leave applications match your current filter criteria. Click "Clear Filters" to reset.</p>
              </td>
            </tr>
          `;
          renderPaginationControls(0, 1, 0, 0);
          if (window.lucide) lucide.createIcons();
          return;
        }

        tbody.innerHTML = pageSlice
          .map((rec) => {
            const isPending = rec.status === 'Pending';

            const pendingActionsHtml = isPending
              ? `
                <button
                  type="button"
                  data-action="approve-leave"
                  data-request-id="${escapeHtml(rec.requestId)}"
                  class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="check" class="w-3 h-3"></i>
                  <span>Approve</span>
                </button>
                <button
                  type="button"
                  data-action="reject-leave"
                  data-request-id="${escapeHtml(rec.requestId)}"
                  class="px-2.5 py-1.5 bg-white border border-rose-300 hover:bg-rose-50 text-rose-700 text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="x" class="w-3 h-3"></i>
                  <span>Reject</span>
                </button>
              `
              : '';

            return `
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

                <!-- Leave Type -->
                <td class="py-3 px-4 font-medium text-[#1E293B] whitespace-nowrap">
                  ${escapeHtml(rec.leaveType)}
                </td>

                <!-- Inclusive Dates -->
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">
                  ${escapeHtml(rec.inclusiveDates)}
                </td>

                <!-- Number of Days -->
                <td class="py-3 px-4 font-semibold text-[#0B2A5B] whitespace-nowrap">
                  ${rec.numberOfDays} ${rec.numberOfDays === 1 ? 'day' : 'days'}
                </td>

                <!-- Date Filed -->
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">
                  ${escapeHtml(formatDisplayDate(rec.dateFiled))}
                </td>

                <!-- Status -->
                <td class="py-3 px-4 whitespace-nowrap">
                  ${getStatusBadgeHtml(rec.status)}
                </td>

                <!-- Actions -->
                <td class="py-3 px-4 text-right whitespace-nowrap">
                  <div class="inline-flex items-center justify-end gap-1.5">
                    <button
                      type="button"
                      data-action="view-leave"
                      data-request-id="${escapeHtml(rec.requestId)}"
                      class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#0B2A5B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                    >
                      <i data-lucide="eye" class="w-3 h-3 text-[#0041A5]"></i>
                      <span>View Details</span>
                    </button>
                    ${pendingActionsHtml}
                  </div>
                </td>
              </tr>
            `;
          })
          .join('');

        renderPaginationControls(totalItems, totalPages, startIndex, endIndex);
        if (window.lucide) lucide.createIcons();
      }

      // =========================================================================
      // 6. TOAST NOTIFICATIONS & CSV EXPORT
      // =========================================================================
      function showToast(message, isWarning = false) {
        const banner = document.getElementById('leaveToastBanner');
        const msgEl = document.getElementById('leaveToastMessage');
        const iconEl = document.getElementById('leaveToastIcon');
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

      function exportFilteredLeaveCsv() {
        const filtered = getFilteredLeaveRequests();

        if (filtered.length === 0) {
          showToast('No filtered leave request records available to export.', true);
          return;
        }

        const headers = [
          'Employee Name',
          'Employee ID',
          'Division',
          'Employment Type',
          'Leave Type',
          'Inclusive Dates',
          'Number of Days',
          'Date Filed',
          'Status',
          'Approver',
          'Remarks (Sample Data)'
        ];

        const csvLines = [
          '# TESDA NIR Leave Request Management Report - SAMPLE DEMONSTRATION DATA ONLY',
          headers.map(escapeCsvCell).join(',')
        ];

        filtered.forEach((rec) => {
          csvLines.push([
            rec.employeeName,
            rec.employeeId,
            rec.division,
            rec.employmentType,
            rec.leaveType,
            rec.inclusiveDates,
            rec.numberOfDays,
            rec.dateFiled,
            rec.status,
            rec.approver,
            rec.remarks
          ].map(escapeCsvCell).join(','));
        });

        const blob = new Blob([csvLines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', `tesda-nir-leave-requests-sample-${DEMO_CURRENT_DATE}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);

        showToast(`Exported ${filtered.length} sample leave request record(s) to CSV (labeled as sample demonstration data).`);
      }

      // =========================================================================
      // 7. MODALS: VIEW DETAILS, APPROVE CONFIRMATION, REJECT CONFIRMATION
      // =========================================================================
      function openLeaveDetailsModal(requestId) {
        const rec = demonstrationLeaveRequests.find((item) => item.requestId === requestId);
        if (!rec) return;

        document.getElementById('detailEmpName').textContent = rec.employeeName;
        document.getElementById('detailEmpId').textContent = rec.employeeId;
        document.getElementById('detailEmpDivision').textContent = rec.division;
        document.getElementById('detailEmpType').textContent = rec.employmentType;

        document.getElementById('detailLeaveType').textContent = rec.leaveType;
        document.getElementById('detailInclusiveDates').textContent = rec.inclusiveDates;
        document.getElementById('detailNumDays').textContent = `${rec.numberOfDays} ${rec.numberOfDays === 1 ? 'day' : 'days'}`;
        document.getElementById('detailDateFiled').textContent = formatDisplayDate(rec.dateFiled);
        document.getElementById('detailReason').textContent = rec.reason;

        document.getElementById('detailDocumentsContainer').innerHTML = `
          <div class="inline-flex items-center gap-2 px-2.5 py-1.5 rounded-md bg-slate-100 border border-slate-200 text-[#334155]">
            <i data-lucide="paperclip" class="w-3.5 h-3.5 text-[#0041A5] shrink-0"></i>
            <span class="font-medium">${escapeHtml(rec.supportingDocument)}</span>
          </div>
        `;

        document.getElementById('detailStatusBadge').innerHTML = getStatusBadgeHtml(rec.status);
        document.getElementById('detailApprover').textContent = rec.approver;
        document.getElementById('detailApprovalDate').textContent = formatDisplayDate(rec.approvalDate);
        document.getElementById('detailRemarks').textContent = rec.remarks;

        document.getElementById('leaveDetailsModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) lucide.createIcons();
      }

      function openApproveModal(requestId) {
        const rec = demonstrationLeaveRequests.find((item) => item.requestId === requestId);
        if (!rec || rec.status !== 'Pending') return;

        selectedActionRequestId = requestId;
        document.getElementById('approveModalEmpName').textContent = rec.employeeName;
        document.getElementById('approveModalLeaveType').textContent = rec.leaveType;
        document.getElementById('approveModalDates').textContent = rec.inclusiveDates;
        document.getElementById('approveModalDays').textContent = `${rec.numberOfDays} ${rec.numberOfDays === 1 ? 'day' : 'days'}`;
        document.getElementById('approveRemarksInput').value = '';

        document.getElementById('approveLeaveModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) lucide.createIcons();
      }

      function openRejectModal(requestId) {
        const rec = demonstrationLeaveRequests.find((item) => item.requestId === requestId);
        if (!rec || rec.status !== 'Pending') return;

        selectedActionRequestId = requestId;
        document.getElementById('rejectModalEmpName').textContent = rec.employeeName;
        document.getElementById('rejectModalLeaveType').textContent = rec.leaveType;
        document.getElementById('rejectModalDates').textContent = rec.inclusiveDates;
        document.getElementById('rejectReasonInput').value = '';
        document.getElementById('rejectReasonError').classList.add('hidden');
        document.getElementById('rejectReasonInput').classList.remove('border-rose-500', 'ring-2', 'ring-rose-500/20');

        document.getElementById('rejectLeaveModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) lucide.createIcons();
      }

      function closeAllModals() {
        document.getElementById('leaveDetailsModal')?.classList.add('hidden');
        document.getElementById('approveLeaveModal')?.classList.add('hidden');
        document.getElementById('rejectLeaveModal')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        selectedActionRequestId = null;
      }

      // =========================================================================
      // 8. FILTER ACTIONS AND EVENT LISTENERS
      // =========================================================================
      function applyFiltersFromInputs() {
        activeFilters.search = document.getElementById('filterLeaveSearch')?.value || '';
        activeFilters.leaveType = document.getElementById('filterLeaveType')?.value || '';
        activeFilters.status = document.getElementById('filterLeaveStatus')?.value || '';
        activeFilters.division = document.getElementById('filterLeaveDivision')?.value || '';
        activeFilters.dateStart = document.getElementById('filterDateFiledStart')?.value || '';
        activeFilters.dateEnd = document.getElementById('filterDateFiledEnd')?.value || '';

        currentPage = 1;
        renderLeaveTable();
      }

      function clearAllFilters() {
        document.getElementById('filterLeaveSearch').value = '';
        document.getElementById('filterLeaveType').value = '';
        document.getElementById('filterLeaveStatus').value = '';
        document.getElementById('filterLeaveDivision').value = '';
        document.getElementById('filterDateFiledStart').value = '';
        document.getElementById('filterDateFiledEnd').value = '';

        activeFilters.search = '';
        activeFilters.leaveType = '';
        activeFilters.status = '';
        activeFilters.division = '';
        activeFilters.dateStart = '';
        activeFilters.dateEnd = '';

        currentPage = 1;
        renderLeaveTable();
        showToast('Filters cleared. Displaying all demonstration leave requests.');
      }

      document.addEventListener('DOMContentLoaded', function () {
        updateOverviewCards();
        renderLeaveTable();
        if (window.lucide) lucide.createIcons();

        // Search & Filter buttons
        document.getElementById('filterLeaveSearch')?.addEventListener('input', applyFiltersFromInputs);
        document.getElementById('applyLeaveFiltersBtn')?.addEventListener('click', function () {
          applyFiltersFromInputs();
          showToast('Filters applied to demonstration leave records.');
        });
        document.getElementById('clearLeaveFiltersBtn')?.addEventListener('click', clearAllFilters);

        // Header buttons
        document.getElementById('exportLeaveCsvBtn')?.addEventListener('click', exportFilteredLeaveCsv);
        document.getElementById('refreshLeaveBtn')?.addEventListener('click', function () {
          const icon = document.getElementById('refreshLeaveIcon');
          if (icon) {
            icon.classList.add('animate-spin');
            setTimeout(() => icon.classList.remove('animate-spin'), 450);
          }
          updateOverviewCards();
          renderLeaveTable();
          showToast('Demonstration leave request records refreshed.');
        });

        // Pagination controls
        document.getElementById('leavePageSizeSelect')?.addEventListener('change', function (event) {
          itemsPerPage = Number(event.target.value) || 6;
          currentPage = 1;
          renderLeaveTable();
        });

        document.getElementById('leavePaginationControls')?.addEventListener('click', function (event) {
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
          renderLeaveTable();
        });

        // Table action buttons delegation
        document.getElementById('leaveTableBody')?.addEventListener('click', function (event) {
          const btn = event.target.closest('button[data-action]');
          if (!btn) return;

          const action = btn.getAttribute('data-action');
          const requestId = btn.getAttribute('data-request-id');
          if (!requestId) return;

          if (action === 'view-leave') {
            openLeaveDetailsModal(requestId);
          } else if (action === 'approve-leave') {
            openApproveModal(requestId);
          } else if (action === 'reject-leave') {
            openRejectModal(requestId);
          }
        });

        // Confirm Approve
        document.getElementById('confirmApproveLeaveBtn')?.addEventListener('click', function () {
          const rec = demonstrationLeaveRequests.find((item) => item.requestId === selectedActionRequestId);
          if (!rec || rec.status !== 'Pending') return;

          const customRemarks = document.getElementById('approveRemarksInput')?.value.trim() || '';
          rec.status = 'Approved';
          rec.approver = 'Administrator (Prototype Simulation)';
          rec.approvalDate = DEMO_CURRENT_DATE;
          rec.remarks = customRemarks || 'Approved via frontend prototype simulation.';

          closeAllModals();
          updateOverviewCards();
          renderLeaveTable();
          showToast(`Leave request for ${rec.employeeName} marked as Approved (simulated in frontend prototype only).`);
        });

        // Confirm Reject (Requires Reason)
        document.getElementById('confirmRejectLeaveBtn')?.addEventListener('click', function () {
          const rec = demonstrationLeaveRequests.find((item) => item.requestId === selectedActionRequestId);
          if (!rec || rec.status !== 'Pending') return;

          const reasonInput = document.getElementById('rejectReasonInput');
          const reasonError = document.getElementById('rejectReasonError');
          const reasonText = reasonInput?.value.trim() || '';

          if (!reasonText) {
            reasonError?.classList.remove('hidden');
            reasonInput?.classList.add('border-rose-500', 'ring-2', 'ring-rose-500/20');
            reasonInput?.focus();
            return;
          }

          rec.status = 'Rejected';
          rec.approver = 'Administrator (Prototype Simulation)';
          rec.approvalDate = DEMO_CURRENT_DATE;
          rec.remarks = `Rejected: ${reasonText}`;

          closeAllModals();
          updateOverviewCards();
          renderLeaveTable();
          showToast(`Leave request for ${rec.employeeName} marked as Rejected (simulated in frontend prototype only).`);
        });

        // Modal Close Handlers
        document.getElementById('closeLeaveDetailsTopBtn')?.addEventListener('click', closeAllModals);
        document.getElementById('closeLeaveDetailsFooterBtn')?.addEventListener('click', closeAllModals);
        document.getElementById('leaveDetailsBackdrop')?.addEventListener('click', closeAllModals);

        document.getElementById('closeApproveModalTopBtn')?.addEventListener('click', closeAllModals);
        document.getElementById('cancelApproveModalBtn')?.addEventListener('click', closeAllModals);
        document.getElementById('approveLeaveBackdrop')?.addEventListener('click', closeAllModals);

        document.getElementById('closeRejectModalTopBtn')?.addEventListener('click', closeAllModals);
        document.getElementById('cancelRejectModalBtn')?.addEventListener('click', closeAllModals);
        document.getElementById('rejectLeaveBackdrop')?.addEventListener('click', closeAllModals);

        document.addEventListener('keydown', function (event) {
          if (event.key === 'Escape') {
            closeAllModals();
          }
        });

        // Toast Dismiss
        document.getElementById('closeLeaveToastBtn')?.addEventListener('click', function () {
          document.getElementById('leaveToastBanner')?.classList.add('hidden');
        });
      });
    })();
  </script>
@endpush