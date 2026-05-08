<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center h-screen bg-gray-200">

<div class="bg-white p-8 rounded shadow w-96">

    <h2 class="text-2xl mb-4 font-bold">Login</h2>

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <input type="email" name="email" placeholder="Email"
               class="w-full border p-2 mb-3">

        <input type="password" name="password" placeholder="Password"
               class="w-full border p-2 mb-3">

        <button class="bg-blue-600 text-white w-full p-2 rounded">
            Login
        </button>
    </form>

</div>

</body>
</html>