@include('navbar')


<section class="h-100 gradient-custom">
    <div class="container py-5">
        <div class="row d-flex justify-content-space-between my-4">
            <div class="col-md-8">
                <?php
                $grandtotal = 0;
                ?>
                <div class="card mb-4 shadow-lg">
                    <div class="card-header py-3" style="background-color: #C58940 ">
                        <h5 class="mb-0" style="text-align: center">Your Cart</h5>
                    </div>
                    <div class="card-body">
                        {{-- @foreach ($carts as $c) --}}
                        @foreach ($carts as $cart)
                            <?php
                            $subtotal = $cart->price * $cart->quantity;
                            ?>
                            <!-- Single item -->
                            <div class="row">
                                <div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
                                    <!-- Image -->
                                    <div class="" data-mdb-ripple-color="light">
                                        <img src="{{ $cart->img_url }}" class="w-100" alt="Blue Jeans Jacket" />
                                    </div>
                                    <!-- Image -->
                                </div>
                                <div class="col-lg-5 col-md-6 mb-4 mb-lg-0" style="font-size:30px;">
                                    <!-- Data -->
                                    <p><strong>{{ $cart->name }}</strong></p>
                                    <p style="font-size:20px;">Quantity: </p>
                                    <form action="/editCart/{{ $cart->cloth_id }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        {{ method_field('PUT') }}
                                        <input name="qty" type="number" value="{{ $cart->quantity }}"
                                            min="1" id="qty" style="text-align: center;margin-bottom:8px"
                                            class="form-control">
                                        <button type="submit" class="btn btn-primary btn-sm me-1 mb-2"
                                            data-mdb-toggle="tooltip" title="Edit Cart">Update Cart
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-danger btn-sm mb-2"
                                        title="Move to the wish list">
                                        <div class="fas fa-heart"><a href="/remove/{{ $cart->id }}"
                                                style="text-decoration: none; color: white">Remove From Cart</a></div>
                                    </button>
                                    <!-- Data -->
                                </div>
                                <!-- Price -->
                                <p class="text-start text-md-center" style="padding-left: 70%">
                                    <strong>Rp.
                                        {{ number_format($cart->price * $cart->quantity, 0, ',', '.') }}</strong>
                                </p>
                                {{-- @endforeach --}}
                                <!-- Price -->
                            </div>

                            <!-- Single item -->
                            <?php
                            $grandtotal += $subtotal;
                            ?>
                            <hr class="my-4" />
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4 shadow-lg">
                    <div class="card-header py-3" style="background-color: #C58940">
                        <h5 class="mb-0">Summary</h5>
                    </div>
                    <div class="card-body">
                        <form action="/transaction/{{ $cart_id }}" method="POST">
                            @csrf
                            <ul class="list-group list-group-flush">
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                                    <div>
                                        <strong>Total amount</strong>
                                        <strong>
                                            <p class="mb-0"></p>
                                        </strong>
                                    </div>
                                    <span><strong>Rp. {{ number_format($grandtotal, 0, ',', '.') }}</strong></span>
                                </li>
                            </ul>
                            {{-- @endforeach --}}

                            <button type="submit" class="btn btn-success btn-lg btn-block">
                                Checkout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
    </div>
</section>
