@extends('layouts.master')

@section('titulo', $title)

@section('contenido')

<h1>{{$title}}</h1>

<div>
    <p>Total de peliculas: {{$total}} </p>
</div>

@endsection