@extends('layouts.admin')

@section('title', 'أسئلة الامتحان')

@section('admin-content')
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2>
            <i class="fas fa-question-circle text-primary me-2"></i>
            أسئلة الامتحان: {{ $exam->title }}
        </h2>
        <a href="{{ route('admin.exams.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right me-2"></i>رجوع
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">إضافة سؤال جديد</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.exams.questions.store', $exam) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">السؤال <span class="text-danger">*</span></label>
                        <textarea name="question" class="form-control @error('question') is-invalid @enderror" rows="3" required>{{ old('question') }}</textarea>
                        @error('question')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الاختيار أ <span class="text-danger">*</span></label>
                            <input type="text" name="option_a" class="form-control @error('option_a') is-invalid @enderror" required>
                            @error('option_a')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">الاختيار ب <span class="text-danger">*</span></label>
                            <input type="text" name="option_b" class="form-control @error('option_b') is-invalid @enderror" required>
                            @error('option_b')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">الاختيار ج <span class="text-danger">*</span></label>
                            <input type="text" name="option_c" class="form-control @error('option_c') is-invalid @enderror" required>
                            @error('option_c')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">الاختيار د <span class="text-danger">*</span></label>
                            <input type="text" name="option_d" class="form-control @error('option_d') is-invalid @enderror" required>
                            @error('option_d')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الإجابة الصحيحة <span class="text-danger">*</span></label>
                            <select name="correct_answer" class="form-control @error('correct_answer') is-invalid @enderror" required>
                                <option value="">اختر</option>
                                <option value="a">أ</option>
                                <option value="b">ب</option>
                                <option value="c">ج</option>
                                <option value="d">د</option>
                            </select>
                            @error('correct_answer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">الدرجة <span class="text-danger">*</span></label>
                            <input type="number" name="marks" class="form-control @error('marks') is-invalid @enderror" value="1" required>
                            @error('marks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-2"></i>إضافة السؤال
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">قائمة الأسئلة ({{ $questions->count() }})</h5>
            </div>
            <div class="card-body">
                @forelse($questions as $index => $question)
                    <div class="mb-3 p-3 border rounded">
                        <div class="d-flex justify-content-between align-items-start">
                            <h6 class="mb-2">سؤال {{ $index + 1 }}: {{ $question->question }}</h6>
                            <form action="{{ route('admin.exams.questions.destroy', $question) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا السؤال؟')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                        <div class="row small">
                            <div class="col-6">أ) {{ $question->option_a }}</div>
                            <div class="col-6">ب) {{ $question->option_b }}</div>
                            <div class="col-6">ج) {{ $question->option_c }}</div>
                            <div class="col-6">د) {{ $question->option_d }}</div>
                        </div>
                        <div class="mt-2">
                            <span class="badge bg-success">الإجابة الصحيحة: {{ strtoupper($question->correct_answer) }}</span>
                            <span class="badge bg-info">{{ $question->marks }} درجة</span>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">لا توجد أسئلة. أضف السؤال الأول!</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
