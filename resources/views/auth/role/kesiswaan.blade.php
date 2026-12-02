@extends('auth.layouts.login')

@section('title', 'Login Kesiswaan - LARAS')
@section('heading', 'Login Kesiswaan')
@section('subheading', 'Pembinaan kesiswaan')

@section('visual-img', asset('images/panel-kiri.png'))
@section('logo-img', asset('images/logo-gabungan.png'))

@push('styles')
    <style>
        :root {
            --button: #0e7490;
            --button-hover: #0b5d74;
            --top: #e5f4f8;
            --middle: #b0dbe6;
            --bottom: #0e7490;
            --bg1: #f3fbfd;
            --bg2: #dff2f7;
            --bg3: #c9e8f0;
            --glow1: rgba(14, 116, 144, .26);
            --glow2: rgba(250, 190, 60, .20);
        }
    </style>
@endpush