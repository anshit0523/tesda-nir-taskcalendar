@extends('layouts.main')

@section('title', 'My Tasks')
@section('breadcrumb', 'Dashboard / My Tasks')
@section('page_title', 'My Tasks')

@push('styles')
  <style>
    .jo-tasks-page {
      font-family: 'Frutiger', sans-serif;
    }

    .jo-tasks-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .jo-tasks-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .jo-tasks-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .jo-tasks-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
@endpush

@section('content')
  <div id="joTasksRoot" class="jo-tasks-page space-y-5 text-[#1E293B] overflow-x-hidden">
    {{-- =================================================================== --}}
    {{-- 1. PAGE HEADER                                                      --}}
    {{-- =================================================================== --}}
    <header class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">My Tasks</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>JO / Non-Regular Staff &bull; Sample Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            View and monitor tasks assigned to you.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-md inline-flex items-center gap-2 text-xs font-semibold text-[#0B2A5B]">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span id="joTasksCurrentDate">Wednesday, December 16, 2026</span>
          </div>

          <button
            type="button"
            data-action="refresh-tasks"
            class="px-3 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
            <span>Refresh</span>
          </button>
        </div>
      </div>
    </header>

    {{-- =================================================================== --}}
    {{-- 2. TASK SUMMARY CARDS                                               --}}
    {{-- =================================================================== --}}
    <section aria-label="Task Summary" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#0B2A5B] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Total Assigned Tasks</p>
          <p id="joTasksTotalCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-[#475569] font-medium mt-0.5">Assigned to your account</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 text-[#0B2A5B] flex items-center justify-center shrink-0">
          <i data-lucide="clipboard-list" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#F59E0B] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Pending</p>
          <p id="joTasksPendingCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-amber-800 font-medium mt-0.5">Awaiting start</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
          <i data-lucide="clock" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#0041A5] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">In Progress</p>
          <p id="joTasksInProgressCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-[#0041A5] font-medium mt-0.5">Currently active</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-blue-50 border border-blue-200 text-[#0041A5] flex items-center justify-center shrink-0">
          <i data-lucide="loader" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-emerald-600 p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Completed</p>
          <p id="joTasksCompletedCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-emerald-700 font-medium mt-0.5">Finished tasks</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </div>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 3. SEARCH AND FILTERS                                               --}}
    {{-- =================================================================== --}}
    <section aria-label="Task Search and Filters" class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Search &amp; Filter Tasks</h2>
        </div>
        <span id="joTasksActiveFilterSummary" class="text-[11px] font-semibold text-[#64748B]">All Statuses &bull; All Priorities &bull; All Due Dates</span>
      </div>

      <form id="joTasksFilterForm" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          {{-- Search by Title or Description --}}
          <div class="sm:col-span-2 lg:col-span-4">
            <label for="joTasksSearchInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Tasks
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="joTasksSearchInput"
                placeholder="Search by task title or description..."
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>

          {{-- Filter by Status --}}
          <div class="lg:col-span-3">
            <label for="joTasksStatusFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Assignment Status
            </label>
            <select
              id="joTasksStatusFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Statuses" selected>All Statuses</option>
              <option value="Pending">Pending</option>
              <option value="In Progress">In Progress</option>
              <option value="Completed">Completed</option>
              <option value="Overdue">Overdue</option>
            </select>
          </div>

          {{-- Filter by Priority --}}
          <div class="lg:col-span-2">
            <label for="joTasksPriorityFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Priority
            </label>
            <select
              id="joTasksPriorityFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Priorities" selected>All Priorities</option>
              <option value="High">High</option>
              <option value="Medium">Medium</option>
              <option value="Low">Low</option>
            </select>
          </div>

          {{-- Filter by Due Date --}}
          <div class="lg:col-span-3">
            <label for="joTasksDueDateFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Due Date
            </label>
            <select
              id="joTasksDueDateFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Due Dates" selected>All Due Dates</option>
              <option value="Today">Due Today</option>
              <option value="This Week">Due This Week</option>
              <option value="Overdue">Overdue</option>
              <option value="Upcoming">Upcoming</option>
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
    {{-- 4. ASSIGNED TASKS TABLE                                             --}}
    {{-- =================================================================== --}}
    <section aria-label="Assigned Tasks List" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="clipboard-check" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Assigned Tasks</h2>
        </div>
        <span id="joTasksShowingSummary" class="text-[11px] font-semibold text-[#64748B] tabular-nums">Showing 0 of 0 tasks</span>
      </div>

      <div class="overflow-x-auto jo-tasks-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">Task Title</th>
              <th class="py-3 px-4">Priority</th>
              <th class="py-3 px-4">Assigned Date</th>
              <th class="py-3 px-4">Due Date</th>
              <th class="py-3 px-4">Assignment Status</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="joTasksTableBody" class="divide-y divide-slate-100"></tbody>
        </table>
      </div>
    </section>
  </div>

  {{-- ===================================================================== --}}
  {{-- 5. TASK DETAILS MODAL                                                 --}}
  {{-- ===================================================================== --}}
  <div id="joTaskDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="joTaskDetailsModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-details-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="joTaskDetailsModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Task Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Assigned task information and activity log.</p>
          </div>
          <button
            type="button"
            data-action="close-details-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Task Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto jo-tasks-scroll">
          <div class="flex items-start justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Task Title</p>
              <p id="joDetailTaskTitle" class="text-sm font-bold text-[#0B2A5B] mt-0.5 leading-snug"></p>
            </div>
            <div id="joDetailStatusBadges" class="flex flex-wrap items-center justify-end gap-1.5 shrink-0"></div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Priority</p>
              <div id="joDetailPriority" class="mt-1"></div>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Assigned Date</p>
              <p id="joDetailAssignedDate" class="font-semibold text-[#1E293B] mt-1"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Due Date</p>
              <p id="joDetailDueDate" class="font-semibold text-[#1E293B] mt-1"></p>
            </div>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Full Description</p>
            <p id="joDetailDescription" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Instructions or Remarks</p>
            <p id="joDetailRemarks" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>

          <div class="space-y-2">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Task Activity History</p>
            <div id="joDetailHistoryList" class="space-y-2"></div>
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
  {{-- 6. STATUS UPDATE CONFIRMATION DIALOG MODAL                            --}}
  {{-- ===================================================================== --}}
  <div id="joTaskConfirmModal" class="fixed inset-0 z-[55] hidden overflow-y-auto" aria-labelledby="joTaskConfirmModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 transition-opacity" data-action="cancel-confirm"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-md rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="help-circle" class="w-4 h-4 text-[#0041A5]"></i>
            <h3 id="joTaskConfirmModalTitle" class="text-sm font-bold text-[#0B2A5B]">Confirm Task Status Update</h3>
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
          <p id="joTaskConfirmMessage" class="text-[#1E293B] leading-relaxed font-medium"></p>
          <div id="joTaskConfirmSummary" class="bg-slate-50 p-3 rounded-lg border border-slate-200 space-y-1 text-[11px] text-[#475569]"></div>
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
            id="joTaskConfirmProceedBtn"
            data-action="proceed-confirm"
            class="px-4 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Confirm Update
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 7. TOAST NOTIFICATION CONTAINER                                       --}}
  {{-- ===================================================================== --}}
  <div id="joTasksToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>
@endsection

@push('scripts')
  <script>
    (function () {
      'use strict';

      /* -------------------------------------------------------------------
       * 1. STATE & SAMPLE ASSIGNED TASKS DATA (JO / NON-REGULAR STAFF)
       * ------------------------------------------------------------------- */
      const STATE = {
        referenceDate: '2026-12-16',
        weekEndDate: '2026-12-20',
        filters: {
          search: '',
          status: 'All Statuses',
          priority: 'All Priorities',
          dueDate: 'All Due Dates',
        },
        pendingTransition: null,
        tasks: [
          {
            id: 'TSK-401',
            title: 'Compile Monthly Document Batch Checklist',
            description: 'Consolidate physical and scanned document transmittal sheets for the current month and verify completeness against the intake log.',
            remarks: 'Ensure all batch reference numbers match the master log before encoding final summary.',
            priority: 'High',
            assignedDate: '2026-12-12',
            dueDate: '2026-12-16',
            status: 'Pending',
            history: [
              { timestamp: 'Dec 12, 2026 • 09:15 AM', note: 'Task assigned to you with Pending status.' },
            ],
          },
          {
            id: 'TSK-402',
            title: 'Update Training Center Record Entries',
            description: 'Review and update directory contact details, program titles, and registration dates in the digital records spreadsheet.',
            remarks: 'Cross-check spelling of program titles against the latest regional registry list.',
            priority: 'Medium',
            assignedDate: '2026-12-10',
            dueDate: '2026-12-18',
            status: 'In Progress',
            history: [
              { timestamp: 'Dec 10, 2026 • 10:00 AM', note: 'Task assigned to you with Pending status.' },
              { timestamp: 'Dec 13, 2026 • 02:10 PM', note: 'Status updated to In Progress.' },
            ],
          },
          {
            id: 'TSK-403',
            title: 'Encode Backlogged Client Feedback Forms',
            description: 'Transcribe paper-based client feedback forms collected during last week’s front-desk transactions into the summary sheet.',
            remarks: 'Group entries by transaction date and flag any incomplete form numbers.',
            priority: 'High',
            assignedDate: '2026-12-08',
            dueDate: '2026-12-14',
            status: 'In Progress',
            history: [
              { timestamp: 'Dec 08, 2026 • 08:45 AM', note: 'Task assigned to you with Pending status.' },
              { timestamp: 'Dec 11, 2026 • 04:05 PM', note: 'Status updated to In Progress.' },
            ],
          },
          {
            id: 'TSK-404',
            title: 'Prepare Weekly Activity Log Summary',
            description: 'Draft a structured weekly accomplishment and task activity summary covering completed clerical and records support deliverables.',
            remarks: 'Use the standard weekly activity log format.',
            priority: 'Medium',
            assignedDate: '2026-12-15',
            dueDate: '2026-12-21',
            status: 'Pending',
            history: [
              { timestamp: 'Dec 15, 2026 • 11:20 AM', note: 'Task assigned to you with Pending status.' },
            ],
          },
          {
            id: 'TSK-405',
            title: 'Verify Scanned File Naming Format',
            description: 'Audit digitized PDF files in the December archive folder to ensure consistent date-prefixed naming conventions.',
            remarks: 'All verified files confirmed compliant with standard naming rules.',
            priority: 'Low',
            assignedDate: '2026-12-04',
            dueDate: '2026-12-11',
            status: 'Completed',
            history: [
              { timestamp: 'Dec 04, 2026 • 09:30 AM', note: 'Task assigned to you with Pending status.' },
              { timestamp: 'Dec 07, 2026 • 01:40 PM', note: 'Status updated to In Progress.' },
              { timestamp: 'Dec 10, 2026 • 04:50 PM', note: 'Status updated to Completed.' },
            ],
          },
        ],
      };

      /* -------------------------------------------------------------------
       * 2. BADGE MAPS & UTILITIES
       * ------------------------------------------------------------------- */
      const PRIORITY_BADGE = {
        High: 'bg-rose-50 text-rose-700 border-rose-200',
        Medium: 'bg-amber-50 text-amber-800 border-amber-200',
        Low: 'bg-slate-100 text-[#475569] border-slate-200',
      };

      const STATUS_BADGE = {
        Pending: 'bg-amber-50 text-amber-800 border-amber-200',
        'In Progress': 'bg-blue-50 text-[#0041A5] border-blue-200',
        Completed: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        Overdue: 'bg-rose-50 text-rose-700 border-rose-200',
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
          const dt = new Date(y, m - 1, d);
          return Number.isNaN(dt.getTime()) ? null : dt;
        },
        formatShortDate(isoStr) {
          const dt = this.parseIsoDate(isoStr);
          return dt ? dt.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' }) : (isoStr || '—');
        },
        formatLongDate(isoStr) {
          const dt = this.parseIsoDate(isoStr);
          return dt
            ? dt.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' })
            : (isoStr || '—');
        },
        isTaskOverdue(task) {
          return task.status !== 'Completed' && Boolean(task.dueDate) && task.dueDate < STATE.referenceDate;
        },
        renderPriorityBadge(priority) {
          const cls = PRIORITY_BADGE[priority] || PRIORITY_BADGE.Low;
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${cls}">${this.escapeHtml(priority)}</span>`;
        },
        renderStatusBadges(task) {
          const baseCls = STATUS_BADGE[task.status] || STATUS_BADGE.Pending;
          const mainBadge = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${baseCls}">${this.escapeHtml(task.status)}</span>`;
          if (this.isTaskOverdue(task)) {
            return `<div class="inline-flex flex-wrap items-center gap-1">
              ${mainBadge}
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border ${STATUS_BADGE.Overdue}">Overdue</span>
            </div>`;
          }
          return mainBadge;
        },
        refreshIcons() {
          if (window.lucide) window.lucide.createIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 3. FILTERING
       * ------------------------------------------------------------------- */
      function matchesDueDateFilter(task, filterVal) {
        if (!filterVal || filterVal === 'All Due Dates') return true;
        if (!task.dueDate) return false;

        if (filterVal === 'Today') {
          return task.dueDate === STATE.referenceDate;
        }
        if (filterVal === 'This Week') {
          return task.dueDate >= STATE.referenceDate && task.dueDate <= STATE.weekEndDate;
        }
        if (filterVal === 'Overdue') {
          return Utils.isTaskOverdue(task);
        }
        if (filterVal === 'Upcoming') {
          return task.dueDate > STATE.referenceDate && task.status !== 'Completed';
        }
        return true;
      }

      function getFilteredTasks() {
        const q = (STATE.filters.search || '').trim().toLowerCase();
        const statusFilter = STATE.filters.status || 'All Statuses';
        const priorityFilter = STATE.filters.priority || 'All Priorities';
        const dueDateFilter = STATE.filters.dueDate || 'All Due Dates';

        return STATE.tasks.filter((task) => {
          if (statusFilter !== 'All Statuses') {
            if (statusFilter === 'Overdue') {
              if (!Utils.isTaskOverdue(task)) return false;
            } else if (task.status !== statusFilter) {
              return false;
            }
          }

          if (priorityFilter !== 'All Priorities' && task.priority !== priorityFilter) {
            return false;
          }

          if (!matchesDueDateFilter(task, dueDateFilter)) {
            return false;
          }

          if (q) {
            const hay = `${task.title} ${task.description}`.toLowerCase();
            if (!hay.includes(q)) return false;
          }

          return true;
        });
      }

      function updateFilterSummaryLabel() {
        const el = document.getElementById('joTasksActiveFilterSummary');
        if (!el) return;

        const parts = [
          STATE.filters.status,
          STATE.filters.priority,
          STATE.filters.dueDate,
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
          const el = document.getElementById('joTasksCurrentDate');
          if (el) el.textContent = Utils.formatLongDate(STATE.referenceDate);
        },

        summaryCards() {
          const total = STATE.tasks.length;
          const pending = STATE.tasks.filter((t) => t.status === 'Pending').length;
          const inProgress = STATE.tasks.filter((t) => t.status === 'In Progress').length;
          const completed = STATE.tasks.filter((t) => t.status === 'Completed').length;

          const setText = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = String(val);
          };

          setText('joTasksTotalCount', total);
          setText('joTasksPendingCount', pending);
          setText('joTasksInProgressCount', inProgress);
          setText('joTasksCompletedCount', completed);
        },

        renderActionButtons(task) {
          const viewBtn = `
            <button
              type="button"
              data-action="view-task"
              data-task-id="${Utils.escapeHtml(task.id)}"
              class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0041A5] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
            >
              <i data-lucide="eye" class="w-3 h-3"></i>
              <span>View Details</span>
            </button>
          `;

          if (task.status === 'Pending') {
            return `
              <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                ${viewBtn}
                <button
                  type="button"
                  data-action="prompt-status"
                  data-task-id="${Utils.escapeHtml(task.id)}"
                  data-next-status="In Progress"
                  class="px-2.5 py-1 bg-[#0041A5] hover:bg-[#0B2A5B] text-white rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="play" class="w-3 h-3"></i>
                  <span>Start Task</span>
                </button>
              </div>
            `;
          }

          if (task.status === 'In Progress') {
            return `
              <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                ${viewBtn}
                <button
                  type="button"
                  data-action="prompt-status"
                  data-task-id="${Utils.escapeHtml(task.id)}"
                  data-next-status="Completed"
                  class="px-2.5 py-1 bg-emerald-700 hover:bg-emerald-800 text-white rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="check" class="w-3 h-3"></i>
                  <span>Mark as Completed</span>
                </button>
              </div>
            `;
          }

          return `<div class="inline-flex items-center justify-end">${viewBtn}</div>`;
        },

        tasksTable() {
          const tbody = document.getElementById('joTasksTableBody');
          const showingEl = document.getElementById('joTasksShowingSummary');
          if (!tbody) return;

          const items = getFilteredTasks();

          if (showingEl) {
            showingEl.textContent = `Showing ${items.length} of ${STATE.tasks.length} ${STATE.tasks.length === 1 ? 'task' : 'tasks'}`;
          }

          if (!items.length) {
            tbody.innerHTML = `
              <tr>
                <td colspan="6" class="py-10 px-4 text-center">
                  <div class="max-w-sm mx-auto space-y-1">
                    <p class="text-xs font-bold text-[#0B2A5B]">No tasks match your current filters</p>
                    <p class="text-[11px] text-[#64748B]">Try clearing your search or selecting a different status, priority, or due date filter.</p>
                  </div>
                </td>
              </tr>
            `;
            return;
          }

          tbody.innerHTML = items.map((task) => {
            const overdue = Utils.isTaskOverdue(task);
            const dueDateCls = overdue ? 'text-rose-700 font-semibold' : 'text-[#475569]';
            return `
              <tr class="hover:bg-slate-50/70">
                <td class="py-3 px-4 font-semibold text-[#1E293B]">${Utils.escapeHtml(task.title)}</td>
                <td class="py-3 px-4 whitespace-nowrap">${Utils.renderPriorityBadge(task.priority)}</td>
                <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(task.assignedDate))}</td>
                <td class="py-3 px-4 whitespace-nowrap ${dueDateCls}">${Utils.escapeHtml(Utils.formatShortDate(task.dueDate))}</td>
                <td class="py-3 px-4 whitespace-nowrap">${Utils.renderStatusBadges(task)}</td>
                <td class="py-3 px-4 text-right whitespace-nowrap">${this.renderActionButtons(task)}</td>
              </tr>
            `;
          }).join('');
        },

        all() {
          this.headerDate();
          this.summaryCards();
          updateFilterSummaryLabel();
          this.tasksTable();
          Utils.refreshIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 5. MODALS & TOASTS
       * ------------------------------------------------------------------- */
      const DetailsModal = {
        open(taskId) {
          const task = STATE.tasks.find((t) => t.id === taskId);
          if (!task) return;

          document.getElementById('joDetailTaskTitle').textContent = task.title;
          document.getElementById('joDetailStatusBadges').innerHTML = Utils.renderStatusBadges(task);
          document.getElementById('joDetailPriority').innerHTML = Utils.renderPriorityBadge(task.priority);
          document.getElementById('joDetailAssignedDate').textContent = Utils.formatShortDate(task.assignedDate);
          document.getElementById('joDetailDueDate').textContent = Utils.formatShortDate(task.dueDate);
          document.getElementById('joDetailDescription').textContent = task.description || '—';
          document.getElementById('joDetailRemarks').textContent = task.remarks || 'No additional instructions or remarks.';

          const historyEl = document.getElementById('joDetailHistoryList');
          if (historyEl) {
            if (!task.history || !task.history.length) {
              historyEl.innerHTML = `<p class="text-[11px] text-[#64748B] bg-slate-50 p-3 rounded-lg border border-slate-200/80">No activity history recorded yet.</p>`;
            } else {
              historyEl.innerHTML = task.history.map((entry) => `
                <div class="bg-slate-50/80 px-3.5 py-2.5 rounded-lg border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                  <span class="font-medium text-[#1E293B]">${Utils.escapeHtml(entry.note)}</span>
                  <span class="text-[11px] text-[#64748B] shrink-0 tabular-nums">${Utils.escapeHtml(entry.timestamp)}</span>
                </div>
              `).join('');
            }
          }

          const modal = document.getElementById('joTaskDetailsModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          const modal = document.getElementById('joTaskDetailsModal');
          if (modal) modal.classList.add('hidden');
          if (document.getElementById('joTaskConfirmModal')?.classList.contains('hidden')) {
            document.body.classList.remove('overflow-hidden');
          }
        },
      };

      const ConfirmDialog = {
        open(taskId, nextStatus) {
          const task = STATE.tasks.find((t) => t.id === taskId);
          if (!task) return;

          // Enforce allowed status transitions: Pending -> In Progress, In Progress -> Completed
          const allowed =
            (task.status === 'Pending' && nextStatus === 'In Progress') ||
            (task.status === 'In Progress' && nextStatus === 'Completed');
          if (!allowed) return;

          STATE.pendingTransition = { taskId: task.id, nextStatus };

          const msgEl = document.getElementById('joTaskConfirmMessage');
          const summaryEl = document.getElementById('joTaskConfirmSummary');
          const proceedBtn = document.getElementById('joTaskConfirmProceedBtn');

          if (msgEl) {
            msgEl.textContent =
              nextStatus === 'In Progress'
                ? 'Are you sure you want to start this task? Its assignment status will be updated to In Progress.'
                : 'Are you sure you want to mark this task as Completed? Completed tasks cannot be changed back on this page.';
          }

          if (summaryEl) {
            summaryEl.innerHTML = `
              <p><span class="font-bold text-[#0B2A5B]">Task:</span> ${Utils.escapeHtml(task.title)}</p>
              <p><span class="font-bold text-[#0B2A5B]">Status Change:</span> ${Utils.escapeHtml(task.status)} &rarr; ${Utils.escapeHtml(nextStatus)}</p>
            `;
          }

          if (proceedBtn) {
            proceedBtn.textContent = nextStatus === 'In Progress' ? 'Start Task' : 'Mark as Completed';
          }

          const modal = document.getElementById('joTaskConfirmModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          STATE.pendingTransition = null;
          const modal = document.getElementById('joTaskConfirmModal');
          if (modal) modal.classList.add('hidden');
          if (document.getElementById('joTaskDetailsModal')?.classList.contains('hidden')) {
            document.body.classList.remove('overflow-hidden');
          }
        },

        proceed() {
          if (!STATE.pendingTransition) return;
          const { taskId, nextStatus } = STATE.pendingTransition;
          const task = STATE.tasks.find((t) => t.id === taskId);
          this.close();

          if (!task) return;
          const allowed =
            (task.status === 'Pending' && nextStatus === 'In Progress') ||
            (task.status === 'In Progress' && nextStatus === 'Completed');
          if (!allowed) return;

          task.status = nextStatus;
          if (!Array.isArray(task.history)) task.history = [];
          task.history.push({
            timestamp: 'Dec 16, 2026 • Just now',
            note: `Status updated to ${nextStatus}.`,
          });

          Renderer.all();
          showToast(`Task "${task.title}" updated to ${nextStatus}.`, 'success');
        },
      };

      function showToast(message, type = 'info') {
        const container = document.getElementById('joTasksToastContainer');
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
        }, 3000);
      }

      /* -------------------------------------------------------------------
       * 6. EVENT LISTENERS & INITIALIZATION
       * ------------------------------------------------------------------- */
      function syncFiltersFromInputs() {
        STATE.filters.search = document.getElementById('joTasksSearchInput')?.value || '';
        STATE.filters.status = document.getElementById('joTasksStatusFilter')?.value || 'All Statuses';
        STATE.filters.priority = document.getElementById('joTasksPriorityFilter')?.value || 'All Priorities';
        STATE.filters.dueDate = document.getElementById('joTasksDueDateFilter')?.value || 'All Due Dates';
      }

      function clearFilters() {
        const searchEl = document.getElementById('joTasksSearchInput');
        const statusEl = document.getElementById('joTasksStatusFilter');
        const priorityEl = document.getElementById('joTasksPriorityFilter');
        const dueDateEl = document.getElementById('joTasksDueDateFilter');

        if (searchEl) searchEl.value = '';
        if (statusEl) statusEl.value = 'All Statuses';
        if (priorityEl) priorityEl.value = 'All Priorities';
        if (dueDateEl) dueDateEl.value = 'All Due Dates';

        STATE.filters = {
          search: '',
          status: 'All Statuses',
          priority: 'All Priorities',
          dueDate: 'All Due Dates',
        };
        Renderer.all();
        showToast('Task filters cleared.', 'info');
      }

      document.getElementById('joTasksFilterForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        syncFiltersFromInputs();
        Renderer.all();
        showToast('Task filters applied.', 'info');
      });

      document.getElementById('joTasksSearchInput')?.addEventListener('input', () => {
        syncFiltersFromInputs();
        Renderer.all();
      });

      document.getElementById('joTasksStatusFilter')?.addEventListener('change', () => {
        syncFiltersFromInputs();
        Renderer.all();
      });

      document.getElementById('joTasksPriorityFilter')?.addEventListener('change', () => {
        syncFiltersFromInputs();
        Renderer.all();
      });

      document.getElementById('joTasksDueDateFilter')?.addEventListener('change', () => {
        syncFiltersFromInputs();
        Renderer.all();
      });

      document.addEventListener('click', (event) => {
        const actionEl = event.target.closest('[data-action]');
        if (!actionEl) return;

        const action = actionEl.getAttribute('data-action');
        if (action === 'refresh-tasks') {
          Renderer.all();
          showToast('My Tasks list refreshed.', 'info');
        } else if (action === 'clear-filters') {
          clearFilters();
        } else if (action === 'view-task') {
          DetailsModal.open(actionEl.getAttribute('data-task-id'));
        } else if (action === 'close-details-modal') {
          DetailsModal.close();
        } else if (action === 'prompt-status') {
          ConfirmDialog.open(
            actionEl.getAttribute('data-task-id'),
            actionEl.getAttribute('data-next-status')
          );
        } else if (action === 'cancel-confirm') {
          ConfirmDialog.close();
        } else if (action === 'proceed-confirm') {
          ConfirmDialog.proceed();
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          if (!document.getElementById('joTaskConfirmModal')?.classList.contains('hidden')) {
            ConfirmDialog.close();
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
@endpush