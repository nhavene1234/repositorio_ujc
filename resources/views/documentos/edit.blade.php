<x-app-layout>
    <x-slot name="header">
        <h1 class="uj-titulo">Editar documento</h1>
    </x-slot>

    <div class="uj-editar">
        @include('documentos._form')
    </div>
</x-app-layout>