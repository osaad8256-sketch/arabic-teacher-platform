@extends('layouts.admin')

@section('title', 'تسجيل الحضور والغياب')

@section('admin-content')
<div class="mb-4">
    <h2>
        <i class="fas fa-calendar-check text-primary me-2"></i>
        تسجيل الحضور والغياب
    </h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.attendance.index') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">اختر التاريخ</label>
                <input type="date" name="date" class="form-control" value="{{ $date }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-2"></i>عرض
                </button>
            </div>
        </form>
    </div>
</div>

<form action="{{ route('admin.attendance.store') }}" method="POST">
    @csrf
    <input type="hidden" name="date" value="{{ $date }}">

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        32-
                            <th>#</th>
                            <th>اسم الطالب</th>
                            <th>الحالة</th>
                            <th>ملاحظات</th>
                        </thead>
                        <tbody>
                            @foreach($students as $index => $student)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $student->arabic_name ?? $student->name }}</td>
                                <td>
                                    <select name="attendance[{{ $student->id }}][status]" class="form-select" style="width: 150px;">
                                        <option value="present" {{ isset($attendances[$student->id]) && $attendances[$student->id]->status == 'present' ? 'selected' : '' }}>
                                            ✅ حاضر
                                        </option>
                                        <option value="absent" {{ isset($attendances[$student->id]) && $attendances[$student->id]->status == 'absent' ? 'selected' : '' }}>
                                            ❌ غائب
                                        </option>
                                        <option value="late" {{ isset($attendances[$student->id]) && $attendances[$student->id]->status == 'late' ? 'selected' : '' }}>
                                            ⏰ متأخر
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="attendance[{{ $student->id }}][notes]"
                                           class="form-control"
                                           value="{{ $attendances[$student->id]->notes ?? '' }}"
                                           placeholder="ملاحظات">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>حفظ
                </button>
                <a href="{{ route('admin.attendance.report') }}" class="btn btn-info">
                    <i class="fas fa-chart-bar me-2"></i>تقرير
                </a>
            </div>
        </div>
    </form>
@endsection
