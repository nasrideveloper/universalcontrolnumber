<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kids Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Kids List</h1>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('kids.create') }}" class="btn btn-primary mb-3">Add New Kid</a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Parent Name</th>
                    <th>Age</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kids as $kid)
                    <tr>
                        <td>{{ $kid->name }}</td>
                        <td>{{ $kid->parent_name }}</td>
                        <td>{{ $kid->age }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>