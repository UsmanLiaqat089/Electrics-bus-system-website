@extends('layouts.main')

@section('page-title', 'FAQs')

@section('content')

{{-- Ask a Question --}}
<div class="row g-4 mb-4">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-question-circle me-2 text-primary"></i>Ask a Question</h6>
            </div>
            <div class="card-body p-4">
                <p class="text-muted mb-3" style="font-size:13px;">
                    Have a question about our bus services? Ask below and our team will answer soon!
                </p>
                <form action="{{ route('faqs.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Your Question</label>
                        <textarea name="question" rows="4"
                            class="form-control @error('question') is-invalid @enderror"
                            placeholder="e.g. What is the fare from Lahore to Sahiwal?">{{ old('question') }}</textarea>
                        @error('question')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-paper-plane me-2"></i>Submit Question
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- My Questions --}}
    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-user-circle me-2 text-success"></i>My Questions</h6>
            </div>
            <div class="card-body p-3">
                @forelse($myFaqs as $faq)
                    <div class="mb-3 p-3" style="background:#f8f9fa;border-radius:10px;border-left:4px solid {{ $faq->status == 'answered' ? '#1e8e3e' : '#fbbc04' }}">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <strong style="font-size:14px;">Q: {{ $faq->question }}</strong>
                            <span class="{{ $faq->status == 'answered' ? 'badge-active' : '' }}"
                                style="{{ $faq->status == 'pending' ? 'background:#fff3cd;color:#856404;padding:3px 10px;border-radius:20px;font-size:11px;' : '' }}">
                                {{ ucfirst($faq->status) }}
                            </span>
                        </div>
                        @if($faq->answer)
                            <div class="mt-2 ps-2" style="border-left:2px solid #1a73e8;font-size:13px;color:#444;">
                                <i class="fas fa-reply me-1 text-primary"></i><strong>A:</strong> {{ $faq->answer }}
                            </div>
                        @else
                            <small class="text-muted"><i class="fas fa-clock me-1"></i>Awaiting answer...</small>
                        @endif
                    </div>
                @empty
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-question-circle fa-2x mb-2 d-block" style="opacity:0.3;"></i>
                        You haven't asked any questions yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Admin: Pending Questions to Answer --}}
@if(auth()->user()->isAdmin() && $pendingFaqs->count() > 0)
<div class="card mb-4" style="border-left: 4px solid #fbbc04;">
    <div class="card-header">
        <h6 class="mb-0 fw-bold"><i class="fas fa-clock me-2 text-warning"></i>Pending Questions
            <span class="badge bg-warning text-dark ms-2">{{ $pendingFaqs->count() }}</span>
        </h6>
    </div>
    <div class="card-body p-3">
        @foreach($pendingFaqs as $faq)
        <div class="mb-3 p-3" style="background:#fff3cd;border-radius:10px;">
            <div class="d-flex justify-content-between mb-2">
                <strong style="font-size:14px;">Q: {{ $faq->question }}</strong>
                <small class="text-muted">by {{ $faq->user->name }} · {{ $faq->created_at->diffForHumans() }}</small>
            </div>

            {{-- Answer form --}}
            <form action="{{ route('faqs.answer', $faq) }}" method="POST" class="d-flex gap-2 mb-2">
                @csrf
                <input type="text" name="answer" class="form-control form-control-sm"
                    placeholder="Type your answer here..." required>
                <button type="submit" class="btn btn-success btn-sm px-3">
                    <i class="fas fa-check me-1"></i>Answer
                </button>
            </form>

            {{-- Delete form separate --}}
            <form action="{{ route('faqs.destroy', $faq) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete this question?')">
                    <i class="fas fa-trash me-1"></i>Delete
                </button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- All Answered FAQs --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-comments me-2 text-primary"></i>Answered FAQs</h6>
        <span class="badge bg-primary">{{ $faqs->count() }} answered</span>
    </div>
    <div class="card-body p-3">
        @forelse($faqs as $i => $faq)
        <div class="mb-3" style="border-radius:12px;overflow:hidden;box-shadow:0 1px 5px rgba(0,0,0,0.05);">
            <div class="p-3 d-flex justify-content-between align-items-start"
                style="background:#e8f0fe;cursor:pointer;"
                onclick="toggleAnswer({{ $faq->id }})">
                <div>
                    <span style="background:#1a73e8;color:white;padding:2px 8px;border-radius:10px;font-size:11px;margin-right:8px;">Q{{ $i+1 }}</span>
                    <strong style="font-size:14px;">{{ $faq->question }}</strong>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <small class="text-muted" style="font-size:11px;">{{ $faq->user->name }}</small>
                    <i class="fas fa-chevron-down text-primary" id="icon-{{ $faq->id }}"></i>
                </div>
            </div>
            <div id="answer-{{ $faq->id }}" style="display:none;background:white;padding:15px 20px;border:1px solid #e8f0fe;">
                <i class="fas fa-reply me-2 text-success"></i>
                <strong style="color:#1e8e3e;">Answer:</strong>
                <span style="font-size:14px;color:#444;"> {{ $faq->answer }}</span>
                @if(auth()->user()->isAdmin())
                    <form action="{{ route('faqs.destroy', $faq) }}" method="POST" class="d-inline ms-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm"
                            onclick="return confirm('Delete this FAQ?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center text-muted py-4">
            <i class="fas fa-comments fa-2x mb-2 d-block" style="opacity:0.3;"></i>
            No answered FAQs yet. Be the first to ask!
        </div>
        @endforelse
    </div>
</div>

<script>
function toggleAnswer(id) {
    const answer = document.getElementById('answer-' + id);
    const icon   = document.getElementById('icon-' + id);
    if (answer.style.display === 'none') {
        answer.style.display = 'block';
        icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
    } else {
        answer.style.display = 'none';
        icon.classList.replace('fa-chevron-up', 'fa-chevron-down');
    }
}
</script>

@endsection