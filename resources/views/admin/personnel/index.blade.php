@extends('layouts.main')

@section('title', 'Personnel Management')
@section('breadcrumb', 'Dashboard / Personnel Management')
@section('page_title', 'Personnel Management')

@push('styles')
  <style>
    .table-scroll::-webkit-scrollbar,
    .content-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .table-scroll::-webkit-scrollbar-track,
    .content-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }
    .table-scroll::-webkit-scrollbar-thumb,
    .content-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }
    .table-scroll::-webkit-scrollbar-thumb:hover,
    .content-scroll::-webkit-scrollbar-thumb:hover {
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
          Manage personnel records, employment information, and system access across <span class="font-semibold text-[#1E293B]">TESDA NIR</span>.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2.5">
        <button
          type="button"
          id="openAddPersonnelModalBtn"
          class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
        >
          <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
          <span>Add Personnel</span>
        </button>
      </div>
    </div>

    <!-- Simulated Frontend Action Notification Banner -->
    <div id="personnelToastBanner" class="hidden mt-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-center justify-between shadow-2xs" role="status">
      <div class="flex items-center gap-2.5">
        <i id="personnelToastIcon" data-lucide="check-circle-2" class="w-4 h-4 text-emerald-700 shrink-0"></i>
        <span id="personnelToastMessage" class="font-medium">Action simulated in frontend preview.</span>
      </div>
      <button type="button" id="closePersonnelToastBtn" class="text-emerald-700 hover:text-emerald-950 cursor-pointer" aria-label="Dismiss notification">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
      </button>
    </div>

    <!-- ===================================================================== -->
    <!-- 4. PERSONNEL SUMMARY CARDS                                            -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
      <!-- Total Personnel -->
      <div class="bg-white p-4 rounded-lg border border-slate-200 border-t-2 border-t-[#0B2A5B] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Total Personnel</p>
          <p id="kpiTotalPersonnelCount" class="text-2xl font-bold text-[#0B2A5B] mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">Regional office roster</p>
        </div>
        <div class="p-2.5 rounded-lg bg-slate-100 text-[#0B2A5B]">
          <i data-lucide="users" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Active Personnel -->
      <div class="bg-white p-4 rounded-lg border border-slate-200 border-t-2 border-t-emerald-600 hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Active Personnel</p>
          <p id="kpiActivePersonnelCount" class="text-2xl font-bold text-emerald-700 mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">Active employment & access</p>
        </div>
        <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-700">
          <i data-lucide="user-check" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Permanent Employees -->
      <div class="bg-white p-4 rounded-lg border border-slate-200 border-t-2 border-t-[#0041A5] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Permanent Employees</p>
          <p id="kpiPermanentCount" class="text-2xl font-bold text-[#0041A5] mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">Plantilla regular items</p>
        </div>
        <div class="p-2.5 rounded-lg bg-blue-50 text-[#0041A5]">
          <i data-lucide="award" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- JO / COS Employees -->
      <div class="bg-white p-4 rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">JO / COS Employees</p>
          <p id="kpiJoCosCount" class="text-2xl font-bold text-amber-600 mt-1">0</p>
          <p class="text-[11px] text-[#64748B] mt-1">Contractual & non-regular</p>
        </div>
        <div class="p-2.5 rounded-lg bg-amber-50 text-amber-600">
          <i data-lucide="briefcase" class="w-4 h-4"></i>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 10. SEARCH AND FILTERS TOOLBAR                                        -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 mt-5 shadow-2xs">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search by Employee Name or Email -->
        <div class="lg:col-span-3">
          <label for="personnelSearchInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search Personnel
          </label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </div>
            <input
              type="text"
              id="personnelSearchInput"
              placeholder="Name or email address..."
              class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Filter by Employment Type -->
        <div class="lg:col-span-2">
          <label for="filterEmploymentType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Employment Type
          </label>
          <select
            id="filterEmploymentType"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Types</option>
            <option value="Permanent">Permanent</option>
            <option value="Casual">Casual</option>
            <option value="Contract of Service (COS)">Contract of Service (COS)</option>
            <option value="Job Order (JO)">Job Order (JO)</option>
          </select>
        </div>

        <!-- Filter by Employment Status -->
        <div class="lg:col-span-2">
          <label for="filterEmploymentStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Employment Status
          </label>
          <select
            id="filterEmploymentStatus"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Statuses</option>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
            <option value="Resigned">Resigned</option>
            <option value="Retired">Retired</option>
          </select>
        </div>

        <!-- Filter by System Role -->
        <div class="lg:col-span-2">
          <label for="filterSystemRole" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            System Role
          </label>
          <select
            id="filterSystemRole"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Roles</option>
            <option value="Administrator">Administrator</option>
            <option value="Regional Director">Regional Director</option>
            <option value="HR">HR</option>
            <option value="Regular Staff">Regular Staff</option>
            <option value="JO / Non-Regular Staff">JO / Non-Regular Staff</option>
          </select>
        </div>

        <!-- Filter by Account Verification Status -->
        <div class="lg:col-span-2">
          <label for="filterAccountStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Account Status
          </label>
          <select
            id="filterAccountStatus"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Accounts</option>
            <option value="Verified">Verified</option>
            <option value="Pending Verification">Pending Verification</option>
            <option value="Deactivated">Deactivated</option>
          </select>
        </div>

        <!-- Reset Filters Button -->
        <div class="lg:col-span-1">
          <button
            type="button"
            id="resetPersonnelFiltersBtn"
            title="Reset Filters"
            class="w-full px-3 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md inline-flex items-center justify-center space-x-1 transition cursor-pointer"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 shrink-0"></i>
            <span class="lg:hidden xl:inline">Reset</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 5. PERSONNEL DIRECTORY TABLE                                          -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden mt-5 mb-4 shadow-2xs">
      <!-- Table Top Bar -->
      <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="id-card" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Regional Office Personnel Directory</h2>
          <span id="personnelDirectoryCountBadge" class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-blue-50 text-[#0041A5] border border-blue-100">
            0 records
          </span>
        </div>
        <div class="flex items-center gap-1.5 text-[11px] text-[#64748B]">
          <i data-lucide="shield" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          <span>System Governance: New accounts require email verification; initial System Administrator is protected.</span>
        </div>
      </div>

      <!-- Responsive Table Wrapper -->
      <div class="overflow-x-auto table-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">Employee Name</th>
              <th class="py-3 px-4">Email Address</th>
              <th class="py-3 px-4">Employment Type</th>
              <th class="py-3 px-4">Employment Status</th>
              <th class="py-3 px-4">System Role</th>
              <th class="py-3 px-4">Account Status</th>
              <th class="py-3 px-4">Date Added</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="personnelDirectoryTableBody" class="divide-y divide-slate-100">
            <!-- Populated dynamically via JavaScript -->
          </tbody>
        </table>
      </div>

      <!-- Table Pagination Footer -->
      <div class="px-5 py-3 border-t border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <!-- Left: Showing X to Y of Z & Rows Per Page -->
        <div class="flex flex-wrap items-center gap-3 text-[#64748B]">
          <span id="paginationSummaryText">Showing <strong class="text-[#1E293B]">0</strong> to <strong class="text-[#1E293B]">0</strong> of <strong class="text-[#1E293B]">0</strong> entries</span>
          <span class="hidden sm:inline text-slate-300">|</span>
          <div class="inline-flex items-center gap-1.5">
            <label for="personnelPageSizeSelect" class="text-[11px] font-medium text-[#64748B]">Rows:</label>
            <select
              id="personnelPageSizeSelect"
              class="px-2 py-1 text-xs font-semibold text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] transition cursor-pointer"
            >
              <option value="5" selected>5</option>
              <option value="10">10</option>
              <option value="15">15</option>
              <option value="25">25</option>
            </select>
          </div>
        </div>

        <!-- Right: Page Buttons -->
        <div id="personnelPaginationControls" class="inline-flex items-center gap-1 self-start sm:self-auto" aria-label="Table pagination">
          <!-- Rendered dynamically via JavaScript -->
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 6. ADD PERSONNEL MODAL                                                -->
  <!-- ===================================================================== -->
  <div id="addPersonnelRecordModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="add-personnel-modal-title" role="dialog" aria-modal="true">
    <div id="addPersonnelBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0041A5] transition-all">
        
        <!-- Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/70">
          <div class="flex items-center space-x-3">
            <div class="p-2.5 rounded-lg bg-blue-50 border border-blue-100 text-[#0041A5]">
              <i data-lucide="user-plus" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h3 id="add-personnel-modal-title" class="text-base font-bold text-[#0B2A5B]">Add Personnel</h3>
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded bg-[#0B2A5B] text-white">
                  TESDA NIR
                </span>
              </div>
              <p class="text-xs text-[#64748B] mt-0.5">Register a regional office personnel record and provision system access.</p>
            </div>
          </div>
          <button type="button" id="closeAddPersonnelTopBtn" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Client-side Validation Error Alert -->
        <div id="addPersonnelErrorAlert" class="hidden mx-6 mt-4 px-3.5 py-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-2">
          <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0 mt-0.5"></i>
          <span id="addPersonnelErrorText">Please complete all required fields accurately.</span>
        </div>

        <!-- Form -->
        <form id="addPersonnelRecordForm" novalidate>
          <div class="px-6 py-5 space-y-5 max-h-[75vh] overflow-y-auto table-scroll">
            
            <!-- Personal Information -->
            <div>
              <div class="flex items-center space-x-2 pb-2 mb-3.5 border-b border-slate-100">
                <i data-lucide="user" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Personal Information</h4>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label for="addFirstNameInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    First Name <span class="text-rose-600">*</span>
                  </label>
                  <input
                    type="text"
                    id="addFirstNameInput"
                    required
                    placeholder="e.g., Maria Lourdes"
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                  >
                </div>

                <div>
                  <label for="addMiddleNameInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Middle Name <span class="text-[11px] font-normal text-[#64748B]">(optional)</span>
                  </label>
                  <input
                    type="text"
                    id="addMiddleNameInput"
                    placeholder="e.g., Villanueva"
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                  >
                </div>

                <div>
                  <label for="addLastNameInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Last Name <span class="text-rose-600">*</span>
                  </label>
                  <input
                    type="text"
                    id="addLastNameInput"
                    required
                    placeholder="e.g., Santos"
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                  >
                </div>

                <div>
                  <label for="addEmailInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Email Address <span class="text-rose-600">*</span>
                  </label>
                  <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                      <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                    </div>
                    <input
                      type="email"
                      id="addEmailInput"
                      required
                      placeholder="name@tesda.gov.ph"
                      class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                  </div>
                </div>
              </div>
            </div>

            <!-- Employment & Access Details -->
            <div>
              <div class="flex items-center space-x-2 pb-2 mb-3.5 border-b border-slate-100">
                <i data-lucide="briefcase" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Employment & System Access</h4>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                  <label for="addEmploymentTypeInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Employment Type <span class="text-rose-600">*</span>
                  </label>
                  <select
                    id="addEmploymentTypeInput"
                    required
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                  >
                    <option value="" disabled selected>Select type</option>
                    <option value="Permanent">Permanent</option>
                    <option value="Casual">Casual</option>
                    <option value="Contract of Service (COS)">Contract of Service (COS)</option>
                    <option value="Job Order (JO)">Job Order (JO)</option>
                  </select>
                </div>

                <div>
                  <label for="addEmploymentStatusInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Employment Status <span class="text-rose-600">*</span>
                  </label>
                  <select
                    id="addEmploymentStatusInput"
                    required
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                  >
                    <option value="Active" selected>Active</option>
                    <option value="Inactive">Inactive</option>
                    <option value="Resigned">Resigned</option>
                    <option value="Retired">Retired</option>
                  </select>
                </div>

                <div>
                  <label for="addSystemRoleInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    System Role <span class="text-rose-600">*</span>
                  </label>
                  <select
                    id="addSystemRoleInput"
                    required
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                  >
                    <option value="" disabled selected>Select role</option>
                    <option value="Regional Director">Regional Director</option>
                    <option value="HR">HR</option>
                    <option value="Regular Staff">Regular Staff</option>
                    <option value="JO / Non-Regular Staff">JO / Non-Regular Staff</option>
                  </select>
                </div>
              </div>

              <!-- Security & Verification Policy Notice -->
              <div class="mt-4 flex items-start space-x-2.5 p-3 rounded-lg bg-amber-50/80 border border-amber-200/80 text-amber-900">
                <i data-lucide="shield-alert" class="w-4 h-4 text-[#F59E0B] shrink-0 mt-0.5"></i>
                <div class="text-[11px] leading-relaxed space-y-0.5">
                  <p><strong>Account Provisioning Policy:</strong> Passwords are not set by administrators. Newly added accounts start as <strong>Pending Verification</strong> and require email verification before login.</p>
                  <p>Additional <strong>Administrator</strong> accounts cannot be created through this interface.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Footer -->
          <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
            <button
              type="button"
              id="cancelAddPersonnelBtn"
              class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
            >
              <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
              <span>Create Personnel</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 7. VIEW PERSONNEL DETAILS MODAL                                       -->
  <!-- ===================================================================== -->
  <div id="viewPersonnelDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="view-personnel-modal-title" role="dialog" aria-modal="true">
    <div id="viewPersonnelBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0B2A5B] transition-all">
        
        <!-- Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/80">
          <div class="flex items-center gap-3">
            <div id="viewPersonnelAvatar" class="w-10 h-10 rounded-lg bg-[#0041A5] text-white font-bold text-sm flex items-center justify-center shrink-0">
              SA
            </div>
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <h3 id="view-personnel-modal-title" class="text-base font-bold text-[#0B2A5B]">Employee Full Name</h3>
                <span id="viewProtectedBadge" class="hidden px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded bg-[#0B2A5B] text-amber-300">
                  Protected Root Admin
                </span>
              </div>
              <p id="viewPersonnelEmailSub" class="text-xs text-[#64748B]">email@tesda.gov.ph</p>
            </div>
          </div>

          <button type="button" id="closeViewPersonnelTopBtn" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-5 space-y-4 max-h-[75vh] overflow-y-auto table-scroll text-xs">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Full Name</p>
              <p id="viewFullNameText" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Email Address</p>
              <p id="viewEmailText" class="font-semibold text-[#1E293B] break-all"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Employment Type</p>
              <p id="viewEmploymentTypeText" class="font-semibold text-[#1E293B]"></p>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Employment Status</p>
              <div id="viewEmploymentStatusBadge"></div>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">System Role</p>
              <div id="viewSystemRoleBadge"></div>
            </div>

            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
              <p class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] mb-1">Account Verification Status</p>
              <div id="viewAccountStatusBadge"></div>
            </div>
          </div>

          <!-- Account Information Block -->
          <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 space-y-2">
            <div class="flex items-center gap-1.5 text-[#0B2A5B] font-bold text-[11px] uppercase tracking-wider">
              <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#0041A5]"></i>
              <span>Account Information & Access Policy</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs pt-1">
              <p class="text-[#475569]">Date Added: <span id="viewDateAddedText" class="font-semibold text-[#1E293B]"></span></p>
              <p class="text-[#475569]">Registration Source: <span class="font-semibold text-[#1E293B]">Admin Provisioned (No Public Sign-Up)</span></p>
              <p class="text-[#475569] sm:col-span-2">Credential Policy: <span id="viewAccountPolicyText" class="font-medium text-[#1E293B]"></span></p>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end">
          <button
            type="button"
            id="closeViewPersonnelFooterBtn"
            class="px-4 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 8. EDIT PERSONNEL MODAL                                               -->
  <!-- ===================================================================== -->
  <div id="editPersonnelRecordModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="edit-personnel-modal-title" role="dialog" aria-modal="true">
    <div id="editPersonnelBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#F59E0B] transition-all">
        
        <!-- Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/70">
          <div class="flex items-center space-x-3">
            <div class="p-2.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700">
              <i data-lucide="user-cog" class="w-5 h-5"></i>
            </div>
            <div>
              <h3 id="edit-personnel-modal-title" class="text-base font-bold text-[#0B2A5B]">Edit Personnel Record</h3>
              <p class="text-xs text-[#64748B] mt-0.5">Update employee details, employment status, or assigned system role.</p>
            </div>
          </div>
          <button type="button" id="closeEditPersonnelTopBtn" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Client-side Validation Error Alert -->
        <div id="editPersonnelErrorAlert" class="hidden mx-6 mt-4 px-3.5 py-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-2">
          <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0 mt-0.5"></i>
          <span id="editPersonnelErrorText">Please complete all required fields accurately.</span>
        </div>

        <!-- Form -->
        <form id="editPersonnelRecordForm" novalidate>
          <input type="hidden" id="editPersonnelIdInput" value="">

          <div class="px-6 py-5 space-y-5 max-h-[75vh] overflow-y-auto table-scroll">
            <!-- Protected System Admin Notice -->
            <div id="editProtectedAdminNotice" class="hidden flex items-start space-x-2.5 p-3 rounded-lg bg-blue-50 border border-blue-200 text-[#0B2A5B]">
              <i data-lucide="lock" class="w-4 h-4 text-[#0041A5] shrink-0 mt-0.5"></i>
              <p class="text-[11px] leading-relaxed">
                <strong>Protected System Administrator:</strong> The initial System Administrator's role and active status are locked and cannot be downgraded or deactivated.
              </p>
            </div>

            <!-- Personal Information -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="editFirstNameInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                  First Name <span class="text-rose-600">*</span>
                </label>
                <input
                  type="text"
                  id="editFirstNameInput"
                  required
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
              </div>

              <div>
                <label for="editMiddleNameInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                  Middle Name <span class="text-[11px] font-normal text-[#64748B]">(optional)</span>
                </label>
                <input
                  type="text"
                  id="editMiddleNameInput"
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
              </div>

              <div>
                <label for="editLastNameInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                  Last Name <span class="text-rose-600">*</span>
                </label>
                <input
                  type="text"
                  id="editLastNameInput"
                  required
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
              </div>

              <div>
                <label for="editEmailInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                  Email Address <span class="text-rose-600">*</span>
                </label>
                <input
                  type="email"
                  id="editEmailInput"
                  required
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
              </div>
            </div>

            <!-- Employment & System Role -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
              <div>
                <label for="editEmploymentTypeInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                  Employment Type <span class="text-rose-600">*</span>
                </label>
                <select
                  id="editEmploymentTypeInput"
                  required
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
                  <option value="Permanent">Permanent</option>
                  <option value="Casual">Casual</option>
                  <option value="Contract of Service (COS)">Contract of Service (COS)</option>
                  <option value="Job Order (JO)">Job Order (JO)</option>
                </select>
              </div>

              <div>
                <label for="editEmploymentStatusInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                  Employment Status <span class="text-rose-600">*</span>
                </label>
                <select
                  id="editEmploymentStatusInput"
                  required
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition disabled:bg-slate-100 disabled:text-slate-500 disabled:cursor-not-allowed"
                >
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                  <option value="Resigned">Resigned</option>
                  <option value="Retired">Retired</option>
                </select>
              </div>

              <div>
                <label for="editSystemRoleInput" class="block text-xs font-semibold text-[#1E293B] mb-1">
                  System Role <span class="text-rose-600">*</span>
                </label>
                <select
                  id="editSystemRoleInput"
                  required
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition disabled:bg-slate-100 disabled:text-slate-500 disabled:cursor-not-allowed"
                >
                  <option value="Administrator" id="editRoleAdminOption" disabled>Administrator</option>
                  <option value="Regional Director">Regional Director</option>
                  <option value="HR">HR</option>
                  <option value="Regular Staff">Regular Staff</option>
                  <option value="JO / Non-Regular Staff">JO / Non-Regular Staff</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Footer -->
          <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
            <button
              type="button"
              id="cancelEditPersonnelBtn"
              class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
            >
              <i data-lucide="save" class="w-3.5 h-3.5"></i>
              <span>Save Changes</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 9. DEACTIVATE ACCOUNT CONFIRMATION MODAL                              -->
  <!-- ===================================================================== -->
  <div id="deactivateConfirmModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="deactivate-modal-title" role="dialog" aria-modal="true">
    <div id="deactivateBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4">
      <div class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-rose-600 transition-all">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <div class="p-2 rounded-lg bg-rose-50 text-rose-700 border border-rose-200">
              <i data-lucide="user-x" class="w-4 h-4"></i>
            </div>
            <h3 id="deactivate-modal-title" class="text-sm font-bold text-[#0B2A5B]">Confirm Account Deactivation</h3>
          </div>
          <button type="button" id="closeDeactivateTopBtn" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 cursor-pointer" aria-label="Close modal">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="px-6 py-5 space-y-3 text-xs">
          <p class="text-[#475569] leading-relaxed">
            Are you sure you want to deactivate system access for this personnel account? They will no longer be able to sign in until reactivated.
          </p>
          <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
            <p id="deactivateTargetName" class="font-bold text-[#0B2A5B]"></p>
            <p id="deactivateTargetMeta" class="text-[11px] text-[#64748B]"></p>
          </div>
        </div>

        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
          <button
            type="button"
            id="cancelDeactivateBtn"
            class="px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            id="confirmDeactivateBtn"
            class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
          >
            <i data-lucide="user-x" class="w-3.5 h-3.5"></i>
            <span>Deactivate Account</span>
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
      // 1. SAMPLE TESDA NIR PERSONNEL DATA (FRONTEND PROTOTYPE ONLY)
      // =========================================================================
      const CURRENT_ADMIN_ID = 1; // Represents the logged-in System Administrator

      let personnelRecords = [
        {
          id: 1,
          firstName: 'Roberto',
          middleName: 'Gomez',
          lastName: 'Villanueva',
          email: 'admin.nir@tesda.gov.ph',
          employmentType: 'Permanent',
          employmentStatus: 'Active',
          systemRole: 'Administrator',
          accountStatus: 'Verified',
          dateAdded: '2026-08-01',
          isProtectedRootAdmin: true
        },
        {
          id: 2,
          firstName: 'Felicidad',
          middleName: 'Macapagal',
          lastName: 'Zurbano',
          email: 'fm.zurbano@tesda.gov.ph',
          employmentType: 'Permanent',
          employmentStatus: 'Active',
          systemRole: 'Regional Director',
          accountStatus: 'Verified',
          dateAdded: '2026-08-03',
          isProtectedRootAdmin: false
        },
        {
          id: 3,
          firstName: 'Clarissa',
          middleName: 'Morales',
          lastName: 'Mendoza',
          email: 'cm.mendoza@tesda.gov.ph',
          employmentType: 'Permanent',
          employmentStatus: 'Active',
          systemRole: 'HR',
          accountStatus: 'Verified',
          dateAdded: '2026-08-10',
          isProtectedRootAdmin: false
        },
        {
          id: 4,
          firstName: 'Maria Lourdes',
          middleName: 'Villanueva',
          lastName: 'Santos',
          email: 'ml.santos@tesda.gov.ph',
          employmentType: 'Permanent',
          employmentStatus: 'Active',
          systemRole: 'Regular Staff',
          accountStatus: 'Verified',
          dateAdded: '2026-08-14',
          isProtectedRootAdmin: false
        },
        {
          id: 5,
          firstName: 'Juan Miguel',
          middleName: 'Reyes',
          lastName: 'Dela Cruz',
          email: 'jm.delacruz@tesda.gov.ph',
          employmentType: 'Permanent',
          employmentStatus: 'Active',
          systemRole: 'Regular Staff',
          accountStatus: 'Verified',
          dateAdded: '2026-08-18',
          isProtectedRootAdmin: false
        },
        {
          id: 6,
          firstName: 'Ana Patricia',
          middleName: 'Cruz',
          lastName: 'Reyes',
          email: 'ap.reyes@tesda.gov.ph',
          employmentType: 'Casual',
          employmentStatus: 'Active',
          systemRole: 'Regular Staff',
          accountStatus: 'Verified',
          dateAdded: '2026-09-02',
          isProtectedRootAdmin: false
        },
        {
          id: 7,
          firstName: 'Carlos Eduardo',
          middleName: 'Tan',
          lastName: 'Lim',
          email: 'ce.lim@tesda.gov.ph',
          employmentType: 'Contract of Service (COS)',
          employmentStatus: 'Active',
          systemRole: 'JO / Non-Regular Staff',
          accountStatus: 'Verified',
          dateAdded: '2026-09-15',
          isProtectedRootAdmin: false
        },
        {
          id: 8,
          firstName: 'Maria Elena',
          middleName: 'Soriano',
          lastName: 'Bautista',
          email: 'me.bautista@tesda.gov.ph',
          employmentType: 'Job Order (JO)',
          employmentStatus: 'Active',
          systemRole: 'JO / Non-Regular Staff',
          accountStatus: 'Pending Verification',
          dateAdded: '2026-12-10',
          isProtectedRootAdmin: false
        },
        {
          id: 9,
          firstName: 'Josefa',
          middleName: 'Dizon',
          lastName: 'Alcantara',
          email: 'jd.alcantara@tesda.gov.ph',
          employmentType: 'Permanent',
          employmentStatus: 'Retired',
          systemRole: 'Regular Staff',
          accountStatus: 'Deactivated',
          dateAdded: '2026-08-05',
          isProtectedRootAdmin: false
        },
        {
          id: 10,
          firstName: 'Rafael',
          middleName: 'Navarro',
          lastName: 'Domingo',
          email: 'rn.domingo@tesda.gov.ph',
          employmentType: 'Job Order (JO)',
          employmentStatus: 'Resigned',
          systemRole: 'JO / Non-Regular Staff',
          accountStatus: 'Deactivated',
          dateAdded: '2026-09-20',
          isProtectedRootAdmin: false
        },
        {
          id: 11,
          firstName: 'Rowena',
          middleName: 'Sison',
          lastName: 'Magbanua',
          email: 'rs.magbanua@tesda.gov.ph',
          employmentType: 'Contract of Service (COS)',
          employmentStatus: 'Inactive',
          systemRole: 'JO / Non-Regular Staff',
          accountStatus: 'Pending Verification',
          dateAdded: '2026-11-28',
          isProtectedRootAdmin: false
        }
      ];

      let pendingDeactivateId = null;

      // Pagination State
      let currentPage = 1;
      let itemsPerPage = 5;

      const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
      const MONTH_FULL = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

      // =========================================================================
      // 2. HELPERS (NAMES, DATES, BADGE STYLING)
      // =========================================================================
      function getFullName(person) {
        return [person.firstName, person.middleName, person.lastName]
          .filter(Boolean)
          .join(' ');
      }

      function getInitials(person) {
        const f = (person.firstName || '').charAt(0);
        const l = (person.lastName || '').charAt(0);
        return (f + l).toUpperCase() || 'TN';
      }

      function formatShortDate(isoStr) {
        if (!isoStr) return '';
        const [y, m, d] = isoStr.split('-').map(Number);
        return `${MONTH_SHORT[m - 1]} ${String(d).padStart(2, '0')}, ${y}`;
      }

      function formatLongDate(isoStr) {
        if (!isoStr) return '';
        const [y, m, d] = isoStr.split('-').map(Number);
        return `${MONTH_FULL[m - 1]} ${d}, ${y}`;
      }

      function getEmploymentTypeBadge(type) {
        switch (type) {
          case 'Permanent':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200">Permanent</span>';
          case 'Casual':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-indigo-50 text-indigo-800 border border-indigo-200">Casual</span>';
          case 'Contract of Service (COS)':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-900 border border-amber-200">Contract of Service (COS)</span>';
          case 'Job Order (JO)':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-orange-50 text-orange-800 border border-orange-200">Job Order (JO)</span>';
          default:
            return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">${type}</span>`;
        }
      }

      function getEmploymentStatusBadge(status) {
        switch (status) {
          case 'Active':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100/80 text-emerald-800"><span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>Active</span>';
          case 'Inactive':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100/80 text-amber-800"><span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>Inactive</span>';
          case 'Resigned':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100/80 text-rose-800"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>Resigned</span>';
          case 'Retired':
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200/80 text-slate-700"><span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>Retired</span>';
          default:
            return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">${status}</span>`;
        }
      }

      function getSystemRoleBadge(role, isProtected) {
        if (role === 'Administrator') {
          return `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-[#0B2A5B] text-white">${isProtected ? '<i data-lucide="shield" class="w-3 h-3 text-[#F59E0B]"></i>' : ''}Administrator</span>`;
        }
        if (role === 'Regional Director') {
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-purple-50 text-purple-800 border border-purple-200">Regional Director</span>';
        }
        if (role === 'HR') {
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-cyan-50 text-cyan-800 border border-cyan-200">HR</span>';
        }
        if (role === 'Regular Staff') {
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#1E293B] border border-slate-200">Regular Staff</span>';
        }
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">${role}</span>`;
      }

      function getAccountStatusBadge(status) {
        switch (status) {
          case 'Verified':
            return '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200"><i data-lucide="badge-check" class="w-3 h-3 text-emerald-600"></i>Verified</span>';
          case 'Pending Verification':
            return '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200"><i data-lucide="clock" class="w-3 h-3 text-amber-600"></i>Pending Verification</span>';
          case 'Deactivated':
            return '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-800 border border-rose-200"><i data-lucide="ban" class="w-3 h-3 text-rose-600"></i>Deactivated</span>';
          default:
            return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">${status}</span>`;
        }
      }

      // =========================================================================
      // 3. SUMMARY CARDS & FILTERING
      // =========================================================================
      function updateSummaryCards() {
        const total = personnelRecords.length;
        const active = personnelRecords.filter(
          (p) => p.employmentStatus === 'Active' && p.accountStatus !== 'Deactivated'
        ).length;
        const permanent = personnelRecords.filter(
          (p) => p.employmentType === 'Permanent'
        ).length;
        const joCos = personnelRecords.filter(
          (p) => p.employmentType === 'Job Order (JO)' || p.employmentType === 'Contract of Service (COS)'
        ).length;

        document.getElementById('kpiTotalPersonnelCount').textContent = total;
        document.getElementById('kpiActivePersonnelCount').textContent = active;
        document.getElementById('kpiPermanentCount').textContent = permanent;
        document.getElementById('kpiJoCosCount').textContent = joCos;
      }

      function getFilteredPersonnel() {
        const searchTerm = (document.getElementById('personnelSearchInput')?.value || '').toLowerCase().trim();
        const typeFilter = document.getElementById('filterEmploymentType')?.value || '';
        const statusFilter = document.getElementById('filterEmploymentStatus')?.value || '';
        const roleFilter = document.getElementById('filterSystemRole')?.value || '';
        const accountFilter = document.getElementById('filterAccountStatus')?.value || '';

        return personnelRecords.filter((person) => {
          const fullName = getFullName(person).toLowerCase();
          const email = (person.email || '').toLowerCase();

          const matchSearch = !searchTerm || fullName.includes(searchTerm) || email.includes(searchTerm);
          const matchType = !typeFilter || person.employmentType === typeFilter;
          const matchStatus = !statusFilter || person.employmentStatus === statusFilter;
          const matchRole = !roleFilter || person.systemRole === roleFilter;
          const matchAccount = !accountFilter || person.accountStatus === accountFilter;

          return matchSearch && matchType && matchStatus && matchRole && matchAccount;
        });
      }

      function resetAllFilters() {
        document.getElementById('personnelSearchInput').value = '';
        document.getElementById('filterEmploymentType').value = '';
        document.getElementById('filterEmploymentStatus').value = '';
        document.getElementById('filterSystemRole').value = '';
        document.getElementById('filterAccountStatus').value = '';
        currentPage = 1;
        renderPersonnelDirectoryTable();
      }

      // =========================================================================
      // 4. PAGINATION & PERSONNEL DIRECTORY TABLE RENDERER
      // =========================================================================
      function renderPaginationControls(totalItems, totalPages, startIndex, endIndex) {
        const summaryEl = document.getElementById('paginationSummaryText');
        const controlsEl = document.getElementById('personnelPaginationControls');

        if (totalItems === 0) {
          summaryEl.innerHTML = 'Showing <strong class="text-[#1E293B]">0</strong> to <strong class="text-[#1E293B]">0</strong> of <strong class="text-[#1E293B]">0</strong> entries';
          controlsEl.innerHTML = '';
          return;
        }

        summaryEl.innerHTML = `Showing <strong class="text-[#1E293B]">${startIndex + 1}</strong> to <strong class="text-[#1E293B]">${endIndex}</strong> of <strong class="text-[#1E293B]">${totalItems}</strong> entries`;

        const prevDisabled = currentPage <= 1;
        const nextDisabled = currentPage >= totalPages;

        let buttonsHtml = `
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
            <span>Prev</span>
          </button>
        `;

        // Build compact page number list (with ellipsis when > 7 pages)
        const pageNumbers = [];
        if (totalPages <= 7) {
          for (let i = 1; i <= totalPages; i++) pageNumbers.push(i);
        } else {
          pageNumbers.push(1);
          if (currentPage > 3) pageNumbers.push('...');
          const rangeStart = Math.max(2, currentPage - 1);
          const rangeEnd = Math.min(totalPages - 1, currentPage + 1);
          for (let i = rangeStart; i <= rangeEnd; i++) pageNumbers.push(i);
          if (currentPage < totalPages - 2) pageNumbers.push('...');
          pageNumbers.push(totalPages);
        }

        pageNumbers.forEach((item) => {
          if (item === '...') {
            buttonsHtml += `<span class="px-2 py-1 text-slate-400 select-none">…</span>`;
          } else {
            const isActive = item === currentPage;
            buttonsHtml += `
              <button
                type="button"
                data-page="${item}"
                class="min-w-[30px] px-2.5 py-1.5 rounded-md border text-[11px] font-semibold transition cursor-pointer ${
                  isActive
                    ? 'bg-[#0041A5] border-[#0041A5] text-white shadow-2xs'
                    : 'bg-white border-slate-300 text-[#1E293B] hover:bg-slate-100 hover:border-slate-400'
                }"
              >
                ${item}
              </button>
            `;
          }
        });

        buttonsHtml += `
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

        controlsEl.innerHTML = buttonsHtml;
      }

      function renderPersonnelDirectoryTable() {
        const tbody = document.getElementById('personnelDirectoryTableBody');
        const countBadge = document.getElementById('personnelDirectoryCountBadge');

        const filtered = getFilteredPersonnel();
        const totalItems = filtered.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));

        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
        const paginatedSlice = filtered.slice(startIndex, endIndex);

        countBadge.textContent = `${totalItems} ${totalItems === 1 ? 'record' : 'records'}`;

        if (totalItems === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="8" class="py-10 px-4 text-center">
                <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                  <i data-lucide="user-search" class="w-5 h-5"></i>
                </div>
                <p class="text-xs font-bold text-[#1E293B]">No Matching Personnel Found</p>
                <p class="text-[11px] text-[#64748B] mt-0.5">Try clearing your search terms or resetting the filter dropdowns.</p>
              </td>
            </tr>
          `;
          renderPaginationControls(0, 1, 0, 0);
          if (window.lucide) lucide.createIcons();
          return;
        }

        tbody.innerHTML = paginatedSlice
          .map((person) => {
            const fullName = getFullName(person);
            const isSelfOrRoot = person.isProtectedRootAdmin || person.id === CURRENT_ADMIN_ID;
            const isDeactivated = person.accountStatus === 'Deactivated';

            let accountActionBtnHtml = '';
            if (isSelfOrRoot) {
              accountActionBtnHtml = `
                <span class="px-2 py-1.5 rounded-md bg-slate-100 text-slate-500 text-[10px] font-semibold inline-flex items-center gap-1" title="Protected initial System Administrator account cannot be deactivated">
                  <i data-lucide="lock" class="w-3 h-3 text-[#0B2A5B]"></i>
                  <span>Protected</span>
                </span>
              `;
            } else if (isDeactivated) {
              accountActionBtnHtml = `
                <button
                  type="button"
                  data-action="activate"
                  data-id="${person.id}"
                  class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                  title="Activate Account"
                >
                  <i data-lucide="user-check" class="w-3 h-3"></i>
                  <span>Activate</span>
                </button>
              `;
            } else {
              accountActionBtnHtml = `
                <button
                  type="button"
                  data-action="deactivate"
                  data-id="${person.id}"
                  class="px-2.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                  title="Deactivate Account"
                >
                  <i data-lucide="user-x" class="w-3 h-3"></i>
                  <span>Deactivate</span>
                </button>
              `;
            }

            return `
              <tr class="hover:bg-slate-50/70 transition align-middle">
                <!-- Employee Name -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-blue-50 border border-blue-200 text-[#0041A5] font-bold text-[11px] flex items-center justify-center shrink-0">
                      ${getInitials(person)}
                    </span>
                    <div>
                      <p class="font-semibold text-[#1E293B]">${fullName}</p>
                      ${person.isProtectedRootAdmin ? '<span class="text-[10px] font-bold text-[#0041A5]">Initial System Administrator</span>' : ''}
                    </div>
                  </div>
                </td>

                <!-- Email Address -->
                <td class="py-3.5 px-4 text-[#475569] whitespace-nowrap">
                  ${person.email}
                </td>

                <!-- Employment Type -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  ${getEmploymentTypeBadge(person.employmentType)}
                </td>

                <!-- Employment Status -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  ${getEmploymentStatusBadge(person.employmentStatus)}
                </td>

                <!-- System Role -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  ${getSystemRoleBadge(person.systemRole, person.isProtectedRootAdmin)}
                </td>

                <!-- Account Status -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  ${getAccountStatusBadge(person.accountStatus)}
                </td>

                <!-- Date Added -->
                <td class="py-3.5 px-4 text-[#64748B] whitespace-nowrap">
                  ${formatShortDate(person.dateAdded)}
                </td>

                <!-- Actions -->
                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                  <div class="inline-flex items-center justify-end gap-1.5">
                    <button
                      type="button"
                      data-action="view"
                      data-id="${person.id}"
                      class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#0B2A5B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                      title="View Details"
                    >
                      <i data-lucide="eye" class="w-3 h-3 text-[#0041A5]"></i>
                      <span>View Details</span>
                    </button>

                    <button
                      type="button"
                      data-action="edit"
                      data-id="${person.id}"
                      class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                      title="Edit Personnel"
                    >
                      <i data-lucide="pencil" class="w-3 h-3 text-[#F59E0B]"></i>
                      <span>Edit</span>
                    </button>

                    ${accountActionBtnHtml}
                  </div>
                </td>
              </tr>
            `;
          })
          .join('');

        renderPaginationControls(totalItems, totalPages, startIndex, endIndex);
        if (window.lucide) lucide.createIcons();
      }

      // =========================================================================
      // 5. MODAL VISIBILITY & BACKGROUND SCROLL LOCK
      // =========================================================================
      function showModal(modalEl) {
        if (!modalEl) return;
        modalEl.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) lucide.createIcons();
      }

      function hideModal(modalEl) {
        if (!modalEl) return;
        modalEl.classList.add('hidden');
        const anyOpen = [
          document.getElementById('addPersonnelRecordModal'),
          document.getElementById('viewPersonnelDetailsModal'),
          document.getElementById('editPersonnelRecordModal'),
          document.getElementById('deactivateConfirmModal')
        ].some((el) => el && !el.classList.contains('hidden'));

        if (!anyOpen) {
          document.body.classList.remove('overflow-hidden');
        }
      }

      // =========================================================================
      // 6. ADD PERSONNEL MODAL & FRONTEND SIMULATION
      // =========================================================================
      function openAddModal() {
        const form = document.getElementById('addPersonnelRecordForm');
        const errorAlert = document.getElementById('addPersonnelErrorAlert');
        form.reset();
        errorAlert.classList.add('hidden');
        showModal(document.getElementById('addPersonnelRecordModal'));
        setTimeout(() => document.getElementById('addFirstNameInput')?.focus(), 50);
      }

      function closeAddModal() {
        hideModal(document.getElementById('addPersonnelRecordModal'));
      }

      function handleAddPersonnelSubmit(event) {
        event.preventDefault();

        const errorAlert = document.getElementById('addPersonnelErrorAlert');
        const errorText = document.getElementById('addPersonnelErrorText');

        const firstName = document.getElementById('addFirstNameInput').value.trim();
        const middleName = document.getElementById('addMiddleNameInput').value.trim();
        const lastName = document.getElementById('addLastNameInput').value.trim();
        const email = document.getElementById('addEmailInput').value.trim();
        const employmentType = document.getElementById('addEmploymentTypeInput').value;
        const employmentStatus = document.getElementById('addEmploymentStatusInput').value;
        const systemRole = document.getElementById('addSystemRoleInput').value;

        if (!firstName || !lastName || !email || !employmentType || !employmentStatus || !systemRole) {
          errorText.textContent = 'Please fill in all required fields marked with an asterisk (*).';
          errorAlert.classList.remove('hidden');
          return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
          errorText.textContent = 'Please enter a valid institutional email address.';
          errorAlert.classList.remove('hidden');
          return;
        }

        if (systemRole === 'Administrator') {
          errorText.textContent = 'Security Policy: Administrators cannot create another Administrator account.';
          errorAlert.classList.remove('hidden');
          return;
        }

        const duplicateEmail = personnelRecords.some(
          (p) => p.email.toLowerCase() === email.toLowerCase()
        );
        if (duplicateEmail) {
          errorText.textContent = 'A personnel record with this email address already exists.';
          errorAlert.classList.remove('hidden');
          return;
        }

        errorAlert.classList.add('hidden');

        const nextId = personnelRecords.reduce((max, item) => Math.max(max, item.id), 0) + 1;
        const newPerson = {
          id: nextId,
          firstName,
          middleName,
          lastName,
          email,
          employmentType,
          employmentStatus,
          systemRole,
          accountStatus: 'Pending Verification',
          dateAdded: '2026-12-15',
          isProtectedRootAdmin: false
        };

        personnelRecords.unshift(newPerson);
        currentPage = 1;

        closeAddModal();
        updateSummaryCards();
        renderPersonnelDirectoryTable();
        showToast(
          `Personnel record for ${getFullName(newPerson)} created. Account status set to Pending Verification (simulation only).`,
          'success'
        );
      }

      // =========================================================================
      // 7. VIEW PERSONNEL DETAILS MODAL
      // =========================================================================
      function openViewModal(personId) {
        const person = personnelRecords.find((p) => p.id === Number(personId));
        if (!person) return;

        const fullName = getFullName(person);

        document.getElementById('viewPersonnelAvatar').textContent = getInitials(person);
        document.getElementById('view-personnel-modal-title').textContent = fullName;
        document.getElementById('viewPersonnelEmailSub').textContent = person.email;

        const protectedBadge = document.getElementById('viewProtectedBadge');
        protectedBadge.classList.toggle('hidden', !person.isProtectedRootAdmin);

        document.getElementById('viewFullNameText').textContent = fullName;
        document.getElementById('viewEmailText').textContent = person.email;
        document.getElementById('viewEmploymentTypeText').textContent = person.employmentType;
        document.getElementById('viewEmploymentStatusBadge').innerHTML = getEmploymentStatusBadge(person.employmentStatus);
        document.getElementById('viewSystemRoleBadge').innerHTML = getSystemRoleBadge(person.systemRole, person.isProtectedRootAdmin);
        document.getElementById('viewAccountStatusBadge').innerHTML = getAccountStatusBadge(person.accountStatus);
        document.getElementById('viewDateAddedText').textContent = formatLongDate(person.dateAdded);

        let policyText = 'Standard verified personnel login enabled.';
        if (person.isProtectedRootAdmin) {
          policyText = 'Initial System Administrator account. Role modification and deactivation are permanently locked.';
        } else if (person.accountStatus === 'Pending Verification') {
          policyText = 'Awaiting email verification link confirmation prior to initial system login.';
        } else if (person.accountStatus === 'Deactivated') {
          policyText = 'System login suspended by administrator. Account requires reactivation to restore access.';
        }
        document.getElementById('viewAccountPolicyText').textContent = policyText;

        showModal(document.getElementById('viewPersonnelDetailsModal'));
      }

      function closeViewModal() {
        hideModal(document.getElementById('viewPersonnelDetailsModal'));
      }

      // =========================================================================
      // 8. EDIT PERSONNEL MODAL
      // =========================================================================
      function openEditModal(personId) {
        const person = personnelRecords.find((p) => p.id === Number(personId));
        if (!person) return;

        const errorAlert = document.getElementById('editPersonnelErrorAlert');
        errorAlert.classList.add('hidden');

        document.getElementById('editPersonnelIdInput').value = person.id;
        document.getElementById('editFirstNameInput').value = person.firstName;
        document.getElementById('editMiddleNameInput').value = person.middleName || '';
        document.getElementById('editLastNameInput').value = person.lastName;
        document.getElementById('editEmailInput').value = person.email;
        document.getElementById('editEmploymentTypeInput').value = person.employmentType;

        const empStatusSelect = document.getElementById('editEmploymentStatusInput');
        const roleSelect = document.getElementById('editSystemRoleInput');
        const adminOption = document.getElementById('editRoleAdminOption');
        const protectedNotice = document.getElementById('editProtectedAdminNotice');

        empStatusSelect.value = person.employmentStatus;

        if (person.isProtectedRootAdmin) {
          adminOption.disabled = false;
          roleSelect.value = 'Administrator';
          roleSelect.disabled = true;
          empStatusSelect.disabled = true;
          protectedNotice.classList.remove('hidden');
        } else {
          adminOption.disabled = true;
          roleSelect.value = person.systemRole;
          roleSelect.disabled = false;
          empStatusSelect.disabled = false;
          protectedNotice.classList.add('hidden');
        }

        showModal(document.getElementById('editPersonnelRecordModal'));
        setTimeout(() => document.getElementById('editFirstNameInput')?.focus(), 50);
      }

      function closeEditModal() {
        hideModal(document.getElementById('editPersonnelRecordModal'));
      }

      function handleEditPersonnelSubmit(event) {
        event.preventDefault();

        const errorAlert = document.getElementById('editPersonnelErrorAlert');
        const errorText = document.getElementById('editPersonnelErrorText');

        const id = Number(document.getElementById('editPersonnelIdInput').value);
        const person = personnelRecords.find((p) => p.id === id);
        if (!person) return;

        const firstName = document.getElementById('editFirstNameInput').value.trim();
        const middleName = document.getElementById('editMiddleNameInput').value.trim();
        const lastName = document.getElementById('editLastNameInput').value.trim();
        const email = document.getElementById('editEmailInput').value.trim();
        const employmentType = document.getElementById('editEmploymentTypeInput').value;
        const employmentStatus = document.getElementById('editEmploymentStatusInput').value;
        const systemRole = document.getElementById('editSystemRoleInput').value;

        if (!firstName || !lastName || !email || !employmentType || !employmentStatus || !systemRole) {
          errorText.textContent = 'Please complete all required fields marked with an asterisk (*).';
          errorAlert.classList.remove('hidden');
          return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
          errorText.textContent = 'Please enter a valid email address.';
          errorAlert.classList.remove('hidden');
          return;
        }

        const duplicateEmail = personnelRecords.some(
          (p) => p.id !== id && p.email.toLowerCase() === email.toLowerCase()
        );
        if (duplicateEmail) {
          errorText.textContent = 'Another personnel record is already using this email address.';
          errorAlert.classList.remove('hidden');
          return;
        }

        if (!person.isProtectedRootAdmin && systemRole === 'Administrator') {
          errorText.textContent = 'Security Policy: Elevated Administrator role cannot be assigned here.';
          errorAlert.classList.remove('hidden');
          return;
        }

        errorAlert.classList.add('hidden');

        person.firstName = firstName;
        person.middleName = middleName;
        person.lastName = lastName;
        person.email = email;
        person.employmentType = employmentType;
        if (!person.isProtectedRootAdmin) {
          person.employmentStatus = employmentStatus;
          person.systemRole = systemRole;
        }

        closeEditModal();
        updateSummaryCards();
        renderPersonnelDirectoryTable();
        showToast(`Personnel record for ${getFullName(person)} updated (frontend simulation).`, 'success');
      }

      // =========================================================================
      // 9. ACCOUNT ACTIVATION & DEACTIVATION WORKFLOW
      // =========================================================================
      function handleActivateAccount(personId) {
        const person = personnelRecords.find((p) => p.id === Number(personId));
        if (!person) return;

        person.accountStatus = 'Verified';
        updateSummaryCards();
        renderPersonnelDirectoryTable();
        showToast(`Account for ${getFullName(person)} has been activated (frontend simulation).`, 'success');
      }

      function openDeactivateModal(personId) {
        const person = personnelRecords.find((p) => p.id === Number(personId));
        if (!person) return;

        if (person.isProtectedRootAdmin || person.id === CURRENT_ADMIN_ID) {
          showToast('Security Policy: The initial System Administrator account cannot be deactivated.', 'error');
          return;
        }

        pendingDeactivateId = person.id;
        document.getElementById('deactivateTargetName').textContent = getFullName(person);
        document.getElementById('deactivateTargetMeta').textContent = `${person.email} • ${person.systemRole}`;

        showModal(document.getElementById('deactivateConfirmModal'));
      }

      function closeDeactivateModal() {
        pendingDeactivateId = null;
        hideModal(document.getElementById('deactivateConfirmModal'));
      }

      function confirmDeactivateAccount() {
        if (!pendingDeactivateId) return;
        const person = personnelRecords.find((p) => p.id === pendingDeactivateId);
        if (!person || person.isProtectedRootAdmin || person.id === CURRENT_ADMIN_ID) {
          closeDeactivateModal();
          return;
        }

        person.accountStatus = 'Deactivated';
        const name = getFullName(person);

        closeDeactivateModal();
        updateSummaryCards();
        renderPersonnelDirectoryTable();
        showToast(`Account for ${name} has been deactivated (frontend simulation).`, 'success');
      }

      // =========================================================================
      // 10. TOAST NOTIFICATION HELPER
      // =========================================================================
      function showToast(message, variant) {
        const banner = document.getElementById('personnelToastBanner');
        const msgEl = document.getElementById('personnelToastMessage');
        const iconEl = document.getElementById('personnelToastIcon');
        const closeBtn = document.getElementById('closePersonnelToastBtn');
        if (!banner || !msgEl) return;

        msgEl.textContent = message;
        banner.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-900', 'bg-rose-50', 'border-rose-200', 'text-rose-900');

        if (variant === 'error') {
          banner.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-900');
          iconEl.setAttribute('data-lucide', 'alert-circle');
          iconEl.className = 'w-4 h-4 text-rose-700 shrink-0';
          closeBtn.className = 'text-rose-700 hover:text-rose-950 cursor-pointer';
        } else {
          banner.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-900');
          iconEl.setAttribute('data-lucide', 'check-circle-2');
          iconEl.className = 'w-4 h-4 text-emerald-700 shrink-0';
          closeBtn.className = 'text-emerald-700 hover:text-emerald-950 cursor-pointer';
        }

        if (window.lucide) lucide.createIcons();
      }

      function hideToast() {
        document.getElementById('personnelToastBanner')?.classList.add('hidden');
      }

      // =========================================================================
      // 11. EVENT LISTENERS REGISTRATION (NO INLINE HANDLERS)
      // =========================================================================
      document.addEventListener('DOMContentLoaded', function () {
        // Initial Render
        updateSummaryCards();
        renderPersonnelDirectoryTable();
        if (window.lucide) lucide.createIcons();

        // Toast Dismiss
        document.getElementById('closePersonnelToastBtn')?.addEventListener('click', hideToast);

        // Search & Filter Controls (reset to page 1 on filter change)
        const handleFilterUpdate = () => {
          currentPage = 1;
          renderPersonnelDirectoryTable();
        };
        document.getElementById('personnelSearchInput')?.addEventListener('input', handleFilterUpdate);
        document.getElementById('filterEmploymentType')?.addEventListener('change', handleFilterUpdate);
        document.getElementById('filterEmploymentStatus')?.addEventListener('change', handleFilterUpdate);
        document.getElementById('filterSystemRole')?.addEventListener('change', handleFilterUpdate);
        document.getElementById('filterAccountStatus')?.addEventListener('change', handleFilterUpdate);
        document.getElementById('resetPersonnelFiltersBtn')?.addEventListener('click', resetAllFilters);

        // Pagination Page Size Selector
        document.getElementById('personnelPageSizeSelect')?.addEventListener('change', function (event) {
          itemsPerPage = Number(event.target.value) || 5;
          currentPage = 1;
          renderPersonnelDirectoryTable();
        });

        // Pagination Button Click Delegation
        document.getElementById('personnelPaginationControls')?.addEventListener('click', function (event) {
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
          renderPersonnelDirectoryTable();
        });

        // Add Personnel Modal Controls
        document.getElementById('openAddPersonnelModalBtn')?.addEventListener('click', openAddModal);
        document.getElementById('closeAddPersonnelTopBtn')?.addEventListener('click', closeAddModal);
        document.getElementById('cancelAddPersonnelBtn')?.addEventListener('click', closeAddModal);
        document.getElementById('addPersonnelBackdrop')?.addEventListener('click', closeAddModal);
        document.getElementById('addPersonnelRecordForm')?.addEventListener('submit', handleAddPersonnelSubmit);

        // View Details Modal Controls
        document.getElementById('closeViewPersonnelTopBtn')?.addEventListener('click', closeViewModal);
        document.getElementById('closeViewPersonnelFooterBtn')?.addEventListener('click', closeViewModal);
        document.getElementById('viewPersonnelBackdrop')?.addEventListener('click', closeViewModal);

        // Edit Personnel Modal Controls
        document.getElementById('closeEditPersonnelTopBtn')?.addEventListener('click', closeEditModal);
        document.getElementById('cancelEditPersonnelBtn')?.addEventListener('click', closeEditModal);
        document.getElementById('editPersonnelBackdrop')?.addEventListener('click', closeEditModal);
        document.getElementById('editPersonnelRecordForm')?.addEventListener('submit', handleEditPersonnelSubmit);

        // Deactivate Confirmation Modal Controls
        document.getElementById('closeDeactivateTopBtn')?.addEventListener('click', closeDeactivateModal);
        document.getElementById('cancelDeactivateBtn')?.addEventListener('click', closeDeactivateModal);
        document.getElementById('deactivateBackdrop')?.addEventListener('click', closeDeactivateModal);
        document.getElementById('confirmDeactivateBtn')?.addEventListener('click', confirmDeactivateAccount);

        // Event Delegation for Dynamic Table Action Buttons
        document.getElementById('personnelDirectoryTableBody')?.addEventListener('click', function (event) {
          const actionBtn = event.target.closest('button[data-action]');
          if (!actionBtn) return;

          const action = actionBtn.getAttribute('data-action');
          const id = actionBtn.getAttribute('data-id');

          if (action === 'view') {
            openViewModal(id);
          } else if (action === 'edit') {
            openEditModal(id);
          } else if (action === 'activate') {
            handleActivateAccount(id);
          } else if (action === 'deactivate') {
            openDeactivateModal(id);
          }
        });

        // Global Escape Key Handler to Close Active Modals
        document.addEventListener('keydown', function (event) {
          if (event.key === 'Escape') {
            closeAddModal();
            closeViewModal();
            closeEditModal();
            closeDeactivateModal();
          }
        });
      });
    })();
  </script>
@endpush