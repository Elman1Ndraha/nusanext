@extends('components.layout')

@section('title', 'nusanext')

@section('content')
<!-- Include sections based on request -->
@include('pages.home')
@include('pages.about')
@include('pages.bootcamp')
@include('pages.index')
@include('pages.testimonial')
@include('pages.contact')
@include('pages.portofolio.porto-1')
@endsection