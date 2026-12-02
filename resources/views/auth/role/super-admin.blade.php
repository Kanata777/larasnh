@extends('auth.layouts.login')

@section('title', 'Login Super Admin - LARAS')
@section('heading', 'Login Super Admin')
@section('subheading', 'Akses penuh pengelola sistem')

@section('visual-img', asset('images/panel-kiri.png'))
@section('logo-img', asset('images/logo-gabungan.png'))

@push('styles')
    <style>
        :root {
            --button: #5b3cc4;
            --button-hover: #4a2fa6;
            --top: #efeaf9;
            --middle: #cbc2e8;
            --bottom: #5b3cc4;
            --bg1: #f8f6ff;
            --bg2: #ece6fa;
            --bg3: #dcd2f3;
            --glow1: rgba(91, 60, 196, .26);
            --glow2: rgba(230, 90, 160, .18);
        }
    </style>
@endpush