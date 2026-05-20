<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = Feedback::latest()->get();

        return view('feedbacks.index', compact('feedbacks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string',
            'email' => 'nullable|email',
            'message' => 'required'
        ]);

        Feedback::create($validated);

        return redirect()->back()
            ->with('success', 'Feedback submitted successfully');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return redirect()->back()
            ->with('success', 'Feedback deleted');
    }
}