<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    // Show all FAQs + ask form
    public function index()
    {
        $faqs        = Faq::with('user')->where('status', 'answered')->latest()->get();
        $pendingFaqs = Faq::with('user')->where('status', 'pending')->latest()->get();
        $myFaqs      = Faq::where('user_id', auth()->id())->latest()->get();
        return view('faqs.index', compact('faqs', 'pendingFaqs', 'myFaqs'));
    }

    // User submits a question
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:500',
        ]);

        Faq::create([
            'user_id'  => auth()->id(),
            'question' => $request->question,
            'status'   => 'pending',
        ]);

        return redirect()->route('faqs.index')->with('success', 'Your question has been submitted! Admin will answer soon.');
    }

    // Admin answers a question
    public function answer(Request $request, Faq $faq)
    {
        $request->validate([
            'answer' => 'required|string',
        ]);

        $faq->update([
            'answer' => $request->answer,
            'status' => 'answered',
        ]);

        return redirect()->route('faqs.index')->with('success', 'Answer posted successfully!');
    }

    // Admin deletes a FAQ
    public function destroy(Faq $faq)
    {
        $faq->delete();
        return redirect()->route('faqs.index')->with('success', 'FAQ deleted successfully!');
    }
}