<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold mb-6 text-center">Student Details</h1>

    <div class="bg-white p-6 rounded shadow-md max-w-md mx-auto">
        <p class="mb-3"><strong>Name:</strong> {{ $student->name }}</p>
        <p class="mb-3"><strong>Email:</strong> {{ $student->email }}</p>
        <p><strong>Created At:</strong> {{ $student->created_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="text-center mt-6">
        <a href="{{ route('students.index') }}" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">Back to List</a>
    </div>
</div>

</body>
</html>
