<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Borrower Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <script src="https://code.iconify.design/3/3.1.0/iconify.min.js" defer></script>
</head>
<body class="flex h-screen bg-gray-50 relative">

  <!-- Menu Icon -->
  <button id="menuToggle" class="fixed top-4 left-4 z-50 p-2 bg-green-600 text-white rounded-md">
    <span class="iconify" data-icon="mdi:menu" data-width="24" data-height="24"></span>
  </button>

  <!-- Overlay -->
  <div id="overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-30"></div>

  <!-- Sidebar -->
  <aside id="sidebar" class="w-64 bg-white shadow-lg fixed inset-y-0 left-0 transform -translate-x-full transition-transform duration-300 z-40">
    <div class="p-4">
      <div class="flex justify-end mb-6">
        <button id="exitSidebar" class="text-gray-500 hover:text-gray-700">
          <span class="iconify" data-icon="mdi:close" data-width="24" data-height="24"></span>
        </button>
      </div>
      <nav>
        <ul class="space-y-6">
          <li><a href="{{ route('loan_applications.my') }}" class="flex items-center p-2 hover:bg-green-100 rounded"><span class="iconify mr-2 text-green-600" data-icon="mdi:post"></span> Applications</a></li>
          <li><a href="{{ route('customer-loans') }}" class="flex items-center p-2 hover:bg-green-100 rounded"><span class="iconify mr-2 text-green-600" data-icon="mdi:tag"></span> My Loans</a></li>
          <li><a href="{{ route('chat.index') }}" class="flex items-center p-2 hover:bg-green-100 rounded"><span class="iconify mr-2 text-green-600" data-icon="mdi:chat"></span> PayChat</a></li>
          <li><a href="{{ route('user.account') }}" class="flex items-center p-2 hover:bg-green-100 rounded"><span class="iconify mr-2 text-green-600" data-icon="mdi:account-circle"></span> Profile</a></li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="flex items-center p-2 hover:bg-green-100 rounded w-full text-left">
                <span class="iconify mr-2 text-green-600" data-icon="mdi:logout"></span> Log Out
              </button>
            </form>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Main content -->
  <main id="mainContent" class="flex-1 p-6 ml-0 transition-all duration-300">
    <!-- Header -->
    <div class="relative mb-6 flex items-center">
      <h1 class="hidden sm:block absolute left-1/2 transform -translate-x-1/2 text-2xl font-semibold text-gray-800">
        Borrower Dashboard
      </h1>
      <div class="ml-auto flex items-center space-x-4">
        <div class="w-14 h-14 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
          @if(Auth::user()->profile_picture)
            <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" class="w-full h-full object-cover rounded-full" />
          @else
            <span class="iconify text-green-700" data-icon="mdi:account-circle" style="font-size:2rem;"></span>
          @endif
        </div>
        <span class="text-gray-700">{{ Auth::user()->name }} {{ Auth::user()->surname }}</span>
      </div>
    </div>

    <!-- Offers container -->
    <div class="max-w-5xl mx-auto bg-white rounded-md shadow p-6">
      <!-- Search bar -->
      <div class="flex items-center bg-gray-100 px-3 py-2 rounded-md mb-6">
        <span class="iconify text-gray-500 mr-2" data-icon="mdi:magnify"></span>
        <input type="text" id="search" placeholder="Search offers..." class="w-full bg-transparent focus:outline-none text-sm" autocomplete="off" />
      </div>

      <!-- Results -->
      <div id="results" class="hidden space-y-4"></div>

      <!-- All offers -->
      <div id="all-offers" class="space-y-4">
        @if(session('success'))
          <p class="bg-green-100 text-green-800 border border-green-300 px-4 py-2 rounded-md font-semibold">
            {{ session('success') }}
          </p>
        @endif

        @forelse($offers as $offer)
          <div class="bg-white shadow rounded-lg p-4">
            <div class="flex flex-col md:flex-row justify-between gap-6">
              <!-- Left -->
              <div class="md:w-1/2 space-y-3">
                <div class="flex items-center gap-3">
                  @if($offer->company_logo)
                    <img src="{{ asset('storage/' . $offer->company_logo) }}" class="w-12 h-12 rounded-full object-cover" />
                  @else
                    <span class="iconify w-12 h-12 text-gray-400" data-icon="mdi:domain"></span>
                  @endif
                  <div>
                    <h3 class="font-bold">{{ $offer->company_name }}</h3>
                    <p class="text-gray-700">{{ $offer->title }}</p>
                    <p class="text-sm text-gray-500">{{ $offer->location }}</p>
                  </div>
                </div>
                <a href="{{ route('loan.apply', ['offer' => $offer->id]) }}" title="Apply" class="text-green-600 hover:text-green-800 flex items-center gap-2">
                  <span class="iconify" data-icon="mdi:checkbox-marked-circle-outline"></span> Apply
                </a>
              </div>

              <!-- Right -->
              <div class="md:w-1/2 space-y-3">
                <div class="text-sm text-gray-500">Posted on {{ $offer->created_at->format('d F Y') }}</div>
                <p class="bg-gray-100 text-gray-700 p-3 rounded-md text-sm">{{ $offer->description }}</p>
                <div class="flex items-center gap-3 text-green-600">
                  <span class="text-gray-700 font-medium">Contact:</span>
                  @if($offer->phone_number)
                    <a href="tel:{{ $offer->phone_number }}"><span class="iconify" data-icon="mdi:phone"></span></a>
                  @endif
                  @if(Auth::user() && Auth::user()->email)
                    <a href="mailto:{{ Auth::user()->email }}"><span class="iconify" data-icon="mdi:email"></span></a>
                  @endif
                  @if($offer->website_url)
                    <a href="{{ $offer->website_url }}" target="_blank"><span class="iconify" data-icon="mdi:web"></span></a>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @empty
          <p class="text-gray-600">No offers found.</p>
        @endforelse
      </div>

      <!-- Back button -->
      <div class="mt-8 flex justify-center">
        <a href="javascript:history.back()" class="flex items-center gap-2 text-green-600 hover:text-green-800">
          <span class="iconify" data-icon="mdi:arrow-left-circle" data-width="28"></span> Go Back
        </a>
      </div>
    </div>
  </main>

  <!-- Sidebar toggle script -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const sidebar = document.getElementById("sidebar");
      const menuToggle = document.getElementById("menuToggle");
      const exitSidebar = document.getElementById("exitSidebar");
      const overlay = document.getElementById("overlay");
      const mainContent = document.getElementById("mainContent");

      const closeSidebar = () => {
        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
        mainContent.classList.remove("ml-64");
      };

      menuToggle.addEventListener("click", () => {
        sidebar.classList.toggle("-translate-x-full");
        overlay.classList.toggle("hidden");
        mainContent.classList.toggle("ml-64");
      });

      exitSidebar.addEventListener("click", closeSidebar);
      overlay.addEventListener("click", closeSidebar);
      document.addEventListener("keydown", (e) => e.key === "Escape" && closeSidebar());
    });
  </script>

</body>
</html>
