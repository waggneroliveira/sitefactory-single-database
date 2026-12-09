@if (isset($contact) && $contact <> null)
    <section class="py-0">
        <div class="container-fluid px-0 bg-primary-color">

            <div class="col-12 col-lg-8 m-auto">
                <div class="d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4 px-0 pt-4">

                    <!-- Conteúdo -->
                    <div class="d-flex align-items-center text-center text-lg-start">
        
                        <div class="text-white">
                            @if ($contact->section_contact_title <> null)                                
                                <h3 class="font-changa font-28 font-bold mb-1">
                                    {{$contact->section_contact_title}}
                                </h3>
                            @endif
        
                            @if ($contact->section_contact_description <> null)                                
                                <div class="mb-0 font-changa font-15 font-regular text-white-50">
                                    {!!$contact->section_contact_description!!}
                                </div>
                            @endif
                        </div>
        
                    </div>
        
                    <!-- Botão -->
                    @if ($contact->section_contact_link <> null)                    
                        <div class="text-center bg-button-one px-5 py-3 rounded-3 hover-zoom">
                            <a href="{{$contact->section_contact_link}}" target="_blank" rel="noopener noreferrer" class="text-decoration-none font-changa color-button-one font-15 font-regular">{{$contact->section_contact_btn_title}} <i class="bi bi-chevron-right"></i></a>
                        </div>
                    @endif
                </div>
            </div>

            <svg class="wh-100" width="1886" height="73" viewBox="0 0 1886 73" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1886 41.052C1414.5 -2.3237 875.643 72.0347 404.143 16.2659C202.072 -8.52024 67.3572 0.774567 0 6.9711V72.0347H1886V41.052Z" fill="url(#paint0_linear_5789_625)"/>
            <path d="M1886 52.2079C1347.14 9.24897 808.286 78.6441 336.786 29.0761C161.657 12.5535 67.3572 19.1626 0 22.4671V72.035H1886V52.2079Z" fill="url(#paint1_linear_5789_625)"/>
            <defs>
            <linearGradient id="paint0_linear_5789_625" x1="1886" y1="36.0174" x2="0" y2="36.0174" gradientUnits="userSpaceOnUse">
            <stop stop-color="var(--primary-color)" stop-opacity="0.8"/>
            <stop offset="0.5" stop-color="var(--bg-button-one)" stop-opacity="0.15"/>
            <stop offset="1" stop-color="var(--primary-color)" stop-opacity="0"/>
            </linearGradient>
            <linearGradient id="paint1_linear_5789_625" x1="1886" y1="18.3364" x2="1882.94" y2="125.647" gradientUnits="userSpaceOnUse">
            <stop stop-color="var(--bg-button-one)" stop-opacity="0.5"/>
            <stop offset="1" stop-color="var(--bg-button-one)" stop-opacity="0.15"/>
            </linearGradient>
            </defs>
            </svg>
        </div>
    </section>
@endif

<style>
    .wh-100{
        width: 100%;
        height: 100%;
    }

</style>