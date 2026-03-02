<?php

namespace App\Http\Controllers;

use App\Models\MagazinePost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MagazineController extends Controller
{
    // Vista para usuarios (Revista Digital)
    public function index()
    {
        $posts = MagazinePost::published()->with('author')->get();
        return view('magazine.index', compact('posts'));
    }

    // Panel de Administración
    public function admin()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $posts = MagazinePost::with('author')->orderBy('created_at', 'desc')->get();
        return view('magazine.admin', compact('posts'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        return view('magazine.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'subtitulo' => 'nullable|string|max:255',
            'categoria' => 'required|string',
            'contenido' => 'required|string',
            'estado' => 'required|in:borrador,publicado',
            'imagen_destacada' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('imagen_destacada')) {
            $path = $request->file('imagen_destacada')->store('magazine', 'public');
            $validated['imagen_destacada'] = $path;
        }

        $validated['user_id'] = Auth::id();
        if ($validated['estado'] === 'publicado') {
            $validated['fecha_publicacion'] = now();
        }

        MagazinePost::create($validated);

        return redirect()->route('magazine.admin')->with('success', 'Noticia creada correctamente.');
    }

    public function edit(MagazinePost $magazine)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        return view('magazine.edit', compact('magazine'));
    }

    public function update(Request $request, MagazinePost $magazine)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'subtitulo' => 'nullable|string|max:255',
            'categoria' => 'required|string',
            'contenido' => 'required|string',
            'estado' => 'required|in:borrador,publicado',
            'imagen_destacada' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('imagen_destacada')) {
            if ($magazine->imagen_destacada) {
                Storage::disk('public')->delete($magazine->imagen_destacada);
            }
            $path = $request->file('imagen_destacada')->store('magazine', 'public');
            $validated['imagen_destacada'] = $path;
        }

        if ($magazine->estado === 'borrador' && $validated['estado'] === 'publicado') {
            $validated['fecha_publicacion'] = now();
        }

        $magazine->update($validated);

        return redirect()->route('magazine.admin')->with('success', 'Noticia actualizada.');
    }

    public function show(MagazinePost $magazine)
    {
        return view('magazine.show', compact('magazine'));
    }

    public function destroy(MagazinePost $magazine)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        if ($magazine->imagen_destacada) {
            Storage::disk('public')->delete($magazine->imagen_destacada);
        }
        $magazine->delete();
        return redirect()->route('magazine.admin')->with('success', 'Noticia eliminada.');
    }
}
