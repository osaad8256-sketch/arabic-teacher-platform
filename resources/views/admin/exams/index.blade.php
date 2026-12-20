@extends('layouts.admin')

@section('title', 'الامتحانات')

@section('admin-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-file-alt text-primary me-2"></i>
        قائمة الامتحانات
    </h2>
    <a href="{{ route('admin.exams.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>إضافة امتحان جديد
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>عنوان الامتحان</th>
                        <th>المادة</th>
                        <th>الدرجة الكلية</th>
                        <th>المدة</th>
                        <th>تاريخ الامتحان</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $index => $exam)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $exam->title }}</td>
                        <td>{{ $exam->subject->name ?? 'غير محدد' }}</td>
                        <td>{{ $exam->total_marks }}</td>
                        <td>{{ $exam->duration_minutes }} دقيقة</td>
                        <td>{{ \Carbon\Carbon::parse($exam->exam_date)->format('Y-m-d') }}</td>
                        <td>
                            @if($exam->is_active)
                                <span class="badge bg-success">نشط</span>
                            @else
                                <span class="badge bg-secondary">غير نشط</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.exams.questions', $exam) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-question-circle"></i>
                            </a>
                            <a href="{{ route('admin.exams.edit', $exam) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.exams.destroy', $exam) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الامتحان؟')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">لا توجد امتحانات</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
