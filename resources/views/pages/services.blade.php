@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bioinstspan offers Cell Biology Skills Diagnostic, Quantitative Biology Coaching, Scientific Literacy Block, Bungtown Road Study Lab, Biology Learner Cohort, and Faculty Progress Review across Cold Spring Harbor, Huntington, Oyster Bay, Glen Cove & Long Island North Shore.</p>
        <div class="grid-3">
            @foreach([
                ['cell-biology-skills-diagnostic','Cell Biology Skills Diagnostic','https://images.unsplash.com/photo-1532187860-7ed290026ec6?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-biology-coaching','Quantitative Biology Coaching','https://images.unsplash.com/photo-1582719478250-c89cae1dc37b?auto=format&fit=crop&w=1600&q=80'],
                ['scientific-literacy-block','Scientific Literacy Block','https://images.unsplash.com/photo-1576086218329-6ab87259f2b5?auto=format&fit=crop&w=1600&q=80'],
                ['bungtown-road-study-lab','Bungtown Road Study Lab','https://images.unsplash.com/photo-1505753163927-d7f8fc42b9d8?auto=format&fit=crop&w=1600&q=80'],
                ['biology-learner-cohort','Biology Learner Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
