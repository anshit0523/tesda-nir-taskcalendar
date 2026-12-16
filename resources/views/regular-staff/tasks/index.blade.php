@extends('layouts.main')

@section('title', 'My Tasks')
@section('breadcrumb', 'Dashboard / My Tasks')
@section('page_title', 'My Tasks')

@section('content')
  <style>
    .rs-tasks-page {
      font-family: 'Frutiger', sans-serif;
    }

    .rs-tasks-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .rs-tasks-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .rs-tasks-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .rs-tasks-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div id="rsTasksRoot" class="rs-tasks-page space-y-5 text-[#1E293B] overflow-x-hidden">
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
              <span>Personal Workload &bull; Demonstration Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            View your assigned tasks, monitor deadlines, and update the progress of your work.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
          <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-md inline-flex items-center gap-2 text-xs font-semibold text-[#0B2A5B]">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span id="rsTasksCurrentDate">Wednesday, December 16, 2026</span>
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
          <p id="rsTasksTotalCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-[#475569] font-medium mt-0.5">Assigned to your account</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 text-[#0B2A5B] flex items-center justify-center shrink-0">
          <i data-lucide="clipboard-list" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#F59E0B] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Pending</p>
          <p id="rsTasksPendingCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-amber-800 font-medium mt-0.5">Ready to be started</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
          <i data-lucide="clock" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#0041A5] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">In Progress</p>
          <p id="rsTasksInProgressCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-[#0041A5] font-medium mt-0.5">Currently active</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-blue-50 border border-blue-200 text-[#0041A5] flex items-center justify-center shrink-0">
          <i data-lucide="loader" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-emerald-600 p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Completed</p>
          <p id="rsTasksCompletedCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-emerald-700 font-medium mt-0.5">Finished and logged</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </div>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 3. TASK FILTERS                                                     --}}
    {{-- =================================================================== --}}
    <section aria-label="Task Filters" class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Task Filters</h2>
        </div>
        <span id="rsTasksActiveFilterSummary" class="text-[11px] font-semibold text-[#64748B]">All Statuses &bull; All Priorities &bull; All Dates</span>
      </div>

      <form id="rsTasksFilterForm" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          {{-- Search by Title or Keyword --}}
          <div class="sm:col-span-2 lg:col-span-4">
            <label for="rsTasksSearchInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Task
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="rsTasksSearchInput"
                placeholder="Search by task title or keyword..."
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>

          {{-- Task Status --}}
          <div class="lg:col-span-2">
            <label for="rsTasksStatusFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Task Status
            </label>
            <select
              id="rsTasksStatusFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Statuses" selected>All Statuses</option>
              <option value="Pending">Pending</option>
              <option value="In Progress">In Progress</option>
              <option value="Completed">Completed</option>
            </select>
          </div>

          {{-- Priority --}}
          <div class="lg:col-span-2">
            <label for="rsTasksPriorityFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Priority
            </label>
            <select
              id="rsTasksPriorityFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Priorities" selected>All Priorities</option>
              <option value="Low">Low</option>
              <option value="Medium">Medium</option>
              <option value="High">High</option>
              <option value="Urgent">Urgent</option>
            </select>
          </div>

          {{-- Due Date --}}
          <div class="lg:col-span-2">
            <label for="rsTasksDueDateFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Due Date
            </label>
            <select
              id="rsTasksDueDateFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Dates" selected>All Dates</option>
              <option value="Today">Today</option>
              <option value="This Week">This Week</option>
              <option value="Overdue">Overdue</option>
              <option value="Upcoming">Upcoming</option>
            </select>
          </div>

          {{-- Page Size --}}
          <div class="lg:col-span-2">
            <label for="rsTasksPageSizeSelect" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Rows per Page
            </label>
            <select
              id="rsTasksPageSizeSelect"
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
    {{-- 4. MY TASKS TABLE & PAGINATION                                      --}}
    {{-- =================================================================== --}}
    <section aria-label="My Tasks Table" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="list-checks" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Assigned Tasks List</h2>
        </div>
        <span id="rsTasksShowingSummary" class="text-[11px] font-semibold text-[#64748B] tabular-nums">Showing 0 of 0 tasks</span>
      </div>

      <div class="overflow-x-auto rs-tasks-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="title" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Task Title</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="priority" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Priority</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="assignedDate" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Assigned Date</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="dueDate" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Due Date</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" data-action="sort" data-sort-field="status" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] cursor-pointer">
                  <span>Assignment Status</span>
                  <i data-lucide="arrow-up-down" class="w-3 h-3 text-slate-400"></i>
                </button>
              </th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="rsTasksTableBody" class="divide-y divide-slate-100"></tbody>
        </table>
      </div>

      {{-- Pagination Footer --}}
      <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <p id="rsTasksPaginationInfo" class="text-[11px] font-medium text-[#64748B] tabular-nums">Page 1 of 1</p>
        <div id="rsTasksPaginationControls" class="flex items-center gap-1.5"></div>
      </div>
    </section>
  </div>

  {{-- ===================================================================== --}}
  {{-- 5. TASK DETAILS & PROGRESS HISTORY MODAL                              --}}
  {{-- ===================================================================== --}}
  <div id="rsTaskDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rsTaskDetailsModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-details-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-2xl rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="rsTaskDetailsModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Task Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Assigned task specification, reference attachments, progress actions, and activity log.</p>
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

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto rs-tasks-scroll">
          <div class="flex flex-wrap items-start justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Task Title</p>
              <p id="rsDetailTitle" class="text-sm font-bold text-[#0B2A5B] mt-0.5"></p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <span id="rsDetailPriorityBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
              <span id="rsDetailStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
            </div>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Task Description</p>
            <p id="rsDetailDescription" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Task Instructions</p>
            <p id="rsDetailInstructions" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Assigned Date</p>
              <p id="rsDetailAssignedDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Due Date</p>
              <p id="rsDetailDueDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Current Assignment Status</p>
              <p id="rsDetailStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
          </div>

          {{-- Creator File Attachments --}}
          <div class="space-y-2">
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-1.5">
                <i data-lucide="paperclip" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                <h4 class="text-xs font-bold text-[#0B2A5B]">Task Creator File Attachments</h4>
              </div>
              <span id="rsDetailAttachmentCount" class="text-[11px] font-semibold text-[#64748B]">0 files</span>
            </div>
            <div id="rsDetailAttachmentsList" class="border border-slate-200 rounded-lg divide-y divide-slate-100 bg-white"></div>
          </div>

          {{-- Task Progress History --}}
          <div class="space-y-2">
            <div class="flex items-center gap-1.5">
              <i data-lucide="history" class="w-3.5 h-3.5 text-[#0041A5]"></i>
              <h4 class="text-xs font-bold text-[#0B2A5B]">Task Progress History</h4>
            </div>
            <div id="rsDetailHistoryList" class="border border-slate-200 rounded-lg divide-y divide-slate-100 bg-white"></div>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2">
          <div id="rsDetailModalProgressActions" class="flex flex-wrap items-center gap-2"></div>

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
  {{-- 6. CONFIRMATION DIALOG MODAL                                          --}}
  {{-- ===================================================================== --}}
  <div id="rsTaskConfirmModal" class="fixed inset-0 z-[55] hidden overflow-y-auto" aria-labelledby="rsTaskConfirmModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 transition-opacity" data-action="cancel-confirm"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-md rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="help-circle" class="w-4 h-4 text-[#0041A5]"></i>
            <h3 id="rsTaskConfirmModalTitle" class="text-sm font-bold text-[#0B2A5B]">Confirm Progress Update</h3>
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

        <div class="p-5 space-y-2 text-xs">
          <p id="rsTaskConfirmMessage" class="text-[#1E293B] leading-relaxed font-medium"></p>
          <p id="rsTaskConfirmTaskName" class="text-[11px] font-bold text-[#0B2A5B] bg-slate-50 px-3 py-2 rounded-md border border-slate-200"></p>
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
            id="rsTaskConfirmProceedBtn"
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
  {{-- 7. TOAST NOTIFICATION CONTAINER                                       --}}
  {{-- ===================================================================== --}}
  <div id="rsTasksToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    (function () {
      'use strict';

      /* -------------------------------------------------------------------
       * 1. STATE & SAMPLE DATA
       * ------------------------------------------------------------------- */
      const STATE = {
        referenceDate: '2026-12-16',
        weekEndDate: '2026-12-20',
        filters: {
          search: '',
          status: 'All Statuses',
          priority: 'All Priorities',
          dueDate: 'All Dates',
        },
        sort: {
          field: 'dueDate',
          direction: 'asc',
        },
        pagination: {
          currentPage: 1,
          pageSize: 5,
        },
        pendingConfirmation: null,
        tasks: [
          {
            id: 'TSK-301',
            title: 'Compile Monthly Activity Accomplishment Summary',
            description: 'Consolidate personal weekly task notes and attach reference records for the monthly accomplishment report.',
            instructions: 'Use the standard regional accomplishment format and verify all attached dates before submitting.',
            priority: 'High',
            assignedDate: '2026-12-10',
            dueDate: '2026-12-18',
            status: 'In Progress',
            attachments: [
              {
                id: 'ATT-301-1',
                fileName: 'TESDA_NIR_Monthly_Accomplishment_Template_2026.docx',
                fileType: 'DOCX',
                fileSize: '148 KB',
                uploadedBy: 'Task Creator',
                uploadedAt: 'Dec 10, 2026 • 09:15 AM',
                mimeType: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                sampleContent: 'TESDA NIR - MONTHLY ACTIVITY ACCOMPLISHMENT SUMMARY TEMPLATE (DECEMBER 2026)\n\nInstructions: Fill out completed deliverables, target dates, and supporting document references.',
              },
              {
                id: 'ATT-301-2',
                fileName: 'Accomplishment_Submission_Guidelines.pdf',
                fileType: 'PDF',
                fileSize: '312 KB',
                uploadedBy: 'Task Creator',
                uploadedAt: 'Dec 10, 2026 • 09:15 AM',
                mimeType: 'application/pdf',
                sampleContent: 'TESDA NIR Accomplishment Report Submission Guidelines\n1. Verify all dates.\n2. Attach signed reference sheets.',
              },
            ],
            history: [
              { action: 'Task assigned', timestamp: 'Dec 10, 2026 • 09:15 AM' },
              { action: 'Task started', timestamp: 'Dec 14, 2026 • 01:40 PM' },
            ],
          },
          {
            id: 'TSK-302',
            title: 'Verify Digitized File Indexing Checklist',
            description: 'Review scanned document folders to confirm file naming consistency and proper index labels.',
            instructions: 'Check each batch folder against the indexing checklist and note any missing metadata.',
            priority: 'Urgent',
            assignedDate: '2026-12-14',
            dueDate: '2026-12-16',
            status: 'Pending',
            attachments: [
              {
                id: 'ATT-302-1',
                fileName: 'Digitized_Records_Indexing_Checklist_Batch4.xlsx',
                fileType: 'XLSX',
                fileSize: '94 KB',
                uploadedBy: 'Task Creator',
                uploadedAt: 'Dec 14, 2026 • 10:00 AM',
                mimeType: 'text/csv',
                sampleContent: 'Batch ID,Folder Name,Naming Convention Verified,Metadata Complete,Remarks\nB4-01,2026_Trainee_Records,Pending,Pending,\nB4-02,2026_Assessment_Logs,Pending,Pending,',
              },
            ],
            history: [
              { action: 'Task assigned', timestamp: 'Dec 14, 2026 • 10:00 AM' },
            ],
          },
          {
            id: 'TSK-303',
            title: 'Prepare Year-End Workspace Inventory Sheet',
            description: 'Record assigned office equipment, stationery, and workspace supplies for year-end verification.',
            instructions: 'Inspect assigned items at your workstation and record current physical condition.',
            priority: 'Low',
            assignedDate: '2026-12-12',
            dueDate: '2026-12-22',
            status: 'Pending',
            attachments: [
              {
                id: 'ATT-303-1',
                fileName: 'Workstation_Inventory_Form_2026.xlsx',
                fileType: 'XLSX',
                fileSize: '82 KB',
                uploadedBy: 'Task Creator',
                uploadedAt: 'Dec 12, 2026 • 02:20 PM',
                mimeType: 'text/csv',
                sampleContent: 'Item Code,Equipment / Supply Description,Quantity,Condition,Notes\nEQ-01,Desktop Workstation Set,1,Serviceable,\nEQ-02,Office Chair,1,Serviceable,',
              },
            ],
            history: [
              { action: 'Task assigned', timestamp: 'Dec 12, 2026 • 02:20 PM' },
            ],
          },
          {
            id: 'TSK-304',
            title: 'Update Training Session Attendance Log',
            description: 'Transcribe participant sign-in details from the recent internal records training session.',
            instructions: 'Cross-check attendee names and dates against the signed session attendance sheet.',
            priority: 'Medium',
            assignedDate: '2026-12-11',
            dueDate: '2026-12-17',
            status: 'In Progress',
            attachments: [
              {
                id: 'ATT-304-1',
                fileName: 'Scanned_Training_SignIn_Sheet_Dec2026.pdf',
                fileType: 'PDF',
                fileSize: '640 KB',
                uploadedBy: 'Task Creator',
                uploadedAt: 'Dec 11, 2026 • 11:05 AM',
                mimeType: 'application/pdf',
                sampleContent: 'TESDA NIR Internal Records Training Session - Signed Attendance Reference Sheet (December 2026)',
              },
              {
                id: 'ATT-304-2',
                fileName: 'Attendance_Encoding_Template.csv',
                fileType: 'CSV',
                fileSize: '28 KB',
                uploadedBy: 'Task Creator',
                uploadedAt: 'Dec 11, 2026 • 11:05 AM',
                mimeType: 'text/csv',
                sampleContent: 'No,Full Name,Position,Session Date,Time In,Signature Verified\n1,,,,,\n2,,,,,',
              },
            ],
            history: [
              { action: 'Task assigned', timestamp: 'Dec 11, 2026 • 11:05 AM' },
              { action: 'Task started', timestamp: 'Dec 15, 2026 • 08:50 AM' },
            ],
          },
          {
            id: 'TSK-305',
            title: 'Submit Daily Time Record Supporting Forms',
            description: 'Compile and submit signed supporting attachments for attendance verification.',
            instructions: 'Ensure all required attachments are signed and submitted prior to the cutoff date.',
            priority: 'High',
            assignedDate: '2026-12-03',
            dueDate: '2026-12-10',
            status: 'Completed',
            attachments: [
              {
                id: 'ATT-305-1',
                fileName: 'DTR_Supporting_Attachment_CoverSheet.pdf',
                fileType: 'PDF',
                fileSize: '195 KB',
                uploadedBy: 'Task Creator',
                uploadedAt: 'Dec 03, 2026 • 08:30 AM',
                mimeType: 'application/pdf',
                sampleContent: 'TESDA NIR Daily Time Record Supporting Attachment Cover Sheet - December 2026 Cutoff',
              },
            ],
            history: [
              { action: 'Task assigned', timestamp: 'Dec 03, 2026 • 08:30 AM' },
              { action: 'Task started', timestamp: 'Dec 04, 2026 • 09:10 AM' },
              { action: 'Task marked as completed', timestamp: 'Dec 09, 2026 • 04:15 PM' },
            ],
          },
          {
            id: 'TSK-306',
            title: 'Finalize Office Supply Requisition Draft',
            description: 'Prepare draft list of routine office supplies needed for early first-quarter operations.',
            instructions: 'List item quantities and unit descriptions clearly in the draft form.',
            priority: 'Medium',
            assignedDate: '2026-12-01',
            dueDate: '2026-12-08',
            status: 'Completed',
            attachments: [
              {
                id: 'ATT-306-1',
                fileName: 'Q1_Office_Supplies_Requisition_Form.docx',
                fileType: 'DOCX',
                fileSize: '118 KB',
                uploadedBy: 'Task Creator',
                uploadedAt: 'Dec 01, 2026 • 01:15 PM',
                mimeType: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                sampleContent: 'TESDA NIR - Q1 ROUTINE OFFICE SUPPLIES REQUISITION DRAFT FORM',
              },
            ],
            history: [
              { action: 'Task assigned', timestamp: 'Dec 01, 2026 • 01:15 PM' },
              { action: 'Task started', timestamp: 'Dec 02, 2026 • 10:20 AM' },
              { action: 'Task marked as completed', timestamp: 'Dec 07, 2026 • 03:45 PM' },
            ],
          },
          {
            id: 'TSK-307',
            title: 'Organize Reference Circulars Binder',
            description: 'Arrange printed official circulars chronologically in the assigned reference binder.',
            instructions: 'Place latest circulars at the front of each section tab.',
            priority: 'Low',
            assignedDate: '2026-12-05',
            dueDate: '2026-12-12',
            status: 'Pending',
            attachments: [],
            history: [
              { action: 'Task assigned', timestamp: 'Dec 05, 2026 • 03:00 PM' },
            ],
          },
        ],
      };

      /* -------------------------------------------------------------------
       * 2. BADGE MAPS & UTILITIES
       * ------------------------------------------------------------------- */
      const STATUS_BADGE_MAP = {
        Pending: 'bg-amber-50 text-amber-800 border-amber-200',
        'In Progress': 'bg-blue-50 text-[#0041A5] border-blue-200',
        Completed: 'bg-emerald-50 text-emerald-700 border-emerald-200',
      };

      const PRIORITY_BADGE_MAP = {
        Low: 'bg-slate-100 text-[#475569] border-slate-200',
        Medium: 'bg-blue-50 text-[#0041A5] border-blue-200',
        High: 'bg-orange-50 text-orange-800 border-orange-200',
        Urgent: 'bg-rose-50 text-rose-700 border-rose-200',
      };

      const FILE_TYPE_BADGE_MAP = {
        PDF: 'bg-rose-50 text-rose-700 border-rose-200',
        DOCX: 'bg-blue-50 text-[#0041A5] border-blue-200',
        XLSX: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        CSV: 'bg-teal-50 text-teal-700 border-teal-200',
      };

      const PRIORITY_RANK = {
        Urgent: 4,
        High: 3,
        Medium: 2,
        Low: 1,
      };

      const STATUS_RANK = {
        Pending: 1,
        'In Progress': 2,
        Completed: 3,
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
        formatNowTimestamp() {
          const now = new Date();
          return now.toLocaleString('en-US', {
            month: 'short',
            day: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
          });
        },
        renderStatusBadge(status) {
          const cls = STATUS_BADGE_MAP[status] || STATUS_BADGE_MAP.Pending;
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${cls}">${this.escapeHtml(status)}</span>`;
        },
        renderPriorityBadge(priority) {
          const cls = PRIORITY_BADGE_MAP[priority] || PRIORITY_BADGE_MAP.Low;
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${cls}">${this.escapeHtml(priority)}</span>`;
        },
        refreshIcons() {
          if (window.lucide) window.lucide.createIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 3. FILTERING, SORTING & SUMMARY LOGIC
       * ------------------------------------------------------------------- */
      function matchesDueDateFilter(task, dueFilter) {
        if (!dueFilter || dueFilter === 'All Dates') return true;
        if (!task.dueDate) return false;

        if (dueFilter === 'Today') {
          return task.dueDate === STATE.referenceDate;
        }
        if (dueFilter === 'Overdue') {
          return task.dueDate < STATE.referenceDate && task.status !== 'Completed';
        }
        if (dueFilter === 'This Week') {
          return task.dueDate >= STATE.referenceDate && task.dueDate <= STATE.weekEndDate;
        }
        if (dueFilter === 'Upcoming') {
          return task.dueDate > STATE.referenceDate;
        }
        return true;
      }

      function getFilteredAndSortedTasks() {
        const q = (STATE.filters.search || '').trim().toLowerCase();

        const filtered = STATE.tasks.filter((task) => {
          if (STATE.filters.status !== 'All Statuses' && task.status !== STATE.filters.status) return false;
          if (STATE.filters.priority !== 'All Priorities' && task.priority !== STATE.filters.priority) return false;
          if (!matchesDueDateFilter(task, STATE.filters.dueDate)) return false;

          if (q) {
            const hay = `${task.title} ${task.description} ${task.instructions}`.toLowerCase();
            if (!hay.includes(q)) return false;
          }
          return true;
        });

        const { field, direction } = STATE.sort;
        const mult = direction === 'asc' ? 1 : -1;

        filtered.sort((a, b) => {
          if (field === 'priority') {
            return ((PRIORITY_RANK[a.priority] || 0) - (PRIORITY_RANK[b.priority] || 0)) * mult;
          }
          if (field === 'status') {
            return ((STATUS_RANK[a.status] || 0) - (STATUS_RANK[b.status] || 0)) * mult;
          }
          if (field === 'assignedDate' || field === 'dueDate') {
            return String(a[field]).localeCompare(String(b[field])) * mult;
          }
          return String(a.title).localeCompare(String(b.title)) * mult;
        });

        return filtered;
      }

      function updateFilterSummaryLabel() {
        const el = document.getElementById('rsTasksActiveFilterSummary');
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
          const el = document.getElementById('rsTasksCurrentDate');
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

          setText('rsTasksTotalCount', total);
          setText('rsTasksPendingCount', pending);
          setText('rsTasksInProgressCount', inProgress);
          setText('rsTasksCompletedCount', completed);
        },

        renderActionButtons(task) {
          const attachmentCount = Array.isArray(task.attachments) ? task.attachments.length : 0;
          const attachmentIndicator = attachmentCount > 0
            ? `<span class="inline-flex items-center gap-0.5 text-[10px] font-semibold text-[#64748B] px-1.5 py-0.5 rounded bg-slate-100 border border-slate-200" title="${attachmentCount} file attachment(s)">
                <i data-lucide="paperclip" class="w-2.5 h-2.5 text-[#0041A5]"></i>
                <span>${attachmentCount}</span>
              </span>`
            : '';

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
                ${attachmentIndicator}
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
                ${attachmentIndicator}
                ${viewBtn}
                <button
                  type="button"
                  data-action="prompt-status"
                  data-task-id="${Utils.escapeHtml(task.id)}"
                  data-next-status="Completed"
                  class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="check" class="w-3 h-3"></i>
                  <span>Mark as Completed</span>
                </button>
              </div>
            `;
          }

          return `<div class="inline-flex items-center justify-end gap-1.5">${attachmentIndicator}${viewBtn}</div>`;
        },

        tableAndPagination() {
          const tbody = document.getElementById('rsTasksTableBody');
          const showingEl = document.getElementById('rsTasksShowingSummary');
          const pageInfoEl = document.getElementById('rsTasksPaginationInfo');
          const controlsEl = document.getElementById('rsTasksPaginationControls');
          if (!tbody) return;

          const items = getFilteredAndSortedTasks();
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
            const shownLabel = totalFiltered === 0 ? 0 : `${startIdx + 1}–${endIdx}`;
            showingEl.textContent = `Showing ${shownLabel} of ${totalFiltered} ${totalFiltered === 1 ? 'task' : 'tasks'}`;
          }

          if (!pageItems.length) {
            tbody.innerHTML = `
              <tr>
                <td colspan="6" class="py-10 px-4 text-center">
                  <div class="max-w-sm mx-auto space-y-1">
                    <p class="text-xs font-bold text-[#0B2A5B]">No assigned tasks match your filters</p>
                    <p class="text-[11px] text-[#64748B]">Try adjusting your search keyword or filter options, or click Clear Filters.</p>
                  </div>
                </td>
              </tr>
            `;
          } else {
            tbody.innerHTML = pageItems.map((task) => {
              const isOverdue = task.dueDate < STATE.referenceDate && task.status !== 'Completed';
              const dueDateClass = isOverdue ? 'text-rose-700 font-semibold' : 'text-[#64748B]';

              return `
                <tr class="hover:bg-slate-50/70">
                  <td class="py-3 px-4 font-semibold text-[#1E293B]">${Utils.escapeHtml(task.title)}</td>
                  <td class="py-3 px-4 whitespace-nowrap">${Utils.renderPriorityBadge(task.priority)}</td>
                  <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(task.assignedDate))}</td>
                  <td class="py-3 px-4 whitespace-nowrap ${dueDateClass}">
                    ${Utils.escapeHtml(Utils.formatShortDate(task.dueDate))}
                    ${isOverdue ? '<span class="ml-1 text-[10px] font-bold uppercase text-rose-700">(Overdue)</span>' : ''}
                  </td>
                  <td class="py-3 px-4 whitespace-nowrap">${Utils.renderStatusBadge(task.status)}</td>
                  <td class="py-3 px-4 text-right whitespace-nowrap">${this.renderActionButtons(task)}</td>
                </tr>
              `;
            }).join('');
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

        all() {
          this.headerDate();
          this.summaryCards();
          updateFilterSummaryLabel();
          this.tableAndPagination();
        },
      };

      /* -------------------------------------------------------------------
       * 5. MODALS, ATTACHMENT DOWNLOADS, CONFIRMATION & TOASTS
       * ------------------------------------------------------------------- */
      function downloadTaskAttachment(taskId, attachmentId) {
        const task = STATE.tasks.find((t) => t.id === taskId);
        if (!task || !Array.isArray(task.attachments)) return;

        const file = task.attachments.find((a) => a.id === attachmentId);
        if (!file) return;

        if (file.downloadUrl) {
          const link = document.createElement('a');
          link.href = file.downloadUrl;
          link.download = file.fileName;
          document.body.appendChild(link);
          link.click();
          link.remove();
          showToast(`Downloading "${file.fileName}"...`, 'success');
          return;
        }

        const content = file.sampleContent || `TESDA NIR Task Attachment\nTask: ${task.title}\nFile: ${file.fileName}`;
        const blob = new Blob([content], { type: file.mimeType || 'application/octet-stream' });
        const url = URL.createObjectURL(blob);

        const link = document.createElement('a');
        link.href = url;
        link.download = file.fileName;
        document.body.appendChild(link);
        link.click();
        link.remove();

        setTimeout(() => URL.revokeObjectURL(url), 1000);
        showToast(`Downloaded "${file.fileName}".`, 'success');
      }

      const DetailsModal = {
        activeTaskId: null,

        open(taskId) {
          const task = STATE.tasks.find((t) => t.id === taskId);
          if (!task) return;
          this.activeTaskId = task.id;

          document.getElementById('rsDetailTitle').textContent = task.title;
          document.getElementById('rsDetailDescription').textContent = task.description || 'No description provided.';
          document.getElementById('rsDetailInstructions').textContent = task.instructions || 'No specific instructions provided.';
          document.getElementById('rsDetailAssignedDate').textContent = Utils.formatShortDate(task.assignedDate);
          document.getElementById('rsDetailDueDate').textContent = Utils.formatShortDate(task.dueDate);
          document.getElementById('rsDetailStatusText').textContent = task.status;

          const pBadge = document.getElementById('rsDetailPriorityBadge');
          if (pBadge) {
            pBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${PRIORITY_BADGE_MAP[task.priority] || PRIORITY_BADGE_MAP.Low}`;
            pBadge.textContent = task.priority;
          }

          const sBadge = document.getElementById('rsDetailStatusBadge');
          if (sBadge) {
            sBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${STATUS_BADGE_MAP[task.status] || STATUS_BADGE_MAP.Pending}`;
            sBadge.textContent = task.status;
          }

          /* Render Creator File Attachments */
          const attachments = Array.isArray(task.attachments) ? task.attachments : [];
          const attachmentCountEl = document.getElementById('rsDetailAttachmentCount');
          if (attachmentCountEl) {
            attachmentCountEl.textContent = `${attachments.length} ${attachments.length === 1 ? 'file' : 'files'}`;
          }

          const attachmentsEl = document.getElementById('rsDetailAttachmentsList');
          if (attachmentsEl) {
            if (!attachments.length) {
              attachmentsEl.innerHTML = `
                <div class="px-3.5 py-3 text-xs text-[#64748B]">
                  No reference files were attached when this task was created.
                </div>
              `;
            } else {
              attachmentsEl.innerHTML = attachments.map((att) => {
                const extBadgeClass = FILE_TYPE_BADGE_MAP[att.fileType] || 'bg-slate-100 text-[#475569] border-slate-200';
                return `
                  <div class="px-3.5 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 hover:bg-slate-50/70">
                    <div class="flex items-start gap-2.5 min-w-0">
                      <div class="w-8 h-8 rounded-md bg-blue-50 border border-blue-200 text-[#0041A5] flex items-center justify-center shrink-0 mt-0.5">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                      </div>
                      <div class="min-w-0">
                        <p class="font-semibold text-[#1E293B] truncate" title="${Utils.escapeHtml(att.fileName)}">
                          ${Utils.escapeHtml(att.fileName)}
                        </p>
                        <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-[11px] text-[#64748B]">
                          <span class="inline-flex items-center px-1.5 py-0 rounded text-[10px] font-bold border ${extBadgeClass}">
                            ${Utils.escapeHtml(att.fileType || 'FILE')}
                          </span>
                          <span>&bull;</span>
                          <span class="tabular-nums">${Utils.escapeHtml(att.fileSize || '')}</span>
                          <span>&bull;</span>
                          <span>Attached by ${Utils.escapeHtml(att.uploadedBy || 'Task Creator')} (${Utils.escapeHtml(att.uploadedAt || '')})</span>
                        </div>
                      </div>
                    </div>

                    <button
                      type="button"
                      data-action="download-attachment"
                      data-task-id="${Utils.escapeHtml(task.id)}"
                      data-attachment-id="${Utils.escapeHtml(att.id)}"
                      class="px-3 py-1.5 bg-white hover:bg-blue-50 text-[#0041A5] border border-slate-300 hover:border-[#0041A5] rounded-md text-[11px] font-semibold inline-flex items-center justify-center gap-1.5 transition cursor-pointer shrink-0"
                    >
                      <i data-lucide="download" class="w-3.5 h-3.5"></i>
                      <span>Download</span>
                    </button>
                  </div>
                `;
              }).join('');
            }
          }

          /* Render Progress History */
          const historyEl = document.getElementById('rsDetailHistoryList');
          if (historyEl) {
            const entries = Array.isArray(task.history) && task.history.length
              ? task.history
              : [{ action: 'Task assigned', timestamp: Utils.formatShortDate(task.assignedDate) }];

            historyEl.innerHTML = entries.map((h) => `
              <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs">
                <span class="font-semibold text-[#1E293B]">${Utils.escapeHtml(h.action)}</span>
                <span class="text-[11px] text-[#64748B] tabular-nums shrink-0">${Utils.escapeHtml(h.timestamp)}</span>
              </div>
            `).join('');
          }

          /* Render Progress Controls */
          const actionsEl = document.getElementById('rsDetailModalProgressActions');
          if (actionsEl) {
            if (task.status === 'Pending') {
              actionsEl.innerHTML = `
                <button
                  type="button"
                  data-action="prompt-status"
                  data-task-id="${Utils.escapeHtml(task.id)}"
                  data-next-status="In Progress"
                  class="px-3 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
                >
                  <i data-lucide="play" class="w-3.5 h-3.5"></i>
                  <span>Start Task</span>
                </button>
              `;
            } else if (task.status === 'In Progress') {
              actionsEl.innerHTML = `
                <button
                  type="button"
                  data-action="prompt-status"
                  data-task-id="${Utils.escapeHtml(task.id)}"
                  data-next-status="Completed"
                  class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
                >
                  <i data-lucide="check" class="w-3.5 h-3.5"></i>
                  <span>Mark as Completed</span>
                </button>
              `;
            } else {
              actionsEl.innerHTML = '<span class="text-[11px] font-semibold text-emerald-700">Task completed (read-only)</span>';
            }
          }

          const modal = document.getElementById('rsTaskDetailsModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          this.activeTaskId = null;
          const modal = document.getElementById('rsTaskDetailsModal');
          if (modal) modal.classList.add('hidden');
          if (document.getElementById('rsTaskConfirmModal')?.classList.contains('hidden')) {
            document.body.classList.remove('overflow-hidden');
          }
        },
      };

      const ConfirmDialog = {
        open(taskId, nextStatus) {
          const task = STATE.tasks.find((t) => t.id === taskId);
          if (!task) return;
          if (task.status === 'Completed') return;
          if (task.status === 'Pending' && nextStatus !== 'In Progress') return;
          if (task.status === 'In Progress' && nextStatus !== 'Completed') return;

          STATE.pendingConfirmation = { taskId, nextStatus };

          const titleEl = document.getElementById('rsTaskConfirmModalTitle');
          const msgEl = document.getElementById('rsTaskConfirmMessage');
          const nameEl = document.getElementById('rsTaskConfirmTaskName');
          const proceedBtn = document.getElementById('rsTaskConfirmProceedBtn');

          if (nextStatus === 'In Progress') {
            if (titleEl) titleEl.textContent = 'Confirm Start Task';
            if (msgEl) msgEl.textContent = 'Are you sure you want to start this task and change its status to In Progress?';
            if (proceedBtn) proceedBtn.textContent = 'Start Task';
          } else {
            if (titleEl) titleEl.textContent = 'Confirm Mark as Completed';
            if (msgEl) msgEl.textContent = 'Are you sure you want to mark this task as Completed? Completed tasks cannot be modified afterward.';
            if (proceedBtn) proceedBtn.textContent = 'Mark as Completed';
          }

          if (nameEl) nameEl.textContent = task.title;

          const modal = document.getElementById('rsTaskConfirmModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          STATE.pendingConfirmation = null;
          const modal = document.getElementById('rsTaskConfirmModal');
          if (modal) modal.classList.add('hidden');
          if (document.getElementById('rsTaskDetailsModal')?.classList.contains('hidden')) {
            document.body.classList.remove('overflow-hidden');
          }
        },

        proceed() {
          if (!STATE.pendingConfirmation) return;
          const { taskId, nextStatus } = STATE.pendingConfirmation;
          const task = STATE.tasks.find((t) => t.id === taskId);
          this.close();

          if (!task || task.status === 'Completed') return;

          task.status = nextStatus;
          if (!Array.isArray(task.history)) task.history = [];
          task.history.push({
            action: nextStatus === 'In Progress' ? 'Task started' : 'Task marked as completed',
            timestamp: Utils.formatNowTimestamp(),
          });

          Renderer.all();

          if (DetailsModal.activeTaskId === task.id) {
            DetailsModal.open(task.id);
          }

          showToast(
            nextStatus === 'In Progress'
              ? `Started task "${task.title}" (In Progress).`
              : `Marked task "${task.title}" as Completed.`,
            'success'
          );
        },
      };

      function showToast(message, type = 'info') {
        const container = document.getElementById('rsTasksToastContainer');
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
        STATE.filters.search = document.getElementById('rsTasksSearchInput')?.value || '';
        STATE.filters.status = document.getElementById('rsTasksStatusFilter')?.value || 'All Statuses';
        STATE.filters.priority = document.getElementById('rsTasksPriorityFilter')?.value || 'All Priorities';
        STATE.filters.dueDate = document.getElementById('rsTasksDueDateFilter')?.value || 'All Dates';
      }

      function clearFilters() {
        const searchEl = document.getElementById('rsTasksSearchInput');
        const statusEl = document.getElementById('rsTasksStatusFilter');
        const priorityEl = document.getElementById('rsTasksPriorityFilter');
        const dueEl = document.getElementById('rsTasksDueDateFilter');

        if (searchEl) searchEl.value = '';
        if (statusEl) statusEl.value = 'All Statuses';
        if (priorityEl) priorityEl.value = 'All Priorities';
        if (dueEl) dueEl.value = 'All Dates';

        STATE.filters = {
          search: '',
          status: 'All Statuses',
          priority: 'All Priorities',
          dueDate: 'All Dates',
        };
        STATE.pagination.currentPage = 1;
        Renderer.all();
        showToast('Task filters cleared.', 'info');
      }

      document.getElementById('rsTasksFilterForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        syncFiltersFromInputs();
        STATE.pagination.currentPage = 1;
        Renderer.all();
        showToast('Task filters applied.', 'info');
      });

      document.getElementById('rsTasksSearchInput')?.addEventListener('input', () => {
        syncFiltersFromInputs();
        STATE.pagination.currentPage = 1;
        Renderer.tableAndPagination();
      });

      document.getElementById('rsTasksPageSizeSelect')?.addEventListener('change', (event) => {
        STATE.pagination.pageSize = Number(event.target.value) || 5;
        STATE.pagination.currentPage = 1;
        Renderer.tableAndPagination();
      });

      document.addEventListener('click', (event) => {
        const actionEl = event.target.closest('[data-action]');
        if (!actionEl) return;

        const action = actionEl.getAttribute('data-action');
        if (action === 'refresh-tasks') {
          Renderer.all();
          showToast('My Tasks refreshed.', 'info');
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
        } else if (action === 'view-task') {
          DetailsModal.open(actionEl.getAttribute('data-task-id'));
        } else if (action === 'close-details-modal') {
          DetailsModal.close();
        } else if (action === 'download-attachment') {
          downloadTaskAttachment(
            actionEl.getAttribute('data-task-id'),
            actionEl.getAttribute('data-attachment-id')
          );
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
          if (!document.getElementById('rsTaskConfirmModal')?.classList.contains('hidden')) {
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
@endsection