@php use App\Models\User; @endphp
@extends('layouts.app')

@section('content')
    <div class="container" style="display: flex; justify-content: flex-end; margin-right: 120px; margin-bottom: 20px">
        <button type="button" class="btn btn-success shadow-sm fw-bold px-3"
                style="border: none; background-color: rgb(22 65 147)">
            <a href="{{route('formCreate')}}" style="text-decoration: none; color: white">
                <i class="fa-solid fa-bowl-food"></i> CRÉER
            </a>
        </button>
    </div>
    <div class="container">
        <table class="table table-bordered table-striped table-responsive">
            <thead>
            <tr>
                <th></th>
                <th style="width:30%">Titre</th>
                <th style="width:30%">Créateur</th>
                <th style="width:20%">Likes</th>
                <th style="width:20%">Actions</th>
            </tr>
            </thead>
            @foreach($dishes as $dish)
                <tr>
                    <td style="text-align:center;">
                        <form action="{{route('likeDish', [$dish->id])}}" method="post" style="display: inline">
                            @csrf
                            <button type="submit" style="border:none; background:none;">
                                <i class="bi bi-heart-fill"
                                   style="color:{{$dish->liked ? 'rgb(22 65 147)' : 'gray'}}"></i>
                            </button>
                        </form>
                    </td>
                    <td>{{$dish->title}}</td>
                    <td>{{User::find($dish->user_id)->name}}</td>
                    <td>{{$dish->likes}}</td>
                    <td style="display: flex; justify-content: center; gap: 20px;">
                        <form action="{{route('seeDish', [$dish->id])}}" method="post" style="display: inline">
                            @csrf
                            <button type="submit" style="border:none; background:none;">
                                <i class="bi bi-eye-fill" style="color: gray" size="1"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
        <div class="container d-flex justify-content-between mb-4" style="margin-right: 120px;">
            @if ($dishes->onFirstPage())
                <button type="button" class="btn shadow-sm fw-bold px-3 btn-secondary" disabled>PRÉCÉDENT</button>
            @else
                <a href="{{ $dishes->previousPageUrl() }}" class="btn shadow-sm fw-bold px-3"
                   style="background-color: rgb(22, 65, 147); color: white; text-decoration: none;">PRÉCÉDENT</a>
            @endif
            <p style="text-align: center">Page {{$dishes->currentPage()}}</p>
            @if ($dishes->hasMorePages())
                <a href="{{ $dishes->nextPageUrl() }}" class="btn shadow-sm fw-bold px-3"
                   style="background-color: rgb(22, 65, 147); color: white; text-decoration: none;">SUIVANT</a>
            @else
                <button type="button" class="btn shadow-sm fw-bold px-3 btn-secondary" disabled>SUIVANT</button>
            @endif
        </div>
@endsection
