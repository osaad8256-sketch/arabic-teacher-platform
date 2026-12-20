@extends('layouts.app')

@section('title', 'تأكيد البريد الإلكتروني')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">تأكيد البريد الإلكتروني</div>
            <div class="card-body">
                @if (session('resent'))
                    <div class="alert alert-success" role="alert">
                        تم إرسال رابط تأكيد جديد إلى بريدك الإلكتروني.
                    </div>
                @endif

                <p>قبل المتابعة، يرجى التحقق من بريدك الإلكتروني للحصول على رابط التأكيد.</p>
                <p>إذا لم تستلم البريد الإلكتروني،</p>
                <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 m-0 align-baseline">انقر هنا لطلب رابط آخر</button>.
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
