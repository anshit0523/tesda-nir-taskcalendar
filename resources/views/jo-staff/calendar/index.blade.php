@extends('layouts.main')

@section('title', 'Calendar')
@section('breadcrumb', 'Dashboard / Calendar')
@section('page_title', 'Calendar')

@push('styles')
  <style>
    .jo-cal-page {
      font-family: 'Frutiger', sans-serif;
    }

    .jo-cal-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .jo-cal-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .jo-cal-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .jo-cal-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
@endpush

@section('content')
  <div id="joCalRoot" class="jo-cal-page space-y-5 text-[#1E293B] overflow-x-hidden">
    {{-- =================================================================== --}}
    {{-- 1. PAGE HEADER & MONTH NAVIGATION                                   --}}
    {{-- =================================================================== --}}
    <header class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Calendar</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Read-Only Schedule &bull; JO / Non-Regular Staff Sample Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            View scheduled meetings, activities, and official events you are authorized to attend.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-md inline-flex items-center gap-2 text-xs font-bold text-[#0B2A5B]">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span id="joCalMonthYearLabel">December 2026</span>
          </div>

          <button
            type="button"
            data-action="prev-month"
            aria-label="Previous Month"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Previous Month</span>
          </button>

          <button
            type="button"
            data-action="today-month"
            class="px-3 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="calendar-check" class="w-3.5 h-3.5"></i>
            <span>Today</span>
          </button>

          <button
            type="button"
            data-action="next-month"
            aria-label="Next Month"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <span>Next Month</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          </button>
        </div>
      </div>
    </header>

    {{-- =================================================================== --}}
    {{-- 2. CALENDAR CATEGORY FILTERS                                        --}}
    {{-- =================================================================== --}}
    <section aria-label="Calendar Category Filters" class="bg-white rounded-lg border border-slate-200 p-4 shadow-xs">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
        <div class="flex items-center gap-2">
          <i data-lucide="filter" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Event Category Filter</h2>
        </div>
        <span id="joCalFilterStatus" class="text-[11px] font-semibold text-[#64748B]">Showing: All Events</span>
      </div>

      <div id="joCalCategoryFilters" class="flex flex-wrap items-center gap-2">
        <button
          type="button"
          data-action="filter-category"
          data-category="All Events"
          aria-pressed="true"
          class="px-3 py-1.5 rounded-md text-xs font-semibold border transition cursor-pointer bg-[#0041A5] text-white border-[#0041A5]"
        >
          All Events
        </button>
        <button
          type="button"
          data-action="filter-category"
          data-category="Meetings"
          aria-pressed="false"
          class="px-3 py-1.5 rounded-md text-xs font-semibold border transition cursor-pointer bg-slate-50 text-[#0B2A5B] border-slate-200 hover:bg-slate-100"
        >
          Meetings
        </button>
        <button
          type="button"
          data-action="filter-category"
          data-category="Training"
          aria-pressed="false"
          class="px-3 py-1.5 rounded-md text-xs font-semibold border transition cursor-pointer bg-slate-50 text-[#0B2A5B] border-slate-200 hover:bg-slate-100"
        >
          Training
        </button>
        <button
          type="button"
          data-action="filter-category"
          data-category="Seminars"
          aria-pressed="false"
          class="px-3 py-1.5 rounded-md text-xs font-semibold border transition cursor-pointer bg-slate-50 text-[#0B2A5B] border-slate-200 hover:bg-slate-100"
        >
          Seminars
        </button>
        <button
          type="button"
          data-action="filter-category"
          data-category="Conferences"
          aria-pressed="false"
          class="px-3 py-1.5 rounded-md text-xs font-semibold border transition cursor-pointer bg-slate-50 text-[#0B2A5B] border-slate-200 hover:bg-slate-100"
        >
          Conferences
        </button>
        <button
          type="button"
          data-action="filter-category"
          data-category="Official Business"
          aria-pressed="false"
          class="px-3 py-1.5 rounded-md text-xs font-semibold border transition cursor-pointer bg-slate-50 text-[#0B2A5B] border-slate-200 hover:bg-slate-100"
        >
          Official Business
        </button>
        <button
          type="button"
          data-action="filter-category"
          data-category="Other Activities"
          aria-pressed="false"
          class="px-3 py-1.5 rounded-md text-xs font-semibold border transition cursor-pointer bg-slate-50 text-[#0B2A5B] border-slate-200 hover:bg-slate-100"
        >
          Other Activities
        </button>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 3. MONTHLY CALENDAR & UPCOMING EVENTS                               --}}
    {{-- =================================================================== --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
      {{-- Monthly Calendar (Monday to Sunday) --}}
      <section aria-label="Monthly Calendar" class="xl:col-span-8 bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="calendar" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 id="joCalGridHeading" class="text-sm font-bold text-[#0B2A5B]">December 2026</h2>
          </div>
          <span class="text-[11px] font-medium text-[#64748B]">Click any event item to view full details</span>
        </div>

        <div class="overflow-x-auto jo-cal-scroll">
          <div class="min-w-[640px]">
            {{-- Monday to Sunday Header --}}
            <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Mon</div>
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Tue</div>
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Wed</div>
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Thu</div>
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Fri</div>
              <div class="py-2.5 px-2 text-center border-r border-slate-200/70">Sat</div>
              <div class="py-2.5 px-2 text-center">Sun</div>
            </div>

            {{-- Calendar Day Cells --}}
            <div id="joCalGridBody" class="grid grid-cols-7 divide-x divide-y divide-slate-200/80"></div>
          </div>
        </div>
      </section>

      {{-- Upcoming Events List --}}
      <aside aria-label="Upcoming Events" class="xl:col-span-4 bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="calendar-range" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Upcoming Events</h2>
          </div>
          <span id="joCalUpcomingCount" class="text-[11px] font-semibold text-[#64748B] tabular-nums">0 events</span>
        </div>

        <div id="joCalUpcomingList" class="divide-y divide-slate-100 max-h-[540px] overflow-y-auto jo-cal-scroll"></div>
      </aside>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 4. EVENT DETAILS MODAL                                                --}}
  {{-- ===================================================================== --}}
  <div id="joCalDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="joCalDetailsModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-details-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="joCalDetailsModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Event Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Authorized schedule information (read-only).</p>
          </div>
          <button
            type="button"
            data-action="close-details-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Event Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto jo-cal-scroll">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
            <span id="joCalModalCategoryBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
            <span id="joCalModalStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border bg-emerald-50 text-emerald-700 border-emerald-200"></span>
          </div>

          <div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Event Title</p>
            <p id="joCalModalTitle" class="text-sm font-bold text-[#0B2A5B] mt-1 leading-snug"></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Date</p>
              <p id="joCalModalDate" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Event Category</p>
              <p id="joCalModalCategoryText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Start Time</p>
              <p id="joCalModalStartTime" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">End Time</p>
              <p id="joCalModalEndTime" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Venue or Location</p>
              <p id="joCalModalLocation" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Organizer</p>
              <p id="joCalModalOrganizer" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Event Status</p>
              <p id="joCalModalStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Event Description</p>
            <p id="joCalModalDescription" class="text-xs text-[#1E293B] mt-1.5 leading-relaxed"></p>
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
@endsection

@push('scripts')
  <script>
    (function () {
      'use strict';

      /* -------------------------------------------------------------------
       * 1. STATE & AUTHORIZED SAMPLE CALENDAR EVENTS (JO / NON-REGULAR STAFF)
       * ------------------------------------------------------------------- */
      const STATE = {
        todayIso: '2026-12-16',
        viewYear: 2026,
        viewMonthIndex: 11, // 0-indexed: 11 = December 2026
        selectedCategory: 'All Events',
        events: [
          {
            id: 'CAL-701',
            title: 'Regional Staff Briefing & Schedule Sync',
            description: 'General briefing on weekly work priorities, task submission timelines, and office coordination reminders.',
            category: 'Meetings',
            date: '2026-12-17',
            startTime: '09:00 AM',
            endTime: '10:30 AM',
            location: 'Main Conference Room',
            organizer: 'Regional Secretariat',
            status: 'Scheduled',
          },
          {
            id: 'CAL-702',
            title: 'Document Encoding & Records Quality Workshop',
            description: 'Practical walkthrough on standardized file naming, checklist verification, and accurate record encoding.',
            category: 'Training',
            date: '2026-12-18',
            startTime: '01:30 PM',
            endTime: '03:30 PM',
            location: 'Records Unit Training Room',
            organizer: 'Records Management Unit',
            status: 'Confirmed',
          },
          {
            id: 'CAL-703',
            title: 'Workplace Safety & Data Privacy Orientation',
            description: 'Informational seminar covering office safety practices, workstation ergonomics, and handling personal data responsibly.',
            category: 'Seminars',
            date: '2026-12-21',
            startTime: '09:00 AM',
            endTime: '11:30 AM',
            location: 'Regional Hall A',
            organizer: 'Administrative Support Unit',
            status: 'Scheduled',
          },
          {
            id: 'CAL-704',
            title: 'Year-End Operations & Service Review Conference',
            description: 'Open session reviewing completed milestones, workflow updates, and year-end calendar schedules.',
            category: 'Conferences',
            date: '2026-12-22',
            startTime: '08:30 AM',
            endTime: '12:00 PM',
            location: 'Main Auditorium',
            organizer: 'Regional Program Committee',
            status: 'Scheduled',
          },
          {
            id: 'CAL-705',
            title: 'Year-End Document Cut-Off & Archiving',
            description: 'Official deadline activity for submitting pending physical document batches and completing archive indexing.',
            category: 'Official Business',
            date: '2026-12-28',
            startTime: '08:00 AM',
            endTime: '05:00 PM',
            location: 'Records & Archives Section',
            organizer: 'Records & Archives Section',
            status: 'Scheduled',
          },
          {
            id: 'CAL-706',
            title: 'Office Clean-Up & Workspace Readiness Day',
            description: 'Scheduled group activity for organizing work files, clearing temporary slips, and preparing workspaces for the new year.',
            category: 'Other Activities',
            date: '2026-12-29',
            startTime: '02:00 PM',
            endTime: '04:30 PM',
            location: 'Regional Office Premises',
            organizer: 'General Services Team',
            status: 'Confirmed',
          },
          {
            id: 'CAL-707',
            title: 'New Year Kickoff Briefing',
            description: 'Opening schedule briefing for January work assignments and calendar milestones.',
            category: 'Meetings',
            date: '2027-01-05',
            startTime: '09:00 AM',
            endTime: '10:00 AM',
            location: 'Main Conference Room',
            organizer: 'Regional Secretariat',
            status: 'Scheduled',
          },
        ],
      };

      /* -------------------------------------------------------------------
       * 2. CATEGORY VISUAL STYLES & UTILITIES
       * ------------------------------------------------------------------- */
      const CATEGORY_STYLES = {
        Meetings: {
          pill: 'bg-blue-50 text-[#0041A5] border-blue-200 hover:bg-blue-100/70',
          badge: 'bg-blue-50 text-[#0041A5] border-blue-200',
        },
        Training: {
          pill: 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100/70',
          badge: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        },
        Seminars: {
          pill: 'bg-indigo-50 text-[#0B2A5B] border-indigo-200 hover:bg-indigo-100/70',
          badge: 'bg-indigo-50 text-[#0B2A5B] border-indigo-200',
        },
        Conferences: {
          pill: 'bg-amber-50 text-amber-800 border-amber-200 hover:bg-amber-100/70',
          badge: 'bg-amber-50 text-amber-800 border-amber-200',
        },
        'Official Business': {
          pill: 'bg-slate-100 text-[#0B2A5B] border-slate-300 hover:bg-slate-200/70',
          badge: 'bg-slate-100 text-[#0B2A5B] border-slate-300',
        },
        'Other Activities': {
          pill: 'bg-sky-50 text-sky-800 border-sky-200 hover:bg-sky-100/70',
          badge: 'bg-sky-50 text-sky-800 border-sky-200',
        },
      };

      const Utils = {
        escapeHtml(value) {
          return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
        },
        pad2(n) {
          return String(n).padStart(2, '0');
        },
        toIsoDate(year, monthIndex, day) {
          return `${year}-${this.pad2(monthIndex + 1)}-${this.pad2(day)}`;
        },
        parseIsoDate(isoStr) {
          if (!isoStr) return null;
          const [y, m, d] = isoStr.split('-').map(Number);
          if (!y || !m || !d) return null;
          const dt = new Date(y, m - 1, d);
          return Number.isNaN(dt.getTime()) ? null : dt;
        },
        formatMonthYear(year, monthIndex) {
          const dt = new Date(year, monthIndex, 1);
          return dt.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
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
        getCategoryStyle(category) {
          return CATEGORY_STYLES[category] || CATEGORY_STYLES['Other Activities'];
        },
        refreshIcons() {
          if (window.lucide) window.lucide.createIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 3. FILTERING & HELPERS
       * ------------------------------------------------------------------- */
      function getCategoryFilteredEvents() {
        if (STATE.selectedCategory === 'All Events') {
          return [...STATE.events];
        }
        return STATE.events.filter((ev) => ev.category === STATE.selectedCategory);
      }

      function getUpcomingEvents() {
        return getCategoryFilteredEvents()
          .filter((ev) => ev.date >= STATE.todayIso)
          .sort((a, b) => String(a.date).localeCompare(String(b.date)));
      }

      /* -------------------------------------------------------------------
       * 4. RENDERERS
       * ------------------------------------------------------------------- */
      const Renderer = {
        headerAndFilters() {
          const label = Utils.formatMonthYear(STATE.viewYear, STATE.viewMonthIndex);
          const monthLabelEl = document.getElementById('joCalMonthYearLabel');
          const gridHeadingEl = document.getElementById('joCalGridHeading');
          const filterStatusEl = document.getElementById('joCalFilterStatus');

          if (monthLabelEl) monthLabelEl.textContent = label;
          if (gridHeadingEl) gridHeadingEl.textContent = label;
          if (filterStatusEl) filterStatusEl.textContent = `Showing: ${STATE.selectedCategory}`;

          const buttons = document.querySelectorAll('#joCalCategoryFilters [data-category]');
          buttons.forEach((btn) => {
            const cat = btn.getAttribute('data-category');
            const active = cat === STATE.selectedCategory;
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            btn.className = active
              ? 'px-3 py-1.5 rounded-md text-xs font-semibold border transition cursor-pointer bg-[#0041A5] text-white border-[#0041A5]'
              : 'px-3 py-1.5 rounded-md text-xs font-semibold border transition cursor-pointer bg-slate-50 text-[#0B2A5B] border-slate-200 hover:bg-slate-100';
          });
        },

        calendarGrid() {
          const gridEl = document.getElementById('joCalGridBody');
          if (!gridEl) return;

          const year = STATE.viewYear;
          const monthIndex = STATE.viewMonthIndex;
          const firstDayOfMonth = new Date(year, monthIndex, 1);
          // Convert Sunday=0..Saturday=6 into Monday=0..Sunday=6
          const leadingBlanks = (firstDayOfMonth.getDay() + 6) % 7;
          const daysInMonth = new Date(year, monthIndex + 1, 0).getDate();
          const totalCells = Math.ceil((leadingBlanks + daysInMonth) / 7) * 7;

          const filteredEvents = getCategoryFilteredEvents();
          const eventsByDate = {};
          filteredEvents.forEach((ev) => {
            if (!eventsByDate[ev.date]) eventsByDate[ev.date] = [];
            eventsByDate[ev.date].push(ev);
          });

          const cells = [];
          for (let idx = 0; idx < totalCells; idx++) {
            const dayNum = idx - leadingBlanks + 1;
            if (dayNum < 1 || dayNum > daysInMonth) {
              cells.push(`
                <div class="min-h-[104px] bg-slate-50/70 p-2"></div>
              `);
              continue;
            }

            const iso = Utils.toIsoDate(year, monthIndex, dayNum);
            const isToday = iso === STATE.todayIso;
            const dayEvents = eventsByDate[iso] || [];

            const dayNumberBadge = isToday
              ? `<span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#0041A5] text-white text-xs font-bold tabular-nums">${dayNum}</span>`
              : `<span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-semibold text-[#0B2A5B] tabular-nums">${dayNum}</span>`;

            const eventItemsHtml = dayEvents.map((ev) => {
              const style = Utils.getCategoryStyle(ev.category);
              return `
                <button
                  type="button"
                  data-action="open-event"
                  data-event-id="${Utils.escapeHtml(ev.id)}"
                  class="w-full text-left px-2 py-1 rounded border text-[11px] font-semibold leading-tight truncate transition cursor-pointer ${style.pill}"
                  title="${Utils.escapeHtml(ev.title)}"
                >
                  ${Utils.escapeHtml(ev.title)}
                </button>
              `;
            }).join('');

            const cellBg = isToday ? 'bg-blue-50/35' : 'bg-white';

            cells.push(`
              <div class="min-h-[104px] ${cellBg} p-2 flex flex-col gap-1.5">
                <div class="flex items-center justify-between gap-1">
                  ${dayNumberBadge}
                  ${isToday ? '<span class="text-[10px] font-bold text-[#0041A5] uppercase">Today</span>' : ''}
                </div>
                <div class="space-y-1">
                  ${eventItemsHtml}
                </div>
              </div>
            `);
          }

          gridEl.innerHTML = cells.join('');
        },

        upcomingList() {
          const listEl = document.getElementById('joCalUpcomingList');
          const countEl = document.getElementById('joCalUpcomingCount');
          if (!listEl) return;

          const upcoming = getUpcomingEvents();

          if (countEl) {
            countEl.textContent = `${upcoming.length} ${upcoming.length === 1 ? 'event' : 'events'}`;
          }

          if (!upcoming.length) {
            listEl.innerHTML = `
              <div class="py-10 px-4 text-center space-y-1">
                <p class="text-xs font-bold text-[#0B2A5B]">No upcoming events found</p>
                <p class="text-[11px] text-[#64748B]">There are no scheduled events matching the selected category from today onward.</p>
              </div>
            `;
            return;
          }

          listEl.innerHTML = upcoming.map((ev) => {
            const style = Utils.getCategoryStyle(ev.category);
            return `
              <button
                type="button"
                data-action="open-event"
                data-event-id="${Utils.escapeHtml(ev.id)}"
                class="w-full text-left p-4 hover:bg-slate-50/80 transition cursor-pointer block space-y-1.5"
              >
                <div class="flex items-start justify-between gap-2">
                  <p class="text-xs font-bold text-[#0B2A5B] leading-snug">${Utils.escapeHtml(ev.title)}</p>
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border shrink-0 ${style.badge}">
                    ${Utils.escapeHtml(ev.category)}
                  </span>
                </div>

                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-[#475569] tabular-nums">
                  <span class="inline-flex items-center gap-1">
                    <i data-lucide="calendar" class="w-3 h-3 text-[#0041A5]"></i>
                    <span>${Utils.escapeHtml(Utils.formatShortDate(ev.date))}</span>
                  </span>
                  <span class="inline-flex items-center gap-1">
                    <i data-lucide="clock" class="w-3 h-3 text-[#0041A5]"></i>
                    <span>${Utils.escapeHtml(ev.startTime)} – ${Utils.escapeHtml(ev.endTime)}</span>
                  </span>
                </div>

                <p class="text-[11px] text-[#64748B] inline-flex items-center gap-1">
                  <i data-lucide="map-pin" class="w-3 h-3 text-slate-400 shrink-0"></i>
                  <span>${Utils.escapeHtml(ev.location || 'Location to be announced')}</span>
                </p>
              </button>
            `;
          }).join('');
        },

        all() {
          this.headerAndFilters();
          this.calendarGrid();
          this.upcomingList();
          Utils.refreshIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 5. EVENT DETAILS MODAL
       * ------------------------------------------------------------------- */
      const DetailsModal = {
        open(eventId) {
          const ev = STATE.events.find((item) => item.id === eventId);
          if (!ev) return;

          const style = Utils.getCategoryStyle(ev.category);
          const catBadge = document.getElementById('joCalModalCategoryBadge');
          const statusBadge = document.getElementById('joCalModalStatusBadge');

          if (catBadge) {
            catBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${style.badge}`;
            catBadge.textContent = ev.category;
          }
          if (statusBadge) {
            statusBadge.textContent = ev.status || 'Scheduled';
          }

          document.getElementById('joCalModalTitle').textContent = ev.title;
          document.getElementById('joCalModalDate').textContent = Utils.formatLongDate(ev.date);
          document.getElementById('joCalModalCategoryText').textContent = ev.category;
          document.getElementById('joCalModalStartTime').textContent = ev.startTime || '—';
          document.getElementById('joCalModalEndTime').textContent = ev.endTime || '—';
          document.getElementById('joCalModalLocation').textContent = ev.location || '—';
          document.getElementById('joCalModalOrganizer').textContent = ev.organizer || '—';
          document.getElementById('joCalModalStatusText').textContent = ev.status || 'Scheduled';
          document.getElementById('joCalModalDescription').textContent = ev.description || 'No description provided.';

          const modal = document.getElementById('joCalDetailsModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          const modal = document.getElementById('joCalDetailsModal');
          if (modal) modal.classList.add('hidden');
          document.body.classList.remove('overflow-hidden');
        },
      };

      /* -------------------------------------------------------------------
       * 6. NAVIGATION & EVENT LISTENERS
       * ------------------------------------------------------------------- */
      function shiftMonth(delta) {
        const dt = new Date(STATE.viewYear, STATE.viewMonthIndex + delta, 1);
        STATE.viewYear = dt.getFullYear();
        STATE.viewMonthIndex = dt.getMonth();
        Renderer.all();
      }

      function jumpToToday() {
        const todayDt = Utils.parseIsoDate(STATE.todayIso) || new Date();
        STATE.viewYear = todayDt.getFullYear();
        STATE.viewMonthIndex = todayDt.getMonth();
        Renderer.all();
      }

      document.addEventListener('click', (event) => {
        const actionEl = event.target.closest('[data-action]');
        if (!actionEl) return;

        const action = actionEl.getAttribute('data-action');
        if (action === 'prev-month') {
          shiftMonth(-1);
        } else if (action === 'next-month') {
          shiftMonth(1);
        } else if (action === 'today-month') {
          jumpToToday();
        } else if (action === 'filter-category') {
          const category = actionEl.getAttribute('data-category');
          if (category) {
            STATE.selectedCategory = category;
            Renderer.all();
          }
        } else if (action === 'open-event') {
          DetailsModal.open(actionEl.getAttribute('data-event-id'));
        } else if (action === 'close-details-modal') {
          DetailsModal.close();
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          DetailsModal.close();
        }
      });

      document.addEventListener('DOMContentLoaded', () => {
        Renderer.all();
      });
    })();
  </script>
@endpush