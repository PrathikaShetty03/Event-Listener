<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create the Blog Post</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Create the Blog Post</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('post.store') }}" method="POST">
            @csrf

            <!-- Post Title -->
                <div class="mb-3">
                    <label for="title" class="form-label">Post Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="Enter post title"
                        value="{{ old('title') }}">
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Post Content -->
                <div class="mb-3">
                    <label for="content" class="form-label">Post Content</label>
                    <textarea
                        id="content"
                        name="content"
                        rows="6"
                        class="form-control @error('content') is-invalid @enderror"
                        placeholder="Write your post content here...">{{ old('content') }}</textarea>
                    @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Create the Post</button>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

