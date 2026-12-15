<x-layout title="Nadcházející akce">
    <h1>Nadcházející akce</h1>

    <form method="GET" action="{{ route('events.index') }}" class="filter">
        <div style="flex:1 1 180px">
            <label for="month">Měsíc</label>
            <input type="month" id="month" name="month" value="{{ request('month') }}">
            @error('month') <div class="error">Zadejte měsíc ve formátu RRRR-MM.</div> @enderror
        </div>
        <div style="flex:1 1 180px">
            <label for="location">Místo</label>
            <select id="location" name="location">
                <option value="">Všechna místa</option>
                @foreach ($locations as $location)
                    <option value="{{ $location }}" @selected(request('location') === $location)>{{ $location }}</option>
                @endforeach
            </select>
        </div>
        <div class="actions">
            <button class="btn" type="submit">Filtrovat</button>
            @if (request()->filled('month') || request()->filled('location'))
                <a class="btn ghost" href="{{ route('events.index') }}">Zrušit filtr</a>
            @endif
        </div>
    </form>

    @if ($events->isEmpty())
        <p class="meta">Žádné nadcházející akce neodpovídají zadanému filtru.</p>
    @else
        <div class="grid">
            @foreach ($events as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>

        @if ($events->hasPages())
            <div class="pager">
                @if ($events->onFirstPage())<span></span>@else<a class="btn ghost" href="{{ $events->previousPageUrl() }}">← Předchozí</a>@endif
                <span class="meta">Strana {{ $events->currentPage() }} z {{ $events->lastPage() }}</span>
                @if ($events->hasMorePages())<a class="btn ghost" href="{{ $events->nextPageUrl() }}">Další →</a>@else<span></span>@endif
            </div>
        @endif
    @endif
</x-layout>
