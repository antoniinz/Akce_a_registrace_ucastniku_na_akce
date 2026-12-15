<x-layout :title="$event->title">
    <p><a href="{{ route('events.index') }}">← Zpět na seznam</a></p>

    <div class="two">
        <section class="panel">
            <h1>{{ $event->title }}</h1>
            <p>🗓 {{ $event->starts_at->format('j. n. Y, H:i') }}</p>
            <p>📍 {{ $event->location }}</p>
            <p>
                @if ($event->isFull())
                    <span class="badge bad">Obsazeno</span>
                @else
                    <span class="badge ok">Zbývá {{ $event->remainingCapacity() }} z {{ $event->capacity }} míst</span>
                @endif
            </p>
        </section>

        <section class="panel">
            <h2 style="margin-top:0">Registrace</h2>

            @if ($errors->has('registration'))
                <div class="alert">{{ $errors->first('registration') }}</div>
            @endif

            @if ($event->isFull())
                <p><strong>Registrace je uzavřena</strong> – kapacita akce byla naplněna.</p>
            @else
                <form method="POST" action="{{ route('events.register', $event) }}" novalidate>
                    @csrf
                    <div class="field">
                        <label for="name">Jméno</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
                        @error('name') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn" type="submit">Zaregistrovat se</button>
                </form>
            @endif
        </section>
    </div>
</x-layout>
