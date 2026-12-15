@extends('layouts.main')

@section('title', 'Activity Logs')
@section('breadcrumb', 'Dashboard / Activity Logs')
@section('page_title', 'Activity Logs')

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

    @media print {
      @page {
        size: landscape;
        margin: 12mm;
      }

      body {
        background: #FFFFFF !important;
        color: #000000 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }

      /* Hide layout navigation, toolbars, buttons, modals, pagination, and action column */
      aside,
      nav,
      header,
      [data-sidebar],
      [data-topbar],
      .no-print,
      .print-hide-col {
        display: none !important;
      }

      /* Reset layout wrapper spacing/margins so printed content fills page cleanly */
      main,
      #main-content,
      .main-content,
      .content-wrapper {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
      }

      .print-only-header {
        display: block !important;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 2px solid #000000;
      }

      .print-clean-card {
        background: #FFFFFF !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
      }

      .print-clean-card * {
        color: #000000 !important;
        background: transparent !important;
        border-color: #000000 !important;
      }

      .table-scroll {
        overflow: visible !important;
      }

      table {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 10pt !important;
      }

      th,
      td {
        border: 1px solid #000000 !important;
        padding: 6px 8px !important;
        color: #000000 !important;
        background: #FFFFFF !important;
        white-space: normal !important;
      }

      th {
        font-weight: 700 !important;
        background: #F1F5F9 !important;
      }
    }
  </style>
@endpush

@section('content')
  <!-- Print-Only Official Header -->
  <div class="hidden print-only-header">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-[10px] font-bold uppercase tracking-wider">Republic of the Philippines • Technical Education and Skills Development Authority</p>
        <h1 class="text-lg font-bold">TESDA NIR — System Activity Logs Report</h1>
      </div>
      <div class="text-right text-[10px]">
        <p id="printGeneratedTimestamp">Printed: Dec 15, 2026</p>
        <p>Read-Only Audit Trail Record</p>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 1. PAGE HEADER ACTION ROW                                             -->
  <!-- ===================================================================== -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-slate-200 -mt-2 no-print">
    <div>
      <p class="text-xs text-[#64748B]">
        Monitor and review administrative and personnel activities across <span class="font-semibold text-[#1E293B]">TESDA NIR</span>.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      <button
        type="button"
        id="refreshActivityLogsBtn"
        class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
      >
        <i data-lucide="refresh-cw" id="refreshActivityIcon" class="w-3.5 h-3.5 text-[#0041A5]"></i>
        <span>Refresh</span>
      </button>

      <button
        type="button"
        id="printActivityLogsBtn"
        class="px-3 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
      >
        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
        <span>Print Logs</span>
      </button>
    </div>
  </div>

  <!-- Transient Refresh Notification Banner -->
  <div id="activityToastBanner" class="hidden mt-2.5 px-4 py-2 rounded-lg bg-blue-50 border border-blue-200 text-[#0B2A5B] text-xs flex items-center justify-between shadow-2xs no-print" role="status">
    <div class="flex items-center gap-2.5">
      <i data-lucide="check-circle-2" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
      <span id="activityToastMessage" class="font-medium">Activity log feed refreshed.</span>
    </div>
    <button type="button" id="closeActivityToastBtn" class="text-[#0041A5] hover:text-[#0B2A5B] cursor-pointer" aria-label="Dismiss notification">
      <i data-lucide="x" class="w-3.5 h-3.5"></i>
    </button>
  </div>

  <!-- ===================================================================== -->
  <!-- 2. CATEGORY TABS & ACTIVITY LOG FILTERS TOOLBAR                       -->
  <!-- ===================================================================== -->
  <div class="bg-white rounded-lg border border-slate-200 mt-2.5 shadow-2xs overflow-hidden no-print">
    <!-- Category Tabs Row -->
    <div class="px-4 py-2 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
      <div id="activityCategoryTabs" class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Activity log categories">
        <button
          type="button"
          data-tab="All"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-[#0041A5] text-white shadow-2xs"
        >
          <span>All</span>
          <span id="tabCountAll" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-white/20 text-white">0</span>
        </button>

        <button
          type="button"
          data-tab="Today"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100"
        >
          <span>Today</span>
          <span id="tabCountToday" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-blue-50 text-[#0041A5]">0</span>
        </button>

        <button
          type="button"
          data-tab="UserActions"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100"
        >
          <i data-lucide="activity" class="w-3.5 h-3.5 text-emerald-700"></i>
          <span>User Actions</span>
          <span id="tabCountUserActions" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">0</span>
        </button>

        <button
          type="button"
          data-tab="Security"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100"
        >
          <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-amber-600"></i>
          <span>Security &amp; Auth</span>
          <span id="tabCountSecurity" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">0</span>
        </button>
      </div>
    </div>

    <!-- Search and Filter Controls -->
    <div class="p-3">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search by Employee Name, Action, or Description -->
        <div class="sm:col-span-2 lg:col-span-3">
          <label for="activitySearchInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search Logs
          </label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </div>
            <input
              type="text"
              id="activitySearchInput"
              placeholder="Employee, action, or description..."
              class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Module Filter -->
        <div class="lg:col-span-2">
          <label for="filterActivityModule" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Module
          </label>
          <select
            id="filterActivityModule"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Modules</option>
            <option value="Dashboard">Dashboard</option>
            <option value="Personnel Management">Personnel Management</option>
            <option value="Task Management">Task Management</option>
            <option value="Calendar Management">Calendar Management</option>
            <option value="Calendar Approvals">Calendar Approvals</option>
            <option value="Account Management">Account Management</option>
            <option value="System Settings">System Settings</option>
          </select>
        </div>

        <!-- Activity Type Filter -->
        <div class="lg:col-span-2">
          <label for="filterActivityType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Activity Type
          </label>
          <select
            id="filterActivityType"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Activities</option>
            <option value="Create">Create</option>
            <option value="Update">Update</option>
            <option value="Delete">Delete</option>
            <option value="Approve">Approve</option>
            <option value="Reject">Reject</option>
            <option value="Login">Login</option>
            <option value="Logout">Logout</option>
            <option value="Security">Security</option>
          </select>
        </div>

        <!-- User Filter -->
        <div class="lg:col-span-2">
          <label for="filterActivityUser" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            User
          </label>
          <select
            id="filterActivityUser"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Users</option>
            <!-- Populated dynamically from sample data -->
          </select>
        </div>

        <!-- Date From -->
        <div class="lg:col-span-1">
          <label for="filterDateFrom" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Date From
          </label>
          <input
            type="date"
            id="filterDateFrom"
            class="w-full px-2 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
        </div>

        <!-- Date To -->
        <div class="lg:col-span-1">
          <label for="filterDateTo" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Date To
          </label>
          <input
            type="date"
            id="filterDateTo"
            class="w-full px-2 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
        </div>

        <!-- Reset Filters Button -->
        <div class="lg:col-span-1">
          <button
            type="button"
            id="resetActivityFiltersBtn"
            title="Reset Filters"
            class="w-full px-3 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center justify-center space-x-1 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 shrink-0"></i>
            <span class="lg:hidden xl:inline">Reset</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 3. ACTIVITY LOGS TABLE                                                -->
  <!-- ===================================================================== -->
  <div class="bg-white rounded-lg border border-slate-200 overflow-hidden mt-3 shadow-2xs print-clean-card">
    <!-- Table Top Bar -->
    <div class="px-5 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <i data-lucide="history" class="w-4 h-4 text-[#0041A5] no-print"></i>
        <h3 class="text-sm font-bold text-[#0B2A5B]">System Audit & Activity Trail</h3>
        <span id="activityLogCountBadge" class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-blue-50 text-[#0041A5] border border-blue-100">
          0 entries
        </span>
      </div>

      <!-- Audit Integrity Read-Only Governance Note -->
      <div class="flex items-center gap-1.5 text-[11px] text-[#64748B]">
        <i data-lucide="lock" class="w-3.5 h-3.5 text-[#0041A5] shrink-0 no-print"></i>
        <span>Read-Only Audit Trail: Activity records are immutable and maintained for institutional accountability and security.</span>
      </div>
    </div>

    <!-- Responsive Table Wrapper -->
    <div class="overflow-x-auto table-scroll">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50/80 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
            <th class="py-3 px-4">Date &amp; Time</th>
            <th class="py-3 px-4">User</th>
            <th class="py-3 px-4">Activity</th>
            <th class="py-3 px-4">Module</th>
            <th class="py-3 px-4">Description</th>
            <th class="py-3 px-4">IP Address</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right print-hide-col">Action</th>
          </tr>
        </thead>
        <tbody id="activityLogsTableBody" class="divide-y divide-slate-100">
          <!-- Populated dynamically via JavaScript -->
        </tbody>
      </table>
    </div>

    <!-- Table Pagination Footer -->
    <div class="px-5 py-3 border-t border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs no-print">
      <!-- Left: Showing X to Y of Z & Rows Per Page -->
      <div class="flex flex-wrap items-center gap-3 text-[#64748B]">
        <span id="activityPaginationSummary">Showing <strong class="text-[#1E293B]">0</strong> to <strong class="text-[#1E293B]">0</strong> of <strong class="text-[#1E293B]">0</strong> entries</span>
        <span class="hidden sm:inline text-slate-300">|</span>
        <div class="inline-flex items-center gap-1.5">
          <label for="activityPageSizeSelect" class="text-[11px] font-medium text-[#64748B]">Rows:</label>
          <select
            id="activityPageSizeSelect"
            class="px-2 py-1 text-xs font-semibold text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] transition cursor-pointer"
          >
            <option value="8" selected>8</option>
            <option value="12">12</option>
            <option value="20">20</option>
          </select>
        </div>
      </div>

      <!-- Right: Page Buttons -->
      <div id="activityPaginationControls" class="inline-flex items-center gap-1 self-start sm:self-auto" aria-label="Activity logs pagination">
        <!-- Rendered dynamically via JavaScript -->
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 4. ACTIVITY DETAILS MODAL (READ-ONLY)                                 -->
  <!-- ===================================================================== -->
  <div id="activityDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto no-print" aria-labelledby="activity-details-modal-title" role="dialog" aria-modal="true">
    <div id="activityDetailsBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-2xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0B2A5B] transition-all">
        
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/80">
          <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-lg bg-blue-50 border border-blue-100 text-[#0041A5]">
              <i data-lucide="file-search" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <h3 id="activity-details-modal-title" class="text-base font-bold text-[#0B2A5B]">Activity Log Details</h3>
                <span id="modalActivityIdBadge" class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded bg-[#0B2A5B] text-white">
                  LOG-0000
                </span>
              </div>
              <p class="text-xs text-[#64748B] mt-0.5">Immutable system audit entry recorded by TESDA NIR Activity Monitor.</p>
            </div>
          </div>

          <button type="button" id="closeActivityDetailsTopBtn" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="px-6 py-5 space-y-4 max-h-[75vh] overflow-y-auto table-scroll text-xs">
          <!-- Primary Metadata Grid -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Activity ID</p>
              <p id="modalActivityIdText" class="font-mono font-bold text-[#0B2A5B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Date &amp; Time</p>
              <p id="modalDateTimeText" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">User Name &amp; Role</p>
              <p id="modalUserNameText" class="font-semibold text-[#1E293B]"></p>
              <p id="modalUserRoleText" class="text-[11px] text-[#64748B] mt-0.5"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">User Email</p>
              <p id="modalUserEmailText" class="font-semibold text-[#1E293B] break-all"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Activity Type</p>
              <div id="modalActivityTypeBadge"></div>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Module</p>
              <p id="modalModuleText" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">IP Address</p>
              <p id="modalIpAddressText" class="font-mono font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Activity Status</p>
              <div id="modalStatusBadge"></div>
            </div>
          </div>

          <!-- Action Description -->
          <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Action Description</p>
            <p id="modalDescriptionText" class="font-medium text-[#1E293B] leading-relaxed"></p>
          </div>

          <!-- Browser / Device & Technical Context -->
          <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 space-y-2.5">
            <div class="flex items-center gap-1.5 text-[#0B2A5B] font-bold text-[11px] uppercase tracking-wider">
              <i data-lucide="monitor-smartphone" class="w-3.5 h-3.5 text-[#0041A5]"></i>
              <span>Session Environment &amp; Additional Details</span>
            </div>
            <div class="space-y-2 text-xs">
              <div>
                <span class="text-[#64748B] font-semibold">Browser / Device:</span>
                <span id="modalBrowserDeviceText" class="text-[#1E293B] ml-1"></span>
              </div>
              <div>
                <span class="text-[#64748B] font-semibold block mb-1">Additional Details:</span>
                <p id="modalAdditionalDetailsText" class="p-2.5 rounded-md bg-white border border-slate-200 text-[#334155] leading-relaxed"></p>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-2">
          <span class="text-[11px] text-[#64748B] inline-flex items-center gap-1">
            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Read-only audit record</span>
          </span>
          <button
            type="button"
            id="closeActivityDetailsFooterBtn"
            class="px-4 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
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
      // 1. SAMPLE TESDA NIR AUDIT & ACTIVITY LOGS DATA (READ-ONLY PROTOTYPE)
      // =========================================================================
      const TODAY_ISO = '2026-12-15';

      const activityLogs = [
        {
          id: 'ACT-2026-1042',
          date: '2026-12-15',
          time: '16:42:18',
          userName: 'Roberto G. Villanueva',
          userRole: 'Administrator',
          userEmail: 'admin.nir@tesda.gov.ph',
          activityType: 'Create',
          module: 'Personnel Management',
          description: 'Provisioned new personnel account for Maria Elena S. Bautista (Job Order).',
          ipAddress: '192.168.10.14',
          browserDevice: 'Google Chrome 131.0 • Windows 11 Pro (Desktop)',
          status: 'Successful',
          additionalDetails: 'Assigned role: JO / Non-Regular Staff. Verification email dispatched to me.bautista@tesda.gov.ph; initial account status set to Pending Verification.'
        },
        {
          id: 'ACT-2026-1041',
          date: '2026-12-15',
          time: '15:18:05',
          userName: 'Felicidad M. Zurbano',
          userRole: 'Regional Director',
          userEmail: 'fm.zurbano@tesda.gov.ph',
          activityType: 'Approve',
          module: 'Calendar Approvals',
          description: 'Approved regional calendar event: "Q4 TVET Competency Assessment Harmonization".',
          ipAddress: '192.168.10.22',
          browserDevice: 'Microsoft Edge 131.0 • Windows 11 Pro (Laptop)',
          status: 'Successful',
          additionalDetails: 'Event ID #CAL-2026-089 scheduled for Dec 18, 2026 (09:00 AM – 04:00 PM) at TESDA NIR Regional Conference Room. Published to Regional Office Master Calendar.'
        },
        {
          id: 'ACT-2026-1040',
          date: '2026-12-15',
          time: '14:09:51',
          userName: 'Juan Miguel R. Dela Cruz',
          userRole: 'Regular Staff',
          userEmail: 'jm.delacruz@tesda.gov.ph',
          activityType: 'Update',
          module: 'Task Management',
          description: 'Updated task progress to 85% for "Negros Oriental UTPRAS Compliance Audit Consolidation".',
          ipAddress: '192.168.10.47',
          browserDevice: 'Google Chrome 131.0 • Windows 10 Enterprise (Desktop)',
          status: 'Successful',
          additionalDetails: 'Task ID #TSK-2026-312 status transitioned from In Progress (60%) to In Progress (85%). Uploaded 4 validated Provincial Office annexes.'
        },
        {
          id: 'ACT-2026-1039',
          date: '2026-12-15',
          time: '11:54:33',
          userName: 'Unknown / Unauthenticated',
          userRole: 'External / Unverified',
          userEmail: 'admin.nir@tesda.gov.ph',
          activityType: 'Security',
          module: 'Account Management',
          description: 'Blocked 3 consecutive failed login attempts targeting protected Administrator account.',
          ipAddress: '203.177.84.119',
          browserDevice: 'Mozilla Firefox 133.0 • Linux x86_64',
          status: 'Failed',
          additionalDetails: 'Rate-limiting throttle triggered for 15 minutes on IP 203.177.84.119. Protected root Administrator account remained locked and secure.'
        },
        {
          id: 'ACT-2026-1038',
          date: '2026-12-15',
          time: '10:30:12',
          userName: 'Roberto G. Villanueva',
          userRole: 'Administrator',
          userEmail: 'admin.nir@tesda.gov.ph',
          activityType: 'Create',
          module: 'Task Management',
          description: 'Created high-priority task "Year-End Regional Training Accomplishment Report Submission".',
          ipAddress: '192.168.10.14',
          browserDevice: 'Google Chrome 131.0 • Windows 11 Pro (Desktop)',
          status: 'Successful',
          additionalDetails: 'Task ID #TSK-2026-319 assigned to Regional Operations Division with deadline Dec 22, 2026 at 05:00 PM.'
        },
        {
          id: 'ACT-2026-1037',
          date: '2026-12-15',
          time: '09:15:44',
          userName: 'Clarissa M. Mendoza',
          userRole: 'HR',
          userEmail: 'cm.mendoza@tesda.gov.ph',
          activityType: 'Update',
          module: 'Personnel Management',
          description: 'Updated employment classification for Ana Patricia C. Reyes from Job Order to Casual.',
          ipAddress: '192.168.10.31',
          browserDevice: 'Google Chrome 131.0 • Windows 11 Pro (Desktop)',
          status: 'Successful',
          additionalDetails: 'Personnel Record #PER-006 updated per Civil Service appointment attestation effective December 2026.'
        },
        {
          id: 'ACT-2026-1036',
          date: '2026-12-15',
          time: '08:02:09',
          userName: 'Maria Lourdes V. Santos',
          userRole: 'Regular Staff',
          userEmail: 'ml.santos@tesda.gov.ph',
          activityType: 'Login',
          module: 'Dashboard',
          description: 'User signed in to TESDA NIR Task, Calendar, and Attendance Management System.',
          ipAddress: '192.168.10.52',
          browserDevice: 'Google Chrome 131.0 • Windows 11 Home (Laptop)',
          status: 'Successful',
          additionalDetails: 'Session authenticated via verified institutional credentials. Redirected to Personnel Workspace Dashboard.'
        },
        {
          id: 'ACT-2026-1035',
          date: '2026-12-14',
          time: '17:12:40',
          userName: 'Felicidad M. Zurbano',
          userRole: 'Regional Director',
          userEmail: 'fm.zurbano@tesda.gov.ph',
          activityType: 'Reject',
          module: 'Calendar Approvals',
          description: 'Rejected calendar event proposal: "External Venue Team Building & Planning Workshop".',
          ipAddress: '192.168.10.22',
          browserDevice: 'Microsoft Edge 131.0 • Windows 11 Pro (Laptop)',
          status: 'Successful',
          additionalDetails: 'Event ID #CAL-2026-086 declined with remarks: "Reschedule to January 2027 due to year-end regional financial closing activities."'
        },
        {
          id: 'ACT-2026-1034',
          date: '2026-12-14',
          time: '17:05:19',
          userName: 'Carlos Eduardo T. Lim',
          userRole: 'JO / Non-Regular Staff',
          userEmail: 'ce.lim@tesda.gov.ph',
          activityType: 'Logout',
          module: 'Account Management',
          description: 'User logged out and terminated active workspace session.',
          ipAddress: '192.168.10.63',
          browserDevice: 'Safari 18.1 • macOS Sequoia (MacBook Air)',
          status: 'Successful',
          additionalDetails: 'Clean session termination executed by user; session token invalidated.'
        },
        {
          id: 'ACT-2026-1033',
          date: '2026-12-14',
          time: '14:48:27',
          userName: 'Roberto G. Villanueva',
          userRole: 'Administrator',
          userEmail: 'admin.nir@tesda.gov.ph',
          activityType: 'Security',
          module: 'System Settings',
          description: 'Updated session idle timeout policy to 30 minutes and enforced HTTPS HSTS headers.',
          ipAddress: '192.168.10.14',
          browserDevice: 'Google Chrome 131.0 • Windows 11 Pro (Desktop)',
          status: 'Successful',
          additionalDetails: 'Security configuration revision #SEC-19 applied across all TESDA NIR administrative and staff portals.'
        },
        {
          id: 'ACT-2026-1032',
          date: '2026-12-13',
          time: '16:20:03',
          userName: 'Clarissa M. Mendoza',
          userRole: 'HR',
          userEmail: 'cm.mendoza@tesda.gov.ph',
          activityType: 'Update',
          module: 'Account Management',
          description: 'Deactivated system access for retired personnel record Josefa D. Alcantara.',
          ipAddress: '192.168.10.31',
          browserDevice: 'Google Chrome 131.0 • Windows 11 Pro (Desktop)',
          status: 'Successful',
          additionalDetails: 'Account #PER-009 status changed from Verified to Deactivated following mandatory retirement clearance.'
        },
        {
          id: 'ACT-2026-1031',
          date: '2026-12-12',
          time: '11:10:55',
          userName: 'Maria Lourdes V. Santos',
          userRole: 'Regular Staff',
          userEmail: 'ml.santos@tesda.gov.ph',
          activityType: 'Create',
          module: 'Calendar Management',
          description: 'Submitted new calendar event request: "Regional Scholarship Orientation Briefing".',
          ipAddress: '192.168.10.52',
          browserDevice: 'Google Chrome 131.0 • Windows 11 Home (Laptop)',
          status: 'Pending',
          additionalDetails: 'Event ID #CAL-2026-091 queued for Regional Director approval. Target date: Dec 21, 2026.'
        },
        {
          id: 'ACT-2026-1030',
          date: '2026-12-11',
          time: '09:44:16',
          userName: 'Roberto G. Villanueva',
          userRole: 'Administrator',
          userEmail: 'admin.nir@tesda.gov.ph',
          activityType: 'Delete',
          module: 'Calendar Management',
          description: 'Removed duplicate draft schedule entry "Test Training Coordination Dry Run".',
          ipAddress: '192.168.10.14',
          browserDevice: 'Google Chrome 131.0 • Windows 11 Pro (Desktop)',
          status: 'Successful',
          additionalDetails: 'Draft schedule #CAL-DRAFT-014 purged prior to publication; no personnel notifications were affected.'
        }
      ];

      // State
      let activeCategoryTab = 'All';
      let currentPage = 1;
      let itemsPerPage = 8;

      const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
      const MONTH_FULL = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

      // =========================================================================
      // 2. HTML ESCAPING & FORMATTING HELPERS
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

      function getInitials(name) {
        if (!name || name.startsWith('Unknown')) return '??';
        const parts = name.trim().split(/\s+/);
        const first = parts[0]?.charAt(0) || '';
        const last = parts.length > 1 ? parts[parts.length - 1].charAt(0) : '';
        return (first + last).toUpperCase() || 'TN';
      }

      function formatDisplayDate(isoDate) {
        if (!isoDate) return '';
        const [y, m, d] = isoDate.split('-').map(Number);
        return `${MONTH_SHORT[m - 1]} ${String(d).padStart(2, '0')}, ${y}`;
      }

      function formatFullDateTime(isoDate, timeStr) {
        if (!isoDate) return '';
        const [y, m, d] = isoDate.split('-').map(Number);
        return `${MONTH_FULL[m - 1]} ${d}, ${y} at ${formatTime12Hour(timeStr)}`;
      }

      function formatTime12Hour(time24) {
        if (!time24) return '';
        const [hStr, mStr, sStr] = time24.split(':');
        let h = Number(hStr);
        const ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        return `${String(h).padStart(2, '0')}:${mStr}:${sStr || '00'} ${ampm}`;
      }

      function getActivityTypeBadge(type) {
        const config = {
          Create: {
            icon: 'plus-circle',
            classes: 'bg-blue-50 text-[#0041A5] border-blue-200'
          },
          Update: {
            icon: 'pencil',
            classes: 'bg-indigo-50 text-indigo-800 border-indigo-200'
          },
          Delete: {
            icon: 'trash-2',
            classes: 'bg-rose-50 text-rose-800 border-rose-200'
          },
          Approve: {
            icon: 'check-circle-2',
            classes: 'bg-emerald-50 text-emerald-800 border-emerald-200'
          },
          Reject: {
            icon: 'x-circle',
            classes: 'bg-orange-50 text-orange-800 border-orange-200'
          },
          Login: {
            icon: 'log-in',
            classes: 'bg-cyan-50 text-cyan-800 border-cyan-200'
          },
          Logout: {
            icon: 'log-out',
            classes: 'bg-slate-100 text-slate-700 border-slate-200'
          },
          Security: {
            icon: 'shield-alert',
            classes: 'bg-amber-50 text-amber-900 border-amber-200'
          }
        };

        const item = config[type] || {
          icon: 'activity',
          classes: 'bg-slate-100 text-slate-700 border-slate-200'
        };

        return `
          <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold border ${item.classes}">
            <i data-lucide="${item.icon}" class="w-3 h-3 shrink-0 no-print"></i>
            <span>${escapeHtml(type)}</span>
          </span>
        `;
      }

      function getModuleBadge(moduleName) {
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-[#1E293B] border border-slate-200">${escapeHtml(moduleName)}</span>`;
      }

      function getStatusBadge(status) {
        switch (status) {
          case 'Successful':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100/80 text-emerald-800"><span class="w-1.5 h-1.5 rounded-full bg-emerald-600 no-print"></span>Successful</span>';
          case 'Failed':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100/80 text-rose-800"><span class="w-1.5 h-1.5 rounded-full bg-rose-600 no-print"></span>Failed</span>';
          case 'Pending':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100/80 text-amber-800"><span class="w-1.5 h-1.5 rounded-full bg-amber-600 no-print"></span>Pending</span>';
          default:
            return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">${escapeHtml(status)}</span>`;
        }
      }

      // =========================================================================
      // 3. CATEGORY TAB COUNTS & FILTER DROPDOWN POPULATION
      // =========================================================================
      function updateTabCounts() {
        const total = activityLogs.length;
        const todayCount = activityLogs.filter((log) => log.date === TODAY_ISO).length;
        const userActions = activityLogs.filter((log) =>
          ['Create', 'Update', 'Delete', 'Approve', 'Reject'].includes(log.activityType)
        ).length;
        const securityEvents = activityLogs.filter((log) =>
          ['Security', 'Login', 'Logout'].includes(log.activityType) || log.status === 'Failed'
        ).length;

        document.getElementById('tabCountAll').textContent = total;
        document.getElementById('tabCountToday').textContent = todayCount;
        document.getElementById('tabCountUserActions').textContent = userActions;
        document.getElementById('tabCountSecurity').textContent = securityEvents;

        const tabButtons = document.querySelectorAll('#activityCategoryTabs button[data-tab]');
        tabButtons.forEach((btn) => {
          const tabName = btn.getAttribute('data-tab');
          const countPill = btn.querySelector('span:last-child');
          const isActive = tabName === activeCategoryTab;

          if (isActive) {
            btn.className = 'px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-[#0041A5] text-white shadow-2xs';
            if (countPill) {
              countPill.className = 'px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-white/20 text-white';
            }
          } else {
            btn.className = 'px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100';
            if (countPill) {
              countPill.className = tabName === 'Today'
                ? 'px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-blue-50 text-[#0041A5]'
                : 'px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600';
            }
          }
        });
      }

      function populateUserFilterDropdown() {
        const selectEl = document.getElementById('filterActivityUser');
        if (!selectEl) return;

        const uniqueUsers = Array.from(new Set(activityLogs.map((log) => log.userName))).sort();
        const optionsHtml = uniqueUsers
          .map((name) => `<option value="${escapeHtml(name)}">${escapeHtml(name)}</option>`)
          .join('');

        selectEl.innerHTML = `<option value="">All Users</option>${optionsHtml}`;
      }

      // =========================================================================
      // 4. FILTERING & RESET
      // =========================================================================
      function getFilteredLogs() {
        const searchTerm = (document.getElementById('activitySearchInput')?.value || '').toLowerCase().trim();
        const moduleFilter = document.getElementById('filterActivityModule')?.value || '';
        const typeFilter = document.getElementById('filterActivityType')?.value || '';
        const userFilter = document.getElementById('filterActivityUser')?.value || '';
        const dateFrom = document.getElementById('filterDateFrom')?.value || '';
        const dateTo = document.getElementById('filterDateTo')?.value || '';

        return activityLogs.filter((log) => {
          if (activeCategoryTab === 'Today' && log.date !== TODAY_ISO) return false;
          if (
            activeCategoryTab === 'UserActions' &&
            !['Create', 'Update', 'Delete', 'Approve', 'Reject'].includes(log.activityType)
          ) {
            return false;
          }
          if (
            activeCategoryTab === 'Security' &&
            !(['Security', 'Login', 'Logout'].includes(log.activityType) || log.status === 'Failed')
          ) {
            return false;
          }

          const matchSearch =
            !searchTerm ||
            log.userName.toLowerCase().includes(searchTerm) ||
            log.activityType.toLowerCase().includes(searchTerm) ||
            log.description.toLowerCase().includes(searchTerm) ||
            log.id.toLowerCase().includes(searchTerm);

          const matchModule = !moduleFilter || log.module === moduleFilter;
          const matchType = !typeFilter || log.activityType === typeFilter;
          const matchUser = !userFilter || log.userName === userFilter;
          const matchFrom = !dateFrom || log.date >= dateFrom;
          const matchTo = !dateTo || log.date <= dateTo;

          return matchSearch && matchModule && matchType && matchUser && matchFrom && matchTo;
        });
      }

      function resetAllFilters() {
        activeCategoryTab = 'All';
        document.getElementById('activitySearchInput').value = '';
        document.getElementById('filterActivityModule').value = '';
        document.getElementById('filterActivityType').value = '';
        document.getElementById('filterActivityUser').value = '';
        document.getElementById('filterDateFrom').value = '';
        document.getElementById('filterDateTo').value = '';
        currentPage = 1;
        updateTabCounts();
        renderActivityLogsTable();
      }

      // =========================================================================
      // 5. PAGINATION & TABLE RENDERER
      // =========================================================================
      function renderPaginationControls(totalItems, totalPages, startIndex, endIndex) {
        const summaryEl = document.getElementById('activityPaginationSummary');
        const controlsEl = document.getElementById('activityPaginationControls');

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
            title="Previous Page"
          >
            <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
            <span>Previous</span>
          </button>
        `;

        const pages = [];
        if (totalPages <= 7) {
          for (let i = 1; i <= totalPages; i++) pages.push(i);
        } else {
          pages.push(1);
          if (currentPage > 3) pages.push('...');
          const start = Math.max(2, currentPage - 1);
          const end = Math.min(totalPages - 1, currentPage + 1);
          for (let i = start; i <= end; i++) pages.push(i);
          if (currentPage < totalPages - 2) pages.push('...');
          pages.push(totalPages);
        }

        pages.forEach((p) => {
          if (p === '...') {
            html += `<span class="px-2 py-1 text-slate-400 select-none">…</span>`;
          } else {
            const active = p === currentPage;
            html += `
              <button
                type="button"
                data-page="${p}"
                class="min-w-[30px] px-2.5 py-1.5 rounded-md border text-[11px] font-semibold transition cursor-pointer ${
                  active
                    ? 'bg-[#0041A5] border-[#0041A5] text-white shadow-2xs'
                    : 'bg-white border-slate-300 text-[#1E293B] hover:bg-slate-100 hover:border-slate-400'
                }"
              >
                ${p}
              </button>
            `;
          }
        });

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
            title="Next Page"
          >
            <span>Next</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
          </button>
        `;

        controlsEl.innerHTML = html;
      }

      function renderActivityLogsTable() {
        const tbody = document.getElementById('activityLogsTableBody');
        const badgeEl = document.getElementById('activityLogCountBadge');

        const filtered = getFilteredLogs();
        const totalItems = filtered.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));

        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
        const pageSlice = filtered.slice(startIndex, endIndex);

        badgeEl.textContent = `${totalItems} ${totalItems === 1 ? 'entry' : 'entries'}`;

        if (totalItems === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="8" class="py-12 px-4 text-center">
                <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                  <i data-lucide="search-x" class="w-5 h-5"></i>
                </div>
                <p class="text-xs font-bold text-[#1E293B]">No Matching Activity Records Found</p>
                <p class="text-[11px] text-[#64748B] mt-0.5">No audit logs match your current search query or filter criteria. Try resetting the filters.</p>
              </td>
            </tr>
          `;
          renderPaginationControls(0, 1, 0, 0);
          if (window.lucide) lucide.createIcons();
          return;
        }

        tbody.innerHTML = pageSlice
          .map((log) => {
            const isUnknown = log.userName.startsWith('Unknown');
            const avatarClasses = isUnknown
              ? 'bg-amber-50 border-amber-200 text-amber-800'
              : 'bg-blue-50 border-blue-200 text-[#0041A5]';

            return `
              <tr class="hover:bg-slate-50/70 transition align-middle">
                <!-- Date & Time -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <p class="font-semibold text-[#1E293B]">${escapeHtml(formatDisplayDate(log.date))}</p>
                  <p class="text-[11px] text-[#64748B]">${escapeHtml(formatTime12Hour(log.time))}</p>
                </td>

                <!-- User -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg border font-bold text-[11px] flex items-center justify-center shrink-0 no-print ${avatarClasses}">
                      ${escapeHtml(getInitials(log.userName))}
                    </span>
                    <div>
                      <p class="font-semibold text-[#1E293B]">${escapeHtml(log.userName)}</p>
                      <p class="text-[11px] text-[#64748B]">${escapeHtml(log.userRole)}</p>
                    </div>
                  </div>
                </td>

                <!-- Activity -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  ${getActivityTypeBadge(log.activityType)}
                </td>

                <!-- Module -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  ${getModuleBadge(log.module)}
                </td>

                <!-- Description -->
                <td class="py-3.5 px-4 text-[#334155] max-w-xs">
                  <p class="line-clamp-2 leading-relaxed" title="${escapeHtml(log.description)}">
                    ${escapeHtml(log.description)}
                  </p>
                </td>

                <!-- IP Address -->
                <td class="py-3.5 px-4 font-mono text-[11px] text-[#475569] whitespace-nowrap">
                  ${escapeHtml(log.ipAddress)}
                </td>

                <!-- Status -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  ${getStatusBadge(log.status)}
                </td>

                <!-- Action (Read-Only View Details) -->
                <td class="py-3.5 px-4 text-right whitespace-nowrap print-hide-col">
                  <button
                    type="button"
                    data-action="view-details"
                    data-id="${escapeHtml(log.id)}"
                    class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#0B2A5B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                    title="View Activity Details"
                  >
                    <i data-lucide="eye" class="w-3 h-3 text-[#0041A5]"></i>
                    <span>View Details</span>
                  </button>
                </td>
              </tr>
            `;
          })
          .join('');

        renderPaginationControls(totalItems, totalPages, startIndex, endIndex);
        if (window.lucide) lucide.createIcons();
      }

      // =========================================================================
      // 6. ACTIVITY DETAILS MODAL
      // =========================================================================
      function openActivityDetailsModal(logId) {
        const log = activityLogs.find((item) => item.id === logId);
        if (!log) return;

        document.getElementById('modalActivityIdBadge').textContent = log.id;
        document.getElementById('modalActivityIdText').textContent = log.id;
        document.getElementById('modalDateTimeText').textContent = formatFullDateTime(log.date, log.time);
        document.getElementById('modalUserNameText').textContent = log.userName;
        document.getElementById('modalUserRoleText').textContent = log.userRole;
        document.getElementById('modalUserEmailText').textContent = log.userEmail;
        document.getElementById('modalActivityTypeBadge').innerHTML = getActivityTypeBadge(log.activityType);
        document.getElementById('modalModuleText').textContent = log.module;
        document.getElementById('modalIpAddressText').textContent = log.ipAddress;
        document.getElementById('modalStatusBadge').innerHTML = getStatusBadge(log.status);
        document.getElementById('modalDescriptionText').textContent = log.description;
        document.getElementById('modalBrowserDeviceText').textContent = log.browserDevice;
        document.getElementById('modalAdditionalDetailsText').textContent = log.additionalDetails;

        const modalEl = document.getElementById('activityDetailsModal');
        modalEl.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) lucide.createIcons();
      }

      function closeActivityDetailsModal() {
        const modalEl = document.getElementById('activityDetailsModal');
        if (!modalEl) return;
        modalEl.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
      }

      // =========================================================================
      // 7. REFRESH & PRINT HANDLERS
      // =========================================================================
      function handleRefreshLogs() {
        const icon = document.getElementById('refreshActivityIcon');
        if (icon) {
          icon.classList.add('animate-spin');
          setTimeout(() => icon.classList.remove('animate-spin'), 450);
        }

        updateTabCounts();
        renderActivityLogsTable();

        const banner = document.getElementById('activityToastBanner');
        const msgEl = document.getElementById('activityToastMessage');
        if (banner && msgEl) {
          msgEl.textContent = 'Activity logs display refreshed with latest audit entries.';
          banner.classList.remove('hidden');
          if (window.lucide) lucide.createIcons();
        }
      }

      function handlePrintLogs() {
        const stampEl = document.getElementById('printGeneratedTimestamp');
        if (stampEl) {
          const now = new Date();
          stampEl.textContent = `Printed: ${now.toLocaleString('en-PH', {
            year: 'numeric',
            month: 'short',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit'
          })}`;
        }
        window.print();
      }

      // =========================================================================
      // 8. INITIALIZATION & EVENT LISTENERS
      // =========================================================================
      document.addEventListener('DOMContentLoaded', function () {
        populateUserFilterDropdown();
        updateTabCounts();
        renderActivityLogsTable();
        if (window.lucide) lucide.createIcons();

        // Header Actions
        document.getElementById('refreshActivityLogsBtn')?.addEventListener('click', handleRefreshLogs);
        document.getElementById('printActivityLogsBtn')?.addEventListener('click', handlePrintLogs);
        document.getElementById('closeActivityToastBtn')?.addEventListener('click', function () {
          document.getElementById('activityToastBanner')?.classList.add('hidden');
        });

        // Category Tabs
        document.getElementById('activityCategoryTabs')?.addEventListener('click', function (event) {
          const tabBtn = event.target.closest('button[data-tab]');
          if (!tabBtn) return;

          activeCategoryTab = tabBtn.getAttribute('data-tab') || 'All';
          currentPage = 1;
          updateTabCounts();
          renderActivityLogsTable();
        });

        // Filters
        const onFilterChange = function () {
          currentPage = 1;
          renderActivityLogsTable();
        };

        document.getElementById('activitySearchInput')?.addEventListener('input', onFilterChange);
        document.getElementById('filterActivityModule')?.addEventListener('change', onFilterChange);
        document.getElementById('filterActivityType')?.addEventListener('change', onFilterChange);
        document.getElementById('filterActivityUser')?.addEventListener('change', onFilterChange);
        document.getElementById('filterDateFrom')?.addEventListener('change', onFilterChange);
        document.getElementById('filterDateTo')?.addEventListener('change', onFilterChange);
        document.getElementById('resetActivityFiltersBtn')?.addEventListener('click', resetAllFilters);

        // Pagination Controls
        document.getElementById('activityPageSizeSelect')?.addEventListener('change', function (event) {
          itemsPerPage = Number(event.target.value) || 8;
          currentPage = 1;
          renderActivityLogsTable();
        });

        document.getElementById('activityPaginationControls')?.addEventListener('click', function (event) {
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
          renderActivityLogsTable();
        });

        // Table Row View Details Delegation
        document.getElementById('activityLogsTableBody')?.addEventListener('click', function (event) {
          const btn = event.target.closest('button[data-action="view-details"]');
          if (!btn) return;
          const logId = btn.getAttribute('data-id');
          if (logId) openActivityDetailsModal(logId);
        });

        // Modal Close Handlers
        document.getElementById('closeActivityDetailsTopBtn')?.addEventListener('click', closeActivityDetailsModal);
        document.getElementById('closeActivityDetailsFooterBtn')?.addEventListener('click', closeActivityDetailsModal);
        document.getElementById('activityDetailsBackdrop')?.addEventListener('click', closeActivityDetailsModal);

        document.addEventListener('keydown', function (event) {
          if (event.key === 'Escape') {
            closeActivityDetailsModal();
          }
        });
      });
    })();
  </script>
@endpush