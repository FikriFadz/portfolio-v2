@extends('layouts.app')

@section('content')
    @include('sections.topbar')
    <main id="main-content">
        @include('sections.hero')
        @include('sections.library')
        @include('sections.skills')
        @include('sections.about')
        @include('sections.faq')
        @include('sections.contact')
        @include('sections.closing')
    </main>
    @include('sections.footer')
    @include('sections.bottomnav')
@endsection
