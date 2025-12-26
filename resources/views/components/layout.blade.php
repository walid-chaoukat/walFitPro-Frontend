<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WalFilm</title>
    <script src="https://cdn.tailwindcss.com"></script> 
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Clicker+Script&display=swap" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1; 
        } 
        .theOne{ 
            font-family: 'Clicker Script', cursive;
        }
    </style>
</head>
<body class="bg-red-50 text-gray-900">

    <header class="bg-red-600 text-white shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">
                <a href="/films" class="hover:text-red-300"><span class="theOne text-4xl">W</span>alFilm</a>
            </h1>
            <nav class="space-x-6">
                <a href="/films/create" class="p-2 border border-white rounded-lg hover:bg-white hover:text-red-600 transition">Add Film</a>
            </nav>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        
            {{ $slot }}
    </main>

    <footer class="bg-red-700 text-center text-white py-4">
        <p class="text-sm">© {{ date('Y') }} <span class="theOne">W</span>alFilm. All rights reserved By Walid.</p>
    </footer>

</body>
</html>
