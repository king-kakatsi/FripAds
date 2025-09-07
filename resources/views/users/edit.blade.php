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

    @if(Auth::user()->is_admin) 

<div class="max-w-md mx-auto mt-10">
    <a href="{{ route('users.index') }}" class="text-pink-600 mb-4 inline-block">&larr; Back to Users</a>

    <div class="bg-white shadow-lg rounded-lg p-6">

        <h2 class="text-2xl font-bold text-center text-pink-800 mb-6">Edit User</h2>

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Username --}}
            <div class="mb-4">
                <label for="username" class="block text-gray-700 mb-1">Username</label>
                <input type="text" id="username" name="username"
                       value="{{ old('username', $user->name) }}"
                       class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:outline-none focus:border-pink-300">
                @error('username')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label for="email" class="block text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email', $user->email) }}"
                       class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:outline-none focus:border-pink-300">
                @error('email')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Phone --}}
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 mb-1">Phone</label>
                <input type="text" id="phone" name="phone"
                       value="{{ old('phone', $user->phone_number) }}"
                       class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:outline-none focus:border-pink-300">
                @error('phone')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label for="password" class="block text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" placeholder="Leave blank to keep current"
                       class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:outline-none focus:border-pink-300">
                @error('password')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password confirmation --}}
            <div class="mb-4">
                <label for="password_confirmation" class="block text-gray-700 mb-1">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       placeholder="Leave blank to keep current"
                       class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:outline-none focus:border-pink-300">
            </div>

            {{-- Is Admin --}}
            <div class="mb-4 flex items-center">
                <input type="checkbox" id="is_admin" name="is_admin" value="1"
                    {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
                    class="mr-2">
                <label for="is_admin" class="text-gray-700">Is Admin</label>
            </div>

            {{-- Submit --}}
            <div class="text-center">
                <button type="submit"
                        class="bg-pink-300 hover:bg-pink-400 text-black font-bold px-6 py-2 rounded-lg shadow">
                    Update User
                </button>
            </div>
        </form>
    </div>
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