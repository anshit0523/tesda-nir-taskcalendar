@extends('layouts.main')

@section('title', 'System Settings')
@section('breadcrumb', 'Dashboard / System Settings')
@section('page_title', 'System Settings')

@push('styles')
  <style>
    .nav-scroll::-webkit-scrollbar {
      height: 4px;
      width: 4px;
    }
    .nav-scroll::-webkit-scrollbar-track {
      background: #F8FAFC;
    }
    .nav-scroll::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }
  </style>
@endpush

@section('content')
  <!-- ===================================================================== -->
  <!-- 1. PAGE HEADER ACTION ROW                                             -->
  <!-- ===================================================================== -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2.5 border-b border-slate-200 -mt-2">
    <div>
      <h2 class="text-sm font-bold text-[#0B2A5B]">System Settings</h2>
      <p class="text-xs text-[#64748B] mt-0.5">
        Manage basic system preferences, notification preferences, and security configurations.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
      <button
        type="button"
        id="resetSettingsBtn"
        class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
      >
        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-slate-600"></i>
        <span>Reset Changes</span>
      </button>

      <button
        type="button"
        id="saveSettingsBtn"
        class="px-3.5 py-1.5 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-md inline-flex items-center space-x-1.5 shadow-2xs transition cursor-pointer"
      >
        <i data-lucide="save" class="w-3.5 h-3.5"></i>
        <span>Save Changes</span>
      </button>
    </div>
  </div>

  <!-- Transient Feedback Banner -->
  <div id="settingsToastBanner" class="hidden mt-3 px-4 py-2.5 rounded-lg bg-blue-50 border border-blue-200 text-[#0B2A5B] text-xs flex items-center justify-between shadow-2xs" role="status" aria-live="polite">
    <div class="flex items-center gap-2">
      <i data-lucide="check-circle-2" id="settingsToastIcon" class="w-4 h-4 text-[#0041A5] shrink-0"></i>
      <span id="settingsToastMessage" class="font-medium">Settings updated in prototype preview.</span>
    </div>
    <button type="button" id="closeSettingsToastBtn" class="text-[#0041A5] hover:text-[#0B2A5B] cursor-pointer" aria-label="Dismiss message">
      <i data-lucide="x" class="w-3.5 h-3.5"></i>
    </button>
  </div>

  <!-- ===================================================================== -->
  <!-- 2. TWO-COLUMN SETTINGS WORKSPACE                                      -->
  <!-- ===================================================================== -->
  <form id="simpleSettingsForm" novalidate class="mt-3 grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
    <!-- Left Column: Settings Navigation -->
    <aside class="md:col-span-4 lg:col-span-3 bg-white rounded-lg border border-slate-200 shadow-2xs overflow-hidden md:sticky md:top-4">
      <div class="px-3.5 py-2.5 border-b border-slate-200 bg-slate-50/70 hidden md:flex items-center gap-2">
        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-[#0041A5]"></i>
        <span class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B]">Settings Menu</span>
      </div>

      <nav id="settingsNavList" aria-label="System settings navigation" class="p-2 flex md:flex-col gap-1 overflow-x-auto nav-scroll">
        <button
          type="button"
          data-target="panel-general"
          class="settings-nav-item shrink-0 md:shrink w-auto md:w-full text-left px-3 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2.5 transition cursor-pointer bg-[#0041A5] text-white shadow-2xs"
        >
          <i data-lucide="settings" class="w-4 h-4 shrink-0"></i>
          <span class="whitespace-nowrap">General Settings</span>
        </button>

        <button
          type="button"
          data-target="panel-notifications"
          class="settings-nav-item shrink-0 md:shrink w-auto md:w-full text-left px-3 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2.5 transition cursor-pointer text-[#475569] hover:bg-slate-100 hover:text-[#1E293B]"
        >
          <i data-lucide="bell" class="w-4 h-4 shrink-0"></i>
          <span class="whitespace-nowrap">Notification Settings</span>
        </button>

        <button
          type="button"
          data-target="panel-security"
          class="settings-nav-item shrink-0 md:shrink w-auto md:w-full text-left px-3 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2.5 transition cursor-pointer text-[#475569] hover:bg-slate-100 hover:text-[#1E293B]"
        >
          <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i>
          <span class="whitespace-nowrap">Security Settings</span>
        </button>

        <button
          type="button"
          data-target="panel-system-info"
          class="settings-nav-item shrink-0 md:shrink w-auto md:w-full text-left px-3 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2.5 transition cursor-pointer text-[#475569] hover:bg-slate-100 hover:text-[#1E293B]"
        >
          <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
          <span class="whitespace-nowrap">System Information</span>
        </button>
      </nav>
    </aside>

    <!-- Right Column: Settings Content -->
    <div class="md:col-span-8 lg:col-span-9">
      <!-- =================================================================== -->
      <!-- 1. GENERAL SETTINGS                                                 -->
      <!-- =================================================================== -->
      <section id="panel-general" class="settings-section-panel bg-white rounded-lg border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center gap-2">
          <i data-lucide="settings" class="w-4 h-4 text-[#0041A5]"></i>
          <h3 class="text-sm font-bold text-[#0B2A5B]">General Settings</h3>
        </div>

        <div class="p-5 space-y-4 text-xs">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- System Name -->
            <div class="lg:col-span-2">
              <label for="inputSystemName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                System Name <span class="text-rose-600">*</span>
              </label>
              <input
                type="text"
                id="inputSystemName"
                name="system_name"
                required
                value="TESDA NIR Task, Calendar, and Attendance Management System"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>

            <!-- Organization Name -->
            <div class="lg:col-span-2">
              <label for="inputOrganizationName" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Organization Name <span class="text-rose-600">*</span>
              </label>
              <input
                type="text"
                id="inputOrganizationName"
                name="organization_name"
                required
                value="Technical Education and Skills Development Authority – Negros Island Region"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>

            <!-- Region -->
            <div>
              <label for="inputRegion" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Region <span class="text-rose-600">*</span>
              </label>
              <input
                type="text"
                id="inputRegion"
                name="region"
                required
                value="Negros Island Region (Region XVIII)"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>

            <!-- Office Email -->
            <div>
              <label for="inputOfficeEmail" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Office Email <span class="text-rose-600">*</span>
              </label>
              <input
                type="email"
                id="inputOfficeEmail"
                name="office_email"
                required
                value="nir@tesda.gov.ph"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
            </div>

            <!-- Timezone -->
            <div>
              <label for="selectTimezone" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Timezone
              </label>
              <select
                id="selectTimezone"
                name="timezone"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
                <option value="Asia/Manila" selected>Asia/Manila (UTC+08:00)</option>
                <option value="UTC">UTC (UTC+00:00)</option>
              </select>
            </div>

            <!-- Date & Time Format -->
            <div>
              <label for="selectTimeFormat" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Time Format
              </label>
              <select
                id="selectTimeFormat"
                name="time_format"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
                <option value="12-hour" selected>12-hour (02:30 PM)</option>
                <option value="24-hour">24-hour (14:30)</option>
              </select>
            </div>

            <!-- Default Calendar View -->
            <div>
              <label for="selectCalendarView" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Default Calendar View
              </label>
              <select
                id="selectCalendarView"
                name="default_calendar_view"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
                <option value="Month" selected>Month</option>
                <option value="Week">Week</option>
                <option value="Day">Day</option>
              </select>
            </div>

            <!-- Default Language -->
            <div>
              <label for="selectLanguage" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Default Language
              </label>
              <select
                id="selectLanguage"
                name="default_language"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
                <option value="English" selected>English</option>
              </select>
            </div>
          </div>
        </div>
      </section>

      <!-- =================================================================== -->
      <!-- 2. NOTIFICATION SETTINGS                                            -->
      <!-- =================================================================== -->
      <section id="panel-notifications" class="settings-section-panel hidden bg-white rounded-lg border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center gap-2">
          <i data-lucide="bell" class="w-4 h-4 text-[#0041A5]"></i>
          <h3 class="text-sm font-bold text-[#0B2A5B]">Notification Settings</h3>
        </div>

        <div class="p-5 space-y-4 text-xs">
          <p class="text-[#64748B]">
            Configure how automated In-App and Email alerts are delivered to assigned personnel and approvers.
          </p>

          <div class="border border-slate-200 rounded-lg overflow-hidden">
            <div class="px-4 py-2.5 bg-slate-50/80 border-b border-slate-200 flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-[#64748B]">
              <span>Notification Event</span>
              <div class="flex items-center gap-6 pr-1">
                <span class="w-12 text-center">In-App</span>
                <span class="w-12 text-center">Email</span>
              </div>
            </div>

            <div class="divide-y divide-slate-100">
              @php
                $notifications = [
                  ['id' => 'notif_task_assign', 'title' => 'New Task Assignment', 'desc' => 'Alert personnel when a new task is assigned to them.', 'inapp' => true, 'email' => true],
                  ['id' => 'notif_task_deadline', 'title' => 'Task Deadline & Overdue Reminders', 'desc' => 'Send reminders before task due dates and when tasks become overdue.', 'inapp' => true, 'email' => true],
                  ['id' => 'notif_calendar_approval', 'title' => 'Calendar Event Approvals', 'desc' => 'Notify organizers and approvers when calendar schedules are submitted or reviewed.', 'inapp' => true, 'email' => true],
                  ['id' => 'notif_account_status', 'title' => 'Personnel Account Updates', 'desc' => 'Send onboarding verification and account status notices to affected staff.', 'inapp' => true, 'email' => true],
                  ['id' => 'notif_security_alerts', 'title' => 'System & Security Alerts', 'desc' => 'Notify administrators of failed login lockouts and maintenance advisories.', 'inapp' => true, 'email' => false],
                ];
              @endphp

              @foreach ($notifications as $item)
                <div class="px-4 py-3 flex items-center justify-between gap-4 hover:bg-slate-50/60 transition">
                  <div>
                    <p class="font-semibold text-[#1E293B]">{{ $item['title'] }}</p>
                    <p class="text-[11px] text-[#64748B] mt-0.5">{{ $item['desc'] }}</p>
                  </div>

                  <div class="flex items-center gap-6 shrink-0">
                    <!-- In-App Toggle -->
                    <label class="w-12 flex justify-center cursor-pointer" aria-label="{{ $item['title'] }} In-App">
                      <input
                        type="checkbox"
                        id="{{ $item['id'] }}_inapp"
                        name="{{ $item['id'] }}_inapp"
                        {{ $item['inapp'] ? 'checked' : '' }}
                        class="sr-only peer"
                      >
                      <div class="relative w-9 h-5 bg-slate-300 rounded-full peer peer-focus:ring-2 peer-focus:ring-[#0041A5]/25 peer-checked:bg-[#0041A5] after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full"></div>
                    </label>

                    <!-- Email Toggle -->
                    <label class="w-12 flex justify-center cursor-pointer" aria-label="{{ $item['title'] }} Email">
                      <input
                        type="checkbox"
                        id="{{ $item['id'] }}_email"
                        name="{{ $item['id'] }}_email"
                        {{ $item['email'] ? 'checked' : '' }}
                        class="sr-only peer"
                      >
                      <div class="relative w-9 h-5 bg-slate-300 rounded-full peer peer-focus:ring-2 peer-focus:ring-[#0041A5]/25 peer-checked:bg-[#0041A5] after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full"></div>
                    </label>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </section>

      <!-- =================================================================== -->
      <!-- 3. SECURITY SETTINGS                                                -->
      <!-- =================================================================== -->
      <section id="panel-security" class="settings-section-panel hidden bg-white rounded-lg border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center gap-2">
          <i data-lucide="shield-check" class="w-4 h-4 text-[#0041A5]"></i>
          <h3 class="text-sm font-bold text-[#0B2A5B]">Security Settings</h3>
        </div>

        <div class="p-5 space-y-5 text-xs">
          <!-- Numeric Policies -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label for="inputMinPassword" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Min Password Length <span class="text-rose-600">*</span>
              </label>
              <input
                type="number"
                id="inputMinPassword"
                name="min_password_length"
                min="6"
                max="32"
                required
                value="8"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
              <p class="text-[11px] text-[#64748B] mt-1">Default: 8 characters</p>
            </div>

            <div>
              <label for="inputSessionTimeout" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Session Timeout (Mins) <span class="text-rose-600">*</span>
              </label>
              <input
                type="number"
                id="inputSessionTimeout"
                name="session_timeout"
                min="5"
                max="240"
                required
                value="30"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
              <p class="text-[11px] text-[#64748B] mt-1">Idle logout threshold</p>
            </div>

            <div>
              <label for="inputMaxAttempts" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
                Max Login Attempts <span class="text-rose-600">*</span>
              </label>
              <input
                type="number"
                id="inputMaxAttempts"
                name="max_login_attempts"
                min="3"
                max="10"
                required
                value="5"
                class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-md focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
              >
              <p class="text-[11px] text-[#64748B] mt-1">Before temporary lockout</p>
            </div>
          </div>

          <!-- Security Policy Toggles -->
          <div class="border border-slate-200 rounded-lg divide-y divide-slate-100 overflow-hidden">
            <label for="toggleStrongPassword" class="px-4 py-3 flex items-center justify-between gap-4 cursor-pointer hover:bg-slate-50/60 transition">
              <div>
                <p class="font-semibold text-[#1E293B]">Enforce Strong Password Complexity</p>
                <p class="text-[11px] text-[#64748B] mt-0.5">Require uppercase letters, lowercase letters, and numeric digits for user passwords.</p>
              </div>
              <input type="checkbox" id="toggleStrongPassword" name="strong_password" checked class="sr-only peer">
              <div class="relative w-9 h-5 bg-slate-300 rounded-full shrink-0 peer peer-focus:ring-2 peer-focus:ring-[#0041A5]/25 peer-checked:bg-[#0041A5] after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full"></div>
            </label>

            <label for="toggleEmailVerification" class="px-4 py-3 flex items-center justify-between gap-4 cursor-pointer hover:bg-slate-50/60 transition">
              <div>
                <p class="font-semibold text-[#1E293B]">Require Email Verification</p>
                <p class="text-[11px] text-[#64748B] mt-0.5">Verify institutional email addresses before activating new personnel accounts.</p>
              </div>
              <input type="checkbox" id="toggleEmailVerification" name="email_verification" checked class="sr-only peer">
              <div class="relative w-9 h-5 bg-slate-300 rounded-full shrink-0 peer peer-focus:ring-2 peer-focus:ring-[#0041A5]/25 peer-checked:bg-[#0041A5] after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full"></div>
            </label>

            <label for="toggleLoginAudit" class="px-4 py-3 flex items-center justify-between gap-4 cursor-pointer hover:bg-slate-50/60 transition">
              <div>
                <p class="font-semibold text-[#1E293B]">Login Activity Monitoring</p>
                <p class="text-[11px] text-[#64748B] mt-0.5">Log authentication attempts and session events in the system audit trail.</p>
              </div>
              <input type="checkbox" id="toggleLoginAudit" name="login_audit" checked class="sr-only peer">
              <div class="relative w-9 h-5 bg-slate-300 rounded-full shrink-0 peer peer-focus:ring-2 peer-focus:ring-[#0041A5]/25 peer-checked:bg-[#0041A5] after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full"></div>
            </label>
          </div>
        </div>
      </section>

      <!-- =================================================================== -->
      <!-- 4. SYSTEM INFORMATION                                               -->
      <!-- =================================================================== -->
      <section id="panel-system-info" class="settings-section-panel hidden bg-white rounded-lg border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center gap-2">
          <i data-lucide="info" class="w-4 h-4 text-[#0041A5]"></i>
          <h3 class="text-sm font-bold text-[#0B2A5B]">System Information</h3>
        </div>

        <div class="p-5 text-xs">
          <div class="border border-slate-200 rounded-lg divide-y divide-slate-200 overflow-hidden">
            <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-white">
              <span class="text-[#64748B] font-semibold">Application Name</span>
              <span class="font-bold text-[#0B2A5B]">TESDA NIR Task, Calendar, and Attendance Management System</span>
            </div>

            <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-slate-50/50">
              <span class="text-[#64748B] font-semibold">Application Version</span>
              <span class="font-mono font-semibold text-[#1E293B]">1.0.0</span>
            </div>

            <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-white">
              <span class="text-[#64748B] font-semibold">Environment</span>
              <span class="font-semibold text-[#1E293B]">Development</span>
            </div>

            <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-slate-50/50">
              <span class="text-[#64748B] font-semibold">Framework</span>
              <span class="font-semibold text-[#1E293B]">Laravel</span>
            </div>

            <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-white">
              <span class="text-[#64748B] font-semibold">Database</span>
              <span class="font-semibold text-[#1E293B]">MySQL</span>
            </div>

            <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-slate-50/50">
              <span class="text-[#64748B] font-semibold">Region</span>
              <span class="font-semibold text-[#1E293B]">Negros Island Region (Region XVIII)</span>
            </div>

            <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-white">
              <span class="text-[#64748B] font-semibold">System Status</span>
              <span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100/80 text-amber-900">
                  <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>
                  Prototype
                </span>
              </span>
            </div>
          </div>
        </div>
      </section>
    </div>
  </form>
@endsection

@push('scripts')
  <script>
    (function () {
      'use strict';

      const formEl = document.getElementById('simpleSettingsForm');
      const initialValues = new Map();

      function captureInitialState() {
        if (!formEl) return;
        formEl.querySelectorAll('input, select, textarea').forEach((el) => {
          if (!el.id) return;
          initialValues.set(el.id, el.type === 'checkbox' ? el.checked : el.value);
        });
      }

      function restoreInitialState() {
        if (!formEl) return;
        initialValues.forEach((val, id) => {
          const el = document.getElementById(id);
          if (!el) return;
          if (el.type === 'checkbox') {
            el.checked = Boolean(val);
          } else {
            el.value = String(val);
          }
          el.classList.remove('border-rose-500', 'ring-2', 'ring-rose-500/20');
        });
      }

      function switchPanel(targetId) {
        document.querySelectorAll('.settings-section-panel').forEach((panel) => {
          panel.classList.toggle('hidden', panel.id !== targetId);
        });

        document.querySelectorAll('#settingsNavList .settings-nav-item').forEach((btn) => {
          const active = btn.getAttribute('data-target') === targetId;
          btn.className = active
            ? 'settings-nav-item shrink-0 md:shrink w-auto md:w-full text-left px-3 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2.5 transition cursor-pointer bg-[#0041A5] text-white shadow-2xs'
            : 'settings-nav-item shrink-0 md:shrink w-auto md:w-full text-left px-3 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-2.5 transition cursor-pointer text-[#475569] hover:bg-slate-100 hover:text-[#1E293B]';
        });
      }

      function showFeedback(message, isError = false) {
        const banner = document.getElementById('settingsToastBanner');
        const msgEl = document.getElementById('settingsToastMessage');
        const iconEl = document.getElementById('settingsToastIcon');
        if (!banner || !msgEl) return;

        msgEl.textContent = message;

        if (isError) {
          banner.className = 'mt-3 px-4 py-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 text-xs flex items-center justify-between shadow-2xs';
          if (iconEl) {
            iconEl.setAttribute('data-lucide', 'alert-circle');
            iconEl.className = 'w-4 h-4 text-rose-600 shrink-0';
          }
        } else {
          banner.className = 'mt-3 px-4 py-2.5 rounded-lg bg-blue-50 border border-blue-200 text-[#0B2A5B] text-xs flex items-center justify-between shadow-2xs';
          if (iconEl) {
            iconEl.setAttribute('data-lucide', 'check-circle-2');
            iconEl.className = 'w-4 h-4 text-[#0041A5] shrink-0';
          }
        }

        if (window.lucide) lucide.createIcons();
      }

      function handleSave() {
        if (!formEl) return;
        let firstInvalid = null;

        formEl.querySelectorAll('[required]').forEach((field) => {
          field.classList.remove('border-rose-500', 'ring-2', 'ring-rose-500/20');
          const val = field.value.trim();
          let valid = val !== '';

          if (valid && field.type === 'email') {
            valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
          }

          if (valid && field.type === 'number') {
            const num = Number(val);
            const min = field.min !== '' ? Number(field.min) : -Infinity;
            const max = field.max !== '' ? Number(field.max) : Infinity;
            valid = !Number.isNaN(num) && num >= min && num <= max;
          }

          if (!valid) {
            field.classList.add('border-rose-500', 'ring-2', 'ring-rose-500/20');
            if (!firstInvalid) firstInvalid = field;
          }
        });

        if (firstInvalid) {
          const panel = firstInvalid.closest('.settings-section-panel');
          if (panel) switchPanel(panel.id);
          firstInvalid.focus();
          showFeedback('Please complete the highlighted required fields before saving.', true);
          return;
        }

        showFeedback('Changes validated. Note: Settings are simulated in this frontend prototype and not saved to a database.', false);
      }

      document.addEventListener('DOMContentLoaded', function () {
        captureInitialState();
        if (window.lucide) lucide.createIcons();

        document.getElementById('settingsNavList')?.addEventListener('click', function (event) {
          const btn = event.target.closest('.settings-nav-item');
          if (!btn) return;
          const target = btn.getAttribute('data-target');
          if (target) switchPanel(target);
        });

        formEl?.addEventListener('submit', function (event) {
          event.preventDefault();
          handleSave();
        });

        document.getElementById('saveSettingsBtn')?.addEventListener('click', handleSave);

        document.getElementById('resetSettingsBtn')?.addEventListener('click', function () {
          if (window.confirm('Reset all settings fields and toggles to their initial demonstration values?')) {
            restoreInitialState();
            showFeedback('Settings restored to their initial demonstration values.', false);
          }
        });

        document.getElementById('closeSettingsToastBtn')?.addEventListener('click', function () {
          document.getElementById('settingsToastBanner')?.classList.add('hidden');
        });
      });
    })();
  </script>
@endpush