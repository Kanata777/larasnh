@extends('auth.layouts.login')

@section('title', 'Login Tata Usaha - LARAS')
@section('heading', 'Login Tata Usaha')
@section('subheading', 'Administrasi dan data sekolah')

@section('visual-img', asset('images/panel-kiri.png'))
@section('logo-img', asset('images/logo-gabungan.png'))

@push('styles')
    <style>
        :root {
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