@if(session('success'))
    <div id="alert" class="alert alert-success alert-dismissible d-flex align-items-center fade show">
        <i class="fa-solid fa-circle-check"></i>    
        <strong class="mx-2"> !Éxito!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <script>
        setTimeout(function(){
            // Declarar variable para almacenar el elemento de alerta
            let alerta = document.getElementById('alert');

            // Validar si la alerta existe 
            if(alerta){
                // Quitar la clase "show" para ocultar la alerta después de 3 segundos
                alerta.classList.remove('show');
                // Agregar animación 
                alerta.classList.add('fade');
                // Eliminar el elemento del DOM después de la animación
                setTimeout(() => alerta.remove(), 500)
            }
        }, 3000);
    </script>
@endif
@if(session('error'))
    <div id="alert-error" class="alert alert-danger alert-dismissible d-flex align-items-center fade show">
        <i class="fa-solid fa-circle-exclamation"></i>
        <strong class="mx-2"> !Error!</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <script>
        setTimeout(function(){
            // Declarar variable para almacenar el elemento de alerta
            let alerta = document.getElementById('alert-error');

            // Validar si la alerta existe 
            if(alerta){
                // Quitar la clase "show" para ocultar la alerta después de 3 segundos
                alerta.classList.remove('show');
                // Agregar animación 
                alerta.classList.add('fade');
                // Eliminar el elemento del DOM después de la animación
                setTimeout(() => alerta.remove(), 500)
            }
        }, 3000);
    </script>
@endif