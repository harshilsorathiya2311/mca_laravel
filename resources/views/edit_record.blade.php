
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Student Record</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

    @include('include.header')

    <div class="container mt-5">
        <h3>Edit Student Form</h3>

        <form action="{{ route('update', $student->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" value="{{ $student->email }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone No:</label>
                <input type="text" name="phone" class="form-control" value="{{ $student->phone }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Address:</label>
                <input type="text" name="address" class="form-control" value="{{ $student->address }}" required>
            </div>

            <button type="submit" class="btn btn-success">Update</button>

            <a href="{{ route('fetch') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>

</body>
</html>
