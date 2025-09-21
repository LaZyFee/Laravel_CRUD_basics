<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Vite (Tailwind / JS) -->
    @vite('resources/css/app.css')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
</head>

<body>
    <div class="container mx-auto mt-10">
        <div class="flex justify-between my-5">
            <h2 class="text-xl font-semibold text-red-500">Edit</h2>
            <a href="/" class="bg-green-600 text-white rounded py-2 px-4">Back to home</a>
        </div>

        <div class="max-w-md mx-auto bg-white shadow-md rounded-xl p-6">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Edit Your Item</h2>

            <form method="post" action="{{ route('update', $ourPost->id) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" id="name" name="name" value="{{ $ourPost->name }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                        placeholder="Enter name">
                </div>
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <input id="description" name="description" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                        value="{{ $ourPost->description }}">
                    </input>
                </div>
                @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <!-- File Upload -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Select Image</label>
                    <input type="file" id="image" name="image"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <!-- Submit -->
                <div>
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg py-2 px-4 transition">
                        Submit
                    </button>
                </div>
            </form>
        </div>


    </div>

</body>

</html>