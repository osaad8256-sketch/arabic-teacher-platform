@extends('layouts.admin')

@section('title', 'المسابقات')

@section('admin-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-trophy text-primary me-2"></i>
        قائمة المسابقات
    </h2>
    <a href="{{ route('admin.competitions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>إضافة مسابقة جديدة
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    32-
                        <th>#</th>
                        <th>العنوان</th>
                        <th>تاريخ البدء</th>
                        <th>تاريخ الانتهاء</th>
                        <th>الحد الأقصى</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </thead>
                    <tbody>
                        @forelse($competitions as $index => $competition)
                        32-
                            32-
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $competition->title }}</td>
                                <td>{{ \Carbon\Carbon::parse($competition->start_date)->format('Y-m-d') }}</td>
                                <td>{{ \Carbon\Carbon::parse($competition->end_date)->format('Y-m-d') }}</td>
                                <td>{{ $competition->max_participants ?? 'غير محدد' }}</td>
                                <td>
                                    @if($competition->is_active && now() <= $competition->end_date)
                                        <span class="badge bg-success">نشطة</span>
                                    @elseif(now() > $competition->end_date)
                                        <span class="badge bg-secondary">منتهية</span>
                                    @else
                                        <span class="badge bg-warning">قادمة</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.competitions.edit', $competition) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.competitions.participants', $competition) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-users"></i>
                                    </a>
                                    <form action="{{ route('admin.competitions.destroy', $competition) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذه المسابقة؟')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">لا توجد مسابقات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
