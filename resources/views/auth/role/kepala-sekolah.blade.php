@extends('auth.layouts.login')

@section('title', 'Login Kepala Sekolah - LARAS')
@section('heading', 'Login Kepala Sekolah')
@section('subheading', 'Pimpinan sekolah')

@section('visual-img', asset('images/panel-kiri.png'))
@section('logo-img', asset('images/logo-gabungan.png'))

@push('styles')
    <style>
        :root {
            --button: #1e3a8a;
            --button-hover: #172e6e;
            --top: #e8ecf7;
            --middle: #b7c3e4;
            --bottom: #1e3a8a;
            --bg1: #f5f7fd;
            --bg2: #e4e9f7;
            --bg3: #d0d8f0;
            --glow1: rgba(30, 58, 138, .26);
            --glow2: rgba(212, 175, 55, .22);
        }
    </style>
@endpush