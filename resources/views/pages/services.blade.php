@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nioslane offers Learner Pathway Skills Diagnostic, Board Prep Coaching, Course Material Review Block, Sector 62 Study Studio, Distance Learner Cohort, and Academic Counselor Progress Review across Noida, Delhi NCR, Ghaziabad, Greater Noida and Western UP.</p>
        <div class="grid-3">
            @foreach([
                ['learner-pathway-skills-diagnostic','Learner Pathway Skills Diagnostic','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['board-prep-coaching','Board Prep Coaching','https://images.unsplash.com/photo-1505142468614-3597a6c3163b?auto=format&fit=crop&w=1600&q=80'],
                ['course-material-review-block','Course Material Review Block','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['sector-62-study-studio','Sector 62 Study Studio','https://images.unsplash.com/photo-1532012197267-da07d1e70fcc?auto=format&fit=crop&w=1600&q=80'],
                ['distance-learner-cohort','Distance Learner Cohort','https://images.unsplash.com/photo-1503454536598-1a224326e932?auto=format&fit=crop&w=1600&q=80'],
                ['academic-counselor-progress-review','Academic Counselor Progress Review','https://images.unsplash.com/photo-1546417985-13b3d20811d7?auto=format&fit=crop&w=1600&q=80'],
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
