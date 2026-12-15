<x-layout title="Nová akce">
    <h1>Nová akce</h1>
    <form method="POST" action="{{ route('admin.events.store') }}" class="panel" style="max-width:640px" novalidate>
        @include('admin.events._form')
    </form>
</x-layout>
