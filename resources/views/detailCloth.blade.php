@include('navbar')
<section>
    <div class="container py-5 ">
        <div class="row justify-content-center mb-3 " style="padding-top:3%">
            <div class="col-md-12 col-xl-10">
                <div class="shadow-lg card shadow-0 border rounded-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-20 col-lg-5 col-xl-5 mb-4 mb-lg-5">
                                <div class="bg-image hover-zoom ripple rounded ripple-surface">
                                    <img src="{{ $cloths->img_url }}" class="w-100" />
                                    <a href="/">
                                        <div class="hover-overlay">
                                            <div class="mask" style="background-color: rgba(253, 253, 253, 0.15);">
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-xl-6">
                                <h5>{{ $cloths->name }}</h5>
                                <div class="d-flex flex-row">
                                    <span>Product Detail</span>
                                </div>
                                <div class="mt-1 mb-0 text-muted small">
                                    <span>Size: {{ $cloths->size }}</span>
                                </div>
                                <div class="col-md-6 col-lg-5 col-xl-5 border-sm-start-none">
                                    <div class="d-flex flex-row align-items-center mb-1">
                                        <h4 class="mb-1 me-1">Rp. {{ number_format($cloths->price, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                                @auth
                                    <div class="d-flex flex-column mt-3">
                                        <div class="">Quantity:</div>
                                        <form action={{ url('addCart', $cloths->id) }} method="POST">
                                            @csrf
                                            <input name="qty" type="number" value="1" min="1"
                                                id="qty" style="text-align: center;margin-bottom:8px"
                                                class="form-control">
                                            <button class="btn btn btn-sm" type="submit"
                                                style="background-color: rgb(0, 146, 0); color:white">Add to Cart</button>
                                            <button class="btn btn btn-sm" type="button"
                                                style="background-color: rgb(190, 5, 5)"><a href="/home"
                                                    style="text-decoration: none; color:white">Back</a>
                                            </button>
                                        </form>
                                    @endauth

                                    @guest
                                        <button class="btn btn btn-sm" type="button"
                                            style="background-color: rgb(190, 5, 5)"><a href="/home"
                                                style="text-decoration: none; color:white">Back</a>
                                        </button>
                                    @endguest
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
