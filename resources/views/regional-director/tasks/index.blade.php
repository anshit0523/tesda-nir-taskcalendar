@extends('layouts.main')

@section('title', 'Task Oversight')
@section('breadcrumb', 'Dashboard / Task Oversight')
@section('page_title', 'Task Oversight')

@section('content')
  <style>
    .content-scroll::-webkit-scrollbar,
    .table-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .content-scroll::-webkit-scrollbar-track,
    .table-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }
    .content-scroll::-webkit-scrollbar-thumb,
    .table-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }
    .content-scroll::-webkit-scrollbar-thumb:hover,
    .table-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div class="h-[calc(100vh-5.5rem)] overflow-y-auto pr-1.5 content-scroll space-y-5!mt-0">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-200">
      <div>
        <h1 class="text-lg font-bold text-[#0B2A5B] leading-tight">Task Oversight</h1>
        <p class="text-xs text-[#64748B] mt-0.5">Monitor regional office tasks, assignments, and completion progress.</p>
      </div>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 self-start sm:self-auto">
        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
        <span>Demonstration Data</span>
      </span>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. SUMMARY CARDS (4 COMPACT CARDS)                                    -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <!-- Total Tasks -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0041A5] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Total Tasks</p>
            <p class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">12</p>
            <p class="text-[11px] text-[#64748B] mt-1">Regional office deliverables</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
            <i data-lucide="layers" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- Pending Tasks -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Pending Tasks</p>
            <p class="text-2xl font-bold text-amber-600 mt-1 tabular-nums">3</p>
            <p class="text-[11px] text-[#64748B] mt-1">Queued or awaiting validation</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <i data-lucide="clock" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- In Progress -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0041A5] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="text-xs font-medium text-[#64748B]">In Progress</p>
            <p class="text-2xl font-bold text-[#0041A5] mt-1 tabular-nums">5</p>
            <p class="text-[11px] text-[#64748B] mt-1">Actively being executed</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
            <i data-lucide="loader" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- Completed Tasks -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0B2A5B] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Completed Tasks</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">4</p>
            <p class="text-[11px] text-[#64748B] mt-1">Submitted and finalized</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. SEARCH & FILTERS TOOLBAR                                           -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-xs">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search by Task Title or Assigned Personnel -->
        <div class="lg:col-span-4">
          <label for="rdTaskSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search
          </label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </div>
            <input
              type="text"
              id="rdTaskSearch"
              oninput="applyRdTaskFilters()"
              placeholder="Task title or assigned personnel..."
              class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Filter by Task Status -->
        <div class="lg:col-span-2">
          <label for="rdTaskStatusFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Status
          </label>
          <select
            id="rdTaskStatusFilter"
            onchange="applyRdTaskFilters()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Statuses</option>
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
          </select>
        </div>

        <!-- Filter by Priority -->
        <div class="lg:col-span-2">
          <label for="rdTaskPriorityFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Priority
          </label>
          <select
            id="rdTaskPriorityFilter"
            onchange="applyRdTaskFilters()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Priorities</option>
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
          </select>
        </div>

        <!-- Filter by Division -->
        <div class="lg:col-span-2">
          <label for="rdTaskDivisionFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Division
          </label>
          <select
            id="rdTaskDivisionFilter"
            onchange="applyRdTaskFilters()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Divisions</option>
            <option value="ORD">ORD</option>
            <option value="ROD">ROD</option>
            <option value="FASD">FASD</option>
          </select>
        </div>

        <!-- Reset Filters -->
        <div class="lg:col-span-2">
          <button
            type="button"
            onclick="resetRdTaskFilters()"
            class="w-full px-3 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center justify-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 4. TASK OVERVIEW TABLE & PAGINATION                                   -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="clipboard-list" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Regional Tasks</h2>
        </div>
        <span id="rdTaskResultBadge" class="text-[11px] font-semibold text-[#64748B]">Showing 0 tasks</span>
      </div>

      <div class="overflow-x-auto table-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">Task Title</th>
              <th class="py-3 px-4">Assigned Personnel</th>
              <th class="py-3 px-4">Division</th>
              <th class="py-3 px-4">Priority</th>
              <th class="py-3 px-4">Due Date</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4">Progress</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="rdTaskTableBody" class="divide-y divide-slate-100">
            <!-- Populated dynamically via JavaScript -->
          </tbody>
        </table>
      </div>

      <!-- Pagination Bar -->
      <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <p id="rdTaskPaginationInfo" class="text-[11px] text-[#64748B]">Page 1 of 1</p>

        <div class="flex items-center gap-1.5">
          <button
            type="button"
            id="rdTaskPrevBtn"
            onclick="changeRdTaskPage(rdCurrentPage - 1)"
            class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 disabled:opacity-45 disabled:pointer-events-none text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Previous</span>
          </button>

          <div id="rdTaskPageNumbers" class="flex items-center gap-1">
            <!-- Populated dynamically via JavaScript -->
          </div>

          <button
            type="button"
            id="rdTaskNextBtn"
            onclick="changeRdTaskPage(rdCurrentPage + 1)"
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
  <!-- 5. TASK DETAILS MODAL (VIEW ONLY)                                     -->
  <!-- ===================================================================== -->
  <div id="rdTaskDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rd-task-modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeRdTaskModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <!-- Modal Header -->
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-1.5">
              <span id="rdModalTaskStatusBadge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border">
                In Progress
              </span>
              <span id="rdModalTaskPriorityBadge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border">
                High
              </span>
              <span id="rdModalTaskDivisionBadge" class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#0B2A5B] border border-slate-200">
                FASD
              </span>
            </div>
            <h3 id="rd-task-modal-title" class="text-sm font-bold text-[#0B2A5B] leading-snug">Task Title</h3>
          </div>

          <button
            type="button"
            onclick="closeRdTaskModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="p-5 space-y-3.5 text-xs">
          <div>
            <p class="text-[11px] font-semibold text-[#64748B]">Description</p>
            <p id="rdModalTaskDescription" class="text-[#1E293B] mt-0.5 leading-relaxed"></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-100">
            <div>
              <p class="text-[11px] font-semibold text-[#64748B]">Assigned Personnel</p>
              <p id="rdModalTaskAssignee" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] font-semibold text-[#64748B]">Division</p>
              <p id="rdModalTaskDivisionFull" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] font-semibold text-[#64748B]">Start Date</p>
              <p id="rdModalTaskStartDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] font-semibold text-[#64748B]">Due Date</p>
              <p id="rdModalTaskDueDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] font-semibold text-[#64748B]">Priority</p>
              <p id="rdModalTaskPriorityText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] font-semibold text-[#64748B]">Current Status</p>
              <p id="rdModalTaskStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
          </div>

          <!-- Completion Progress -->
          <div class="pt-2 border-t border-slate-100">
            <div class="flex items-center justify-between text-[11px] mb-1">
              <span class="font-semibold text-[#64748B]">Completion Progress</span>
              <span id="rdModalTaskProgressText" class="font-bold text-[#0041A5] tabular-nums">0%</span>
            </div>
            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
              <div id="rdModalTaskProgressBar" class="h-full bg-[#0041A5] rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
          </div>

          <!-- Remarks (if available) -->
          <div id="rdModalTaskRemarksWrapper" class="pt-2 border-t border-slate-100">
            <p class="text-[11px] font-semibold text-[#64748B]">Remarks</p>
            <p id="rdModalTaskRemarks" class="text-[#1E293B] mt-0.5 leading-relaxed"></p>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
          <button
            type="button"
            onclick="closeRdTaskModal()"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
    const RD_TASK_DIVISION_NAMES = {
      ORD: 'Office of the Regional Director (ORD)',
      ROD: 'Regulatory and Operations Division (ROD)',
      FASD: 'Financial and Administrative Services Division (FASD)'
    };

    const RD_DEMO_TASKS = [
      {
        id: 1,
        title: 'Q4 Obligation & Cash Disbursement Summary',
        description: 'Consolidate fourth-quarter fund obligations, disbursement vouchers, and budget utilization figures across regional accounts.',
        assignee: 'Clarissa M. Mendoza',
        division: 'FASD',
        priority: 'High',
        startDate: 'Dec 02, 2026',
        dueDate: 'Dec 18, 2026',
        status: 'In Progress',
        progress: 75,
        remarks: 'Accounting schedules reconciled; awaiting final review of year-end adjustment entries.'
      },
      {
        id: 2,
        title: 'Negros Oriental TVI Scholarship Billing Validation',
        description: 'Verify training provider billing documents, attendance logs, and scholarship rosters for Negros Oriental TVIs.',
        assignee: 'Juan Miguel Dela Cruz',
        division: 'ROD',
        priority: 'High',
        startDate: 'Dec 05, 2026',
        dueDate: 'Dec 19, 2026',
        status: 'Pending',
        progress: 20,
        remarks: 'Initial billing packets received from provincial focal unit; validation checklist prepared.'
      },
      {
        id: 3,
        title: 'ISO 9001:2015 Internal Quality Audit Consolidated Report',
        description: 'Compile audit observations, process compliance ratings, and corrective action items from the regional internal audit.',
        assignee: 'Engr. Maria Lourdes Santos',
        division: 'ORD',
        priority: 'Medium',
        startDate: 'Dec 03, 2026',
        dueDate: 'Dec 21, 2026',
        status: 'In Progress',
        progress: 60,
        remarks: 'ORD and FASD audit notes logged; ROD process notes scheduled for afternoon compilation.'
      },
      {
        id: 4,
        title: 'Year-End ICT & Property Inventory Reconciliation',
        description: 'Conduct physical verification and registry matching for regional IT equipment and office property custodianships.',
        assignee: 'Ana Patricia Reyes',
        division: 'FASD',
        priority: 'Low',
        startDate: 'Dec 07, 2026',
        dueDate: 'Dec 28, 2026',
        status: 'In Progress',
        progress: 45,
        remarks: 'Barcoded equipment tags verified on the ground floor; second-floor inventory ongoing.'
      },
      {
        id: 5,
        title: 'Competency Assessors Calibration Attendance & Roster',
        description: 'Finalize participant attendance records and calibration certificates for the regional competency assessors workshop.',
        assignee: 'Rowena S. Magbanua',
        division: 'ROD',
        priority: 'Medium',
        startDate: 'Dec 01, 2026',
        dueDate: 'Dec 11, 2026',
        status: 'Completed',
        progress: 100,
        remarks: 'Completed ahead of schedule and filed with ROD records.'
      },
      {
        id: 6,
        title: 'Regional Office Memorandum Log & Issuance Index',
        description: 'Standardize reference numbering and indexing for regional memoranda and travel orders issued in Q4.',
        assignee: 'Roberto G. Villanueva',
        division: 'ORD',
        priority: 'Low',
        startDate: 'Dec 04, 2026',
        dueDate: 'Dec 10, 2026',
        status: 'Completed',
        progress: 100,
        remarks: 'All Q4 regional memoranda indexed and archived.'
      },
      {
        id: 7,
        title: 'Monthly Staff Attendance & Leave Summary Compilation',
        description: 'Compile daily time record summaries, tardiness logs, and approved leave entries for regional personnel.',
        assignee: 'Carlos Eduardo Lim',
        division: 'FASD',
        priority: 'High',
        startDate: 'Dec 08, 2026',
        dueDate: 'Dec 17, 2026',
        status: 'In Progress',
        progress: 80,
        remarks: 'DTR logs consolidated for 64 of 68 staff; pending final leave updates.'
      },
      {
        id: 8,
        title: 'Data Privacy Compliance Briefing Materials',
        description: 'Prepare reference slides and compliance reminders on personal data handling for division focal persons.',
        assignee: 'Roberto G. Villanueva',
        division: 'ORD',
        priority: 'Medium',
        startDate: 'Dec 09, 2026',
        dueDate: 'Dec 22, 2026',
        status: 'Pending',
        progress: 15,
        remarks: 'Draft outline prepared for ORD review.'
      },
      {
        id: 9,
        title: 'FY 2027 Provincial Target Alignment Matrix',
        description: 'Summarize draft training and assessment targets submitted by provincial offices for regional review.',
        assignee: 'Juan Miguel Dela Cruz',
        division: 'ROD',
        priority: 'High',
        startDate: 'Dec 01, 2026',
        dueDate: 'Dec 09, 2026',
        status: 'Completed',
        progress: 100,
        remarks: 'Submitted and presented during the year-end planning session.'
      },
      {
        id: 10,
        title: 'Utility & Fuel Expense Liquidation Check',
        description: 'Review electricity, telecommunications, and official vehicle fuel liquidations for November and early December.',
        assignee: 'Ana Patricia Reyes',
        division: 'FASD',
        priority: 'Medium',
        startDate: 'Dec 02, 2026',
        dueDate: 'Dec 12, 2026',
        status: 'Completed',
        progress: 100,
        remarks: 'Liquidation reports cleared and attached to monthly summary.'
      },
      {
        id: 11,
        title: 'TVI Accreditation Folder Completeness Audit',
        description: 'Check documentary completeness of newly submitted TVI program registration and accreditation folders.',
        assignee: 'Rowena S. Magbanua',
        division: 'ROD',
        priority: 'Medium',
        startDate: 'Dec 10, 2026',
        dueDate: 'Dec 23, 2026',
        status: 'Pending',
        progress: 10,
        remarks: ''
      },
      {
        id: 12,
        title: 'Year-End Division Accomplishment Highlights',
        description: 'Synthesize key regional milestones across ORD, ROD, and FASD for the annual office report.',
        assignee: 'Engr. Maria Lourdes Santos',
        division: 'ORD',
        priority: 'Low',
        startDate: 'Dec 11, 2026',
        dueDate: 'Dec 29, 2026',
        status: 'In Progress',
        progress: 50,
        remarks: 'Key milestones gathered; narrative drafting in progress.'
      }
    ];

    const RD_TASKS_PER_PAGE = 6;
    let rdFilteredTasks = [...RD_DEMO_TASKS];
    let rdCurrentPage = 1;

    function getRdPriorityBadge(priority) {
      switch (priority) {
        case 'High':
          return 'bg-rose-50 text-rose-700 border-rose-200';
        case 'Medium':
          return 'bg-amber-50 text-amber-800 border-amber-200';
        case 'Low':
        default:
          return 'bg-slate-100 text-slate-700 border-slate-200';
      }
    }

    function getRdStatusBadge(status) {
      switch (status) {
        case 'Completed':
          return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 'In Progress':
          return 'bg-blue-50 text-[#0041A5] border-blue-200';
        case 'Pending':
        default:
          return 'bg-amber-100 text-amber-800 border-amber-200';
      }
    }

    function getRdProgressBarColor(status) {
      switch (status) {
        case 'Completed':
          return 'bg-emerald-600';
        case 'In Progress':
          return 'bg-[#0041A5]';
        case 'Pending':
        default:
          return 'bg-[#F59E0B]';
      }
    }

    function escapeRdTaskHtml(val) {
      return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function applyRdTaskFilters() {
      const query = (document.getElementById('rdTaskSearch')?.value || '').trim().toLowerCase();
      const status = document.getElementById('rdTaskStatusFilter')?.value || '';
      const priority = document.getElementById('rdTaskPriorityFilter')?.value || '';
      const division = document.getElementById('rdTaskDivisionFilter')?.value || '';

      rdFilteredTasks = RD_DEMO_TASKS.filter((task) => {
        const matchesQuery =
          !query ||
          task.title.toLowerCase().includes(query) ||
          task.assignee.toLowerCase().includes(query);
        const matchesStatus = !status || task.status === status;
        const matchesPriority = !priority || task.priority === priority;
        const matchesDivision = !division || task.division === division;
        return matchesQuery && matchesStatus && matchesPriority && matchesDivision;
      });

      rdCurrentPage = 1;
      renderRdTasksTable();
    }

    function resetRdTaskFilters() {
      document.getElementById('rdTaskSearch').value = '';
      document.getElementById('rdTaskStatusFilter').value = '';
      document.getElementById('rdTaskPriorityFilter').value = '';
      document.getElementById('rdTaskDivisionFilter').value = '';
      applyRdTaskFilters();
    }

    function changeRdTaskPage(page) {
      const totalPages = Math.max(1, Math.ceil(rdFilteredTasks.length / RD_TASKS_PER_PAGE));
      if (page < 1 || page > totalPages) return;
      rdCurrentPage = page;
      renderRdTasksTable();
    }

    function renderRdTasksTable() {
      const tbody = document.getElementById('rdTaskTableBody');
      const resultBadge = document.getElementById('rdTaskResultBadge');
      const pageInfo = document.getElementById('rdTaskPaginationInfo');
      const pageNumbersEl = document.getElementById('rdTaskPageNumbers');
      const prevBtn = document.getElementById('rdTaskPrevBtn');
      const nextBtn = document.getElementById('rdTaskNextBtn');

      const totalItems = rdFilteredTasks.length;
      const totalPages = Math.max(1, Math.ceil(totalItems / RD_TASKS_PER_PAGE));
      if (rdCurrentPage > totalPages) rdCurrentPage = totalPages;

      const startIdx = (rdCurrentPage - 1) * RD_TASKS_PER_PAGE;
      const pageItems = rdFilteredTasks.slice(startIdx, startIdx + RD_TASKS_PER_PAGE);

      resultBadge.textContent = `Showing ${totalItems} ${totalItems === 1 ? 'task' : 'tasks'}`;

      if (totalItems === 0) {
        pageInfo.textContent = 'Page 0 of 0';
        prevBtn.disabled = true;
        nextBtn.disabled = true;
        pageNumbersEl.innerHTML = '';
        tbody.innerHTML = `
          <tr>
            <td colspan="8" class="py-8 px-4 text-center text-[#64748B]">
              No demonstration tasks match the selected search or filter criteria.
            </td>
          </tr>
        `;
        if (window.lucide) lucide.createIcons();
        return;
      }

      const showStart = startIdx + 1;
      const showEnd = Math.min(startIdx + RD_TASKS_PER_PAGE, totalItems);
      pageInfo.textContent = `Showing ${showStart}–${showEnd} of ${totalItems} • Page ${rdCurrentPage} of ${totalPages}`;

      prevBtn.disabled = rdCurrentPage <= 1;
      nextBtn.disabled = rdCurrentPage >= totalPages;

      let pageBtnsHtml = '';
      for (let p = 1; p <= totalPages; p++) {
        const isActive = p === rdCurrentPage;
        pageBtnsHtml += `
          <button
            type="button"
            onclick="changeRdTaskPage(${p})"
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
      pageNumbersEl.innerHTML = pageBtnsHtml;

      tbody.innerHTML = pageItems
        .map((task) => {
          const priorityClass = getRdPriorityBadge(task.priority);
          const statusClass = getRdStatusBadge(task.status);
          const barColor = getRdProgressBarColor(task.status);

          return `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B]">${escapeRdTaskHtml(task.title)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeRdTaskHtml(task.assignee)}</td>
              <td class="py-3 px-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#0B2A5B] border border-slate-200">
                  ${escapeRdTaskHtml(task.division)}
                </span>
              </td>
              <td class="py-3 px-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border ${priorityClass}">
                  ${escapeRdTaskHtml(task.priority)}
                </span>
              </td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeRdTaskHtml(task.dueDate)}</td>
              <td class="py-3 px-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border ${statusClass}">
                  ${escapeRdTaskHtml(task.status)}
                </span>
              </td>
              <td class="py-3 px-4 whitespace-nowrap min-w-[125px]">
                <div class="flex items-center gap-2">
                  <div class="w-16 h-1.5 bg-slate-100 rounded-full overflow-hidden shrink-0">
                    <div class="h-full ${barColor} rounded-full" style="width: ${Number(task.progress)}%"></div>
                  </div>
                  <span class="text-[11px] font-semibold text-[#1E293B] tabular-nums">${Number(task.progress)}%</span>
                </div>
              </td>
              <td class="py-3 px-4 text-right whitespace-nowrap">
                <button
                  type="button"
                  onclick="openRdTaskModal(${task.id})"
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

    function openRdTaskModal(taskId) {
      const task = RD_DEMO_TASKS.find((item) => item.id === Number(taskId));
      if (!task) return;

      const statusClass = getRdStatusBadge(task.status);
      const priorityClass = getRdPriorityBadge(task.priority);
      const barColor = getRdProgressBarColor(task.status);

      document.getElementById('rd-task-modal-title').textContent = task.title;
      document.getElementById('rdModalTaskDescription').textContent = task.description;
      document.getElementById('rdModalTaskAssignee').textContent = task.assignee;
      document.getElementById('rdModalTaskDivisionFull').textContent =
        RD_TASK_DIVISION_NAMES[task.division] || task.division;
      document.getElementById('rdModalTaskStartDate').textContent = task.startDate;
      document.getElementById('rdModalTaskDueDate').textContent = task.dueDate;
      document.getElementById('rdModalTaskPriorityText').textContent = task.priority;
      document.getElementById('rdModalTaskStatusText').textContent = task.status;

      const statusBadge = document.getElementById('rdModalTaskStatusBadge');
      statusBadge.textContent = task.status;
      statusBadge.className = `inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border ${statusClass}`;

      const priorityBadge = document.getElementById('rdModalTaskPriorityBadge');
      priorityBadge.textContent = task.priority;
      priorityBadge.className = `inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border ${priorityClass}`;

      document.getElementById('rdModalTaskDivisionBadge').textContent = task.division;

      const progressVal = Number(task.progress) || 0;
      document.getElementById('rdModalTaskProgressText').textContent = `${progressVal}%`;
      const progressBar = document.getElementById('rdModalTaskProgressBar');
      progressBar.className = `h-full ${barColor} rounded-full transition-all duration-300`;
      progressBar.style.width = `${progressVal}%`;

      const remarksWrapper = document.getElementById('rdModalTaskRemarksWrapper');
      const remarksEl = document.getElementById('rdModalTaskRemarks');
      if (task.remarks && task.remarks.trim() !== '') {
        remarksWrapper.classList.remove('hidden');
        remarksEl.textContent = task.remarks;
      } else {
        remarksWrapper.classList.add('hidden');
        remarksEl.textContent = '';
      }

      const modal = document.getElementById('rdTaskDetailsModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
    }

    function closeRdTaskModal() {
      const modal = document.getElementById('rdTaskDetailsModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeRdTaskModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      renderRdTasksTable();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection