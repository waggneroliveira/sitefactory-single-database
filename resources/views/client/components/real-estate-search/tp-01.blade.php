@php
    $homeSearch = $homeSearch ?? false;
@endphp

<section id="search" class="{{ $homeSearch ? 'container position-relative mt-negative' : 'mb-4' }}">
    <form action="{{ route('imoveis') }}#imoveis" method="GET" class="property-search bg-white shadow-lg rounded-3 p-3 p-lg-4">
        <div class="row g-3 align-items-end">
            @if ($errors->any())
                <div class="col-12">
                    <div class="alert alert-danger mb-0" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="col-12 col-lg-4">
                <label for="real-estate-search" class="form-label font-changa font-15 font-semibold">Palavra-chave</label>
                <input
                    type="search"
                    id="real-estate-search"
                    name="q"
                    class="form-control"
                    value="{{ old('q', request('q')) }}"
                    placeholder="Nome ou descrição do imóvel"
                    maxlength="100"
                >
            </div>

            <div class="col-12 col-md-6 col-lg-2">
                <label for="real-estate-tag" class="form-label font-changa font-15 font-semibold">Categoria / situação</label>
                <select id="real-estate-tag" name="tag_id" class="form-select">
                    <option value="">Todas</option>
                    @foreach ($realEstateTags as $tag)
                        <option value="{{ $tag->id }}" @selected(old('tag_id', request('tag_id')) == $tag->id)>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label for="real-estate-min-price" class="form-label font-changa font-15 font-semibold">Preço mínimo</label>
                <div class="input-group">
                    <span class="input-group-text" aria-hidden="true">R$</span>
                    <input
                        type="number"
                        id="real-estate-min-price"
                        name="min_price"
                        class="form-control"
                        min="0"
                        step="any"
                        value="{{ old('min_price', request('min_price')) }}"
                        inputmode="decimal"
                    >
                </div>
                @error('min_price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label for="real-estate-max-price" class="form-label font-changa font-15 font-semibold">Preço máximo</label>
                <div class="input-group">
                    <span class="input-group-text" aria-hidden="true">R$</span>
                    <input
                        type="number"
                        id="real-estate-max-price"
                        name="max_price"
                        class="form-control"
                        min="0"
                        step="any"
                        value="{{ old('max_price', request('max_price')) }}"
                        inputmode="decimal"
                    >
                </div>
                @error('max_price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-12 col-md-6 col-lg-2">
                <label for="real-estate-sort" class="form-label font-changa font-15 font-semibold">Ordenar por</label>
                <select id="real-estate-sort" name="sort" class="form-select">
                    <option value="recent" @selected(old('sort', request('sort', 'recent')) === 'recent')>Mais recentes</option>
                    <option value="price_asc" @selected(old('sort', request('sort')) === 'price_asc')>Menor preço</option>
                    <option value="price_desc" @selected(old('sort', request('sort')) === 'price_desc')>Maior preço</option>
                </select>
            </div>

            <div class="col-12 d-flex flex-column flex-sm-row justify-content-end gap-2">
                <a href="{{ route('imoveis') }}#imoveis" class="btn btn-outline-secondary px-4">
                    Limpar filtros
                </a>
                <button type="submit" class="btn-search bg-button-one rounded-2 color-button-one py-2 px-4 font-changa font-15 font-semibold">
                    Buscar imóveis <i class="bi bi-search ms-2" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </form>
</section>
