@extends('layouts.app')

@section('title', 'الامتحانات')

@section('content')
<div class="fade-in">
    <div class="mb-4">
        <h2>
            <i class="fas fa-file-alt text-primary me-2"></i>
            الامتحانات المتاحة
        </h2>
    </div>

    <div class="row">
        @forelse($exams as $exam)
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $exam->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($exam->description, 100) }}</p>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">
                                    <i class="fas fa-clock"></i> {{ $exam->duration_minutes }} دقيقة
                                </small>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">
                                    <i class="fas fa-star"></i> {{ $exam->total_marks }} درجة
                                </small>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('student.exams.show', $exam) }}" class="btn btn-primary w-100">
                                <i class="fas fa-play me-2"></i>بدء الامتحان
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>
                    لا توجد امتحانات متاحة حالياً
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
