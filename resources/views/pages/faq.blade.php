@extends('layouts.app')

@section('title', 'FAQ - AOWASIANGKO')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'FAQ', 'title' => 'Pertanyaan Umum', 'subtitle' => 'Jawaban atas pertanyaan yang paling sering ditanyakan seputar AOWASIANGKO.'])

    <div class="space-y-3">
        @foreach ($faqs as $i => $item)
            <div class="bg-card border border-border rounded-xl overflow-hidden">
                <button data-faq-toggle class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-muted/50 transition-colors">
                    <span class="font-semibold text-foreground text-sm">{{ $item['q'] }}</span>
                    <i data-lucide="{{ $i === 0 ? 'chevron-up' : 'chevron-down' }}" class="w-4.5 h-4.5 flex-shrink-0 {{ $i === 0 ? 'text-primary' : 'text-muted-foreground' }}"></i>
                </button>
                <div data-faq-panel class="{{ $i === 0 ? '' : 'hidden' }} px-6 pb-5 text-sm text-muted-foreground leading-relaxed border-t border-border pt-3">
                    {{ $item['a'] }}
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
