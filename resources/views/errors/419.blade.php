@extends('errors.layout')
@section('code', '419')
@section('title', 'Session expirée')
@section('heading', 'Votre session a expiré')
@section('message', 'La page est restée ouverte trop longtemps. Rechargez-la, puis recommencez.')
@section('extra')<a class="btn btn-ghost" href="{{ url()->previous() }}">Revenir à la page précédente</a>@endsection
