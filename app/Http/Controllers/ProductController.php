<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    function home(){
        return view('index');
    }
    function about(){
        return view('about');
    }
    function menu(){
        return view('menu');
    }
    function review(){
        return view('review');
    }
    function contact(){
        return view('contact');
    }
    function register(){
        return view('register');
    }
    function login(){
        return view('login');
    }

    function contact_submit(Request $req){
        // return $req->input();
        $contact=new \App\Models\contact;
        $contact->name=$req->input('name');
        $contact->email=$req->input('email');
        $contact->phone=$req->input('phone');
        $contact->message=$req->input('message');
        $contact->save();
        return view('/contact');
    }
    function register_submit(Request $req){
        // return $req->input();
        $user=new \App\Models\register;
        $user->name=$req->input('name');
        $user->email=$req->input('email');
        $user->mobile=$req->input('mobile');
        $user->password=$req->input('password');
        $user->save();
        return view('/contact');
    }
}