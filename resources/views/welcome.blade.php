<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TESDA Task Management Calendar — NIR Regional Office</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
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
              <p class="text-[11px] text-amber-400 font-medium leading-tight">Internal Task & Calendar</p>
            </div>
          </div>
          <button onclick="toggleSidebar()" class="lg:hidden text-blue-200 hover:text-white">
            <i data-lucide="x" class="w-5 h-5"></i>
          </button>
        </div>

        <!-- Navigation Menu (All 7 Pages) -->
        <nav class="p-3 space-y-1 text-sm font-medium">
          <button onclick="navigate('dashboard')" data-nav="dashboard" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg bg-[#0041A5] text-white border-l-4 border-[#F59E0B]">
            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
            <span>Dashboard</span>
          </button>
          <button onclick="navigate('calendar')" data-nav="calendar" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="calendar" class="w-4 h-4 shrink-0"></i>
            <span>Event Calendar</span>
          </button>
          <button onclick="navigate('tasks')" data-nav="tasks" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="check-square" class="w-4 h-4 shrink-0"></i>
            <span>Task Management</span>
          </button>
          <button onclick="navigate('approvals')" data-nav="approvals" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="clipboard-check" class="w-4 h-4 shrink-0"></i>
            <span>Approval Tracking</span>
          </button>
          <button onclick="navigate('reports')" data-nav="reports" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0"></i>
            <span>Reports</span>
          </button>
          <button onclick="navigate('personnel')" data-nav="personnel" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
            <span>Personnel</span>
          </button>
          <button onclick="navigate('settings')" data-nav="settings" class="nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors">
            <i data-lucide="settings" class="w-4 h-4 shrink-0"></i>
            <span>Settings</span>
          </button>
        </nav>
      </div>

      <!-- Internal Staff Profile Footer -->
      <div class="p-4 border-t border-blue-900/80 bg-blue-950/60">
        <div class="flex items-center space-x-3">
          <div class="w-9 h-9 rounded-full bg-amber-500 text-slate-950 font-bold text-xs flex items-center justify-center shrink-0">
            JD
          </div>
          <div class="min-w-0">
            <p class="text-xs font-bold text-white truncate">Juan Dela Cruz</p>
            <p class="text-[11px] text-blue-300 truncate">TESD Specialist II • ROD</p>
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
            <h2 id="topbar-title" class="text-base sm:text-lg font-bold text-[#0B2A5B]">Dashboard</h2>
            <p class="text-[11px] text-slate-500 hidden sm:block">TESDA Negros Island Region • Internal Regional Office Portal</p>
          </div>
        </div>

        <div class="flex items-center space-x-3 sm:space-x-4">
          <!-- Search Input -->
          <div class="relative hidden md:block w-64">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
            <input type="text" placeholder="Search office events or tasks..." class="w-full pl-9 pr-3 py-1.5 text-xs bg-slate-100 border border-slate-200 rounded-lg focus:outline-none focus:border-[#0041A5] focus:bg-white">
          </div>

          <!-- Current Date -->
          <span class="hidden xl:inline-flex items-center text-xs font-medium text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg">
            <i data-lucide="calendar-days" class="w-3.5 h-3.5 mr-1.5 text-[#0041A5]"></i>
            Nov 13, 2026
          </span>

          <!-- Notification Bell -->
          <div class="relative">
            <button onclick="toggleNotifications()" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 relative">
              <i data-lucide="bell" class="w-5 h-5"></i>
              <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-600 rounded-full"></span>
            </button>
            <div id="notification-panel" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-slate-200 z-50 overflow-hidden">
              <div class="px-4 py-3 bg-[#0B2A5B] text-white flex justify-between items-center">
                <span class="text-xs font-bold">Office Notifications (3)</span>
                <span class="text-[10px] text-amber-400">NIR Staff</span>
              </div>
              <div class="divide-y divide-slate-100 text-xs">
                <div class="p-3 hover:bg-slate-50">
                  <p class="font-semibold text-slate-800">Internal Schedule Approved</p>
                  <p class="text-slate-500 mt-0.5">"NIR Regional Management Committee Meeting" cleared by ORD.</p>
                  <span class="text-[10px] text-slate-400">15 mins ago</span>
                </div>
                <div class="p-3 hover:bg-slate-50">
                  <p class="font-semibold text-slate-800">Task Deadline Reminder</p>
                  <p class="text-slate-500 mt-0.5">"Consolidate Provincial Accomplishment Reports" due Nov 15.</p>
                  <span class="text-[10px] text-slate-400">1 hour ago</span>
                </div>
                <div class="p-3 hover:bg-slate-50">
                  <p class="font-semibold text-slate-800">Division Task Assigned</p>
                  <p class="text-slate-500 mt-0.5">Engr. Maria Santos assigned you to "Prepare RMC Briefing Deck".</p>
                  <span class="text-[10px] text-slate-400">3 hours ago</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Logged-in Staff Menu -->
          <div class="flex items-center space-x-2 border-l border-slate-200 pl-3">
            <div class="w-8 h-8 rounded-full bg-[#0041A5] text-white text-xs font-bold flex items-center justify-center">JD</div>
            <span class="text-xs font-semibold text-slate-700 hidden sm:inline">Juan Dela Cruz</span>
          </div>
        </div>
      </header>

      <!-- ==================== MAIN CONTENT AREA ==================== -->
      <main class="p-4 sm:p-6 flex-1 space-y-6 print-full">

          <section id="page-dashboard" class="page-section space-y-6">

     <!-- ==================== DASHBOARD HERO BANNER & KPI CARDS ==================== -->
<div class="space-y-6">

  <!-- HERO BANNER -->
  <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0B2A5B] via-[#072357] to-[#0041A5] p-6 sm:p-8 text-white shadow-md">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
      
      <!-- Left Title & Subtitle -->
      <div class="space-y-3 max-w-2xl">
        <!-- Agency Pill Badge -->
        <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/10 border border-amber-400/30 text-amber-400 text-xs font-medium">
          <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
          <span>Technical Education and Skills Development Authority</span>
        </div>

        <!-- Main Heading -->
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
          Negros Island Region (NIR) Regional Office
        </h1>

        <!-- Subtitle -->
        <p class="text-xs sm:text-sm text-blue-100/90 leading-relaxed">
          Centralized Scheduling, Event Coordination, and Regional Operations Task Tracking System for Negros Oriental, Negros Occidental, and Siquijor.
        </p>
      </div>

      <!-- Right Action Buttons -->
      <div class="flex flex-wrap items-center gap-3 shrink-0">
        <button onclick="openModal('modal-add-event')" class="px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm flex items-center space-x-2 shadow-sm transition-colors">
          <i data-lucide="plus" class="w-4 h-4 stroke-[2.5]"></i>
          <span>Schedule Event</span>
        </button>

        <button onclick="openModal('modal-create-task')" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-xs sm:text-sm flex items-center space-x-2 transition-colors">
          <i data-lucide="list-checks" class="w-4 h-4"></i>
          <span>Assign Task</span>
        </button>
      </div>

    </div>
  </div>

  <!-- 4 SUMMARY KPI CARDS -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

    <!-- Card 1: Total Scheduled Events -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
      <div>
        <p class="text-xs font-medium text-slate-500">Total Scheduled Events</p>
        <p class="text-3xl font-extrabold text-[#0B2A5B] mt-1.5">5</p>
        <p class="text-xs font-semibold text-emerald-600 mt-1.5 flex items-center space-x-1">
          <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
          <span>+4 scheduled for Q4</span>
        </p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
        <i data-lucide="calendar" class="w-6 h-6"></i>
      </div>
    </div>

    <!-- Card 2: Pending Approvals -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
      <div>
        <p class="text-xs font-medium text-slate-500">Pending Approvals</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-1.5">2</p>
        <p class="text-xs font-medium text-amber-700 mt-1.5">Requires RD Clearance</p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
        <i data-lucide="clock" class="w-6 h-6"></i>
      </div>
    </div>

    <!-- Card 3: Active Office Tasks -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
      <div>
        <p class="text-xs font-medium text-slate-500">Active Office Tasks</p>
        <p class="text-3xl font-extrabold text-[#0B2A5B] mt-1.5">4</p>
        <p class="text-xs font-medium text-[#0041A5] mt-1.5">Across 4 Regional Units</p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-[#0041A5] flex items-center justify-center shrink-0">
        <i data-lucide="list-todo" class="w-6 h-6"></i>
      </div>
    </div>

    <!-- Card 4: Overdue Tasks -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
      <div>
        <p class="text-xs font-medium text-slate-500">Overdue Tasks</p>
        <p class="text-3xl font-extrabold text-rose-600 mt-1.5">1</p>
        <p class="text-xs font-medium text-rose-600 mt-1.5">Requires immediate action</p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
        <i data-lucide="alert-circle" class="w-6 h-6"></i>
      </div>
    </div>

  </div>

</div>

          <!-- Upcoming Events & Calendar Preview -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Upcoming Events List -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
              <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm text-[#0B2A5B]">Upcoming Internal Office Events</h3>
                <button onclick="navigate('calendar')" class="text-xs font-semibold text-[#0041A5] hover:underline">Open Calendar →</button>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                  <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                      <th class="px-4 py-3 font-semibold">Event Title</th>
                      <th class="px-4 py-3 font-semibold">Date & Time</th>
                      <th class="px-4 py-3 font-semibold">Venue</th>
                      <th class="px-4 py-3 font-semibold">Division</th>
                      <th class="px-4 py-3 font-semibold">Approval</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100">
                    <tr class="hover:bg-slate-50">
                      <td class="px-4 py-3 font-semibold text-slate-800">NIR Regional Management Committee Meeting</td>
                      <td class="px-4 py-3 text-slate-600">Nov 16, 2026 • 9:00 AM</td>
                      <td class="px-4 py-3 text-slate-600">Executive Conference Room</td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-blue-50 text-[#0041A5] rounded font-medium">ORD</span></td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold">Approved</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                      <td class="px-4 py-3 font-semibold text-slate-800">Q4 Financial & Budget Utilization Review</td>
                      <td class="px-4 py-3 text-slate-600">Nov 18, 2026 • 1:30 PM</td>
                      <td class="px-4 py-3 text-slate-600">FASD Meeting Room</td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-blue-50 text-[#0041A5] rounded font-medium">FASD</span></td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">Pending</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                      <td class="px-4 py-3 font-semibold text-slate-800">ROD Monthly Operations Alignment</td>
                      <td class="px-4 py-3 text-slate-600">Nov 21, 2026 • 8:30 AM</td>
                      <td class="px-4 py-3 text-slate-600">Regional Office Hall</td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-blue-50 text-[#0041A5] rounded font-medium">ROD</span></td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold">Approved</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Compact Calendar Preview -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
              <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-sm text-[#0B2A5B]">November 2026</h3>
                <span class="text-[11px] font-medium text-slate-500">NIR Office Schedule</span>
              </div>
              <div class="grid grid-cols-7 text-center text-[11px] font-bold text-slate-400 mb-2">
                <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
              </div>
              <div class="grid grid-cols-7 gap-1 text-center text-xs">
                <div class="p-1.5 text-slate-400">1</div><div class="p-1.5">2</div><div class="p-1.5">3</div><div class="p-1.5">4</div><div class="p-1.5">5</div><div class="p-1.5">6</div><div class="p-1.5">7</div>
                <div class="p-1.5">8</div><div class="p-1.5">9</div><div class="p-1.5">10</div><div class="p-1.5">11</div><div class="p-1.5">12</div>
                <div class="p-1.5 bg-[#0041A5] text-white font-bold rounded-lg">13</div>
                <div class="p-1.5">14</div>
                <div class="p-1.5">15</div>
                <div class="p-1.5 bg-emerald-100 text-emerald-800 font-bold rounded-lg">16</div>
                <div class="p-1.5">17</div>
                <div class="p-1.5 bg-amber-100 text-amber-800 font-bold rounded-lg">18</div>
                <div class="p-1.5">19</div><div class="p-1.5">20</div>
                <div class="p-1.5 bg-emerald-100 text-emerald-800 font-bold rounded-lg">21</div>
                <div class="p-1.5">22</div><div class="p-1.5">23</div><div class="p-1.5">24</div><div class="p-1.5">25</div><div class="p-1.5">26</div><div class="p-1.5">27</div><div class="p-1.5">28</div>
                <div class="p-1.5">29</div><div class="p-1.5">30</div>
              </div>
              <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span class="flex items-center"><span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5"></span>Approved</span>
                <span class="flex items-center"><span class="w-2 h-2 rounded-full bg-amber-500 mr-1.5"></span>Pending</span>
                <span class="flex items-center"><span class="w-2 h-2 rounded-full bg-[#0041A5] mr-1.5"></span>Today</span>
              </div>
            </div>

          </div>

          <!-- My Tasks & Recent Activity -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- My Tasks Table -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
              <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm text-[#0B2A5B]">My Office Tasks</h3>
                <button onclick="navigate('tasks')" class="text-xs font-semibold text-[#0041A5] hover:underline">View All Tasks →</button>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                  <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                      <th class="px-4 py-3 font-semibold">Task Title</th>
                      <th class="px-4 py-3 font-semibold">Assigned Staff</th>
                      <th class="px-4 py-3 font-semibold">Deadline</th>
                      <th class="px-4 py-3 font-semibold">Priority</th>
                      <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100">
                    <tr>
                      <td class="px-4 py-3 font-semibold text-slate-800">Consolidate Provincial Accomplishment Reports</td>
                      <td class="px-4 py-3 text-slate-600">Juan Dela Cruz</td>
                      <td class="px-4 py-3 text-slate-600">Nov 15, 2026</td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-rose-100 text-rose-700 rounded font-semibold">High</span></td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">In Progress</span></td>
                    </tr>
                    <tr>
                      <td class="px-4 py-3 font-semibold text-slate-800">Prepare RMC Briefing Presentation Deck</td>
                      <td class="px-4 py-3 text-slate-600">Engr. Maria Santos</td>
                      <td class="px-4 py-3 text-slate-600">Nov 14, 2026</td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded font-semibold">Medium</span></td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold">Completed</span></td>
                    </tr>
                    <tr>
                      <td class="px-4 py-3 font-semibold text-slate-800">Submit Quarterly Office Supplies Inventory</td>
                      <td class="px-4 py-3 text-slate-600">Ana Reyes</td>
                      <td class="px-4 py-3 text-rose-600 font-semibold">Nov 10, 2026</td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-rose-100 text-rose-700 rounded font-semibold">Urgent</span></td>
                      <td class="px-4 py-3"><span class="px-2 py-0.5 bg-rose-100 text-rose-800 rounded-full font-semibold">Overdue</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Recent Activity Panel -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
              <h3 class="font-bold text-sm text-[#0B2A5B] mb-4">Recent Office Activity</h3>
              <div class="space-y-4 text-xs">
                <div class="flex items-start space-x-3">
                  <div class="w-2 h-2 rounded-full bg-emerald-500 mt-1.5 shrink-0"></div>
                  <div>
                    <p class="text-slate-800 font-medium">ORD approved <span class="font-bold">NIR RMC Meeting</span> schedule.</p>
                    <span class="text-[11px] text-slate-400">Today, 2:15 PM</span>
                  </div>
                </div>
                <div class="flex items-start space-x-3">
                  <div class="w-2 h-2 rounded-full bg-[#0041A5] mt-1.5 shrink-0"></div>
                  <div>
                    <p class="text-slate-800 font-medium">Juan Dela Cruz updated task progress to <span class="font-bold">75%</span>.</p>
                    <span class="text-[11px] text-slate-400">Today, 11:40 AM</span>
                  </div>
                </div>
                <div class="flex items-start space-x-3">
                  <div class="w-2 h-2 rounded-full bg-amber-500 mt-1.5 shrink-0"></div>
                  <div>
                    <p class="text-slate-800 font-medium">FASD submitted <span class="font-bold">Q4 Budget Review</span> for clearance.</p>
                    <span class="text-[11px] text-slate-400">Yesterday, 4:30 PM</span>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </section>

        <!-- ========================================================
             2. EVENT CALENDAR PAGE
        ========================================================= -->
        <section id="page-calendar" class="page-section hidden space-y-6">
          
          <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
              <div class="inline-flex rounded-lg border border-slate-200 p-0.5 bg-slate-50">
                <button onclick="switchCalView('month')" class="cal-view-btn px-3 py-1.5 text-xs font-semibold rounded-md bg-[#0041A5] text-white">Month</button>
                <button onclick="switchCalView('week')" class="cal-view-btn px-3 py-1.5 text-xs font-semibold rounded-md text-slate-600 hover:text-slate-900">Week</button>
                <button onclick="switchCalView('day')" class="cal-view-btn px-3 py-1.5 text-xs font-semibold rounded-md text-slate-600 hover:text-slate-900">Day</button>
                <button onclick="switchCalView('agenda')" class="cal-view-btn px-3 py-1.5 text-xs font-semibold rounded-md text-slate-600 hover:text-slate-900">Agenda</button>
              </div>
              <div class="flex items-center space-x-1 ml-2">
                <button class="p-1.5 border border-slate-200 rounded-lg hover:bg-slate-50"><i data-lucide="chevron-left" class="w-4 h-4"></i></button>
                <button class="px-3 py-1.5 text-xs font-semibold border border-slate-200 rounded-lg hover:bg-slate-50">Today</button>
                <button class="p-1.5 border border-slate-200 rounded-lg hover:bg-slate-50"><i data-lucide="chevron-right" class="w-4 h-4"></i></button>
              </div>
              <span class="text-sm font-bold text-[#0B2A5B] ml-2">November 2026</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
              <select class="text-xs border border-slate-200 rounded-lg px-3 py-2 bg-white">
                <option>All NIR Divisions</option>
                <option>ORD (Office of Regional Director)</option>
                <option>ROD (Regional Operations)</option>
                <option>FASD (Finance & Admin)</option>
              </select>
              <button onclick="openModal('modal-add-event')" class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-bold rounded-lg flex items-center space-x-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Event</span>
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
                  <div onclick="selectEvent('Flag Raising & Convocation', 'Nov 3, 2026 • 8:00 AM', 'Regional Office Grounds', 'FASD', 'Approved')" class="mt-1 p-1 bg-blue-100 text-[#0041A5] rounded font-semibold truncate cursor-pointer hover:bg-blue-200">8:00 AM Flag Raising</div>
                </div>
                <div class="h-24 p-2">4</div><div class="h-24 p-2">5</div><div class="h-24 p-2">6</div><div class="h-24 p-2 bg-slate-50/50">7</div>

                <div class="h-24 p-2 bg-slate-50/50">8</div><div class="h-24 p-2">9</div><div class="h-24 p-2">10</div><div class="h-24 p-2">11</div><div class="h-24 p-2">12</div>
                <div class="h-24 p-2 bg-blue-50/40"><span class="px-1.5 py-0.5 bg-[#0041A5] text-white rounded font-bold">13</span></div>
                <div class="h-24 p-2 bg-slate-50/50">14</div>

                <div class="h-24 p-2 bg-slate-50/50">15</div>
                <div class="h-24 p-2">16
                  <div onclick="selectEvent('NIR Regional Management Committee Meeting', 'Nov 16, 2026 • 9:00 AM', 'Executive Conference Room', 'ORD', 'Approved')" class="mt-1 p-1 bg-emerald-100 text-emerald-800 rounded font-semibold truncate cursor-pointer hover:bg-emerald-200">9:00 AM RMC Meeting</div>
                </div>
                <div class="h-24 p-2">17</div>
                <div class="h-24 p-2">18
                  <div onclick="selectEvent('Q4 Financial & Budget Utilization Review', 'Nov 18, 2026 • 1:30 PM', 'FASD Meeting Room', 'FASD', 'Pending Approval')" class="mt-1 p-1 bg-amber-100 text-amber-800 rounded font-semibold truncate cursor-pointer hover:bg-amber-200">1:30 PM Q4 Budget</div>
                </div>
                <div class="h-24 p-2">19</div><div class="h-24 p-2">20</div>
                <div class="h-24 p-2 bg-slate-50/50">21
                  <div onclick="selectEvent('ROD Monthly Operations Alignment', 'Nov 21, 2026 • 8:30 AM', 'Regional Office Hall', 'ROD', 'Approved')" class="mt-1 p-1 bg-emerald-100 text-emerald-800 rounded font-semibold truncate cursor-pointer hover:bg-emerald-200">8:30 AM Alignment</div>
                </div>

                <div class="h-24 p-2 bg-slate-50/50">22</div><div class="h-24 p-2">23</div><div class="h-24 p-2">24</div>
                <div class="h-24 p-2">25
                  <div onclick="selectEvent('ISO 9001:2015 Internal Quality Audit', 'Nov 25, 2026 • 9:00 AM', 'All Regional Units', 'QMS Committee', 'Approved')" class="mt-1 p-1 bg-purple-100 text-purple-800 rounded font-semibold truncate cursor-pointer hover:bg-purple-200">9:00 AM ISO Audit</div>
                </div>
                <div class="h-24 p-2">26</div><div class="h-24 p-2">27</div><div class="h-24 p-2 bg-slate-50/50">28</div>
              </div>
              <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center gap-4 text-xs">
                <span class="font-bold text-slate-600">Legend:</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded bg-emerald-500 mr-1.5"></span>Approved Event</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded bg-amber-500 mr-1.5"></span>Pending Approval</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded bg-[#0041A5] mr-1.5"></span>Administrative / Convocation</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded bg-purple-600 mr-1.5"></span>Internal Quality Audit</span>
              </div>
            </div>

            <!-- Event Details Side Panel -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                  <h4 class="font-bold text-sm text-[#0B2A5B]">Selected Event</h4>
                  <span id="detail-status" class="px-2 py-0.5 text-[11px] font-semibold bg-emerald-100 text-emerald-800 rounded-full">Approved</span>
                </div>
                <div class="space-y-3 text-xs">
                  <div>
                    <p class="text-slate-400 font-medium">Event Title</p>
                    <p id="detail-title" class="font-bold text-slate-900 text-sm mt-0.5">NIR Regional Management Committee Meeting</p>
                  </div>
                  <div>
                    <p class="text-slate-400 font-medium">Date & Time</p>
                    <p id="detail-datetime" class="text-slate-700 font-semibold mt-0.5">Nov 16, 2026 • 9:00 AM</p>
                  </div>
                  <div>
                    <p class="text-slate-400 font-medium">Venue</p>
                    <p id="detail-venue" class="text-slate-700 font-semibold mt-0.5">Executive Conference Room</p>
                  </div>
                  <div>
                    <p class="text-slate-400 font-medium">Assigned Division</p>
                    <p id="detail-division" class="text-slate-700 font-semibold mt-0.5">ORD</p>
                  </div>
                </div>
              </div>
              <div class="mt-6 pt-4 border-t border-slate-100">
                <button onclick="navigate('tasks')" class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold rounded-lg text-xs transition-colors">
                  View Linked Office Tasks (3)
                </button>
              </div>
            </div>
          </div>
        </section>

        <!-- ========================================================
             3. TASK MANAGEMENT PAGE
        ========================================================= -->
        <section id="page-tasks" class="page-section hidden space-y-6">
          
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h3 class="text-base font-bold text-[#0B2A5B]">Internal Office Task Management</h3>
              <p class="text-xs text-slate-500">Assign, monitor, and track task deliverables across TESDA NIR staff.</p>
            </div>
            <button onclick="openModal('modal-create-task')" class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-bold rounded-lg flex items-center space-x-1.5 self-start sm:self-auto">
              <i data-lucide="plus" class="w-4 h-4"></i>
              <span>Create Task</span>
            </button>
          </div>

          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 pt-4 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
              <div class="flex space-x-4 text-xs font-semibold overflow-x-auto">
                <button onclick="filterTasks('all')" class="task-tab pb-3 border-b-2 border-[#0041A5] text-[#0041A5] whitespace-nowrap">All Tasks (4)</button>
                <button onclick="filterTasks('In Progress')" class="task-tab pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap">In Progress (2)</button>
                <button onclick="filterTasks('Completed')" class="task-tab pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap">Completed (1)</button>
                <button onclick="filterTasks('Overdue')" class="task-tab pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap">Overdue (1)</button>
              </div>
              <div class="pb-3">
                <input type="text" onkeyup="searchTaskTable(this.value)" placeholder="Search task or staff..." class="text-xs border border-slate-200 rounded-lg px-3 py-1.5 w-full md:w-56">
              </div>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                  <tr>
                    <th class="px-4 py-3 font-semibold">Task Title & Description</th>
                    <th class="px-4 py-3 font-semibold">Assigned Staff</th>
                    <th class="px-4 py-3 font-semibold">Related Event</th>
                    <th class="px-4 py-3 font-semibold">Deadline</th>
                    <th class="px-4 py-3 font-semibold">Priority</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold">Progress</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <tr data-status="In Progress" class="task-row hover:bg-slate-50">
                    <td class="px-4 py-3">
                      <p class="font-bold text-slate-800">Consolidate Provincial Accomplishment Reports</p>
                      <p class="text-[11px] text-slate-500">Compile Q3-Q4 regional operational metrics</p>
                    </td>
                    <td class="px-4 py-3 font-medium">Juan Dela Cruz</td>
                    <td class="px-4 py-3 text-slate-600">NIR RMC Meeting</td>
                    <td class="px-4 py-3 text-slate-600">Nov 15, 2026</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-rose-100 text-rose-700 rounded font-semibold">High</span></td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">In Progress</span></td>
                    <td class="px-4 py-3 w-32">
                      <div class="flex items-center space-x-2">
                        <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden"><div class="bg-amber-500 h-full w-[75%]"></div></div>
                        <span class="text-[11px] font-bold">75%</span>
                      </div>
                    </td>
                  </tr>
                  <tr data-status="Completed" class="task-row hover:bg-slate-50">
                    <td class="px-4 py-3">
                      <p class="font-bold text-slate-800">Prepare RMC Briefing Presentation Deck</p>
                      <p class="text-[11px] text-slate-500">Executive summary slides for Regional Director</p>
                    </td>
                    <td class="px-4 py-3 font-medium">Engr. Maria Santos</td>
                    <td class="px-4 py-3 text-slate-600">NIR RMC Meeting</td>
                    <td class="px-4 py-3 text-slate-600">Nov 14, 2026</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded font-semibold">Medium</span></td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold">Completed</span></td>
                    <td class="px-4 py-3 w-32">
                      <div class="flex items-center space-x-2">
                        <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden"><div class="bg-emerald-600 h-full w-full"></div></div>
                        <span class="text-[11px] font-bold">100%</span>
                      </div>
                    </td>
                  </tr>
                  <tr data-status="Overdue" class="task-row hover:bg-slate-50">
                    <td class="px-4 py-3">
                      <p class="font-bold text-slate-800">Submit Quarterly Office Supplies Inventory</p>
                      <p class="text-[11px] text-slate-500">FASD property & supply unit verification</p>
                    </td>
                    <td class="px-4 py-3 font-medium">Ana Reyes</td>
                    <td class="px-4 py-3 text-slate-400 italic">None</td>
                    <td class="px-4 py-3 text-rose-600 font-bold">Nov 10, 2026</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-rose-100 text-rose-700 rounded font-semibold">Urgent</span></td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-rose-100 text-rose-800 rounded-full font-semibold">Overdue</span></td>
                    <td class="px-4 py-3 w-32">
                      <div class="flex items-center space-x-2">
                        <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden"><div class="bg-rose-600 h-full w-[40%]"></div></div>
                        <span class="text-[11px] font-bold">40%</span>
                      </div>
                    </td>
                  </tr>
                  <tr data-status="In Progress" class="task-row hover:bg-slate-50">
                    <td class="px-4 py-3">
                      <p class="font-bold text-slate-800">Draft Internal Memo for ISO Quality Audit</p>
                      <p class="text-[11px] text-slate-500">Circulate audit schedule to ORD, ROD, and FASD</p>
                    </td>
                    <td class="px-4 py-3 font-medium">Mark Tan</td>
                    <td class="px-4 py-3 text-slate-600">ISO 9001:2015 Audit</td>
                    <td class="px-4 py-3 text-slate-600">Nov 19, 2026</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded font-semibold">Low</span></td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">In Progress</span></td>
                    <td class="px-4 py-3 w-32">
                      <div class="flex items-center space-x-2">
                        <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden"><div class="bg-amber-500 h-full w-[50%]"></div></div>
                        <span class="text-[11px] font-bold">50%</span>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- ========================================================
             4. APPROVAL TRACKING PAGE
        ========================================================= -->
        <section id="page-approvals" class="page-section hidden space-y-6">
          
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
              <div>
                <p class="text-xs font-semibold text-slate-500">Pending Approvals</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">4</p>
              </div>
              <div class="p-2.5 bg-amber-50 text-amber-600 rounded-lg"><i data-lucide="clock" class="w-5 h-5"></i></div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
              <div>
                <p class="text-xs font-semibold text-slate-500">Approved Schedules</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">18</p>
              </div>
              <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-lg"><i data-lucide="check-circle" class="w-5 h-5"></i></div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
              <div>
                <p class="text-xs font-semibold text-slate-500">Returned for Revision</p>
                <p class="text-2xl font-bold text-rose-600 mt-1">2</p>
              </div>
              <div class="p-2.5 bg-rose-50 text-rose-600 rounded-lg"><i data-lucide="rotate-ccw" class="w-5 h-5"></i></div>
            </div>
          </div>

          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <h3 class="font-bold text-sm text-[#0B2A5B]">Internal Event Schedule Approval Queue</h3>
              <select class="text-xs border border-slate-200 rounded-lg px-3 py-1.5 bg-white">
                <option>All Statuses</option>
                <option>Pending</option>
                <option>Approved</option>
                <option>Returned</option>
              </select>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                  <tr>
                    <th class="px-4 py-3 font-semibold">Event Title</th>
                    <th class="px-4 py-3 font-semibold">Submitted By</th>
                    <th class="px-4 py-3 font-semibold">Division</th>
                    <th class="px-4 py-3 font-semibold">Submission Date</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold text-right">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-800">Q4 Financial & Budget Utilization Review</td>
                    <td class="px-4 py-3">Ana Reyes</td>
                    <td class="px-4 py-3">FASD</td>
                    <td class="px-4 py-3 text-slate-500">Nov 12, 2026</td>
                    <td class="px-4 py-3"><span id="appr-status-1" class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">Pending</span></td>
                    <td class="px-4 py-3 text-right space-x-1">
                      <button onclick="updateApproval('appr-status-1', 'Approved', 'bg-emerald-100 text-emerald-800')" class="px-2.5 py-1 bg-emerald-600 text-white rounded font-semibold hover:bg-emerald-700">Approve</button>
                      <button onclick="updateApproval('appr-status-1', 'Returned', 'bg-rose-100 text-rose-800')" class="px-2.5 py-1 bg-rose-100 text-rose-700 rounded font-semibold hover:bg-rose-200">Return</button>
                    </td>
                  </tr>
                  <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-800">Regional GAD Focal Point Committee Meeting</td>
                    <td class="px-4 py-3">Mark Tan</td>
                    <td class="px-4 py-3">ROD</td>
                    <td class="px-4 py-3 text-slate-500">Nov 11, 2026</td>
                    <td class="px-4 py-3"><span id="appr-status-2" class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-semibold">Pending</span></td>
                    <td class="px-4 py-3 text-right space-x-1">
                      <button onclick="updateApproval('appr-status-2', 'Approved', 'bg-emerald-100 text-emerald-800')" class="px-2.5 py-1 bg-emerald-600 text-white rounded font-semibold hover:bg-emerald-700">Approve</button>
                      <button onclick="updateApproval('appr-status-2', 'Returned', 'bg-rose-100 text-rose-800')" class="px-2.5 py-1 bg-rose-100 text-rose-700 rounded font-semibold hover:bg-rose-200">Return</button>
                    </td>
                  </tr>
                  <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-800">NIR Regional Management Committee Meeting</td>
                    <td class="px-4 py-3">Engr. Maria Santos</td>
                    <td class="px-4 py-3">ORD</td>
                    <td class="px-4 py-3 text-slate-500">Nov 08, 2026</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-semibold">Approved</span></td>
                    <td class="px-4 py-3 text-right">
                      <span class="text-slate-400 italic">Cleared</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- ========================================================
             5. REPORTS PAGE
        ========================================================= -->
        <section id="page-reports" class="page-section hidden space-y-6">
          
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h3 class="text-base font-bold text-[#0B2A5B]">Internal Office Reports & Summaries</h3>
              <p class="text-xs text-slate-500">Division task accomplishment and scheduled activity overview.</p>
            </div>
            <div class="flex items-center space-x-2 no-print">
              <select class="text-xs border border-slate-200 rounded-lg px-3 py-2 bg-white">
                <option>November 2026</option>
                <option>October 2026</option>
                <option>Q4 2026 Summary</option>
              </select>
              <button onclick="window.print()" class="px-4 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-bold rounded-lg flex items-center space-x-1.5">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Print Report</span>
              </button>
            </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
              <h4 class="font-bold text-sm text-[#0B2A5B] mb-4">Task Completion Rate by Division</h4>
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
              <h4 class="font-bold text-sm text-[#0B2A5B] mb-4">Monthly Office Summary (Nov 2026)</h4>
              <div class="grid grid-cols-2 gap-4 text-xs">
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                  <p class="text-slate-500">Total Scheduled Events</p>
                  <p class="text-xl font-bold text-[#0041A5] mt-1">24 Events</p>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                  <p class="text-slate-500">Tasks Completed On-Time</p>
                  <p class="text-xl font-bold text-emerald-600 mt-1">87.5%</p>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                  <p class="text-slate-500">Overdue Tasks</p>
                  <p class="text-xl font-bold text-rose-600 mt-1">2 Tasks</p>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                  <p class="text-slate-500">Avg. Clearance Time</p>
                  <p class="text-xl font-bold text-slate-800 mt-1">1.1 Days</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- ========================================================
             6. PERSONNEL PAGE
        ========================================================= -->
        <section id="page-personnel" class="page-section hidden space-y-6">
          
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <h3 class="text-base font-bold text-[#0B2A5B]">TESDA NIR Regional Office Personnel</h3>
            <p class="text-xs text-slate-500">Internal staff roster and assigned task workload summary.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
              <div class="flex items-center space-x-3">
                <div class="w-11 h-11 rounded-full bg-[#0041A5] text-white font-bold flex items-center justify-center">MS</div>
                <div>
                  <h4 class="font-bold text-sm text-slate-900">Engr. Maria Santos</h4>
                  <p class="text-xs text-slate-500">Chief TESD Specialist • ROD</p>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-xs">
                <div><span class="text-slate-400">Assigned Tasks:</span> <span class="font-bold text-slate-800">8</span></div>
                <div><span class="text-slate-400">Completed:</span> <span class="font-bold text-emerald-600">7 (88%)</span></div>
              </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
              <div class="flex items-center space-x-3">
                <div class="w-11 h-11 rounded-full bg-[#0B2A5B] text-amber-400 font-bold flex items-center justify-center">JD</div>
                <div>
                  <h4 class="font-bold text-sm text-slate-900">Juan Dela Cruz</h4>
                  <p class="text-xs text-slate-500">TESD Specialist II • ROD</p>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-xs">
                <div><span class="text-slate-400">Assigned Tasks:</span> <span class="font-bold text-slate-800">6</span></div>
                <div><span class="text-slate-400">Completed:</span> <span class="font-bold text-emerald-600">5 (83%)</span></div>
              </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
              <div class="flex items-center space-x-3">
                <div class="w-11 h-11 rounded-full bg-amber-500 text-slate-950 font-bold flex items-center justify-center">AR</div>
                <div>
                  <h4 class="font-bold text-sm text-slate-900">Ana Reyes</h4>
                  <p class="text-xs text-slate-500">Administrative Officer V • FASD</p>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-xs">
                <div><span class="text-slate-400">Assigned Tasks:</span> <span class="font-bold text-slate-800">9</span></div>
                <div><span class="text-slate-400">Completed:</span> <span class="font-bold text-emerald-600">7 (78%)</span></div>
              </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
              <div class="flex items-center space-x-3">
                <div class="w-11 h-11 rounded-full bg-emerald-700 text-white font-bold flex items-center justify-center">MT</div>
                <div>
                  <h4 class="font-bold text-sm text-slate-900">Mark Tan</h4>
                  <p class="text-xs text-slate-500">Planning Officer III • ORD</p>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-xs">
                <div><span class="text-slate-400">Assigned Tasks:</span> <span class="font-bold text-slate-800">5</span></div>
                <div><span class="text-slate-400">Completed:</span> <span class="font-bold text-emerald-600">5 (100%)</span></div>
              </div>
            </div>
          </div>
        </section>

        <!-- ========================================================
             7. SETTINGS PAGE
        ========================================================= -->
        <section id="page-settings" class="page-section hidden space-y-6">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
              <h3 class="font-bold text-sm text-[#0B2A5B] border-b border-slate-100 pb-3">Staff Profile & Alert Preferences</h3>
              <div class="space-y-3 text-xs">
                <div>
                  <label class="block text-slate-500 font-medium mb-1">Personnel Name</label>
                  <input type="text" value="Juan Dela Cruz" class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-slate-50" readonly>
                </div>
                <div>
                  <label class="block text-slate-500 font-medium mb-1">Assigned Division</label>
                  <input type="text" value="Regional Operations Division (TESDA NIR)" class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-slate-50" readonly>
                </div>
                <div class="pt-2 space-y-2">
                  <label class="flex items-center space-x-2">
                    <input type="checkbox" checked class="rounded text-[#0041A5]">
                    <span>Notify me when my submitted event schedule is approved</span>
                  </label>
                  <label class="flex items-center space-x-2">
                    <input type="checkbox" checked class="rounded text-[#0041A5]">
                    <span>Send daily reminder for assigned division tasks</span>
                  </label>
                </div>
              </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
              <h3 class="font-bold text-sm text-[#0B2A5B] border-b border-slate-100 pb-3">Status Color Legend & System Info</h3>
              <div class="space-y-2 text-xs">
                <div class="flex items-center justify-between p-2 bg-slate-50 rounded">
                  <span class="font-semibold">Completed / Approved</span>
                  <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full font-bold">Green</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-slate-50 rounded">
                  <span class="font-semibold">Pending / In Progress</span>
                  <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-bold">Amber / Orange</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-slate-50 rounded">
                  <span class="font-semibold">Overdue / Returned</span>
                  <span class="px-2 py-0.5 bg-rose-100 text-rose-800 rounded-full font-bold">Red</span>
                </div>
              </div>
              <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 space-y-1">
                <p><strong>System:</strong> TESDA Task Management Calendar (Internal NIR Prototype v1.0)</p>
                <p><strong>Scope:</strong> Exclusively for TESDA Negros Island Region Regional Office Personnel</p>
              </div>
            </div>

          </div>
        </section>

      </main>
    </div>
  </div>

  <!-- ==================== MODAL: ADD EVENT ==================== -->
  <div id="modal-add-event" class="fixed inset-0 bg-slate-900/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full overflow-hidden shadow-xl">
      <div class="px-5 py-4 bg-[#0B2A5B] text-white flex justify-between items-center">
        <h3 class="font-bold text-sm">Schedule Internal Office Event</h3>
        <button onclick="closeModal('modal-add-event')" class="text-blue-200 hover:text-white"><i data-lucide="x" class="w-4 h-4"></i></button>
      </div>
      <div class="p-5 space-y-3 text-xs">
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Event Title</label>
          <input type="text" placeholder="e.g., Division Monthly Coordination Meeting" class="w-full border border-slate-200 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Date</label>
            <input type="date" value="2026-11-24" class="w-full border border-slate-200 rounded-lg px-3 py-2">
          </div>
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Time</label>
            <input type="time" value="09:00" class="w-full border border-slate-200 rounded-lg px-3 py-2">
          </div>
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Venue</label>
          <input type="text" placeholder="e.g., Executive Conference Room" class="w-full border border-slate-200 rounded-lg px-3 py-2">
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Lead Division</label>
          <select class="w-full border border-slate-200 rounded-lg px-3 py-2">
            <option>ORD (Office of the Regional Director)</option>
            <option>ROD (Regional Operations Division)</option>
            <option>FASD (Finance & Administrative Services)</option>
          </select>
        </div>
      </div>
      <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end space-x-2 text-xs">
        <button onclick="closeModal('modal-add-event')" class="px-4 py-2 border border-slate-200 rounded-lg font-semibold text-slate-600">Cancel</button>
        <button onclick="closeModal('modal-add-event')" class="px-4 py-2 bg-[#0041A5] text-white rounded-lg font-bold">Submit Schedule</button>
      </div>
    </div>
  </div>

  <!-- ==================== MODAL: CREATE TASK ==================== -->
  <div id="modal-create-task" class="fixed inset-0 bg-slate-900/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full overflow-hidden shadow-xl">
      <div class="px-5 py-4 bg-[#0B2A5B] text-white flex justify-between items-center">
        <h3 class="font-bold text-sm">Assign Internal Office Task</h3>
        <button onclick="closeModal('modal-create-task')" class="text-blue-200 hover:text-white"><i data-lucide="x" class="w-4 h-4"></i></button>
      </div>
      <div class="p-5 space-y-3 text-xs">
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Task Title</label>
          <input type="text" placeholder="e.g., Prepare Division Accomplishment Matrix" class="w-full border border-slate-200 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Assign Staff</label>
            <select class="w-full border border-slate-200 rounded-lg px-3 py-2">
              <option>Juan Dela Cruz</option>
              <option>Engr. Maria Santos</option>
              <option>Ana Reyes</option>
              <option>Mark Tan</option>
            </select>
          </div>
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Priority</label>
            <select class="w-full border border-slate-200 rounded-lg px-3 py-2">
              <option>Medium</option>
              <option>High</option>
              <option>Urgent</option>
              <option>Low</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Target Deadline</label>
          <input type="date" value="2026-11-20" class="w-full border border-slate-200 rounded-lg px-3 py-2">
        </div>
      </div>
      <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end space-x-2 text-xs">
        <button onclick="closeModal('modal-create-task')" class="px-4 py-2 border border-slate-200 rounded-lg font-semibold text-slate-600">Cancel</button>
        <button onclick="closeModal('modal-create-task')" class="px-4 py-2 bg-[#0041A5] text-white rounded-lg font-bold">Assign Task</button>
      </div>
    </div>
  </div>

  <!-- ==================== INTERACTIVE UI SCRIPT ==================== -->
  <script>
    const pageTitles = {
      dashboard: 'Dashboard',
      calendar: 'Event Calendar',
      tasks: 'Task Management',
      approvals: 'Approval Tracking',
      reports: 'Reports',
      personnel: 'Personnel Directory',
      settings: 'Settings'
    };

    function navigate(pageId) {
      document.querySelectorAll('.page-section').forEach(sec => sec.classList.add('hidden'));
      document.getElementById('page-' + pageId).classList.remove('hidden');
      document.getElementById('topbar-title').innerText = pageTitles[pageId];
      
      document.querySelectorAll('.nav-item').forEach(btn => {
        btn.className = "nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-blue-900/60 transition-colors";
      });
      const activeNav = document.querySelector(`[data-nav="${pageId}"]`);
      if (activeNav) {
        activeNav.className = "nav-item w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg bg-[#0041A5] text-white border-l-4 border-[#F59E0B]";
      }
      
      const sidebar = document.getElementById('sidebar');
      if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
        toggleSidebar();
      }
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

    function switchCalView(view) {
      document.querySelectorAll('.cal-view-btn').forEach(btn => {
        btn.className = "cal-view-btn px-3 py-1.5 text-xs font-semibold rounded-md text-slate-600 hover:text-slate-900";
      });
      event.target.className = "cal-view-btn px-3 py-1.5 text-xs font-semibold rounded-md bg-[#0041A5] text-white";
    }

    function filterTasks(status) {
      document.querySelectorAll('.task-tab').forEach(tab => {
        tab.className = "task-tab pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap";
      });
      event.target.className = "task-tab pb-3 border-b-2 border-[#0041A5] text-[#0041A5] whitespace-nowrap";

      document.querySelectorAll('.task-row').forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
          row.classList.remove('hidden');
        } else {
          row.classList.add('hidden');
        }
      });
    }

    function searchTaskTable(query) {
      const q = query.toLowerCase();
      document.querySelectorAll('.task-row').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
      });
    }

    function updateApproval(badgeId, newText, badgeClasses) {
      const badge = document.getElementById(badgeId);
      badge.innerText = newText;
      badge.className = `px-2 py-0.5 rounded-full font-semibold ${badgeClasses}`;
    }

    lucide.createIcons();
  </script>
</body>
</html>