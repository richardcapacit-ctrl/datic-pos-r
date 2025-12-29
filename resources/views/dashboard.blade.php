@extends('layouts.app')

@section('title', 'Dashboard')

@section('header')
    Dashboard
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <div class="bg-white p-4 rounded shadow">
            <h3 class="text-sm text-gray-500">Ventas Hoy</h3>
            <p class="text-2xl font-bold">₲ 0</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h3 class="text-sm text-gray-500">Caja</h3>
            <p class="text-2xl font-bold text-red-600">Cerrada</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h3 class="text-sm text-gray-500">Productos</h3>
            <p class="text-2xl font-bold">0</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h3 class="text-sm text-gray-500">Clientes</h3>
            <p class="text-2xl font-bold">0</p>
        </div>

    </div>
@endsection
