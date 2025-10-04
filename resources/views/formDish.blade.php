@php use App\Models\User; @endphp
@extends('layouts.app')
@section('content')
    <form action="/createDish" method="post" class="container mt-5">
        @csrf
        <div class="card shadow p-4">
            <div class="mb-3">
                <label class="form-label">Titre :</label>
                <input type="text" name="title" @if(isset($dish)) value="{{$dish->title}}" disabled
                       @endif class="form-control" placeholder="Titre de votre plat" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Recette :</label>
                <input type="text" name="recipe" @if(isset($dish)) value="{{$dish->recipe}}" disabled
                       @endif class="form-control" placeholder="Votre recette" maxlength="2048"
                       required>
            </div>

            @if(isset($dish))
                <div class="mb-3">
                    <label class="form-label">Likes :</label>
                    <input type="number" name="likes" value="{{$dish->likes}}" disabled
                           class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Créateur :</label>
                    <input type="text" name="creator" value="{{User::find($dish->user_id)->name}}" disabled
                           class="form-control">
                </div>
            @endif

            <div class="d-flex justify-content-center gap-3">
                <a href="{{route('home')}}">
                    <button type="button" class="btn btn-primary"
                            style="background-color: rgb(22 65 147); border: none">
                        ANNULER
                    </button>
                </a>
                @if(!isset($dish))
                    <button type="submit" class="btn btn-success"
                            style="background-color: rgb(22 65 147); border: none">
                        SAUVEGARDER
                    </button>
                @endif
            </div>
        </div>
    </form>
@endsection
