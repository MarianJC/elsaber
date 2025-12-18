@extends('layouts.public')

@section('content')
    <div class="row">
        {{-- Sidebar --}}
        <div class="col-md-3">
            @include('usuario.sidebar')
        </div>

        <div class="col-md-9">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">

                    <div class="card pago-card border-0 rounded-4 shadow-sm">
                        <div class="card-body p-4">

                            {{-- Encabezado --}}
                            <div class="text-center mb-4">
                                <div class="pago-icon mb-3">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <h4 class="fw-bold mb-1">Pago en línea</h4>
                                <p class="text-muted small mb-0">
                                    Completa el pago de forma segura
                                </p>
                            </div>

                            {{-- Resumen --}}
                            <div class="resumen rounded-4 p-3 mb-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold text-muted">
                                        Monto a pagar
                                    </span>
                                    <span class="precio">S/ 10.00</span>
                                </div>
                            </div>

                            {{-- Formulario --}}
                            <form action="{{ route('usuario.premium') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">
                                        Nombre del titular
                                    </label>
                                    <input type="text" name="nombre" class="form-control" placeholder="Juan Pérez"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">
                                        Número de tarjeta
                                    </label>
                                    <input type="text" name="tarjeta" class="form-control"
                                        placeholder="1234 5678 9012 3456" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-semibold">
                                            Fecha de vencimiento
                                        </label>
                                        <input type="text" name="vencimiento" class="form-control" placeholder="MM/AA"
                                            required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-semibold">
                                            CVV
                                        </label>
                                        <input type="password" name="cvv" class="form-control" placeholder="123"
                                            required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-pagar w-100 py-2 rounded-3 mt-3">
                                    <i class="fas fa-lock me-2"></i>
                                    Pagar S/ 10.00
                                </button>
                            </form>

                            {{-- Seguridad --}}
                            <div class="text-center mt-4 small text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Pago seguro • Datos protegidos
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection


@push('css')
    <style>
        :root {
            /* Base oscura */
            --c-1: #021328;
            --c-2: #02162d;

            /* Acentos claros */
            --c-accent-1: #67abbf;
            --c-accent-2: #8BBFCE;
            --c-accent-3: #eff7f7;

            /* Fondo panel */
            --bg-panel: #F6FBFB;
        }

        
    </style>
@endpush
