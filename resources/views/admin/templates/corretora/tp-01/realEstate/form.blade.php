@php
    $formId = $formId ?? 'create';
    $storedFeatures = $realEstate?->features ?? [];
    $featuresText = old('features', is_array($storedFeatures) ? implode("\n", $storedFeatures) : '');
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

    if (empty($steps)) {
        $steps = [['name' => '', 'progress' => 0, 'order' => 0]];
    }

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
                <label class="form-label" for="{{ $textareaId}}">Descrição</label>
                <textarea class="form-control" id="{{ $textareaId}}" name="description" rows="3">{{ old('description', $realEstate?->description) }}</textarea>

                <div class="mb-3">
                <label for="{{ $textareaId }}" class="form-label">
                    Descrição
                </label>
{{-- 
                <textarea
                    name="description"
                    id="{{ $textareaId }}"
                    placeholder="Texto"
                    class="form-control"
                    rows="8">{!! isset($slide->description) ? $slide->description : '' !!}</textarea> --}}
            </div>
            </div>
            <div class="col-md-8 mb-3">
                <label class="form-label" for="property-features-{{ $formId }}">Características</label>
                <textarea class="form-control" id="property-features-{{ $formId }}" name="features" rows="4" placeholder="Uma característica por linha">{{ $featuresText }}</textarea>
                <small class="text-muted">Informe uma característica por linha.</small>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="property-price-title-{{ $formId }}">Título do preço</label>
                <input class="form-control mb-3" id="property-price-title-{{ $formId }}" name="feature_price_title" value="{{ old('feature_price_title', $realEstate?->feature_price_title) }}" maxlength="255">
                <label class="form-label" for="property-price-{{ $formId }}">Preço em destaque</label>
                <input class="form-control money-mask" id="property-price-{{ $formId }}" name="feature_price" type="text" placeholder="R$ 0,00" value="{{ isset($realEstate->feature_price) ? number_format($realEstate->feature_price, 2, ',', '.') : '' }}">

            </div>
            <div class="col-12 mb-3">
                {{-- <label class="form-label" for="property-maps-{{ $formId }}">Mapa ou código de incorporação</label>
                <textarea class="form-control" id="property-maps-{{ $formId }}" name="maps" rows="3">{{ old('maps', $realEstate?->maps) }}</textarea> --}}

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
                <label class="form-label">Texto</label>
                <textarea class="form-control" name="about_text" rows="3">{{ old('about_text', $realEstate?->about_text) }}</textarea>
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
                <textarea class="form-control" name="reason_text" rows="3">{{ old('reason_text', $realEstate?->reason_text) }}</textarea>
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
                <label class="form-label">Progresso geral (%)</label>
                <input class="form-control" name="construction[overall_progress]" type="number" min="0" max="100" value="{{ old('construction.overall_progress', $construction?->overall_progress ?? 0) }}">
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Etapas da obra</h5>
            <button type="button" class="btn btn-sm btn-outline-primary" data-add-step="{{ $formId }}">
                <i class="mdi mdi-plus"></i> Adicionar etapa
            </button>
        </div>
        <div id="construction-steps-{{ $formId }}" data-next-index="{{ $nextStepIndex }}">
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