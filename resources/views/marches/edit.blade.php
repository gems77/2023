<!-- resources/views/marches/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Modifier le marché: {{ $marche->nom_marche }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('marches.update', $marche->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="nom_marche" class="form-label">Nom du marché *</label>
                        <input type="text" class="form-control @error('nom_marche') is-invalid @enderror" 
                               id="nom_marche" name="nom_marche" value="{{ old('nom_marche', $marche->nom_marche) }}" required>
                        @error('nom_marche')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3" required>{{ old('description', $marche->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="capacite" class="form-label">Capacité du marché *</label>
                        <input type="number" class="form-control @error('capacite') is-invalid @enderror" 
                               id="capacite" name="capacite" value="{{ old('capacite', $marche->capacite) }}" required>
                        @error('capacite')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse</label>
                        <input type="text" class="form-control @error('adresse') is-invalid @enderror" 
                               id="adresse" name="adresse" value="{{ old('adresse', $marche->adresse) }}">
                        @error('adresse')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="telephone" class="form-label">Téléphone</label>
                        <input type="text" class="form-control @error('telephone') is-invalid @enderror" 
                               id="telephone" name="telephone" value="{{ old('telephone', $marche->telephone) }}">
                        @error('telephone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="ville_id" class="form-label">Ville *</label>
                        <select class="form-select @error('ville_id') is-invalid @enderror" 
                                id="ville_id" name="ville_id" required>
                            <option value="">Sélectionnez une ville</option>
                            @foreach($villes as $ville)
                                <option value="{{ $ville->id }}" {{ old('ville_id', $marche->ville_id) == $ville->id ? 'selected' : '' }}>
                                    {{ $ville->nom_ville }}
                                </option>
                            @endforeach
                        </select>
                        @error('ville_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        @if($marche->image)
                        <div class="mb-2">
                            <img src="{{ asset($marche->image) }}" alt="Image actuelle" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                        @endif
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('marches.show', $marche->id) }}" class="btn btn-secondary me-md-2">Annuler</a>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection