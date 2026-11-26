<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan package PDF sudah di-import (contoh menggunakan barryvdh/laravel-dompdf)

class AdminProjectController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Mengambil data dengan fitur pencarian berdasarkan title, teknologi, atau description
        $projects = Project::when($search, function ($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                         ->orWhere('teknologi', 'like', "%{$search}%")
                         ->orWhere('description', 'like', "%{$search}%");
        })->latest()->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'teknologi' => 'required',
            'status' => 'required|in:Active,In Progress,Archived',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imagePath);
        }

        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'teknologi' => $request->teknologi,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'teknologi' => 'required',
            'status' => 'required|in:Active,In Progress,Archived',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $project = Project::findOrFail($id);
        $imagePath = $project->image;

        if ($request->hasFile('image')) {
            // Uncomment jika ingin menghapus gambar lama saat diganti
            // if ($project->image && file_exists(public_path('images/' . $project->image))) {
            //     unlink(public_path('images/' . $project->image));
            // }

            $imagePath = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imagePath);
        }

        $project->update([
            'title' => $request->title,
            'description' => $request->description,
            'teknologi' => $request->teknologi,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);

        // Uncomment jika ingin menghapus file gambar saat project dihapus
        // if ($project->image && file_exists(public_path('images/' . $project->image))) {
        //     unlink(public_path('images/' . $project->image));
        // }

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }

    /**
     * Menampilkan atau mengunduh data project dalam bentuk PDF.
     */
    public function cetakPdf()
    {
        $projects = Project::latest()->get(); // Mengambil data project terbaru
        
        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'));
        
        // Gunakan ->stream() untuk preview di browser atau ->download() untuk langsung unduh
        return $pdf->stream('projects.pdf');
    }
}