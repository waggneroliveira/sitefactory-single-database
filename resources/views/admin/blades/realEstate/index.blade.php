@extends('admin.core.admin')

@section('content')
@php
    $currentTab = request('tab', old('tab', 'imoveis'));
    $canCreate = Auth::user()->hasRole('Super') || Auth::user()->can('usuario.tornar usuario master') || Auth::user()->can('imoveis.criar');
    $canEdit = Auth::user()->hasRole('Super') || Auth::user()->can('usuario.tornar usuario master') || Auth::user()->can('imoveis.editar');
    $canDelete = Auth::user()->hasRole('Super') || Auth::user()->can('usuario.tornar usuario master') || Auth::user()->can('imoveis.remover');
    $canManageSession = $realEstateSection ? $canEdit : $canCreate;
@endphp

<style>
    .real-estate-modal .modal-dialog {
        height: calc(100% - 1rem);
        margin: 0.5rem auto;
    }

    .real-estate-modal .modal-content {
        height: 100%;
        overflow-y: scroll;
    }

    .real-estate-modal .modal-body {
        min-height: 0;
        overflow-y: auto;
    }
</style>

<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('dashboard.title_dashboard') }}</a></li>
                                <li class="breadcrumb-item active">Imóveis</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Imóveis</h4>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $currentTab === 'session' ? 'active' : '' }}" href="#real-estate-session-pane" data-bs-toggle="tab" role="tab" aria-selected="{{ $currentTab === 'session' ? 'true' : 'false' }}">
                                Informação da sessão
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $currentTab === 'imoveis' ? 'active' : '' }}" href="#real-estates-pane" data-bs-toggle="tab" role="tab" aria-selected="{{ $currentTab === 'imoveis' ? 'true' : 'false' }}">
                                Imóveis <span class="badge bg-secondary">{{ $realEstates->count() }}</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $currentTab === 'tags' ? 'active' : '' }}" href="#tags-pane" data-bs-toggle="tab" role="tab" aria-selected="{{ $currentTab === 'tags' ? 'true' : 'false' }}">
                                Etiquetas <span class="badge bg-secondary">{{ $tags->count() }}</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade {{ $currentTab === 'session' ? 'show active' : '' }}" id="real-estate-session-pane" role="tabpanel">
                            <div class="mb-3">
                                <h5 class="mb-1">Informação da sessão de imóveis</h5>
                                <p class="text-muted mb-0">Configure o título, a etiqueta e a descrição exibidos na seção de imóveis.</p>
                            </div>

                            <form action="{{ route('admin.dashboard.realEstate.section', ['tab' => 'session']) }}" method="POST">
                                @csrf
                                <input type="hidden" name="tab" value="session">

                                @if ($errors->any() && old('tab') === 'session')
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @include('admin.templates.corretora.tp-01.realEstateSection.form', [
                                    'realEstateSection' => $realEstateSection,
                                    'readOnly' => !$canManageSession,
                                ])

                                @if ($canManageSession)
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary">
                                            {{ $realEstateSection ? 'Salvar informações da sessão' : 'Cadastrar informação da sessão' }}
                                        </button>
                                    </div>
                                @endif
                            </form>
                        </div>

                        <div class="tab-pane fade {{ $currentTab === 'imoveis' ? 'show active' : '' }}" id="real-estates-pane" role="tabpanel">
                            <div class="d-flex justify-content-end mb-3">
                                @if ($canCreate)
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#realestate-create">
                                        <i class="mdi mdi-plus-circle me-1"></i> Cadastrar imóvel
                                    </button>
                                @endif
                            </div>

                            <div class="table-responsive">
                                <table class="table table-centered table-striped table-nowrap">
                                    <thead>
                                        <tr>
                                            <th>Imóvel</th>
                                            <th>Etiqueta</th>
                                            <th>Status</th>
                                            <th>Destaque na home</th>
                                            <th>Andamento da obra</th>
                                            <th>Atualizado em</th>
                                            <th style="width: 110px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($realEstates as $realEstate)
                                            <tr>
                                                <td>
                                                    <strong>{{ $realEstate->title }}</strong>
                                                    @if ($realEstate->description)
                                                        <div class="text-muted text-truncate" style="max-width: 360px;">{{ $realEstate->description }}</div>
                                                    @endif
                                                </td>
                                                <td>{{ $realEstate->tag?->name ?? '—' }}</td>
                                                <td>
                                                    @if ($canEdit)
                                                        <div class="d-flex align-items-center gap-2" data-real-estate-toggle-group>
                                                            <input class="form-check-input m-0"
                                                                   type="checkbox"
                                                                   role="switch"
                                                                   data-real-estate-toggle
                                                                   data-url="{{ route('admin.dashboard.realEstate.toggleField', ['realEstate' => $realEstate->id]) }}"
                                                                   data-field="active"
                                                                   data-label-on="Ativo"
                                                                   data-label-off="Inativo"
                                                                   aria-label="Status de {{ $realEstate->title }}"
                                                                   @checked($realEstate->active)>
                                                            <span data-toggle-label>{{ $realEstate->active ? 'Ativo' : 'Inativo' }}</span>
                                                        </div>
                                                    @else
                                                        <span class="badge {{ $realEstate->active ? 'bg-success' : 'bg-secondary' }}">
                                                            {{ $realEstate->active ? 'Ativo' : 'Inativo' }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($canEdit)
                                                        <div class="d-flex align-items-center gap-2" data-real-estate-toggle-group>
                                                            <input class="form-check-input m-0"
                                                                   type="checkbox"
                                                                   role="switch"
                                                                   data-real-estate-toggle
                                                                   data-url="{{ route('admin.dashboard.realEstate.toggleField', ['realEstate' => $realEstate->id]) }}"
                                                                   data-field="highlights"
                                                                   data-label-on="Destacado"
                                                                   data-label-off="Não destacado"
                                                                   aria-label="Destaque na home de {{ $realEstate->title }}"
                                                                   @checked($realEstate->highlights)>
                                                            <span data-toggle-label>{{ $realEstate->highlights ? 'Destacado' : 'Não destacado' }}</span>
                                                        </div>
                                                    @else
                                                        <span class="badge {{ $realEstate->highlights ? 'bg-primary' : 'bg-secondary' }}">
                                                            {{ $realEstate->highlights ? 'Destacado' : 'Não destacado' }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($realEstate->construction)
                                                        <div class="progress" style="height: 8px; min-width: 100px;">
                                                            <div class="progress-bar" role="progressbar" style="width: {{ $realEstate->construction->calculated_overall_progress }}%;" aria-valuenow="{{ $realEstate->construction->calculated_overall_progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                        <small>{{ $realEstate->construction->calculated_overall_progress }}%</small>
                                                    @else
                                                        —
                                                    @endif
                                                </td>
                                                <td>{{ $realEstate->updated_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        @if ($canEdit)
                                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#realestate-edit-{{ $realEstate->id }}" aria-label="Editar {{ $realEstate->title }}">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>
                                                        @endif
                                                        @if ($canDelete)
                                                            <form action="{{ route('admin.dashboard.realEstate.destroy', ['realEstate' => $realEstate->id]) }}" method="POST" onsubmit="return confirm('Excluir este imóvel e os dados do andamento da obra?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger" aria-label="Excluir {{ $realEstate->title }}">
                                                                    <i class="mdi mdi-delete"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">Nenhum imóvel cadastrado.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $currentTab === 'tags' ? 'show active' : '' }}" id="tags-pane" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="mb-1">Etiquetas dos imóveis</h5>
                                    <p class="text-muted mb-0">Organize os imóveis por categorias como lançamento e novidade.</p>
                                </div>
                                @if ($canCreate)
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tag-create">
                                        <i class="mdi mdi-plus-circle me-1"></i> Nova etiqueta
                                    </button>
                                @endif
                            </div>

                            <div class="table-responsive">
                                <table class="table table-centered table-striped table-nowrap">
                                    <thead>
                                        <tr>
                                            <th>Nome</th>
                                            <th>Slug</th>
                                            <th>Ordem</th>
                                            <th>Status</th>
                                            <th style="width: 110px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($tags as $tag)
                                            <tr>
                                                <td>{{ $tag->name }}</td>
                                                <td>{{ $tag->slug }}</td>
                                                <td>{{ $tag->sorting }}</td>
                                                <td>
                                                    @if ($tag->active)
                                                        <span class="badge bg-success">Ativa</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inativa</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        @if ($canEdit)
                                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#tag-edit-{{ $tag->id }}" aria-label="Editar {{ $tag->name }}">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>
                                                        @endif
                                                        @if ($canDelete)
                                                            <form action="{{ route('admin.dashboard.tag.destroy', ['tag' => $tag->id]) }}" method="POST" onsubmit="return confirm('Excluir esta etiqueta? Os imóveis associados ficarão sem etiqueta.')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger" aria-label="Excluir {{ $tag->name }}">
                                                                    <i class="mdi mdi-delete"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">Nenhuma etiqueta cadastrada.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($canCreate)
    <div class="modal fade real-estate-modal" id="realestate-create" data-ckeditor-configured tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h4 class="modal-title">Cadastrar imóvel</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <form action="{{ route('admin.dashboard.realEstate.store', ['tab' => 'imoveis', 'modal' => 'realestate-create']) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="tab" value="imoveis">
                    <input type="hidden" name="modal" value="realestate-create">
                    <div class="modal-body p-4">
                        @include('admin.templates.corretora.tp-01.realEstate.form', ['realEstate' => null, 'formId' => 'create', 'tags' => $tags])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Cadastrar imóvel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@foreach ($realEstates as $realEstate)
    @if ($canEdit)
        <div class="modal fade real-estate-modal" id="realestate-edit-{{ $realEstate->id }}" data-ckeditor-configured tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title">Editar imóvel: {{ $realEstate->title }}</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <form action="{{ route('admin.dashboard.realEstate.update', ['realEstate' => $realEstate->id, 'tab' => 'imoveis', 'modal' => 'realestate-edit-' . $realEstate->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="tab" value="imoveis">
                        <input type="hidden" name="modal" value="realestate-edit-{{ $realEstate->id }}">
                        <div class="modal-body p-4">
                            @include('admin.templates.corretora.tp-01.realEstate.form', ['realEstate' => $realEstate, 'formId' => 'edit-' . $realEstate->id, 'tags' => $tags])
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Salvar alterações</button>
                        </div>
                    </form>
                    <form
                        id="property-gallery-upload-{{ $realEstate->id }}"
                        action="{{ route('admin.dashboard.realEstate.gallery.store', ['realEstate' => $realEstate->id, 'tab' => 'imoveis', 'modal' => 'realestate-edit-'.$realEstate->id, 'property_tab' => 'gallery']) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="d-none">
                        @csrf
                    </form>
                    <form
                        id="property-construction-images-upload-{{ $realEstate->id }}"
                        action="{{ route('admin.dashboard.realEstate.construction.images.store', ['realEstate' => $realEstate->id, 'tab' => 'imoveis', 'modal' => 'realestate-edit-'.$realEstate->id, 'property_tab' => 'construction']) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="d-none">
                        @csrf
                    </form>
                    <form
                        id="property-construction-video-upload-{{ $realEstate->id }}"
                        action="{{ route('admin.dashboard.realEstate.construction.videos.store', ['realEstate' => $realEstate->id, 'tab' => 'imoveis', 'modal' => 'realestate-edit-'.$realEstate->id, 'property_tab' => 'construction']) }}"
                        method="POST"
                        class="d-none">
                        @csrf
                    </form>
                    <form
                        id="property-floor-plans-upload-{{ $realEstate->id }}"
                        action="{{ route('admin.dashboard.realEstate.floorPlan.store', ['realEstate' => $realEstate->id, 'tab' => 'imoveis', 'modal' => 'realestate-edit-'.$realEstate->id, 'property_tab' => 'content']) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="d-none">
                        @csrf
                    </form>
                    @foreach ($realEstate->galleries as $gallery)
                        <form
                            id="property-gallery-delete-{{ $gallery->id }}"
                            action="{{ route('admin.dashboard.realEstate.gallery.destroy', ['realEstate' => $realEstate->id, 'productGallery' => $gallery->id, 'tab' => 'imoveis', 'modal' => 'realestate-edit-'.$realEstate->id, 'property_tab' => 'gallery']) }}"
                            method="POST"
                            class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endforeach
                    @foreach ($realEstate->constructionMedia as $media)
                        <form
                            id="property-construction-media-delete-{{ $media->id }}"
                            action="{{ route('admin.dashboard.realEstate.construction.media.destroy', ['realEstate' => $realEstate->id, 'constructionMedia' => $media->id, 'tab' => 'imoveis', 'modal' => 'realestate-edit-'.$realEstate->id, 'property_tab' => 'construction']) }}"
                            method="POST"
                            class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endforeach
                    @foreach ($realEstate->floorPlans as $floorPlan)
                        <form
                            id="property-floor-plan-delete-{{ $floorPlan->id }}"
                            action="{{ route('admin.dashboard.realEstate.floorPlan.destroy', ['realEstate' => $realEstate->id, 'floorPlan' => $floorPlan->id, 'tab' => 'imoveis', 'modal' => 'realestate-edit-'.$realEstate->id, 'property_tab' => 'content']) }}"
                            method="POST"
                            class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endforeach

@if ($canCreate)
    <div class="modal fade" id="tag-create" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h4 class="modal-title">Nova etiqueta</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <form action="{{ route('admin.dashboard.tag.store', ['tab' => 'tags', 'modal' => 'tag-create']) }}" method="POST">
                    @csrf
                    <input type="hidden" name="tab" value="tags">
                    <input type="hidden" name="modal" value="tag-create">
                    <div class="modal-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Nome *</label>
                            <input class="form-control" name="name" value="{{ old('name') }}" required maxlength="255">
                        </div>
                        {{-- <div class="mb-3">
                            <label class="form-label">Ordem</label>
                            <input class="form-control" name="sorting" type="number" value="{{ old('sorting', 0) }}">
                        </div> --}}
                        <div class="form-check">
                            <input class="form-check-input" id="tag-active-create" name="active" type="checkbox" value="1" @checked(old('active'))>
                            <label class="form-check-label" for="tag-active-create">Etiqueta ativa</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Cadastrar etiqueta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@foreach ($tags as $tag)
    @if ($canEdit)
        <div class="modal fade" id="tag-edit-{{ $tag->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title">Editar etiqueta</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <form action="{{ route('admin.dashboard.tag.update', ['tag' => $tag->id, 'tab' => 'tags', 'modal' => 'tag-edit-' . $tag->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="tab" value="tags">
                        <input type="hidden" name="modal" value="tag-edit-{{ $tag->id }}">
                        <div class="modal-body p-4">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label">Nome *</label>
                                <input class="form-control" name="name" value="{{ old('name', $tag->name) }}" required maxlength="255">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Slug <small class="text-muted">(opcional; gerado automaticamente)</small></label>
                                <input class="form-control" name="slug" value="{{ old('slug', $tag->slug) }}" maxlength="255">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ordem</label>
                                <input class="form-control" name="sorting" type="number" value="{{ old('sorting', $tag->sorting) }}">
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" id="tag-active-{{ $tag->id }}" name="active" type="checkbox" value="1" @checked(old('active', $tag->active))>
                                <label class="form-check-label" for="tag-active-{{ $tag->id }}">Etiqueta ativa</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Salvar etiqueta</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach

<script>
    document.addEventListener('change', async function (event) {
        const toggle = event.target.closest('[data-real-estate-toggle]');

        if (!toggle) {
            return;
        }

        const previousValue = !toggle.checked;
        const label = toggle.closest('[data-real-estate-toggle-group]').querySelector('[data-toggle-label]');
        toggle.disabled = true;

        try {
            const response = await fetch(toggle.dataset.url, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    field: toggle.dataset.field,
                    value: toggle.checked
                })
            });
            const result = await response.json().catch(function () {
                return {};
            });

            if (!response.ok || result.success !== true) {
                throw new Error(result.message || 'Não foi possível atualizar o imóvel.');
            }

            toggle.checked = Boolean(result.value);
            label.textContent = toggle.checked ? toggle.dataset.labelOn : toggle.dataset.labelOff;
        } catch (error) {
            toggle.checked = previousValue;
            label.textContent = toggle.checked ? toggle.dataset.labelOn : toggle.dataset.labelOff;
            window.alert(error.message || 'Não foi possível atualizar o imóvel.');
        } finally {
            toggle.disabled = false;
        }
    });

    document.addEventListener('click', function (event) {
        const addButton = event.target.closest('[data-add-step]');

        if (addButton) {
            const formId = addButton.dataset.addStep;
            const container = document.getElementById('construction-steps-' + formId);
            const index = Number(container.dataset.nextIndex);

            container.insertAdjacentHTML('beforeend', `
                <div class="row align-items-end mb-2 construction-step">
                    <input type="hidden" name="steps[${index}][order]" value="${index}">
                    <div class="col-md-7">
                        <label class="form-label">Nome da etapa</label>
                        <input class="form-control" name="steps[${index}][name]" maxlength="255">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Progresso (%)</label>
                        <input class="form-control" name="steps[${index}][progress]" type="number" min="0" max="100" value="0">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100" data-remove-step aria-label="Remover etapa">
                            <i class="mdi mdi-delete"></i>
                        </button>
                    </div>
                </div>
            `);
            container.dataset.nextIndex = String(index + 1);
            updateConstructionProgress(container);
        }

        if (event.target.closest('[data-remove-step]')) {
            const container = event.target.closest('.construction-steps');
            event.target.closest('.construction-step').remove();

            if (container) {
                updateConstructionProgress(container);
            }
        }
    });

    document.addEventListener('input', function (event) {
        const step = event.target.closest('.construction-step');

        if (step) {
            updateConstructionProgress(step.parentElement);
        }
    });

    function updateConstructionProgress(container) {
        const overallProgress = document.getElementById('construction-overall-progress-' + container.dataset.formId);
        const progressValues = Array.from(container.querySelectorAll('.construction-step'))
            .filter(function (step) {
                return step.querySelector('input[name$="[name]"]').value.trim() !== '';
            })
            .map(function (step) {
                return Number(step.querySelector('input[name$="[progress]"]').value) || 0;
            });

        overallProgress.value = progressValues.length
            ? Math.round(progressValues.reduce(function (total, progress) {
                return total + progress;
            }, 0) / progressValues.length)
            : 0;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modalId = @json(request('modal', old('modal')));
        const modal = modalId ? document.getElementById(modalId) : null;

        if (modal && window.bootstrap) {
            window.bootstrap.Modal.getOrCreateInstance(modal).show();

            const firstError = @json($errors->keys())[0] || '';
            let tabSelector = null;

            if (@json(request('property_tab') === 'gallery') || firstError.startsWith('file')) {
                tabSelector = '[data-bs-target^="#property-gallery-"]';
            } else if (
                @json(request('property_tab') === 'construction')
                || firstError.startsWith('construction')
                || firstError.startsWith('steps')
                || firstError.startsWith('images')
                || firstError.startsWith('youtube_url')
            ) {
                tabSelector = '[data-bs-target^="#property-construction-"]';
            } else if (
                @json(request('property_tab') === 'content')
                || firstError.startsWith('floor_plans')
                || firstError.startsWith('about_')
                || firstError.startsWith('reason_')
            ) {
                tabSelector = '[data-bs-target^="#property-content-"]';
            }

            if (tabSelector) {
                const tabButton = modal.querySelector(tabSelector);

                if (tabButton) {
                    window.bootstrap.Tab.getOrCreateInstance(tabButton).show();
                }
            }
        }
    });
</script>
@endsection