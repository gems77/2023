<!-- resources/views/marches/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Marchés du Bénin</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('marches.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter un marché
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="row">
    @foreach($marches as $marche)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            @if($marche->image)
            <img src="{{ asset($marche->image) }}" class="card-img-top" alt="{{ $marche->nom_marche }}" style="height: 200px; object-fit: cover;">
            @else
            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                <i class="bi bi-image" style="font-size: 3rem;"></i>
            </div>
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $marche->nom_marche }}</h5>
                <p class="card-text">{{ Str::limit($marche->description, 100) }}</p>
                <p class="card-text"><strong>Capacité:</strong> {{ $marche->capacite }} places</p>
                <p class="card-text"><strong>Ville:</strong> {{ $marche->ville->nom_ville }}</p>
                <p class="card-text"><strong>Adresse:</strong> {{ $marche->adresse }}</p>
                <p class="card-text"><strong>Téléphone:</strong> {{ $marche->telephone }}</p>
            </div>
            <div class="card-footer bg-transparent">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('marches.show', $marche->id) }}" class="btn btn-info btn-sm">
                        <i class="bi bi-eye"></i> Détails
                    </a>
                    <a href="{{ route('marches.edit', $marche->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <form action="{{ route('marches.destroy', $marche->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce marché?')">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection