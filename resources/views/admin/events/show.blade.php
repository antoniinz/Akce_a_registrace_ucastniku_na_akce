<x-layout :title="$event->title">
    <p><a href="{{ route('admin.events.index') }}">← Zpět na správu</a></p>

    <div class="panel" style="margin-bottom:1rem">
        <h1>{{ $event->title }}</h1>
        <p>📍 {{ $event->location }} &nbsp;·&nbsp; 🗓 {{ $event->starts_at->format('j. n. Y, H:i') }}</p>
        <p>
            Registrováno {{ $event->registrations_count }} z {{ $event->capacity }}
            (zbývá {{ $event->remainingCapacity() }}) &nbsp;·&nbsp;
            @if ($event->published)<span class="badge ok">Publikováno</span>@else<span class="badge warn">Koncept</span>@endif
        </p>
        <div class="actions">
            <a class="btn" href="{{ route('admin.events.edit', $event) }}">Upravit</a>
            @if ($event->isPublicUpcoming())
                <a class="btn ghost" href="{{ route('events.show', $event) }}">Veřejný detail</a>
            @endif
            <form method="POST" action="{{ route('admin.events.destroy', $event) }}"
                  onsubmit="return confirm('Opravdu smazat akci včetně registrací?')">
                @csrf @method('DELETE')
                <button class="btn danger" type="submit">Smazat</button>
            </form>
        </div>
    </div>

    <h2>Registrace</h2>
    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Jméno</th><th>E-mail</th><th>Registrováno</th></tr></thead>
            <tbody>
            @forelse ($event->registrations as $registration)
                <tr>
                    <td>{{ $registration->name }}</td>
                    <td>{{ $registration->email }}</td>
                    <td>{{ $registration->registered_at->format('j. n. Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="meta">Zatím nikdo.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-layout>
