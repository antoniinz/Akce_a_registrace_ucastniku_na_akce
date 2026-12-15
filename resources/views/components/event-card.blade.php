@props(['event', 'href' => null])

@php
    $remaining = $event->remainingCapacity();
    $href ??= route('events.show', $event);
@endphp

<article {{ $attributes->class('card') }}>
    <div>
        @if ($event->isFull())
            <span class="badge bad">Obsazeno</span>
        @elseif ($remaining <= max(1, (int) ceil($event->capacity * 0.2)))
            <span class="badge warn">Posledních {{ $remaining }} míst</span>
        @else
            <span class="badge ok">Volno: {{ $remaining }} / {{ $event->capacity }}</span>
        @endif
    </div>

    <h3>{{ $event->title }}</h3>

    <div class="meta">
        <div>🗓 <time datetime="{{ $event->starts_at->toIso8601String() }}">{{ $event->starts_at->format('j. n. Y, H:i') }}</time></div>
        <div>📍 {{ $event->location }}</div>
    </div>

    <a class="btn {{ $event->isFull() ? 'ghost' : '' }}" href="{{ $href }}">
        {{ $event->isFull() ? 'Zobrazit detail' : 'Detail a registrace' }}
    </a>
</article>
