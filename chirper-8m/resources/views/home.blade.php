
<x-layout>
    <x-slot:title>
        Welcome
    </x-slot:title>
    <div class="max-w-2xl mx-auto">
        @forelse ($bulos as $bulo)
            <x-tarjeta :bulo="$bulo"/>
        @empty
            <p class="text-gray-500">No hay bulos.</p>
        @endforelse
    </div>
</x-layout>