<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Add New Product</h3>
            </div>

            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please correct these errors:</strong>

                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Category</label>

                        <select name="category_id" class="form-select" required>
                            <option value="">-- Select Category --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Product Name</label>

                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" maxlength="150"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">SKU</label>

                        <input type="text" name="sku" class="form-control" value="{{ old('sku') }}" maxlength="50"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>

                        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Product Image</label>

                        <input type="file" name="image" id="image"
                            class="form-control @error('image') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp">

                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Allowed formats: JPG, JPEG, PNG, WebP. Maximum size: 2 MB.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price (USD)</label>

                        <input type="number" name="price_usd" class="form-control" value="{{ old('price_usd') }}"
                            min="0" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stock Quantity</label>

                        <input type="number" name="stock_quantity" class="form-control"
                            value="{{ old('stock_quantity', 0) }}" min="0" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select" required>
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Save Product
                        </button>

                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

</body>

</html>