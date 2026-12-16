@extends('layouts.main')

@section('title', 'Calendar')
@section('breadcrumb', 'Dashboard / Calendar')
@section('page_title', 'Calendar')

@section('content')
  <style>
    .rs-cal-page {
      font-family: 'Frutiger', sans-serif;
    }

    .rs-cal-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .rs-cal-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .rs-cal-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .rs-cal-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div id="rsCalRoot" class="rs-cal-page space-y-5 text-[#1E293B] overflow-x-hidden">
    {{-- =================================================================== --}}
    {{-- 1. PAGE HEADER                                                      --}}
    {{-- =================================================================== --}}
    <header class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Calendar</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Official Schedule &bull; Demonstration Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            View official meetings, training sessions, seminars, and upcoming TESDA NIR activities.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-md inline-flex items-center gap-2 text-xs font-semibold text-[#0B2A5B]">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span id="rsCalCurrentDate">Wednesday, December 16, 2026</span>
          </div>

          <div class="inline-flex items-center rounded-md border border-slate-300 bg-white overflow-hidden">
            <button
              type="button"
              data-action="prev-month"
              class="px-2.5 py-2 hover:bg-slate-50 text-[#0B2A5B] text-xs font-semibold inline-flex items-center gap-1 border-r border-slate-300 transition cursor-pointer"
              title="Previous Month"
            >
              <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
              <span class="hidden sm:inline">Prev</span>
            </button>
            <button
              type="button"
              data-action="today"
              class="px-3 py-2 hover:bg-slate-50 text-[#0041A5] text-xs font-semibold border-r border-slate-300 transition cursor-pointer"
            >
              Today
            </button>
            <button
              type="button"
              data-action="next-month"
              class="px-2.5 py-2 hover:bg-slate-50 text-[#0B2A5B] text-xs font-semibold inline-flex items-center gap-1 transition cursor-pointer"
              title="Next Month"
            >
              <span class="hidden sm:inline">Next</span>
              <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            </button>
          </div>

          <button
            type="button"
            data-action="refresh-calendar"
            class="px-3 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
            <span>Refresh</span>
          </button>
        </div>
      </div>
    </header>

    {{-- =================================================================== --}}
    {{-- 2. CALENDAR FILTERS                                                 --}}
    {{-- =================================================================== --}}
    <section aria-label="Calendar Filters" class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Calendar Filters</h2>
        </div>
        <span id="rsCalActiveFilterSummary" class="text-[11px] font-semibold text-[#64748B]">All Types &bull; All Statuses &bull; All Dates</span>
      </div>

      <form id="rsCalFilterForm" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          {{-- Search by Title or Keyword --}}
          <div class="sm:col-span-2 lg:col-span-5">
            <label for="rsCalSearchInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Event
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="rsCalSearchInput"
                placeholder="Search event by title or keyword..."
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>

          {{-- Event Type --}}
          <div class="lg:col-span-3">
            <label for="rsCalTypeFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Event Type
            </label>
            <select
              id="rsCalTypeFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Types" selected>All Types</option>
              <option value="Meeting">Meeting</option>
              <option value="Training">Training</option>
              <option value="Seminar">Seminar</option>
              <option value="Conference">Conference</option>
              <option value="Official Business">Official Business</option>
              <option value="Other">Other</option>
            </select>
          </div>

          {{-- Event Status --}}
          <div class="lg:col-span-2">
            <label for="rsCalStatusFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Event Status
            </label>
            <select
              id="rsCalStatusFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Statuses" selected>All Statuses</option>
              <option value="Approved">Approved</option>
              <option value="Completed">Completed</option>
            </select>
          </div>

          {{-- Date Range --}}
          <div class="lg:col-span-2">
            <label for="rsCalDateRangeFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date Range
            </label>
            <select
              id="rsCalDateRangeFilter"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All Dates" selected>All Dates</option>
              <option value="Today">Today</option>
              <option value="This Week">This Week</option>
              <option value="This Month">This Month</option>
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
    {{-- 3. MONTHLY CALENDAR GRID & SELECTED DATE AGENDA                     --}}
    {{-- =================================================================== --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
      {{-- Monthly Calendar (8 Cols on XL) --}}
      <section aria-label="Monthly Calendar" class="xl:col-span-8 bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="calendar" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 id="rsCalMonthHeading" class="text-sm font-bold text-[#0B2A5B]">December 2026</h2>
          </div>

          <div class="flex items-center gap-1.5">
            <button
              type="button"
              data-action="prev-month"
              class="p-1.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A5B] transition cursor-pointer"
              aria-label="Previous Month"
            >
              <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
            </button>
            <button
              type="button"
              data-action="today"
              class="px-2.5 py-1 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-[#0041A5] text-[11px] font-semibold transition cursor-pointer"
            >
              Today
            </button>
            <button
              type="button"
              data-action="next-month"
              class="p-1.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A5B] transition cursor-pointer"
              aria-label="Next Month"
            >
              <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>

        {{-- Category Legend --}}
        <div class="px-4 py-2.5 border-b border-slate-100 bg-slate-50/40 flex flex-wrap items-center gap-2 text-[11px]">
          <span class="font-semibold text-[#64748B] mr-1">Categories:</span>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded border font-semibold bg-blue-50 text-[#0041A5] border-blue-200">Meeting</span>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded border font-semibold bg-emerald-50 text-emerald-700 border-emerald-200">Training</span>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded border font-semibold bg-amber-50 text-amber-800 border-amber-200">Seminar</span>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded border font-semibold bg-indigo-50 text-indigo-700 border-indigo-200">Conference</span>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded border font-semibold bg-cyan-50 text-cyan-800 border-cyan-200">Official Business</span>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded border font-semibold bg-slate-100 text-[#475569] border-slate-200">Other</span>
        </div>

        {{-- Horizontally Scrollable Calendar Grid Container --}}
        <div class="overflow-x-auto rs-cal-scroll">
          <div class="min-w-[680px]">
            {{-- Monday to Sunday Headers --}}
            <div class="grid grid-cols-7 border-b border-slate-200 bg-slate-50 text-[11px] font-bold text-[#64748B]">
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Mon</div>
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Tue</div>
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Wed</div>
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Thu</div>
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Fri</div>
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Sat</div>
              <div class="py-2.5 px-2 text-center">Sun</div>
            </div>

            {{-- Calendar Day Cells --}}
            <div id="rsCalGridBody" class="grid grid-cols-7 divide-slate-200"></div>
          </div>
        </div>
      </section>

      {{-- Selected Date Events Panel (4 Cols on XL) --}}
      <aside aria-label="Selected Date Events" class="xl:col-span-4 bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 min-w-0">
            <i data-lucide="calendar-check" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B] truncate">Events on Selected Date</h2>
          </div>
          <span id="rsCalSelectedDateBadge" class="text-[11px] font-semibold text-[#0041A5] bg-blue-50 border border-blue-200 px-2 py-0.5 rounded-md shrink-0 tabular-nums">
            Dec 16, 2026
          </span>
        </div>

        <div id="rsCalSelectedDateEventsList" class="p-4 space-y-2.5 max-h-[540px] overflow-y-auto rs-cal-scroll text-xs"></div>
      </aside>
    </div>

    {{-- =================================================================== --}}
    {{-- 4. UPCOMING EVENTS SECTION                                          --}}
    {{-- =================================================================== --}}
    <section aria-label="Upcoming Events" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="calendar-clock" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Upcoming Events</h2>
        </div>
        <span id="rsCalUpcomingCount" class="text-[11px] font-semibold text-[#64748B] tabular-nums">0 upcoming events</span>
      </div>

      <div class="overflow-x-auto rs-cal-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">Event Title</th>
              <th class="py-3 px-4">Event Type</th>
              <th class="py-3 px-4">Event Date</th>
              <th class="py-3 px-4">Start Time</th>
              <th class="py-3 px-4">End Time</th>
              <th class="py-3 px-4">Venue</th>
              <th class="py-3 px-4 text-right">Details</th>
            </tr>
          </thead>
          <tbody id="rsCalUpcomingTableBody" class="divide-y divide-slate-100"></tbody>
        </table>
      </div>
    </section>
  </div>

  {{-- ===================================================================== --}}
  {{-- 5. EVENT DETAILS MODAL                                                --}}
  {{-- ===================================================================== --}}
  <div id="rsCalEventModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rsCalEventModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-event-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="rsCalEventModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Event Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Authorized TESDA NIR official activity information.</p>
          </div>
          <button
            type="button"
            data-action="close-event-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Event Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto rs-cal-scroll">
          <div class="flex flex-wrap items-start justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Event Title</p>
              <p id="rsCalDetailTitle" class="text-sm font-bold text-[#0B2A5B] mt-0.5"></p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <span id="rsCalDetailTypeBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
              <span id="rsCalDetailStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
            </div>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Event Description</p>
            <p id="rsCalDetailDescription" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Event Type</p>
              <p id="rsCalDetailTypeText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Event Status</p>
              <p id="rsCalDetailStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Event Date</p>
              <p id="rsCalDetailDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Time Schedule</p>
              <p id="rsCalDetailTime" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Venue</p>
              <p id="rsCalDetailVenue" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Memorandum Reference</p>
              <p id="rsCalDetailMemo" class="font-semibold text-[#0041A5] mt-0.5"></p>
            </div>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end">
          <button
            type="button"
            data-action="close-event-modal"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 6. TOAST NOTIFICATION CONTAINER                                       --}}
  {{-- ===================================================================== --}}
  <div id="rsCalToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    (function () {
      'use strict';

      /* -------------------------------------------------------------------
       * 1. STATE & AUTHORIZED SAMPLE EVENTS
       * ------------------------------------------------------------------- */
      const STATE = {
        referenceDate: '2026-12-16',
        weekStartDate: '2026-12-14',
        weekEndDate: '2026-12-20',
        viewYear: 2026,
        viewMonthIndex: 11, // December (0-indexed)
        selectedDate: '2026-12-16',
        filters: {
          search: '',
          eventType: 'All Types',
          status: 'All Statuses',
          dateRange: 'All Dates',
        },
        // Only Approved and Completed authorized events are included
        events: [
          {
            id: 'EVT-401',
            title: 'Regional Records & Compliance Review',
            description: 'Routine review of regional records handling procedures and document indexing schedules.',
            eventType: 'Meeting',
            eventDate: '2026-12-04',
            startTime: '09:00 AM',
            endTime: '11:30 AM',
            venue: 'TESDA NIR Regional Conference Room',
            status: 'Completed',
            memoRef: 'RO-NIR Memo No. 2026-118',
          },
          {
            id: 'EVT-402',
            title: 'Year-End Personnel Coordination Meeting',
            description: 'Alignment meeting for year-end operational schedules, reporting cutoffs, and office coordination.',
            eventType: 'Meeting',
            eventDate: '2026-12-16',
            startTime: '09:00 AM',
            endTime: '10:30 AM',
            venue: 'TESDA NIR Regional Conference Room',
            status: 'Approved',
            memoRef: 'RO-NIR Memo No. 2026-142',
          },
          {
            id: 'EVT-403',
            title: 'Records Digitization & File Indexing Session',
            description: 'Hands-on training session on standardizing file naming conventions and digitized document indexing.',
            eventType: 'Training',
            eventDate: '2026-12-16',
            startTime: '01:30 PM',
            endTime: '04:00 PM',
            venue: 'Regional ICT & Records Room',
            status: 'Approved',
            memoRef: 'RO-NIR Memo No. 2026-145',
          },
          {
            id: 'EVT-404',
            title: 'Workplace Data Privacy & Records Security Briefing',
            description: 'Briefing on data protection practices, confidential file handling, and official records security.',
            eventType: 'Official Business',
            eventDate: '2026-12-16',
            startTime: '04:15 PM',
            endTime: '05:00 PM',
            venue: 'TESDA NIR Regional Hall',
            status: 'Approved',
            memoRef: null,
          },
          {
            id: 'EVT-405',
            title: 'Regional Staff Orientation on Service Standards',
            description: 'Seminar covering client service standards, frontline responsiveness, and quality procedures.',
            eventType: 'Seminar',
            eventDate: '2026-12-18',
            startTime: '09:00 AM',
            endTime: '12:00 PM',
            venue: 'TESDA NIR Regional Conference Room',
            status: 'Approved',
            memoRef: 'RO-NIR Memo No. 2026-149',
          },
          {
            id: 'EVT-406',
            title: 'Annual TVET & Regional Operations Conference',
            description: 'Regional conference highlighting accomplishments, program updates, and coordination targets.',
            eventType: 'Conference',
            eventDate: '2026-12-22',
            startTime: '08:30 AM',
            endTime: '03:30 PM',
            venue: 'Negros Oriental Convention & Function Hall',
            status: 'Approved',
            memoRef: 'RO-NIR Memo No. 2026-153',
          },
          {
            id: 'EVT-407',
            title: 'Year-End Office Clean-Up & Inventory Check',
            description: 'Scheduled year-end workstation tidy-up and routine equipment/supply verification.',
            eventType: 'Other',
            eventDate: '2026-12-28',
            startTime: '01:00 PM',
            endTime: '04:30 PM',
            venue: 'TESDA NIR Regional Office',
            status: 'Approved',
            memoRef: 'RO-NIR Memo No. 2026-158',
          },
          {
            id: 'EVT-408',
            title: 'January Work Plan & Calendar Kickoff Briefing',
            description: 'Early-year briefing on upcoming calendar schedules and operational priorities for January.',
            eventType: 'Official Business',
            eventDate: '2027-01-05',
            startTime: '09:30 AM',
            endTime: '11:00 AM',
            venue: 'TESDA NIR Regional Conference Room',
            status: 'Approved',
            memoRef: 'RO-NIR Memo No. 2027-002',
          },
        ],
      };

      /* -------------------------------------------------------------------
       * 2. CATEGORY & STATUS STYLE MAPS + UTILITIES
       * ------------------------------------------------------------------- */
      const CATEGORY_STYLE_MAP = {
        Meeting: 'bg-blue-50 text-[#0041A5] border-blue-200',
        Training: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        Seminar: 'bg-amber-50 text-amber-800 border-amber-200',
        Conference: 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'Official Business': 'bg-cyan-50 text-cyan-800 border-cyan-200',
        Other: 'bg-slate-100 text-[#475569] border-slate-200',
      };

      const STATUS_STYLE_MAP = {
        Approved: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        Completed: 'bg-blue-50 text-[#0041A5] border-blue-200',
      };

      const Utils = {
        escapeHtml(value) {
          return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
        },
        toIsoDate(year, monthIndex, day) {
          const mm = String(monthIndex + 1).padStart(2, '0');
          const dd = String(day).padStart(2, '0');
          return `${year}-${mm}-${dd}`;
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
        formatMonthYear(year, monthIndex) {
          const d = new Date(year, monthIndex, 1);
          return d.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        },
        renderCategoryBadge(category) {
          const cls = CATEGORY_STYLE_MAP[category] || CATEGORY_STYLE_MAP.Other;
          return `<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold border ${cls}">${this.escapeHtml(category)}</span>`;
        },
        renderStatusBadge(status) {
          const cls = STATUS_STYLE_MAP[status] || STATUS_STYLE_MAP.Approved;
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${cls}">${this.escapeHtml(status)}</span>`;
        },
        refreshIcons() {
          if (window.lucide) window.lucide.createIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 3. FILTERING & SORTING
       * ------------------------------------------------------------------- */
      function matchesDateRange(eventDateIso, dateRange) {
        if (!dateRange || dateRange === 'All Dates') return true;
        if (!eventDateIso) return false;

        if (dateRange === 'Today') {
          return eventDateIso === STATE.referenceDate;
        }
        if (dateRange === 'This Week') {
          return eventDateIso >= STATE.weekStartDate && eventDateIso <= STATE.weekEndDate;
        }
        if (dateRange === 'This Month') {
          const refPrefix = STATE.referenceDate.slice(0, 7);
          return eventDateIso.startsWith(refPrefix);
        }
        return true;
      }

      function getFilteredEvents() {
        const q = (STATE.filters.search || '').trim().toLowerCase();

        return STATE.events
          .filter((ev) => ev.status === 'Approved' || ev.status === 'Completed')
          .filter((ev) => {
            if (STATE.filters.eventType !== 'All Types' && ev.eventType !== STATE.filters.eventType) return false;
            if (STATE.filters.status !== 'All Statuses' && ev.status !== STATE.filters.status) return false;
            if (!matchesDateRange(ev.eventDate, STATE.filters.dateRange)) return false;

            if (q) {
              const hay = `${ev.title} ${ev.description} ${ev.venue} ${ev.eventType}`.toLowerCase();
              if (!hay.includes(q)) return false;
            }
            return true;
          })
          .sort((a, b) => {
            if (a.eventDate !== b.eventDate) return a.eventDate.localeCompare(b.eventDate);
            return a.startTime.localeCompare(b.startTime);
          });
      }

      function updateFilterSummaryLabel() {
        const el = document.getElementById('rsCalActiveFilterSummary');
        if (!el) return;

        const parts = [
          STATE.filters.eventType,
          STATE.filters.status,
          STATE.filters.dateRange,
        ];
        if (STATE.filters.search.trim()) {
          parts.push(`Search: "${STATE.filters.search.trim()}"`);
        }
        el.textContent = parts.join(' • ');
      }

      /* -------------------------------------------------------------------
       * 4. CALENDAR GRID & SECTION RENDERERS
       * ------------------------------------------------------------------- */
      const Renderer = {
        headerDate() {
          const el = document.getElementById('rsCalCurrentDate');
          if (el) el.textContent = Utils.formatLongDate(STATE.referenceDate);
        },

        calendarGrid(filteredEvents) {
          const headingEl = document.getElementById('rsCalMonthHeading');
          const gridEl = document.getElementById('rsCalGridBody');
          if (!gridEl) return;

          if (headingEl) {
            headingEl.textContent = Utils.formatMonthYear(STATE.viewYear, STATE.viewMonthIndex);
          }

          // Group filtered events by YYYY-MM-DD
          const byDate = {};
          filteredEvents.forEach((ev) => {
            if (!byDate[ev.eventDate]) byDate[ev.eventDate] = [];
            byDate[ev.eventDate].push(ev);
          });

          const firstOfMonth = new Date(STATE.viewYear, STATE.viewMonthIndex, 1);
          const daysInMonth = new Date(STATE.viewYear, STATE.viewMonthIndex + 1, 0).getDate();
          // Monday = 0 ... Sunday = 6
          const startWeekday = (firstOfMonth.getDay() + 6) % 7;

          const prevMonthDays = new Date(STATE.viewYear, STATE.viewMonthIndex, 0).getDate();
          const prevMonthIdx = STATE.viewMonthIndex === 0 ? 11 : STATE.viewMonthIndex - 1;
          const prevMonthYear = STATE.viewMonthIndex === 0 ? STATE.viewYear - 1 : STATE.viewYear;

          const nextMonthIdx = STATE.viewMonthIndex === 11 ? 0 : STATE.viewMonthIndex + 1;
          const nextMonthYear = STATE.viewMonthIndex === 11 ? STATE.viewYear + 1 : STATE.viewYear;

          const cells = [];

          // Leading days from previous month
          for (let i = startWeekday - 1; i >= 0; i--) {
            const dayNum = prevMonthDays - i;
            const iso = Utils.toIsoDate(prevMonthYear, prevMonthIdx, dayNum);
            cells.push({ dayNum, iso, inMonth: false });
          }

          // Current month days
          for (let d = 1; d <= daysInMonth; d++) {
            const iso = Utils.toIsoDate(STATE.viewYear, STATE.viewMonthIndex, d);
            cells.push({ dayNum: d, iso, inMonth: true });
          }

          // Trailing days to complete full weeks
          const remainder = cells.length % 7;
          if (remainder !== 0) {
            const needed = 7 - remainder;
            for (let n = 1; n <= needed; n++) {
              const iso = Utils.toIsoDate(nextMonthYear, nextMonthIdx, n);
              cells.push({ dayNum: n, iso, inMonth: false });
            }
          }

          const maxVisiblePills = 2;

          gridEl.innerHTML = cells.map((cell) => {
            const isToday = cell.iso === STATE.referenceDate;
            const isSelected = cell.iso === STATE.selectedDate;
            const dayEvents = byDate[cell.iso] || [];
            const visibleEvents = dayEvents.slice(0, maxVisiblePills);
            const extraCount = dayEvents.length - visibleEvents.length;

            const cellBg = isSelected
              ? 'bg-blue-50/55 ring-2 ring-inset ring-[#0041A5]'
              : cell.inMonth
                ? 'bg-white hover:bg-slate-50/80'
                : 'bg-slate-50/70 text-slate-400';

            const dayNumberBadge = isToday
              ? `<span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#0041A5] text-white text-[11px] font-bold tabular-nums">${cell.dayNum}</span>`
              : `<span class="text-[11px] font-bold tabular-nums ${cell.inMonth ? 'text-[#0B2A5B]' : 'text-slate-400'}">${cell.dayNum}</span>`;

            const pillsHtml = visibleEvents.map((ev) => {
              const catCls = CATEGORY_STYLE_MAP[ev.eventType] || CATEGORY_STYLE_MAP.Other;
              return `
                <button
                  type="button"
                  data-action="open-event"
                  data-event-id="${Utils.escapeHtml(ev.id)}"
                  class="w-full text-left px-1.5 py-0.5 rounded border text-[10px] font-semibold truncate block transition hover:opacity-90 cursor-pointer ${catCls}"
                  title="${Utils.escapeHtml(ev.title)} (${Utils.escapeHtml(ev.startTime)})"
                >
                  ${Utils.escapeHtml(ev.startTime)} ${Utils.escapeHtml(ev.title)}
                </button>
              `;
            }).join('');

            const moreHtml = extraCount > 0
              ? `<button
                  type="button"
                  data-action="select-date"
                  data-date="${Utils.escapeHtml(cell.iso)}"
                  class="w-full text-left px-1.5 py-0.5 text-[10px] font-bold text-[#0041A5] hover:underline cursor-pointer"
                >
                  +${extraCount} more
                </button>`
              : '';

            return `
              <div
                data-action="select-date"
                data-date="${Utils.escapeHtml(cell.iso)}"
                class="min-h-[96px] sm:min-h-[108px] p-1.5 sm:p-2 border-b border-r border-slate-200/80 flex flex-col justify-between gap-1 cursor-pointer transition ${cellBg}"
              >
                <div class="flex items-center justify-between gap-1">
                  ${dayNumberBadge}
                  ${isToday ? '<span class="text-[9px] font-bold uppercase tracking-wide text-[#0041A5]">Today</span>' : ''}
                </div>
                <div class="space-y-1">
                  ${pillsHtml}
                  ${moreHtml}
                </div>
              </div>
            `;
          }).join('');
        },

        selectedDatePanel(filteredEvents) {
          const badgeEl = document.getElementById('rsCalSelectedDateBadge');
          const listEl = document.getElementById('rsCalSelectedDateEventsList');
          if (!listEl) return;

          if (badgeEl) {
            badgeEl.textContent = Utils.formatShortDate(STATE.selectedDate);
          }

          const dayEvents = filteredEvents.filter((ev) => ev.eventDate === STATE.selectedDate);

          if (!dayEvents.length) {
            listEl.innerHTML = `
              <div class="py-10 px-3 text-center space-y-1">
                <p class="text-xs font-bold text-[#0B2A5B]">No authorized events on ${Utils.escapeHtml(Utils.formatShortDate(STATE.selectedDate))}</p>
                <p class="text-[11px] text-[#64748B]">Select another date on the calendar or adjust your active filters.</p>
              </div>
            `;
            return;
          }

          listEl.innerHTML = dayEvents.map((ev) => `
            <div class="p-3 rounded-lg border border-slate-200 hover:border-[#0041A5] bg-slate-50/50 transition space-y-2">
              <div class="flex items-start justify-between gap-2">
                <p class="font-bold text-[#0B2A5B] leading-snug">${Utils.escapeHtml(ev.title)}</p>
                ${Utils.renderCategoryBadge(ev.eventType)}
              </div>
              <div class="text-[11px] text-[#475569] space-y-1">
                <p class="flex items-center gap-1.5 tabular-nums">
                  <i data-lucide="clock" class="w-3.5 h-3.5 text-[#0041A5] shrink-0"></i>
                  <span>${Utils.escapeHtml(ev.startTime)} – ${Utils.escapeHtml(ev.endTime)}</span>
                </p>
                <p class="flex items-center gap-1.5">
                  <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#0041A5] shrink-0"></i>
                  <span>${Utils.escapeHtml(ev.venue)}</span>
                </p>
              </div>
              <div class="pt-1 flex items-center justify-between gap-2">
                ${Utils.renderStatusBadge(ev.status)}
                <button
                  type="button"
                  data-action="open-event"
                  data-event-id="${Utils.escapeHtml(ev.id)}"
                  class="px-2.5 py-1 bg-white hover:bg-blue-50 text-[#0041A5] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="eye" class="w-3 h-3"></i>
                  <span>View Details</span>
                </button>
              </div>
            </div>
          `).join('');

          Utils.refreshIcons();
        },

        upcomingEventsTable(filteredEvents) {
          const tbody = document.getElementById('rsCalUpcomingTableBody');
          const countEl = document.getElementById('rsCalUpcomingCount');
          if (!tbody) return;

          // Upcoming events on or after referenceDate, sorted ascending by date & start time
          const upcoming = filteredEvents
            .filter((ev) => ev.eventDate >= STATE.referenceDate)
            .sort((a, b) => {
              if (a.eventDate !== b.eventDate) return a.eventDate.localeCompare(b.eventDate);
              return a.startTime.localeCompare(b.startTime);
            });

          if (countEl) {
            countEl.textContent = `${upcoming.length} ${upcoming.length === 1 ? 'upcoming event' : 'upcoming events'}`;
          }

          if (!upcoming.length) {
            tbody.innerHTML = `
              <tr>
                <td colspan="7" class="py-10 px-4 text-center">
                  <div class="max-w-sm mx-auto space-y-1">
                    <p class="text-xs font-bold text-[#0B2A5B]">No upcoming events found</p>
                    <p class="text-[11px] text-[#64748B]">There are no matching upcoming activities for your current filter selection.</p>
                  </div>
                </td>
              </tr>
            `;
            return;
          }

          tbody.innerHTML = upcoming.map((ev) => `
            <tr class="hover:bg-slate-50/70">
              <td class="py-3 px-4 font-semibold text-[#1E293B]">${Utils.escapeHtml(ev.title)}</td>
              <td class="py-3 px-4 whitespace-nowrap">${Utils.renderCategoryBadge(ev.eventType)}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${Utils.escapeHtml(Utils.formatShortDate(ev.eventDate))}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${Utils.escapeHtml(ev.startTime)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${Utils.escapeHtml(ev.endTime)}</td>
              <td class="py-3 px-4 text-[#475569]">${Utils.escapeHtml(ev.venue)}</td>
              <td class="py-3 px-4 text-right whitespace-nowrap">
                <button
                  type="button"
                  data-action="open-event"
                  data-event-id="${Utils.escapeHtml(ev.id)}"
                  class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0041A5] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="eye" class="w-3 h-3"></i>
                  <span>View Details</span>
                </button>
              </td>
            </tr>
          `).join('');

          Utils.refreshIcons();
        },

        all() {
          this.headerDate();
          updateFilterSummaryLabel();
          const filtered = getFilteredEvents();
          this.calendarGrid(filtered);
          this.selectedDatePanel(filtered);
          this.upcomingEventsTable(filtered);
          Utils.refreshIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 5. EVENT DETAILS MODAL & TOASTS
       * ------------------------------------------------------------------- */
      const EventModal = {
        open(eventId) {
          const ev = STATE.events.find((item) => item.id === eventId);
          if (!ev) return;

          document.getElementById('rsCalDetailTitle').textContent = ev.title;
          document.getElementById('rsCalDetailDescription').textContent = ev.description || 'No description provided.';
          document.getElementById('rsCalDetailTypeText').textContent = ev.eventType;
          document.getElementById('rsCalDetailStatusText').textContent = ev.status;
          document.getElementById('rsCalDetailDate').textContent = Utils.formatLongDate(ev.eventDate);
          document.getElementById('rsCalDetailTime').textContent = `${ev.startTime} – ${ev.endTime}`;
          document.getElementById('rsCalDetailVenue').textContent = ev.venue;
          document.getElementById('rsCalDetailMemo').textContent = ev.memoRef || 'Not specified';

          const typeBadge = document.getElementById('rsCalDetailTypeBadge');
          if (typeBadge) {
            const catCls = CATEGORY_STYLE_MAP[ev.eventType] || CATEGORY_STYLE_MAP.Other;
            typeBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${catCls}`;
            typeBadge.textContent = ev.eventType;
          }

          const statusBadge = document.getElementById('rsCalDetailStatusBadge');
          if (statusBadge) {
            const stCls = STATUS_STYLE_MAP[ev.status] || STATUS_STYLE_MAP.Approved;
            statusBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${stCls}`;
            statusBadge.textContent = ev.status;
          }

          const modal = document.getElementById('rsCalEventModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          const modal = document.getElementById('rsCalEventModal');
          if (modal) modal.classList.add('hidden');
          document.body.classList.remove('overflow-hidden');
        },
      };

      function showToast(message, type = 'info') {
        const container = document.getElementById('rsCalToastContainer');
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
       * 6. NAVIGATION, FILTERS & EVENT BINDINGS
       * ------------------------------------------------------------------- */
      function shiftMonth(delta) {
        const next = new Date(STATE.viewYear, STATE.viewMonthIndex + delta, 1);
        STATE.viewYear = next.getFullYear();
        STATE.viewMonthIndex = next.getMonth();
        Renderer.all();
      }

      function jumpToToday() {
        const refDate = Utils.parseIsoDate(STATE.referenceDate);
        if (refDate) {
          STATE.viewYear = refDate.getFullYear();
          STATE.viewMonthIndex = refDate.getMonth();
        }
        STATE.selectedDate = STATE.referenceDate;
        Renderer.all();
        showToast('Navigated to current date.', 'info');
      }

      function syncFiltersFromInputs() {
        STATE.filters.search = document.getElementById('rsCalSearchInput')?.value || '';
        STATE.filters.eventType = document.getElementById('rsCalTypeFilter')?.value || 'All Types';
        STATE.filters.status = document.getElementById('rsCalStatusFilter')?.value || 'All Statuses';
        STATE.filters.dateRange = document.getElementById('rsCalDateRangeFilter')?.value || 'All Dates';
      }

      function clearFilters() {
        const searchEl = document.getElementById('rsCalSearchInput');
        const typeEl = document.getElementById('rsCalTypeFilter');
        const statusEl = document.getElementById('rsCalStatusFilter');
        const rangeEl = document.getElementById('rsCalDateRangeFilter');

        if (searchEl) searchEl.value = '';
        if (typeEl) typeEl.value = 'All Types';
        if (statusEl) statusEl.value = 'All Statuses';
        if (rangeEl) rangeEl.value = 'All Dates';

        STATE.filters = {
          search: '',
          eventType: 'All Types',
          status: 'All Statuses',
          dateRange: 'All Dates',
        };
        Renderer.all();
        showToast('Calendar filters cleared.', 'info');
      }

      document.getElementById('rsCalFilterForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        syncFiltersFromInputs();
        Renderer.all();
        showToast('Calendar filters applied.', 'info');
      });

      document.getElementById('rsCalSearchInput')?.addEventListener('input', () => {
        syncFiltersFromInputs();
        Renderer.all();
      });

      document.addEventListener('click', (event) => {
        // Event pill click takes precedence over selecting the parent date cell
        const eventTrigger = event.target.closest('[data-action="open-event"]');
        if (eventTrigger) {
          event.stopPropagation();
          EventModal.open(eventTrigger.getAttribute('data-event-id'));
          return;
        }

        const actionEl = event.target.closest('[data-action]');
        if (!actionEl) return;

        const action = actionEl.getAttribute('data-action');
        if (action === 'prev-month') {
          shiftMonth(-1);
        } else if (action === 'next-month') {
          shiftMonth(1);
        } else if (action === 'today') {
          jumpToToday();
        } else if (action === 'refresh-calendar') {
          Renderer.all();
          showToast('Calendar refreshed.', 'info');
        } else if (action === 'clear-filters') {
          clearFilters();
        } else if (action === 'select-date') {
          const isoDate = actionEl.getAttribute('data-date');
          if (!isoDate) return;
          STATE.selectedDate = isoDate;
          const parsed = Utils.parseIsoDate(isoDate);
          if (parsed) {
            STATE.viewYear = parsed.getFullYear();
            STATE.viewMonthIndex = parsed.getMonth();
          }
          Renderer.all();
        } else if (action === 'close-event-modal') {
          EventModal.close();
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          EventModal.close();
        }
      });

      document.addEventListener('DOMContentLoaded', () => {
        Renderer.all();
      });
    })();
  </script>
@endsection