
@php
    $slideId = isset($slide->id) ? $slide->id : 'new';

    $textareaId = $textareaId ?? 'description_' . $slideId;
    $titleInputId = 'title_' . $slideId;

    $tabsId = 'slideTabs_' . $slideId;
@endphp

<div>
    {{-- Navegação das abas --}}
    <ul class="nav nav-tabs mb-4" id="{{ $tabsId }}" role="tablist">

        <li class="nav-item" role="presentation">
            <button
                class="nav-link active"
                id="content-tab-{{ $slideId }}"
                data-bs-toggle="tab"
                data-bs-target="#content-{{ $slideId }}"
                type="button"
                role="tab">
                <i class="mdi mdi-text-box-outline me-1"></i>
                Conteúdo
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button
                class="nav-link"
                id="property-tab-{{ $slideId }}"
                data-bs-toggle="tab"
                data-bs-target="#property-{{ $slideId }}"
                type="button"
                role="tab">
                <i class="mdi mdi-home-outline me-1"></i>
                Imóvel em destaque
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button
                class="nav-link"
                id="images-tab-{{ $slideId }}"
                data-bs-toggle="tab"
                data-bs-target="#images-{{ $slideId }}"
                type="button"
                role="tab">
                <i class="mdi mdi-image-outline me-1"></i>
                Imagens
            </button>
        </li>

    </ul>

    {{-- Conteúdo das abas --}}
    <div class="tab-content">

        {{-- ABA 1: CONTEÚDO --}}
        <div
            class="tab-pane fade show active"
            id="content-{{ $slideId }}"
            role="tabpanel">

            <div class="row">
                <div class="col-12 col-lg-6 mb-3">
                    <label for="{{ $titleInputId }}" class="form-label">
                        Título
                    </label>
    
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        id="{{ $titleInputId }}"
                        value="{{ isset($slide) ? $slide->title : '' }}"
                        placeholder="Título">
                </div>
    
                <div class="col-12 col-lg-6 mb-3">
                    <label for="subtitle_{{ $slideId }}" class="form-label">
                        Subtítulo
                    </label>
    
                    <input
                        type="text"
                        name="subtitle"
                        class="form-control"
                        id="subtitle_{{ $slideId }}"
                        value="{{ isset($slide) ? $slide->subtitle : '' }}"
                        placeholder="Subtítulo">
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-lg-8 mb-3">
                    <label for="link_{{ $slideId }}" class="form-label">
                        Link
                    </label>
    
                    <input
                        type="text"
                        name="link"
                        class="form-control"
                        id="link_{{ $slideId }}"
                        value="{{ isset($slide) ? $slide->link : '' }}"
                        placeholder="Link">
                </div>
    
                <div class="col-12 col-lg-4 mb-3">
                    <label for="btn_title_{{ $slideId }}" class="form-label">
                        Título do botão
                    </label>
    
                    <input
                        type="text"
                        name="btn_title"
                        class="form-control"
                        id="btn_title_{{ $slideId }}"
                        value="{{ isset($slide) ? $slide->btn_title : '' }}"
                        placeholder="Título do botão">
                </div>
            </div>

            <div class="mb-3">
                <label for="{{ $textareaId }}" class="form-label">
                    Descrição
                </label>

                <textarea
                    name="description"
                    id="{{ $textareaId }}"
                    placeholder="Texto"
                    class="form-control"
                    rows="8">{!! isset($slide->description) ? $slide->description : '' !!}</textarea>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input
                        name="active"
                        value="1"
                        {{ isset($slide->active) && $slide->active == 1 ? 'checked' : '' }}
                        type="checkbox"
                        class="form-check-input"
                        id="active_{{ $slideId }}">

                    <label
                        class="form-check-label"
                        for="active_{{ $slideId }}">
                        {{ __('dashboard.active') }}?
                    </label>
                </div>
            </div>

        </div>

        {{-- ABA 2: IMÓVEL EM DESTAQUE --}}
        <div
            class="tab-pane fade"
            id="property-{{ $slideId }}"
            role="tabpanel">

            <div class="row">
                <div class="col-12 col-lg-4 mb-3">
                    <label for="tag_{{ $slideId }}" class="form-label">
                        Tag / Etiqueta
                    </label>
    
                    <input
                        type="text"
                        name="tag"
                        class="form-control"
                        id="tag_{{ $slideId }}"
                        value="{{ $slide->tag ?? '' }}"
                        placeholder="Ex: Exclusividade, Lançamento, Destaque">
                </div>
    
                <div class="col-12 col-lg-8 mb-3">
                    <label for="feature_title_{{ $slideId }}" class="form-label">
                        Título do imóvel
                    </label>
    
                    <input
                        type="text"
                        name="feature_title"
                        class="form-control"
                        id="feature_title_{{ $slideId }}"
                        value="{{ $slide->feature_title ?? '' }}"
                        placeholder="Título do imóvel">
                </div>
            </div>

            <div class="mb-3">
                <label for="feature_description_{{ $slideId }}" class="form-label">
                    Descrição do imóvel
                </label>

                <textarea
                    name="feature_description"
                    class="form-control"
                    id="feature_description_{{ $slideId }}"
                    rows="3"
                    placeholder="Descrição do imóvel">{{ $slide->feature_description ?? '' }}</textarea>
            </div>

            <div class="row">

                <div class="col-12 col-lg-8 mb-3">
                    <label for="feature_link_{{ $slideId }}" class="form-label">
                        Link do imóvel
                    </label>
    
                    <input
                        type="text"
                        name="feature_link"
                        class="form-control"
                        id="feature_link_{{ $slideId }}"
                        value="{{ $slide->feature_link ?? '' }}"
                        placeholder="https://">
                </div>
    
                <div class="col-12 col-lg-4 mb-3">
                    <label for="feature_btn_title_{{ $slideId }}" class="form-label">
                        Título do botão
                    </label>
    
                    <input
                        type="text"
                        name="feature_btn_title"
                        class="form-control"
                        id="feature_btn_title_{{ $slideId }}"
                        value="{{ $slide->feature_btn_title ?? '' }}"
                        placeholder="Ex: Conheça o imóvel">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="feature_price_title_{{ $slideId }}" class="form-label">
                        Título do preço
                    </label>

                    <input
                        type="text"
                        name="feature_price_title"
                        class="form-control"
                        id="feature_price_title_{{ $slideId }}"
                        value="{{ $slide->feature_price_title ?? '' }}"
                        placeholder="Ex: A partir de">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="feature_price_{{ $slideId }}" class="form-label">
                        Preço (R$)
                    </label>

                    <input
                        type="text"
                        name="feature_price"
                        class="form-control money-mask"
                        value="{{ isset($slide->feature_price) ? number_format($slide->feature_price, 2, ',', '.') : '' }}"
                        placeholder="R$ 0,00">
                </div>
            </div>

        </div>

        {{-- ABA 3: IMAGENS --}}
        <div
            class="tab-pane fade"
            id="images-{{ $slideId }}"
            role="tabpanel">

            <div class="row">
                <div class="col-12 col-lg-6 mb-3">
                    <label class="form-label">
                        Imagem desktop
                    </label>
    
                    <input
                        type="file"
                        name="path_image"
                        accept="image/*"
                        data-plugins="dropify"
                        data-default-file="{{ isset($slide) && $slide->path_image ? url('storage/' . $slide->path_image) : '' }}">
    
                    <p class="text-muted text-center mt-2 mb-0">
                        {{ __('dashboard.text_img_size') }}
                        <b class="text-danger">2 MB</b>.
                    </p>
                </div>
    
                <div class="col-12 col-lg-6 mb-3">
                    <label class="form-label">
                        Imagem mobile
                    </label>
    
                    <input
                        type="file"
                        name="path_image_mobile"
                        accept="image/*"
                        data-plugins="dropify"
                        data-default-file="{{ isset($slide) && $slide->path_image_mobile ? url('storage/' . $slide->path_image_mobile) : '' }}">
    
                    <p class="text-muted text-center mt-2 mb-0">
                        {{ __('dashboard.text_img_size') }}
                        <b class="text-danger">2 MB</b>.
                    </p>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    
    document.addEventListener("DOMContentLoaded", function () {
        const textareaId = @json($textareaId);

        const textarea = document.getElementById(textareaId);

        if (textarea && !textarea.classList.contains('ckeditor-initialized')) {
            CKEDITOR.replace(textareaId, {
                toolbar: [
                    {
                        name: 'basicstyles',
                        items: ['Bold', 'Italic', 'Underline']
                    },
                ],
                height: 200
            });

            textarea.classList.add('ckeditor-initialized');
        }
    });

    document.addEventListener('input', function (e) {
        if (!e.target.classList.contains('money-mask')) {
            return;
        }

        let value = e.target.value.replace(/\D/g, '');

        value = (Number(value) / 100).toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        e.target.value = value;
    });
</script>
