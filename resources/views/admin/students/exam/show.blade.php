@extends('layouts.app')

@section('title', $exam->title)

@section('content')
<div class="fade-in">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2>
                <i class="fas fa-file-alt text-primary me-2"></i>
                {{ $exam->title }}
            </h2>
            <a href="{{ route('student.exams.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-2"></i>رجوع
            </a>
        </div>
        <p class="text-muted mt-2">{{ $exam->description }}</p>
        <hr>
        <div class="row">
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <i class="fas fa-clock fa-2x text-primary mb-2"></i>
                        <h6 class="mb-0">المدة</h6>
                        <p class="mb-0">{{ $exam->duration_minutes }} دقيقة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <i class="fas fa-star fa-2x text-warning mb-2"></i>
                        <h6 class="mb-0">الدرجة الكلية</h6>
                        <p class="mb-0">{{ $exam->total_marks }} درجة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                        <h6 class="mb-0">درجة النجاح</h6>
                        <p class="mb-0">{{ $exam->passing_marks }} درجة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <i class="fas fa-question-circle fa-2x text-info mb-2"></i>
                        <h6 class="mb-0">عدد الأسئلة</h6>
                        <p class="mb-0">{{ $questions->count() }} سؤال</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <form action="{{ route('student.exams.submit', $exam) }}" method="POST" id="examForm">
                @csrf

                @foreach($questions as $index => $question)
                    <div class="mb-4 p-3 border rounded">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="mb-0">السؤال {{ $index + 1 }}</h5>
                            <span class="badge bg-info">{{ $question->marks }} درجة</span>
                        </div>
                        <p class="mt-2">{{ $question->question }}</p>

                        <div class="mt-3">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="a" id="q{{ $question->id }}_a"
                                    {{ isset($result->answers[$question->id]['user_answer']) && $result->answers[$question->id]['user_answer'] == 'a' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="q{{ $question->id }}_a">
                                    <strong>أ)</strong> {{ $question->option_a }}
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="b" id="q{{ $question->id }}_b"
                                    {{ isset($result->answers[$question->id]['user_answer']) && $result->answers[$question->id]['user_answer'] == 'b' ? 'checked' : '' }}>
                                <label class="form-check-label" for="q{{ $question->id }}_b">
                                    <strong>ب)</strong> {{ $question->option_b }}
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="c" id="q{{ $question->id }}_c"
                                    {{ isset($result->answers[$question->id]['user_answer']) && $result->answers[$question->id]['user_answer'] == 'c' ? 'checked' : '' }}>
                                <label class="form-check-label" for="q{{ $question->id }}_c">
                                    <strong>ج)</strong> {{ $question->option_c }}
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="d" id="q{{ $question->id }}_d"
                                    {{ isset($result->answers[$question->id]['user_answer']) && $result->answers[$question->id]['user_answer'] == 'd' ? 'checked' : '' }}>
                                <label class="form-check-label" for="q{{ $question->id }}_d">
                                    <strong>د)</strong> {{ $question->option_d }}
                                </label>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="mt-4">
                    <button type="submit" class="btn btn-success btn-lg w-100" onclick="return confirm('⚠️ تحذير: بعد إرسال الامتحان لن تتمكن من تعديل الإجابات. هل أنت متأكد من إرسال الامتحان؟')">
                        <i class="fas fa-paper-plane me-2"></i>إرسال الامتحان
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let timeLeft = {{ $timeLeft ?? $exam->duration_minutes * 60 }};
    const timerElement = document.createElement('div');
    timerElement.className = 'alert alert-warning shadow-lg';
    timerElement.style.cssText = 'position: fixed; top: 100px; right: 20px; z-index: 9999; min-width: 250px; border-radius: 10px;';
    timerElement.innerHTML = `<i class="fas fa-hourglass-half me-2"></i> <strong>الوقت المتبقي:</strong> <span id="timer">${Math.floor(timeLeft / 60)}:${(timeLeft % 60).toString().padStart(2, '0')}</span>`;
    document.body.appendChild(timerElement);

    const timerSpan = document.getElementById('timer');
    const timer = setInterval(() => {
        if (timeLeft <= 0) {
            clearInterval(timer);
            timerSpan.innerHTML = '0:00';
            timerElement.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i> انتهى الوقت! جاري إرسال الامتحان...';
            setTimeout(() => {
                document.getElementById('examForm').submit();
            }, 1000);
        } else {
            timeLeft--;
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timerSpan.innerHTML = `${minutes}:${seconds.toString().padStart(2, '0')}`;
        }
    }, 1000);
</script>
@endsection
