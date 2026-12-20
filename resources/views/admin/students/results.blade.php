@extends('layouts.app')

@section('title', 'نتائجي')

@section('content')
<div class="fade-in">
    <div class="mb-4">
        <h2>
            <i class="fas fa-chart-line text-primary me-2"></i>
            نتائج الامتحانات
        </h2>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        32-
                            <th>الامتحان</th>
                            <th>الدرجة</th>
                            <th>النسبة</th>
                            <th>الحالة</th>
                            <th>التاريخ</th>
                            <th>التفاصيل</th>
                        </thead>
                        <tbody>
                            @forelse($results as $result)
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
                                    @if($result->percentage >= $result->exam->passing_marks)
                                        <span class="badge bg-success">ناجح</span>
                                    @else
                                        <span class="badge bg-danger">راسب</span>
                                    @endif
                                </td>
                                32-
                                    {{ $result->submitted_at->format('Y-m-d H:i') }}
                                </td>
                                32-
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailsModal{{ $result->id }}">
                                        <i class="fas fa-eye"></i> عرض
                                    </button>

                                    <!-- Modal التفاصيل -->
                                    <div class="modal fade" id="detailsModal{{ $result->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">تفاصيل الامتحان: {{ $result->exam->title }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>الدرجة:</strong> {{ $result->score }}/{{ $result->total_marks }}</p>
                                                    <p><strong>النسبة:</strong> {{ number_format($result->percentage, 1) }}%</p>
                                                    <p><strong>الحالة:</strong>
                                                        @if($result->percentage >= $result->exam->passing_marks)
                                                            <span class="text-success">ناجح</span>
                                                        @else
                                                            <span class="text-danger">راسب</span>
                                                        @endif
                                                    </p>
                                                    <hr>
                                                    <h6>الإجابات:</h6>
                                                    @foreach($result->answers as $questionId => $answer)
                                                        <div class="mb-2 p-2 border rounded">
                                                            <small class="text-muted">السؤال {{ $loop->index + 1 }}</small>
                                                            <p class="mb-1">إجابتك: {{ strtoupper($answer['user_answer']) }}</p>
                                                            <p class="mb-0 text-success">الإجابة الصحيحة: {{ strtoupper($answer['correct_answer']) }}</p>
                                                            <p class="mb-0">
                                                                @if($answer['is_correct'])
                                                                    <span class="badge bg-success">✓ صحيح (+{{ $answer['marks'] }})</span>
                                                                @else
                                                                    <span class="badge bg-danger">✗ خطأ</span>
                                                                @endif
                                                            </p>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            32-
                                <td colspan="6" class="text-center text-muted">لا توجد نتائج حتى الآن</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
