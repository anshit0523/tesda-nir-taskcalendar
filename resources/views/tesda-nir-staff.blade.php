<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TESDA Task Management Calendar — NIR Regional Office Portal</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
    body {
      font-family: 'Frutiger', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    @media print {
      .no-print { display: none !important; }
      .print-full { width: 100% !important; margin: 0 !important; padding: 0 !important; }
    }
  </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased overflow-x-hidden">

  <!-- MOBILE SIDEBAR BACKDROP -->
  <div id="mobile-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden"></div>

  <div class="flex min-h-screen">

    <!-- ==================== LEFT SIDEBAR ==================== -->
    <aside id="sidebar" class="no-print fixed lg:static inset-y-0 left-0 z-50 w-64 bg-[#0B2A5B] text-white flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0 shrink-0 shadow-xl lg:shadow-none">
      <div>
        <!-- TESDA Logo & System Name -->
        <div class="p-4 border-b border-blue-900/80 flex items-center justify-between">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-lg bg-[#0041A5] border border-amber-400/60 flex items-center justify-center font-bold text-amber-400 text-xs tracking-wider shadow-sm shrink-0">
              TESDA
            </div>
            <div>
              <h1 class="text-sm font-bold leading-tight text-white">TESDA NIR</h1>
              <p id="sidebar-subtitle" class="text-[11px] text-amber-400 font-medium leading-tight">Staff Task & Calendar</p>
            </div>
          </div>
          <button onclick="toggleSidebar()" class="lg:hidden text-blue-200 hover:text-white">
            <i data-lucide="x" class="w-5 h-5"></i>
          </button>
        </div>

        <!-- Role-Aware Navigation Menu -->
        <nav class="p-3 space-y-1 text-sm font-medium">
          <button onclick="navigate('dashboard')" data-nav="dashboard" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg bg-[#0041A5] text-white border-l-4 border-[#F59E0B]">
            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
            <span id="nav-label-dashboard">My Dashboard</span>
          </button>

          <button onclick="navigate('calendar')" data-nav="calendar" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="calendar" class="w-4 h-4 shrink-0"></i>
            <span id="nav-label-calendar">Office Calendar</span>
          </button>

          <button onclick="navigate('tasks')" data-nav="tasks" data-roles="regional_director,regular_staff,jo_staff" class="nav-item role-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="check-square" class="w-4 h-4 shrink-0"></i>
            <span id="nav-label-tasks">My Assigned Tasks</span>
          </button>

          <button onclick="navigate('requests')" data-nav="requests" data-roles="regular_staff" class="nav-item role-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="send" class="w-4 h-4 shrink-0"></i>
            <span>My Event Requests</span>
          </button>

          <button onclick="navigate('approvals')" data-nav="approvals" data-roles="regional_director" class="nav-item role-item hidden w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <span class="flex items-center space-x-3">
              <i data-lucide="clipboard-check" class="w-4 h-4 shrink-0"></i>
              <span>Approval Queue</span>
            </span>
            <span class="px-1.5 py-0.5 text-[10px] font-bold bg-[#F59E0B] text-slate-950 rounded-full">2</span>
          </button>

          <button onclick="navigate('reports')" data-nav="reports" data-roles="regional_director,regular_staff" class="nav-item role-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0"></i>
            <span id="nav-label-reports">Division Accomplishments</span>
          </button>

          <button onclick="navigate('users')" data-nav="users" data-roles="admin" class="nav-item role-item hidden w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
            <span>User & Division Mgmt</span>
          </button>

          <button onclick="navigate('audit')" data-nav="audit" data-roles="admin" class="nav-item role-item hidden w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i>
            <span>Audit Logs & Backup</span>
          </button>

          <button onclick="navigate('settings')" data-nav="settings" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="settings" class="w-4 h-4 shrink-0"></i>
            <span id="nav-label-settings">Settings</span>
          </button>
        </nav>
      </div>

      <!-- Staff Profile Footer -->
      <div class="p-4 border-t border-blue-900/80 bg-blue-950/60">
        <div class="flex items-center space-x-3">
          <div id="sidebar-avatar" class="w-9 h-9 rounded-full bg-amber-500 text-slate-950 font-bold text-xs flex items-center justify-center shrink-0">JD</div>
          <div class="min-w-0">
            <p id="sidebar-user-name" class="text-xs font-bold text-white truncate">Juan Dela Cruz</p>
            <p id="sidebar-user-role" class="text-[11px] text-blue-300 truncate">Regular Staff • ROD</p>
          </div>
        </div>
      </div>
    </aside>

    <!-- ==================== MAIN CONTENT WRAPPER ==================== -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- TOP NAVIGATION BAR -->
      <header class="no-print bg-white border-b border-slate-200 sticky top-0 z-30 h-16 px-4 sm:px-6 flex items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
          <button onclick="toggleSidebar()" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 lg:hidden">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>
          <div>
            <h2 id="topbar-title" class="text-base sm:text-lg font-bold text-[#0B2A5B]">My Dashboard</h2>
            <p id="topbar-subtitle" class="text-[11px] text-slate-500 hidden sm:block">TESDA Negros Island Region • Regular Staff Workspace</p>
          </div>
        </div>

        <div class="flex items-center space-x-2 sm:space-x-3">
          <!-- Prototype Role Switcher -->
          <div class="flex items-center bg-blue-50 border border-blue-200 rounded-lg px-2.5 py-1">
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#0041A5] mr-2 hidden md:inline">Active Role:</span>
            <select id="role-switcher" onchange="switchRole(this.value)" class="text-xs font-bold text-[#0B2A5B] bg-transparent focus:outline-none cursor-pointer">
              <option value="regular_staff" selected>3. Regular Staff (ROD)</option>
              <option value="regional_director">2. Regional Director (ORD)</option>
              <option value="jo_staff">4. J.O. / Non-Regular Staff</option>
              <option value="admin">1. System Administrator</option>
            </select>
          </div>

          <!-- Current Date Badge -->
          <span class="hidden xl:inline-flex items-center text-xs font-medium text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 mr-1.5 text-[#0041A5]"></i>
            Nov 14, 2026
          </span>

          <!-- Notification Bell -->
          <div class="relative">
            <button onclick="toggleNotifications()" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 relative">
              <i data-lucide="bell" class="w-5 h-5"></i>
              <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-600 rounded-full"></span>
            </button>
            <div id="notification-panel" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-slate-200 z-50 overflow-hidden">
              <div class="px-4 py-3 bg-[#0B2A5B] text-white flex justify-between items-center">
                <span class="text-xs font-bold">Notifications (2)</span>
                <span id="notif-badge-unit" class="text-[10px] text-amber-400">ROD Unit</span>
              </div>
              <div class="divide-y divide-slate-100 text-xs">
                <div class="p-3 hover:bg-slate-50">
                  <p class="font-semibold text-slate-800">New Task Assigned to You</p>
                  <p class="text-slate-500 mt-0.5">Engr. Maria Santos assigned "Consolidate Provincial Reports" (Due Nov 15).</p>
                  <span class="text-[10px] text-slate-400">20 mins ago</span>
                </div>
                <div class="p-3 hover:bg-slate-50">
                  <p class="font-semibold text-slate-800">Event Request Approved</p>
                  <p class="text-slate-500 mt-0.5">Your request for "ROD Operations Alignment" was approved by the Regional Director.</p>
                  <span class="text-[10px] text-slate-400">2 hours ago</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Logged-in Staff Menu -->
          <div class="flex items-center space-x-2 border-l border-slate-200 pl-3">
            <div id="topbar-avatar" class="w-8 h-8 rounded-full bg-[#0041A5] text-white text-xs font-bold flex items-center justify-center">JD</div>
            <span id="topbar-username" class="text-xs font-semibold text-slate-700 hidden sm:inline">Juan Dela Cruz</span>
          </div>
        </div>
      </header>

      <!-- ==================== MAIN CONTENT AREA ==================== -->
      <main class="p-4 sm:p-6 flex-1 space-y-6 print-full">

        <!-- 1. DASHBOARD PAGE -->
        <section id="page-dashboard" class="page-section space-y-6">
          <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0B2A5B] via-[#072357] to-[#0041A5] p-6 sm:p-8 text-white shadow-md">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
              <div class="space-y-3 max-w-2xl">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/10 border border-amber-400/30 text-amber-400 text-xs font-medium">
                  <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                  <span id="hero-badge">Regional Operations Division (ROD) • Regular Staff</span>
                </div>
                <h1 id="hero-title" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">Welcome back, Juan Dela Cruz</h1>
                <p id="hero-desc" class="text-xs sm:text-sm text-blue-100/90 leading-relaxed">View your assigned deliverables, coordinate division activities, propose internal events, and submit accomplishment updates.</p>
              </div>
              <div id="hero-actions" class="flex flex-wrap items-center gap-3 shrink-0"></div>
            </div>
          </div>

          <!-- 4 SUMMARY KPI CARDS -->
          <div id="dashboard-kpis" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4"></div>

          <!-- Primary Workspace Grid -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
              <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 id="dash-table-title" class="font-bold text-sm text-[#0B2A5B]">My Active Deliverables</h3>
                <button id="dash-table-link" onclick="navigate('tasks')" class="text-xs font-semibold text-[#0041A5] hover:underline">Manage All →</button>
              </div>
              <div id="dash-table-body" class="overflow-x-auto"></div>
            </div>

            <!-- Right Column: Upcoming Approved Office Schedule -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-4">
              <div class="flex items-center justify-between">
                <h3 class="font-bold text-sm text-[#0B2A5B]">Upcoming Office Schedule</h3>
                <button onclick="navigate('calendar')" class="text-xs font-semibold text-[#0041A5] hover:underline">Full Calendar</button>
              </div>
              <div class="space-y-3 text-xs">
                <div class="p-3 rounded-xl bg-blue-50/70 border border-blue-100">
                  <div class="flex justify-between items-center">
                    <span class="font-bold text-[#0041A5]">Nov 16 • 9:00 AM</span>
                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full text-[10px] font-bold">Approved</span>
                  </div>
                  <p class="font-bold text-slate-900 mt-1">NIR Regional Management Committee Meeting</p>
                  <p class="text-slate-500 mt-0.5">Venue: Executive Conference Room</p>
                </div>

                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                  <div class="flex justify-between items-center">
                    <span class="font-bold text-slate-700">Nov 21 • 8:30 AM</span>
                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full text-[10px] font-bold">Approved</span>
                  </div>
                  <p class="font-bold text-slate-900 mt-1">ROD Monthly Operations Alignment</p>
                  <p class="text-slate-500 mt-0.5">Venue: Regional Office Hall</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- 2. OFFICE CALENDAR PAGE (Enhanced with Division Filter & Color Legend from File 2) -->
        <section id="page-calendar" class="page-section hidden space-y-6">
          <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
              <span class="text-sm font-bold text-[#0B2A5B]">November 2026 — TESDA NIR Schedule</span>
              <span id="cal-scope-badge" class="px-2.5 py-0.5 bg-blue-50 text-[#0041A5] rounded-full text-[11px] font-semibold">All Regional Events</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <select onchange="filterCalendarEvents(this.value)" class="text-xs border border-slate-200 rounded-lg px-3 py-2 bg-white">
                <option value="all">All NIR Divisions</option>
                <option value="ORD">ORD (Office of Regional Director)</option>
                <option value="ROD">ROD (Regional Operations)</option>
                <option value="FASD">FASD (Finance & Admin)</option>
              </select>
              <button id="btn-cal-propose" onclick="openModal('modal-request-event')" class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-bold rounded-lg flex items-center space-x-1.5">
                <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                <span id="btn-cal-propose-text">Propose Event Schedule</span>
              </button>
            </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <div class="lg:col-span-3 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
              <div class="grid grid-cols-7 bg-[#0B2A5B] text-white text-xs font-semibold text-center py-2.5">
                <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
              </div>
              <div class="grid grid-cols-7 divide-x divide-y divide-slate-200 text-xs">
                <div class="h-24 p-2 bg-slate-50/50 text-slate-400">1</div>
                <div class="h-24 p-2">2</div>
                <div class="h-24 p-2">3
                  <div data-div="FASD" onclick="selectEvent('Flag Raising & Convocation', 'Nov 3, 2026 • 8:00 AM', 'Regional Office Grounds', 'All Divisions', 'Approved')" class="cal-event-pill mt-1 p-1 bg-blue-100 text-[#0041A5] rounded font-semibold truncate cursor-pointer hover:bg-blue-200">8:00 AM Flag Raising</div>
                </div>
                <div class="h-24 p-2">4</div><div class="h-24 p-2">5</div><div class="h-24 p-2">6</div><div class="h-24 p-2 bg-slate-50/50">7</div>

                <div class="h-24 p-2 bg-slate-50/50">8</div><div class="h-24 p-2">9</div><div class="h-24 p-2">10</div><div class="h-24 p-2">11</div><div class="h-24 p-2">12</div><div class="h-24 p-2">13</div>
                <div class="h-24 p-2 bg-blue-50/40"><span class="px-1.5 py-0.5 bg-[#0041A5] text-white rounded font-bold">14</span></div>

                <div class="h-24 p-2 bg-slate-50/50">15</div>
                <div class="h-24 p-2">16
                  <div data-div="ORD" onclick="selectEvent('NIR Regional Management Committee Meeting', 'Nov 16, 2026 • 9:00 AM', 'Executive Conference Room', 'ORD / All Units', 'Approved')" class="cal-event-pill mt-1 p-1 bg-emerald-100 text-emerald-800 rounded font-semibold truncate cursor-pointer hover:bg-emerald-200">9:00 AM RMC Meeting</div>
                </div>
                <div class="h-24 p-2">17</div>
                <div class="h-24 p-2">18
                  <div id="cal-pending-event" data-div="FASD" onclick="selectEvent('Q4 Financial & Budget Utilization Review', 'Nov 18, 2026 • 1:30 PM', 'FASD Meeting Room', 'FASD', 'Pending Approval')" class="cal-event-pill mt-1 p-1 bg-amber-100 text-amber-800 rounded font-semibold truncate cursor-pointer hover:bg-amber-200">1:30 PM Q4 Budget</div>
                </div>
                <div class="h-24 p-2">19</div><div class="h-24 p-2">20</div>
                <div class="h-24 p-2 bg-slate-50/50">21
                  <div data-div="ROD" onclick="selectEvent('ROD Monthly Operations Alignment', 'Nov 21, 2026 • 8:30 AM', 'Regional Office Hall', 'ROD', 'Approved')" class="cal-event-pill mt-1 p-1 bg-emerald-100 text-emerald-800 rounded font-semibold truncate cursor-pointer hover:bg-emerald-200">8:30 AM Alignment</div>
                </div>

                <div class="h-24 p-2 bg-slate-50/50">22</div><div class="h-24 p-2">23</div><div class="h-24 p-2">24</div>
                <div class="h-24 p-2">25
                  <div data-div="ORD" onclick="selectEvent('ISO 9001:2015 Internal Quality Audit', 'Nov 25, 2026 • 9:00 AM', 'All Regional Units', 'QMS Committee', 'Approved')" class="cal-event-pill mt-1 p-1 bg-purple-100 text-purple-800 rounded font-semibold truncate cursor-pointer hover:bg-purple-200">9:00 AM ISO Audit</div>
                </div>
                <div class="h-24 p-2">26</div><div class="h-24 p-2">27</div><div class="h-24 p-2 bg-slate-50/50">28</div>
              </div>
              <!-- Status Legend from File 2 -->
              <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center gap-4 text-xs">
                <span class="font-bold text-slate-600">Legend:</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded bg-emerald-500 mr-1.5"></span>Approved Event</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded bg-amber-500 mr-1.5"></span>Pending Approval</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded bg-[#0041A5] mr-1.5"></span>Convocation</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded bg-purple-600 mr-1.5"></span>Quality Audit</span>
              </div>
            </div>

            <!-- Event Details Side Panel -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-4">
              <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h4 class="font-bold text-sm text-[#0B2A5B]">Event Info</h4>
                <span id="detail-status" class="px-2 py-0.5 text-[11px] font-semibold bg-emerald-100 text-emerald-800 rounded-full">Approved</span>
              </div>
              <div class="space-y-3 text-xs">
                <div>
                  <p class="text-slate-400">Title</p>
                  <p id="detail-title" class="font-bold text-slate-900 text-sm mt-0.5">NIR Regional Management Committee Meeting</p>
                </div>
                <div>
                  <p class="text-slate-400">Date & Time</p>
                  <p id="detail-datetime" class="text-slate-700 font-semibold mt-0.5">Nov 16, 2026 • 9:00 AM</p>
                </div>
                <div>
                  <p class="text-slate-400">Venue</p>
                  <p id="detail-venue" class="text-slate-700 font-semibold mt-0.5">Executive Conference Room</p>
                </div>
                <div>
                  <p class="text-slate-400">Participants / Unit</p>
                  <p id="detail-division" class="text-slate-700 font-semibold mt-0.5">ORD / All Units</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- 3. TASKS & DELIVERABLES PAGE (Enhanced with Status Tabs & Live Search from File 2) -->
        <section id="page-tasks" class="page-section hidden space-y-6">
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h3 id="tasks-page-heading" class="text-base font-bold text-[#0B2A5B]">My Assigned Tasks & Division Deliverables</h3>
              <p id="tasks-page-sub" class="text-xs text-slate-500">Update task progress, upload supporting documents, or assign authorized division tasks.</p>
            </div>
            <button id="btn-assign-task" onclick="openModal('modal-assign-task')" class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-bold rounded-lg flex items-center space-x-1.5 self-start sm:self-auto">
              <i data-lucide="plus" class="w-4 h-4"></i>
              <span id="btn-assign-task-text">Assign Division Task</span>
            </button>
          </div>

          <!-- Active Tasks Table with Filter Tabs & Search -->
          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 pt-4 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
              <div class="flex space-x-4 text-xs font-semibold overflow-x-auto">
                <button onclick="filterTasks('all', this)" class="task-tab pb-3 border-b-2 border-[#0041A5] text-[#0041A5] whitespace-nowrap">All Active (3)</button>
                <button onclick="filterTasks('In Progress', this)" class="task-tab pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap">In Progress (2)</button>
                <button onclick="filterTasks('Overdue', this)" class="task-tab pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap">Overdue (1)</button>
              </div>
              <div class="pb-3">
                <input type="text" onkeyup="searchTaskTable(this.value)" placeholder="Filter tasks or personnel..." class="text-xs border border-slate-200 rounded-lg px-3 py-1.5 w-full md:w-56">
              </div>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                  <tr>
                    <th class="px-4 py-3 font-semibold">Task Description</th>
                    <th class="px-4 py-3 font-semibold">Assigned By</th>
                    <th class="px-4 py-3 font-semibold">Deadline</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold">Supporting Docs</th>
                    <th class="px-4 py-3 font-semibold">Current Progress</th>
                    <th class="px-4 py-3 font-semibold text-right">Action</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <tr data-status="In Progress" class="task-row hover:bg-slate-50">
                    <td class="px-4 py-3">
                      <p class="font-bold text-slate-800">Consolidate Provincial Accomplishment Reports</p>
                      <p class="text-[11px] text-slate-500">Related Event: NIR RMC Meeting • ROD</p>
                    </td>
                    <td class="px-4 py-3">Engr. Maria Santos</td>
                    <td class="px-4 py-3">Nov 15, 2026</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">In Progress</span></td>
                    <td class="px-4 py-3">
                      <span id="doc-badge-1" class="inline-flex items-center px-2 py-0.5 bg-blue-50 text-[#0041A5] rounded font-medium">
                        <i data-lucide="paperclip" class="w-3 h-3 mr-1"></i> ROD_Matrix_v2.pdf
                      </span>
                    </td>
                    <td class="px-4 py-3 w-36">
                      <div class="flex items-center space-x-2">
                        <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden"><div id="task-bar-1" class="bg-amber-500 h-full w-[75%] transition-all"></div></div>
                        <span id="task-pct-1" class="font-bold">75%</span>
                      </div>
                    </td>
                    <td class="px-4 py-3 text-right">
                      <button onclick="openProgressModal('Consolidate Provincial Accomplishment Reports', 75, 'task-bar-1', 'task-pct-1', 'doc-badge-1')" class="px-3 py-1.5 bg-[#0041A5] text-white rounded-lg font-semibold hover:bg-[#0B2A5B]">Update & Upload</button>
                    </td>
                  </tr>
                  <tr data-status="In Progress" class="task-row hover:bg-slate-50">
                    <td class="px-4 py-3">
                      <p class="font-bold text-slate-800">Prepare ROD Field Monitoring Checklist</p>
                      <p class="text-[11px] text-slate-500">Related Event: ROD Operations Alignment • ROD</p>
                    </td>
                    <td class="px-4 py-3">Engr. Maria Santos</td>
                    <td class="px-4 py-3">Nov 19, 2026</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">In Progress</span></td>
                    <td class="px-4 py-3">
                      <span id="doc-badge-2" class="text-slate-400 italic">No file attached</span>
                    </td>
                    <td class="px-4 py-3 w-36">
                      <div class="flex items-center space-x-2">
                        <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden"><div id="task-bar-2" class="bg-amber-500 h-full w-[40%] transition-all"></div></div>
                        <span id="task-pct-2" class="font-bold">40%</span>
                      </div>
                    </td>
                    <td class="px-4 py-3 text-right">
                      <button onclick="openProgressModal('Prepare ROD Field Monitoring Checklist', 40, 'task-bar-2', 'task-pct-2', 'doc-badge-2')" class="px-3 py-1.5 bg-[#0041A5] text-white rounded-lg font-semibold hover:bg-[#0B2A5B]">Update & Upload</button>
                    </td>
                  </tr>
                  <tr data-status="Overdue" class="task-row hover:bg-slate-50">
                    <td class="px-4 py-3">
                      <p class="font-bold text-slate-800">Submit Quarterly Office Supplies Inventory</p>
                      <p class="text-[11px] text-slate-500">FASD Property & Supply Verification</p>
                    </td>
                    <td class="px-4 py-3">Ana Reyes</td>
                    <td class="px-4 py-3 text-rose-600 font-bold">Nov 10, 2026</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-rose-100 text-rose-800 rounded-full font-semibold">Overdue</span></td>
                    <td class="px-4 py-3">
                      <span id="doc-badge-3" class="text-slate-400 italic">No file attached</span>
                    </td>
                    <td class="px-4 py-3 w-36">
                      <div class="flex items-center space-x-2">
                        <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden"><div id="task-bar-3" class="bg-rose-600 h-full w-[40%] transition-all"></div></div>
                        <span id="task-pct-3" class="font-bold">40%</span>
                      </div>
                    </td>
                    <td class="px-4 py-3 text-right">
                      <button onclick="openProgressModal('Submit Quarterly Office Supplies Inventory', 40, 'task-bar-3', 'task-pct-3', 'doc-badge-3')" class="px-3 py-1.5 bg-[#0041A5] text-white rounded-lg font-semibold hover:bg-[#0B2A5B]">Update & Upload</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Personal Task History -->
          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
              <h4 class="font-bold text-sm text-[#0B2A5B]">Personal Completed Task History & Remarks</h4>
              <span class="text-[11px] text-slate-500">Verified Accomplishments</span>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                  <tr>
                    <th class="px-4 py-3 font-semibold">Completed Task</th>
                    <th class="px-4 py-3 font-semibold">Date Completed</th>
                    <th class="px-4 py-3 font-semibold">Attached Proof</th>
                    <th class="px-4 py-3 font-semibold">Completion Remarks</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <tr>
                    <td class="px-4 py-3 font-semibold text-slate-800">Encode Siquijor Training Center Attendance Logs</td>
                    <td class="px-4 py-3 text-slate-600">Nov 12, 2026</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 rounded font-medium">Siquijor_Attendance_Signed.pdf</span></td>
                    <td class="px-4 py-3 text-slate-600">All 48 trainee records encoded and verified against physical logbook.</td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 font-semibold text-slate-800">Digitize UTPRAS Compliance Folders (Batch 3)</td>
                    <td class="px-4 py-3 text-slate-600">Nov 04, 2026</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 rounded font-medium">UTPRAS_Batch3_Index.xlsx</span></td>
                    <td class="px-4 py-3 text-slate-600">Uploaded to ROD shared repository ahead of audit schedule.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- 4. MY EVENT REQUESTS PAGE (REGULAR STAFF ONLY) -->
        <section id="page-requests" class="page-section hidden space-y-6">
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h3 class="text-base font-bold text-[#0B2A5B]">My Division Event Schedule Requests</h3>
              <p class="text-xs text-slate-500">Track Regional Director clearance status for events proposed by your unit.</p>
            </div>
            <button onclick="openModal('modal-request-event')" class="px-4 py-2 bg-[#F59E0B] text-slate-950 text-xs font-bold rounded-lg flex items-center space-x-1.5 self-start sm:self-auto">
              <i data-lucide="plus" class="w-4 h-4"></i>
              <span>New Event Request</span>
            </button>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
              <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                  <th class="px-4 py-3 font-semibold">Proposed Event</th>
                  <th class="px-4 py-3 font-semibold">Requested Date & Venue</th>
                  <th class="px-4 py-3 font-semibold">Submitted On</th>
                  <th class="px-4 py-3 font-semibold">RD Approval Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr>
                  <td class="px-4 py-3 font-bold text-slate-800">Negros Oriental TVET Focal Coordination</td>
                  <td class="px-4 py-3">Nov 26, 2026 • Conference Room B</td>
                  <td class="px-4 py-3 text-slate-500">Nov 12, 2026</td>
                  <td class="px-4 py-3"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">Pending RD Clearance</span></td>
                </tr>
                <tr>
                  <td class="px-4 py-3 font-bold text-slate-800">ROD Monthly Operations Alignment</td>
                  <td class="px-4 py-3">Nov 21, 2026 • Regional Office Hall</td>
                  <td class="px-4 py-3 text-slate-500">Nov 05, 2026</td>
                  <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold">Approved</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- 5. APPROVAL QUEUE PAGE (REGIONAL DIRECTOR ONLY) -->
        <section id="page-approvals" class="page-section hidden space-y-6">
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h3 class="text-base font-bold text-[#0B2A5B]">Office of the Regional Director — Event Approval Queue</h3>
              <p class="text-xs text-slate-500">Approve, reject, or return event proposals across ORD, ROD, and FASD.</p>
            </div>
            <span class="px-3 py-1 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg text-xs font-semibold">Exclusive Executive Authority</span>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                  <tr>
                    <th class="px-4 py-3 font-semibold">Event Proposal</th>
                    <th class="px-4 py-3 font-semibold">Proponent & Division</th>
                    <th class="px-4 py-3 font-semibold">Schedule & Venue</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold text-right">Executive Decision</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-800">Q4 Financial & Budget Utilization Review</td>
                    <td class="px-4 py-3">Ana Reyes • <span class="font-semibold text-[#0041A5]">FASD</span></td>
                    <td class="px-4 py-3">Nov 18, 2026 • FASD Meeting Room</td>
                    <td class="px-4 py-3"><span id="rd-appr-1" class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">Pending</span></td>
                    <td class="px-4 py-3 text-right space-x-1">
                      <button onclick="setApprovalStatus('rd-appr-1', 'Approved', 'bg-emerald-100 text-emerald-800')" class="px-2.5 py-1 bg-emerald-600 text-white rounded font-semibold hover:bg-emerald-700">Approve</button>
                      <button onclick="setApprovalStatus('rd-appr-1', 'Returned', 'bg-amber-100 text-amber-800')" class="px-2.5 py-1 bg-amber-100 text-amber-800 rounded font-semibold hover:bg-amber-200">Return</button>
                      <button onclick="setApprovalStatus('rd-appr-1', 'Rejected', 'bg-rose-100 text-rose-800')" class="px-2.5 py-1 bg-rose-100 text-rose-700 rounded font-semibold hover:bg-rose-200">Reject</button>
                    </td>
                  </tr>
                  <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-800">Negros Oriental TVET Focal Coordination</td>
                    <td class="px-4 py-3">Juan Dela Cruz • <span class="font-semibold text-[#0041A5]">ROD</span></td>
                    <td class="px-4 py-3">Nov 26, 2026 • Conference Room B</td>
                    <td class="px-4 py-3"><span id="rd-appr-2" class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">Pending</span></td>
                    <td class="px-4 py-3 text-right space-x-1">
                      <button onclick="setApprovalStatus('rd-appr-2', 'Approved', 'bg-emerald-100 text-emerald-800')" class="px-2.5 py-1 bg-emerald-600 text-white rounded font-semibold hover:bg-emerald-700">Approve</button>
                      <button onclick="setApprovalStatus('rd-appr-2', 'Returned', 'bg-amber-100 text-amber-800')" class="px-2.5 py-1 bg-amber-100 text-amber-800 rounded font-semibold hover:bg-amber-200">Return</button>
                      <button onclick="setApprovalStatus('rd-appr-2', 'Rejected', 'bg-rose-100 text-rose-800')" class="px-2.5 py-1 bg-rose-100 text-rose-700 rounded font-semibold hover:bg-rose-200">Reject</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- 6. REPORTS & ACCOMPLISHMENTS PAGE -->
        <section id="page-reports" class="page-section hidden space-y-6">
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h3 class="text-base font-bold text-[#0B2A5B]">Division Accomplishment Reports</h3>
              <p class="text-xs text-slate-500">Submit and review monthly task accomplishment summaries for TESDA NIR.</p>
            </div>
            <div class="flex items-center space-x-2 no-print">
              <button id="btn-submit-accomplishment" onclick="openModal('modal-accomplishment')" class="px-4 py-2 bg-[#F59E0B] text-slate-950 text-xs font-bold rounded-lg flex items-center space-x-1.5">
                <i data-lucide="file-plus" class="w-4 h-4"></i>
                <span>Submit Accomplishment</span>
              </button>
              <button onclick="window.print()" class="px-4 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-bold rounded-lg flex items-center space-x-1.5">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Print Summary</span>
              </button>
            </div>
          </div>
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
              <h4 class="font-bold text-sm text-[#0B2A5B] mb-4">Division Deliverable Completion Rate</h4>
              <div class="space-y-4 text-xs">
                <div>
                  <div class="flex justify-between font-semibold mb-1"><span>ORD (Office of Regional Director)</span><span>92%</span></div>
                  <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden"><div class="bg-[#0041A5] h-full w-[92%]"></div></div>
                </div>
                <div>
                  <div class="flex justify-between font-semibold mb-1"><span>ROD (Regional Operations Division)</span><span>85%</span></div>
                  <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden"><div class="bg-emerald-600 h-full w-[85%]"></div></div>
                </div>
                <div>
                  <div class="flex justify-between font-semibold mb-1"><span>FASD (Finance & Admin Services)</span><span>79%</span></div>
                  <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden"><div class="bg-[#F59E0B] h-full w-[79%]"></div></div>
                </div>
              </div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
              <h4 class="font-bold text-sm text-[#0B2A5B] mb-4">Submitted Staff Accomplishment Reports</h4>
              <div class="space-y-3 text-xs">
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200/80 flex justify-between items-start">
                  <div>
                    <p class="font-bold text-slate-800">ROD Weekly Provincial TVET Monitoring Summary</p>
                    <p class="text-slate-500 mt-0.5">Submitted by Juan Dela Cruz (ROD) • Nov 12, 2026</p>
                  </div>
                  <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold">Reviewed</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200/80 flex justify-between items-start">
                  <div>
                    <p class="font-bold text-slate-800">FASD Q4 Procurement & Supply Status Matrix</p>
                    <p class="text-slate-500 mt-0.5">Submitted by Ana Reyes (FASD) • Nov 11, 2026</p>
                  </div>
                  <span class="px-2 py-0.5 bg-blue-100 text-[#0041A5] rounded-full font-semibold">Submitted</span>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- 7. USER & DIVISION MANAGEMENT PAGE (SYSTEM ADMIN ONLY) -->
        <section id="page-users" class="page-section hidden space-y-6">
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h3 class="text-base font-bold text-[#0B2A5B]">TESDA NIR Personnel Accounts & Organizational Units</h3>
              <p class="text-xs text-slate-500">Create accounts, assign the 4 system roles, manage divisions (ORD, ROD, FASD), and reset credentials.</p>
            </div>
            <button onclick="openModal('modal-add-user')" class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-bold rounded-lg flex items-center space-x-1.5 self-start sm:self-auto">
              <i data-lucide="user-plus" class="w-4 h-4"></i>
              <span>Create Personnel Account</span>
            </button>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                  <tr>
                    <th class="px-4 py-3 font-semibold">Personnel Name</th>
                    <th class="px-4 py-3 font-semibold">Assigned Role</th>
                    <th class="px-4 py-3 font-semibold">Division</th>
                    <th class="px-4 py-3 font-semibold">Account Status</th>
                    <th class="px-4 py-3 font-semibold text-right">Admin Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <tr>
                    <td class="px-4 py-3 font-bold text-slate-800">Dir. Roberto Mendoza</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-purple-100 text-purple-800 rounded font-semibold">Regional Director</span></td>
                    <td class="px-4 py-3">ORD</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold">Active</span></td>
                    <td class="px-4 py-3 text-right space-x-1">
                      <button onclick="alert('Password reset link sent to Dir. Roberto Mendoza.')" class="px-2.5 py-1 border border-slate-200 rounded font-semibold hover:bg-slate-50">Reset Password</button>
                    </td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 font-bold text-slate-800">Juan Dela Cruz</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-blue-100 text-[#0041A5] rounded font-semibold">Regular Staff</span></td>
                    <td class="px-4 py-3">ROD</td>
                    <td class="px-4 py-3"><span id="user-status-jd" class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold">Active</span></td>
                    <td class="px-4 py-3 text-right space-x-1">
                      <button onclick="alert('Password reset link sent to Juan Dela Cruz.')" class="px-2.5 py-1 border border-slate-200 rounded font-semibold hover:bg-slate-50">Reset Password</button>
                      <button onclick="toggleUserStatus('user-status-jd')" class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded font-semibold hover:bg-slate-200">Toggle Status</button>
                    </td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 font-bold text-slate-800">Carlo Navarro</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded font-semibold">J.O. / Non-Regular</span></td>
                    <td class="px-4 py-3">ROD</td>
                    <td class="px-4 py-3"><span id="user-status-cn" class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold">Active</span></td>
                    <td class="px-4 py-3 text-right space-x-1">
                      <button onclick="alert('Password reset link sent to Carlo Navarro.')" class="px-2.5 py-1 border border-slate-200 rounded font-semibold hover:bg-slate-50">Reset Password</button>
                      <button onclick="toggleUserStatus('user-status-cn')" class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded font-semibold hover:bg-slate-200">Toggle Status</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- 8. AUDIT LOGS & BACKUP PAGE (SYSTEM ADMIN ONLY) -->
        <section id="page-audit" class="page-section hidden space-y-6">
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h3 class="text-base font-bold text-[#0B2A5B]">System-Wide Audit Logs & Database Backup</h3>
              <p class="text-xs text-slate-500">Monitor personnel activity logs and generate encrypted system record backups.</p>
            </div>
            <button onclick="alert('Full SQL & Document Archive backup generated (TESDA_NIR_Backup_2026_11_14.zip).')" class="px-4 py-2 bg-[#F59E0B] text-slate-950 text-xs font-bold rounded-lg flex items-center space-x-1.5 self-start sm:self-auto">
              <i data-lucide="database-backup" class="w-4 h-4"></i>
              <span>Run System Backup</span>
            </button>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
              <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                  <th class="px-4 py-3 font-semibold">Timestamp</th>
                  <th class="px-4 py-3 font-semibold">User & Role</th>
                  <th class="px-4 py-3 font-semibold">Action Performed</th>
                  <th class="px-4 py-3 font-semibold">Module</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr>
                  <td class="px-4 py-3 text-slate-500">Nov 13, 2026 • 10:14 AM</td>
                  <td class="px-4 py-3 font-semibold">Dir. Roberto Mendoza (Regional Director)</td>
                  <td class="px-4 py-3">Approved event "NIR Regional Management Committee Meeting"</td>
                  <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 rounded">Approval Queue</span></td>
                </tr>
                <tr>
                  <td class="px-4 py-3 text-slate-500">Nov 13, 2026 • 09:42 AM</td>
                  <td class="px-4 py-3 font-semibold">Carlo Navarro (J.O. Staff)</td>
                  <td class="px-4 py-3">Uploaded supporting document "ROD_Matrix_v2.pdf"</td>
                  <td class="px-4 py-3"><span class="px-2 py-0.5 bg-blue-50 text-[#0041A5] rounded">Task Execution</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- 9. SETTINGS PAGE -->
        <section id="page-settings" class="page-section hidden space-y-6">
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm max-w-xl space-y-4">
            <h3 class="font-bold text-sm text-[#0B2A5B] border-b border-slate-100 pb-3">My Personnel Profile</h3>
            <div class="space-y-3 text-xs">
              <div>
                <label class="block text-slate-500 font-medium mb-1">Employee Name</label>
                <input id="settings-name" type="text" value="Juan Dela Cruz" class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-slate-50" readonly>
              </div>
              <div>
                <label class="block text-slate-500 font-medium mb-1">Role & Organizational Unit</label>
                <input id="settings-role" type="text" value="Regular Staff — Regional Operations Division (ROD)" class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-slate-50" readonly>
              </div>
              <div class="pt-2 space-y-2">
                <label class="flex items-center space-x-2">
                  <input type="checkbox" checked class="rounded text-[#0041A5]">
                  <span>Receive task assignment and deadline notifications</span>
                </label>
                <label class="flex items-center space-x-2">
                  <input type="checkbox" checked class="rounded text-[#0041A5]">
                  <span>Receive schedule updates for TESDA NIR Regional Office</span>
                </label>
              </div>
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <!-- MODALS -->
  <div id="modal-request-event" class="fixed inset-0 bg-slate-900/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full overflow-hidden shadow-xl">
      <div class="px-5 py-4 bg-[#0B2A5B] text-white flex justify-between items-center">
        <h3 class="font-bold text-sm">Propose Internal Office Event</h3>
        <button onclick="closeModal('modal-request-event')" class="text-blue-200 hover:text-white"><i data-lucide="x" class="w-4 h-4"></i></button>
      </div>
      <div class="p-5 space-y-3 text-xs">
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Event / Activity Title</label>
          <input type="text" placeholder="e.g., Unit Weekly Accomplishment Briefing" class="w-full border border-slate-200 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Date</label>
            <input type="date" value="2026-11-27" class="w-full border border-slate-200 rounded-lg px-3 py-2">
          </div>
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Time</label>
            <input type="time" value="10:00" class="w-full border border-slate-200 rounded-lg px-3 py-2">
          </div>
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Venue</label>
          <input type="text" placeholder="e.g., ROD Conference Room" class="w-full border border-slate-200 rounded-lg px-3 py-2">
        </div>
      </div>
      <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end space-x-2 text-xs">
        <button onclick="closeModal('modal-request-event')" class="px-4 py-2 border border-slate-200 rounded-lg font-semibold text-slate-600">Cancel</button>
        <button onclick="closeModal('modal-request-event')" class="px-4 py-2 bg-[#F59E0B] text-slate-950 rounded-lg font-bold">Submit Proposal</button>
      </div>
    </div>
  </div>

  <div id="modal-assign-task" class="fixed inset-0 bg-slate-900/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full overflow-hidden shadow-xl">
      <div class="px-5 py-4 bg-[#0B2A5B] text-white flex justify-between items-center">
        <h3 class="font-bold text-sm">Assign Authorized Division Task</h3>
        <button onclick="closeModal('modal-assign-task')" class="text-blue-200 hover:text-white"><i data-lucide="x" class="w-4 h-4"></i></button>
      </div>
      <div class="p-5 space-y-3 text-xs">
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Task / Directive Title</label>
          <input type="text" placeholder="e.g., Compile Negros Oriental Training Center Data" class="w-full border border-slate-200 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Assign To</label>
            <select class="w-full border border-slate-200 rounded-lg px-3 py-2">
              <option>Juan Dela Cruz (Regular • ROD)</option>
              <option>Carlo Navarro (J.O. • ROD)</option>
              <option>Ana Reyes (Regular • FASD)</option>
            </select>
          </div>
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Deadline</label>
            <input type="date" value="2026-11-22" class="w-full border border-slate-200 rounded-lg px-3 py-2">
          </div>
        </div>
      </div>
      <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end space-x-2 text-xs">
        <button onclick="closeModal('modal-assign-task')" class="px-4 py-2 border border-slate-200 rounded-lg font-semibold text-slate-600">Cancel</button>
        <button onclick="closeModal('modal-assign-task')" class="px-4 py-2 bg-[#0041A5] text-white rounded-lg font-bold">Assign Task</button>
      </div>
    </div>
  </div>

  <div id="modal-update-progress" class="fixed inset-0 bg-slate-900/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full overflow-hidden shadow-xl">
      <div class="px-5 py-4 bg-[#0B2A5B] text-white flex justify-between items-center">
        <h3 class="font-bold text-sm">Log Task Progress & Supporting Documents</h3>
        <button onclick="closeModal('modal-update-progress')" class="text-blue-200 hover:text-white"><i data-lucide="x" class="w-4 h-4"></i></button>
      </div>
      <div class="p-5 space-y-4 text-xs">
        <div>
          <p class="text-slate-400">Task</p>
          <p id="prog-task-title" class="font-bold text-slate-900 text-sm mt-0.5"></p>
        </div>
        <div>
          <div class="flex justify-between font-bold mb-1">
            <span>Completion Percentage</span>
            <span id="prog-slider-val" class="text-[#0041A5]">75%</span>
          </div>
          <input id="prog-slider" type="range" min="0" max="100" step="5" value="75" oninput="document.getElementById('prog-slider-val').innerText = this.value + '%'" class="w-full accent-[#0041A5]">
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Upload Supporting Document (PDF, DOCX, XLSX)</label>
          <input id="prog-file-input" type="file" class="w-full border border-slate-200 rounded-lg px-3 py-1.5 bg-slate-50 text-slate-600">
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Task Completion / Progress Remarks</label>
          <textarea rows="2" placeholder="Describe completed output or attached supporting files..." class="w-full border border-slate-200 rounded-lg px-3 py-2"></textarea>
        </div>
      </div>
      <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end space-x-2 text-xs">
        <button onclick="closeModal('modal-update-progress')" class="px-4 py-2 border border-slate-200 rounded-lg font-semibold text-slate-600">Cancel</button>
        <button onclick="saveProgressUpdate()" class="px-4 py-2 bg-[#0041A5] text-white rounded-lg font-bold">Save Progress</button>
      </div>
    </div>
  </div>

  <div id="modal-accomplishment" class="fixed inset-0 bg-slate-900/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full overflow-hidden shadow-xl">
      <div class="px-5 py-4 bg-[#0B2A5B] text-white flex justify-between items-center">
        <h3 class="font-bold text-sm">Submit Division Accomplishment Report</h3>
        <button onclick="closeModal('modal-accomplishment')" class="text-blue-200 hover:text-white"><i data-lucide="x" class="w-4 h-4"></i></button>
      </div>
      <div class="p-5 space-y-3 text-xs">
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Report Title</label>
          <input type="text" placeholder="e.g., ROD Weekly Accomplishment Report (Nov 9-13)" class="w-full border border-slate-200 rounded-lg px-3 py-2">
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Key Deliverables & Highlights</label>
          <textarea rows="3" placeholder="Summarize completed division tasks and outputs..." class="w-full border border-slate-200 rounded-lg px-3 py-2"></textarea>
        </div>
      </div>
      <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end space-x-2 text-xs">
        <button onclick="closeModal('modal-accomplishment')" class="px-4 py-2 border border-slate-200 rounded-lg font-semibold text-slate-600">Cancel</button>
        <button onclick="closeModal('modal-accomplishment')" class="px-4 py-2 bg-[#F59E0B] text-slate-950 rounded-lg font-bold">Submit to RD</button>
      </div>
    </div>
  </div>

  <div id="modal-add-user" class="fixed inset-0 bg-slate-900/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full overflow-hidden shadow-xl">
      <div class="px-5 py-4 bg-[#0B2A5B] text-white flex justify-between items-center">
        <h3 class="font-bold text-sm">Create TESDA NIR Personnel Account</h3>
        <button onclick="closeModal('modal-add-user')" class="text-blue-200 hover:text-white"><i data-lucide="x" class="w-4 h-4"></i></button>
      </div>
      <div class="p-5 space-y-3 text-xs">
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Full Name</label>
          <input type="text" placeholder="e.g., Elena Villareal" class="w-full border border-slate-200 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">System Role</label>
            <select class="w-full border border-slate-200 rounded-lg px-3 py-2">
              <option>Regular Staff</option>
              <option>J.O. / Non-Regular Staff</option>
              <option>Regional Director</option>
              <option>System Administrator</option>
            </select>
          </div>
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Organizational Unit</label>
            <select class="w-full border border-slate-200 rounded-lg px-3 py-2">
              <option>ORD</option>
              <option>ROD</option>
              <option>FASD</option>
            </select>
          </div>
        </div>
      </div>
      <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end space-x-2 text-xs">
        <button onclick="closeModal('modal-add-user')" class="px-4 py-2 border border-slate-200 rounded-lg font-semibold text-slate-600">Cancel</button>
        <button onclick="closeModal('modal-add-user')" class="px-4 py-2 bg-[#0041A5] text-white rounded-lg font-bold">Provision Account</button>
      </div>
    </div>
  </div>

  <!-- SCRIPT -->
  <script>
    const roleConfigs = {
      admin: {
        name: 'IT Focal Admin', avatar: 'AD', roleLabel: 'System Administrator • IT Unit',
        sidebarSub: 'System Administration', topbarSub: 'TESDA Negros Island Region • Technical Governance',
        heroBadge: 'System Administrator • Technical Control & Audit',
        heroTitle: 'System Governance & User Administration',
        heroDesc: 'Manage TESDA NIR personnel accounts, assign roles and divisions, review audit logs, and back up system records.',
        heroButtons: `
          <button onclick="navigate('users')" class="px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm flex items-center space-x-2 shadow-sm transition-colors">
            <i data-lucide="user-plus" class="w-4 h-4 stroke-[2.5]"></i><span>Manage Users</span>
          </button>
          <button onclick="navigate('audit')" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-xs sm:text-sm flex items-center space-x-2 transition-colors">
            <i data-lucide="shield-check" class="w-4 h-4"></i><span>View Audit Logs</span>
          </button>`,
        kpis: [
          { label: 'Active Personnel Accounts', val: '28', sub: 'Across ORD, ROD, FASD', color: 'text-[#0B2A5B]', iconBg: 'bg-blue-50 text-[#0041A5]', icon: 'users' },
          { label: 'Organizational Units', val: '3', sub: 'ORD • ROD • FASD', color: 'text-[#0041A5]', iconBg: 'bg-indigo-50 text-[#0041A5]', icon: 'building-2' },
          { label: 'Audit Events Today', val: '42', sub: '100% logged & verified', color: 'text-emerald-600', iconBg: 'bg-emerald-50 text-emerald-600', icon: 'shield-check' },
          { label: 'Last System Backup', val: 'Today', sub: '06:00 AM • Encrypted', color: 'text-amber-600', iconBg: 'bg-amber-50 text-amber-600', icon: 'database' }
        ],
        tableTitle: 'Recent System Audit Activity', tableLinkText: 'Full Audit Logs →', tableLinkNav: 'audit',
        tableHtml: `
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
              <tr><th class="px-4 py-3">User</th><th class="px-4 py-3">Action</th><th class="px-4 py-3">Time</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr><td class="px-4 py-3 font-semibold">Dir. Roberto Mendoza</td><td class="px-4 py-3">Approved NIR RMC Meeting</td><td class="px-4 py-3 text-slate-500">10:14 AM</td></tr>
              <tr><td class="px-4 py-3 font-semibold">Carlo Navarro (J.O.)</td><td class="px-4 py-3">Uploaded ROD_Matrix_v2.pdf</td><td class="px-4 py-3 text-slate-500">09:42 AM</td></tr>
            </tbody>
          </table>`
      },
      regional_director: {
        name: 'Dir. Roberto Mendoza', avatar: 'RM', roleLabel: 'Regional Director • ORD',
        sidebarSub: 'Executive Portal', topbarSub: 'TESDA Negros Island Region • Office of the Regional Director',
        heroBadge: 'Office of the Regional Director (ORD) • Executive Oversight',
        heroTitle: 'Regional Executive Dashboard',
        heroDesc: 'Monitor regional operations across ORD, ROD, and FASD, review staff accomplishments, issue directives, and clear pending event proposals.',
        heroButtons: `
          <button onclick="navigate('approvals')" class="px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm flex items-center space-x-2 shadow-sm transition-colors">
            <i data-lucide="clipboard-check" class="w-4 h-4 stroke-[2.5]"></i><span>Review Approvals (2)</span>
          </button>
          <button onclick="openModal('modal-assign-task')" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-xs sm:text-sm flex items-center space-x-2 transition-colors">
            <i data-lucide="send" class="w-4 h-4"></i><span>Issue Directive</span>
          </button>`,
        kpis: [
          { label: 'Pending Event Approvals', val: '2', sub: 'Requires RD clearance', color: 'text-amber-600', iconBg: 'bg-amber-50 text-amber-600', icon: 'clock' },
          { label: 'Regional Office Events', val: '5', sub: 'Across all 3 divisions', color: 'text-[#0B2A5B]', iconBg: 'bg-blue-50 text-[#0041A5]', icon: 'calendar' },
          { label: 'Regional Task Completion', val: '85%', sub: 'ORD 92% • ROD 85% • FASD 79%', color: 'text-emerald-600', iconBg: 'bg-emerald-50 text-emerald-600', icon: 'trending-up' },
          { label: 'Active Directives', val: '6', sub: 'Issued to Division Chiefs', color: 'text-[#0041A5]', iconBg: 'bg-indigo-50 text-[#0041A5]', icon: 'file-check' }
        ],
        tableTitle: 'Pending Event Proposals Awaiting Clearance', tableLinkText: 'Open Approval Queue →', tableLinkNav: 'approvals',
        tableHtml: `
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
              <tr><th class="px-4 py-3">Proposed Event</th><th class="px-4 py-3">Division</th><th class="px-4 py-3">Date</th><th class="px-4 py-3 text-right">Quick Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr><td class="px-4 py-3 font-semibold">Q4 Financial & Budget Utilization Review</td><td class="px-4 py-3">FASD</td><td class="px-4 py-3">Nov 18, 2026</td><td class="px-4 py-3 text-right"><button onclick="navigate('approvals')" class="px-2.5 py-1 bg-[#0041A5] text-white rounded font-semibold">Review</button></td></tr>
              <tr><td class="px-4 py-3 font-semibold">Negros Oriental TVET Focal Coordination</td><td class="px-4 py-3">ROD</td><td class="px-4 py-3">Nov 26, 2026</td><td class="px-4 py-3 text-right"><button onclick="navigate('approvals')" class="px-2.5 py-1 bg-[#0041A5] text-white rounded font-semibold">Review</button></td></tr>
            </tbody>
          </table>`
      },
      regular_staff: {
        name: 'Juan Dela Cruz', avatar: 'JD', roleLabel: 'Regular Staff • ROD',
        sidebarSub: 'Staff Task & Calendar', topbarSub: 'TESDA Negros Island Region • Regular Staff Workspace (ROD)',
        heroBadge: 'Regional Operations Division (ROD) • Regular Staff',
        heroTitle: 'Welcome back, Juan Dela Cruz',
        heroDesc: 'View your assigned deliverables, coordinate authorized ROD tasks, propose internal events, and submit division accomplishment reports.',
        heroButtons: `
          <button onclick="openModal('modal-request-event')" class="px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm flex items-center space-x-2 shadow-sm transition-colors">
            <i data-lucide="calendar-plus" class="w-4 h-4 stroke-[2.5]"></i><span>Propose Event</span>
          </button>
          <button onclick="openModal('modal-assign-task')" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-xs sm:text-sm flex items-center space-x-2 transition-colors">
            <i data-lucide="list-plus" class="w-4 h-4"></i><span>Assign ROD Task</span>
          </button>`,
        kpis: [
          { label: 'My Assigned Tasks', val: '4', sub: '2 due this week', color: 'text-[#0B2A5B]', iconBg: 'bg-blue-50 text-[#0041A5]', icon: 'list-todo' },
          { label: 'Completed Tasks', val: '7', sub: '88% on-time rate', color: 'text-emerald-600', iconBg: 'bg-emerald-50 text-emerald-600', icon: 'check-circle-2' },
          { label: 'Upcoming Events', val: '3', sub: 'Next: Nov 16 • 9:00 AM', color: 'text-[#0B2A5B]', iconBg: 'bg-indigo-50 text-[#0041A5]', icon: 'calendar' },
          { label: 'Pending Event Requests', val: '1', sub: 'Awaiting RD approval', color: 'text-amber-600', iconBg: 'bg-amber-50 text-amber-600', icon: 'clock' }
        ],
        tableTitle: 'My Active Deliverables (ROD)', tableLinkText: 'Manage All →', tableLinkNav: 'tasks',
        tableHtml: `
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
              <tr><th class="px-4 py-3">Task</th><th class="px-4 py-3">Deadline</th><th class="px-4 py-3">Progress</th><th class="px-4 py-3 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr><td class="px-4 py-3 font-semibold text-slate-800">Consolidate Provincial Accomplishment Reports</td><td class="px-4 py-3 text-slate-600">Nov 15, 2026</td><td class="px-4 py-3 font-bold">75%</td><td class="px-4 py-3 text-right"><button onclick="navigate('tasks')" class="px-2.5 py-1 bg-[#0041A5] text-white rounded font-semibold">Update</button></td></tr>
              <tr><td class="px-4 py-3 font-semibold text-slate-800">Prepare ROD Field Monitoring Checklist</td><td class="px-4 py-3 text-slate-600">Nov 19, 2026</td><td class="px-4 py-3 font-bold">40%</td><td class="px-4 py-3 text-right"><button onclick="navigate('tasks')" class="px-2.5 py-1 bg-[#0041A5] text-white rounded font-semibold">Update</button></td></tr>
            </tbody>
          </table>`
      },
      jo_staff: {
        name: 'Carlo Navarro', avatar: 'CN', roleLabel: 'J.O. / Non-Regular • ROD',
        sidebarSub: 'Task Execution Portal', topbarSub: 'TESDA Negros Island Region • J.O. Personnel Workspace',
        heroBadge: 'Regional Operations Division (ROD) • J.O. / Non-Regular Staff',
        heroTitle: 'Welcome back, Carlo Navarro',
        heroDesc: 'View approved office events, log task progress updates, upload supporting documents, and submit completion remarks.',
        heroButtons: `
          <button onclick="navigate('tasks')" class="px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm flex items-center space-x-2 shadow-sm transition-colors">
            <i data-lucide="upload" class="w-4 h-4 stroke-[2.5]"></i><span>Log Task Progress & Docs</span>
          </button>
          <button onclick="navigate('calendar')" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-xs sm:text-sm flex items-center space-x-2 transition-colors">
            <i data-lucide="calendar" class="w-4 h-4"></i><span>Approved Events</span>
          </button>`,
        kpis: [
          { label: 'My Assigned Tasks', val: '2', sub: 'Assigned by ROD Supervisor', color: 'text-[#0B2A5B]', iconBg: 'bg-blue-50 text-[#0041A5]', icon: 'list-todo' },
          { label: 'Completed History', val: '9', sub: 'With attached proofs', color: 'text-emerald-600', iconBg: 'bg-emerald-50 text-emerald-600', icon: 'check-circle-2' },
          { label: 'Supporting Docs Uploaded', val: '11', sub: 'Verified files', color: 'text-[#0041A5]', iconBg: 'bg-indigo-50 text-[#0041A5]', icon: 'file-check-2' },
          { label: 'Approved Office Events', val: '3', sub: 'Read-only schedule', color: 'text-slate-700', iconBg: 'bg-slate-100 text-slate-700', icon: 'calendar-check' }
        ],
        tableTitle: 'My Assigned Tasks (Task Execution)', tableLinkText: 'Task History & Upload →', tableLinkNav: 'tasks',
        tableHtml: `
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
              <tr><th class="px-4 py-3">Task</th><th class="px-4 py-3">Deadline</th><th class="px-4 py-3">Proof</th><th class="px-4 py-3 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr><td class="px-4 py-3 font-semibold text-slate-800">Consolidate Provincial Accomplishment Reports</td><td class="px-4 py-3 text-slate-600">Nov 15, 2026</td><td class="px-4 py-3 text-[#0041A5] font-medium">ROD_Matrix_v2.pdf</td><td class="px-4 py-3 text-right"><button onclick="navigate('tasks')" class="px-2.5 py-1 bg-[#0041A5] text-white rounded font-semibold">Upload / Remarks</button></td></tr>
              <tr><td class="px-4 py-3 font-semibold text-slate-800">Prepare ROD Field Monitoring Checklist</td><td class="px-4 py-3 text-slate-600">Nov 19, 2026</td><td class="px-4 py-3 text-slate-400 italic">Pending upload</td><td class="px-4 py-3 text-right"><button onclick="navigate('tasks')" class="px-2.5 py-1 bg-[#0041A5] text-white rounded font-semibold">Upload / Remarks</button></td></tr>
            </tbody>
          </table>`
      }
    };

    const pageTitles = {
      dashboard: 'Dashboard', calendar: 'Office Calendar', tasks: 'Tasks & Deliverables',
      requests: 'My Event Requests', approvals: 'Event Approval Queue', reports: 'Reports & Accomplishments',
      users: 'User & Division Management', audit: 'System Audit Logs & Backup', settings: 'Settings'
    };

    let activeBarId = null, activePctId = null, activeDocId = null;

    function switchRole(role) {
      const cfg = roleConfigs[role];
      if (!cfg) return;

      document.getElementById('sidebar-subtitle').innerText = cfg.sidebarSub;
      document.getElementById('sidebar-avatar').innerText = cfg.avatar;
      document.getElementById('sidebar-user-name').innerText = cfg.name;
      document.getElementById('sidebar-user-role').innerText = cfg.roleLabel;
      document.getElementById('topbar-subtitle').innerText = cfg.topbarSub;
      document.getElementById('topbar-avatar').innerText = cfg.avatar;
      document.getElementById('topbar-username').innerText = cfg.name;
      document.getElementById('settings-name').value = cfg.name;
      document.getElementById('settings-role').value = cfg.roleLabel;

      document.getElementById('hero-badge').innerText = cfg.heroBadge;
      document.getElementById('hero-title').innerText = cfg.heroTitle;
      document.getElementById('hero-desc').innerText = cfg.heroDesc;
      document.getElementById('hero-actions').innerHTML = cfg.heroButtons;

      document.getElementById('dashboard-kpis').innerHTML = cfg.kpis.map(k => `
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
          <div>
            <p class="text-xs font-medium text-slate-500">${k.label}</p>
            <p class="text-3xl font-extrabold ${k.color} mt-1.5">${k.val}</p>
            <p class="text-xs font-semibold text-slate-500 mt-1.5">${k.sub}</p>
          </div>
          <div class="w-12 h-12 rounded-2xl ${k.iconBg} flex items-center justify-center shrink-0">
            <i data-lucide="${k.icon}" class="w-6 h-6"></i>
          </div>
        </div>
      `).join('');

      document.getElementById('dash-table-title').innerText = cfg.tableTitle;
      const linkBtn = document.getElementById('dash-table-link');
      linkBtn.innerText = cfg.tableLinkText;
      linkBtn.setAttribute('onclick', `navigate('${cfg.tableLinkNav}')`);
      document.getElementById('dash-table-body').innerHTML = cfg.tableHtml;

      document.querySelectorAll('.role-item').forEach(el => {
        const allowed = el.dataset.roles.split(',');
        el.classList.toggle('hidden', !allowed.includes(role));
      });

      const btnProposeCal = document.getElementById('btn-cal-propose');
      const calPending = document.getElementById('cal-pending-event');
      const calScopeBadge = document.getElementById('cal-scope-badge');
      const btnAssignTask = document.getElementById('btn-assign-task');
      const btnSubmitAccomp = document.getElementById('btn-submit-accomplishment');

      if (role === 'jo_staff') {
        btnProposeCal.classList.add('hidden');
        calPending.classList.add('hidden');
        calScopeBadge.innerText = 'Approved Office Events Only';
        btnAssignTask.classList.add('hidden');
      } else {
        btnProposeCal.classList.remove('hidden');
        calPending.classList.remove('hidden');
        calScopeBadge.innerText = role === 'regular_staff' ? 'Regional Office Calendar' : 'All Regional Events';
        btnAssignTask.classList.remove('hidden');
        document.getElementById('btn-assign-task-text').innerText = role === 'regional_director' ? 'Issue Regional Directive' : 'Assign Division Task';
      }

      btnSubmitAccomp.style.display = role === 'regular_staff' ? 'inline-flex' : 'none';

      navigate('dashboard');
      lucide.createIcons();
    }

    function navigate(pageId) {
      document.querySelectorAll('.page-section').forEach(sec => sec.classList.add('hidden'));
      const target = document.getElementById('page-' + pageId);
      if (target) target.classList.remove('hidden');
      document.getElementById('topbar-title').innerText = pageTitles[pageId] || 'Dashboard';

      document.querySelectorAll('.nav-item').forEach(btn => {
        btn.classList.remove('bg-[#0041A5]', 'text-white', 'border-l-4', 'border-[#F59E0B]');
        btn.classList.add('text-blue-100');
      });
      const activeNav = document.querySelector(`[data-nav="${pageId}"]`);
      if (activeNav) {
        activeNav.classList.remove('text-blue-100');
        activeNav.classList.add('bg-[#0041A5]', 'text-white', 'border-l-4', 'border-[#F59E0B]');
      }

      const sidebar = document.getElementById('sidebar');
      if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
        toggleSidebar();
      }
    }

    function filterCalendarEvents(division) {
      document.querySelectorAll('.cal-event-pill').forEach(pill => {
        if (division === 'all' || pill.dataset.div === division) {
          pill.style.display = '';
        } else {
          pill.style.display = 'none';
        }
      });
    }

    function filterTasks(status, btnEl) {
      document.querySelectorAll('.task-tab').forEach(tab => {
        tab.className = "task-tab pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap";
      });
      if (btnEl) {
        btnEl.className = "task-tab pb-3 border-b-2 border-[#0041A5] text-[#0041A5] whitespace-nowrap";
      }
      document.querySelectorAll('.task-row').forEach(row => {
        row.classList.toggle('hidden', !(status === 'all' || row.dataset.status === status));
      });
    }

    function searchTaskTable(query) {
      const q = query.toLowerCase();
      document.querySelectorAll('.task-row').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
      });
    }

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('-translate-x-full');
      document.getElementById('mobile-backdrop').classList.toggle('hidden');
    }

    function toggleNotifications() {
      document.getElementById('notification-panel').classList.toggle('hidden');
    }

    function openModal(id) {
      const modal = document.getElementById(id);
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeModal(id) {
      const modal = document.getElementById(id);
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    function openProgressModal(title, currentPct, barId, pctId, docId) {
      activeBarId = barId; activePctId = pctId; activeDocId = docId;
      document.getElementById('prog-task-title').innerText = title;
      document.getElementById('prog-slider').value = currentPct;
      document.getElementById('prog-slider-val').innerText = currentPct + '%';
      document.getElementById('prog-file-input').value = '';
      openModal('modal-update-progress');
    }

    function saveProgressUpdate() {
      const val = document.getElementById('prog-slider').value;
      const fileInput = document.getElementById('prog-file-input');

      if (activeBarId && activePctId) {
        const bar = document.getElementById(activeBarId);
        bar.style.width = val + '%';
        bar.className = val == 100 ? 'bg-emerald-600 h-full transition-all' : 'bg-amber-500 h-full transition-all';
        document.getElementById(activePctId).innerText = val + '%';
      }

      if (activeDocId && fileInput.files && fileInput.files.length > 0) {
        const fileName = fileInput.files[0].name;
        const docBadge = document.getElementById(activeDocId);
        docBadge.className = 'inline-flex items-center px-2 py-0.5 bg-blue-50 text-[#0041A5] rounded font-medium';
        docBadge.innerHTML = `<i data-lucide="paperclip" class="w-3 h-3 mr-1"></i> ${fileName}`;
        lucide.createIcons();
      }
      closeModal('modal-update-progress');
    }

    function setApprovalStatus(badgeId, statusText, classes) {
      const badge = document.getElementById(badgeId);
      badge.innerText = statusText;
      badge.className = `px-2 py-0.5 rounded-full font-semibold ${classes}`;
    }

    function toggleUserStatus(badgeId) {
      const badge = document.getElementById(badgeId);
      if (badge.innerText === 'Active') {
        badge.innerText = 'Deactivated';
        badge.className = 'px-2 py-0.5 bg-rose-100 text-rose-800 rounded-full font-semibold';
      } else {
        badge.innerText = 'Active';
        badge.className = 'px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold';
      }
    }

    function selectEvent(title, datetime, venue, division, status) {
      document.getElementById('detail-title').innerText = title;
      document.getElementById('detail-datetime').innerText = datetime;
      document.getElementById('detail-venue').innerText = venue;
      document.getElementById('detail-division').innerText = division;
      const badge = document.getElementById('detail-status');
      badge.innerText = status;
      badge.className = status === 'Approved'
        ? 'px-2 py-0.5 text-[11px] font-semibold bg-emerald-100 text-emerald-800 rounded-full'
        : 'px-2 py-0.5 text-[11px] font-semibold bg-amber-100 text-amber-800 rounded-full';
    }

    switchRole('regular_staff');
  </script>
</body>
</html>