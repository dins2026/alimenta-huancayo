@extends('layouts.app')
@section('content')<div class="card"><div class="card-body text-center empty-state"><i class="bi bi-shield-lock fs-1 text-success"></i><h3>Acceso no autorizado</h3><p>No tienes permisos para acceder a esta sección.</p><a class="btn btn-success" href="{{route('dashboard')}}">Ir al dashboard</a></div></div>@endsection
