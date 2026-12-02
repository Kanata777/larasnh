@extends('auth.layouts.login')

@section('title', 'Login Operator - LARAS')
@section('heading', 'Login Operator')
@section('subheading', 'Operator Sekolah')

@section('visual-img', asset('images/panel-kiri.png'))
@section('logo-img', asset('images/logo-gabungan.png'))

@push('styles')
    <style>
        :root {
            --button: #c2610c;
            --button-hover: #a44f08;
            --top: #fbeedd;
            --middle: #f0cfa6;
            --bottom: #c2610c;
            --bg1: #fffaf3;
            --bg2: #fcefdc;
            --bg3: #f7e0bf;
            --glow1: rgba(194, 97, 12, .24);
            --glow2: rgba(23, 108, 175, .18);
        }
    </style>
@endpush