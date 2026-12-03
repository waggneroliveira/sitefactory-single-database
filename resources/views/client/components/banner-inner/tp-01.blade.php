<div class="banner-inner container-fluid d-flex justify-content-center align-items-center flex-column position-relative" style="--banner-bg: url('{{asset('storage/' . $bannerInner->path_image)}}');">
    <h1 class="font-mobi font-changa font-40 font-bold text-white position-relative z-3 mt-2">{{$bannerInner->title}}</h1>
    <p class="font-changa font-15 font-regular text-white position-relative z-3">{{$bannerInner->description}}</p>
</div>

<style>
    .banner-inner{
        background-image: var(--banner-bg);
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        object-fit: contain;
        height: 221px;
        width: 100%;
    }
    .banner-inner::after{
        content: '';
        background: rgb(0 0 0 / 66%);
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 100%;
        z-index: 0;
    }
    .banner-inner span::after{
        content: '';
        height: 1px;
        background: #FFF;
        width: 50px;
        display: block;
        margin: 0 auto;
        margin-top: 5px;
    }
</style>