@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @include('sections.hero')
    @include('sections.features')
    @include('sections.about')
    @include('sections.workflow')
@endsection
