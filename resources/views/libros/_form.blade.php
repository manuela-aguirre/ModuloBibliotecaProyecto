<style>
    .libro-form { max-width: 760px; margin: 0 auto; }
    .libro-form .field { margin-bottom: 1.1rem; }
    .libro-form input[type=text],
    .libro-form input[type=number],
    .libro-form input[type=url],
    .libro-form textarea,
    .libro-form select {
        width: 100%;
        border-radius: 0.75rem;
        border: 1px solid #cbd5e1;
        background: #fff;
        padding: 0.6rem 0.9rem;
        margin-top: 0.35rem;
    }
    .libro-form input:focus,
    .libro-form textarea:focus,
    .libro-form select:focus { border-color: #15803d; outline: 3px solid rgba(21, 128, 61, 0.15); outline-offset: 1px; }
    .libro-form label { font-weight: 600; color: #14532d; font-size: 0.85rem; }
    .libro-form .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .libro-form .hint { color: #64748b; font-size: 0.78rem; margin-top: 0.25rem; display: block; }
    .libro-form .required-mark { color: #b91c1c; margin-left: 0.15rem; }
    .libro-form .form-note { margin: 0 0 1rem; padding: 0.65rem 0.8rem; border-radius: 0.65rem; background: #f8fafc; color: #64748b; font-size: 0.8rem; }
    .libro-form .actions { margin-top: 1.5rem; display: flex; gap: 0.75rem; }
    .libro-form .btn-cancel { padding: 0.6rem 1.1rem; border-radius: 0.75rem; font-weight: 600; font-size: 0.85rem; text-decoration: none; color: #475569; background: #f1f5f9; }
    .libro-author-list { max-height: 220px; overflow-y: auto; display: grid; gap: 0.5rem; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.75rem; }
    .libro-author-option { display: flex; align-items: center; gap: 0.55rem; color: #334155; font-size: 0.9rem; }
    @media (max-width: 640px) { .libro-form .grid-2 { grid-template-columns: 1fr; } }
</style>

<div class="libro-form">
    <h3 class="mb-3 text-sm font-bold uppercase tracking-wide text-green-900">Información bibliográfica</h3>
    <p class="form-note">Los campos marcados con <span class="required-mark" aria-hidden="true">*</span> son obligatorios.</p>
    <div class="field">
        <label for="titulo">Título<span class="required-mark" aria-hidden="true">*</span></label>
        <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $libro->titulo ?? '') }}" required maxlength="150">
        <x-input-error :messages="$errors->get('titulo')" class="mt-1" />
    </div>

    <div class="field">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $libro->descripcion ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('descripcion')" class="mt-1" />
    </div>

    <div class="grid-2">
        <div class="field">
            <label for="editorial_id">Editorial<span class="required-mark" aria-hidden="true">*</span></label>
            <select id="editorial_id" name="editorial_id" required>
                <option value="">Selecciona una editorial</option>
                @foreach ($editoriales as $editorial)
                    <option value="{{ $editorial->id }}" @selected(old('editorial_id', $libro->editorial_id ?? '') == $editorial->id)>
                        {{ $editorial->nombre }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('editorial_id')" class="mt-1" />
        </div>

        <div class="field">
            <label for="genero_id">Género<span class="required-mark" aria-hidden="true">*</span></label>
            <select id="genero_id" name="genero_id" required>
                <option value="">Selecciona un género</option>
                @foreach ($generos as $genero)
                    <option value="{{ $genero->id }}" @selected(old('genero_id', $libro->genero_id ?? '') == $genero->id)>
                        {{ $genero->nombre }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('genero_id')" class="mt-1" />
        </div>
    </div>

    <div class="field">
        <fieldset>
            <legend class="font-semibold text-green-900">Autores</legend>
            <span class="hint">Marca uno o varios autores. Cada opción se puede seleccionar con un clic.</span>
            <div class="libro-author-list" role="group" aria-label="Seleccionar autores">
            @foreach ($autores as $autor)
                <label class="libro-author-option">
                    <input type="checkbox" name="autores[]" value="{{ $autor->id }}"
                           @checked(in_array($autor->id, old('autores', isset($libro) ? $libro->autores->pluck('id')->all() : [])))>
                    <span>{{ $autor->nombre }}</span>
                </label>
            @endforeach
            </div>
        </fieldset>
        <x-input-error :messages="$errors->get('autores')" class="mt-1" />
        <x-input-error :messages="$errors->get('autores.*')" class="mt-1" />
    </div>

    <h3 class="mb-3 mt-6 text-sm font-bold uppercase tracking-wide text-green-900">Identificación del libro</h3>
    <div class="field">
        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn" maxlength="20" value="{{ old('isbn', $libro->isbn ?? '') }}">
        <x-input-error :messages="$errors->get('isbn')" class="mt-1" />
    </div>

    <h3 class="mb-3 mt-6 text-sm font-bold uppercase tracking-wide text-green-900">Descubrimiento y acceso digital</h3>
    <div class="field">
        <label for="portada_url">URL de la portada (opcional)</label>
        <input type="url" id="portada_url" name="portada_url" value="{{ old('portada_url', $libro->portada_url ?? '') }}">
        <x-input-error :messages="$errors->get('portada_url')" class="mt-1" />
    </div>

    <div class="field">
        <label for="recurso_digital_url">Recurso digital (opcional)</label>
        <input type="url" id="recurso_digital_url" name="recurso_digital_url" maxlength="2048"
               value="{{ old('recurso_digital_url', $libro->recurso_digital_url ?? '') }}"
               aria-describedby="recurso-digital-ayuda">
        <span class="hint" id="recurso-digital-ayuda">Enlace al recurso autorizado por la biblioteca, por ejemplo, un libro electrónico o material institucional.</span>
        <x-input-error :messages="$errors->get('recurso_digital_url')" class="mt-1" />
    </div>

    <div class="field">
        <label for="palabras_clave">Palabras clave</label>
        <input type="text" id="palabras_clave" name="palabras_clave" maxlength="255" value="{{ old('palabras_clave', $libro->palabras_clave ?? '') }}">
        <span class="hint">Separadas por coma. Ayudan a encontrar el libro en el buscador.</span>
        <x-input-error :messages="$errors->get('palabras_clave')" class="mt-1" />
    </div>

    {{-- Solo al editar: el stock ya no se escribe a mano, se muestra --}}
    @isset($libro)
        <div class="field">
            <label>Ejemplares disponibles</label>
            <span class="hint">
                {{ $libro->stock }} disponible(s).
                Se actualiza solo desde
                <a href="{{ route('libros.ejemplares.index', $libro) }}" style="color:#14532d;font-weight:600;">Ejemplares</a>.
            </span>
        </div>
    @endisset

    <div class="actions">
        <x-primary-button>{{ isset($libro) ? 'Actualizar libro' : 'Guardar libro' }}</x-primary-button>
        <a href="{{ route('libros.index') }}" class="btn-cancel">Cancelar</a>
    </div>
</div>