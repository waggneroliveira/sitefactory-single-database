@extends('admin.core.admin')

@section('content')
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Banners Internos</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Banners Internos</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-end mb-3">
                                    @if (Auth::user()->hasRole('Super') || Auth::user()->can('usuario.tornar usuario master') || Auth::user()->can('banner interno.criar'))
                                        @if (isset($bannerInners) && $bannerInners->count() < $bannerInnerLimit) 
                                            <button
                                                type="button"
                                                class="btn btn-primary text-black waves-effect waves-light"
                                                data-bs-toggle="modal"
                                                data-bs-target="#banner-inner-create"
                                            >
                                                <i class="mdi mdi-plus-circle me-1"></i> {{ __('dashboard.btn_create') }}
                                            </button>
                                        @endif

                                        <div class="modal fade" id="banner-inner-create" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-light">
                                                        <h4 class="modal-title">{{ __('dashboard.btn_create') }} banner interno</h4>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="{{ route('admin.dashboard.bannerInner.store') }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            @includeIf("admin.templates.{$themeData->slug}.{$themeData->template_variation}.bannerInner.form", [
                                                                'bannerInner' => null,
                                                                'formId' => 'banner-inner-create',
                                                                'bannerInnerPages' => $bannerInnerPages,
                                                            ])
                                                            <div class="d-flex justify-content-end gap-2">
                                                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">{{ __('dashboard.btn_cancel') }}</button>
                                                                <button type="submit" class="btn btn-primary text-black">{{ __('dashboard.btn_create') }}</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-centered table-nowrap table-striped">
                                        <thead>
                                            <tr>
                                                <th>Imagem</th>
                                                <th>Título</th>
                                                <th>Página</th>
                                                <th>Descrição</th>
                                                <th class="text-end">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($bannerInners as $bannerInner)
                                                <tr>
                                                    <td>
                                                        <img
                                                            src="{{ asset('storage/'.$bannerInner->path_image) }}"
                                                            alt="{{ $bannerInner->title }}"
                                                            class="img-thumbnail"
                                                            style="max-width: 120px; max-height: 80px"
                                                        >
                                                    </td>
                                                    <td>{{ $bannerInner->title }}</td>
                                                    <td>{{ \App\Models\BannerInner::PAGE_LABELS[$bannerInner->page] ?? $bannerInner->page }}</td>
                                                    <td>{{ \Illuminate\Support\Str::limit($bannerInner->description ?? '', 150) }}</td>
                                                    <td class="text-end">
                                                        @if (Auth::user()->hasRole('Super') || Auth::user()->can('usuario.tornar usuario master') || Auth::user()->can('banner interno.editar'))
                                                            <button
                                                                type="button"
                                                                class="table-edit-button btn btn-primary text-black"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#banner-inner-edit-{{ $bannerInner->id }}"
                                                                aria-label="Editar {{ $bannerInner->title }}"
                                                            >
                                                                <span class="mdi mdi-pencil"></span>
                                                            </button>
                                                            <div class="modal fade" id="banner-inner-edit-{{ $bannerInner->id }}" tabindex="-1" aria-hidden="true">
                                                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bg-light">
                                                                            <h4 class="modal-title">Editar banner interno</h4>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                                        </div>
                                                                        <div class="modal-body text-start">
                                                                            <form action="{{ route('admin.dashboard.bannerInner.update', ['bannerInner' => $bannerInner->id]) }}" method="POST" enctype="multipart/form-data">
                                                                                @csrf
                                                                                @method('PUT')
                                                                                @includeIf("admin.templates.{$themeData->slug}.{$themeData->template_variation}.bannerInner.form", [
                                                                                    'bannerInner' => $bannerInner,
                                                                                    'formId' => 'banner-inner-edit-'.$bannerInner->id,
                                                                                    'bannerInnerPages' => $bannerInnerPages,
                                                                                ])
                                                                                <div class="d-flex justify-content-end gap-2">
                                                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">{{ __('dashboard.btn_cancel') }}</button>
                                                                                    <button type="submit" class="btn btn-primary text-black">{{ __('dashboard.btn_save') }}</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif

                                                        @if (Auth::user()->hasRole('Super') || Auth::user()->can('usuario.tornar usuario master') || Auth::user()->can('banner interno.remover'))
                                                            <form action="{{ route('admin.dashboard.bannerInner.destroy', ['bannerInner' => $bannerInner->id]) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button
                                                                    type="button"
                                                                    class="demo-delete-row btn btn-danger btn-xs btn-icon btSubmitDeleteItem"
                                                                    aria-label="Remover {{ $bannerInner->title }}"
                                                                >
                                                                    <i class="fa fa-times"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">Nenhum banner interno cadastrado.</td>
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
@endsection