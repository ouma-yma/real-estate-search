<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function markRead(Request $request, Notice $notice)
    {
        $request->user()->readNotices()->syncWithoutDetaching([$notice->id]);

        return response()->json(['ok' => true]);
    }
}