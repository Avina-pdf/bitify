@extends('layouts.app')
@section('content')

    <div>


       
         
        <form action="{{ route('formulario.enviar') }}" method="POST" class="max-w-md mx-auto mt-10 p-8 bg-white rounded-lg shadow-lg">
            @csrf
            <div class="mb-6">
                <label for="nombre" class="block mb-2 font-semibold text-gray-700">Nombre:</label>
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    required 
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('nombre') }}"
                >
            </div>
        <div class="mb-6">
            <label for="telefono" class="block mb-2 font-semibold text-gray-700">Teléfono:</label>
            <input 
                type="Number" 
                id="telefono" 
                name="telefono" 
                required 
                class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Ej: 555-123-4567"
                value="{{ old('telefono') }}"
            >
        </div>
            <div class="mb-6">
                <label for="email" class="block mb-2 font-semibold text-gray-700">Correo electrónico:</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-blue-500">
                        <svg width="20" height="20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="20" height="20" rx="4" fill="#f1f3f4"/>
                            <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h7A2.5 2.5 0 0 1 16 6.5v7A2.5 2.5 0 0 1 13.5 16h-7A2.5 2.5 0 0 1 4 13.5v-7Zm1.75.75 5.25 3.5 5.25-3.5" stroke="#007bff" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="ejemplo@correo.com"
                        value="{{ old('email') }}"
                    >
                </div>
            </div>

            <button type="submit" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded transition duration-150">
                Enviar
            </button>

            @if (session('success'))
                <div class="mt-6">
                    <x-Alert type="success">
                        <x-slot name="title"></x-slot>
                    </x-Alert>
                </div>
            @endif

            {{-- Mostrar errores de validación --}}
            @if ($errors->any())
                <div class="mt-6 text-red-700 bg-red-100 border border-red-300 px-4 py-3 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>
    </div>
@endsection
