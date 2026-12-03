@php
    $bannerInner = $bannerInner ?? null;
    $formId = $formId ?? 'banner-inner-form';
@endphp

<div class="row">
    <div class="col-lg-12 mb-3">
        <label for="{{ $formId }}-title" class="form-label">Título</label>
        <input
            type="text"
            name="title"
            id="{{ $formId }}-title"
            class="form-control"
            value="{{ old('title', optional($bannerInner)->title) }}"
            maxlength="255"
            required
        >
    </div>

    <div class="col-12 mb-3">
        <label for="{{ $formId }}-description" class="form-label">Descrição</label>
        <input
            type="text"
            name="description"
            id="{{ $formId }}-description"
            class="form-control"
            value="{{ old('description', optional($bannerInner)->description) }}"
            required
        >
    </div>

    <div class="col-lg-6 mb-3">
        <label for="{{ $formId }}-image" class="form-label">Imagem</label>
        <input
            type="file"
            name="path_image"
            id="{{ $formId }}-image"
            class="form-control"
            accept=".jpg,.jpeg,.png,.webp,.avif"
            @if (!optional($bannerInner)->path_image) required @endif
        >
        <small class="form-text text-muted">Formatos: JPG, PNG, WebP ou AVIF. Máximo: 5 MB.</small>
    </div>

    @if (optional($bannerInner)->path_image)
        <div class="col-lg-6 mb-3">
            <label class="form-label d-block">Imagem atual</label>
            <img
                src="{{ asset('storage/'.$bannerInner->path_image) }}"
                alt="{{ $bannerInner->title }}"
                class="img-thumbnail"
                style="max-height: 180px"
            >
        </div>
    @endif
</div>