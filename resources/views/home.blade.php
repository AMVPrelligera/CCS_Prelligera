@extends('layout')

@section('title', 'Home')

@section('content')
    <h1 class="text-primary">Welcome to the College of Computer Studies</h1>
    <p class="lead">Welcome to the Home page.</p>

    <a href="/about" class="btn btn-outline-primary m-2">Go to About Page</a>
    <a href="/contact" class="btn btn-outline-success m-2">Go to Contact Page</a>
@endsection

@section('script')
    <!-- Bootstrap JS + Popper (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS (CDN style inline example) -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Home Page Loaded");
        });
    </script>
@endsection