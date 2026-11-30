@php
    $readOnly = $readOnly ?? false;
@endphp

<div class="row">
    <div class="mb-3 col-lg-8">
        <label for="real-estate-section-title" class="form-label">Título</label>
        <input type="text"
               name="title"
               class="form-control"
               id="real-estate-section-title"
               value="{{ old('title', $realEstateSection?->title) }}"
               placeholder="Título"
               @readonly($readOnly)>
    </div>

    <div class="mb-3 col-lg-4">
        <label for="real-estate-section-tag" class="form-label">Tag</label>
        <input type="text"
               name="tag"
               class="form-control"
               id="real-estate-section-tag"
               value="{{ old('tag', $realEstateSection?->tag) }}"
               placeholder="Tag"
               @readonly($readOnly)>
    </div>
</div>

<div class="mb-3">
    <label for="real-estate-section-description" class="form-label">Descrição breve</label>
    <input type="text"
           name="description"
           class="form-control"
           id="real-estate-section-description"
           value="{{ old('description', $realEstateSection?->description) }}"
           placeholder="Descrição"
           @readonly($readOnly)>
</div>

<div class="mb-3">
    <div class="form-check">
        <input name="active"
               value="1"
               @checked(old('active', $realEstateSection?->active ?? false))
               @disabled($readOnly)
               type="checkbox"
               class="form-check-input"
               id="real-estate-section-active">

        <label class="form-check-label" for="real-estate-section-active">
            {{ __('dashboard.active') }}?
        </label>
    </div>
</div>