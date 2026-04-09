@extends('layouts.app')

@section('title', 'Create Thread')

@section('content')
<!-- Breadcrumbs -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}"><i class="fas fa-home"></i> Forums</a></li>
        @foreach($breadcrumbs as $crumb)
            @if($crumb['url'])
                <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['title'] }}</a></li>
            @else
                <li class="breadcrumb-item active">{{ $crumb['title'] }}</li>
            @endif
        @endforeach
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card-forum">
            <div class="card-header-forum">
                <i class="fas fa-plus me-2"></i>Create New Thread in {{ $node->title }}
            </div>
            <div class="card-body p-4">
                <form action="{{ route('thread.store', $node->node_id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold">Thread Title</label>
                        <input type="text" name="title" id="title" 
                               class="form-control form-control-lg @error('title') is-invalid @enderror" 
                               value="{{ old('title') }}" 
                               placeholder="Enter a descriptive title for your thread"
                               required maxlength="150">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="message" class="form-label fw-bold">Message</label>
                        <textarea name="message" id="message" 
                                  class="form-control @error('message') is-invalid @enderror" 
                                  rows="12" 
                                  placeholder="Write your message here..."
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            BBCode is supported: [b]bold[/b], [i]italic[/i], [u]underline[/u], [url]link[/url], [img]image[/img], [quote]quote[/quote], [code]code[/code]
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('forum.show', [$node->node_id, Str::slug($node->title)]) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-forum btn-lg">
                            <i class="fas fa-paper-plane me-1"></i>Create Thread
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
