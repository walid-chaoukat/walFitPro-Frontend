<x-layout>  
    <div class="bg-white shadow-md rounded-lg p-6 border border-red-200">
    <h1 class="text-3xl font-bold text-red-700 mb-6">Films</h1>
    <div> 
        @if($categories->isNotEmpty())
        <form action="/films/filter" method="POST" class="flex items-center gap-3 p-4 border border-red-200 rounded-lg bg-white shadow-sm">
            @csrf
            <div class="relative">
                <select  name="categories" 
                        class="p-2.5 border border-red-300 rounded-md text-black focus:ring focus:ring-red-400 focus:border-red-500">
                    <option value="" selected>All</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->Name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit"  
                    class="px-4 py-2 bg-red-500 text-white font-bold rounded-md hover:bg-red-600 focus:outline-none focus:ring focus:ring-red-300">
                <i class="fa-solid fa-magnifying-glass"></i> Search
            </button>
        </form>
    @endif
    
    </div>
    <div class="overflow-x-auto">
        @if($films->isNotEmpty())
        <table class="table-auto w-full border-collapse border border-red-200 shadow-lg rounded-lg">
            <thead class="bg-red-600 text-white">
                <tr>
                    <th class="px-4 py-3 border border-red-300">ID</th>
                    <th class="px-4 py-3 border border-red-300">Title</th>
                    <th class="px-4 py-3 border border-red-300">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white"> 
                @foreach($films as $film)
                <tr class="hover:bg-red-50">
                    <td class="px-4 py-3 text-gray-900 border border-red-300">{{$film->id}}</td>
                    <td class="px-4 py-3 text-gray-700 border border-red-300">{{$film->Title}}</td>
                    <td class="px-4 py-3 text-center border border-red-300">
                        <div class="flex justify-center space-x-4">
                            <a href="/films/{{$film->id}}" 
                               class="bg-blue-500 text-white px-5 py-2 rounded hover:bg-blue-600 text-sm">Show</a>
                            <a href="/films/edit/{{$film->id}}" 
                               class="bg-yellow-500 text-white px-5 py-2 rounded hover:bg-yellow-600 text-sm">Edit</a>
                           <form method="POST" action="/films/destroy/{{$film->id}}">  
                            @csrf 
                            @method("DELETE")
                            <button type="submit" onclick="return confirm('Are You sure ?')" 
                                class="bg-red-500 text-white px-5 py-2 rounded hover:bg-red-600 text-sm">Delete</button>
                           </form>
                        </div>
                    </td>
                </tr>
                @endforeach 
            </tbody>
        </table>  
        @else  
        <p class="text-center text-red-500 font-semibold">No Films Found !! </p>
        @endif
         
    </div>  
    {{-- {{}} --}}
</div>

    

</x-layout>