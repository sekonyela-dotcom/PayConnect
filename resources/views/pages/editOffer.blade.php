<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Offer</title>
    <link rel="stylesheet" href="{{ asset('styles/post.css') }}">
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
</head>
<body>

<div class="container edit-offer-container">
    <h2>Edit Post Details</h2>

    <form action="{{ route('offers.update', $offer->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Company Name</label>
            <input type="text" name="company_name" value="{{ old('company_name', $offer->company_name) }}" required>
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" value="{{ old('location', $offer->location) }}" required>
        </div>

        <div class="form-group">
            <label>Insert Company Logo (Optional)</label>
            <div class="file-upload">
                <span class="iconify" data-icon="mdi:image-plus"></span>
                <input type="file" name="company_logo" id="company_logo" accept="image/*" onchange="previewLogo(event)">
                <span class="upload-text">Choose File</span>
            </div>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone_number" value="{{ old('phone_number', $offer->phone_number) }}">
        </div>

        <div class="form-group">
            <label>Website URL (Optional)</label>
            <input type="url" name="website_url" value="{{ old('website_url', $offer->website_url) }}">
        </div>

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $offer->title) }}" required>
        </div>

        <div class="form-group">
            <label>Describe Your Offer</label>
            <textarea name="description" rows="4" required>{{ old('description', $offer->description) }}</textarea>
        </div>

        <div class="button-group" style="width:250px; text-align:center;  justify: center;">
        <button type="submit" class="submit-button" >Update</button>
        <a href="{{ route('pages.offers') }}" class="reset-button" >Cancel</a>
        </div>

    </form>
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
