<!-- resources/views/marches/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Détails du marché</h4>
                <div>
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
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        @if($marche->image)
                        <img src="{{ asset($marche->image) }}" class="img-fluid rounded" alt="{{ $marche->nom_marche }}">
                        @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 200px;">
                            <i class="bi bi-image" style="font-size: 3rem;"></i>
                        </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <h3>{{ $marche->nom_marche }}</h3>
                        <p class="text-muted">Situé à {{ $marche->ville->nom_ville }}</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <p><strong>Capacité:</strong> {{ $marche->capacite }} places</p>
                                <p><strong>Adresse:</strong> {{ $marche->adresse }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Téléphone:</strong> {{ $marche->telephone }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h5>Description</h5>
                    <p>{{ $marche->description }}</p>
                </div>
                
                @if($marche->emplacements->count() > 0)
                <div class="mt-4">
                    <h5>Emplacements</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Numéro</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($marche->emplacements as $emplacement)
                                <tr>
                                    <td>{{ $emplacement->numero }}</td>
                                    <td>{{ $emplacement->typeEmplacement->libelle }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
                
                <div class="mt-4">
                    <a href="{{ route('marches.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection