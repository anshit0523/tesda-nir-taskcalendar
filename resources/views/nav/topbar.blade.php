<header class="bg-white border-b border-slate-200 sticky top-0 z-30 h-16 px-4 sm:px-6 flex items-center justify-between gap-4">
  <!-- Left: Mobile Toggle, Desktop Collapse & Breadcrumb -->
  <div class="flex items-center space-x-3 min-w-0">
    <button onclick="toggleMobileSidebar()" class="p-2 rounded-md text-[#64748B] hover:bg-slate-100 lg:hidden" aria-label="Open menu">
      <i data-lucide="menu" class="w-5 h-5"></i>
    </button>
    <button onclick="toggleDesktopSidebar()" class="hidden lg:inline-flex p-2 rounded-md text-[#64748B] hover:bg-slate-100" title="Toggle Sidebar">
      <i data-lucide="panel-left" class="w-4 h-4"></i>
    </button>

    <div class="min-w-0">
      <nav class="flex items-center space-x-1.5 text-[11px] text-[#64748B]" aria-label="Breadcrumb">
        <span>TESDA NIR</span>
        <span>/</span>
        <span>Admin</span>
        @hasSection('breadcrumb')
          <span>/</span>
          <span class="text-[#0041A5] font-semibold truncate">@yield('breadcrumb')</span>
        @endif
      </nav>
      <h1 class="text-sm sm:text-base font-bold text-[#0B2A5B] truncate">@yield('page_title', 'Dashboard')</h1>
    </div>
  </div>

  <!-- Right: Global Search, Notifications & Admin Profile -->
  <div class="flex items-center space-x-2 sm:space-x-4">
    <!-- Global Search Interface -->
    <div class="relative hidden md:block w-64 lg:w-80">
      <i data-lucide="search" class="w-3.5 h-3.5 text-[#64748B] absolute left-3 top-1/2 -translate-y-1/2"></i>
      <input type="search" placeholder="Search personnel, tasks, or events..."
             class="w-full pl-9 pr-3 py-1.5 text-xs bg-[#F8FAFC] border border-slate-200 rounded-md focus:outline-none focus:border-[#0041A5] focus:bg-white transition-colors">
    </div>

    <!-- Notification Bell Dropdown -->
    <div class="relative">
      <button onclick="document.getElementById('topbar-notif-menu').classList.toggle('hidden')"
              class="p-2 rounded-md text-[#64748B] hover:bg-slate-100 relative" aria-label="Notifications">
        <i data-lucide="bell" class="w-4 h-4"></i>
        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-[#F59E0B] ring-2 ring-white rounded-full"></span>
      </button>

      <div id="topbar-notif-menu" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg border border-slate-200 shadow-lg z-50 overflow-hidden">
        <div class="px-4 py-2.5 bg-[#0B2A5B] text-white flex items-center justify-between text-xs">
          <span class="font-bold">System Notifications (4 Unread)</span>
          <a href="{{ route('admin.notifications.index') }}" class="text-[11px] text-amber-400 hover:underline">View All</a>
        </div>
        <div class="divide-y divide-slate-100 text-xs max-h-72 overflow-y-auto">
          <a href="{{ route('admin.calendar.approvals') }}" class="block p-3 bg-blue-50/40 hover:bg-slate-50">
            <div class="flex justify-between items-center">
              <span class="font-bold text-[#0041A5]">Event Approval Request</span>
              <span class="text-[10px] text-[#64748B]">12m ago</span>
            </div>
            <p class="text-[#1E293B] mt-0.5">FASD submitted "Q4 Regional Budget Utilization Review" for clearance.</p>
          </a>
          <a href="{{ route('admin.personnel.index') }}" class="block p-3 bg-blue-50/40 hover:bg-slate-50">
            <div class="flex justify-between items-center">
              <span class="font-bold text-[#0B2A5B]">Account Activation Notice</span>
              <span class="text-[10px] text-[#64748B]">1h ago</span>
            </div>
            <p class="text-[#1E293B] mt-0.5">New Regular Staff account created for Maria Elena Bautista (ROD).</p>
          </a>
        </div>
      </div>
    </div>

    <!-- Administrator Profile Dropdown -->
    <div class="relative border-l border-slate-200 pl-3">
      <button onclick="document.getElementById('topbar-profile-menu').classList.toggle('hidden')"
              class="flex items-center space-x-2.5 text-left focus:outline-none">
        <div class="w-8 h-8 rounded-md bg-[#0041A5] text-white text-xs font-bold flex items-center justify-center">
          RA
        </div>
        <div class="hidden sm:block">
          <p class="text-xs font-bold text-[#1E293B] leading-none">Engr. Ricardo Alcantara</p>
          <p class="text-[10px] text-[#64748B] mt-0.5 leading-none">Administrator</p>
        </div>
        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#64748B] hidden sm:inline"></i>
      </button>

      <div id="topbar-profile-menu" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-lg border border-slate-200 shadow-lg z-50 py-1 text-xs">
        <div class="px-3.5 py-2 border-b border-slate-100">
          <p class="font-bold text-[#1E293B]">Engr. Ricardo V. Alcantara</p>
          <p class="text-[11px] text-[#64748B]">rvalcantara@tesda.gov.ph</p>
        </div>
        <a href="{{ route('admin.settings') }}" class="flex items-center space-x-2 px-3.5 py-2 text-[#1E293B] hover:bg-slate-50">
          <i data-lucide="settings" class="w-3.5 h-3.5 text-[#64748B]"></i>
          <span>System Settings</span>
        </a>
        <a href="{{ route('admin.activity-logs.index') }}" class="flex items-center space-x-2 px-3.5 py-2 text-[#1E293B] hover:bg-slate-50">
          <i data-lucide="history" class="w-3.5 h-3.5 text-[#64748B]"></i>
          <span>My Audit Trail</span>
        </a>
        <div class="border-t border-slate-100 mt-1 pt-1">
          <button onclick="openConfirmDialog({ title: 'Sign Out', message: 'End your current TESDA NIR Administrator session?', confirmText: 'Logout', confirmClass: 'bg-rose-600 hover:bg-rose-700', onConfirm: () => window.location.href='/' })"
                  class="w-full flex items-center space-x-2 px-3.5 py-2 text-rose-600 hover:bg-rose-50 font-semibold">
            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
            <span>Logout</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</header>