<div class="card bg-base-100 shadow m-6 w-full max-w-3xl mx-auto">
    <div class="card-body">
        <form method="POST" action="/bulos">
            @csrf

            {{-- Texto del bulo --}}
            <div class="form-control w-full mb-2">
                <textarea
                    name="texto_bulo"
                    placeholder="Escribe aquí el texto del bulo..."
                    class="textarea textarea-bordered w-full resize-none"
                    rows="3"
                    maxlength="255"
                    required
                >{{ old('texto_bulo') }}</textarea>

                @error('texto_bulo')
                    <div class="label">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            {{-- Texto del desmentido --}}
            <div class="form-control w-full mb-2">
                <textarea
                    name="texto_desmentido"
                    placeholder="Escribe aquí la explicación real desmintiendo el bulo..."
                    class="textarea textarea-bordered w-full resize-none"
                    rows="3"
                    maxlength="255"
                    required
                >{{ old('texto_desmentido') }}</textarea>

                @error('texto_desmentido')
                    <div class="label">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="mt-4 flex items-center justify-end">
                <button type="submit" class="btn btn-primary btn-sm">
                    Publicar Bulo
                </button>
            </div>
        </form>
    </div>
</div>
