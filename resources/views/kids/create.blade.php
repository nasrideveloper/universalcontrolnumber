<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Kid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Add New Kid</h1>
        
        <form action="{{ route('kids.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Kid's Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="parent_name" class="form-label">Parent's Name</label>
                <input type="text" class="form-control" id="parent_name" name="parent_name" required>
            </div>
            <div class="mb-3">
                <label for="age" class="form-label">Age</label>
                <input type="number" class="form-control" id="age" name="age" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="{{ route('kids.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>