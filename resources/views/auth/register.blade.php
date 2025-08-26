<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <meta charset="UTF-8" />
    <title>Register</title>
    <style>
        body {
            background-color: #F5F5F5;
            font-size: 20px;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background-color: #F5F5F5;
        }
        h2 {
            text-align: center;
            font-size: 30px;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 8px 0;
            border: none;
            border-bottom: 1px solid #ccc;
            outline: none;
            font-size: 16px;
            background: transparent;
            box-sizing: border-box;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .submit-button,
        .reset-button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .link {
            margin-top: 15px;
            font-weight: 500;
            font-size: 16px;
            color: #22c55e;
            text-decoration: none;
            text-align: center;
        }
        .link-text {
            font-size: 20px;
            color: #555;
            margin-left: 10px;
        }
        .error-message {
            color: red;
            margin-bottom: 10px;
        }
        .success-message {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-weight: 600;
         }
         
.file-upload {
    display: flex;
    align-items: center;
}

        .file-upload .iconify {
            font-size: 20px;
            color: #28a745;
            margin-right: 10px;
        }

        .file-upload input[type="file"] {
            display: none;
        }

        .file-upload .upload-text {
            color: #28a745;
            font-size: 16px;
            cursor: pointer;
        }

        .home-icon-link {
            position: fixed;
            bottom: 20px;
            left: 100px;
            color: #22c55e;
            text-decoration: none;
            font-size: 50px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Register</h2>

    {{-- Display validation errors --}}
    @if ($errors->any())
        <div class="error-message">
            <ul style="margin:0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Display session error message --}}
    @if (session('error'))
        <p class="error-message">{{ session('error') }}</p>
    @endif

    {{-- Display session success message --}}
    @if (session('success'))
    <p class="success-message">{{ session('success') }}</p>
    @endif


    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">First Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required />
        </div>

        <div class="form-group">
            <label for="surname">Last Name</label>
            <input id="surname" name="surname" type="text" value="{{ old('surname') }}" required />
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required />
        </div>


        <div class="form-group">
        <label>Insert Profile Picture (Optional)</label>
        <div class="file-upload">
            <label for="profile_picture" style="cursor: pointer; display: flex; align-items: center; gap: 8px;">
                <span class="iconify" data-icon="mdi:image-outline"></span>
                <span class="upload-text">Upload a picture</span>
                <span id="file-name" style="display: none; font-weight: bold; color: green;"></span>
            </label>
            <input type="file" name="profile_picture" accept="image/*" id="profile_picture" style="display: none;">
        </div>
        @error('profile_picture')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>


        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required />
        </div>
        
        


        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required />
        </div>

        <div class="form-group">
            <select id="userType" name="user_type" required>
            <option value="" disabled {{ old('user_type') ? '' : 'selected' }}>Select Account Type</option>
            <option value="Lender" {{ old('user_type') == 'Lender' ? 'selected' : '' }}>Lender</option>
            <option value="Borrower" {{ old('user_type') == 'Borrower' ? 'selected' : '' }}>Borrower</option>

            </select>
        </div>

        <div class="button-group">
            <button type="submit" class="submit-button">Submit</button>
            <button type="reset" class="reset-button">Reset</button>
        </div>
    </form>
    <br>
     <span class="link-text">
       Already have an account?  <a href="{{ route('login.form') }}" style="color:#22c55e;">Click here</a>
    </span>

    <a href="{{ url('/') }}" title="Home" style="
    position: fixed;
    bottom: 20px;
    left: 100px;
    color: #22c55e;
    text-decoration: none;
    cursor: pointer;
">
  <span class="iconify" data-icon="mdi:home" data-width="50" data-height="50"></span>
</a>
</div>

<script>
    document.getElementById('profile_picture').addEventListener('change', function () {
        const fileName = this.files[0] ? this.files[0].name : '';
        const fileNameSpan = document.getElementById('file-name');
        const uploadText = document.querySelector('.upload-text');

        if (fileName) {
            fileNameSpan.textContent = fileName;
            fileNameSpan.style.display = 'inline';
            uploadText.style.display = 'none';
        } else {
            fileNameSpan.style.display = 'none';
            uploadText.style.display = 'inline';
        }
    });
</script>

</body>
</html>
