@extends('layouts.main')

@section('title', 'Calendar')
@section('breadcrumb', 'Dashboard / Calendar')
@section('page_title', 'Calendar')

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

  <div class="h-[calc(100vh-5.5rem)] overflow-y-auto pr-1.5 content-scroll space-y-5">
   

    <!-- ===================================================================== -->
    <!-- 2. SEARCH & FILTER TOOLBAR                                            -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-xs">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search by Event Title -->
        <div class="lg:col-span-5">
          <label for="rdCalendarSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search Events
          </label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </div>
            <input
              type="text"
              id="rdCalendarSearch"
              oninput="renderRdCalendar()"
              placeholder="Search event title..."
              class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Filter by Event Type -->
        <div class="lg:col-span-3">
          <label for="rdCalendarTypeFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Event Type
          </label>
          <select
            id="rdCalendarTypeFilter"
            onchange="renderRdCalendar()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Event Types</option>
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
          <label for="rdCalendarStatusFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Approval Status
          </label>
          <select
            id="rdCalendarStatusFilter"
            onchange="renderRdCalendar()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Statuses</option>
            <option value="Approved">Approved</option>
            <option value="Pending">Pending</option>
            <option value="Rejected">Rejected</option>
          </select>
        </div>

        <!-- Reset Filters -->
        <div class="lg:col-span-2">
          <button
            type="button"
            onclick="resetRdCalendarFilters()"
            class="w-full px-3 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center justify-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>

      <!-- Event Type Visual Indicators Legend -->
      <div class="flex flex-wrap items-center gap-x-4 gap-y-2 pt-3.5 mt-3.5 border-t border-slate-100 text-[11px] text-[#475569]">
        <span class="font-semibold text-[#64748B] uppercase tracking-wider text-[10px]">Event Types:</span>
        <span class="inline-flex items-center gap-1.5">
          <span class="w-2.5 h-2.5 rounded-full bg-[#0041A5]"></span>
          <span>Meeting</span>
        </span>
        <span class="inline-flex items-center gap-1.5">
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
          <span>Training</span>
        </span>
        <span class="inline-flex items-center gap-1.5">
          <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
          <span>Seminar</span>
        </span>
        <span class="inline-flex items-center gap-1.5">
          <span class="w-2.5 h-2.5 rounded-full bg-[#0B2A5B]"></span>
          <span>Conference</span>
        </span>
        <span class="inline-flex items-center gap-1.5">
          <span class="w-2.5 h-2.5 rounded-full bg-[#F59E0B]"></span>
          <span>Official Business</span>
        </span>
        <span class="inline-flex items-center gap-1.5">
          <span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span>
          <span>Other</span>
        </span>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. MONTHLY CALENDAR VIEW                                              -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
          <i data-lucide="calendar-days" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 id="rdCalendarMonthYear" class="text-sm font-bold text-[#0B2A5B]">December 2026</h2>
          <span id="rdCalendarMatchCount" class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-100">
            0 events
          </span>
        </div>

        <div class="flex items-center gap-2">
          <button
            type="button"
            onclick="goToRdPreviousMonth()"
            class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 hover:border-slate-400 text-[#1E293B] text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
            title="Previous Month"
          >
            <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Prev</span>
          </button>

          <button
            type="button"
            onclick="goToRdToday()"
            class="px-3 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Today
          </button>

          <button
            type="button"
            onclick="goToRdNextMonth()"
            class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 hover:border-slate-400 text-[#1E293B] text-xs font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
            title="Next Month"
          >
            <span>Next</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          </button>
        </div>
      </div>

      <div class="overflow-x-auto table-scroll">
        <div class="min-w-[700px]">
          <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-[#64748B]">
            <div class="py-2.5 px-3 border-r border-slate-200/70">Sun</div>
            <div class="py-2.5 px-3 border-r border-slate-200/70">Mon</div>
            <div class="py-2.5 px-3 border-r border-slate-200/70">Tue</div>
            <div class="py-2.5 px-3 border-r border-slate-200/70">Wed</div>
            <div class="py-2.5 px-3 border-r border-slate-200/70">Thu</div>
            <div class="py-2.5 px-3 border-r border-slate-200/70">Fri</div>
            <div class="py-2.5 px-3">Sat</div>
          </div>

          <div id="rdCalendarGrid" class="grid grid-cols-7 divide-x divide-y divide-slate-200"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 4. EVENT DETAILS MODAL (VIEW ONLY)                                    -->
  <!-- ===================================================================== -->
  <div id="rdEventDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rd-event-modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeRdEventModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-1.5">
              <span id="rdModalTypeBadge" class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold border">
                Meeting
              </span>
              <span id="rdModalStatusBadge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border">
                Approved
              </span>
            </div>
            <h3 id="rd-event-modal-title" class="text-sm font-bold text-[#0B2A5B] leading-snug">Event Title</h3>
          </div>

          <button
            type="button"
            onclick="closeRdEventModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-3.5 text-xs">
          <div>
            <p class="text-[11px] font-semibold text-[#64748B]">Description</p>
            <p id="rdModalDescription" class="text-[#1E293B] mt-0.5 leading-relaxed"></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-100">
            <div>
              <p class="text-[11px] font-semibold text-[#64748B]">Start &amp; End Date / Time</p>
              <p id="rdModalSchedule" class="font-semibold text-[#1E293B] mt-0.5 leading-snug"></p>
            </div>
            <div>
              <p class="text-[11px] font-semibold text-[#64748B]">Venue</p>
              <p id="rdModalVenue" class="font-semibold text-[#1E293B] mt-0.5 leading-snug"></p>
            </div>
            <div>
              <p class="text-[11px] font-semibold text-[#64748B]">Approval Status</p>
              <p id="rdModalStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div id="rdModalMemoWrapper">
              <p class="text-[11px] font-semibold text-[#64748B]">Memorandum Reference</p>
              <p id="rdModalMemoRef" class="font-semibold text-[#0041A5] mt-0.5"></p>
            </div>
          </div>

          <div class="pt-2 border-t border-slate-100">
            <p class="text-[11px] font-semibold text-[#64748B] mb-1.5">Participants</p>
            <div id="rdModalParticipants" class="flex flex-wrap gap-1.5"></div>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
          <button
            type="button"
            onclick="closeRdEventModal()"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
    const RD_MONTH_NAMES = [
      'January', 'February', 'March', 'April', 'May', 'June',
      'July', 'August', 'September', 'October', 'November', 'December'
    ];

    const RD_SHORT_MONTHS = [
      'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
      'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
    ];

    const RD_CALENDAR_EVENTS = [
      {
        id: 1,
        title: 'NIR Regional Office Year-End Planning & Target Setting',
        type: 'Conference',
        description: 'Regional alignment session covering FY 2027 TVET scholarship allocations, provincial targets, and operational priorities.',
        startDate: '2026-12-04',
        startTime: '08:30',
        endDate: '2026-12-04',
        endTime: '17:00',
        venue: 'Bethel Guest House Function Hall, Dumaguete City',
        approvalStatus: 'Approved',
        memoRef: 'RO-NIR-MEMO-2026-139',
        participants: [
          'Dir. Felicidad M. Zurbano (ORD)',
          'Engr. Maria Lourdes Santos (ORD)',
          'Juan Miguel Dela Cruz (ROD)',
          'Clarissa M. Mendoza (FASD)'
        ]
      },
      {
        id: 2,
        title: 'ISO 9001:2015 Year-End Internal Quality Audit',
        type: 'Official Business',
        description: 'Internal quality management system audit across ORD, ROD, and FASD process owners prior to year-end closing.',
        startDate: '2026-12-17',
        startTime: '08:30',
        endDate: '2026-12-17',
        endTime: '17:00',
        venue: 'TESDA NIR Regional Office, Dumaguete City',
        approvalStatus: 'Approved',
        memoRef: 'RO-NIR-MEMO-2026-151',
        participants: [
          'Engr. Maria Lourdes Santos (ORD)',
          'Juan Miguel Dela Cruz (ROD)',
          'Clarissa M. Mendoza (FASD)',
          'Roberto G. Villanueva (ORD)'
        ]
      },
      {
        id: 3,
        title: 'Q4 Financial & Budget Utilization Review',
        type: 'Meeting',
        description: 'Review of FASD obligation status, cash disbursement schedules, and year-end accounting requirements.',
        startDate: '2026-12-18',
        startTime: '10:00',
        endDate: '2026-12-18',
        endTime: '12:00',
        venue: 'FASD Conference Room, TESDA NIR',
        approvalStatus: 'Pending',
        memoRef: 'RO-NIR-MEMO-2026-153',
        participants: [
          'Clarissa M. Mendoza (FASD)',
          'Ana Patricia Reyes (FASD)',
          'Carlos Eduardo Lim (FASD)'
        ]
      },
      {
        id: 4,
        title: 'Negros Oriental TVET Provincial Focal Sync',
        type: 'Official Business',
        description: 'Coordination meeting with provincial focal persons on scholarship billing validation and TVI monitoring.',
        startDate: '2026-12-21',
        startTime: '09:00',
        endDate: '2026-12-21',
        endTime: '15:00',
        venue: 'TESDA Negros Oriental Provincial Office, Dumaguete City',
        approvalStatus: 'Approved',
        memoRef: 'RO-NIR-TO-2026-084',
        participants: [
          'Juan Miguel Dela Cruz (ROD)',
          'Rowena S. Magbanua (ROD)'
        ]
      },
      {
        id: 5,
        title: 'Competency Assessors Calibration Workshop',
        type: 'Training',
        description: 'Calibration workshop for accredited competency assessors in ICT and construction qualifications.',
        startDate: '2026-12-22',
        startTime: '08:30',
        endDate: '2026-12-22',
        endTime: '17:00',
        venue: 'NORSU-TESDA Regional Assessment Hall',
        approvalStatus: 'Approved',
        memoRef: 'RO-NIR-MEMO-2026-156',
        participants: [
          'Juan Miguel Dela Cruz (ROD)',
          'Rowena S. Magbanua (ROD)'
        ]
      },
      {
        id: 6,
        title: 'Data Privacy & Records Security Seminar',
        type: 'Seminar',
        description: 'Orientation on records classification, data privacy safeguards, and official correspondence handling.',
        startDate: '2026-12-23',
        startTime: '13:30',
        endDate: '2026-12-23',
        endTime: '16:00',
        venue: 'ICT & Planning Room, TESDA NIR',
        approvalStatus: 'Pending',
        memoRef: 'RO-NIR-MEMO-2026-162',
        participants: [
          'Roberto G. Villanueva (ORD)',
          'Ana Patricia Reyes (FASD)'
        ]
      },
      {
        id: 7,
        title: 'Mid-December Multi-Province TVI Caravan',
        type: 'Other',
        description: 'Proposed joint inspection activity returned due to overlap with the ISO 9001:2015 Internal Quality Audit.',
        startDate: '2026-12-17',
        startTime: '09:00',
        endDate: '2026-12-17',
        endTime: '15:00',
        venue: 'Satellite Provincial Venues',
        approvalStatus: 'Rejected',
        memoRef: '',
        participants: [
          'Juan Miguel Dela Cruz (ROD)'
        ]
      },
      {
        id: 8,
        title: 'FY 2027 Regional Operational Planning Kickoff',
        type: 'Meeting',
        description: 'Initial division planning session for first-quarter regional deliverables and calendar alignment.',
        startDate: '2027-01-08',
        startTime: '09:00',
        endDate: '2027-01-08',
        endTime: '11:30',
        venue: 'Regional Conference Room, TESDA NIR',
        approvalStatus: 'Approved',
        memoRef: 'RO-NIR-MEMO-2027-002',
        participants: [
          'Engr. Maria Lourdes Santos (ORD)',
          'Juan Miguel Dela Cruz (ROD)',
          'Clarissa M. Mendoza (FASD)'
        ]
      }
    ];

    let rdCurrentYear = 2026;
    let rdCurrentMonth = 11;

    function getRdEventTypeStyle(type) {
      switch (type) {
        case 'Meeting':
          return {
            pill: 'bg-blue-50 text-[#0041A5] border-blue-200 hover:bg-blue-100/70',
            dot: 'bg-[#0041A5]',
            badge: 'bg-blue-50 text-[#0041A5] border-blue-200'
          };
        case 'Training':
          return {
            pill: 'bg-emerald-50 text-emerald-800 border-emerald-200 hover:bg-emerald-100/70',
            dot: 'bg-emerald-600',
            badge: 'bg-emerald-50 text-emerald-800 border-emerald-200'
          };
        case 'Seminar':
          return {
            pill: 'bg-indigo-50 text-indigo-800 border-indigo-200 hover:bg-indigo-100/70',
            dot: 'bg-indigo-600',
            badge: 'bg-indigo-50 text-indigo-800 border-indigo-200'
          };
        case 'Conference':
          return {
            pill: 'bg-slate-100 text-[#0B2A5B] border-slate-300 hover:bg-slate-200/70',
            dot: 'bg-[#0B2A5B]',
            badge: 'bg-slate-100 text-[#0B2A5B] border-slate-300'
          };
        case 'Official Business':
          return {
            pill: 'bg-amber-50 text-amber-900 border-amber-200 hover:bg-amber-100/70',
            dot: 'bg-[#F59E0B]',
            badge: 'bg-amber-50 text-amber-900 border-amber-200'
          };
        default:
          return {
            pill: 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200/70',
            dot: 'bg-slate-500',
            badge: 'bg-slate-100 text-slate-700 border-slate-200'
          };
      }
    }

    function getRdApprovalStatusBadge(status) {
      switch (status) {
        case 'Approved':
          return 'bg-emerald-100 text-emerald-800 border-emerald-200';
        case 'Pending':
          return 'bg-amber-100 text-amber-800 border-amber-200';
        case 'Rejected':
          return 'bg-rose-100 text-rose-800 border-rose-200';
        default:
          return 'bg-slate-100 text-slate-700 border-slate-200';
      }
    }

    function formatRdDateKey(year, monthIndex, day) {
      return `${year}-${String(monthIndex + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    }

    function formatRdReadableDate(dateStr) {
      if (!dateStr) return '';
      const [y, m, d] = dateStr.split('-').map(Number);
      return `${RD_SHORT_MONTHS[m - 1]} ${d}, ${y}`;
    }

    function formatRdTime(timeStr) {
      if (!timeStr) return '';
      const [hStr, mStr] = timeStr.split(':');
      let hour = parseInt(hStr, 10);
      const suffix = hour >= 12 ? 'PM' : 'AM';
      hour = hour % 12 || 12;
      return `${String(hour).padStart(2, '0')}:${mStr} ${suffix}`;
    }

    function escapeRdHtml(val) {
      return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function getFilteredRdEvents() {
      const query = (document.getElementById('rdCalendarSearch')?.value || '').trim().toLowerCase();
      const typeFilter = document.getElementById('rdCalendarTypeFilter')?.value || '';
      const statusFilter = document.getElementById('rdCalendarStatusFilter')?.value || '';

      return RD_CALENDAR_EVENTS.filter((ev) => {
        const matchesTitle = !query || ev.title.toLowerCase().includes(query);
        const matchesType = !typeFilter || ev.type === typeFilter;
        const matchesStatus = !statusFilter || ev.approvalStatus === statusFilter;
        return matchesTitle && matchesType && matchesStatus;
      });
    }

    function resetRdCalendarFilters() {
      document.getElementById('rdCalendarSearch').value = '';
      document.getElementById('rdCalendarTypeFilter').value = '';
      document.getElementById('rdCalendarStatusFilter').value = '';
      renderRdCalendar();
    }

    function goToRdPreviousMonth() {
      rdCurrentMonth -= 1;
      if (rdCurrentMonth < 0) {
        rdCurrentMonth = 11;
        rdCurrentYear -= 1;
      }
      renderRdCalendar();
    }

    function goToRdNextMonth() {
      rdCurrentMonth += 1;
      if (rdCurrentMonth > 11) {
        rdCurrentMonth = 0;
        rdCurrentYear += 1;
      }
      renderRdCalendar();
    }

    function goToRdToday() {
      const now = new Date();
      rdCurrentYear = now.getFullYear();
      rdCurrentMonth = now.getMonth();
      renderRdCalendar();
    }

    function renderRdCalendar() {
      const grid = document.getElementById('rdCalendarGrid');
      const monthLabel = document.getElementById('rdCalendarMonthYear');
      const countBadge = document.getElementById('rdCalendarMatchCount');
      if (!grid || !monthLabel) return;

      monthLabel.textContent = `${RD_MONTH_NAMES[rdCurrentMonth]} ${rdCurrentYear}`;

      const filteredEvents = getFilteredRdEvents();
      const monthPrefix = `${rdCurrentYear}-${String(rdCurrentMonth + 1).padStart(2, '0')}-`;
      const monthMatches = filteredEvents.filter((ev) => ev.startDate.startsWith(monthPrefix));
      countBadge.textContent = `${monthMatches.length} ${monthMatches.length === 1 ? 'event' : 'events'}`;

      const firstDayOfWeek = new Date(rdCurrentYear, rdCurrentMonth, 1).getDay();
      const daysInMonth = new Date(rdCurrentYear, rdCurrentMonth + 1, 0).getDate();
      const daysInPrevMonth = new Date(rdCurrentYear, rdCurrentMonth, 0).getDate();

      const today = new Date();
      const todayKey = formatRdDateKey(today.getFullYear(), today.getMonth(), today.getDate());

      const cells = [];

      for (let i = firstDayOfWeek - 1; i >= 0; i--) {
        const dayNum = daysInPrevMonth - i;
        cells.push({
          day: dayNum,
          inMonth: false,
          dateKey: null,
          isToday: false,
          events: []
        });
      }

      for (let day = 1; day <= daysInMonth; day++) {
        const dateKey = formatRdDateKey(rdCurrentYear, rdCurrentMonth, day);
        const dayEvents = filteredEvents.filter((ev) => ev.startDate <= dateKey && ev.endDate >= dateKey);
        cells.push({
          day,
          inMonth: true,
          dateKey,
          isToday: dateKey === todayKey,
          events: dayEvents
        });
      }

      const remainder = cells.length % 7;
      if (remainder !== 0) {
        const trailingCount = 7 - remainder;
        for (let t = 1; t <= trailingCount; t++) {
          cells.push({
            day: t,
            inMonth: false,
            dateKey: null,
            isToday: false,
            events: []
          });
        }
      }

      grid.innerHTML = cells
        .map((cell) => {
          const cellBg = cell.inMonth ? 'bg-white' : 'bg-slate-50/70';
          const dayTextColor = cell.isToday
            ? 'bg-[#0041A5] text-white font-bold w-6 h-6 rounded-full inline-flex items-center justify-center'
            : cell.inMonth
              ? 'text-[#1E293B] font-semibold'
              : 'text-slate-400 font-normal';

          const eventItemsHtml = cell.events
            .map((ev) => {
              const style = getRdEventTypeStyle(ev.type);
              return `
                <button
                  type="button"
                  onclick="openRdEventModal(${ev.id})"
                  class="w-full text-left px-2 py-1 rounded border text-[11px] font-medium flex items-center gap-1.5 transition cursor-pointer ${style.pill}"
                  title="${escapeRdHtml(ev.title)}"
                >
                  <span class="w-2 h-2 rounded-full shrink-0 ${style.dot}"></span>
                  <span class="truncate">${escapeRdHtml(ev.title)}</span>
                </button>
              `;
            })
            .join('');

          return `
            <div class="min-h-[108px] p-2 flex flex-col gap-1.5 ${cellBg}">
              <div class="flex items-center justify-between">
                <span class="text-xs ${dayTextColor}">${cell.day}</span>
                ${cell.isToday ? '<span class="text-[10px] font-semibold text-[#0041A5]">Today</span>' : ''}
              </div>
              <div class="space-y-1">
                ${eventItemsHtml}
              </div>
            </div>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    function openRdEventModal(eventId) {
      const ev = RD_CALENDAR_EVENTS.find((item) => item.id === Number(eventId));
      if (!ev) return;

      const typeStyle = getRdEventTypeStyle(ev.type);
      const statusClass = getRdApprovalStatusBadge(ev.approvalStatus);

      document.getElementById('rd-event-modal-title').textContent = ev.title;

      const typeBadge = document.getElementById('rdModalTypeBadge');
      typeBadge.textContent = ev.type;
      typeBadge.className = `inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold border ${typeStyle.badge}`;

      const statusBadge = document.getElementById('rdModalStatusBadge');
      statusBadge.textContent = ev.approvalStatus;
      statusBadge.className = `inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border ${statusClass}`;

      document.getElementById('rdModalDescription').textContent = ev.description;

      const startLabel = `${formatRdReadableDate(ev.startDate)} (${formatRdTime(ev.startTime)})`;
      const endLabel = `${formatRdReadableDate(ev.endDate)} (${formatRdTime(ev.endTime)})`;
      document.getElementById('rdModalSchedule').textContent =
        ev.startDate === ev.endDate
          ? `${formatRdReadableDate(ev.startDate)} • ${formatRdTime(ev.startTime)} – ${formatRdTime(ev.endTime)}`
          : `${startLabel} to ${endLabel}`;

      document.getElementById('rdModalVenue').textContent = ev.venue;
      document.getElementById('rdModalStatusText').textContent = ev.approvalStatus;

      const memoWrapper = document.getElementById('rdModalMemoWrapper');
      const memoRefEl = document.getElementById('rdModalMemoRef');
      if (ev.memoRef && ev.memoRef.trim() !== '') {
        memoWrapper.classList.remove('hidden');
        memoRefEl.textContent = ev.memoRef;
      } else {
        memoWrapper.classList.add('hidden');
        memoRefEl.textContent = '';
      }

      document.getElementById('rdModalParticipants').innerHTML = (ev.participants || [])
        .map(
          (person) => `
          <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-medium bg-slate-50 text-[#1E293B] border border-slate-200">
            ${escapeRdHtml(person)}
          </span>
        `
        )
        .join('');

      const modal = document.getElementById('rdEventDetailsModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
    }

    function closeRdEventModal() {
      const modal = document.getElementById('rdEventDetailsModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeRdEventModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      renderRdCalendar();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection