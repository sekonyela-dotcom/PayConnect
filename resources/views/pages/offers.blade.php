<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Offers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="max-w-5xl mx-auto my-6 p-6 bg-white rounded-md shadow">
    <h2 class="text-center text-2xl font-bold text-gray-800 mb-6">My Offers</h2>

    <!-- Search bar -->
    <div class="flex items-center bg-gray-200 px-3 py-2 rounded-md mb-6">
        <span class="iconify text-gray-500 mr-2" data-icon="mdi:magnify"></span>
        <input type="text" id="search" placeholder="Search offers..." 
               class="w-full bg-transparent focus:outline-none text-sm" autocomplete="off"/>
    </div>

    <!-- AJAX search results -->
    <div id="results" class="hidden mt-5"></div>

    <!-- All offers -->
    <div id="all-offers" class="mt-5">
        @if(session('success'))
            <p class="text-green-800 bg-green-100 border border-green-300 px-4 py-2 rounded-md mb-4 font-semibold">
                {{ session('success') }}
            </p>
        @endif

        @forelse($offers as $offer)
            <div class="bg-white rounded-lg shadow p-4 mb-4">
                <div class="flex flex-col md:flex-row justify-between gap-6">

                    <!-- Left side -->
                    <div class="flex-1 md:w-1/2 space-y-4">
                        <div class="flex items-center gap-3">
                            @if($offer->company_logo)
                                <img src="{{ asset('storage/' . $offer->company_logo) }}" 
                                     class="w-12 h-12 rounded-full object-cover">
                            @else
                                <span class="iconify w-12 h-12 text-gray-500" data-icon="mdi:domain"></span>
                            @endif
                            <div>
                                <h3 class="font-bold text-gray-900">{{ $offer->company_name }}</h3>
                                <strong class="block text-gray-700">{{ $offer->title }}</strong>
                                <p class="text-gray-500 text-sm">{{ $offer->location }}</p>
                            </div>
                        </div>

                        <div class="flex gap-6 text-green-600">
                            <!-- Delete -->
                            <form action="{{ route('offers.destroy', $offer->id) }}" method="POST" 
                                  onsubmit="return confirm('Delete this offer?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Delete offer">
                                    <span class="iconify text-2xl" data-icon="mdi:trash-can-outline"></span>
                                </button>
                            </form>
                            <!-- Edit -->
                            <a href="{{ route('offers.edit', $offer->id) }}" title="Edit offer">
                                <span class="iconify text-2xl" data-icon="mdi:pencil"></span>
                            </a>
                        </div>
                    </div>

                    <!-- Right side -->
                    <div class="md:w-1/2 flex flex-col justify-between space-y-3">
                        <div class="text-gray-500 text-sm">Posted on {{ $offer->created_at->format('d F Y') }}</div>
                        <p class="bg-gray-100 text-gray-700 p-3 rounded-md text-sm">
                            {{ $offer->description }}
                        </p>
                        <div class="flex items-center gap-4 text-green-600">
                            <span class="font-medium text-gray-700">Contact Details</span>
                            @if($offer->phone_number)
                                <a href="tel:{{ $offer->phone_number }}" title="Call phone">
                                    <span class="iconify text-xl" data-icon="mdi:phone"></span>
                                </a>
                            @endif
                            
                            @if($offer->user && $offer->user->email)
                                <a href="mailto:{{ Auth::user()->email }}" title="Send email">
                                    <span class="iconify text-xl" data-icon="mdi:email"></span>
                                </a>
                            @endif
                            @if($offer->website_url)
                                <a href="{{ $offer->website_url }}" target="_blank" title="Visit website">
                                    <span class="iconify text-xl" data-icon="mdi:web"></span>
                                </a>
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
        <a href="javascript:history.back()" 
           class="text-green-600 flex items-center gap-2 hover:text-green-800">
            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" 
                 viewBox="0 0 48 48" class="text-green-600">
                <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="4"
                      d="M44 40.836q-7.34-8.96-13.036-10.168t-10.846-.365V41L4 23.545L20.118 7v10.167q9.523.075 
                      16.192 6.833q6.668 6.758 7.69 16.836Z" clip-rule="evenodd"/>
            </svg>
            Go Back
        </a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Keep your existing AJAX search logic -->
<script>
    const csrfToken = '{{ csrf_token() }}';
    const userEmail = '{{ Auth::user()->email }}';
    // ... existing AJAX script remains unchanged ...
</script>
</body>
</html>
