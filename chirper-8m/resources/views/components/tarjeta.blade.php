@props(['bulo'])

<div class="w-full max-w-3xl mx-auto perspective mb-6">
    <div x-data="{ flipped: false }"
         class="relative w-full min-h-[14rem]"
         :class="flipped ? 'rotate-y-180' : ''"
         @click.away="flipped = false"
         style="transform-style: preserve-3d; transition: transform 0.6s;">

        {{-- FRONT --}}
        <div class="absolute inset-0 backface-hidden bg-white shadow-lg rounded-lg p-6 flex flex-col justify-between space-y-6">

            {{-- Avatar y nombre --}}
            <div class="flex items-center space-x-3">
                @if($bulo->user)
                    <img src="https://avatars.laravel.cloud/{{ urlencode($bulo->user->email) }}"
                         alt="{{ $bulo->user->name }}'s avatar"
                         class="w-10 h-10 rounded-full" />

                    <div class="flex flex-col">
                        <span class="font-semibold">{{ $bulo->user->name }}</span>
                        <span class="text-xs text-gray-500">{{ $bulo->created_at->locale('es')->diffForHumans() }}</span>
                    </div>
                @else
                    <img src="https://avatars.laravel.cloud/f61123d5-0b27-434c-a4ae-c653c7fc9ed6?vibe=stealth"
                         alt="Anonymous User"
                         class="w-10 h-10 rounded-full" />

                    <div class="flex flex-col">
                        <span class="font-semibold">Anónimo</span>
                        <span class="text-xs text-gray-500">{{ $bulo->created_at->diffForHumans() }}</span>
                    </div>
                @endif
            </div>

            {{-- Texto del bulo --}}
            <p class="text-gray-800 text-base leading-relaxed flex-1">
                {{ $bulo->texto_bulo }}
            </p>

            {{-- Footer con botones --}}
            <div class="flex items-center justify-between pt-4">

                {{-- Botón Desmentir --}}
                <button @click.stop="flipped = true"
                        class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-5 rounded shadow">
                    Desmentir
                </button>

                {{-- Botones Editar + Eliminar --}}
                @can('update', $bulo)
                    <div class="flex gap-1">
                        <a href="/bulos/{{ $bulo->id }}/edit" class="btn btn-ghost btn-xs">
                            Editar
                        </a>
                        <form method="POST" action="/bulos/{{ $bulo->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('¿Quieres borrar este bulo?')"
                                class="btn btn-ghost btn-xs text-error">
                                Borrar
                            </button>
                        </form>
                    </div>
                @endcan
            </div>

        </div>

        {{-- BACK --}}
        <div class="absolute inset-0 backface-hidden rotate-y-180 bg-white shadow-lg rounded-lg p-6 flex flex-col justify-between space-y-6">

            {{-- Texto del desmentido --}}
            <p class="text-gray-800 text-base leading-relaxed flex-1">
                {{ $bulo->texto_desmentido }}
            </p>

            {{-- Botón Volver --}}
            <button @click.stop="flipped = false"
                    class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-5 rounded shadow self-start">
                Volver
            </button>

        </div>
    </div>
</div>

<style>
    .perspective { perspective: 1000px; }
    .rotate-y-180 { transform: rotateY(180deg); }
    .backface-hidden { backface-visibility: hidden; }
</style>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
