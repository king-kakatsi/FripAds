
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

{{-- Background changed on mobile --}}
<body class="overflow-x-hidden"> @include('components.header')
<div class=" container flex items-center justify-center h-screen bg-white md:bg-gray-100 flex-col">


    @if (session('message'))
        <div class="flex justify-center mx-auto my-10 self-center w-[350px] flex-col gap-4" >
        <p class="text-white bg-green-600 py-2 px-10 rounded-lg"> {{ session('message') }} </p>
        </div>
    @endif

    @if ($errors->any())

        @foreach($errors->all() as $error)
        <p class="text-white bg-red-600 py-2 px-10 rounded-lg mb-6"> {{ $error }} </p>
        @endforeach
    @endif


        <form class="rounded-2xl p-6 bg-white shadow-none md:shadow-lg self-center w-[350px]" action="{{ Route('register_controller') }}" method="POST">
            @csrf

            <h1 class="text-pink-800 font-bold text-2xl mb-6 text-center">Register</h1>


            <div class="flex flex-col mt-4 mb-6">
                <label for="register_username" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] ">Username</label>
                <input class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" type="text" id="register_username" name="register_username" value="{{old('register_username')}}" placeholder="Enter your username" required/>
            </div>

            <div class="flex flex-col mt-4 mb-6">
                <label for="register_email" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] ">Email</label>
                <input class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" type="email" id="register_email" name="register_email" placeholder="Enter your email" value="{{old('register_email')}}"  required/>
            </div>

            <div class="flex flex-col mt-4 mb-6">
                <label for="register_phone" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] ">Phone number</label>
                <input class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" type="text" id="register_phone" name="register_phone" placeholder="Enter your number" value="{{old('register_phone')}}" />

            </div>

            <div class="flex flex-col mt-4 mb-6">
                <label for="register_password" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] ">Password</label>
                <input class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" type="password" id="register_password" name="register_password" value="{{old('register_password')}}"  placeholder="Enter your password" required/>
                <p class="text-[11px] text-black text-center">At least an uppercase, lowercase, special character, a digit</p>
            </div>

            <div class="flex flex-col mt-4 mb-6">
                <label for="register_confirm_password" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px]">Confirm password</label>
                <input class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" type="password" id="register_confirm_password" name="register_confirm_password" value="{{old('register_confirm_password')}}"  placeholder="Enter again your password" required/>
            </div>


            <div class="flex items-center justify-center flex-col space-x-4 mt-3">
                <input class="bg-pink-300 py-1 my-3 mx-0 w-full rounded-lg" type="submit" name="register-submit" value="Submit"/>

                <p class="text-gray-500 text-sm mr-2" >Already have an account? <a href="/login" class="text-pink-500 hover:underline font-bold ml-1">login</a></p>
            </div>
            <br/>
        </form>

    </div>






</body>

</html>
