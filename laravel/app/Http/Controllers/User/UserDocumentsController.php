<?php
namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Sector;
use App\Models\DocumentViewLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
class UserDocumentsController extends Controller
{
    public function index($id)
    {
        $user = auth()->user();
        $documents = Document::with('sector')
            ->where('sector_id', $id)
            ->where(function ($query) use ($user) {
                $query->where('is_public', true)
                    ->orWhere('sector_id', $user->sector_id);
            })
            ->latest()
            ->get();
        $sectors = Sector::all();
        $sector = Sector::where('id', $id)->first();
        return view('user.documents.index', compact('documents','sectors','sector'));
    }

    public function registerView(Request $request)
    {
        $request->validate([
            'document_id' => 'required|exists:documents,id',
            'sector_id' => 'required|exists:sectors,id',
            'photo_base64' => 'required|string'
        ]);
        

        $image = str_replace('data:image/png;base64,', '', $request->photo_base64);
        $image = str_replace(' ', '+', $image);
        $filename = 'document_views/' . uniqid() . '.png';

        Storage::disk('public')->put($filename, base64_decode($image));

        DocumentViewLog::create([
            'user_id'     => Auth::id(),
            'document_id' => $request->document_id,
            'sector_id'   => $request->sector_id,
            'photo_path'  => $filename,
            'ip_address'  => $request->ip(),
            'viewed_at'   => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function checkView($documentId)
    {
        $exists = DocumentViewLog::where('user_id', Auth::id())
            ->where('document_id', $documentId)
            ->exists();

        return response()->json([
            'already_viewed' => $exists
        ]);
    }

    
}
