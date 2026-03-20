<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zotel Stay - Booking Engine</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">

    <div class="max-w-6xl mx-auto py-12 px-4">
        <header class="mb-10 text-center">
            <h1 class="text-4xl font-bold text-indigo-700">Zotel Stay</h1>
            <p class="text-gray-500 mt-2">Find your perfect stay in seconds.</p>
        </header>

        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 mb-8">
            <form action="{{ route('search') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-400 mb-1">Check In</label>
                    <input type="date" 
                        name="check_in" 
                        value="{{ old('check_in', request('check_in', now()->format('Y-m-d'))) }}" 
                        class="w-full border rounded-lg p-2 focus:ring-2 
                        @error('check_in') 
                            border-red-500 focus:ring-red-500 
                        @else 
                            border-gray-200 focus:ring-indigo-500 
                        @enderror">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-400 mb-1">Check Out</label>
                    <input type="date" 
                        name="check_out" 
                        value="{{ old('check_out', request('check_out', now()->addDay()->format('Y-m-d'))) }}" 
                        class="w-full rounded-lg p-2 border transition duration-150 ease-in-out focus:ring-2 
                        @error('check_out') 
                                border-red-500 focus:ring-red-500 
                        @else 
                                border-gray-200 focus:ring-indigo-500 
                        @enderror">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-400 mb-1">Guests</label>
                    <select name="guests" class="w-full border-gray-200 rounded-lg p-2">
                        @for($i=1; $i<=3; $i++)
                            <option value="{{ $i }}" {{ request('guests') == $i ? 'selected' : '' }}>{{ $i }} Adult{{ $i > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-400 mb-1">Meal Plan</label>
                    <select name="meal_plan" class="w-full border-gray-200 rounded-lg p-2">
                        <option value="room_only">Room Only</option>
                        <option value="breakfast">Breakfast Included</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 rounded-lg transition">
                        Search
                    </button>
                </div>
            </form>
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-400 p-4 my-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">There were errors with your search:</h3>
                            <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($results ?? [] as $room)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 flex flex-col {{ $room['status'] === 'Sold Out' ? 'opacity-60' : '' }}">
                    <div class="h-48 bg-gray-200 relative">
                        <img src="{{ $room['image_url'] }}" class="object-cover w-full h-full" alt="{{ $room['name'] }}">
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $room['status'] === 'Available' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $room['status'] }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-6 flex-grow">
                        <h2 class="text-2xl font-bold mb-2">{{ $room['name'] }} Room</h2>
                        <p class="text-gray-500 text-sm mb-4">Max Capacity: 3 Adults. Features high-speed Wi-Fi and modern amenities.</p>
                        
                        <div class="flex justify-between items-end">
                            <div>
                                <span class="text-3xl font-extrabold text-indigo-600">${{ $room['total_stay_price'] }}</span>
                                <span class="text-gray-400 text-sm">/ total</span>
                            </div>
                            @if($room['status'] === 'Available')
                                <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-indigo-700">Select</button>
                            @else
                                <button disabled class="bg-gray-200 text-gray-400 px-6 py-2 rounded-lg cursor-not-allowed">Sold Out</button>
                            @endif
                        </div>

                        @if(!empty($room['applied_discounts']))
                            <div class="mt-4 pt-4 border-t border-dashed border-gray-200">
                                @foreach($room['applied_discounts'] as $discount)
                                    <div class="flex justify-between text-sm text-green-600 italic">
                                        <span>{{ $discount['label'] }}</span>
                                        <span>-${{ $discount['value'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                @if(request()->has('check_in'))
                    <div class="col-span-2 text-center py-12">
                        <p class="text-gray-400 text-lg">No rooms found for these dates or guest count.</p>
                    </div>
                @endif
            @endforelse
        </div>
    </div>

</body>
</html>