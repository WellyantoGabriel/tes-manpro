<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReplyController extends Controller
{
    function addReply(Request $request){
        $request->validate([
            'feedback_id' => 'required|exists:feedback,id',
            'user_id' => 'required|exists:users,id',
            'reply_content' => 'required|string',
        ]);


        \App\Models\Reply::create([
            'feedback_id' => $request->feedback_id,
            'user_id' => $request->user_id,
            'reply_content' => $request->reply_content,
        ]);

        if(auth()->user()->is_admin == 1){
            $feedback = \App\Models\Feedback::find($request->feedback_id);
            if ($feedback) {
                $feedback->status = 'sedang diproses';
                $feedback->save();
            }
        }

        return redirect()->back()->with('success', 'Reply added successfully.');
    }
}
