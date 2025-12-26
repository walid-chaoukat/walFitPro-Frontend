<x-layout> 
    <h1 class="text-3xl font-bold text-red-700 mb-6">Film Details</h1>

    <div class="bg-white shadow-lg rounded-lg p-6 border border-red-200 ">
        <p class="text-gray-900 font-semibold mb-2"><strong>ID:</strong> {{$film->id}}</p>
        <p class="text-gray-900 font-semibold mb-2"><strong>Title:</strong> {{$film->Title}}</p>
        <p class="text-gray-900 font-semibold mb-2"><strong>Year:</strong> {{$film->Year}}</p>
        <p class="text-gray-700 mb-2"><strong>Description:</strong> {{$film->Description}}</p>
        <p class="text-gray-700 mb-4 capitalize">
            <strong>Category:</strong>
            @foreach($film->categories as $category)
                {{ $category->Name }} @if(!$loop->last)| @endif
            @endforeach
        </p>    
        <form action="/films/destroy/{{$film->id}}" method="POST" class="flex justify-start space-x-4">
            @csrf 
            @method("DELETE")
            <a href="/films" 
               class="bg-gray-500 text-white px-5 py-2 rounded hover:bg-gray-600 text-sm">Cancel</a>
            <a href="/films/edit/{{$film->id}}" 
               class="bg-yellow-500 text-white px-5 py-2 rounded hover:bg-yellow-600 text-sm">Edit</a>
            <button type="submit"  onclick="return confirm('Are You sure ?')"
                    class="bg-red-500 text-white px-5 py-2 rounded hover:bg-red-600 text-sm">Delete</button>
        </form>
    </div> 
    
</x-layout>