<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChMessage;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    // Display a list of conversations
    public function index()
    {
        // You can fetch and pass data to your view here
        $conversations = ChMessage::with(['sender', 'recipient'])
            ->groupBy('from_id', 'to_id')
            ->orderBy('id','DESC')
            ->get();

        return view('admin.conversation.index', compact('conversations'));
    }

    // Show details of a specific conversation based on date
    public function show($date)
    {
        // Assuming you have a proper relationship set up in your ChMessage model
        $chMessages = ChMessage::with(['sender', 'recipient'])->whereDate('created_at', $date)->orderBy('created_at')->get();

        return view('admin.conversation.details', compact('chMessages'));
    }

}
