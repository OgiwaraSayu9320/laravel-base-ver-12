{{-- Kế thừa từ file layout cha vừa tạo ở trên --}}
@extends('admin.layouts.app')

{{-- Đặt tiêu đề cho trang (nếu muốn thay đổi title trên tab trình duyệt) --}}
@section('title', 'Bảng điều khiển')

{{-- Nội dung chính sẽ được bơm vào chỗ @yield('content') ở file cha --}}
@section('content')
    <div class="card">
        <div class="card-header">
            Dashboard
        </div>
        <div class="card-body">
            <h5 class="card-title">Xin chào Admin!</h5>
            <p class="card-text">Hệ thống đã hoạt động bình thường.</p>
        </div>
    </div>
@endsection