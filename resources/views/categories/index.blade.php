<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Category Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container-fluid p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Category Management</h1>

            {{-- @if(auth()->user()->isAdmin())
            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-lg">
                + Add Category
            </a>
            @endif --}}


            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-lg">
                + Add Category
            </a>
        </div>
    </div>

    {{-- show the user's email, role ID, role name, and whether they are an admin or not. --}}
    <div class="alert alert-info">
        Email: {{ auth()->user()->email }} <br>
        Role ID: {{ auth()->user()->role_id }} <br>
        Role Name: {{ auth()->user()->role?->role ?? 'No role assigned' }} <br>
        Is Admin: {{ auth()->user()->isAdmin() ? 'YES' : 'NO' }}
    </div>
    {{-- end comment for above block code --}}

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    {{-- <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Status</th>

                            @if(auth()->user()->isAdmin())
                            <th>Actions</th>
                            @endif
                        </tr>
                    </thead> --}}

                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $categories->firstItem() + $loop->index }}</td>

                                <td>{{ $category->category }}</td>

                                <td>{{ $category->description }}</td>

                                <td>
                                    @if($category->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this category?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    No categories found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $categories->links() }}

        </div>
    </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>