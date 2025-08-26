<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lender Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <script src="https://code.iconify.design/3/3.1.0/iconify.min.js" defer></script>
</head>
<body class="flex h-screen bg-white relative">

  <!-- Menu Toggle -->
  <button id="menuToggle" class="fixed top-4 left-4 z-50 p-2 bg-green-600 text-white rounded-md focus:outline-none">
    <span class="iconify" data-icon="mdi:menu" data-width="24" data-height="24"></span>
  </button>

  <!-- Overlay -->
  <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-30"></div>

  <!-- Sidebar -->
  <div id="sidebar" class="fixed top-0 left-0 w-64 h-full bg-gray-100 shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out z-40">
    <div class="p-4">
      <div class="flex justify-end mb-6">
        <button id="exitSidebar" class="text-gray-500 hover:text-gray-700">
          <span class="iconify" data-icon="mdi:close" data-width="24" data-height="24"></span>
        </button>
      </div>

      <nav>
        <ul class="space-y-6">
          <li>
            <a href="{{ route('offers.post') }}" class="flex items-center p-2 hover:bg-green-200 rounded">
              <span class="iconify mr-2 text-green-700" data-icon="mdi:post" data-width="20"></span> Post
            </a>
          </li>
          <li>
            <a href="{{ route('pages.offers') }}" class="flex items-center p-2 hover:bg-green-200 rounded">
              <span class="iconify mr-2 text-green-700" data-icon="mdi:tag" data-width="20"></span> Offers
            </a>
          </li>
          <li>
            <a href="{{ route('loan_applications.index') }}" class="flex items-center p-2 hover:bg-green-200 rounded">
              <span class="iconify mr-2 text-green-700" data-icon="mdi:file-document" data-width="20"></span> Applications
            </a>
          </li>
          <li>
            <a href="{{ route('customer_loans.index') }}" class="flex items-center p-2 hover:bg-green-200 rounded">
              <span class="iconify mr-2 text-green-700" data-icon="mdi:account-group" data-width="20"></span> Customers
            </a>
          </li>
          <li>
            <a href="{{ route('user.account') }}" class="flex items-center p-2 hover:bg-green-200 rounded">
              <span class="iconify mr-2 text-green-700" data-icon="mdi:account-circle" data-width="20"></span> Profile
            </a>
          </li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="flex items-center p-2 hover:bg-green-200 rounded w-full text-left">
                <span class="iconify mr-2 text-green-700" data-icon="mdi:logout" data-width="20"></span>
                Log Out
              </button>
            </form>
          </li>
        </ul>
      </nav>
    </div>
  </div>

  <!-- Main Content -->
  <div id="mainContent" class="flex-1 p-6 transition-all duration-300">
    <div class="relative mb-6 flex items-center">
      <h1 class="hidden sm:block absolute left-1/2 transform -translate-x-1/2 text-2xl font-semibold text-gray-800">
        Lender Dashboard
      </h1>

      <div class="ml-auto flex items-center space-x-4">
        <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
          @if(Auth::user()->profile_picture)
            <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile Picture"
              class="w-full h-full object-cover rounded-full">
          @else
            <span class="iconify text-green-700" data-icon="mdi:account-circle" style="font-size: 2.5rem;"></span>
          @endif
        </div>
        <span class="text-gray-900">{{ Auth::user()->name }} {{ Auth::user()->surname }}</span>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-lg text-center max-w-4xl mx-auto">
      <img src="{{ asset('assets/Dash.PNG') }}" alt="Lender Dashboard"
        class="mx-auto rounded-lg mb-4 w-4/5 max-w-4xl h-[400px] sm:h-[500px] lg:h-[600px] object-cover" />
      <p class="text-xl font-semibold mb-2 text-green-600">PayConnect</p>
      <p class="text-base text-black max-w-md mx-auto leading-relaxed">
        Wherever you are, Lend Money, Grow your business Digitally
      </p>
    </div>
  </div>

  <!-- Sidebar JS -->
  <script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuToggle = document.getElementById('menuToggle');
    const exitSidebar = document.getElementById('exitSidebar');
    const mainContent = document.getElementById('mainContent');

    function openSidebar() {
      sidebar.classList.remove('-translate-x-full');
      overlay.classList.remove('hidden');
      mainContent.classList.add('ml-64');
    }

    function closeSidebar() {
      sidebar.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
      mainContent.classList.remove('ml-64');
    }

    menuToggle.addEventListener('click', openSidebar);
    exitSidebar.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeSidebar();
    });
  </script>
</body>
</html>
