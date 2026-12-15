<x-layout title="Správa akcí">
    <div class="actions" style="justify-content:space-between;align-items:center;margin-bottom:1rem">
        <h1 style="margin:0">Správa akcí</h1>
        <a class="btn" href="{{ route('admin.events.create') }}">+ Nová akce</a>
    </div>

    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Název</th><th>Místo</th><th>Začátek</th><th>Registrace</th><th>Stav</th><th></th></tr></thead>
            <tbody>
            @forelse ($events as $event)
                <tr>
                    <td><a href="{{ route('admin.events.show', $event) }}">{{ $event->title }}</a></td>
                    <td>{{ $event->location }}</td>
                    <td>{{ $event->starts_at->format('j. n. Y H:i') }}</td>
                    <td>{{ $event->registrations_count }} / {{ $event->capacity }}</td>
                    <td>
                        @if (! $event->published)<span class="badge warn">Koncept</span>
                        @elseif ($event->starts_at->isPast())<span class="badge bad">Proběhla</span>
                        @else<span class="badge ok">Publikováno</span>@endif
                    </td>
                    <td><a href="{{ route('admin.events.edit', $event) }}">Upravit</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="meta">Zatím žádné akce.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($events->hasPages())
        <div class="pager">
            @if ($events->onFirstPage())<span></span>@else<a class="btn ghost" href="{{ $events->previousPageUrl() }}">← Předchozí</a>@endif
            <span class="meta">Strana {{ $events->currentPage() }} z {{ $events->lastPage() }}</span>
            @if ($events->hasMorePages())<a class="btn ghost" href="{{ $events->nextPageUrl() }}">Další →</a>@else<span></span>@endif
        </div>
    @endif
</x-layout>
