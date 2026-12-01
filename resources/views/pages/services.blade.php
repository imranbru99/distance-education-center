@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Distancewell offers Distance Readiness Skills Diagnostic, Module Math Coaching, Correspondence Review Block, Federal St Study Studio, Distance Learner Cohort, and Academic Progress Review across Boston, Cambridge, Brookline, Somerville and Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['distance-readiness-skills-diagnostic','Distance Readiness Skills Diagnostic','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['module-math-coaching','Module Math Coaching','https://images.unsplash.com/photo-1503454536598-1a224326e932?auto=format&fit=crop&w=1600&q=80'],
                ['correspondence-review-block','Correspondence Review Block','https://images.unsplash.com/photo-1434030432523-1c973eba2f80?auto=format&fit=crop&w=1600&q=80'],
                ['federal-st-study-studio','Federal St Study Studio','https://images.unsplash.com/photo-1571260897557-8a63fbd2f3cd?auto=format&fit=crop&w=1600&q=80'],
                ['distance-learner-cohort','Distance Learner Cohort','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['academic-progress-review','Academic Progress Review','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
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
