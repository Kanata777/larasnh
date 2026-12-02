@extends('auth.layouts.login')

@section('title', 'Login Staff TU - LARAS')
@section('heading', 'Login Staff TU')
@section('subheading', 'Staff Tata Usaha')

@section('visual-img', asset('images/panel-kiri.png'))
@section('logo-img', asset('images/logo-gabungan.png'))

@push('styles')
    <style>
        :root {
            --button: #2e7d32;
            --button-hover: #25652a;
            --top: #eaf4ea;
            --middle: #bcdcbe;
            --bottom: #2e7d32;
            --bg1: #f5fbf5;
            --bg2: #e4f2e5;
            --bg3: #d0e7d2;
            --glow1: rgba(46, 125, 50, .24);
            --glow2: rgba(255, 170, 60, .20);
        }
    </style>
@endpush