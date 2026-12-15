@extends('layouts.main')

@section('title', 'Notifications')
@section('breadcrumb', 'Dashboard / Notifications')
@section('page_title', 'Notifications')

@push('styles')
  <style>
    .table-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .table-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }
    .table-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }
    .table-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
@endpush

@section('content')
  <!-- ===================================================================== -->
  <!-- 1. PAGE HEADER ACTION ROW                                             -->
  <!-- ===================================================================== -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
    <div>
      <h2 class="text-base font-bold text-[#0B2A5B]">Notifications</h2>
      <p class="text-xs text-[#64748B] mt-0.5">
        Review and manage system notifications and important administrative updates across <span class="font-semibold text-[#1E293B]">TESDA NIR</span>.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
      <button
        type="button"
        id="refreshNotificationsBtn"
        class="px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
      >
        <i data-lucide="refresh-cw" id="refreshNotificationsIcon" class="w-3.5 h-3.5 text-[#0041A5]"></i>
        <span>Refresh</span>
      </button>

      <button
        type="button"
        id="markAllNotificationsReadBtn"
        class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
      >
        <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
        <span>Mark All as Read</span>
      </button>
    </div>
  </div>

  <!-- Transient Action Toast Banner -->
  <div id="notificationToastBanner" class="hidden mt-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-center justify-between shadow-2xs" role="status">
    <div class="flex items-center gap-2.5">
      <i id="notificationToastIcon" data-lucide="check-circle-2" class="w-4 h-4 text-emerald-700 shrink-0"></i>
      <span id="notificationToastMessage" class="font-medium">Notification status updated.</span>
    </div>
    <button type="button" id="closeNotificationToastBtn" class="text-emerald-700 hover:text-emerald-950 cursor-pointer" aria-label="Dismiss notification">
      <i data-lucide="x" class="w-3.5 h-3.5"></i>
    </button>
  </div>

  <!-- ===================================================================== -->
  <!-- 2. CATEGORY TABS & SEARCH / FILTERS TOOLBAR                           -->
  <!-- ===================================================================== -->
  <div class="bg-white rounded-lg border border-slate-200 mt-4 shadow-2xs overflow-hidden">
    <!-- Category Tabs Row -->
    <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
      <div id="notificationCategoryTabs" class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Notification categories">
        <button
          type="button"
          data-tab="All"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-[#0041A5] text-white shadow-2xs"
        >
          <span>All</span>
          <span id="tabCountAll" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-white/20 text-white">0</span>
        </button>

        <button
          type="button"
          data-tab="Unread"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100"
        >
          <span>Unread</span>
          <span id="tabCountUnread" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-blue-50 text-[#0041A5]">0</span>
        </button>

        <button
          type="button"
          data-tab="Read"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100"
        >
          <span>Read</span>
          <span id="tabCountRead" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">0</span>
        </button>

        <span class="hidden sm:inline-block h-4 w-px bg-slate-300 mx-0.5"></span>

        <button
          type="button"
          data-tab="Tasks"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100"
        >
          <i data-lucide="clipboard-check" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          <span>Tasks</span>
          <span id="tabCountTasks" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">0</span>
        </button>

        <button
          type="button"
          data-tab="Calendar"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100"
        >
          <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-emerald-700"></i>
          <span>Calendar</span>
          <span id="tabCountCalendar" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">0</span>
        </button>

        <button
          type="button"
          data-tab="Personnel"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100"
        >
          <i data-lucide="users" class="w-3.5 h-3.5 text-indigo-700"></i>
          <span>Personnel</span>
          <span id="tabCountPersonnel" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">0</span>
        </button>

        <button
          type="button"
          data-tab="System"
          class="px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100"
        >
          <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-amber-600"></i>
          <span>System</span>
          <span id="tabCountSystem" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">0</span>
        </button>
      </div>
    </div>

    <!-- Search and Filter Controls -->
    <div class="p-4">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search Input -->
        <div class="sm:col-span-2 lg:col-span-3">
          <label for="notificationSearchInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search Notifications
          </label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </div>
            <input
              type="text"
              id="notificationSearchInput"
              placeholder="Title, description, or employee..."
              class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Category Select -->
        <div class="lg:col-span-2">
          <label for="filterNotificationCategory" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Category
          </label>
          <select
            id="filterNotificationCategory"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Categories</option>
            <option value="Tasks">Tasks</option>
            <option value="Calendar">Calendar</option>
            <option value="Personnel">Personnel</option>
            <option value="System">System</option>
          </select>
        </div>

        <!-- Read Status Select -->
        <div class="lg:col-span-2">
          <label for="filterNotificationStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Read Status
          </label>
          <select
            id="filterNotificationStatus"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Statuses</option>
            <option value="unread">Unread Only</option>
            <option value="read">Read Only</option>
          </select>
        </div>

        <!-- Priority Select -->
        <div class="lg:col-span-2">
          <label for="filterNotificationPriority" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Priority
          </label>
          <select
            id="filterNotificationPriority"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Priorities</option>
            <option value="Urgent">Urgent</option>
            <option value="High">High</option>
            <option value="Normal">Normal</option>
          </select>
        </div>

        <!-- Date From -->
        <div class="lg:col-span-1">
          <label for="filterNotificationDateFrom" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            From
          </label>
          <input
            type="date"
            id="filterNotificationDateFrom"
            class="w-full px-2 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
        </div>

        <!-- Date To -->
        <div class="lg:col-span-1">
          <label for="filterNotificationDateTo" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            To
          </label>
          <input
            type="date"
            id="filterNotificationDateTo"
            class="w-full px-2 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
        </div>

        <!-- Reset Button -->
        <div class="lg:col-span-1">
          <button
            type="button"
            id="resetNotificationFiltersBtn"
            title="Reset Filters"
            class="w-full px-3 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center justify-center space-x-1 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 shrink-0"></i>
            <span class="lg:hidden xl:inline">Reset</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 3. NOTIFICATION FEED LIST                                             -->
  <!-- ===================================================================== -->
  <div class="bg-white rounded-lg border border-slate-200 overflow-hidden mt-5 shadow-2xs">
    <!-- List Top Bar -->
    <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <i data-lucide="inbox" class="w-4 h-4 text-[#0041A5]"></i>
        <h3 class="text-sm font-bold text-[#0B2A5B]">Administrative Notification Feed</h3>
        <span id="notificationFeedCountBadge" class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-blue-50 text-[#0041A5] border border-blue-100">
          0 items
        </span>
      </div>

      <!-- Role-Scoped Access & Delivery Governance Note -->
      <div class="flex items-center gap-1.5 text-[11px] text-[#64748B]">
        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#0041A5] shrink-0"></i>
        <span>Role-Scoped Access: Showing notifications targeted to System Administrator (Roberto G. Villanueva).</span>
      </div>
    </div>

    <!-- Notification Items Container -->
    <div id="notificationListContainer" class="divide-y divide-slate-100">
      <!-- Populated dynamically via JavaScript -->
    </div>

    <!-- Pagination Footer -->
    <div class="px-5 py-3 border-t border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
      <div class="flex flex-wrap items-center gap-3 text-[#64748B]">
        <span id="notificationPaginationSummary">Showing <strong class="text-[#1E293B]">0</strong> to <strong class="text-[#1E293B]">0</strong> of <strong class="text-[#1E293B]">0</strong> notifications</span>
        <span class="hidden sm:inline text-slate-300">|</span>
        <div class="inline-flex items-center gap-1.5">
          <label for="notificationPageSizeSelect" class="text-[11px] font-medium text-[#64748B]">Per page:</label>
          <select
            id="notificationPageSizeSelect"
            class="px-2 py-1 text-xs font-semibold text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] transition cursor-pointer"
          >
            <option value="6" selected>6</option>
            <option value="10">10</option>
            <option value="15">15</option>
          </select>
        </div>
      </div>

      <div id="notificationPaginationControls" class="inline-flex items-center gap-1 self-start sm:self-auto" aria-label="Notifications pagination">
        <!-- Rendered dynamically via JavaScript -->
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 4. NOTIFICATION DETAILS MODAL                                         -->
  <!-- ===================================================================== -->
  <div id="notificationDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="notification-details-modal-title" role="dialog" aria-modal="true">
    <div id="notificationDetailsBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-2xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0041A5] transition-all">
        
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/80">
          <div class="flex items-start gap-3">
            <div id="modalNotifCategoryIconBox" class="p-2.5 rounded-lg bg-blue-50 border border-blue-100 text-[#0041A5] shrink-0 mt-0.5">
              <i data-lucide="bell" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <span id="modalNotifIdBadge" class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded bg-[#0B2A5B] text-white">
                  NTF-0000
                </span>
                <span id="modalNotifReadStatusBadge"></span>
                <span id="modalNotifPriorityBadge"></span>
              </div>
              <h3 id="notification-details-modal-title" class="text-base font-bold text-[#0B2A5B] mt-1.5">Notification Title</h3>
            </div>
          </div>

          <button type="button" id="closeNotificationDetailsTopBtn" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="px-6 py-5 space-y-4 max-h-[75vh] overflow-y-auto table-scroll text-xs">
          <!-- Full Description -->
          <div class="p-4 rounded-lg border border-slate-200 bg-white">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Full Description</p>
            <p id="modalNotifFullDescription" class="text-xs font-medium text-[#1E293B] leading-relaxed"></p>
          </div>

          <!-- Metadata Grid -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Notification Category</p>
              <div id="modalNotifCategoryBadge"></div>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Related Module</p>
              <p id="modalNotifModuleText" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Sender / Triggering User</p>
              <p id="modalNotifSenderText" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Intended Recipient</p>
              <p id="modalNotifRecipientText" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Date &amp; Time</p>
              <p id="modalNotifDateTimeText" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Delivery Channel</p>
              <p id="modalNotifChannelText" class="font-semibold text-[#1E293B]"></p>
            </div>
          </div>

          <!-- Additional Details & Governance Notice -->
          <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 space-y-2">
            <div class="flex items-center gap-1.5 text-[#0B2A5B] font-bold text-[11px] uppercase tracking-wider">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#0041A5]"></i>
              <span>Additional Context &amp; Audit Notes</span>
            </div>
            <p id="modalNotifAdditionalDetails" class="text-xs text-[#334155] leading-relaxed"></p>
            <p class="text-[11px] text-[#64748B] pt-1 border-t border-slate-200/80">
              Privacy Policy: Notification payloads are strictly role-filtered and exclude confidential payroll, leave, or medical records.
            </p>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-end gap-2.5">
          <button
            type="button"
            id="modalMarkAsReadBtn"
            class="hidden px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
          >
            <i data-lucide="check" class="w-3.5 h-3.5"></i>
            <span>Mark as Read</span>
          </button>

          <button
            type="button"
            id="closeNotificationDetailsFooterBtn"
            class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md transition cursor-pointer"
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

      // =========================================================================
      // 1. SAMPLE ROLE-SCOPED NOTIFICATIONS DATA (FRONTEND PROTOTYPE)
      // =========================================================================
      const notificationsData = [
        {
          id: 'NTF-2026-0814',
          title: 'Failed Login Attempt Detected on Administrator Account',
          shortDescription: 'Three consecutive unsuccessful authentication attempts were blocked from external IP 203.177.84.119.',
          fullDescription: 'Security monitoring detected and automatically blocked three consecutive failed login attempts targeting the protected System Administrator account (admin.nir@tesda.gov.ph) from IP address 203.177.84.119.',
          category: 'System',
          priority: 'Urgent',
          module: 'Account Management / Security',
          sender: 'System Security Monitor',
          recipient: 'Roberto G. Villanueva (Administrator)',
          date: '2026-12-15',
          time: '11:54:33',
          isRead: false,
          deliveryChannel: 'In-System Alert + Email Notification (Queued)',
          additionalDetails: 'Temporary 15-minute IP rate-limit throttle applied automatically. Root Administrator account remains locked and uncompromised. Reference Audit ID: ACT-2026-1039.'
        },
        {
          id: 'NTF-2026-0813',
          title: 'New Calendar Event Submitted for Approval',
          shortDescription: 'Maria Lourdes V. Santos submitted "Regional Scholarship Orientation Briefing" for Regional Director review.',
          fullDescription: 'Regular Staff member Maria Lourdes V. Santos submitted a new regional calendar schedule entry titled "Regional Scholarship Orientation Briefing" scheduled for December 21, 2026 (09:00 AM – 12:00 PM).',
          category: 'Calendar',
          priority: 'High',
          module: 'Calendar Approvals',
          sender: 'Maria Lourdes V. Santos (Regular Staff)',
          recipient: 'Roberto G. Villanueva (Administrator) & Felicidad M. Zurbano (Regional Director)',
          date: '2026-12-15',
          time: '10:15:20',
          isRead: false,
          deliveryChannel: 'In-System Notification + Email Digest',
          additionalDetails: 'Venue: TESDA NIR Regional Training Conference Hall. Event status is currently Pending Approval and requires executive sign-off before publication.'
        },
        {
          id: 'NTF-2026-0812',
          title: 'Task Deadline Approaching: Q4 UTPRAS Compliance Consolidation',
          shortDescription: 'Assigned task #TSK-2026-312 is due within 24 hours (December 16, 2026 at 05:00 PM).',
          fullDescription: 'Reminder: High-priority task "Negros Oriental UTPRAS Compliance Audit Consolidation" (#TSK-2026-312) assigned to Juan Miguel R. Dela Cruz is approaching its scheduled deadline tomorrow at 05:00 PM.',
          category: 'Tasks',
          priority: 'High',
          module: 'Task Management',
          sender: 'Task Deadline Scheduler',
          recipient: 'Roberto G. Villanueva (Administrator) & Juan Miguel R. Dela Cruz',
          date: '2026-12-15',
          time: '09:00:00',
          isRead: false,
          deliveryChannel: 'In-System Notification + Email Reminder',
          additionalDetails: 'Current completion progress: 85%. All 4 provincial office annexes have been uploaded for final administrative validation.'
        },
        {
          id: 'NTF-2026-0811',
          title: 'Employee Completed Institutional Email Verification',
          shortDescription: 'Maria Elena S. Bautista verified her institutional email address and activated portal access.',
          fullDescription: 'Newly provisioned Job Order personnel Maria Elena S. Bautista (me.bautista@tesda.gov.ph) successfully completed email verification and set up her account credentials.',
          category: 'Personnel',
          priority: 'Normal',
          module: 'Personnel Management',
          sender: 'Maria Elena S. Bautista (JO / Non-Regular Staff)',
          recipient: 'Roberto G. Villanueva (Administrator) & Clarissa M. Mendoza (HR)',
          date: '2026-12-15',
          time: '08:42:11',
          isRead: false,
          deliveryChannel: 'In-System Notification',
          additionalDetails: 'Account verification status updated from Pending Verification to Verified. Standard JO / Non-Regular Staff permissions are now active.'
        },
        {
          id: 'NTF-2026-0810',
          title: 'Employee Completed Assigned Task',
          shortDescription: 'Ana Patricia C. Reyes marked "November Regional Training Center Directory Update" as Completed.',
          fullDescription: 'Regular Staff member Ana Patricia C. Reyes completed task #TSK-2026-304 ("November Regional Training Center Directory Update") and submitted final verification deliverables.',
          category: 'Tasks',
          priority: 'Normal',
          module: 'Task Management',
          sender: 'Ana Patricia C. Reyes (Regular Staff)',
          recipient: 'Roberto G. Villanueva (Administrator)',
          date: '2026-12-14',
          time: '16:48:09',
          isRead: false,
          deliveryChannel: 'In-System Notification',
          additionalDetails: 'Completed 1 day ahead of schedule. Updated 28 accredited TVI records across Negros Oriental and Negros Occidental.'
        },
        {
          id: 'NTF-2026-0809',
          title: 'Calendar Event Approved by Regional Director',
          shortDescription: 'Felicidad M. Zurbano approved "Q4 TVET Competency Assessment Harmonization" on Dec 18, 2026.',
          fullDescription: 'Regional Director Felicidad M. Zurbano approved the calendar schedule "Q4 TVET Competency Assessment Harmonization" (#CAL-2026-089) for December 18, 2026.',
          category: 'Calendar',
          priority: 'Normal',
          module: 'Calendar Management',
          sender: 'Felicidad M. Zurbano (Regional Director)',
          recipient: 'Roberto G. Villanueva (Administrator) & Operations Division',
          date: '2026-12-14',
          time: '15:18:05',
          isRead: true,
          deliveryChannel: 'In-System Notification + Email Notification',
          additionalDetails: 'Schedule is now locked on the Regional Office Master Calendar from 09:00 AM to 04:00 PM.'
        },
        {
          id: 'NTF-2026-0808',
          title: 'Task Progress Status Updated',
          shortDescription: 'Juan Miguel R. Dela Cruz updated "Negros Oriental UTPRAS Compliance Audit" progress from 60% to 85%.',
          fullDescription: 'Juan Miguel R. Dela Cruz logged a progress milestone update on task #TSK-2026-312, advancing completion status from 60% to 85%.',
          category: 'Tasks',
          priority: 'Normal',
          module: 'Task Management',
          sender: 'Juan Miguel R. Dela Cruz (Regular Staff)',
          recipient: 'Roberto G. Villanueva (Administrator)',
          date: '2026-12-14',
          time: '14:09:51',
          isRead: true,
          deliveryChannel: 'In-System Notification',
          additionalDetails: 'Remarks logged: "Completed cross-checking of Dumaguete and Bayawan TVI compliance checklists."'
        },
        {
          id: 'NTF-2026-0807',
          title: 'New Personnel Account Provisioned',
          shortDescription: 'Administrator created a personnel record for Maria Elena S. Bautista (Job Order).',
          fullDescription: 'A new regional office personnel account was created for Maria Elena S. Bautista under Job Order (JO) employment classification with role JO / Non-Regular Staff.',
          category: 'Personnel',
          priority: 'Normal',
          module: 'Personnel Management',
          sender: 'Roberto G. Villanueva (Administrator)',
          recipient: 'Roberto G. Villanueva (Administrator) & Clarissa M. Mendoza (HR)',
          date: '2026-12-13',
          time: '16:42:18',
          isRead: true,
          deliveryChannel: 'In-System Audit Notice',
          additionalDetails: 'Verification link sent to me.bautista@tesda.gov.ph in accordance with TESDA NIR zero-admin-password policy.'
        },
        {
          id: 'NTF-2026-0806',
          title: 'Calendar Event Proposal Rejected',
          shortDescription: 'Regional Director rejected "External Venue Team Building & Planning Workshop" (#CAL-2026-086).',
          fullDescription: 'Regional Director Felicidad M. Zurbano declined the calendar event request "External Venue Team Building & Planning Workshop" (#CAL-2026-086) submitted for December 23, 2026.',
          category: 'Calendar',
          priority: 'High',
          module: 'Calendar Approvals',
          sender: 'Felicidad M. Zurbano (Regional Director)',
          recipient: 'Roberto G. Villanueva (Administrator) & Event Proponent',
          date: '2026-12-13',
          time: '11:25:40',
          isRead: true,
          deliveryChannel: 'In-System Notification + Email Notification',
          additionalDetails: 'Reviewer Remarks: "Reschedule to January 2027 due to year-end regional financial closing and reporting activities."'
        },
        {
          id: 'NTF-2026-0805',
          title: 'Personnel Account Deactivated Upon Retirement',
          shortDescription: 'HR deactivated portal access for retired staff member Josefa D. Alcantara (#PER-009).',
          fullDescription: 'HR Officer Clarissa M. Mendoza deactivated system login access for retired personnel record Josefa D. Alcantara following completion of mandatory retirement clearance.',
          category: 'Personnel',
          priority: 'Normal',
          module: 'Personnel Management',
          sender: 'Clarissa M. Mendoza (HR)',
          recipient: 'Roberto G. Villanueva (Administrator)',
          date: '2026-12-12',
          time: '16:20:03',
          isRead: true,
          deliveryChannel: 'In-System Notification',
          additionalDetails: 'Employment status set to Retired; historical task and calendar audit logs remain preserved.'
        },
        {
          id: 'NTF-2026-0804',
          title: 'Scheduled System Maintenance Window Announcement',
          shortDescription: 'Routine database backup and security patch scheduled on Sunday, Dec 20, 2026 (01:00 AM – 03:00 AM).',
          fullDescription: 'The TESDA NIR IT Infrastructure Unit will conduct scheduled database optimization and security patching on Sunday, December 20, 2026 from 01:00 AM to 03:00 AM PHT.',
          category: 'System',
          priority: 'High',
          module: 'System Settings',
          sender: 'TESDA NIR System Administration',
          recipient: 'All Authenticated Regional Office Personnel',
          date: '2026-12-11',
          time: '14:00:00',
          isRead: true,
          deliveryChannel: 'In-System Banner + Email Announcement',
          additionalDetails: 'Brief read-only mode may occur for up to 10 minutes during backup verification. No action is required from personnel.'
        },
        {
          id: 'NTF-2026-0803',
          title: 'Upcoming Scheduled Activity: Regional Directors & Provincial Heads Briefing',
          shortDescription: 'Reminder for confirmed regional executive conference tomorrow at 09:30 AM.',
          fullDescription: 'Upcoming Calendar Reminder: "Regional Directors & Provincial Heads Year-End Coordination Briefing" is scheduled at the TESDA NIR Regional Office Boardroom.',
          category: 'Calendar',
          priority: 'Normal',
          module: 'Calendar Management',
          sender: 'Calendar Reminder Service',
          recipient: 'Roberto G. Villanueva (Administrator) & Executive Committee',
          date: '2026-12-10',
          time: '17:00:00',
          isRead: true,
          deliveryChannel: 'In-System Notification + Email Reminder',
          additionalDetails: 'Attendance confirmation and agenda packet are available in the Calendar Management module.'
        },
        {
          id: 'NTF-2026-0802',
          title: 'New Task Assigned: Year-End Regional Training Accomplishment Report',
          shortDescription: 'New high-priority task #TSK-2026-319 assigned to Regional Operations Division.',
          fullDescription: 'Administrator Roberto G. Villanueva created and assigned task #TSK-2026-319 ("Year-End Regional Training Accomplishment Report Submission") with target completion on December 22, 2026.',
          category: 'Tasks',
          priority: 'Normal',
          module: 'Task Management',
          sender: 'Roberto G. Villanueva (Administrator)',
          recipient: 'Regional Operations Division Leads',
          date: '2026-12-10',
          time: '10:30:12',
          isRead: true,
          deliveryChannel: 'In-System Notification + Email Notification',
          additionalDetails: 'Includes consolidated TWSP, STEP, and PESFA physical accomplishment matrices.'
        },
        {
          id: 'NTF-2026-0801',
          title: 'Successful Administrator Sign-In from Recognized Workstation',
          shortDescription: 'Authenticated login recorded for admin.nir@tesda.gov.ph from internal IP 192.168.10.14.',
          fullDescription: 'System Administrator Roberto G. Villanueva successfully authenticated into the TESDA NIR Task, Calendar, and Attendance Management System from internal regional office workstation 192.168.10.14.',
          category: 'System',
          priority: 'Normal',
          module: 'Dashboard / Authentication',
          sender: 'Authentication Service',
          recipient: 'Roberto G. Villanueva (Administrator)',
          date: '2026-12-09',
          time: '07:58:14',
          isRead: true,
          deliveryChannel: 'In-System Security Log',
          additionalDetails: 'Browser: Google Chrome 131.0 on Windows 11 Pro. Session verified with active institutional token.'
        }
      ];

      // State
      let activeCategoryTab = 'All';
      let currentPage = 1;
      let itemsPerPage = 6;
      let activeModalNotificationId = null;

      const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
      const MONTH_FULL = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

      // =========================================================================
      // 2. ESCAPING & FORMATTING HELPERS
      // =========================================================================
      function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#039;');
      }

      function formatShortDate(isoDate) {
        if (!isoDate) return '';
        const [y, m, d] = isoDate.split('-').map(Number);
        return `${MONTH_SHORT[m - 1]} ${String(d).padStart(2, '0')}, ${y}`;
      }

      function formatFullDateTime(isoDate, time24) {
        if (!isoDate) return '';
        const [y, m, d] = isoDate.split('-').map(Number);
        return `${MONTH_FULL[m - 1]} ${d}, ${y} at ${formatTime12Hour(time24)}`;
      }

      function formatTime12Hour(time24) {
        if (!time24) return '';
        const [hStr, mStr] = time24.split(':');
        let h = Number(hStr);
        const ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        return `${String(h).padStart(2, '0')}:${mStr} ${ampm}`;
      }

      function getCategoryVisuals(category) {
        switch (category) {
          case 'Tasks':
            return {
              icon: 'clipboard-check',
              boxClasses: 'bg-blue-50 border-blue-200 text-[#0041A5]',
              badgeClasses: 'bg-blue-50 text-[#0041A5] border-blue-200'
            };
          case 'Calendar':
            return {
              icon: 'calendar-days',
              boxClasses: 'bg-emerald-50 border-emerald-200 text-emerald-700',
              badgeClasses: 'bg-emerald-50 text-emerald-800 border-emerald-200'
            };
          case 'Personnel':
            return {
              icon: 'users',
              boxClasses: 'bg-indigo-50 border-indigo-200 text-indigo-700',
              badgeClasses: 'bg-indigo-50 text-indigo-800 border-indigo-200'
            };
          case 'System':
          default:
            return {
              icon: 'shield-alert',
              boxClasses: 'bg-amber-50 border-amber-200 text-amber-700',
              badgeClasses: 'bg-amber-50 text-amber-900 border-amber-200'
            };
        }
      }

      function getPriorityBadge(priority) {
        if (priority === 'Urgent') {
          return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-200"><i data-lucide="alert-octagon" class="w-3 h-3 text-rose-600"></i>Urgent</span>';
        }
        if (priority === 'High') {
          return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-900 border border-amber-200"><i data-lucide="alert-triangle" class="w-3 h-3 text-amber-600"></i>High Priority</span>';
        }
        return '<span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">Normal</span>';
      }

      function getReadStatusBadge(isRead) {
        if (!isRead) {
          return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100/80 text-[#0041A5]"><span class="w-1.5 h-1.5 rounded-full bg-[#0041A5]"></span>Unread</span>';
        }
        return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600"><span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Read</span>';
      }

      // =========================================================================
      // 3. CATEGORY TAB COUNTS & ACTION BUTTON STATE
      // =========================================================================
      function updateTabCounts() {
        const total = notificationsData.length;
        const unread = notificationsData.filter((n) => !n.isRead).length;
        const read = notificationsData.filter((n) => n.isRead).length;

        const tasksCount = notificationsData.filter((n) => n.category === 'Tasks').length;
        const calendarCount = notificationsData.filter((n) => n.category === 'Calendar').length;
        const personnelCount = notificationsData.filter((n) => n.category === 'Personnel').length;
        const systemCount = notificationsData.filter((n) => n.category === 'System').length;

        document.getElementById('tabCountAll').textContent = total;
        document.getElementById('tabCountUnread').textContent = unread;
        document.getElementById('tabCountRead').textContent = read;
        document.getElementById('tabCountTasks').textContent = tasksCount;
        document.getElementById('tabCountCalendar').textContent = calendarCount;
        document.getElementById('tabCountPersonnel').textContent = personnelCount;
        document.getElementById('tabCountSystem').textContent = systemCount;

        // Disable "Mark All as Read" button if 0 unread
        const markAllBtn = document.getElementById('markAllNotificationsReadBtn');
        if (markAllBtn) {
          markAllBtn.disabled = unread === 0;
        }

        // Update active tab styling
        const tabButtons = document.querySelectorAll('#notificationCategoryTabs button[data-tab]');
        tabButtons.forEach((btn) => {
          const tabName = btn.getAttribute('data-tab');
          const countPill = btn.querySelector('span:last-child');
          const isActive = tabName === activeCategoryTab;

          if (isActive) {
            btn.className = 'px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-[#0041A5] text-white shadow-2xs';
            if (countPill) {
              countPill.className = 'px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-white/20 text-white';
            }
          } else {
            btn.className = 'px-3 py-1.5 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer bg-white border border-slate-200 text-[#475569] hover:bg-slate-100';
            if (countPill) {
              countPill.className = tabName === 'Unread'
                ? 'px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-blue-50 text-[#0041A5]'
                : 'px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600';
            }
          }
        });
      }

      // =========================================================================
      // 4. FILTERING & RESET
      // =========================================================================
      function getFilteredNotifications() {
        const searchTerm = (document.getElementById('notificationSearchInput')?.value || '').toLowerCase().trim();
        const categorySelect = document.getElementById('filterNotificationCategory')?.value || '';
        const statusSelect = document.getElementById('filterNotificationStatus')?.value || '';
        const prioritySelect = document.getElementById('filterNotificationPriority')?.value || '';
        const dateFrom = document.getElementById('filterNotificationDateFrom')?.value || '';
        const dateTo = document.getElementById('filterNotificationDateTo')?.value || '';

        return notificationsData.filter((item) => {
          // Tab filter
          if (activeCategoryTab === 'Unread' && item.isRead) return false;
          if (activeCategoryTab === 'Read' && !item.isRead) return false;
          if (['Tasks', 'Calendar', 'Personnel', 'System'].includes(activeCategoryTab) && item.category !== activeCategoryTab) {
            return false;
          }

          // Toolbar dropdown & search filters
          const matchSearch =
            !searchTerm ||
            item.title.toLowerCase().includes(searchTerm) ||
            item.shortDescription.toLowerCase().includes(searchTerm) ||
            item.fullDescription.toLowerCase().includes(searchTerm) ||
            item.sender.toLowerCase().includes(searchTerm);

          const matchCategory = !categorySelect || item.category === categorySelect;
          const matchStatus =
            !statusSelect ||
            (statusSelect === 'unread' && !item.isRead) ||
            (statusSelect === 'read' && item.isRead);
          const matchPriority = !prioritySelect || item.priority === prioritySelect;
          const matchFrom = !dateFrom || item.date >= dateFrom;
          const matchTo = !dateTo || item.date <= dateTo;

          return matchSearch && matchCategory && matchStatus && matchPriority && matchFrom && matchTo;
        });
      }

      function resetAllFilters() {
        activeCategoryTab = 'All';
        document.getElementById('notificationSearchInput').value = '';
        document.getElementById('filterNotificationCategory').value = '';
        document.getElementById('filterNotificationStatus').value = '';
        document.getElementById('filterNotificationPriority').value = '';
        document.getElementById('filterNotificationDateFrom').value = '';
        document.getElementById('filterNotificationDateTo').value = '';
        currentPage = 1;
        updateTabCounts();
        renderNotificationsList();
      }

      // =========================================================================
      // 5. PAGINATION & NOTIFICATION LIST RENDERER
      // =========================================================================
      function renderPaginationControls(totalItems, totalPages, startIndex, endIndex) {
        const summaryEl = document.getElementById('notificationPaginationSummary');
        const controlsEl = document.getElementById('notificationPaginationControls');

        if (totalItems === 0) {
          summaryEl.innerHTML = 'Showing <strong class="text-[#1E293B]">0</strong> to <strong class="text-[#1E293B]">0</strong> of <strong class="text-[#1E293B]">0</strong> notifications';
          controlsEl.innerHTML = '';
          return;
        }

        summaryEl.innerHTML = `Showing <strong class="text-[#1E293B]">${startIndex + 1}</strong> to <strong class="text-[#1E293B]">${endIndex}</strong> of <strong class="text-[#1E293B]">${totalItems}</strong> notifications`;

        const prevDisabled = currentPage <= 1;
        const nextDisabled = currentPage >= totalPages;

        let html = `
          <button
            type="button"
            data-page="prev"
            ${prevDisabled ? 'disabled' : ''}
            class="px-2.5 py-1.5 rounded-md border text-[11px] font-semibold inline-flex items-center gap-1 transition ${
              prevDisabled
                ? 'bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed'
                : 'bg-white border-slate-300 text-[#1E293B] hover:bg-slate-100 hover:border-slate-400 cursor-pointer'
            }"
            title="Previous Page"
          >
            <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
            <span>Previous</span>
          </button>
        `;

        const pages = [];
        if (totalPages <= 7) {
          for (let i = 1; i <= totalPages; i++) pages.push(i);
        } else {
          pages.push(1);
          if (currentPage > 3) pages.push('...');
          const start = Math.max(2, currentPage - 1);
          const end = Math.min(totalPages - 1, currentPage + 1);
          for (let i = start; i <= end; i++) pages.push(i);
          if (currentPage < totalPages - 2) pages.push('...');
          pages.push(totalPages);
        }

        pages.forEach((p) => {
          if (p === '...') {
            html += `<span class="px-2 py-1 text-slate-400 select-none">…</span>`;
          } else {
            const active = p === currentPage;
            html += `
              <button
                type="button"
                data-page="${p}"
                class="min-w-[30px] px-2.5 py-1.5 rounded-md border text-[11px] font-semibold transition cursor-pointer ${
                  active
                    ? 'bg-[#0041A5] border-[#0041A5] text-white shadow-2xs'
                    : 'bg-white border-slate-300 text-[#1E293B] hover:bg-slate-100 hover:border-slate-400'
                }"
              >
                ${p}
              </button>
            `;
          }
        });

        html += `
          <button
            type="button"
            data-page="next"
            ${nextDisabled ? 'disabled' : ''}
            class="px-2.5 py-1.5 rounded-md border text-[11px] font-semibold inline-flex items-center gap-1 transition ${
              nextDisabled
                ? 'bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed'
                : 'bg-white border-slate-300 text-[#1E293B] hover:bg-slate-100 hover:border-slate-400 cursor-pointer'
            }"
            title="Next Page"
          >
            <span>Next</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
          </button>
        `;

        controlsEl.innerHTML = html;
      }

      function renderNotificationsList() {
        const container = document.getElementById('notificationListContainer');
        const countBadge = document.getElementById('notificationFeedCountBadge');

        const filtered = getFilteredNotifications();
        const totalItems = filtered.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));

        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
        const pageSlice = filtered.slice(startIndex, endIndex);

        countBadge.textContent = `${totalItems} ${totalItems === 1 ? 'item' : 'items'}`;

        if (totalItems === 0) {
          container.innerHTML = `
            <div class="py-14 px-6 text-center">
              <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <i data-lucide="bell-off" class="w-5 h-5"></i>
              </div>
              <h4 class="text-sm font-bold text-[#0B2A5B]">No Notifications Found</h4>
              <p class="text-xs text-[#64748B] max-w-md mx-auto mt-1 leading-relaxed">
                No notifications match your current category selection, search terms, or date range filters. Try adjusting or resetting your filters.
              </p>
              <button
                type="button"
                id="emptyStateResetBtn"
                class="mt-4 px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
              >
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                <span>Reset Filters</span>
              </button>
            </div>
          `;
          renderPaginationControls(0, 1, 0, 0);
          if (window.lucide) lucide.createIcons();
          return;
        }

        container.innerHTML = pageSlice
          .map((item) => {
            const visuals = getCategoryVisuals(item.category);
            const isUnread = !item.isRead;

            const rowClasses = isUnread
              ? 'bg-blue-50/40 hover:bg-blue-50/70 border-l-4 border-l-[#0041A5]'
              : 'bg-white hover:bg-slate-50/80 border-l-4 border-l-transparent';

            const titleClasses = isUnread
              ? 'text-xs sm:text-[13px] font-bold text-[#0B2A5B]'
              : 'text-xs sm:text-[13px] font-semibold text-[#1E293B]';

            const priorityHtml =
              item.priority === 'Urgent' || item.priority === 'High'
                ? getPriorityBadge(item.priority)
                : '';

            const markAsReadBtnHtml = isUnread
              ? `
                <button
                  type="button"
                  data-action="mark-read"
                  data-id="${escapeHtml(item.id)}"
                  class="px-2.5 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                  title="Mark Notification as Read"
                >
                  <i data-lucide="check" class="w-3 h-3"></i>
                  <span>Mark as Read</span>
                </button>
              `
              : '';

            return `
              <article
                data-notification-row="${escapeHtml(item.id)}"
                class="p-4 sm:px-5 sm:py-4 transition flex flex-col lg:flex-row lg:items-center justify-between gap-3.5 ${rowClasses}"
              >
                <!-- Left: Icon + Main Content -->
                <div class="flex items-start gap-3.5 min-w-0 flex-1">
                  <!-- Category Icon -->
                  <div class="p-2.5 rounded-lg border shrink-0 mt-0.5 ${visuals.boxClasses}">
                    <i data-lucide="${visuals.icon}" class="w-4 h-4"></i>
                  </div>

                  <!-- Notification Body -->
                  <div class="min-w-0 flex-1 space-y-1.5">
                    <!-- Title + Badges -->
                    <div class="flex flex-wrap items-center gap-2">
                      ${isUnread ? '<span class="w-2 h-2 rounded-full bg-[#0041A5] shrink-0" title="Unread Notification"></span>' : ''}
                      <button
                        type="button"
                        data-action="view-details"
                        data-id="${escapeHtml(item.id)}"
                        class="text-left hover:text-[#0041A5] hover:underline transition cursor-pointer ${titleClasses}"
                      >
                        ${escapeHtml(item.title)}
                      </button>
                      <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold border ${visuals.badgeClasses}">
                        ${escapeHtml(item.category)}
                      </span>
                      ${priorityHtml}
                      ${getReadStatusBadge(item.isRead)}
                    </div>

                    <!-- Short Description -->
                    <p class="text-xs text-[#475569] leading-relaxed">
                      ${escapeHtml(item.shortDescription)}
                    </p>

                    <!-- Metadata Footer (Triggering User, Module, Timestamp) -->
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-[#64748B] pt-0.5">
                      <span class="inline-flex items-center gap-1">
                        <i data-lucide="user" class="w-3 h-3 text-slate-400"></i>
                        <span>${escapeHtml(item.sender)}</span>
                      </span>
                      <span class="inline-flex items-center gap-1">
                        <i data-lucide="layers" class="w-3 h-3 text-slate-400"></i>
                        <span>${escapeHtml(item.module)}</span>
                      </span>
                      <span class="inline-flex items-center gap-1">
                        <i data-lucide="clock" class="w-3 h-3 text-slate-400"></i>
                        <span>${escapeHtml(formatShortDate(item.date))} • ${escapeHtml(formatTime12Hour(item.time))}</span>
                      </span>
                    </div>
                  </div>
                </div>

                <!-- Right: Action Buttons -->
                <div class="flex flex-wrap items-center justify-end gap-2 shrink-0 pl-11 lg:pl-0">
                  <button
                    type="button"
                    data-action="view-details"
                    data-id="${escapeHtml(item.id)}"
                    class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#0B2A5B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                    title="View Notification Details"
                  >
                    <i data-lucide="eye" class="w-3 h-3 text-[#0041A5]"></i>
                    <span>View Details</span>
                  </button>

                  ${markAsReadBtnHtml}
                </div>
              </article>
            `;
          })
          .join('');

        renderPaginationControls(totalItems, totalPages, startIndex, endIndex);
        if (window.lucide) lucide.createIcons();
      }

      // =========================================================================
      // 6. MARK AS READ & MARK ALL AS READ ACTIONS
      // =========================================================================
      function markNotificationAsRead(notifId, showFeedbackToast) {
        const item = notificationsData.find((n) => n.id === notifId);
        if (!item || item.isRead) return;

        item.isRead = true;
        updateTabCounts();
        renderNotificationsList();

        if (showFeedbackToast) {
          showToast(`Notification "${item.title}" marked as read.`, 'success');
        }
      }

      function markAllNotificationsAsRead() {
        const unreadItems = notificationsData.filter((n) => !n.isRead);
        if (unreadItems.length === 0) return;

        unreadItems.forEach((n) => {
          n.isRead = true;
        });

        updateTabCounts();
        renderNotificationsList();
        showToast(`${unreadItems.length} unread ${unreadItems.length === 1 ? 'notification' : 'notifications'} marked as read.`, 'success');
      }

      // =========================================================================
      // 7. NOTIFICATION DETAILS MODAL
      // =========================================================================
      function openNotificationDetailsModal(notifId) {
        const item = notificationsData.find((n) => n.id === notifId);
        if (!item) return;

        activeModalNotificationId = item.id;
        const visuals = getCategoryVisuals(item.category);

        const iconBox = document.getElementById('modalNotifCategoryIconBox');
        iconBox.className = `p-2.5 rounded-lg border shrink-0 mt-0.5 ${visuals.boxClasses}`;
        iconBox.innerHTML = `<i data-lucide="${visuals.icon}" class="w-5 h-5"></i>`;

        document.getElementById('modalNotifIdBadge').textContent = item.id;
        document.getElementById('notification-details-modal-title').textContent = item.title;
        document.getElementById('modalNotifReadStatusBadge').innerHTML = getReadStatusBadge(item.isRead);
        document.getElementById('modalNotifPriorityBadge').innerHTML = getPriorityBadge(item.priority);

        document.getElementById('modalNotifFullDescription').textContent = item.fullDescription;
        document.getElementById('modalNotifCategoryBadge').innerHTML = `
          <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold border ${visuals.badgeClasses}">
            <i data-lucide="${visuals.icon}" class="w-3 h-3"></i>
            <span>${escapeHtml(item.category)}</span>
          </span>
        `;
        document.getElementById('modalNotifModuleText').textContent = item.module;
        document.getElementById('modalNotifSenderText').textContent = item.sender;
        document.getElementById('modalNotifRecipientText').textContent = item.recipient;
        document.getElementById('modalNotifDateTimeText').textContent = formatFullDateTime(item.date, item.time);
        document.getElementById('modalNotifChannelText').textContent = item.deliveryChannel;
        document.getElementById('modalNotifAdditionalDetails').textContent = item.additionalDetails;

        // Toggle Mark as Read button inside modal
        const modalMarkBtn = document.getElementById('modalMarkAsReadBtn');
        if (modalMarkBtn) {
          modalMarkBtn.classList.toggle('hidden', item.isRead);
        }

        const modalEl = document.getElementById('notificationDetailsModal');
        modalEl.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) lucide.createIcons();
      }

      function closeNotificationDetailsModal() {
        const modalEl = document.getElementById('notificationDetailsModal');
        if (!modalEl) return;
        modalEl.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        activeModalNotificationId = null;
      }

      // =========================================================================
      // 8. REFRESH & TOAST NOTIFICATION HELPER
      // =========================================================================
      function handleRefreshNotifications() {
        const icon = document.getElementById('refreshNotificationsIcon');
        if (icon) {
          icon.classList.add('animate-spin');
          setTimeout(() => icon.classList.remove('animate-spin'), 450);
        }

        updateTabCounts();
        renderNotificationsList();
        showToast('Notification feed refreshed with latest role-scoped updates.', 'info');
      }

      function showToast(message, variant) {
        const banner = document.getElementById('notificationToastBanner');
        const msgEl = document.getElementById('notificationToastMessage');
        const iconEl = document.getElementById('notificationToastIcon');
        const closeBtn = document.getElementById('closeNotificationToastBtn');
        if (!banner || !msgEl) return;

        msgEl.textContent = message;
        banner.classList.remove(
          'hidden',
          'bg-emerald-50',
          'border-emerald-200',
          'text-emerald-900',
          'bg-blue-50',
          'border-blue-200',
          'text-[#0B2A5B]'
        );

        if (variant === 'info') {
          banner.classList.add('bg-blue-50', 'border-blue-200', 'text-[#0B2A5B]');
          iconEl.setAttribute('data-lucide', 'info');
          iconEl.className = 'w-4 h-4 text-[#0041A5] shrink-0';
          closeBtn.className = 'text-[#0041A5] hover:text-[#0B2A5B] cursor-pointer';
        } else {
          banner.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-900');
          iconEl.setAttribute('data-lucide', 'check-circle-2');
          iconEl.className = 'w-4 h-4 text-emerald-700 shrink-0';
          closeBtn.className = 'text-emerald-700 hover:text-emerald-950 cursor-pointer';
        }

        if (window.lucide) lucide.createIcons();
      }

      // =========================================================================
      // 9. INITIALIZATION & EVENT LISTENERS
      // =========================================================================
      document.addEventListener('DOMContentLoaded', function () {
        updateTabCounts();
        renderNotificationsList();
        if (window.lucide) lucide.createIcons();

        // Header Buttons
        document.getElementById('refreshNotificationsBtn')?.addEventListener('click', handleRefreshNotifications);
        document.getElementById('markAllNotificationsReadBtn')?.addEventListener('click', markAllNotificationsAsRead);
        document.getElementById('closeNotificationToastBtn')?.addEventListener('click', function () {
          document.getElementById('notificationToastBanner')?.classList.add('hidden');
        });

        // Category Tabs
        document.getElementById('notificationCategoryTabs')?.addEventListener('click', function (event) {
          const tabBtn = event.target.closest('button[data-tab]');
          if (!tabBtn) return;

          activeCategoryTab = tabBtn.getAttribute('data-tab') || 'All';
          currentPage = 1;
          updateTabCounts();
          renderNotificationsList();
        });

        // Search & Filter Inputs
        const onFilterInput = function () {
          currentPage = 1;
          renderNotificationsList();
        };

        document.getElementById('notificationSearchInput')?.addEventListener('input', onFilterInput);
        document.getElementById('filterNotificationCategory')?.addEventListener('change', onFilterInput);
        document.getElementById('filterNotificationStatus')?.addEventListener('change', onFilterInput);
        document.getElementById('filterNotificationPriority')?.addEventListener('change', onFilterInput);
        document.getElementById('filterNotificationDateFrom')?.addEventListener('change', onFilterInput);
        document.getElementById('filterNotificationDateTo')?.addEventListener('change', onFilterInput);
        document.getElementById('resetNotificationFiltersBtn')?.addEventListener('click', resetAllFilters);

        // Pagination Controls
        document.getElementById('notificationPageSizeSelect')?.addEventListener('change', function (event) {
          itemsPerPage = Number(event.target.value) || 6;
          currentPage = 1;
          renderNotificationsList();
        });

        document.getElementById('notificationPaginationControls')?.addEventListener('click', function (event) {
          const btn = event.target.closest('button[data-page]');
          if (!btn || btn.disabled) return;

          const target = btn.getAttribute('data-page');
          if (target === 'prev') {
            currentPage = Math.max(1, currentPage - 1);
          } else if (target === 'next') {
            currentPage += 1;
          } else {
            currentPage = Number(target) || 1;
          }
          renderNotificationsList();
        });

        // Delegated Clicks inside Notification List (View Details, Mark as Read, Empty State Reset)
        document.getElementById('notificationListContainer')?.addEventListener('click', function (event) {
          const resetBtn = event.target.closest('#emptyStateResetBtn');
          if (resetBtn) {
            resetAllFilters();
            return;
          }

          const actionBtn = event.target.closest('button[data-action]');
          if (!actionBtn) return;

          const action = actionBtn.getAttribute('data-action');
          const id = actionBtn.getAttribute('data-id');
          if (!id) return;

          if (action === 'view-details') {
            openNotificationDetailsModal(id);
          } else if (action === 'mark-read') {
            markNotificationAsRead(id, true);
          }
        });

        // Modal Actions
        document.getElementById('modalMarkAsReadBtn')?.addEventListener('click', function () {
          if (!activeModalNotificationId) return;
          const targetId = activeModalNotificationId;
          markNotificationAsRead(targetId, true);
          openNotificationDetailsModal(targetId);
        });

        document.getElementById('closeNotificationDetailsTopBtn')?.addEventListener('click', closeNotificationDetailsModal);
        document.getElementById('closeNotificationDetailsFooterBtn')?.addEventListener('click', closeNotificationDetailsModal);
        document.getElementById('notificationDetailsBackdrop')?.addEventListener('click', closeNotificationDetailsModal);

        // Escape Key Handler
        document.addEventListener('keydown', function (event) {
          if (event.key === 'Escape') {
            closeNotificationDetailsModal();
          }
        });
      });
    })();
  </script>
@endpush