<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function download(Document $media)
    {
        abort_unless($media->lease?->tenant_id === Auth::id(), 403);

        return Storage::disk('private')->download($media->path, $media->filename);
    }
}