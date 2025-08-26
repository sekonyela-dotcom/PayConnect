<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>What's Your Offer</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
</head>
<body class="bg-white font-sans min-h-screen flex items-center justify-center">

<div class="w-full md:w-3/4 lg:w-1/2 bg-gray-100 p-6 rounded-lg shadow-lg relative">
    
    <!-- Heading -->
    <h2 class="text-center text-2xl sm:text-3xl font-bold mb-6 text-gray-800 flex justify-center items-center gap-2">
      What's Your Offer 
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-600" viewBox="0 0 24 24">
        <path fill="currentColor" d="M16.77 5.37A1 1 0 0 0 18.13 5a1 1 0 0 1 .87-.5a1 1 0 0 1 0 2a1 1 0 0 0 0 2A3 3 0 1 0 16.4 4a1 1 0 0 0 .37 1.37M21 13.5a1 1 0 0 0-1 1v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V8.91l5.88 5.89a3 3 0 0 0 4.24 0l1.64-1.64a1 1 0 1 0-1.42-1.42l-1.64 1.64a1 1 0 0 1-1.4 0L5.41 7.5H13a1 1 0 0 0 0-2H5a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3v-4a1 1 0 0 0-1-1m-2.71-3.71a1 1 0 0 0 0 1.42l.15.12a.8.8 0 0 0 .18.09a.6.6 0 0 0 .18.06h.2a1 1 0 0 0 .71-1.71a1 1 0 0 0-1.42.02"/>
      </svg>
    </h2>

    <!-- Success Message -->
    @if (session('success'))
      <p class="text-green-700 bg-green-100 border border-green-300 p-3 rounded-md mb-4 font-semibold">
        {{ session('success') }}
      </p>
    @endif

    <!-- Form -->
    <form action="{{ route('offers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf

      <div>
        <label class="block text-gray-600 text-sm font-medium mb-1">Company Name</label>
        <input type="text" name="company_name" required
               class="w-full border-b border-gray-300 bg-transparent focus:outline-none focus:border-green-600 py-2">
      </div>

      <div>
        <label class="block text-gray-600 text-sm font-medium mb-1">Location</label>
        <input type="text" name="location" required
               class="w-full border-b border-gray-300 bg-transparent focus:outline-none focus:border-green-600 py-2">
      </div>

      <!-- File Upload -->
      <div>
        <label class="block text-gray-600 text-sm font-medium mb-1">Insert Company Logo (Optional)</label>
        <label for="logoInput" class="flex items-center gap-2 cursor-pointer text-green-600">
          <span class="iconify text-lg" data-icon="mdi:image-outline"></span>
          <span class="text-base">Upload a picture</span>
        </label>
        <input type="file" name="company_logo" accept="image/*" id="logoInput" class="hidden">
      </div>

      <div>
        <label class="block text-gray-600 text-sm font-medium mb-1">Phone Number</label>
        <input type="text" name="phone_number" required
               class="w-full border-b border-gray-300 bg-transparent focus:outline-none focus:border-green-600 py-2">
      </div>

      <div>
        <label class="block text-gray-600 text-sm font-medium mb-1">Website URL (Optional)</label>
        <input type="url" name="website_url"
               class="w-full border-b border-gray-300 bg-transparent focus:outline-none focus:border-green-600 py-2">
      </div>

      <div>
        <label class="block text-gray-600 text-sm font-medium mb-1">Title</label>
        <input type="text" name="title" required
               class="w-full border-b border-gray-300 bg-transparent focus:outline-none focus:border-green-600 py-2">
      </div>

      <div>
        <label for="interest_rate" class="block text-gray-600 text-sm font-medium mb-1">Interest Rate (%)</label>
        <input type="number" name="interest_rate" id="interest_rate" step="0.01" min="0" max="100" required
               class="w-full border-b border-gray-300 bg-transparent focus:outline-none focus:border-green-600 py-2">
      </div>

      <div>
        <label class="block text-gray-600 text-sm font-medium mb-1">Describe Your Offer</label>
        <textarea name="description" required rows="4"
                  class="w-full border-b border-gray-300 bg-transparent focus:outline-none focus:border-green-600 py-2 resize-none"></textarea>
      </div>

      <!-- Buttons -->
      <div class="flex gap-4 pt-4">
        <button type="submit"
                class="w-1/2 bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition">
          Submit
        </button>
        <button type="reset"
                class="w-1/2 bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition">
          Reset
        </button>
      </div>
    </form>
  </div>

  <!-- Back Button -->
  <div class="absolute bottom-6 left-10">
    <a href="javascript:history.back()" class="text-green-600">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" viewBox="0 0 48 48">
        <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="4"
              d="M44 40.836q-7.34-8.96-13.036-10.168t-10.846-.365V41L4 23.545L20.118 7v10.167q9.523.075 16.192 6.833q6.668 6.758 7.69 16.836Z"/>
      </svg>
    </a>
  </div>

</body>
</html>
