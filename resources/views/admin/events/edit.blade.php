<x-layout title="Upravit akci">
    <h1>Upravit akci</h1>
    <form method="POST" action="{{ route('admin.events.update', $event) }}" class="panel" style="max-width:640px" novalidate>
        @method('PUT')
        @include('admin.events._form')
    </form>
</x-layout>
