@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Barctrain offers Reactor Science Skills Diagnostic, Radiation Safety Coaching, Safety Protocol Review Block, Trombay Lab Studio, Graduate Training School Cohort, and Training Dean Progress Review across Mumbai, Trombay, Chembur, Navi Mumbai & Eastern MMR.</p>
        <div class="grid-3">
            @foreach([
                ['reactor-science-skills-diagnostic','Reactor Science Skills Diagnostic','https://images.unsplash.com/photo-1544551763-77f43693d310?auto=format&fit=crop&w=1600&q=80'],
                ['radiation-safety-coaching','Radiation Safety Coaching','https://images.unsplash.com/photo-1505142468614-3597a6c3163b?auto=format&fit=crop&w=1600&q=80'],
                ['safety-protocol-review-block','Safety Protocol Review Block','https://images.unsplash.com/photo-1559827260-4313c8078892?auto=format&fit=crop&w=1600&q=80'],
                ['trombay-lab-studio','Trombay Lab Studio','https://images.unsplash.com/photo-1540206390-9481c89a1f8f?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-training-school-cohort','Graduate Training School Cohort','https://images.unsplash.com/photo-1493240634651-382db7e4564e?auto=format&fit=crop&w=1600&q=80'],
                ['training-dean-progress-review','Training Dean Progress Review','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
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
