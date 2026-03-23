@extends('layouts.guest')
@section('title', 'Erreur serveur')
@section('content')
<div class="text-center py-8">
    <p class="text-8xl font-bold text-red-200 mb-4">500</p>
    <h2 class="text-2xl font-bold text-gray-900 mb-2">Erreur interne</h2>
    <p class="text-gray-500 mb-6">Une erreur inattendue s'est produite. Notre équipe a été notifiée.</p>
    <a href="{{ route('dashboard') }}"
       class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
        ← Retour au tableau de bord
    </a>
</div>
@endsection
