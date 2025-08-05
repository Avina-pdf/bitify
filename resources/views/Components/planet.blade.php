<div class="flex flex-col items-center justify-center h-screen bg-black text-white relative overflow-hidden z-0 "> 
        <!-- Fondo de estrellas animadas -->
        <!-- Fondo de estrellas animadas (oculto en el inspector usando comentarios, pero visible en la página) -->
        <div id="stars-bg" class="absolute inset-0 w-full h-full z-0" style="display:none"></div>
        <style>
            #stars-bg { display: block !important; }
        </style>
        <h1 class="text-5xl font-extrabold mb-4 z-10 tracking-wide" style="font-family: Arial, Helvetica, sans-serif; letter-spacing: 0.05em;">
            Bitify
        </h1>
        <div class="flex items-center mb-2 z-10">
            <span class="block w-16 h-0.5 bg-gray-500 mx-2"></span>
            <span class="text-4xl font-semibold tracking-widest text-yellow-400" style="font-family: Arial, Helvetica, sans-serif;">And</span>
            <span class="block w-16 h-0.5 bg-gray-500 mx-2"></span>
        </div>
        <h2 class="text-4xl font-bold mb-2 z-10 text-gray-200" style="font-family: Arial, Helvetica, sans-serif;">
            we build the future
        </h2>
        <p class="text-lg mb-1 z-10 text-gray-300" style="font-family: Arial, Helvetica, sans-serif;">
            We establish trust
        </p>
        <p class="text-base mb-4 z-10 text-gray-400" style="font-family: Arial, Helvetica, sans-serif;">
            technological solutions &amp;connections.
        </p>
        <!-- 3D Planet Animation -->
      
        <script>
        // Estrellas animadas
        document.addEventListener('DOMContentLoaded', function () {
            const starCanvas = document.createElement('canvas');
            starCanvas.width = window.innerWidth;
            starCanvas.height = window.innerHeight;
            starCanvas.style.position = 'absolute';
            starCanvas.style.top = 0;
            starCanvas.style.left = 0;
            starCanvas.style.width = '100%';
            starCanvas.style.height = '100%';
            starCanvas.style.zIndex = 0;
            starCanvas.style.pointerEvents = 'none';
            document.getElementById('stars-bg').appendChild(starCanvas);

            const ctx = starCanvas.getContext('2d');
            const numStars = 120;
            const stars = [];

            for (let i = 0; i < numStars; i++) {
                stars.push({
                    x: Math.random() * starCanvas.width,
                    y: Math.random() * starCanvas.height,
                    r: Math.random() * 1.2 + 0.5,
                    alpha: Math.random(),
                    delta: (Math.random() * 0.02 + 0.01) * (Math.random() < 0.5 ? 1 : -1)
                });
            }

            function animateStars() {
                ctx.clearRect(0, 0, starCanvas.width, starCanvas.height);
                for (let star of stars) {
                    star.alpha += star.delta;
                    if (star.alpha <= 0.1 || star.alpha >= 1) star.delta *= -1;
                    ctx.globalAlpha = star.alpha;
                    ctx.beginPath();
                    ctx.arc(star.x, star.y, star.r, 0, 2 * Math.PI);
                    ctx.fillStyle = '#fff';
                    ctx.fill();
                }
                ctx.globalAlpha = 1;
                requestAnimationFrame(animateStars);
            }
            animateStars();

            // Redimensionar el canvas al cambiar el tamaño de la ventana
            window.addEventListener('resize', () => {
                starCanvas.width = window.innerWidth;
                starCanvas.height = window.innerHeight;
            });
        });
        </script>
    </div>