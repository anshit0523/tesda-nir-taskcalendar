@extends('layouts.main')

@section('title', 'My Notifications')
@section('breadcrumb', 'Dashboard / My Notifications')
@section('page_title', 'My Notifications')

@push('styles')
  <style>
    .rs-notif-page {
      font-family: 'Frutiger', sans-serif;
    }

    .rs-notif-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .rs-notif-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .rs-notif-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .rs-notif-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
@endpush

@section('content')
  <div id="rsNotifRoot" class="rs-notif-page space-y-5 text-[#1E293B] overflow-x-hidden">
    {{-- =================================================================== --}}
    {{-- 1. PAGE HEADER                                                      --}}
    {{-- =================================================================== --}}
    <header class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">My Notifications</h1>
            <span id="rsNotifUnreadPill" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 tabular-nums">
              <i data-lucide="bell-dot" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span id="rsNotifUnreadPillText">0 Unread</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            View updates and important information related to your tasks, attendance, leave requests, and scheduled activities.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            data-action="refresh-notifications"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            id="rsNotifMarkAllBtn"
            data-action="mark-all-read"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] disabled:opacity-45 disabled:cursor-not-allowed text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
            <span>Mark All as Read</span>
          </button>
        </div>
      </div>
    </header>

    {{-- =================================================================== --}}
    {{-- 2. FILTERS AND SEARCH                                               --}}
    {{-- =================================================================== --}}
    <section aria-label="Notification Filters" class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <form id="rsNotifFilterForm" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        {{-- Search by Title or Message --}}
        <div class="sm:col-span-2 lg:col-span-6">
          <label for="rsNotifSearchInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search Notifications
          </label>
          <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </span>
            <input
              type="text"
              id="rsNotifSearchInput"
              placeholder="Search by notification title or message..."
              class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        {{-- Category Filter --}}
        <div class="lg:col-span-3">
          <label for="rsNotifCategoryFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Category
          </label>
          <select
            id="rsNotifCategoryFilter"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="All Categories" selected>All Categories</option>
            <option value="Tasks">Tasks</option>
            <option value="Calendar">Calendar</option>
            <option value="Attendance">Attendance</option>
            <option value="Leave Requests">Leave Requests</option>
            <option value="System Announcements">System Announcements</option>
          </select>
        </div>

        {{-- Read / Unread Status Filter --}}
        <div class="lg:col-span-3">
          <label for="rsNotifReadStatusFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Status
          </label>
          <select
            id="rsNotifReadStatusFilter"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="All" selected>All Notifications</option>
            <option value="Unread">Unread</option>
            <option value="Read">Read</option>
          </select>
        </div>
      </form>
    </section>

    {{-- =================================================================== --}}
    {{-- 3. NOTIFICATION LIST                                                --}}
    {{-- =================================================================== --}}
    <section aria-label="Notification List" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="bell" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Notification Feed</h2>
        </div>
        <span id="rsNotifCountLabel" class="text-[11px] font-semibold text-[#64748B] tabular-nums">Showing 0 notifications</span>
      </div>

      <div id="rsNotifListContainer" class="divide-y divide-slate-100"></div>
    </section>
  </div>

  {{-- ===================================================================== --}}
  {{-- 4. NOTIFICATION DETAILS MODAL                                         --}}
  {{-- ===================================================================== --}}
  <div id="rsNotifDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rsNotifDetailsModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-details-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div class="flex items-center gap-2.5">
            <div id="rsNotifModalIconBox" class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-200 text-[#0041A5] flex items-center justify-center shrink-0">
              <i id="rsNotifModalIcon" data-lucide="bell" class="w-4 h-4"></i>
            </div>
            <div>
              <h3 id="rsNotifDetailsModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Notification Details</h3>
              <p class="text-[11px] text-[#64748B]">Personal account update record.</p>
            </div>
          </div>
          <button
            type="button"
            data-action="close-details-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Notification Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto rs-notif-scroll">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
            <span id="rsNotifModalCategoryBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
            <span id="rsNotifModalReadBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
          </div>

          <div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Notification Title</p>
            <p id="rsNotifModalTitle" class="text-sm font-bold text-[#0B2A5B] mt-1 leading-snug"></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Category</p>
              <p id="rsNotifModalCategoryText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Date and Time Received</p>
              <p id="rsNotifModalReceivedAt" class="font-semibold text-[#1E293B] mt-0.5 tabular-nums"></p>
            </div>
            <div class="sm:col-span-2">
              <p class="text-[11px] text-[#64748B]">Read Status</p>
              <p id="rsNotifModalStatusText" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Full Message</p>
            <p id="rsNotifModalMessage" class="text-xs text-[#1E293B] mt-1.5 leading-relaxed"></p>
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

  {{-- ===================================================================== --}}
  {{-- 5. TOAST NOTIFICATION CONTAINER                                       --}}
  {{-- ===================================================================== --}}
  <div id="rsNotifToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>
@endsection

@push('scripts')
  <script>
    (function () {
      'use strict';

      /* -------------------------------------------------------------------
       * 1. STATE & PERSONAL SAMPLE NOTIFICATION DATA
       * ------------------------------------------------------------------- */
      const STATE = {
        filters: {
          search: '',
          category: 'All Categories',
          readStatus: 'All',
        },
        notifications: [
          {
            id: 'NTF-2001',
            category: 'Tasks',
            title: 'A new task has been assigned to you.',
            shortMessage: 'Review and update the monthly activity checklist for your assigned workflow.',
            fullMessage: 'A new task has been assigned to you: "Prepare Monthly Activity Summary & Document Checklist." Please review the task instructions and update your progress before the target date.',
            receivedAt: 'Dec 16, 2026 • 04:45 PM',
            isRead: false,
          },
          {
            id: 'NTF-2002',
            category: 'Tasks',
            title: 'Your task deadline is approaching.',
            shortMessage: 'Task "Submit Weekly Progress Notes" is due tomorrow at 5:00 PM.',
            fullMessage: 'Your task deadline is approaching. The task "Submit Weekly Progress Notes" is scheduled for completion on Dec 17, 2026 at 5:00 PM. Ensure all required details are recorded.',
            receivedAt: 'Dec 16, 2026 • 01:20 PM',
            isRead: false,
          },
          {
            id: 'NTF-2003',
            category: 'Calendar',
            title: 'A calendar event has been approved.',
            shortMessage: 'Your scheduled briefing entry "Regional Coordination Briefing" was approved.',
            fullMessage: 'A calendar event has been approved: "Regional Coordination Briefing" scheduled for Dec 18, 2026 from 09:00 AM to 11:00 AM has been confirmed on the office calendar.',
            receivedAt: 'Dec 15, 2026 • 03:10 PM',
            isRead: false,
          },
          {
            id: 'NTF-2004',
            category: 'Attendance',
            title: 'Your attendance correction request has been reviewed.',
            shortMessage: 'Review update posted for your attendance correction request on Dec 09, 2026.',
            fullMessage: 'Your attendance correction request for Dec 09, 2026 has been reviewed. You may view the updated status in your attendance correction history.',
            receivedAt: 'Dec 14, 2026 • 10:05 AM',
            isRead: true,
          },
          {
            id: 'NTF-2005',
            category: 'Leave Requests',
            title: 'Your leave request status has been updated.',
            shortMessage: 'Leave application LVR-2026-074 (Dec 03, 2026) has been updated to Approved.',
            fullMessage: 'Your leave request status has been updated. Your leave application reference LVR-2026-074 for Dec 03, 2026 is now marked as Approved. Check My Leave Requests for full details.',
            receivedAt: 'Dec 04, 2026 • 02:30 PM',
            isRead: true,
          },
          {
            id: 'NTF-2006',
            category: 'System Announcements',
            title: 'A system announcement is available.',
            shortMessage: 'Scheduled weekend maintenance notice for TESDA NIR portal services.',
            fullMessage: 'A system announcement is available: Routine system maintenance is scheduled for Saturday evening to keep portal services running smoothly. Please save any draft entries ahead of time.',
            receivedAt: 'Dec 02, 2026 • 09:00 AM',
            isRead: true,
          },
        ],
      };

      /* -------------------------------------------------------------------
       * 2. CATEGORY STYLING & UTILITIES
       * ------------------------------------------------------------------- */
      const CATEGORY_META = {
        Tasks: {
          icon: 'clipboard-check',
          iconBox: 'bg-blue-50 border-blue-200 text-[#0041A5]',
          badge: 'bg-blue-50 text-[#0041A5] border-blue-200',
        },
        Calendar: {
          icon: 'calendar',
          iconBox: 'bg-indigo-50 border-indigo-200 text-[#0B2A5B]',
          badge: 'bg-indigo-50 text-[#0B2A5B] border-indigo-200',
        },
        Attendance: {
          icon: 'clock',
          iconBox: 'bg-emerald-50 border-emerald-200 text-emerald-700',
          badge: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        },
        'Leave Requests': {
          icon: 'calendar-off',
          iconBox: 'bg-amber-50 border-amber-200 text-amber-800',
          badge: 'bg-amber-50 text-amber-800 border-amber-200',
        },
        'System Announcements': {
          icon: 'megaphone',
          iconBox: 'bg-slate-100 border-slate-200 text-[#0B2A5B]',
          badge: 'bg-slate-100 text-[#0B2A5B] border-slate-200',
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
        getCategoryMeta(category) {
          return CATEGORY_META[category] || CATEGORY_META['System Announcements'];
        },
        renderReadBadge(isRead) {
          if (!isRead) {
            return `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>
              <span>Unread</span>
            </span>`;
          }
          return `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-[#475569] border border-slate-200">
            Read
          </span>`;
        },
        refreshIcons() {
          if (window.lucide) window.lucide.createIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 3. FILTERING
       * ------------------------------------------------------------------- */
      function getFilteredNotifications() {
        const q = (STATE.filters.search || '').trim().toLowerCase();
        const cat = STATE.filters.category || 'All Categories';
        const readStatus = STATE.filters.readStatus || 'All';

        return STATE.notifications.filter((item) => {
          if (cat !== 'All Categories' && item.category !== cat) return false;
          if (readStatus === 'Unread' && item.isRead) return false;
          if (readStatus === 'Read' && !item.isRead) return false;

          if (q) {
            const hay = `${item.title} ${item.shortMessage} ${item.fullMessage} ${item.category}`.toLowerCase();
            if (!hay.includes(q)) return false;
          }
          return true;
        });
      }

      /* -------------------------------------------------------------------
       * 4. RENDERER
       * ------------------------------------------------------------------- */
      const Renderer = {
        headerState() {
          const unreadCount = STATE.notifications.filter((n) => !n.isRead).length;
          const pillText = document.getElementById('rsNotifUnreadPillText');
          const pillEl = document.getElementById('rsNotifUnreadPill');
          const markAllBtn = document.getElementById('rsNotifMarkAllBtn');

          if (pillText) {
            pillText.textContent = `${unreadCount} ${unreadCount === 1 ? 'Unread' : 'Unread'}`;
          }

          if (pillEl) {
            pillEl.className = unreadCount > 0
              ? 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 tabular-nums'
              : 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#475569] border border-slate-200 tabular-nums';
          }

          if (markAllBtn) {
            markAllBtn.disabled = unreadCount === 0;
          }
        },

        list() {
          const container = document.getElementById('rsNotifListContainer');
          const countLabel = document.getElementById('rsNotifCountLabel');
          if (!container) return;

          const items = getFilteredNotifications();

          if (countLabel) {
            countLabel.textContent = `Showing ${items.length} of ${STATE.notifications.length} ${STATE.notifications.length === 1 ? 'notification' : 'notifications'}`;
          }

          if (!items.length) {
            container.innerHTML = `
              <div class="py-12 px-4 text-center space-y-1.5">
                <p class="text-xs font-bold text-[#0B2A5B]">No notifications match your current filters</p>
                <p class="text-[11px] text-[#64748B]">Try adjusting your search keywords, category, or read/unread filter.</p>
              </div>
            `;
            Utils.refreshIcons();
            return;
          }

          container.innerHTML = items.map((item) => {
            const meta = Utils.getCategoryMeta(item.category);
            const rowBg = item.isRead ? 'bg-white hover:bg-slate-50/70' : 'bg-blue-50/35 hover:bg-blue-50/60';
            const titleWeight = item.isRead ? 'font-semibold text-[#1E293B]' : 'font-bold text-[#0B2A5B]';

            const markReadBtn = !item.isRead
              ? `<button
                   type="button"
                   data-action="mark-read"
                   data-notification-id="${Utils.escapeHtml(item.id)}"
                   class="px-2.5 py-1.5 bg-white hover:bg-blue-50 text-[#0041A5] border border-slate-300 hover:border-[#0041A5] rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                 >
                   <i data-lucide="check" class="w-3 h-3"></i>
                   <span>Mark as Read</span>
                 </button>`
              : '';

            return `
              <article
                data-action="open-notification"
                data-notification-id="${Utils.escapeHtml(item.id)}"
                class="p-4 sm:px-5 transition cursor-pointer ${rowBg}"
              >
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3.5">
                  <div class="flex items-start gap-3.5 min-w-0 flex-1">
                    <div class="w-9 h-9 rounded-lg border flex items-center justify-center shrink-0 mt-0.5 ${meta.iconBox}">
                      <i data-lucide="${meta.icon}" class="w-4 h-4"></i>
                    </div>

                    <div class="min-w-0 flex-1 space-y-1">
                      <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-xs sm:text-sm leading-snug ${titleWeight}">${Utils.escapeHtml(item.title)}</h3>
                        ${Utils.renderReadBadge(item.isRead)}
                      </div>

                      <p class="text-xs text-[#475569] leading-relaxed">${Utils.escapeHtml(item.shortMessage)}</p>

                      <div class="flex flex-wrap items-center gap-2.5 pt-1 text-[11px] text-[#64748B]">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md font-semibold border ${meta.badge}">
                          ${Utils.escapeHtml(item.category)}
                        </span>
                        <span class="inline-flex items-center gap-1 tabular-nums">
                          <i data-lucide="clock" class="w-3 h-3 text-slate-400"></i>
                          <span>${Utils.escapeHtml(item.receivedAt)}</span>
                        </span>
                      </div>
                    </div>
                  </div>

                  <div class="flex items-center justify-end sm:justify-start gap-1.5 shrink-0 sm:pt-0.5">
                    ${markReadBtn}
                    <button
                      type="button"
                      data-action="open-notification"
                      data-notification-id="${Utils.escapeHtml(item.id)}"
                      class="px-2.5 py-1.5 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
                    >
                      <i data-lucide="eye" class="w-3 h-3 text-[#0041A5]"></i>
                      <span>View Details</span>
                    </button>
                  </div>
                </div>
              </article>
            `;
          }).join('');

          Utils.refreshIcons();
        },

        all() {
          this.headerState();
          this.list();
        },
      };

      /* -------------------------------------------------------------------
       * 5. MODAL, ACTIONS & TOASTS
       * ------------------------------------------------------------------- */
      const DetailsModal = {
        open(notificationId) {
          const item = STATE.notifications.find((n) => n.id === notificationId);
          if (!item) return;

          if (!item.isRead) {
            item.isRead = true;
            Renderer.all();
          }

          const meta = Utils.getCategoryMeta(item.category);
          const iconBox = document.getElementById('rsNotifModalIconBox');
          const iconEl = document.getElementById('rsNotifModalIcon');
          const catBadge = document.getElementById('rsNotifModalCategoryBadge');
          const readBadge = document.getElementById('rsNotifModalReadBadge');

          if (iconBox) {
            iconBox.className = `w-8 h-8 rounded-lg border flex items-center justify-center shrink-0 ${meta.iconBox}`;
          }
          if (iconEl) {
            iconEl.setAttribute('data-lucide', meta.icon);
          }
          if (catBadge) {
            catBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${meta.badge}`;
            catBadge.textContent = item.category;
          }
          if (readBadge) {
            readBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border bg-slate-100 text-[#475569] border-slate-200';
            readBadge.textContent = item.isRead ? 'Read' : 'Unread';
          }

          document.getElementById('rsNotifModalTitle').textContent = item.title;
          document.getElementById('rsNotifModalCategoryText').textContent = item.category;
          document.getElementById('rsNotifModalReceivedAt').textContent = item.receivedAt;
          document.getElementById('rsNotifModalStatusText').textContent = item.isRead ? 'Read' : 'Unread';
          document.getElementById('rsNotifModalMessage').textContent = item.fullMessage || item.shortMessage;

          const modal = document.getElementById('rsNotifDetailsModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          const modal = document.getElementById('rsNotifDetailsModal');
          if (modal) modal.classList.add('hidden');
          document.body.classList.remove('overflow-hidden');
        },
      };

      function markSingleAsRead(notificationId) {
        const item = STATE.notifications.find((n) => n.id === notificationId);
        if (!item || item.isRead) return;
        item.isRead = true;
        Renderer.all();
        showToast('Notification marked as read.', 'success');
      }

      function markAllAsRead() {
        let changed = 0;
        STATE.notifications.forEach((n) => {
          if (!n.isRead) {
            n.isRead = true;
            changed++;
          }
        });
        if (changed > 0) {
          Renderer.all();
          showToast(`Marked ${changed} ${changed === 1 ? 'notification' : 'notifications'} as read.`, 'success');
        }
      }

      function showToast(message, type = 'info') {
        const container = document.getElementById('rsNotifToastContainer');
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
        }, 3000);
      }

      /* -------------------------------------------------------------------
       * 6. EVENT LISTENERS & INITIALIZATION
       * ------------------------------------------------------------------- */
      function syncFilters() {
        STATE.filters.search = document.getElementById('rsNotifSearchInput')?.value || '';
        STATE.filters.category = document.getElementById('rsNotifCategoryFilter')?.value || 'All Categories';
        STATE.filters.readStatus = document.getElementById('rsNotifReadStatusFilter')?.value || 'All';
      }

      document.getElementById('rsNotifSearchInput')?.addEventListener('input', () => {
        syncFilters();
        Renderer.list();
      });

      document.getElementById('rsNotifCategoryFilter')?.addEventListener('change', () => {
        syncFilters();
        Renderer.list();
      });

      document.getElementById('rsNotifReadStatusFilter')?.addEventListener('change', () => {
        syncFilters();
        Renderer.list();
      });

      document.addEventListener('click', (event) => {
        const actionEl = event.target.closest('[data-action]');
        if (!actionEl) return;

        const action = actionEl.getAttribute('data-action');
        if (action === 'refresh-notifications') {
          Renderer.all();
          showToast('Notifications list refreshed.', 'info');
        } else if (action === 'mark-all-read') {
          markAllAsRead();
        } else if (action === 'mark-read') {
          event.stopPropagation();
          markSingleAsRead(actionEl.getAttribute('data-notification-id'));
        } else if (action === 'open-notification') {
          DetailsModal.open(actionEl.getAttribute('data-notification-id'));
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