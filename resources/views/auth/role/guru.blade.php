@extends('auth.layouts.login')

@section('title', 'Login Guru - LARAS')
@section('heading', 'Login Guru')
@section('subheading', 'Masuk untuk mengelola pembelajaran')

{{-- Ganti gambar: taruh file di public/images/guru/ --}}
@section('visual-img', asset('images/panel-kiri.png'))
@section('logo-img', asset('images/logo-gabungan.png'))

@push('head')
    {{-- Contoh font: hapus komentar ini bila ingin memakai Google Fonts
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    --}}
@endpush

@push('styles')
    <style>
        :root {
            /* --font: 'Poppins', Arial, sans-serif; */
            --button: #0870bd;
            --button-hover: #06599f;
            --top: #ecebe6;
            --middle: #b9cbd4;
            --bottom: #176caf;
            --bg1: #f6faff;
            --bg2: #e6f0fa;
            --bg3: #d3e5f5;
            --glow1: rgba(23, 108, 175, .26);
            --glow2: rgba(255, 140, 60, .22);
        }
    </style>
@endpush