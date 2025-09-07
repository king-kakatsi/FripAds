<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>login</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-white md:bg-gray-100 "> @include('components.header')

  @auth

  @else

  <div class="flex items-center justify-center h-screen">
    <form action="{{Route ('login_controller')}}" method="post" class="bg-white shadow-none rounded-2xl p-6 md:shadow-lg self-center w-[350px]">
    @csrf
    @method('POST')

      <div class="flex items-center justify-center">
        <img src="{{ asset('img/logologin.png')}}" class="w-10 h-10" alt="">
      </div>

        <h1 class="text-pink-800 font-bold text-2xl mb-6 text-center mt-4">Welcome Back</h1>

      <br>

      <div class="flex flex-col">
        <label for="email" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] focus:outline-none">Email</label>
        <input type="email" class="w-full border rounded-sm border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300 " name="email" id="email" placeholder="Email"><br>
        @error('email')
          <span class="text-sm text-red-600 mt-[-20px] mb-5" > {{$message}} </span>
        @enderror
      </div>

      <div class="flex flex-col">
        <label for="password" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] focus:outline-none">Password</label>
        <input type="password" class="w-full border rounded-sm border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" name="password" id="password" placeholder="Password"><br>
      @error('password')
        <span class="text-sm text-red-600 mt-[-20px] mb-5"> {{$message}} </span>
      @enderror

      <div class="flex items-center justify-between mt-4">
          <label class="inline-flex items-center text-sm">
            <input type="checkbox" name="remember" class="mr-2">
            Remember me
          </label>
        </div>

      <button type="submit" class="bg-pink-300 py-1 my-3 mx-0 w-full rounded-lg mt-6">Login</button>

      <p class="mt-3 mr-2 text-gray-500 text-center text-sm"> Or creat account ? <a href="{{route('register')}}" class="text-pink-500 hover:underline font-bold ml-1"> Sign up </a></p>

    </form>
  </div>


  @endauth


  </body>
</html>

