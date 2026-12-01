@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Isistatspan offers Statistics Skills Diagnostic, Probability & Inference Coaching, Literature Meta-Review Block, BT Road Lab Studio, Graduate Statistics Cohort, and Research Chair Progress Review across Kolkata, Salt Lake, Howrah, New Town & Greater Kolkata.</p>
        <div class="grid-3">
            @foreach([
                ['statistics-skills-diagnostic','Statistics Skills Diagnostic','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['probability-inference-coaching','Probability & Inference Coaching','https://images.unsplash.com/photo-1553877522-43269d4a9842?auto=format&fit=crop&w=1600&q=80'],
                ['literature-meta-review-block','Literature Meta-Review Block','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['bt-road-lab-studio','BT Road Lab Studio','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-statistics-cohort','Graduate Statistics Cohort','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['research-chair-progress-review','Research Chair Progress Review','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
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
