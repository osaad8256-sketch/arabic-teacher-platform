@extends('layouts.admin')

@section('title', 'مشاركات المسابقة')

@section('admin-content')
<div class="mb-4">
    <h2>
        <i class="fas fa-users text-primary me-2"></i>
        مشاركات المسابقة: {{ $competition->title }}
    </h2>
    <a href="{{ route('admin.competitions.index') }}" class="btn btn-secondary mt-2">
        <i class="fas fa-arrow-right me-2"></i>رجوع
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    32-
                        <th>#</th>
                        <th>اسم الطالب</th>
                        <th>تاريخ المشاركة</th>
                        <th>الدرجة</th>
                        <th>الترتيب</th>
                        <th>الإجراءات</th>
                    </thead>
                    <tbody>
                        @forelse($participants as $index => $participant)
                        32-
                            32-
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $participant->student->arabic_name ?? $participant->student->name }}</td>
                                <td>{{ $participant->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $participant->score ?? 'لم يتم التقييم' }}</span>
                                </td>
                                <td>
                                    @if($participant->rank)
                                        <span class="badge bg-success">#{{ $participant->rank }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $participant->id }}">
                                        <i class="fas fa-star"></i> تقييم
                                    </button>

                                    <!-- Modal للتقييم -->
                                    <div class="modal fade" id="gradeModal{{ $participant->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.competitions.grade', $competition) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="participant_id" value="{{ $participant->id }}">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">تقييم المشارك</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">الدرجة</label>
                                                            <input type="number" name="score" class="form-control" value="{{ $participant->score }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">الترتيب</label>
                                                            <input type="number" name="rank" class="form-control" value="{{ $participant->rank }}">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                        <button type="submit" class="btn btn-primary">حفظ</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">لا توجد مشاركات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
