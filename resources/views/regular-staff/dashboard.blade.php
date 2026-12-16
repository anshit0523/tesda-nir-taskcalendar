@extends('layouts.main')

@section('title', 'Staff Dashboard')
@section('breadcrumb', 'Dashboard')
@section('page_title', 'Staff Dashboard')

@section('content')
  <style>
    .rs-dash-page {
      font-family: 'Frutiger', sans-serif;
    }

    .rs-dash-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .rs-dash-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .rs-dash-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .rs-dash-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div id="rsDashRoot" class="rs-dash-page space-y-5 text-[#1E293B] overflow-x-hidden">
    {{-- =================================================================== --}}
    {{-- 1. PAGE HEADER                                                      --}}
    {{-- =================================================================== --}}
    <header class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Staff Dashboard</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Personal Workspace &bull; Demonstration Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Welcome to your personal workspace. Monitor your assigned tasks, attendance, leave requests, and upcoming activities.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
          <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-md inline-flex items-center gap-2 text-xs font-semibold text-[#0B2A5B]">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span id="rsDashCurrentDate">Wednesday, December 16, 2026</span>
          </div>

          <button
            type="button"
            data-action="refresh-dashboard"
            class="px-3 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
            <span>Refresh</span>
          </button>
        </div>
      </div>
    </header>

    {{-- =================================================================== --}}
    {{-- 2. PERSONAL SUMMARY KPI CARDS                                       --}}
    {{-- =================================================================== --}}
    <section aria-label="Personal Summary" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#F59E0B] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">My Pending Tasks</p>
          <p id="rsDashPendingTasksCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-amber-800 font-medium mt-0.5">Awaiting start or schedule</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
          <i data-lucide="clock" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#0041A5] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Tasks In Progress</p>
          <p id="rsDashInProgressTasksCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-[#0041A5] font-medium mt-0.5">Actively being worked on</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-blue-50 border border-blue-200 text-[#0041A5] flex items-center justify-center shrink-0">
          <i data-lucide="loader" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-emerald-600 p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Completed Tasks</p>
          <p id="rsDashCompletedTasksCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-emerald-700 font-medium mt-0.5">Finished assignments</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#0B2A5B] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Pending Leave Requests</p>
          <p id="rsDashPendingLeaveCount" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-[#475569] font-medium mt-0.5">Submitted for review</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 text-[#0B2A5B] flex items-center justify-center shrink-0">
          <i data-lucide="calendar-off" class="w-5 h-5"></i>
        </div>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 3. MAIN WORKSPACE GRID (8-COL PRIMARY / 4-COL CONTEXTUAL)           --}}
    {{-- =================================================================== --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
      {{-- Left Column: Primary Work Tables --}}
      <div class="xl:col-span-8 space-y-5">
        {{-- My Tasks --}}
        <section class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
          <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <i data-lucide="clipboard-list" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">My Tasks</h2>
            </div>
            <a
              href="{{ route('regular-staff.tasks.index') }}"
              class="text-xs font-semibold text-[#0041A5] hover:text-[#0B2A5B] inline-flex items-center gap-1 transition"
            >
              <span>View All Tasks</span>
              <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>

          <div class="overflow-x-auto rs-dash-scroll">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                  <th class="py-3 px-4">Task Title</th>
                  <th class="py-3 px-4">Priority</th>
                  <th class="py-3 px-4">Due Date</th>
                  <th class="py-3 px-4">Assignment Status</th>
                  <th class="py-3 px-4 text-right">Actions</th>
                </tr>
              </thead>
              <tbody id="rsDashTasksTableBody" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>
        </section>

        {{-- Upcoming Activities --}}
        <section class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
          <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <i data-lucide="calendar" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">Upcoming Activities</h2>
            </div>
            <a
              href="{{ route('regular-staff.calendar.index') }}"
              class="text-xs font-semibold text-[#0041A5] hover:text-[#0B2A5B] inline-flex items-center gap-1 transition"
            >
              <span>View Calendar</span>
              <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>

          <div class="overflow-x-auto rs-dash-scroll">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                  <th class="py-3 px-4">Event Title</th>
                  <th class="py-3 px-4">Event Type</th>
                  <th class="py-3 px-4">Event Date</th>
                  <th class="py-3 px-4">Start Time</th>
                  <th class="py-3 px-4">Venue</th>
                </tr>
              </thead>
              <tbody id="rsDashActivitiesTableBody" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>
        </section>

        {{-- My Leave Requests --}}
        <section class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
          <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <i data-lucide="calendar-off" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">My Leave Requests</h2>
            </div>
            <a
              href="{{ route('regular-staff.leave.index') }}"
              class="text-xs font-semibold text-[#0041A5] hover:text-[#0B2A5B] inline-flex items-center gap-1 transition"
            >
              <span>View All Leave Requests</span>
              <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>

          <div class="overflow-x-auto rs-dash-scroll">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                  <th class="py-3 px-4">Leave Type</th>
                  <th class="py-3 px-4">Inclusive Dates</th>
                  <th class="py-3 px-4">Number of Days</th>
                  <th class="py-3 px-4">Date Filed</th>
                  <th class="py-3 px-4">Request Status</th>
                </tr>
              </thead>
              <tbody id="rsDashLeaveTableBody" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>
        </section>
      </div>

      {{-- Right Column: Attendance, Quick Access & Notifications --}}
      <aside class="xl:col-span-4 space-y-5">
        {{-- Today's Attendance --}}
        <section class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
          <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <i data-lucide="clock" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">Today's Attendance</h2>
            </div>
            <a
              href="{{ route('regular-staff.attendance.index') }}"
              class="text-xs font-semibold text-[#0041A5] hover:text-[#0B2A5B] inline-flex items-center gap-1 transition"
            >
              <span>View Attendance</span>
              <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>

          <div id="rsDashAttendanceCardBody" class="p-4 sm:p-5 space-y-4"></div>
        </section>

        {{-- Quick Access --}}
        <section class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
          <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center gap-2">
            <i data-lucide="compass" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Quick Access</h2>
          </div>

          @php
            $quickLinks = [
                ['route' => 'regular-staff.tasks.index', 'icon' => 'clipboard-list', 'label' => 'My Tasks'],
                ['route' => 'regular-staff.calendar.index', 'icon' => 'calendar', 'label' => 'Calendar'],
                ['route' => 'regular-staff.attendance.index', 'icon' => 'clock', 'label' => 'My Attendance'],
                ['route' => 'regular-staff.leave.index', 'icon' => 'calendar-off', 'label' => 'My Leave Requests'],
                ['route' => 'regular-staff.notifications.index', 'icon' => 'bell', 'label' => 'My Notifications'],
                ['route' => 'regular-staff.profile.index', 'icon' => 'user-circle', 'label' => 'My Profile'],
            ];
          @endphp

          <div class="p-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-1 2xl:grid-cols-2 gap-2.5 text-xs">
            @foreach ($quickLinks as $link)
              <a
                href="{{ route($link['route']) }}"
                class="p-3 rounded-lg border border-slate-200 hover:border-[#0041A5] bg-slate-50/60 hover:bg-blue-50/40 transition flex items-center gap-2.5 font-semibold text-[#0B2A5B]"
              >
                <i data-lucide="{{ $link['icon'] }}" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
                <span>{{ $link['label'] }}</span>
              </a>
            @endforeach
          </div>
        </section>

        {{-- Recent Notifications --}}
        <section class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
          <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <i data-lucide="bell" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">Recent Notifications</h2>
            </div>
            <a
              href="{{ route('regular-staff.notifications.index') }}"
              class="text-xs font-semibold text-[#0041A5] hover:text-[#0B2A5B] inline-flex items-center gap-1 transition"
            >
              <span>View All</span>
              <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>

          <div id="rsDashNotificationsList" class="p-4 space-y-2.5"></div>
        </section>
      </aside>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 4. TASK DETAILS MODAL                                                 --}}
  {{-- ===================================================================== --}}
  <div id="rsDashTaskModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rsDashTaskModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="rsDashTaskModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Task Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Assigned task details for your personal workload.</p>
          </div>
          <button
            type="button"
            data-action="close-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Task Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto rs-dash-scroll">
          <div class="flex items-start justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Task Title</p>
              <p id="rsDashDetailTaskTitle" class="text-sm font-bold text-[#0B2A5B] mt-0.5"></p>
            </div>
            <span id="rsDashDetailTaskStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border shrink-0"></span>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Task Notes</p>
            <p id="rsDashDetailTaskNotes" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Priority</p>
              <p id="rsDashDetailTaskPriority" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Due Date</p>
              <p id="rsDashDetailTaskDueDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Assignment Status</p>
              <p id="rsDashDetailTaskStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-2">
          <a
            href="{{ route('regular-staff.tasks.index') }}"
            class="text-xs font-semibold text-[#0041A5] hover:underline"
          >
            Open in My Tasks
          </a>
          <button
            type="button"
            data-action="close-modal"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 5. TOAST NOTIFICATION CONTAINER                                       --}}
  {{-- ===================================================================== --}}
  <div id="rsDashToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    (function () {
      'use strict';

      /* -------------------------------------------------------------------
       * 1. STATE & SAMPLE DATA
       * ------------------------------------------------------------------- */
      const STATE = {
        referenceDate: '2026-12-16',
        summaryCounts: {
          pendingTasks: 2,
          inProgressTasks: 2,
          completedTasks: 5,
          pendingLeave: 1,
        },
        tasks: [
          {
            id: 'TSK-201',
            title: 'Compile Monthly Activity Accomplishment Summary',
            priority: 'High',
            dueDate: '2026-12-18',
            status: 'In Progress',
            notes: 'Consolidate personal weekly task updates and attach supporting document references for submission.',
          },
          {
            id: 'TSK-202',
            title: 'Verify Digitized File Indexing Checklist',
            priority: 'Medium',
            dueDate: '2026-12-19',
            status: 'Pending',
            notes: 'Check file naming consistency and folder structure on assigned document batches.',
          },
          {
            id: 'TSK-203',
            title: 'Prepare Year-End Workspace Inventory Sheet',
            priority: 'Low',
            dueDate: '2026-12-22',
            status: 'Pending',
            notes: 'List assigned office equipment and stationery items for routine year-end verification.',
          },
          {
            id: 'TSK-204',
            title: 'Update Training Session Attendance Log',
            priority: 'Medium',
            dueDate: '2026-12-17',
            status: 'In Progress',
            notes: 'Record participant sign-in sheets from the recent internal briefing.',
          },
          {
            id: 'TSK-205',
            title: 'Submit Daily Time Record Supporting Forms',
            priority: 'High',
            dueDate: '2026-12-10',
            status: 'Completed',
            notes: 'Submitted signed attachments ahead of the scheduled cutoff.',
          },
        ],
        todayAttendance: {
          attendanceDate: '2026-12-16',
          timeIn: '07:51 AM',
          timeOut: '05:03 PM',
          totalWorkingHours: '8.0 hrs',
          status: 'Present',
        },
        upcomingActivities: [
          {
            title: 'Year-End Personnel Coordination Meeting',
            eventType: 'Meeting',
            eventDate: '2026-12-16',
            startTime: '09:00 AM',
            venue: 'TESDA NIR Regional Conference Room',
          },
          {
            title: 'Records Digitization & File Indexing Session',
            eventType: 'Training',
            eventDate: '2026-12-16',
            startTime: '01:30 PM',
            venue: 'Regional ICT & Records Room',
          },
          {
            title: 'Regional Staff Orientation on Service Standards',
            eventType: 'Seminar',
            eventDate: '2026-12-18',
            startTime: '09:00 AM',
            venue: 'TESDA NIR Regional Conference Room',
          },
          {
            title: 'Year-End Office Clean-Up & Inventory Check',
            eventType: 'Other',
            eventDate: '2026-12-28',
            startTime: '01:00 PM',
            venue: 'TESDA NIR Regional Office',
          },
        ],
        leaveRequests: [
          {
            leaveType: 'Vacation Leave',
            inclusiveDates: 'Dec 21, 2026 – Dec 23, 2026',
            days: 3,
            dateFiled: '2026-12-16',
            status: 'Pending',
          },
          {
            leaveType: 'Sick Leave',
            inclusiveDates: 'Dec 03, 2026',
            days: 1,
            dateFiled: '2026-12-03',
            status: 'Approved',
          },
          {
            leaveType: 'Special Privilege Leave',
            inclusiveDates: 'Nov 13, 2026',
            days: 1,
            dateFiled: '2026-11-06',
            status: 'Rejected',
          },
        ],
        notifications: [
          {
            id: 'NTF-11',
            title: 'New task assigned to your list',
            message: 'You were assigned "Verify Digitized File Indexing Checklist" due Dec 19, 2026.',
            dateTime: 'Dec 16, 2026 • 02:15 PM',
            isRead: false,
          },
          {
            id: 'NTF-12',
            title: 'Today’s attendance recorded',
            message: 'Your Time In (07:51 AM) and Time Out (05:03 PM) for Dec 16, 2026 are marked Present.',
            dateTime: 'Dec 16, 2026 • 05:05 PM',
            isRead: false,
          },
          {
            id: 'NTF-13',
            title: 'Leave request status update',
            message: 'Your Vacation Leave request for Dec 21–23, 2026 is currently Pending review.',
            dateTime: 'Dec 16, 2026 • 10:20 AM',
            isRead: true,
          },
        ],
      };

      /* -------------------------------------------------------------------
       * 2. STYLE MAPS & FORMATTING HELPERS
       * ------------------------------------------------------------------- */
      const BADGE_STYLES = {
        Completed: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        Present: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        Approved: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'In Progress': 'bg-blue-50 text-[#0041A5] border-blue-200',
        'On Leave': 'bg-blue-50 text-[#0041A5] border-blue-200',
        Pending: 'bg-amber-50 text-amber-800 border-amber-200',
        Late: 'bg-amber-50 text-amber-800 border-amber-200',
        Absent: 'bg-rose-50 text-rose-700 border-rose-200',
        Rejected: 'bg-rose-50 text-rose-700 border-rose-200',
      };

      const PRIORITY_STYLES = {
        High: 'text-rose-700 font-semibold',
        Medium: 'text-[#0041A5] font-semibold',
        Low: 'text-[#64748B] font-medium',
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
        renderBadge(label) {
          const classes = BADGE_STYLES[label] || BADGE_STYLES.Pending;
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${classes}">${this.escapeHtml(label)}</span>`;
        },
        refreshIcons() {
          if (window.lucide) window.lucide.createIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 3. SECTION RENDERERS
       * ------------------------------------------------------------------- */
      const Renderer = {
        headerAndSummary() {
          const dateEl = document.getElementById('rsDashCurrentDate');
          if (dateEl) dateEl.textContent = Utils.formatLongDate(STATE.referenceDate);

          const map = {
            rsDashPendingTasksCount: STATE.summaryCounts.pendingTasks,
            rsDashInProgressTasksCount: STATE.summaryCounts.inProgressTasks,
            rsDashCompletedTasksCount: STATE.summaryCounts.completedTasks,
            rsDashPendingLeaveCount: STATE.summaryCounts.pendingLeave,
          };

          Object.entries(map).forEach(([id, value]) => {
            const el = document.getElementById(id);
            if (el) el.textContent = String(value);
          });
        },

        tasksTable() {
          const tbody = document.getElementById('rsDashTasksTableBody');
          if (!tbody) return;

          if (!STATE.tasks.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="py-8 px-4 text-center text-xs text-[#64748B]">No tasks currently assigned.</td></tr>';
            return;
          }

          tbody.innerHTML = STATE.tasks.map((task) => `
            <tr class="hover:bg-slate-50/70">
              <td class="py-3 px-4 font-semibold text-[#1E293B]">${Utils.escapeHtml(task.title)}</td>
              <td class="py-3 px-4 whitespace-nowrap ${PRIORITY_STYLES[task.priority] || PRIORITY_STYLES.Low}">${Utils.escapeHtml(task.priority)}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(task.dueDate))}</td>
              <td class="py-3 px-4 whitespace-nowrap">${Utils.renderBadge(task.status)}</td>
              <td class="py-3 px-4 text-right whitespace-nowrap">
                <button
                  type="button"
                  data-action="open-task"
                  data-task-id="${Utils.escapeHtml(task.id)}"
                  class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0041A5] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="eye" class="w-3 h-3"></i>
                  <span>View Details</span>
                </button>
              </td>
            </tr>
          `).join('');
        },

        attendanceCard() {
          const container = document.getElementById('rsDashAttendanceCardBody');
          if (!container) return;

          const att = STATE.todayAttendance;
          container.innerHTML = `
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
              <div>
                <p class="text-[11px] text-[#64748B]">Attendance Date</p>
                <p class="text-xs font-bold text-[#0B2A5B] mt-0.5">${Utils.escapeHtml(Utils.formatLongDate(att.attendanceDate))}</p>
              </div>
              ${Utils.renderBadge(att.status)}
            </div>

            <div class="grid grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80 text-xs">
              <div>
                <p class="text-[11px] text-[#64748B]">Time In</p>
                <p class="font-bold text-[#1E293B] mt-0.5 tabular-nums">${Utils.escapeHtml(att.timeIn)}</p>
              </div>
              <div>
                <p class="text-[11px] text-[#64748B]">Time Out</p>
                <p class="font-bold text-[#1E293B] mt-0.5 tabular-nums">${Utils.escapeHtml(att.timeOut)}</p>
              </div>
              <div>
                <p class="text-[11px] text-[#64748B]">Total Working Hours</p>
                <p class="font-bold text-[#0041A5] mt-0.5 tabular-nums">${Utils.escapeHtml(att.totalWorkingHours)}</p>
              </div>
              <div>
                <p class="text-[11px] text-[#64748B]">Attendance Status</p>
                <p class="font-semibold text-[#1E293B] mt-0.5">${Utils.escapeHtml(att.status)}</p>
              </div>
            </div>
          `;
        },

        activitiesTable() {
          const tbody = document.getElementById('rsDashActivitiesTableBody');
          if (!tbody) return;

          if (!STATE.upcomingActivities.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="py-8 px-4 text-center text-xs text-[#64748B]">No upcoming activities scheduled.</td></tr>';
            return;
          }

          tbody.innerHTML = STATE.upcomingActivities.map((ev) => `
            <tr class="hover:bg-slate-50/70">
              <td class="py-3 px-4 font-semibold text-[#1E293B]">${Utils.escapeHtml(ev.title)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${Utils.escapeHtml(ev.eventType)}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(ev.eventDate))}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${Utils.escapeHtml(ev.startTime)}</td>
              <td class="py-3 px-4 text-[#475569]">${Utils.escapeHtml(ev.venue)}</td>
            </tr>
          `).join('');
        },

        leaveTable() {
          const tbody = document.getElementById('rsDashLeaveTableBody');
          if (!tbody) return;

          if (!STATE.leaveRequests.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="py-8 px-4 text-center text-xs text-[#64748B]">No leave requests filed.</td></tr>';
            return;
          }

          tbody.innerHTML = STATE.leaveRequests.map((lv) => `
            <tr class="hover:bg-slate-50/70">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${Utils.escapeHtml(lv.leaveType)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${Utils.escapeHtml(lv.inclusiveDates)}</td>
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap tabular-nums">${Utils.escapeHtml(String(lv.days))} ${lv.days === 1 ? 'day' : 'days'}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(lv.dateFiled))}</td>
              <td class="py-3 px-4 whitespace-nowrap">${Utils.renderBadge(lv.status)}</td>
            </tr>
          `).join('');
        },

        notificationsList() {
          const container = document.getElementById('rsDashNotificationsList');
          if (!container) return;

          if (!STATE.notifications.length) {
            container.innerHTML = '<p class="py-6 text-center text-xs text-[#64748B]">No recent notifications.</p>';
            return;
          }

          container.innerHTML = STATE.notifications.map((n) => {
            const rowClass = n.isRead
              ? 'bg-white border-slate-200'
              : 'bg-blue-50/45 border-blue-200 border-l-4 border-l-[#0041A5]';

            const statusBadge = n.isRead
              ? '<span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-[#64748B]">Read</span>'
              : '<span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-100 text-[#0041A5]">Unread</span>';

            return `
              <div class="p-3 rounded-lg border ${rowClass} space-y-1">
                <div class="flex items-center justify-between gap-2">
                  <p class="text-xs font-bold text-[#0B2A5B]">${Utils.escapeHtml(n.title)}</p>
                  ${statusBadge}
                </div>
                <p class="text-xs text-[#475569] leading-relaxed">${Utils.escapeHtml(n.message)}</p>
                <p class="text-[11px] text-[#64748B] tabular-nums">${Utils.escapeHtml(n.dateTime)}</p>
              </div>
            `;
          }).join('');
        },

        all() {
          this.headerAndSummary();
          this.tasksTable();
          this.attendanceCard();
          this.activitiesTable();
          this.leaveTable();
          this.notificationsList();
          Utils.refreshIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 4. MODAL & TOAST CONTROLLERS
       * ------------------------------------------------------------------- */
      const Modal = {
        openTask(taskId) {
          const task = STATE.tasks.find((t) => t.id === taskId);
          if (!task) return;

          document.getElementById('rsDashDetailTaskTitle').textContent = task.title;
          document.getElementById('rsDashDetailTaskNotes').textContent = task.notes || 'No additional notes provided.';
          document.getElementById('rsDashDetailTaskPriority').textContent = task.priority;
          document.getElementById('rsDashDetailTaskDueDate').textContent = Utils.formatLongDate(task.dueDate);
          document.getElementById('rsDashDetailTaskStatusText').textContent = task.status;

          const badge = document.getElementById('rsDashDetailTaskStatusBadge');
          if (badge) {
            const classes = BADGE_STYLES[task.status] || BADGE_STYLES.Pending;
            badge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border shrink-0 ${classes}`;
            badge.textContent = task.status;
          }

          const modal = document.getElementById('rsDashTaskModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          const modal = document.getElementById('rsDashTaskModal');
          if (modal) modal.classList.add('hidden');
          document.body.classList.remove('overflow-hidden');
        },
      };

      function showToast(message, type = 'info') {
        const container = document.getElementById('rsDashToastContainer');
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
       * 5. EVENT BINDINGS & INITIALIZATION
       * ------------------------------------------------------------------- */
      document.addEventListener('click', (event) => {
        const actionEl = event.target.closest('[data-action]');
        if (!actionEl) return;

        const action = actionEl.getAttribute('data-action');
        if (action === 'refresh-dashboard') {
          Renderer.all();
          showToast('Staff dashboard refreshed.', 'info');
        } else if (action === 'open-task') {
          Modal.openTask(actionEl.getAttribute('data-task-id'));
        } else if (action === 'close-modal') {
          Modal.close();
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') Modal.close();
      });

      document.addEventListener('DOMContentLoaded', () => {
        Renderer.all();
      });
    })();
  </script>
@endsection