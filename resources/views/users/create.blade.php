<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Create User</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

    @auth

    @if(auth()->user()->is_admin)

    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="p-4">
        <a href="{{ route('users.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
    </div>

    <div class="flex items-center justify-center mt-6">

        <form class="bg-white rounded-2xl p-6 shadow-lg w-[350px]" 
              action="{{ route('users.store') }}" 
              method="POST">
            @csrf

            <h1 class="text-pink-800 font-bold text-2xl mb-6 text-center">Create User</h1>

            {{-- Username --}}
            <div class="flex flex-col mb-4">
                <label for="username" class="sr-only">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username"
                       value="{{ old('username') }}"
                       class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" />
                @error('username')
                    <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Email --}}
            <div class="flex flex-col mb-4">
                <label for="email" class="sr-only">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email"
                       value="{{ old('email') }}"
                       class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" />
                @error('email')
                    <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Phone --}}
            <div class="flex flex-col mb-4">
                <label for="phone" class="sr-only">Phone</label>
                <input type="text" id="phone" name="phone" placeholder="Enter your phone number"
                       value="{{ old('phone') }}"
                       class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" />
                @error('phone')
                    <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password --}}
            <div class="flex flex-col mb-4">
                <label for="password" class="sr-only">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password"
                       class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" />
                @error('password')
                    <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="flex flex-col mb-4">
                <label for="password_confirmation" class="sr-only">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" 
                       placeholder="Confirm password"
                       class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" />
            </div>

            {{-- Is Admin --}}
            <div class="flex flex-col mb-4">
                <label for="is_admin" class="sr-only">Role</label>
                <select name="is_admin" id="is_admin" 
                        class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300">
                    <option value="0" {{ old('is_admin') == 0 ? 'selected' : '' }}>User</option>
                    <option value="1" {{ old('is_admin') == 1 ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            {{-- Submit --}}
            <div class="flex justify-center mt-4">
                <input type="submit" value="Create User"
                       class="bg-pink-300 py-2 w-full rounded-lg cursor-pointer hover:bg-pink-400 transition duration-200" />
            </div>

        </form>
    </div>

 @else
        {{-- Message pour les non-admin et non propriétaire du compte--}}
        <div class="text-center py-10 text-red-600 font-bold">
            Oops! It seems you can't perfom this action.Please check if you have permission to view this page.
        </div>
@endif
@else
    {{-- Message pour les visiteurs non connectés --}}
    <div class="text-center py-10 text-red-600 font-bold">
        Oops! It seems you can't perfom this action.Please check if you're logged in.
    </div>
@endauth

</body>
</html>