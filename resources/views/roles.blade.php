<!DOCTYPE html>
<html lang="en">
<head>
    <title>Roles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4">Roles Details</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Add Role Form --}}
    <form action="{{ route('roles') }}" method="POST" class="mb-4" class="mx-auto" style="max-width: 500px;">
    <fieldset class="border p-3 rounded">

        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Role:</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description:</label>
            <input type="text" id="description" name="description" class="form-control" required>
        </div>

        <div>
            <input type="submit" value="Add Role" class="btn btn-primary me-2">
            <input type="reset" value="Reset" class="btn btn-secondary me-2">
            {{-- Show is a submit, keep as is --}}
            <a href="{{ route('roles.show') }}" class="btn btn-success">Show</a>
        </div>
        </fieldset>
    </form>

    <!-- Search Input -->
<input type="text" id="search" class="form-control" placeholder="Search roles..." autocomplete="off">

<!-- Search Results -->
<ul id="results" class="list-group mt-2"></ul>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#search').on('keyup', function () {
        let query = $(this).val();
        if (query.length > 0) {
            $.ajax({
                url: "{{ route('roles.search') }}",
                method: "GET",
                data: { search: query },
                success: function (data) {
                    let results = $('#results');
                    results.empty();
                    if (data.length > 0) {
                        data.forEach(role => {
                            results.append(`<li class="list-group-item">${role.name}</li>`);
                        });
                    } else {
                        results.append(`<li class="list-group-item text-muted">No roles found</li>`);
                    }
                }
            });
        } else {
            $('#results').empty();
        }
    });
</script>


    <hr>

    {{-- Roles Table --}}
    @if(isset($roles) && $roles->isNotEmpty())
        <h3>Available Roles</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                    <tr>
                        <td>{{ $role->id }}</td>
                        <td>{{ $role->name }}</td>
                        <td>{{ $role->description }}</td>
                        <td>
                            <form action="{{ route('roles.edit', $role->id) }}" method="GET" class="d-inline">
                                <button type="submit" class="btn btn-sm btn-warning">Edit</button>
                            </form>

                            <form action="{{ route('roles.delete', $role->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif(isset($roles))
        <p><strong>No roles found.</strong></p>
    @endif
    <a href="{{ route('home') }}" class="btn btn-dark">Home</a>
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-outline-danger">Logout</button>
    </form>


</div>
</body>
</html>

