
<x-layout>
    <x-slot:title>
        Bienvenido/a   
    </x-slot:title>
    <div class="max-w-2xl mx-auto">

        <h1 class="text-3xl font-bold mb-4">Desmiente un bulo</h1>
        
        <!--Formulario de nuevos bulos-->
        <x-formulario-nuevo-bulo />
        
        <h1 class="text-3xl font-bold mb-4">Bulos desmentidos</h1>

        <!--Tarjetas de bulos-->
        @forelse ($bulos as $bulo)
            <x-tarjeta :bulo="$bulo"/>
        @empty
            <p class="text-gray-500">No hay bulos.</p>
        @endforelse
    
    </div>
</x-layout>