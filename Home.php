<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
    
        #return view('welcome_message');
        $data = [
            'title' =>'Halaman Data',
            'content' => 'admin/v_dashboard'
        ]; 
        return view('layout/v_wrapper',$data);
    }
    
    

}



