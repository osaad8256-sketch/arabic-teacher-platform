@extends('layouts.admin')

@section('title', 'الرئيسية')

@section('admin-content')
    <div class="row">
        <div class="col-12 mb-4">
            <h2 class="fw-bold">
                <i class="fas fa-chart-line text-primary me-2"></i>
                مرحباً، {{ auth()->user()->arabic_name ?? auth()->user()->name }}
            </h2>
            <p class="text-muted">هذه نظرة عامة على أداء المنصة</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">الطلاب</h6>
                            <h2 class="mb-0">{{ $totalStudents ?? 0 }}</h2>
                            <small>طالب مسجل</small>
                        </div>
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">الامتحانات</h6>
                            <h2 class="mb-0">{{ $totalExams ?? 0 }}</h2>
                            <small>امتحان</small>
                        </div>
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">حضور اليوم</h6>
                            <h2 class="mb-0">{{ $todayAttendance['present'] ?? 0 }}</h2>
                            <small>طالب حاضر</small>
                        </div>
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card stat-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">المسابقات</h6>
                            <h2 class="mb-0">{{ $totalCompetitions ?? 0 }}</h2>
                            <small>مسابقة</small>
                        </div>
                        <i class="fas fa-trophy"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line text-primary me-2"></i>
                        أداء الطلاب
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="performanceChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-graduate text-primary me-2"></i>
                        أفضل الطلاب
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @forelse($topStudents ?? [] as $student)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-star text-warning me-2"></i>
                                    {{ $student->student->arabic_name ?? $student->student->name }}
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ number_format($student->avg_percentage, 1) }}%</span>
                            </div>
                        @empty
                            <p class="text-muted text-center">لا توجد بيانات كافية</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clock text-primary me-2"></i>
                        آخر الامتحانات
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>عنوان الامتحان</th>
                                    <th>المادة</th>
                                    <th>المدة</th>
                                    <th>تاريخ البدء</th>
                                    <th>حالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentExams ?? [] as $exam)
                                    <tr>
                                        <td>{{ $exam->title }}</td>
                                        <td>{{ $exam->subject->name ?? 'غير محدد' }}</td>
                                        <td>{{ $exam->duration_minutes }} دقيقة</td>
                                        <td>{{ \Carbon\Carbon::parse($exam->start_time)->format('Y-m-d') }}</td>
                                        <td>
                                            @if($exam->is_active)
                                                <span class="badge bg-success">نشط</span>
                                            @else
                                                <span class="badge bg-secondary">غير نشط</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">لا توجد امتحانات</td>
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

@push('scripts')
<script>
    // Chart for student performance
    var ctx = document.getElementById('performanceChart').getContext('2d');
    var performanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels ?? ['الأسبوع 1', 'الأسبوع 2', 'الأسبوع 3', 'الأسبوع 4']) !!},
            datasets: [{
                label: 'متوسط درجات الطلاب',
                data: {!! json_encode($chartData ?? [65, 70, 75, 80]) !!},
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });
</script>
@endpush
