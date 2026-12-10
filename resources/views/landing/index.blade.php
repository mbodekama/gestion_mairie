@extends('layouts.landing')

@section('content')
    @include('landing.sections.hero')
    @include('landing.sections.chiffres')
    @include('landing.sections.atouts')
    @include('landing.sections.modules')
    @include('landing.sections.territoire')
    @include('landing.sections.demo')
    @include('landing.sections.developpeur')
    @include('landing.sections.faq')
    @include('landing.sections.demande-demo')
@endsection
