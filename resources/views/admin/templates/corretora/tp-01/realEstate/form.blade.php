@php
    $formId = $formId ?? 'create';
    $features = old('features', $realEstate?->features ?? []);

    if (is_string($features)) {
        $features = json_decode($features, true) ?? [];
    }

    if (is_array($features) && count($features) === 1 && is_string($features[0] ?? null)) {
        $decodedFeatures = json_decode($features[0], true);

        if (is_array($decodedFeatures)) {
            $features = $decodedFeatures;
        }
    }

    $features = is_array($features)
        ? array_values(array_map(
            static fn ($feature) => is_array($feature) ? $feature : ['name' => $feature],
            array_filter($features, static fn ($feature) => is_array($feature) || is_string($feature))
        ))
        : [];
    $construction = $realEstate?->construction;
    $storedSteps = $construction
        ? $construction->steps->map(fn ($step) => [
            'name' => $step->name,
            'progress' => $step->progress,
            'order' => $step->order,
        ])->all()
        : [];
    $steps = old('steps', $storedSteps);
    $textareaId = $textareaId ?? 'property-description-' . $formId;
    $aboutTextareaId = 'property-about-text-' . $formId;
    $reasonTextareaId = 'property-reason-text-' . $formId;
    $galleryUploadFormId = 'property-gallery-upload-' . ($realEstate?->id ?? $formId);
    $floorPlansUploadFormId = 'property-floor-plans-upload-' . ($realEstate?->id ?? $formId);
    $constructionImagesFormId = 'property-construction-images-upload-' . ($realEstate?->id ?? $formId);
    $constructionVideoFormId = 'property-construction-video-upload-' . ($realEstate?->id ?? $formId);

    if (empty($steps)) {
        $steps = [['name' => '', 'progress' => 0, 'order' => 0]];
    }

    $overallProgress = \App\Models\PropertyConstruction::calculateOverallProgress($steps);
    $nextStepIndex = max(array_map('intval', array_keys($steps))) + 1;
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Não foi possível salvar. Verifique:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="property-main-tab-{{ $formId }}" data-bs-toggle="tab" data-bs-target="#property-main-{{ $formId }}" type="button" role="tab">Imóvel</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="property-content-tab-{{ $formId }}" data-bs-toggle="tab" data-bs-target="#property-content-{{ $formId }}" type="button" role="tab">Conteúdo</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="property-construction-tab-{{ $formId }}" data-bs-toggle="tab" data-bs-target="#property-construction-{{ $formId }}" type="button" role="tab">Andamento da obra</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="property-gallery-tab-{{ $formId }}" data-bs-toggle="tab" data-bs-target="#property-gallery-{{ $formId }}" type="button" role="tab">Galeria</button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="property-main-{{ $formId }}" role="tabpanel" aria-labelledby="property-main-tab-{{ $formId }}">
        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label" for="property-title-{{ $formId }}">Nome do imóvel *</label>
                <input class="form-control" id="property-title-{{ $formId }}" name="title" value="{{ old('title', $realEstate?->title) }}" required maxlength="255">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="property-tag-{{ $formId }}">Etiqueta</label>
                <select class="form-select" id="property-tag-{{ $formId }}" name="tag_id">
                    <option value="">Sem etiqueta</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}" @selected(old('tag_id', $realEstate?->tag_id) == $tag->id)>{{ $tag->name }}</option>
                    @endforeach
                </select>
            </div>    

            <div class="col-12 mb-3">
                <div class="form-check">
                    <input type="hidden" name="highlights" value="0">
                    <input class="form-check-input"
                           id="property-highlights-{{ $formId }}"
                           name="highlights"
                           type="checkbox"
                           value="1"
                           @checked(old('highlights', $realEstate?->highlights ?? false))>
                    <label class="form-check-label" for="property-highlights-{{ $formId }}">
                        Destacar na home
                    </label>
                </div>
            </div>

            <div class="col-12 mb-3" id="features-container-{{ $formId }}">

                <label class="form-label">Características do imóvel</label>

                {{-- Campo que será enviado ao Laravel --}}
                <input
                    type="hidden"
                    name="features"
                    class="features-json"
                    value="{{ json_encode($features) }}">

                <div class="features-list"></div>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-primary mt-2 add-feature">
                    <i class="mdi mdi-plus me-1"></i>
                    Adicionar característica
                </button>

                <small class="text-muted d-block mt-2">
                    Adicione características como quartos, banheiros, garagem,
                    cozinha e outras comodidades do imóvel.
                </small>

            </div>

            <div class="col-12 mb-3">
                <label class="form-label" for="{{ $textareaId }}">Descrição</label>
                <textarea class="form-control ckeditor" id="{{ $textareaId }}" name="description" rows="3">{{ old('description', $realEstate?->description) }}</textarea>
            </div>

            <div class="row col-12">
                <div class="col-12 col-lg-8">
                    <label class="form-label" for="property-price-title-{{ $formId }}">Título do preço</label>
                    <input class="form-control mb-3" id="property-price-title-{{ $formId }}" name="feature_price_title" value="{{ old('feature_price_title', $realEstate?->feature_price_title) }}" maxlength="255">
                </div>
                <div class="col-12 col-lg-4">
                    <label class="form-label" for="property-price-{{ $formId }}">Preço em destaque</label>
                    <input class="form-control money-mask" id="property-price-{{ $formId }}" name="feature_price" type="text" placeholder="R$ 0,00" value="{{ isset($realEstate->feature_price) ? number_format($realEstate->feature_price, 2, ',', '.') : '' }}">
                </div>
            </div>

            <div class="col-12 mb-3">
                    <div class="col-12">
                        <label for="property-maps-{{ $formId }}" class="form-label">Mapa ou código de incorporação</label>
                        <input type="text" name="maps" class="form-control" id="property-maps-{{ $formId }}"
                        value="{{ old('maps', $realEstate?->maps) }}" placeholder="Mapa">
                        <div class="instructions">
                            <h5>Como usar:</h5>
                            <ol>
                                <li>Vá ao Google Maps e encontre o local desejado</li>
                                <li>Clique no botão "Compartilhar" e depois em "Incorporar um mapa"</li>
                                <li>Selecione e copie todo o código iframe</li>
                                <li>Cole o código no campo acima - o link será extraído automaticamente</li>
                            </ol>
                        </div>
                    </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="property-content-{{ $formId }}" role="tabpanel" aria-labelledby="property-content-tab-{{ $formId }}">
        <h5>Sobre o empreendimento</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Título</label>
                <input class="form-control" name="about_title" value="{{ old('about_title', $realEstate?->about_title) }}" maxlength="255">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Subtítulo</label>
                <input class="form-control" name="about_subtitle" value="{{ old('about_subtitle', $realEstate?->about_subtitle) }}" maxlength="255">
            </div>
            <div class="col-12 mb-3">
                <label class="form-label" for="{{ $aboutTextareaId }}">Texto</label>
                <textarea class="form-control ckeditor" id="{{ $aboutTextareaId }}" name="about_text" rows="3">{{ old('about_text', $realEstate?->about_text) }}</textarea>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Imagem</label>
                <input class="form-control" name="about_path_image" type="file" accept="image/*">
                @if ($realEstate?->about_path_image)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $realEstate->about_path_image) }}" alt="Imagem atual sobre o empreendimento" style="max-width: 180px; max-height: 100px;">
                        <div class="form-check">
                            <input class="form-check-input" id="remove-about-image-{{ $formId }}" type="checkbox" name="remove_about_path_image" value="1">
                            <label class="form-check-label" for="remove-about-image-{{ $formId }}">Remover imagem atual</label>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <hr>

        <h5>Motivos para escolher</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Título</label>
                <input class="form-control" name="reason_title" value="{{ old('reason_title', $realEstate?->reason_title) }}" maxlength="255">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Subtítulo</label>
                <input class="form-control" name="reason_subtitle" value="{{ old('reason_subtitle', $realEstate?->reason_subtitle) }}" maxlength="255">
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Texto</label>
                <textarea class="form-control ckeditor" id="{{ $reasonTextareaId }}" name="reason_text" rows="3">{{ old('reason_text', $realEstate?->reason_text) }}</textarea>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Imagem</label>
                <input class="form-control" name="reason_path_image" type="file" accept="image/*">
                @if ($realEstate?->reason_path_image)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $realEstate->reason_path_image) }}" alt="Imagem atual dos motivos" style="max-width: 180px; max-height: 100px;">
                        <div class="form-check">
                            <input class="form-check-input" id="remove-reason-image-{{ $formId }}" type="checkbox" name="remove_reason_path_image" value="1">
                            <label class="form-check-label" for="remove-reason-image-{{ $formId }}">Remover imagem atual</label>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <hr>

        <h5>Plantas baixas</h5>
        @if ($realEstate?->exists)
            <div class="border rounded-3 p-3 mb-4">
                <label class="form-label fw-semibold" for="property-floor-plans-{{ $formId }}">Adicionar imagens das plantas baixas</label>
                <input
                    class="form-control"
                    id="property-floor-plans-{{ $formId }}"
                    type="file"
                    name="floor_plans[]"
                    form="{{ $floorPlansUploadFormId }}"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    multiple
                    required>
                <small class="form-text text-muted d-block mt-2">Selecione uma ou mais imagens. O limite é de 2 MB por imagem.</small>
                <button class="btn btn-primary mt-3" type="submit" form="{{ $floorPlansUploadFormId }}">
                    <i class="mdi mdi-upload me-1"></i> Enviar plantas baixas
                </button>
            </div>

            @if ($realEstate->floorPlans->isNotEmpty())
                <div class="row g-3">
                    @foreach ($realEstate->floorPlans as $floorPlan)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="border rounded-3 p-2 h-100">
                                <img
                                    src="{{ asset('storage/'.$floorPlan->file) }}"
                                    class="img-fluid rounded-2 w-100"
                                    style="height: 150px; object-fit: contain;"
                                    alt="Planta baixa do imóvel {{ $realEstate->title }}"
                                    loading="lazy">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger w-100 mt-2 btSubmitDeleteItem"
                                    form="property-floor-plan-delete-{{ $floorPlan->id }}"
                                    aria-label="Remover planta baixa">
                                    <i class="mdi mdi-delete-outline me-1"></i> Remover
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0">Ainda não há plantas baixas cadastradas para este imóvel.</p>
            @endif
        @else
            <div class="alert alert-info mb-0">
                Salve o imóvel para habilitar o cadastro das plantas baixas.
            </div>
        @endif
    </div>

    <div class="tab-pane fade" id="property-construction-{{ $formId }}" role="tabpanel" aria-labelledby="property-construction-tab-{{ $formId }}">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Título da seção</label>
                <input class="form-control" name="construction[title]" value="{{ old('construction.title', $construction?->title ?? 'Andamento da Obra') }}" maxlength="255">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Mês de referência</label>
                <input class="form-control" name="construction[reference_month]" value="{{ old('construction.reference_month', $construction?->reference_month) }}" placeholder="Ex.: Novembro/2026" maxlength="50">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="construction-overall-progress-{{ $formId }}">Progresso geral (%)</label>
                <input class="form-control" id="construction-overall-progress-{{ $formId }}" type="number" value="{{ $overallProgress }}" readonly>
                <small class="form-text text-muted">Calculado automaticamente com base nas etapas cadastradas.</small>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Etapas da obra</h5>
            <button type="button" class="btn btn-sm btn-outline-primary" data-add-step="{{ $formId }}">
                <i class="mdi mdi-plus"></i> Adicionar etapa
            </button>
        </div>
        <div id="construction-steps-{{ $formId }}" class="construction-steps" data-next-index="{{ $nextStepIndex }}" data-form-id="{{ $formId }}">
            @foreach ($steps as $index => $step)
                <div class="row align-items-end mb-2 construction-step">
                    <input type="hidden" name="steps[{{ $index }}][order]" value="{{ $step['order'] ?? $index }}">
                    <div class="col-md-7">
                        <label class="form-label">Nome da etapa</label>
                        <input class="form-control" name="steps[{{ $index }}][name]" value="{{ $step['name'] ?? '' }}" maxlength="255">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Progresso (%)</label>
                        <input class="form-control" name="steps[{{ $index }}][progress]" type="number" min="0" max="100" value="{{ $step['progress'] ?? 0 }}">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100" data-remove-step aria-label="Remover etapa">
                            <i class="mdi mdi-delete"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($realEstate?->exists)
            <hr>
            <h5 class="mb-3">Fotos e vídeos do andamento</h5>
            <div class="row g-3 mb-4">
                <div class="col-lg-7">
                    <label class="form-label fw-semibold" for="property-construction-images-{{ $formId }}">Adicionar imagens</label>
                    <input
                        class="form-control"
                        id="property-construction-images-{{ $formId }}"
                        type="file"
                        name="images[]"
                        form="{{ $constructionImagesFormId }}"
                        accept="image/jpeg,image/png,image/webp,image/gif"
                        multiple
                        required>
                    <small class="form-text text-muted d-block mt-2">Selecione uma ou mais imagens. O limite é de 2 MB por imagem.</small>
                    <button class="btn btn-primary mt-3" type="submit" form="{{ $constructionImagesFormId }}">
                        <i class="mdi mdi-upload me-1"></i> Enviar imagens
                    </button>
                </div>
                <div class="col-lg-5">
                    <label class="form-label fw-semibold" for="property-construction-video-{{ $formId }}">Adicionar vídeo do YouTube</label>
                    <input
                        class="form-control"
                        id="property-construction-video-{{ $formId }}"
                        type="url"
                        name="youtube_url"
                        form="{{ $constructionVideoFormId }}"
                        value="{{ old('youtube_url') }}"
                        placeholder="https://www.youtube.com/watch?v=..."
                        required>
                    <small class="form-text text-muted d-block mt-2">Informe o link de um vídeo do YouTube. Não é permitido enviar arquivos de vídeo.</small>
                    <button class="btn btn-primary mt-3" type="submit" form="{{ $constructionVideoFormId }}">
                        <i class="mdi mdi-youtube me-1"></i> Adicionar vídeo
                    </button>
                </div>
            </div>

            <h6 class="mb-3">Arquivos cadastrados</h6>
            @if ($realEstate->constructionMedia->isNotEmpty())
                <div class="row g-3">
                    @foreach ($realEstate->constructionMedia as $media)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="border rounded-3 p-2 h-100">
                                @if ($media->type === 'image' && $media->file)
                                    <img
                                        src="{{ asset('storage/'.$media->file) }}"
                                        class="img-fluid rounded-2 w-100"
                                        style="height: 150px; object-fit: cover;"
                                        alt="Imagem do andamento da obra de {{ $realEstate->title }}"
                                        loading="lazy">
                                @else
                                    <div class="d-flex flex-column align-items-center justify-content-center bg-light rounded-2" style="height: 150px;">
                                        <i class="mdi mdi-youtube text-danger" style="font-size: 3rem;"></i>
                                        <a href="{{ $media->youtube_url }}" target="_blank" rel="noopener noreferrer">Abrir vídeo</a>
                                    </div>
                                @endif
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger w-100 mt-2 btSubmitDeleteItem"
                                    form="property-construction-media-delete-{{ $media->id }}"
                                    aria-label="Remover arquivo do andamento da obra">
                                    <i class="mdi mdi-delete-outline me-1"></i> Remover
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0">Ainda não há imagens ou vídeos cadastrados para o andamento da obra.</p>
            @endif
        @else
            <div class="alert alert-info mb-0">
                Salve o imóvel para habilitar o cadastro de imagens e vídeos do andamento da obra.
            </div>
        @endif
    </div>

    <div class="tab-pane fade" id="property-gallery-{{ $formId }}" role="tabpanel" aria-labelledby="property-gallery-tab-{{ $formId }}">
        @if ($realEstate?->exists)
            <div class="border rounded-3 p-3 mb-4">
                <label class="form-label fw-semibold" for="property-gallery-files-{{ $formId }}">Adicionar imagens</label>
                <input
                    class="form-control"
                    id="property-gallery-files-{{ $formId }}"
                    type="file"
                    name="file[]"
                    form="{{ $galleryUploadFormId }}"
                    accept="image/*"
                    multiple
                    required>
                <small class="form-text text-muted d-block mt-2">Selecione uma ou mais imagens. O limite é de 2 MB por imagem.</small>
                <button class="btn btn-primary mt-3" type="submit" form="{{ $galleryUploadFormId }}">
                    <i class="mdi mdi-upload me-1"></i> Enviar imagens
                </button>
            </div>

            <h5 class="mb-3">Imagens cadastradas</h5>
            @if ($realEstate->galleries->isNotEmpty())
                <div class="row g-3">
                    @foreach ($realEstate->galleries as $gallery)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="border rounded-3 p-2 h-100">
                                <img
                                    src="{{ asset('storage/'.$gallery->file) }}"
                                    class="img-fluid rounded-2 w-100"
                                    style="height: 150px; object-fit: cover;"
                                    alt="Imagem da galeria de {{ $realEstate->title }}"
                                    loading="lazy">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger w-100 mt-2 btSubmitDeleteItem"
                                    form="property-gallery-delete-{{ $gallery->id }}"
                                    aria-label="Remover imagem da galeria">
                                    <i class="mdi mdi-delete-outline me-1"></i> Remover
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0">Ainda não há imagens cadastradas para este imóvel.</p>
            @endif
        @else
            <div class="alert alert-info mb-0">
                Salve o imóvel para habilitar o cadastro da galeria de imagens.
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const modal = document.getElementById(@json('realestate-' . $formId));

        if (!modal) {
            return;
        }

        function initializeEditors(container) {
            if (!container || !window.CKEDITOR) {
                return;
            }

            container.querySelectorAll('textarea.ckeditor').forEach(function (textarea) {
                const instance = window.CKEDITOR.instances[textarea.id];

                if (textarea.classList.contains('ckeditor-initialized') && instance) {
                    return;
                }

                if (instance) {
                    instance.destroy(true);
                }

                window.CKEDITOR.replace(textarea.id, {
                    toolbar: [
                        {
                            name: 'basicstyles',
                            items: ['Bold', 'Italic', 'Underline']
                        },
                        {
                            name: 'paragraph',
                            items: [
                                'NumberedList',
                                'BulletedList',
                                '-',
                                'Outdent',
                                'Indent',
                                '-',
                                'Blockquote',
                                '-',
                                'JustifyLeft',
                                'JustifyCenter',
                                'JustifyRight',
                                'JustifyBlock'
                            ]
                        },
                    ],
                    height: 200
                });

                textarea.classList.add('ckeditor-initialized');
            });
        }

        modal.addEventListener('shown.bs.modal', function () {
            initializeEditors(modal.querySelector('.tab-pane.active'));
        });

        modal.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (tab) {
            tab.addEventListener('shown.bs.tab', function (event) {
                const pane = modal.querySelector(event.target.dataset.bsTarget);

                if (pane) {
                    initializeEditors(pane);
                }
            });
        });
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

    document.addEventListener('DOMContentLoaded', function () {

        const iconOptions = [
            { value: 'mdi-bed', label: 'Quarto / Cama' },
            { value: 'mdi-shower', label: 'Banheiro / Chuveiro' },
            { value: 'mdi-toilet', label: 'Vaso sanitário' },
            { value: 'mdi-sofa', label: 'Sala / Sofá' },
            { value: 'mdi-silverware-fork-knife', label: 'Cozinha' },
            { value: 'mdi-stove', label: 'Fogão' },
            { value: 'mdi-car', label: 'Garagem' },
            { value: 'mdi-tree', label: 'Jardim' },
            { value: 'mdi-pool', label: 'Piscina' },
            { value: 'mdi-home', label: 'Imóvel' },
            { value: 'mdi-balcony', label: 'Varanda' },
            { value: 'mdi-air-conditioner', label: 'Ar-condicionado' },
            { value: 'mdi-elevator', label: 'Elevador' },
            { value: 'mdi-ruler-square', label: 'Área / Metragem' },
            { value: 'mdi-warehouse', label: 'Depósito' },
            { value: 'mdi-grill', label: 'Churrasqueira' },
            { value: 'mdi-laundry', label: 'Lavanderia' },
            { value: 'mdi-car-multiple', label: 'Vagas de garagem' }
        ];

        document.querySelectorAll('[id^="features-container-"]').forEach(container => {

            const list = container.querySelector('.features-list');
            const addButton = container.querySelector('.add-feature');
            const jsonInput = container.querySelector('.features-json');

            function createFeature(feature = {}) {

                const row = document.createElement('div');

                row.className = 'row align-items-center g-2 mb-2 feature-item';

                // Nome da característica
                const nameCol = document.createElement('div');
                nameCol.className = 'col-md-4';

                const nameInput = document.createElement('input');
                nameInput.type = 'text';
                nameInput.className = 'form-control feature-name';
                nameInput.placeholder = 'Ex: Quartos';
                nameInput.value = feature.name || '';

                nameCol.appendChild(nameInput);

                // Quantidade
                const quantityCol = document.createElement('div');
                quantityCol.className = 'col-md-2';

                const quantityInput = document.createElement('input');
                quantityInput.type = 'number';
                quantityInput.className = 'form-control feature-quantity';
                quantityInput.placeholder = 'Qtd.';
                quantityInput.min = '1';
                quantityInput.value = feature.quantity ?? '';

                quantityCol.appendChild(quantityInput);

                // Seleção de ícone
                const iconCol = document.createElement('div');
                iconCol.className = 'col-md-4';

                const iconSelect = document.createElement('select');
                iconSelect.className = 'form-select feature-icon';

                iconOptions.forEach(icon => {

                    const option = document.createElement('option');

                    option.value = icon.value;
                    option.textContent = icon.label;

                    if (feature.icon === icon.value) {
                        option.selected = true;
                    }

                    iconSelect.appendChild(option);
                });

                iconCol.appendChild(iconSelect);

                // Preview do ícone
                const previewCol = document.createElement('div');
                previewCol.className = 'col-md-1 text-center';

                const preview = document.createElement('i');
                preview.className = `mdi ${iconSelect.value} fs-3`;

                previewCol.appendChild(preview);

                // Botão remover
                const removeCol = document.createElement('div');
                removeCol.className = 'col-md-1 text-end';

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'btn btn-light text-danger';
                removeButton.innerHTML = '<i class="mdi mdi-trash-can-outline"></i>';
                removeButton.title = 'Remover característica';

                removeButton.addEventListener('click', function () {
                    row.remove();
                    updateJson();
                });

                removeCol.appendChild(removeButton);

                // Atualiza preview
                iconSelect.addEventListener('change', function () {
                    preview.className = `mdi ${iconSelect.value} fs-3`;
                    updateJson();
                });

                nameInput.addEventListener('input', updateJson);
                quantityInput.addEventListener('input', updateJson);

                row.append(
                    nameCol,
                    quantityCol,
                    iconCol,
                    previewCol,
                    removeCol
                );

                list.appendChild(row);
            }

            function updateJson() {
                const features = [];

                list.querySelectorAll('.feature-item').forEach(item => {
                    const name = item.querySelector('.feature-name')?.value.trim() || '';
                    const quantity = item.querySelector('.feature-quantity')?.value.trim() || '';
                    const icon = item.querySelector('.feature-icon')?.value.trim() || '';

                    // Só ignora quando todos os campos estiverem vazios
                    if (!name && !quantity && !icon) {
                        return;
                    }

                    features.push({
                        name: name || null,
                        quantity: quantity !== '' ? Number(quantity) : null,
                        icon: icon || null
                    });
                });

                // Atualiza o campo hidden correto
                jsonInput.value = JSON.stringify(features);
            }

            // Adicionar característica
            addButton.addEventListener('click', function () {
                createFeature();
                updateJson();
            });

            list.innerHTML = '';
            // Recuperar características existentes
            try {
                const existingFeatures = JSON.parse(jsonInput.value || '[]');

                if (Array.isArray(existingFeatures) && existingFeatures.length) {
                    existingFeatures.forEach(feature => createFeature(feature));
                } else {
                    createFeature();
                }

            } catch (error) {
                createFeature();
            }

            updateJson();

            // Garante atualização antes do envio
            const form = container.closest('form');

            if (form) {
                form.addEventListener('submit', updateJson);
            }

        });

    });

</script>