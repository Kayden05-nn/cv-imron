@extends('layouts.app')

@section('title', 'CV - Irmron')

@section('content')
<div class="cv-container">
    <!-- Sidebar -->
    <div class="sidebar">
        @include('includes.sidebar')
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        @include('includes.header')
        
        <!-- Experience Section -->
        <x-section title="Pengalaman Kerja">
            @include('includes.experience')
        </x-section>
        
        <!-- Education Section -->
        <x-section title="Pendidikan">
            @include('includes.education')
        </x-section>
        
        <!-- Skills Section -->
        <x-section title="Keahlian">
            @include('includes.skills')
        </x-section>
    </div>
</div>
@endsection