@extends('layouts.main')

@section('title', 'JO / Non-Regular Staff Dashboard')
@section('breadcrumb', 'Dashboard')
@section('page_title', 'Dashboard')

@push('styles')
  <style>
    .jo-dash-page {
      font-family: 'Frutiger', sans-serif;
    }

    .jo-dash-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .jo-dash-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .jo-dash-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .jo-dash-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
@endpush

@section('content')
  <div id="joDashRoot" class="jo-dash-page space-y-5 text-[#1E293B] overflow-x-hidden">
    {{-- =================================================================== --}}
    {{-- 1. DASHBOARD HEADER                                                 --}}
    {{-- =================================================================== --}}
    <header class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 id="joDashGreeting" class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">
              Welcome back, Staff Member
            </h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>JO / Non-Regular Staff &bull; Sample Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Here is an overview of your tasks, attendance, and scheduled activities.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-md inline-flex items-center gap-2 text-xs font-semibold text-[#0B2A5B]">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span id="joDashCurrentDate">Wednesday, December 16, 2026</span>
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
    {{-- 2. SUMMARY CARDS                                                    --}}
    {{-- =================================================================== --}}
    <section aria-label="Dashboard Summary" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#F59E0B] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">My Pending Tasks</p>
          <p id="joSummaryPendingTasks" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-amber-800 font-medium mt-0.5">Not yet started</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
          <i data-lucide="clock" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#0041A5] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">In Progress</p>
          <p id="joSummaryInProgressTasks" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-[#0041A5] font-medium mt-0.5">Active task items</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-blue-50 border border-blue-200 text-[#0041A5] flex items-center justify-center shrink-0">
          <i data-lucide="loader" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-emerald-600 p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Completed Tasks</p>
          <p id="joSummaryCompletedTasks" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-emerald-700 font-medium mt-0.5">Finished assignments</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </div>
      </div>

      <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#0B2A5B] p-4 shadow-xs flex items-center justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Pending Leave Requests</p>
          <p id="joSummaryPendingLeave" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
          <p class="text-[11px] text-[#475569] font-medium mt-0.5">Awaiting review</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 text-[#0B2A5B] flex items-center justify-center shrink-0">
          <i data-lucide="calendar-clock" class="w-5 h-5"></i>
        </div>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 3. MAIN WORKSPACE GRID (MY TASKS + TODAY'S ATTENDANCE & QUICK LINK) --}}
    {{-- =================================================================== --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
      {{-- A. My Tasks --}}
      <section aria-label="My Tasks" class="xl:col-span-7 bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs flex flex-col">
        <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="clipboard-list" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">My Tasks</h2>
          </div>
          <a
            href="{{ route('jo-staff.tasks.index') }}"
            class="text-xs font-semibold text-[#0041A5] hover:text-[#0B2A5B] inline-flex items-center gap-1 transition"
          >
            <span>View All Tasks</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>

        <div class="overflow-x-auto jo-dash-scroll flex-1">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                <th class="py-3 px-4">Task Title</th>
                <th class="py-3 px-4">Priority</th>
                <th class="py-3 px-4">Due Date</th>
                <th class="py-3 px-4">Assignment Status</th>
              </tr>
            </thead>
            <tbody id="joDashTasksBody" class="divide-y divide-slate-100"></tbody>
          </table>
        </div>
      </section>

      {{-- B. Today's Attendance + F. Quick Access --}}
      <div class="xl:col-span-5 space-y-5">
        <section aria-label="Today's Attendance" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
          <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <i data-lucide="clock" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">Today's Attendance</h2>
            </div>
            <a
              href="{{ route('jo-staff.attendance.index') }}"
              class="text-xs font-semibold text-[#0041A5] hover:text-[#0B2A5B] inline-flex items-center gap-1 transition"
            >
              <span>View Attendance</span>
              <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>

          <div id="joDashAttendanceContainer" class="p-4 text-xs"></div>
        </section>

        <section aria-label="Quick Access" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
          <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center gap-2">
            <i data-lucide="compass" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Quick Access</h2>
          </div>

          <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
            <a
              href="{{ route('jo-staff.tasks.index') }}"
              class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/70 hover:bg-blue-50/60 hover:border-[#0041A5] text-[#0B2A5B] font-semibold flex items-center gap-2 transition"
            >
              <i data-lucide="clipboard-check" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
              <span>My Tasks</span>
            </a>

            <a
              href="{{ route('jo-staff.calendar.index') }}"
              class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/70 hover:bg-blue-50/60 hover:border-[#0041A5] text-[#0B2A5B] font-semibold flex items-center gap-2 transition"
            >
              <i data-lucide="calendar" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
              <span>Calendar</span>
            </a>

            <a
              href="{{ route('jo-staff.attendance.index') }}"
              class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/70 hover:bg-blue-50/60 hover:border-[#0041A5] text-[#0B2A5B] font-semibold flex items-center gap-2 transition"
            >
              <i data-lucide="user-check" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
              <span>My Attendance</span>
            </a>

            <a
              href="{{ route('jo-staff.leave.index') }}"
              class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/70 hover:bg-blue-50/60 hover:border-[#0041A5] text-[#0B2A5B] font-semibold flex items-center gap-2 transition"
            >
              <i data-lucide="calendar-off" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
              <span>My Leave Requests</span>
            </a>

            <a
              href="{{ route('jo-staff.notifications.index') }}"
              class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/70 hover:bg-blue-50/60 hover:border-[#0041A5] text-[#0B2A5B] font-semibold flex items-center gap-2 transition"
            >
              <i data-lucide="bell" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
              <span>My Notifications</span>
            </a>

            <a
              href="{{ route('jo-staff.profile.index') }}"
              class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/70 hover:bg-blue-50/60 hover:border-[#0041A5] text-[#0B2A5B] font-semibold flex items-center gap-2 transition"
            >
              <i data-lucide="user-circle" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
              <span>My Profile</span>
            </a>
          </div>
        </section>
      </div>
    </div>

    {{-- =================================================================== --}}
    {{-- 4. UPCOMING ACTIVITIES & MY LEAVE REQUESTS                          --}}
    {{-- =================================================================== --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
      {{-- C. Upcoming Activities --}}
      <section aria-label="Upcoming Activities" class="xl:col-span-6 bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs flex flex-col">
        <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="calendar-range" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Upcoming Activities</h2>
          </div>
          <a
            href="{{ route('jo-staff.calendar.index') }}"
            class="text-xs font-semibold text-[#0041A5] hover:text-[#0B2A5B] inline-flex items-center gap-1 transition"
          >
            <span>View Calendar</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>

        <div class="overflow-x-auto jo-dash-scroll flex-1">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                <th class="py-3 px-4">Event Title</th>
                <th class="py-3 px-4">Date</th>
                <th class="py-3 px-4">Time</th>
                <th class="py-3 px-4">Location</th>
              </tr>
            </thead>
            <tbody id="joDashEventsBody" class="divide-y divide-slate-100"></tbody>
          </table>
        </div>
      </section>

      {{-- D. My Leave Requests --}}
      <section aria-label="My Leave Requests" class="xl:col-span-6 bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs flex flex-col">
        <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="calendar-off" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">My Leave Requests</h2>
          </div>
          <a
            href="{{ route('jo-staff.leave.index') }}"
            class="text-xs font-semibold text-[#0041A5] hover:text-[#0B2A5B] inline-flex items-center gap-1 transition"
          >
            <span>View Leave Requests</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>

        <div class="overflow-x-auto jo-dash-scroll flex-1">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                <th class="py-3 px-4">Leave Type</th>
                <th class="py-3 px-4">Date Filed</th>
                <th class="py-3 px-4">Inclusive Dates</th>
                <th class="py-3 px-4">Request Status</th>
              </tr>
            </thead>
            <tbody id="joDashLeaveBody" class="divide-y divide-slate-100"></tbody>
          </table>
        </div>
      </section>
    </div>

    {{-- =================================================================== --}}
    {{-- 5. E. RECENT NOTIFICATIONS                                          --}}
    {{-- =================================================================== --}}
    <section aria-label="Recent Notifications" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="bell" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Recent Notifications</h2>
        </div>
        <a
          href="{{ route('jo-staff.notifications.index') }}"
          class="text-xs font-semibold text-[#0041A5] hover:text-[#0B2A5B] inline-flex items-center gap-1 transition"
        >
          <span>View All Notifications</span>
          <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
      </div>

      <div id="joDashNotificationsList" class="divide-y divide-slate-100"></div>
    </section>
  </div>

  {{-- ===================================================================== --}}
  {{-- 6. TOAST NOTIFICATION CONTAINER                                       --}}
  {{-- ===================================================================== --}}
  <div id="joDashToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>
@endsection

@push('scripts')
  <script>
    (function () {
      'use strict';

      /* -------------------------------------------------------------------
       * 1. STATE & PERSONAL SAMPLE DATA (JO / NON-REGULAR STAFF)
       * ------------------------------------------------------------------- */
      const STATE = {
        staffName: 'Marco Villanueva',
        referenceDate: '2026-12-16',
        tasks: [
          {
            id: 'TSK-301',
            title: 'Compile Monthly Document Batch Checklist',
            priority: 'High',
            dueDate: '2026-12-17',
            status: 'Pending',
          },
          {
            id: 'TSK-302',
            title: 'Update Training Center Record Entries',
            priority: 'Medium',
            dueDate: '2026-12-18',
            status: 'In Progress',
          },
          {
            id: 'TSK-303',
            title: 'Verify Scanned File Naming Format',
            priority: 'Low',
            dueDate: '2026-12-14',
            status: 'Completed',
          },
          {
            id: 'TSK-304',
            title: 'Prepare Weekly Activity Log Summary',
            priority: 'Medium',
            dueDate: '2026-12-19',
            status: 'Pending',
          },
        ],
        todayAttendance: {
          attendanceDate: '2026-12-16',
          timeIn: '07:56 AM',
          timeOut: '05:01 PM',
          status: 'Present',
        },
        upcomingEvents: [
          {
            id: 'EVT-401',
            title: 'Regional Staff Briefing & Schedule Sync',
            date: '2026-12-17',
            time: '09:00 AM – 10:30 AM',
            location: 'Main Conference Room',
          },
          {
            id: 'EVT-402',
            title: 'Records Digitization Quality Check',
            date: '2026-12-18',
            time: '01:30 PM – 03:30 PM',
            location: 'Records Unit Workspace',
          },
          {
            id: 'EVT-403',
            title: 'Year-End Document Cut-Off Reminder',
            date: '2026-12-21',
            time: '08:30 AM – 09:30 AM',
            location: null,
          },
        ],
        leaveRequests: [
          {
            id: 'LVE-501',
            leaveType: 'Personal Leave',
            dateFiled: '2026-12-14',
            inclusiveDates: 'Dec 22, 2026 – Dec 23, 2026',
            status: 'Pending',
          },
          {
            id: 'LVE-502',
            leaveType: 'Sick Leave',
            dateFiled: '2026-12-02',
            inclusiveDates: 'Dec 02, 2026',
            status: 'Approved',
          },
          {
            id: 'LVE-503',
            leaveType: 'Personal Leave',
            dateFiled: '2026-11-10',
            inclusiveDates: 'Nov 13, 2026',
            status: 'Rejected',
          },
        ],
        notifications: [
          {
            id: 'NTF-601',
            title: 'A new task has been assigned to you.',
            shortMessage: 'Task "Compile Monthly Document Batch Checklist" is due on Dec 17, 2026.',
            dateReceived: 'Dec 16, 2026',
            isRead: false,
          },
          {
            id: 'NTF-602',
            title: 'Upcoming calendar activity scheduled.',
            shortMessage: 'Regional Staff Briefing & Schedule Sync is set for Dec 17, 2026 at 09:00 AM.',
            dateReceived: 'Dec 16, 2026',
            isRead: false,
          },
          {
            id: 'NTF-603',
            title: 'Your leave request is awaiting review.',
            shortMessage: 'Leave request filed on Dec 14, 2026 is currently Pending.',
            dateReceived: 'Dec 14, 2026',
            isRead: true,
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

      const TASK_STATUS_BADGE = {
        Pending: 'bg-amber-50 text-amber-800 border-amber-200',
        'In Progress': 'bg-blue-50 text-[#0041A5] border-blue-200',
        Completed: 'bg-emerald-50 text-emerald-700 border-emerald-200',
      };

      const ATTENDANCE_BADGE = {
        Present: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        Absent: 'bg-rose-50 text-rose-700 border-rose-200',
        Late: 'bg-amber-50 text-amber-800 border-amber-200',
        'On Leave': 'bg-blue-50 text-[#0041A5] border-blue-200',
      };

      const LEAVE_BADGE = {
        Pending: 'bg-amber-50 text-amber-800 border-amber-200',
        Approved: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        Rejected: 'bg-rose-50 text-rose-700 border-rose-200',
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
        renderBadge(map, value, fallbackCls) {
          const cls = map[value] || fallbackCls || 'bg-slate-100 text-[#475569] border-slate-200';
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${cls}">${this.escapeHtml(value)}</span>`;
        },
        refreshIcons() {
          if (window.lucide) window.lucide.createIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 3. RENDERERS
       * ------------------------------------------------------------------- */
      const Renderer = {
        header() {
          const greetingEl = document.getElementById('joDashGreeting');
          if (greetingEl) greetingEl.textContent = `Welcome back, ${STATE.staffName}`;

          const dateEl = document.getElementById('joDashCurrentDate');
          if (dateEl) dateEl.textContent = Utils.formatLongDate(STATE.referenceDate);
        },

        summaryCards() {
          const pendingTasks = STATE.tasks.filter((t) => t.status === 'Pending').length;
          const inProgressTasks = STATE.tasks.filter((t) => t.status === 'In Progress').length;
          const completedTasks = STATE.tasks.filter((t) => t.status === 'Completed').length;
          const pendingLeave = STATE.leaveRequests.filter((l) => l.status === 'Pending').length;

          const setText = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = String(val);
          };

          setText('joSummaryPendingTasks', pendingTasks);
          setText('joSummaryInProgressTasks', inProgressTasks);
          setText('joSummaryCompletedTasks', completedTasks);
          setText('joSummaryPendingLeave', pendingLeave);
        },

        tasksTable() {
          const tbody = document.getElementById('joDashTasksBody');
          if (!tbody) return;

          const items = STATE.tasks.slice(0, 4);
          if (!items.length) {
            tbody.innerHTML = `
              <tr>
                <td colspan="4" class="py-8 px-4 text-center text-xs text-[#64748B]">
                  No assigned tasks available.
                </td>
              </tr>
            `;
            return;
          }

          tbody.innerHTML = items.map((task) => `
            <tr class="hover:bg-slate-50/70">
              <td class="py-3 px-4 font-semibold text-[#1E293B]">${Utils.escapeHtml(task.title)}</td>
              <td class="py-3 px-4 whitespace-nowrap">${Utils.renderBadge(PRIORITY_BADGE, task.priority)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(task.dueDate))}</td>
              <td class="py-3 px-4 whitespace-nowrap">${Utils.renderBadge(TASK_STATUS_BADGE, task.status)}</td>
            </tr>
          `).join('');
        },

        todayAttendance() {
          const container = document.getElementById('joDashAttendanceContainer');
          if (!container) return;

          const att = STATE.todayAttendance;
          if (!att || (!att.timeIn && !att.timeOut && !att.status)) {
            container.innerHTML = `
              <div class="py-6 px-3 text-center space-y-1 bg-slate-50/70 rounded-lg border border-slate-200/80">
                <p class="text-xs font-bold text-[#0B2A5B]">No attendance record available for today</p>
                <p class="text-[11px] text-[#64748B]">Date: ${Utils.escapeHtml(Utils.formatShortDate(STATE.referenceDate))}</p>
              </div>
            `;
            return;
          }

          container.innerHTML = `
            <div class="space-y-3">
              <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                <div>
                  <p class="text-[11px] text-[#64748B]">Attendance Date</p>
                  <p class="text-xs font-bold text-[#0B2A5B] mt-0.5">${Utils.escapeHtml(Utils.formatShortDate(att.attendanceDate || STATE.referenceDate))}</p>
                </div>
                ${att.status ? Utils.renderBadge(ATTENDANCE_BADGE, att.status) : ''}
              </div>

              <div class="grid grid-cols-2 gap-3 bg-slate-50/80 p-3 rounded-lg border border-slate-200/80">
                <div>
                  <p class="text-[11px] text-[#64748B]">Time In</p>
                  <p class="text-xs font-bold text-[#1E293B] mt-0.5 tabular-nums">${Utils.escapeHtml(att.timeIn || '—')}</p>
                </div>
                <div>
                  <p class="text-[11px] text-[#64748B]">Time Out</p>
                  <p class="text-xs font-bold text-[#1E293B] mt-0.5 tabular-nums">${Utils.escapeHtml(att.timeOut || '—')}</p>
                </div>
              </div>
            </div>
          `;
        },

        upcomingEventsTable() {
          const tbody = document.getElementById('joDashEventsBody');
          if (!tbody) return;

          const items = STATE.upcomingEvents.slice(0, 4);
          if (!items.length) {
            tbody.innerHTML = `
              <tr>
                <td colspan="4" class="py-8 px-4 text-center text-xs text-[#64748B]">
                  No upcoming calendar activities.
                </td>
              </tr>
            `;
            return;
          }

          tbody.innerHTML = items.map((ev) => `
            <tr class="hover:bg-slate-50/70">
              <td class="py-3 px-4 font-semibold text-[#1E293B]">${Utils.escapeHtml(ev.title)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(ev.date))}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${Utils.escapeHtml(ev.time)}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${ev.location ? Utils.escapeHtml(ev.location) : '—'}</td>
            </tr>
          `).join('');
        },

        leaveRequestsTable() {
          const tbody = document.getElementById('joDashLeaveBody');
          if (!tbody) return;

          const items = STATE.leaveRequests.slice(0, 4);
          if (!items.length) {
            tbody.innerHTML = `
              <tr>
                <td colspan="4" class="py-8 px-4 text-center text-xs text-[#64748B]">
                  No leave requests recorded.
                </td>
              </tr>
            `;
            return;
          }

          tbody.innerHTML = items.map((lr) => `
            <tr class="hover:bg-slate-50/70">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${Utils.escapeHtml(lr.leaveType)}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(lr.dateFiled))}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${Utils.escapeHtml(lr.inclusiveDates)}</td>
              <td class="py-3 px-4 whitespace-nowrap">${Utils.renderBadge(LEAVE_BADGE, lr.status)}</td>
            </tr>
          `).join('');
        },

        notificationsList() {
          const container = document.getElementById('joDashNotificationsList');
          if (!container) return;

          const items = STATE.notifications.slice(0, 3);
          if (!items.length) {
            container.innerHTML = `
              <div class="py-8 px-4 text-center text-xs text-[#64748B]">
                No recent notifications.
              </div>
            `;
            return;
          }

          container.innerHTML = items.map((n) => {
            const indicator = !n.isRead
              ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 shrink-0">
                   <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>
                   <span>Unread</span>
                 </span>`
              : `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-[#475569] border border-slate-200 shrink-0">
                   Read
                 </span>`;

            const rowBg = n.isRead ? 'bg-white' : 'bg-blue-50/30';
            const titleCls = n.isRead ? 'font-semibold text-[#1E293B]' : 'font-bold text-[#0B2A5B]';

            return `
              <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 ${rowBg}">
                <div class="min-w-0 flex-1 space-y-0.5">
                  <div class="flex flex-wrap items-center gap-2">
                    <p class="text-xs ${titleCls}">${Utils.escapeHtml(n.title)}</p>
                    ${indicator}
                  </div>
                  <p class="text-xs text-[#475569]">${Utils.escapeHtml(n.shortMessage)}</p>
                </div>
                <span class="text-[11px] font-medium text-[#64748B] whitespace-nowrap shrink-0 tabular-nums">
                  ${Utils.escapeHtml(n.dateReceived)}
                </span>
              </div>
            `;
          }).join('');
        },

        all() {
          this.header();
          this.summaryCards();
          this.tasksTable();
          this.todayAttendance();
          this.upcomingEventsTable();
          this.leaveRequestsTable();
          this.notificationsList();
          Utils.refreshIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 4. TOAST & EVENT LISTENERS
       * ------------------------------------------------------------------- */
      function showToast(message) {
        const container = document.getElementById('joDashToastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto bg-white border border-slate-200 border-l-4 border-l-[#0041A5] rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B]';
        toast.innerHTML = `
          <i data-lucide="info" class="w-4 h-4 text-[#0041A5] shrink-0 mt-0.5"></i>
          <p class="flex-1 leading-snug font-medium">${Utils.escapeHtml(message)}</p>
        `;

        container.appendChild(toast);
        Utils.refreshIcons();

        setTimeout(() => {
          toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
          setTimeout(() => toast.remove(), 300);
        }, 2800);
      }

      document.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-action="refresh-dashboard"]');
        if (!btn) return;
        Renderer.all();
        showToast('Dashboard overview refreshed.');
      });

      document.addEventListener('DOMContentLoaded', () => {
        Renderer.all();
      });
    })();
  </script>
@endpush