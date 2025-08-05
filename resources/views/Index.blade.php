@extends('layouts.app')
@section('content')


<div>
<div class="">
    <div>
        <x-planet />
    </div>


    
   
</div>






<div class="
flex overflow-x-auto space-x-4 py-4">
<x-Card >
    <x-slot name="title">
        <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-white">Bienvenido a la Aplicación</h2>
    </x-slot>
    <x-slot name="description">
        <p class="text-gray-600 dark:text-gray-300 text-center">Esta es una aplicación de ejemplo para demostrar el uso de Laravel y Tailwind CSS.</p>
    </x-slot>
    <x-slot name="url">
       https://www.github.com/
    </x-slot>
</x-Card>
<x-Card >
    <x-slot name="title">
        <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-white">Bienvenido a la Aplicación</h2>
    </x-slot>
    <x-slot name="description">
        <p class="text-gray-600 dark:text-gray-300 text-center">Esta es una aplicación de ejemplo para demostrar el uso de Laravel y Tailwind CSS.</p>
    </x-slot>
    <x-slot name="url">
       https://www.google.com/
    </x-slot>
</x-Card>
<x-Card >
    <x-slot name="title">
        <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-white">Bienvenido a la Aplicación</h2>
    </x-slot>
    <x-slot name="description">
        <p class="text-gray-600 dark:text-gray-300 text-center">Esta es una aplicación de ejemplo para demostrar el uso de Laravel y Tailwind CSS.</p>
    </x-slot>
    <x-slot name="url">
       https://www.google.com/
    </x-slot>
</x-Card>





</div>
<div  class="flex justify-center mt-7 bg-black *: z-0 w-full ">
    <h1>s</h1>



</div>

@endsection