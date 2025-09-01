<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lender Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://code.iconify.design/3/3.1.0/iconify.min.js" defer></script>
  <style>
    .sidebar {
      transition: transform 0.3s ease-in-out;
      transform: translateX(-100%);
    }

    .sidebar-open {
      transform: translateX(0);
    }

    .overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 30;
    }

    .overlay-active {
      display: block;
    }
  </style>
</head>
<body class="flex h-screen bg-white relative">
  <!-- Menu Icon (Toggle Button) -->
  <button id="menuToggle" class="fixed top-4 left-4 z-50 p-2 bg-green-600 text-white rounded-md focus:outline-none">
    <span class="iconify" data-icon="mdi:menu" data-width="24" data-height="24"></span>
  </button>

  <!-- Overlay for outside click -->
  <div id="overlay" class="overlay"></div>

  <!-- Sidebar -->
  <div id="sidebar" class="w-64 bg-gray-100 shadow-lg fixed top-0 left-0 h-full z-40 sidebar">
    <div class="p-4">
      <div class="flex items-center justify-between space-x-2 mb-6">
        <button id="exitSidebar" class="text-gray-500 hover:text-gray-700">
          <span class="iconify" data-icon="mdi:close" data-width="24" data-height="24"></span>
        </button>
      </div>
      <nav>
        <ul class="space-y-10">
          <li>
            <a href="{{ route('offers.post') }}" class="flex items-center p-2 text-black hover:bg-green-200 rounded">
              <span class="iconify mr-2 text-green-700" data-icon="mdi:post" data-width="20" data-height="20"></span>
              Post
            </a>
          </li>
          <li>
            <a href="{{ route('pages.offers') }}" class="flex items-center p-2 text-black hover:bg-green-200 rounded">
              <span class="iconify mr-2 text-green-700" data-icon="mdi:tag" data-width="20" data-height="20"></span>
              Offers
            </a>
          </li>
          <li>
            <a href="{{ route('loan_applications.index') }}" class="flex items-center p-2 text-black hover:bg-green-200 rounded">
              <span class="iconify mr-2 text-green-700" data-icon="mdi:file-document" data-width="20" data-height="20"></span>
              Applications
            </a>
          </li>
          <li>
            <a href="{{ route('customer_loans.index') }}" class="flex items-center p-2 text-black hover:bg-green-200 rounded">
              <span class="iconify mr-2 text-green-700" data-icon="mdi:account-group" data-width="20" data-height="20"></span>
              Customers
            </a>
          </li>
          <li>
            <a href="{{ route('user.account') }}" class="flex items-center p-2 text-black hover:bg-green-200 rounded">
              <span class="iconify mr-2 text-green-700" data-icon="mdi:account-circle" data-width="20" data-height="20"></span>
              Profile
            </a>
          </li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="flex items-center p-2 text-black hover:bg-green-200 rounded w-full text-left">
                <span class="iconify mr-2 text-green-700" data-icon="mdi:logout" data-width="20" data-height="20"></span>
                Log Out
              </button>
            </form>
          </li>
        </ul>
      </nav>
    </div>
  </div>

  <div class="flex-1 p-6 ml-0 transition-all duration-300" id="mainContent">
    <div class="relative mb-6 flex items-center">
      <h1 class="hidden sm:block absolute left-1/2 transform -translate-x-1/2 text-2xl font-semibold text-gray-800">
        Lender Dashboard
      </h1>
      <div class="ml-auto flex items-center space-x-4">
        <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
          @if(Auth::user()->profile_picture)
            <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover rounded-full">
          @else
            <span class="iconify text-green-700" data-icon="mdi:account-circle" style="font-size: 2.5rem;"></span>
          @endif
        </div>
        <span class="text-gray-900">
          {{ Auth::user()->name }} {{ Auth::user()->surname }}
        </span>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-lg text-center" style="max-width: 1000px; margin-left: auto; margin-right: auto;">
      <img src="{{ asset('assets/Dash.PNG') }}" alt="Lender Dashboard" class="mx-auto rounded-lg mb-4" style="width: 80%; max-width: 1000px; height: 600px;" />
      <p class="text-xl font-semibold mb-2 text-green-600">PayConnect</p>
      <p class="text-base text-black max-w-md mx-auto leading-relaxed">
        Wherever you are, Lend Money, Grow your business Digitally
      </p>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const sidebar = document.getElementById('sidebar');
      const menuToggle = document.getElementById('menuToggle');
      const exitSidebar = document.getElementById('exitSidebar');
      const overlay = document.getElementById('overlay');
      const mainContent = document.getElementById('mainContent');

      // Toggle sidebar when menu icon is clicked
      menuToggle.addEventListener('click', () => {
        sidebar.classList.toggle('sidebar-open');
        overlay.classList.toggle('overlay-active');
        mainContent.classList.toggle('ml-64'); // Adjust main content margin when sidebar is open
      });

      // Close sidebar when exit button is clicked
      exitSidebar.addEventListener('click', () => {
        sidebar.classList.remove('sidebar-open');
        overlay.classList.remove('overlay-active');
        mainContent.classList.remove('ml-64');
      });

      // Close sidebar when clicking outside
      overlay.addEventListener('click', () => {
        sidebar.classList.remove('sidebar-open');
        overlay.classList.remove('overlay-active');
        mainContent.classList.remove('ml-64');
      });

      // Close sidebar if Esc key is pressed
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.classList.contains('sidebar-open')) {
          sidebar.classList.remove('sidebar-open');
          overlay.classList.remove('overlay-active');
          mainContent.classList.remove('ml-64');
        }
      });
    });
  </script>
</body>
</html>