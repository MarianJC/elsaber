@extends('layouts.public')

@section('content')
<div class="card mb-4 shadow-sm border-0 rounded-4 p-4">
    <div class="row g-0">
        {{-- Portada --}}
        <div class="col-md-4 text-center p-3">
            <img src="{{ $libro->portada ? asset('storage/' . $libro->portada) : 'https://ui-avatars.com/api/?name=' . urlencode($libro->titulo) }}"
                class="img-fluid rounded-3 shadow-sm" alt="{{ $libro->titulo }}">
        </div>

        {{-- Información del libro --}}
        <div class="col-md-8">
            <div class="card-body">
                <h2 class="card-title fw-bold mb-3">{{ $libro->titulo }}</h2>

                {{-- Autor --}}
                <p class="mb-3 fw-semibold">{{ $libro->autor }}</p>

                {{-- Categorías con badges degradados --}}
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach($libro->categorias as $categoria)
                        <span class="badge text-white" style="background: linear-gradient(90deg, var(--c-accent-1), var(--c-accent-2));">
                            {{ $categoria->nombre }}
                        </span>
                    @endforeach
                </div>

                {{-- Sinopsis --}}
                @if($libro->sinopsis)
                    <h5 class="mt-3 mb-2">Sinopsis</h5>
                    <p class="text-secondary mb-4">{{ $libro->sinopsis }}</p>
                @endif

                {{-- Tarjetas Tipo y Ejemplares --}}
                <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 rounded-4 p-3 text-center">
                            <h6 class="text-muted mb-1">Tipo</h6>
                            <p class="fw-bold mb-0">{{ ucfirst($libro->tipo) }}</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 rounded-4 p-3 text-center">
                            <h6 class="text-muted mb-1">Ejemplares disponibles</h6>
                            <p class="fw-bold mb-0" id="ejemplaresDisponibles">{{ $ejemplaresDisponibles }}</p>
                        </div>
                    </div>
                </div>

                @php
                    $usuario = auth()->user();
                    $hayEjemplares = $libro->ejemplares->where('estado','disponible')->count() > 0;
                    $puedeSolicitar = $hayEjemplares && (!$usuario->bloqueado_hasta || now()->gt($usuario->bloqueado_hasta))
                        && ($usuario->prestamos()->where('estado','activo')->count() + $usuario->solicitudes()->where('estado','pendiente')->count()
                        < ($usuario->hasRole('premium') ? 5 : 2));
                @endphp

                {{-- Botones de acción --}}
                <div class="mt-3 d-flex gap-3 flex-wrap">
                    @if ($libro->tipo === 'fisico' && $puedeSolicitar)
                        <button class="btn btn-lg text-white" style="background: linear-gradient(90deg, var(--c-accent-1), var(--c-accent-2)); border: none;" id="btnSolicitarPrestamo">
                            <i class="fas fa-book-reader me-2"></i>Solicitar préstamo
                        </button>
                    @elseif($libro->tipo === 'fisico')
                        <button class="btn btn-secondary btn-lg" disabled>
                            @if (!$hayEjemplares) No hay ejemplares disponibles
                            @elseif($usuario->bloqueado_hasta && now()->lt($usuario->bloqueado_hasta)) Usuario bloqueado temporalmente
                            @else Límite de préstamos alcanzado
                            @endif
                        </button>
                    @endif

                    @if ($libro->tipo === 'digital' && $libro->drive_file_id)
                        <a href="https://drive.google.com/file/d/{{ $libro->drive_file_id }}/preview" target="_blank"
                            class="btn btn-lg text-white" style="background: linear-gradient(90deg, var(--c-accent-1), var(--c-accent-2)); border: none;">
                            <i class="fas fa-eye me-2"></i>Leer online
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btnSolicitarPrestamo');
    const spanEjemplares = document.getElementById('ejemplaresDisponibles');

    if(btn){
        btn.addEventListener('click', function(){
            btn.disabled = true;
            const originalText = btn.textContent;
            btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span> Reservando...`;

            fetch("{{ route('solicitudes.store', $libro) }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.textContent = originalText;

                if(data.success){
                    toastr.success('Reserva creada correctamente');

                    if(spanEjemplares){
                        let nuevos = parseInt(spanEjemplares.textContent) - 1;
                        spanEjemplares.textContent = nuevos;

                        if(nuevos <= 0){
                            btn.classList.replace('btn-success','btn-secondary');
                            btn.disabled = true;
                            btn.textContent = "No hay ejemplares disponibles";
                        }
                    }
                } else if(data.error){
                    toastr.error(data.error);
                }
            })
            .catch(err=>{
                btn.disabled = false;
                btn.textContent = originalText;
                toastr.error('Ocurrió un error inesperado');
                console.error(err);
            });
        });
    }
});
</script>
@endpush
@endsection
