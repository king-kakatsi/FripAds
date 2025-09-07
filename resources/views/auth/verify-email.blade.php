<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<body>


</body>
</html>

<div class="flex items-center justify-center mx-auto mt-20 self-center w-[350px] h-[40hv] flex-col">
    @if (session('message'))
        <p class="text-white bg-green-600 py-2 px-10 mb-10 rounded-sm"> {{ session('message') }} </p>
    @endif

    <h1 class="text-pink-800 font-bold text-2xl mb-6 text-center">Please verify your email</h1>

    <p class="text-gray-700 text-center">We've sent a verification link to your email. Click the link to verify your account.</p>

    <form action="{{ route('verification.send') }}" method="POST">
        @csrf
        <input type="submit" class="bg-pink-300 py-1 my-3 px-20 w-full rounded-lg" value="Resend verification email">
    </form>
</div>
