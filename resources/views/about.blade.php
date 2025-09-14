@extends('layout')

@section('title', 'About')

@section('content')
    <h1 class="text-success">About Us</h1>
    <p class="lead">This page tells you more about the College of Computer Studies.</p>

    <a href="/home" class="btn btn-outline-primary m-2">Back to Home</a>
    <a href="/contact" class="btn btn-outline-success m-2">Go to Contact Page</a>
@endsection


@section('script')
    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("About Page Loaded");
        });
    </script>
@endsection