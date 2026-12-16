@extends('layouts.main')

@section('title', 'My Profile')
@section('breadcrumb', 'Dashboard / My Profile')
@section('page_title', 'My Profile')

@push('styles')
  <style>
    .rs-profile-page {
      font-family: 'Frutiger', sans-serif;
    }

    .rs-profile-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .rs-profile-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }

    .rs-profile-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .rs-profile-scroll::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
@endpush

@section('content')
  <div id="rsProfileRoot" class="rs-profile-page space-y-5 text-[#1E293B] overflow-x-hidden">
    {{-- =================================================================== --}}
    {{-- 1. PAGE HEADER                                                      --}}
    {{-- =================================================================== --}}
    <header class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">My Profile</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
              <i data-lucide="info" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
              <span>Personal Account &bull; Demonstration Data</span>
            </span>
          </div>
          <p class="text-xs text-[#64748B] mt-1">
            View your personal information and manage your account details.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button
            type="button"
            data-action="open-password-modal"
            class="px-3 py-2 bg-white hover:bg-slate-50 text-[#0B2A5B] border border-slate-300 text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="key-round" class="w-3.5 h-3.5 text-[#0041A5]"></i>
            <span>Change Password</span>
          </button>

          <button
            type="button"
            data-action="open-edit-modal"
            class="px-3.5 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="user-pen" class="w-3.5 h-3.5"></i>
            <span>Edit Profile</span>
          </button>
        </div>
      </div>
    </header>

    {{-- =================================================================== --}}
    {{-- 2. PROFILE OVERVIEW                                                 --}}
    {{-- =================================================================== --}}
    <section aria-label="Profile Overview" class="bg-white rounded-lg border border-slate-200 p-4 sm:p-5 shadow-xs">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4 min-w-0">
          <div
            id="rsProfileInitialsAvatar"
            class="w-16 h-16 rounded-full bg-[#0B2A5B] text-white border-2 border-[#0041A5]/30 flex items-center justify-center text-lg font-bold tracking-wide shrink-0 select-none"
            aria-hidden="true"
          >
            RS
          </div>

          <div class="min-w-0 space-y-1">
            <div class="flex flex-wrap items-center gap-2">
              <h2 id="rsOverviewFullName" class="text-base sm:text-lg font-bold text-[#0B2A5B] truncate"></h2>
              <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0041A5] border border-blue-200">
                <i data-lucide="shield-check" class="w-3 h-3"></i>
                <span id="rsOverviewRole">Regular Staff</span>
              </span>
              <span id="rsOverviewAccountStatusBadge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                <span id="rsOverviewAccountStatus">Active</span>
              </span>
            </div>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#475569]">
              <span class="inline-flex items-center gap-1.5 min-w-0">
                <i data-lucide="mail" class="w-3.5 h-3.5 text-[#0041A5] shrink-0"></i>
                <span id="rsOverviewEmail" class="truncate"></span>
              </span>
              <span class="inline-flex items-center gap-1.5">
                <i data-lucide="briefcase" class="w-3.5 h-3.5 text-[#0041A5] shrink-0"></i>
                <span id="rsOverviewEmploymentType"></span>
              </span>
              <span class="inline-flex items-center gap-1.5">
                <i data-lucide="badge-check" class="w-3.5 h-3.5 text-[#0041A5] shrink-0"></i>
                <span id="rsOverviewEmploymentStatus"></span>
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 3. PERSONAL INFORMATION                                             --}}
    {{-- =================================================================== --}}
    <section aria-label="Personal Information" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
      <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="id-card" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Personal Information</h2>
        </div>
        <button
          type="button"
          data-action="open-edit-modal"
          class="px-3 py-1.5 bg-white hover:bg-blue-50 text-[#0041A5] border border-slate-300 hover:border-[#0041A5] rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer self-start sm:self-auto"
        >
          <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
          <span>Edit Profile</span>
        </button>
      </div>

      <div class="p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
        <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
          <p class="text-[11px] font-semibold text-[#64748B]">First Name</p>
          <p id="rsInfoFirstName" class="text-xs font-semibold text-[#1E293B] mt-1"></p>
        </div>

        <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
          <p class="text-[11px] font-semibold text-[#64748B]">Middle Name</p>
          <p id="rsInfoMiddleName" class="text-xs font-semibold text-[#1E293B] mt-1"></p>
        </div>

        <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
          <p class="text-[11px] font-semibold text-[#64748B]">Last Name</p>
          <p id="rsInfoLastName" class="text-xs font-semibold text-[#1E293B] mt-1"></p>
        </div>

        <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
          <p class="text-[11px] font-semibold text-[#64748B]">Contact Number</p>
          <p id="rsInfoContactNumber" class="text-xs font-semibold text-[#1E293B] mt-1 tabular-nums"></p>
        </div>

        <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80 sm:col-span-2">
          <p class="text-[11px] font-semibold text-[#64748B]">Email Address (Read-Only)</p>
          <p id="rsInfoEmail" class="text-xs font-semibold text-[#1E293B] mt-1"></p>
        </div>

        <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
          <p class="text-[11px] font-semibold text-[#64748B]">Employment Type (Read-Only)</p>
          <p id="rsInfoEmploymentType" class="text-xs font-semibold text-[#1E293B] mt-1"></p>
        </div>

        <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
          <p class="text-[11px] font-semibold text-[#64748B]">Employment Status (Read-Only)</p>
          <p id="rsInfoEmploymentStatus" class="text-xs font-semibold text-[#1E293B] mt-1"></p>
        </div>

        <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80 sm:col-span-2 lg:col-span-4">
          <p class="text-[11px] font-semibold text-[#64748B]">Date Hired</p>
          <p id="rsInfoDateHired" class="text-xs font-semibold text-[#1E293B] mt-1"></p>
        </div>
      </div>
    </section>

    {{-- =================================================================== --}}
    {{-- 4. ACCOUNT SECURITY & ACCOUNT INFORMATION (TWO-COLUMN ON DESKTOP)   --}}
    {{-- =================================================================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
      {{-- Account Security --}}
      <section aria-label="Account Security" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between">
        <div>
          <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <i data-lucide="lock" class="w-4 h-4 text-[#0041A5]"></i>
              <h2 class="text-sm font-bold text-[#0B2A5B]">Account Security</h2>
            </div>
            <button
              type="button"
              data-action="open-password-modal"
              class="px-3 py-1.5 bg-white hover:bg-blue-50 text-[#0041A5] border border-slate-300 hover:border-[#0041A5] rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="key-round" class="w-3.5 h-3.5"></i>
              <span>Change Password</span>
            </button>
          </div>

          <div class="p-4 sm:p-5 space-y-3 text-xs">
            <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80 flex items-center justify-between gap-3">
              <div>
                <p class="font-semibold text-[#0B2A5B]">Password Protection</p>
                <p id="rsSecurityLastUpdatedNote" class="text-[11px] text-[#64748B] mt-0.5">Last updated: October 15, 2026</p>
              </div>
              <span class="text-xs font-semibold text-[#475569] tracking-widest select-none" aria-label="Password hidden">••••••••••••</span>
            </div>

            <p class="text-[11px] text-[#64748B] leading-relaxed">
              Use a strong password with at least 8 characters to protect your Regular Staff account.
            </p>
          </div>
        </div>
      </section>

      {{-- Account Information (Read-Only) --}}
      <section aria-label="Account Information" class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="shield" class="w-4 h-4 text-[#0041A5]"></i>
            <h2 class="text-sm font-bold text-[#0B2A5B]">Account Information</h2>
          </div>
          <span class="text-[11px] font-semibold text-[#64748B]">Read-Only</span>
        </div>

        <div class="p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Account Created Date</p>
            <p id="rsAccountCreatedDate" class="text-xs font-semibold text-[#1E293B] mt-1"></p>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Last Updated Date</p>
            <p id="rsAccountLastUpdatedDate" class="text-xs font-semibold text-[#1E293B] mt-1"></p>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Email Verification Status</p>
            <p id="rsAccountEmailVerification" class="text-xs font-semibold text-emerald-700 mt-1"></p>
          </div>

          <div class="bg-slate-50/80 p-3.5 rounded-lg border border-slate-200/80">
            <p class="text-[11px] font-semibold text-[#64748B]">Account Status</p>
            <p id="rsAccountStatusReadOnly" class="text-xs font-semibold text-emerald-700 mt-1"></p>
          </div>
        </div>
      </section>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 5. EDIT PROFILE MODAL                                                 --}}
  {{-- ===================================================================== --}}
  <div id="rsEditProfileModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rsEditProfileModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-edit-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-lg rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0041A5] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="rsEditProfileModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Edit Profile</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Update permitted personal details. Employment and account role fields are read-only.</p>
          </div>
          <button
            type="button"
            data-action="close-edit-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Edit Profile modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <form id="rsEditProfileForm" novalidate>
          <div class="p-5 space-y-3.5 text-xs max-h-[75vh] overflow-y-auto rs-profile-scroll">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label for="rsEditFirstName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  First Name <span class="text-rose-600">*</span>
                </label>
                <input
                  type="text"
                  id="rsEditFirstName"
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
                <p id="rsEditFirstNameError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">First name is required.</p>
              </div>

              <div>
                <label for="rsEditMiddleName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Middle Name
                </label>
                <input
                  type="text"
                  id="rsEditMiddleName"
                  placeholder="Optional"
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label for="rsEditLastName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Last Name <span class="text-rose-600">*</span>
                </label>
                <input
                  type="text"
                  id="rsEditLastName"
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
                <p id="rsEditLastNameError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">Last name is required.</p>
              </div>

              <div>
                <label for="rsEditContactNumber" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Contact Number <span class="text-rose-600">*</span>
                </label>
                <input
                  type="text"
                  id="rsEditContactNumber"
                  placeholder="e.g., 0917-555-0142"
                  class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition tabular-nums"
                >
                <p id="rsEditContactError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">Contact number is required.</p>
              </div>
            </div>

            <div class="pt-2 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div class="sm:col-span-2">
                <label for="rsEditReadonlyEmail" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Email Address (Read-Only)
                </label>
                <input
                  type="text"
                  id="rsEditReadonlyEmail"
                  readonly
                  class="w-full px-3 py-2 text-xs font-medium text-[#475569] bg-slate-100 border border-slate-300 rounded-md"
                >
              </div>

              <div>
                <label for="rsEditReadonlyEmploymentType" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Employment Type (Read-Only)
                </label>
                <input
                  type="text"
                  id="rsEditReadonlyEmploymentType"
                  readonly
                  class="w-full px-3 py-2 text-xs font-medium text-[#475569] bg-slate-100 border border-slate-300 rounded-md"
                >
              </div>

              <div>
                <label for="rsEditReadonlyEmploymentStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  Employment Status (Read-Only)
                </label>
                <input
                  type="text"
                  id="rsEditReadonlyEmploymentStatus"
                  readonly
                  class="w-full px-3 py-2 text-xs font-medium text-[#475569] bg-slate-100 border border-slate-300 rounded-md"
                >
              </div>

              <div class="sm:col-span-2">
                <label for="rsEditReadonlyRole" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                  System Role (Read-Only)
                </label>
                <input
                  type="text"
                  id="rsEditReadonlyRole"
                  readonly
                  class="w-full px-3 py-2 text-xs font-medium text-[#475569] bg-slate-100 border border-slate-300 rounded-md"
                >
              </div>
            </div>
          </div>

          <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
            <button
              type="button"
              data-action="close-edit-modal"
              class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-[#475569] border border-slate-300 text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="check" class="w-3.5 h-3.5"></i>
              <span>Save Profile</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 6. CHANGE PASSWORD MODAL                                              --}}
  {{-- ===================================================================== --}}
  <div id="rsChangePasswordModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rsChangePasswordModalTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/55 transition-opacity" data-action="close-password-modal"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div class="relative w-full max-w-md rounded-lg bg-white border border-slate-200 border-t-4 border-t-[#0B2A5B] shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-start justify-between gap-3">
          <div>
            <h3 id="rsChangePasswordModalTitle" class="text-sm sm:text-base font-bold text-[#0B2A5B]">Change Password</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Enter your current password and choose a new password (minimum 8 characters).</p>
          </div>
          <button
            type="button"
            data-action="close-password-modal"
            class="p-1 rounded-md text-slate-400 hover:text-slate-600 transition cursor-pointer shrink-0"
            aria-label="Close Change Password modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <form id="rsChangePasswordForm" novalidate>
          <div class="p-5 space-y-3.5 text-xs max-h-[75vh] overflow-y-auto rs-profile-scroll">
            {{-- Current Password --}}
            <div>
              <label for="rsCurrentPasswordInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Current Password <span class="text-rose-600">*</span>
              </label>
              <div class="relative">
                <input
                  type="password"
                  id="rsCurrentPasswordInput"
                  autocomplete="current-password"
                  class="w-full pr-9 pl-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
                <button
                  type="button"
                  data-action="toggle-password"
                  data-target="rsCurrentPasswordInput"
                  aria-label="Show or hide current password"
                  class="absolute inset-y-0 right-0 px-2.5 flex items-center text-slate-400 hover:text-[#0B2A5B] cursor-pointer"
                >
                  <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
              </div>
              <p id="rsCurrentPasswordError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">Current password is required.</p>
            </div>

            {{-- New Password --}}
            <div>
              <label for="rsNewPasswordInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                New Password <span class="text-rose-600">*</span>
              </label>
              <div class="relative">
                <input
                  type="password"
                  id="rsNewPasswordInput"
                  autocomplete="new-password"
                  class="w-full pr-9 pl-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
                <button
                  type="button"
                  data-action="toggle-password"
                  data-target="rsNewPasswordInput"
                  aria-label="Show or hide new password"
                  class="absolute inset-y-0 right-0 px-2.5 flex items-center text-slate-400 hover:text-[#0B2A5B] cursor-pointer"
                >
                  <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
              </div>
              <p id="rsNewPasswordError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">New password must be at least 8 characters.</p>
            </div>

            {{-- Confirm New Password --}}
            <div>
              <label for="rsConfirmPasswordInput" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Confirm New Password <span class="text-rose-600">*</span>
              </label>
              <div class="relative">
                <input
                  type="password"
                  id="rsConfirmPasswordInput"
                  autocomplete="new-password"
                  class="w-full pr-9 pl-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                >
                <button
                  type="button"
                  data-action="toggle-password"
                  data-target="rsConfirmPasswordInput"
                  aria-label="Show or hide confirm new password"
                  class="absolute inset-y-0 right-0 px-2.5 flex items-center text-slate-400 hover:text-[#0B2A5B] cursor-pointer"
                >
                  <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
              </div>
              <p id="rsConfirmPasswordError" class="hidden text-[11px] font-semibold text-rose-700 mt-1">Passwords do not match.</p>
            </div>
          </div>

          <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
            <button
              type="button"
              data-action="close-password-modal"
              class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-[#475569] border border-slate-300 text-xs font-semibold rounded-md transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <i data-lucide="save" class="w-3.5 h-3.5"></i>
              <span>Save Password</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- ===================================================================== --}}
  {{-- 7. TOAST NOTIFICATION CONTAINER                                       --}}
  {{-- ===================================================================== --}}
  <div id="rsProfileToastContainer" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>
@endsection

@push('scripts')
  <script>
    (function () {
      'use strict';

      const MIN_PASSWORD_LENGTH = 8;

      /* -------------------------------------------------------------------
       * 1. STATE & SAMPLE REGULAR STAFF PROFILE DATA
       * ------------------------------------------------------------------- */
      const STATE = {
        referenceDateLabel: 'December 16, 2026',
        profile: {
          firstName: 'Camille',
          middleName: 'Santos',
          lastName: 'Reyes',
          email: 'camille.reyes@tesda.gov.ph',
          contactNumber: '0917-555-0148',
          employmentType: 'Permanent',
          employmentStatus: 'Active Service',
          dateHired: 'March 10, 2022',
          systemRole: 'Regular Staff',
          accountStatus: 'Active',
          accountCreatedDate: 'March 10, 2022',
          lastUpdatedDate: 'October 15, 2026',
          emailVerificationStatus: 'Verified',
        },
      };

      /* -------------------------------------------------------------------
       * 2. UTILITIES
       * ------------------------------------------------------------------- */
      const Utils = {
        escapeHtml(value) {
          return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
        },
        buildFullName(p) {
          const parts = [p.firstName, p.middleName, p.lastName]
            .map((v) => String(v || '').trim())
            .filter(Boolean);
          return parts.join(' ') || 'Regular Staff Member';
        },
        buildInitials(p) {
          const f = String(p.firstName || '').trim().charAt(0);
          const l = String(p.lastName || '').trim().charAt(0);
          const combined = `${f}${l}`.toUpperCase();
          return combined || 'RS';
        },
        refreshIcons() {
          if (window.lucide) window.lucide.createIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 3. RENDERER
       * ------------------------------------------------------------------- */
      const Renderer = {
        all() {
          const p = STATE.profile;
          const fullName = Utils.buildFullName(p);

          // Profile Overview
          const avatarEl = document.getElementById('rsProfileInitialsAvatar');
          if (avatarEl) avatarEl.textContent = Utils.buildInitials(p);

          const setText = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
          };

          setText('rsOverviewFullName', fullName);
          setText('rsOverviewRole', p.systemRole);
          setText('rsOverviewAccountStatus', p.accountStatus);
          setText('rsOverviewEmail', p.email);
          setText('rsOverviewEmploymentType', p.employmentType);
          setText('rsOverviewEmploymentStatus', p.employmentStatus);

          // Personal Information
          setText('rsInfoFirstName', p.firstName || '—');
          setText('rsInfoMiddleName', p.middleName || '—');
          setText('rsInfoLastName', p.lastName || '—');
          setText('rsInfoContactNumber', p.contactNumber || '—');
          setText('rsInfoEmail', p.email || '—');
          setText('rsInfoEmploymentType', p.employmentType || '—');
          setText('rsInfoEmploymentStatus', p.employmentStatus || '—');
          setText('rsInfoDateHired', p.dateHired || '—');

          // Security & Account Information
          setText('rsSecurityLastUpdatedNote', `Last updated: ${p.lastUpdatedDate}`);
          setText('rsAccountCreatedDate', p.accountCreatedDate);
          setText('rsAccountLastUpdatedDate', p.lastUpdatedDate);
          setText('rsAccountEmailVerification', p.emailVerificationStatus);
          setText('rsAccountStatusReadOnly', p.accountStatus);

          Utils.refreshIcons();
        },
      };

      /* -------------------------------------------------------------------
       * 4. MODALS, VALIDATION & TOASTS
       * ------------------------------------------------------------------- */
      const EditModal = {
        clearErrors() {
          ['rsEditFirstNameError', 'rsEditLastNameError', 'rsEditContactError'].forEach((id) => {
            document.getElementById(id)?.classList.add('hidden');
          });
          ['rsEditFirstName', 'rsEditLastName', 'rsEditContactNumber'].forEach((id) => {
            document.getElementById(id)?.classList.remove('border-rose-500');
          });
        },

        open() {
          this.clearErrors();
          const p = STATE.profile;

          document.getElementById('rsEditFirstName').value = p.firstName || '';
          document.getElementById('rsEditMiddleName').value = p.middleName || '';
          document.getElementById('rsEditLastName').value = p.lastName || '';
          document.getElementById('rsEditContactNumber').value = p.contactNumber || '';

          // Read-only fields populated for reference only
          document.getElementById('rsEditReadonlyEmail').value = p.email || '';
          document.getElementById('rsEditReadonlyEmploymentType').value = p.employmentType || '';
          document.getElementById('rsEditReadonlyEmploymentStatus').value = p.employmentStatus || '';
          document.getElementById('rsEditReadonlyRole').value = p.systemRole || '';

          const modal = document.getElementById('rsEditProfileModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          const modal = document.getElementById('rsEditProfileModal');
          if (modal) modal.classList.add('hidden');
          if (document.getElementById('rsChangePasswordModal')?.classList.contains('hidden')) {
            document.body.classList.remove('overflow-hidden');
          }
        },

        save() {
          this.clearErrors();

          const firstName = document.getElementById('rsEditFirstName')?.value.trim() || '';
          const middleName = document.getElementById('rsEditMiddleName')?.value.trim() || '';
          const lastName = document.getElementById('rsEditLastName')?.value.trim() || '';
          const contactNumber = document.getElementById('rsEditContactNumber')?.value.trim() || '';

          let valid = true;

          if (!firstName) {
            valid = false;
            document.getElementById('rsEditFirstNameError')?.classList.remove('hidden');
            document.getElementById('rsEditFirstName')?.classList.add('border-rose-500');
          }

          if (!lastName) {
            valid = false;
            document.getElementById('rsEditLastNameError')?.classList.remove('hidden');
            document.getElementById('rsEditLastName')?.classList.add('border-rose-500');
          }

          if (!contactNumber) {
            valid = false;
            document.getElementById('rsEditContactError')?.classList.remove('hidden');
            document.getElementById('rsEditContactNumber')?.classList.add('border-rose-500');
          }

          if (!valid) {
            showToast('Please complete all required profile fields.', 'error');
            return;
          }

          // Update only permitted personal fields; email, employment, role, and account status remain intact
          STATE.profile.firstName = firstName;
          STATE.profile.middleName = middleName;
          STATE.profile.lastName = lastName;
          STATE.profile.contactNumber = contactNumber;
          STATE.profile.lastUpdatedDate = STATE.referenceDateLabel;

          this.close();
          Renderer.all();
          showToast('Profile information updated.', 'success');
        },
      };

      const PasswordModal = {
        resetInputsAndVisibility() {
          ['rsCurrentPasswordInput', 'rsNewPasswordInput', 'rsConfirmPasswordInput'].forEach((id) => {
            const input = document.getElementById(id);
            if (input) {
              input.value = '';
              input.type = 'password';
              input.classList.remove('border-rose-500');
            }
          });
          ['rsCurrentPasswordError', 'rsNewPasswordError', 'rsConfirmPasswordError'].forEach((id) => {
            document.getElementById(id)?.classList.add('hidden');
          });
        },

        open() {
          this.resetInputsAndVisibility();
          const modal = document.getElementById('rsChangePasswordModal');
          if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
          }
          Utils.refreshIcons();
        },

        close() {
          this.resetInputsAndVisibility();
          const modal = document.getElementById('rsChangePasswordModal');
          if (modal) modal.classList.add('hidden');
          if (document.getElementById('rsEditProfileModal')?.classList.contains('hidden')) {
            document.body.classList.remove('overflow-hidden');
          }
        },

        toggleVisibility(buttonEl) {
          const targetId = buttonEl.getAttribute('data-target');
          const input = targetId ? document.getElementById(targetId) : null;
          if (!input) return;

          const nextIsVisible = input.type === 'password';
          input.type = nextIsVisible ? 'text' : 'password';

          const icon = buttonEl.querySelector('[data-lucide]');
          if (icon) {
            icon.setAttribute('data-lucide', nextIsVisible ? 'eye-off' : 'eye');
            Utils.refreshIcons();
          }
        },

        save() {
          ['rsCurrentPasswordError', 'rsNewPasswordError', 'rsConfirmPasswordError'].forEach((id) => {
            document.getElementById(id)?.classList.add('hidden');
          });
          ['rsCurrentPasswordInput', 'rsNewPasswordInput', 'rsConfirmPasswordInput'].forEach((id) => {
            document.getElementById(id)?.classList.remove('border-rose-500');
          });

          const currentPwd = document.getElementById('rsCurrentPasswordInput')?.value || '';
          const newPwd = document.getElementById('rsNewPasswordInput')?.value || '';
          const confirmPwd = document.getElementById('rsConfirmPasswordInput')?.value || '';

          let valid = true;

          if (!currentPwd.trim()) {
            valid = false;
            document.getElementById('rsCurrentPasswordError')?.classList.remove('hidden');
            document.getElementById('rsCurrentPasswordInput')?.classList.add('border-rose-500');
          }

          if (!newPwd || newPwd.length < MIN_PASSWORD_LENGTH) {
            valid = false;
            document.getElementById('rsNewPasswordError')?.classList.remove('hidden');
            document.getElementById('rsNewPasswordInput')?.classList.add('border-rose-500');
          }

          if (!confirmPwd || newPwd !== confirmPwd) {
            valid = false;
            document.getElementById('rsConfirmPasswordError')?.classList.remove('hidden');
            document.getElementById('rsConfirmPasswordInput')?.classList.add('border-rose-500');
          }

          if (!valid) {
            showToast('Please check your password fields and try again.', 'error');
            return;
          }

          STATE.profile.lastUpdatedDate = STATE.referenceDateLabel;
          this.close();
          Renderer.all();
          showToast('Password updated for your account.', 'success');
        },
      };

      function showToast(message, type = 'info') {
        const container = document.getElementById('rsProfileToastContainer');
        if (!container) return;

        const isSuccess = type === 'success';
        const isError = type === 'error';
        const borderCls = isSuccess ? 'border-l-emerald-600' : (isError ? 'border-l-rose-600' : 'border-l-[#0041A5]');
        const iconName = isSuccess ? 'check-circle-2' : (isError ? 'alert-circle' : 'info');
        const iconCls = isSuccess ? 'text-emerald-700' : (isError ? 'text-rose-700' : 'text-[#0041A5]');

        const toast = document.createElement('div');
        toast.className = `pointer-events-auto bg-white border border-slate-200 border-l-4 ${borderCls} rounded-lg shadow-lg p-3.5 flex items-start gap-2.5 text-xs text-[#1E293B]`;

        toast.innerHTML = `
          <i data-lucide="${iconName}" class="w-4 h-4 ${iconCls} shrink-0 mt-0.5"></i>
          <p class="flex-1 leading-snug font-medium">${Utils.escapeHtml(message)}</p>
        `;

        container.appendChild(toast);
        Utils.refreshIcons();

        setTimeout(() => {
          toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
          setTimeout(() => toast.remove(), 300);
        }, 3200);
      }

      /* -------------------------------------------------------------------
       * 5. EVENT LISTENERS & INITIALIZATION
       * ------------------------------------------------------------------- */
      document.getElementById('rsEditProfileForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        EditModal.save();
      });

      document.getElementById('rsChangePasswordForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        PasswordModal.save();
      });

      document.addEventListener('click', (event) => {
        const actionEl = event.target.closest('[data-action]');
        if (!actionEl) return;

        const action = actionEl.getAttribute('data-action');
        if (action === 'open-edit-modal') {
          EditModal.open();
        } else if (action === 'close-edit-modal') {
          EditModal.close();
        } else if (action === 'open-password-modal') {
          PasswordModal.open();
        } else if (action === 'close-password-modal') {
          PasswordModal.close();
        } else if (action === 'toggle-password') {
          PasswordModal.toggleVisibility(actionEl);
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          if (!document.getElementById('rsChangePasswordModal')?.classList.contains('hidden')) {
            PasswordModal.close();
          } else {
            EditModal.close();
          }
        }
      });

      document.addEventListener('DOMContentLoaded', () => {
        Renderer.all();
      });
    })();
  </script>
@endpush