
@extends('layouts.main')

@section('title', 'Regional Director Dashboard')

@section('content')

<section class="space-y-6">

    <!-- ==================== REGIONAL DIRECTOR HERO ==================== -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0B2A5B] via-[#072357] to-[#0041A5] p-6 sm:p-8 text-white shadow-md">

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">

            <div class="space-y-3 max-w-2xl">

                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/10 border border-amber-400/30 text-amber-400 text-xs font-medium">
                    <i data-lucide="landmark" class="w-3.5 h-3.5"></i>
                    <span>Office of the Regional Director • Executive Workspace</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                    Regional Office Management Dashboard
                </h1>

                <p class="text-xs sm:text-sm text-blue-100/90 leading-relaxed">
                    Monitor regional office operations, review pending requests, approve official activities, and track division performance across TESDA NIR.
                </p>

            </div>

            <!-- Hero Actions -->
            <div class="flex flex-wrap items-center gap-3 shrink-0">

                <a
                    href="{{ route('director.approvals') }}"
                    class="px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm flex items-center space-x-2 shadow-sm transition-colors">

                    <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                    <span>Review Approvals</span>

                </a>

                <a
                    href="{{ route('director.reports') }}"
                    class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-xs sm:text-sm flex items-center space-x-2 transition-colors">

                    <i data-lucide="chart-no-axes-combined" class="w-4 h-4"></i>
                    <span>View Reports</span>

                </a>

            </div>

        </div>

    </div>


    <!-- ==================== EXECUTIVE KPI CARDS ==================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <!-- Pending Approvals -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Pending Approvals
                </p>

                <p class="text-3xl font-extrabold text-amber-600 mt-1.5">
                    8
                </p>

                <p class="text-xs font-semibold text-slate-500 mt-1.5">
                    Awaiting Director Review
                </p>
            </div>

            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="clipboard-list" class="w-6 h-6"></i>
            </div>

        </div>


        <!-- Active Office Tasks -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Active Office Tasks
                </p>

                <p class="text-3xl font-extrabold text-[#0041A5] mt-1.5">
                    24
                </p>

                <p class="text-xs font-semibold text-slate-500 mt-1.5">
                    Across all divisions
                </p>
            </div>

            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#0041A5] flex items-center justify-center shrink-0">
                <i data-lucide="list-checks" class="w-6 h-6"></i>
            </div>

        </div>


        <!-- Completed Tasks -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Completed Tasks
                </p>

                <p class="text-3xl font-extrabold text-emerald-600 mt-1.5">
                    36
                </p>

                <p class="text-xs font-semibold text-slate-500 mt-1.5">
                    Current reporting period
                </p>
            </div>

            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle" class="w-6 h-6"></i>
            </div>

        </div>


        <!-- Scheduled Events -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Scheduled Events
                </p>

                <p class="text-3xl font-extrabold text-violet-600 mt-1.5">
                    12
                </p>

                <p class="text-xs font-semibold text-slate-500 mt-1.5">
                    Approved office activities
                </p>
            </div>

            <div class="w-12 h-12 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center shrink-0">
                <i data-lucide="calendar-days" class="w-6 h-6"></i>
            </div>

        </div>

    </div>


    <!-- ==================== APPROVALS AND DIVISION PERFORMANCE ==================== -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">


        <!-- ==================== PENDING APPROVAL QUEUE ==================== -->
        <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">

                <div>
                    <h3 class="font-bold text-sm text-[#0B2A5B]">
                        Pending Approval Requests
                    </h3>

                    <p class="text-[11px] text-slate-400 mt-0.5">
                        Requests requiring Regional Director action
                    </p>
                </div>

                <a
                    href="{{ route('director.approvals') }}"
                    class="text-xs font-semibold text-[#0041A5] hover:underline whitespace-nowrap">

                    View All →
                </a>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-left text-xs">

                    <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">

                        <tr>
                            <th class="px-4 py-3 font-semibold">Request Details</th>
                            <th class="px-4 py-3 font-semibold">Division</th>
                            <th class="px-4 py-3 font-semibold">Submitted By</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        <!-- Request 1 -->
                        <tr class="hover:bg-slate-50">

                            <td class="px-4 py-3">

                                <p class="font-semibold text-slate-800">
                                    NIR Regional Management Committee Meeting
                                </p>

                                <p class="text-[10px] text-slate-400 mt-1">
                                    November 16, 2026
                                </p>

                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                ORD
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                Maria Santos
                            </td>

                            <td class="px-4 py-3">

                                <span class="px-2 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">
                                    Pending
                                </span>

                            </td>

                        </tr>


                        <!-- Request 2 -->
                        <tr class="hover:bg-slate-50">

                            <td class="px-4 py-3">

                                <p class="font-semibold text-slate-800">
                                    ROD Monthly Operations Alignment
                                </p>

                                <p class="text-[10px] text-slate-400 mt-1">
                                    November 21, 2026
                                </p>

                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                ROD
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                Juan Dela Cruz
                            </td>

                            <td class="px-4 py-3">

                                <span class="px-2 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">
                                    Pending
                                </span>

                            </td>

                        </tr>


                        <!-- Request 3 -->
                        <tr class="hover:bg-slate-50">

                            <td class="px-4 py-3">

                                <p class="font-semibold text-slate-800">
                                    Regional Staff Development Training
                                </p>

                                <p class="text-[10px] text-slate-400 mt-1">
                                    November 27, 2026
                                </p>

                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                FASD
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                Carlo Navarro
                            </td>

                            <td class="px-4 py-3">

                                <span class="px-2 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">
                                    Pending
                                </span>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>


            <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between">

                <p class="text-[10px] text-slate-500">
                    Showing 3 sample requests
                </p>

                <a
                    href="{{ route('director.approvals') }}"
                    class="text-[11px] font-bold text-[#0041A5] hover:underline">

                    Open Approval Queue
                </a>

            </div>

        </div>


        <!-- ==================== DIVISION PERFORMANCE ==================== -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-5">

            <div class="flex items-center justify-between">

                <div>
                    <h3 class="font-bold text-sm text-[#0B2A5B]">
                        Division Performance
                    </h3>

                    <p class="text-[11px] text-slate-400 mt-0.5">
                        Task completion overview
                    </p>
                </div>

                <i data-lucide="chart-no-axes-combined" class="w-5 h-5 text-[#0041A5]"></i>

            </div>


            <!-- ORD -->
            <div class="space-y-2">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-xs font-bold text-slate-700">
                            ORD
                        </p>

                        <p class="text-[10px] text-slate-400">
                            Office of the Regional Director
                        </p>
                    </div>

                    <span class="text-xs font-extrabold text-[#0041A5]">
                        90%
                    </span>

                </div>

                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">

                    <div class="h-full bg-[#0041A5] rounded-full" style="width: 90%"></div>

                </div>

            </div>


            <!-- ROD -->
            <div class="space-y-2">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-xs font-bold text-slate-700">
                            ROD
                        </p>

                        <p class="text-[10px] text-slate-400">
                            Regional Operations Division
                        </p>
                    </div>

                    <span class="text-xs font-extrabold text-emerald-600">
                        82%
                    </span>

                </div>

                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">

                    <div class="h-full bg-emerald-500 rounded-full" style="width: 82%"></div>

                </div>

            </div>


            <!-- FASD -->
            <div class="space-y-2">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-xs font-bold text-slate-700">
                            FASD
                        </p>

                        <p class="text-[10px] text-slate-400">
                            Finance and Administrative Services Division
                        </p>
                    </div>

                    <span class="text-xs font-extrabold text-amber-600">
                        75%
                    </span>

                </div>

                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">

                    <div class="h-full bg-amber-500 rounded-full" style="width: 75%"></div>

                </div>

            </div>


            <div class="pt-4 border-t border-slate-100">

                <a
                    href="{{ route('director.reports') }}"
                    class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#0041A5] text-xs font-bold transition-colors">

                    <i data-lucide="chart-column-increasing" class="w-4 h-4"></i>
                    View Division Reports

                </a>

            </div>

        </div>

    </div>


    <!-- ==================== UPCOMING SCHEDULE AND QUICK ACCESS ==================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">


        <!-- ==================== UPCOMING OFFICE SCHEDULE ==================== -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">

                <div>
                    <h3 class="font-bold text-sm text-[#0B2A5B]">
                        Upcoming Office Schedule
                    </h3>

                    <p class="text-[11px] text-slate-400 mt-0.5">
                        Approved regional office activities
                    </p>
                </div>

                <a
                    href="{{ route('director.calendar') }}"
                    class="text-xs font-semibold text-[#0041A5] hover:underline">

                    Full Calendar →
                </a>

            </div>


            <div class="p-5 space-y-4">


                <!-- Schedule 1 -->
                <div class="flex gap-4 items-start">

                    <div class="w-14 shrink-0 rounded-xl bg-blue-50 border border-blue-100 p-2 text-center">

                        <p class="text-[10px] font-bold text-[#0041A5] uppercase">
                            Nov
                        </p>

                        <p class="text-xl font-extrabold text-[#0B2A5B]">
                            16
                        </p>

                    </div>


                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <h4 class="text-xs font-bold text-slate-800">
                                NIR Regional Management Committee Meeting
                            </h4>

                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[9px] font-bold">
                                Approved
                            </span>

                        </div>

                        <div class="flex flex-wrap gap-x-4 gap-y-1 mt-2 text-[10px] text-slate-500">

                            <span class="flex items-center gap-1">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                9:00 AM – 12:00 PM
                            </span>

                            <span class="flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-3 h-3"></i>
                                Executive Conference Room
                            </span>

                        </div>

                        <p class="text-[10px] text-slate-400 mt-1">
                            Organized by ORD
                        </p>

                    </div>

                </div>


                <div class="border-t border-slate-100"></div>


                <!-- Schedule 2 -->
                <div class="flex gap-4 items-start">

                    <div class="w-14 shrink-0 rounded-xl bg-blue-50 border border-blue-100 p-2 text-center">

                        <p class="text-[10px] font-bold text-[#0041A5] uppercase">
                            Nov
                        </p>

                        <p class="text-xl font-extrabold text-[#0B2A5B]">
                            21
                        </p>

                    </div>


                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <h4 class="text-xs font-bold text-slate-800">
                                ROD Monthly Operations Alignment
                            </h4>

                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[9px] font-bold">
                                Approved
                            </span>

                        </div>

                        <div class="flex flex-wrap gap-x-4 gap-y-1 mt-2 text-[10px] text-slate-500">

                            <span class="flex items-center gap-1">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                8:30 AM – 11:30 AM
                            </span>

                            <span class="flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-3 h-3"></i>
                                Regional Office Hall
                            </span>

                        </div>

                        <p class="text-[10px] text-slate-400 mt-1">
                            Organized by ROD
                        </p>

                    </div>

                </div>


                <div class="border-t border-slate-100"></div>


                <!-- Schedule 3 -->
                <div class="flex gap-4 items-start">

                    <div class="w-14 shrink-0 rounded-xl bg-blue-50 border border-blue-100 p-2 text-center">

                        <p class="text-[10px] font-bold text-[#0041A5] uppercase">
                            Nov
                        </p>

                        <p class="text-xl font-extrabold text-[#0B2A5B]">
                            27
                        </p>

                    </div>


                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <h4 class="text-xs font-bold text-slate-800">
                                Regional Staff Development Training
                            </h4>

                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[9px] font-bold">
                                Approved
                            </span>

                        </div>

                        <div class="flex flex-wrap gap-x-4 gap-y-1 mt-2 text-[10px] text-slate-500">

                            <span class="flex items-center gap-1">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                8:00 AM – 4:00 PM
                            </span>

                            <span class="flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-3 h-3"></i>
                                Regional Office Training Room
                            </span>

                        </div>

                        <p class="text-[10px] text-slate-400 mt-1">
                            Organized by FASD
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- ==================== DIRECTOR QUICK ACCESS ==================== -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">

            <h3 class="font-bold text-sm text-[#0B2A5B] mb-1">
                Executive Quick Access
            </h3>

            <p class="text-[11px] text-slate-400 mb-4">
                Frequently used management functions
            </p>


            <div class="space-y-2">


                <!-- Approval Queue -->
                <a
                    href="{{ route('director.approvals') }}"
                    class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 hover:border-blue-200 hover:bg-blue-50/60 transition-colors group">

                    <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-amber-100">

                        <i data-lucide="clipboard-check" class="w-5 h-5"></i>

                    </div>

                    <div class="flex-1">

                        <p class="text-xs font-bold text-slate-800">
                            Approval Queue
                        </p>

                        <p class="text-[10px] text-slate-400 mt-0.5">
                            Review and approve requests
                        </p>

                    </div>

                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300"></i>

                </a>


                <!-- Task Monitoring -->
                <a
                    href="{{ route('director.tasks') }}"
                    class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 hover:border-blue-200 hover:bg-blue-50/60 transition-colors group">

                    <div class="w-10 h-10 rounded-lg bg-blue-50 text-[#0041A5] flex items-center justify-center group-hover:bg-blue-100">

                        <i data-lucide="list-todo" class="w-5 h-5"></i>

                    </div>

                    <div class="flex-1">

                        <p class="text-xs font-bold text-slate-800">
                            Task Monitoring
                        </p>

                        <p class="text-[10px] text-slate-400 mt-0.5">
                            Monitor office task progress
                        </p>

                    </div>

                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300"></i>

                </a>


                <!-- Division Reports -->
                <a
                    href="{{ route('director.reports') }}"
                    class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 hover:border-blue-200 hover:bg-blue-50/60 transition-colors group">

                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-100">

                        <i data-lucide="chart-column-increasing" class="w-5 h-5"></i>

                    </div>

                    <div class="flex-1">

                        <p class="text-xs font-bold text-slate-800">
                            Division Reports
                        </p>

                        <p class="text-[10px] text-slate-400 mt-0.5">
                            View division accomplishments
                        </p>

                    </div>

                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300"></i>

                </a>


                <!-- Office Calendar -->
                <a
                    href="{{ route('director.calendar') }}"
                    class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 hover:border-blue-200 hover:bg-blue-50/60 transition-colors group">

                    <div class="w-10 h-10 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center group-hover:bg-violet-100">

                        <i data-lucide="calendar-days" class="w-5 h-5"></i>

                    </div>

                    <div class="flex-1">

                        <p class="text-xs font-bold text-slate-800">
                            Office Calendar
                        </p>

                        <p class="text-[10px] text-slate-400 mt-0.5">
                            View approved office activities
                        </p>

                    </div>

                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300"></i>

                </a>

            </div>

        </div>

    </div>


    <!-- ==================== PROTOTYPE DATA NOTE ==================== -->
    <div class="flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50/60 px-4 py-3">

        <i data-lucide="info" class="w-4 h-4 text-[#0041A5] mt-0.5 shrink-0"></i>

        <p class="text-[11px] text-slate-600 leading-relaxed">
            <span class="font-bold text-[#0B2A5B]">Demonstration data:</span>
            The figures, approval requests, and division performance indicators shown on this dashboard are sample records for the TESDA NIR Task Management System proposal. They are not live operational records.
        </p>

    </div>

</section>

@endsection
