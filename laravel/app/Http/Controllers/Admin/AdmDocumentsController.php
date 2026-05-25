<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Sector;
use App\Models\User;
use App\Models\DocumentViewLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class AdmDocumentsController extends Controller
{
    public function index()
    {
        $documents = Document::with('sector')->latest()->get();
        return view('backend.documents.index', compact('documents'));
    }
    /**
     * Formulário de criação
     */
    public function create()
    {
        $sectors = Sector::all();
        return view('backend.documents.create', compact('sectors'));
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
            'sector_id'   => 'nullable|exists:sectors,id',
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
            'sector_id'   => $request->sector_id,
            'user_id'     => auth()->id(),
            'is_public'   => $request->boolean('is_public'),
        ]);
        return redirect()->route('documents.index')->with('success', 'Documento enviado com sucesso!');
    }
    /**
     * Formulário de edição
     */
    public function edit(Document $document)
    {
        $sectors = Sector::all();
        return view('backend.documents.edit', compact('document', 'sectors'));
    }
    /**
     * Atualiza documento
     */
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:file,link',
            'info'        => 'required',
            'file'        => 'nullable|file|mimes:pdf,doc,docx,xlsx,xls,png,jpg,jpeg,zip,rar',
            'link'        => 'required_if:type,link|nullable|url',
            'sector_id'   => 'nullable|exists:sectors,id',
            'is_public'   => 'boolean',
        ]);

        // Mantém o arquivo atual por padrão
        $path = $document->path;

        if ($request->type === 'file' && $request->hasFile('file')) {
            // Exclui o antigo, se existir
            if ($document->path && Storage::disk('public')->exists($document->path)) {
                Storage::disk('public')->delete($document->path);
            }

            // Salva o novo
            $path = $request->file('file')->store('documents', 'public');
        }

        $document->update([
            'title'       => $request->title,
            'description' => $request->description,
            'sector_id'   => $request->sector_id,
            'type'        => $request->type,
            'info'        => $request->info,
            'path'        => $request->type === 'file' ? $path : null,
            'link'        => $request->type === 'link' ? $request->link : null,
            'is_public'   => $request->boolean('is_public'),
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('documents.index')->with('success', 'Documento atualizado com sucesso!');
    }

    public function show(Document $document)
    {
        // Logs de visualização desse documento
        $viewLogs = DocumentViewLog::with('user')
            ->where('document_id', $document->id)
            ->latest('viewed_at')
            ->get();

        // IDs dos usuários que já visualizaram
        $viewedUserIds = $viewLogs->pluck('user_id');

        // Usuários que AINDA NÃO visualizaram
        $usersNotViewed = User::whereNotIn('id', $viewedUserIds)
            ->orderBy('name')
            ->get();

        return view('backend.documents.show', compact(
            'document',
            'viewLogs',
            'usersNotViewed'
        ));
    }


    public function destroy(Document $document)
    {
        Storage::delete($document->path);
        $document->delete();
        return redirect()->route('documents.index')->with('success', 'Documento excluído com sucesso!');
    }
}
