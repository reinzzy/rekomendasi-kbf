@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @include('sections.hero')
    @include('sections.about')
    @include('sections.features')
    @include('sections.contact')
@endsection
