@extends('layouts.main')

@section('title', 'Task Management')
@section('breadcrumb', 'Task Management')
@section('page_title', 'Task Management')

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
  @php
    // Safe fallback values during incremental database integration
    $stats = $stats ?? [
      'total'       => 171,
      'pending'     => 11,
      'in_progress' => 18,
      'completed'   => 142,
    ];

    $priorities = $priorities ?? collect([
      (object) ['id' => 1, 'name' => 'Low', 'slug' => 'low'],
      (object) ['id' => 2, 'name' => 'Medium', 'slug' => 'medium'],
      (object) ['id' => 3, 'name' => 'High', 'slug' => 'high'],
      (object) ['id' => 4, 'name' => 'Urgent', 'slug' => 'urgent'],
    ]);

    $statuses = $statuses ?? collect([
      (object) ['id' => 1, 'name' => 'Pending', 'slug' => 'pending'],
      (object) ['id' => 2, 'name' => 'In Progress', 'slug' => 'in_progress'],
      (object) ['id' => 3, 'name' => 'Completed', 'slug' => 'completed'],
      (object) ['id' => 4, 'name' => 'Cancelled', 'slug' => 'cancelled'],
      (object) ['id' => 5, 'name' => 'On Hold', 'slug' => 'on_hold'],
    ]);

    // Active non-administrator personnel eligible for assignment
    $assignablePersonnel = (isset($personnel) && count($personnel))
      ? collect($personnel)
          ->filter(fn($p) => strtolower($p->role ?? '') !== 'admin' && strtolower($p->role ?? '') !== 'administrator' && ($p->is_active ?? true))
          ->map(fn($p) => [
            'id'       => (string) $p->id,
            'name'     => $p->full_name ?? trim(($p->first_name ?? '') . ' ' . ($p->last_name ?? '')),
            'division' => $p->division ?? 'TESDA NIR',
            'role'     => ucwords(str_replace('_', ' ', $p->role ?? 'Personnel')),
          ])->values()
      : collect([
          ['id' => '1', 'name' => 'Juan Dela Cruz', 'division' => 'ROD', 'role' => 'Focal Person'],
          ['id' => '2', 'name' => 'Engr. Maria Santos', 'division' => 'ORD', 'role' => 'Division Chief'],
          ['id' => '3', 'name' => 'Ana Reyes', 'division' => 'FASD', 'role' => 'Personnel / Staff'],
          ['id' => '4', 'name' => 'Clarissa M. Mendoza', 'division' => 'FASD', 'role' => 'Division Chief'],
          ['id' => '5', 'name' => 'Maria Elena Bautista', 'division' => 'ROD', 'role' => 'Personnel / Staff'],
          ['id' => '6', 'name' => 'Roberto G. Villanueva', 'division' => 'ORD', 'role' => 'Focal Person'],
        ]);

    // Sample tasks mapped strictly to `tasks` and `task_assignments` schema
    $sampleTasks = collect([
      (object) [
        'id' => 101,
        'task_title' => 'Consolidate Provincial Accomplishment Reports (Q4 2026)',
        'description' => 'Gather and validate monthly TVET scholarship and assessment accomplishment sheets from Negros Oriental and Negros Occidental POs.',
        'priority_id' => 3,
        'priority_name' => 'High',
        'status_name' => 'In Progress',
        'start_date' => '2026-12-01',
        'due_date' => '2026-12-20',
        'created_by_name' => 'System Administrator',
        'assignments' => collect([
          (object) ['user_id' => 1, 'name' => 'Juan Dela Cruz', 'division' => 'ROD', 'status' => 'In Progress'],
          (object) ['user_id' => 5, 'name' => 'Maria Elena Bautista', 'division' => 'ROD', 'status' => 'Pending'],
        ]),
      ],
      (object) [
        'id' => 102,
        'task_title' => 'Submit Quarterly Office Supplies & Property Inventory',
        'description' => 'Reconcile physical count of regional office supplies with FASD Property Custodian ledger.',
        'priority_id' => 4,
        'priority_name' => 'Urgent',
        'status_name' => 'Pending',
        'start_date' => '2026-12-02',
        'due_date' => '2026-12-10', // Overdue relative to Dec 15, 2026
        'created_by_name' => 'System Administrator',
        'assignments' => collect([
          (object) ['user_id' => 3, 'name' => 'Ana Reyes', 'division' => 'FASD', 'status' => 'Pending'],
        ]),
      ],
      (object) [
        'id' => 103,
        'task_title' => 'Prepare RMC Year-End Briefing Presentation Deck',
        'description' => 'Compile regional KPI slides, budget utilization charts, and ISO audit highlights for the Regional Management Committee.',
        'priority_id' => 2,
        'priority_name' => 'Medium',
        'status_name' => 'Completed',
        'start_date' => '2026-12-05',
        'due_date' => '2026-12-14',
        'created_by_name' => 'Engr. Maria Santos',
        'assignments' => collect([
          (object) ['user_id' => 2, 'name' => 'Engr. Maria Santos', 'division' => 'ORD', 'status' => 'Completed'],
          (object) ['user_id' => 6, 'name' => 'Roberto G. Villanueva', 'division' => 'ORD', 'status' => 'Completed'],
          (object) ['user_id' => 4, 'name' => 'Clarissa M. Mendoza', 'division' => 'FASD', 'status' => 'Completed'],
        ]),
      ],
      (object) [
        'id' => 104,
        'task_title' => 'Update UTPRAS Registered Programs Directory',
        'description' => 'Cross-check newly issued CTPR numbers and update the regional TVI compliance registry.',
        'priority_id' => 1,
        'priority_name' => 'Low',
        'status_name' => 'On Hold',
        'start_date' => '2026-12-08',
        'due_date' => '2026-12-28',
        'created_by_name' => 'System Administrator',
        'assignments' => collect([
          (object) ['user_id' => 1, 'name' => 'Juan Dela Cruz', 'division' => 'ROD', 'status' => 'On Hold'],
        ]),
      ],
    ]);

    $taskRecords = $tasks ?? $sampleTasks;
  @endphp

  <!-- Independent Scrollable Content Container (Keeps Sidebar Steady) -->
  <div class="h-[calc(100vh-5.5rem)] overflow-y-auto pr-1.5 content-scroll">
    <!-- Flash Notification Banner (Session Feedback) -->
    @if(session('success'))
      <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-center justify-between">
        <div class="flex items-center gap-2.5">
          <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-700 shrink-0"></i>
          <span class="font-medium">{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 cursor-pointer">
          <i data-lucide="x" class="w-3.5 h-3.5"></i>
        </button>
      </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 3. PAGE HEADER & PRIMARY ACTIONS                                      -->
    <!-- ===================================================================== -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
      <div>
        <p class="text-xs text-[#64748B]">
          Manage, assign, and monitor tasks across <span class="font-semibold text-[#1E293B]">TESDA NIR Regional Office</span> personnel.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2.5">
        <!-- Secondary Action: Export Reports (Visual Placeholder) -->
        <button
          type="button"
          onclick="showExportNotice()"
          class="px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-50 hover:border-slate-400 text-[#1E293B] text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
          title="Export task records report"
        >
          <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-[#0B2A5B]"></i>
          <span>Export Reports</span>
        </button>

        <!-- Primary Action: Add New Task Modal Trigger -->
        <button
          type="button"
          onclick="openCreateTaskModal()"
          class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
        >
          <i data-lucide="plus" class="w-3.5 h-3.5"></i>
          <span>Add New Task</span>
        </button>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 4. COMPACT KPI STATISTIC CARDS (4 CARDS)                              -->
    <!-- ===================================================================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
      <!-- Total Tasks -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 border-t-2 border-t-[#0B2A5B] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Total Tasks</p>
          <p class="text-2xl font-bold text-[#0B2A5B] mt-1">{{ number_format($stats['total']) }}</p>
          <p class="text-[11px] text-[#64748B] mt-1">All recorded regional tasks</p>
        </div>
        <div class="p-2.5 rounded-lg bg-slate-100 text-[#0B2A5B]">
          <i data-lucide="clipboard-list" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Pending Tasks -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 border-t-2 border-t-[#F59E0B] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Pending Tasks</p>
          <p class="text-2xl font-bold text-amber-600 mt-1">{{ number_format($stats['pending']) }}</p>
          <p class="text-[11px] text-[#64748B] mt-1">Awaiting staff action</p>
        </div>
        <div class="p-2.5 rounded-lg bg-amber-50 text-amber-600">
          <i data-lucide="clock" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- In Progress -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 border-t-2 border-t-[#0041A5] hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">In Progress</p>
          <p class="text-2xl font-bold text-[#0041A5] mt-1">{{ number_format($stats['in_progress']) }}</p>
          <p class="text-[11px] text-[#64748B] mt-1">Currently being executed</p>
        </div>
        <div class="p-2.5 rounded-lg bg-blue-50 text-[#0041A5]">
          <i data-lucide="loader-circle" class="w-4 h-4"></i>
        </div>
      </div>

      <!-- Completed Tasks -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 border-t-2 border-t-emerald-600 hover:shadow-sm transition flex items-start justify-between">
        <div>
          <p class="text-xs font-medium text-[#64748B]">Completed Tasks</p>
          <p class="text-2xl font-bold text-emerald-700 mt-1">{{ number_format($stats['completed']) }}</p>
          <p class="text-[11px] text-[#64748B] mt-1">Verified & accomplished</p>
        </div>
        <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-700">
          <i data-lucide="check-circle-2" class="w-4 h-4"></i>
        </div>
      </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 5. SEARCH AND FILTER TOOLBAR                                          -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 mt-6 shadow-2xs">
      <form action="{{ route('admin.tasks.index') }}" method="GET" id="taskFilterForm" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <!-- Search by Task Title or Description -->
        <div class="lg:col-span-4">
          <label for="filter_search" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Search Tasks
          </label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
              <i data-lucide="search" class="w-3.5 h-3.5"></i>
            </div>
            <input
              type="text"
              name="search"
              id="filter_search"
              value="{{ request('search') }}"
              placeholder="Search by task title or description..."
              oninput="filterTaskRowsClientSide()"
              class="w-full pl-9 pr-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
            >
          </div>
        </div>

        <!-- Filter by Priority -->
        <div class="lg:col-span-2">
          <label for="filter_priority" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Priority
          </label>
          <select
            name="priority"
            id="filter_priority"
            onchange="filterTaskRowsClientSide()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Priorities</option>
            @foreach($priorities as $priority)
              <option value="{{ strtolower($priority->name) }}" {{ request('priority') == strtolower($priority->name) ? 'selected' : '' }}>
                {{ $priority->name }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Filter by Status -->
        <div class="lg:col-span-2">
          <label for="filter_status" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Task Status
          </label>
          <select
            name="status"
            id="filter_status"
            onchange="filterTaskRowsClientSide()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
            <option value="">All Statuses</option>
            @foreach($statuses as $status)
              <option value="{{ strtolower($status->name) }}" {{ request('status') == strtolower($status->name) ? 'selected' : '' }}>
                {{ $status->name }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Filter by Due Date -->
        <div class="lg:col-span-2">
          <label for="filter_due_date" class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-1">
            Due Date
          </label>
          <input
            type="date"
            name="due_date"
            id="filter_due_date"
            value="{{ request('due_date') }}"
            onchange="filterTaskRowsClientSide()"
            class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
          >
        </div>

        <!-- Filter & Clear Buttons -->
        <div class="lg:col-span-2 flex items-center gap-2">
          <button
            type="submit"
            class="flex-1 px-3 py-2 bg-[#0B2A5B] hover:bg-[#0041A5] text-white text-xs font-semibold rounded-lg inline-flex items-center justify-center gap-1.5 transition cursor-pointer"
          >
            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
            <span>Filter</span>
          </button>

          <a
            href="{{ route('admin.tasks.index') }}"
            onclick="resetClientFilters(event)"
            class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-[#475569] text-xs font-semibold rounded-lg inline-flex items-center justify-center gap-1 transition"
            title="Clear all filters"
          >
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Clear</span>
          </a>
        </div>
      </form>
    </div>

    <!-- ===================================================================== -->
    <!-- 6. TASK RECORDS DATA TABLE                                            -->
    <!-- ===================================================================== -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden mt-5 mb-4 shadow-2xs">
      <!-- Table Header Bar -->
      <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i data-lucide="layers" class="w-4 h-4 text-[#0041A5]"></i>
          <h2 class="text-sm font-bold text-[#0B2A5B]">Regional Office Task Registry</h2>
          <span id="visibleTaskCounter" class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-blue-50 text-[#0041A5] border border-blue-100">
            {{ count($taskRecords) }} {{ Str::plural('record', count($taskRecords)) }}
          </span>
        </div>
        <p class="text-[11px] text-[#64748B]">
          Overdue items are highlighted for immediate supervisory follow-up.
        </p>
      </div>

      <!-- Responsive Table Wrapper -->
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs" id="taskRecordsTable">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[#64748B] font-semibold uppercase text-[11px] tracking-wider">
              <th class="py-3.5 px-4 min-w-[260px]">Task Title</th>
              <th class="py-3.5 px-4 whitespace-nowrap">Priority</th>
              <th class="py-3.5 px-4 min-w-[210px]">Assigned Personnel</th>
              <th class="py-3.5 px-4 whitespace-nowrap">Due Date</th>
              <th class="py-3.5 px-4 whitespace-nowrap">Task Status</th>
              <th class="py-3.5 px-4 whitespace-nowrap">Created By</th>
              <th class="py-3.5 px-4 text-right whitespace-nowrap">Actions</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-slate-100" id="taskRecordsBody">
            @forelse($taskRecords as $task)
              @php
                $title = $task->task_title ?? $task->title ?? 'Untitled Task';
                $desc = $task->description ?? '';
                $priorityName = $task->priority->name ?? $task->priority_name ?? 'Medium';
                $statusName = $task->status->name ?? $task->status_name ?? 'Pending';
                $createdByName = $task->creator->full_name ?? $task->created_by_name ?? 'Administrator';

                $dueDateRaw = $task->due_date ?? null;
                $dueDateCarbon = $dueDateRaw ? \Carbon\Carbon::parse($dueDateRaw) : null;
                $isOverdue = $dueDateCarbon
                  && $dueDateCarbon->isPast()
                  && !in_array(strtolower($statusName), ['completed', 'cancelled']);

                $assignments = $task->assignments ?? collect();
                $assignedCount = count($assignments);

                $priorityBadge = match (strtolower($priorityName)) {
                  'urgent' => 'bg-rose-50 text-rose-700 border-rose-200',
                  'high'   => 'bg-orange-50 text-orange-700 border-orange-200',
                  'medium' => 'bg-amber-50 text-amber-700 border-amber-200',
                  default  => 'bg-slate-100 text-slate-700 border-slate-200',
                };

                $statusBadge = match (strtolower($statusName)) {
                  'completed'   => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                  'in progress' => 'bg-blue-50 text-[#0041A5] border-blue-200',
                  'on hold'     => 'bg-purple-50 text-purple-800 border-purple-200',
                  'cancelled'   => 'bg-slate-100 text-slate-600 border-slate-200',
                  default       => 'bg-amber-50 text-amber-800 border-amber-200',
                };
              @endphp

              <tr
                class="task-row transition {{ $isOverdue ? 'bg-rose-50/40 hover:bg-rose-50/70' : 'hover:bg-slate-50/80' }}"
                data-title="{{ strtolower($title) }}"
                data-description="{{ strtolower($desc) }}"
                data-priority="{{ strtolower($priorityName) }}"
                data-status="{{ strtolower($statusName) }}"
                data-due-date="{{ $dueDateCarbon ? $dueDateCarbon->format('Y-m-d') : '' }}"
              >
                <!-- 1. Task Title & Short Description -->
                <td class="py-3.5 px-4 align-top">
                  <div class="flex items-start gap-2">
                    @if($isOverdue)
                      <span class="mt-1 w-2 h-2 rounded-full bg-rose-600 shrink-0" title="Overdue Task"></span>
                    @endif
                    <div>
                      <p class="font-bold text-[#1E293B] leading-snug">
                        {{ $title }}
                      </p>
                      @if($desc)
                        <p class="text-[11px] text-[#64748B] line-clamp-2 mt-0.5 leading-relaxed">
                          {{ $desc }}
                        </p>
                      @endif
                    </div>
                  </div>
                </td>

                <!-- 2. Priority Badge -->
                <td class="py-3.5 px-4 align-top whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold border {{ $priorityBadge }}">
                    {{ $priorityName }}
                  </span>
                </td>

                <!-- 3. Assigned Personnel (Count + Names) -->
                <td class="py-3.5 px-4 align-top">
                  @if($assignedCount > 0)
                    <div class="space-y-1">
                      <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 text-[#0B2A5B] text-[10px] font-bold">
                        <i data-lucide="users" class="w-3 h-3 text-[#0041A5]"></i>
                        {{ $assignedCount }} {{ Str::plural('Personnel', $assignedCount) }}
                      </span>
                      <div class="text-[11px] text-[#475569] leading-snug">
                        @php
                          $names = $assignments->map(fn($a) => $a->user->full_name ?? $a->name ?? 'Staff')->values();
                        @endphp
                        @if($names->count() <= 2)
                          {{ $names->implode(', ') }}
                        @else
                          {{ $names->take(2)->implode(', ') }}
                          <span class="text-[#0041A5] font-semibold">+{{ $names->count() - 2 }} more</span>
                        @endif
                      </div>
                    </div>
                  @else
                    <span class="text-[11px] text-slate-400 italic">Unassigned</span>
                  @endif
                </td>

                <!-- 4. Due Date (With Overdue Highlighting) -->
                <td class="py-3.5 px-4 align-top whitespace-nowrap">
                  @if($dueDateCarbon)
                    <div class="flex flex-col">
                      <span class="font-semibold {{ $isOverdue ? 'text-rose-700' : 'text-[#1E293B]' }}">
                        {{ $dueDateCarbon->format('M d, Y') }}
                      </span>
                      @if($isOverdue)
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-rose-600 mt-0.5">
                          <i data-lucide="alert-triangle" class="w-3 h-3"></i>
                          Overdue ({{ $dueDateCarbon->diffForHumans() }})
                        </span>
                      @elseif(!empty($task->start_date))
                        <span class="text-[10px] text-[#64748B] mt-0.5">
                          Starts {{ \Carbon\Carbon::parse($task->start_date)->format('M d') }}
                        </span>
                      @endif
                    </div>
                  @else
                    <span class="text-[11px] text-slate-400">No deadline</span>
                  @endif
                </td>

                <!-- 5. Task Status -->
                <td class="py-3.5 px-4 align-top whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $statusBadge }}">
                    {{ $statusName }}
                  </span>
                </td>

                <!-- 6. Created By -->
                <td class="py-3.5 px-4 align-top whitespace-nowrap text-[#475569]">
                  {{ $createdByName }}
                </td>

                <!-- 7. Actions Dropdown Menu (Prepared for Details, Edit & Delete) -->
                <td class="py-3.5 px-4 align-top text-right whitespace-nowrap">
                  <div class="relative inline-block text-left task-action-wrapper">
                    <button
                      type="button"
                      onclick="toggleRowActionMenu(this)"
                      class="p-1.5 rounded-lg text-slate-500 hover:text-[#0B2A5B] hover:bg-slate-100 border border-transparent hover:border-slate-200 transition cursor-pointer"
                      aria-label="Task actions"
                    >
                      <i data-lucide="more-vertical" class="w-4 h-4"></i>
                    </button>

                    <div class="task-action-menu hidden origin-top-right absolute right-0 mt-1.5 w-44 rounded-xl bg-white shadow-lg border border-slate-200 py-1 z-30 text-left">
                      <!-- View Details (Prepared hook) -->
                      <a
                        href="{{ Route::has('admin.tasks.show') ? route('admin.tasks.show', $task->id) : '#task-details-' . $task->id }}"
                        onclick="handlePlaceholderAction(event, 'Task Details & Assignment Progress view will open for: {{ addslashes($title) }}')"
                        class="flex items-center gap-2 px-3.5 py-2 text-xs text-[#1E293B] hover:bg-slate-50 transition"
                      >
                        <i data-lucide="eye" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                        <span>View Details</span>
                      </a>

                      <!-- Edit Task (Prepared hook) -->
                      <a
                        href="{{ Route::has('admin.tasks.edit') ? route('admin.tasks.edit', $task->id) : '#edit-task-' . $task->id }}"
                        onclick="handlePlaceholderAction(event, 'Edit Task modal/page will open for: {{ addslashes($title) }}')"
                        class="flex items-center gap-2 px-3.5 py-2 text-xs text-[#1E293B] hover:bg-slate-50 transition"
                      >
                        <i data-lucide="pencil" class="w-3.5 h-3.5 text-amber-600"></i>
                        <span>Edit Task</span>
                      </a>

                      <div class="my-1 border-t border-slate-100"></div>

                      <!-- Delete Task -->
                      @if(Route::has('admin.tasks.destroy'))
                        <form action="{{ route('admin.tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Delete this task record permanently?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="w-full flex items-center gap-2 px-3.5 py-2 text-xs text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            <span>Delete Task</span>
                          </button>
                        </form>
                      @else
                        <button
                          type="button"
                          onclick="handlePlaceholderAction(event, 'Delete confirmation triggered for: {{ addslashes($title) }}')"
                          class="w-full flex items-center gap-2 px-3.5 py-2 text-xs text-rose-600 hover:bg-rose-50 transition cursor-pointer"
                        >
                          <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                          <span>Delete Task</span>
                        </button>
                      @endif
                    </div>
                  </div>
                </td>
              </tr>
            @empty
              <!-- Server-Side Empty State -->
              <tr>
                <td colspan="7" class="py-12 px-4 text-center">
                  <div class="max-w-sm mx-auto flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#0041A5] flex items-center justify-center mb-3">
                      <i data-lucide="clipboard-x" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-sm font-bold text-[#0B2A5B]">No Task Records Found</h3>
                    <p class="text-xs text-[#64748B] mt-1 leading-relaxed">
                      There are currently no tasks matching your criteria. Create a new regional office task to begin tracking assignments.
                    </p>
                    <button
                      type="button"
                      onclick="openCreateTaskModal()"
                      class="mt-4 px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 transition cursor-pointer"
                    >
                      <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                      <span>Add New Task</span>
                    </button>
                  </div>
                </td>
              </tr>
            @endforelse

            <!-- Client-Side Filter Empty State Row -->
            <tr id="clientFilterEmptyRow" class="hidden">
              <td colspan="7" class="py-10 px-4 text-center">
                <div class="max-w-sm mx-auto flex flex-col items-center">
                  <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center mb-2.5">
                    <i data-lucide="search-x" class="w-5 h-5"></i>
                  </div>
                  <p class="text-xs font-bold text-[#0B2A5B]">No Matching Tasks</p>
                  <p class="text-[11px] text-[#64748B] mt-0.5">Adjust your search keyword, priority, status, or due date filter.</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div class="px-5 py-3.5 bg-slate-50/70 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-[#64748B]">
        @if($taskRecords instanceof \Illuminate\Pagination\AbstractPaginator)
          <div>
            Showing <span class="font-semibold text-[#1E293B]">{{ $taskRecords->firstItem() ?? 0 }}</span>
            to <span class="font-semibold text-[#1E293B]">{{ $taskRecords->lastItem() ?? 0 }}</span>
            of <span class="font-semibold text-[#1E293B]">{{ $taskRecords->total() }}</span> tasks
          </div>
          <div>
            {{ $taskRecords->withQueryString()->links() }}
          </div>
        @else
          <div>
            Showing <span class="font-semibold text-[#1E293B]">1</span> to <span class="font-semibold text-[#1E293B]">{{ count($taskRecords) }}</span> of <span class="font-semibold text-[#1E293B]">{{ count($taskRecords) }}</span> sample tasks
          </div>
          <div class="inline-flex items-center gap-1">
            <span class="px-2.5 py-1 rounded-md border border-slate-200 bg-white text-slate-400 cursor-not-allowed">Previous</span>
            <span class="px-2.5 py-1 rounded-md bg-[#0041A5] text-white font-semibold">1</span>
            <span class="px-2.5 py-1 rounded-md border border-slate-200 bg-white text-slate-400 cursor-not-allowed">Next</span>
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 7. CREATE NEW TASK MODAL (ALIGNED TO `tasks` & `task_assignments`)    -->
  <!-- ===================================================================== -->
  <div id="createTaskModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="create-task-modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeCreateTaskModal()"></div>

    <!-- Modal Centering Wrapper -->
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
      <div class="relative w-full max-w-2xl transform overflow-hidden rounded-2xl bg-white shadow-2xl border border-slate-200 border-t-4 border-t-[#0041A5] transition-all">
        
        <!-- Modal Header -->
        <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/70">
          <div class="flex items-center gap-3">
            <div class="p-2.5 rounded-xl bg-blue-50 border border-blue-100 text-[#0041A5]">
              <i data-lucide="clipboard-plus" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h3 class="text-base font-bold text-[#0B2A5B]" id="create-task-modal-title">Create New Task</h3>
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded bg-[#0B2A5B] text-white">
                  TESDA NIR
                </span>
              </div>
              <p class="text-xs text-[#64748B] mt-0.5">Assign a new operational task to one or more active personnel.</p>
            </div>
          </div>

          <button
            type="button"
            onclick="closeCreateTaskModal()"
            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition cursor-pointer"
            aria-label="Close modal"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <!-- Form (`tasks` & `task_assignments` schema) -->
        <form action="{{ route('admin.tasks.store') }}" method="POST" id="createTaskForm">
          @csrf

          <div class="px-6 py-5 space-y-6 max-h-[75vh] overflow-y-auto content-scroll">
            
            <!-- Subsection A: Task Information (`tasks` table) -->
            <div>
              <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-100">
                <i data-lucide="file-text" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Task Information</h4>
              </div>

              <div class="space-y-4">
                <!-- tasks.task_title (Required) -->
                <div>
                  <label for="task_title" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Task Title <span class="text-rose-600">*</span>
                  </label>
                  <input
                    type="text"
                    name="task_title"
                    id="task_title"
                    value="{{ old('task_title') }}"
                    required
                    placeholder="Enter clear, actionable task title"
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                  >
                  @error('task_title')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>

                <!-- tasks.description (Optional) -->
                <div>
                  <label for="task_description" class="block text-xs font-semibold text-[#1E293B] mb-1">
                    Description <span class="text-[11px] font-normal text-[#64748B]">(optional)</span>
                  </label>
                  <textarea
                    name="description"
                    id="task_description"
                    rows="3"
                    placeholder="Provide instructions, deliverable expectations, or reference memos..."
                    class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition resize-y"
                  >{{ old('description') }}</textarea>
                  @error('description')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                  @enderror
                </div>

                <!-- tasks.priority_id (Required), tasks.start_date (Optional), tasks.due_date (Optional) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                  <!-- Priority -->
                  <div>
                    <label for="priority_id" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Priority <span class="text-rose-600">*</span>
                    </label>
                    <select
                      name="priority_id"
                      id="priority_id"
                      required
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                      <option value="" disabled {{ old('priority_id') ? '' : 'selected' }}>Select priority</option>
                      @foreach($priorities as $priority)
                        <option value="{{ $priority->id }}" {{ old('priority_id') == $priority->id ? 'selected' : '' }}>
                          {{ $priority->name }}
                        </option>
                      @endforeach
                    </select>
                    @error('priority_id')
                      <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                  </div>

                  <!-- Start Date -->
                  <div>
                    <label for="start_date" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Start Date <span class="text-[11px] font-normal text-[#64748B]">(optional)</span>
                    </label>
                    <input
                      type="date"
                      name="start_date"
                      id="start_date"
                      value="{{ old('start_date') }}"
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                    @error('start_date')
                      <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                  </div>

                  <!-- Due Date -->
                  <div>
                    <label for="due_date" class="block text-xs font-semibold text-[#1E293B] mb-1">
                      Due Date <span class="text-[11px] font-normal text-[#64748B]">(optional)</span>
                    </label>
                    <input
                      type="date"
                      name="due_date"
                      id="due_date"
                      value="{{ old('due_date') }}"
                      class="w-full px-3 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                    @error('due_date')
                      <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <!-- Subsection B: Task Assignment (`task_assignments` table: `user_id[]`) -->
            <div>
              <div class="flex items-center justify-between pb-2 mb-3.5 border-b border-slate-100">
                <div class="flex items-center gap-2">
                  <i data-lucide="users" class="w-3.5 h-3.5 text-[#0041A5]"></i>
                  <h4 class="text-xs font-bold uppercase tracking-wider text-[#0B2A5B]">Task Assignment</h4>
                </div>
                <span class="text-[10px] font-semibold text-[#64748B]">Active Non-Admin Personnel Only</span>
              </div>

              <div>
                <label for="personnel_search_input" class="block text-xs font-semibold text-[#1E293B] mb-1">
                  Assign Personnel <span class="text-rose-600">*</span>
                </label>

                <!-- Searchable Personnel Selector -->
                <div class="relative" id="personnelDropdownWrapper">
                  <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                      <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </div>
                    <input
                      type="text"
                      id="personnel_search_input"
                      autocomplete="off"
                      placeholder="Search active personnel by name, division (ORD/ROD/FASD), or role..."
                      onfocus="openPersonnelDropdown()"
                      oninput="filterPersonnelDropdown(this.value)"
                      class="w-full pl-9 pr-8 py-2 text-xs text-[#1E293B] bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-[#0041A5]/15 transition"
                    >
                    <button
                      type="button"
                      onclick="togglePersonnelDropdown()"
                      class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-slate-600 cursor-pointer"
                      aria-label="Toggle personnel dropdown"
                    >
                      <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>

                  <!-- Dropdown Results List -->
                  <div
                    id="personnelDropdownMenu"
                    class="hidden absolute z-30 mt-1 w-full max-h-48 overflow-y-auto content-scroll rounded-xl bg-white border border-slate-200 shadow-lg divide-y divide-slate-100"
                  >
                    @foreach($assignablePersonnel as $person)
                      <button
                        type="button"
                        data-id="{{ $person['id'] }}"
                        data-name="{{ $person['name'] }}"
                        data-division="{{ $person['division'] }}"
                        data-role="{{ $person['role'] }}"
                        onclick="selectAssigneeFromDropdown(this)"
                        class="personnel-option w-full px-3.5 py-2.5 text-left text-xs hover:bg-blue-50/70 flex items-center justify-between transition cursor-pointer"
                      >
                        <div class="flex items-center gap-2.5">
                          <span class="w-6 h-6 rounded-full bg-blue-100 text-[#0041A5] font-bold text-[10px] flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($person['name'], 0, 1)) }}
                          </span>
                          <div>
                            <p class="font-semibold text-[#1E293B]">{{ $person['name'] }}</p>
                            <p class="text-[10px] text-[#64748B]">{{ $person['role'] }}</p>
                          </div>
                        </div>
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-slate-100 text-[#0B2A5B]">
                          {{ $person['division'] }}
                        </span>
                      </button>
                    @endforeach

                    <div id="personnelEmptyState" class="hidden px-3.5 py-4 text-center text-xs text-slate-400 italic">
                      No matching active personnel available.
                    </div>
                  </div>
                </div>

                <!-- Selected Personnel Removable Chips Container -->
                <div class="mt-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#0B2A5B]">Assigned Staff</span>
                    <span id="selectedPersonnelCount" class="text-[11px] font-semibold text-[#0041A5]">0 selected</span>
                  </div>

                  <div id="selectedPersonnelList" class="flex flex-wrap gap-2 min-h-[28px] items-center">
                    <p id="noAssigneePlaceholder" class="text-[11px] text-slate-400 italic">
                      No personnel assigned yet. Search and select one or more staff members above.
                    </p>
                  </div>

                  <!-- Hidden Inputs submitting `user_id[]` for `task_assignments` -->
                  <div id="selectedPersonnelInputs"></div>
                </div>

                <!-- Governance Policy Note -->
                <div class="mt-3 flex items-start gap-2 p-2.5 rounded-lg bg-amber-50/80 border border-amber-200/80 text-amber-900">
                  <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#F59E0B] shrink-0 mt-0.5"></i>
                  <p class="text-[11px] leading-relaxed">
                    <strong>Assignment Rule:</strong> Administrator accounts are excluded from standard task assignment lists unless explicitly authorized by system policy.
                  </p>
                </div>

                @error('user_id')
                  <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
                @error('user_id.*')
                  <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
              </div>
            </div>
          </div>

          <!-- Modal Footer Actions -->
          <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
            <button
              type="button"
              onclick="closeCreateTaskModal()"
              class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-100 text-[#1E293B] text-xs font-semibold rounded-lg transition cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-2 bg-[#0041A5] hover:bg-[#0B2A5B] text-white text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
            >
              <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
              <span>Create Task</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    // =========================================================================
    // 1. CREATE NEW TASK MODAL CONTROLS
    // =========================================================================
    function openCreateTaskModal() {
      const modal = document.getElementById('createTaskModal');
      if (!modal) return;
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) lucide.createIcons();
      setTimeout(() => document.getElementById('task_title')?.focus(), 50);
    }

    function closeCreateTaskModal() {
      const modal = document.getElementById('createTaskModal');
      if (!modal) return;
      modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      closePersonnelDropdown();
    }

    // =========================================================================
    // 2. SEARCHABLE MULTI-PERSONNEL SELECTOR (PREVENTS DUPLICATES)
    // =========================================================================
    const selectedAssignees = new Map();

    function openPersonnelDropdown() {
      const menu = document.getElementById('personnelDropdownMenu');
      const input = document.getElementById('personnel_search_input');
      if (!menu) return;
      menu.classList.remove('hidden');
      filterPersonnelDropdown(input ? input.value : '');
    }

    function closePersonnelDropdown() {
      document.getElementById('personnelDropdownMenu')?.classList.add('hidden');
    }

    function togglePersonnelDropdown() {
      const menu = document.getElementById('personnelDropdownMenu');
      if (!menu) return;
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
        const division = (btn.getAttribute('data-division') || '').toLowerCase();
        const role = (btn.getAttribute('data-role') || '').toLowerCase();

        const isAlreadySelected = selectedAssignees.has(id);
        const matchesQuery = name.includes(term) || division.includes(term) || role.includes(term);

        if (!isAlreadySelected && matchesQuery) {
          btn.classList.remove('hidden');
          visibleCount++;
        } else {
          btn.classList.add('hidden');
        }
      });

      const emptyState = document.getElementById('personnelEmptyState');
      if (emptyState) {
        emptyState.classList.toggle('hidden', visibleCount > 0);
      }
    }

    function selectAssigneeFromDropdown(btnEl) {
      const id = btnEl.getAttribute('data-id');
      const name = btnEl.getAttribute('data-name');
      const division = btnEl.getAttribute('data-division') || '';

      // Prevent duplicate assignments
      if (!id || selectedAssignees.has(id)) return;

      selectedAssignees.set(id, { id, name, division });
      renderSelectedAssignees();

      const input = document.getElementById('personnel_search_input');
      if (input) {
        input.value = '';
        filterPersonnelDropdown('');
        input.focus();
      }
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

      if (!listEl || !inputsEl || !countEl) return;

      listEl.innerHTML = '';
      inputsEl.innerHTML = '';
      countEl.textContent = `${selectedAssignees.size} selected`;

      if (selectedAssignees.size === 0) {
        listEl.innerHTML = `<p id="noAssigneePlaceholder" class="text-[11px] text-slate-400 italic">No personnel assigned yet. Search and select one or more staff members above.</p>`;
        return;
      }

      selectedAssignees.forEach((person) => {
        // Removable Chip
        const chip = document.createElement('span');
        chip.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-50 text-[#0B2A5B] border border-blue-200';
        chip.innerHTML = `
          <span class="w-1.5 h-1.5 rounded-full bg-[#0041A5]"></span>
          <span>${person.name}</span>
          ${person.division ? `<span class="text-[10px] text-[#0041A5] font-bold">(${person.division})</span>` : ''}
          <button type="button" onclick="removeAssignee('${person.id}')" class="ml-1 text-slate-400 hover:text-rose-600 transition cursor-pointer" title="Remove ${person.name}">
            <i data-lucide="x" class="w-3 h-3"></i>
          </button>
        `;
        listEl.appendChild(chip);

        // Hidden Input aligned with `task_assignments.user_id`
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'user_id[]';
        input.value = person.id;
        inputsEl.appendChild(input);
      });

      if (window.lucide) lucide.createIcons();
    }

    // Require at least one assignee before submitting Create Task form
    document.getElementById('createTaskForm')?.addEventListener('submit', function (e) {
      if (selectedAssignees.size === 0) {
        e.preventDefault();
        openPersonnelDropdown();
        document.getElementById('personnel_search_input')?.focus();
        alert('Please assign at least one active personnel member to this task.');
      }
    });

    // =========================================================================
    // 3. LIVE CLIENT-SIDE FILTERING & TABLE ROW ACTION DROPDOWNS
    // =========================================================================
    function filterTaskRowsClientSide() {
      const searchVal = (document.getElementById('filter_search')?.value || '').toLowerCase().trim();
      const priorityVal = (document.getElementById('filter_priority')?.value || '').toLowerCase().trim();
      const statusVal = (document.getElementById('filter_status')?.value || '').toLowerCase().trim();
      const dueDateVal = (document.getElementById('filter_due_date')?.value || '').trim();

      const rows = document.querySelectorAll('#taskRecordsBody .task-row');
      if (!rows.length) return;

      let visibleCount = 0;

      rows.forEach((row) => {
        const title = row.getAttribute('data-title') || '';
        const desc = row.getAttribute('data-description') || '';
        const priority = row.getAttribute('data-priority') || '';
        const status = row.getAttribute('data-status') || '';
        const dueDate = row.getAttribute('data-due-date') || '';

        const matchSearch = !searchVal || title.includes(searchVal) || desc.includes(searchVal);
        const matchPriority = !priorityVal || priority === priorityVal;
        const matchStatus = !statusVal || status === statusVal;
        const matchDueDate = !dueDateVal || dueDate === dueDateVal;

        if (matchSearch && matchPriority && matchStatus && matchDueDate) {
          row.classList.remove('hidden');
          visibleCount++;
        } else {
          row.classList.add('hidden');
        }
      });

      const emptyRow = document.getElementById('clientFilterEmptyRow');
      if (emptyRow) {
        emptyRow.classList.toggle('hidden', visibleCount > 0);
      }

      const counterEl = document.getElementById('visibleTaskCounter');
      if (counterEl) {
        counterEl.textContent = `${visibleCount} ${visibleCount === 1 ? 'record' : 'records'}`;
      }
    }

    function resetClientFilters(event) {
      // If using static sample data without backend filtering, reset smoothly in-place
      if (window.location.search === '') {
        event.preventDefault();
        document.getElementById('taskFilterForm')?.reset();
        filterTaskRowsClientSide();
      }
    }

    function toggleRowActionMenu(btnEl) {
      const wrapper = btnEl.closest('.task-action-wrapper');
      const menu = wrapper?.querySelector('.task-action-menu');
      if (!menu) return;

      const isCurrentlyHidden = menu.classList.contains('hidden');

      // Close all other open action menus first
      document.querySelectorAll('.task-action-menu').forEach((m) => m.classList.add('hidden'));

      if (isCurrentlyHidden) {
        menu.classList.remove('hidden');
      }
    }

    function handlePlaceholderAction(event, message) {
      const href = event.currentTarget.getAttribute('href') || '';
      if (href.startsWith('#') || event.currentTarget.tagName === 'BUTTON') {
        event.preventDefault();
        document.querySelectorAll('.task-action-menu').forEach((m) => m.classList.add('hidden'));
        alert(message);
      }
    }

    function showExportNotice() {
      alert('Export Reports: CSV/PDF task registry export module is queued for backend integration.');
    }

    // =========================================================================
    // 4. GLOBAL CLICK-OUTSIDE & ESCAPE KEY HANDLERS
    // =========================================================================
    document.addEventListener('click', function (event) {
      const personnelWrapper = document.getElementById('personnelDropdownWrapper');
      if (personnelWrapper && !personnelWrapper.contains(event.target)) {
        closePersonnelDropdown();
      }

      if (!event.target.closest('.task-action-wrapper')) {
        document.querySelectorAll('.task-action-menu').forEach((m) => m.classList.add('hidden'));
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        const dropdownMenu = document.getElementById('personnelDropdownMenu');
        if (dropdownMenu && !dropdownMenu.classList.contains('hidden')) {
          closePersonnelDropdown();
          return;
        }
        document.querySelectorAll('.task-action-menu').forEach((m) => m.classList.add('hidden'));
        closeCreateTaskModal();
      }
    });

    // Re-open Create Task Modal if Laravel validation errors occur
    @if ($errors->hasAny(['task_title', 'description', 'priority_id', 'start_date', 'due_date', 'user_id', 'user_id.*']))
      document.addEventListener('DOMContentLoaded', openCreateTaskModal);
    @endif
  </script>
@endpush