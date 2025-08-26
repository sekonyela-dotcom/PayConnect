<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Iconify -->
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <style> .back-icon {
    position: absolute;
    bottom: 20px;
    left: 100px;   
    }

    .back-icon a {
        color: #28a745;
        text-decoration: none;
    }

    .back-icon svg {
        width: 50px;
        height: 50px;
    }
</style>
</head>
<body class="bg-gray-100">

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-2xl shadow-md mt-10">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Account Settings</h2>

        <!-- Success message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error messages -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Update Form -->
        <form action="{{ route('user.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Profile Picture -->
            <div class="flex items-center space-x-4">
                <div class="w-20 h-20 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
                    @if($user->profile_picture)
                        <img src="{{ asset('storage/' . $user->profile_picture) }}" 
                             alt="Profile Picture" 
                             class="w-full h-full object-cover">
                    @else
                        <span class="iconify text-green-600" 
                              data-icon="mdi:account-circle" 
                              style="font-size: 3rem;">
                        </span>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Change Profile Picture</label>
                    <input type="file" name="profile_picture" class="mt-1 block w-full">
                </div>
            </div>

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700">First Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Surname -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Surname</label>
                <input type="text" name="surname" value="{{ old('surname', $user->surname) }}" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700">New Password (optional)</label>
                <input type="password" name="password" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                <input type="password" name="password_confirmation" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Update Button -->
            <div class="flex justify-start">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700">
                    Save Changes
                </button>
            </div>
        </form>

        <!-- Divider -->
        <hr class="my-6">

        <!-- Delete Account -->
        <div class="mt-6">
            <h3 class="text-lg font-bold text-red-600">Danger Zone</h3>
            <p class="text-sm text-gray-600 mb-3">Once you delete your account, there is no going back. Please be certain.</p>

            <form action="{{ route('user.destroy') }}" method="POST" 
                  onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg shadow hover:bg-red-700">
                    Delete Account
                </button>
            </form>
        </div>
    </div>
    <div class="back-icon">
        <a href="javascript:history.back()">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="4" d="M44 40.836q-7.34-8.96-13.036-10.168t-10.846-.365V41L4 23.545L20.118 7v10.167q9.523.075 16.192 6.833q6.668 6.758 7.69 16.836Z" clip-rule="evenodd"/>
            </svg>
        </a>
    </div>
</body>
</html>
