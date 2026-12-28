@extends('front.layouts.app')
@section('content')
    <script>
        var getVarient = "{{ route('variant.combination.prices') }}";
        window.csrfToken = "{{ csrf_token() }}";
        const maxSellingUnits = {{ $product?->max_selling_units ?? 10 }}
        const minSellingUnit = {{ $product?->min_selling_units ?? 1 }}
        const minStockLimit = {{ $product?->min_stock_limit ?? 1 }}
        let maxQtyLimit = maxSellingUnits;
    </script>
    @push('body-class')
        product-details-page
    @endpush
    <section class="site-content">
        {{-- <div class="offer-banner">
            <div class="offer-banner-content">
                <span class="offer-highlight">UPTO 70% OFF</span>
                <span class="offer-divider">|</span>
                <span class="offer-delivery">FREE DELIVERY AVAILABLE</span>
            </div>
        </div> --}}
        <div class="page-banner-section">
            <div class="page-banner">
                <div class="container">
                    <div class="page-banner-wrap">
                        <div role="navigation" aria-label="Breadcrumbs" class="breadcrumbs">
                            <ul class="breadcrumb-items">
                                <li class="breadcrumb-item"><a href="{{ Url('/') }}">Home</a></li>
                                @if (!empty($productcat))
                                    <li class="breadcrumb-item"><a
                                            href="{{ route('category.show', ['path' => $productcat->slug]) }}">{{ $productcat->name }}</a>
                                    </li>
                                @endif
                                @if (!empty($productSubCat))
                                    <li class="breadcrumb-item"><a
                                            href="{{ route('category.show', ['path' => $productcat->slug . '/' . $productSubCat->slug]) }}">{{ $productSubCat->name }}</a>
                                    </li>
                                @endif
                                @if (!empty($productChildCat))
                                    <li class="breadcrumb-item"><a
                                            href="{{ route('category.show', ['path' => $productcat->slug . '/' . $productSubCat->slug . '/' . $productChildCat->slug]) }}">{{ $productChildCat->name }}</a>
                                    </li>
                                @endif
                                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- page-banner-section -->
        <div class="content-wrapper">
            <div class="content-area">
                <div id="{{ $product->id }}" class="single-product-details">
                    <div class="single-product-imagesummery">
                        <div class="container">
                            <div class="single-product-details-wrap">
                                <div class="single-product-details-left">
                                    <?php
                                    $activeVarientId = '';
                                    if ($product->product_type == 1) {
                                        $firstImage = getActiveFrontImg($product->id, $product->id);
                                        $secondImage = getActiveBackImg($product->id, $product->id);
                                    } else {
                                        $activeVarientId = activeVarientByProductId($product->id);
                                        $firstImage = getActiveFrontImg($product->id, $activeVarientId);
                                        $secondImage = getActiveBackImg($product->id, $activeVarientId);
                                    }
                                    
                                    if ($product->product_type == 2) {
                                        $priceData = getPriceByActiveVarientId($product->id, $activeVarientId);
                                        $buying_price = $priceData['buying_price'];
                                        $selling_price = $priceData['selling_price'];
                                        $discount_product = $buying_price - $selling_price;
                                        $productImages = getActiveVarientImg($product->id, $activeVarientId);
                                    } else {
                                        $buying_price = $product->buying_price;
                                        $selling_price = $product->selling_price;
                                        $discount_product = $buying_price - $selling_price;
                                        $productImages = getActiveVarientImg($product->id, $product->id);
                                    }
                                    
                                    $discountText = '';
                                    
                                    if (!empty($product->discount) && !empty($product->discount_type)) {
                                        if ($product->discount_type == 'percentage') {
                                            $discountText = $product->discount . '% Off';
                                        }
                                        if ($product->discount_type == 'flat') {
                                            $discountText = '₹' . $product->discount . 'Off';
                                        }
                                    }
                                    
                                    ?>
                                    @php
                                        $primaryVariantId = \App\Models\ProductVariantValue::where(
                                            'product_id',
                                            $product->id,
                                        )
                                            ->where('is_main', 1)
                                            ->value('variant_value_id');

                                        $allProductImages = $product->product_main_images;
                                        $sortedProductImages = $allProductImages
                                            ->sortBy(function ($img) use ($primaryVariantId) {
                                                if (
                                                    (string) $img->variant_id === (string) $primaryVariantId &&
                                                    (int) $img->is_front === 1
                                                ) {
                                                    return 0;
                                                }
                                                if ((string) $img->variant_id === (string) $primaryVariantId) {
                                                    return 1;
                                                }
                                                return 2;
                                            })
                                            ->values();
                                    @endphp
                                    <div class="product-gallery">
                                        <div class="product-gallery-area product-gallery-with-images">
                                            <!-- Main Slider -->
                                            <div class="product-gallery">
                                                <div class="product-main-slider">
                                                    @foreach ($sortedProductImages as $img)
                                                        <div class="product-slide" data-variant-id="{{ $img->variant_id }}"
                                                            data-is-front="{{ $img->is_front }}">
                                                            <img src="{{ asset('uploads/products/' . $img->graphic) }}"
                                                                alt="Product 1">
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="product-thumb-slider">
                                                    @foreach ($sortedProductImages as $img)
                                                        <div class="thumb" data-variant-id="{{ $img->variant_id }}"
                                                            data-is-front="{{ $img->is_front }}">
                                                            <img src="{{ asset('uploads/products/' . $img->graphic) }}"
                                                                alt="">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="gallery-popup">
                                                <button class="gallery-close">&times;</button>
                                                <div class="popup-gallery-wrap">
                                                    <!-- Popup Main Slider -->
                                                    <div class="popup-main-slider">
                                                        {{--  @foreach ($sortedProductImages as $img)
                                                            <div class="popup-slide" data-variant-id="{{ $img->variant_id }}" data-is-front="{{ $img->is_front }}">
                                                                <img src="{{ asset('uploads/products/'.$img->graphic) }}" alt="">
                                                            </div>
                                                        @endforeach --}}
                                                    </div>

                                                    <!-- Popup Thumbnail Slider -->
                                                    <div class="popup-thumb-slider">
                                                        {{--    @foreach ($sortedProductImages as $img)
                                                            <div class="popup-thumb" data-variant-id="{{ $img->variant_id }}" data-is-front="{{ $img->is_front }}">
                                                                <img src="{{ asset('uploads/products/'.$img->graphic) }}" alt="">
                                                            </div>
                                                        @endforeach    --}}
                                                    </div>
                                                </div>

                                                <div class="zoom-controls">
                                                    <button type="button" class="zoom-minus">−</button>
                                                    <button type="button" class="zoom-plus">+</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="single-product-details-right">
                                    <div class="summary single-product-summary">
                                        <div class="single-product-headwishlist">
                                            <div class="single-product-head">
                                                <h1 class="single-product-title">{{ $product->name ?? '' }}</h1>
                                                <p class="single-product-subtitle">{{ $product->short_description ?? '' }}
                                                </p>
                                            </div>
                                            <div class="single-wishlist-btn">
                                                <span class="icon-top addtoWishList" data-product-id="{{ $product->id }}">
                                                    @if (isset($isWishlisteddata))
                                                        <i
                                                            class="{{ in_array($product->id, $isWishlisteddata) ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                                                    @else
                                                        <i class="fa-regular fa-heart"></i>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>


                                        <div class="single-product-price">
                                            <del id="pdpStrikedMrp">₹ {{ floor($buying_price) }}</del>
                                            <ins id="productPrice">₹ {{ floor($selling_price) }}</ins>
                                            <span class="single-product-priceoff"
                                                id="discountShow">{{ $discountText }}</span>
                                        </div>
                                        <div class="single-product-summarycart">
                                            <form class="variations-form addcart" action="#" method="post">
                                                <div class="single-product-attribute">
                                                    @if ($productvariants)
                                                        @foreach ($productvariants as $variant)
                                                            @php
                                                                $hasMain = collect($variant['variant_values'])
                                                                    ->where('is_main', 1)
                                                                    ->isNotEmpty();
                                                                $activeValue =
                                                                    collect($variant['variant_values'])->first(
                                                                        fn($val) => $val['is_main'] == 1,
                                                                    ) ??
                                                                    ($variant['variant_values'][0] ?? null);
                                                            @endphp

                                                            <div class="attribute-item">
                                                                <div class="attribute-title">
                                                                    <p>{{ $variant['variant_name'] }}</p>
                                                                </div>
                                                                <div class="attribute-wrap">
                                                                    <ul class="attribute-menu attribute-color">
                                                                        @foreach ($variant['variant_values'] as $k => $variantValue)

                                                                            @php
                                                                                $isActive = false;
                                                                                $image = $variantValue['image']
                                                                                    ? asset(
                                                                                        'uploads/products/' .
                                                                                            $variantValue['image'],
                                                                                    )
                                                                                    : asset('img/no-image.jpg');
                                                                                $type = $variant['variant_type'];
                                                                                $color = $variantValue['color_code'];
                                                                                $name = $variantValue['name'];
                                                                                $variantName = $variant['variant_name'];
                                                                                $isActive =
                                                                                    ($hasMain &&
                                                                                        $variantValue['is_main'] ==
                                                                                            1) ||
                                                                                    (!$hasMain && $k == 0);
                                                                            @endphp
                                                                            <li data-productId = "{{ $variant['product_id'] }}"
                                                                                data-id="{{ $variantValue['id'] }}"
                                                                                data-type="{{ $variant['variant_name'] }}"
                                                                                data-value="{{ $variantValue['name'] }}"
                                                                                data-vid="{{ $variantValue['variant_value_id'] }}"
                                                                                onclick="selectVariant(this); checkVariantStock(this);updateVariantSpecification(this); updateVariantImages({{ $variantValue['variant_value_id'] }})"
                                                                                class="s-variant activeVarientLi {{ $isActive ? 'active' : '' }}"
                                                                                style="padding:5px; cursor: pointer;">
                                                                                <input class="attribute-input"
                                                                                    name="color"
                                                                                    id="color_brown{{ $variantValue['id'] }}"
                                                                                    value="{{ $variantValue['id'] }}"
                                                                                    type="radio">
                                                                                <div class="pro_img">
                                                                                    <img src="{{ $image }}"
                                                                                        alt="{{ $variantValue['name'] }}">
                                                                                </div>
                                                                                <p style="margin-top:5px;margin-bottom:5px">
                                                                                    {{ $variantValue['name'] }}</p>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                                @php
                                                    $combinationId = isset($product->productVariantCombination[0]->id)
                                                        ? $product->productVariantCombination[0]->id
                                                        : 0;
                                                    $combinationQty = isset($product->productVariantCombination[0]->qty)
                                                        ? $product->productVariantCombination[0]->qty
                                                        : 0;
                                                @endphp
                                                @if ($productvariants)
                                                    @foreach ($productvariants as $variant)
                                                        @php
                                                            $variant_value_id = collect($variant['variant_values'])
                                                                ->where('is_main', 1)
                                                                ->value('variant_value_id');

                                                            $combination = $product->productVariantCombination->first(
                                                                function ($item) use ($variant_value_id) {
                                                                    $combinationIds =
                                                                        json_decode($item->combination_id, true) ?? [];

                                                                    return in_array(
                                                                        (int) $variant_value_id,
                                                                        array_map('intval', $combinationIds),
                                                                    );
                                                                },
                                                            );

                                                        @endphp
                                                    @endforeach

                                                    @php
                                                        $combinationId = $combination?->id;
                                                        $combinationQty = $combination?->qty;
                                                    @endphp
                                                @endif

                                                <div class="out-of-stock-message"
                                                    style="{{ $combinationQty <= 0 ? '' : 'display:none;' }}">
                                                    <p class="error-msg"
                                                        style="color: red;font-size: 16px;font-weight: bold; margin-bottom: 25px;">
                                                        Out of Stock</p>
                                                </div>
                                                <div class="product-quantity"
                                                    style="{{ $combinationQty <= 0 ? 'display:none;' : '' }}">
                                                    <div class="quantity-addcart-button">
                                                        <div class="quantity">
                                                            <label for="quantity"><strong>Qty :</strong></label>
                                                            <div class="quantity-group">
                                                                <a href="javascript:void(0)" class="dec qty-btn"
                                                                    data-action="decrease"></a>
                                                                <input type="text" id="quantity"
                                                                    class="input-text qty" name="quantity" value="1"
                                                                    maxlength="{{ $combinationQty }}"
                                                                    max="{{ $combinationQty }}">
                                                                <a href="javascript:void(0)" class="inc qty-btn"
                                                                    data-action="increase"></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="product-action-buttons">

                                                        <button type="button"
                                                            class="add-cart-btn addToCartBtn addToCartText"
                                                            data-id="{{ $product->id }}"
                                                            data-name="{{ $product->name }}"
                                                            data-productVariantCombinationId="{{ $combinationId }}"
                                                            data-productVariantCombinationQTY="{{ $combinationQty }}"
                                                            data-producttype="{{ $product->product_type }}"
                                                            data-sku="{{ $product->sku }}"
                                                            data-price="{{ $buying_price }}"
                                                            data-salePrice="{{ $selling_price }}"
                                                            data-discountType="Flat"
                                                            data-discount="{{ $discount_product }}"
                                                            data-tax-arr="{{ e(json_encode($categoryTaxes)) }}">
                                                            <span class="btn-icon">
                                                                <span class="material-symbols-outlined">shopping_bag</span>
                                                            </span>
                                                            <span class="btn-text">Add to Cart</span>
                                                        </button>

                                                        <button type="button" class="buy-now-btn"
                                                            id="buy_now_auto_add_to_cart" data-id="{{ $product->id }}"
                                                            data-name="{{ $product->name }}"
                                                            data-productVariantCombinationId="{{ $combinationId }}"
                                                            data-productVariantCombinationQTY="{{ $combinationQty }}"
                                                            data-producttype="{{ $product->product_type }}"
                                                            data-sku="{{ $product->sku }}"
                                                            data-price="{{ $buying_price }}"
                                                            data-salePrice="{{ $selling_price }}"
                                                            data-discountType="Flat"
                                                            data-discount="{{ $discount_product }}"
                                                            data-image = "{{ $product->images['first'] }}"
                                                            data-tax-arr="{{ e(json_encode($categoryTaxes)) }}">
                                                            <span class="btn-text">Buy Now</span>
                                                            <span class="btn-icon">
                                                                <i class="fa fa-arrow-right"></i>
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                           

@if(isset($productcoupon) && $productcoupon)
    <div class="offer-box">

        <div class="offer-head">
            <h5>Available Offers</h5>
        </div>

        <div class="offer-slider">
            <div class="offer-track">

                <div class="offer-card">
                    <h6>{{ $productcoupon->name }}</h6>

                    <p>
                        @if($productcoupon->discount_type == 'flat')
                            Flat ₹{{ number_format($productcoupon->discount_value, 0) }} Off
                        @else
                            {{ $productcoupon->discount_value }}% Off
                        @endif

                        @if($productcoupon->min_cart_value > 0)
                            on orders above ₹{{ number_format($productcoupon->min_cart_value, 0) }}
                        @endif
                    </p>

                    @if($productcoupon->max_discount)
                        <p>
                            Maximum discount: ₹{{ number_format($productcoupon->max_discount, 0) }}
                        </p>
                    @endif

                    <div class="offer-code">
                        <span>{{ $productcoupon->coupon_code }}</span>

                        <button type="button"
                            class="copy-coupon-btn"
                            data-code="{{ $productcoupon->coupon_code }}">
                            Copy
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endif


                                            <div class="delevery-main-txt">
                                                <p class="delevery-txt-head">
                                                    <svg width="24" height="24" viewBox="0 0 24 24"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M22.5 11.25H16.5V7.5H20.4922C20.6421 7.5 20.7886 7.54491 20.9127 7.62895C21.0368 7.71298 21.1329 7.83228 21.1886 7.97146L22.5 11.25Z"
                                                            stroke="#333333" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path d="M1.5 13.5H16.5" stroke="#333333" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path
                                                            d="M17.625 20.25C18.8676 20.25 19.875 19.2426 19.875 18C19.875 16.7574 18.8676 15.75 17.625 15.75C16.3824 15.75 15.375 16.7574 15.375 18C15.375 19.2426 16.3824 20.25 17.625 20.25Z"
                                                            stroke="#333333" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path
                                                            d="M6.375 20.25C7.61764 20.25 8.625 19.2426 8.625 18C8.625 16.7574 7.61764 15.75 6.375 15.75C5.13236 15.75 4.125 16.7574 4.125 18C4.125 19.2426 5.13236 20.25 6.375 20.25Z"
                                                            stroke="#333333" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path d="M15.375 18H8.625" stroke="#333333" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path
                                                            d="M4.125 18H2.25C2.05109 18 1.86032 17.921 1.71967 17.7803C1.57902 17.6397 1.5 17.4489 1.5 17.25V6.75C1.5 6.55109 1.57902 6.36032 1.71967 6.21967C1.86032 6.07902 2.05109 6 2.25 6H16.5V16.0514"
                                                            stroke="#333333" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path
                                                            d="M16.5 16.0514V11.25H22.5V17.25C22.5 17.4489 22.421 17.6397 22.2803 17.7803C22.1397 17.921 21.9489 18 21.75 18H19.875"
                                                            stroke="#333333" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                    </svg> Check delivery &amp; assembly details
                                                </p>
                                                <div class="gghg">
                                                    <div class="delevery-box">
                                                        <input type="text" class="delivery-input"
                                                            placeholder="Enter Pincode" maxlength="6" value="">
                                                        <button type="button" class="btn-check-txt">CHECK</button>
                                                    </div>
                                                </div>
                                            </div>

                                            {{--
                                            <div class="save-extra-offers">
                                                <h5>Save Extra with Below Offers</h5>
                                                <div class="save-extra-offers-txt">
                                                    <div class="diwali-banner">
                                                        <div class="demand-label">
                                                            Extended On Demand
                                                        </div>

                                                        <div class="diwali-heading">
                                                            <span>Why</span>
                                                            <span class="wait-text">Wait</span>
                                                            <span>for Diwali Sale</span>
                                                        </div>

                                                        <div class="offer-circle">
                                                            <strong>Upto 70% Off +</strong>
                                                            <strong>20% Cashback</strong>

                                                            <span class="offer-line"></span>

                                                            <strong>Free Shipping</strong>
                                                        </div>

                                                        <div class="offer-bar">

                                                            <div class="offer-content">
                                                                <strong>FLAT Rs. 1,000 OFF</strong>
                                                                <span>On Min. Purchase Of Rs. 5,999</span>
                                                            </div>

                                                            <div class="coupon-box">
                                                                <span>Use Code:</span>
                                                                <input type="text" value="WWFD1K" class="coupon-inp">
                                                                <div class="circle1"></div>
                                                                <div class="circle2"></div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            --}}

                                            <div class="product-benefit-summery">
                                                <ul class="product-benefit-items">
                                                    <li>
                                                        <div class="product-benefit-wrap">
                                                            <div class="product-benefit-icon"><img
                                                                    src="{{ asset('assets/front/tejap/images/icon-return.svg') }}"
                                                                    alt="" /></div>
                                                            <p class="product-benefit-title">24/7 Support</p>
                                                        </div>
                                                    </li>
                                                    <li><span class="product-benefit-wrap">
                                                            <div class="product-benefit-icon"><img
                                                                    src="{{ asset('assets/front/tejap/images/icon-free-shipping.svg') }}"
                                                                    alt=""></div>
                                                            <p class="product-benefit-title">Free Shipping</p>
                                                        </span></li>
                                                    <li>
                                                        <div class="product-benefit-wrap">
                                                            <div class="product-benefit-icon"><img
                                                                    src="{{ asset('assets/front/tejap/images/icon-money-bag.svg') }}"
                                                                    alt=""></div>
                                                            <p class="product-benefit-title">Safe & Payment</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>

                                            <div class="right-specification-txt" id="productSpecificationBox"
                                                style="display:none">
                                                <h5 class="spec-pro-txt">Product Specifications</h5>
                                                <div id="productSpecificationContent"></div>

                                            </div>

                                            {{-- <div class="product-share">
                                                <p>Share On : </p>
                                                <div class="product-share-icon">
                                                    <a class="facebook" href="{{ $facebook->value }}" target="_blank"><i
                                                            class="fab fa-facebook-f"></i></a>
                                                    <a class="twitter" href="{{ $instagram->value }}" target="_blank"><i
                                                            class="fab fa-twitter"></i></a>
                                                    <a class="whatsapp" href="{{ $pinterst->value }}" target="_blank"><i
                                                            class="fab fa-whatsapp"></i></a>
                                                    <a class="envelope" href="{{ $youtube->value }}" target="_blank"><i
                                                            class="far fa-envelope"></i></a>
                                                </div>
                                            </div> --}}

                                            <div class="need-help-txt">
                                                <h5>Need Help in Buying?</h5>
                                                <div class="cursor-pointer">
                                                    <a class="need-anchor" href="tel:+91-9314444747">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="46"
                                                            height="46" viewBox="0 0 46 46" fill="none">
                                                            <path
                                                                d="M15.2709 5.6611L10.5099 8.92314L8.95806 12.7848L10.8182 20.6051L15.7377 29.8273L23.5137 37.0923L28.8301 39.7462L32.3391 38.7412L35.0458 37.5862L36.4477 34.5269L34.4905 31.6703L31.0785 27.7116L29.4739 27.4118L25.6651 30.0214L24.8628 29.8716L22.7557 27.8173L19.3438 23.8586L17.0339 18.4451L19.2381 15.5357L21.2924 13.4286L20.1375 10.7219L16.8755 5.96089L15.2709 5.6611Z"
                                                                fill="white"></path>
                                                            <path
                                                                d="M12.3203 26.3553C14.7331 30.6652 18.041 34.4132 22.0227 37.3486C23.8152 38.738 25.8547 39.7774 28.0339 40.412C28.1882 40.4408 28.3314 40.4816 28.4857 40.5104C29.249 40.6766 30.0394 40.6746 30.8013 40.5044C31.5633 40.3342 32.2785 40.0001 32.8968 39.5254C32.9093 39.5175 32.9206 39.5078 32.9302 39.4966C33.4225 39.1065 33.9355 38.7431 34.4671 38.4081C34.8367 38.1677 35.2155 37.9151 35.582 37.6532C35.975 37.4142 36.3129 37.0951 36.5736 36.717C36.8343 36.3388 37.012 35.9099 37.095 35.4585C37.1781 35.007 37.1646 34.543 37.0555 34.0968C36.9464 33.6506 36.7441 33.2322 36.4618 32.869L33.197 28.1232C32.9621 27.7373 32.6501 27.4035 32.2805 27.1426C31.9109 26.8817 31.4915 26.6992 31.0484 26.6065C30.5988 26.5348 30.1395 26.5534 29.6975 26.6611C29.2556 26.7689 28.8398 26.9636 28.4746 27.2339L25.641 29.1674C25.4443 28.9996 25.2382 28.844 25.0429 28.7061C24.8141 28.5387 24.5939 28.3599 24.3832 28.1703C22.3646 26.2499 20.6723 24.0156 19.3726 21.5548C18.7381 20.4145 18.2578 19.1956 17.9442 17.93C18.6773 17.4814 19.376 17.0001 20.0506 16.5266C20.2892 16.3579 20.5345 16.1905 20.7798 16.0231C21.1701 15.7794 21.5079 15.4608 21.7734 15.0858C22.039 14.7108 22.227 14.2869 22.3268 13.8386C22.398 13.3828 22.3763 12.9171 22.2631 12.4695C22.1499 12.0219 21.9474 11.6015 21.6677 11.2333L20.0491 8.88047C19.8586 8.60367 19.6805 8.33615 19.4999 8.06294C19.1437 7.52791 18.771 6.97757 18.3932 6.47347C18.1475 6.09819 17.8294 5.77529 17.4574 5.52362C17.0853 5.27194 16.6669 5.09652 16.2263 5.00758C15.3264 4.86113 14.4051 5.0718 13.6601 5.59443L10.7029 7.61676C9.64943 8.31973 8.88963 9.3815 8.56573 10.6034C8.1356 12.4066 8.11285 14.283 8.4991 16.0972C9.16288 19.7117 10.4561 23.1834 12.3203 26.3553ZM10.1665 11.0423C10.3909 10.1964 10.9189 9.46237 11.6504 8.97893L14.5953 6.97528C14.9766 6.69562 15.4522 6.57452 15.9218 6.63752C16.1489 6.6914 16.3628 6.79036 16.5508 6.9285C16.7387 7.06664 16.8969 7.24111 17.0156 7.44146C17.3862 7.93722 17.7259 8.44818 18.0945 8.9925C18.2781 9.26804 18.4686 9.54484 18.6564 9.8264L20.2821 12.1788C20.4349 12.3684 20.5485 12.5862 20.6164 12.8197C20.6842 13.0533 20.7048 13.2978 20.6772 13.5392C20.6158 13.7743 20.5082 13.9949 20.3607 14.1881C20.2131 14.3814 20.0285 14.5435 19.8176 14.6651C19.5722 14.8325 19.3256 15.0067 19.0803 15.1741C18.343 15.6831 17.651 16.1657 16.9043 16.6118L16.8641 16.6392C16.6263 16.781 16.4392 16.9936 16.3289 17.247C16.2186 17.5003 16.1907 17.7819 16.2492 18.0521C16.2454 18.0724 16.2565 18.0884 16.2598 18.1083C16.6007 19.5914 17.1531 21.0185 17.9 22.346C19.2854 24.9692 21.0934 27.3485 23.2519 29.3888C23.5046 29.6167 23.769 29.8313 24.0443 30.0315C24.2731 30.1989 24.4932 30.3778 24.7039 30.5673L24.7693 30.6215C24.948 30.7665 25.1595 30.866 25.3854 30.9114C25.5742 30.9406 25.767 30.932 25.9523 30.8862C26.1377 30.8404 26.3121 30.7583 26.4652 30.6447L29.417 28.6231C29.6038 28.4781 29.8176 28.3713 30.046 28.309C30.2745 28.2467 30.5131 28.23 30.7482 28.26C30.9736 28.3155 31.1853 28.4162 31.3704 28.5559C31.5555 28.6957 31.71 28.8716 31.8246 29.0729L35.1018 33.828C35.2612 34.0147 35.3765 34.2348 35.4389 34.4719C35.5014 34.709 35.5094 34.957 35.4625 35.1975C35.4155 35.4379 35.3148 35.6647 35.1677 35.8609C35.0207 36.0571 34.8311 36.2177 34.6131 36.3308C34.2775 36.5775 33.9292 36.8078 33.5593 37.0498C32.984 37.4145 32.4283 37.809 31.8944 38.2316C31.461 38.5633 30.9595 38.7959 30.4255 38.9127C29.8915 39.0296 29.3381 39.0278 28.8045 38.9076C28.6909 38.8864 28.5705 38.8639 28.4679 38.8308C26.4972 38.2486 24.6537 37.3017 23.0341 36.0395C19.2397 33.2469 16.0881 29.6779 13.7913 25.5726C12.0231 22.5628 10.7918 19.2708 10.1521 15.8432C9.79917 14.2612 9.80407 12.6212 10.1665 11.0423Z"
                                                                fill="#1f583a"></path>
                                                        </svg>
                                                        <span class="need-call-txt">Call
                                                            Us<b>{{ $contactNumber }}</b></span>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="containSocial-txt">
                                                <h5>Share On</h5>
                                                <div class="containSocial">
                                                    <a href="{{ $facebook->value }}">
                                                        <svg class="facebook-svg" xmlns="http://www.w3.org/2000/svg"
                                                            style="isolation:isolate" viewBox="0 0 400 400"
                                                            width="400pt" height="400pt">
                                                            <circle class="fb-logoCircle"
                                                                vector-effect="non-scaling-stroke" cx="200"
                                                                cy="200" r="134.28405491" fill="#3F51B5" />
                                                            <path
                                                                d="M213.47 304.118h39.881v-95.917h24.737l3.534-31.299h-28.271v-20.193c-.148-5.608 3.467-8.388 10.602-8.582h17.669v-30.29q-8.064-.052-28.271 0c-20.206.052-35.125 11.233-37.357 30.29v28.775h-23.727v31.299h21.203v95.917z"
                                                                fill="#FFF" style="transform: translateX(-30px);" />
                                                            <path class="fb-ring"
                                                                d="M49.716 200c0-82.944 67.34-150.284 150.284-150.284 82.944 0 150.284 67.34 150.284 150.284 0 82.944-67.34 150.284-150.284 150.284-82.944 0-150.284-67.34-150.284-150.284zm6 0c0-79.633 64.651-144.284 144.284-144.284S344.284 120.367 344.284 200 279.633 344.284 200 344.284 55.716 279.633 55.716 200z"
                                                                fill-rule="evenodd" fill="#3F51B5" />
                                                        </svg>
                                                    </a>

                                                    <a href="{{ $instagram->value }}">
                                                        <svg class="instagram-svg" xmlns="http://www.w3.org/2000/svg"
                                                            style="isolation:isolate" viewBox="0 0 400 400"
                                                            width="400pt" height="400pt">
                                                            <circle class="ig-logoCircle"
                                                                vector-effect="non-scaling-stroke" cx="200"
                                                                cy="200" r="134.28405491" fill="#A779C6" />
                                                            <path class="ig-ring"
                                                                d="M49.716 200c0-82.944 67.34-150.284 150.284-150.284 82.944 0 150.284 67.34 150.284 150.284 0 82.944-67.34 150.284-150.284 150.284-82.944 0-150.284-67.34-150.284-150.284zm6 0c0-79.633 64.651-144.284 144.284-144.284S344.284 120.367 344.284 200 279.633 344.284 200 344.284 55.716 279.633 55.716 200z"
                                                                fill-rule="evenodd" fill="#A779C6" />
                                                            <path
                                                                d="M168.208 122.817c-24.916 0-45.391 20.447-45.391 45.391v63.584c0 24.916 20.447 45.391 45.391 45.391h63.584c24.916 0 45.391-20.447 45.391-45.391v-63.577c0-24.923-20.447-45.398-45.391-45.398h-63.584zm0 14.034h63.584c8.32-.012 16.302 3.289 22.185 9.172 5.883 5.883 9.184 13.865 9.172 22.185v63.584c.012 8.32-3.289 16.302-9.172 22.185-5.883 5.883-13.865 9.184-22.185 9.172h-63.577c-8.321.013-16.305-3.286-22.19-9.169-5.885-5.883-9.186-13.867-9.174-22.188v-63.577c-.013-8.321 3.286-16.305 9.169-22.19 5.883-5.885 13.867-9.186 22.188-9.174zm73.232 15.352c-1.688-.008-3.31.66-4.503 1.854-1.194 1.193-1.862 2.815-1.854 4.503 0 3.536 2.821 6.357 6.357 6.357 1.69.009 3.313-.657 4.508-1.851 1.195-1.194 1.864-2.817 1.856-4.506.008-1.69-.661-3.312-1.856-4.506-1.195-1.194-2.818-1.86-4.508-1.851zM200 157.9c-23.155 0-42.1 18.945-42.1 42.1s18.945 42.1 42.1 42.1 42.1-18.945 42.1-42.1-18.945-42.1-42.1-42.1zm0 14.034c15.598 0 28.066 12.468 28.066 28.066 0 15.598-12.468 28.066-28.066 28.066-15.598 0-28.066-12.468-28.066-28.066 0-15.598 12.468-28.066 28.066-28.066z"
                                                                fill="#FFF" />
                                                        </svg>
                                                    </a>

                                                    <a href="{{ $twitter->value }}">
                                                        <svg class="twitter-svg" xmlns="http://www.w3.org/2000/svg"
                                                            style="isolation:isolate" viewBox="0 0 400 400"
                                                            width="400pt" height="400pt">
                                                            <circle class="tw-logoCircle"
                                                                vector-effect="non-scaling-stroke" cx="200"
                                                                cy="200" r="134.28405491" fill="#03A9F4" />
                                                            <path
                                                                d="M283.063 148.923c-6.23 2.742-12.832 4.545-19.591 5.353 7.102-4.22 12.431-10.875 14.996-18.728-6.696 3.945-14.016 6.72-21.645 8.203-6.459-6.833-15.457-10.689-24.86-10.653-18.815 0-34.083 15.12-34.083 33.774 0 2.63.304 5.214.881 7.696-27.344-1.332-52.852-14.155-70.234-35.306-9.038 15.454-4.407 35.279 10.543 45.129-5.408-.178-10.699-1.622-15.447-4.217v.397c0 16.379 11.751 30.027 27.324 33.146-2.919.797-5.931 1.202-8.956 1.205-2.201 0-4.347-.249-6.414-.628 4.324 13.39 16.901 23.176 31.828 23.467-14.328 11.119-32.461 16.142-50.468 13.98 15.625 9.911 33.749 15.17 52.253 15.162 62.686 0 96.986-51.474 96.986-96.137 0-1.458-.055-2.921-.129-4.342 6.689-4.75 12.456-10.68 17.016-17.501z"
                                                                fill="#FFF" />
                                                            <path class="tw-ring"
                                                                d="M49.716 200c0-82.944 67.34-150.284 150.284-150.284 82.944 0 150.284 67.34 150.284 150.284 0 82.944-67.34 150.284-150.284 150.284-82.944 0-150.284-67.34-150.284-150.284zm6 0c0-79.633 64.651-144.284 144.284-144.284S344.284 120.367 344.284 200 279.633 344.284 200 344.284 55.716 279.633 55.716 200z"
                                                                fill-rule="evenodd" fill="#03A9F4" />
                                                        </svg>
                                                    </a>

                                                    <a href="{{ $youtube->value }}">
                                                        <svg class="youTube-svg" xmlns="http://www.w3.org/2000/svg"
                                                            style="isolation:isolate" viewBox="0 0 400 400"
                                                            width="400pt" height="400pt">
                                                            <circle class="yt-logoCircle"
                                                                vector-effect="non-scaling-stroke" cx="200"
                                                                cy="200" r="134.28405491" fill="#F4C276" />
                                                            <path class="yt-ring"
                                                                d="M49.716 200c0-82.944 67.34-150.284 150.284-150.284 82.944 0 150.284 67.34 150.284 150.284 0 82.944-67.34 150.284-150.284 150.284-82.944 0-150.284-67.34-150.284-150.284zm6 0c0-79.633 64.651-144.284 144.284-144.284S344.284 120.367 344.284 200 279.633 344.284 200 344.284 55.716 279.633 55.716 200z"
                                                                fill-rule="evenodd" fill="#F4C276" />
                                                            <path
                                                                d="M274.001 161.812c-1.447-8.001-8.35-13.82-16.366-15.639-11.988-2.546-34.18-4.364-58.191-4.364-23.993 0-46.539 1.818-58.545 4.364-8.001 1.819-14.918 7.274-16.366 15.639-1.466 9.092-2.913 21.822-2.913 38.188 0 16.366 1.447 29.096 3.266 38.188 1.466 8.001 8.369 13.82 16.366 15.639 12.73 2.546 34.551 4.364 58.563 4.364 24.011 0 45.832-1.818 58.562-4.364 7.997-1.819 14.9-7.274 16.366-15.639 1.448-9.092 3.266-22.193 3.637-38.188-.742-16.366-2.56-29.096-4.379-38.188zm-94.19 63.647v-50.918L224.182 200l-44.371 25.459z"
                                                                fill="#FFF" />
                                                        </svg>
                                                    </a>

                                                    <a href="{{ $pinterst->value }}">
                                                        <svg class="pinterest-svg" xmlns="http://www.w3.org/2000/svg"
                                                            style="isolation:isolate" viewBox="0 0 400 400"
                                                            width="400pt" height="400pt">
                                                            <circle class="pt-logoCircle"
                                                                vector-effect="non-scaling-stroke" cx="200"
                                                                cy="200" r="134.28405491" fill="#FF4B4B" />
                                                            <path class="pt-ring"
                                                                d="M49.716 200c0-82.944 67.34-150.284 150.284-150.284 82.944 0 150.284 67.34 150.284 150.284 0 82.944-67.34 150.284-150.284 150.284-82.944 0-150.284-67.34-150.284-150.284zm6 0c0-79.633 64.651-144.284 144.284-144.284S344.284 120.367 344.284 200 279.633 344.284 200 344.284 55.716 279.633 55.716 200z"
                                                                fill-rule="evenodd" fill="#FF4B4B" />
                                                            <path
                                                                d="M157.254 305.505c-.197-4.003-.172-24.75 14.264-86.676 1.931-20.661-.772-27.984-.772-36.565 0-19.494 10.118-23.591 16.053-23.591 8.408 0 20.049 3.233 20.049 16.824 0 15.546-12.677 19.636-12.677 19.636s-.913 3.979-1.974 15.016c-1.037 11.086 3.374 23.06 21.419 23.06 28.97 0 33.424-40.192 33.424-51.253 0-15.281-11.178-46.294-45.954-46.294-46.361 0-54.338 41.543-54.338 52.623 0 4.732 1.321 13.091 2.215 16.657 8.748 1.419 7.835 13.424 4.096 16.823-4.17 3.733-25.54 8.193-25.54-38.754 0-44.702 39.828-67.738 74.82-67.738 33.282 0 69.551 22.968 69.551 67.232 0 39.501-28.415 70.587-58.225 70.587-17.903 0-27.397-14.744-27.397-14.744 0 13.8-25.374 61.278-28.625 67.306"
                                                                fill="#FFF" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-float-section" style="display: none !important;">
                        <div class="container">
                            <div class="product-float-wrapper">
                                <div class="product-float-image">
                                    <img src="{{ asset('uploads/products/' . $firstImage) }}"
                                        alt="{{ $product->name ?? '' }}" />
                                </div>
                                <div class="product-float-title">
                                    {{ $product->name ?? '' }}
                                </div>
                                <div class="product-float-price">
                                    <del>₹ {{ $productVarientCom[0] ? floor($productVarientCom[0]->price) : '' }}</del>
                                    <ins>₹
                                        {{ $productVarientCom[0] ? floor($productVarientCom[0]->selling_price) : '' }}</ins>
                                    <span class="product-float-priceoff">20% OFF</span>
                                </div>
                                <div class="product-float-attribute">
                                    <ul>
                                        <li>Color : <strong class="ms-1">Brown</strong>,</li>
                                        <li>Size : <strong class="ms-1">S</strong></li>
                                    </ul>
                                </div>

                                <div class="product_float_view_list">
                                    <a href="javascript:void(0)" class="btn_view_list" id="cartToggle">
                                        Shopping Bag (1) <svg width="21" fill="#fff" viewBox="0 0 48 48"
                                            xmlns="http://www.w3.org/2000/svg" data-iconid="445596"
                                            data-svgname="Cart shopping">

                                            <g id="Layer_2" data-name="Layer 2">
                                                <g id="invisible_box" data-name="invisible box">
                                                    <rect width="48" height="48" fill="none"></rect>
                                                </g>
                                                <g id="icons_Q2" data-name="icons Q2">
                                                    <path
                                                        d="M44.3,10A3.3,3.3,0,0,0,42,9H11.5l-.4-3.4A3,3,0,0,0,8.1,3H5A2,2,0,0,0,5,7H7.2l3.2,26.9A5.9,5.9,0,0,0,7.5,39a6,6,0,0,0,6,6,6.2,6.2,0,0,0,5.7-4H29.8a6.2,6.2,0,0,0,5.7,4,6,6,0,0,0,0-12,6.2,6.2,0,0,0-5.7,4H19.2a6,6,0,0,0-4.9-3.9L14.1,31H39.4a3,3,0,0,0,2.9-2.6L45,12.6A3.6,3.6,0,0,0,44.3,10ZM37.5,39a2,2,0,1,1-2-2A2,2,0,0,1,37.5,39Zm-22,0a2,2,0,1,1-2-2A2,2,0,0,1,15.5,39Zm23-12H13.6L12,13H40.8Z">
                                                    </path>
                                                </g>
                                            </g>
                                        </svg>
                                    </a>

                                    <div id="cartPopup" class="cart-overlay">
                                        <div class="cart-modal">
                                            <span class="close-cart">&times;</span>
                                            <div class="widget-shopping-cart">
                                                <p>Shopping bag (<span class="center-main">1</span>)</p>
                                                <ul class="mini-cart productListContainer">
                                                    <li class="mini-cart-item" data-index="0">
                                                        <div class="mini-cart-image">
                                                            <a href="javascript:void(0)"><img
                                                                    src="https://furnishworlds.com/uploads/products/APR2026/variant_11_69db6cd95ba75.jpg"
                                                                    alt="outdoor furniture"></a>
                                                        </div>
                                                        <div class="mini-cart-summery">
                                                            <div class="mini-cart-summerydata">
                                                                <a href="javascript:void(0)"
                                                                    class="mini-cart-title">outdoor furniture</a>
                                                                <p>Quantity : 1</p>
                                                            </div>
                                                            <div class="mini-cart-summeryprice">
                                                                <span class="mini-cart-price">
                                                                    <del>₹ 1499.00</del>
                                                                    <ins>₹ 1499</ins>
                                                                </span>
                                                                <a href="javascript:void('0');" data-index="0"
                                                                    class="remove remove_from_cart_button trash-icon close-product">Remove</a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                                <div class="mini-cart-total">
                                                    <p><strong>Subtotal</strong> <span class="cartTotalPopup">1499</span>
                                                    </p>
                                                </div>
                                                <div class="mini-cart-buttons">
                                                    <a href="https://furnishworlds.com/cart/view"
                                                        class="btn btn-outline-primary">View cart</a>
                                                    <a href="https://furnishworlds.com/checkout"
                                                        class="btn btn-primary checkout">Checkout</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-float-addtocart">
                                    <a href="{{ env('WEBSITE_URL') . 'cart/view' }}" class="btn btn-outline-primary">View
                                        cart</a>
                                    <a href="{{ env('WEBSITE_URL') . 'checkout' }}"
                                        class="btn btn-primary checkout">Checkout</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="single-product-information">
                        <div class="single-product-description">
                            <div class="container">
                                <div class="single-product-tabs">
                                    <div class="product-tab-nav">
                                        @php
                                            $i = 1;
                                            $tabNameArray = [];
                                            $tabname = '';
                                        @endphp
                                        @foreach ($productDetailManager as $manager)
                                            @php

                                                $tabname = Str::snake(str_replace('&', 'and', $manager->section_name));
                                            @endphp
                                            @if ($manager->section_name != 'Specification')
                                                @php
                                                    $tabNameArray[] = $tabname;
                                                    $managerContent[] = $manager->content;
                                                @endphp
                                                <button
                                                    class="product-tab-btn @if ($i == 1) active @endif"
                                                    data-tab="{{ $tabname }}">
                                                    {{ $manager->section_name }}
                                                </button>
                                                @php $i++ @endphp
                                            @endif
                                        @endforeach
                                    </div>

                                    <div class="product-tab-content active" id="{{ $tabNameArray[0] ?? '' }}">
                                        {!! !empty($managerContent[0]) ? $managerContent[0] : $product->content_2 ?? '' !!}
                                    </div>

                                    <div class="product-tab-content" id="{{ $tabNameArray[1] ?? '' }}">
                                        {!! !empty($managerContent[1]) ? $managerContent[1] : $product->content_3 ?? '' !!}

                                    </div>

                                    <div class="product-tab-content" id="{{ $tabNameArray[2] ?? '' }}">
                                        {!! !empty($managerContent[2]) ? $managerContent[2] : $product->content_4 ?? '' !!}
                                    </div>

                                    <div class="product-tab-content" id="{{ $tabNameArray[3] ?? '' }}">
                                        {!! !empty($managerContent[3]) ? $managerContent[3] : $product->content_5 ?? '' !!}

                                    </div>

                                    <div class="product-tab-content" id="{{ $tabNameArray[4] ?? '' }}">
                                        {!! !empty($managerContent[4]) ? $managerContent[4] : $product->content_6 ?? '' !!}
                                    </div>

                                    <div class="product-tab-content" id="{{ $tabNameArray[5] ?? '' }}">
                                        {!! !empty($managerContent[5]) ? $managerContent[5] : $product->content_7 ?? '' !!}
                                    </div>

                                    <div class="product-tab-content" id="reviews">
                                        <div class="single-product-review">
                                            <div class="single-pro-review-box">
                                                @php
                                                    $activeReviews = $productreview->reviews;
                                                    $reviewCount = $activeReviews->count();
                                                    $averageRating = $reviewCount
                                                        ? round($activeReviews->avg('rating'), 1)
                                                        : 0;
                                                @endphp
                                                <h4 class="text-uppercase f-15"><strong>Customer Reviews</strong> </h4>
                                                <div class="review-button">
                                                    {{-- <div class="review-star-text">
                                                        <div class="review-star mb-1 me-2">
                                                            <span class="fa-regular fa-star"></span>
                                                            <span class="fa-regular fa-star"></span>
                                                            <span class="fa-regular fa-star"></span>
                                                            <span class="fa-regular fa-star"></span>
                                                            <span class="fa-regular fa-star"></span>
                                                        </div>
                                                        <div class="review-text mb-1">
                                                            Be the first to write a review
                                                        </div>
                                                    </div> --}}
                                                    <div class="review-top-rat">
                                                        <p class="review-top-rat-value">
                                                            {{ number_format($averageRating, 1) }}</p>

                                                        <div class="review-top-star-rat">
                                                            <div class="star-val">
                                                                <p class="star-rating-value">
                                                                    <span class="flex"
                                                                        title="Star {{ number_format($averageRating, 1) }}"><span><svg
                                                                                class="ml-0.5" stroke="#E27A34"
                                                                                fill="#E27a34" stroke-width="1"
                                                                                viewBox="0 0 24 24" width="16"
                                                                                height="16"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z">
                                                                                </path>
                                                                            </svg></span><span><svg class="ml-0.5"
                                                                                stroke="#E27A34" fill="#E27a34"
                                                                                stroke-width="1" viewBox="0 0 24 24"
                                                                                width="16" height="16"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z">
                                                                                </path>
                                                                            </svg></span><span><svg class="ml-0.5"
                                                                                stroke="#E27A34" fill="#E27a34"
                                                                                stroke-width="1" viewBox="0 0 24 24"
                                                                                width="16" height="16"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z">
                                                                                </path>
                                                                            </svg></span><span><svg class="ml-0.5"
                                                                                stroke="#E27A34" fill="#E27a34"
                                                                                stroke-width="1" viewBox="0 0 24 24"
                                                                                width="16" height="16"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z">
                                                                                </path>
                                                                            </svg></span><span><svg class="ml-0.5"
                                                                                width="16" height="16"
                                                                                viewBox="0 0 17 17" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <path
                                                                                    d="M8.78843 12.6742L12.9837 15.2815L11.8704 10.3674L15.5769 7.06096L10.696 6.63456L8.78843 2L6.88088 6.63456L2 7.06096L5.70648 10.3674L4.59318 15.2815L8.78843 12.6742Z"
                                                                                    fill="#E27A34" stroke="#E27A34">
                                                                                </path>
                                                                                <path
                                                                                    d="M8.78843 12.6742L12.9837 15.2815L11.8704 10.3674L15.5769 7.06096L10.696 6.63456L8.78843 2L8.83789 7V7.5V9V10.3674L8.78843 12.6742Z"
                                                                                    fill="white"></path>
                                                                            </svg></span></span><span
                                                                        class="count-value-rating">({{ $reviewCount }})</span>
                                                                </p>
                                                            </div>
                                                            <p class="rating-reviw-full">{{ $reviewCount }} Ratings &amp;
                                                                {{ $reviewCount }} Reviews</p>
                                                        </div>

                                                    </div>
                                                    <div class="mb-1">
                                                        <button class="btn btn-primary collapsed" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#review-form"
                                                            aria-expanded="false" aria-controls="collapseExample">
                                                            <span class="review-btn-write">Write a review</span>
                                                            <span class="review-btn-cancel">Cancel review</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div id="review-form" class="review-form-section collapse">
                                                    <div class="comments">
                                                        @if ($reviewCount === 0)
                                                            <p>There are no approved reviews for this product yet.</p>
                                                        @else
                                                            <p>{{ $reviewCount }} approved
                                                                {{ \Illuminate\Support\Str::plural('review', $reviewCount) }}
                                                                for this product.</p>
                                                        @endif
                                                    </div>
                                                    <div class="review-form-wrapper">
                                                        <h5 class="comment-reply-title">Add a review </h5>
                                                        <form action="{{ route('front-user.addReview') }}" method="POST"
                                                            enctype="multipart/form-data" id="commentform"
                                                            class="comment-form">
                                                            @csrf
                                                            <input type="hidden" name="product_id"
                                                                value="{{ $product->id }}">
                                                            <div class="comment-form-rating">
                                                                <h4>Your Rating</h4>
                                                                <div class="stars-rating"> <span>Bad</span>
                                                                    <span class="rating">
                                                                        <input type="radio" id="star1"
                                                                            name="rating" value="1" required />
                                                                        <label for="star1"
                                                                            title="Sucks big time - 1 star"></label>
                                                                        <input type="radio" id="star2"
                                                                            name="rating" value="2" />
                                                                        <label for="star2"
                                                                            title="Kinda bad - 2 stars"></label>
                                                                        <input type="radio" id="star3"
                                                                            name="rating" value="3" />
                                                                        <label for="star3"
                                                                            title="Meh - 3 stars"></label>
                                                                        <input type="radio" id="star4"
                                                                            name="rating" value="4" />
                                                                        <label for="star4"
                                                                            title="Pretty good - 4 stars"></label>
                                                                        <input type="radio" id="star5"
                                                                            name="rating" value="5" />
                                                                        <label for="star5"
                                                                            title="Awesome - 5 stars"></label>
                                                                    </span> <span>Good</span>
                                                                </div>
                                                            </div>
                                                            <div class="inner-reviews">
                                                                <div class="comment-form-author form-group col-12">
                                                                    <label for="review-name">Name <span
                                                                            class="required">*</span></label>
                                                                    <input class="form-control" id="review-name"
                                                                        name="name" value="{{ old('name') }}"
                                                                        maxlength="255" required type="text"
                                                                        placeholder="Your name">
                                                                </div>
                                                                <div class="comment-form-email form-group col-12">
                                                                    <label for="review-email">Email <span
                                                                            class="required">*</span></label>
                                                                    <input class="form-control" id="review-email"
                                                                        name="email" value="{{ old('email') }}"
                                                                        maxlength="255" required type="email"
                                                                        placeholder="Email address">
                                                                </div>
                                                                <div class="comment-form-comment form-group col-12">
                                                                    <label for="comment">Your Review <span
                                                                            class="required">*</span></label>
                                                                    <textarea class="form-control" id="comment" placeholder="Message" name="review" cols="45" rows="8"
                                                                        aria-required="true" required=""></textarea>
                                                                </div>
                                                                <div class="comment-form-comment form-group col-12">
                                                                    <label for="review-image">Photo (optional)</label>
                                                                    <input class="form-control" id="review-image"
                                                                        name="image" type="file" accept="image/*">
                                                                </div>
                                                            </div>
                                                            <div class="form-submit">
                                                                <input name="submit" id="submit"
                                                                    class="btn btn-primary submit" value="Submit"
                                                                    type="submit">
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>                                           
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <section class="fw-review-section">
                            <div class="container">
                                <div class="fw-review-layout">
                                    <div class="fw-review-form-card">
                                        <h2>How was your purchase?</h2>
                                        <p>Your feedback helps us craft better furniture and a better experience for every
                                            home.</p>

                                        @if (session('success'))
                                            <p class="alert alert-success">{{ session('success') }}</p>
                                        @endif
                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <form action="{{ route('front-user.addReview') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <div class="fw-rating-picker" aria-label="Choose a rating">
                                                <input type="radio" id="fw-star-5" name="rating" value="5"
                                                    required {{ old('rating') == 5 ? 'checked' : '' }}>
                                                <label for="fw-star-5" data-rating="5" title="Excellent"></label>
                                                <input type="radio" id="fw-star-4" name="rating" value="4"
                                                    {{ old('rating') == 4 ? 'checked' : '' }}>
                                                <label for="fw-star-4" data-rating="4" title="Very good"></label>
                                                <input type="radio" id="fw-star-3" name="rating" value="3"
                                                    {{ old('rating') == 3 ? 'checked' : '' }}>
                                                <label for="fw-star-3" data-rating="3" title="Good"></label>
                                                <input type="radio" id="fw-star-2" name="rating" value="2"
                                                    {{ old('rating') == 2 ? 'checked' : '' }}>
                                                <label for="fw-star-2" data-rating="2" title="Fair"></label>
                                                <input type="radio" id="fw-star-1" name="rating" value="1"
                                                    {{ old('rating') == 1 ? 'checked' : '' }}>
                                                <label for="fw-star-1" data-rating="1" title="Poor"></label>
                                            </div>

                                            <div class="fw-review-fields">
                                                <input type="text" name="name" value="{{ old('name') }}"
                                                    maxlength="255" placeholder="Your name" required>
                                                <input type="email" name="email" value="{{ old('email') }}"
                                                    maxlength="255" placeholder="Email address" required>
                                                <textarea name="review" placeholder="Tell us what you loved..." required>{{ old('review') }}</textarea>
                                            </div>
                                            <label class="fw-review-upload" for="fw-review-photos">
                                                <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
                                                <span>
                                                    <strong>Add a photo of your purchase (optional)</strong>
                                                    <small>Choose one image, up to 5 MB</small>
                                                </span>
                                            </label>
                                            <input class="fw-review-file-input" type="file" id="fw-review-photos"
                                                name="image" accept="image/*">
                                            <button type="submit" class="fw-review-submit">Submit your review</button>
                                        </form>
                                    </div>

                                    <div class="fw-review-slider-card">
                                        <div class="fw-review-slider-head">
                                            <div>
                                                <span class="fw-review-eyebrow">Customer stories</span>
                                                <h2>What our customers say</h2>
                                            </div>
                                            <div class="fw-review-slider-actions">
                                                <div class="fw-review-score">
                                                    <strong>{{ number_format($averageRating, 1) }}</strong>
                                                    <div>
                                                        <span>{{ str_repeat('★', (int) round($averageRating)) }}{{ str_repeat('☆', 5 - (int) round($averageRating)) }}</span>
                                                        <small>Based on {{ $reviewCount }}
                                                            {{ \Illuminate\Support\Str::plural('review', $reviewCount) }}</small>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="fw-review-carousel">
                                            <div class="fw-review-nav-group">
                                                <button type="button" class="fw-review-nav fw-review-prev"
                                                    aria-label="Previous customer reviews">
                                                    <span class="material-symbols-outlined">chevron_left</span>
                                                </button>
                                                <button type="button" class="fw-review-nav fw-review-next"
                                                    aria-label="Next customer reviews">
                                                    <span class="material-symbols-outlined">chevron_right</span>
                                                </button>
                                            </div>
                                            <div class="fw-review-track">
                                                @forelse ($activeReviews as $review)
                                                    @php
                                                        $reviewImages = json_decode($review->image ?? '[]', true) ?: [];
                                                    @endphp
                                                    <div class="fw-review-card">
                                                        @if (!empty($reviewImages))
                                                            <div class="fw-review-image">
                                                                <img src="{{ config('constant.REVIEW_IMAGE_URL') . $reviewImages[0] }}"
                                                                    alt="Customer review photo">
                                                            </div>
                                                            @else
                                                             <div class="fw-review-image">
                                                            <img src="{{ asset('uploads/products/' . $firstImage) }}"
                                        alt="{{ $product->name ?? '' }}" /></div>
                                                        @endif
                                                        <div class="fw-review-card-content">
                                                            <div class="fw-review-card-top">
                                                                <div class="fw-review-person">
                                                                    <span
                                                                        class="fw-review-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($review->name ?? 'C', 0, 1)) }}</span>
                                                                    <strong>{{ $review->name ?? 'Customer' }}</strong>
                                                                </div>
                                                            </div>
                                                            <p>{{ $review->review }}</p>
                                                            <div class="fw-review-card-footer">
                                                                <span
                                                                    class="fw-review-verified">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}
                                                                    &nbsp; {{ $review->rating }} / 5</span>
                                                            </div>
                                                            <div class="fw-review-product">
                                                                <div>
                                                                    <strong>{{ $product->name }}</strong>
                                                                    <small>{{ optional($review->created_at)->format('d M Y') }}</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <p class="fw-review-empty">No reviews yet. Be the first to
                                                        share your experience.</p>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!------ Related Products ------>
                        <section class="fw_product_section product_related_inner pt-60">
                            <div class="container">

                                <div class="fw_section_head">
                                    <h2>Related Products</h2>
                                    <div class="fw_refresh_arrows">
                                        <button class="fw_prev_05">
                                            <span class="material-symbols-outlined">arrow_back</span>
                                        </button>

                                        <button class="fw_next_05">
                                            <span class="material-symbols-outlined">arrow_forward</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="best_seller">
                                    <!-- Product -->
                                    @foreach ($best_seller_products as $bestseller)
                                        <div class="product-card">
                                            <div class="product-image">
                                                <img src="{{ $bestseller->images['first'] }}" class="default"
                                                    alt="">
                                                <img src="{{ $bestseller->images['second'] }}" class="hover"
                                                    alt="">

                                            </div>
                                            <div class="hover-panel">
                                                <div class="hover-content">
                                                    <h3>
                                                        {{ $bestseller->name }}
                                                    </h3>
                                                    <div class="price-wrap">
                                                        <span class="price">₹{{ $bestseller->selling_price }}</span>
                                                        <span class="old-price">₹{{ $bestseller->buying_price }}</span>
                                                    </div>
                                                    <div class="product-actions">
                                                        <a href="{{ env('WEBSITE_URL') . 'product/product/' . productSlug($bestseller->name) . '.html/' . $bestseller->sku }}"
                                                            class="action-btn add_to_cart_btn">
                                                            Buy now
                                                        </a>

                                                        <button class="wishlist-btn">
                                                            <span class="material-symbols-outlined">favorite</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
    </section>
    
      <style>
       
 
        .fw-review-section {
            padding: 72px 0;
            background: #f5f9f6;
        }
 
        .fw-review-layout {
            display: grid;
            grid-template-columns: minmax(280px, 0.78fr) minmax(0, 1.22fr);
            gap: 30px;
            align-items: stretch;
        }
 
        .fw-review-form-card,
        .fw-review-slider-card {
            border: 1px solid #dfe8e6;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 18px 45px rgba(8, 45, 90, 0.07);
        }
 
        .fw-review-form-card {
            padding: 34px;
        }
 
        .fw-review-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            color: #2f8f80;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }
 
        .fw-review-eyebrow::before {
            content: "";
            width: 28px;
            height: 2px;
            background: #2f8f80;
        }
 
        .fw-review-form-card h2,
        .fw-review-slider-head h2 {
            margin: 0;
            color: #082d5a;
            font-family: inherit;
            font-weight: 800;
            line-height: 1.18;
        }
 
        .fw-review-form-card h2 {
            font-size: 30px;
        }
 
        .fw-review-form-card > p {
            margin: 1px 0 4px;
            color: #667b78;
            line-height: 1.7;
        }
 
        .fw-rating-picker {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 7px;
            margin-bottom: 22px;
        }
 
        .fw-rating-picker input {
            position: absolute;
            opacity: 0;
        }
 
        .fw-rating-picker label {
            cursor: pointer;
            color: #d8d1c8;
            font-size: 31px;
            line-height: 1;
            transition: color 180ms ease, transform 180ms ease;
        }
 
        .fw-rating-picker label::before {
            content: "\2605";
        }
 
        .fw-rating-picker label:hover,
        .fw-rating-picker label:hover ~ label,
        .fw-rating-picker label.fw-rating-active {
            color: #2f8f80;
            transform: translateY(-2px);
        }
 
        .fw-review-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
 
        .fw-review-fields textarea,
        .fw-review-fields input {
            width: 100%;
            border: 1px solid #dfe8e6;
            border-radius: 10px;
            background: #f3f7f64a;
            color: #082d5a;
            font: inherit;
            outline: none;
            transition: border-color 180ms ease, box-shadow 180ms ease;
        }
 
        .fw-review-fields textarea {
            grid-column: 1 / -1;
            min-height: 72px;
            resize: vertical;
            padding: 14px 15px;
        }
 
        .fw-review-fields input {
            height: 48px;
            padding: 0 15px;
        }
 
        .fw-review-fields textarea:focus,
        .fw-review-fields input:focus {
            border-color: #2f8f80;
            box-shadow: 0 0 0 3px rgba(47, 143, 128, 0.11);
        }
 
        .fw-review-upload {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 12px;
            padding: 14px 16px;
            border: 1px dashed #287f73;
            border-radius: 10px;
            background: #f3f7f6;;
            color: #287f73;
            cursor: pointer;
            transition: border-color 180ms ease, background 180ms ease;
        }
 
        .fw-review-upload:hover {
            border-color: #2f8f80;
            background: #e8f2ef;
        }
 
        .fw-review-upload i {
            font-size: 20px;
        }
 
        .fw-review-upload strong,
        .fw-review-upload small {
            display: block;
        }
 
        .fw-review-upload strong {
            font-size: 13px;
        }
 
        .fw-review-upload small {
            margin-top: 3px;
            color: #667b78;
            font-size: 11px;
        }
 
        .fw-review-file-input {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }
 
        .fw-review-photo-preview {
            display: flex;
            gap: 8px;
            margin-top: 10px;
            overflow-x: auto;
        }
 
        .fw-review-photo-preview img {
            width: 56px;
            height: 56px;
            flex: 0 0 56px;
            border: 1px solid #dfe8e6;
            border-radius: 8px;
            object-fit: cover;
        }
 
        .fw-review-submit {
            width: 100%;
            height: 52px;
            margin-top: 14px;
            border: 0;
            border-radius: 10px;
            background: #287f73;
            color: #fff;
            font-weight: 800;
            cursor: pointer;
            transition: background 180ms ease, transform 180ms ease, box-shadow 180ms ease;
        }
 
        .fw-review-submit:hover {
            background: #1f6e63;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(40, 127, 115, 0.20);
        }
 
        .fw-review-slider-card {
            min-width: 0;
            padding: 30px 34px 24px;
            overflow: hidden;
        }
 
        .fw-review-slider-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 22px;
        }
 
        .fw-review-slider-head h2 {
            font-size: 26px;
        }
 
        .fw-review-score {
            display: flex;
            align-items: center;
            gap: 10px;
        }
 
        .fw-review-score strong {
            color: #287f73;
            font-size: 32px;
            line-height: 1;
        }
 
        .fw-review-score span {
            display: block;
            color: #2f8f80;
            letter-spacing: 1px;
            font-size: 13px;
        }
 
        .fw-review-score small {
            display: block;
            margin-top: 4px;
            color: #667b78;
            font-size: 11px;
        }
 
        .fw-review-track {
            margin: 0 -8px;
        }
 
        .fw-review-carousel {
            position: relative;
        }
.fw-review-nav.fw-review-prev{margin-left: -13px;}
.fw-review-nav.fw-review-next{margin-right: -13px;}
        .fw-review-nav {    
            display: grid;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            place-items: center;
            background: #287f73;
            color: #fff;
            cursor: pointer;
            transition: background 180ms ease, box-shadow 180ms ease;
        }
 
        .fw-review-nav:hover {
            background: #1f6e63;
            box-shadow: 0 5px 14px rgba(8, 45, 90, 0.18);
        }
 
        .fw-review-nav .material-symbols-outlined {
            font-size: 20px;
        }
 
        .fw-review-slider-actions,
        .fw-review-nav-group {
            display: flex;
            align-items: center;
        }
 
        .fw-review-slider-actions {
            gap: 16px;
        }
 
       .fw-review-nav-group {
        display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    position: absolute;
    top: 50%;
    left: 0;
    z-index: 1;
}
 
        .fw-review-card {
            margin: 8px;
            padding: 12px;
            border: 1px solid #dfe8e6;
            border-radius: 16px;
            background: #fff;
            cursor: default;
            overflow: hidden;
            display: flex !important;
            align-items: stretch;
            gap: 14px;
            min-height: 250px;
            transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
        }
 
        .fw-review-card:hover {
            transform: translateY(-4px);
            border-color: rgba(47, 143, 128, 0.55);
            box-shadow: 0 14px 28px rgba(8, 45, 90, 0.10);
        }
 
        .fw-review-image {
            position: relative;
            flex: 0 0 42% !important;
            width: 42% !important;
            min-height: 226px;
            border-radius: 11px;
            background: #f3f7f6;;
            overflow: hidden;
        }
 
        .fw-review-image img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            transition: transform 250ms ease;
        }
 
        .fw-review-card:hover .fw-review-image img {
            transform: scale(1.035);
        }
 
        .fw-review-image-count {
            display: none;
        }
 
        .fw-review-product {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #dfe8e6;
        }
 
        .fw-review-product img {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border: 1px solid #edf0ef;
            border-radius: 7px;
            object-fit: cover;
        }
 
        .fw-review-product > div {
            min-width: 0;
            flex: 1 1 auto;
        }
 
        .fw-review-product strong {
            display: block;
            min-width: 0;
            flex: 1 1 auto;
            color: #082d5a;
            font-size: 10.5px;
            line-height: 1.35;
            white-space: normal;
            overflow-wrap: anywhere;
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }
 
        .fw-review-product small {
            display: block;
            margin-top: 4px;
            color: #287f73;
            font-size: 10.5px;
        }
 
        .fw-review-card-content {
            flex: 1 1 0;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 10px 4px 10px 0;
        }
 
        .fw-review-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }
 
        .fw-review-person {
            display: flex;
            align-items: center;
            gap: 0;
        }
 
        .fw-review-avatar {
            display: none;
        }
 
        .fw-review-person strong {
            display: block;
            color: #082d5a;
            font-size: 14px;
        }
 
        .fw-review-person small {
            display: none;
        }
 
        .fw-review-stars {
            display: none;
        }
 
        .fw-review-card p {
            display: -webkit-box;
            min-height: 60px;
            margin: 0;
            color: #30363a;
            font-size: 11.5px;
            line-height: 1.45;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 4;
        }
 
        .fw-review-card-footer {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
            padding: 0;
            border: 0;
            color: #30363a;
            font-size: 10.5px;
        }
 
        .fw-review-verified {
            color: #5f7c52;
            font-weight: 700;
        }
 
        .fw-review-track .slick-dots {
            bottom: -28px;
        }
 
        .fw-review-track .slick-dots li {
            width: 18px;
            margin: 0 2px;
        }
 
        .fw-review-track .slick-dots li button {
            width: 18px;
            height: 3px;
            padding: 0;
        }
 
        .fw-review-track .slick-dots li button::before {
            width: 18px;
            height: 3px;
            border-radius: 999px;
            background: #d8d1c8;
            color: transparent;
            content: "";
        }
 
        .fw-review-track .slick-dots li.slick-active button::before {
            background: #2f8f80;
        }
 
        @media (max-width: 991px) {
            .fw-review-layout {
                grid-template-columns: 1fr;
            }
 
            .fw-review-section {
                padding: 50px 0;
            }
        }
 
        @media (max-width: 575px) {
            .fw-review-section {
                padding: 38px 0;
            }
 
            .fw-review-card {
                gap: 10px;
                min-height: 220px;
            }
 
            .fw-review-form-card,
            .fw-review-slider-card {
                border-radius: 16px;
            }
 
            .fw-review-form-card {
                padding: 24px 18px;
            }
 
            .fw-review-slider-card {
                padding: 24px 18px 30px;
            }
 
            .fw-review-carousel {
                padding: 0;
            }
 
            .fw-review-slider-head {
                align-items: flex-start;
                gap: 12px;
            }
 
            .fw-review-form-card h2 {
                font-size: 24px;
            }
 
            .fw-review-slider-head h2 {
                font-size: 21px;
            }
 
            .fw-review-fields {
                grid-template-columns: 1fr;
            }
 
            .fw-review-fields textarea {
                grid-column: auto;
            }
 
            .fw-review-score strong {
                font-size: 26px;
            }
 
            .fw-review-image {
                flex-basis: 40% !important;
                width: 40% !important;
                min-height: 196px;
            }
 
        }
        </style>
         <style>
                                                .offer-box { margin: 18px 0; padding: 14px; border: 1px solid #dfe8e6; border-radius: 12px; background: #f5f9f6; }
                                                .offer-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
                                                .offer-head h5 { margin: 0; font-size: 15px; font-weight: 700; color: #082d5a; }
                                                .offer-nav { display: flex; gap: 6px; }
                                                .offer-nav button { width: 26px; height: 26px; border: 1px solid #cfdcd9; border-radius: 50%; background: #fff; color: #082d5a; cursor: pointer; font-size: 15px; line-height: 1; }
                                                .offer-slider { overflow: hidden; }
                                                .offer-track { display: flex; gap: 10px; }
                                                .offer-card { flex: 0 0 220px; padding: 12px; border: 1px dashed #2f8f80; border-radius: 10px; background: #fff; }
                                                .offer-card h6 { margin: 0 0 4px; font-size: 13px; font-weight: 700; color: #1f583a; }
                                                .offer-card p { margin: 0 0 10px; font-size: 12px; color: #556; line-height: 1.4; }
                                                .offer-code { display: flex; justify-content: space-between; align-items: center; padding: 5px 8px; border-radius: 6px; background: #eef6f3; }
                                                .offer-code span { font-size: 12px; font-weight: 700; color: #082d5a; letter-spacing: 0.5px; user-select: all; }
                                                .offer-code button { border: 0; border-radius: 4px; padding: 3px 8px; background: #2f8f80; color: #fff; font-size: 11px; font-weight: 600; cursor: pointer; }
                                            </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script>
        $(document).ready(function() {
            const allImages = @json($product->product_main_images);
            $(document).on('click', '.product-main-slider .product-slide img', function() {
                const clickedSlide = $(this).closest('.product-slide');
                const variantId = clickedSlide.attr('data-variant-id');
                console.log('Clicked Variant ID:', variantId);
                if (!variantId) {
                    console.log('Variant ID not found');
                    return;
                }

                openVariantPopupGallery(variantId);
            });

            function openVariantPopupGallery(variantId) {
                const popupMain = $('.popup-main-slider');
                const popupThumb = $('.popup-thumb-slider');

                if (popupMain.hasClass('slick-initialized')) {
                    popupMain.slick('unslick');
                }

                if (popupThumb.hasClass('slick-initialized')) {
                    popupThumb.slick('unslick');
                }
                const variantImages = allImages
                    .filter(function(image) {
                        return String(image.variant_id) === String(variantId);
                    })
                    .sort(function(a, b) {
                        return Number(b.is_front) - Number(a.is_front);
                    });

                console.log('Popup Variant Images:', variantImages);
                if (!variantImages.length) {
                    console.log('No images found for variant:', variantId);
                    return;
                }

                let mainHtml = '';
                let thumbHtml = '';

                variantImages.forEach(function(image, index) {

                    const imageUrl =
                        "{{ asset('uploads/products') }}/" + image.graphic;

                    mainHtml += `
                            <div class="popup-slide"
                                data-variant-id="${image.variant_id}"
                                data-is-front="${image.is_front}">

                                <img src="${imageUrl}" alt="Product Image">
                            </div>
                        `;

                    thumbHtml += `
                            <div class="popup-thumb"
                                data-variant-id="${image.variant_id}"
                                data-is-front="${image.is_front}">

                                <img src="${imageUrl}" alt="Product Thumbnail">
                            </div>
                        `;
                });

                popupMain.html(mainHtml);
                popupThumb.html(thumbHtml);

                $('.gallery-popup').addClass('active');

                popupMain.slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: true,
                    infinite: false,
                    fade: true,
                    asNavFor: '.popup-thumb-slider'
                });

                popupThumb.slick({
                    slidesToShow: 5,
                    slidesToScroll: 1,
                    arrows: true,
                    infinite: false,
                    focusOnSelect: true,
                    asNavFor: '.popup-main-slider',

                    responsive: [{
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 4
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 3
                            }
                        }
                    ]
                });
                popupMain.slick('slickGoTo', 0, true);
                popupThumb.slick('slickGoTo', 0, true);
            }

            $(document).on('click', '.gallery-close', function() {
                $('.gallery-popup').removeClass('active');
            });

        });

        function updateVariantImages(variantId) {
            console.log('Active Variant ID:', variantId);
            const mainSlider = $('.product-main-slider');
            const thumbSlider = $('.product-thumb-slider');
            if (mainSlider.hasClass('slick-initialized')) {
                mainSlider.slick('unslick');
            }

            if (thumbSlider.hasClass('slick-initialized')) {
                thumbSlider.slick('unslick');
            }

            const allImages = @json($product->product_main_images);

            const variantImages = allImages
                .filter(function(image) {
                    return String(image.variant_id) === String(variantId);
                })
                .sort(function(a, b) {
                    return Number(b.is_front) - Number(a.is_front);
                });

            console.log('Active Variant Images:', variantImages);
            let slideRow = '';
            let thumbnailRow = '';

            variantImages.forEach(function(image, index) {
                const imageUrl =
                    "{{ asset('uploads/products') }}/" + image.graphic;

                slideRow += `
                        <div
                            class="product-slide"
                            data-variant-id="${image.variant_id}"
                            data-is-front="${image.is_front}"
                        >
                            <img src="${imageUrl}" alt="">
                        </div>
                    `;

                thumbnailRow += `
                        <div
                            class="thumb"
                            data-variant-id="${image.variant_id}"
                            data-is-front="${image.is_front}"
                        >
                            <img src="${imageUrl}" alt="${index}">
                        </div>
                    `;
            });

            mainSlider.html(slideRow);
            thumbSlider.html(thumbnailRow);

            initProductSliders();
            if (mainSlider.hasClass('slick-initialized')) {
                mainSlider.slick('slickGoTo', 0, true);
            }
            if (thumbSlider.hasClass('slick-initialized')) {
                thumbSlider.slick('slickGoTo', 0, true);
            }
        }

        function initProductSliders() {

            $('.product-main-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: true,
                fade: true,
                infinite: false,
                asNavFor: '.product-thumb-slider'
            });

            $('.product-thumb-slider').slick({
                slidesToShow: 5,
                slidesToScroll: 1,
                arrows: false,
                infinite: false,
                focusOnSelect: true,
                asNavFor: '.product-main-slider',

                responsive: [{
                        breakpoint: 991,
                        settings: {
                            slidesToShow: 3
                        }
                    },
                    {
                        breakpoint: 767,
                        settings: {
                            slidesToShow: 3
                        }
                    }
                ]
            });
        }

        function initPopupProductSliders() {

            $('.popup-main-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: true,
                infinite: false,
                fade: true,
                asNavFor: '.popup-thumb-slider'
            });

            $('.popup-thumb-slider').slick({
                slidesToShow: 5,
                slidesToScroll: 1,
                arrows: true,
                infinite: false,
                focusOnSelect: true,
                asNavFor: '.popup-main-slider',
                responsive: [{
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 4
                        }
                    },

                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 3
                        }
                    }
                ]
            });
        }
    </script>
    <script>
        // Quantity Button plus minus		 
        $(".qty-btn").off('click.changeQuantity').on('click.changeQuantity', function(e) {
            console.log('Quantity button clicked');
            e.preventDefault();
            e.stopPropagation();
            let oldValue = $('.qty').val(),
                newVal = 1;
            let totalinvent = $('.qty').attr('maxlength');
            if ($(this).hasClass('inc')) {
                if (parseInt(oldValue) < parseInt(totalinvent)) {
                    newVal = parseInt(oldValue) + 1;
                }
            } else if (oldValue > 1) {
                newVal = parseInt(oldValue) - 1;
            }

            $(".qty").val(newVal);

        });

        /*
        $(document).on('click', '.qty-btn', function () {
            console.log('Quantity button clicked----------');
            const input = $(this).siblings('.qty');
            let qty = parseInt(input.val()) || 1;
            const maxQty = parseInt(input.attr('max')) || 1;
            if ($(this).hasClass('inc')) {
                if (qty < maxQty) {
                    qty++;
                    input.val(qty);
                } else {
                    input.val(maxQty);
                    console.log('Maximum available quantity is ' + maxQty);
                }

            } else if ($(this).hasClass('dec')) {
                if (qty > 1) {
                    qty--;
                    input.val(qty);
                }
            }
        });
        */

        $(document).on('input', '.qty', function() {
            let qty = parseInt($(this).val()) || 1;
            const maxQty = parseInt($(this).attr('max')) || 1;
            if (qty < 1) {
                qty = 1;
            }
            if (qty > maxQty) {
                qty = maxQty;
            }
            $(this).val(qty);
        });

        $(document).ready(function() {
            let activeVariant = $('[data-vid].active').first();
            if (activeVariant.length) {
                let variantId = activeVariant.attr('data-vid');
                console.log('INITIAL VARIANT ID:', variantId);
                updateVariantImages(variantId);
            } else {
                console.log('No active variant found');
                initProductSliders();
            }
            initPopupProductSliders();
            $('.product-main-slider').on('click', '.product-slide', function() {

                let index = $('.product-main-slider')
                    .slick('slickCurrentSlide');
                $('.gallery-popup').addClass('active');
                $('body').css('overflow', 'hidden');
                $('.popup-main-slider').slick('setPosition');
                $('.popup-thumb-slider').slick('setPosition');

                $('.popup-main-slider')
                    .slick('slickGoTo', index, true);

                $('.popup-thumb-slider')
                    .slick('slickGoTo', index, true);
                resetZoom();
            });

            $('.gallery-close').on('click', function() {
                closeGallery();
            });
            $('.gallery-popup').on('click', function(e) {
                if ($(e.target).hasClass('gallery-popup')) {
                    closeGallery();
                }
            });
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeGallery();
                }
            });

            function closeGallery() {
                $('.gallery-popup').removeClass('active');
                $('body').css('overflow', '');
                resetZoom();
            }

            let zoomLevel = 1;
            $('.zoom-plus').on('click', function() {
                zoomLevel += 0.25;
                if (zoomLevel > 3) {
                    zoomLevel = 3;
                }
                updateZoom();
            });

            $('.zoom-minus').on('click', function() {
                zoomLevel -= 0.25;
                if (zoomLevel < 1) {
                    zoomLevel = 1;
                }
                updateZoom();
            });

            function updateZoom() {
                $('.popup-main-slider .slick-current img')
                    .css(
                        'transform',
                        'scale(' + zoomLevel + ')'
                    );
            }


            function resetZoom() {
                zoomLevel = 1;
                $('.popup-main-slider img')
                    .css(
                        'transform',
                        'scale(1)'
                    );
            }

            $('.popup-main-slider').on(
                'beforeChange',
                function() {
                    resetZoom();
                }
            );
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.product-tab-btn').on('click', function() {
                var tabId = $(this).data('tab');
                $('.product-tab-btn').removeClass('active');
                $(this).addClass('active');
                $('.product-tab-content').removeClass('active');
                $('#' + tabId).addClass('active');
            });
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/2.2.0/anime.min.js"></script>
    <script>
        anime({
            targets: '.facebook-svg',

            rotateX: [{
                    value: 0 + 'deg',
                    duration: 500
                },
                {
                    value: 360 + 'deg',
                    duration: 2500,
                    delay: 500
                },
            ]
        });
        anime({
            targets: '.instagram-svg',

            rotateX: [{
                    value: 0 + 'deg',
                    duration: 500
                },
                {
                    value: 360 + 'deg',
                    duration: 2500,
                    delay: 1000
                },
            ]
        });
        anime({
            targets: '.twitter-svg',

            rotateX: [{
                    value: 0 + 'deg',
                    duration: 500
                },
                {
                    value: 360 + 'deg',
                    duration: 2500,
                    delay: 1500
                },
            ]
        });
        anime({
            targets: '.youTube-svg',

            rotateX: [{
                    value: 0 + 'deg',
                    duration: 500
                },
                {
                    value: 360 + 'deg',
                    duration: 2500,
                    delay: 1000
                },
            ]
        });
        anime({
            targets: '.pinterest-svg',

            rotateX: [{
                    value: 0 + 'deg',
                    duration: 500
                },
                {
                    value: 360 + 'deg',
                    duration: 2500,
                    delay: 1500
                },
            ]
        });
        anime({
            targets: '.codepen-svg',

            rotateX: [{
                    value: 0 + 'deg',
                    duration: 500
                },
                {
                    value: 360 + 'deg',
                    duration: 2500,
                    delay: 2000
                },
            ]
        });

        let fblogoCircle = document.querySelector('.fb-logoCircle');
        let fbRing = document.querySelector('.fb-ring');
        let facebook = document.querySelector('.facebook-svg');

        facebook.addEventListener('mouseenter', function() {
            anime({
                targets: fblogoCircle,
                scale: [{
                        value: 1.1,
                        duration: 150
                    },
                    {
                        value: .65,
                        duration: 300
                    },
                    {
                        value: 1,
                        duration: 500
                    }
                ],
            });
        });

        facebook.addEventListener('mouseenter', function() {
            anime({
                targets: fbRing,
                scale: [{
                        value: 1,
                        duration: 100
                    },
                    {
                        value: .85,
                        duration: 250
                    },
                    {
                        value: 1,
                        duration: 600
                    }
                ],
            });
        });

        let instaLogoCircle = document.querySelector('.ig-logoCircle');
        let igRing = document.querySelector('.ig-ring');
        let insta = document.querySelector('.instagram-svg');

        insta.addEventListener('mouseenter', function() {
            anime({
                targets: instaLogoCircle,
                scale: [{
                        value: 1.1,
                        duration: 150
                    },
                    {
                        value: .80,
                        duration: 300
                    },
                    {
                        value: 1,
                        duration: 500
                    }
                ],
            });
        });

        insta.addEventListener('mouseenter', function() {
            anime({
                targets: igRing,
                scale: [{
                        value: 1,
                        duration: 100
                    },
                    {
                        value: .85,
                        duration: 250
                    },
                    {
                        value: 1,
                        duration: 600
                    }
                ],
            });
        });

        let twitterLogoCircle = document.querySelector('.tw-logoCircle');
        let twRing = document.querySelector('.tw-ring');
        let twitter = document.querySelector('.twitter-svg');

        twitter.addEventListener('mouseenter', function() {
            anime({
                targets: twitterLogoCircle,
                scale: [{
                        value: 1.1,
                        duration: 150
                    },
                    {
                        value: .65,
                        duration: 300
                    },
                    {
                        value: 1,
                        duration: 500
                    }
                ],
            });
        });

        twitter.addEventListener('mouseenter', function() {
            anime({
                targets: twRing,
                scale: [{
                        value: 1,
                        duration: 100
                    },
                    {
                        value: .85,
                        duration: 250
                    },
                    {
                        value: 1,
                        duration: 600
                    }
                ],
            });
        });

        let youTubeLogoCircle = document.querySelector('.yt-logoCircle');
        let ytRing = document.querySelector('.yt-ring');
        let tube = document.querySelector('.youTube-svg');

        tube.addEventListener('mouseenter', function() {
            anime({
                targets: youTubeLogoCircle,
                scale: [{
                        value: 1.1,
                        duration: 150
                    },
                    {
                        value: .75,
                        duration: 300
                    },
                    {
                        value: 1,
                        duration: 500
                    }
                ],
            });
        });

        tube.addEventListener('mouseenter', function() {
            anime({
                targets: ytRing,
                scale: [{
                        value: 1,
                        duration: 100
                    },
                    {
                        value: .85,
                        duration: 250
                    },
                    {
                        value: 1,
                        duration: 600
                    }
                ],
            });
        });

        let pinterestLogoCircle = document.querySelector('.pt-logoCircle');
        let ptRing = document.querySelector('.pt-ring');
        let pinterest = document.querySelector('.pinterest-svg');

        pinterest.addEventListener('mouseenter', function() {
            anime({
                targets: pinterestLogoCircle,
                scale: [{
                        value: 1.1,
                        duration: 150
                    },
                    {
                        value: .75,
                        duration: 300
                    },
                    {
                        value: 1,
                        duration: 500
                    }
                ],
            });
        });

        pinterest.addEventListener('mouseenter', function() {
            anime({
                targets: ptRing,
                scale: [{
                        value: 1,
                        duration: 100
                    },
                    {
                        value: .85,
                        duration: 250
                    },
                    {
                        value: 1,
                        duration: 600
                    }
                ],
            });
        });

        let codepenLogoCircle = document.querySelector('.cp-logoCircle');
        let ring = document.querySelector('.cp-ring');
        let pen = document.querySelector('.codepen-svg');

        pen.addEventListener('mouseenter', function() {
            anime({
                targets: codepenLogoCircle,
                scale: [{
                        value: 1.1,
                        duration: 150
                    },
                    {
                        value: .75,
                        duration: 300
                    },
                    {
                        value: 1,
                        duration: 500
                    }
                ],
            });
        });

        pen.addEventListener('mouseenter', function() {
            anime({
                targets: ring,
                scale: [{
                        value: 1,
                        duration: 100
                    },
                    {
                        value: .85,
                        duration: 250
                    },
                    {
                        value: 1,
                        duration: 600
                    }
                ],
            });
        });
    </script>

@endsection
@push('scripts')
    @if ($activeVarientId)
        <script>
            const productVariantSpecification = @json($productVariantSpecification);
            const productDefaultSpecification = @json($product->content_1 ?? '');

            $(document).ready(function() {

                const activeVariant = document.querySelector(
                    '[data-vid="{{ $activeVarientId }}"]'
                );

                if (activeVariant) {
                    updateVariantSpecification(activeVariant);
                }
            });

            function updateVariantSpecification(element) {

                const variantValueId = $(element).data('vid');

                const specification = productVariantSpecification.find(
                    item => String(item.variant_value_id) === String(variantValueId)
                );

                // Default product specification
                let content = productDefaultSpecification || '';

                if (specification) {

                    const contentKey = 'content_' + variantValueId;
                    const variantContent = specification[contentKey] ?? '';

                    // Variant specification ko priority
                    if (
                        variantContent &&
                        String(variantContent)
                        .replace(/<[^>]*>/g, '')
                        .trim() !== ''
                    ) {
                        content = variantContent;
                    }
                }

                // Check final content
                const hasContent =
                    content &&
                    String(content)
                    .replace(/<[^>]*>/g, '')
                    .trim() !== '';

                if (hasContent) {

                    $('#productSpecificationContent').html(content);
                    $('#productSpecificationBox').show();

                } else {

                    $('#productSpecificationContent').html('');
                    $('#productSpecificationBox').hide();

                }
            }
        </script>
    @endif

    <script>
        $(document).on('click', '#buy_now_auto_add_to_cart', async function() {

            const button = $(this);

            if (button.prop('disabled')) {
                return;
            }

            button.prop('disabled', true);

            try {

                const selectedVariants = getSelectedVariants([], false);

                const response = await fetch("{{ route('front-product.buyNow') }}", {
                    method: "POST",
                    credentials: "same-origin",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        product_id: button.data("id"),
                        quantity: parseInt($("#quantity").val(), 10) || 1,
                        selected_variants: selectedVariants
                    })
                });

                const result = await response.json();

                if (!response.ok) {
                    showFlashMessage(result.message || "Unable to start checkout.");
                    return;
                }

                window.location.assign(result.redirect_url);

            } catch (error) {

                console.error('Buy Now Error:', error);

                showFlashMessage("Something went wrong. Please try again.");

            } finally {

                button.prop('disabled', false);

            }
        });
    </script>
    <script>
        $(document).ready(function() {
            restoreOldCartItems();
        });

        function restoreOldCartItems() {
            const oldCartItems = localStorage.getItem('oldCartItems');
            const isBuyNow = localStorage.getItem('isBuyNow');
            if (isBuyNow === '1' && oldCartItems) {
                let oldItems = JSON.parse(oldCartItems) || [];
                let currentItems = JSON.parse(
                    localStorage.getItem('cartItems') || '[]'
                )
                let mergedItems = [...oldItems, ...currentItems];

                localStorage.setItem(
                    'cartItems',
                    JSON.stringify(mergedItems)
                );
                localStorage.removeItem('oldCartItems');
                localStorage.setItem('isBuyNow', '0');
                console.log('Old Cart:', oldItems);
                console.log('Current Cart:', currentItems);
                console.log('Merged Cart:', mergedItems);
            }
        }
        $(document).on('click', '.search-category', function() {
            selectVariant($(this));
        });

        function checkVariantStock(el) {
            let productId = el.dataset.productid;
            let variantId = el.dataset.id;
            let variantValueId = el.dataset.vid;

            $.ajax({
                url: "{{ route('variant.stock.check') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    product_id: productId,
                    variant_id: variantId,
                    variant_value_id: variantValueId
                },
                success: function(res) {

                    let productOut = $('#variantOutOfStock').data('product-out');

                    // If whole product is out, never hide it
                    if (productOut == 1) {
                        $('#variantOutOfStock').removeClass('d-none');
                        $('.add-to-cart').addClass('disabled-action');
                        return;
                    }

                    // Variant-level logic only
                    $('.s-variant').removeClass('out-of-stock');

                    if (res.out_of_stock) {
                        $(el).addClass('out-of-stock');

                        $('#variantOutOfStock').removeClass('d-none');
                        $('.add-to-cart').addClass('disabled-action');
                    } else {
                        $('#variantOutOfStock').addClass('d-none');
                        $('.add-to-cart').removeClass('disabled-action');
                    }
                }

            });
        }
    </script>
    <script>
        $(document).ready(function() {
            // $('.out-of-stock-message').hide();
            // $('.product-quantity').hide();
        });
        
        
        
        $(document).ready(function () {
           if ($('.fw-review-track').length) {
               $('.fw-review-track').slick({
                   slidesToShow: 2,
                   slidesToScroll: 1,
                   arrows: false,
                   dots: true,
                   autoplay: true,
                   autoplaySpeed: 4200,
                   pauseOnHover: true,
                   adaptiveHeight: true,
                   responsive: [
                       {
                           breakpoint: 992,
                           settings: {
                               slidesToShow: 2
                           }
                       },
                       {
                           breakpoint: 575,
                           settings: {
                               slidesToShow: 1
                           }
                       }
                   ]
               });
 
               $('.fw-review-prev').on('click', function () {
                   $('.fw-review-track').slick('slickPrev');
               });
 
               $('.fw-review-next').on('click', function () {
                   $('.fw-review-track').slick('slickNext');
               });
           }
 
           $('.fw-review-form-card').on('change', '.fw-rating-picker input', function () {
               var rating = parseInt($(this).val(), 10);
               $('.fw-rating-picker label').removeClass('fw-rating-active');
               $('.fw-rating-picker label').filter(function () {
                   return parseInt($(this).attr('data-rating'), 10) <= rating;
               }).addClass('fw-rating-active');
           });
 
           $('.fw-rating-picker').on('mouseenter', 'label', function () {
               var rating = parseInt($(this).attr('data-rating'), 10);
               $('.fw-rating-picker label').removeClass('fw-rating-active');
               $('.fw-rating-picker label').filter(function () {
                   return parseInt($(this).attr('data-rating'), 10) <= rating;
               }).addClass('fw-rating-active');
           }).on('mouseleave', function () {
               var checked = $('.fw-rating-picker input:checked');
               $('.fw-rating-picker label').removeClass('fw-rating-active');
               if (checked.length) {
                   var rating = parseInt(checked.val(), 10);
                   $('.fw-rating-picker label').filter(function () {
                       return parseInt($(this).attr('data-rating'), 10) <= rating;
                   }).addClass('fw-rating-active');
               }
           });
 
        });
   
   
   
   document.addEventListener('DOMContentLoaded', function () {
                                                    const track = document.querySelector('.offer-track');
                                                    const prev = document.querySelector('.offer-prev');
                                                    const next = document.querySelector('.offer-next');
                                                    if (!track || !prev || !next) return;
                                                    track.innerHTML += track.innerHTML;
                                                    let busy = false;
                                                    const slideNext = () => {
                                                        if (busy) return;
                                                        busy = true;
                                                        track.style.transition = 'transform 0.45s ease';
                                                        track.style.transform = 'translateX(-230px)';
                                                        setTimeout(() => {
                                                            track.style.transition = 'none';
                                                            track.appendChild(track.firstElementChild);
                                                            track.style.transform = 'translateX(0)';
                                                            busy = false;
                                                        }, 460);
                                                    };
                                                    prev.onclick = () => {
                                                        if (busy) return;
                                                        busy = true;
                                                        track.style.transition = 'none';
                                                        track.prepend(track.lastElementChild);
                                                        track.style.transform = 'translateX(-230px)';
                                                        track.offsetWidth;
                                                        track.style.transition = 'transform 0.45s ease';
                                                        track.style.transform = 'translateX(0)';
                                                        setTimeout(() => { busy = false; }, 460);
                                                    };
                                                    next.onclick = slideNext;
                                                    setInterval(slideNext, 2500);
                                                });



document.addEventListener('click', function(e) {

    const button = e.target.closest('.copy-coupon-btn');

    if (!button) return;

    const couponCode = button.dataset.code;

    navigator.clipboard.writeText(couponCode)
        .then(function() {
            button.innerText = 'Copied!';

            setTimeout(function() {
                button.innerText = 'Copy';
            }, 7000);
        })
        .catch(function() {
            alert('Unable to copy coupon code');
        });

});


    </script>

@endpush
