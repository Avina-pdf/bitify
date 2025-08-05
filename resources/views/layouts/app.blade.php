<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bitify So</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

</head>

<body>

    <nav class="bg-white p-4 shadow-md  w-full z-30     "> 
        <div class="container mx-auto flex ">
            
            <img src="https://avatars.githubusercontent.com/u/9919?s=200&v=4" alt="Logo" class="w-10 h-10 rounded-full shadow-md border-2 ">
            <a href="#" class="text-black  text-3xl font-bold px-10">bitify</a>
            <div class="ml-auto flex space-x-4">
                <a href="{{ url('/index') }}" class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-100 transition-colors">Inicio</a>
                <a href="{{ url('/formulario') }}" class="px-4 py-2 text-gray-700 border border-gray-300 rounded hover:bg-gray-100 transition-colors">Contact us </a>
                <a href="{{ url('/Calculadora') }}" class="text-black-300 hover:bg-gray-300 px-3 py-2 shadow rounded bg-grandient-purple-to-r from-purple bg-gradient-to-r from-yellow-600 to-yellow-500 text-white rounded-full shadow-lg hover:from-yellow-700 ">Calculadora</a>

            </div>
        </div>
    </nav>
    @yield('content')
</body>

</html>