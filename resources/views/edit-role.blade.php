<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Role</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h2>Edit Role</h2>

    <form action="{{ route('roles.update', $role->id) }}" method="POST" class="mx-auto" style="max-width: 500px;">
        @csrf
        @method('PUT')
        <fieldset class="border p-3 rounded">
        <div class="mb-3">
            <label for="name" class="form-label">Role:</label>
            <input type="text" id="name" name="name" value="{{ $role->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description:</label>
            <input type="text" id="description" name="description" value="{{ $role->description }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary me-2">Update</button>
        <a href="{{ route('roles.view') }}" class="btn btn-secondary">Cancel</a>
     </fieldset>
    </form>
</div>

</body>
</html>

