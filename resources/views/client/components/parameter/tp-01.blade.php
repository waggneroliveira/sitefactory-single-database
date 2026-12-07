@if ($benefitTopics->count())
    <section id="stats-section" class="stats-section py-5 position-relative container-fluid">
        <div class="container">
            <div class="row row-cols-2 row-cols-md-5 text-center align-items-center g-4">
                @foreach ($benefitTopics as $parametro)
                    <div class="col">
                        <div class="stat-item">
                            <h3 class="stat-number font-changa font-bold font-44 accent-color" data-target="{{ $parametro->number }}">0</h3>
                            <p class="font-changa font-bold font-16 text-dark">{{ $parametro->title }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif