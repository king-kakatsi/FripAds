<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>



</head>
<body class="w-full p-0 m-0 overflow-x-hidden bg-gray-100">

@include('components.header')

<div class="flex flex-col space-y-10 mx-8 p-4 ">
    <h1 class="text-lg font-bold">Categories</h1>
    <form action="{{ route('categories.create') }}">
        <button class="rounded-lg bg-black text-white w-30 h-10 shadow px-2 shadow-pink-400 " type="submit">Add more</button>
    </form>

</div>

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

<ul>
    @if($categories->count() > 0)
    <div class=" overflow-hidden md:flex-row md:flex-wrap gap-10 md:flex md:mx-30">
    @foreach($categories as $category)
    <div class="mt-10 w-80 md:w-100 self-center flex rounded-2xl shadow-2xl p-10 mx-4 ">
    <li>
         <p class="h-10 font-bold text-2xl">{{ $category->name }}</p>
        <p class="h-10 text-gray-400 text-sm">{{ $category->description ?? 'No description' }}</p>
        <div class="flex gap-5">
        <a class="p-1 w-auto rounded bg-gray-300 text-sm" href="{{ route('categories.edit', $category) }}">Edit</a>
        <form action="{{ route('categories.destroy', $category) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="p-1 w-auto text-white rounded bg-red-500 text-sm" type="submit">Delete</button>
        </form>
        </div>
    </li>
    </div>
    @endforeach
    @else
    <p>No categories found</p>
    </div>
    @endif
</ul>


</body>
</html>
