@extends('layouts.main')

@section('title', 'HR Calendar')
@section('breadcrumb', 'Dashboard / HR Calendar')
@section('page_title', 'HR Calendar')

@section('content')
  <style>
    .hr-cal-page {
      font-family: 'Frutiger', sans-serif;
    }

    .hr-cal-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .hr-cal-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .hr-cal-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .hr-cal-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div class="hr-cal-page space-y-5 text-[#1E293B] overflow-x-hidden">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">HR Calendar</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Demonstration Calendar Events</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            View and coordinate upcoming personnel activities, meetings, training sessions, seminars, and other official events.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            onclick="refreshHrCalendar()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            onclick="goToHrCalendarToday()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="calendar-check" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Today</span>
          </button>

          <button
            type="button"
            onclick="stepHrCalendarMonth(-1)"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Previous Month</span>
          </button>

          <button
            type="button"
            onclick="stepHrCalendarMonth(1)"
            class="px-3 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <span>Next Month</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. CALENDAR FILTERS                                                   -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Calendar Filters</h2>
        </div>
        <span id="hrCalFilterStatusLabel" class="text-[11px] font-semibold text-[#64748B]">All Types • All Statuses • All Dates</span>
      </div>

      <form id="hrCalendarFilterForm" onsubmit="event.preventDefault(); applyHrCalendarFilters();" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          <!-- Search Event by Title or Keyword -->
          <div class="sm:col-span-2 lg:col-span-4">
            <label for="hrCalFilterSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Event
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="hrCalFilterSearch"
                placeholder="Search event by title or keyword..."
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>

          <!-- Event Type -->
          <div class="lg:col-span-2">
            <label for="hrCalFilterType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Event Type
            </label>
            <select
              id="hrCalFilterType"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All Types</option>
              <option value="Meeting">Meeting</option>
              <option value="Training">Training</option>
              <option value="Seminar">Seminar</option>
              <option value="Conference">Conference</option>
              <option value="Official Business">Official Business</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <!-- Event Status -->
          <div class="lg:col-span-2">
            <label for="hrCalFilterStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Event Status
            </label>
            <select
              id="hrCalFilterStatus"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Pending">Pending</option>
              <option value="Approved">Approved</option>
              <option value="Rejected">Rejected</option>
              <option value="Completed">Completed</option>
              <option value="Cancelled">Cancelled</option>
            </select>
          </div>

          <!-- Date Range Start -->
          <div class="lg:col-span-2">
            <label for="hrCalFilterStartDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              From Date
            </label>
            <input
              type="date"
              id="hrCalFilterStartDate"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>

          <!-- Date Range End -->
          <div class="lg:col-span-2">
            <label for="hrCalFilterEndDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              To Date
            </label>
            <input
              type="date"
              id="hrCalFilterEndDate"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
          <button
            type="button"
            onclick="clearHrCalendarFilters()"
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
    <!-- 3. MONTHLY CALENDAR & UPCOMING EVENTS LAYOUT                          -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
      <!-- Monthly Calendar Grid (7 cols on XL) -->
      <div class="xl:col-span-7 bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="calendar" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 id="hrCalMonthHeading" class="text-sm sm:text-base font-bold text-[#0B2A5B]">December 2026</h2>
          </div>

          <div class="flex items-center gap-1.5 self-start sm:self-auto">
            <button
              type="button"
              onclick="stepHrCalendarMonth(-1)"
              class="p-1.5 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 rounded-md transition cursor-pointer"
              aria-label="Previous Month"
            >
              <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            </button>
            <button
              type="button"
              onclick="goToHrCalendarToday()"
              class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 rounded-md text-[11px] font-semibold transition cursor-pointer"
            >
              Today
            </button>
            <button
              type="button"
              onclick="stepHrCalendarMonth(1)"
              class="p-1.5 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 rounded-md transition cursor-pointer"
              aria-label="Next Month"
            >
              <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            </button>
          </div>
        </div>

        <!-- Category Legend -->
        <div class="px-4 py-2.5 border-b border-slate-100 bg-white flex flex-wrap items-center gap-2 text-[10px] font-semibold">
          <span class="text-[#64748B] mr-1">Categories:</span>
          <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0041A5] border border-blue-200">Meeting</span>
          <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">Training</span>
          <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-200">Seminar</span>
          <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200">Conference</span>
          <span class="px-2 py-0.5 rounded bg-cyan-50 text-cyan-800 border border-cyan-200">Official Business</span>
          <span class="px-2 py-0.5 rounded bg-slate-100 text-[#475569] border border-slate-200">Other</span>
        </div>

        <!-- Weekday Headers (Mon–Sun) + Day Cells -->
        <div class="overflow-x-auto hr-cal-scroll">
          <div class="min-w-[620px]">
            <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-[#64748B]">
              <div class="py-2.5 px-2 text-center">Mon</div>
              <div class="py-2.5 px-2 text-center">Tue</div>
              <div class="py-2.5 px-2 text-center">Wed</div>
              <div class="py-2.5 px-2 text-center">Thu</div>
              <div class="py-2.5 px-2 text-center">Fri</div>
              <div class="py-2.5 px-2 text-center">Sat</div>
              <div class="py-2.5 px-2 text-center">Sun</div>
            </div>

            <div id="hrCalendarGridBody" class="grid grid-cols-7 divide-x divide-y divide-slate-200 bg-white">
              <!-- Populated via JavaScript -->
            </div>
          </div>
        </div>

        <!-- Selected Date Events Strip -->
        <div class="px-4 py-3.5 border-t border-slate-200 bg-slate-50/60">
          <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
            <div class="flex items-center gap-1.5">
              <i data-lucide="calendar-clock" class="w-4 h-4 text-[#0041A5]"></i>
              <h3 id="hrCalSelectedDateTitle" class="text-xs font-bold text-[#0B2A5B]">Events on Dec 16, 2026</h3>
            </div>
            <button
              type="button"
              onclick="clearHrSelectedDate()"
              id="hrCalClearDateBtn"
              class="text-[11px] font-semibold text-[#0041A5] hover:underline cursor-pointer hidden"
            >
              Show All Filtered Dates
            </button>
          </div>
          <div id="hrCalSelectedDateEvents" class="space-y-2 text-xs">
            <!-- Populated via JavaScript -->
          </div>
        </div>
      </div>

      <!-- Upcoming Events Section (5 cols on XL) -->
      <div class="xl:col-span-5 bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="list-todo" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Upcoming Events</h2>
          </div>
          <span id="hrCalUpcomingCount" class="text-[11px] font-semibold text-[#64748B]">0 events</span>
        </div>

        <div id="hrCalUpcomingList" class="p-4 space-y-3 max-h-[680px] overflow-y-auto hr-cal-scroll">
          <!-- Populated via JavaScript -->
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 4. EVENT DETAILS MODAL                                                -->
  <!-- ===================================================================== -->
  <div id="hrCalendarEventModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="hrCalEventModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeHrCalendarEventModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="hrCalEventModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Event Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Scheduled personnel activity information.</p>
          </div>
          <button
            type="button"
            onclick="closeHrCalendarEventModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Event Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto hr-cal-scroll">
          <div class="flex items-start justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Event Title</p>
              <p id="hrCalDetailTitle" class="text-sm font-bold text-[#0B2A5B] mt-0.5"></p>
            </div>
            <span id="hrCalDetailStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border shrink-0"></span>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Event Description</p>
            <p id="hrCalDetailDescription" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Event Type</p>
              <p id="hrCalDetailType" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Event Date</p>
              <p id="hrCalDetailDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Start Time</p>
              <p id="hrCalDetailStartTime" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">End Time</p>
              <p id="hrCalDetailEndTime" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Venue</p>
              <p id="hrCalDetailVenue" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Event Status</p>
              <p id="hrCalDetailStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Memorandum Reference</p>
              <p id="hrCalDetailMemo" class="font-semibold text-[#0041A5] mt-0.5"></p>
            </div>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
          <button
            type="button"
            onclick="closeHrCalendarEventModal()"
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
  <div id="hrCalToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    const HR_CAL_TODAY_ISO = '2026-12-16';

    const HR_CALENDAR_EVENTS = [
      {
        id: 'CAL-101',
        title: 'Year-End Personnel Coordination Meeting',
        description: 'Review of year-end administrative schedules, holiday duty coverage, and document submission timelines.',
        eventType: 'Meeting',
        eventDate: '2026-12-16',
        startTime: '09:00 AM',
        endTime: '10:30 AM',
        venue: 'TESDA NIR Regional Conference Room',
        status: 'Approved',
        memoReference: 'RO-NIR-2026-12-014'
      },
      {
        id: 'CAL-102',
        title: 'Records Digitization & File Indexing Session',
        description: 'Hands-on session on standardizing file naming conventions and digitized document indexing.',
        eventType: 'Training',
        eventDate: '2026-12-16',
        startTime: '01:30 PM',
        endTime: '03:30 PM',
        venue: 'Regional ICT & Records Room',
        status: 'Approved',
        memoReference: 'RO-NIR-2026-12-019'
      },
      {
        id: 'CAL-103',
        title: 'Workplace Data Privacy & Ethics Seminar',
        description: 'Orientation on safeguarding personal data in routine administrative operations and records handling.',
        eventType: 'Seminar',
        eventDate: '2026-12-16',
        startTime: '03:45 PM',
        endTime: '05:00 PM',
        venue: 'TESDA NIR Multi-Purpose Hall',
        status: 'Pending',
        memoReference: 'RO-NIR-2026-12-022'
      },
      {
        id: 'CAL-104',
        title: 'Regional Staff Orientation on Service Standards',
        description: 'Briefing on frontline client service responsiveness and internal workflow handoffs.',
        eventType: 'Seminar',
        eventDate: '2026-12-18',
        startTime: '09:00 AM',
        endTime: '11:30 AM',
        venue: 'TESDA NIR Regional Conference Room',
        status: 'Approved',
        memoReference: 'RO-NIR-2026-12-025'
      },
      {
        id: 'CAL-105',
        title: 'Provincial & Regional Assessment Conference',
        description: 'Alignment conference covering upcoming assessment schedules and compliance reporting.',
        eventType: 'Conference',
        eventDate: '2026-12-21',
        startTime: '08:30 AM',
        endTime: '12:00 PM',
        venue: 'Dumaguete Regional Hall',
        status: 'Approved',
        memoReference: 'RO-NIR-2026-12-028'
      },
      {
        id: 'CAL-106',
        title: 'Official Document Delivery & Liaison Run',
        description: 'Authorized official business travel for transmittal of signed regional endorsements.',
        eventType: 'Official Business',
        eventDate: '2026-12-22',
        startTime: '08:00 AM',
        endTime: '11:00 AM',
        venue: 'Dumaguete City Partner Offices',
        status: 'Pending',
        memoReference: 'TO-NIR-2026-12-031'
      },
      {
        id: 'CAL-107',
        title: 'Year-End Office Clean-Up & Inventory Check',
        description: 'Scheduled office workspace housekeeping and physical supply inventory verification.',
        eventType: 'Other',
        eventDate: '2026-12-28',
        startTime: '01:00 PM',
        endTime: '04:30 PM',
        venue: 'TESDA NIR Regional Office',
        status: 'Approved',
        memoReference: 'RO-NIR-2026-12-034'
      },
      {
        id: 'CAL-108',
        title: 'Q4 Administrative Workflow Review Meeting',
        description: 'Completed review of fourth-quarter task turnaround and calendar coordination.',
        eventType: 'Meeting',
        eventDate: '2026-12-09',
        startTime: '10:00 AM',
        endTime: '11:30 AM',
        venue: 'TESDA NIR Regional Conference Room',
        status: 'Completed',
        memoReference: 'RO-NIR-2026-12-004'
      },
      {
        id: 'CAL-109',
        title: 'Holiday Scheduling Briefing',
        description: 'Briefing postponed due to schedule conflict.',
        eventType: 'Meeting',
        eventDate: '2026-12-11',
        startTime: '02:00 PM',
        endTime: '03:00 PM',
        venue: 'Meeting Room B',
        status: 'Cancelled',
        memoReference: ''
      },
      {
        id: 'CAL-110',
        title: 'Inter-Office Logistics Briefing',
        description: 'Supplemental logistics coordination session.',
        eventType: 'Official Business',
        eventDate: '2026-12-11',
        startTime: '03:30 PM',
        endTime: '04:30 PM',
        venue: 'TESDA NIR Regional Office',
        status: 'Rejected',
        memoReference: ''
      },
      {
        id: 'CAL-111',
        title: 'First Quarter Planning Kickoff Meeting',
        description: 'Initial planning session for first-quarter personnel activities and training schedules.',
        eventType: 'Meeting',
        eventDate: '2027-01-08',
        startTime: '09:00 AM',
        endTime: '11:00 AM',
        venue: 'TESDA NIR Regional Conference Room',
        status: 'Approved',
        memoReference: 'RO-NIR-2027-01-002'
      }
    ];

    let hrCalViewYear = 2026;
    let hrCalViewMonth = 11; // 0-indexed: 11 = December
    let hrCalSelectedDate = HR_CAL_TODAY_ISO;
    let hrFilteredCalendarEvents = [];

    function escapeHrCalHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function padHrTwo(num) {
      return String(num).padStart(2, '0');
    }

    function toIsoDate(year, monthIndex, day) {
      return `${year}-${padHrTwo(monthIndex + 1)}-${padHrTwo(day)}`;
    }

    function formatHrCalDate(isoStr) {
      if (!isoStr) return '—';
      const parts = isoStr.split('-');
      if (parts.length !== 3) return isoStr;
      const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      if (Number.isNaN(d.getTime())) return isoStr;
      return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function getHrCalCategoryClasses(category) {
      switch (category) {
        case 'Meeting':
          return 'bg-blue-50 text-[#0041A5] border-blue-200';
        case 'Training':
          return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 'Seminar':
          return 'bg-indigo-50 text-indigo-700 border-indigo-200';
        case 'Conference':
          return 'bg-amber-50 text-amber-800 border-amber-200';
        case 'Official Business':
          return 'bg-cyan-50 text-cyan-800 border-cyan-200';
        case 'Other':
        default:
          return 'bg-slate-100 text-[#475569] border-slate-200';
      }
    }

    function getHrCalStatusBadgeHtml(status) {
      switch (status) {
        case 'Approved':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Approved</span>';
        case 'Completed':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200">Completed</span>';
        case 'Rejected':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">Rejected</span>';
        case 'Cancelled':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">Cancelled</span>';
        case 'Pending':
        default:
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Pending</span>';
      }
    }

    function getHrCalFilters() {
      return {
        search: (document.getElementById('hrCalFilterSearch')?.value || '').trim().toLowerCase(),
        eventType: document.getElementById('hrCalFilterType')?.value || 'All',
        status: document.getElementById('hrCalFilterStatus')?.value || 'All',
        startDate: document.getElementById('hrCalFilterStartDate')?.value || '',
        endDate: document.getElementById('hrCalFilterEndDate')?.value || ''
      };
    }

    function updateHrCalFilterLabel(filters) {
      const el = document.getElementById('hrCalFilterStatusLabel');
      if (!el) return;

      const typeLabel = filters.eventType === 'All' ? 'All Types' : filters.eventType;
      const statusLabel = filters.status === 'All' ? 'All Statuses' : filters.status;
      let dateLabel = 'All Dates';
      if (filters.startDate && filters.endDate) {
        dateLabel = `${formatHrCalDate(filters.startDate)} – ${formatHrCalDate(filters.endDate)}`;
      } else if (filters.startDate) {
        dateLabel = `From ${formatHrCalDate(filters.startDate)}`;
      } else if (filters.endDate) {
        dateLabel = `Until ${formatHrCalDate(filters.endDate)}`;
      }
      const searchPart = filters.search ? ` • Search: "${filters.search}"` : '';
      el.textContent = `${typeLabel} • ${statusLabel} • ${dateLabel}${searchPart}`;
    }

    function computeFilteredCalendarEvents() {
      const filters = getHrCalFilters();
      updateHrCalFilterLabel(filters);

      const list = HR_CALENDAR_EVENTS.filter((ev) => {
        if (filters.eventType !== 'All' && ev.eventType !== filters.eventType) return false;
        if (filters.status !== 'All' && ev.status !== filters.status) return false;
        if (filters.startDate && ev.eventDate < filters.startDate) return false;
        if (filters.endDate && ev.eventDate > filters.endDate) return false;

        if (filters.search) {
          const hay = `${ev.title} ${ev.description} ${ev.venue} ${ev.eventType}`.toLowerCase();
          if (!hay.includes(filters.search)) return false;
        }

        return true;
      });

      list.sort((a, b) => {
        if (a.eventDate !== b.eventDate) return a.eventDate.localeCompare(b.eventDate);
        return a.startTime.localeCompare(b.startTime);
      });

      hrFilteredCalendarEvents = list;
    }

    function applyHrCalendarFilters() {
      computeFilteredCalendarEvents();
      renderHrCalendarAll();
      showHrCalToast('Calendar filters applied.', 'info');
    }

    function clearHrCalendarFilters() {
      const searchEl = document.getElementById('hrCalFilterSearch');
      const typeEl = document.getElementById('hrCalFilterType');
      const statusEl = document.getElementById('hrCalFilterStatus');
      const startEl = document.getElementById('hrCalFilterStartDate');
      const endEl = document.getElementById('hrCalFilterEndDate');

      if (searchEl) searchEl.value = '';
      if (typeEl) typeEl.value = 'All';
      if (statusEl) statusEl.value = 'All';
      if (startEl) startEl.value = '';
      if (endEl) endEl.value = '';

      computeFilteredCalendarEvents();
      renderHrCalendarAll();
      showHrCalToast('Calendar filters cleared.', 'info');
    }

    function stepHrCalendarMonth(delta) {
      const d = new Date(hrCalViewYear, hrCalViewMonth + delta, 1);
      hrCalViewYear = d.getFullYear();
      hrCalViewMonth = d.getMonth();
      renderHrCalendarGrid();
      if (window.lucide) lucide.createIcons();
    }

    function goToHrCalendarToday() {
      const parts = HR_CAL_TODAY_ISO.split('-');
      hrCalViewYear = Number(parts[0]);
      hrCalViewMonth = Number(parts[1]) - 1;
      hrCalSelectedDate = HR_CAL_TODAY_ISO;
      renderHrCalendarAll();
      showHrCalToast('Navigated to current date (Dec 16, 2026).', 'info');
    }

    function selectHrCalendarDate(isoDate) {
      hrCalSelectedDate = isoDate;
      renderHrCalendarGrid();
      renderHrSelectedDatePanel();
      if (window.lucide) lucide.createIcons();
    }

    function clearHrSelectedDate() {
      hrCalSelectedDate = null;
      renderHrCalendarGrid();
      renderHrSelectedDatePanel();
      if (window.lucide) lucide.createIcons();
    }

    function refreshHrCalendar() {
      computeFilteredCalendarEvents();
      renderHrCalendarAll();
      showHrCalToast('HR Calendar refreshed.', 'info');
    }

    function renderHrCalendarGrid() {
      const headingEl = document.getElementById('hrCalMonthHeading');
      const gridEl = document.getElementById('hrCalendarGridBody');
      if (!headingEl || !gridEl) return;

      const monthLabelDate = new Date(hrCalViewYear, hrCalViewMonth, 1);
      headingEl.textContent = monthLabelDate.toLocaleDateString('en-US', {
        month: 'long',
        year: 'numeric'
      });

      const firstDayOfMonth = new Date(hrCalViewYear, hrCalViewMonth, 1);
      // Monday = 0 ... Sunday = 6
      const startOffset = (firstDayOfMonth.getDay() + 6) % 7;
      const daysInMonth = new Date(hrCalViewYear, hrCalViewMonth + 1, 0).getDate();
      const prevMonthDays = new Date(hrCalViewYear, hrCalViewMonth, 0).getDate();

      const totalCells = Math.ceil((startOffset + daysInMonth) / 7) * 7;
      const eventsByDate = {};
      hrFilteredCalendarEvents.forEach((ev) => {
        if (!eventsByDate[ev.eventDate]) eventsByDate[ev.eventDate] = [];
        eventsByDate[ev.eventDate].push(ev);
      });

      let html = '';
      for (let cellIdx = 0; cellIdx < totalCells; cellIdx++) {
        let cellYear = hrCalViewYear;
        let cellMonth = hrCalViewMonth;
        let cellDay = 1;
        let isCurrentMonth = true;

        if (cellIdx < startOffset) {
          isCurrentMonth = false;
          const prevDate = new Date(hrCalViewYear, hrCalViewMonth - 1, prevMonthDays - startOffset + cellIdx + 1);
          cellYear = prevDate.getFullYear();
          cellMonth = prevDate.getMonth();
          cellDay = prevDate.getDate();
        } else if (cellIdx >= startOffset + daysInMonth) {
          isCurrentMonth = false;
          const nextDate = new Date(hrCalViewYear, hrCalViewMonth + 1, cellIdx - (startOffset + daysInMonth) + 1);
          cellYear = nextDate.getFullYear();
          cellMonth = nextDate.getMonth();
          cellDay = nextDate.getDate();
        } else {
          cellDay = cellIdx - startOffset + 1;
        }

        const iso = toIsoDate(cellYear, cellMonth, cellDay);
        const isToday = iso === HR_CAL_TODAY_ISO;
        const isSelected = iso === hrCalSelectedDate;
        const dayEvents = eventsByDate[iso] || [];
        const visibleEvents = dayEvents.slice(0, 2);
        const extraCount = dayEvents.length - visibleEvents.length;

        const cellBg = isSelected
          ? 'bg-blue-50/60'
          : (isCurrentMonth ? 'bg-white' : 'bg-slate-50/70');

        const dayNumClasses = isToday
          ? 'inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#0041A5] text-white font-bold text-[11px]'
          : (isCurrentMonth
              ? 'inline-flex items-center justify-center w-6 h-6 rounded-full text-[#1E293B] font-semibold text-[11px]'
              : 'inline-flex items-center justify-center w-6 h-6 rounded-full text-slate-400 font-medium text-[11px]');

        const itemsHtml = visibleEvents
          .map((ev) => {
            const catClass = getHrCalCategoryClasses(ev.eventType);
            return `
              <button
                type="button"
                onclick="event.stopPropagation(); openHrCalendarEventModal('${escapeHrCalHtml(ev.id)}');"
                class="w-full text-left px-1.5 py-0.5 rounded border text-[10px] font-semibold truncate block transition hover:opacity-85 cursor-pointer ${catClass}"
                title="${escapeHrCalHtml(ev.title)}"
              >
                ${escapeHrCalHtml(ev.title)}
              </button>
            `;
          })
          .join('');

        const moreHtml = extraCount > 0
          ? `<span class="block px-1.5 text-[10px] font-semibold text-[#0041A5]">+${extraCount} more</span>`
          : '';

        html += `
          <div
            onclick="selectHrCalendarDate('${iso}')"
            class="min-h-[96px] sm:min-h-[108px] p-1.5 ${cellBg} hover:bg-slate-50 transition cursor-pointer flex flex-col justify-between ${
              isSelected ? 'ring-1 ring-inset ring-[#0041A5]' : ''
            }"
          >
            <div class="flex items-center justify-between gap-1 mb-1">
              <span class="${dayNumClasses} tabular-nums">${cellDay}</span>
              ${isToday ? '<span class="text-[9px] font-bold uppercase text-[#0041A5]">Today</span>' : ''}
            </div>
            <div class="space-y-1">
              ${itemsHtml}
              ${moreHtml}
            </div>
          </div>
        `;
      }

      gridEl.innerHTML = html;
    }

    function renderHrSelectedDatePanel() {
      const titleEl = document.getElementById('hrCalSelectedDateTitle');
      const containerEl = document.getElementById('hrCalSelectedDateEvents');
      const clearBtn = document.getElementById('hrCalClearDateBtn');
      if (!titleEl || !containerEl) return;

      if (!hrCalSelectedDate) {
        titleEl.textContent = 'All Filtered Events';
        if (clearBtn) clearBtn.classList.add('hidden');
        if (!hrFilteredCalendarEvents.length) {
          containerEl.innerHTML = '<p class="text-[11px] text-[#64748B]">No events match the active filters.</p>';
          return;
        }
        containerEl.innerHTML = hrFilteredCalendarEvents
          .slice(0, 4)
          .map((ev) => buildCompactEventRowHtml(ev))
          .join('');
        return;
      }

      titleEl.textContent = `Events on ${formatHrCalDate(hrCalSelectedDate)}`;
      if (clearBtn) clearBtn.classList.remove('hidden');

      const dayEvents = hrFilteredCalendarEvents.filter((ev) => ev.eventDate === hrCalSelectedDate);
      if (!dayEvents.length) {
        containerEl.innerHTML = `
          <p class="text-[11px] text-[#64748B]">
            No scheduled events on ${escapeHrCalHtml(formatHrCalDate(hrCalSelectedDate))} for the current filter selection.
          </p>
        `;
        return;
      }

      containerEl.innerHTML = dayEvents.map((ev) => buildCompactEventRowHtml(ev)).join('');
    }

    function buildCompactEventRowHtml(ev) {
      const catClass = getHrCalCategoryClasses(ev.eventType);
      return `
        <div
          onclick="openHrCalendarEventModal('${escapeHrCalHtml(ev.id)}')"
          class="p-2.5 rounded-md bg-white border border-slate-200 hover:border-[#0041A5] transition cursor-pointer flex items-center justify-between gap-2"
        >
          <div class="min-w-0">
            <p class="font-semibold text-[#1E293B] truncate">${escapeHrCalHtml(ev.title)}</p>
            <p class="text-[11px] text-[#64748B] mt-0.5 tabular-nums">${escapeHrCalHtml(ev.startTime)} – ${escapeHrCalHtml(ev.endTime)} • ${escapeHrCalHtml(ev.venue)}</p>
          </div>
          <span class="px-2 py-0.5 rounded border text-[10px] font-semibold shrink-0 ${catClass}">
            ${escapeHrCalHtml(ev.eventType)}
          </span>
        </div>
      `;
    }

    function renderHrUpcomingEvents() {
      const listEl = document.getElementById('hrCalUpcomingList');
      const countEl = document.getElementById('hrCalUpcomingCount');
      if (!listEl) return;

      const upcoming = [...hrFilteredCalendarEvents].sort((a, b) => {
        if (a.eventDate !== b.eventDate) return a.eventDate.localeCompare(b.eventDate);
        return a.startTime.localeCompare(b.startTime);
      });

      if (countEl) {
        countEl.textContent = `${upcoming.length} ${upcoming.length === 1 ? 'event' : 'events'}`;
      }

      if (!upcoming.length) {
        listEl.innerHTML = `
          <div class="py-10 px-4 text-center space-y-1.5">
            <p class="text-xs font-bold text-[#0B2A5B]">No calendar events available</p>
            <p class="text-[11px] text-[#64748B]">
              Adjust your search or filter criteria, or click Clear Filters to display all events.
            </p>
          </div>
        `;
        return;
      }

      listEl.innerHTML = upcoming
        .map((ev) => {
          const catClass = getHrCalCategoryClasses(ev.eventType);
          return `
            <div
              onclick="openHrCalendarEventModal('${escapeHrCalHtml(ev.id)}')"
              class="p-3.5 rounded-lg border border-slate-200 hover:border-[#0041A5] bg-white transition cursor-pointer space-y-2"
            >
              <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-bold text-[#0B2A5B] leading-snug">${escapeHrCalHtml(ev.title)}</p>
                ${getHrCalStatusBadgeHtml(ev.status)}
              </div>

              <div class="flex flex-wrap items-center gap-1.5">
                <span class="px-2 py-0.5 rounded border text-[10px] font-semibold ${catClass}">
                  ${escapeHrCalHtml(ev.eventType)}
                </span>
                <span class="text-[11px] font-semibold text-[#475569]">
                  ${escapeHrCalHtml(formatHrCalDate(ev.eventDate))}
                </span>
                <span class="text-[11px] text-[#64748B] tabular-nums">
                  • ${escapeHrCalHtml(ev.startTime)} – ${escapeHrCalHtml(ev.endTime)}
                </span>
              </div>

              <div class="flex items-center gap-1.5 text-[11px] text-[#64748B]">
                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#0041A5] shrink-0"></i>
                <span class="truncate">${escapeHrCalHtml(ev.venue)}</span>
              </div>
            </div>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    function renderHrCalendarAll() {
      renderHrCalendarGrid();
      renderHrSelectedDatePanel();
      renderHrUpcomingEvents();
      if (window.lucide) lucide.createIcons();
    }

    function openHrCalendarEventModal(eventId) {
      const ev = HR_CALENDAR_EVENTS.find((item) => item.id === eventId);
      if (!ev) return;

      document.getElementById('hrCalDetailTitle').textContent = ev.title;
      document.getElementById('hrCalDetailDescription').textContent = ev.description || 'No description provided.';
      document.getElementById('hrCalDetailType').textContent = ev.eventType;
      document.getElementById('hrCalDetailDate').textContent = formatHrCalDate(ev.eventDate);
      document.getElementById('hrCalDetailStartTime').textContent = ev.startTime;
      document.getElementById('hrCalDetailEndTime').textContent = ev.endTime;
      document.getElementById('hrCalDetailVenue').textContent = ev.venue;
      document.getElementById('hrCalDetailStatusText').textContent = ev.status;
      document.getElementById('hrCalDetailMemo').textContent = ev.memoReference || 'Not specified';

      const badgeEl = document.getElementById('hrCalDetailStatusBadge');
      if (badgeEl) {
        if (ev.status === 'Approved') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
        } else if (ev.status === 'Completed') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200';
        } else if (ev.status === 'Rejected' || ev.status === 'Cancelled') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200';
        } else {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200';
        }
        badgeEl.textContent = ev.status;
      }

      const modal = document.getElementById('hrCalendarEventModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    function closeHrCalendarEventModal() {
      const modal = document.getElementById('hrCalendarEventModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    function showHrCalToast(message, type = 'info') {
      const container = document.getElementById('hrCalToastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      const isSuccess = type === 'success';
      const borderClass = isSuccess ? 'border-l-4 border-l-emerald-600' : 'border-l-4 border-l-[#0041A5]';
      const iconName = isSuccess ? 'check-circle-2' : 'info';
      const iconColor = isSuccess ? 'text-emerald-700' : 'text-[#0041A5]';

      toast.className = `pointer-events-auto bg-white border border-slate-200 ${borderClass} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B]`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-4 h-4 ${iconColor} shrink-0 mt-0.5"></i>
        <p class="flex-1 leading-snug font-medium">${escapeHrCalHtml(message)}</p>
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
        closeHrCalendarEventModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      computeFilteredCalendarEvents();
      renderHrCalendarAll();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection