
@extends('layouts.inicio')

@section('title', 'Inicio')

@section('content')

  @include('components.hero')

  @include('components.stats')

  @include('components.categories')

  @include('components.featured')

  @include('components.why')

  @include('components.cta')

  @include('components.newsletter')

  @include('components.footer')

@endsection

