<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ManagerDocumentsController extends Controller
{

    public function index()
    {
        $documents = Document::with('sector')
        ->where('sector_id', auth()->user()->sector_id)
        ->latest()
        ->get();

        return view('manager.documents.index', compact('documents'));
    }

    /**
     * Formulário de criação
     */
    public function create()
    {
        $sectors = Sector::all();
        return view('manager.documents.create', compact('sectors'));
    }

    /**
     * Armazena novo documento
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:file,link',
            'info'        => 'required',
            'file'        => 'required_if:type,file|file|mimes:pdf,doc,docx,xlsx,xls,png,jpg,jpeg,zip,rar',
            'link'        => 'required_if:type,link|nullable|url',
            'is_public'   => 'boolean',
        ]);

        $path = null;
        if ($request->type === 'file' && $request->hasFile('file')) {
            $path = $request->file('file')->store('documents', 'public');
        }

        Document::create([
            'title'       => $request->title,
            'description' => $request->description,
            'type'        => $request->type,
            'info'        => $request->info,
            'path'        => $path,
            'link'        => $request->type === 'link' ? $request->link : null,
            'sector_id'   => auth()->user()->sector_id,
            'is_public'   => $request->boolean('is_public'),
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('documentos.index')->with('success', 'Documento enviado com sucesso!');
    }

    /**
     * Formulário de edição
     */
    public function edit(Document $documento)
    {
        $sectors = Sector::all();
        return view('manager.documents.edit', compact('documento', 'sectors'));
    }

    /**
     * Atualiza documento
     */
    public function update(Request $request, Document $documento)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:file,link',
            'info'        => 'required',
            'file'        => 'nullable|file|mimes:pdf,doc,docx,xlsx,xls,png,jpg,jpeg,zip,rar',
            'link'        => 'required_if:type,link|nullable|url',
            'is_public'   => 'boolean',
        ]);

        // Mantém o arquivo atual por padrão
        $path = $documento->path;

        if ($request->type === 'file' && $request->hasFile('file')) {
            // Exclui o antigo, se existir
            if ($documento->path && Storage::disk('public')->exists($documento->path)) {
                Storage::disk('public')->delete($documento->path);
            }

            // Salva o novo
            $path = $request->file('file')->store('documents', 'public');
        }

        
        $documento->update([
            'title'       => $request->title,
            'description' => $request->description,
            'type'        => $request->type,
            'info'        => $request->info,
            'path'        => $request->type === 'file' ? $path : null,
            'link'        => $request->type === 'link' ? $request->link : null,
            'is_public'   => $request->boolean('is_public'),
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('documentos.index')->with('success', 'Documento atualizado com sucesso!');
    }

    /**
     * Excluir documento
     */
    public function destroy(Document $documento)
    {
        Storage::delete($documento->path);
        $documento->delete();

        return redirect()->route('documentos.index')->with('success', 'Documento excluído com sucesso!');
    }
}
