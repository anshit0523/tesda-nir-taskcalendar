@php
  $currentRoute = request()->route() ? request()->route()->getName() : '';

  $navItems = [
    [
      'route' => 'admin.dashboard',
      'pattern' => 'admin.dashboard',
      'icon' => 'layout-dashboard',
      'label' => 'Dashboard'
    ],
    [
      'route' => 'admin.personnel.index',
      'pattern' => 'admin.personnel.*',
      'icon' => 'users',
      'label' => 'Personnel Management'
    ],
    [
      'route' => 'admin.tasks.index',
      'pattern' => 'admin.tasks.*',
      'icon' => 'check-square',
      'label' => 'Task Management'
    ],
    [
      'route' => 'admin.calendar.index',
      'pattern' => 'admin.calendar.*',
      'icon' => 'calendar',
      'label' => 'Calendar Management'
    ],
    [
      'route' => 'admin.attendance.index',
      'pattern' => 'admin.attendance.*',
      'icon' => 'clipboard-check',
      'label' => 'Attendance Management'
    ],
    [
      'route' => 'admin.leave.index',
      'pattern' => 'admin.leave.*',
      'icon' => 'calendar-days',
      'label' => 'Leave Request Management'
    ],
    [
      'route' => 'admin.notifications.index',
      'pattern' => 'admin.notifications.*',
      'icon' => 'bell',
      'label' => 'Notifications'
    ],
    [
      'route' => 'admin.reports.index',
      'pattern' => 'admin.reports.*',
      'icon' => 'chart-no-axes-column',
      'label' => 'Reports'
    ],
    [
      'route' => 'admin.activity-logs.index',
      'pattern' => 'admin.activity-logs.*',
      'icon' => 'clipboard-list',
      'label' => 'Audit Logs'
    ],
    [
      'route' => 'admin.settings',
      'pattern' => 'admin.settings.*',
      'icon' => 'settings',
      'label' => 'System Settings'
    ],
  ];
@endphp

<aside id="app-sidebar"
  class="fixed lg:static inset-y-0 left-0 z-50 w-64 lg:w-64 bg-[#0B2A5B] text-white flex flex-col justify-between transition-all duration-200 -translate-x-full lg:translate-x-0 shrink-0 border-r border-blue-950">
  <div>
    <!-- TESDA NIR Official Header with Logo -->
    <div class="p-4 border-b border-blue-900/80 flex items-center justify-between">
      <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 min-w-0 group">
        <!-- Logo Container -->
        <div class="w-10 h-10 rounded-lg  flex items-center justify-center shrink-0 shadow-xs overflow-hidden">
          <img src="{{ asset('images/TESDA Logo official.png') }}" alt="TESDA NIR Logo"
            class="w-full h-full object-contain"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
          <!-- Fallback Badge if logo file is missing -->
          <span
            class="hidden w-full h-full items-center justify-center bg-[#0041A5] text-[#F59E0B] font-bold text-[10px] tracking-wider rounded">
            TESDA
          </span>
        </div>

        <div class="sidebar-label min-w-0">
          <span
            class="text-sm font-bold text-white block leading-tight truncate group-hover:text-amber-300 transition-colors">
            TESDA NIR
          </span>
          <span class="text-[10px] text-amber-400 font-medium block leading-tight truncate">
            Staff Task & Calendar
          </span>
        </div>
      </a>

      <button onclick="toggleMobileSidebar()" class="lg:hidden text-blue-200 hover:text-white p-1"
        aria-label="Close sidebar">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <!-- System Identifier Subtitle -->
    <div class="sidebar-label px-4 py-2.5 bg-blue-950/60 border-b border-blue-900/60">
      <p class="text-[10px] uppercase tracking-wider text-blue-300 font-semibold">Administration Portal</p>
      <p class="text-[11px] text-white/90 truncate">Staff Task & Calendar Management System</p>
    </div>

    <!-- Navigation Links -->
    <nav class="p-3 space-y-1 text-xs font-medium" aria-label="Main Navigation">
      @foreach($navItems as $item)
        @php $isActive = request()->routeIs($item['pattern']); @endphp
        <a href="{{ route($item['route']) }}"
          class="flex items-center justify-between px-3 py-2.5 rounded-md transition-colors {{ $isActive ? 'bg-[#0041A5] text-white border-l-4 border-[#F59E0B] font-bold' : 'text-blue-100 hover:bg-blue-900/60 hover:text-white' }}">
          <span class="flex items-center space-x-3 min-w-0">
            <i data-lucide="{{ $item['icon'] }}"
              class="w-4 h-4 shrink-0 {{ $isActive ? 'text-[#F59E0B]' : 'text-blue-300' }}"></i>
            <span class="sidebar-label truncate">{{ $item['label'] }}</span>
          </span>
          @if(!empty($item['badge']))
            <span
              class="sidebar-label px-1.5 py-0.5 text-[10px] font-bold bg-[#F59E0B] text-slate-950 rounded-full">{{ $item['badge'] }}</span>
          @endif
        </a>
      @endforeach
    </nav>
  </div>

  <!-- Sidebar Footer / Logout -->
  <div class="p-3 border-t border-blue-900/80 space-y-2">
    <div class="sidebar-label px-3 py-2 rounded-md bg-blue-950/70 border border-blue-900/60">
      <p class="text-[11px] font-bold text-white truncate">Engr. Ricardo V. Alcantara</p>
      <p class="text-[10px] text-blue-300 truncate">System Administrator • ORD-ICT</p>
    </div>

    <form id="logout-form" method="POST" action="{{ route('logout') }}" onsubmit="event.preventDefault(); openConfirmDialog({
          title: 'Sign Out of Administrator Portal',
          message: 'Are you sure you want to end your administrative session?',
          confirmText: 'Logout',
          confirmClass: 'bg-rose-600 hover:bg-rose-700',
          onConfirm: () => document.querySelector('#logout-form').submit()
      });">

    </form>
  </div>
</aside>