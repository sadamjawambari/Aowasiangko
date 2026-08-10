<div class="text-center mb-12">
    @if (!empty($tag))
        <span class="inline-block bg-secondary text-primary text-xs font-semibold px-3 py-1.5 rounded-full mb-3 uppercase tracking-wider">{{ $tag }}</span>
    @endif
    <h2 class="text-3xl md:text-4xl font-bold text-foreground">{{ $title }}</h2>
    @if (!empty($subtitle))
        <p class="text-muted-foreground mt-3 max-w-2xl mx-auto leading-relaxed">{{ $subtitle }}</p>
    @endif
</div>
