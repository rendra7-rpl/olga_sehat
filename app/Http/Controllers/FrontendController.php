<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        return view('frontend.home');
    }

    public function club()
    {
        return view('frontend.club');
    }

    public function venue()
    {
        return view('frontend.venue');
    }

    public function blogNews()
    {
        return view('frontend.blog&news');
    }

    public function community()
    {
        return view('frontend.community');
    }

    public function loginPemilik()
    {
        return view('frontend.login_pemilik');
    }

    public function daftarPemilik()
    {
        return view('frontend.daftar_pemilik');
    }

    public function payment()
    {
        return view('frontend.payment');
    }

    public function success()
    {
        return view('frontend.success');
    }

    public function confirm()
    {
        return view('frontend.confirm');
    }
}
