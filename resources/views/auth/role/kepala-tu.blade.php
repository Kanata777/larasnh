@extends('auth.layouts.login')

@section('title', 'Login Kepala TU - LARAS')
@section('heading', 'Login Kepala TU')
@section('subheading', 'Kepala Tata Usaha')

@section('visual-img', asset('images/panel-kiri.png'))
@section('logo-img', asset('images/logo-gabungan.png'))

@push('styles')
    <style>
        :root {
            --button: #0f766e;
            --button-hover: #0b5f58;
            --top: #e6f3f1;
            --middle: #b4d8d3;
            --bottom: #0f766e;
            --bg1: #f4fbfa;
            --bg2: #e1f2ef;
            --bg3: #cde8e4;
            --glow1: rgba(15, 118, 110, .26);
            --glow2: rgba(250, 190, 60, .20);
        }
    </style>
@endpush