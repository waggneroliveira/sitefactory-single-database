@extends($theme->core('client'))
@section('content')
    @include('client.components.hero.tp-04')

    @include('client.components.intro.tp-04')

    {{-- @if (!isset($announcements['center-content']) && $announcements['center-content']->isNotEmpty()) 
        <div class="ad-placeholder" style="min-height: 90px">Seu anúncio aqui</div>
    @else
        <div class="ad-placeholder overflow-hidden" style="min-height: 90px">
            <!-- Seu anúncio aqui<br>(Google Ads) -->
            @includeIf('client.components.announcement.all-announcement', [
                    'announcements' => $announcements['center-content'] ?? collect()
                ]
            )
        </div>
    @endif --}}

    @include('client.components.experiences.tp-04')
@endsection
