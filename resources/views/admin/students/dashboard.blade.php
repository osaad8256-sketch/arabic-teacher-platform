@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
<div class="row fade-in">
    <div class="col-12 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h3 class="mb-0">
                    <i class="fas fa-graduation-cap me-2"></i>
                    مرحباً، {{ auth()->user()->arabic_name ?? auth()->user()->name }}
                </h3>
                <p class="mt-2 mb-0">مرحباً بك في منصة الأستاذ للغة العربية</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-file-alt text-primary me-2"></i>
                    الامتحانات المتاحة
                </h5>
            </div>
            <div class="card-body">
                @forelse($availableExams as $exam)
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3 border rounded">
                        <div>
                            <h6 class="mb-1">{{ $exam->title }}</h6>
                            <small class="text-muted">{{ $exam->duration_minutes }} دقيقة | {{ $exam->total_marks }} درجة</small>
                        </div>
                        <a href="{{ route('student.exams.show', $exam) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-play"></i> بدء
                        </a>
                    </div>
                @empty
                    <p class="text-muted text-center">لا توجد امتحانات متاحة حالياً</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-simple text-primary me-2"></i>
                    إحصائياتي
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h3 class="text-primary">{{ $totalExamsTaken }}</h3>
                        <small class="text-muted">امتحانات تمت</small>
                    </div>
                    <div class="col-6">
                        <h3 class="text-success">{{ number_format($averageScore, 1) }}%</h3>
                        <small class="text-muted">متوسط الدرجات</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-clock text-primary me-2"></i>
                    آخر النتائج
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            32-
                                <th>الامتحان</th>
                                <th>الدرجة</th>
                                <th>النسبة</th>
                                <th>التاريخ</th>
                            </thead>
                            <tbody>
                                @forelse($examResults as $result)
                                32-
                                    32-
                                        {{ $result->exam->title }}
                                    </td>
                                    32-
                                        {{ $result->score }}/{{ $result->total_marks }}
                                    </td>
                                    32-
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar" style="width: {{ $result->percentage }}%">
                                                {{ number_format($result->percentage, 1) }}%
                                            </div>
                                        </div>
                                    </td>
                                    32-
                                        {{ $result->submitted_at->format('Y-m-d') }}
                                    </td>
                                </tr>
                                @empty
                                32-
                                    <td colspan="4" class="text-center text-muted">لا توجد نتائج حتى الآن</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
