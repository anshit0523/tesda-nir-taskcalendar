@extends('layouts.main')

@section('title', 'Reports')
@section('breadcrumb', 'Dashboard / Reports')
@section('page_title', 'Reports')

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

    @media print {
      body {
        background: #FFFFFF !important;
        color: #0F172A !important;
      }
      .no-print,
      #app-sidebar,
      #sidebar-backdrop,
      header,
      footer {
        display: none !important;
      }
      .print-only {
        display: block !important;
      }
      .content-scroll,
      .table-scroll,
      main {
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
        padding: 0 !important;
        margin: 0 !important;
      }
      .print-panel {
        border: 1px solid #CBD5E1 !important;
        box-shadow: none !important;
      }
      table {
        width: 100% !important;
        border-collapse: collapse !important;
      }
      th, td {
        border: 1px solid #CBD5E1 !important;
        color: #0F172A !important;
      }
    }
  </style>

  <div class="lg:max-h-[calc(100vh-11rem)] lg:overflow-y-auto pr-1 content-scroll">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200">
      <div>
        <h1 class="text-lg font-bold text-[#0B2A5B] leading-tight">Reports</h1>
        <p class="text-xs text-[#64748B] mt-0.5">
          Generate, review, and export administrative reports for personnel, tasks, calendar activities, attendance, and leave management.
        </p>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. COMPACT REPORT CATEGORY SELECTOR & FILTERS                          -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 mt-5 shadow-xs no-print">
      <!-- Compact Category Tabs (Synced with Report Category Dropdown) -->
      <div class="flex flex-wrap items-center gap-1.5 pb-3.5 mb-4 border-b border-slate-100" role="tablist" aria-label="Report Categories">
        <button
          type="button"
          data-category-tab="personnel"
          onclick="selectCategoryTab('personnel')"
          class="category-tab px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 border transition cursor-pointer"
        >
          <i data-lucide="users" class="w-3.5 h-3.5"></i>
          <span>Personnel Reports</span>
        </button>

        <button
          type="button"
          data-category-tab="tasks"
          onclick="selectCategoryTab('tasks')"
          class="category-tab px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 border transition cursor-pointer"
        >
          <i data-lucide="check-square" class="w-3.5 h-3.5"></i>
          <span>Task Reports</span>
        </button>

        <button
          type="button"
          data-category-tab="calendar"
          onclick="selectCategoryTab('calendar')"
          class="category-tab px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 border transition cursor-pointer"
        >
          <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
          <span>Calendar Reports</span>
        </button>

        <button
          type="button"
          data-category-tab="attendance"
          onclick="selectCategoryTab('attendance')"
          class="category-tab px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 border transition cursor-pointer"
        >
          <i data-lucide="clock" class="w-3.5 h-3.5"></i>
          <span>Attendance Reports</span>
        </button>

        <button
          type="button"
          data-category-tab="leave"
          onclick="selectCategoryTab('leave')"
          class="category-tab px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 border transition cursor-pointer"
        >
          <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
          <span>Leave Reports</span>
        </button>
      </div>

      <!-- Filter Controls Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Report Category Dropdown -->
        <div class="lg:col-span-3">
          <label for="reportCategorySelect" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Report Category
          </label>
          <select
            id="reportCategorySelect"
            onchange="syncCategoryTabsFromSelect()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="personnel">Personnel Reports</option>
            <option value="tasks">Task Reports</option>
            <option value="calendar">Calendar Reports</option>
            <option value="attendance">Attendance Reports</option>
            <option value="leave">Leave Reports</option>
          </select>
        </div>

        <!-- Start Date -->
        <div class="lg:col-span-2">
          <label for="reportStartDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Start Date
          </label>
          <input
            type="date"
            id="reportStartDate"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
        </div>

        <!-- End Date -->
        <div class="lg:col-span-2">
          <label for="reportEndDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            End Date
          </label>
          <input
            type="date"
            id="reportEndDate"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
        </div>

        <!-- Division -->
        <div class="lg:col-span-3">
          <label for="reportDivisionSelect" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Division
          </label>
          <select
            id="reportDivisionSelect"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="All Divisions">All Divisions</option>
            <option value="Office of the Regional Director (ORD)">Office of the Regional Director (ORD)</option>
            <option value="Regulatory and Operations Division (ROD)">Regulatory and Operations Division (ROD)</option>
            <option value="Financial and Administrative Services Division (FASD)">Financial and Administrative Services Division (FASD)</option>
          </select>
        </div>

        <!-- Action Buttons: Generate Report & Clear Filters -->
        <div class="lg:col-span-2 flex items-center gap-2">
          <button
            type="button"
            onclick="generateReportPreview()"
            class="flex-1 px-3 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center justify-center gap-1.5 shadow-xs transition cursor-pointer"
          >
            <i data-lucide="file-bar-chart-2" class="w-3.5 h-3.5"></i>
            <span>Generate Report</span>
          </button>

          <button
            type="button"
            onclick="clearReportFilters()"
            class="px-2.5 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center justify-center transition cursor-pointer"
            title="Clear Filters"
            aria-label="Clear Filters"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
          </button>
        </div>
      </div>

      <p id="reportFilterNotice" class="hidden text-[11px] text-rose-600 font-medium mt-2.5">
        Start Date cannot be later than End Date. Please adjust the date range.
      </p>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. REPORT PREVIEW PANEL                                               -->
    <!-- ===================================================================== -->
    <div id="reportPreviewEmptyState" class="bg-white rounded-lg border border-slate-200 p-8 mt-5 text-center shadow-xs no-print">
      <div class="w-10 h-10 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center mx-auto mb-2.5">
        <i data-lucide="clipboard-list" class="w-5 h-5"></i>
      </div>
      <h2 class="text-sm font-bold text-[#0B2A5B]">No Report Generated Yet</h2>
      <p class="text-xs text-[#64748B] mt-1 max-w-md mx-auto">
        Select a report category, optional date range, and division above, then click <span class="font-semibold text-[#1E293B]">Generate Report</span> to preview demonstration records.
      </p>
    </div>

    <div id="reportPreviewContainer" class="hidden bg-white rounded-lg border border-slate-200 mt-5 mb-2 overflow-hidden shadow-xs print-panel">
      <!-- Print-Only Header -->
      <div class="print-only hidden px-6 pt-5 pb-3 border-b border-slate-300">
        <p class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B]">
          TESDA NIR Staff Task & Calendar Management System
        </p>
        <h2 id="printReportTitle" class="text-base font-bold text-slate-900 mt-0.5">Report Title</h2>
        <p id="printReportMeta" class="text-xs text-slate-600 mt-0.5"></p>
      </div>

      <!-- Report Metadata Header & Two Actions (Export CSV, Print Report) -->
      <div class="px-5 py-4 border-b border-slate-200 bg-slate-50 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1.5">
          <div class="flex flex-wrap items-center gap-2">
            <h2 id="previewReportTitle" class="text-sm font-bold text-[#0B2A5B]">Personnel Reports</h2>
            <span class="px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide rounded-full bg-amber-100 text-amber-800 border border-amber-200">
              Demonstration Data
            </span>
          </div>

          <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-[#64748B]">
            <span>Date Range: <strong id="previewDateRange" class="text-[#1E293B] font-semibold">All Dates</strong></span>
            <span>Division: <strong id="previewDivision" class="text-[#1E293B] font-semibold">All Divisions</strong></span>
            <span>Generated: <strong id="previewGeneratedDate" class="text-[#1E293B] font-semibold">—</strong></span>
            <span>Total Records: <strong id="previewRecordCount" class="text-[#0041A5] font-semibold">0</strong></span>
          </div>
        </div>

        <!-- Only Two Report Actions: Export CSV & Print Report -->
        <div class="flex items-center gap-2 shrink-0 no-print">
          <button
            type="button"
            onclick="exportReportCSV()"
            class="px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-50 hover:border-slate-400 text-[#1E293B] text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="download" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Export CSV</span>
          </button>

          <button
            type="button"
            onclick="printCurrentReport()"
            class="px-3.5 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="printer" class="w-3.5 h-3.5"></i>
            <span>Print Report</span>
          </button>
        </div>
      </div>

      <!-- Demonstration Data Notice Banner -->
      <div class="px-5 py-2 bg-amber-50 border-b border-amber-200 text-[11px] text-amber-900 flex items-center gap-2">
        <i data-lucide="info" class="w-3.5 h-3.5 text-amber-700 shrink-0"></i>
        <span>
          Displayed rows are <strong class="font-semibold">demonstration data</strong> for frontend preview purposes only and do not reflect live database records.
        </span>
      </div>

      <!-- Dynamic Report Table -->
      <div class="overflow-x-auto table-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead id="reportTableHead" class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
            <!-- Populated dynamically -->
          </thead>
          <tbody id="reportTableBody" class="divide-y divide-slate-100">
            <!-- Populated dynamically -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script>
    const DIVISION_LABELS = {
      ORD: 'Office of the Regional Director (ORD)',
      ROD: 'Regulatory and Operations Division (ROD)',
      FASD: 'Financial and Administrative Services Division (FASD)'
    };

    const CATEGORY_TITLES = {
      personnel: 'Personnel Reports',
      tasks: 'Task Reports',
      calendar: 'Calendar Reports',
      attendance: 'Attendance Reports',
      leave: 'Leave Reports'
    };

    const DEMO_REPORTS = {
      personnel: [
        {
          date: '2026-12-01',
          division: DIVISION_LABELS.ORD,
          employeeName: 'Engr. Maria Lourdes Santos',
          employmentType: 'Permanent',
          employmentStatus: 'Active'
        },
        {
          date: '2026-12-02',
          division: DIVISION_LABELS.ROD,
          employeeName: 'Juan Miguel Dela Cruz',
          employmentType: 'Permanent',
          employmentStatus: 'Active'
        },
        {
          date: '2026-12-03',
          division: DIVISION_LABELS.FASD,
          employeeName: 'Clarissa M. Mendoza',
          employmentType: 'Permanent',
          employmentStatus: 'Active'
        },
        {
          date: '2026-12-05',
          division: DIVISION_LABELS.ROD,
          employeeName: 'Rowena S. Magbanua',
          employmentType: 'Contract of Service',
          employmentStatus: 'Active'
        },
        {
          date: '2026-12-08',
          division: DIVISION_LABELS.FASD,
          employeeName: 'Ana Patricia Reyes',
          employmentType: 'Job Order',
          employmentStatus: 'Active'
        },
        {
          date: '2026-12-10',
          division: DIVISION_LABELS.ORD,
          employeeName: 'Roberto G. Villanueva',
          employmentType: 'Permanent',
          employmentStatus: 'On Leave'
        }
      ],
      tasks: [
        {
          date: '2026-12-18',
          division: DIVISION_LABELS.FASD,
          taskTitle: 'Q4 Obligation & Cash Disbursement Summary',
          assignedPersonnel: 'Clarissa M. Mendoza',
          priority: 'High',
          dueDate: '2026-12-18',
          status: 'In Progress'
        },
        {
          date: '2026-12-19',
          division: DIVISION_LABELS.ROD,
          taskTitle: 'Negros Oriental TVI Scholarship Billing Validation',
          assignedPersonnel: 'Juan Miguel Dela Cruz',
          priority: 'High',
          dueDate: '2026-12-19',
          status: 'Pending'
        },
        {
          date: '2026-12-15',
          division: DIVISION_LABELS.ORD,
          taskTitle: 'ISO 9001:2015 Internal Quality Audit Checklist',
          assignedPersonnel: 'Engr. Maria Lourdes Santos',
          priority: 'Medium',
          dueDate: '2026-12-15',
          status: 'Completed'
        },
        {
          date: '2026-12-22',
          division: DIVISION_LABELS.ORD,
          taskTitle: 'Data Privacy Compliance Briefing Deck',
          assignedPersonnel: 'Roberto G. Villanueva',
          priority: 'Medium',
          dueDate: '2026-12-22',
          status: 'In Progress'
        },
        {
          date: '2026-12-28',
          division: DIVISION_LABELS.FASD,
          taskTitle: 'Year-End ICT & Property Inventory Reconciliation',
          assignedPersonnel: 'Ana Patricia Reyes',
          priority: 'Low',
          dueDate: '2026-12-28',
          status: 'Pending'
        }
      ],
      calendar: [
        {
          date: '2026-12-17',
          division: DIVISION_LABELS.ORD,
          eventTitle: 'ISO 9001:2015 Year-End Internal Quality Audit',
          eventType: 'Official Business',
          venue: 'TESDA NIR Regional Office, Dumaguete City',
          status: 'Approved'
        },
        {
          date: '2026-12-18',
          division: DIVISION_LABELS.FASD,
          eventTitle: 'Q4 Financial & Budget Utilization Review',
          eventType: 'Meeting',
          venue: 'FASD Conference Room, TESDA NIR',
          status: 'Pending'
        },
        {
          date: '2026-12-21',
          division: DIVISION_LABELS.ROD,
          eventTitle: 'Negros Oriental TVET Provincial Focal Sync',
          eventType: 'Official Business',
          venue: 'TESDA Negros Oriental Provincial Office',
          status: 'Pending'
        },
        {
          date: '2026-12-22',
          division: DIVISION_LABELS.ROD,
          eventTitle: 'Competency Assessors Calibration Workshop',
          eventType: 'Training',
          venue: 'NORSU-TESDA Regional Assessment Hall',
          status: 'Approved'
        },
        {
          date: '2026-12-04',
          division: DIVISION_LABELS.ORD,
          eventTitle: 'NIR Regional Office Year-End Planning & Target Setting',
          eventType: 'Conference',
          venue: 'Bethel Guest House Function Hall, Dumaguete City',
          status: 'Completed'
        }
      ],
      attendance: [
        {
          date: '2026-12-15',
          division: DIVISION_LABELS.ORD,
          employeeName: 'Engr. Maria Lourdes Santos',
          attendanceDate: '2026-12-15',
          timeIn: '07:52 AM',
          timeOut: '05:05 PM',
          totalHours: '8.0 hrs',
          status: 'Present'
        },
        {
          date: '2026-12-15',
          division: DIVISION_LABELS.ROD,
          employeeName: 'Juan Miguel Dela Cruz',
          attendanceDate: '2026-12-15',
          timeIn: '08:18 AM',
          timeOut: '05:02 PM',
          totalHours: '7.5 hrs',
          status: 'Late'
        },
        {
          date: '2026-12-15',
          division: DIVISION_LABELS.FASD,
          employeeName: 'Clarissa M. Mendoza',
          attendanceDate: '2026-12-15',
          timeIn: '07:58 AM',
          timeOut: '05:00 PM',
          totalHours: '8.0 hrs',
          status: 'Present'
        },
        {
          date: '2026-12-16',
          division: DIVISION_LABELS.ROD,
          employeeName: 'Rowena S. Magbanua',
          attendanceDate: '2026-12-16',
          timeIn: '08:00 AM',
          timeOut: '05:00 PM',
          totalHours: '8.0 hrs',
          status: 'Present'
        },
        {
          date: '2026-12-16',
          division: DIVISION_LABELS.ORD,
          employeeName: 'Roberto G. Villanueva',
          attendanceDate: '2026-12-16',
          timeIn: '—',
          timeOut: '—',
          totalHours: '0.0 hrs',
          status: 'On Leave'
        }
      ],
      leave: [
        {
          date: '2026-12-16',
          division: DIVISION_LABELS.ORD,
          employeeName: 'Roberto G. Villanueva',
          leaveType: 'Vacation Leave',
          inclusiveDates: 'Dec 16 – Dec 18, 2026',
          numberOfDays: 3,
          status: 'Approved'
        },
        {
          date: '2026-12-14',
          division: DIVISION_LABELS.FASD,
          employeeName: 'Ana Patricia Reyes',
          leaveType: 'Sick Leave',
          inclusiveDates: 'Dec 14, 2026',
          numberOfDays: 1,
          status: 'Approved'
        },
        {
          date: '2026-12-23',
          division: DIVISION_LABELS.ROD,
          employeeName: 'Rowena S. Magbanua',
          leaveType: 'Special Privilege Leave',
          inclusiveDates: 'Dec 23 – Dec 24, 2026',
          numberOfDays: 2,
          status: 'Pending'
        },
        {
          date: '2026-12-11',
          division: DIVISION_LABELS.FASD,
          employeeName: 'Clarissa M. Mendoza',
          leaveType: 'Wellness Leave',
          inclusiveDates: 'Dec 11, 2026',
          numberOfDays: 1,
          status: 'Completed'
        }
      ]
    };

    let currentReportState = null;

    function updateCategoryTabStyles(activeCategory) {
      document.querySelectorAll('.category-tab').forEach((btn) => {
        const isActive = btn.dataset.categoryTab === activeCategory;
        btn.className = isActive
          ? 'category-tab px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 border bg-[#0041A5] text-white border-[#0041A5] transition cursor-pointer'
          : 'category-tab px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 border bg-white text-[#475569] border-slate-200 hover:bg-slate-50 hover:text-[#0B2A5B] transition cursor-pointer';
      });
    }

    function selectCategoryTab(category) {
      const selectEl = document.getElementById('reportCategorySelect');
      if (selectEl) selectEl.value = category;
      updateCategoryTabStyles(category);
    }

    function syncCategoryTabsFromSelect() {
      const selectEl = document.getElementById('reportCategorySelect');
      updateCategoryTabStyles(selectEl ? selectEl.value : 'personnel');
    }

    function clearReportFilters() {
      document.getElementById('reportCategorySelect').value = 'personnel';
      document.getElementById('reportStartDate').value = '';
      document.getElementById('reportEndDate').value = '';
      document.getElementById('reportDivisionSelect').value = 'All Divisions';
      document.getElementById('reportFilterNotice').classList.add('hidden');
      updateCategoryTabStyles('personnel');
    }

    function getFilteredRows(category, startDate, endDate, division) {
      const rows = DEMO_REPORTS[category] || [];
      return rows.filter((row) => {
        const matchesDivision = division === 'All Divisions' || row.division === division;
        const matchesStart = !startDate || row.date >= startDate;
        const matchesEnd = !endDate || row.date <= endDate;
        return matchesDivision && matchesStart && matchesEnd;
      });
    }

    function getColumnsForCategory(category) {
      switch (category) {
        case 'personnel':
          return [
            { label: 'Employee Name', key: 'employeeName' },
            { label: 'Division', key: 'division' },
            { label: 'Employment Type', key: 'employmentType' },
            { label: 'Employment Status', key: 'employmentStatus' }
          ];
        case 'tasks':
          return [
            { label: 'Task Title', key: 'taskTitle' },
            { label: 'Assigned Personnel', key: 'assignedPersonnel' },
            { label: 'Priority', key: 'priority' },
            { label: 'Due Date', key: 'dueDate' },
            { label: 'Status', key: 'status' }
          ];
        case 'calendar':
          return [
            { label: 'Event Title', key: 'eventTitle' },
            { label: 'Event Type', key: 'eventType' },
            { label: 'Date', key: 'date' },
            { label: 'Venue', key: 'venue' },
            { label: 'Status', key: 'status' }
          ];
        case 'attendance':
          return [
            { label: 'Employee Name', key: 'employeeName' },
            { label: 'Attendance Date', key: 'attendanceDate' },
            { label: 'Time In', key: 'timeIn' },
            { label: 'Time Out', key: 'timeOut' },
            { label: 'Total Hours', key: 'totalHours' },
            { label: 'Status', key: 'status' }
          ];
        case 'leave':
          return [
            { label: 'Employee Name', key: 'employeeName' },
            { label: 'Leave Type', key: 'leaveType' },
            { label: 'Inclusive Dates', key: 'inclusiveDates' },
            { label: 'Number of Days', key: 'numberOfDays' },
            { label: 'Status', key: 'status' }
          ];
        default:
          return [];
      }
    }

    function escapeHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function generateReportPreview() {
      const category = document.getElementById('reportCategorySelect').value;
      const startDate = document.getElementById('reportStartDate').value;
      const endDate = document.getElementById('reportEndDate').value;
      const division = document.getElementById('reportDivisionSelect').value;
      const noticeEl = document.getElementById('reportFilterNotice');

      if (startDate && endDate && startDate > endDate) {
        noticeEl.classList.remove('hidden');
        return;
      }
      noticeEl.classList.add('hidden');

      const columns = getColumnsForCategory(category);
      const filteredRows = getFilteredRows(category, startDate, endDate, division);
      const reportTitle = CATEGORY_TITLES[category] || 'Administrative Report';

      const dateRangeLabel =
        startDate && endDate
          ? `${startDate} to ${endDate}`
          : startDate
            ? `From ${startDate}`
            : endDate
              ? `Up to ${endDate}`
              : 'All Dates';

      const generatedDate = new Date().toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: '2-digit'
      });

      currentReportState = {
        category,
        reportTitle,
        dateRangeLabel,
        division,
        generatedDate,
        columns,
        rows: filteredRows
      };

      document.getElementById('reportPreviewEmptyState').classList.add('hidden');
      document.getElementById('reportPreviewContainer').classList.remove('hidden');

      document.getElementById('previewReportTitle').textContent = reportTitle;
      document.getElementById('previewDateRange').textContent = dateRangeLabel;
      document.getElementById('previewDivision').textContent = division;
      document.getElementById('previewGeneratedDate').textContent = generatedDate;
      document.getElementById('previewRecordCount').textContent = filteredRows.length;

      document.getElementById('printReportTitle').textContent = reportTitle;
      document.getElementById('printReportMeta').textContent =
        `Date Range: ${dateRangeLabel} | Division: ${division} | Generated: ${generatedDate} | Total Records: ${filteredRows.length} (Demonstration Data)`;

      const thead = document.getElementById('reportTableHead');
      thead.innerHTML = `
        <tr>
          ${columns.map((col) => `<th class="py-3 px-4">${escapeHtml(col.label)}</th>`).join('')}
        </tr>
      `;

      const tbody = document.getElementById('reportTableBody');
      if (filteredRows.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="${columns.length}" class="py-8 px-4 text-center text-[#64748B]">
              No demonstration records match the selected category, date range, and division.
            </td>
          </tr>
        `;
      } else {
        tbody.innerHTML = filteredRows
          .map(
            (row) => `
            <tr class="hover:bg-slate-50 transition">
              ${columns
                .map((col) => `<td class="py-3 px-4 text-[#1E293B] whitespace-nowrap">${escapeHtml(row[col.key])}</td>`)
                .join('')}
            </tr>
          `
          )
          .join('');
      }

      if (window.lucide) lucide.createIcons();
    }

    function csvCell(val) {
      const str = String(val ?? '').replace(/"/g, '""');
      return `"${str}"`;
    }

    function exportReportCSV() {
      if (!currentReportState) return;

      const { category, reportTitle, dateRangeLabel, division, generatedDate, columns, rows } = currentReportState;
      const lines = [
        [csvCell('System'), csvCell('TESDA NIR Staff Task & Calendar Management System')].join(','),
        [csvCell('Report Title'), csvCell(reportTitle)].join(','),
        [csvCell('Date Range'), csvCell(dateRangeLabel)].join(','),
        [csvCell('Division'), csvCell(division)].join(','),
        [csvCell('Generated Date'), csvCell(generatedDate)].join(','),
        [csvCell('Data Note'), csvCell('Demonstration Data')].join(','),
        [],
        columns.map((col) => csvCell(col.label)).join(','),
        ...rows.map((row) => columns.map((col) => csvCell(row[col.key])).join(','))
      ];

      const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      const todaySlug = new Date().toISOString().slice(0, 10);
      const divSlug = division === 'All Divisions'
        ? 'all-divisions'
        : division.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');

      link.href = url;
      link.setAttribute('download', `tesda-nir-${category}-report-${divSlug}-${todaySlug}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);
    }

    function printCurrentReport() {
      if (!currentReportState) return;
      window.print();
    }

    document.addEventListener('DOMContentLoaded', function () {
      updateCategoryTabStyles('personnel');
      generateReportPreview();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection