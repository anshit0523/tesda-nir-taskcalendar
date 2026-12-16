@extends('layouts.main')

@section('title', 'HR Dashboard')
@section('breadcrumb', 'Dashboard / HR Dashboard')
@section('page_title', 'HR Dashboard')

@section('content')
  <style>
    .hr-dash-page {
      font-family: 'Frutiger', sans-serif;
    }

    .hr-dash-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .hr-dash-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .hr-dash-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .hr-dash-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div class="hr-dash-page space-y-5 text-[#1E293B] overflow-x-hidden">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">HR Dashboard</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Demonstration HR Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Monitor personnel records, attendance, leave requests, and human resource activities across TESDA NIR.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
          <div class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-50 border border-slate-200 rounded-md text-xs font-semibold text-[#0B2A5B]">
            <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span id="hrCurrentDateDisplay">Wednesday, December 16, 2026</span>
          </div>

          <button
            type="button"
            onclick="refreshHrDashboard()"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
            <span>Refresh</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. SUMMARY CARDS                                                      -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5 sm:gap-4">
      <!-- 1. Total Personnel -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0B2A5B] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Total Personnel</p>
            <p id="hrCardTotalPersonnel" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">68</p>
            <p class="text-[11px] text-[#64748B] mt-1">Registered TESDA NIR staff</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-slate-100 text-[#0B2A5B] flex items-center justify-center shrink-0">
            <i data-lucide="users" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- 2. Active Personnel -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-emerald-600 p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Active Personnel</p>
            <p id="hrCardActivePersonnel" class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">65</p>
            <p class="text-[11px] text-[#64748B] mt-1">Active HR record status</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <i data-lucide="user-check" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- 3. Pending Leave Requests -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Pending Leave Requests</p>
            <p id="hrCardPendingLeaves" class="text-2xl font-bold text-amber-700 mt-1 tabular-nums">6</p>
            <p class="text-[11px] text-[#64748B] mt-1">Awaiting HR review</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
            <i data-lucide="calendar-clock" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- 4. Attendance Today -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0041A5] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Attendance Today</p>
            <p id="hrCardAttendanceToday" class="text-2xl font-bold text-[#0041A5] mt-1 tabular-nums">61 / 68</p>
            <p class="text-[11px] text-[#64748B] mt-1">Present today across office</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
            <i data-lucide="clipboard-check" class="w-4 h-4"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. QUICK NAVIGATION                                                   -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="compass" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Quick Navigation</h2>
        </div>
        <span class="text-[11px] text-[#64748B]">HR Modules</span>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
        <a
          href="{{ route('hr.personnel.index') }}"
          class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/60 hover:bg-blue-50/70 hover:border-[#0041A5] text-[#0B2A5B] text-xs font-semibold flex items-center gap-2 transition"
        >
          <i data-lucide="users" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
          <span class="truncate">Personnel Management</span>
        </a>

        <a
          href="{{ route('hr.attendance.index') }}"
          class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/60 hover:bg-blue-50/70 hover:border-[#0041A5] text-[#0B2A5B] text-xs font-semibold flex items-center gap-2 transition"
        >
          <i data-lucide="user-check" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
          <span class="truncate">Attendance Management</span>
        </a>

        <a
          href="{{ route('hr.leave.index') }}"
          class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/60 hover:bg-blue-50/70 hover:border-[#0041A5] text-[#0B2A5B] text-xs font-semibold flex items-center gap-2 transition"
        >
          <i data-lucide="calendar-off" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
          <span class="truncate">Leave Management</span>
        </a>

        <a
          href="{{ route('hr.calendar.index') }}"
          class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/60 hover:bg-blue-50/70 hover:border-[#0041A5] text-[#0B2A5B] text-xs font-semibold flex items-center gap-2 transition"
        >
          <i data-lucide="calendar-days" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
          <span class="truncate">Calendar</span>
        </a>

        <a
          href="{{ route('hr.notifications.index') }}"
          class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/60 hover:bg-blue-50/70 hover:border-[#0041A5] text-[#0B2A5B] text-xs font-semibold flex items-center gap-2 transition"
        >
          <i data-lucide="bell" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
          <span class="truncate">Notifications</span>
        </a>

        <a
          href="{{ route('hr.reports.index') }}"
          class="px-3 py-2.5 rounded-md border border-slate-200 bg-slate-50/60 hover:bg-blue-50/70 hover:border-[#0041A5] text-[#0B2A5B] text-xs font-semibold flex items-center gap-2 transition"
        >
          <i data-lucide="bar-chart-2" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
          <span class="truncate">Reports</span>
        </a>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 4. TWO-COLUMN HR CONTENT: A. PERSONNEL OVERVIEW & B. ATTENDANCE OVERVIEW -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
      <!-- A. Personnel Overview -->
      <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
            <div class="flex items-center gap-2">
              <i data-lucide="user-cog" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">Personnel Overview</h2>
            </div>
            <span class="text-[11px] font-semibold text-[#64748B]">By Employment Type</span>
          </div>

          <div class="divide-y divide-slate-100 text-xs">
            <div class="py-2.5 flex items-center justify-between">
              <span class="font-medium text-[#475569]">Permanent</span>
              <span id="hrEmpPermanent" class="font-bold text-[#0B2A5B] tabular-nums">46</span>
            </div>
            <div class="py-2.5 flex items-center justify-between">
              <span class="font-medium text-[#475569]">Casual</span>
              <span id="hrEmpCasual" class="font-bold text-[#0B2A5B] tabular-nums">4</span>
            </div>
            <div class="py-2.5 flex items-center justify-between">
              <span class="font-medium text-[#475569]">Contract of Service (COS)</span>
              <span id="hrEmpCos" class="font-bold text-[#0B2A5B] tabular-nums">12</span>
            </div>
            <div class="py-2.5 flex items-center justify-between">
              <span class="font-medium text-[#475569]">Job Order (JO)</span>
              <span id="hrEmpJo" class="font-bold text-[#0B2A5B] tabular-nums">6</span>
            </div>
            <div class="pt-3 mt-1 flex items-center justify-between border-t border-slate-200">
              <span class="font-bold text-[#0B2A5B]">Total Personnel Count</span>
              <span id="hrEmpTotalCount" class="text-sm font-bold text-[#0041A5] tabular-nums">68</span>
            </div>
          </div>
        </div>

        <div class="pt-4 mt-4 border-t border-slate-100 flex justify-end">
          <a
            href="{{ route('hr.personnel.index') }}"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition"
          >
            <span>Personnel Management</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>
      </div>

      <!-- B. Attendance Overview -->
      <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
            <div class="flex items-center gap-2">
              <i data-lucide="calendar-check" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">Attendance Overview</h2>
            </div>
            <span class="text-[11px] font-semibold text-[#64748B]">Today's Summary</span>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div class="p-3 rounded-lg border border-slate-200 bg-emerald-50/40">
              <p class="text-[11px] font-semibold text-emerald-800">Present</p>
              <p id="hrAttTodayPresent" class="text-xl font-bold text-emerald-700 mt-1 tabular-nums">61</p>
            </div>

            <div class="p-3 rounded-lg border border-slate-200 bg-rose-50/40">
              <p class="text-[11px] font-semibold text-rose-800">Absent</p>
              <p id="hrAttTodayAbsent" class="text-xl font-bold text-rose-700 mt-1 tabular-nums">2</p>
            </div>

            <div class="p-3 rounded-lg border border-slate-200 bg-amber-50/40">
              <p class="text-[11px] font-semibold text-amber-800">Late</p>
              <p id="hrAttTodayLate" class="text-xl font-bold text-amber-700 mt-1 tabular-nums">3</p>
            </div>

            <div class="p-3 rounded-lg border border-slate-200 bg-blue-50/50">
              <p class="text-[11px] font-semibold text-[#0041A5]">On Leave</p>
              <p id="hrAttTodayOnLeave" class="text-xl font-bold text-[#0041A5] mt-1 tabular-nums">2</p>
            </div>
          </div>
        </div>

        <div class="pt-4 mt-4 border-t border-slate-100 flex justify-end">
          <a
            href="{{ route('hr.attendance.index') }}"
            class="px-3.5 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition"
          >
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
            <span>View Attendance</span>
          </a>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 5. C. PENDING LEAVE REQUESTS                                          -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div class="flex items-center gap-2">
          <i data-lucide="file-clock" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Pending Leave Requests</h2>
        </div>

        <a
          href="{{ route('hr.leave.index') }}"
          class="px-3 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition self-start sm:self-auto"
        >
          <span>View Requests</span>
          <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
      </div>

      <div class="overflow-x-auto hr-dash-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">Employee Name</th>
              <th class="py-3 px-4">Leave Type</th>
              <th class="py-3 px-4">Inclusive Dates</th>
              <th class="py-3 px-4">Number of Days</th>
              <th class="py-3 px-4">Date Filed</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4 text-right">Action</th>
            </tr>
          </thead>
          <tbody id="hrPendingLeavesBody" class="divide-y divide-slate-100">
            <!-- Populated via JavaScript -->
          </tbody>
        </table>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 6. TWO-COLUMN HR CONTENT: D. UPCOMING CALENDAR & E. RECENT HR ACTIVITIES -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
      <!-- D. Upcoming Calendar Activities -->
      <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between">
        <div>
          <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <i data-lucide="calendar-days" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">Upcoming Calendar Activities</h2>
            </div>

            <a
              href="{{ route('hr.calendar.index') }}"
              class="px-3 py-1.5 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition shrink-0"
            >
              <span>View Calendar</span>
              <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            </a>
          </div>

          <div class="overflow-x-auto hr-dash-scroll">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                  <th class="py-2.5 px-4">Activity Title</th>
                  <th class="py-2.5 px-4">Date</th>
                  <th class="py-2.5 px-4">Time</th>
                  <th class="py-2.5 px-4">Venue</th>
                </tr>
              </thead>
              <tbody id="hrUpcomingActivitiesBody" class="divide-y divide-slate-100">
                <!-- Populated via JavaScript -->
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- E. Recent HR Activities -->
      <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
        <div class="flex items-center justify-between gap-2 pb-3 mb-3 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <i data-lucide="activity" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Recent HR Activities</h2>
          </div>
          <span class="text-[11px] text-[#64748B]">Latest HR updates</span>
        </div>

        <ul id="hrRecentActivitiesList" class="divide-y divide-slate-100 text-xs">
          <!-- Populated via JavaScript -->
        </ul>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- TOAST NOTIFICATION CONTAINER                                          -->
  <!-- ===================================================================== -->
  <div id="hrDashToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    const HR_DASHBOARD_DATA = {
      currentDate: 'Wednesday, December 16, 2026',
      summary: {
        totalPersonnel: 68,
        activePersonnel: 65,
        pendingLeaves: 6,
        presentToday: 61
      },
      personnelByType: {
        permanent: 46,
        casual: 4,
        cos: 12,
        jo: 6
      },
      attendanceToday: {
        present: 61,
        absent: 2,
        late: 3,
        onLeave: 2
      },
      pendingLeaveRequests: [
        {
          employeeName: 'Angela Mae T. Navarro',
          leaveType: 'Vacation Leave',
          inclusiveDates: 'Dec 18 – Dec 22, 2026',
          days: 3,
          dateFiled: 'Dec 14, 2026',
          status: 'Pending',
          detailUrl: '{{ route('hr.leave.index') }}'
        },
        {
          employeeName: 'Carlos Eduardo Lim',
          leaveType: 'Special Privilege Leave',
          inclusiveDates: 'Dec 21 – Dec 23, 2026',
          days: 3,
          dateFiled: 'Dec 15, 2026',
          status: 'Pending',
          detailUrl: '{{ route('hr.leave.index') }}'
        },
        {
          employeeName: 'Patrick Dean M. Solis',
          leaveType: 'Sick Leave',
          inclusiveDates: 'Dec 17, 2026',
          days: 1,
          dateFiled: 'Dec 16, 2026',
          status: 'Pending',
          detailUrl: '{{ route('hr.leave.index') }}'
        },
        {
          employeeName: 'Ma. Theresa B. Velasco',
          leaveType: 'Vacation Leave',
          inclusiveDates: 'Dec 28 – Dec 29, 2026',
          days: 2,
          dateFiled: 'Dec 15, 2026',
          status: 'Pending',
          detailUrl: '{{ route('hr.leave.index') }}'
        }
      ],
      upcomingActivities: [
        {
          title: 'Year-End Personnel & Leave Clearance Briefing',
          date: 'Dec 17, 2026',
          time: '09:00 AM – 11:00 AM',
          venue: 'TESDA NIR Conference Room'
        },
        {
          title: 'Daily Time Record & Attendance Cutoff Review',
          date: 'Dec 18, 2026',
          time: '02:00 PM – 03:30 PM',
          venue: 'HR Records & Personnel Room'
        },
        {
          title: 'Contract of Service & Job Order Renewal Orientation',
          date: 'Dec 21, 2026',
          time: '09:30 AM – 11:30 AM',
          venue: 'Regional Training Room B'
        },
        {
          title: 'HR Compliance & Document Archiving Check',
          date: 'Dec 22, 2026',
          time: '01:30 PM – 03:00 PM',
          venue: 'TESDA NIR Regional Office'
        }
      ],
      recentActivities: [
        {
          title: 'Personnel record updated.',
          description: 'Updated position assignment and contact details for a Regional Operations staff member.',
          timestamp: '25 mins ago',
          icon: 'user-check'
        },
        {
          title: 'Attendance record reviewed.',
          description: 'Reviewed morning time-in logs and late entries for today’s attendance summary.',
          timestamp: '1 hour ago',
          icon: 'clipboard-check'
        },
        {
          title: 'Leave request submitted.',
          description: 'New Sick Leave request for Dec 17, 2026 queued for HR review.',
          timestamp: '2 hours ago',
          icon: 'file-plus-2'
        },
        {
          title: 'Leave request approved.',
          description: 'Approved a 2-day Vacation Leave request for December 2026.',
          timestamp: '4 hours ago',
          icon: 'check-circle-2'
        },
        {
          title: 'Personnel account information updated.',
          description: 'Updated office profile and active status for a Contract of Service personnel record.',
          timestamp: 'Yesterday, 4:15 PM',
          icon: 'user-cog'
        }
      ]
    };

    function escapeHrHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function renderHrDashboard() {
      const { currentDate, summary, personnelByType, attendanceToday, pendingLeaveRequests, upcomingActivities, recentActivities } = HR_DASHBOARD_DATA;

      const dateEl = document.getElementById('hrCurrentDateDisplay');
      if (dateEl) dateEl.textContent = currentDate;

      // Summary cards
      const totalEl = document.getElementById('hrCardTotalPersonnel');
      const activeEl = document.getElementById('hrCardActivePersonnel');
      const pendingEl = document.getElementById('hrCardPendingLeaves');
      const attTodayEl = document.getElementById('hrCardAttendanceToday');

      if (totalEl) totalEl.textContent = String(summary.totalPersonnel);
      if (activeEl) activeEl.textContent = String(summary.activePersonnel);
      if (pendingEl) pendingEl.textContent = String(summary.pendingLeaves);
      if (attTodayEl) attTodayEl.textContent = `${summary.presentToday} / ${summary.totalPersonnel}`;

      // Personnel overview
      const permEl = document.getElementById('hrEmpPermanent');
      const casEl = document.getElementById('hrEmpCasual');
      const cosEl = document.getElementById('hrEmpCos');
      const joEl = document.getElementById('hrEmpJo');
      const empTotalEl = document.getElementById('hrEmpTotalCount');

      const computedTotal =
        Number(personnelByType.permanent || 0) +
        Number(personnelByType.casual || 0) +
        Number(personnelByType.cos || 0) +
        Number(personnelByType.jo || 0);

      if (permEl) permEl.textContent = String(personnelByType.permanent);
      if (casEl) casEl.textContent = String(personnelByType.casual);
      if (cosEl) cosEl.textContent = String(personnelByType.cos);
      if (joEl) joEl.textContent = String(personnelByType.jo);
      if (empTotalEl) empTotalEl.textContent = String(computedTotal);

      // Attendance overview
      const pEl = document.getElementById('hrAttTodayPresent');
      const aEl = document.getElementById('hrAttTodayAbsent');
      const lEl = document.getElementById('hrAttTodayLate');
      const oEl = document.getElementById('hrAttTodayOnLeave');

      if (pEl) pEl.textContent = String(attendanceToday.present);
      if (aEl) aEl.textContent = String(attendanceToday.absent);
      if (lEl) lEl.textContent = String(attendanceToday.late);
      if (oEl) oEl.textContent = String(attendanceToday.onLeave);

      // Pending leave requests table
      const leaveBody = document.getElementById('hrPendingLeavesBody');
      if (leaveBody) {
        leaveBody.innerHTML = pendingLeaveRequests
          .map(
            (req) => `
              <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeHrHtml(req.employeeName)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrHtml(req.leaveType)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrHtml(req.inclusiveDates)}</td>
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap tabular-nums">${Number(req.days)} ${Number(req.days) === 1 ? 'day' : 'days'}</td>
                <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${escapeHrHtml(req.dateFiled)}</td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                    ${escapeHrHtml(req.status)}
                  </span>
                </td>
                <td class="py-3 px-4 text-right whitespace-nowrap">
                  <a
                    href="${escapeHrHtml(req.detailUrl)}"
                    class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0041A5] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition"
                  >
                    <span>Review</span>
                    <i data-lucide="chevron-right" class="w-3 h-3"></i>
                  </a>
                </td>
              </tr>
            `
          )
          .join('');
      }

      // Upcoming calendar activities table
      const actBody = document.getElementById('hrUpcomingActivitiesBody');
      if (actBody) {
        actBody.innerHTML = upcomingActivities
          .map(
            (act) => `
              <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3 px-4 font-semibold text-[#1E293B]">${escapeHrHtml(act.title)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrHtml(act.date)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrHtml(act.time)}</td>
                <td class="py-3 px-4 text-[#475569]">${escapeHrHtml(act.venue)}</td>
              </tr>
            `
          )
          .join('');
      }

      // Recent HR activities list
      const recentList = document.getElementById('hrRecentActivitiesList');
      if (recentList) {
        recentList.innerHTML = recentActivities
          .map(
            (item) => `
              <li class="py-3 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                <div class="flex items-start gap-2.5 min-w-0">
                  <div class="w-7 h-7 rounded-md bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0 mt-0.5">
                    <i data-lucide="${escapeHrHtml(item.icon || 'activity')}" class="w-3.5 h-3.5"></i>
                  </div>
                  <div class="min-w-0">
                    <p class="font-semibold text-[#0B2A5B] leading-snug">${escapeHrHtml(item.title)}</p>
                    <p class="text-[11px] text-[#64748B] mt-0.5 leading-relaxed">${escapeHrHtml(item.description)}</p>
                  </div>
                </div>
                <span class="text-[11px] text-[#64748B] whitespace-nowrap shrink-0">${escapeHrHtml(item.timestamp)}</span>
              </li>
            `
          )
          .join('');
      }

      if (window.lucide) lucide.createIcons();
    }

    function refreshHrDashboard() {
      renderHrDashboard();
      showHrToast('HR dashboard summary refreshed with demonstration data.', 'info');
    }

    function showHrToast(message, type = 'info') {
      const container = document.getElementById('hrDashToastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      const borderClass = type === 'success' ? 'border-l-4 border-l-emerald-600' : 'border-l-4 border-l-[#0041A5]';
      const iconName = type === 'success' ? 'check-circle-2' : 'info';
      const iconColor = type === 'success' ? 'text-emerald-700' : 'text-[#0041A5]';

      toast.className = `pointer-events-auto bg-white border border-slate-200 ${borderClass} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B]`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-4 h-4 ${iconColor} shrink-0 mt-0.5"></i>
        <p class="flex-1 leading-snug font-medium">${escapeHrHtml(message)}</p>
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
      }, 3000);
    }

    document.addEventListener('DOMContentLoaded', function () {
      renderHrDashboard();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection