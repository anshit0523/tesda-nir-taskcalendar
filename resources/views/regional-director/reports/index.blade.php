@extends('layouts.main')

@section('title', 'Reports')
@section('breadcrumb', 'Dashboard / Reports')
@section('page_title', 'Reports')

@section('content')
  <style>
    .rd-reports-page {
      font-family: 'Frutiger', sans-serif;
    }

    .rd-table-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .rd-table-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .rd-table-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .rd-table-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }

    .rd-rep-reveal {
      opacity: 0;
      transform: translateY(6px);
      transition: opacity 0.4s ease, transform 0.4s ease;
    }

    .rd-rep-reveal.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
      .rd-rep-reveal {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }
    }

    @media print {
      body * {
        visibility: hidden;
      }
      #rdPrintableReportArea,
      #rdPrintableReportArea * {
        visibility: visible;
      }
      #rdPrintableReportArea {
        position: static;
        width: 100%;
        box-shadow: none !important;
        border: none !important;
      }
      .no-print {
        display: none !important;
      }
    }
  </style>

  <div class="rd-reports-page space-y-5 text-[#1E293B] overflow-x-hidden">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="rd-rep-reveal bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs no-print">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Reports</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Demonstration Reporting Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            View organizational performance, personnel attendance, task accomplishments, and office activities.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            onclick="refreshRdActiveReport()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            onclick="printRdActiveReport()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="printer" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Print Report</span>
          </button>

          <button
            type="button"
            onclick="exportRdActiveReportCsv()"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="download" class="w-3.5 h-3.5"></i>
            <span>Export Report</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. REPORT CATEGORIES NAVIGATION                                       -->
    <!-- ===================================================================== -->
    <div class="rd-rep-reveal bg-white rounded-lg border border-slate-200 p-3 shadow-xs no-print">
      <div class="flex items-center gap-1.5 overflow-x-auto rd-table-scroll pb-1" role="tablist" aria-label="Report categories">
        <button
          type="button"
          role="tab"
          id="rdCatTab-tasks"
          aria-selected="true"
          onclick="selectRdReportCategory('tasks')"
          class="rd-cat-btn px-3.5 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2 whitespace-nowrap transition cursor-pointer bg-[#0041A5] text-white"
        >
          <i data-lucide="clipboard-check" class="w-3.5 h-3.5"></i>
          <span>Task Accomplishment</span>
        </button>

        <button
          type="button"
          role="tab"
          id="rdCatTab-attendance"
          aria-selected="false"
          onclick="selectRdReportCategory('attendance')"
          class="rd-cat-btn px-3.5 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2 whitespace-nowrap transition cursor-pointer text-[#475569] hover:text-[#0B2A5B] hover:bg-slate-100"
        >
          <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
          <span>Attendance Summary</span>
        </button>

        <button
          type="button"
          role="tab"
          id="rdCatTab-leave"
          aria-selected="false"
          onclick="selectRdReportCategory('leave')"
          class="rd-cat-btn px-3.5 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2 whitespace-nowrap transition cursor-pointer text-[#475569] hover:text-[#0B2A5B] hover:bg-slate-100"
        >
          <i data-lucide="calendar-off" class="w-3.5 h-3.5"></i>
          <span>Leave Summary</span>
        </button>

        <button
          type="button"
          role="tab"
          id="rdCatTab-calendar"
          aria-selected="false"
          onclick="selectRdReportCategory('calendar')"
          class="rd-cat-btn px-3.5 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2 whitespace-nowrap transition cursor-pointer text-[#475569] hover:text-[#0B2A5B] hover:bg-slate-100"
        >
          <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
          <span>Calendar Activities</span>
        </button>

        <button
          type="button"
          role="tab"
          id="rdCatTab-personnel"
          aria-selected="false"
          onclick="selectRdReportCategory('personnel')"
          class="rd-cat-btn px-3.5 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2 whitespace-nowrap transition cursor-pointer text-[#475569] hover:text-[#0B2A5B] hover:bg-slate-100"
        >
          <i data-lucide="users" class="w-3.5 h-3.5"></i>
          <span>Personnel Summary</span>
        </button>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. REPORT FILTERS                                                     -->
    <!-- ===================================================================== -->
    <div class="rd-rep-reveal bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs no-print">
      <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Report Filters</h2>
        </div>
        <span id="rdActiveFilterBadge" class="text-[11px] font-semibold text-[#64748B]">Period: This Month</span>
      </div>

      <form id="rdReportFilterForm" onsubmit="event.preventDefault(); applyRdReportFilters();" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          <!-- Date Range -->
          <div class="lg:col-span-4">
            <label for="rdFilterDateRange" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date Range
            </label>
            <select
              id="rdFilterDateRange"
              onchange="handleRdDateRangeChange()"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="Today">Today</option>
              <option value="This Week">This Week</option>
              <option value="This Month" selected>This Month</option>
              <option value="This Quarter">This Quarter</option>
              <option value="This Year">This Year</option>
              <option value="Custom Range">Custom Range</option>
            </select>
          </div>

          <!-- Search Field -->
          <div class="lg:col-span-8">
            <label for="rdFilterSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Keyword
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="rdFilterSearch"
                placeholder="Search task title, personnel, leave type, activity, or employment type..."
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>
        </div>

        <!-- Custom Date Range Inputs (Shown when Date Range is Custom Range) -->
        <div id="rdCustomDateRangeRow" class="hidden grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 pt-2 border-t border-slate-100 items-end">
          <div class="lg:col-span-3">
            <label for="rdCustomStartDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Start Date
            </label>
            <input
              type="date"
              id="rdCustomStartDate"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
          <div class="lg:col-span-3">
            <label for="rdCustomEndDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              End Date
            </label>
            <input
              type="date"
              id="rdCustomEndDate"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
          <div class="sm:col-span-2 lg:col-span-6">
            <p class="text-[11px] text-[#64748B] py-1">
              Select a start and end date to filter date-based report items (default sample reference date: Dec 16, 2026).
            </p>
          </div>
        </div>

        <!-- Filter Buttons -->
        <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
          <button
            type="button"
            onclick="clearRdReportFilters()"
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
    <!-- 4. ACTIVE REPORT CONTENT AREA                                         -->
    <!-- ===================================================================== -->
    <div id="rdPrintableReportArea" class="space-y-5">
      <!-- Report Title Banner -->
      <div class="rd-rep-reveal bg-white rounded-lg border border-slate-200 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-md bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
            <i id="rdReportBannerIcon" data-lucide="clipboard-check" class="w-4 h-4"></i>
          </div>
          <div>
            <h2 id="rdReportBannerTitle" class="text-sm font-bold text-[#0B2A5B]">Task Accomplishment Report</h2>
            <p id="rdReportBannerSubtitle" class="text-[11px] text-[#64748B]">
              Regional office task progress, due dates, and completion status (Demonstration Data).
            </p>
          </div>
        </div>
        <span id="rdReportRecordCounter" class="text-[11px] font-semibold text-[#0041A5] bg-blue-50 border border-blue-200 px-2.5 py-1 rounded-md self-start sm:self-auto">
          0 entries
        </span>
      </div>

      <!-- Dynamic Category Summary Metrics -->
      <div id="rdReportSummaryGrid" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Populated dynamically per selected report category -->
      </div>

      <!-- Dynamic Report Table Card -->
      <div class="rd-rep-reveal bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <h3 id="rdReportTableHeading" class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">
            Task Accomplishment Breakdown
          </h3>
          <span class="text-[11px] text-[#64748B]">Read-only demonstration view</span>
        </div>

        <div class="overflow-x-auto rd-table-scroll">
          <table class="w-full text-left border-collapse text-xs">
            <thead id="rdReportTableHead" class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <!-- Populated dynamically -->
            </thead>
            <tbody id="rdReportTableBody" class="divide-y divide-slate-100">
              <!-- Populated dynamically -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 5. TOAST NOTIFICATION CONTAINER                                       -->
  <!-- ===================================================================== -->
  <div id="rdReportToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0 no-print"></div>

  <script>
    // Reference reporting date: Wednesday, Dec 16, 2026
    const RD_REPORT_REF_DATE = '2026-12-16';

    const RD_REPORT_DATA = {
      tasks: {
        title: 'Task Accomplishment Report',
        subtitle: 'Regional office task deliverables, assigned personnel, due dates, and statuses (Demonstration Data).',
        tableHeading: 'Task Accomplishment Table',
        icon: 'clipboard-check',
        rows: [
          {
            title: 'Q4 Obligation & Cash Disbursement Summary',
            personnel: 'Clarissa M. Mendoza',
            dueDate: '2026-12-18',
            status: 'In Progress'
          },
          {
            title: 'Negros Oriental TVI Scholarship Billing Validation',
            personnel: 'Juan Miguel Dela Cruz',
            dueDate: '2026-12-19',
            status: 'Pending'
          },
          {
            title: 'ISO 9001:2015 Internal Quality Audit Consolidated Report',
            personnel: 'Engr. Maria Lourdes Santos',
            dueDate: '2026-12-21',
            status: 'In Progress'
          },
          {
            title: 'Competency Assessors Calibration Attendance & Roster',
            personnel: 'Rowena S. Magbanua',
            dueDate: '2026-12-11',
            status: 'Completed'
          },
          {
            title: 'Regional Office Memorandum Log & Issuance Index',
            personnel: 'Roberto G. Villanueva',
            dueDate: '2026-12-10',
            status: 'Completed'
          },
          {
            title: 'FY 2027 Provincial Target Alignment Matrix',
            personnel: 'Juan Miguel Dela Cruz',
            dueDate: '2026-12-09',
            status: 'Completed'
          },
          {
            title: 'November Regional Supplies & Fuel Liquidation Check',
            personnel: 'Ana Patricia Reyes',
            dueDate: '2026-12-05',
            status: 'Overdue'
          },
          {
            title: 'Q3 Competency Assessment Center Monitoring Sheet',
            personnel: 'Rowena S. Magbanua',
            dueDate: '2026-09-25',
            status: 'Completed'
          }
        ]
      },
      attendance: {
        title: 'Attendance Summary Report',
        subtitle: 'Regional office personnel attendance totals for demonstration reporting.',
        tableHeading: 'Attendance Summary Table',
        icon: 'user-check',
        rows: [
          {
            unit: 'Regional Executive & Secretariat',
            date: '2026-12-16',
            totalPersonnel: 16,
            present: 14,
            absent: 1,
            late: 1
          },
          {
            unit: 'Operations & Scholarship Administration',
            date: '2026-12-16',
            totalPersonnel: 28,
            present: 25,
            absent: 1,
            late: 2
          },
          {
            unit: 'Finance, Budget & Administrative Services',
            date: '2026-12-16',
            totalPersonnel: 24,
            present: 22,
            absent: 1,
            late: 1
          }
        ]
      },
      leave: {
        title: 'Leave Summary Report',
        subtitle: 'Aggregate leave request counts by leave type and approval status (Demonstration Data).',
        tableHeading: 'Leave Summary Table',
        icon: 'calendar-off',
        rows: [
          {
            leaveType: 'Vacation Leave',
            requestCount: 2,
            dateFiled: '2026-12-14',
            status: 'Pending'
          },
          {
            leaveType: 'Special Privilege Leave',
            requestCount: 3,
            dateFiled: '2026-12-15',
            status: 'Pending'
          },
          {
            leaveType: 'Sick Leave',
            requestCount: 1,
            dateFiled: '2026-12-16',
            status: 'Pending'
          },
          {
            leaveType: 'Vacation Leave',
            requestCount: 2,
            dateFiled: '2026-12-10',
            status: 'Approved'
          },
          {
            leaveType: 'Paternity Leave',
            requestCount: 1,
            dateFiled: '2026-12-03',
            status: 'Approved'
          },
          {
            leaveType: 'Maternity Leave',
            requestCount: 1,
            dateFiled: '2026-11-04',
            status: 'Approved'
          },
          {
            leaveType: 'Special Privilege Leave',
            requestCount: 1,
            dateFiled: '2026-12-11',
            status: 'Rejected'
          },
          {
            leaveType: 'Other',
            requestCount: 1,
            dateFiled: '2026-12-08',
            status: 'Rejected'
          }
        ]
      },
      calendar: {
        title: 'Calendar Activities Report',
        subtitle: 'Scheduled meetings, trainings and seminars, and official regional activities (Demonstration Data).',
        tableHeading: 'Calendar Activities Table',
        icon: 'calendar-days',
        rows: [
          {
            title: 'ISO 9001:2015 Year-End Internal Quality Audit',
            eventType: 'Other Official Activities',
            date: '2026-12-17',
            venue: 'TESDA NIR Regional Office, Dumaguete City',
            status: 'Approved'
          },
          {
            title: 'Q4 Financial & Budget Utilization Review',
            eventType: 'Meetings',
            date: '2026-12-18',
            venue: 'Regional Conference Room, TESDA NIR',
            status: 'Pending Clearance'
          },
          {
            title: 'Negros Oriental TVET Provincial Focal Sync',
            eventType: 'Meetings',
            date: '2026-12-21',
            venue: 'Negros Oriental Provincial Office',
            status: 'Scheduled'
          },
          {
            title: 'Competency Assessors Calibration Workshop',
            eventType: 'Trainings and Seminars',
            date: '2026-12-22',
            venue: 'NORSU-TESDA Regional Assessment Hall',
            status: 'Approved'
          },
          {
            title: 'Regional Records & Document Archiving Orientation',
            eventType: 'Trainings and Seminars',
            date: '2026-12-09',
            venue: 'Regional Training Room B',
            status: 'Completed'
          },
          {
            title: 'Q3 Regional Performance Assessment Forum',
            eventType: 'Other Official Activities',
            date: '2026-09-28',
            venue: 'Dumaguete City Conference Hall',
            status: 'Completed'
          }
        ]
      },
      personnel: {
        title: 'Personnel Summary Report',
        subtitle: 'Regional staffing distribution grouped by employment type (Demonstration Data).',
        tableHeading: 'Personnel Summary by Employment Type',
        icon: 'users',
        rows: [
          {
            employmentType: 'Permanent Employees',
            headcount: 46,
            date: '2026-12-16'
          },
          {
            employmentType: 'Casual Employees',
            headcount: 4,
            date: '2026-12-16'
          },
          {
            employmentType: 'Contract of Service (COS)',
            headcount: 12,
            date: '2026-12-16'
          },
          {
            employmentType: 'Job Order (JO)',
            headcount: 6,
            date: '2026-12-16'
          }
        ]
      }
    };

    let rdCurrentCategory = 'tasks';
    let rdFilteredRows = [];

    function escapeRdRepHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function formatRdRepDate(isoStr) {
      if (!isoStr) return '—';
      const parts = isoStr.split('-');
      if (parts.length !== 3) return isoStr;
      const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      if (Number.isNaN(d.getTime())) return isoStr;
      return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function matchesRdDateRange(isoDate, rangeOption, customStart, customEnd) {
      if (!isoDate) return true;
      if (!rangeOption || rangeOption === 'This Year') {
        return isoDate.startsWith('2026-');
      }
      if (rangeOption === 'Today') {
        return isoDate === RD_REPORT_REF_DATE;
      }
      if (rangeOption === 'This Week') {
        // Dec 14, 2026 to Dec 20, 2026
        return isoDate >= '2026-12-14' && isoDate <= '2026-12-20';
      }
      if (rangeOption === 'This Month') {
        return isoDate.startsWith('2026-12-');
      }
      if (rangeOption === 'This Quarter') {
        // Q4 2026: Oct - Dec 2026
        return isoDate >= '2026-10-01' && isoDate <= '2026-12-31';
      }
      if (rangeOption === 'Custom Range') {
        if (customStart && isoDate < customStart) return false;
        if (customEnd && isoDate > customEnd) return false;
        return true;
      }
      return true;
    }

    function handleRdDateRangeChange() {
      const rangeVal = document.getElementById('rdFilterDateRange')?.value || 'This Month';
      const customRow = document.getElementById('rdCustomDateRangeRow');
      if (!customRow) return;

      if (rangeVal === 'Custom Range') {
        customRow.classList.remove('hidden');
        customRow.classList.add('grid');
      } else {
        customRow.classList.add('hidden');
        customRow.classList.remove('grid');
      }
    }

    function selectRdReportCategory(categoryKey) {
      if (!RD_REPORT_DATA[categoryKey]) return;
      rdCurrentCategory = categoryKey;

      const keys = ['tasks', 'attendance', 'leave', 'calendar', 'personnel'];
      keys.forEach((k) => {
        const btn = document.getElementById(`rdCatTab-${k}`);
        if (!btn) return;
        const active = k === categoryKey;
        btn.setAttribute('aria-selected', active ? 'true' : 'false');
        btn.className = active
          ? 'rd-cat-btn px-3.5 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2 whitespace-nowrap transition cursor-pointer bg-[#0041A5] text-white'
          : 'rd-cat-btn px-3.5 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2 whitespace-nowrap transition cursor-pointer text-[#475569] hover:text-[#0B2A5B] hover:bg-slate-100';
      });

      computeAndRenderActiveReport();
      if (window.lucide) lucide.createIcons();
    }

    function getRdFilterState() {
      return {
        dateRange: document.getElementById('rdFilterDateRange')?.value || 'This Month',
        search: (document.getElementById('rdFilterSearch')?.value || '').trim().toLowerCase(),
        customStart: document.getElementById('rdCustomStartDate')?.value || '',
        customEnd: document.getElementById('rdCustomEndDate')?.value || ''
      };
    }

    function updateFilterSummaryBadge(filters) {
      const badgeEl = document.getElementById('rdActiveFilterBadge');
      if (!badgeEl) return;
      let periodText = `Period: ${filters.dateRange}`;
      if (filters.dateRange === 'Custom Range' && (filters.customStart || filters.customEnd)) {
        periodText = `Period: ${filters.customStart || 'Start'} to ${filters.customEnd || 'End'}`;
      }
      const searchText = filters.search ? ` • Search: "${filters.search}"` : '';
      badgeEl.textContent = `${periodText}${searchText}`;
    }

    function filterCategoryRows(categoryKey, rows, filters) {
      return rows.filter((row) => {
        const rowDate = row.dueDate || row.date || row.dateFiled || '';
        if (!matchesRdDateRange(rowDate, filters.dateRange, filters.customStart, filters.customEnd)) {
          return false;
        }

        if (filters.search) {
          const searchableParts = [
            row.title,
            row.personnel,
            row.unit,
            row.status,
            row.leaveType,
            row.eventType,
            row.venue,
            row.employmentType
          ]
            .filter(Boolean)
            .join(' ')
            .toLowerCase();

          if (!searchableParts.includes(filters.search)) {
            return false;
          }
        }

        return true;
      });
    }

    function renderSummaryCards(categoryKey, rows) {
      const gridEl = document.getElementById('rdReportSummaryGrid');
      if (!gridEl) return;

      if (categoryKey === 'tasks') {
        const total = rows.length;
        const completed = rows.filter((r) => r.status === 'Completed').length;
        const pending = rows.filter((r) => r.status === 'Pending' || r.status === 'In Progress').length;
        const overdue = rows.filter((r) => r.status === 'Overdue').length;

        gridEl.className = 'grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4';
        gridEl.innerHTML = buildMetricCards([
          { label: 'Total Tasks', value: total, note: 'Filtered task items', accent: 'border-t-[#0041A5]', valClass: 'text-[#0B2A5B]', icon: 'layers', iconBg: 'bg-blue-50 text-[#0041A5]' },
          { label: 'Completed Tasks', value: completed, note: 'Finalized deliverables', accent: 'border-t-emerald-600', valClass: 'text-emerald-700', icon: 'check-circle-2', iconBg: 'bg-emerald-50 text-emerald-700' },
          { label: 'Pending Tasks', value: pending, note: 'Open or in-progress tasks', accent: 'border-t-[#F59E0B]', valClass: 'text-amber-700', icon: 'clock', iconBg: 'bg-amber-50 text-amber-700' },
          { label: 'Overdue Tasks', value: overdue, note: 'Past target due date', accent: 'border-t-rose-600', valClass: 'text-rose-700', icon: 'alert-triangle', iconBg: 'bg-rose-50 text-rose-700' }
        ]);
        return;
      }

      if (categoryKey === 'attendance') {
        const totalPersonnel = rows.reduce((sum, r) => sum + Number(r.totalPersonnel || 0), 0);
        const present = rows.reduce((sum, r) => sum + Number(r.present || 0), 0);
        const absent = rows.reduce((sum, r) => sum + Number(r.absent || 0), 0);
        const late = rows.reduce((sum, r) => sum + Number(r.late || 0), 0);

        gridEl.className = 'grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4';
        gridEl.innerHTML = buildMetricCards([
          { label: 'Total Personnel', value: totalPersonnel, note: 'Office headcount total', accent: 'border-t-[#0041A5]', valClass: 'text-[#0B2A5B]', icon: 'users', iconBg: 'bg-blue-50 text-[#0041A5]' },
          { label: 'Present', value: present, note: 'Logged on duty', accent: 'border-t-emerald-600', valClass: 'text-emerald-700', icon: 'user-check', iconBg: 'bg-emerald-50 text-emerald-700' },
          { label: 'Absent', value: absent, note: 'Recorded absences', accent: 'border-t-rose-600', valClass: 'text-rose-700', icon: 'user-x', iconBg: 'bg-rose-50 text-rose-700' },
          { label: 'Late', value: late, note: 'Tardy arrivals logged', accent: 'border-t-[#F59E0B]', valClass: 'text-amber-700', icon: 'clock', iconBg: 'bg-amber-50 text-amber-700' }
        ]);
        return;
      }

      if (categoryKey === 'leave') {
        const totalRequests = rows.reduce((sum, r) => sum + Number(r.requestCount || 0), 0);
        const pending = rows.filter((r) => r.status === 'Pending').reduce((sum, r) => sum + Number(r.requestCount || 0), 0);
        const approved = rows.filter((r) => r.status === 'Approved').reduce((sum, r) => sum + Number(r.requestCount || 0), 0);
        const rejected = rows.filter((r) => r.status === 'Rejected').reduce((sum, r) => sum + Number(r.requestCount || 0), 0);

        gridEl.className = 'grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4';
        gridEl.innerHTML = buildMetricCards([
          { label: 'Total Requests', value: totalRequests, note: 'Filtered leave submissions', accent: 'border-t-[#0041A5]', valClass: 'text-[#0B2A5B]', icon: 'file-text', iconBg: 'bg-blue-50 text-[#0041A5]' },
          { label: 'Pending', value: pending, note: 'Awaiting evaluation', accent: 'border-t-[#F59E0B]', valClass: 'text-amber-700', icon: 'clock', iconBg: 'bg-amber-50 text-amber-700' },
          { label: 'Approved', value: approved, note: 'Cleared leave requests', accent: 'border-t-emerald-600', valClass: 'text-emerald-700', icon: 'check-circle-2', iconBg: 'bg-emerald-50 text-emerald-700' },
          { label: 'Rejected', value: rejected, note: 'Disapproved requests', accent: 'border-t-rose-600', valClass: 'text-rose-700', icon: 'x-circle', iconBg: 'bg-rose-50 text-rose-700' }
        ]);
        return;
      }

      if (categoryKey === 'calendar') {
        const totalActivities = rows.length;
        const meetings = rows.filter((r) => r.eventType === 'Meetings').length;
        const trainings = rows.filter((r) => r.eventType === 'Trainings and Seminars').length;
        const otherOfficial = rows.filter((r) => r.eventType === 'Other Official Activities').length;

        gridEl.className = 'grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4';
        gridEl.innerHTML = buildMetricCards([
          { label: 'Total Activities', value: totalActivities, note: 'Scheduled & logged items', accent: 'border-t-[#0041A5]', valClass: 'text-[#0B2A5B]', icon: 'calendar-days', iconBg: 'bg-blue-50 text-[#0041A5]' },
          { label: 'Meetings', value: meetings, note: 'Syncs & review sessions', accent: 'border-t-[#0B2A5B]', valClass: 'text-[#0B2A5B]', icon: 'users', iconBg: 'bg-slate-100 text-[#0B2A5B]' },
          { label: 'Trainings and Seminars', value: trainings, note: 'Workshops & briefings', accent: 'border-t-emerald-600', valClass: 'text-emerald-700', icon: 'graduation-cap', iconBg: 'bg-emerald-50 text-emerald-700' },
          { label: 'Other Official Activities', value: otherOfficial, note: 'Audits & regional events', accent: 'border-t-[#F59E0B]', valClass: 'text-amber-700', icon: 'briefcase', iconBg: 'bg-amber-50 text-amber-700' }
        ]);
        return;
      }

      if (categoryKey === 'personnel') {
        const totalPersonnel = rows.reduce((sum, r) => sum + Number(r.headcount || 0), 0);
        const permanent = rows.filter((r) => r.employmentType === 'Permanent Employees').reduce((sum, r) => sum + Number(r.headcount || 0), 0);
        const casual = rows.filter((r) => r.employmentType === 'Casual Employees').reduce((sum, r) => sum + Number(r.headcount || 0), 0);
        const cos = rows.filter((r) => r.employmentType === 'Contract of Service (COS)').reduce((sum, r) => sum + Number(r.headcount || 0), 0);
        const jo = rows.filter((r) => r.employmentType === 'Job Order (JO)').reduce((sum, r) => sum + Number(r.headcount || 0), 0);

        gridEl.className = 'grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-3 sm:gap-4';
        gridEl.innerHTML = buildMetricCards([
          { label: 'Total Personnel', value: totalPersonnel, note: 'Regional headcount', accent: 'border-t-[#0041A5]', valClass: 'text-[#0B2A5B]', icon: 'users', iconBg: 'bg-blue-50 text-[#0041A5]' },
          { label: 'Permanent Employees', value: permanent, note: 'Plantilla positions', accent: 'border-t-emerald-600', valClass: 'text-emerald-700', icon: 'shield-check', iconBg: 'bg-emerald-50 text-emerald-700' },
          { label: 'Casual Employees', value: casual, note: 'Casual appointments', accent: 'border-t-[#0B2A5B]', valClass: 'text-[#0B2A5B]', icon: 'user-plus', iconBg: 'bg-slate-100 text-[#0B2A5B]' },
          { label: 'Contract of Service (COS)', value: cos, note: 'COS engagements', accent: 'border-t-[#F59E0B]', valClass: 'text-amber-700', icon: 'file-signature', iconBg: 'bg-amber-50 text-amber-700' },
          { label: 'Job Order (JO)', value: jo, note: 'JO personnel', accent: 'border-t-slate-500', valClass: 'text-[#334155]', icon: 'user', iconBg: 'bg-slate-100 text-[#475569]' }
        ]);
      }
    }

    function buildMetricCards(cards) {
      return cards
        .map(
          (c) => `
            <div class="bg-white rounded-lg border border-slate-200 border-t-2 ${c.accent} p-4 shadow-xs">
              <div class="flex items-start justify-between gap-2">
                <div>
                  <p class="text-xs font-medium text-[#64748B]">${escapeRdRepHtml(c.label)}</p>
                  <p class="text-2xl font-bold ${c.valClass} mt-1 tabular-nums">${Number(c.value)}</p>
                  <p class="text-[11px] text-[#64748B] mt-1">${escapeRdRepHtml(c.note)}</p>
                </div>
                <div class="w-9 h-9 rounded-lg ${c.iconBg} flex items-center justify-center shrink-0">
                  <i data-lucide="${c.icon}" class="w-4 h-4"></i>
                </div>
              </div>
            </div>
          `
        )
        .join('');
    }

    function getStatusBadge(status) {
      if (status === 'Completed' || status === 'Approved') {
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">${escapeRdRepHtml(status)}</span>`;
      }
      if (status === 'Overdue' || status === 'Rejected') {
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">${escapeRdRepHtml(status)}</span>`;
      }
      if (status === 'Pending' || status === 'Pending Clearance') {
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">${escapeRdRepHtml(status)}</span>`;
      }
      return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200">${escapeRdRepHtml(status)}</span>`;
    }

    function renderReportTable(categoryKey, rows) {
      const theadEl = document.getElementById('rdReportTableHead');
      const tbodyEl = document.getElementById('rdReportTableBody');
      if (!theadEl || !tbodyEl) return;

      const configs = {
        tasks: {
          headers: ['Task Title', 'Assigned Personnel', 'Due Date', 'Status'],
          colCount: 4,
          renderRow: (r) => `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B]">${escapeRdRepHtml(r.title)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeRdRepHtml(r.personnel)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeRdRepHtml(formatRdRepDate(r.dueDate))}</td>
              <td class="py-3 px-4 whitespace-nowrap">${getStatusBadge(r.status)}</td>
            </tr>
          `
        },
        attendance: {
          headers: ['Functional Unit', 'Total Personnel', 'Present', 'Absent', 'Late'],
          colCount: 5,
          renderRow: (r) => `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeRdRepHtml(r.unit)}</td>
              <td class="py-3 px-4 font-bold text-[#0B2A5B] tabular-nums whitespace-nowrap">${Number(r.totalPersonnel)}</td>
              <td class="py-3 px-4 font-semibold text-emerald-700 tabular-nums whitespace-nowrap">${Number(r.present)}</td>
              <td class="py-3 px-4 font-semibold text-rose-700 tabular-nums whitespace-nowrap">${Number(r.absent)}</td>
              <td class="py-3 px-4 font-semibold text-amber-700 tabular-nums whitespace-nowrap">${Number(r.late)}</td>
            </tr>
          `
        },
        leave: {
          headers: ['Leave Type', 'Number of Requests', 'Status'],
          colCount: 3,
          renderRow: (r) => `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeRdRepHtml(r.leaveType)}</td>
              <td class="py-3 px-4 font-bold text-[#0B2A5B] tabular-nums whitespace-nowrap">${Number(r.requestCount)}</td>
              <td class="py-3 px-4 whitespace-nowrap">${getStatusBadge(r.status)}</td>
            </tr>
          `
        },
        calendar: {
          headers: ['Title', 'Event Type', 'Date', 'Venue', 'Status'],
          colCount: 5,
          renderRow: (r) => `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B]">${escapeRdRepHtml(r.title)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeRdRepHtml(r.eventType)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeRdRepHtml(formatRdRepDate(r.date))}</td>
              <td class="py-3 px-4 text-[#475569]">${escapeRdRepHtml(r.venue)}</td>
              <td class="py-3 px-4 whitespace-nowrap">${getStatusBadge(r.status)}</td>
            </tr>
          `
        },
        personnel: {
          headers: ['Employment Type', 'Total Personnel'],
          colCount: 2,
          renderRow: (r) => `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeRdRepHtml(r.employmentType)}</td>
              <td class="py-3 px-4 font-bold text-[#0B2A5B] tabular-nums whitespace-nowrap">${Number(r.headcount)}</td>
            </tr>
          `
        }
      };

      const cfg = configs[categoryKey];
      theadEl.innerHTML = `
        <tr>
          ${cfg.headers.map((h) => `<th class="py-3 px-4">${escapeRdRepHtml(h)}</th>`).join('')}
        </tr>
      `;

      if (!rows || rows.length === 0) {
        tbodyEl.innerHTML = `
          <tr>
            <td colspan="${cfg.colCount}" class="py-10 px-4 text-center">
              <div class="max-w-sm mx-auto space-y-1.5">
                <p class="text-xs font-bold text-[#0B2A5B]">No demonstration records match the selected filters</p>
                <p class="text-[11px] text-[#64748B]">
                  Try adjusting the date range or search keyword, or click Clear Filters.
                </p>
              </div>
            </td>
          </tr>
        `;
        return;
      }

      tbodyEl.innerHTML = rows.map(cfg.renderRow).join('');
    }

    function computeAndRenderActiveReport() {
      const catObj = RD_REPORT_DATA[rdCurrentCategory];
      if (!catObj) return;

      const filters = getRdFilterState();
      updateFilterSummaryBadge(filters);

      const titleEl = document.getElementById('rdReportBannerTitle');
      const subEl = document.getElementById('rdReportBannerSubtitle');
      const headingEl = document.getElementById('rdReportTableHeading');
      const iconEl = document.getElementById('rdReportBannerIcon');
      const counterEl = document.getElementById('rdReportRecordCounter');

      if (titleEl) titleEl.textContent = catObj.title;
      if (subEl) subEl.textContent = catObj.subtitle;
      if (headingEl) headingEl.textContent = catObj.tableHeading;
      if (iconEl) iconEl.setAttribute('data-lucide', catObj.icon);

      rdFilteredRows = filterCategoryRows(rdCurrentCategory, catObj.rows, filters);

      if (counterEl) {
        counterEl.textContent = `${rdFilteredRows.length} ${rdFilteredRows.length === 1 ? 'record' : 'records'}`;
      }

      renderSummaryCards(rdCurrentCategory, rdFilteredRows);
      renderReportTable(rdCurrentCategory, rdFilteredRows);
      if (window.lucide) lucide.createIcons();
    }

    function applyRdReportFilters() {
      computeAndRenderActiveReport();
      showRdReportToast('Applied report filters to demonstration dataset.', 'info');
    }

    function clearRdReportFilters() {
      const rangeEl = document.getElementById('rdFilterDateRange');
      const searchEl = document.getElementById('rdFilterSearch');
      const startEl = document.getElementById('rdCustomStartDate');
      const endEl = document.getElementById('rdCustomEndDate');

      if (rangeEl) rangeEl.value = 'This Month';
      if (searchEl) searchEl.value = '';
      if (startEl) startEl.value = '';
      if (endEl) endEl.value = '';

      handleRdDateRangeChange();
      computeAndRenderActiveReport();
      showRdReportToast('Report filters cleared.', 'info');
    }

    function refreshRdActiveReport() {
      computeAndRenderActiveReport();
      showRdReportToast('Selected demonstration report refreshed.', 'info');
    }

    function printRdActiveReport() {
      computeAndRenderActiveReport();
      showRdReportToast('Preparing print view for the active filtered report.', 'info');
      setTimeout(() => window.print(), 120);
    }

    function exportRdActiveReportCsv() {
      computeAndRenderActiveReport();

      let headers = [];
      let csvRows = [];

      if (rdCurrentCategory === 'tasks') {
        headers = ['Data Note', 'Task Title', 'Assigned Personnel', 'Due Date', 'Status'];
        csvRows = rdFilteredRows.map((r) => [
          'DEMONSTRATION DATA',
          r.title,
          r.personnel,
          r.dueDate,
          r.status
        ]);
      } else if (rdCurrentCategory === 'attendance') {
        headers = ['Data Note', 'Functional Unit', 'Total Personnel', 'Present', 'Absent', 'Late'];
        csvRows = rdFilteredRows.map((r) => [
          'DEMONSTRATION DATA',
          r.unit,
          r.totalPersonnel,
          r.present,
          r.absent,
          r.late
        ]);
      } else if (rdCurrentCategory === 'leave') {
        headers = ['Data Note', 'Leave Type', 'Number of Requests', 'Status'];
        csvRows = rdFilteredRows.map((r) => [
          'DEMONSTRATION DATA',
          r.leaveType,
          r.requestCount,
          r.status
        ]);
      } else if (rdCurrentCategory === 'calendar') {
        headers = ['Data Note', 'Title', 'Event Type', 'Date', 'Venue', 'Status'];
        csvRows = rdFilteredRows.map((r) => [
          'DEMONSTRATION DATA',
          r.title,
          r.eventType,
          r.date,
          r.venue,
          r.status
        ]);
      } else if (rdCurrentCategory === 'personnel') {
        headers = ['Data Note', 'Employment Type', 'Total Personnel'];
        csvRows = rdFilteredRows.map((r) => [
          'DEMONSTRATION DATA',
          r.employmentType,
          r.headcount
        ]);
      }

      const escapeCsv = (val) => `"${String(val ?? '').replace(/"/g, '""')}"`;
      const content = [headers, ...csvRows]
        .map((line) => line.map(escapeCsv).join(','))
        .join('\r\n');

      const blob = new Blob([content], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.setAttribute('href', url);
      link.setAttribute('download', `demo-report-${rdCurrentCategory}-${RD_REPORT_REF_DATE}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);

      showRdReportToast(`Exported ${rdFilteredRows.length} filtered rows to CSV.`, 'success');
    }

    function showRdReportToast(message, type = 'info') {
      const container = document.getElementById('rdReportToastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      const isSuccess = type === 'success';
      const borderClass = isSuccess ? 'border-l-4 border-l-emerald-600' : 'border-l-4 border-l-[#0041A5]';
      const iconName = isSuccess ? 'check-circle-2' : 'info';
      const iconColor = isSuccess ? 'text-emerald-700' : 'text-[#0041A5]';

      toast.className = `pointer-events-auto bg-white border border-slate-200 ${borderClass} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B] transition-opacity duration-300`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-4 h-4 ${iconColor} shrink-0 mt-0.5"></i>
        <p class="flex-1 leading-snug font-medium">${escapeRdRepHtml(message)}</p>
      `;

      container.appendChild(toast);
      if (window.lucide) lucide.createIcons();

      setTimeout(() => {
        toast.classList.add('opacity-0');
        setTimeout(() => {
          if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 300);
      }, 3200);
    }

    function initRdReportReveal() {
      const els = document.querySelectorAll('.rd-rep-reveal');
      const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      if (prefersReduced || !('IntersectionObserver' in window)) {
        els.forEach((el) => el.classList.add('is-visible'));
        return;
      }

      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.05 }
      );

      els.forEach((el) => {
        observer.observe(el);
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight) {
          el.classList.add('is-visible');
        }
      });
    }

    document.addEventListener('DOMContentLoaded', function () {
      initRdReportReveal();
      handleRdDateRangeChange();
      computeAndRenderActiveReport();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection