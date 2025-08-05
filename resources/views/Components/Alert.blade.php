@props(['type' ])

@php
switch ($type) {
    case 'info':
      $class = 'text-blue bg-blue-100 border-blue-400';
        $span = 'proceso exitoso';
        break;
    case 'success':
        $class = 'text-green bg-green-100 border-green-400';
        $notification = 'Proceso exitoso';
        break;
    case 'warning':
        $class = 'text-yellow bg-yellow-100 border-yellow-400';
        $notification = 'Proceso no exitoso';
        break;
    case 'danger':
       $class = 'text-red bg-red-100 border-red-400';
        $notification = 'Proceso fallido';
        break;
    default:
        $type = 'info';
     
}


@endphp


<div class="flex items-center p-4 mb-4 text-sm rounded-lg shadow {{ $class }}" role="alert">
    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10" stroke-width="2"></circle>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01"></path>
    </svg>
    <span class="font-semibold">{{$title}} "Información" </span>
    <span class="ml-2">{{ $notification }}</span>
</div>
