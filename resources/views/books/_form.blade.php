<h2>Bibliografski podatki</h2>
<div class="form-grid">
    <div>
        <label for="title">Naslov</label>
        <input id="title" name="title" value="{{ old('title', $book->title) }}" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
        @error('title') <small id="title-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="subtitle">Podnaslov</label>
        <input id="subtitle" name="subtitle" value="{{ old('subtitle', $book->subtitle) }}" @error('subtitle') aria-invalid="true" aria-describedby="subtitle-error" @enderror>
        @error('subtitle') <small id="subtitle-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="author_id">Avtor</label>
        <select id="author_id" name="author_id" @error('author_id') aria-invalid="true" aria-describedby="author_id-error" @enderror>
            <option value="">Izberi avtorja</option>
            @foreach($authors as $author)
                <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id) == $author->id)>{{ $author->first_name }} {{ $author->last_name }}</option>
            @endforeach
        </select>
        @error('author_id') <small id="author_id-error" class="field-error">{{ $message }}</small> @enderror
        @if($authors->isEmpty())
            <small><a href="{{ route('authors.create') }}">Najprej dodaj avtorja.</a></small>
        @endif
    </div>
    <div>
        <label for="category_id">Kategorija</label>
        <select id="category_id" name="category_id" @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror>
            <option value="">Brez kategorije</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>
                    {{ $category->name }}{{ $category->trashed() || ! $category->is_visible ? ' (trenutna)' : '' }}
                </option>
            @endforeach
        </select>
        @error('category_id') <small id="category_id-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="isbn">ISBN</label>
        <input id="isbn" name="isbn" inputmode="numeric" value="{{ old('isbn', $book->isbn) }}" @error('isbn') aria-invalid="true" aria-describedby="isbn-error" @enderror>
        @error('isbn') <small id="isbn-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="language">Jezik</label>
        <select id="language" name="language" @error('language') aria-invalid="true" aria-describedby="language-error" @enderror>
            @foreach($languages as $code => $language)
                <option value="{{ $code }}" @selected(old('language', $book->language) === $code)>{{ ucfirst($language) }}</option>
            @endforeach
        </select>
        @error('language') <small id="language-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="pages">Število strani</label>
        <input id="pages" name="pages" type="number" value="{{ old('pages', $book->pages) }}" @error('pages') aria-invalid="true" aria-describedby="pages-error" @enderror>
        @error('pages') <small id="pages-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="published_at">Datum in čas izida</label>
        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $book->published_at?->format('Y-m-d\TH:i')) }}" @error('published_at') aria-invalid="true" aria-describedby="published_at-error" @enderror>
        @error('published_at') <small id="published_at-error" class="field-error">{{ $message }}</small> @enderror
    </div>
</div>

<section class="form-section" aria-labelledby="book-loan">
    <h2 id="book-loan">Izposoja</h2>
    <div class="form-grid">
        <div>
            <label for="copies">Število izvodov</label>
            <input id="copies" name="copies" type="number" value="{{ old('copies', $book->copies) }}" @error('copies') aria-invalid="true" aria-describedby="copies-error" @enderror>
            @error('copies') <small id="copies-error" class="field-error">{{ $message }}</small> @enderror
        </div>
        <div class="form-option-field">
            {{-- Brskalnik pri prazni kljukici pošlje samo skrito vrednost 0. --}}
            <input name="is_available" type="hidden" value="0">
            <label for="is_available" class="form-option">
                <input id="is_available" name="is_available" type="checkbox" value="1" @checked(old('is_available', $book->is_available)) @error('is_available') aria-invalid="true" aria-describedby="is_available-error" @enderror>
                Na voljo za izposojo
            </label>
            @error('is_available') <small id="is_available-error" class="field-error">{{ $message }}</small> @enderror
        </div>
    </div>
</section>
