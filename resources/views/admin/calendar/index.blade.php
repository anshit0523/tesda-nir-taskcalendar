@extends('layouts.main')

@section('title', 'Calendar Management')
@section('breadcrumb', 'Calendar Management')
@section('page_title', 'Calendar Management')

@push('styles')
  <style>
    .calendar-grid-cell {
      min-height: 112px;
      transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    @media (max-width: 640px) {
      .calendar-grid-cell {
        min-height: 76px;
      }
    }
    .content-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .content-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }
    .content-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }
    .content-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
    .calendar-scroll::-webkit-scrollbar {
      width: 5px;
      height: 5px;
    }
    .calendar-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }
    .calendar-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }
    .calendar-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
@endpush

@section('content')
  <!-- Independent Scrollable Content Container (Keeps Sidebar Steady) -->
  <div class="h-[calc(100vh-5.5rem)] overflow-y-auto pr-1.5 content-scroll">
    <!-- ===================================================================== -->
    <!-- 2. PAGE HEADER & CALENDAR NAVIGATION CONTROLS                         -->
    <!-- ===================================================================== -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-200">
      <div>
        <p class="text-xs text-[#64748B]">
          Manage regional office events, meetings, and official activities across <span class="font-semibold text-[#1E293B]">TESDA NIR</span>.
        </p>
      </div>

      <!-- Month Navigation & Add Event Toolbar -->
      <div class="flex flex-wrap items-center gap-2.5">
        <!-- Month Switcher Pill -->
        <div class="inline-flex items-center bg-white border border-slate-300 rounded-lg shadow-2xs overflow-hidden">
          <button
            type="button"
            onclick="navigateMonth(-1)"
            class="px-2.5 py-2 text-[#1E293B] hover:bg-slate-100 hover:text-[#0041A5] transition cursor-pointer"
            title="Previous Month"
            aria-label="Previous Month"
          >
            <i data-lucide="chevron-left" class="w-4 h-4"></i>
          </button>

          <div class="px-3.5 py-1.5 border-x border-slate-200 min-w-[148px] text-center">
            <span id="currentMonthYearLabel" class="text-xs font-bold text-[#0B2A5B] tracking-wide">
              December 2026
            </span>
          </div>

          <button
            type="button"
            onclick="navigateMonth(1)"
            class="px-2.5 py-2 text-[#1E293B] hover:bg-slate-100 hover:text-[#0041A5] transition cursor-pointer"
            title="Next Month"
            aria-label="Next Month"
          >
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Today Button -->
        <button
          type="button"
          onclick="goToToday()"
          class="px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-50 hover:border-slate-400 text-[#1E293B] text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
        >
          <i data-lucide="calendar-check-2" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          <span>Today</span>
        </button>

        <!-- Add Event Primary Button -->
        <button
          type="button"
          onclick="openAddEventModal()"
          class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
        >
          <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
          <span>Add Event</span>
        </button>
      </div>
    </div>

    <!-- Simulated Toast Feedback Banner -->
    <div id="calendarToastBanner" class="hidden mt-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-center justify-between shadow-2xs">
      <div class="flex items-center gap-2.5">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-700 shrink-0"></i>
        <span id="calendarToastMessage" class="font-medium">Action completed successfully.</span>
      </div>
      <button type="button" onclick="hideCalendarToast()" class="text-emerald-700 hover:text-emerald-950 cursor-pointer" aria-label="Dismiss notification">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
      </button>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. CALENDAR OVERVIEW STATISTICS (4 COMPACT KPI CARDS)                 -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
      <!-- Total Events -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 border-t-2 border-t-[#0B2A5B] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Total Events</p>
          <p id="kpiTotalEvents" class="text-2xl font-bold text-[#0B2A5B] mt-1">10</p>
          <p class="text-[11px] text-[#64748B] mt-1">Recorded regional activities</p>
        </div>
        <div class="p-2.5 rounded-lg bg-slate-100 text-[#0B2A5B]">
          <i data-lucide="calendar-days" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Pending Approval -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 border-t-2 border-t-[#F59E0B] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Pending Approval</p>
          <p id="kpiPendingEvents" class="text-2xl font-bold text-amber-600 mt-1">3</p>
          <p class="text-[11px] text-[#64748B] mt-1">Awaiting director clearance</p>
        </div>
        <div class="p-2.5 rounded-lg bg-amber-50 text-amber-600">
          <i data-lucide="clock" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Approved Events -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 border-t-2 border-t-emerald-600 hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Approved Events</p>
          <p id="kpiApprovedEvents" class="text-2xl font-bold text-emerald-700 mt-1">5</p>
          <p class="text-[11px] text-[#64748B] mt-1">Cleared & official schedule</p>
        </div>
        <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-700">
          <i data-lucide="badge-check" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Upcoming Events -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 border-t-2 border-t-[#0041A5] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Upcoming Events</p>
          <p id="kpiUpcomingEvents" class="text-2xl font-bold text-[#0041A5] mt-1">6</p>
          <p class="text-[11px] text-[#64748B] mt-1">Scheduled from today onward</p>
        </div>
        <div class="p-2.5 rounded-lg bg-blue-50 text-[#0041A5]">
          <i data-lucide="calendar-clock" class="w-4 h-4"></i>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 10. SEARCH & FILTERS TOOLBAR                                          -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 mt-5 shadow-2xs">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search by Event Title -->
        <div class="lg:col-span-5">
          <label for="calendarSearchInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search Events
          </label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </div>
            <input
              type="text"
              id="calendarSearchInput"
              placeholder="Search by event title, venue, or memorandum ref..."
              oninput="applyCalendarFilters()"
              class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Filter by Event Category -->
        <div class="lg:col-span-3">
          <label for="calendarCategoryFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Event Category
          </label>
          <select
            id="calendarCategoryFilter"
            onchange="applyCalendarFilters()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Categories</option>
            <option value="Meeting">Meeting</option>
            <option value="Training">Training</option>
            <option value="Seminar">Seminar</option>
            <option value="Conference">Conference</option>
            <option value="Official Business">Official Business</option>
            <option value="Other">Other</option>
          </select>
        </div>

        <!-- Filter by Approval Status -->
        <div class="lg:col-span-2">
          <label for="calendarStatusFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Approval Status
          </label>
          <select
            id="calendarStatusFilter"
            onchange="applyCalendarFilters()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Statuses</option>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
            <option value="Cancelled">Cancelled</option>
            <option value="Completed">Completed</option>
          </select>
        </div>

        <!-- Clear Filters Button -->
        <div class="lg:col-span-2">
          <button
            type="button"
            onclick="clearCalendarFilters()"
            class="w-full px-3 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-lg inline-flex items-center justify-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Clear Filters</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 4, 5, 6 & 7. MAIN WORKSPACE: MONTHLY CALENDAR + RIGHT SIDEBAR PANELS  -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 mt-5 mb-4 items-start">
      
      <!-- LEFT / MAIN COLUMN: MONTHLY CALENDAR & LEGEND (8 Columns on XL) -->
      <div class="xl:col-span-8 space-y-4">
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
          <!-- Calendar Top Bar -->
          <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <i data-lucide="calendar" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">Regional Office Master Schedule</h2>
              <span id="filteredEventCountBadge" class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-blue-50 text-[#0041A5] border border-blue-100">
                10 events
              </span>
            </div>
            <p class="text-[11px] text-[#64748B]">
              Click any date to inspect its agenda, or click an event pill for full details.
            </p>
          </div>

          <!-- Weekday Header Row (Sunday through Saturday) -->
          <div class="grid grid-cols-7 bg-[#0B2A5B] text-white text-[11px] font-bold uppercase tracking-wider text-center">
            <div class="py-2.5 border-r border-white/10 text-amber-300">Sun</div>
            <div class="py-2.5 border-r border-white/10">Mon</div>
            <div class="py-2.5 border-r border-white/10">Tue</div>
            <div class="py-2.5 border-r border-white/10">Wed</div>
            <div class="py-2.5 border-r border-white/10">Thu</div>
            <div class="py-2.5 border-r border-white/10">Fri</div>
            <div class="py-2.5 text-amber-300">Sat</div>
          </div>

          <!-- Dynamic Monthly Date Matrix -->
          <div id="monthlyCalendarGrid" class="grid grid-cols-7 bg-slate-200 gap-px">
            <!-- Rendered dynamically by JavaScript -->
          </div>
        </div>

        <!-- 6. CALENDAR LEGEND (CATEGORIES & APPROVAL STATUSES) -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <!-- Category Legend -->
            <div>
              <p class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B] mb-2">Event Categories</p>
              <div class="flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-blue-50 text-[#0041A5] border border-blue-200">
                  <span class="w-2 h-2 rounded-full bg-[#0041A5]"></span> Meeting
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                  <span class="w-2 h-2 rounded-full bg-emerald-600"></span> Training
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-indigo-50 text-indigo-800 border border-indigo-200">
                  <span class="w-2 h-2 rounded-full bg-indigo-600"></span> Seminar
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-purple-50 text-purple-800 border border-purple-200">
                  <span class="w-2 h-2 rounded-full bg-purple-600"></span> Conference
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-amber-50 text-amber-800 border border-amber-200">
                  <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span> Official Business
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
                  <span class="w-2 h-2 rounded-full bg-slate-500"></span> Other
                </span>
              </div>
            </div>

            <!-- Status Legend -->
            <div>
              <p class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B] mb-2">Approval Status Indicators</p>
              <div class="flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-100/80 text-amber-800">
                  <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> Pending
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100/80 text-emerald-800">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Approved
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-100/80 text-rose-800">
                  <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> Rejected
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-200/80 text-slate-700">
                  <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span> Cancelled
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-100/80 text-[#0B2A5B]">
                  <span class="w-1.5 h-1.5 rounded-full bg-[#0041A5]"></span> Completed
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT COLUMN: SELECTED DATE AGENDA + UPCOMING EVENTS PANEL (4 Columns on XL) -->
      <div class="xl:col-span-4 space-y-5">
        
        <!-- Selected Date Scheduled Events Card -->
        <div class="bg-white rounded-xl border border-slate-200 border-t-4 border-t-[#0041A5] overflow-hidden shadow-2xs">
          <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
            <div>
              <span class="text-[10px] font-bold uppercase tracking-wider text-[#0041A5]">Selected Date Agenda</span>
              <h3 id="selectedDateHeading" class="text-sm font-bold text-[#0B2A5B]">December 15, 2026</h3>
            </div>
            <button
              type="button"
              onclick="openAddEventModalForSelectedDate()"
              class="px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-[#0041A5] text-[11px] font-semibold rounded-lg inline-flex items-center gap-1 transition cursor-pointer"
              title="Schedule event on this date"
            >
              <i data-lucide="plus" class="w-3.5 h-3.5"></i>
              <span>Schedule</span>
            </button>
          </div>

          <div id="selectedDateEventsList" class="divide-y divide-slate-100 max-h-[300px] overflow-y-auto calendar-scroll">
            <!-- Rendered dynamically by JavaScript -->
          </div>
        </div>

        <!-- 7. UPCOMING EVENTS PANEL -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
          <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
            <div class="flex items-center gap-2">
              <i data-lucide="calendar-range" class="w-4 h-4 text-[#0041A5]"></i>
              <h3 class="text-sm font-bold text-[#0B2A5B]">Upcoming Events</h3>
            </div>
            @if(Route::has('admin.calendar.approvals'))
              <a href="{{ route('admin.calendar.approvals') }}" class="text-xs font-semibold text-[#0041A5] hover:underline inline-flex items-center gap-1">
                <span>View All Events</span>
                <i data-lucide="arrow-right" class="w-3 h-3"></i>
              </a>
            @else
              <button type="button" onclick="clearCalendarFilters(); goToToday();" class="text-xs font-semibold text-[#0041A5] hover:underline inline-flex items-center gap-1 cursor-pointer">
                <span>View All Events</span>
                <i data-lucide="arrow-right" class="w-3 h-3"></i>
              </button>
            @endif
          </div>

          <div id="upcomingEventsList" class="divide-y divide-slate-100 max-h-[420px] overflow-y-auto calendar-scroll">
            <!-- Rendered dynamically by JavaScript -->
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 8. ADD / EDIT EVENT MODAL                                             -->
  <!-- ===================================================================== -->
  <div id="eventFormModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="event-form-modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeAddEventModal()"></div>

    <!-- Centering Wrapper -->
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-2xl transform overflow-hidden rounded-2xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0041A5] transition-all">
        
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/70">
          <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-blue-50 border border-blue-100 text-[#0041A5]">
              <i data-lucide="calendar-plus" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h3 class="text-base font-bold text-[#0B2A5B]" id="event-form-modal-title">Add New Calendar Event</h3>
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded bg-[#0B2A5B] text-white">
                  TESDA NIR
                </span>
              </div>
              <p class="text-xs text-[#64748B] mt-0.5">Schedule an official regional activity and assign participating personnel.</p>
            </div>
          </div>

          <button
            type="button"
            onclick="closeAddEventModal()"
            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer"
            aria-label="Close modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Client-Side Validation Alert -->
        <div id="eventFormValidationAlert" class="hidden mx-6 mt-4 px-3.5 py-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-2">
          <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0 mt-0.5"></i>
          <span id="eventFormValidationMessage">Please complete all required fields before saving.</span>
        </div>

        <!-- Event Form -->
        <form id="calendarEventForm" onsubmit="handleSaveEventSubmit(event)" novalidate>
          <input type="hidden" id="editingEventId" value="">

          <div class="px-6 py-5 space-y-6 max-h-[75vh] overflow-y-auto calendar-scroll">
            
            <!-- Section 1: Event Details -->
            <div>
              <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-100">
                <i data-lucide="file-text" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Event Information</h4>
              </div>

              <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                  <!-- Event Title -->
                  <div class="sm:col-span-8">
                    <label for="eventTitleInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Event Title <span class="text-rose-600">*</span>
                    </label>
                    <input
                      type="text"
                      id="eventTitleInput"
                      required
                      placeholder="e.g., NIR Regional Management Committee Meeting"
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                  </div>

                  <!-- Event Category -->
                  <div class="sm:col-span-4">
                    <label for="eventCategoryInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Event Category <span class="text-rose-600">*</span>
                    </label>
                    <select
                      id="eventCategoryInput"
                      required
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                      <option value="" disabled selected>Select category</option>
                      <option value="Meeting">Meeting</option>
                      <option value="Training">Training</option>
                      <option value="Seminar">Seminar</option>
                      <option value="Conference">Conference</option>
                      <option value="Official Business">Official Business</option>
                      <option value="Other">Other</option>
                    </select>
                  </div>
                </div>

                <!-- Description -->
                <div>
                  <label for="eventDescriptionInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Description <span class="text-rose-600">*</span>
                  </label>
                  <textarea
                    id="eventDescriptionInput"
                    rows="3"
                    required
                    placeholder="Provide agenda highlights, objectives, and expected attendees..."
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition resize-y"
                  ></textarea>
                </div>

                <!-- Start Date, Start Time, End Date, End Time -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                  <div>
                    <label for="eventStartDateInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Start Date <span class="text-rose-600">*</span>
                    </label>
                    <input
                      type="date"
                      id="eventStartDateInput"
                      required
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                  </div>

                  <div>
                    <label for="eventStartTimeInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Start Time <span class="text-rose-600">*</span>
                    </label>
                    <input
                      type="time"
                      id="eventStartTimeInput"
                      required
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                  </div>

                  <div>
                    <label for="eventEndDateInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      End Date <span class="text-rose-600">*</span>
                    </label>
                    <input
                      type="date"
                      id="eventEndDateInput"
                      required
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                  </div>

                  <div>
                    <label for="eventEndTimeInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      End Time <span class="text-rose-600">*</span>
                    </label>
                    <input
                      type="time"
                      id="eventEndTimeInput"
                      required
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                  </div>
                </div>

                <!-- Venue & Memorandum Reference -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label for="eventVenueInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Venue <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                      <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                      </div>
                      <input
                        type="text"
                        id="eventVenueInput"
                        required
                        placeholder="e.g., Executive Conference Room, TESDA NIR"
                        class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                      >
                    </div>
                  </div>

                  <div>
                    <label for="eventMemoRefInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Memorandum Reference No. <span class="text-[11px] font-normal text-[#64748B]">(optional)</span>
                    </label>
                    <div class="relative">
                      <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i data-lucide="hash" class="w-3.5 h-3.5"></i>
                      </div>
                      <input
                        type="text"
                        id="eventMemoRefInput"
                        placeholder="e.g., RO-NIR-MEMO-2026-148"
                        class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                      >
                    </div>
                  </div>
                </div>

                <!-- Memorandum Attachment (Optional) -->
                <div>
                  <label for="eventMemoAttachmentInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Memorandum Attachment <span class="text-[11px] font-normal text-[#64748B]">(optional)</span>
                  </label>
                  <div class="flex items-center gap-2">
                    <label for="eventMemoAttachmentInput" class="flex-1 flex items-center justify-between px-3 py-2 text-xs bg-[#F8FAFC] hover:bg-slate-100 border border-dashed border-slate-300 hover:border-[#0041A5] rounded-lg cursor-pointer transition">
                      <span class="flex items-center gap-2 min-w-0">
                        <i data-lucide="paperclip" class="w-3.5 h-3.5 text-[#0041A5] shrink-0"></i>
                        <span id="memoAttachmentFilename" class="text-[#64748B] truncate">Attach signed Regional Memorandum (PDF, DOCX, JPG)...</span>
                      </span>
                      <span class="px-2 py-0.5 bg-white border border-slate-200 rounded text-[11px] font-semibold text-[#0B2A5B] shrink-0 ml-2">
                        Browse
                      </span>
                    </label>
                    <button type="button" id="clearMemoAttachmentBtn" onclick="clearMemoAttachment()" class="hidden p-2 text-slate-400 hover:text-rose-600 border border-slate-200 rounded-lg transition cursor-pointer" title="Remove attachment">
                      <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>
                  <input
                    type="file"
                    id="eventMemoAttachmentInput"
                    accept=".pdf,.doc,.docx,.png,.jpg,.jpeg"
                    onchange="handleMemoAttachmentChange(this)"
                    class="hidden"
                  >
                </div>
              </div>
            </div>

            <!-- Section 2: Participants (Searchable Multi-Select Personnel List) -->
            <div>
              <div class="flex items-center justify-between pb-2 mb-3.5 border-b border-slate-100">
                <div class="flex items-center gap-2">
                  <i data-lucide="users" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                  <h4 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Event Participants</h4>
                </div>
                <span id="selectedParticipantsCount" class="text-[11px] font-semibold text-[#0041A5]">0 selected</span>
              </div>

              <div>
                <label for="participantSearchInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                  Select Personnel <span class="text-rose-600">*</span>
                </label>

                <div class="relative" id="participantDropdownWrapper">
                  <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                      <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </div>
                    <input
                      type="text"
                      id="participantSearchInput"
                      autocomplete="off"
                      placeholder="Search TESDA NIR personnel by name, division (ORD/ROD/FASD), or position..."
                      onfocus="openParticipantDropdown()"
                      oninput="filterParticipantDropdown(this.value)"
                      class="w-full pl-9 pr-8 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                    <button
                      type="button"
                      onclick="toggleParticipantDropdown()"
                      class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-slate-600 cursor-pointer"
                      aria-label="Toggle personnel list"
                    >
                      <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>

                  <!-- Dropdown Options -->
                  <div
                    id="participantDropdownMenu"
                    class="hidden absolute z-30 mt-1 w-full max-h-48 overflow-y-auto rounded-xl bg-white border border-slate-200 shadow-lg divide-y divide-slate-100 calendar-scroll"
                  >
                    <!-- Populated dynamically from samplePersonnel -->
                  </div>
                </div>

                <!-- Selected Participants Chips Box -->
                <div class="mt-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                  <div id="selectedParticipantsChips" class="flex flex-wrap gap-2 min-h-[28px] items-center">
                    <p class="text-[11px] text-slate-400 italic">No participants selected yet. Search and click staff above.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal Footer Buttons -->
          <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
            <button
              type="button"
              onclick="closeAddEventModal()"
              class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-lg transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
            >
              <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
              <span id="saveEventButtonLabel">Save Event</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 9. EVENT DETAILS MODAL                                                -->
  <!-- ===================================================================== -->
  <div id="eventDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="event-details-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeEventDetailsModal()"></div>

    <!-- Centering Wrapper -->
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-2xl transform overflow-hidden rounded-2xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0B2A5B] transition-all">
        
        <!-- Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/80">
          <div class="space-y-1.5 pr-4">
            <div class="flex flex-wrap items-center gap-2">
              <span id="detailCategoryBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200">
                Meeting
              </span>
              <span id="detailStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                Approved
              </span>
            </div>
            <h3 id="event-details-title" class="text-base font-bold text-[#0B2A5B] leading-snug">
              Event Title
            </h3>
          </div>

          <button
            type="button"
            onclick="closeEventDetailsModal()"
            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer shrink-0"
            aria-label="Close modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-5 space-y-5 max-h-[75vh] overflow-y-auto calendar-scroll text-xs">
          <!-- Description -->
          <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Description / Agenda</p>
            <p id="detailDescription" class="text-[#1E293B] leading-relaxed"></p>
          </div>

          <!-- Metadata Grid -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-3.5 rounded-xl border border-slate-200 bg-white">
              <div class="flex items-center gap-1.5 text-[#0041A5] font-bold text-[11px] uppercase tracking-wider mb-1">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                <span>Start & End Schedule</span>
              </div>
              <p id="detailScheduleText" class="font-semibold text-[#1E293B] leading-snug"></p>
            </div>

            <div class="p-3.5 rounded-xl border border-slate-200 bg-white">
              <div class="flex items-center gap-1.5 text-[#0041A5] font-bold text-[11px] uppercase tracking-wider mb-1">
                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                <span>Venue / Location</span>
              </div>
              <p id="detailVenueText" class="font-semibold text-[#1E293B] leading-snug"></p>
            </div>

            <div class="p-3.5 rounded-xl border border-slate-200 bg-white">
              <div class="flex items-center gap-1.5 text-[#0041A5] font-bold text-[11px] uppercase tracking-wider mb-1">
                <i data-lucide="file-badge" class="w-3.5 h-3.5"></i>
                <span>Memorandum Reference</span>
              </div>
              <p id="detailMemoText" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-xl border border-slate-200 bg-white">
              <div class="flex items-center gap-1.5 text-[#0041A5] font-bold text-[11px] uppercase tracking-wider mb-1">
                <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                <span>Governance & Sign-off</span>
              </div>
              <p class="text-[#475569]">Created by: <span id="detailCreatedBy" class="font-semibold text-[#1E293B]"></span></p>
              <p id="detailApprovedByRow" class="text-[#475569] mt-0.5">Approved by: <span id="detailApprovedBy" class="font-semibold text-emerald-700"></span></p>
            </div>
          </div>

          <!-- Participants List -->
          <div>
            <div class="flex items-center justify-between mb-2">
              <span class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B]">Assigned Participants</span>
              <span id="detailParticipantCountBadge" class="text-[11px] font-semibold text-[#0041A5]">0 personnel</span>
            </div>
            <div id="detailParticipantsContainer" class="flex flex-wrap gap-2 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
              <!-- Populated dynamically -->
            </div>
          </div>
        </div>

        <!-- Footer Actions (Close, Edit, Approve, Reject) -->
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2.5">
          <div class="flex flex-wrap items-center gap-2">
            <button
              type="button"
              id="detailApproveBtn"
              onclick="simulateEventApproval('Approved')"
              class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="check" class="w-3.5 h-3.5"></i>
              <span>Approve</span>
            </button>

            <button
              type="button"
              id="detailRejectBtn"
              onclick="simulateEventApproval('Rejected')"
              class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
              <span>Reject</span>
            </button>
          </div>

          <div class="flex items-center gap-2 ml-auto">
            <button
              type="button"
              onclick="openEditEventFromDetails()"
              class="px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#0B2A5B] text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="pencil" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Edit</span>
            </button>

            <button
              type="button"
              onclick="closeEventDetailsModal()"
              class="px-4 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-lg transition cursor-pointer"
            >
              Close
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    // =========================================================================
    // 1. SAMPLE PERSONNEL & SAMPLE EVENTS DATA (DECEMBER 2026)
    // =========================================================================
    const TODAY_STR = '2026-12-15';

    const samplePersonnel = [
      { id: 1, name: 'Dir. Felicidad M. Zurbano', division: 'ORD', position: 'Regional Director' },
      { id: 2, name: 'Engr. Maria Lourdes Santos', division: 'ORD', position: 'Supervising TESD Specialist' },
      { id: 3, name: 'Juan Miguel Dela Cruz', division: 'ROD', position: 'Chief TESD Specialist' },
      { id: 4, name: 'Clarissa M. Mendoza', division: 'FASD', position: 'Chief Administrative Officer' },
      { id: 5, name: 'Ana Patricia Reyes', division: 'FASD', position: 'Administrative Officer V' },
      { id: 6, name: 'Maria Elena Bautista', division: 'ROD', position: 'Senior TESD Specialist' },
      { id: 7, name: 'Roberto G. Villanueva', division: 'ORD', position: 'Planning & IT Focal Person' },
      { id: 8, name: 'Josefa D. Alcantara', division: 'ROD', position: 'UTPRAS Regional Focal' },
      { id: 9, name: 'Carlos Eduardo Lim', division: 'FASD', position: 'Budget & Finance Officer' },
      { id: 10, name: 'Rowena S. Magbanua', division: 'ROD', position: 'Assessment & Certification Focal' }
    ];

    let calendarEvents = [
      {
        id: 1,
        title: 'NIR Regional Office Year-End Planning & Target Setting',
        category: 'Conference',
        description: 'Regional strategic alignment conference covering FY 2027 TVET scholarship allocations, provincial targets, and operational budget distribution.',
        startDate: '2026-12-04',
        startTime: '08:30',
        endDate: '2026-12-04',
        endTime: '17:00',
        venue: 'Bethel Guest House Function Hall, Dumaguete City',
        memoRef: 'RO-NIR-MEMO-2026-139',
        memoFile: 'RO-NIR-MEMO-2026-139.pdf',
        status: 'Completed',
        createdBy: 'Engr. Maria Lourdes Santos',
        approvedBy: 'Dir. Felicidad M. Zurbano',
        participants: [1, 2, 3, 4, 7, 9]
      },
      {
        id: 2,
        title: 'UTPRAS Compliance & Program Registration Orientation',
        category: 'Training',
        description: 'Hands-on capacity building for ROD and Provincial Office focal persons on updated UTPRAS digital audit checklists and CTPR verification.',
        startDate: '2026-12-09',
        startTime: '09:00',
        endDate: '2026-12-10',
        endTime: '16:30',
        venue: 'TESDA NIR Training Center Hall A',
        memoRef: 'RO-NIR-MEMO-2026-142',
        memoFile: 'UTPRAS_Orientation_Guidelines.pdf',
        status: 'Completed',
        createdBy: 'Juan Miguel Dela Cruz',
        approvedBy: 'Dir. Felicidad M. Zurbano',
        participants: [3, 6, 8, 10]
      },
      {
        id: 3,
        title: 'NIR Regional Management Committee (RMC) Meeting',
        category: 'Meeting',
        description: 'Monthly Regional Management Committee review of provincial accomplishment rates, ISO 9001:2015 readiness, and year-end administrative deliverables.',
        startDate: '2026-12-15',
        startTime: '09:00',
        endDate: '2026-12-15',
        endTime: '12:00',
        venue: 'Executive Conference Room, TESDA NIR',
        memoRef: 'RO-NIR-MEMO-2026-148',
        memoFile: 'RMC_Notice_Dec2026.pdf',
        status: 'Approved',
        createdBy: 'System Administrator',
        approvedBy: 'Dir. Felicidad M. Zurbano',
        participants: [1, 2, 3, 4, 7]
      },
      {
        id: 4,
        title: 'Digitized Records & Task Portal Onboarding Briefing',
        category: 'Seminar',
        description: 'Internal orientation on the centralized TESDA NIR Task, Calendar, and Attendance Management System workflows for division focal persons.',
        startDate: '2026-12-15',
        startTime: '14:00',
        endDate: '2026-12-15',
        endTime: '16:30',
        venue: 'ICT & Planning Room, 2nd Floor',
        memoRef: 'RO-NIR-MEMO-2026-149',
        memoFile: '',
        status: 'Approved',
        createdBy: 'Roberto G. Villanueva',
        approvedBy: 'Dir. Felicidad M. Zurbano',
        participants: [2, 5, 6, 7, 8]
      },
      {
        id: 5,
        title: 'ISO 9001:2015 Year-End Internal Quality Audit',
        category: 'Official Business',
        description: 'Mandatory internal quality management system audit across ORD, ROD, and FASD process owners prior to external surveillance.',
        startDate: '2026-12-17',
        startTime: '08:30',
        endDate: '2026-12-17',
        endTime: '17:00',
        venue: 'All Regional Office Units (ORD / ROD / FASD)',
        memoRef: 'RO-NIR-MEMO-2026-151',
        memoFile: 'IQA_Audit_Plan_Q4.pdf',
        status: 'Approved',
        createdBy: 'Engr. Maria Lourdes Santos',
        approvedBy: 'Dir. Felicidad M. Zurbano',
        participants: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
      },
      {
        id: 6,
        title: 'Q4 Financial & Budget Utilization Review',
        category: 'Meeting',
        description: 'FASD budget reconciliation, obligation status review, and year-end cash disbursement closing procedures.',
        startDate: '2026-12-18',
        startTime: '10:00',
        endDate: '2026-12-18',
        endTime: '12:00',
        venue: 'FASD Conference Room, TESDA NIR',
        memoRef: 'RO-NIR-MEMO-2026-153',
        memoFile: '',
        status: 'Pending',
        createdBy: 'Clarissa M. Mendoza',
        approvedBy: null,
        participants: [4, 5, 9]
      },
      {
        id: 7,
        title: 'Negros Oriental TVET Provincial Focal Sync',
        category: 'Official Business',
        description: 'Field coordination and scholarship billing validation with Negros Oriental Provincial Office and partner TVIs.',
        startDate: '2026-12-21',
        startTime: '09:00',
        endDate: '2026-12-21',
        endTime: '15:00',
        venue: 'TESDA Negros Oriental Provincial Office, Dumaguete',
        memoRef: 'RO-NIR-TO-2026-084',
        memoFile: 'Travel_Order_084.pdf',
        status: 'Pending',
        createdBy: 'Juan Miguel Dela Cruz',
        approvedBy: null,
        participants: [3, 6, 10]
      },
      {
        id: 8,
        title: 'Competency Assessors Calibration Workshop',
        category: 'Training',
        description: 'Technical calibration session for accredited competency assessors in ICT and Construction sectors.',
        startDate: '2026-12-22',
        startTime: '08:30',
        endDate: '2026-12-23',
        endTime: '17:00',
        venue: 'NORSU-TESDA Regional Assessment Hall',
        memoRef: 'RO-NIR-MEMO-2026-156',
        memoFile: '',
        status: 'Approved',
        createdBy: 'Rowena S. Magbanua',
        approvedBy: 'Dir. Felicidad M. Zurbano',
        participants: [3, 8, 10]
      },
      {
        id: 9,
        title: 'External Stakeholders Holiday Courtesy Forum',
        category: 'Other',
        description: 'Proposed industry partner networking session postponed to January 2027 due to year-end audit schedule.',
        startDate: '2026-12-28',
        startTime: '14:00',
        endDate: '2026-12-28',
        endTime: '17:00',
        venue: 'Executive Conference Room, TESDA NIR',
        memoRef: '',
        memoFile: '',
        status: 'Cancelled',
        createdBy: 'Roberto G. Villanueva',
        approvedBy: null,
        participants: [1, 2, 7]
      },
      {
        id: 10,
        title: 'Year-End Inventory & Asset Disposal Committee Review',
        category: 'Meeting',
        description: 'Final inspection of unserviceable regional office ICT equipment and property accountability clearances.',
        startDate: '2026-12-29',
        startTime: '09:30',
        endDate: '2026-12-29',
        endTime: '11:30',
        venue: 'FASD Supply & Property Office',
        memoRef: 'RO-NIR-MEMO-2026-160',
        memoFile: '',
        status: 'Pending',
        createdBy: 'Ana Patricia Reyes',
        approvedBy: null,
        participants: [4, 5, 7, 9]
      }
    ];

    // =========================================================================
    // 2. CALENDAR VIEW STATE
    // =========================================================================
    let currentYear = 2026;
    let currentMonth = 11; // 0-indexed: 11 = December
    let selectedDateStr = TODAY_STR;
    let activeDetailEventId = null;
    const modalSelectedParticipants = new Set();

    const MONTH_NAMES = [
      'January', 'February', 'March', 'April', 'May', 'June',
      'July', 'August', 'September', 'October', 'November', 'December'
    ];

    // =========================================================================
    // 3. STYLING HELPERS (CATEGORIES & APPROVAL STATUSES)
    // =========================================================================
    function getCategoryStyles(category) {
      switch (category) {
        case 'Meeting':
          return {
            pill: 'bg-blue-50 text-[#0041A5] border-blue-200 hover:bg-blue-100',
            dot: 'bg-[#0041A5]',
            badge: 'bg-blue-50 text-[#0041A5] border-blue-200'
          };
        case 'Training':
          return {
            pill: 'bg-emerald-50 text-emerald-800 border-emerald-200 hover:bg-emerald-100',
            dot: 'bg-emerald-600',
            badge: 'bg-emerald-50 text-emerald-800 border-emerald-200'
          };
        case 'Seminar':
          return {
            pill: 'bg-indigo-50 text-indigo-800 border-indigo-200 hover:bg-indigo-100',
            dot: 'bg-indigo-600',
            badge: 'bg-indigo-50 text-indigo-800 border-indigo-200'
          };
        case 'Conference':
          return {
            pill: 'bg-purple-50 text-purple-800 border-purple-200 hover:bg-purple-100',
            dot: 'bg-purple-600',
            badge: 'bg-purple-50 text-purple-800 border-purple-200'
          };
        case 'Official Business':
          return {
            pill: 'bg-amber-50 text-amber-900 border-amber-200 hover:bg-amber-100',
            dot: 'bg-[#F59E0B]',
            badge: 'bg-amber-50 text-amber-900 border-amber-200'
          };
        default:
          return {
            pill: 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200',
            dot: 'bg-slate-500',
            badge: 'bg-slate-100 text-slate-700 border-slate-200'
          };
      }
    }

    function getStatusStyles(status) {
      switch (status) {
        case 'Approved':
          return {
            badge: 'bg-emerald-100/80 text-emerald-800 border border-emerald-200',
            dot: 'bg-emerald-600'
          };
        case 'Pending':
          return {
            badge: 'bg-amber-100/80 text-amber-800 border border-amber-200',
            dot: 'bg-amber-600'
          };
        case 'Rejected':
          return {
            badge: 'bg-rose-100/80 text-rose-800 border border-rose-200',
            dot: 'bg-rose-600'
          };
        case 'Cancelled':
          return {
            badge: 'bg-slate-200/80 text-slate-700 border border-slate-300',
            dot: 'bg-slate-500'
          };
        case 'Completed':
          return {
            badge: 'bg-blue-100/80 text-[#0B2A5B] border border-blue-200',
            dot: 'bg-[#0041A5]'
          };
        default:
          return {
            badge: 'bg-slate-100 text-slate-700 border border-slate-200',
            dot: 'bg-slate-500'
          };
      }
    }

    function formatDisplayDate(dateStr) {
      if (!dateStr) return '';
      const [y, m, d] = dateStr.split('-').map(Number);
      return `${MONTH_NAMES[m - 1]} ${d}, ${y}`;
    }

    function formatDisplayTime(timeStr) {
      if (!timeStr) return '';
      const [hStr, mStr] = timeStr.split(':');
      let hour = parseInt(hStr, 10);
      const ampm = hour >= 12 ? 'PM' : 'AM';
      hour = hour % 12 || 12;
      return `${String(hour).padStart(2, '0')}:${mStr} ${ampm}`;
    }

    function toIsoDate(year, monthZeroIndexed, day) {
      return `${year}-${String(monthZeroIndexed + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    }

    // =========================================================================
    // 4. FILTERING & KPI RECALCULATION
    // =========================================================================
    function getFilteredEvents() {
      const searchVal = (document.getElementById('calendarSearchInput')?.value || '').toLowerCase().trim();
      const categoryVal = document.getElementById('calendarCategoryFilter')?.value || '';
      const statusVal = document.getElementById('calendarStatusFilter')?.value || '';

      return calendarEvents.filter((ev) => {
        const matchSearch =
          !searchVal ||
          ev.title.toLowerCase().includes(searchVal) ||
          (ev.venue && ev.venue.toLowerCase().includes(searchVal)) ||
          (ev.memoRef && ev.memoRef.toLowerCase().includes(searchVal));

        const matchCategory = !categoryVal || ev.category === categoryVal;
        const matchStatus = !statusVal || ev.status === statusVal;

        return matchSearch && matchCategory && matchStatus;
      });
    }

    function updateOverviewKPIs() {
      const total = calendarEvents.length;
      const pending = calendarEvents.filter((e) => e.status === 'Pending').length;
      const approved = calendarEvents.filter((e) => e.status === 'Approved').length;
      const upcoming = calendarEvents.filter(
        (e) => e.endDate >= TODAY_STR && !['Cancelled', 'Rejected'].includes(e.status)
      ).length;

      document.getElementById('kpiTotalEvents').textContent = total;
      document.getElementById('kpiPendingEvents').textContent = pending;
      document.getElementById('kpiApprovedEvents').textContent = approved;
      document.getElementById('kpiUpcomingEvents').textContent = upcoming;
    }

    function applyCalendarFilters() {
      renderMonthlyCalendar();
      renderSelectedDateAgenda();
      renderUpcomingEventsPanel();
    }

    function clearCalendarFilters() {
      document.getElementById('calendarSearchInput').value = '';
      document.getElementById('calendarCategoryFilter').value = '';
      document.getElementById('calendarStatusFilter').value = '';
      applyCalendarFilters();
    }

    // =========================================================================
    // 5. MONTHLY CALENDAR GRID RENDERER
    // =========================================================================
    function renderMonthlyCalendar() {
      const gridEl = document.getElementById('monthlyCalendarGrid');
      const labelEl = document.getElementById('currentMonthYearLabel');
      const countBadgeEl = document.getElementById('filteredEventCountBadge');

      labelEl.textContent = `${MONTH_NAMES[currentMonth]} ${currentYear}`;

      const filteredEvents = getFilteredEvents();
      countBadgeEl.textContent = `${filteredEvents.length} ${filteredEvents.length === 1 ? 'event' : 'events'}`;

      const firstDayOfMonth = new Date(currentYear, currentMonth, 1).getDay(); // 0 (Sun) - 6 (Sat)
      const daysInCurrentMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
      const daysInPrevMonth = new Date(currentYear, currentMonth, 0).getDate();

      // Calculate total cells (35 or 42 to complete full weeks)
      const totalSlots = Math.ceil((firstDayOfMonth + daysInCurrentMonth) / 7) * 7;
      let cellsHtml = '';

      for (let slot = 0; slot < totalSlots; slot++) {
        let cellYear = currentYear;
        let cellMonth = currentMonth;
        let cellDay = 1;
        let isCurrentMonth = true;

        if (slot < firstDayOfMonth) {
          // Previous month trailing dates
          isCurrentMonth = false;
          cellMonth = currentMonth - 1;
          if (cellMonth < 0) {
            cellMonth = 11;
            cellYear--;
          }
          cellDay = daysInPrevMonth - (firstDayOfMonth - slot - 1);
        } else if (slot >= firstDayOfMonth + daysInCurrentMonth) {
          // Next month leading dates
          isCurrentMonth = false;
          cellMonth = currentMonth + 1;
          if (cellMonth > 11) {
            cellMonth = 0;
            cellYear++;
          }
          cellDay = slot - (firstDayOfMonth + daysInCurrentMonth) + 1;
        } else {
          // Current month active dates
          cellDay = slot - firstDayOfMonth + 1;
        }

        const dateStr = toIsoDate(cellYear, cellMonth, cellDay);
        const isToday = dateStr === TODAY_STR;
        const isSelected = dateStr === selectedDateStr;

        // Find events occurring on this date (supports single-day and multi-day ranges)
        const dayEvents = filteredEvents.filter(
          (ev) => dateStr >= ev.startDate && dateStr <= ev.endDate
        );

        const bgClass = !isCurrentMonth
          ? 'bg-slate-50/90 text-slate-400'
          : isSelected
            ? 'bg-blue-50/60'
            : 'bg-white hover:bg-slate-50/80';

        const ringClass = isSelected ? 'ring-2 ring-inset ring-[#0041A5]' : '';

        const dayBadgeHtml = isToday
          ? `<span class="w-6 h-6 rounded-full bg-[#0041A5] text-white font-bold text-[11px] inline-flex items-center justify-center shadow-2xs" title="Today">${cellDay}</span>`
          : `<span class="text-xs font-semibold ${isCurrentMonth ? 'text-[#1E293B]' : 'text-slate-400'}">${cellDay}</span>`;

        // Render up to 3 event indicators per cell
        const visibleEvents = dayEvents.slice(0, 3);
        const overflowCount = dayEvents.length - visibleEvents.length;

        let eventsHtml = visibleEvents
          .map((ev) => {
            const catStyle = getCategoryStyles(ev.category);
            const stStyle = getStatusStyles(ev.status);
            return `
              <button
                type="button"
                onclick="event.stopPropagation(); openEventDetailsModal(${ev.id})"
                class="w-full text-left px-1.5 py-1 rounded border text-[10px] font-semibold leading-tight flex items-center justify-between gap-1 truncate transition cursor-pointer ${catStyle.pill}"
                title="${ev.title} (${ev.category} • ${ev.status})"
              >
                <span class="flex items-center gap-1 min-w-0">
                  <span class="w-1.5 h-1.5 rounded-full shrink-0 ${catStyle.dot}"></span>
                  <span class="truncate">${ev.title}</span>
                </span>
                <span class="w-1.5 h-1.5 rounded-full shrink-0 ${stStyle.dot}" title="Status: ${ev.status}"></span>
              </button>
            `;
          })
          .join('');

        if (overflowCount > 0) {
          eventsHtml += `
            <div class="text-[10px] font-bold text-[#0041A5] px-1">
              +${overflowCount} more
            </div>
          `;
        }

        cellsHtml += `
          <div
            onclick="selectCalendarDate('${dateStr}', ${cellYear}, ${cellMonth})"
            class="calendar-grid-cell p-2 flex flex-col justify-between cursor-pointer ${bgClass} ${ringClass}"
          >
            <div class="flex items-center justify-between mb-1">
              ${dayBadgeHtml}
              ${dayEvents.length > 0 ? `<span class="text-[10px] font-semibold text-[#64748B] hidden sm:inline">${dayEvents.length}</span>` : ''}
            </div>
            <div class="space-y-1 overflow-hidden">
              ${eventsHtml}
            </div>
          </div>
        `;
      }

      gridEl.innerHTML = cellsHtml;
    }

    function navigateMonth(delta) {
      currentMonth += delta;
      if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
      } else if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
      }
      renderMonthlyCalendar();
    }

    function goToToday() {
      const [y, m] = TODAY_STR.split('-').map(Number);
      currentYear = y;
      currentMonth = m - 1;
      selectedDateStr = TODAY_STR;
      applyCalendarFilters();
    }

    function selectCalendarDate(dateStr, year, month) {
      selectedDateStr = dateStr;
      if (year !== currentYear || month !== currentMonth) {
        currentYear = year;
        currentMonth = month;
      }
      renderMonthlyCalendar();
      renderSelectedDateAgenda();
    }

    // =========================================================================
    // 6. SELECTED DATE AGENDA & UPCOMING EVENTS SIDEBAR PANELS
    // =========================================================================
    function renderSelectedDateAgenda() {
      const headingEl = document.getElementById('selectedDateHeading');
      const listEl = document.getElementById('selectedDateEventsList');

      const labelSuffix = selectedDateStr === TODAY_STR ? ' (Today)' : '';
      headingEl.textContent = `${formatDisplayDate(selectedDateStr)}${labelSuffix}`;

      const filteredEvents = getFilteredEvents();
      const dateEvents = filteredEvents.filter(
        (ev) => selectedDateStr >= ev.startDate && selectedDateStr <= ev.endDate
      );

      if (dateEvents.length === 0) {
        listEl.innerHTML = `
          <div class="p-6 text-center">
            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
              <i data-lucide="calendar-off" class="w-5 h-5"></i>
            </div>
            <p class="text-xs font-semibold text-[#1E293B]">No Scheduled Events</p>
            <p class="text-[11px] text-[#64748B] mt-0.5">No activities match this date and filter criteria.</p>
          </div>
        `;
        if (window.lucide) lucide.createIcons();
        return;
      }

      listEl.innerHTML = dateEvents
        .map((ev) => {
          const catStyle = getCategoryStyles(ev.category);
          const stStyle = getStatusStyles(ev.status);
          return `
            <div
              onclick="openEventDetailsModal(${ev.id})"
              class="p-4 hover:bg-slate-50 transition cursor-pointer space-y-1.5"
            >
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold border ${catStyle.badge}">
                  ${ev.category}
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold ${stStyle.badge}">
                  ${ev.status}
                </span>
              </div>
              <p class="text-xs font-bold text-[#1E293B] leading-snug">${ev.title}</p>
              <div class="text-[11px] text-[#64748B] space-y-0.5">
                <p class="flex items-center gap-1.5">
                  <i data-lucide="clock" class="w-3 h-3 text-[#0041A5] shrink-0"></i>
                  <span>${formatDisplayTime(ev.startTime)} – ${formatDisplayTime(ev.endTime)}</span>
                </p>
                <p class="flex items-center gap-1.5">
                  <i data-lucide="map-pin" class="w-3 h-3 text-[#0041A5] shrink-0"></i>
                  <span class="truncate">${ev.venue}</span>
                </p>
              </div>
            </div>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    function renderUpcomingEventsPanel() {
      const listEl = document.getElementById('upcomingEventsList');
      const filteredEvents = getFilteredEvents();

      const upcoming = filteredEvents
        .filter((ev) => ev.endDate >= TODAY_STR && ev.status !== 'Cancelled' && ev.status !== 'Rejected')
        .sort((a, b) => a.startDate.localeCompare(b.startDate) || a.startTime.localeCompare(b.startTime));

      if (upcoming.length === 0) {
        listEl.innerHTML = `
          <div class="p-6 text-center text-xs text-[#64748B]">
            No upcoming regional office events match the current filter.
          </div>
        `;
        return;
      }

      listEl.innerHTML = upcoming
        .map((ev) => {
          const [y, m, d] = ev.startDate.split('-').map(Number);
          const monthShort = MONTH_NAMES[m - 1].slice(0, 3);
          const catStyle = getCategoryStyles(ev.category);
          const stStyle = getStatusStyles(ev.status);

          return `
            <div
              onclick="openEventDetailsModal(${ev.id})"
              class="p-4 flex items-start gap-3 hover:bg-slate-50/80 transition cursor-pointer"
            >
              <div class="w-11 text-center bg-blue-50 border border-blue-200 rounded-lg py-1.5 shrink-0">
                <span class="block text-[10px] font-bold text-[#0041A5] uppercase">${monthShort}</span>
                <span class="block text-sm font-bold text-[#0B2A5B] leading-tight">${String(d).padStart(2, '0')}</span>
              </div>

              <div class="min-w-0 flex-1 space-y-1">
                <div class="flex flex-wrap items-center gap-1.5">
                  <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold border ${catStyle.badge}">
                    ${ev.category}
                  </span>
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold ${stStyle.badge}">
                    ${ev.status}
                  </span>
                </div>

                <p class="text-xs font-bold text-[#1E293B] leading-snug">${ev.title}</p>

                <p class="text-[11px] text-[#64748B] flex items-center gap-1">
                  <i data-lucide="clock" class="w-3 h-3 text-[#0041A5] shrink-0"></i>
                  <span>${formatDisplayDate(ev.startDate)} • ${formatDisplayTime(ev.startTime)} – ${formatDisplayTime(ev.endTime)}</span>
                </p>

                <p class="text-[11px] text-[#64748B] flex items-center gap-1 truncate">
                  <i data-lucide="map-pin" class="w-3 h-3 text-[#0041A5] shrink-0"></i>
                  <span class="truncate">${ev.venue}</span>
                </p>
              </div>
            </div>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    // =========================================================================
    // 7. ADD / EDIT EVENT MODAL & SEARCHABLE PARTICIPANTS SELECTOR
    // =========================================================================
    function openAddEventModal(prefillDate = '') {
      resetEventForm();
      document.getElementById('event-form-modal-title').textContent = 'Add New Calendar Event';
      document.getElementById('saveEventButtonLabel').textContent = 'Save Event';

      const targetDate = prefillDate || selectedDateStr || TODAY_STR;
      document.getElementById('eventStartDateInput').value = targetDate;
      document.getElementById('eventEndDateInput').value = targetDate;
      document.getElementById('eventStartTimeInput').value = '09:00';
      document.getElementById('eventEndTimeInput').value = '12:00';

      const modal = document.getElementById('eventFormModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      renderParticipantDropdownOptions('');
      if (window.lucide) lucide.createIcons();
      setTimeout(() => document.getElementById('eventTitleInput')?.focus(), 50);
    }

    function openAddEventModalForSelectedDate() {
      openAddEventModal(selectedDateStr);
    }

    function closeAddEventModal() {
      document.getElementById('eventFormModal')?.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      closeParticipantDropdown();
    }

    function resetEventForm() {
      document.getElementById('calendarEventForm')?.reset();
      document.getElementById('editingEventId').value = '';
      document.getElementById('eventFormValidationAlert')?.classList.add('hidden');
      clearMemoAttachment();
      modalSelectedParticipants.clear();
      renderSelectedParticipantsChips();
    }

    function handleMemoAttachmentChange(input) {
      const labelEl = document.getElementById('memoAttachmentFilename');
      const clearBtn = document.getElementById('clearMemoAttachmentBtn');
      if (input.files && input.files.length > 0) {
        const file = input.files[0];
        labelEl.textContent = `${file.name} (${Math.round(file.size / 1024)} KB)`;
        labelEl.classList.remove('text-[#64748B]');
        labelEl.classList.add('text-[#1E293B]', 'font-semibold');
        clearBtn.classList.remove('hidden');
      } else {
        clearMemoAttachment();
      }
    }

    function clearMemoAttachment() {
      const input = document.getElementById('eventMemoAttachmentInput');
      const labelEl = document.getElementById('memoAttachmentFilename');
      const clearBtn = document.getElementById('clearMemoAttachmentBtn');
      if (input) input.value = '';
      if (labelEl) {
        labelEl.textContent = 'Attach signed Regional Memorandum (PDF, DOCX, JPG)...';
        labelEl.classList.remove('text-[#1E293B]', 'font-semibold');
        labelEl.classList.add('text-[#64748B]');
      }
      clearBtn?.classList.add('hidden');
    }

    // --- Searchable Participants Dropdown ---
    function openParticipantDropdown() {
      const menu = document.getElementById('participantDropdownMenu');
      const input = document.getElementById('participantSearchInput');
      menu.classList.remove('hidden');
      renderParticipantDropdownOptions(input ? input.value : '');
    }

    function closeParticipantDropdown() {
      document.getElementById('participantDropdownMenu')?.classList.add('hidden');
    }

    function toggleParticipantDropdown() {
      const menu = document.getElementById('participantDropdownMenu');
      if (menu.classList.contains('hidden')) {
        openParticipantDropdown();
        document.getElementById('participantSearchInput')?.focus();
      } else {
        closeParticipantDropdown();
      }
    }

    function filterParticipantDropdown(query) {
      renderParticipantDropdownOptions(query);
    }

    function renderParticipantDropdownOptions(query) {
      const menu = document.getElementById('participantDropdownMenu');
      if (!menu) return;

      const term = (query || '').toLowerCase().trim();
      const matches = samplePersonnel.filter((p) => {
        if (modalSelectedParticipants.has(p.id)) return false;
        return (
          !term ||
          p.name.toLowerCase().includes(term) ||
          p.division.toLowerCase().includes(term) ||
          p.position.toLowerCase().includes(term)
        );
      });

      if (matches.length === 0) {
        menu.innerHTML = `
          <div class="px-3.5 py-4 text-center text-xs text-slate-400 italic">
            No matching personnel available.
          </div>
        `;
        return;
      }

      menu.innerHTML = matches
        .map(
          (p) => `
          <button
            type="button"
            onclick="addParticipantToEvent(${p.id})"
            class="w-full px-3.5 py-2.5 text-left text-xs hover:bg-blue-50/70 flex items-center justify-between transition cursor-pointer"
          >
            <div class="flex items-center gap-2.5">
              <span class="w-6 h-6 rounded-full bg-blue-100 text-[#0041A5] font-bold text-[10px] flex items-center justify-center shrink-0">
                ${p.name.charAt(0).toUpperCase()}
              </span>
              <div>
                <p class="font-semibold text-[#1E293B]">${p.name}</p>
                <p class="text-[10px] text-[#64748B]">${p.position}</p>
              </div>
            </div>
            <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-slate-100 text-[#0B2A5B]">
              ${p.division}
            </span>
          </button>
        `
        )
        .join('');
    }

    function addParticipantToEvent(personId) {
      modalSelectedParticipants.add(Number(personId));
      renderSelectedParticipantsChips();
      const input = document.getElementById('participantSearchInput');
      if (input) {
        input.value = '';
        input.focus();
      }
      renderParticipantDropdownOptions('');
    }

    function removeParticipantFromEvent(personId) {
      modalSelectedParticipants.delete(Number(personId));
      renderSelectedParticipantsChips();
      const input = document.getElementById('participantSearchInput');
      renderParticipantDropdownOptions(input ? input.value : '');
    }

    function renderSelectedParticipantsChips() {
      const container = document.getElementById('selectedParticipantsChips');
      const countEl = document.getElementById('selectedParticipantsCount');

      countEl.textContent = `${modalSelectedParticipants.size} selected`;

      if (modalSelectedParticipants.size === 0) {
        container.innerHTML = `<p class="text-[11px] text-slate-400 italic">No participants selected yet. Search and click staff above.</p>`;
        return;
      }

      container.innerHTML = Array.from(modalSelectedParticipants)
        .map((id) => {
          const person = samplePersonnel.find((p) => p.id === id);
          if (!person) return '';
          return `
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-50 text-[#0B2A5B] border border-blue-200">
              <span class="w-1.5 h-1.5 rounded-full bg-[#0041A5]"></span>
              <span>${person.name}</span>
              <span class="text-[10px] text-[#0041A5] font-bold">(${person.division})</span>
              <button type="button" onclick="removeParticipantFromEvent(${person.id})" class="ml-1 text-slate-400 hover:text-rose-600 transition cursor-pointer" title="Remove ${person.name}">
                <i data-lucide="x" class="w-3 h-3"></i>
              </button>
            </span>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    // --- Form Validation & Frontend Prototype Save ---
    function handleSaveEventSubmit(event) {
      event.preventDefault();

      const alertBox = document.getElementById('eventFormValidationAlert');
      const alertMsg = document.getElementById('eventFormValidationMessage');

      const editingId = document.getElementById('editingEventId').value;
      const title = document.getElementById('eventTitleInput').value.trim();
      const category = document.getElementById('eventCategoryInput').value;
      const description = document.getElementById('eventDescriptionInput').value.trim();
      const startDate = document.getElementById('eventStartDateInput').value;
      const startTime = document.getElementById('eventStartTimeInput').value;
      const endDate = document.getElementById('eventEndDateInput').value;
      const endTime = document.getElementById('eventEndTimeInput').value;
      const venue = document.getElementById('eventVenueInput').value.trim();
      const memoRef = document.getElementById('eventMemoRefInput').value.trim();
      const fileInput = document.getElementById('eventMemoAttachmentInput');
      const memoFile = fileInput?.files?.[0]?.name || '';

      if (!title || !category || !description || !startDate || !startTime || !endDate || !endTime || !venue) {
        alertMsg.textContent = 'Please fill in all required fields marked with an asterisk (*).';
        alertBox.classList.remove('hidden');
        return;
      }

      if (endDate < startDate || (endDate === startDate && endTime <= startTime)) {
        alertMsg.textContent = 'End date and time must be later than the start date and time.';
        alertBox.classList.remove('hidden');
        return;
      }

      if (modalSelectedParticipants.size === 0) {
        alertMsg.textContent = 'Please assign at least one TESDA NIR personnel participant to the event.';
        alertBox.classList.remove('hidden');
        openParticipantDropdown();
        return;
      }

      alertBox.classList.add('hidden');

      if (editingId) {
        const idx = calendarEvents.findIndex((e) => e.id === Number(editingId));
        if (idx !== -1) {
          calendarEvents[idx] = {
            ...calendarEvents[idx],
            title,
            category,
            description,
            startDate,
            startTime,
            endDate,
            endTime,
            venue,
            memoRef,
            memoFile: memoFile || calendarEvents[idx].memoFile,
            participants: Array.from(modalSelectedParticipants)
          };
        }
        showCalendarToast(`Updated event "${title}".`);
      } else {
        const nextId = calendarEvents.reduce((max, item) => Math.max(max, item.id), 0) + 1;
        calendarEvents.push({
          id: nextId,
          title,
          category,
          description,
          startDate,
          startTime,
          endDate,
          endTime,
          venue,
          memoRef,
          memoFile,
          status: 'Pending',
          createdBy: 'System Administrator',
          approvedBy: null,
          participants: Array.from(modalSelectedParticipants)
        });
        showCalendarToast(`New event "${title}" added to the calendar (Status: Pending Approval).`);
      }

      // Focus calendar on the newly saved event's month and date
      const [evY, evM] = startDate.split('-').map(Number);
      currentYear = evY;
      currentMonth = evM - 1;
      selectedDateStr = startDate;

      closeAddEventModal();
      updateOverviewKPIs();
      applyCalendarFilters();
    }

    // =========================================================================
    // 8. EVENT DETAILS MODAL & SIMULATED WORKFLOW ACTIONS
    // =========================================================================
    function openEventDetailsModal(eventId) {
      const ev = calendarEvents.find((item) => item.id === Number(eventId));
      if (!ev) return;

      activeDetailEventId = ev.id;
      const catStyle = getCategoryStyles(ev.category);
      const stStyle = getStatusStyles(ev.status);

      document.getElementById('event-details-title').textContent = ev.title;

      const catBadge = document.getElementById('detailCategoryBadge');
      catBadge.textContent = ev.category;
      catBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold border ${catStyle.badge}`;

      const statusBadge = document.getElementById('detailStatusBadge');
      statusBadge.textContent = ev.status;
      statusBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold ${stStyle.badge}`;

      document.getElementById('detailDescription').textContent = ev.description;

      const scheduleStr =
        ev.startDate === ev.endDate
          ? `${formatDisplayDate(ev.startDate)} • ${formatDisplayTime(ev.startTime)} – ${formatDisplayTime(ev.endTime)}`
          : `${formatDisplayDate(ev.startDate)} (${formatDisplayTime(ev.startTime)}) to ${formatDisplayDate(ev.endDate)} (${formatDisplayTime(ev.endTime)})`;

      document.getElementById('detailScheduleText').textContent = scheduleStr;
      document.getElementById('detailVenueText').textContent = ev.venue;

      const memoParts = [];
      if (ev.memoRef) memoParts.push(ev.memoRef);
      if (ev.memoFile) memoParts.push(`[${ev.memoFile}]`);
      document.getElementById('detailMemoText').textContent = memoParts.length ? memoParts.join(' ') : 'None specified';

      document.getElementById('detailCreatedBy').textContent = ev.createdBy || 'System Administrator';

      const approvedRow = document.getElementById('detailApprovedByRow');
      const approvedName = document.getElementById('detailApprovedBy');
      if (ev.approvedBy) {
        approvedRow.classList.remove('hidden');
        approvedName.textContent = ev.approvedBy;
      } else {
        approvedRow.classList.add('hidden');
      }

      // Render Participants
      const partContainer = document.getElementById('detailParticipantsContainer');
      const partCountBadge = document.getElementById('detailParticipantCountBadge');
      partCountBadge.textContent = `${ev.participants.length} ${ev.participants.length === 1 ? 'personnel' : 'personnel'}`;

      partContainer.innerHTML = ev.participants
        .map((pid) => {
          const person = samplePersonnel.find((p) => p.id === pid);
          if (!person) return '';
          return `
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-white text-[#1E293B] border border-slate-200 shadow-2xs">
              <span class="w-1.5 h-1.5 rounded-full bg-[#0041A5]"></span>
              <span>${person.name}</span>
              <span class="text-[10px] font-bold text-[#0041A5]">(${person.division})</span>
            </span>
          `;
        })
        .join('');

      // Toggle Approve/Reject button visibility depending on current status
      const approveBtn = document.getElementById('detailApproveBtn');
      const rejectBtn = document.getElementById('detailRejectBtn');
      approveBtn.classList.toggle('hidden', ev.status === 'Approved' || ev.status === 'Completed');
      rejectBtn.classList.toggle('hidden', ev.status === 'Rejected' || ev.status === 'Completed');

      const modal = document.getElementById('eventDetailsModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
    }

    function closeEventDetailsModal() {
      document.getElementById('eventDetailsModal')?.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      activeDetailEventId = null;
    }

    function simulateEventApproval(newStatus) {
      if (!activeDetailEventId) return;
      const ev = calendarEvents.find((item) => item.id === activeDetailEventId);
      if (!ev) return;

      ev.status = newStatus;
      ev.approvedBy = newStatus === 'Approved' ? 'Dir. Felicidad M. Zurbano' : null;

      openEventDetailsModal(ev.id);
      updateOverviewKPIs();
      applyCalendarFilters();
      showCalendarToast(`Event "${ev.title}" marked as ${newStatus}.`);
    }

    function openEditEventFromDetails() {
      if (!activeDetailEventId) return;
      const ev = calendarEvents.find((item) => item.id === activeDetailEventId);
      if (!ev) return;

      closeEventDetailsModal();
      resetEventForm();

      document.getElementById('event-form-modal-title').textContent = 'Edit Calendar Event';
      document.getElementById('saveEventButtonLabel').textContent = 'Update Event';
      document.getElementById('editingEventId').value = ev.id;
      document.getElementById('eventTitleInput').value = ev.title;
      document.getElementById('eventCategoryInput').value = ev.category;
      document.getElementById('eventDescriptionInput').value = ev.description;
      document.getElementById('eventStartDateInput').value = ev.startDate;
      document.getElementById('eventStartTimeInput').value = ev.startTime;
      document.getElementById('eventEndDateInput').value = ev.endDate;
      document.getElementById('eventEndTimeInput').value = ev.endTime;
      document.getElementById('eventVenueInput').value = ev.venue;
      document.getElementById('eventMemoRefInput').value = ev.memoRef || '';

      if (ev.memoFile) {
        const labelEl = document.getElementById('memoAttachmentFilename');
        labelEl.textContent = ev.memoFile;
        labelEl.classList.remove('text-[#64748B]');
        labelEl.classList.add('text-[#1E293B]', 'font-semibold');
        document.getElementById('clearMemoAttachmentBtn')?.classList.remove('hidden');
      }

      ev.participants.forEach((pid) => modalSelectedParticipants.add(pid));
      renderSelectedParticipantsChips();
      renderParticipantDropdownOptions('');

      const modal = document.getElementById('eventFormModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
    }

    // =========================================================================
    // 9. TOAST FEEDBACK & GLOBAL EVENT LISTENERS
    // =========================================================================
    function showCalendarToast(message) {
      const banner = document.getElementById('calendarToastBanner');
      const msgEl = document.getElementById('calendarToastMessage');
      if (!banner || !msgEl) return;
      msgEl.textContent = message;
      banner.classList.remove('hidden');
      if (window.lucide) lucide.createIcons();
    }

    function hideCalendarToast() {
      document.getElementById('calendarToastBanner')?.classList.add('hidden');
    }

    document.addEventListener('click', function (event) {
      const wrapper = document.getElementById('participantDropdownWrapper');
      if (wrapper && !wrapper.contains(event.target)) {
        closeParticipantDropdown();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        const dropdown = document.getElementById('participantDropdownMenu');
        if (dropdown && !dropdown.classList.contains('hidden')) {
          closeParticipantDropdown();
          return;
        }
        closeAddEventModal();
        closeEventDetailsModal();
      }
    });

    // Initialize Calendar View on Page Load
    document.addEventListener('DOMContentLoaded', function () {
      updateOverviewKPIs();
      applyCalendarFilters();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endpush