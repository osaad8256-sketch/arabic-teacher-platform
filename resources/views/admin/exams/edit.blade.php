@extends('layouts.admin')

@section('title', 'تعديل الامتحان')

@section('admin-content')
<div class="mb-4">
    <h2>
        <i class="fas fa-edit text-primary me-2"></i>
        تعديل الامتحان: {{ $exam->title }}
    </h2>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.exams.update', $exam) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">عنوان الامتحان <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $exam->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">وصف الامتحان</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $exam->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">المادة الدراسية <span class="text-danger">*</span></label>
                    <select name="subject_id" class="form-control @error('subject_id') is-invalid @enderror" required>
                        <option value="">اختر المادة</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ old('subject_id', $exam->subject_id) == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">الدرجة الكلية <span class="text-danger">*</span></label>
                    <input type="number" name="total_marks" class="form-control @error('total_marks') is-invalid @enderror" value="{{ old('total_marks', $exam->total_marks) }}" required>
                    @error('total_marks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">درجة النجاح <span class="text-danger">*</span></label>
                    <input type="number" name="passing_marks" class="form-control @error('passing_marks') is-invalid @enderror" value="{{ old('passing_marks', $exam->passing_marks) }}" required>
                    @error('passing_marks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">المدة (بالدقائق) <span class="text-danger">*</span></label>
                    <input type="number" name="duration_minutes" class="form-control @error('duration_minutes') is-invalid @enderror" value="{{ old('duration_minutes', $exam->duration_minutes) }}" required>
                    @error('duration_minutes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">تاريخ الامتحان <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="exam_date" class="form-control @error('exam_date') is-invalid @enderror" value="{{ old('exam_date', date('Y-m-d\TH:i', strtotime($exam->exam_date))) }}" required>
                    @error('exam_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">تاريخ الانتهاء</label>
                    <input type="datetime-local" name="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', $exam->end_time ? date('Y-m-d\TH:i', strtotime($exam->end_time)) : '') }}">
                    @error('end_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', $exam->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label">فعال</label>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>تحديث
                </button>
                <a href="{{ route('admin.exams.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
