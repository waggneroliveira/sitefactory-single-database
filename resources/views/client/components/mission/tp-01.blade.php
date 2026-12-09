@if (isset($reports) && $reports->count())
    <section class="mvw-section d-flex justify-content-center align-items-end" id="mvwSection">
        <div class="mvw-overlay"></div>
        <div class="container">
            <div class="mvw-cards row justify-content-center flex-wrap">
                @foreach ($reports as $report)                    
                    <div class="col-12 col-lg-4 mb-4 mb-lg-0 mvw-card d-flex justify-content-center align-items-start active" data-bg="{{asset('storage/' . $report->path_image)}}">
                        @if ($report->path_file <> null)                            
                            <div class="icon rounded-circle bg-white d-flex justify-content-center align-items-center">
                                <img src="{{asset('storage/' . $report->path_file)}}" alt="{{$report->title}}">
                            </div>
                        @endif
                        <div class="description ms-2 col-8">
                            <h4 class="font-mobi text-white font-changa font-30 font-semibold text-start">{{$report->title}}</h4>
                            <p class="text-white font-changa font-16 font-regular mb-0 font-mobi-12">{{$report->description}}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<style>
    /* =========================
    MVW SECTION
    ========================= */

    .mvw-section {
    position: relative;
    min-height: 590px;
    display: flex;
    background-image: url("../images/missao.png");
    align-items: center;
    background-size: cover;
    background-position: center;
    transition: background-image 0.4s ease-in-out;
    }
    .mvw-cards{
        margin-bottom: 90px;
    }
    .mvw-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.35);
    z-index: 1;
    }

    .mvw-section .container {
    position: relative;
    z-index: 2;
    }

    .mvw-card {
    cursor: pointer;
    transition: all 0.3s ease;
    }

    .mvw-card:hover,
    .mvw-card.active {
    transform: translateY(-6px);
    }
    .mvw-card  .icon{
        width: 67px;
        height: 67px;
    }
    @media (max-width: 575.98px) {
        .mvw-card .icon {
            width: 50px;
            height: 50px;
        }
        .mvw-cards .description .font-mobi{
            font-size: 1rem;
        }
        .mvw-section {
            min-height: 480px;
        }
        .video-section .video-container{
            height: 215px;
        }
        .team-section .team-card{
            height: 260px;
        }
    }
</style>