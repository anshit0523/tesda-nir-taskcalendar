
@extends('layouts.main')

@section('title', 'Office Calendar')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Determine Current Role
    |--------------------------------------------------------------------------
    | This is for the static proposal interface.
    | It does not implement actual authentication or authorization.
    */

    if (request()->routeIs('admin.*')) {
        $currentRole = 'admin';
        $roleLabel = 'System Administrator';
    } elseif (request()->routeIs('director.*')) {
        $currentRole = 'director';
        $roleLabel = 'Regional Director';
    } elseif (request()->routeIs('regularstaff.*')) {
        $currentRole = 'regularstaff';
        $roleLabel = 'Regular Staff';
    } else {
        $currentRole = 'jo';
        $roleLabel = 'J.O. / Non-Regular Staff';
    }
@endphp


<!-- ==================== CALENDAR MODULE ==================== -->
<section class="space-y-6">


    <!-- ==================== PAGE HEADER ==================== -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">

        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-[#0041A5] mb-2">
                <i data-lucide="calendar-days" class="w-4 h-4"></i>
                <span>TESDA NIR • Regional Office</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B2A5B] tracking-tight">
                Office Calendar
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Centralized schedule of approved meetings, activities, and official office events.
            </p>
        </div>


        <!-- Header Actions -->
        <div class="flex flex-wrap items-center gap-2">

            @if ($currentRole === 'regularstaff')
                <a
                    href="{{ route('regularstaff.requests') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0041A5] hover:bg-blue-800 text-white text-sm font-semibold shadow-sm transition-colors">

                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                    Submit Event Request
                </a>

            @elseif ($currentRole === 'director')
                <a
                    href="{{ route('director.approvals') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0041A5] hover:bg-blue-800 text-white text-sm font-semibold shadow-sm transition-colors">

                    <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                    Approval Queue
                </a>
            @endif

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold transition-colors">

                <i data-lucide="printer" class="w-4 h-4"></i>
                Print Calendar
            </button>

        </div>

    </div>


    <!-- ==================== CALENDAR SUMMARY ==================== -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <!-- Total Events -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center justify-between">

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Scheduled Events
                </p>

                <h3 id="total-events" class="text-2xl font-extrabold text-[#0B2A5B] mt-1">
                    0
                </h3>

                <p class="text-[11px] text-slate-400 mt-1">
                    Approved office activities
                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#0041A5] flex items-center justify-center">
                <i data-lucide="calendar-check" class="w-5 h-5"></i>
            </div>

        </div>


        <!-- Organizational Units -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center justify-between">

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Participating Divisions
                </p>

                <h3 class="text-2xl font-extrabold text-[#0041A5] mt-1">
                    3
                </h3>

                <p class="text-[11px] text-slate-400 mt-1">
                    ORD • ROD • FASD
                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <i data-lucide="building-2" class="w-5 h-5"></i>
            </div>

        </div>


        <!-- Calendar Status -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center justify-between">

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Calendar Status
                </p>

                <h3 class="text-lg font-extrabold text-emerald-600 mt-1">
                    Active
                </h3>

                <p class="text-[11px] text-slate-400 mt-1">
                    Approved events only
                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>

        </div>

    </div>


    <!-- ==================== CALENDAR WORKSPACE ==================== -->
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">


        <!-- ==================== MAIN CALENDAR ==================== -->
        <div class="xl:col-span-3 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">


            <!-- Calendar Toolbar -->
            <div class="p-4 sm:p-5 border-b border-slate-100 space-y-4">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                    <!-- Calendar Navigation -->
                    <div class="flex items-center gap-2">

                        <button
                            type="button"
                            id="calendar-prev"
                            class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors"
                            aria-label="Previous period">

                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </button>

                        <button
                            type="button"
                            id="calendar-next"
                            class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors"
                            aria-label="Next period">

                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>

                        <button
                            type="button"
                            id="calendar-today"
                            class="px-3 h-9 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition-colors">

                            Today
                        </button>

                        <h2
                            id="calendar-current-title"
                            class="text-base sm:text-lg font-extrabold text-[#0B2A5B] ml-2">

                            Loading...
                        </h2>

                    </div>


                    <!-- Calendar View Switcher -->
                    <div class="flex items-center gap-1 p-1 bg-slate-100 rounded-lg w-fit">

                        <button
                            type="button"
                            data-calendar-view="dayGridMonth"
                            class="calendar-view-btn active-view px-3 py-2 rounded-md text-xs font-semibold transition-colors">

                            Month
                        </button>

                        <button
                            type="button"
                            data-calendar-view="timeGridWeek"
                            class="calendar-view-btn px-3 py-2 rounded-md text-xs font-semibold transition-colors">

                            Week
                        </button>

                        <button
                            type="button"
                            data-calendar-view="timeGridDay"
                            class="calendar-view-btn px-3 py-2 rounded-md text-xs font-semibold transition-colors">

                            Day
                        </button>

                    </div>

                </div>


                <!-- Search and Filters -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                    <!-- Search -->
                    <div class="relative sm:col-span-1">

                        <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>

                        <input
                            type="text"
                            id="calendar-search"
                            placeholder="Search event title..."
                            class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-200 bg-white text-xs focus:ring-2 focus:ring-blue-100 focus:border-[#0041A5] outline-none">

                    </div>


                    <!-- Division Filter -->
                    <select
                        id="division-filter"
                        class="h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs text-slate-600 focus:ring-2 focus:ring-blue-100 focus:border-[#0041A5] outline-none">

                        <option value="all">All Divisions</option>
                        <option value="ORD">Office of the Regional Director (ORD)</option>
                        <option value="ROD">Regional Operations Division (ROD)</option>
                        <option value="FASD">Finance and Administrative Services Division (FASD)</option>

                    </select>


                    <!-- Category Filter -->
                    <select
                        id="category-filter"
                        class="h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs text-slate-600 focus:ring-2 focus:ring-blue-100 focus:border-[#0041A5] outline-none">

                        <option value="all">All Categories</option>
                        <option value="Meeting">Meeting</option>
                        <option value="Training">Training</option>
                        <option value="Seminar">Seminar</option>
                        <option value="Ceremony">Ceremony</option>
                        <option value="Administrative">Administrative Activity</option>
                        <option value="Other">Other</option>

                    </select>

                </div>

            </div>


            <!-- Calendar Legend -->
            <div class="px-4 sm:px-5 py-3 border-b border-slate-100 flex flex-wrap items-center gap-x-5 gap-y-2">

                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                    Event Categories:
                </span>

                <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#0041A5]"></span>
                    Meeting
                </span>

                <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    Training
                </span>

                <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    Seminar
                </span>

                <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-violet-500"></span>
                    Ceremony
                </span>

                <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span>
                    Administrative
                </span>

            </div>


            <!-- Calendar Container -->
            <div class="p-3 sm:p-5">

                <div id="office-calendar"></div>

                <div
                    id="calendar-empty"
                    class="hidden py-10 text-center">

                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="calendar-x" class="w-6 h-6"></i>
                    </div>

                    <p class="text-sm font-semibold text-slate-700">
                        No matching events found
                    </p>

                    <p class="text-xs text-slate-400 mt-1">
                        Try changing your search or filter selections.
                    </p>

                </div>

            </div>

        </div>



        <!-- ==================== RIGHT SIDEBAR ==================== -->
        <div class="space-y-5">


            <!-- Upcoming Events -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-4 border-b border-slate-100 flex items-center justify-between">

                    <div>
                        <h3 class="text-sm font-bold text-[#0B2A5B]">
                            Upcoming Events
                        </h3>

                        <p class="text-[11px] text-slate-400 mt-0.5">
                            Next scheduled activities
                        </p>
                    </div>

                    <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center">
                        <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                    </div>

                </div>


                <div id="upcoming-events-list" class="p-4 space-y-4">

                    <!-- Populated by JavaScript -->

                </div>

            </div>


            <!-- Division Reference -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">

                <h3 class="text-sm font-bold text-[#0B2A5B] mb-3">
                    Participating Divisions
                </h3>

                <div class="space-y-3">

                    <div class="flex items-center gap-3">

                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center">
                            <i data-lucide="landmark" class="w-4 h-4"></i>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-slate-700">ORD</p>
                            <p class="text-[10px] text-slate-400">Office of the Regional Director</p>
                        </div>

                    </div>


                    <div class="flex items-center gap-3">

                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i data-lucide="briefcase-business" class="w-4 h-4"></i>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-slate-700">ROD</p>
                            <p class="text-[10px] text-slate-400">Regional Operations Division</p>
                        </div>

                    </div>


                    <div class="flex items-center gap-3">

                        <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i data-lucide="wallet" class="w-4 h-4"></i>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-slate-700">FASD</p>
                            <p class="text-[10px] text-slate-400">Finance and Administrative Services Division</p>
                        </div>

                    </div>

                </div>

            </div>


            <!-- Calendar Information -->
            <div class="rounded-2xl bg-[#0B2A5B] p-4 text-white">

                <div class="flex items-center gap-2 mb-2">

                    <i data-lucide="info" class="w-4 h-4 text-amber-400"></i>

                    <h3 class="text-xs font-bold text-amber-300">
                        Calendar Information
                    </h3>

                </div>

                <p class="text-[11px] text-blue-100 leading-relaxed">
                    This calendar displays approved TESDA NIR Regional Office activities. Event requests must pass through the designated review and approval process before publication.
                </p>

                <div class="mt-3 pt-3 border-t border-white/10">

                    <p class="text-[10px] text-blue-200">
                        Current access:
                        <span class="font-bold text-white">{{ $roleLabel }}</span>
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- ==================== EVENT DETAILS MODAL ==================== -->
<div
    id="event-details-modal"
    class="hidden fixed inset-0 z-[100] items-center justify-center bg-slate-950/50 backdrop-blur-sm p-4">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden">

        <!-- Modal Header -->
        <div class="bg-[#0B2A5B] px-5 py-4 flex items-start justify-between gap-4">

            <div>
                <div class="flex items-center gap-2 mb-2">

                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>

                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-300">
                        Approved Office Event
                    </span>

                </div>

                <h2 id="modal-event-title" class="text-lg font-bold text-white">
                    Event Title
                </h2>

            </div>

            <button
                type="button"
                onclick="closeEventModal()"
                class="w-8 h-8 shrink-0 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center"
                aria-label="Close event details">

                <i data-lucide="x" class="w-4 h-4"></i>

            </button>

        </div>


        <!-- Modal Body -->
        <div class="p-5 space-y-4">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div class="flex items-start gap-3">

                    <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
                        <i data-lucide="calendar" class="w-4 h-4"></i>
                    </div>

                    <div>
                        <p class="text-[10px] text-slate-400 font-semibold uppercase">Date</p>
                        <p id="modal-event-date" class="text-xs font-bold text-slate-700 mt-1"></p>
                    </div>

                </div>


                <div class="flex items-start gap-3">

                    <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <i data-lucide="clock" class="w-4 h-4"></i>
                    </div>

                    <div>
                        <p class="text-[10px] text-slate-400 font-semibold uppercase">Time</p>
                        <p id="modal-event-time" class="text-xs font-bold text-slate-700 mt-1"></p>
                    </div>

                </div>


                <div class="flex items-start gap-3">

                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                    </div>

                    <div>
                        <p class="text-[10px] text-slate-400 font-semibold uppercase">Venue</p>
                        <p id="modal-event-venue" class="text-xs font-bold text-slate-700 mt-1"></p>
                    </div>

                </div>


                <div class="flex items-start gap-3">

                    <div class="w-9 h-9 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center shrink-0">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                    </div>

                    <div>
                        <p class="text-[10px] text-slate-400 font-semibold uppercase">Responsible Division</p>
                        <p id="modal-event-division" class="text-xs font-bold text-slate-700 mt-1"></p>
                    </div>

                </div>

            </div>


            <div class="border-t border-slate-100 pt-4">

                <p class="text-[10px] text-slate-400 font-semibold uppercase mb-1">
                    Event Category
                </p>

                <span
                    id="modal-event-category"
                    class="inline-flex px-2.5 py-1 rounded-full bg-blue-50 text-[#0041A5] text-[10px] font-bold">

                </span>

            </div>


            <div>

                <p class="text-[10px] text-slate-400 font-semibold uppercase mb-1">
                    Description
                </p>

                <p id="modal-event-description" class="text-xs text-slate-600 leading-relaxed"></p>

            </div>


            <div class="border-t border-slate-100 pt-4">

                <p class="text-[10px] text-slate-400 font-semibold uppercase mb-1">
                    Organizer
                </p>

                <p id="modal-event-organizer" class="text-xs font-semibold text-slate-700"></p>

            </div>

        </div>


        <!-- Modal Footer -->
        <div class="px-5 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">

            <button
                type="button"
                onclick="closeEventModal()"
                class="px-5 py-2.5 rounded-lg bg-[#0041A5] hover:bg-blue-800 text-white text-xs font-bold transition-colors">

                Close Details
            </button>

        </div>

    </div>

</div>

@endsection



<!-- ==================== CALENDAR STYLES ==================== -->
@push('styles')

<link
    href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css"
    rel="stylesheet">

<style>

    #office-calendar {
        font-family: 'Frutiger', sans-serif;
        min-height: 580px;
    }

    #office-calendar .fc {
        font-size: 12px;
    }

    #office-calendar .fc-theme-standard td,
    #office-calendar .fc-theme-standard th {
        border-color: #e2e8f0;
    }

    #office-calendar .fc .fc-scrollgrid {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    #office-calendar .fc .fc-col-header-cell {
        background: #f8fafc;
        padding: 10px 0;
    }

    #office-calendar .fc .fc-col-header-cell-cushion {
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    #office-calendar .fc .fc-daygrid-day-number {
        color: #475569;
        font-size: 11px;
        padding: 8px;
        text-decoration: none;
    }

    #office-calendar .fc .fc-day-today {
        background: #eff6ff !important;
    }

    #office-calendar .fc .fc-day-today .fc-daygrid-day-number {
        background: #0041a5;
        color: white;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 3px;
    }

    #office-calendar .fc .fc-event {
        border: none;
        border-radius: 4px;
        padding: 3px 5px;
        margin: 2px 3px;
        cursor: pointer;
        font-size: 10px;
        font-weight: 600;
    }

    #office-calendar .fc .fc-event:hover {
        filter: brightness(0.94);
    }

    #office-calendar .fc .fc-daygrid-event-dot {
        display: none;
    }

    #office-calendar .fc .fc-daygrid-more-link {
        color: #0041a5;
        font-weight: 700;
        font-size: 10px;
    }

    #office-calendar .fc .fc-timegrid-slot-label {
        color: #64748b;
        font-size: 10px;
    }

    #office-calendar .fc .fc-timegrid-now-indicator-line {
        border-color: #dc2626;
    }

    #office-calendar .fc .fc-timegrid-now-indicator-arrow {
        border-color: #dc2626;
    }

    .calendar-view-btn {
        color: #64748b;
    }

    .calendar-view-btn:hover {
        color: #0041a5;
    }

    .calendar-view-btn.active-view {
        background: white;
        color: #0041a5;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12);
    }

    .upcoming-event-item {
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .upcoming-event-item:hover {
        background-color: #f8fafc;
    }

    @media (max-width: 640px) {

        #office-calendar {
            min-height: 480px;
        }

        #office-calendar .fc {
            font-size: 10px;
        }

        #office-calendar .fc .fc-daygrid-day-number {
            padding: 5px;
        }

        #office-calendar .fc .fc-event {
            font-size: 9px;
            padding: 2px 3px;
        }

    }

    @media print {

        body {
            background: white !important;
        }

        #sidebar,
        #mobile-backdrop,
        header,
        nav,
        button,
        .no-print {
            display: none !important;
        }

        #office-calendar {
            min-height: auto;
        }

        .xl\:col-span-3 {
            grid-column: span 4 / span 4;
        }

        .fc-event {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

    }

</style>

@endpush



<!-- ==================== CALENDAR SCRIPTS ==================== -->
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const calendarElement = document.getElementById('office-calendar');

    if (!calendarElement || typeof FullCalendar === 'undefined') {
        console.error('FullCalendar could not be loaded.');
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | SAMPLE OFFICE EVENTS
    |--------------------------------------------------------------------------
    | Static demonstration data for the TESDA NIR proposal.
    | Only approved events are included in the calendar.
    */

    const officeEvents = [

        {
            id: 'EVT-001',
            title: 'NIR Regional Management Committee Meeting',
            start: '2026-11-16T09:00:00',
            end: '2026-11-16T12:00:00',
            backgroundColor: '#0041A5',
            borderColor: '#0041A5',
            extendedProps: {
                category: 'Meeting',
                division: 'ORD',
                venue: 'Executive Conference Room',
                organizer: 'Office of the Regional Director',
                description: 'Regular Regional Management Committee meeting to discuss regional operations, office concerns, and priority programs.',
                status: 'Approved'
            }
        },

        {
            id: 'EVT-002',
            title: 'ROD Monthly Operations Alignment',
            start: '2026-11-21T08:30:00',
            end: '2026-11-21T11:30:00',
            backgroundColor: '#0041A5',
            borderColor: '#0041A5',
            extendedProps: {
                category: 'Meeting',
                division: 'ROD',
                venue: 'Regional Office Hall',
                organizer: 'Regional Operations Division',
                description: 'Monthly coordination and alignment of Regional Operations Division activities, deliverables, and implementation updates.',
                status: 'Approved'
            }
        },

        {
            id: 'EVT-003',
            title: 'Personnel Administrative Coordination',
            start: '2026-11-24T09:00:00',
            end: '2026-11-24T11:00:00',
            backgroundColor: '#64748b',
            borderColor: '#64748b',
            extendedProps: {
                category: 'Administrative',
                division: 'FASD',
                venue: 'FASD Conference Room',
                organizer: 'Finance and Administrative Services Division',
                description: 'Coordination meeting covering administrative concerns, personnel updates, and office support requirements.',
                status: 'Approved'
            }
        },

        {
            id: 'EVT-004',
            title: 'Regional TVET Program Seminar',
            start: '2026-11-26T13:00:00',
            end: '2026-11-26T16:00:00',
            backgroundColor: '#d97706',
            borderColor: '#d97706',
            extendedProps: {
                category: 'Seminar',
                division: 'ROD',
                venue: 'Regional Office Training Room',
                organizer: 'Regional Operations Division',
                description: 'Information-sharing session on TVET programs, implementation updates, and regional program priorities.',
                status: 'Approved'
            }
        },

        {
            id: 'EVT-005',
            title: 'Regional Staff Development Training',
            start: '2026-11-27T08:00:00',
            end: '2026-11-27T16:00:00',
            backgroundColor: '#059669',
            borderColor: '#059669',
            extendedProps: {
                category: 'Training',
                division: 'FASD',
                venue: 'Regional Office Training Room',
                organizer: 'Finance and Administrative Services Division',
                description: 'Staff development activity focused on improving workplace competencies and administrative efficiency.',
                status: 'Approved'
            }
        },

        {
            id: 'EVT-006',
            title: 'Regional Office Flag Ceremony',
            start: '2026-11-30T08:00:00',
            end: '2026-11-30T09:00:00',
            backgroundColor: '#7c3aed',
            borderColor: '#7c3aed',
            extendedProps: {
                category: 'Ceremony',
                division: 'ORD',
                venue: 'Regional Office Grounds',
                organizer: 'Office of the Regional Director',
                description: 'Regular Regional Office flag ceremony and announcements.',
                status: 'Approved'
            }
        }

    ];


    /*
    |--------------------------------------------------------------------------
    | CALENDAR INITIALIZATION
    |--------------------------------------------------------------------------
    */

    const calendar = new FullCalendar.Calendar(calendarElement, {

        initialView: 'dayGridMonth',

        initialDate: '2026-11-16',

        height: 'auto',

        headerToolbar: false,

        firstDay: 1,

        navLinks: true,

        dayMaxEvents: 3,

        nowIndicator: true,

        selectable: false,

        editable: false,

        events: officeEvents,

        eventDisplay: 'block',

        displayEventTime: true,

        eventTimeFormat: {
            hour: 'numeric',
            minute: '2-digit',
            meridiem: 'short'
        },

        dayHeaderFormat: {
            weekday: 'short'
        },

        datesSet: function (info) {

            document.getElementById('calendar-current-title').textContent =
                info.view.title;

        },

        eventClick: function (info) {

            openEventModal(info.event);

        },

        eventDidMount: function (info) {

            info.el.setAttribute('title', info.event.title);

        }

    });


    calendar.render();


    /*
    |--------------------------------------------------------------------------
    | CALENDAR NAVIGATION
    |--------------------------------------------------------------------------
    */

    document.getElementById('calendar-prev').addEventListener('click', function () {
        calendar.prev();
    });

    document.getElementById('calendar-next').addEventListener('click', function () {
        calendar.next();
    });

    document.getElementById('calendar-today').addEventListener('click', function () {
        calendar.today();
    });


    /*
    |--------------------------------------------------------------------------
    | MONTH / WEEK / DAY VIEW SWITCHER
    |--------------------------------------------------------------------------
    */

    const viewButtons = document.querySelectorAll('.calendar-view-btn');

    viewButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const selectedView = this.dataset.calendarView;

            calendar.changeView(selectedView);

            viewButtons.forEach(function (item) {
                item.classList.remove('active-view');
            });

            this.classList.add('active-view');

        });

    });


    /*
    |--------------------------------------------------------------------------
    | SEARCH AND FILTER
    |--------------------------------------------------------------------------
    */

    const searchInput = document.getElementById('calendar-search');
    const divisionFilter = document.getElementById('division-filter');
    const categoryFilter = document.getElementById('category-filter');

    const totalEvents = document.getElementById('total-events');
    const emptyMessage = document.getElementById('calendar-empty');
    const calendarContainer = document.getElementById('office-calendar');


    function filterCalendarEvents() {

        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedDivision = divisionFilter.value;
        const selectedCategory = categoryFilter.value;

        const filteredEvents = officeEvents.filter(function (event) {

            const titleMatches = event.title.toLowerCase().includes(searchTerm);

            const divisionMatches =
                selectedDivision === 'all' ||
                event.extendedProps.division === selectedDivision;

            const categoryMatches =
                selectedCategory === 'all' ||
                event.extendedProps.category === selectedCategory;

            return titleMatches && divisionMatches && categoryMatches;

        });


        calendar.removeAllEvents();

        calendar.addEventSource(filteredEvents);


        totalEvents.textContent = filteredEvents.length;


        if (filteredEvents.length === 0) {

            emptyMessage.classList.remove('hidden');
            calendarContainer.classList.add('hidden');

        } else {

            emptyMessage.classList.add('hidden');
            calendarContainer.classList.remove('hidden');

        }


        renderUpcomingEvents(filteredEvents);

    }


    searchInput.addEventListener('input', filterCalendarEvents);

    divisionFilter.addEventListener('change', filterCalendarEvents);

    categoryFilter.addEventListener('change', filterCalendarEvents);


    /*
    |--------------------------------------------------------------------------
    | UPCOMING EVENTS LIST
    |--------------------------------------------------------------------------
    */

    const upcomingList = document.getElementById('upcoming-events-list');


    function renderUpcomingEvents(events) {

        upcomingList.innerHTML = '';

        const now = new Date();

        const upcomingEvents = events
            .filter(function (event) {
                return new Date(event.start) >= now;
            })
            .sort(function (a, b) {
                return new Date(a.start) - new Date(b.start);
            })
            .slice(0, 4);


        if (upcomingEvents.length === 0) {

            upcomingList.innerHTML = `
                <div class="py-5 text-center">
                    <i data-lucide="calendar-x" class="w-6 h-6 text-slate-300 mx-auto mb-2"></i>
                    <p class="text-xs font-semibold text-slate-500">No upcoming events</p>
                    <p class="text-[10px] text-slate-400 mt-1">No future events match your filters.</p>
                </div>
            `;

            if (window.lucide) {
                lucide.createIcons();
            }

            return;

        }


        upcomingEvents.forEach(function (event) {

            const startDate = new Date(event.start);

            const dateLabel = startDate.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric'
            });

            const timeLabel = startDate.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit'
            });

            const item = document.createElement('button');

            item.type = 'button';

            item.className =
                'upcoming-event-item w-full text-left border-l-[3px] pl-3 py-1.5 rounded-r-lg';

            item.style.borderLeftColor = event.backgroundColor;


            const date = document.createElement('p');
            date.className = 'text-[10px] font-bold text-[#0041A5]';
            date.textContent = dateLabel + ' • ' + timeLabel;


            const title = document.createElement('p');
            title.className = 'text-xs font-bold text-slate-800 mt-1 leading-snug';
            title.textContent = event.title;


            const details = document.createElement('p');
            details.className = 'text-[10px] text-slate-400 mt-1';
            details.textContent =
                event.extendedProps.division + ' • ' +
                event.extendedProps.category;


            item.appendChild(date);
            item.appendChild(title);
            item.appendChild(details);


            item.addEventListener('click', function () {

                const selectedEvent = calendar.getEventById(event.id);

                if (selectedEvent) {
                    openEventModal(selectedEvent);
                }

            });


            upcomingList.appendChild(item);

        });

    }


    /*
    |--------------------------------------------------------------------------
    | EVENT DETAILS MODAL
    |--------------------------------------------------------------------------
    */

    window.openEventModal = function (event) {

        const props = event.extendedProps;

        const startDate = event.start;

        const endDate = event.end;

        const dateLabel = startDate.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        const timeOptions = {
            hour: 'numeric',
            minute: '2-digit'
        };

        let timeLabel = startDate.toLocaleTimeString('en-US', timeOptions);

        if (endDate) {

            timeLabel += ' – ' + endDate.toLocaleTimeString('en-US', timeOptions);

        }


        document.getElementById('modal-event-title').textContent = event.title;

        document.getElementById('modal-event-date').textContent = dateLabel;

        document.getElementById('modal-event-time').textContent = timeLabel;

        document.getElementById('modal-event-venue').textContent = props.venue || 'Not specified';

        document.getElementById('modal-event-division').textContent = props.division || 'Not specified';

        document.getElementById('modal-event-category').textContent = props.category || 'Other';

        document.getElementById('modal-event-description').textContent =
            props.description || 'No description available.';

        document.getElementById('modal-event-organizer').textContent =
            props.organizer || 'Not specified';


        const modal = document.getElementById('event-details-modal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.classList.add('overflow-hidden');


        if (window.lucide) {
            lucide.createIcons();
        }

    };


    window.closeEventModal = function () {

        const modal = document.getElementById('event-details-modal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');

    };


    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL WHEN CLICKING OUTSIDE
    |--------------------------------------------------------------------------
    */

    document.getElementById('event-details-modal').addEventListener('click', function (event) {

        if (event.target === this) {
            closeEventModal();
        }

    });


    /*
    |--------------------------------------------------------------------------
    | ESCAPE KEY
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeEventModal();
        }

    });


    /*
    |--------------------------------------------------------------------------
    | INITIAL SUMMARY AND UPCOMING EVENTS
    |--------------------------------------------------------------------------
    */

    filterCalendarEvents();

});

</script>

@endpush