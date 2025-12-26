<x-layout> 
    <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-red-600 mb-6">Add Film</h1>
        <form action="/films/store" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                <input type="text" id="title" name="Title" value="{{ old('Title') }}" 
                    class="w-full p-2 border border-gray-300 rounded-md bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-600">
                @error("Title")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        
            <div>
                <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                <input type="text" id="year" name="Year" value="{{ old('Year')}}" 
                    class="w-full p-2 border border-gray-300 rounded-md bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-600">
                @error("Year")
                <p class="mt-1 text-sm text-red-600">The year field must be a real year.</p>
                @enderror
            </div>
        
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="Description" cols="30" rows="10" 
                    class="w-full p-2 border border-gray-300 rounded-md bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-600 h-[160px]">{{ old("Description") }}</textarea>
                @error("Description")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div> 
        
            @if($categories->isNotEmpty()) 
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                <select id="category_id" name="categories[]"  multiple
                    class="w-full p-2 border border-gray-300 rounded-md bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-600">
                    <option value="" disabled selected>Select a category</option>
                    @foreach($categories as $category) 
                        <option value="{{$category->id}}">{{$category->Name}}</option> 
                    @endforeach
                </select>  
                @error("categories")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div> 
            @endif
        
            <div>
                <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-red-600">
                    Add Film
                </button>
            </div>
        </form>
        
    </div>
    
    
</x-layout>