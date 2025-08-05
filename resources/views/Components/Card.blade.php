<div class="container mx-auto px-4 py-12 z-10">
    <div class="">
        
        <div class="bg-gradient-to-br from-purple-700/80 via-blue-600/70 to-indigo-500/80 rounded-2xl shadow-2xl p-8 flex flex-col items-center transition-transform hover:scale-105 hover:shadow-3xl duration-300 border border-purple-400/30">
            <div class="bg-white rounded-full p-2 shadow-lg mb-5">
                <img src="https://avatars.githubusercontent.com/u/9919?s=200&v=4" alt="Logo" class="w-20 h-20 rounded-full border-4 border-purple-400 shadow-md">
            </div>
            <h2>
                {{$title}}<span class="text-blue-200">PHP</span>
            </h2>
            <p >
                {{ $description }}
            </p>
            <a href="{{$url}}" target="_blank" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-yellow-600 to-yellow-500 text-white rounded-full shadow-lg hover:from-yellow-700 hover:to-yellow-600 transition-all duration-300 font-semibold text-base">
                Aprende más
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
       
        
        
    </div>
</div>