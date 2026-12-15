@extends('layouts.main')

@section('title', 'Calendar Approvals')
@section('breadcrumb', 'Dashboard / Calendar Management / Calendar Approvals')
@section('page_title', 'Calendar Approvals')

@push('styles')
  <style>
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
  <!-- Independent Scrollable Content Container (Keeps Sidebar Steady) -->
  <div class="h-[calc(100vh-5.5rem)] overflow-y-auto pr-1.5 content-scroll">
    <!-- ===================================================================== -->
    <!-- 3. PAGE HEADER ACTION ROW (MATCHING DASHBOARD & CALENDAR SPACING)     -->
    <!-- ===================================================================== -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
      <div>
        <p class="text-xs text-[#64748B]">
          Review and manage regional calendar event requests across <span class="font-semibold text-[#1E293B]">TESDA NIR</span>.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2.5">
        <a
          href="{{ route('admin.calendar.index') }}"
          class="px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-50 hover:border-slate-400 text-[#1E293B] text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
        >
          <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          <span>Back to Calendar</span>
        </a>
      </div>
    </div>

    <!-- Simulated Frontend Action Toast Banner -->
    <div id="approvalToastBanner" class="hidden mt-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-center justify-between shadow-2xs">
      <div class="flex items-center gap-2.5">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-700 shrink-0"></i>
        <span id="approvalToastMessage" class="font-medium">Action simulated in frontend preview.</span>
      </div>
      <button type="button" onclick="hideApprovalToast()" class="text-emerald-700 hover:text-emerald-950 cursor-pointer" aria-label="Dismiss notification">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
      </button>
    </div>

    <!-- ===================================================================== -->
    <!-- 4. APPROVAL SUMMARY CARDS                                             -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
      <!-- Pending Approvals -->
      <div class="bg-white p-4 rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Pending Approvals</p>
          <p id="kpiPendingCount" class="text-2xl font-bold text-amber-600 mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">Awaiting director clearance</p>
        </div>
        <div class="p-2.5 rounded-lg bg-amber-50 text-amber-600">
          <i data-lucide="clock" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Approved Events -->
      <div class="bg-white p-4 rounded-lg border border-slate-200 border-t-2 border-t-emerald-600 hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Approved Events</p>
          <p id="kpiApprovedCount" class="text-2xl font-bold text-emerald-700 mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">Cleared for official schedule</p>
        </div>
        <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-700">
          <i data-lucide="badge-check" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Rejected Events -->
      <div class="bg-white p-4 rounded-lg border border-slate-200 border-t-2 border-t-rose-600 hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Rejected Events</p>
          <p id="kpiRejectedCount" class="text-2xl font-bold text-rose-700 mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">Returned with remarks</p>
        </div>
        <div class="p-2.5 rounded-lg bg-rose-50 text-rose-600">
          <i data-lucide="x-circle" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Total Requests -->
      <div class="bg-white p-4 rounded-lg border border-slate-200 border-t-2 border-t-[#0B2A5B] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Total Requests</p>
          <p id="kpiTotalCount" class="text-2xl font-bold text-[#0B2A5B] mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">All submitted calendar entries</p>
        </div>
        <div class="p-2.5 rounded-lg bg-slate-100 text-[#0B2A5B]">
          <i data-lucide="calendar-days" class="w-4 h-4"></i>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 6. FILTERS AND SEARCH TOOLBAR                                         -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 mt-5 shadow-2xs">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search by Event Title or Requesting Personnel -->
        <div class="lg:col-span-4">
          <label for="approvalSearchInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search Requests
          </label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </div>
            <input
              type="text"
              id="approvalSearchInput"
              placeholder="Search by event title or requesting personnel..."
              oninput="applyApprovalFilters()"
              class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Filter by Event Type -->
        <div class="lg:col-span-2">
          <label for="approvalTypeFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Event Type
          </label>
          <select
            id="approvalTypeFilter"
            onchange="applyApprovalFilters()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Types</option>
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
          <label for="approvalStatusFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Approval Status
          </label>
          <select
            id="approvalStatusFilter"
            onchange="applyApprovalFilters()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Statuses</option>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
            <option value="Cancelled">Cancelled</option>
            <option value="Completed">Completed</option>
          </select>
        </div>

        <!-- Filter by Date -->
        <div class="lg:col-span-2">
          <label for="approvalDateFilter" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Event Date
          </label>
          <input
            type="date"
            id="approvalDateFilter"
            onchange="applyApprovalFilters()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
        </div>

        <!-- Reset Filters Button -->
        <div class="lg:col-span-2">
          <button
            type="button"
            onclick="resetApprovalFilters()"
            class="w-full px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center justify-center space-x-1.5 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Reset Filters</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 5. APPROVAL REQUESTS TABLE                                            -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden mt-5 mb-4 shadow-2xs">
      <!-- Table Top Header -->
      <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="clipboard-check" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Event Approval Queue & History</h2>
          <span id="tableResultCountBadge" class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-blue-50 text-[#0041A5] border border-blue-100">
            0 requests
          </span>
        </div>
        <div class="flex items-center gap-1.5 text-[11px] text-[#64748B]">
          <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          <span>Governance Policy: Self-approval is restricted; only <strong class="text-[#1E293B]">Pending</strong> requests are actionable.</span>
        </div>
      </div>

      <!-- Responsive Table Wrapper -->
      <div class="overflow-x-auto table-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">Event Title</th>
              <th class="py-3 px-4">Event Type</th>
              <th class="py-3 px-4">Requested By</th>
              <th class="py-3 px-4">Event Date</th>
              <th class="py-3 px-4">Time</th>
              <th class="py-3 px-4">Venue</th>
              <th class="py-3 px-4 text-center">Participants</th>
              <th class="py-3 px-4">Date Submitted</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="approvalRequestsTableBody" class="divide-y divide-slate-100">
            <!-- Rendered dynamically via JavaScript -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 7. EVENT DETAILS MODAL (VIEW ONLY — SEPARATE FROM EDITING)            -->
  <!-- ===================================================================== -->
  <div id="approvalDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="approval-detail-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeApprovalDetailsModal()"></div>

    <!-- Centering Wrapper -->
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-2xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0B2A5B] transition-all">
        
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/80">
          <div class="space-y-1.5 pr-4">
            <div class="flex flex-wrap items-center gap-2">
              <span id="detailTypeBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200">
                Meeting
              </span>
              <span id="detailStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                Pending
              </span>
            </div>
            <h3 id="approval-detail-title" class="text-base font-bold text-[#0B2A5B] leading-snug">
              Event Title
            </h3>
          </div>

          <button
            type="button"
            onclick="closeApprovalDetailsModal()"
            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer shrink-0"
            aria-label="Close modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="px-6 py-5 space-y-5 max-h-[75vh] overflow-y-auto table-scroll text-xs">
          <!-- Description -->
          <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200/80">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Description / Activity Objectives</p>
            <p id="detailDescriptionText" class="text-[#1E293B] leading-relaxed"></p>
          </div>

          <!-- Rejection Reason Alert (Shown if Rejected) -->
          <div id="detailRejectionBox" class="hidden p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-900">
            <div class="flex items-center gap-1.5 font-bold text-[11px] uppercase tracking-wider text-rose-700 mb-1">
              <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
              <span>Rejection Reason</span>
            </div>
            <p id="detailRejectionReasonText" class="text-xs leading-relaxed"></p>
          </div>

          <!-- Metadata Grid -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <div class="flex items-center gap-1.5 text-[#0041A5] font-bold text-[11px] uppercase tracking-wider mb-1">
                <i data-lucide="user" class="w-3.5 h-3.5"></i>
                <span>Requested By</span>
              </div>
              <p id="detailRequestedByText" class="font-semibold text-[#1E293B]"></p>
              <p id="detailRequestDivisionText" class="text-[11px] text-[#64748B] mt-0.5"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <div class="flex items-center gap-1.5 text-[#0041A5] font-bold text-[11px] uppercase tracking-wider mb-1">
                <i data-lucide="calendar-clock" class="w-3.5 h-3.5"></i>
                <span>Date Submitted & Status</span>
              </div>
              <p class="text-[#475569]">Submitted: <span id="detailDateSubmittedText" class="font-semibold text-[#1E293B]"></span></p>
              <p class="text-[#475569] mt-0.5">Status: <span id="detailStatusInlineText" class="font-semibold text-[#1E293B]"></span></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <div class="flex items-center gap-1.5 text-[#0041A5] font-bold text-[11px] uppercase tracking-wider mb-1">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                <span>Start & End Date / Time</span>
              </div>
              <p id="detailScheduleText" class="font-semibold text-[#1E293B] leading-snug"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <div class="flex items-center gap-1.5 text-[#0041A5] font-bold text-[11px] uppercase tracking-wider mb-1">
                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                <span>Venue / Location</span>
              </div>
              <p id="detailVenueText" class="font-semibold text-[#1E293B] leading-snug"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <div class="flex items-center gap-1.5 text-[#0041A5] font-bold text-[11px] uppercase tracking-wider mb-1">
                <i data-lucide="hash" class="w-3.5 h-3.5"></i>
                <span>Memorandum Reference</span>
              </div>
              <p id="detailMemoRefText" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <div class="flex items-center gap-1.5 text-[#0041A5] font-bold text-[11px] uppercase tracking-wider mb-1">
                <i data-lucide="paperclip" class="w-3.5 h-3.5"></i>
                <span>Attached Memorandum</span>
              </div>
              <p id="detailMemoFileText" class="font-semibold text-[#1E293B] truncate"></p>
            </div>
          </div>

          <!-- Participants List -->
          <div>
            <div class="flex items-center justify-between mb-2">
              <span class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B]">Participating Personnel</span>
              <span id="detailParticipantCountText" class="text-[11px] font-semibold text-[#0041A5]">0 personnel</span>
            </div>
            <div id="detailParticipantsList" class="flex flex-wrap gap-2 p-3.5 rounded-lg bg-slate-50 border border-slate-200">
              <!-- Populated dynamically -->
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2.5">
          <!-- Pending-only Approval Buttons inside Details Modal -->
          <div id="detailModalPendingActions" class="hidden flex items-center gap-2">
            <button
              type="button"
              id="detailModalApproveBtn"
              class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 transition cursor-pointer"
            >
              <i data-lucide="check" class="w-3.5 h-3.5"></i>
              <span>Approve</span>
            </button>

            <button
              type="button"
              id="detailModalRejectBtn"
              class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 transition cursor-pointer"
            >
              <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
              <span>Reject</span>
            </button>
          </div>

          <button
            type="button"
            onclick="closeApprovalDetailsModal()"
            class="ml-auto px-4 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 8A. APPROVE CONFIRMATION MODAL                                        -->
  <!-- ===================================================================== -->
  <div id="approveConfirmModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="approve-confirm-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeApproveConfirmModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4">
      <div class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-emerald-600 transition-all">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <div class="p-2 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">
              <i data-lucide="badge-check" class="w-4 h-4"></i>
            </div>
            <h3 id="approve-confirm-title" class="text-sm font-bold text-[#0B2A5B]">Confirm Event Approval</h3>
          </div>
          <button type="button" onclick="closeApproveConfirmModal()" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="px-6 py-5 space-y-3 text-xs">
          <p class="text-[#475569] leading-relaxed">
            You are about to approve the following regional calendar event request and publish it to the official TESDA NIR schedule:
          </p>
          <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
            <p id="approveTargetTitle" class="font-bold text-[#0B2A5B]"></p>
            <p id="approveTargetMeta" class="text-[11px] text-[#64748B]"></p>
          </div>
          <p class="text-[11px] text-[#64748B] italic">
            Note: This confirmation simulates the approval workflow on the frontend prototype only.
          </p>
        </div>

        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
          <button
            type="button"
            onclick="closeApproveConfirmModal()"
            class="px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            onclick="confirmApproveEvent()"
            class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
          >
            <i data-lucide="check" class="w-3.5 h-3.5"></i>
            <span>Confirm Approval</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 8B. REJECT CONFIRMATION MODAL (REQUIRES REJECTION REASON)             -->
  <!-- ===================================================================== -->
  <div id="rejectConfirmModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="reject-confirm-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeRejectConfirmModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4">
      <div class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-rose-600 transition-all">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <div class="p-2 rounded-lg bg-rose-50 text-rose-700 border border-rose-200">
              <i data-lucide="x-circle" class="w-4 h-4"></i>
            </div>
            <h3 id="reject-confirm-title" class="text-sm font-bold text-[#0B2A5B]">Reject Event Request</h3>
          </div>
          <button type="button" onclick="closeRejectConfirmModal()" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <form id="rejectReasonForm" onsubmit="confirmRejectEvent(event)" novalidate>
          <div class="px-6 py-5 space-y-3.5 text-xs">
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
              <p id="rejectTargetTitle" class="font-bold text-[#0B2A5B]"></p>
              <p id="rejectTargetMeta" class="text-[11px] text-[#64748B]"></p>
            </div>

            <div>
              <label for="rejectionReasonInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                Reason for Rejection <span class="text-rose-600">*</span>
              </label>
              <textarea
                id="rejectionReasonInput"
                rows="3"
                required
                placeholder="State the reason for declining or returning this event request (e.g., schedule conflict with Regional Audit, missing memorandum reference)..."
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-600/15 transition resize-y"
              ></textarea>
              <p id="rejectionReasonError" class="hidden text-[11px] text-rose-600 mt-1 font-medium">
                Please provide a clear rejection reason before confirming.
              </p>
            </div>

            <p class="text-[11px] text-[#64748B] italic">
              Note: This rejection updates the frontend sample status only and does not persist to a database.
            </p>
          </div>

          <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
            <button
              type="button"
              onclick="closeRejectConfirmModal()"
              class="px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
            >
              <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
              <span>Confirm Rejection</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    // =========================================================================
    // 1. SAMPLE TESDA NIR APPROVAL REQUESTS DATA (FRONTEND PROTOTYPE ONLY)
    // =========================================================================
    // Rule enforcement note: In production database queries, the authenticated
    // approver's user_id must not match request.requested_by_id (no self-approval).
    const CURRENT_ADMIN_NAME = 'Dir. Felicidad M. Zurbano';

    let approvalRequests = [
      {
        id: 101,
        title: 'Q4 Financial & Budget Utilization Review',
        type: 'Meeting',
        description: 'FASD budget reconciliation, obligation status review, and year-end cash disbursement closing procedures across all regional divisions.',
        requestedBy: 'Clarissa M. Mendoza',
        division: 'FASD',
        startDate: '2026-12-18',
        startTime: '10:00',
        endDate: '2026-12-18',
        endTime: '12:00',
        venue: 'FASD Conference Room, TESDA NIR',
        memoRef: 'RO-NIR-MEMO-2026-153',
        memoFile: 'FASD_Q4_Budget_Review_Notice.pdf',
        dateSubmitted: '2026-12-12',
        status: 'Pending',
        rejectionReason: '',
        participants: [
          'Clarissa M. Mendoza (FASD)',
          'Ana Patricia Reyes (FASD)',
          'Carlos Eduardo Lim (FASD)',
          'Roberto G. Villanueva (ORD)'
        ]
      },
      {
        id: 102,
        title: 'Negros Oriental TVET Provincial Focal Sync',
        type: 'Official Business',
        description: 'On-site field coordination and scholarship billing validation with the Negros Oriental Provincial Office and partner TVIs.',
        requestedBy: 'Juan Miguel Dela Cruz',
        division: 'ROD',
        startDate: '2026-12-21',
        startTime: '09:00',
        endDate: '2026-12-21',
        endTime: '15:00',
        venue: 'TESDA Negros Oriental Provincial Office, Dumaguete',
        memoRef: 'RO-NIR-TO-2026-084',
        memoFile: 'Travel_Order_084_NegOr.pdf',
        dateSubmitted: '2026-12-13',
        status: 'Pending',
        rejectionReason: '',
        participants: [
          'Juan Miguel Dela Cruz (ROD)',
          'Maria Elena Bautista (ROD)',
          'Rowena S. Magbanua (ROD)'
        ]
      },
      {
        id: 103,
        title: 'Year-End Inventory & Asset Disposal Committee Review',
        type: 'Meeting',
        description: 'Final inspection of unserviceable regional office ICT equipment and year-end property accountability clearances.',
        requestedBy: 'Ana Patricia Reyes',
        division: 'FASD',
        startDate: '2026-12-29',
        startTime: '09:30',
        endDate: '2026-12-29',
        endTime: '11:30',
        venue: 'FASD Supply & Property Office',
        memoRef: 'RO-NIR-MEMO-2026-160',
        memoFile: '',
        dateSubmitted: '2026-12-14',
        status: 'Pending',
        rejectionReason: '',
        participants: [
          'Clarissa M. Mendoza (FASD)',
          'Ana Patricia Reyes (FASD)',
          'Roberto G. Villanueva (ORD)',
          'Carlos Eduardo Lim (FASD)'
        ]
      },
      {
        id: 104,
        title: 'Digital Records & e-Governance Security Briefing',
        type: 'Seminar',
        description: 'Data Privacy Act compliance and document classification orientation for regional administrative assistants and IT focals.',
        requestedBy: 'Roberto G. Villanueva',
        division: 'ORD',
        startDate: '2026-12-22',
        startTime: '13:30',
        endDate: '2026-12-22',
        endTime: '16:30',
        venue: 'ICT & Planning Room, 2nd Floor',
        memoRef: 'RO-NIR-MEMO-2026-162',
        memoFile: 'Data_Privacy_Briefing_Outline.docx',
        dateSubmitted: '2026-12-15',
        status: 'Pending',
        rejectionReason: '',
        participants: [
          'Roberto G. Villanueva (ORD)',
          'Engr. Maria Lourdes Santos (ORD)',
          'Josefa D. Alcantara (ROD)',
          'Ana Patricia Reyes (FASD)'
        ]
      },
      {
        id: 105,
        title: 'ISO 9001:2015 Year-End Internal Quality Audit',
        type: 'Official Business',
        description: 'Mandatory internal quality management system audit across ORD, ROD, and FASD process owners prior to external surveillance.',
        requestedBy: 'Engr. Maria Lourdes Santos',
        division: 'ORD',
        startDate: '2026-12-17',
        startTime: '08:30',
        endDate: '2026-12-17',
        endTime: '17:00',
        venue: 'All Regional Office Units (ORD / ROD / FASD)',
        memoRef: 'RO-NIR-MEMO-2026-151',
        memoFile: 'IQA_Audit_Plan_Q4_2026.pdf',
        dateSubmitted: '2026-12-08',
        status: 'Approved',
        rejectionReason: '',
        participants: [
          'Dir. Felicidad M. Zurbano (ORD)',
          'Engr. Maria Lourdes Santos (ORD)',
          'Juan Miguel Dela Cruz (ROD)',
          'Clarissa M. Mendoza (FASD)',
          'Roberto G. Villanueva (ORD)'
        ]
      },
      {
        id: 106,
        title: 'Competency Assessors Calibration Workshop',
        type: 'Training',
        description: 'Technical calibration session for accredited competency assessors in ICT and Construction sectors across Negros Island Region.',
        requestedBy: 'Rowena S. Magbanua',
        division: 'ROD',
        startDate: '2026-12-22',
        startTime: '08:30',
        endDate: '2026-12-23',
        endTime: '17:00',
        venue: 'NORSU-TESDA Regional Assessment Hall',
        memoRef: 'RO-NIR-MEMO-2026-156',
        memoFile: 'Assessors_Calibration_Memo.pdf',
        dateSubmitted: '2026-12-10',
        status: 'Approved',
        rejectionReason: '',
        participants: [
          'Juan Miguel Dela Cruz (ROD)',
          'Josefa D. Alcantara (ROD)',
          'Rowena S. Magbanua (ROD)'
        ]
      },
      {
        id: 107,
        title: 'Mid-December Provincial TVI Field Monitoring Caravan',
        type: 'Conference',
        description: 'Proposed multi-provincial TVI inspection conference overlapping with the mandatory ISO 9001:2015 Internal Quality Audit.',
        requestedBy: 'Josefa D. Alcantara',
        division: 'ROD',
        startDate: '2026-12-17',
        startTime: '09:00',
        endDate: '2026-12-17',
        endTime: '16:00',
        venue: 'Bacolod & Dumaguete Satellite Venues',
        memoRef: '',
        memoFile: '',
        dateSubmitted: '2026-12-09',
        status: 'Rejected',
        rejectionReason: 'Conflicts with the mandatory ISO 9001:2015 Year-End Internal Quality Audit scheduled on December 17, 2026. Please reschedule to January 2027.',
        participants: [
          'Josefa D. Alcantara (ROD)',
          'Maria Elena Bautista (ROD)'
        ]
      },
      {
        id: 108,
        title: 'NIR Regional Office Year-End Planning & Target Setting',
        type: 'Conference',
        description: 'Regional strategic alignment conference covering FY 2027 TVET scholarship allocations, provincial targets, and operational budget distribution.',
        requestedBy: 'Engr. Maria Lourdes Santos',
        division: 'ORD',
        startDate: '2026-12-04',
        startTime: '08:30',
        endDate: '2026-12-04',
        endTime: '17:00',
        venue: 'Bethel Guest House Function Hall, Dumaguete City',
        memoRef: 'RO-NIR-MEMO-2026-139',
        memoFile: 'RO-NIR-MEMO-2026-139.pdf',
        dateSubmitted: '2026-11-26',
        status: 'Completed',
        rejectionReason: '',
        participants: [
          'Dir. Felicidad M. Zurbano (ORD)',
          'Engr. Maria Lourdes Santos (ORD)',
          'Juan Miguel Dela Cruz (ROD)',
          'Clarissa M. Mendoza (FASD)',
          'Roberto G. Villanueva (ORD)',
          'Carlos Eduardo Lim (FASD)'
        ]
      }
    ];

    let pendingDecisionEventId = null;

    const MONTH_NAMES = [
      'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
      'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
    ];
    const FULL_MONTH_NAMES = [
      'January', 'February', 'March', 'April', 'May', 'June',
      'July', 'August', 'September', 'October', 'November', 'December'
    ];

    // =========================================================================
    // 2. FORMATTING & BADGE STYLE HELPERS
    // =========================================================================
    function formatShortDate(dateStr) {
      if (!dateStr) return '';
      const [y, m, d] = dateStr.split('-').map(Number);
      return `${MONTH_NAMES[m - 1]} ${String(d).padStart(2, '0')}, ${y}`;
    }

    function formatLongDate(dateStr) {
      if (!dateStr) return '';
      const [y, m, d] = dateStr.split('-').map(Number);
      return `${FULL_MONTH_NAMES[m - 1]} ${d}, ${y}`;
    }

    function formatDisplayTime(timeStr) {
      if (!timeStr) return '';
      const [hStr, mStr] = timeStr.split(':');
      let hour = parseInt(hStr, 10);
      const ampm = hour >= 12 ? 'PM' : 'AM';
      hour = hour % 12 || 12;
      return `${String(hour).padStart(2, '0')}:${mStr} ${ampm}`;
    }

    function getTypeBadgeClass(type) {
      switch (type) {
        case 'Meeting':
          return 'bg-blue-50 text-[#0041A5] border-blue-200';
        case 'Training':
          return 'bg-emerald-50 text-emerald-800 border-emerald-200';
        case 'Seminar':
          return 'bg-indigo-50 text-indigo-800 border-indigo-200';
        case 'Conference':
          return 'bg-purple-50 text-purple-800 border-purple-200';
        case 'Official Business':
          return 'bg-amber-50 text-amber-900 border-amber-200';
        default:
          return 'bg-slate-100 text-slate-700 border-slate-200';
      }
    }

    function getStatusBadgeClass(status) {
      switch (status) {
        case 'Pending':
          return 'bg-amber-100/80 text-amber-800 border border-amber-200';
        case 'Approved':
          return 'bg-emerald-100/80 text-emerald-800 border border-emerald-200';
        case 'Rejected':
          return 'bg-rose-100/80 text-rose-800 border border-rose-200';
        case 'Cancelled':
          return 'bg-slate-200/80 text-slate-700 border border-slate-300';
        case 'Completed':
          return 'bg-blue-100/80 text-[#0B2A5B] border border-blue-200';
        default:
          return 'bg-slate-100 text-slate-700 border border-slate-200';
      }
    }

    // =========================================================================
    // 3. SUMMARY CARDS & FILTERING LOGIC
    // =========================================================================
    function updateSummaryCards() {
      const pending = approvalRequests.filter((r) => r.status === 'Pending').length;
      const approved = approvalRequests.filter((r) => r.status === 'Approved').length;
      const rejected = approvalRequests.filter((r) => r.status === 'Rejected').length;
      const total = approvalRequests.length;

      document.getElementById('kpiPendingCount').textContent = pending;
      document.getElementById('kpiApprovedCount').textContent = approved;
      document.getElementById('kpiRejectedCount').textContent = rejected;
      document.getElementById('kpiTotalCount').textContent = total;
    }

    function getFilteredApprovalRequests() {
      const searchVal = (document.getElementById('approvalSearchInput')?.value || '').toLowerCase().trim();
      const typeVal = document.getElementById('approvalTypeFilter')?.value || '';
      const statusVal = document.getElementById('approvalStatusFilter')?.value || '';
      const dateVal = document.getElementById('approvalDateFilter')?.value || '';

      return approvalRequests.filter((req) => {
        const matchesSearch =
          !searchVal ||
          req.title.toLowerCase().includes(searchVal) ||
          req.requestedBy.toLowerCase().includes(searchVal) ||
          req.division.toLowerCase().includes(searchVal);

        const matchesType = !typeVal || req.type === typeVal;
        const matchesStatus = !statusVal || req.status === statusVal;
        const matchesDate =
          !dateVal || (dateVal >= req.startDate && dateVal <= req.endDate);

        return matchesSearch && matchesType && matchesStatus && matchesDate;
      });
    }

    function applyApprovalFilters() {
      renderApprovalRequestsTable();
    }

    function resetApprovalFilters() {
      document.getElementById('approvalSearchInput').value = '';
      document.getElementById('approvalTypeFilter').value = '';
      document.getElementById('approvalStatusFilter').value = '';
      document.getElementById('approvalDateFilter').value = '';
      renderApprovalRequestsTable();
    }

    // =========================================================================
    // 4. APPROVAL REQUESTS TABLE RENDERER
    // =========================================================================
    function renderApprovalRequestsTable() {
      const tbody = document.getElementById('approvalRequestsTableBody');
      const countBadge = document.getElementById('tableResultCountBadge');

      const filtered = getFilteredApprovalRequests();
      countBadge.textContent = `${filtered.length} ${filtered.length === 1 ? 'request' : 'requests'}`;

      if (filtered.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="10" class="py-10 px-4 text-center">
              <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                <i data-lucide="calendar-search" class="w-5 h-5"></i>
              </div>
              <p class="text-xs font-bold text-[#1E293B]">No Matching Event Requests</p>
              <p class="text-[11px] text-[#64748B] mt-0.5">Adjust your search keywords or reset the active filters to view all requests.</p>
            </td>
          </tr>
        `;
        if (window.lucide) lucide.createIcons();
        return;
      }

      tbody.innerHTML = filtered
        .map((req) => {
          const isPending = req.status === 'Pending';
          const isSelfRequested = req.requestedBy === CURRENT_ADMIN_NAME;
          const dateLabel =
            req.startDate === req.endDate
              ? formatShortDate(req.startDate)
              : `${formatShortDate(req.startDate)} – ${formatShortDate(req.endDate)}`;
          const timeLabel = `${formatDisplayTime(req.startTime)} – ${formatDisplayTime(req.endTime)}`;

          // Strictly show Approve and Reject actions ONLY for Pending events (and not self-requested)
          const pendingActionButtons =
            isPending && !isSelfRequested
              ? `
                <button
                  type="button"
                  onclick="openApproveConfirmModal(${req.id})"
                  class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                  title="Approve Request"
                >
                  <i data-lucide="check" class="w-3 h-3"></i>
                  <span>Approve</span>
                </button>
                <button
                  type="button"
                  onclick="openRejectConfirmModal(${req.id})"
                  class="px-2.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                  title="Reject Request"
                >
                  <i data-lucide="x" class="w-3 h-3"></i>
                  <span>Reject</span>
                </button>
              `
              : '';

          return `
            <tr class="hover:bg-slate-50/70 transition align-middle">
              <!-- Event Title -->
              <td class="py-3.5 px-4 min-w-[210px] max-w-[260px]">
                <p class="font-semibold text-[#1E293B] leading-snug">${req.title}</p>
                ${req.memoRef ? `<span class="text-[10px] font-medium text-[#64748B]">Ref: ${req.memoRef}</span>` : ''}
              </td>

              <!-- Event Type -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold border ${getTypeBadgeClass(req.type)}">
                  ${req.type}
                </span>
              </td>

              <!-- Requested By -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <p class="font-medium text-[#1E293B]">${req.requestedBy}</p>
                <span class="text-[10px] font-semibold text-[#0041A5]">${req.division}</span>
              </td>

              <!-- Event Date -->
              <td class="py-3.5 px-4 text-[#475569] whitespace-nowrap">
                ${dateLabel}
              </td>

              <!-- Time -->
              <td class="py-3.5 px-4 text-[#475569] whitespace-nowrap">
                ${timeLabel}
              </td>

              <!-- Venue -->
              <td class="py-3.5 px-4 text-[#475569] min-w-[160px] max-w-[210px]">
                <span class="line-clamp-2" title="${req.venue}">${req.venue}</span>
              </td>

              <!-- Participants -->
              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-[#0B2A5B] text-[11px] font-semibold">
                  <i data-lucide="users" class="w-3 h-3 text-[#0041A5]"></i>
                  <span>${req.participants.length}</span>
                </span>
              </td>

              <!-- Date Submitted -->
              <td class="py-3.5 px-4 text-[#64748B] whitespace-nowrap">
                ${formatShortDate(req.dateSubmitted)}
              </td>

              <!-- Status -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold ${getStatusBadgeClass(req.status)}">
                  ${req.status}
                </span>
              </td>

              <!-- Actions -->
              <td class="py-3.5 px-4 text-right whitespace-nowrap">
                <div class="inline-flex items-center justify-end gap-1.5">
                  <button
                    type="button"
                    onclick="openApprovalDetailsModal(${req.id})"
                    class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#0B2A5B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                    title="View Full Details"
                  >
                    <i data-lucide="eye" class="w-3 h-3 text-[#0041A5]"></i>
                    <span>View Details</span>
                  </button>
                  ${pendingActionButtons}
                </div>
              </td>
            </tr>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    // =========================================================================
    // 5. VIEW DETAILS MODAL (READ-ONLY GOVERNANCE INSPECTION)
    // =========================================================================
    function openApprovalDetailsModal(requestId) {
      const req = approvalRequests.find((item) => item.id === Number(requestId));
      if (!req) return;

      document.getElementById('approval-detail-title').textContent = req.title;

      const typeBadge = document.getElementById('detailTypeBadge');
      typeBadge.textContent = req.type;
      typeBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold border ${getTypeBadgeClass(req.type)}`;

      const statusBadge = document.getElementById('detailStatusBadge');
      statusBadge.textContent = req.status;
      statusBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold ${getStatusBadgeClass(req.status)}`;

      document.getElementById('detailDescriptionText').textContent = req.description;
      document.getElementById('detailRequestedByText').textContent = req.requestedBy;
      document.getElementById('detailRequestDivisionText').textContent = `Division / Unit: ${req.division}`;
      document.getElementById('detailDateSubmittedText').textContent = formatLongDate(req.dateSubmitted);
      document.getElementById('detailStatusInlineText').textContent = req.status;

      const scheduleStr =
        req.startDate === req.endDate
          ? `${formatLongDate(req.startDate)} • ${formatDisplayTime(req.startTime)} – ${formatDisplayTime(req.endTime)}`
          : `${formatLongDate(req.startDate)} (${formatDisplayTime(req.startTime)}) to ${formatLongDate(req.endDate)} (${formatDisplayTime(req.endTime)})`;

      document.getElementById('detailScheduleText').textContent = scheduleStr;
      document.getElementById('detailVenueText').textContent = req.venue;
      document.getElementById('detailMemoRefText').textContent = req.memoRef || 'None specified';
      document.getElementById('detailMemoFileText').textContent = req.memoFile || 'No memorandum file attached';

      // Rejection reason box
      const rejectionBox = document.getElementById('detailRejectionBox');
      if (req.status === 'Rejected' && req.rejectionReason) {
        rejectionBox.classList.remove('hidden');
        document.getElementById('detailRejectionReasonText').textContent = req.rejectionReason;
      } else {
        rejectionBox.classList.add('hidden');
      }

      // Participants
      document.getElementById('detailParticipantCountText').textContent = `${req.participants.length} personnel`;
      document.getElementById('detailParticipantsList').innerHTML = req.participants
        .map(
          (person) => `
          <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-white text-[#1E293B] border border-slate-200 shadow-2xs">
            <span class="w-1.5 h-1.5 rounded-full bg-[#0041A5]"></span>
            <span>${person}</span>
          </span>
        `
        )
        .join('');

      // Show Approve/Reject inside Details Modal ONLY if Pending (and not self-requested)
      const pendingActionsEl = document.getElementById('detailModalPendingActions');
      const isActionable = req.status === 'Pending' && req.requestedBy !== CURRENT_ADMIN_NAME;
      if (isActionable) {
        pendingActionsEl.classList.remove('hidden');
        document.getElementById('detailModalApproveBtn').onclick = () => {
          closeApprovalDetailsModal();
          openApproveConfirmModal(req.id);
        };
        document.getElementById('detailModalRejectBtn').onclick = () => {
          closeApprovalDetailsModal();
          openRejectConfirmModal(req.id);
        };
      } else {
        pendingActionsEl.classList.add('hidden');
      }

      const modal = document.getElementById('approvalDetailsModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
    }

    function closeApprovalDetailsModal() {
      document.getElementById('approvalDetailsModal')?.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    // =========================================================================
    // 6. APPROVE CONFIRMATION MODAL & FRONTEND SIMULATION
    // =========================================================================
    function openApproveConfirmModal(requestId) {
      const req = approvalRequests.find((item) => item.id === Number(requestId));
      if (!req || req.status !== 'Pending' || req.requestedBy === CURRENT_ADMIN_NAME) return;

      pendingDecisionEventId = req.id;
      document.getElementById('approveTargetTitle').textContent = req.title;
      document.getElementById('approveTargetMeta').textContent = `Requested by ${req.requestedBy} (${req.division}) • ${formatLongDate(req.startDate)}`;

      const modal = document.getElementById('approveConfirmModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
    }

    function closeApproveConfirmModal() {
      document.getElementById('approveConfirmModal')?.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      pendingDecisionEventId = null;
    }

    function confirmApproveEvent() {
      if (!pendingDecisionEventId) return;
      const req = approvalRequests.find((item) => item.id === pendingDecisionEventId);
      if (!req || req.status !== 'Pending') return;

      req.status = 'Approved';
      req.rejectionReason = '';

      const approvedTitle = req.title;
      closeApproveConfirmModal();
      updateSummaryCards();
      applyApprovalFilters();
      showApprovalToast(`Frontend simulation: "${approvedTitle}" has been marked as Approved.`);
    }

    // =========================================================================
    // 7. REJECT CONFIRMATION MODAL (WITH REQUIRED REASON) & SIMULATION
    // =========================================================================
    function openRejectConfirmModal(requestId) {
      const req = approvalRequests.find((item) => item.id === Number(requestId));
      if (!req || req.status !== 'Pending' || req.requestedBy === CURRENT_ADMIN_NAME) return;

      pendingDecisionEventId = req.id;
      document.getElementById('rejectTargetTitle').textContent = req.title;
      document.getElementById('rejectTargetMeta').textContent = `Requested by ${req.requestedBy} (${req.division}) • ${formatLongDate(req.startDate)}`;

      const reasonInput = document.getElementById('rejectionReasonInput');
      const reasonError = document.getElementById('rejectionReasonError');
      reasonInput.value = '';
      reasonError.classList.add('hidden');

      const modal = document.getElementById('rejectConfirmModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
      setTimeout(() => reasonInput.focus(), 50);
    }

    function closeRejectConfirmModal() {
      document.getElementById('rejectConfirmModal')?.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      pendingDecisionEventId = null;
    }

    function confirmRejectEvent(event) {
      event.preventDefault();
      if (!pendingDecisionEventId) return;

      const reasonInput = document.getElementById('rejectionReasonInput');
      const reasonError = document.getElementById('rejectionReasonError');
      const reasonText = (reasonInput.value || '').trim();

      if (!reasonText) {
        reasonError.classList.remove('hidden');
        reasonInput.focus();
        return;
      }

      reasonError.classList.add('hidden');

      const req = approvalRequests.find((item) => item.id === pendingDecisionEventId);
      if (!req || req.status !== 'Pending') return;

      req.status = 'Rejected';
      req.rejectionReason = reasonText;

      const rejectedTitle = req.title;
      closeRejectConfirmModal();
      updateSummaryCards();
      applyApprovalFilters();
      showApprovalToast(`Frontend simulation: "${rejectedTitle}" has been marked as Rejected.`);
    }

    // =========================================================================
    // 8. TOAST NOTIFICATION & KEYBOARD LISTENERS
    // =========================================================================
    function showApprovalToast(message) {
      const banner = document.getElementById('approvalToastBanner');
      const msgEl = document.getElementById('approvalToastMessage');
      if (!banner || !msgEl) return;
      msgEl.textContent = message;
      banner.classList.remove('hidden');
      if (window.lucide) lucide.createIcons();
    }

    function hideApprovalToast() {
      document.getElementById('approvalToastBanner')?.classList.add('hidden');
    }

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeApprovalDetailsModal();
        closeApproveConfirmModal();
        closeRejectConfirmModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      updateSummaryCards();
      applyApprovalFilters();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endpush