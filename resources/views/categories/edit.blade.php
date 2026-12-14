<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Category</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow-sm">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Edit Category</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('categories.update', $category->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="category" class="form-control"
                            value="{{ old('category', $category->category) }}">

                        @error('category')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                            class="form-control">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', $category->status) == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status', $category->status) == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning">
                        Update Category
                    </button>

                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

                {{-- <div class="mb-3">
                    <label for="status" class="form-label">Status</label>

                    <select name="status" id="status" class="form-select">
                        <option value="1" {{ old('status', isset($category) ? $category->status : 0) == 1 ? 'selected' :
                            '' }}>
                            Active
                        </option>

                        <option value="0" {{ old('status', isset($category) ? $category->status : 0) == 0 ? 'selected' :
                            '' }}>
                            Inactive
                        </option>
                    </select>
                </div> --}}


            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>