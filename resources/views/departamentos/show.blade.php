<x-layouts.app titulo="Departamento {{ $departamento->codigo }}">
    <p><strong>Código:</strong> {{ $departamento->codigo }}</p>
    <p><strong>Denominación:</strong> {{ $departamento->denominacion }}</p>
    <a class="btn btn-secondary" href="{{ route('departamentos.index') }}">Volver</a>
</x-layouts.app>
