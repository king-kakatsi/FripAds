{{-- @php
    dd($errors);
@endphp --}}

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
<body>

    @include('components.header')

    @if(Auth::check() && (Auth::id() === $product->author_id || Auth::user()->is_admin))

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

<div class=" container flex items-center justify-center py-20 bg-gray-100 flex-col">

<form class="bg-white rounded-2xl p-6 shadow-lg self-center w-[350px]" action="{{ Route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h1 class="text-pink-800 font-bold text-2xl mb-6 text-center">Create Ad</h1>

            <div class="flex flex-col mt-4 mb-6">
                <label for="title" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] ">title</label>

                <input class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" type="text" id="title" name="title" value="{{ old('title') ?? $product->title}}" placeholder="Enter the title" required/>

            </div>

            <div class="flex flex-col mt-4 mb-6">

                <label for="category" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] ">category</label>

                <select name="category_id" id="category" class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300">

                    <option value="0" disabled selected>Choose a category</option>

                    @if($categories->count() > 0)
                    @foreach ($categories as $category)

                    <option value="{{ old('category') ?? $category->id}}" {{
                        old('category') === $category->id ||
                    $product->category_id === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach

                    @else
                    <option disabled> -- No category -- </option>
                    @endif
                </select>

            </div>



            <div>
                <label for="picture" class="block font-medium">Image:</label>
                <input type="file" class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" name="picture[]" id="picture" accept="image/*" multiple>
            </div>



            <div class="flex flex-col mt-4 mb-6">

                <label for="description" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px]">description</label>

                <textarea class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" name="description" id="description" cols="30" rows="10" placeholder="Enter product description">{{ old('description') ?? $product->description }}</textarea>

            </div>

            <div class="flex flex-col mt-4 mb-6">

                <label for="price" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] ">price</label>
                <input type="number" class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" name="price" id="price" placeholder="Enter price" value="{{ old('price') ?? $product->price }}" required/>

            </div>

            <div class="flex flex-col mt-4 mb-6">

                <label for="location" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] ">location</label>
                <input type="text" class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" name="location" id="location" placeholder="Enter location" value="{{ old('location') ??$product->location }}" required/>

            </div>

            <div class="flex flex-col mt-4 mb-6">

                <label for="color" class="text-gray-400 text-[1px] w-[1px] m-[-1px] p-[-1px] ">color</label>
                <input type="text" class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300" name="color" id="color" placeholder="Enter color" value="{{ old('color') ?? $product->color }}" required/>

            </div>

            <input class="bg-pink-300 py-1 my-3 mx-0 w-full rounded-lg" type="submit" name="submit" value="Create"/>

</form>

@else

<p>Oops! It seems you can't access this page. Check if you're logged in or if you're the owner of this post.</p>
@endif

</body>

