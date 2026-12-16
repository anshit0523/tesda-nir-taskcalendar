@extends('layouts.main')

@section('title', 'Regional Director Dashboard')
@section('breadcrumb', 'Dashboard')
@section('page_title', 'Regional Director Dashboard')

@section('content')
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

    @media (prefers-reduced-motion: reduce) {
      .rd-reveal,
      .rd-bar-fill {
        transition: none !important;
        animation: none !important;
      }
    }
  </style>

  <!-- ===================================================================== -->
  <!-- 1. DASHBOARD HEADER                                                   -->
  <!-- ===================================================================== -->
  

  <!-- ===================================================================== -->
  <!-- 2. SUMMARY CARDS (4 COMPACT CARDS)                                    -->
  <!-- ===================================================================== -->
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <!-- Total Personnel -->
    <div class="rd-reveal bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0041A5] p-4 shadow-xs">
      <div class="flex items-start justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Total Personnel</p>
          <p class="rd-counter text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums" data-target="68">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">ORD, ROD &amp; FASD regional staff</p>
        </div>
        <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
          <i data-lucide="users" class="w-4 h-4"></i>
        </div>
      </div>
      <div class="mt-3 pt-2.5 border-t border-slate-100">
        <div class="flex items-center justify-between text-[11px] text-[#64748B] mb-1">
          <span>On-duty attendance today</span>
          <span class="font-semibold text-[#0041A5] tabular-nums">91%</span>
        </div>
        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
          <div class="rd-bar-fill h-full bg-[#0041A5] rounded-full transition-all duration-700" style="width: 0%" data-width="91%"></div>
        </div>
      </div>
    </div>

    <!-- Pending Leave Requests -->
    <div class="rd-reveal bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] p-4 shadow-xs">
      <div class="flex items-start justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Pending Leave Requests</p>
          <p class="rd-counter text-2xl font-bold text-amber-600 mt-1 tabular-nums" data-target="5">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">Awaiting director action</p>
        </div>
        <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
          <i data-lucide="file-clock" class="w-4 h-4"></i>
        </div>
      </div>
      <div class="mt-3 pt-2.5 border-t border-slate-100">
        <div class="flex items-center justify-between text-[11px] text-[#64748B] mb-1">
          <span>Priority review queue</span>
          <span class="font-semibold text-amber-700 tabular-nums">2 urgent</span>
        </div>
        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
          <div class="rd-bar-fill h-full bg-[#F59E0B] rounded-full transition-all duration-700" style="width: 0%" data-width="40%"></div>
        </div>
      </div>
    </div>

    <!-- Ongoing Tasks -->
    <div class="rd-reveal bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0B2A5B] p-4 shadow-xs">
      <div class="flex items-start justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Ongoing Tasks</p>
          <p class="rd-counter text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums" data-target="14">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">Active division deliverables</p>
        </div>
        <div class="w-9 h-9 rounded-lg bg-slate-100 text-[#0B2A5B] flex items-center justify-center shrink-0">
          <i data-lucide="list-checks" class="w-4 h-4"></i>
        </div>
      </div>
      <div class="mt-3 pt-2.5 border-t border-slate-100">
        <div class="flex items-center justify-between text-[11px] text-[#64748B] mb-1">
          <span>Milestone completion</span>
          <span class="font-semibold text-[#0B2A5B] tabular-nums">68%</span>
        </div>
        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
          <div class="rd-bar-fill h-full bg-[#0B2A5B] rounded-full transition-all duration-700" style="width: 0%" data-width="68%"></div>
        </div>
      </div>
    </div>

    <!-- Upcoming Events -->
    <div class="rd-reveal bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0041A5] p-4 shadow-xs">
      <div class="flex items-start justify-between gap-3">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Upcoming Events</p>
          <p class="rd-counter text-2xl font-bold text-[#0041A5] mt-1 tabular-nums" data-target="6">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">Scheduled regional activities</p>
        </div>
        <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
          <i data-lucide="calendar-days" class="w-4 h-4"></i>
        </div>
      </div>
      <div class="mt-3 pt-2.5 border-t border-slate-100">
        <div class="flex items-center justify-between text-[11px] text-[#64748B] mb-1">
          <span>Confirmed venues</span>
          <span class="font-semibold text-[#0041A5] tabular-nums">5 of 6</span>
        </div>
        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
          <div class="rd-bar-fill h-full bg-[#0041A5] rounded-full transition-all duration-700" style="width: 0%" data-width="83%"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 3. MAIN DASHBOARD CONTENT                                             -->
  <!-- ===================================================================== -->
  <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
    <!-- Left Column (7 cols): A. Task Overview & B. Pending Leave Requests -->
    <div class="xl:col-span-7 space-y-5">
      <!-- A. Task Overview -->
      <div class="rd-reveal bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="clipboard-check" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Task Overview</h2>
          </div>
          <span class="text-[11px] text-[#64748B]">Regional monitoring</span>
        </div>

        <div class="overflow-x-auto table-scroll">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                <th class="py-2.5 px-4">Task Title</th>
                <th class="py-2.5 px-4">Assigned Personnel</th>
                <th class="py-2.5 px-4">Due Date</th>
                <th class="py-2.5 px-4">Priority</th>
                <th class="py-2.5 px-4">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3 px-4 font-semibold text-[#1E293B]">Q4 Obligation &amp; Cash Disbursement Summary</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Clarissa M. Mendoza</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Dec 18, 2026</td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">High</span>
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200">In Progress</span>
                </td>
              </tr>
              <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3 px-4 font-semibold text-[#1E293B]">Negros Oriental TVI Scholarship Billing Validation</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Juan Miguel Dela Cruz</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Dec 19, 2026</td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">High</span>
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Pending Review</span>
                </td>
              </tr>
              <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3 px-4 font-semibold text-[#1E293B]">ISO 9001:2015 Internal Quality Audit Consolidated Report</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Engr. Maria Lourdes Santos</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Dec 21, 2026</td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Medium</span>
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200">In Progress</span>
                </td>
              </tr>
              <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3 px-4 font-semibold text-[#1E293B]">Year-End ICT &amp; Property Inventory Reconciliation</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Ana Patricia Reyes</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Dec 28, 2026</td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">Low</span>
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">On Track</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- B. Pending Leave Requests -->
      <div class="rd-reveal bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="calendar-off" class="w-4 h-4 text-[#F59E0B]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Pending Leave Requests</h2>
          </div>
          <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">5 Pending</span>
        </div>

        <div class="overflow-x-auto table-scroll">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
                <th class="py-2.5 px-4">Employee Name</th>
                <th class="py-2.5 px-4">Leave Type</th>
                <th class="py-2.5 px-4">Date Filed</th>
                <th class="py-2.5 px-4">Status</th>
                <th class="py-2.5 px-4 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">Roberto G. Villanueva</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Vacation Leave (3 days)</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Dec 14, 2026</td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">Pending</span>
                </td>
                <td class="py-3 px-4 text-right whitespace-nowrap">
                  <button
                    type="button"
                    onclick="openLeaveDetailModal('Roberto G. Villanueva', 'Office of the Regional Director (ORD)', 'Vacation Leave', 'Dec 14, 2026', 'Dec 16 – Dec 18, 2026 (3 working days)', 'Pending', 'Year-end family travel to Cebu; division coverage endorsed.')"
                    class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0041A5] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                  >
                    <i data-lucide="eye" class="w-3 h-3"></i>
                    <span>View Details</span>
                  </button>
                </td>
              </tr>
              <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">Rowena S. Magbanua</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Special Privilege Leave (2 days)</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Dec 15, 2026</td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">Pending</span>
                </td>
                <td class="py-3 px-4 text-right whitespace-nowrap">
                  <button
                    type="button"
                    onclick="openLeaveDetailModal('Rowena S. Magbanua', 'Regulatory and Operations Division (ROD)', 'Special Privilege Leave', 'Dec 15, 2026', 'Dec 23 – Dec 24, 2026 (2 working days)', 'Pending', 'Holiday observance in Negros Occidental; assessment schedules cleared.')"
                    class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0041A5] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                  >
                    <i data-lucide="eye" class="w-3 h-3"></i>
                    <span>View Details</span>
                  </button>
                </td>
              </tr>
              <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">Carlos Eduardo Lim</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Sick Leave (1 day)</td>
                <td class="py-3 px-4 text-[#475569] whitespace-nowrap">Dec 16, 2026</td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">Pending</span>
                </td>
                <td class="py-3 px-4 text-right whitespace-nowrap">
                  <button
                    type="button"
                    onclick="openLeaveDetailModal('Carlos Eduardo Lim', 'Financial and Administrative Services Division (FASD)', 'Sick Leave', 'Dec 16, 2026', 'Dec 16, 2026 (1 working day)', 'Pending', 'Medical checkup and rest advised; accounting vouchers routed to officer-in-charge.')"
                    class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0041A5] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                  >
                    <i data-lucide="eye" class="w-3 h-3"></i>
                    <span>View Details</span>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Right Column (5 cols): C. Upcoming Calendar Events & D. Recent Notifications -->
    <div class="xl:col-span-5 space-y-5">
      <!-- C. Upcoming Calendar Events -->
      <div class="rd-reveal bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="calendar" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Upcoming Calendar Events</h2>
          </div>
          <span class="text-[11px] text-[#64748B]">Next 7 days</span>
        </div>

        <div class="divide-y divide-slate-100">
          <div class="p-3.5 hover:bg-slate-50/80 transition">
            <div class="flex items-start justify-between gap-2">
              <p class="text-xs font-bold text-[#1E293B]">ISO 9001:2015 Year-End Internal Quality Audit</p>
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">Approved</span>
            </div>
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-[#64748B] mt-1.5">
              <span class="inline-flex items-center gap-1">
                <i data-lucide="clock" class="w-3 h-3 text-[#0041A5]"></i>
                <span>Dec 17, 2026 • 08:30 AM – 05:00 PM</span>
              </span>
              <span class="inline-flex items-center gap-1">
                <i data-lucide="map-pin" class="w-3 h-3 text-[#0041A5]"></i>
                <span>TESDA NIR Regional Office, Dumaguete City</span>
              </span>
            </div>
          </div>

          <div class="p-3.5 hover:bg-slate-50/80 transition">
            <div class="flex items-start justify-between gap-2">
              <p class="text-xs font-bold text-[#1E293B]">Q4 Financial &amp; Budget Utilization Review</p>
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800 shrink-0">Pending Clearance</span>
            </div>
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-[#64748B] mt-1.5">
              <span class="inline-flex items-center gap-1">
                <i data-lucide="clock" class="w-3 h-3 text-[#0041A5]"></i>
                <span>Dec 18, 2026 • 10:00 AM – 12:00 PM</span>
              </span>
              <span class="inline-flex items-center gap-1">
                <i data-lucide="map-pin" class="w-3 h-3 text-[#0041A5]"></i>
                <span>FASD Conference Room, TESDA NIR</span>
              </span>
            </div>
          </div>

          <div class="p-3.5 hover:bg-slate-50/80 transition">
            <div class="flex items-start justify-between gap-2">
              <p class="text-xs font-bold text-[#1E293B]">Negros Oriental TVET Provincial Focal Sync</p>
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200 shrink-0">Scheduled</span>
            </div>
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-[#64748B] mt-1.5">
              <span class="inline-flex items-center gap-1">
                <i data-lucide="clock" class="w-3 h-3 text-[#0041A5]"></i>
                <span>Dec 21, 2026 • 09:00 AM – 03:00 PM</span>
              </span>
              <span class="inline-flex items-center gap-1">
                <i data-lucide="map-pin" class="w-3 h-3 text-[#0041A5]"></i>
                <span>Negros Oriental Provincial Office</span>
              </span>
            </div>
          </div>

          <div class="p-3.5 hover:bg-slate-50/80 transition">
            <div class="flex items-start justify-between gap-2">
              <p class="text-xs font-bold text-[#1E293B]">Competency Assessors Calibration Workshop</p>
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">Approved</span>
            </div>
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-[#64748B] mt-1.5">
              <span class="inline-flex items-center gap-1">
                <i data-lucide="clock" class="w-3 h-3 text-[#0041A5]"></i>
                <span>Dec 22, 2026 • 08:30 AM – 05:00 PM</span>
              </span>
              <span class="inline-flex items-center gap-1">
                <i data-lucide="map-pin" class="w-3 h-3 text-[#0041A5]"></i>
                <span>NORSU-TESDA Regional Assessment Hall</span>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- D. Recent Notifications -->
      <div class="rd-reveal bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="bell" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Recent Notifications</h2>
          </div>
          <button
            type="button"
            onclick="markAllRdNotificationsRead()"
            class="text-[11px] font-semibold text-[#0041A5] hover:text-[#0B2A5B] transition cursor-pointer"
          >
            Mark all read
          </button>
        </div>

        <div id="rdNotificationsList" class="divide-y divide-slate-100">
          <div onclick="toggleRdNotificationRead(this)" data-unread="true" class="rd-notif-item p-3.5 bg-blue-50/35 hover:bg-slate-50 transition cursor-pointer flex items-start gap-3">
            <span class="rd-unread-dot w-2 h-2 rounded-full bg-[#0041A5] mt-1.5 shrink-0" title="Unread"></span>
            <div class="min-w-0 flex-1">
              <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-bold text-[#1E293B] truncate">New Sick Leave Filed by C. Lim</p>
                <span class="text-[10px] text-[#64748B] whitespace-nowrap">Dec 16, 2026</span>
              </div>
              <p class="text-[11px] text-[#64748B] mt-0.5 leading-relaxed">
                FASD submitted a 1-day sick leave request effective today with coverage assigned.
              </p>
            </div>
          </div>

          <div onclick="toggleRdNotificationRead(this)" data-unread="true" class="rd-notif-item p-3.5 bg-blue-50/35 hover:bg-slate-50 transition cursor-pointer flex items-start gap-3">
            <span class="rd-unread-dot w-2 h-2 rounded-full bg-[#0041A5] mt-1.5 shrink-0" title="Unread"></span>
            <div class="min-w-0 flex-1">
              <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-bold text-[#1E293B] truncate">Daily Attendance Summary Ready</p>
                <span class="text-[10px] text-[#64748B] whitespace-nowrap">Dec 16, 2026</span>
              </div>
              <p class="text-[11px] text-[#64748B] mt-0.5 leading-relaxed">
                62 of 68 regional personnel logged in; 2 late arrivals and 4 approved leaves recorded.
              </p>
            </div>
          </div>

          <div onclick="toggleRdNotificationRead(this)" data-unread="false" class="rd-notif-item p-3.5 bg-white hover:bg-slate-50 transition cursor-pointer flex items-start gap-3">
            <span class="rd-unread-dot w-2 h-2 rounded-full bg-slate-300 mt-1.5 shrink-0" title="Read"></span>
            <div class="min-w-0 flex-1">
              <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-semibold text-[#475569] truncate">IQA Audit Schedule Confirmed</p>
                <span class="text-[10px] text-[#64748B] whitespace-nowrap">Dec 15, 2026</span>
              </div>
              <p class="text-[11px] text-[#64748B] mt-0.5 leading-relaxed">
                All division process owners confirmed readiness for the December 17 internal audit.
              </p>
            </div>
          </div>

          <div onclick="toggleRdNotificationRead(this)" data-unread="false" class="rd-notif-item p-3.5 bg-white hover:bg-slate-50 transition cursor-pointer flex items-start gap-3">
            <span class="rd-unread-dot w-2 h-2 rounded-full bg-slate-300 mt-1.5 shrink-0" title="Read"></span>
            <div class="min-w-0 flex-1">
              <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-semibold text-[#475569] truncate">Scholarship Billing Task Updated</p>
                <span class="text-[10px] text-[#64748B] whitespace-nowrap">Dec 14, 2026</span>
              </div>
              <p class="text-[11px] text-[#64748B] mt-0.5 leading-relaxed">
                ROD uploaded initial validation sheets for Negros Oriental training providers.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 4. LEAVE REQUEST DETAILS MODAL (VIEW ONLY)                            -->
  <!-- ===================================================================== -->
  <div id="rdLeaveModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rd-leave-modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeLeaveDetailModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
      <div class="relative w-full max-w-md rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
          <h3 id="rd-leave-modal-title" class="text-sm font-bold text-[#0B2A5B]">Leave Request Details</h3>
          <button type="button" onclick="closeLeaveDetailModal()" class="p-1 rounded-md text-slate-400 hover:text-slate-600 cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-3 text-xs">
          <div>
            <p class="text-[11px] text-[#64748B]">Employee Name</p>
            <p id="rdLeaveEmployee" class="font-bold text-[#1E293B] mt-0.5"></p>
            <p id="rdLeaveDivision" class="text-[11px] text-[#64748B]"></p>
          </div>

          <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Leave Type</p>
              <p id="rdLeaveType" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Date Filed</p>
              <p id="rdLeaveFiled" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Inclusive Period</p>
              <p id="rdLeaveDates" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Status</p>
              <p id="rdLeaveStatus" class="font-semibold text-amber-700 mt-0.5"></p>
            </div>
          </div>

          <div class="pt-2 border-t border-slate-100">
            <p class="text-[11px] text-[#64748B]">Notes / Coverage Summary</p>
            <p id="rdLeaveNotes" class="text-[#1E293B] mt-0.5 leading-relaxed"></p>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
          <button
            type="button"
            onclick="closeLeaveDetailModal()"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
    function openLeaveDetailModal(employee, division, type, filed, dates, status, notes) {
      document.getElementById('rdLeaveEmployee').textContent = employee;
      document.getElementById('rdLeaveDivision').textContent = division;
      document.getElementById('rdLeaveType').textContent = type;
      document.getElementById('rdLeaveFiled').textContent = filed;
      document.getElementById('rdLeaveDates').textContent = dates;
      document.getElementById('rdLeaveStatus').textContent = status;
      document.getElementById('rdLeaveNotes').textContent = notes;

      const modal = document.getElementById('rdLeaveModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
    }

    function closeLeaveDetailModal() {
      const modal = document.getElementById('rdLeaveModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    function setRdNotificationReadState(item, isRead) {
      const dot = item.querySelector('.rd-unread-dot');
      const title = item.querySelector('p.text-xs');
      item.dataset.unread = isRead ? 'false' : 'true';

      if (isRead) {
        item.classList.remove('bg-blue-50/35');
        item.classList.add('bg-white');
        if (dot) {
          dot.classList.remove('bg-[#0041A5]');
          dot.classList.add('bg-slate-300');
          dot.title = 'Read';
        }
        if (title) {
          title.classList.remove('font-bold', 'text-[#1E293B]');
          title.classList.add('font-semibold', 'text-[#475569]');
        }
      } else {
        item.classList.remove('bg-white');
        item.classList.add('bg-blue-50/35');
        if (dot) {
          dot.classList.remove('bg-slate-300');
          dot.classList.add('bg-[#0041A5]');
          dot.title = 'Unread';
        }
        if (title) {
          title.classList.remove('font-semibold', 'text-[#475569]');
          title.classList.add('font-bold', 'text-[#1E293B]');
        }
      }
    }

    function toggleRdNotificationRead(item) {
      const isCurrentlyUnread = item.dataset.unread === 'true';
      setRdNotificationReadState(item, isCurrentlyUnread);
    }

    function markAllRdNotificationsRead() {
      document.querySelectorAll('.rd-notif-item').forEach((item) => {
        setRdNotificationReadState(item, true);
      });
    }

    function animateRdCountersAndBars() {
      const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      document.querySelectorAll('.rd-counter').forEach((el) => {
        const target = parseInt(el.dataset.target || '0', 10);
        if (prefersReduced) {
          el.textContent = String(target);
          return;
        }
        const duration = 600;
        const start = performance.now();

        function step(now) {
          const progress = Math.min((now - start) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          el.textContent = String(Math.round(eased * target));
          if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });

      document.querySelectorAll('.rd-bar-fill').forEach((bar) => {
        const width = bar.dataset.width || '0%';
        requestAnimationFrame(() => {
          bar.style.width = width;
        });
      });
    }

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeLeaveDetailModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      const reveals = document.querySelectorAll('.rd-reveal');

      if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
          (entries) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100');
                observer.unobserve(entry.target);
              }
            });
          },
          { threshold: 0.08 }
        );
        reveals.forEach((el) => observer.observe(el));
      }

      animateRdCountersAndBars();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection