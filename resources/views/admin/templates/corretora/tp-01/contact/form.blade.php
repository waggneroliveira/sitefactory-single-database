
@php
    $textareaId = $textareaId ?? 'text' . (isset($contact->id) ? $contact->id : '');
@endphp

<div class="container-fluid">

    {{-- Navegação das abas --}}
    <ul class="nav nav-tabs mb-3" id="contactTabs" role="tablist">

        <li class="nav-item" role="presentation">
            <button class="nav-link active"
                id="session-tab"
                data-bs-toggle="tab"
                data-bs-target="#session-content"
                type="button"
                role="tab">
                <i class="mdi mdi-cog-outline me-1"></i>
                Sessão de contato
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link"
                id="page-tab"
                data-bs-toggle="tab"
                data-bs-target="#page-content"
                type="button"
                role="tab">
                <i class="mdi mdi-web me-1"></i>
                Página de contato
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link"
                id="social-tab"
                data-bs-toggle="tab"
                data-bs-target="#social-content"
                type="button"
                role="tab">
                <i class="mdi mdi-card-account-details-outline me-1"></i>
                Contatos e redes sociais
            </button>
        </li>

    </ul>

    <div class="tab-content">

        {{-- ================================================= --}}
        {{-- ABA 1: SESSÃO DE CONTATO --}}
        {{-- ================================================= --}}

        <div class="tab-pane fade show active"
            id="session-content"
            role="tabpanel"
            aria-labelledby="session-tab">

            <h4 class="page-title">Configurações da sessão</h4>

            <div class="card card-body">
                <div class="row g-3">

                    <div class="col-12 col-md-6">
                        <label for="section_contact_title" class="form-label">
                            Título da sessão
                        </label>
                        <input type="text"
                            name="section_contact_title"
                            class="form-control"
                            id="section_contact_title"
                            value="{{ $contact->section_contact_title ?? '' }}"
                            placeholder="Título da sessão">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="section_contact_btn_title" class="form-label">
                            Texto do botão
                        </label>
                        <input type="text"
                            name="section_contact_btn_title"
                            class="form-control"
                            id="section_contact_btn_title"
                            value="{{ $contact->section_contact_btn_title ?? '' }}"
                            placeholder="Ex: Entre em contato">
                    </div>

                    <div class="col-12">
                        <label for="{{$textareaId}}" class="form-label">
                            Descrição da sessão
                        </label>
                        <textarea
                            name="section_contact_description"
                            class="form-control"
                            id="{{$textareaId}}"
                            rows="4"
                            placeholder="Descrição da sessão">{{ $contact->section_contact_description ?? '' }}</textarea>

                    </div>

                    <div class="col-12">
                        <label for="section_contact_link" class="form-label">
                            Link do botão
                        </label>
                        <input type="text"
                            name="section_contact_link"
                            class="form-control"
                            id="section_contact_link"
                            value="{{ $contact->section_contact_link ?? '' }}"
                            placeholder="https://...">
                    </div>

                </div>
            </div>

        </div>


        {{-- ================================================= --}}
        {{-- ABA 2: PÁGINA DE CONTATO --}}
        {{-- ================================================= --}}

        <div class="tab-pane fade"
            id="page-content"
            role="tabpanel"
            aria-labelledby="page-tab">

            <h4 class="page-title">Informações da página de contato</h4>

            <div class="card card-body px-0">
                <div class="row g-3">

                    <div class="col-12 col-md-4">
                        <label for="name_section" class="form-label">
                            Nome da sessão
                        </label>

                        <input type="text"
                            name="name_section"
                            class="form-control"
                            id="name_section"
                            value="{{ $contact->name_section ?? '' }}"
                            placeholder="Nome da sessão">
                    </div>

                    <div class="col-12 col-md-8">
                        <label for="text" class="form-label">
                            Texto
                        </label>

                        <input type="text"
                            name="text"
                            class="form-control"
                            id="text"
                            value="{{ $contact->text ?? '' }}"
                            placeholder="Texto">
                    </div>

                    <div class="col-12">
                        <label for="maps" class="form-label">
                            Link do mapa
                        </label>

                        <input type="text"
                            name="maps"
                            class="form-control"
                            id="maps"
                            value="{{ $contact->maps ?? '' }}"
                            placeholder="Cole o código iframe ou link do mapa">

                        <div class="instructions mt-2">
                            <h5>Como usar:</h5>
                            <ol>
                                <li>Vá ao Google Maps e encontre o local desejado.</li>
                                <li>Clique em "Compartilhar" e depois em "Incorporar um mapa".</li>
                                <li>Copie todo o código iframe.</li>
                                <li>Cole o código no campo acima.</li>
                            </ol>
                        </div>
                    </div>

                </div>
            </div>

            <h4 class="page-title mt-3">Endereço</h4>

            <div class="card card-body px-0">
                <div class="row g-3">

                    <div class="col-12">
                        <label for="address_one" class="form-label">
                            Endereço
                        </label>

                        <input type="text"
                            name="address_one"
                            class="form-control"
                            id="address_one"
                            value="{{ $contact->address_one ?? '' }}"
                            placeholder="Endereço completo">
                    </div>

                </div>
            </div>

        </div>


        {{-- ================================================= --}}
        {{-- ABA 3: CONTATOS E REDES SOCIAIS --}}
        {{-- ================================================= --}}

        <div class="tab-pane fade"
            id="social-content"
            role="tabpanel"
            aria-labelledby="social-tab">

            <h4 class="page-title">Informações de contato</h4>

            <div class="card card-body px-0">
                <div class="row g-3">

                    <div class="col-12 col-md-6">
                        <label for="name_one" class="form-label">
                            E-mail
                        </label>

                        <input type="email"
                            name="name_one"
                            class="form-control"
                            id="name_one"
                            value="{{ $contact->name_one ?? '' }}"
                            placeholder="E-mail de contato">
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="phone_one" class="form-label">
                            Telefone
                        </label>

                        <input type="text"
                            name="phone_one"
                            class="form-control"
                            id="phone_one"
                            value="{{ $contact->phone_one ?? '' }}"
                            placeholder="Telefone">
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="whatsapp" class="form-label">
                            WhatsApp
                        </label>

                        <input type="text"
                            name="whatsapp"
                            class="form-control"
                            id="whatsapp"
                            value="{{ $contact->whatsapp ?? '' }}"
                            placeholder="(71) 9 9999-9999">
                    </div>

                </div>
            </div>


            <h4 class="page-title mt-3">Redes sociais</h4>

            <div class="card card-body px-0">
                <div class="row g-3">

                    <div class="col-12 col-md-4">
                        <label for="link_insta" class="form-label">
                            Instagram
                        </label>

                        <input type="text"
                            name="link_insta"
                            class="form-control"
                            id="link_insta"
                            value="{{ $contact->link_insta ?? '' }}"
                            placeholder="https://instagram.com/...">
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="link_face" class="form-label">
                            Facebook
                        </label>

                        <input type="text"
                            name="link_face"
                            class="form-control"
                            id="link_face"
                            value="{{ $contact->link_face ?? '' }}"
                            placeholder="https://facebook.com/...">
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="link_tik_tok" class="form-label">
                            LinkedIn
                        </label>

                        <input type="text"
                            name="link_tik_tok"
                            class="form-control"
                            id="link_tik_tok"
                            value="{{ $contact->link_tik_tok ?? '' }}"
                            placeholder="https://linkedin.com/...">
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>


<script>
(function () {
    const textareaId = @json($textareaId);

    function initDescriptionEditor() {
        const textarea = document.getElementById(textareaId);

        if (!textarea) return;

        if (typeof CKEDITOR === "undefined") {
            console.error("CKEditor não foi carregado para o campo de descrição do contato.");
            return;
        }

        if (textarea.dataset.ckeditorToolbarConfigured === "true" && CKEDITOR.instances[textareaId]) {
            return;
        }

        if (CKEDITOR.instances[textareaId]) {
            CKEDITOR.instances[textareaId].destroy(true);
        }

        CKEDITOR.replace(textareaId, {
            toolbar: [
                {
                    name: "basicstyles",
                    items: ["Bold", "Italic", "Underline"]
                }
            ],
            height: 200
        });

        textarea.dataset.ckeditorToolbarConfigured = "true";
        textarea.classList.add("ckeditor-initialized");
    }

    function initWhatsappMask(modal) {

        const phoneInput = modal.querySelector("#whatsapp");

        if (!phoneInput || phoneInput.dataset.masked) return;

        phoneInput.addEventListener("input", function (e) {

            let t = e.target.value.replace(/\D/g, "");

            // Permite apagar completamente o campo
            if (!t) {
                e.target.value = "";
                return;
            }

            // Limita a quantidade de números
            if (t.length > 11) {
                t = t.slice(0, 11);
            }

            let formatado = "";

            if (t.length > 0) {
                formatado = "(" + t.slice(0, 2);

                if (t.length >= 2) {
                    formatado += ")";
                }
            }

            if (t.length > 2) formatado += " " + t.slice(2, 3);
            if (t.length > 3) formatado += " " + t.slice(3, 7);
            if (t.length > 7) formatado += "-" + t.slice(7);

            e.target.value = formatado;
        });

        phoneInput.dataset.masked = "true";
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initDescriptionEditor);
    } else {
        initDescriptionEditor();
    }

    $(document).on("shown.bs.modal", function (e) {
        initWhatsappMask(e.target);
    });
})();
</script>
