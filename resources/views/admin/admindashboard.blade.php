@extends('layouts.main')

@section('title', 'Administrator Dashboard')
@section('breadcrumb', 'Dashboard')
@section('page_title', 'Executive Overview Dashboard')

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
  </style>
@endpush

@section('content')
  <!-- Independent Scrollable Content Container (Keeps Sidebar Steady) -->
  <div class="h-[calc(100vh-5.5rem)] overflow-y-auto pr-1.5 content-scroll">
    <!-- Page Header Action Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
      <div>
        <p class="text-xs text-[#64748B]">
          Regional Office operational summary across <span class="font-semibold text-[#1E293B]">ORD</span>, <span class="font-semibold text-[#1E293B]">ROD</span>, and <span class="font-semibold text-[#1E293B]">FASD</span> as of {{ now()->format('F d, Y') }}.
        </p>
      </div>
      <div class="flex flex-wrap items-center gap-2.5">
        <button type="button" onclick="openAddPersonnelModal()" class="px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-50 hover:border-slate-400 text-[#1E293B] text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer">
          <i data-lucide="user-plus" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          <span>Add Personnel</span>
        </button>
        <button type="button" onclick="openCreateTaskModal()" class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer">
          <i data-lucide="plus" class="w-3.5 h-3.5"></i>
          <span>Create Task</span>
        </button>
      </div>
    </div>

    <!-- 5 Key Operational Statistic Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mt-5">
      <div class="bg-white p-4 rounded-lg border border-slate-200 hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Total Personnel</p>
          <p class="text-2xl font-bold text-[#0B2A5B] mt-1">64</p>
          <p class="text-[11px] text-[#64748B] mt-1">Regional Office Roster</p>
        </div>
        <div class="p-2.5 rounded-lg bg-blue-50 text-[#0041A5]"><i data-lucide="users" class="w-4 h-4"></i></div>
      </div>

      <div class="bg-white p-4 rounded-lg border border-slate-200 hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Active Accounts</p>
          <p class="text-2xl font-bold text-[#0041A5] mt-1">61</p>
          <p class="text-[11px] text-emerald-700 font-medium mt-1">3 Inactive / On Leave</p>
        </div>
        <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-700"><i data-lucide="user-check" class="w-4 h-4"></i></div>
      </div>

      <div class="bg-white p-4 rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Pending Event Approvals</p>
          <p class="text-2xl font-bold text-amber-600 mt-1">3</p>
          <a href="{{ route('admin.calendar.approvals') }}" class="text-[11px] text-[#0041A5] font-semibold hover:underline mt-1 inline-flex items-center gap-1">
            <span>Review Queue</span>
            <i data-lucide="arrow-right" class="w-3 h-3"></i>
          </a>
        </div>
        <div class="p-2.5 rounded-lg bg-amber-50 text-amber-600"><i data-lucide="clock" class="w-4 h-4"></i></div>
      </div>

      <div class="bg-white p-4 rounded-lg border border-slate-200 hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Active Tasks</p>
          <p class="text-2xl font-bold text-[#1E293B] mt-1">29</p>
          <p class="text-[11px] text-[#64748B] mt-1">18 In Progress • 11 Pending</p>
        </div>
        <div class="p-2.5 rounded-lg bg-slate-100 text-[#0B2A5B]"><i data-lucide="list-todo" class="w-4 h-4"></i></div>
      </div>

      <div class="bg-white p-4 rounded-lg border border-slate-200 hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Completed Tasks</p>
          <p class="text-2xl font-bold text-emerald-700 mt-1">142</p>
          <p class="text-[11px] text-[#64748B] mt-1">Q4 2026 Accomplishments</p>
        </div>
        <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-700"><i data-lucide="check-circle-2" class="w-4 h-4"></i></div>
      </div>
    </div>

    <!-- Middle Analytical Row: Office Tasks (Left) & Personnel Distribution (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-6">
      <!-- Left Side: Office Tasks Table -->
      <div class="lg:col-span-7 bg-white rounded-lg border border-slate-200 overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
          <h2 class="text-sm font-bold text-[#0B2A5B]">My Office Tasks</h2>
          <a href="{{ route('admin.tasks.index') }}" class="text-xs font-semibold text-[#0041A5] hover:underline inline-flex items-center gap-1">
            <span>View All Tasks</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>

        <div class="overflow-x-auto flex-1">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50/80 border-b border-slate-200 text-[#64748B] font-semibold">
                <th class="py-3 px-4">Task Title</th>
                <th class="py-3 px-4">Assigned Staff</th>
                <th class="py-3 px-4">Deadline</th>
                <th class="py-3 px-4">Priority</th>
                <th class="py-3 px-4">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <!-- Row 1 -->
              <tr class="hover:bg-slate-50/70 transition">
                <td class="py-3.5 px-4 font-semibold text-[#1E293B] leading-snug">
                  Consolidate Provincial Accomplishment Reports
                </td>
                <td class="py-3.5 px-4 text-[#475569]">
                  Juan Dela Cruz
                </td>
                <td class="py-3.5 px-4 text-[#475569] whitespace-nowrap">
                  Nov 15, 2026
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-100">
                    High
                  </span>
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100/80 text-amber-800">
                    In Progress
                  </span>
                </td>
              </tr>

              <!-- Row 2 -->
              <tr class="hover:bg-slate-50/70 transition">
                <td class="py-3.5 px-4 font-semibold text-[#1E293B] leading-snug">
                  Prepare RMC Briefing Presentation Deck
                </td>
                <td class="py-3.5 px-4 text-[#475569]">
                  Engr. Maria Santos
                </td>
                <td class="py-3.5 px-4 text-[#475569] whitespace-nowrap">
                  Nov 14, 2026
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                    Medium
                  </span>
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100/80 text-emerald-800">
                    Completed
                  </span>
                </td>
              </tr>

              <!-- Row 3 -->
              <tr class="hover:bg-slate-50/70 transition">
                <td class="py-3.5 px-4 font-semibold text-[#1E293B] leading-snug">
                  Submit Quarterly Office Supplies Inventory
                </td>
                <td class="py-3.5 px-4 text-[#475569]">
                  Ana Reyes
                </td>
                <td class="py-3.5 px-4 font-semibold text-rose-600 whitespace-nowrap">
                  Nov 10, 2026
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-100">
                    Urgent
                  </span>
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100/80 text-rose-800">
                    Overdue
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Right Side: Personnel Distribution by Employment Type -->
      <div class="lg:col-span-5 bg-white rounded-lg border border-slate-200 p-5 space-y-5 flex flex-col justify-between">
        <div class="flex items-start justify-between border-b border-slate-100 pb-3">
          <div>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Personnel Distribution by Employment Type</h2>
            <p class="text-[11px] text-[#64748B] mt-0.5">Breakdown of authorized TESDA NIR Regional Office plantilla and contract staff</p>
          </div>
          <a href="{{ route('admin.personnel.index') }}" class="text-xs font-semibold text-[#0041A5] hover:underline shrink-0 ml-2">Directory</a>
        </div>

        <div class="space-y-5 text-xs my-auto">
          <div>
            <div class="flex justify-between font-semibold mb-1.5">
              <span class="text-[#1E293B]">Regular / Plantilla Personnel</span>
              <span class="text-[#0B2A5B]">38 <span class="text-[#64748B] font-normal">(59.4%)</span></span>
            </div>
            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
              <div class="bg-[#0041A5] h-full rounded-full w-[59.4%]"></div>
            </div>
          </div>

          <div>
            <div class="flex justify-between font-semibold mb-1.5">
              <span class="text-[#1E293B]">Job Order (J.O.) / Contract of Service</span>
              <span class="text-[#0B2A5B]">22 <span class="text-[#64748B] font-normal">(34.4%)</span></span>
            </div>
            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
              <div class="bg-[#F59E0B] h-full rounded-full w-[34.4%]"></div>
            </div>
          </div>

          <div>
            <div class="flex justify-between font-semibold mb-1.5">
              <span class="text-[#1E293B]">Detailed / Casual Personnel</span>
              <span class="text-[#0B2A5B]">4 <span class="text-[#64748B] font-normal">(6.2%)</span></span>
            </div>
            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
              <div class="bg-[#0B2A5B] h-full rounded-full w-[6.2%]"></div>
            </div>
          </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-[#64748B]">
          <span>Total Authorized Roster</span>
          <span class="font-bold text-[#0B2A5B]">64 Personnel</span>
        </div>
      </div>
    </div>

    <!-- Bottom Row: Pending Requests, Upcoming Calendar Events & Recent System Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6 mb-4">
      <!-- Pending Event Requests -->
      <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
          <h2 class="text-sm font-bold text-[#0B2A5B]">Pending Event Requests</h2>
          <a href="{{ route('admin.calendar.approvals') }}" class="text-xs font-semibold text-[#0041A5] hover:underline">Manage</a>
        </div>
        <div class="divide-y divide-slate-100 text-xs">
          <div class="p-4 space-y-1.5 hover:bg-slate-50/70 transition">
            <div class="flex items-center justify-between">
              <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-[10px] font-bold">Pending Clearance</span>
              <span class="text-[11px] text-[#64748B]">Dec 18, 2026</span>
            </div>
            <p class="font-bold text-[#1E293B]">Q4 Financial & Budget Utilization Review</p>
            <p class="text-[#64748B]">Requested by: Clarissa M. Mendoza (FASD)</p>
          </div>
          <div class="p-4 space-y-1.5 hover:bg-slate-50/70 transition">
            <div class="flex items-center justify-between">
              <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-[10px] font-bold">Pending Clearance</span>
              <span class="text-[11px] text-[#64748B]">Dec 21, 2026</span>
            </div>
            <p class="font-bold text-[#1E293B]">Negros Oriental TVET Provincial Focal Sync</p>
            <p class="text-[#64748B]">Requested by: Juan Miguel Dela Cruz (ROD)</p>
          </div>
        </div>
      </div>

      <!-- Upcoming Calendar Events -->
      <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
          <h2 class="text-sm font-bold text-[#0B2A5B]">Upcoming Calendar Events</h2>
          <a href="{{ route('admin.calendar.index') }}" class="text-xs font-semibold text-[#0041A5] hover:underline">Calendar</a>
        </div>
        <div class="divide-y divide-slate-100 text-xs">
          <div class="p-4 flex items-start space-x-3 hover:bg-slate-50/70 transition">
            <div class="w-10 text-center bg-blue-50 border border-blue-200 rounded py-1 shrink-0">
              <span class="block text-[10px] font-bold text-[#0041A5] uppercase">Dec</span>
              <span class="block text-sm font-bold text-[#0B2A5B]">15</span>
            </div>
            <div>
              <p class="font-bold text-[#1E293B]">NIR Regional Management Committee Meeting</p>
              <p class="text-[#64748B] mt-0.5">09:00 AM – 12:00 PM • Executive Conference Room</p>
            </div>
          </div>
          <div class="p-4 flex items-start space-x-3 hover:bg-slate-50/70 transition">
            <div class="w-10 text-center bg-blue-50 border border-blue-200 rounded py-1 shrink-0">
              <span class="block text-[10px] font-bold text-[#0041A5] uppercase">Dec</span>
              <span class="block text-sm font-bold text-[#0B2A5B]">17</span>
            </div>
            <div>
              <p class="font-bold text-[#1E293B]">ISO 9001:2015 Year-End Internal Quality Audit</p>
              <p class="text-[#64748B] mt-0.5">08:30 AM – 05:00 PM • All Regional Units</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent System Activities -->
      <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
          <h2 class="text-sm font-bold text-[#0B2A5B]">Recent System Activities</h2>
          <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Audit Trail</span>
        </div>
        <div class="divide-y divide-slate-100 text-xs">
          <div class="p-4 hover:bg-slate-50/70 transition">
            <div class="flex justify-between text-[11px] text-[#64748B]">
              <span class="font-semibold text-[#0041A5]">Account Change</span>
              <span>Today, 09:45 AM</span>
            </div>
            <p class="text-[#1E293B] mt-1">Admin created personnel account for <strong>Maria Elena Bautista</strong> (ROD).</p>
          </div>
          <div class="p-4 hover:bg-slate-50/70 transition">
            <div class="flex justify-between text-[11px] text-[#64748B]">
              <span class="font-semibold text-emerald-700">Event Approval</span>
              <span>Yesterday, 04:18 PM</span>
            </div>
            <p class="text-[#1E293B] mt-1">Regional Director approved <strong>NIR Regional Management Committee Meeting</strong>.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- ADD NEW PERSONNEL MODAL                                               -->
  <!-- ===================================================================== -->
  <div id="addPersonnelModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="personnel-modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeAddPersonnelModal()"></div>

    <!-- Modal Centering Wrapper -->
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0041A5] transition-all">
        
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/70">
          <div class="flex items-center space-x-3">
            <div class="p-2.5 rounded-lg bg-blue-50 border border-blue-100 text-[#0041A5]">
              <i data-lucide="user-plus" class="w-5 h-5"></i>
            </div>
            <div>
              <h3 class="text-base font-bold text-[#0B2A5B]" id="personnel-modal-title">Add New Personnel</h3>
              <p class="text-xs text-[#64748B]">Create an employee account for TESDA NIR personnel.</p>
            </div>
          </div>
          <button type="button" onclick="closeAddPersonnelModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.personnel.store') }}" method="POST">
          @csrf

          <div class="px-6 py-5 space-y-6 max-h-[75vh] overflow-y-auto">
            
            <!-- Section 1: Personal Information -->
            <div>
              <div class="flex items-center space-x-2 pb-2 mb-3.5 border-b border-slate-100">
                <i data-lucide="id-card" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Personal Information</h4>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- First Name -->
                <div>
                  <label for="first_name" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    First Name <span class="text-rose-600">*</span>
                  </label>
                  <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required placeholder="First name"
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition">
                  @error('first_name')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Last Name -->
                <div>
                  <label for="last_name" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Last Name <span class="text-rose-600">*</span>
                  </label>
                  <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required placeholder="Last name"
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition">
                  @error('last_name')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Middle Name -->
                <div>
                  <label for="middle_name" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Middle Name <span class="text-[11px] font-normal text-[#64748B]">(optional)</span>
                  </label>
                  <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name') }}" placeholder="Middle name (optional)"
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition">
                  @error('middle_name')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Email Address -->
                <div>
                  <label for="email" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Email Address <span class="text-rose-600">*</span>
                  </label>
                  <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                      <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="Employee email address"
                      class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition">
                  </div>
                  @error('email')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>
              </div>
            </div>

            <!-- Section 2: Employment Information -->
            <div>
              <div class="flex items-center space-x-2 pb-2 mb-3.5 border-b border-slate-100">
                <i data-lucide="briefcase" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Employment Information</h4>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Employment Type -->
                <div>
                  <label for="employment_type" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Employment Type <span class="text-rose-600">*</span>
                  </label>
                  <select name="employment_type" id="employment_type" required
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition">
                    <option value="" disabled {{ old('employment_type') ? '' : 'selected' }}>Select employment type</option>
                    <option value="regular" {{ old('employment_type') == 'regular' ? 'selected' : '' }}>Regular / Plantilla</option>
                    <option value="job_order" {{ old('employment_type') == 'job_order' ? 'selected' : '' }}>Job Order (J.O.) / COS</option>
                    <option value="casual" {{ old('employment_type') == 'casual' ? 'selected' : '' }}>Detailed / Casual</option>
                  </select>
                  @error('employment_type')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>

                <!-- System Role -->
                <div>
                  <label for="role" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    System Role <span class="text-rose-600">*</span>
                  </label>
                  <select name="role" id="role" required
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition">
                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select system role</option>
                    <option value="regional_director" {{ old('role') == 'regional_director' ? 'selected' : '' }}>Regional Director</option>
                    <option value="division_chief" {{ old('role') == 'division_chief' ? 'selected' : '' }}>Division Chief (ORD / ROD / FASD)</option>
                    <option value="focal_person" {{ old('role') == 'focal_person' ? 'selected' : '' }}>Focal Person</option>
                    <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Personnel / Staff</option>
                  </select>
                  @error('role')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>
              </div>

              <!-- Role Restriction Notice -->
              <div class="mt-3.5 flex items-start space-x-2.5 p-3 rounded-lg bg-amber-50/80 border border-amber-200/80 text-amber-900">
                <i data-lucide="shield-alert" class="w-4 h-4 text-[#F59E0B] shrink-0 mt-0.5"></i>
                <p class="text-[11px] leading-relaxed">
                  <strong>Role Policy:</strong> Administrator role cannot be assigned through this form. Elevated system privileges must be provisioned by an authorized super-administrator.
                </p>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
            <button type="button" onclick="closeAddPersonnelModal()"
              class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md transition cursor-pointer">
              Cancel
            </button>
            <button type="submit"
              class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer">
              <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
              <span>Create Account</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- CREATE NEW TASK MODAL                                                 -->
  <!-- ===================================================================== -->
  <div id="createTaskModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="task-modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeCreateTaskModal()"></div>

    <!-- Modal Centering Wrapper -->
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-2xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0041A5] transition-all">
        
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/70">
          <div class="flex items-center space-x-3">
            <div class="p-2.5 rounded-lg bg-blue-50 border border-blue-100 text-[#0041A5]">
              <i data-lucide="clipboard-plus" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h3 class="text-base font-bold text-[#0B2A5B]" id="task-modal-title">Create New Task</h3>
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded bg-[#0B2A5B] text-white">
                  Admin
                </span>
              </div>
              <p class="text-xs text-[#64748B] mt-0.5">Create a task and assign it to one or more TESDA NIR personnel.</p>
            </div>
          </div>
          <button type="button" onclick="closeCreateTaskModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.tasks.store') }}" method="POST" enctype="multipart/form-data" id="createTaskForm">
          @csrf

          <div class="px-6 py-5 space-y-6 max-h-[75vh] overflow-y-auto">
            
            <!-- Section 1: Task Information -->
            <div>
              <div class="flex items-center space-x-2 pb-2 mb-3.5 border-b border-slate-100">
                <i data-lucide="file-text" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Task Information</h4>
              </div>

              <div class="space-y-4">
                <!-- Task Title -->
                <div>
                  <label for="task_title" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Task Title <span class="text-rose-600">*</span>
                  </label>
                  <input type="text" name="title" id="task_title" value="{{ old('title') }}" required placeholder="Enter task title"
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition">
                  @error('title')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Reference File Attachment (Directly Below Task Title) -->
                <div>
                  <label for="task_attachment" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Reference File / Attachment <span class="text-[11px] font-normal text-[#64748B]">(optional)</span>
                  </label>
                  <div class="flex items-center gap-2">
                    <label for="task_attachment" class="flex-1 flex items-center justify-between px-3 py-2 text-xs bg-[#F8FAFC] hover:bg-slate-100 border border-dashed border-slate-300 hover:border-[#0041A5] rounded-md cursor-pointer transition">
                      <span class="flex items-center space-x-2 min-w-0">
                        <i data-lucide="paperclip" class="w-3.5 h-3.5 text-[#0041A5] shrink-0"></i>
                        <span id="taskAttachmentName" class="text-[#64748B] truncate">Choose PDF, DOCX, XLSX, or image file...</span>
                      </span>
                      <span class="px-2 py-0.5 bg-white border border-slate-200 rounded text-[11px] font-semibold text-[#0B2A5B] shrink-0 ml-2">
                        Browse
                      </span>
                    </label>
                    <button type="button" id="clearTaskAttachmentBtn" onclick="clearTaskAttachment()" class="hidden p-2 text-slate-400 hover:text-rose-600 border border-slate-200 rounded-md transition cursor-pointer" title="Remove file">
                      <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>
                  <input
                    type="file"
                    name="attachment"
                    id="task_attachment"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg"
                    onchange="handleTaskAttachmentChange(this)"
                    class="hidden"
                  >
                  <p class="text-[10px] text-[#64748B] mt-1">Accepted formats: PDF, DOCX, XLSX, PNG, JPG (Max 10MB)</p>
                  @error('attachment')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Description -->
                <div>
                  <label for="task_description" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Description
                  </label>
                  <textarea name="description" id="task_description" rows="3" placeholder="Describe the task and expected output..."
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition resize-y">{{ old('description') }}</textarea>
                  @error('description')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Priority & Due Date Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <!-- Priority -->
                  <div>
                    <label for="task_priority" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Priority <span class="text-rose-600">*</span>
                    </label>
                    <select name="priority" id="task_priority" required
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition">
                      <option value="" disabled {{ old('priority') ? '' : 'selected' }}>Select priority</option>
                      <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                      <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                      <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                      <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                    @error('priority')
                      <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                  </div>

                  <!-- Due Date -->
                  <div>
                    <label for="task_due_date" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Due Date
                    </label>
                    <input type="date" name="due_date" id="task_due_date" value="{{ old('due_date') }}"
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition">
                    @error('due_date')
                      <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <!-- Section 2: Task Assignment (Searchable Multi-Personnel Dropdown) -->
            <div>
              <div class="flex items-center space-x-2 pb-2 mb-3.5 border-b border-slate-100">
                <i data-lucide="users" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Task Assignment</h4>
              </div>

              <div>
                <label for="personnel_search_input" class="block text-xs font-semibold text-[#1E293B] mb-1">
                  Assign To <span class="text-rose-600">*</span>
                </label>

                <div class="relative" id="personnelDropdownWrapper">
                  <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                      <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </div>
                    <input
                      type="text"
                      id="personnel_search_input"
                      autocomplete="off"
                      placeholder="Search personnel by name or division (e.g., Juan, ROD)..."
                      onfocus="openPersonnelDropdown()"
                      oninput="filterPersonnelDropdown(this.value)"
                      class="w-full pl-9 pr-8 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                    <button
                      type="button"
                      onclick="togglePersonnelDropdown()"
                      class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-slate-600 cursor-pointer"
                      aria-label="Toggle personnel list"
                    >
                      <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>

                  <!-- Dropdown Results List -->
                  <div
                    id="personnelDropdownMenu"
                    class="hidden absolute z-30 mt-1 w-full max-h-48 overflow-y-auto rounded-md bg-white border border-slate-200 shadow-lg divide-y divide-slate-100"
                  >
                    @php
                      $personnelList = (isset($personnel) && count($personnel))
                        ? collect($personnel)->map(fn($p) => [
                            'id' => (string) $p->id,
                            'name' => $p->full_name,
                            'unit' => $p->division ?? 'TESDA NIR',
                          ])
                        : collect([
                            ['id' => '1', 'name' => 'Juan Dela Cruz', 'unit' => 'ROD'],
                            ['id' => '2', 'name' => 'Engr. Maria Santos', 'unit' => 'ORD'],
                            ['id' => '3', 'name' => 'Ana Reyes', 'unit' => 'FASD'],
                            ['id' => '4', 'name' => 'Clarissa M. Mendoza', 'unit' => 'FASD'],
                            ['id' => '5', 'name' => 'Maria Elena Bautista', 'unit' => 'ROD'],
                          ]);
                    @endphp

                    @foreach($personnelList as $person)
                      <button
                        type="button"
                        data-id="{{ $person['id'] }}"
                        data-name="{{ $person['name'] }}"
                        data-unit="{{ $person['unit'] }}"
                        onclick="selectAssigneeFromDropdown(this)"
                        class="personnel-option w-full px-3.5 py-2.5 text-left text-xs hover:bg-blue-50/70 flex items-center justify-between transition cursor-pointer"
                      >
                        <div class="flex items-center space-x-2">
                          <span class="w-6 h-6 rounded-full bg-blue-100 text-[#0041A5] font-bold text-[10px] flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($person['name'], 0, 1)) }}
                          </span>
                          <span class="font-medium text-[#1E293B]">{{ $person['name'] }}</span>
                        </div>
                        <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-slate-100 text-[#0B2A5B]">
                          {{ $person['unit'] }}
                        </span>
                      </button>
                    @endforeach

                    <div id="personnelEmptyState" class="hidden px-3.5 py-4 text-center text-xs text-slate-400 italic">
                      No matching personnel found.
                    </div>
                  </div>
                </div>

                <p class="text-[11px] text-[#64748B] mt-1.5 flex items-center gap-1">
                  <i data-lucide="info" class="w-3 h-3 text-[#0041A5]"></i>
                  <span>Search and click to assign one or multiple personnel.</span>
                </p>

                <!-- Selected Personnel Container -->
                <div class="mt-3 p-3.5 rounded-lg bg-slate-50 border border-slate-200">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B]">Selected personnel</span>
                    <span id="selectedPersonnelCount" class="text-[11px] font-semibold text-[#0041A5]">0 selected</span>
                  </div>

                  <!-- Chips Wrapper -->
                  <div id="selectedPersonnelList" class="flex flex-wrap gap-2 min-h-[28px] items-center">
                    <p id="noAssigneePlaceholder" class="text-[11px] text-slate-400 italic">No personnel assigned yet. Search and select from above.</p>
                  </div>

                  <!-- Hidden Inputs for Form Submission -->
                  <div id="selectedPersonnelInputs"></div>
                </div>

                @error('assignees')
                  <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
            <button type="button" onclick="closeCreateTaskModal()"
              class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md transition cursor-pointer">
              Cancel
            </button>
            <button type="submit"
              class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer">
              <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
              <span>Create Task</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Control, Attachment & Assignee Scripts -->
  <script>
    // --- Add Personnel Modal ---
    function openAddPersonnelModal() {
      const modal = document.getElementById('addPersonnelModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
      setTimeout(() => document.getElementById('first_name')?.focus(), 50);
    }

    function closeAddPersonnelModal() {
      const modal = document.getElementById('addPersonnelModal');
      modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    // --- Create Task Modal ---
    function openCreateTaskModal() {
      const modal = document.getElementById('createTaskModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
      setTimeout(() => document.getElementById('task_title')?.focus(), 50);
    }

    function closeCreateTaskModal() {
      const modal = document.getElementById('createTaskModal');
      modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      closePersonnelDropdown();
    }

    // --- Task Attachment File Preview ---
    function handleTaskAttachmentChange(input) {
      const labelEl = document.getElementById('taskAttachmentName');
      const clearBtn = document.getElementById('clearTaskAttachmentBtn');

      if (input.files && input.files.length > 0) {
        const file = input.files[0];
        const sizeKB = Math.round(file.size / 1024);
        labelEl.textContent = `${file.name} (${sizeKB} KB)`;
        labelEl.classList.remove('text-[#64748B]');
        labelEl.classList.add('text-[#1E293B]', 'font-semibold');
        clearBtn.classList.remove('hidden');
      } else {
        clearTaskAttachment();
      }
    }

    function clearTaskAttachment() {
      const input = document.getElementById('task_attachment');
      const labelEl = document.getElementById('taskAttachmentName');
      const clearBtn = document.getElementById('clearTaskAttachmentBtn');

      if (input) input.value = '';
      labelEl.textContent = 'Choose PDF, DOCX, XLSX, or image file...';
      labelEl.classList.remove('text-[#1E293B]', 'font-semibold');
      labelEl.classList.add('text-[#64748B]');
      clearBtn.classList.add('hidden');
    }

    // --- Searchable Multi-Personnel Selector State ---
    const selectedAssignees = new Map();

    function openPersonnelDropdown() {
      const menu = document.getElementById('personnelDropdownMenu');
      const input = document.getElementById('personnel_search_input');
      menu.classList.remove('hidden');
      filterPersonnelDropdown(input.value);
    }

    function closePersonnelDropdown() {
      document.getElementById('personnelDropdownMenu')?.classList.add('hidden');
    }

    function togglePersonnelDropdown() {
      const menu = document.getElementById('personnelDropdownMenu');
      if (menu.classList.contains('hidden')) {
        openPersonnelDropdown();
        document.getElementById('personnel_search_input')?.focus();
      } else {
        closePersonnelDropdown();
      }
    }

    function filterPersonnelDropdown(query) {
      const term = (query || '').toLowerCase().trim();
      const options = document.querySelectorAll('#personnelDropdownMenu .personnel-option');
      let visibleCount = 0;

      options.forEach((btn) => {
        const id = btn.getAttribute('data-id');
        const name = (btn.getAttribute('data-name') || '').toLowerCase();
        const unit = (btn.getAttribute('data-unit') || '').toLowerCase();

        const isAlreadySelected = selectedAssignees.has(id);
        const matchesQuery = name.includes(term) || unit.includes(term);

        if (!isAlreadySelected && matchesQuery) {
          btn.classList.remove('hidden');
          visibleCount++;
        } else {
          btn.classList.add('hidden');
        }
      });

      const emptyState = document.getElementById('personnelEmptyState');
      if (visibleCount === 0) {
        emptyState.classList.remove('hidden');
      } else {
        emptyState.classList.add('hidden');
      }
    }

    function selectAssigneeFromDropdown(btnEl) {
      const id = btnEl.getAttribute('data-id');
      const name = btnEl.getAttribute('data-name');
      const unit = btnEl.getAttribute('data-unit') || '';

      if (!id || selectedAssignees.has(id)) return;

      selectedAssignees.set(id, { id, name, unit });
      renderSelectedAssignees();

      const input = document.getElementById('personnel_search_input');
      input.value = '';
      filterPersonnelDropdown('');
      input.focus();
    }

    function removeAssignee(id) {
      selectedAssignees.delete(String(id));
      renderSelectedAssignees();
      const input = document.getElementById('personnel_search_input');
      filterPersonnelDropdown(input ? input.value : '');
    }

    function renderSelectedAssignees() {
      const listEl = document.getElementById('selectedPersonnelList');
      const inputsEl = document.getElementById('selectedPersonnelInputs');
      const countEl = document.getElementById('selectedPersonnelCount');

      listEl.innerHTML = '';
      inputsEl.innerHTML = '';
      countEl.textContent = `${selectedAssignees.size} selected`;

      if (selectedAssignees.size === 0) {
        listEl.innerHTML = `<p id="noAssigneePlaceholder" class="text-[11px] text-slate-400 italic">No personnel assigned yet. Search and select from above.</p>`;
        return;
      }

      selectedAssignees.forEach((person) => {
        const chip = document.createElement('span');
        chip.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-blue-50 text-[#0B2A5B] border border-blue-200';
        chip.innerHTML = `
          <span class="w-1.5 h-1.5 rounded-full bg-[#0041A5]"></span>
          <span>${person.name}</span>
          ${person.unit ? `<span class="text-[10px] text-[#0041A5] font-semibold">(${person.unit})</span>` : ''}
          <button type="button" onclick="removeAssignee('${person.id}')" class="ml-1 text-slate-400 hover:text-rose-600 transition cursor-pointer" title="Remove ${person.name}">
            <i data-lucide="x" class="w-3 h-3"></i>
          </button>
        `;
        listEl.appendChild(chip);

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'assignees[]';
        input.value = person.id;
        inputsEl.appendChild(input);
      });

      if (window.lucide) lucide.createIcons();
    }

    // --- Close personnel dropdown when clicking outside ---
    document.addEventListener('click', function (event) {
      const wrapper = document.getElementById('personnelDropdownWrapper');
      if (wrapper && !wrapper.contains(event.target)) {
        closePersonnelDropdown();
      }
    });

    // --- Global Escape Key Listener ---
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        const dropdownMenu = document.getElementById('personnelDropdownMenu');
        if (dropdownMenu && !dropdownMenu.classList.contains('hidden')) {
          closePersonnelDropdown();
          return;
        }
        const personnelModal = document.getElementById('addPersonnelModal');
        const taskModal = document.getElementById('createTaskModal');
        if (personnelModal && !personnelModal.classList.contains('hidden')) {
          closeAddPersonnelModal();
        }
        if (taskModal && !taskModal.classList.contains('hidden')) {
          closeCreateTaskModal();
        }
      }
    });

    // --- Re-open Modals on Laravel Validation Errors ---
    @if ($errors->hasAny(['first_name', 'last_name', 'middle_name', 'email', 'employment_type', 'role']))
      document.addEventListener('DOMContentLoaded', openAddPersonnelModal);
    @endif

    @if ($errors->hasAny(['title', 'attachment', 'description', 'priority', 'due_date', 'assignees']))
      document.addEventListener('DOMContentLoaded', openCreateTaskModal);
    @endif
  </script>
@endsection