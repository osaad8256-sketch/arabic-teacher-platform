@extends('layouts.app')

@section('title', 'نتائجي')

@section('content')
<div class="fade-in">
    <div class="mb-4">
        <h2>
            <i class="fas fa-chart-line text-primary me-2"></i>
            نتائج الامتحانات
        </h2>
        <p class="text-muted">هذه قائمة بجميع الامتحانات التي قمت بها ونتائجها</p>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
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
                                    <strong>{{ $result->exam->title }}</strong>
                                </td>
                                32-
                                    {{ $result->score }}/{{ $result->total_marks }}
                                </td>
                                32-
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar bg-{{ $result->percentage >= $result->exam->passing_marks ? 'success' : 'danger' }}"
                                             style="width: {{ $result->percentage }}%">
                                            {{ number_format($result->percentage, 1) }}%
                                        </div>
                                    </div>
                                </td>
                                32-
                                    @if($result->percentage >= $result->exam->passing_marks)
                                        <span class="badge bg-success">✓ ناجح</span>
                                    @else
                                        <span class="badge bg-danger">✗ راسب</span>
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
                                                    <div class="row mb-3">
                                                        <div class="col-md-4">
                                                            <div class="card bg-light">
                                                                <div class="card-body text-center">
                                                                    <h6 class="mb-0">الدرجة</h6>
                                                                    <p class="mb-0">{{ $result->score }}/{{ $result->total_marks }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="card bg-light">
                                                                <div class="card-body text-center">
                                                                    <h6 class="mb-0">النسبة</h6>
                                                                    <p class="mb-0">{{ number_format($result->percentage, 1) }}%</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="card bg-light">
                                                                <div class="card-body text-center">
                                                                    <h6 class="mb-0">الحالة</h6>
                                                                    <p class="mb-0 text-{{ $result->percentage >= $result->exam->passing_marks ? 'success' : 'danger' }}">
                                                                        {{ $result->percentage >= $result->exam->passing_marks ? 'ناجح' : 'راسب' }}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <hr>
                                                    <h6 class="mb-3">الإجابات التفصيلية:</h6>
                                                    @foreach($result->answers as $questionId => $answer)
                                                        <div class="mb-3 p-3 border rounded">
                                                            <div class="d-flex justify-content-between">
                                                                <strong class="mb-2">السؤال {{ $loop->index + 1 }}</strong>
                                                                @if($answer['is_correct'])
                                                                    <span class="badge bg-success">✓ صحيح (+{{ $answer['marks'] }})</span>
                                                                @else
                                                                    <span class="badge bg-danger">✗ خطأ</span>
                                                                @endif
                                                            </div>
                                                            <p class="mt-2 mb-1">إجابتك: <strong>{{ strtoupper($answer['user_answer']) }}</strong></p>
                                                            <p class="mb-0 text-success">الإجابة الصحيحة: <strong>{{ strtoupper($answer['correct_answer']) }}</strong></p>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                        <p class="mb-0">لا توجد نتائج حتى الآن</p>
                                        <small class="text-muted">قم بأداء بعض الامتحانات لتظهر نتائجك هنا</small>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
