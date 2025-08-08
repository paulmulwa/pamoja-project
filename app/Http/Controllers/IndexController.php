<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    //
    public function About()
    {
        return view('home.about.about_page');
    }
    public function Contact()
    {
        return view('home.contact.contact_page');
    }
    public function Projects()
    {
        return view('home.project.project_page');
    }

    public function Blog()
    {
        return view('home.blog.blog_page');
    }
}
