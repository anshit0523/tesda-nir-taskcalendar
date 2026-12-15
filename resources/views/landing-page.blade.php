<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Office Calendar Management | TESDA Negros Island Region</title>

    <!-- Frutiger Font Family Fallback & CDN -->
    <link href="https://fonts.cdnfonts.com/css/frutiger" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Custom Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Frutiger', 'Plus Jakarta Sans', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'],
                    },
                    colors: {
                        tesda: {
                            primary: '#0041A5',
                            navy: '#0B2A5B',
                            dark: '#071D40',
                            gold: '#F59E0B',
                            goldHover: '#D97706',
                            bg: '#F5F7FA',
                            muted: '#64748B',
                        }
                    },
                    boxShadow: {
                        'subtle': '0 1px 3px 0 rgba(7, 29, 64, 0.06), 0 1px 2px -1px rgba(7, 29, 64, 0.04)',
                        'panel': '0 4px 20px -2px rgba(7, 29, 64, 0.08)',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #F5F7FA;
            color: #071D40;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Subtle architectural grid pattern for hero */
        .bg-grid-pattern {
            background-size: 40px 40px;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
        }

        /* Custom scrollbar for clean enterprise look */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #F5F7FA;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }
    </style>
</head>
<body class="font-sans antialiased selection:bg-tesda-primary selection:text-white">

    <!-- A. Navigation Bar -->
    <header id="navbar" class="sticky top-0 z-50 w-full bg-tesda-navy text-white border-b border-white/10 transition-shadow duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                <!-- Brand & Logo -->
                <a href="#home" class="flex items-center gap-3.5 group">
                    <!-- Official Institutional Emblem SVG -->
                    <div class="w-10 h-10 rounded bg-white flex items-center justify-center shrink-0 border border-tesda-gold/40 shadow-sm">
                        <svg class="w-7 h-7" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="TESDA NIR Emblem">
                            <circle cx="20" cy="20" r="17" stroke="#0041A5" stroke-width="2.5"/>
                            <circle cx="20" cy="20" r="12" stroke="#F59E0B" stroke-width="1.5"/>
                            <path d="M12 15H28M20 15V28" stroke="#0041A5" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="20" cy="11" r="2" fill="#F59E0B"/>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-base md:text-lg tracking-tight text-white leading-none">TESDA NIR</span>
                            <span class="hidden sm:inline-block px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider bg-tesda-primary text-white rounded border border-white/15">Internal</span>
                        </div>
                        <span class="text-xs text-slate-300 font-medium mt-1">Office Calendar Management</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#home" class="nav-link text-sm font-medium text-white hover:text-tesda-gold transition-colors">Home</a>
                    <a href="#calendar-preview" class="nav-link text-sm font-medium text-slate-200 hover:text-tesda-gold transition-colors">Office Calendar</a>
                    <a href="#upcoming-events" class="nav-link text-sm font-medium text-slate-200 hover:text-tesda-gold transition-colors">Events</a>
                    <a href="#about-system" class="nav-link text-sm font-medium text-slate-200 hover:text-tesda-gold transition-colors">About the System</a>
                </nav>

                <!-- Action Button & Mobile Toggle -->
                <div class="flex items-center gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-tesda-dark bg-tesda-gold hover:bg-tesda-goldHover rounded transition-colors shadow-sm">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                <span>Workspace</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-tesda-dark bg-tesda-gold hover:bg-tesda-goldHover rounded transition-colors shadow-sm">
                                <i data-lucide="log-in" class="w-4 h-4"></i>
                                <span>Personnel Login</span>
                            </a>
                        @endauth
                    @else
                        <a href="#login-portal" onclick="openLoginModal(event)" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-tesda-dark bg-tesda-gold hover:bg-tesda-goldHover rounded transition-colors shadow-sm">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                            <span>Personnel Login</span>
                        </a>
                    @endif

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" type="button" class="md:hidden inline-flex items-center justify-center p-2 rounded text-slate-200 hover:text-white hover:bg-white/10 focus:outline-none" aria-label="Open menu">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="mobile-menu" class="hidden md:hidden bg-tesda-dark border-t border-white/10">
            <div class="px-4 pt-3 pb-4 space-y-1">
                <a href="#home" class="mobile-nav-link block px-3 py-2.5 rounded text-sm font-medium text-white hover:bg-white/5">Home</a>
                <a href="#calendar-preview" class="mobile-nav-link block px-3 py-2.5 rounded text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white">Office Calendar</a>
                <a href="#upcoming-events" class="mobile-nav-link block px-3 py-2.5 rounded text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white">Events</a>
                <a href="#about-system" class="mobile-nav-link block px-3 py-2.5 rounded text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white">About the System</a>
            </div>
        </div>
    </header>

    <!-- B. Hero Section -->
    <section id="home" class="relative bg-tesda-dark text-white overflow-hidden border-b border-slate-200">
        <!-- Subtle Abstract Geometric Background -->
        <div class="absolute inset-0 bg-grid-pattern pointer-events-none"></div>
        <div class="absolute top-0 right-0 w-1/2 h-full bg-tesda-navy/60 skew-x-[-12deg] translate-x-24 pointer-events-none border-l border-white/5"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-tesda-primary/20 blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                
                <!-- Left Column: Institutional Messaging -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded bg-white/10 border border-white/15 text-xs font-medium text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-tesda-gold"></span>
                        <span>TESDA Negros Island Region • Regional Office</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold tracking-tight text-white leading-[1.15]">
                        One Office. One Calendar. <span class="text-tesda-gold">Better Coordination.</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-xl">
                        A centralized scheduling platform designed to streamline office activities, improve coordination, and keep TESDA NIR personnel informed and connected.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        <a href="#calendar-preview" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-semibold text-tesda-dark bg-tesda-gold hover:bg-tesda-goldHover rounded transition-colors shadow-sm">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                            <span>View Office Calendar</span>
                        </a>
                        <a href="#login-portal" onclick="openLoginModal(event)" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-tesda-primary hover:bg-blue-700 border border-white/15 rounded transition-colors">
                            <span>Access System</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>

                    <!-- Division Metadata Strip -->
                    <div class="pt-6 border-t border-white/10 grid grid-cols-3 gap-4 max-w-md">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-400">Divisions</p>
                            <p class="text-sm font-semibold text-white mt-0.5">ORD • ROD • FASD</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-400">Access Level</p>
                            <p class="text-sm font-semibold text-white mt-0.5">Authorized Staff</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-400">Sync Status</p>
                            <p class="text-sm font-semibold text-emerald-400 mt-0.5 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Live Schedule
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Modern Calendar Dashboard Preview -->
                <div class="lg:col-span-6">
                    <div class="bg-white rounded-md shadow-panel border border-slate-200/80 overflow-hidden text-tesda-dark">
                        <!-- Top Window Header -->
                        <div class="bg-slate-50 px-4 py-3 border-b border-slate-200 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>
                                <span class="ml-2 text-xs font-semibold text-tesda-navy">NIR Regional Schedule Overview</span>
                            </div>
                            <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-blue-50 text-tesda-primary border border-blue-200">
                                Official Master View
                            </span>
                        </div>

                        <!-- Mini Dashboard Body -->
                        <div class="p-5 space-y-4">
                            <!-- Summary Bar -->
                            <div class="grid grid-cols-3 gap-3">
                                <div class="p-3 rounded bg-tesda-bg border border-slate-200/80">
                                    <span class="text-[11px] font-medium text-tesda-muted block">This Week</span>
                                    <span class="text-lg font-bold text-tesda-navy mt-0.5 block">12 Activities</span>
                                </div>
                                <div class="p-3 rounded bg-tesda-bg border border-slate-200/80">
                                    <span class="text-[11px] font-medium text-tesda-muted block">Pending Review</span>
                                    <span class="text-lg font-bold text-tesda-primary mt-0.5 block">3 Requests</span>
                                </div>
                                <div class="p-3 rounded bg-tesda-bg border border-slate-200/80">
                                    <span class="text-[11px] font-medium text-tesda-muted block">Conference Room</span>
                                    <span class="text-lg font-bold text-emerald-700 mt-0.5 block">Available</span>
                                </div>
                            </div>

                            <!-- Mini Schedule Feed -->
                            <div class="border border-slate-200 rounded divide-y divide-slate-100">
                                <div class="px-3.5 py-2.5 bg-slate-50/70 flex items-center justify-between">
                                    <span class="text-xs font-semibold text-tesda-navy">Today's Approved Agenda</span>
                                    <span class="text-[11px] text-tesda-muted" id="hero-today-date">Regional Office</span>
                                </div>

                                <div class="p-3.5 flex items-start justify-between gap-3 hover:bg-slate-50/80 transition-colors">
                                    <div class="flex items-start gap-3">
                                        <div class="w-1 h-10 rounded-full bg-tesda-primary shrink-0 mt-0.5"></div>
                                        <div>
                                            <p class="text-xs font-semibold text-tesda-dark">Regional Management Committee Meeting</p>
                                            <p class="text-[11px] text-tesda-muted mt-0.5">09:00 AM – 11:30 AM • NIR Conference Hall</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-blue-50 text-tesda-primary border border-blue-200 shrink-0">ORD</span>
                                </div>

                                <div class="p-3.5 flex items-start justify-between gap-3 hover:bg-slate-50/80 transition-colors">
                                    <div class="flex items-start gap-3">
                                        <div class="w-1 h-10 rounded-full bg-tesda-gold shrink-0 mt-0.5"></div>
                                        <div>
                                            <p class="text-xs font-semibold text-tesda-dark">TVET Program Registration & UTPRAS Audit</p>
                                            <p class="text-[11px] text-tesda-muted mt-0.5">01:30 PM – 04:00 PM • ROD Operations Room</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-amber-50 text-amber-800 border border-amber-200 shrink-0">ROD</span>
                                </div>

                                <div class="p-3.5 flex items-start justify-between gap-3 hover:bg-slate-50/80 transition-colors">
                                    <div class="flex items-start gap-3">
                                        <div class="w-1 h-10 rounded-full bg-emerald-600 shrink-0 mt-0.5"></div>
                                        <div>
                                            <p class="text-xs font-semibold text-tesda-dark">Q4 Budget Utilization & Procurement Briefing</p>
                                            <p class="text-[11px] text-tesda-muted mt-0.5">04:00 PM – 05:00 PM • FASD Briefing Area</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0">FASD</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- C. System Highlights -->
    <section class="py-16 lg:py-20 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-wider text-tesda-primary">Core Capabilities</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-tesda-dark mt-1.5 tracking-tight">
                    Structured Coordination Across Every Division
                </h2>
                <p class="text-sm sm:text-base text-tesda-muted mt-2">
                    Built specifically to support daily administrative operations, facility allocation, and inter-division alignment at TESDA Negros Island Region.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-8">
                <!-- Item 1 -->
                <div class="flex items-start gap-4 p-5 rounded border border-slate-200/90 bg-tesda-bg/40 hover:bg-white hover:border-tesda-primary/40 transition-colors">
                    <div class="w-10 h-10 rounded bg-tesda-primary/10 text-tesda-primary flex items-center justify-center shrink-0">
                        <i data-lucide="calendar-days" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-tesda-dark">Centralized Office Calendar</h3>
                        <p class="text-sm text-tesda-muted mt-1 leading-relaxed">
                            View all approved office activities, official missions, and regional schedules in one authoritative location.
                        </p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="flex items-start gap-4 p-5 rounded border border-slate-200/90 bg-tesda-bg/40 hover:bg-white hover:border-tesda-primary/40 transition-colors">
                    <div class="w-10 h-10 rounded bg-tesda-primary/10 text-tesda-primary flex items-center justify-center shrink-0">
                        <i data-lucide="calendar-plus" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-tesda-dark">Event Management</h3>
                        <p class="text-sm text-tesda-muted mt-1 leading-relaxed">
                            Organize, submit, and monitor office event requests complete with venue, time, and participant details.
                        </p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="flex items-start gap-4 p-5 rounded border border-slate-200/90 bg-tesda-bg/40 hover:bg-white hover:border-tesda-primary/40 transition-colors">
                    <div class="w-10 h-10 rounded bg-tesda-primary/10 text-tesda-primary flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-tesda-dark">Approval Workflow</h3>
                        <p class="text-sm text-tesda-muted mt-1 leading-relaxed">
                            Streamline event review and administrative clearance processes to prevent overlapping commitments.
                        </p>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="flex items-start gap-4 p-5 rounded border border-slate-200/90 bg-tesda-bg/40 hover:bg-white hover:border-tesda-primary/40 transition-colors">
                    <div class="w-10 h-10 rounded bg-tesda-primary/10 text-tesda-primary flex items-center justify-center shrink-0">
                        <i data-lucide="network" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-tesda-dark">Division Coordination</h3>
                        <p class="text-sm text-tesda-muted mt-1 leading-relaxed">
                            Improve scheduling transparency and resource synchronization across ORD, ROD, and FASD.
                        </p>
                    </div>
                </div>

                <!-- Item 5 -->
                <div class="flex items-start gap-4 p-5 rounded border border-slate-200/90 bg-tesda-bg/40 hover:bg-white hover:border-tesda-primary/40 transition-colors">
                    <div class="w-10 h-10 rounded bg-tesda-primary/10 text-tesda-primary flex items-center justify-center shrink-0">
                        <i data-lucide="bell-ring" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-tesda-dark">Upcoming Activities</h3>
                        <p class="text-sm text-tesda-muted mt-1 leading-relaxed">
                            Stay informed about management meetings, personnel seminars, technical training, and regional events.
                        </p>
                    </div>
                </div>

                <!-- Item 6 -->
                <div class="flex items-start gap-4 p-5 rounded border border-slate-200/90 bg-tesda-bg/40 hover:bg-white hover:border-tesda-primary/40 transition-colors">
                    <div class="w-10 h-10 rounded bg-tesda-primary/10 text-tesda-primary flex items-center justify-center shrink-0">
                        <i data-lucide="clock" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-tesda-dark">Schedule Monitoring</h3>
                        <p class="text-sm text-tesda-muted mt-1 leading-relaxed">
                            Keep track of critical reporting deadlines, venue reservations, and official regional commitments.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- D. Interactive Calendar Preview Section -->
    <section id="calendar-preview" class="py-16 lg:py-20 bg-tesda-bg border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-tesda-primary">Interactive Schedule Workspace</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-tesda-dark mt-1 tracking-tight">
                        Regional Office Calendar Preview
                    </h2>
                    <p class="text-sm text-tesda-muted mt-1">
                        Filter schedules by division or select any event to inspect administrative details.
                    </p>
                </div>

                <!-- Division Filter Controls -->
                <div class="flex flex-wrap items-center gap-2" id="division-filters">
                    <button data-division="ALL" class="filter-btn active px-3.5 py-1.5 text-xs font-semibold rounded bg-tesda-navy text-white border border-tesda-navy transition-colors">
                        All Divisions
                    </button>
                    <button data-division="ORD" class="filter-btn px-3.5 py-1.5 text-xs font-semibold rounded bg-white text-tesda-dark hover:bg-slate-100 border border-slate-300 transition-colors flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-tesda-primary"></span> ORD
                    </button>
                    <button data-division="ROD" class="filter-btn px-3.5 py-1.5 text-xs font-semibold rounded bg-white text-tesda-dark hover:bg-slate-100 border border-slate-300 transition-colors flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-tesda-gold"></span> ROD
                    </button>
                    <button data-division="FASD" class="filter-btn px-3.5 py-1.5 text-xs font-semibold rounded bg-white text-tesda-dark hover:bg-slate-100 border border-slate-300 transition-colors flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span> FASD
                    </button>
                </div>
            </div>

            <!-- Main Calendar Application Shell -->
            <div class="bg-white rounded-md shadow-panel border border-slate-200 overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    
                    <!-- Left / Main Monthly Grid (8 Cols) -->
                    <div class="lg:col-span-8 border-b lg:border-b-0 lg:border-r border-slate-200 flex flex-col">
                        <!-- Calendar Toolbar -->
                        <div class="px-5 py-4 bg-white border-b border-slate-200 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <h3 id="calendar-month-year" class="text-lg font-bold text-tesda-dark min-w-[170px]">
                                    November 2026
                                </h3>
                                <div class="inline-flex rounded border border-slate-300 bg-white overflow-hidden">
                                    <button id="prev-month-btn" type="button" class="p-1.5 text-slate-600 hover:bg-slate-100 hover:text-tesda-dark border-r border-slate-300 transition-colors" title="Previous Month">
                                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                    </button>
                                    <button id="today-btn" type="button" class="px-3 py-1 text-xs font-semibold text-tesda-dark hover:bg-slate-100 transition-colors">
                                        Today
                                    </button>
                                    <button id="next-month-btn" type="button" class="p-1.5 text-slate-600 hover:bg-slate-100 hover:text-tesda-dark border-l border-slate-300 transition-colors" title="Next Month">
                                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Legend -->
                            <div class="flex items-center gap-4 text-xs text-tesda-muted">
                                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-tesda-primary"></span> Management / ORD</span>
                                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-tesda-gold"></span> Operations / ROD</span>
                                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-emerald-600"></span> Admin / FASD</span>
                            </div>
                        </div>

                        <!-- Days of Week Header -->
                        <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200 text-center py-2.5">
                            <div class="text-xs font-semibold text-tesda-muted uppercase tracking-wider">Sun</div>
                            <div class="text-xs font-semibold text-tesda-muted uppercase tracking-wider">Mon</div>
                            <div class="text-xs font-semibold text-tesda-muted uppercase tracking-wider">Tue</div>
                            <div class="text-xs font-semibold text-tesda-muted uppercase tracking-wider">Wed</div>
                            <div class="text-xs font-semibold text-tesda-muted uppercase tracking-wider">Thu</div>
                            <div class="text-xs font-semibold text-tesda-muted uppercase tracking-wider">Fri</div>
                            <div class="text-xs font-semibold text-tesda-muted uppercase tracking-wider">Sat</div>
                        </div>

                        <!-- Calendar Grid Days -->
                        <div id="calendar-grid" class="grid grid-cols-7 auto-rows-[minmax(88px,1fr)] bg-slate-200 gap-px flex-1">
                            <!-- Populated via Vanilla JavaScript -->
                        </div>
                    </div>

                    <!-- Right Sidebar: Event Inspector & Month Highlights (4 Cols) -->
                    <div class="lg:col-span-4 bg-slate-50/60 flex flex-col justify-between">
                        <div class="p-5 space-y-5">
                            <!-- Active Event Inspector -->
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-bold uppercase tracking-wider text-tesda-navy">Selected Activity Details</span>
                                    <span id="inspector-status" class="px-2 py-0.5 text-[11px] font-semibold rounded bg-emerald-100 text-emerald-800">Approved</span>
                                </div>

                                <div id="event-inspector-card" class="bg-white p-4 rounded border border-slate-200 shadow-subtle space-y-3">
                                    <div class="flex items-center gap-2">
                                        <span id="inspector-division-badge" class="px-2 py-0.5 text-[11px] font-bold rounded bg-blue-50 text-tesda-primary border border-blue-200">ORD</span>
                                        <span id="inspector-category" class="text-xs font-medium text-tesda-muted">Executive Meeting</span>
                                    </div>
                                    <h4 id="inspector-title" class="text-base font-bold text-tesda-dark leading-snug">
                                        Regional Management Meeting
                                    </h4>
                                    <p id="inspector-desc" class="text-xs text-tesda-muted leading-relaxed">
                                        Monthly regional alignment on TVET scholarship targets, provincial office updates, and policy directives across Negros Occidental and Negros Oriental.
                                    </p>
                                    <div class="pt-2 border-t border-slate-100 space-y-2 text-xs">
                                        <div class="flex items-center gap-2.5 text-tesda-dark">
                                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-tesda-primary shrink-0"></i>
                                            <span id="inspector-date">November 16, 2026</span>
                                        </div>
                                        <div class="flex items-center gap-2.5 text-tesda-dark">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 text-tesda-primary shrink-0"></i>
                                            <span id="inspector-time">09:00 AM – 12:00 PM</span>
                                        </div>
                                        <div class="flex items-center gap-2.5 text-tesda-dark">
                                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-tesda-primary shrink-0"></i>
                                            <span id="inspector-venue">TESDA NIR Conference Room, Dumaguete City</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Filtered Sidebar Upcoming List -->
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-tesda-navy mb-2.5">
                                    Scheduled This Month
                                </h4>
                                <div id="sidebar-event-list" class="space-y-2 max-h-[260px] overflow-y-auto pr-1">
                                    <!-- Populated via JavaScript -->
                                </div>
                            </div>
                        </div>

                        <div class="p-4 bg-white border-t border-slate-200">
                            <a href="#login-portal" onclick="openLoginModal(event)" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-tesda-primary hover:bg-blue-800 rounded transition-colors">
                                <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                                <span>Submit New Schedule Request</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- E. Upcoming Office Activities -->
    <section id="upcoming-events" class="py-16 lg:py-20 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-tesda-primary">Regional Bulletin</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-tesda-dark mt-1 tracking-tight">
                        Upcoming Office Activities
                    </h2>
                    <p class="text-sm text-tesda-muted mt-1">
                        Official roster of confirmed meetings, capacity-building seminars, and regional training activities.
                    </p>
                </div>
                <a href="#calendar-preview" class="text-sm font-semibold text-tesda-primary hover:text-tesda-navy inline-flex items-center gap-1.5 transition-colors">
                    <span>Explore Full Monthly Grid</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
            </div>

            <!-- Structured Enterprise Activity Table / List -->
            <div class="bg-white border border-slate-200 rounded-md overflow-hidden shadow-subtle">
                <div class="hidden md:grid md:grid-cols-12 bg-slate-50 px-6 py-3.5 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-tesda-muted">
                    <div class="col-span-4">Activity / Event Title</div>
                    <div class="col-span-3">Date & Time</div>
                    <div class="col-span-2">Venue</div>
                    <div class="col-span-2">Division & Category</div>
                    <div class="col-span-1 text-right">Action</div>
                </div>

                <div id="upcoming-activities-list" class="divide-y divide-slate-200">
                    <!-- Rendered dynamically from realistic dataset -->
                </div>
            </div>
        </div>
    </section>

    <!-- F. About the System -->
    <section id="about-system" class="py-16 lg:py-20 bg-tesda-bg border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <span class="text-xs font-bold uppercase tracking-wider text-tesda-primary">Institutional Governance</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-tesda-dark tracking-tight">
                        A Smarter Way to Manage Office Schedules.
                    </h2>
                    <p class="text-base text-slate-700 leading-relaxed">
                        The TESDA Negros Island Region Office Calendar Management System is an internal digital platform developed to centralize office scheduling, eliminate conflicting room and personnel commitments, and strengthen administrative communication across the region.
                    </p>
                    <p class="text-sm text-tesda-muted leading-relaxed">
                        By uniting the Office of the Regional Director (ORD), Regional Operations Division (ROD), and Finance and Administrative Services Division (FASD) under a single real-time schedule, authorized personnel gain immediate visibility into official engagements, regional missions, and facility availability.
                    </p>

                    <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3">
                            <i data-lucide="shield-check" class="w-5 h-5 text-tesda-primary shrink-0 mt-0.5"></i>
                            <div>
                                <h4 class="text-sm font-bold text-tesda-dark">Role-Based Internal Access</h4>
                                <p class="text-xs text-tesda-muted mt-0.5">Restricted exclusively to verified TESDA NIR officials and staff.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="layers" class="w-5 h-5 text-tesda-primary shrink-0 mt-0.5"></i>
                            <div>
                                <h4 class="text-sm font-bold text-tesda-dark">Zero Schedule Overlap</h4>
                                <p class="text-xs text-tesda-muted mt-0.5">Automated conflict checks for conference rooms and key personnel.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Institutional Architecture Card -->
                <div class="lg:col-span-5">
                    <div class="bg-white p-6 sm:p-8 rounded-md border border-slate-200 shadow-subtle space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-tesda-primary">Organizational Scope</p>
                                <h3 class="text-lg font-bold text-tesda-dark mt-0.5">TESDA NIR Operating Units</h3>
                            </div>
                            <i data-lucide="building-2" class="w-6 h-6 text-tesda-navy"></i>
                        </div>

                        <div class="space-y-3.5">
                            <div class="p-3.5 rounded bg-tesda-bg border-l-4 border-tesda-primary">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-tesda-dark">Office of the Regional Director (ORD)</span>
                                    <span class="text-[11px] font-semibold text-tesda-primary">Executive</span>
                                </div>
                                <p class="text-xs text-tesda-muted mt-1">Regional directives, management committee sessions, and external partner engagements.</p>
                            </div>

                            <div class="p-3.5 rounded bg-tesda-bg border-l-4 border-tesda-gold">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-tesda-dark">Regional Operations Division (ROD)</span>
                                    <span class="text-[11px] font-semibold text-amber-700">Operations</span>
                                </div>
                                <p class="text-xs text-tesda-muted mt-1">TVET program registration, competency assessments, scholarship monitoring, and field audits.</p>
                            </div>

                            <div class="p-3.5 rounded bg-tesda-bg border-l-4 border-emerald-600">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-tesda-dark">Finance & Admin Services Division (FASD)</span>
                                    <span class="text-[11px] font-semibold text-emerald-700">Administration</span>
                                </div>
                                <p class="text-xs text-tesda-muted mt-1">Human resource development seminars, procurement schedules, and facility management.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- G. Call-to-Action Section -->
    <section class="bg-tesda-primary text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
                <div class="max-w-2xl space-y-2">
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
                        Stay Organized. Stay Connected.
                    </h2>
                    <p class="text-sm sm:text-base text-blue-100 leading-relaxed">
                        Access the centralized office calendar and stay updated with the activities and schedules of TESDA NIR.
                    </p>
                </div>
                <div class="shrink-0">
                    <a href="#login-portal" onclick="openLoginModal(event)" class="inline-flex items-center gap-2.5 px-6 py-3.5 text-sm font-bold text-tesda-dark bg-tesda-gold hover:bg-tesda-goldHover rounded transition-colors shadow-sm">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        <span>Access Office Calendar</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- H. Footer -->
    <footer class="bg-tesda-dark text-slate-300 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 pb-8 border-b border-white/10">
                <div class="flex items-center gap-3.5">
                    <div class="w-9 h-9 rounded bg-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="20" cy="20" r="17" stroke="#0041A5" stroke-width="2.5"/>
                            <circle cx="20" cy="20" r="12" stroke="#F59E0B" stroke-width="1.5"/>
                            <path d="M12 15H28M20 15V28" stroke="#0041A5" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="20" cy="11" r="2" fill="#F59E0B"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">TESDA Negros Island Region</p>
                        <p class="text-xs text-slate-400">Office Calendar Management System • Internal Office Management Platform</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6 text-xs text-slate-400">
                    <a href="#home" class="hover:text-white transition-colors">Home</a>
                    <a href="#calendar-preview" class="hover:text-white transition-colors">Office Calendar</a>
                    <a href="#upcoming-events" class="hover:text-white transition-colors">Events</a>
                    <a href="#about-system" class="hover:text-white transition-colors">About the System</a>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Technical Education and Skills Development Authority – Negros Island Region (TESDA NIR). All rights reserved.</p>
                <div class="flex items-center gap-3">
                    <span class="px-2 py-0.5 rounded bg-white/5 border border-white/10 text-slate-300 font-mono">Version 1.0.0</span>
                    <span>For Authorized Personnel Use Only</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Event Details Modal -->
    <div id="event-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-tesda-dark/70 backdrop-blur-[1px] p-4">
        <div class="bg-white rounded-md max-w-lg w-full border border-slate-200 shadow-panel overflow-hidden animate-fadeIn">
            <div class="px-6 py-4 bg-tesda-navy text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="calendar-days" class="w-4 h-4 text-tesda-gold"></i>
                    <span class="text-sm font-bold">Official Activity Details</span>
                </div>
                <button type="button" onclick="closeEventModal()" class="text-slate-300 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span id="modal-division" class="px-2.5 py-0.5 text-xs font-bold rounded bg-blue-50 text-tesda-primary border border-blue-200">ORD</span>
                    <span id="modal-category" class="text-xs font-medium text-tesda-muted">Regional Meeting</span>
                </div>
                <h3 id="modal-title" class="text-xl font-bold text-tesda-dark">Event Title</h3>
                <p id="modal-description" class="text-sm text-slate-600 leading-relaxed">Event description goes here.</p>
                <div class="bg-tesda-bg p-4 rounded border border-slate-200 space-y-2.5 text-sm">
                    <div class="flex items-center gap-3">
                        <i data-lucide="calendar" class="w-4 h-4 text-tesda-primary shrink-0"></i>
                        <span id="modal-date" class="font-medium text-tesda-dark">Date</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="clock" class="w-4 h-4 text-tesda-primary shrink-0"></i>
                        <span id="modal-time" class="font-medium text-tesda-dark">Time</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="map-pin" class="w-4 h-4 text-tesda-primary shrink-0"></i>
                        <span id="modal-venue" class="font-medium text-tesda-dark">Venue</span>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex justify-end">
                <button type="button" onclick="closeEventModal()" class="px-4 py-2 text-xs font-semibold text-white bg-tesda-navy hover:bg-tesda-dark rounded transition-colors">
                    Close Window
                </button>
            </div>
        </div>
    </div>

    <!-- Internal Personnel Login Modal (Fallback when route('login') is not yet wired) -->
    <div id="login-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-tesda-dark/70 backdrop-blur-[1px] p-4">
        <div class="bg-white rounded-md max-w-md w-full border border-slate-200 shadow-panel overflow-hidden">
            <div class="px-6 py-4 bg-tesda-navy text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="shield" class="w-4 h-4 text-tesda-gold"></i>
                    <span class="text-sm font-bold">TESDA NIR Personnel Sign-In</span>
                </div>
                <button type="button" onclick="closeLoginModal()" class="text-slate-300 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form action="{{ Route::has('login') ? route('login') : '#' }}" method="POST" class="p-6 space-y-4">
                @csrf
                <p class="text-xs text-tesda-muted leading-relaxed">
                    Sign in using your official <strong class="text-tesda-dark">@tesda.gov.ph</strong> credentials to manage division schedules and submit calendar requests.
                </p>
                <div>
                    <label for="email" class="block text-xs font-semibold text-tesda-dark mb-1">Official Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="juan.delacruz@tesda.gov.ph" class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded focus:outline-none focus:border-tesda-primary focus:ring-1 focus:ring-tesda-primary">
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold text-tesda-dark mb-1">Password</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••••••" class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded focus:outline-none focus:border-tesda-primary focus:ring-1 focus:ring-tesda-primary">
                </div>
                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeLoginModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-tesda-dark">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-tesda-dark bg-tesda-gold hover:bg-tesda-goldHover rounded transition-colors">
                        Sign In to Workspace
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Vanilla JavaScript for Interactive Calendar & UI -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize Lucide Icons
            lucide.createIcons();

            // Mobile Menu Toggle
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });

            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
            });

            // Realistic TESDA NIR Sample Events Dataset
            // Anchored dynamically around November 2026 (and adaptable to any navigated month)
            const sampleEvents = [
                {
                    id: 1,
                    title: 'Regional Management Meeting',
                    date: '2026-11-04',
                    time: '09:00 AM – 12:00 PM',
                    venue: 'TESDA NIR Conference Hall',
                    division: 'ORD',
                    category: 'Executive Meeting',
                    description: 'Monthly regional executive review covering provincial TVET accomplishments, regional directives, and inter-provincial coordination across Negros Occidental and Negros Oriental.'
                },
                {
                    id: 2,
                    title: 'Division Coordination Meeting',
                    date: '2026-11-10',
                    time: '01:30 PM – 03:30 PM',
                    venue: 'ROD Operations Room',
                    division: 'ROD',
                    category: 'Operations Sync',
                    description: 'Alignment session between ROD focal persons and provincial assessment centers regarding competency assessment schedules and UTPRAS compliance.'
                },
                {
                    id: 3,
                    title: 'Personnel Development Seminar',
                    date: '2026-11-16',
                    time: '08:30 AM – 04:30 PM',
                    venue: 'Regional Training Center Auditorium',
                    division: 'FASD',
                    category: 'HR & Capacity Building',
                    description: 'Full-day seminar on public service ethics, digital records management, and ISO 9001:2015 quality management standards for regional personnel.'
                },
                {
                    id: 4,
                    title: 'Office Planning Session',
                    date: '2026-11-19',
                    time: '09:00 AM – 05:00 PM',
                    venue: 'NIR Executive Boardroom',
                    division: 'ORD',
                    category: 'Strategic Planning',
                    description: 'FY 2027 Work and Financial Plan (WFP) harmonization workshop attended by division chiefs, budget officers, and planning focal persons.'
                },
                {
                    id: 5,
                    title: 'Regional Training Activity',
                    date: '2026-11-24',
                    time: '08:00 AM – 05:00 PM',
                    venue: 'ICT Laboratory, TESDA NIR',
                    division: 'ROD',
                    category: 'Technical Training',
                    description: 'Trainers Methodology (TM) calibration and digital learning management workshop for regional TVET instructors and assessors.'
                },
                {
                    id: 6,
                    title: 'Year-End Budget & Procurement Audit',
                    date: '2026-11-27',
                    time: '10:00 AM – 12:00 PM',
                    venue: 'FASD Briefing Room',
                    division: 'FASD',
                    category: 'Finance & Admin',
                    description: 'Final review of obligation rates, BAC procurement timelines, and administrative inventory reconciliation prior to year-end closing.'
                },
                {
                    id: 7,
                    title: 'Regional Directorate Year-End Review',
                    date: '2026-12-03',
                    time: '09:00 AM – 03:00 PM',
                    venue: 'TESDA NIR Conference Hall',
                    division: 'ORD',
                    category: 'Executive Meeting',
                    description: 'Comprehensive evaluation of regional KPIs, scholarship disbursement milestones, and Q1 2027 operational readiness.'
                },
                {
                    id: 8,
                    title: 'Provincial Assessment Calibration',
                    date: '2026-12-10',
                    time: '01:00 PM – 04:30 PM',
                    venue: 'ROD Operations Room',
                    division: 'ROD',
                    category: 'Operations Sync',
                    description: 'Standardization of assessment tools and accredited center inspection schedules for Negros Island Region.'
                }
            ];

            // Division styling helper
            const divisionMeta = {
                ORD: {
                    pillBg: 'bg-tesda-primary text-white',
                    badge: 'bg-blue-50 text-tesda-primary border-blue-200',
                    dot: 'bg-tesda-primary'
                },
                ROD: {
                    pillBg: 'bg-tesda-gold text-tesda-dark font-semibold',
                    badge: 'bg-amber-50 text-amber-800 border-amber-200',
                    dot: 'bg-tesda-gold'
                },
                FASD: {
                    pillBg: 'bg-emerald-600 text-white',
                    badge: 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    dot: 'bg-emerald-600'
                }
            };

            // State
            let currentYear = 2026;
            let currentMonth = 10; // 0-indexed: 10 = November
            const referenceToday = { year: 2026, month: 10, day: 15 };
            let activeDivision = 'ALL';
            let selectedEventId = 3; // Default selected event in inspector

            const monthNames = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];

            // Format YYYY-MM-DD
            function formatDateKey(y, m, d) {
                return `${y}-${String(m + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
            }

            // Format human readable date
            function formatReadableDate(dateStr) {
                const [y, m, d] = dateStr.split('-').map(Number);
                return `${monthNames[m - 1]} ${d}, ${y}`;
            }

            // Update Inspector Panel
            function updateInspector(eventObj) {
                if (!eventObj) return;
                selectedEventId = eventObj.id;
                const meta = divisionMeta[eventObj.division] || divisionMeta.ORD;

                const badge = document.getElementById('inspector-division-badge');
                badge.className = `px-2 py-0.5 text-[11px] font-bold rounded border ${meta.badge}`;
                badge.textContent = eventObj.division;

                document.getElementById('inspector-category').textContent = eventObj.category;
                document.getElementById('inspector-title').textContent = eventObj.title;
                document.getElementById('inspector-desc').textContent = eventObj.description;
                document.getElementById('inspector-date').textContent = formatReadableDate(eventObj.date);
                document.getElementById('inspector-time').textContent = eventObj.time;
                document.getElementById('inspector-venue').textContent = eventObj.venue;
            }

            // Render Monthly Calendar Grid
            function renderCalendar() {
                const grid = document.getElementById('calendar-grid');
                const monthYearLabel = document.getElementById('calendar-month-year');
                monthYearLabel.textContent = `${monthNames[currentMonth]} ${currentYear}`;
                grid.innerHTML = '';

                const firstDayOfMonth = new Date(currentYear, currentMonth, 1).getDay();
                const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
                const daysInPrevMonth = new Date(currentYear, currentMonth, 0).getDate();

                const filteredEvents = sampleEvents.filter(ev =>
                    activeDivision === 'ALL' || ev.division === activeDivision
                );

                // Total cells: 35 or 42 to complete full weeks
                const totalCells = Math.ceil((firstDayOfMonth + daysInMonth) / 7) * 7;

                for (let i = 0; i < totalCells; i++) {
                    const cell = document.createElement('div');
                    let dayNumber;
                    let isCurrentMonth = false;
                    let dateKey = '';

                    if (i < firstDayOfMonth) {
                        dayNumber = daysInPrevMonth - firstDayOfMonth + i + 1;
                        cell.className = 'bg-slate-50/70 p-2 text-slate-400 flex flex-col justify-between';
                    } else if (i >= firstDayOfMonth + daysInMonth) {
                        dayNumber = i - (firstDayOfMonth + daysInMonth) + 1;
                        cell.className = 'bg-slate-50/70 p-2 text-slate-400 flex flex-col justify-between';
                    } else {
                        dayNumber = i - firstDayOfMonth + 1;
                        isCurrentMonth = true;
                        dateKey = formatDateKey(currentYear, currentMonth, dayNumber);
                        cell.className = 'bg-white p-1.5 sm:p-2 hover:bg-blue-50/30 transition-colors flex flex-col gap-1';
                    }

                    const isToday = isCurrentMonth &&
                        currentYear === referenceToday.year &&
                        currentMonth === referenceToday.month &&
                        dayNumber === referenceToday.day;

                    // Day header
                    const dayHeader = document.createElement('div');
                    dayHeader.className = 'flex items-center justify-between';

                    const numSpan = document.createElement('span');
                    if (isToday) {
                        numSpan.className = 'w-6 h-6 rounded-full bg-tesda-primary text-white text-xs font-bold flex items-center justify-center shadow-xs';
                    } else {
                        numSpan.className = `text-xs font-semibold ${isCurrentMonth ? 'text-tesda-dark' : 'text-slate-400'}`;
                    }
                    numSpan.textContent = dayNumber;
                    dayHeader.appendChild(numSpan);

                    if (isToday) {
                        const todayTag = document.createElement('span');
                        todayTag.className = 'hidden sm:inline text-[10px] font-bold text-tesda-primary uppercase';
                        todayTag.textContent = 'Today';
                        dayHeader.appendChild(todayTag);
                    }

                    cell.appendChild(dayHeader);

                    // Events on this day
                    if (isCurrentMonth) {
                        const dayEvents = filteredEvents.filter(ev => ev.date === dateKey);
                        dayEvents.forEach(ev => {
                            const meta = divisionMeta[ev.division] || divisionMeta.ORD;
                            const evBtn = document.createElement('button');
                            evBtn.type = 'button';
                            evBtn.className = `w-full text-left px-1.5 py-1 rounded text-[11px] leading-tight truncate transition-opacity hover:opacity-90 ${meta.pillBg} ${ev.id === selectedEventId ? 'ring-2 ring-tesda-dark ring-offset-1' : ''}`;
                            evBtn.textContent = ev.title;
                            evBtn.title = `${ev.title} (${ev.time})`;
                            evBtn.addEventListener('click', () => {
                                updateInspector(ev);
                                renderCalendar();
                                renderSidebarList();
                            });
                            cell.appendChild(evBtn);
                        });
                    }

                    grid.appendChild(cell);
                }

                renderSidebarList();
            }

            // Render Sidebar List for Active Month
            function renderSidebarList() {
                const listContainer = document.getElementById('sidebar-event-list');
                listContainer.innerHTML = '';

                const monthPrefix = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}`;
                const visibleEvents = sampleEvents.filter(ev =>
                    ev.date.startsWith(monthPrefix) &&
                    (activeDivision === 'ALL' || ev.division === activeDivision)
                );

                if (visibleEvents.length === 0) {
                    listContainer.innerHTML = `
                        <div class="p-3 rounded border border-dashed border-slate-300 text-xs text-tesda-muted text-center">
                            No scheduled activities for this filter in ${monthNames[currentMonth]}.
                        </div>
                    `;
                    return;
                }

                visibleEvents.forEach(ev => {
                    const meta = divisionMeta[ev.division] || divisionMeta.ORD;
                    const isSelected = ev.id === selectedEventId;
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = `w-full text-left p-2.5 rounded border transition-colors flex items-start justify-between gap-2 ${
                        isSelected
                            ? 'bg-white border-tesda-primary shadow-subtle'
                            : 'bg-white/70 border-slate-200 hover:bg-white'
                    }`;
                    item.innerHTML = `
                        <div class="flex items-start gap-2.5 min-w-0">
                            <span class="w-2 h-2 rounded-full ${meta.dot} mt-1.5 shrink-0"></span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-tesda-dark truncate">${ev.title}</p>
                                <p class="text-[11px] text-tesda-muted mt-0.5">${formatReadableDate(ev.date)} • ${ev.division}</p>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400 shrink-0 mt-1"></i>
                    `;
                    item.addEventListener('click', () => {
                        updateInspector(ev);
                        renderCalendar();
                    });
                    listContainer.appendChild(item);
                });

                lucide.createIcons();
            }

            // Render Section E: Upcoming Office Activities Table
            function renderUpcomingTable() {
                const container = document.getElementById('upcoming-activities-list');
                container.innerHTML = '';

                sampleEvents.slice(0, 6).forEach(ev => {
                    const meta = divisionMeta[ev.division] || divisionMeta.ORD;
                    const row = document.createElement('div');
                    row.className = 'p-5 md:px-6 md:py-4 grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-4 items-center hover:bg-slate-50/90 transition-colors';
                    row.innerHTML = `
                        <div class="md:col-span-4">
                            <p class="text-sm font-bold text-tesda-dark">${ev.title}</p>
                            <p class="text-xs text-tesda-muted mt-0.5 line-clamp-1">${ev.description}</p>
                        </div>
                        <div class="md:col-span-3 text-xs text-tesda-dark">
                            <p class="font-semibold">${formatReadableDate(ev.date)}</p>
                            <p class="text-tesda-muted mt-0.5">${ev.time}</p>
                        </div>
                        <div class="md:col-span-2 text-xs text-slate-700 flex items-center gap-1.5">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-tesda-primary shrink-0"></i>
                            <span>${ev.venue}</span>
                        </div>
                        <div class="md:col-span-2 flex flex-wrap items-center gap-1.5">
                            <span class="px-2 py-0.5 text-[11px] font-bold rounded border ${meta.badge}">${ev.division}</span>
                            <span class="text-xs text-tesda-muted">${ev.category}</span>
                        </div>
                        <div class="md:col-span-1 md:text-right">
                            <button type="button" data-event-id="${ev.id}" class="view-details-btn inline-flex items-center gap-1 text-xs font-semibold text-tesda-primary hover:text-tesda-navy transition-colors">
                                <span>View Details</span>
                            </button>
                        </div>
                    `;
                    container.appendChild(row);
                });

                lucide.createIcons();

                document.querySelectorAll('.view-details-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const id = Number(btn.getAttribute('data-event-id'));
                        const ev = sampleEvents.find(item => item.id === id);
                        if (ev) openEventModal(ev);
                    });
                });
            }

            // Month Navigation Controls
            document.getElementById('prev-month-btn').addEventListener('click', () => {
                currentMonth--;
                if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                }
                renderCalendar();
            });

            document.getElementById('next-month-btn').addEventListener('click', () => {
                currentMonth++;
                if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                }
                renderCalendar();
            });

            document.getElementById('today-btn').addEventListener('click', () => {
                currentYear = referenceToday.year;
                currentMonth = referenceToday.month;
                renderCalendar();
            });

            // Division Filter Buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.filter-btn').forEach(b => {
                        b.classList.remove('active', 'bg-tesda-navy', 'text-white', 'border-tesda-navy');
                        b.classList.add('bg-white', 'text-tesda-dark', 'border-slate-300');
                    });
                    btn.classList.add('active', 'bg-tesda-navy', 'text-white', 'border-tesda-navy');
                    btn.classList.remove('bg-white', 'text-tesda-dark', 'border-slate-300');

                    activeDivision = btn.getAttribute('data-division');
                    renderCalendar();
                });
            });

            // Modal Helpers
            window.openEventModal = function(ev) {
                const meta = divisionMeta[ev.division] || divisionMeta.ORD;
                const badge = document.getElementById('modal-division');
                badge.className = `px-2.5 py-0.5 text-xs font-bold rounded border ${meta.badge}`;
                badge.textContent = ev.division;

                document.getElementById('modal-category').textContent = ev.category;
                document.getElementById('modal-title').textContent = ev.title;
                document.getElementById('modal-description').textContent = ev.description;
                document.getElementById('modal-date').textContent = formatReadableDate(ev.date);
                document.getElementById('modal-time').textContent = ev.time;
                document.getElementById('modal-venue').textContent = ev.venue;

                const modal = document.getElementById('event-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            window.closeEventModal = function() {
                const modal = document.getElementById('event-modal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            window.openLoginModal = function(e) {
                if (e) e.preventDefault();
                const modal = document.getElementById('login-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            window.closeLoginModal = function() {
                const modal = document.getElementById('login-modal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            // Close modals on backdrop click or Escape key
            ['event-modal', 'login-modal'].forEach(id => {
                const el = document.getElementById(id);
                el.addEventListener('click', (e) => {
                    if (e.target === el) {
                        el.classList.add('hidden');
                        el.classList.remove('flex');
                    }
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeEventModal();
                    closeLoginModal();
                }
            });

            // Initial Render
            const initialEvent = sampleEvents.find(ev => ev.id === selectedEventId) || sampleEvents[0];
            updateInspector(initialEvent);
            renderCalendar();
            renderUpcomingTable();
        });
    </script>
</body>
</html>