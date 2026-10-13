<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        // Menggunakan paginate(10) agar tampil 10 data per halaman
        $projects = Project::paginate(6);
        return view('page.project', compact('projects'));
    }

    public function show($id) 
    {
        $project = Project::findOrFail($id);
        return view('page.project-detail', compact('project'));
    }         
}