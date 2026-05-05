<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
  //
  public function index(){
    return view ('blog_malikussaleh.beranda');
  }
  public function lihat(){
    return view ('lihat');
  }
  public function tambah(){
    return view ('tambah');
  }
  public function edit(){
    return view ('edit');
  }
  public function delete(){
    return view ('delete');
  }
  public function latihan(){
    return view ('latihan1');
  }
}
