<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Records</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6 text-center">User Records</h1>

        @foreach ($records as $user)
            <div class="bg-white rounded-xl shadow-md p-6 mb-4 hover:shadow-lg transition duration-300">
                <h2 class="text-xl font-semibold text-blue-600">{{ $user['name'] }}</h2>
                <p class="text-gray-700">Email: <span class="font-medium">{{ $user['email'] }}</span></p>
                <p class="text-gray-700">Phone: <span class="font-medium">{{ $user['phone'] }}</span></p>
            </div>
        @endforeach
    </div>

</body>
</html>
