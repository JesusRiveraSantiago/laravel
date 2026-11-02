<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Hello - @yield('titulo','Titulo General')</title>
    @include('layouts.css')  
</head>
<body>


   @include('layouts.menu')


    <!-- INICIO CONTENIDO -->
    <main>

        <div class="container-fluid bg-secondary text-white">
            <div class="container py-3">
                <div class="d-flex justify-content-between align-content-center">
                    <h1 class="display-6">@yield('titulo','Titulo General')</h1>
                    <span>
                        @yield('botones')
                    </span>
                </div>
            </div>
        </div>

        <div class="container py-4">

          @yield('contenido')

        </div>

    </main>
    <!-- FIN CONTENIDO -->


    <!-- INICIO FOOTER -->
    <footer class="container-fluid bg-dark text-white py-3">
        <div class="container">
            <p>Reservados todos los derechos &copy; 2023</p>
        </div>
    </footer>
    <!-- FIN FOOTER -->


    <!-- JS -->
    
    @include('layouts.js')  
    
    
</body>
</html>