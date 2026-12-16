@extends('layouts.main')

@section('title', 'HR Reports')
@section('breadcrumb', 'Dashboard / HR Reports')
@section('page_title', 'HR Reports')

@section('content')
  <style>
    .hr-rep-page {
      font-family: 'Frutiger', sans-serif;
    }

    .hr-rep-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .hr-rep-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .hr-rep-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .hr-rep-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }

    @media print {
      body * {
        visibility: hidden;
      }
      #hrReportPreviewArea,
      #hrReportPreviewArea * {
        visibility: visible;
      }
      #hrReportPreviewArea {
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

  <div class="hr-rep-page space-y-5 text-[#1E293B] overflow-x-hidden">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs no-print">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">HR Reports</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Demonstration Reporting Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Generate and review personnel, attendance, leave, and calendar reports for HR monitoring and administrative reference.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            onclick="refreshHrReports()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            onclick="printHrReportPreview()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="printer" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Print Report</span>
          </button>

          <button
            type="button"
            onclick="exportHrReportCsv()"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="download" class="w-3.5 h-3.5"></i>
            <span>Export CSV</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. REPORT CATEGORIES & FILTERS                                        -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs space-y-4 no-print">
      <!-- Category Tabs -->
      <div class="overflow-x-auto hr-rep-scroll pb-1 border-b border-slate-100">
        <div class="flex items-center gap-1.5 min-w-max" role="tablist">
          <button
            type="button"
            role="tab"
            data-hr-rep-cat="Personnel"
            onclick="selectHrReportCategory('Personnel')"
            class="hr-rep-cat-tab px-3.5 py-2 rounded-md border text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-[#0041A5] text-white border-[#0041A5]"
          >
            <i data-lucide="users" class="w-3.5 h-3.5"></i>
            <span>Personnel Reports</span>
          </button>

          <button
            type="button"
            role="tab"
            data-hr-rep-cat="Attendance"
            onclick="selectHrReportCategory('Attendance')"
            class="hr-rep-cat-tab px-3.5 py-2 rounded-md border text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-slate-50 hover:bg-slate-100 text-[#475569] border-slate-200"
          >
            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
            <span>Attendance Reports</span>
          </button>

          <button
            type="button"
            role="tab"
            data-hr-rep-cat="Leave"
            onclick="selectHrReportCategory('Leave')"
            class="hr-rep-cat-tab px-3.5 py-2 rounded-md border text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-slate-50 hover:bg-slate-100 text-[#475569] border-slate-200"
          >
            <i data-lucide="calendar-off" class="w-3.5 h-3.5"></i>
            <span>Leave Reports</span>
          </button>

          <button
            type="button"
            role="tab"
            data-hr-rep-cat="Calendar"
            onclick="selectHrReportCategory('Calendar')"
            class="hr-rep-cat-tab px-3.5 py-2 rounded-md border text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-slate-50 hover:bg-slate-100 text-[#475569] border-slate-200"
          >
            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
            <span>Calendar Reports</span>
          </button>
        </div>
      </div>

      <!-- Filter Controls -->
      <form id="hrReportFilterForm" onsubmit="event.preventDefault(); generateHrReport(true);" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          <!-- Report Type -->
          <div class="sm:col-span-2 lg:col-span-4">
            <label for="hrRepTypeSelect" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Report Type
            </label>
            <select
              id="hrRepTypeSelect"
              onchange="handleHrReportTypeChange()"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <!-- Populated dynamically by category -->
            </select>
          </div>

          <!-- Date From -->
          <div class="lg:col-span-2">
            <label for="hrRepDateFrom" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date From
            </label>
            <input
              type="date"
              id="hrRepDateFrom"
              value="2026-12-01"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>

          <!-- Date To -->
          <div class="lg:col-span-2">
            <label for="hrRepDateTo" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Date To
            </label>
            <input
              type="date"
              id="hrRepDateTo"
              value="2026-12-31"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>

          <!-- Category-specific / Common Filters -->
          <div id="hrRepFilterGroupEmpType" class="lg:col-span-2">
            <label for="hrRepFilterEmpType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Employment Type
            </label>
            <select
              id="hrRepFilterEmpType"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Permanent">Permanent</option>
              <option value="Casual">Casual</option>
              <option value="Contract of Service (COS)">Contract of Service (COS)</option>
              <option value="Job Order (JO)">Job Order (JO)</option>
            </select>
          </div>

          <div id="hrRepFilterGroupEmpStatus" class="lg:col-span-2">
            <label for="hrRepFilterEmpStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Employment Status
            </label>
            <select
              id="hrRepFilterEmpStatus"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
              <option value="Resigned">Resigned</option>
              <option value="Retired">Retired</option>
            </select>
          </div>

          <div id="hrRepFilterGroupAttStatus" class="lg:col-span-2 hidden">
            <label for="hrRepFilterAttStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Attendance Status
            </label>
            <select
              id="hrRepFilterAttStatus"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Present">Present</option>
              <option value="Absent">Absent</option>
              <option value="Late">Late</option>
              <option value="On Leave">On Leave</option>
            </select>
          </div>

          <div id="hrRepFilterGroupLeaveStatus" class="lg:col-span-2 hidden">
            <label for="hrRepFilterLeaveStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Leave Status
            </label>
            <select
              id="hrRepFilterLeaveStatus"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Pending">Pending</option>
              <option value="Approved">Approved</option>
              <option value="Rejected">Rejected</option>
            </select>
          </div>

          <div id="hrRepFilterGroupEventType" class="lg:col-span-2 hidden">
            <label for="hrRepFilterEventType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Event Type
            </label>
            <select
              id="hrRepFilterEventType"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Meeting">Meeting</option>
              <option value="Training">Training</option>
              <option value="Seminar">Seminar</option>
              <option value="Conference">Conference</option>
              <option value="Official Business">Official Business</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
          <button
            type="button"
            onclick="clearHrReportFilters()"
            class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Clear Filters</span>
          </button>

          <button
            type="submit"
            class="px-4 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
            <span>Generate Report</span>
          </button>
        </div>
      </form>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. REPORT PREVIEW AREA                                                -->
    <!-- ===================================================================== -->
    <div id="hrReportPreviewArea" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <!-- Official Report Heading -->
      <div class="p-5 sm:p-6 border-b border-slate-200 bg-slate-50/60">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
          <div class="space-y-1">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#0041A5]">
              Technical Education and Skills Development Authority – Negros Island Region (TESDA NIR)
            </p>
            <h2 id="hrRepPreviewTitle" class="text-base sm:text-lg font-bold text-[#0B2A5B]">
              Personnel Master List
            </h2>
            <p id="hrRepPreviewSubtitle" class="text-xs text-[#64748B]">
              Administrative HR report generated from demonstration records.
            </p>
          </div>

          <div class="text-xs text-[#475569] md:text-right space-y-1 shrink-0">
            <p><span class="font-semibold text-[#0B2A5B]">Date Range:</span> <span id="hrRepPreviewDateRange">Dec 01, 2026 – Dec 31, 2026</span></p>
            <p><span class="font-semibold text-[#0B2A5B]">Generated:</span> <span id="hrRepPreviewGeneratedAt" class="tabular-nums">Dec 16, 2026, 05:27 PM</span></p>
            <p><span class="font-semibold text-[#0B2A5B]">Records:</span> <span id="hrRepPreviewRecordCount" class="font-bold text-[#0041A5] tabular-nums">0</span></p>
          </div>
        </div>

        <!-- Report Summary Figures (Inside Report Preview) -->
        <div id="hrRepSummaryGrid" class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5 pt-4 border-t border-slate-200/80">
          <!-- Populated dynamically per report category -->
        </div>
      </div>

      <!-- Detailed Records Table -->
      <div class="overflow-x-auto hr-rep-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr id="hrRepTableHeadRow" class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <!-- Populated dynamically -->
            </tr>
          </thead>
          <tbody id="hrRepTableBody" class="divide-y divide-slate-100">
            <!-- Populated dynamically -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 4. TOAST NOTIFICATION CONTAINER                                       -->
  <!-- ===================================================================== -->
  <div id="hrRepToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0 no-print"></div>

  <script>
    const HR_REP_DEFAULT_FROM = '2026-12-01';
    const HR_REP_DEFAULT_TO = '2026-12-31';
    const HR_REP_UPCOMING_CUTOFF = '2026-12-16';

    const HR_REP_TYPES_BY_CATEGORY = {
      Personnel: [
        'Personnel Master List',
        'Personnel by Employment Type',
        'Personnel by Employment Status',
        'Active and Inactive Personnel Summary'
      ],
      Attendance: [
        'Daily Attendance Summary',
        'Attendance Records by Date Range',
        'Present, Absent, Late, and On Leave Summary',
        'Personnel Attendance History'
      ],
      Leave: [
        'Leave Request Summary',
        'Approved Leave Requests',
        'Pending Leave Requests',
        'Rejected Leave Requests',
        'Leave Records by Date Range'
      ],
      Calendar: [
        'Upcoming Calendar Activities',
        'Completed Calendar Activities',
        'Calendar Events by Date Range',
        'Calendar Activities by Event Type'
      ]
    };

    const HR_PERSONNEL_SAMPLE = [
      {
        name: 'Roberto G. Villanueva',
        empNo: 'TESDA-NIR-0104',
        empType: 'Permanent',
        empStatus: 'Active',
        recordDate: '2026-12-02',
        remarks: 'Standard active personnel record'
      },
      {
        name: 'Engr. Maria Lourdes Santos',
        empNo: 'TESDA-NIR-0108',
        empType: 'Permanent',
        empStatus: 'Active',
        recordDate: '2026-12-04',
        remarks: 'Standard active personnel record'
      },
      {
        name: 'Rowena S. Magbanua',
        empNo: 'TESDA-NIR-0218',
        empType: 'Permanent',
        empStatus: 'Active',
        recordDate: '2026-12-05',
        remarks: 'Standard active personnel record'
      },
      {
        name: 'Juan Miguel Dela Cruz',
        empNo: 'TESDA-NIR-0211',
        empType: 'Permanent',
        empStatus: 'Active',
        recordDate: '2026-12-08',
        remarks: 'Standard active personnel record'
      },
      {
        name: 'Angela Mae T. Navarro',
        empNo: 'TESDA-NIR-0225',
        empType: 'Contract of Service (COS)',
        empStatus: 'Active',
        recordDate: '2026-12-10',
        remarks: 'Contract of Service engagement'
      },
      {
        name: 'Carlos Eduardo Lim',
        empNo: 'TESDA-NIR-0309',
        empType: 'Job Order (JO)',
        empStatus: 'Active',
        recordDate: '2026-12-12',
        remarks: 'Job Order engagement'
      },
      {
        name: 'Derrick John P. Alcala',
        empNo: 'TESDA-NIR-0317',
        empType: 'Casual',
        empStatus: 'Inactive',
        recordDate: '2026-12-14',
        remarks: 'Inactive appointment status'
      },
      {
        name: 'Clarissa M. Mendoza',
        empNo: 'TESDA-NIR-0302',
        empType: 'Permanent',
        empStatus: 'Retired',
        recordDate: '2026-11-28',
        remarks: 'Retired from service'
      },
      {
        name: 'Ana Patricia Reyes',
        empNo: 'TESDA-NIR-0312',
        empType: 'Contract of Service (COS)',
        empStatus: 'Resigned',
        recordDate: '2026-11-18',
        remarks: 'Contract ended / resigned'
      }
    ];

    const HR_ATTENDANCE_SAMPLE = [
      {
        name: 'Roberto G. Villanueva',
        empNo: 'TESDA-NIR-0104',
        empType: 'Permanent',
        empStatus: 'Active',
        date: '2026-12-16',
        timeIn: '07:48 AM',
        timeOut: '05:05 PM',
        totalHours: '8.0',
        status: 'Present'
      },
      {
        name: 'Engr. Maria Lourdes Santos',
        empNo: 'TESDA-NIR-0108',
        empType: 'Permanent',
        empStatus: 'Active',
        date: '2026-12-16',
        timeIn: '08:18 AM',
        timeOut: '05:12 PM',
        totalHours: '7.5',
        status: 'Late'
      },
      {
        name: 'Rowena S. Magbanua',
        empNo: 'TESDA-NIR-0218',
        empType: 'Permanent',
        empStatus: 'Active',
        date: '2026-12-16',
        timeIn: '07:52 AM',
        timeOut: '05:02 PM',
        totalHours: '8.0',
        status: 'Present'
      },
      {
        name: 'Angela Mae T. Navarro',
        empNo: 'TESDA-NIR-0225',
        empType: 'Contract of Service (COS)',
        empStatus: 'Active',
        date: '2026-12-16',
        timeIn: '—',
        timeOut: '—',
        totalHours: '0.0',
        status: 'On Leave'
      },
      {
        name: 'Derrick John P. Alcala',
        empNo: 'TESDA-NIR-0317',
        empType: 'Casual',
        empStatus: 'Inactive',
        date: '2026-12-16',
        timeIn: '—',
        timeOut: '—',
        totalHours: '0.0',
        status: 'Absent'
      },
      {
        name: 'Carlos Eduardo Lim',
        empNo: 'TESDA-NIR-0309',
        empType: 'Job Order (JO)',
        empStatus: 'Active',
        date: '2026-12-15',
        timeIn: '07:54 AM',
        timeOut: '05:01 PM',
        totalHours: '8.0',
        status: 'Present'
      },
      {
        name: 'Juan Miguel Dela Cruz',
        empNo: 'TESDA-NIR-0211',
        empType: 'Permanent',
        empStatus: 'Active',
        date: '2026-12-14',
        timeIn: '07:50 AM',
        timeOut: '05:00 PM',
        totalHours: '8.0',
        status: 'Present'
      }
    ];

    const HR_LEAVE_SAMPLE = [
      {
        name: 'Roberto G. Villanueva',
        empNo: 'TESDA-NIR-0104',
        empType: 'Permanent',
        empStatus: 'Active',
        leaveType: 'Vacation Leave',
        inclusiveDates: 'Dec 21, 2026 – Dec 23, 2026',
        days: 3,
        dateFiled: '2026-12-16',
        status: 'Pending'
      },
      {
        name: 'Rowena S. Magbanua',
        empNo: 'TESDA-NIR-0218',
        empType: 'Permanent',
        empStatus: 'Active',
        leaveType: 'Special Privilege Leave',
        inclusiveDates: 'Dec 18, 2026',
        days: 1,
        dateFiled: '2026-12-15',
        status: 'Pending'
      },
      {
        name: 'Engr. Maria Lourdes Santos',
        empNo: 'TESDA-NIR-0108',
        empType: 'Permanent',
        empStatus: 'Active',
        leaveType: 'Sick Leave',
        inclusiveDates: 'Dec 14, 2026 – Dec 15, 2026',
        days: 2,
        dateFiled: '2026-12-14',
        status: 'Approved'
      },
      {
        name: 'Angela Mae T. Navarro',
        empNo: 'TESDA-NIR-0225',
        empType: 'Contract of Service (COS)',
        empStatus: 'Active',
        leaveType: 'Other',
        inclusiveDates: 'Dec 16, 2026',
        days: 1,
        dateFiled: '2026-12-16',
        status: 'Approved'
      },
      {
        name: 'Derrick John P. Alcala',
        empNo: 'TESDA-NIR-0317',
        empType: 'Casual',
        empStatus: 'Inactive',
        leaveType: 'Vacation Leave',
        inclusiveDates: 'Dec 07, 2026 – Dec 09, 2026',
        days: 3,
        dateFiled: '2026-12-03',
        status: 'Rejected'
      },
      {
        name: 'Carlos Eduardo Lim',
        empNo: 'TESDA-NIR-0309',
        empType: 'Job Order (JO)',
        empStatus: 'Active',
        leaveType: 'Other',
        inclusiveDates: 'Dec 15, 2026',
        days: 1,
        dateFiled: '2026-12-15',
        status: 'Approved'
      }
    ];

    const HR_CALENDAR_SAMPLE = [
      {
        title: 'Year-End Personnel Coordination Meeting',
        eventType: 'Meeting',
        eventDate: '2026-12-16',
        timeWindow: '09:00 AM – 10:30 AM',
        venue: 'TESDA NIR Regional Conference Room',
        status: 'Approved'
      },
      {
        title: 'Records Digitization & File Indexing Session',
        eventType: 'Training',
        eventDate: '2026-12-16',
        timeWindow: '01:30 PM – 03:30 PM',
        venue: 'Regional ICT & Records Room',
        status: 'Approved'
      },
      {
        title: 'Regional Staff Orientation on Service Standards',
        eventType: 'Seminar',
        eventDate: '2026-12-18',
        timeWindow: '09:00 AM – 11:30 AM',
        venue: 'TESDA NIR Regional Conference Room',
        status: 'Approved'
      },
      {
        title: 'Provincial & Regional Assessment Conference',
        eventType: 'Conference',
        eventDate: '2026-12-21',
        timeWindow: '08:30 AM – 12:00 PM',
        venue: 'Dumaguete Regional Hall',
        status: 'Pending'
      },
      {
        title: 'Official Document Delivery & Liaison Run',
        eventType: 'Official Business',
        eventDate: '2026-12-22',
        timeWindow: '08:00 AM – 11:00 AM',
        venue: 'Dumaguete City Partner Offices',
        status: 'Approved'
      },
      {
        title: 'Q4 Administrative Workflow Review Meeting',
        eventType: 'Meeting',
        eventDate: '2026-12-09',
        timeWindow: '10:00 AM – 11:30 AM',
        venue: 'TESDA NIR Regional Conference Room',
        status: 'Completed'
      },
      {
        title: 'Holiday Scheduling Briefing',
        eventType: 'Other',
        eventDate: '2026-12-11',
        timeWindow: '02:00 PM – 03:00 PM',
        venue: 'Meeting Room B',
        status: 'Cancelled'
      }
    ];

    let hrActiveReportCategory = 'Personnel';
    let hrCurrentReportRows = [];
    let hrCurrentCsvHeaders = [];

    function escapeHrRepHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function formatHrRepDate(isoStr) {
      if (!isoStr) return '—';
      const parts = isoStr.split('-');
      if (parts.length !== 3) return isoStr;
      const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      if (Number.isNaN(d.getTime())) return isoStr;
      return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function getFormattedTimestampNow() {
      const now = new Date();
      return now.toLocaleString('en-US', {
        month: 'short',
        day: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    }

    function getStatusBadgeHtml(status) {
      switch (status) {
        case 'Active':
        case 'Present':
        case 'Approved':
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">${escapeHrRepHtml(status)}</span>`;
        case 'Inactive':
        case 'Resigned':
        case 'Retired':
        case 'Absent':
        case 'Rejected':
        case 'Cancelled':
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">${escapeHrRepHtml(status)}</span>`;
        case 'Late':
        case 'Pending':
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">${escapeHrRepHtml(status)}</span>`;
        case 'On Leave':
        case 'Completed':
        default:
          return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200">${escapeHrRepHtml(status)}</span>`;
      }
    }

    function updateFilterVisibilityForCategory(category) {
      const empTypeEl = document.getElementById('hrRepFilterGroupEmpType');
      const empStatusEl = document.getElementById('hrRepFilterGroupEmpStatus');
      const attStatusEl = document.getElementById('hrRepFilterGroupAttStatus');
      const leaveStatusEl = document.getElementById('hrRepFilterGroupLeaveStatus');
      const eventTypeEl = document.getElementById('hrRepFilterGroupEventType');

      if (empTypeEl) empTypeEl.classList.toggle('hidden', category === 'Calendar');
      if (empStatusEl) empStatusEl.classList.toggle('hidden', category === 'Calendar');
      if (attStatusEl) attStatusEl.classList.toggle('hidden', category !== 'Attendance');
      if (leaveStatusEl) leaveStatusEl.classList.toggle('hidden', category !== 'Leave');
      if (eventTypeEl) eventTypeEl.classList.toggle('hidden', category !== 'Calendar');
    }

    function populateReportTypeSelect(category) {
      const selectEl = document.getElementById('hrRepTypeSelect');
      if (!selectEl) return;
      const types = HR_REP_TYPES_BY_CATEGORY[category] || [];
      selectEl.innerHTML = types
        .map((t, idx) => `<option value="${escapeHrRepHtml(t)}" ${idx === 0 ? 'selected' : ''}>${escapeHrRepHtml(t)}</option>`)
        .join('');
    }

    function selectHrReportCategory(category) {
      hrActiveReportCategory = category;

      document.querySelectorAll('.hr-rep-cat-tab').forEach((btn) => {
        const isSel = btn.getAttribute('data-hr-rep-cat') === category;
        if (isSel) {
          btn.className = 'hr-rep-cat-tab px-3.5 py-2 rounded-md border text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-[#0041A5] text-white border-[#0041A5]';
        } else {
          btn.className = 'hr-rep-cat-tab px-3.5 py-2 rounded-md border text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-slate-50 hover:bg-slate-100 text-[#475569] border-slate-200';
        }
      });

      populateReportTypeSelect(category);
      updateFilterVisibilityForCategory(category);
      generateHrReport(false);
      if (window.lucide) lucide.createIcons();
    }

    function handleHrReportTypeChange() {
      const reportType = document.getElementById('hrRepTypeSelect')?.value || '';
      const leaveStatusSelect = document.getElementById('hrRepFilterLeaveStatus');
      const attStatusSelect = document.getElementById('hrRepFilterAttStatus');

      if (hrActiveReportCategory === 'Leave' && leaveStatusSelect) {
        if (reportType === 'Approved Leave Requests') leaveStatusSelect.value = 'Approved';
        else if (reportType === 'Pending Leave Requests') leaveStatusSelect.value = 'Pending';
        else if (reportType === 'Rejected Leave Requests') leaveStatusSelect.value = 'Rejected';
        else if (reportType === 'Leave Request Summary') leaveStatusSelect.value = 'All';
      }

      if (hrActiveReportCategory === 'Attendance' && attStatusSelect) {
        if (reportType === 'Daily Attendance Summary') {
          const fromEl = document.getElementById('hrRepDateFrom');
          const toEl = document.getElementById('hrRepDateTo');
          if (fromEl) fromEl.value = '2026-12-16';
          if (toEl) toEl.value = '2026-12-16';
        }
      }

      generateHrReport(false);
    }

    function clearHrReportFilters() {
      const fromEl = document.getElementById('hrRepDateFrom');
      const toEl = document.getElementById('hrRepDateTo');
      const empTypeEl = document.getElementById('hrRepFilterEmpType');
      const empStatusEl = document.getElementById('hrRepFilterEmpStatus');
      const attStatusEl = document.getElementById('hrRepFilterAttStatus');
      const leaveStatusEl = document.getElementById('hrRepFilterLeaveStatus');
      const eventTypeEl = document.getElementById('hrRepFilterEventType');

      if (fromEl) fromEl.value = HR_REP_DEFAULT_FROM;
      if (toEl) toEl.value = HR_REP_DEFAULT_TO;
      if (empTypeEl) empTypeEl.value = 'All';
      if (empStatusEl) empStatusEl.value = 'All';
      if (attStatusEl) attStatusEl.value = 'All';
      if (leaveStatusEl) leaveStatusEl.value = 'All';
      if (eventTypeEl) eventTypeEl.value = 'All';

      populateReportTypeSelect(hrActiveReportCategory);
      generateHrReport(false);
      showHrRepToast('Report filters cleared.', 'info');
    }

    function refreshHrReports() {
      generateHrReport(false);
      showHrRepToast('Report preview refreshed.', 'info');
    }

    function renderSummaryCardsHtml(cards) {
      const grid = document.getElementById('hrRepSummaryGrid');
      if (!grid) return;
      grid.innerHTML = cards
        .map((c) => `
          <div class="bg-white rounded-md border border-slate-200 p-3">
            <p class="text-[11px] font-medium text-[#64748B]">${escapeHrRepHtml(c.label)}</p>
            <p class="text-lg font-bold ${escapeHrRepHtml(c.colorClass || 'text-[#0B2A5B]')} mt-0.5 tabular-nums">${escapeHrRepHtml(String(c.value))}</p>
          </div>
        `)
        .join('');
    }

    function generateHrReport(notify = false) {
      const reportType = document.getElementById('hrRepTypeSelect')?.value || '';
      const dateFrom = document.getElementById('hrRepDateFrom')?.value || '';
      const dateTo = document.getElementById('hrRepDateTo')?.value || '';
      const empType = document.getElementById('hrRepFilterEmpType')?.value || 'All';
      const empStatus = document.getElementById('hrRepFilterEmpStatus')?.value || 'All';
      const attStatus = document.getElementById('hrRepFilterAttStatus')?.value || 'All';
      const leaveStatus = document.getElementById('hrRepFilterLeaveStatus')?.value || 'All';
      const eventType = document.getElementById('hrRepFilterEventType')?.value || 'All';

      const titleEl = document.getElementById('hrRepPreviewTitle');
      const rangeEl = document.getElementById('hrRepPreviewDateRange');
      const genAtEl = document.getElementById('hrRepPreviewGeneratedAt');
      const countEl = document.getElementById('hrRepPreviewRecordCount');
      const headRow = document.getElementById('hrRepTableHeadRow');
      const bodyEl = document.getElementById('hrRepTableBody');

      if (titleEl) titleEl.textContent = reportType || `${hrActiveReportCategory} Report`;
      if (rangeEl) {
        if (dateFrom && dateTo) rangeEl.textContent = `${formatHrRepDate(dateFrom)} – ${formatHrRepDate(dateTo)}`;
        else if (dateFrom) rangeEl.textContent = `From ${formatHrRepDate(dateFrom)}`;
        else if (dateTo) rangeEl.textContent = `Until ${formatHrRepDate(dateTo)}`;
        else rangeEl.textContent = 'All Dates';
      }
      if (genAtEl) genAtEl.textContent = getFormattedTimestampNow();

      if (hrActiveReportCategory === 'Personnel') {
        let rows = HR_PERSONNEL_SAMPLE.filter((item) => {
          if (dateFrom && item.recordDate < dateFrom) return false;
          if (dateTo && item.recordDate > dateTo) return false;
          if (empType !== 'All' && item.empType !== empType) return false;
          if (empStatus !== 'All' && item.empStatus !== empStatus) return false;
          if (reportType === 'Active and Inactive Personnel Summary') {
            return item.empStatus === 'Active' || item.empStatus === 'Inactive';
          }
          return true;
        });

        if (reportType === 'Personnel by Employment Type') {
          rows = [...rows].sort((a, b) => a.empType.localeCompare(b.empType) || a.name.localeCompare(b.name));
        } else if (reportType === 'Personnel by Employment Status') {
          rows = [...rows].sort((a, b) => a.empStatus.localeCompare(b.empStatus) || a.name.localeCompare(b.name));
        }

        const totalP = rows.length;
        const activeP = rows.filter((r) => r.empStatus === 'Active').length;
        const inactiveP = rows.filter((r) => r.empStatus === 'Inactive').length;
        const otherP = totalP - activeP - inactiveP;

        renderSummaryCardsHtml([
          { label: 'Total Personnel', value: totalP, colorClass: 'text-[#0B2A5B]' },
          { label: 'Active Personnel', value: activeP, colorClass: 'text-emerald-700' },
          { label: 'Inactive Personnel', value: inactiveP, colorClass: 'text-rose-700' },
          { label: 'Resigned / Retired', value: otherP, colorClass: 'text-[#0041A5]' }
        ]);

        if (countEl) countEl.textContent = String(totalP);
        hrCurrentCsvHeaders = ['Personnel Name', 'Employee Number', 'Employment Type', 'Employment Status', 'Record Date', 'Remarks'];
        hrCurrentReportRows = rows.map((r) => [r.name, r.empNo, r.empType, r.empStatus, r.recordDate, r.remarks]);

        if (headRow) {
          headRow.innerHTML = `
            <th class="py-3 px-4">Personnel Name</th>
            <th class="py-3 px-4">Employee Number</th>
            <th class="py-3 px-4">Employment Type</th>
            <th class="py-3 px-4">Employment Status</th>
            <th class="py-3 px-4">Record Date</th>
            <th class="py-3 px-4">Remarks</th>
          `;
        }

        if (!rows.length) {
          bodyEl.innerHTML = renderEmptyReportRow(6, 'No personnel records match the selected filters.');
        } else {
          bodyEl.innerHTML = rows
            .map((r) => `
              <tr class="hover:bg-slate-50/70">
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeHrRepHtml(r.name)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrRepHtml(r.empNo)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrRepHtml(r.empType)}</td>
                <td class="py-3 px-4 whitespace-nowrap">${getStatusBadgeHtml(r.empStatus)}</td>
                <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${escapeHrRepHtml(formatHrRepDate(r.recordDate))}</td>
                <td class="py-3 px-4 text-[#475569]">${escapeHrRepHtml(r.remarks)}</td>
              </tr>
            `)
            .join('');
        }
      } else if (hrActiveReportCategory === 'Attendance') {
        let rows = HR_ATTENDANCE_SAMPLE.filter((item) => {
          if (dateFrom && item.date < dateFrom) return false;
          if (dateTo && item.date > dateTo) return false;
          if (empType !== 'All' && item.empType !== empType) return false;
          if (empStatus !== 'All' && item.empStatus !== empStatus) return false;
          if (attStatus !== 'All' && item.status !== attStatus) return false;
          return true;
        });

        if (reportType === 'Personnel Attendance History') {
          rows = [...rows].sort((a, b) => a.name.localeCompare(b.name) || b.date.localeCompare(a.date));
        }

        const presentC = rows.filter((r) => r.status === 'Present').length;
        const absentC = rows.filter((r) => r.status === 'Absent').length;
        const lateC = rows.filter((r) => r.status === 'Late').length;
        const leaveC = rows.filter((r) => r.status === 'On Leave').length;

        renderSummaryCardsHtml([
          { label: 'Present', value: presentC, colorClass: 'text-emerald-700' },
          { label: 'Absent', value: absentC, colorClass: 'text-rose-700' },
          { label: 'Late', value: lateC, colorClass: 'text-amber-700' },
          { label: 'On Leave', value: leaveC, colorClass: 'text-[#0041A5]' }
        ]);

        if (countEl) countEl.textContent = String(rows.length);
        hrCurrentCsvHeaders = ['Personnel Name', 'Employee Number', 'Employment Type', 'Attendance Date', 'Time In', 'Time Out', 'Total Hours', 'Attendance Status'];
        hrCurrentReportRows = rows.map((r) => [r.name, r.empNo, r.empType, r.date, r.timeIn, r.timeOut, r.totalHours, r.status]);

        if (headRow) {
          headRow.innerHTML = `
            <th class="py-3 px-4">Personnel Name</th>
            <th class="py-3 px-4">Employee Number</th>
            <th class="py-3 px-4">Employment Type</th>
            <th class="py-3 px-4">Attendance Date</th>
            <th class="py-3 px-4">Time In</th>
            <th class="py-3 px-4">Time Out</th>
            <th class="py-3 px-4">Total Hours</th>
            <th class="py-3 px-4">Attendance Status</th>
          `;
        }

        if (!rows.length) {
          bodyEl.innerHTML = renderEmptyReportRow(8, 'No attendance records match the selected filters.');
        } else {
          bodyEl.innerHTML = rows
            .map((r) => `
              <tr class="hover:bg-slate-50/70">
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeHrRepHtml(r.name)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrRepHtml(r.empNo)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrRepHtml(r.empType)}</td>
                <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${escapeHrRepHtml(formatHrRepDate(r.date))}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrRepHtml(r.timeIn)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrRepHtml(r.timeOut)}</td>
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap tabular-nums">${escapeHrRepHtml(r.totalHours)} hrs</td>
                <td class="py-3 px-4 whitespace-nowrap">${getStatusBadgeHtml(r.status)}</td>
              </tr>
            `)
            .join('');
        }
      } else if (hrActiveReportCategory === 'Leave') {
        let rows = HR_LEAVE_SAMPLE.filter((item) => {
          if (dateFrom && item.dateFiled < dateFrom) return false;
          if (dateTo && item.dateFiled > dateTo) return false;
          if (empType !== 'All' && item.empType !== empType) return false;
          if (empStatus !== 'All' && item.empStatus !== empStatus) return false;
          if (leaveStatus !== 'All' && item.status !== leaveStatus) return false;
          return true;
        });

        const totalR = rows.length;
        const pendingR = rows.filter((r) => r.status === 'Pending').length;
        const approvedR = rows.filter((r) => r.status === 'Approved').length;
        const rejectedR = rows.filter((r) => r.status === 'Rejected').length;

        renderSummaryCardsHtml([
          { label: 'Total Requests', value: totalR, colorClass: 'text-[#0B2A5B]' },
          { label: 'Pending', value: pendingR, colorClass: 'text-amber-700' },
          { label: 'Approved', value: approvedR, colorClass: 'text-emerald-700' },
          { label: 'Rejected', value: rejectedR, colorClass: 'text-rose-700' }
        ]);

        if (countEl) countEl.textContent = String(totalR);
        hrCurrentCsvHeaders = ['Personnel Name', 'Employee Number', 'Employment Type', 'Leave Type', 'Inclusive Dates', 'Number of Days', 'Date Filed', 'Status'];
        hrCurrentReportRows = rows.map((r) => [r.name, r.empNo, r.empType, r.leaveType, r.inclusiveDates, r.days, r.dateFiled, r.status]);

        if (headRow) {
          headRow.innerHTML = `
            <th class="py-3 px-4">Personnel Name</th>
            <th class="py-3 px-4">Employee Number</th>
            <th class="py-3 px-4">Employment Type</th>
            <th class="py-3 px-4">Leave Type</th>
            <th class="py-3 px-4">Inclusive Dates</th>
            <th class="py-3 px-4">Number of Days</th>
            <th class="py-3 px-4">Date Filed</th>
            <th class="py-3 px-4">Status</th>
          `;
        }

        if (!rows.length) {
          bodyEl.innerHTML = renderEmptyReportRow(8, 'No leave records match the selected filters.');
        } else {
          bodyEl.innerHTML = rows
            .map((r) => `
              <tr class="hover:bg-slate-50/70">
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeHrRepHtml(r.name)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrRepHtml(r.empNo)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrRepHtml(r.empType)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrRepHtml(r.leaveType)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrRepHtml(r.inclusiveDates)}</td>
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap tabular-nums">${escapeHrRepHtml(String(r.days))} ${r.days === 1 ? 'day' : 'days'}</td>
                <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${escapeHrRepHtml(formatHrRepDate(r.dateFiled))}</td>
                <td class="py-3 px-4 whitespace-nowrap">${getStatusBadgeHtml(r.status)}</td>
              </tr>
            `)
            .join('');
        }
      } else {
        // Calendar Reports
        let rows = HR_CALENDAR_SAMPLE.filter((item) => {
          if (dateFrom && item.eventDate < dateFrom) return false;
          if (dateTo && item.eventDate > dateTo) return false;
          if (eventType !== 'All' && item.eventType !== eventType) return false;
          if (reportType === 'Upcoming Calendar Activities') {
            return item.eventDate >= HR_REP_UPCOMING_CUTOFF && item.status !== 'Cancelled';
          }
          if (reportType === 'Completed Calendar Activities') {
            return item.status === 'Completed';
          }
          return true;
        });

        if (reportType === 'Calendar Activities by Event Type') {
          rows = [...rows].sort((a, b) => a.eventType.localeCompare(b.eventType) || a.eventDate.localeCompare(b.eventDate));
        }

        const totalE = rows.length;
        const upcomingE = rows.filter((r) => r.eventDate >= HR_REP_UPCOMING_CUTOFF && r.status !== 'Cancelled').length;
        const completedE = rows.filter((r) => r.status === 'Completed').length;
        const cancelledE = rows.filter((r) => r.status === 'Cancelled').length;

        renderSummaryCardsHtml([
          { label: 'Total Events', value: totalE, colorClass: 'text-[#0B2A5B]' },
          { label: 'Upcoming Events', value: upcomingE, colorClass: 'text-[#0041A5]' },
          { label: 'Completed Events', value: completedE, colorClass: 'text-emerald-700' },
          { label: 'Cancelled Events', value: cancelledE, colorClass: 'text-rose-700' }
        ]);

        if (countEl) countEl.textContent = String(totalE);
        hrCurrentCsvHeaders = ['Event Title', 'Event Type', 'Event Date', 'Time', 'Venue', 'Status'];
        hrCurrentReportRows = rows.map((r) => [r.title, r.eventType, r.eventDate, r.timeWindow, r.venue, r.status]);

        if (headRow) {
          headRow.innerHTML = `
            <th class="py-3 px-4">Event Title</th>
            <th class="py-3 px-4">Event Type</th>
            <th class="py-3 px-4">Event Date</th>
            <th class="py-3 px-4">Time</th>
            <th class="py-3 px-4">Venue</th>
            <th class="py-3 px-4">Status</th>
          `;
        }

        if (!rows.length) {
          bodyEl.innerHTML = renderEmptyReportRow(6, 'No calendar events match the selected filters.');
        } else {
          bodyEl.innerHTML = rows
            .map((r) => `
              <tr class="hover:bg-slate-50/70">
                <td class="py-3 px-4 font-semibold text-[#1E293B]">${escapeHrRepHtml(r.title)}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrRepHtml(r.eventType)}</td>
                <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${escapeHrRepHtml(formatHrRepDate(r.eventDate))}</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrRepHtml(r.timeWindow)}</td>
                <td class="py-3 px-4 text-[#475569]">${escapeHrRepHtml(r.venue)}</td>
                <td class="py-3 px-4 whitespace-nowrap">${getStatusBadgeHtml(r.status)}</td>
              </tr>
            `)
            .join('');
        }
      }

      if (notify) {
        showHrRepToast(`Generated "${reportType}" with ${hrCurrentReportRows.length} ${hrCurrentReportRows.length === 1 ? 'record' : 'records'}.`, 'success');
      }
    }

    function renderEmptyReportRow(colspan, message) {
      return `
        <tr>
          <td colspan="${colspan}" class="py-10 px-4 text-center">
            <div class="max-w-sm mx-auto space-y-1">
              <p class="text-xs font-bold text-[#0B2A5B]">No matching report records</p>
              <p class="text-[11px] text-[#64748B]">${escapeHrRepHtml(message)}</p>
            </div>
          </td>
        </tr>
      `;
    }

    function exportHrReportCsv() {
      const reportType = document.getElementById('hrRepTypeSelect')?.value || `${hrActiveReportCategory} Report`;
      const headers = ['Data Note', 'Report Category', 'Report Type', ...hrCurrentCsvHeaders];
      const rows = hrCurrentReportRows.map((row) => [
        'DEMONSTRATION DATA',
        hrActiveReportCategory,
        reportType,
        ...row
      ]);

      const escapeCsv = (val) => `"${String(val ?? '').replace(/"/g, '""')}"`;
      const csvContent = [headers, ...rows]
        .map((line) => line.map(escapeCsv).join(','))
        .join('\r\n');

      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      const slug = reportType.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
      link.setAttribute('href', url);
      link.setAttribute('download', `tesda-nir-${slug || 'hr-report'}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);

      showHrRepToast(
        `Exported ${hrCurrentReportRows.length} ${hrCurrentReportRows.length === 1 ? 'record' : 'records'} to CSV.`,
        'success'
      );
    }

    function printHrReportPreview() {
      const genAtEl = document.getElementById('hrRepPreviewGeneratedAt');
      if (genAtEl) genAtEl.textContent = getFormattedTimestampNow();
      showHrRepToast('Preparing report preview for printing.', 'info');
      setTimeout(() => window.print(), 120);
    }

    function showHrRepToast(message, type = 'info') {
      const container = document.getElementById('hrRepToastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      const isSuccess = type === 'success';
      const borderClass = isSuccess ? 'border-l-4 border-l-emerald-600' : 'border-l-4 border-l-[#0041A5]';
      const iconName = isSuccess ? 'check-circle-2' : 'info';
      const iconColor = isSuccess ? 'text-emerald-700' : 'text-[#0041A5]';

      toast.className = `pointer-events-auto bg-white border border-slate-200 ${borderClass} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B]`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-4 h-4 ${iconColor} shrink-0 mt-0.5"></i>
        <p class="flex-1 leading-snug font-medium">${escapeHrRepHtml(message)}</p>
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

    document.addEventListener('DOMContentLoaded', function () {
      populateReportTypeSelect(hrActiveReportCategory);
      updateFilterVisibilityForCategory(hrActiveReportCategory);
      generateHrReport(false);
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection