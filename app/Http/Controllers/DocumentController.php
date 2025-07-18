<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CltEmployee;
use App\Models\PjEmployee;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    private function uploadAndStore(Request $request, $employee)
    {
        $request->validate([
            'documento' => 'required|file|mimes:pdf|max:10240',
            'titulo' => 'required|string|max:255',
        ]);

        $file = $request->file('documento');

        $path = $file->store('documents', 'public');

        $employee->documents()->create([
            'title' => $request->titulo,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);
    }

    public function storeClt(Request $request, CltEmployee $cltEmployee)
    {
        $this->uploadAndStore($request, $cltEmployee);
        return back()->with('success', 'Documento anexado com sucesso!');
    }

    public function storePj(Request $request, PjEmployee $pjEmployee)
    {
        $this->uploadAndStore($request, $pjEmployee);
        return back()->with('success', 'Documento anexado com sucesso!');
    }

    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->path);

        $document->delete();

        return back()->with('success', 'Documento excluído com sucesso!');
    }
}
