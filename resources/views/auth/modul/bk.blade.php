@extends('auth.layouts.login')

@section('title', 'Login Bimbingan Konseling - LARAS')
@section('heading', 'Login BK')
@section('subheading', 'Bimbingan Konseling')

@section('visual-img', asset('images/panel-kiri.png'))
@section('logo-img', asset('images/logo-gabungan.png'))

@push('styles')
    <style>
        :root {
            --button: #b4236b;
            --button-hover: #931b58;
            --top: #fae8f1;
            --middle: #ecb7d3;
            --bottom: #b4236b;
            --bg1: #fff6fa;
            --bg2: #fbe6f0;
            --bg3: #f5d0e2;
            --glow1: rgba(180, 35, 107, .24);
            --glow2: rgba(23, 108, 175, .18);
        }
    </style>
@endpush