@extends('layouts.main')

@section('title', 'Personnel Management')
@section('breadcrumb', 'Dashboard / Personnel Management')
@section('page_title', 'Personnel Management')

@section('content')
  <style>
    .hr-per-page {
      font-family: 'Frutiger', sans-serif;
    }

    .hr-per-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .hr-per-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .hr-per-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .hr-per-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>

  <div class="hr-per-page space-y-5 text-[#1E293B] overflow-x-hidden">
    <!-- ===================================================================== -->
    <!-- 1. PAGE HEADER                                                        -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Personnel Management</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Demonstration Personnel Records</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            Manage and maintain personnel information and employment records across TESDA NIR.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            onclick="refreshHrPersonnelRecords()"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Refresh</span>
          </button>

          <button
            type="button"
            onclick="openHrAddPersonnelModal()"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
            <span>Add Personnel</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. PERSONNEL SUMMARY CARDS                                            -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5 sm:gap-4">
      <!-- 1. Total Personnel -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0B2A5B] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Total Personnel</p>
            <p id="hrPerCardTotal" class="text-2xl font-bold text-[#0B2A5B] mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">All recorded staff entries</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-slate-100 text-[#0B2A5B] flex items-center justify-center shrink-0">
            <i data-lucide="users" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- 2. Active Personnel -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-emerald-600 p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Active Personnel</p>
            <p id="hrPerCardActive" class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">Currently active employment</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <i data-lucide="user-check" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- 3. Permanent Employees -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#0041A5] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">Permanent Employees</p>
            <p id="hrPerCardPermanent" class="text-2xl font-bold text-[#0041A5] mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">Plantilla appointments</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
            <i data-lucide="shield-check" class="w-4 h-4"></i>
          </div>
        </div>
      </div>

      <!-- 4. JO / COS Employees -->
      <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-[#F59E0B] p-4 shadow-xs">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-medium text-[#64748B]">JO / COS Employees</p>
            <p id="hrPerCardJoCos" class="text-2xl font-bold text-amber-700 mt-1 tabular-nums">0</p>
            <p class="text-[11px] text-[#64748B] mt-1">Job Order &amp; Contract of Service</p>
          </div>
          <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
            <i data-lucide="briefcase" class="w-4 h-4"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. PERSONNEL FILTERS                                                  -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Personnel Filters</h2>
        </div>
        <span id="hrPerFilterStatusLabel" class="text-[11px] font-semibold text-[#64748B]">All Types • All Statuses</span>
      </div>

      <form id="hrPersonnelFilterForm" onsubmit="event.preventDefault(); applyHrPersonnelFilters();" class="space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
          <!-- Employment Type -->
          <div class="lg:col-span-4">
            <label for="hrPerFilterType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Employment Type
            </label>
            <select
              id="hrPerFilterType"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Permanent">Permanent</option>
              <option value="Casual">Casual</option>
              <option value="Contract of Service (COS)">Contract of Service (COS)</option>
              <option value="Job Order (JO)">Job Order (JO)</option>
            </select>
          </div>

          <!-- Employment Status -->
          <div class="lg:col-span-3">
            <label for="hrPerFilterStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Employment Status
            </label>
            <select
              id="hrPerFilterStatus"
              class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
              <option value="All" selected>All</option>
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
              <option value="Resigned">Resigned</option>
              <option value="Retired">Retired</option>
            </select>
          </div>

          <!-- Search Name, Email, or Employee Number -->
          <div class="sm:col-span-2 lg:col-span-5">
            <label for="hrPerFilterSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
              Search Personnel
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
              </span>
              <input
                type="text"
                id="hrPerFilterSearch"
                placeholder="Search by name, email, or employee number..."
                class="w-full pl-8 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
          <button
            type="button"
            onclick="clearHrPersonnelFilters()"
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
    <!-- 4. PERSONNEL RECORDS TABLE                                            -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="clipboard-list" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Personnel Records</h2>
          <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#475569] border border-slate-200">
            Demonstration Data
          </span>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 text-xs">
          <span id="hrPerResultSummary" class="text-[11px] font-semibold text-[#64748B]">Showing 0 records</span>
          <button
            type="button"
            onclick="toggleHrPersonnelSort('fullName')"
            class="px-2.5 py-1 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 rounded-md text-[11px] font-semibold inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="arrow-up-down" class="w-3 h-3 text-[#0041A5]"></i>
            <span id="hrPerSortLabel">Sort: Name (A–Z)</span>
          </button>
        </div>
      </div>

      <div class="overflow-x-auto hr-per-scroll">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold whitespace-nowrap">
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrPersonnelSort('fullName')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Personnel Name</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrPersonnelSort('employeeNumber')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Employee Number</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrPersonnelSort('employmentType')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Employment Type</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrPersonnelSort('employmentStatus')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Employment Status</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrPersonnelSort('email')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Email Address</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4">
                <button type="button" onclick="toggleHrPersonnelSort('dateAdded')" class="inline-flex items-center gap-1 hover:text-[#0B2A5B] font-semibold cursor-pointer">
                  <span>Date Added</span>
                  <i data-lucide="chevrons-up-down" class="w-3 h-3 text-[#0041A5]"></i>
                </button>
              </th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="hrPersonnelTableBody" class="divide-y divide-slate-100">
            <!-- Populated via JavaScript -->
          </tbody>
        </table>
      </div>

      <!-- Pagination Bar -->
      <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <p id="hrPerPaginationText" class="text-[11px] text-[#64748B]">Page 1 of 1</p>

        <div class="flex items-center gap-1.5">
          <button
            type="button"
            id="hrPerPrevPageBtn"
            onclick="changeHrPersonnelPage(hrPerCurrentPage - 1)"
            class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 disabled:opacity-45 disabled:pointer-events-none text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Previous</span>
          </button>

          <div id="hrPerPageButtons" class="flex items-center gap-1"></div>

          <button
            type="button"
            id="hrPerNextPageBtn"
            onclick="changeHrPersonnelPage(hrPerCurrentPage + 1)"
            class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 disabled:opacity-45 disabled:pointer-events-none text-[#1E293B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
          >
            <span>Next</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#0041A5]"></i>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 5. ADD PERSONNEL MODAL                                                -->
  <!-- ===================================================================== -->
  <div id="hrAddPersonnelModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="hrAddModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeHrAddPersonnelModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-xl rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="hrAddModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Add Personnel</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Enter personnel record details for TESDA NIR.</p>
          </div>
          <button
            type="button"
            onclick="closeHrAddPersonnelModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Add Personnel modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <form id="hrAddPersonnelForm" onsubmit="event.preventDefault(); submitHrAddPersonnel();" class="p-5 space-y-3.5 text-xs max-h-[75vh] overflow-y-auto hr-per-scroll" novalidate>
          <div id="hrAddFormErrors" class="hidden p-3 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-[11px] font-medium space-y-1"></div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <label for="hrAddFirstName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                First Name <span class="text-rose-600">*</span>
              </label>
              <input
                type="text"
                id="hrAddFirstName"
                placeholder="e.g., Juan"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>

            <div>
              <label for="hrAddMiddleName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Middle Name <span class="text-slate-400 font-normal normal-case">(Optional)</span>
              </label>
              <input
                type="text"
                id="hrAddMiddleName"
                placeholder="e.g., Santos"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>

            <div>
              <label for="hrAddLastName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Last Name <span class="text-rose-600">*</span>
              </label>
              <input
                type="text"
                id="hrAddLastName"
                placeholder="e.g., Dela Cruz"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label for="hrAddEmpNumber" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Employee Number <span class="text-rose-600">*</span>
              </label>
              <input
                type="text"
                id="hrAddEmpNumber"
                placeholder="e.g., TESDA-NIR-0325"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>

            <div>
              <label for="hrAddEmail" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Email Address <span class="text-rose-600">*</span>
              </label>
              <input
                type="email"
                id="hrAddEmail"
                placeholder="name@tesda.gov.ph"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label for="hrAddEmpType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Employment Type <span class="text-rose-600">*</span>
              </label>
              <select
                id="hrAddEmpType"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
                <option value="">Select Type</option>
                <option value="Permanent">Permanent</option>
                <option value="Casual">Casual</option>
                <option value="Contract of Service (COS)">Contract of Service (COS)</option>
                <option value="Job Order (JO)">Job Order (JO)</option>
              </select>
            </div>

            <div>
              <label for="hrAddEmpStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Employment Status <span class="text-rose-600">*</span>
              </label>
              <select
                id="hrAddEmpStatus"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
                <option value="Active" selected>Active</option>
                <option value="Inactive">Inactive</option>
                <option value="Resigned">Resigned</option>
                <option value="Retired">Retired</option>
              </select>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
            <button
              type="button"
              onclick="closeHrAddPersonnelModal()"
              class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="save" class="w-3.5 h-3.5"></i>
              <span>Save Personnel</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 6. PERSONNEL DETAILS MODAL                                            -->
  <!-- ===================================================================== -->
  <div id="hrViewPersonnelModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="hrViewModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeHrViewPersonnelModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="hrViewModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Personnel Details</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Authorized personnel record overview.</p>
          </div>
          <button
            type="button"
            onclick="closeHrViewPersonnelModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Personnel Details modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="p-5 space-y-4 text-xs max-h-[75vh] overflow-y-auto hr-per-scroll">
          <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
            <div>
              <p class="text-[11px] text-[#64748B]">Full Name</p>
              <p id="hrViewFullName" class="text-sm font-bold text-[#0B2A5B] mt-0.5"></p>
              <p id="hrViewEmpNumber" class="text-[11px] text-[#64748B] tabular-nums"></p>
            </div>
            <span id="hrViewStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"></span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <div>
              <p class="text-[11px] text-[#64748B]">Email Address</p>
              <p id="hrViewEmail" class="font-semibold text-[#1E293B] mt-0.5 break-all"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Employment Status</p>
              <p id="hrViewEmpStatus" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Employment Type</p>
              <p id="hrViewEmpType" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
            <div>
              <p class="text-[11px] text-[#64748B]">Date Added</p>
              <p id="hrViewDateAdded" class="font-semibold text-[#1E293B] mt-0.5"></p>
            </div>
          </div>
        </div>

        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
          <button
            type="button"
            onclick="closeHrViewPersonnelModal()"
            class="px-4 py-1.5 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-md transition cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 7. EDIT PERSONNEL MODAL                                               -->
  <!-- ===================================================================== -->
  <div id="hrEditPersonnelModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="hrEditModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" onclick="closeHrEditPersonnelModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-xl rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="hrEditModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Edit Personnel</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Update authorized personnel information and employment details.</p>
          </div>
          <button
            type="button"
            onclick="closeHrEditPersonnelModal()"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Edit Personnel modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <form id="hrEditPersonnelForm" onsubmit="event.preventDefault(); submitHrEditPersonnel();" class="p-5 space-y-3.5 text-xs max-h-[75vh] overflow-y-auto hr-per-scroll" novalidate>
          <input type="hidden" id="hrEditRecordId">
          <div id="hrEditFormErrors" class="hidden p-3 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-[11px] font-medium space-y-1"></div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <label for="hrEditFirstName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                First Name <span class="text-rose-600">*</span>
              </label>
              <input
                type="text"
                id="hrEditFirstName"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>

            <div>
              <label for="hrEditMiddleName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Middle Name
              </label>
              <input
                type="text"
                id="hrEditMiddleName"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>

            <div>
              <label for="hrEditLastName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Last Name <span class="text-rose-600">*</span>
              </label>
              <input
                type="text"
                id="hrEditLastName"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label for="hrEditEmpNumber" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Employee Number <span class="text-rose-600">*</span>
              </label>
              <input
                type="text"
                id="hrEditEmpNumber"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>

            <div>
              <label for="hrEditEmail" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Email Address <span class="text-rose-600">*</span>
              </label>
              <input
                type="email"
                id="hrEditEmail"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label for="hrEditEmpType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Employment Type <span class="text-rose-600">*</span>
              </label>
              <select
                id="hrEditEmpType"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
                <option value="Permanent">Permanent</option>
                <option value="Casual">Casual</option>
                <option value="Contract of Service (COS)">Contract of Service (COS)</option>
                <option value="Job Order (JO)">Job Order (JO)</option>
              </select>
            </div>

            <div>
              <label for="hrEditEmpStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Employment Status <span class="text-rose-600">*</span>
              </label>
              <select
                id="hrEditEmpStatus"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15"
              >
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
                <option value="Resigned">Resigned</option>
                <option value="Retired">Retired</option>
              </select>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
            <button
              type="button"
              onclick="closeHrEditPersonnelModal()"
              class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="check" class="w-3.5 h-3.5"></i>
              <span>Save Changes</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 8. TOAST NOTIFICATION CONTAINER                                       -->
  <!-- ===================================================================== -->
  <div id="hrPerToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    const HR_PERSONNEL_SEED = [
      {
        id: 'PER-001',
        firstName: 'Roberto',
        middleName: 'Garcia',
        lastName: 'Villanueva',
        employeeNumber: 'TESDA-NIR-0104',
        employmentType: 'Permanent',
        employmentStatus: 'Active',
        email: 'roberto.villanueva@tesda.gov.ph',
        dateAdded: '2025-03-10'
      },
      {
        id: 'PER-002',
        firstName: 'Maria Lourdes',
        middleName: 'Cruz',
        lastName: 'Santos',
        employeeNumber: 'TESDA-NIR-0108',
        employmentType: 'Permanent',
        employmentStatus: 'Active',
        email: 'marialourdes.santos@tesda.gov.ph',
        dateAdded: '2025-04-02'
      },
      {
        id: 'PER-003',
        firstName: 'Rowena',
        middleName: 'Salazar',
        lastName: 'Magbanua',
        employeeNumber: 'TESDA-NIR-0218',
        employmentType: 'Permanent',
        employmentStatus: 'Active',
        email: 'rowena.magbanua@tesda.gov.ph',
        dateAdded: '2025-05-14'
      },
      {
        id: 'PER-004',
        firstName: 'Juan Miguel',
        middleName: 'Reyes',
        lastName: 'Dela Cruz',
        employeeNumber: 'TESDA-NIR-0211',
        employmentType: 'Permanent',
        employmentStatus: 'Active',
        email: 'juanmiguel.delacruz@tesda.gov.ph',
        dateAdded: '2025-06-19'
      },
      {
        id: 'PER-005',
        firstName: 'Angela Mae',
        middleName: 'Torres',
        lastName: 'Navarro',
        employeeNumber: 'TESDA-NIR-0225',
        employmentType: 'Contract of Service (COS)',
        employmentStatus: 'Active',
        email: 'angelamae.navarro@tesda.gov.ph',
        dateAdded: '2025-08-05'
      },
      {
        id: 'PER-006',
        firstName: 'Clarissa',
        middleName: 'Mercado',
        lastName: 'Mendoza',
        employeeNumber: 'TESDA-NIR-0302',
        employmentType: 'Permanent',
        employmentStatus: 'Active',
        email: 'clarissa.mendoza@tesda.gov.ph',
        dateAdded: '2025-09-12'
      },
      {
        id: 'PER-007',
        firstName: 'Ana Patricia',
        middleName: 'Luna',
        lastName: 'Reyes',
        employeeNumber: 'TESDA-NIR-0312',
        employmentType: 'Contract of Service (COS)',
        employmentStatus: 'Active',
        email: 'anapatricia.reyes@tesda.gov.ph',
        dateAdded: '2025-11-03'
      },
      {
        id: 'PER-008',
        firstName: 'Carlos Eduardo',
        middleName: 'Tan',
        lastName: 'Lim',
        employeeNumber: 'TESDA-NIR-0309',
        employmentType: 'Job Order (JO)',
        employmentStatus: 'Active',
        email: 'carloseduardo.lim@tesda.gov.ph',
        dateAdded: '2026-01-19'
      },
      {
        id: 'PER-009',
        firstName: 'Derrick John',
        middleName: 'Pineda',
        lastName: 'Alcala',
        employeeNumber: 'TESDA-NIR-0317',
        employmentType: 'Casual',
        employmentStatus: 'Inactive',
        email: 'derrickjohn.alcala@tesda.gov.ph',
        dateAdded: '2026-02-24'
      },
      {
        id: 'PER-010',
        firstName: 'Ma. Theresa',
        middleName: 'Bautista',
        lastName: 'Velasco',
        employeeNumber: 'TESDA-NIR-0234',
        employmentType: 'Permanent',
        employmentStatus: 'Retired',
        email: 'matheresa.velasco@tesda.gov.ph',
        dateAdded: '2025-07-22'
      },
      {
        id: 'PER-011',
        firstName: 'Patrick Dean',
        middleName: 'Morales',
        lastName: 'Solis',
        employeeNumber: 'TESDA-NIR-0231',
        employmentType: 'Job Order (JO)',
        employmentStatus: 'Active',
        email: 'patrickdean.solis@tesda.gov.ph',
        dateAdded: '2026-04-10'
      },
      {
        id: 'PER-012',
        firstName: 'Lorna',
        middleName: 'Dizon',
        lastName: 'Castillo',
        employeeNumber: 'TESDA-NIR-0115',
        employmentType: 'Contract of Service (COS)',
        employmentStatus: 'Resigned',
        email: 'lorna.castillo@tesda.gov.ph',
        dateAdded: '2025-10-08'
      }
    ];

    const HR_PER_PAGE_SIZE = 6;

    let hrPersonnelRecords = HR_PERSONNEL_SEED.map((item) => ({ ...item }));
    let hrFilteredPersonnel = [];
    let hrPerCurrentPage = 1;
    let hrPerSortField = 'fullName';
    let hrPerSortAsc = true;

    function escapeHrPerHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function buildHrFullName(rec) {
      const first = (rec.firstName || '').trim();
      const middle = (rec.middleName || '').trim();
      const last = (rec.lastName || '').trim();
      return [first, middle, last].filter(Boolean).join(' ');
    }

    function formatHrPerDate(isoStr) {
      if (!isoStr) return '—';
      const parts = isoStr.split('-');
      if (parts.length !== 3) return isoStr;
      const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      if (Number.isNaN(d.getTime())) return isoStr;
      return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function getHrEmpStatusBadgeHtml(status) {
      switch (status) {
        case 'Active':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Active</span>';
        case 'Inactive':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-[#475569] border border-slate-200">Inactive</span>';
        case 'Resigned':
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">Resigned</span>';
        case 'Retired':
        default:
          return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Retired</span>';
      }
    }

    function updateHrPersonnelSummaryCards() {
      const total = hrPersonnelRecords.length;
      const active = hrPersonnelRecords.filter((r) => r.employmentStatus === 'Active').length;
      const permanent = hrPersonnelRecords.filter((r) => r.employmentType === 'Permanent').length;
      const joCos = hrPersonnelRecords.filter(
        (r) => r.employmentType === 'Job Order (JO)' || r.employmentType === 'Contract of Service (COS)'
      ).length;

      const totalEl = document.getElementById('hrPerCardTotal');
      const activeEl = document.getElementById('hrPerCardActive');
      const permEl = document.getElementById('hrPerCardPermanent');
      const joCosEl = document.getElementById('hrPerCardJoCos');

      if (totalEl) totalEl.textContent = String(total);
      if (activeEl) activeEl.textContent = String(active);
      if (permEl) permEl.textContent = String(permanent);
      if (joCosEl) joCosEl.textContent = String(joCos);
    }

    function getHrPerFilters() {
      return {
        employmentType: document.getElementById('hrPerFilterType')?.value || 'All',
        employmentStatus: document.getElementById('hrPerFilterStatus')?.value || 'All',
        search: (document.getElementById('hrPerFilterSearch')?.value || '').trim().toLowerCase()
      };
    }

    function updateHrPerFilterLabel(filters) {
      const labelEl = document.getElementById('hrPerFilterStatusLabel');
      if (!labelEl) return;

      const typePart = filters.employmentType === 'All' ? 'All Types' : filters.employmentType;
      const statusPart = filters.employmentStatus === 'All' ? 'All Statuses' : filters.employmentStatus;
      const searchPart = filters.search ? ` • Search: "${filters.search}"` : '';

      labelEl.textContent = `${typePart} • ${statusPart}${searchPart}`;
    }

    function sortHrPersonnelList(list) {
      const sorted = [...list];
      sorted.sort((a, b) => {
        let valA = '';
        let valB = '';

        if (hrPerSortField === 'fullName') {
          valA = buildHrFullName(a).toLowerCase();
          valB = buildHrFullName(b).toLowerCase();
        } else {
          valA = String(a[hrPerSortField] ?? '').toLowerCase();
          valB = String(b[hrPerSortField] ?? '').toLowerCase();
        }

        const cmp = valA.localeCompare(valB);
        if (cmp === 0) {
          return a.employeeNumber.localeCompare(b.employeeNumber);
        }
        return hrPerSortAsc ? cmp : -cmp;
      });
      return sorted;
    }

    function toggleHrPersonnelSort(field) {
      if (hrPerSortField === field) {
        hrPerSortAsc = !hrPerSortAsc;
      } else {
        hrPerSortField = field;
        hrPerSortAsc = true;
      }

      const labels = {
        fullName: 'Name',
        employeeNumber: 'Emp #',
        employmentType: 'Type',
        employmentStatus: 'Status',
        email: 'Email',
        dateAdded: 'Date Added'
      };
      const labelEl = document.getElementById('hrPerSortLabel');
      if (labelEl) {
        labelEl.textContent = `Sort: ${labels[field] || field} (${hrPerSortAsc ? 'A–Z' : 'Z–A'})`;
      }

      hrFilteredPersonnel = sortHrPersonnelList(hrFilteredPersonnel);
      renderHrPersonnelTable();
    }

    function computeFilteredPersonnel() {
      const filters = getHrPerFilters();
      updateHrPerFilterLabel(filters);

      const matched = hrPersonnelRecords.filter((rec) => {
        if (filters.employmentType !== 'All' && rec.employmentType !== filters.employmentType) return false;
        if (filters.employmentStatus !== 'All' && rec.employmentStatus !== filters.employmentStatus) return false;

        if (filters.search) {
          const fullName = buildHrFullName(rec).toLowerCase();
          const email = (rec.email || '').toLowerCase();
          const empNum = (rec.employeeNumber || '').toLowerCase();
          if (!fullName.includes(filters.search) && !email.includes(filters.search) && !empNum.includes(filters.search)) {
            return false;
          }
        }

        return true;
      });

      hrFilteredPersonnel = sortHrPersonnelList(matched);
    }

    function applyHrPersonnelFilters(resetPage = true) {
      if (resetPage) hrPerCurrentPage = 1;
      computeFilteredPersonnel();
      renderHrPersonnelTable();
    }

    function clearHrPersonnelFilters() {
      const typeEl = document.getElementById('hrPerFilterType');
      const statusEl = document.getElementById('hrPerFilterStatus');
      const searchEl = document.getElementById('hrPerFilterSearch');

      if (typeEl) typeEl.value = 'All';
      if (statusEl) statusEl.value = 'All';
      if (searchEl) searchEl.value = '';

      hrPerCurrentPage = 1;
      computeFilteredPersonnel();
      renderHrPersonnelTable();
      showHrPerToast('Personnel filters cleared.', 'info');
    }

    function refreshHrPersonnelRecords() {
      updateHrPersonnelSummaryCards();
      computeFilteredPersonnel();
      renderHrPersonnelTable();
      showHrPerToast('Personnel records and summary counts refreshed.', 'info');
    }

    function changeHrPersonnelPage(page) {
      const totalPages = Math.max(1, Math.ceil(hrFilteredPersonnel.length / HR_PER_PAGE_SIZE));
      if (page < 1 || page > totalPages) return;
      hrPerCurrentPage = page;
      renderHrPersonnelTable();
    }

    function renderHrPersonnelTable() {
      const tbody = document.getElementById('hrPersonnelTableBody');
      const summaryEl = document.getElementById('hrPerResultSummary');
      const pageTextEl = document.getElementById('hrPerPaginationText');
      const pageBtnsEl = document.getElementById('hrPerPageButtons');
      const prevBtn = document.getElementById('hrPerPrevPageBtn');
      const nextBtn = document.getElementById('hrPerNextPageBtn');

      if (!tbody) return;

      const totalCount = hrFilteredPersonnel.length;
      const totalPages = Math.max(1, Math.ceil(totalCount / HR_PER_PAGE_SIZE));
      if (hrPerCurrentPage > totalPages) hrPerCurrentPage = totalPages;

      const startIdx = (hrPerCurrentPage - 1) * HR_PER_PAGE_SIZE;
      const pageRows = hrFilteredPersonnel.slice(startIdx, startIdx + HR_PER_PAGE_SIZE);

      if (summaryEl) {
        summaryEl.textContent = `Showing ${totalCount} ${totalCount === 1 ? 'record' : 'records'}`;
      }

      if (totalCount === 0) {
        if (pageTextEl) pageTextEl.textContent = 'Page 0 of 0';
        if (prevBtn) prevBtn.disabled = true;
        if (nextBtn) nextBtn.disabled = true;
        if (pageBtnsEl) pageBtnsEl.innerHTML = '';

        tbody.innerHTML = `
          <tr>
            <td colspan="7" class="py-10 px-4 text-center">
              <div class="max-w-sm mx-auto space-y-1.5">
                <p class="text-xs font-bold text-[#0B2A5B]">No personnel records match the selected filters</p>
                <p class="text-[11px] text-[#64748B]">
                  Adjust your search or filter selections, or click Clear Filters to view all records.
                </p>
              </div>
            </td>
          </tr>
        `;
        if (window.lucide) lucide.createIcons();
        return;
      }

      const showFrom = startIdx + 1;
      const showTo = Math.min(startIdx + HR_PER_PAGE_SIZE, totalCount);
      if (pageTextEl) {
        pageTextEl.textContent = `Showing ${showFrom}–${showTo} of ${totalCount} • Page ${hrPerCurrentPage} of ${totalPages}`;
      }
      if (prevBtn) prevBtn.disabled = hrPerCurrentPage <= 1;
      if (nextBtn) nextBtn.disabled = hrPerCurrentPage >= totalPages;

      if (pageBtnsEl) {
        let btns = '';
        for (let p = 1; p <= totalPages; p++) {
          const isActive = p === hrPerCurrentPage;
          btns += `
            <button
              type="button"
              onclick="changeHrPersonnelPage(${p})"
              class="w-7 h-7 rounded-md text-[11px] font-semibold transition cursor-pointer ${
                isActive
                  ? 'bg-[#0041A5] text-white'
                  : 'bg-white border border-slate-300 text-[#475569] hover:bg-slate-50'
              }"
            >
              ${p}
            </button>
          `;
        }
        pageBtnsEl.innerHTML = btns;
      }

      tbody.innerHTML = pageRows
        .map((rec) => {
          const safeId = escapeHrPerHtml(rec.id);
          const fullName = buildHrFullName(rec);
          return `
            <tr class="hover:bg-slate-50/80 transition">
              <td class="py-3 px-4 font-semibold text-[#1E293B] whitespace-nowrap">${escapeHrPerHtml(fullName)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap tabular-nums">${escapeHrPerHtml(rec.employeeNumber)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrPerHtml(rec.employmentType)}</td>
              <td class="py-3 px-4 whitespace-nowrap">${getHrEmpStatusBadgeHtml(rec.employmentStatus)}</td>
              <td class="py-3 px-4 text-[#475569] whitespace-nowrap">${escapeHrPerHtml(rec.email)}</td>
              <td class="py-3 px-4 text-[#64748B] whitespace-nowrap">${escapeHrPerHtml(formatHrPerDate(rec.dateAdded))}</td>
              <td class="py-3 px-4 text-right whitespace-nowrap">
                <div class="inline-flex items-center justify-end gap-1.5">
                  <button
                    type="button"
                    onclick="openHrViewPersonnelModal('${safeId}')"
                    class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0B2A5B] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                  >
                    <i data-lucide="eye" class="w-3 h-3 text-[#0041A5]"></i>
                    <span>View Details</span>
                  </button>

                  <button
                    type="button"
                    onclick="openHrEditPersonnelModal('${safeId}')"
                    class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-50 hover:border-[#0041A5] text-[#0041A5] text-[11px] font-semibold rounded-md inline-flex items-center gap-1 transition cursor-pointer"
                  >
                    <i data-lucide="pencil" class="w-3 h-3"></i>
                    <span>Edit Personnel</span>
                  </button>
                </div>
              </td>
            </tr>
          `;
        })
        .join('');

      if (window.lucide) lucide.createIcons();
    }

    function validatePersonnelFields(payload) {
      const errors = [];
      if (!payload.firstName) errors.push('First Name is required.');
      if (!payload.lastName) errors.push('Last Name is required.');
      if (!payload.employeeNumber) errors.push('Employee Number is required.');
      if (!payload.email) {
        errors.push('Email Address is required.');
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(payload.email)) {
        errors.push('Please enter a valid Email Address.');
      }
      if (!payload.employmentType) errors.push('Employment Type is required.');
      if (!payload.employmentStatus) errors.push('Employment Status is required.');
      return errors;
    }

    function renderFormErrors(containerId, errors) {
      const errBox = document.getElementById(containerId);
      if (!errBox) return;
      if (!errors || errors.length === 0) {
        errBox.classList.add('hidden');
        errBox.innerHTML = '';
        return;
      }
      errBox.classList.remove('hidden');
      errBox.innerHTML = errors.map((msg) => `<p>${escapeHrPerHtml(msg)}</p>`).join('');
    }

    function openHrAddPersonnelModal() {
      const form = document.getElementById('hrAddPersonnelForm');
      if (form) form.reset();
      const statusSelect = document.getElementById('hrAddEmpStatus');
      if (statusSelect) statusSelect.value = 'Active';
      renderFormErrors('hrAddFormErrors', []);

      const modal = document.getElementById('hrAddPersonnelModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    function closeHrAddPersonnelModal() {
      const modal = document.getElementById('hrAddPersonnelModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    function submitHrAddPersonnel() {
      const payload = {
        firstName: (document.getElementById('hrAddFirstName')?.value || '').trim(),
        middleName: (document.getElementById('hrAddMiddleName')?.value || '').trim(),
        lastName: (document.getElementById('hrAddLastName')?.value || '').trim(),
        employeeNumber: (document.getElementById('hrAddEmpNumber')?.value || '').trim(),
        email: (document.getElementById('hrAddEmail')?.value || '').trim(),
        employmentType: document.getElementById('hrAddEmpType')?.value || '',
        employmentStatus: document.getElementById('hrAddEmpStatus')?.value || 'Active'
      };

      const errors = validatePersonnelFields(payload);
      if (errors.length > 0) {
        renderFormErrors('hrAddFormErrors', errors);
        return;
      }

      renderFormErrors('hrAddFormErrors', []);

      const newRecord = {
        id: `PER-${Date.now()}`,
        firstName: payload.firstName,
        middleName: payload.middleName,
        lastName: payload.lastName,
        employeeNumber: payload.employeeNumber,
        employmentType: payload.employmentType,
        employmentStatus: payload.employmentStatus,
        email: payload.email,
        dateAdded: '2026-12-16'
      };

      hrPersonnelRecords.unshift(newRecord);
      updateHrPersonnelSummaryCards();
      computeFilteredPersonnel();
      renderHrPersonnelTable();
      closeHrAddPersonnelModal();
      showHrPerToast(`Added personnel record for ${buildHrFullName(newRecord)}.`, 'success');
    }

    function openHrViewPersonnelModal(recordId) {
      const rec = hrPersonnelRecords.find((r) => r.id === recordId);
      if (!rec) return;

      document.getElementById('hrViewFullName').textContent = buildHrFullName(rec);
      document.getElementById('hrViewEmpNumber').textContent = `Employee Number: ${rec.employeeNumber}`;
      document.getElementById('hrViewEmail').textContent = rec.email;
      document.getElementById('hrViewEmpType').textContent = rec.employmentType;
      document.getElementById('hrViewEmpStatus').textContent = rec.employmentStatus;
      document.getElementById('hrViewDateAdded').textContent = formatHrPerDate(rec.dateAdded);

      const badgeEl = document.getElementById('hrViewStatusBadge');
      if (badgeEl) {
        if (rec.employmentStatus === 'Active') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
        } else if (rec.employmentStatus === 'Inactive') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-[#475569] border border-slate-200';
        } else if (rec.employmentStatus === 'Resigned') {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200';
        } else {
          badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200';
        }
        badgeEl.textContent = rec.employmentStatus;
      }

      const modal = document.getElementById('hrViewPersonnelModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    function closeHrViewPersonnelModal() {
      const modal = document.getElementById('hrViewPersonnelModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    function openHrEditPersonnelModal(recordId) {
      const rec = hrPersonnelRecords.find((r) => r.id === recordId);
      if (!rec) return;

      renderFormErrors('hrEditFormErrors', []);
      document.getElementById('hrEditRecordId').value = rec.id;
      document.getElementById('hrEditFirstName').value = rec.firstName || '';
      document.getElementById('hrEditMiddleName').value = rec.middleName || '';
      document.getElementById('hrEditLastName').value = rec.lastName || '';
      document.getElementById('hrEditEmpNumber').value = rec.employeeNumber || '';
      document.getElementById('hrEditEmail').value = rec.email || '';
      document.getElementById('hrEditEmpType').value = rec.employmentType || 'Permanent';
      document.getElementById('hrEditEmpStatus').value = rec.employmentStatus || 'Active';

      const modal = document.getElementById('hrEditPersonnelModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    function closeHrEditPersonnelModal() {
      const modal = document.getElementById('hrEditPersonnelModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    function submitHrEditPersonnel() {
      const recordId = document.getElementById('hrEditRecordId')?.value || '';
      const idx = hrPersonnelRecords.findIndex((r) => r.id === recordId);
      if (idx === -1) return;

      const payload = {
        firstName: (document.getElementById('hrEditFirstName')?.value || '').trim(),
        middleName: (document.getElementById('hrEditMiddleName')?.value || '').trim(),
        lastName: (document.getElementById('hrEditLastName')?.value || '').trim(),
        employeeNumber: (document.getElementById('hrEditEmpNumber')?.value || '').trim(),
        email: (document.getElementById('hrEditEmail')?.value || '').trim(),
        employmentType: document.getElementById('hrEditEmpType')?.value || '',
        employmentStatus: document.getElementById('hrEditEmpStatus')?.value || ''
      };

      const errors = validatePersonnelFields(payload);
      if (errors.length > 0) {
        renderFormErrors('hrEditFormErrors', errors);
        return;
      }

      renderFormErrors('hrEditFormErrors', []);

      hrPersonnelRecords[idx] = {
        ...hrPersonnelRecords[idx],
        firstName: payload.firstName,
        middleName: payload.middleName,
        lastName: payload.lastName,
        employeeNumber: payload.employeeNumber,
        email: payload.email,
        employmentType: payload.employmentType,
        employmentStatus: payload.employmentStatus
      };

      updateHrPersonnelSummaryCards();
      computeFilteredPersonnel();
      renderHrPersonnelTable();
      closeHrEditPersonnelModal();
      showHrPerToast(`Updated personnel record for ${buildHrFullName(hrPersonnelRecords[idx])}.`, 'success');
    }

    function showHrPerToast(message, type = 'info') {
      const container = document.getElementById('hrPerToastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      const isSuccess = type === 'success';
      const borderClass = isSuccess ? 'border-l-4 border-l-emerald-600' : 'border-l-4 border-l-[#0041A5]';
      const iconName = isSuccess ? 'check-circle-2' : 'info';
      const iconColor = isSuccess ? 'text-emerald-700' : 'text-[#0041A5]';

      toast.className = `pointer-events-auto bg-white border border-slate-200 ${borderClass} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B]`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-4 h-4 ${iconColor} shrink-0 mt-0.5"></i>
        <p class="flex-1 leading-snug font-medium">${escapeHrPerHtml(message)}</p>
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
        closeHrAddPersonnelModal();
        closeHrViewPersonnelModal();
        closeHrEditPersonnelModal();
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      updateHrPersonnelSummaryCards();
      computeFilteredPersonnel();
      renderHrPersonnelTable();
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection