<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(){
        $feedbacks = Feedback::with('user')->paginate(5);
        return view("admin.feedback", compact('feedbacks'));
    }

    public function customerFeedbackView(Feedback $feedback){
        $replies = $feedback->feedbackReplies()->get();
        return view('customer.feedback_detail', compact('feedback','replies'));
    }
    public function addFeedback(Request $request){

        $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|in:generic,complaint,product issue,suggestion',
            'details' => 'required|string',
        ]);
        Feedback::create([
            'subject' => $request->subject,
            'category' => $request->category,
            'details' => $request->details,
            'user_id' => auth()->user()->id,
        ]);



        return redirect()->back()->with('success', 'Feedback added successfully.');
    }

    public function editFeedback(Feedback $feedback){
        return view('admin.edit_feedback', compact('feedback'));
    }

    public function deleteFeedback(Feedback $feedback){
        $feedback->delete();
        return redirect()->back()->with('success', 'Feedback deleted successfully.');
    }

    public function setToProcessed( Request $request){
        $feedback = Feedback::find($request->id);
        if ($feedback) {
            $feedback->status = 'sedang diproses';
            $feedback->save();
        }
        return redirect()->back()->with('success', 'Feedback status updated to diproses.');
    }

    public function setToDone( Request $request){
        $feedback = Feedback::find($request->id);
        if ($feedback) {
            $feedback->status = 'selesai';
            $feedback->save();
        }
        return redirect()->back()->with('success', 'Feedback status updated to selesai.');
    }

    public function setToCancelled(Request $request){
        $feedback = Feedback::find($request->feedback_id);
        if ($feedback) {
            $feedback->status = 'batal';
            $feedback->save();
            return redirect()->back()->with('success', 'Feedback status updated to batal.');
        }else{
            return redirect()->back()->with('error', 'Feedback not found.');
        }
    }

    public function viewFeedbackDetail(Feedback $feedback){
        $replies = $feedback->feedbackReplies()->get();
        return view('customer.feedback_detail', compact('feedback','replies'));
    }

    public function viewFeedbackDetailAdmin(Feedback $feedback){
        $replies = $feedback->feedbackReplies()->get();
        return view('admin.feedback_detail', compact('feedback','replies'));
    }
}
