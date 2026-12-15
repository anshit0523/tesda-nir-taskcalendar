<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Administrator Portal') — TESDA NIR Staff Task & Calendar Management System</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    @font-face {
      font-family: 'Frutiger';
      src: url('{{ asset("fonts/Frutiger.ttf") }}') format('truetype');
      font-weight: 400;
      font-style: normal;
      font-display: swap;
    }
    @font-face {
      font-family: 'Frutiger';
      src: url('{{ asset("fonts/Frutiger_bold.ttf") }}') format('truetype');
      font-weight: 700;
      font-style: normal;
      font-display: swap;
    }
  </style>
  @stack('styles')
</head>
<body class="font-['Frutiger',sans-serif] bg-[#F8FAFC] text-[#1E293B] antialiased overflow-x-hidden">

  <!-- Mobile Sidebar Backdrop -->
  <div id="sidebar-backdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden"></div>

  <div class="flex min-h-screen">
    <!-- Persistent Sidebar -->
    @include('nav.sidebar')

    <!-- Main Workspace Wrapper -->
    <div id="main-wrapper" class="flex-1 flex flex-col min-w-0 transition-all duration-200">
      <!-- Persistent Topbar -->
      @include('nav.topbar')

      <!-- Page Content -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] w-full mx-auto space-y-6">
        @yield('content')
      </main>

      <!-- Persistent Footer -->
      @include('nav.footer')
    </div>
  </div>

  <!-- Global Reusable Confirmation Dialog Modal -->
  <div id="confirm-dialog" class="fixed inset-0 bg-slate-900/50 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="bg-white rounded-lg border border-slate-200 max-w-md w-full overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <div class="flex items-center space-x-2.5">
          <div id="confirm-icon-wrap" class="w-8 h-8 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center">
            <i data-lucide="alert-triangle" class="w-4 h-4"></i>
          </div>
          <h3 id="confirm-title" class="text-sm font-bold text-[#0B2A5B]">Confirm Action</h3>
        </div>
        <button onclick="closeConfirmDialog()" class="text-[#64748B] hover:text-[#1E293B]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <div class="p-5">
        <p id="confirm-message" class="text-xs text-[#64748B] leading-relaxed">Are you sure you want to proceed with this administrative action?</p>
      </div>
      <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end space-x-2 text-xs">
        <button onclick="closeConfirmDialog()" class="px-4 py-2 border border-slate-300 bg-white rounded-md font-semibold text-[#1E293B] hover:bg-slate-50">Cancel</button>
        <button id="confirm-proceed-btn" class="px-4 py-2 bg-[#0041A5] text-white rounded-md font-semibold hover:bg-[#0B2A5B]">Confirm</button>
      </div>
    </div>
  </div>

  <script>
    lucide.createIcons();

    function toggleMobileSidebar() {
      const sidebar = document.getElementById('app-sidebar');
      const backdrop = document.getElementById('sidebar-backdrop');
      sidebar.classList.toggle('-translate-x-full');
      backdrop.classList.toggle('hidden');
    }

    function toggleDesktopSidebar() {
      const sidebar = document.getElementById('app-sidebar');
      sidebar.classList.toggle('lg:w-64');
      sidebar.classList.toggle('lg:w-20');
      document.querySelectorAll('.sidebar-label').forEach(el => el.classList.toggle('lg:hidden'));
    }

    function openModal(id) {
      const el = document.getElementById(id);
      if (!el) return;
      el.classList.remove('hidden');
      el.classList.add('flex');
    }

    function closeModal(id) {
      const el = document.getElementById(id);
      if (!el) return;
      el.classList.add('hidden');
      el.classList.remove('flex');
    }

    function openConfirmDialog({ title, message, confirmText = 'Confirm', confirmClass = 'bg-[#0041A5] hover:bg-[#0B2A5B]', onConfirm }) {
      document.getElementById('confirm-title').innerText = title;
      document.getElementById('confirm-message').innerText = message;
      const btn = document.getElementById('confirm-proceed-btn');
      btn.innerText = confirmText;
      btn.className = `px-4 py-2 text-white rounded-md font-semibold ${confirmClass}`;
      btn.onclick = () => {
        if (typeof onConfirm === 'function') onConfirm();
        closeConfirmDialog();
      };
      openModal('confirm-dialog');
    }

    function closeConfirmDialog() {
      closeModal('confirm-dialog');
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        document.querySelectorAll('[role="dialog"]').forEach(d => {
          d.classList.add('hidden');
          d.classList.remove('flex');
        });
      }
    });
  </script>
  @stack('scripts')
</body>
</html>