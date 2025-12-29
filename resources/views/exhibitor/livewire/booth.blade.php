<div style="margin-bottom: 140px">
    <div class="booth-container justify-content-center">
        <div class="booth-svg-container">
            <div style="display: flex; align-items: center; gap: 20px;">
                <img src={{asset('images/icons/booth_colored.png')}} alt="" style="height: 40px; width: auto;">
                <h3
                    style="font-size:30px; font-weight: 800;line-height: 54px;letter-spacing: 1px;text-transform: uppercase;color: #2d373c;">
                    Select Booth</h3>
            </div>
            @include('components.booth-component')
        </div>
        <div class="choice-cart-container">
            @if (session('success'))
            <div id="booth-alerts-container">
                <div class="alert alert-success alert-dismissible fade show mt-3 mb-3" role="alert">
                    {{ session('success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
            @endif
            <div class="choice-container">
                <div style="display: flex; align-items: center; gap: 20px;">
                    <img src={{asset('images/icons/choice_colored.png')}} alt="" style="height: 40px; width: auto;">
                    <h3
                        style="font-size:30px; font-weight: 800;line-height: 54px;letter-spacing: 1px;text-transform: uppercase;color: #2d373c;">
                        Choice</h3>
                </div>

                <div id="booth-selected" class="booth-selected-container-card mt-1">
                    <div id="booth-in-choice-color" class="booth-left" style="width: 30px;">
                    </div>
                    <div class="booth-right">
                        <h3 class="booth-title mb-2" id="booth-in-cart">
                            <p id="booth-in-choice-name"></p>
                            <img src={{asset('images/icons/clear.png')}} alt="">
                        </h3>
                        <div id="booth-subproducts-conatiner" class="mb-3">
                            <div class="container">
                                <h5 class="mb-2 fs-6 text-gray">Select booth type:</h5>
                                <div id="booth-subproducts" class="d-flex gap-3">

                                </div>
                            </div>
                        </div>
                        <div class="booth-facilities mb-1" id="booth-in-choice-description-container">
                            <h5>Facilities</h5>
                            <div class="row">
                                <div class="col-md-12">
                                    <ul>
                                    <li><i class="bi bi-check"></i><span  id="booth-in-choice-description"></span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div id="booth-in-choice-images">
                            </div>
                            <p>
                                <button onclick="initModalBoothDesigns(this)" id="button-view-booth-design"
                                    data-bs-toggle="modal" data-bs-target="#exampleModal"
                                    class="btn btn-outline-secondary">View Booth
                                    Design</button>
                            </p>
                            
                            <p id="booth-in-choice-price" class="mb-2 mt-2"></p>
                            <button id="booth-add-to-cart-button" class="primary-btn-fill mt-3">Add to Cart</button>
                            <div id="booth-add-to-cart-loading" class="spinner-border text-secondary mt-3" role="status"
                                style="display: none">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        {{-- <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Asperiores, ducimus ipsum
                            officia sequi, mollitia qui, quod commodi reprehenderit laborum labore maxime eligendi sint.
                            Quibusdam autem veritatis nulla cupiditate veniam sunt.</p> --}}
                    </div>
                </div>
                <div id="booth-selected-empty" class="booth-selected-empty">
                    You can select booth!
                </div>
                <div id="booth-selected-alerts-container"></div>

            </div>
            <div class="cart-container mt-3">
                <div style="display: flex; align-items: center; gap: 20px;">
                    <img src={{asset('images/icons/cart_colored.png')}} alt="" style="height: 40px; width: auto;">
                    <h3
                        style="font-size:30px; font-weight: 800;line-height: 54px;letter-spacing: 1px;text-transform: uppercase;color: #2d373c;">
                        Cart</h3>
                </div>
                <div id="cart-container" class="mt-1" style="display:flex; flex-direction: column; gap:20px">
                    <div id="cart-alerts-container">
                    </div>
                    @foreach ($boothsInCart as $booth)
                                        <div id="cart-item-{{$booth->id}}" class="d-flex booth-selected-container-card">
                                            <div class="booth-left"
                                                style="background-color: {{ \App\Models\Booth::getColorFromId($booth->name) }}  ; width: 30px;">
                                            </div>
                                            <div class="booth-right" style="width: 100%">
                                                <h3 class="booth-title mb-2">
                                                    <p id="booth-in-cart-name-{{$booth->id}}" {{ $booth->orderDetail == null ? '' : 'style=text-decoration:line-through;' }}>{{ $booth->name }}</p>
                                                    <i class="bi bi-trash"
                                                    alt="Hapus" data-booth-id="{{$booth->id}}" style="cursor: pointer;"
                                                    onclick="showModalDeleteBoothInCart({{$booth->id}})"></i>
                                                </h3>
                                                {{-- alert --}}

                                                <div id="alert-{{$booth->id}}"
                                                    class="alert alert-warning alert-dismissible fade show d-none" role="alert">
                                                    <p>
                                                        <strong>Are you sure</strong> to delete this item from cart?
                                                    </p>
                                                    <div class="d-flex mt-3 gap-3">
                                                        <button type="button" class="btn btn-outline-danger"
                                                            onclick="deleteBoothInCart({{ $booth->id }})">Delete</button>
                                                        <button type="button" class="btn btn-outline-secondary"
                                                            onclick="hideAlert({{ $booth->id }})">Cancel</button>
                                                    </div>
                                                </div>
                                                {{-- end of alert --}}
                                                <div id="booth-subproducts" class="mb-3">
                                                    <h5 class="mb-3">Booth type: <span>{{$booth->subproduct->name}}</span></h5>
                                                    
                                                </div>
                                                <div class="booth-facilities mb-1">
                                                    <h5>Facilities</h5>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul>
                                                                <li><i class="bi bi-check"></i>{{$booth->category->description}}</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p>
                                                    @php
                                                        $boothDesigns = [];
                                                        foreach ($booth->subproduct->subproductDetails as $categoryDesign) {
                                                            $boothDesign = "/images/booths/" . $categoryDesign->image;
                                                            array_push($boothDesigns, $boothDesign);
                                                        }
                                                        $boothDesignJson = json_encode($boothDesigns, JSON_UNESCAPED_SLASHES);

                                                    @endphp
                                                    <button onclick="initModalBoothDesigns(this)"
                                                        id="button-view-booth-design-{{ $booth->id }}" data-bs-toggle="modal"
                                                        data-bs-target="#exampleModal" class="btn btn-outline-secondary"
                                                        data-booth-designs={{$boothDesignJson}} data-booth-name="{{$booth->name}}">
                                                        View Booth Design
                                                    </button>
                                                </p>

                                                <input data-booth-id={{$booth->id}} class="booth-description-input mt-1 mb-1" type="text"
                                                    name="booth-description" placeholder="Notes... (Optional) ">
                                                <div>
                                                    <p id="booth-in-cart-price-{{$booth->id}}" {{ $booth->orderDetail == null ? '' : 'style=text-decoration:line-through;' }}>Rp.
                                                        {{ number_format($booth->price, 0, ',', '.') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                    @endforeach
                </div>
                <div id="checkout-alerts-container" class="mt-3">

                </div>
                <div class="checkout-container mt-3">
                    <div class="checkout-total">
                        <h4>Total</h4>
                        <p id="checkout-price">-</p>
                    </div>
                    <button id="checkout-button" class="primary-btn-fill" type="submit">Checkout</button>
                    <div id="checkout-loading" class="spinner-border text-secondary" role="status"
                        style="display: none">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            {{-- Modal Booth Design --}}
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg"> <!-- modal-lg biar lebih lebar -->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal-booth-name">Booth Design</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body" id="modal-booth-images">
                            <!-- Gambar akan dirender di sini -->
                        </div>
                    </div>
                </div>
            </div>
            {{-- End of Modal Booth Design --}}
        </div>
    </div>
    @routes
    <script src={{asset('js/jquery-3.6.0.min.js')}}></script>
    <script src={{asset('js/exhibitor/booth.js')}}></script>
    <script>
        initBoothJS();
    </script>
</div>