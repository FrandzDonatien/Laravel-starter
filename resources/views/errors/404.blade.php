@extends('layouts.guest')
@section('title', 'Page introuvable')
@section('content')
<div class="text-center py-8">
    <p class="text-8xl font-bold text-indigo-200 mb-4">404</p>
    <h2 class="text-2xl font-bold text-gray-900 mb-2">Page introuvable</h2>
    <p class="text-gray-500 mb-6">La page que vous cherchez n'existe pas ou a été déplacée.</p>
    <a href="{{ route('dashboard') }}"
       class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
        ← Retour au tableau de bord
    </a>
</div>
@endsection
