<!DOCTYPE html>
<html>
<head>
    <title>Library System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- NAVBAR -->
<nav class="bg-blue-600 p-4 text-white flex justify-between">
    <div>
        <a href="/dashboard" class="font-bold">Library System</a>
    </div>

    <div>
        <form method="POST" action="/logout">
            @csrf
            <button class="bg-red-500 px-3 py-1 rounded">Logout</button>
        </form>
    </div>
</nav>

<!-- CONTENT -->
<div class="p-6">
    @yield('content')
</div>

</body>
</html>