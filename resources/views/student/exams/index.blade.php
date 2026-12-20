@extends('layouts.app')

@section('title', 'الامتحانات المتاحة')

@section('content')
<div class="fade-in">
    <div class="mb-4">
        <h2>
            <i class="fas fa-file-alt text-primary me-2"></i>
            الامتحانات المتاحة
        </h2>
        <p class="text-muted">اختر الامتحان المناسب وابدأ في حل الأسئلة</p>
    </div>

    <div class="row">
        @forelse($exams as $exam)
            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title mb-0">{{ $exam->title }}</h5>
                            <span class="badge bg-primary">{{ $exam->duration_minutes }} دقيقة</span>
                        </div>
                        <p class="card-text text-muted small">{{ Str::limit($exam->description, 100) }}</p>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">
                                    <i class="fas fa-star text-warning"></i> {{ $exam->total_marks }} درجة
                                </small>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">
                                    <i class="fas fa-check-circle text-success"></i> النجاح: {{ $exam->passing_marks }}
                                </small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i> متاح حتى: {{ \Carbon\Carbon::parse($exam->end_time ?? $exam->exam_date)->format('Y-m-d') }}
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <a href="{{ route('student.exams.show', $exam) }}" class="btn btn-primary w-100">
                            <i class="fas fa-play me-2"></i>بدء الامتحان
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h5>لا توجد امتحانات متاحة حالياً</h5>
                    <p class="mb-0">سيتم إضافة امتحانات جديدة قريباً، تابعنا!</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
