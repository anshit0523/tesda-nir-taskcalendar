@extends('layouts.main')

@section('title', 'Notifications')
@section('breadcrumb', 'Dashboard / Notifications')
@section('page_title', 'Notifications')

@section('content')
  <style>
    .hr-notif-page {
      font-family: 'Frutiger', sans-serif;
    }

    .hr-notif-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .hr-notif-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .hr-notif-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .hr-notif-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div class="hr-notif-page space-y-5 text-[#1E293B] overflow-x-hidden">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Notifications</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Demonstration HR Feed</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Stay updated on personnel records, attendance activities, leave requests, and other HR-related system notifications.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            onclick="refreshHrNotifications()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            onclick="markAllHrNotificationsAsRead()"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
            <span>Mark All as Read</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. CATEGORY TABS & NOTIFICATION FILTERS                              -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs space-y-4">
      <!-- Category Tabs -->
      <div class="overflow-x-auto hr-notif-scroll pb-1 border-b border-slate-100">
        <div id="hrNotifCategoryTabs" class="flex items-center gap-1.5 min-w-max" role="tablist">
          <!-- Populated via JavaScript with counts -->
        </div>
      </div>

      <!-- Filter Controls -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search by Title or Message -->
        <div class="sm:col-span-2 lg:col-span-5">
          <label for="hrNotifFilterSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search Notifications
          </label>
          <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </span>
            <input
              type="text"
              id="hrNotifFilterSearch"
              oninput="renderHrNotificationsFeed()"
              placeholder="Search by notification title or message..."
              class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Date Filter -->
        <div class="lg:col-span-3">
          <label for="hrNotifFilterDate" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Date Filter
          </label>
          <select
            id="hrNotifFilterDate"
            onchange="renderHrNotificationsFeed()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="All Dates" selected>All Dates</option>
            <option value="Today">Today</option>
            <option value="This Week">This Week</option>
            <option value="This Month">This Month</option>
          </select>
        </div>

        <!-- Read Status -->
        <div class="lg:col-span-2">
          <label for="hrNotifFilterReadStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Read Status
          </label>
          <select
            id="hrNotifFilterReadStatus"
            onchange="renderHrNotificationsFeed()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="All" selected>All</option>
            <option value="Unread">Unread</option>
            <option value="Read">Read</option>
          </select>
        </div>

        <!-- Clear Filters Button -->
        <div class="lg:col-span-2 flex sm:justify-end lg:justify-stretch">
          <button
            type="button"
            onclick="clearHrNotificationFilters()"
            class="w-full px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center justify-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Clear Filters</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. CHRONOLOGICAL NOTIFICATION FEED                                    -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="bell" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Notification Feed</h2>
          <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#475569] border border-slate-200">
            HR Inbox
          </span>
        </div>
        <span id="hrNotifFeedSummary" class="text-[11px] font-semibold text-[#64748B]">0 notifications shown</span>
      </div>

      <div id="hrNotifFeedContainer" class="p-4 sm:p-5 space-y-6">
        <!-- Populated via JavaScript grouped by Today, Yesterday, Earlier -->
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 4. NOTIFICATION DETAILS MODAL                                         -->
  <!-- ===================================================================== -->
  <div id="hrNotificationDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="hrNotifModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeHrNotificationDetailsModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="hrNotifModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Notification Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">HR notification entry information.</p>
          </div>
          <button
            type="button"
            onclick="closeHrNotificationDetailsModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Notification Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto hr-notif-scroll">
          <input type="hidden" id="hrNotifModalId">

          <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
            <span id="hrNotifDetailCategoryBadge" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
            <span id="hrNotifDetailReadBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
          </div>

          <div>
            <p class="text-[11px] text-[#64748B]">Notification Title</p>
            <p id="hrNotifDetailTitle" class="text-sm font-bold text-[#0B2A5B] mt-0.5"></p>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Full Message</p>
            <p id="hrNotifDetailMessage" class="text-xs text-[#1E293B] mt-1 leading-relaxed"></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Notification Category</p>
              <p id="hrNotifDetailCategoryText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Date and Time</p>
              <p id="hrNotifDetailDateTime" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Read Status</p>
              <p id="hrNotifDetailReadText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2">
          <button
            type="button"
            id="hrNotifModalToggleReadBtn"
            onclick="toggleReadStatusFromModal()"
            class="px-3 py-1.5 bg-white hover:bg-slate-50 text-[#0041A5] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="mail-open" class="w-3.5 h-3.5"></i>
            <span id="hrNotifModalToggleReadLabel">Mark as Unread</span>
          </button>

          <button
            type="button"
            onclick="closeHrNotificationDetailsModal()"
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
  <div id="hrNotifToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    const HR_NOTIF_REFERENCE_TODAY = '2026-12-16';

    const HR_NOTIF_SEED = [
      {
        id: 'NTF-001',
        category: 'Leave',
        title: 'New leave request submitted',
        message: 'Roberto G. Villanueva submitted a 3-day Vacation Leave request for Dec 21–23, 2026 for HR review.',
        date: '2026-12-16',
        time: '04:15 PM',
        group: 'Today',
        isRead: false
      },
      {
        id: 'NTF-002',
        category: 'Attendance',
        title: 'Attendance correction submitted',
        message: 'An attendance adjustment request was submitted for Engr. Maria Lourdes Santos for Dec 16, 2026 and is queued as Pending Review.',
        date: '2026-12-16',
        time: '01:50 PM',
        group: 'Today',
        isRead: false
      },
      {
        id: 'NTF-003',
        category: 'Calendar',
        title: 'Upcoming training or meeting',
        message: 'Records Digitization & File Indexing Session is scheduled today from 01:30 PM to 03:30 PM at the Regional ICT & Records Room.',
        date: '2026-12-16',
        time: '09:30 AM',
        group: 'Today',
        isRead: true
      },
      {
        id: 'NTF-004',
        category: 'Leave',
        title: 'Leave request approved',
        message: 'Angela Mae T. Navarro’s leave request for Dec 16, 2026 has been marked as Approved.',
        date: '2026-12-15',
        time: '04:40 PM',
        group: 'Yesterday',
        isRead: false
      },
      {
        id: 'NTF-005',
        category: 'Personnel',
        title: 'New personnel record added',
        message: 'A new personnel profile record was added to the HR directory with Contract of Service (COS) employment status.',
        date: '2026-12-15',
        time: '11:10 AM',
        group: 'Yesterday',
        isRead: true
      },
      {
        id: 'NTF-006',
        category: 'Attendance',
        title: 'Attendance adjustment reviewed',
        message: 'Recent daily attendance logs for Dec 15, 2026 were reviewed and verified in the attendance module.',
        date: '2026-12-15',
        time: '08:45 AM',
        group: 'Yesterday',
        isRead: true
      },
      {
        id: 'NTF-007',
        category: 'Leave',
        title: 'Leave request rejected',
        message: 'A leave request filed on Nov 20, 2026 was marked as Rejected due to a reporting schedule conflict.',
        date: '2026-12-10',
        time: '03:20 PM',
        group: 'Earlier',
        isRead: true
      },
      {
        id: 'NTF-008',
        category: 'Personnel',
        title: 'Personnel information updated',
        message: 'Contact and employment status details for Rowena S. Magbanua were updated in the HR record.',
        date: '2026-12-08',
        time: '10:05 AM',
        group: 'Earlier',
        isRead: true
      },
      {
        id: 'NTF-009',
        category: 'System',
        title: 'HR-related system announcement',
        message: 'Year-end attendance and leave filing reminders have been published for TESDA NIR personnel.',
        date: '2026-12-03',
        time: '02:00 PM',
        group: 'Earlier',
        isRead: true
      }
    ];

    const HR_NOTIF_CATEGORIES = ['All', 'Personnel', 'Attendance', 'Leave', 'Calendar', 'System'];

    let hrNotifications = HR_NOTIF_SEED.map((item) => ({ ...item }));
    let hrActiveCategory = 'All';

    function escapeHrNotifHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function formatHrNotifDate(isoStr) {
      if (!isoStr) return '—';
      const parts = isoStr.split('-');
      if (parts.length !== 3) return isoStr;
      const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      if (Number.isNaN(d.getTime())) return isoStr;
      return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function getCategoryIconName(category) {
      switch (category) {
        case 'Personnel':
          return 'users';
        case 'Attendance':
          return 'clock';
        case 'Leave':
          return 'calendar-off';
        case 'Calendar':
          return 'calendar';
        case 'System':
          return 'megaphone';
        default:
          return 'bell';
      }
    }

    function getCategoryBadgeClasses(category) {
      switch (category) {
        case 'Personnel':
          return 'bg-blue-50 text-[#0041A5] border-blue-200';
        case 'Attendance':
          return 'bg-amber-50 text-amber-800 border-amber-200';
        case 'Leave':
          return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 'Calendar':
          return 'bg-indigo-50 text-indigo-700 border-indigo-200';
        case 'System':
        default:
          return 'bg-slate-100 text-[#475569] border-slate-200';
      }
    }

    function renderHrCategoryTabs() {
      const container = document.getElementById('hrNotifCategoryTabs');
      if (!container) return;

      container.innerHTML = HR_NOTIF_CATEGORIES.map((cat) => {
        const count = cat === 'All'
          ? hrNotifications.length
          : hrNotifications.filter((n) => n.category === cat).length;

        const isActive = hrActiveCategory === cat;
        const btnClass = isActive
          ? 'bg-[#0041A5] text-white border-[#0041A5]'
          : 'bg-slate-50 hover:bg-slate-100 text-[#475569] border-slate-200';
        const pillClass = isActive
          ? 'bg-white/20 text-white'
          : 'bg-white text-[#0B2A5B] border border-slate-200';

        return `
          <button
            type="button"
            role="tab"
            aria-selected="${isActive ? 'true' : 'false'}"
            onclick="selectHrNotificationCategory('${escapeHrNotifHtml(cat)}')"
            class="px-3 py-1.5 rounded-md border text-xs font-semibold inline-flex items-center gap-2 transition cursor-pointer ${btnClass}"
          >
            <span>${escapeHrNotifHtml(cat)}</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold tabular-nums ${pillClass}">${count}</span>
          </button>
        `;
      }).join('');
    }

    function selectHrNotificationCategory(category) {
      hrActiveCategory = category;
      renderHrCategoryTabs();
      renderHrNotificationsFeed();
    }

    function matchesNotifDateFilter(dateIso, filterVal) {
      if (!filterVal || filterVal === 'All Dates') return true;
      if (!dateIso) return false;

      if (filterVal === 'Today') {
        return dateIso === HR_NOTIF_REFERENCE_TODAY;
      }

      const refParts = HR_NOTIF_REFERENCE_TODAY.split('-');
      const refDate = new Date(Number(refParts[0]), Number(refParts[1]) - 1, Number(refParts[2]));
      const itemParts = dateIso.split('-');
      const itemDate = new Date(Number(itemParts[0]), Number(itemParts[1]) - 1, Number(itemParts[2]));

      if (Number.isNaN(refDate.getTime()) || Number.isNaN(itemDate.getTime())) return true;

      if (filterVal === 'This Month') {
        return (
          itemDate.getFullYear() === refDate.getFullYear() &&
          itemDate.getMonth() === refDate.getMonth()
        );
      }

      if (filterVal === 'This Week') {
        const dayOfWeek = refDate.getDay(); // 0 (Sun) .. 6 (Sat)
        const startOfWeek = new Date(refDate);
        startOfWeek.setDate(refDate.getDate() - dayOfWeek);
        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(startOfWeek.getDate() + 6);
        return itemDate >= startOfWeek && itemDate <= endOfWeek;
      }

      return true;
    }

    function getFilteredNotifications() {
      const search = (document.getElementById('hrNotifFilterSearch')?.value || '').trim().toLowerCase();
      const dateFilter = document.getElementById('hrNotifFilterDate')?.value || 'All Dates';
      const readFilter = document.getElementById('hrNotifFilterReadStatus')?.value || 'All';

      return hrNotifications.filter((item) => {
        if (hrActiveCategory !== 'All' && item.category !== hrActiveCategory) return false;
        if (readFilter === 'Unread' && item.isRead) return false;
        if (readFilter === 'Read' && !item.isRead) return false;
        if (!matchesNotifDateFilter(item.date, dateFilter)) return false;

        if (search) {
          const hay = `${item.title} ${item.message} ${item.category}`.toLowerCase();
          if (!hay.includes(search)) return false;
        }

        return true;
      });
    }

    function renderHrNotificationsFeed() {
      const container = document.getElementById('hrNotifFeedContainer');
      const summaryEl = document.getElementById('hrNotifFeedSummary');
      if (!container) return;

      const filtered = getFilteredNotifications();
      const unreadTotal = hrNotifications.filter((n) => !n.isRead).length;

      if (summaryEl) {
        summaryEl.textContent = `${filtered.length} ${filtered.length === 1 ? 'notification' : 'notifications'} shown • ${unreadTotal} unread`;
      }

      if (!filtered.length) {
        container.innerHTML = `
          <div class="py-10 px-4 text-center space-y-1.5">
            <p class="text-xs font-bold text-[#0B2A5B]">No notifications match your current filter or category</p>
            <p class="text-[11px] text-[#64748B]">
              Try switching category tabs, adjusting the search or read status filter, or clicking Clear Filters.
            </p>
          </div>
        `;
        return;
      }

      const groupOrder = ['Today', 'Yesterday', 'Earlier'];
      const groupsMap = {
        Today: [],
        Yesterday: [],
        Earlier: []
      };

      filtered.forEach((item) => {
        const g = groupsMap[item.group] ? item.group : 'Earlier';
        groupsMap[g].push(item);
      });

      let html = '';
      groupOrder.forEach((groupName) => {
        const items = groupsMap[groupName];
        if (!items.length) return;

        html += `
          <div class="space-y-2.5">
            <div class="flex items-center justify-between gap-2 pb-1.5 border-b border-slate-100">
              <h3 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">${escapeHrNotifHtml(groupName)}</h3>
              <span class="text-[11px] font-semibold text-[#64748B] tabular-nums">${items.length}</span>
            </div>
            <div class="space-y-2.5">
        `;

        items.forEach((item) => {
          const safeId = escapeHrNotifHtml(item.id);
          const iconName = getCategoryIconName(item.category);
          const catClasses = getCategoryBadgeClasses(item.category);

          const rowBg = item.isRead
            ? 'bg-white border-slate-200'
            : 'bg-blue-50/45 border-blue-200 border-l-4 border-l-[#0041A5]';

          const unreadDot = item.isRead
            ? '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-[#64748B]">Read</span>'
            : '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-100 text-[#0041A5]"><span class="w-1.5 h-1.5 rounded-full bg-[#0041A5]"></span>Unread</span>';

          const toggleBtnLabel = item.isRead ? 'Mark as Unread' : 'Mark as Read';
          const toggleBtnIcon = item.isRead ? 'mail' : 'mail-open';

          html += `
            <div class="p-3.5 sm:p-4 rounded-lg border ${rowBg} transition flex flex-col sm:flex-row sm:items-start justify-between gap-3">
              <div class="flex items-start gap-3 min-w-0">
                <div class="w-9 h-9 rounded-lg border ${catClasses} flex items-center justify-center shrink-0 mt-0.5">
                  <i data-lucide="${iconName}" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0 space-y-1">
                  <div class="flex flex-wrap items-center gap-2">
                    <p class="text-xs font-bold text-[#0B2A5B]">${escapeHrNotifHtml(item.title)}</p>
                    <span class="px-2 py-0.5 rounded border text-[10px] font-semibold ${catClasses}">${escapeHrNotifHtml(item.category)}</span>
                    ${unreadDot}
                  </div>
                  <p class="text-xs text-[#475569] leading-relaxed">${escapeHrNotifHtml(item.message)}</p>
                  <p class="text-[11px] text-[#64748B] tabular-nums">
                    ${escapeHrNotifHtml(formatHrNotifDate(item.date))} • ${escapeHrNotifHtml(item.time)}
                  </p>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-1.5 sm:justify-end shrink-0">
                <button
                  type="button"
                  onclick="openHrNotificationDetailsModal('${safeId}')"
                  class="px-2.5 py-1.5 bg-white hover:bg-slate-50 text-[#0041A5] border border-slate-300 text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="eye" class="w-3 h-3"></i>
                  <span>View Details</span>
                </button>

                <button
                  type="button"
                  onclick="toggleHrNotificationReadStatus('${safeId}')"
                  class="px-2.5 py-1.5 bg-white hover:bg-slate-50 text-[#475569] border border-slate-300 text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                >
                  <i data-lucide="${toggleBtnIcon}" class="w-3 h-3"></i>
                  <span>${toggleBtnLabel}</span>
                </button>
              </div>
            </div>
          `;
        });

        html += `
            </div>
          </div>
        `;
      });

      container.innerHTML = html;
      if (window.lucide) lucide.createIcons();
    }

    function toggleHrNotificationReadStatus(notifId, silent = false) {
      const target = hrNotifications.find((n) => n.id === notifId);
      if (!target) return;

      target.isRead = !target.isRead;
      renderHrCategoryTabs();
      renderHrNotificationsFeed();

      const modalIdEl = document.getElementById('hrNotifModalId');
      if (modalIdEl && modalIdEl.value === notifId) {
        syncModalWithNotification(target);
      }

      if (!silent) {
        showHrNotifToast(
          target.isRead
            ? `Marked "${target.title}" as Read.`
            : `Marked "${target.title}" as Unread.`,
          'info'
        );
      }
    }

    function markAllHrNotificationsAsRead() {
      const hasUnread = hrNotifications.some((n) => !n.isRead);
      if (!hasUnread) {
        showHrNotifToast('All HR notifications are already marked as read.', 'info');
        return;
      }

      hrNotifications = hrNotifications.map((n) => ({ ...n, isRead: true }));
      renderHrCategoryTabs();
      renderHrNotificationsFeed();

      const modalIdEl = document.getElementById('hrNotifModalId');
      if (modalIdEl && modalIdEl.value) {
        const current = hrNotifications.find((n) => n.id === modalIdEl.value);
        if (current) syncModalWithNotification(current);
      }

      showHrNotifToast('All HR notifications marked as read.', 'success');
    }

    function clearHrNotificationFilters() {
      const searchEl = document.getElementById('hrNotifFilterSearch');
      const dateEl = document.getElementById('hrNotifFilterDate');
      const readEl = document.getElementById('hrNotifFilterReadStatus');

      if (searchEl) searchEl.value = '';
      if (dateEl) dateEl.value = 'All Dates';
      if (readEl) readEl.value = 'All';
      hrActiveCategory = 'All';

      renderHrCategoryTabs();
      renderHrNotificationsFeed();
      showHrNotifToast('Notification filters cleared.', 'info');
    }

    function refreshHrNotifications() {
      renderHrCategoryTabs();
      renderHrNotificationsFeed();
      showHrNotifToast('HR notifications refreshed.', 'info');
    }

    function syncModalWithNotification(item) {
      const catClasses = getCategoryBadgeClasses(item.category);
      const iconName = getCategoryIconName(item.category);

      document.getElementById('hrNotifModalId').value = item.id;
      document.getElementById('hrNotifDetailTitle').textContent = item.title;
      document.getElementById('hrNotifDetailMessage').textContent = item.message;
      document.getElementById('hrNotifDetailCategoryText').textContent = item.category;
      document.getElementById('hrNotifDetailDateTime').textContent = `${formatHrNotifDate(item.date)} • ${item.time}`;
      document.getElementById('hrNotifDetailReadText').textContent = item.isRead ? 'Read' : 'Unread';

      const catBadge = document.getElementById('hrNotifDetailCategoryBadge');
      if (catBadge) {
        catBadge.className = `inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${catClasses}`;
        catBadge.innerHTML = `<i data-lucide="${iconName}" class="w-3.5 h-3.5"></i><span>${escapeHrNotifHtml(item.category)}</span>`;
      }

      const readBadge = document.getElementById('hrNotifDetailReadBadge');
      if (readBadge) {
        if (item.isRead) {
          readBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-[#475569] border border-slate-200';
          readBadge.textContent = 'Read';
        } else {
          readBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-[#0041A5] border border-blue-200';
          readBadge.textContent = 'Unread';
        }
      }

      const toggleLabel = document.getElementById('hrNotifModalToggleReadLabel');
      if (toggleLabel) {
        toggleLabel.textContent = item.isRead ? 'Mark as Unread' : 'Mark as Read';
      }

      if (window.lucide) lucide.createIcons();
    }

    function openHrNotificationDetailsModal(notifId) {
      const item = hrNotifications.find((n) => n.id === notifId);
      if (!item) return;

      // Automatically mark notification as read when opened
      if (!item.isRead) {
        item.isRead = true;
        renderHrCategoryTabs();
        renderHrNotificationsFeed();
      }

      syncModalWithNotification(item);

      const modal = document.getElementById('hrNotificationDetailsModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    function toggleReadStatusFromModal() {
      const notifId = document.getElementById('hrNotifModalId')?.value || '';
      if (!notifId) return;
      toggleHrNotificationReadStatus(notifId);
    }

    function closeHrNotificationDetailsModal() {
      const modal = document.getElementById('hrNotificationDetailsModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    function showHrNotifToast(message, type = 'info') {
      const container = document.getElementById('hrNotifToastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      const isSuccess = type === 'success';
      const borderClass = isSuccess ? 'border-l-4 border-l-emerald-600' : 'border-l-4 border-l-[#0041A5]';
      const iconName = isSuccess ? 'check-circle-2' : 'info';
      const iconColor = isSuccess ? 'text-emerald-700' : 'text-[#0041A5]';

      toast.className = `pointer-events-auto bg-white border border-slate-200 ${borderClass} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B]`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-4 h-4 ${iconColor} shrink-0 mt-0.5"></i>
        <p class="flex-1 leading-snug font-medium">${escapeHrNotifHtml(message)}</p>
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
        closeHrNotificationDetailsModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      renderHrCategoryTabs();
      renderHrNotificationsFeed();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection