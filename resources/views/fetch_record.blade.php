
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Student Record</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

    @include('include.header')

    <div class="container mt-3">
        <h2>Manage Student Record</h2>

        <a href="{{ route('add') }}" class="btn btn-primary" style="float:right;">Add Student</a>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->address }}</td>

                    <td>
                        <a href="{{ route('edit', $student->id) }}" class="btn btn-danger">Edit</a>

                        <a href="{{ route('delete', $student->id) }}" class="btn btn-warning">Delete</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
