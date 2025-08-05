@extends ('layouts.app')
@section ('content')
    <div class="bg-gray-200 p-10  rounded shadow-md w-full  max-w-sm justify-center mx-auto mt-10 hover:bg-gray-300  transition duration-300">
        <h1 class="text-2xl font-bold mb-6 text-center text-blue-600">Calculadora de Suma</h1>
        <form id="sumForm" class="space-y-4">
            <div>
                <label class="block text-gray-700 mb-1" for="num1">Número 1</label>
                <input type="number" id="num1" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-1" for="num2">Número 2</label>
                <input type="number" id="num2" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition">Sumar</button>
            <button type="reset" class="w-full  text-white py-2 rounded hover:bg-gray-400 transition mt-2 bg-gradient-purple-to-r from-purple bg-gradient-to-r from-purple-600 to-blue-600  hover:from-purple-900 hover:to-blue-400">Limpiar</button>
            <button type="multiply" class="w-full bg-green-500 text-white py-2 rounded hover:bg-green-600 transition mt-2">Multiplicar</button>
            <button type="divide" class="w-full bg-red-500 text-white py-2 rounded hover:bg-red-600 transition mt-2">Dividir</button>

        </form>
        <div id="resultado" class="mt-6 text-center text-xl font-semibold text-green-600"></div>
    </div>
    <script>
        document.getElementById('sumForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const num1 = parseFloat(document.getElementById('num1').value) || 0;
            const num2 = parseFloat(document.getElementById('num2').value) || 0;
            const suma = num1 + num2;
            document.getElementById('resultado').textContent = 'Resultado: ' + suma;
        });
    </script>
 
@endsection