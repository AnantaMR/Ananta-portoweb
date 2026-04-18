@extends('layouts.app')

@section('content')
    @include('sections.hero',         ['profile' => $profile, 'stats' => $stats])
    @include('sections.about',        ['profile' => $profile])
    @include('sections.skills',       ['skills' => $skills])
    @include('sections.experience',   ['experience' => $experience])
    @include('sections.publication',  ['publication' => $publication])
    @include('sections.hobby')
    @include('sections.ai-highlight', ['ai' => $ai_highlight])
    @include('sections.contact',      ['profile' => $profile])
@endsection
