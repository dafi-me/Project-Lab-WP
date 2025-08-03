@include('navbar')

<section class="h-100 gradient-custom">
    <div class="container py-5">
        <div class="row d-flex justify-content-center my-4">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header py-3" style="background-color: #C58940">
                        <h5 class="mb-0" style="text-align: center">Check What You Have Bought</h5>
                    </div>
                    <div class="card-body shadow-lg">
                        <?php
                        $totalPrice = 0;
                        $item = 0;
                        ?>
                        @foreach ($transactions as $transaction)
                        <p><strong>{{ $transaction->transaction_date }}</strong></p>
                            <!-- Single item -->
                            <div class="col">
                                @foreach ($transaction_details as $transaction_detail)
                                    @if ($transaction_detail->transaction_id == $transaction->id)
                                        <?php
                                        $item = $item + $transaction_detail->quantity;
                                        $price = (int) $transaction_detail->price * (int) $transaction_detail->quantity;
                                        $totalPrice += $price;
                                        ?>
                                        <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                                            <!-- Data -->
                                            <ul>
                                                <li>{{ $transaction_detail->quantity }} pc(s)
                                                    {{ $transaction_detail->name }} Rp.
                                                    {{ number_format($transaction_detail->price * $transaction_detail->quantity, 0, ',', '.') }}
                                                </li>
                                            </ul>
                                            <!-- Data -->
                                        </div>
                                        @endif
                                        @endforeach
                                    @endforeach
                                        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                                            <!-- Price -->
                                            <p class="text-start text-md-center">
                                                <strong>Total Harga: <?php echo $totalPrice; ?></strong>
                                            </p>
                                            <!-- Price -->
                                        </div>
                            </div>
                            <hr class="my-4" />
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
</section>
