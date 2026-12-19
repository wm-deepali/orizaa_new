@extends('layouts.app')
@section('title', 'Product Detail | Orizaa in Style')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/detail/detail.css') }}">
  <style>
    .pin-result.ok { color: #2e7d32; }
    .pin-result.err { color: #c62828; }
    .pin-form button[disabled] { opacity: .6; pointer-events: none; }
  </style>
@endpush

@php
  $slides = $images->map(fn($i) => ['full' => asset('storage/' . $i->image), 'thumb' => asset('storage/' . ($i->thumb ?? $i->image))]);
  if ($slides->isEmpty())
    $slides = collect([['full' => $product->display_image, 'thumb' => $product->display_image]]);
  $badge = $product->toCard()['badge'];
  $text = fn($v) => $v->value ?? $v->name;
  $reviewTotal = (int) $product->approved_reviews_count;
  $reviewPhotos = $reviews->flatMap(fn($r) => $r->images);
  $photoUrl = fn($i) => asset('storage/' . ($i->image ?? $i->path));
  $reviewTabs = [
    1 => ['All', $reviews],
    2 => ['With Photos', $reviews->filter(fn($r) => $r->images->isNotEmpty())->values()],
    3 => ['5 Star', $reviews->where('rating', 5)->values()],
  ];
  $has = fn($t) => trim(str_replace("\xC2\xA0", ' ', html_entity_decode(strip_tags((string) $t)))) !== '';
  $details = $facts->concat($options)->sortBy('sort_order')
    ->map(fn($s) => [$s->attribute->name, $values[$s->attribute_id]->map($text)->join(', ')])->values();
  if ($product->collections->isNotEmpty()) $details->push(['Collection', $product->collections->pluck('name')->join(', ')]);
  if ($product->brand) $details->push(['Brand', $product->brand->name]);
  $chartOn = $options->first(fn($o) => Str::contains(Str::lower($o->attribute->name), 'size')) ?? $options->first();
@endphp

@section('content')

  <section class="detail-secA">
    <div class="container">

      <ul class="crumb">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="{{ route('products') }}">All Collections</a></li>
        @if ($product->category)
          <li><i class="fa-solid fa-chevron-right"></i></li>
          <li><a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a></li>
          @if ($product->subcategory)
            <li><i class="fa-solid fa-chevron-right"></i></li>
            <li><a
                href="{{ route('category.show', [$product->category->slug, 'sub' => $product->subcategory->slug]) }}">{{ $product->subcategory->name }}</a>
            </li>
          @endif
        @endif
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">{{ $product->name }}</li>
      </ul>


      <div class="detail-layout">

        <div class="detail-gallery">
          <div class="thumb-list">
            @foreach ($slides as $slide)
              <button type="button" class="{{ $loop->first ? 'active' : '' }}"
                aria-label="View image {{ $loop->iteration }}"><img src="{{ $slide['thumb'] }}" alt=""
                  loading="lazy" /></button>
            @endforeach
          </div>

          <div class="gallery-main">
            @if ($badge) <span class="gallery-tag">{{ $badge[2] }}</span> @endif
            <div class="swiper detailMain">
              <div class="swiper-wrapper">
                @foreach ($slides as $slide)
                  <div class="swiper-slide">
                    <a href="{{ $slide['full'] }}" class="gallery-img glightbox" data-gallery="product"><img
                        src="{{ $slide['full'] }}" alt="{{ $product->name }}" @if (!$loop->first) loading="lazy"
                        @endif /></a>
                  </div>
                @endforeach
              </div>
            </div>
            <button type="button" class="g-prev" aria-label="Previous image"><i
                class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="g-next" aria-label="Next image"><i
                class="fa-solid fa-chevron-right"></i></button>
            <span class="gallery-counter">01 / {{ str_pad($slides->count(), 2, '0', STR_PAD_LEFT) }}</span>
          </div>
        </div>

        <div class="detail-info">


          <span class="eyebrow">{{ $product->subcategory?->name ?? $product->category?->name }}</span>
          <h1>{{ $product->name }}</h1>

          <div class="info-rate">
            @if ($product->approved_reviews_count)
              <span class="rate-pill"><i class="fa-solid fa-star"></i> {{ number_format($product->avg_rating, 1) }}</span>
              <a href="#reviews" class="rate-count">{{ $product->approved_reviews_count }}
                {{ Str::plural('Review', $product->approved_reviews_count) }}</a>
            @endif
            <span class="info-sku">SKU: {{ $product->sku }}</span>
          </div>

          <div class="info-price">
            <span class="price-now">₹{{ number_format($product->price) }}</span>
            @if ($product->discount_percent)
              <span class="price-old">₹{{ number_format($product->mrp) }}</span>
              <span class="price-off">{{ $product->discount_percent }}% OFF</span>
            @endif
            <p class="price-tax">Inclusive of all taxes @if ($product->discount_percent) · You save
            ₹{{ number_format($product->mrp - $product->price) }} @endif</p>
          </div>

          <p class="info-desc">{{ strip_tags($product->short_description) }}</p>

          @if ($facts->isNotEmpty())
            <ul class="info-facts">
              @foreach ($facts as $fact)
                <li>
                  <small>{{ $fact->attribute->name }}</small><b>{{ $values[$fact->attribute_id]->map($text)->join(', ') }}</b>
                </li>
              @endforeach
            </ul>
          @endif



          @foreach ($options as $option)
            @php
              $attribute = $option->attribute;
              $list = $values[$option->attribute_id]->values();
              $kind = Str::lower(($attribute->type ?? $attribute->display_type ?? '') . ' ' . $attribute->name);
              $swatch = Str::contains($kind, ['swatch', 'color', 'colour']);
            @endphp
            <div class="opt-group">
              <div class="opt-head">
                <span>{{ $attribute->name }}</span><b class="opt-value">{{ $text($list->first()) }}</b>
                @if ($sizeChart && $chartOn?->attribute_id === $option->attribute_id)
                  <button type="button" class="size-guide" data-model=".size-pop"><i class="fa-solid fa-ruler"></i> Size
                    Chart</button>
                @endif
              </div>
              <div class="{{ $swatch ? 'opt-swatches' : 'opt-sizes' }}">
                @foreach ($list as $value)
                  <label class="{{ $swatch ? 'opt-swatch' : 'opt-size' }}" title="{{ $text($value) }}">
                    <input type="radio" name="attr[{{ $attribute->id }}]" value="{{ $value->id }}"
                      data-name="{{ $text($value) }}" @checked($loop->first) />
                    @if ($swatch)
                      <span style="--c: {{ $value->color_code ?? '#cccccc' }}"></span>
                    @else
                      <span>{{ $text($value) }}</span>
                    @endif
                  </label>
                @endforeach
              </div>
            </div>
          @endforeach

          @foreach ($product->addons as $addon)
            <div class="opt-group">
              <label class="opt-switch">
                <input type="checkbox" name="addons[]" value="{{ $addon->id }}" />
                <span class="os-text">{{ $addon->detail }}<small>{{ $addon->description }}</small></span>
                <strong>+ ₹{{ number_format($addon->price) }}</strong>
                <span class="os-track"></span>
              </label>
            </div>
          @endforeach

          <p class="info-stock"><i class="fa-solid fa-circle"></i>
            <b>{{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}</b>
            @if ($product->stock > 0 && $product->stock <= 5) <em>Only {{ $product->stock }} left</em> @endif
          </p>

          <div class="info-actions">
            <div class="act-top">
              <div class="qty-box">
                <button type="button" class="qty-minus" aria-label="Decrease quantity"><i
                    class="fa-solid fa-minus"></i></button>
                <input type="text" class="qty-input" value="1" readonly aria-label="Quantity" />
                <button type="button" class="qty-plus" aria-label="Increase quantity"><i
                    class="fa-solid fa-plus"></i></button>
              </div>
            </div>

            <div class="act-row">
              <button type="button" data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-qty="{{ max(1, (int) $product->min_qty) }}" data-toast-title="Added to Cart" data-toast-text="{{ $product->name }} has been added to your cart."
                data-toast-type="success" class="btn btn-primary">Add to Cart</button>
              <a href="https://wa.me/919911645425" target="_blank" rel="noopener" class="btn btn-primary btn-wa"><i
                  class="fa-brands fa-whatsapp"></i><span>WhatsApp</span></a>
              <button type="button" class="wish-link wish-icon" aria-label="Add to Wishlist"><i
                  class="fa-regular fa-heart"></i></button>
            </div>

            <div class="act-btns">
              <a href="{{ route('cart') }}" class="btn btn-primary">Buy Now</a>
            </div>

            <a href="https://wa.me/919911645425" target="_blank" rel="noopener" class="order-wa">
              <span class="wa-ico"><i class="fa-brands fa-whatsapp"></i></span>
              <span class="wa-txt">
                <b>Order on WhatsApp</b>
                <small>Skip the checkout. Chat with our stylist, get a quick reply.</small>
              </span>
              <i class="fa-solid fa-arrow-right-long wa-arrow"></i>
            </a>
          </div>

          <div class="info-delivery">
            <div class="del-head"><i class="fa-solid fa-location-dot"></i><b>Check Delivery</b></div>
            <form class="pin-form" action="{{ route('pincode.check') }}" method="get" novalidate>
              <input type="text" name="pincode" inputmode="numeric" maxlength="6" pattern="[0-9]{6}"
                placeholder="Enter your pincode" aria-label="Pincode" autocomplete="postal-code" />
              <button type="submit">Check</button>
            </form>
            <p class="pin-result"><i class="fa-solid fa-circle-info"></i><span>Enter your pincode to see delivery time and
                availability.</span></p>
            <ul class="del-points">
              <li><i class="fa-solid fa-truck-fast"></i> Free shipping on orders above ₹2,999</li>
              <li><i class="fa-solid fa-hand-holding-dollar"></i> Cash on Delivery on selected pincodes</li>
              <li><i class="fa-solid fa-arrow-right-arrow-left"></i> Easy 7-day return and exchange</li>
            </ul>
          </div>

          @if ($coupons->isNotEmpty())
            <div class="info-offers">
              <div class="offers-head">
                <h5>Offers &amp; Coupons</h5>
              </div>
              @foreach ($coupons as $coupon)
                <div class="offer-row">
                  <span class="offer-ico"><i
                      class="fa-solid {{ $coupon->is_percent ? 'fa-tag' : 'fa-indian-rupee-sign' }}"></i></span>
                  <div class="offer-text"><b>{{ $coupon->headline }}</b>
                    @if ($coupon->terms)
                      <p>{{ $coupon->terms }}</p>
                    @endif
                  </div>
                  <button type="button" class="coupon-copy" data-copy="{{ $coupon->code }}" aria-label="Copy coupon code">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8"
                      stroke-linecap="round" stroke-linejoin="round">
                      <rect x="9" y="9" width="11" height="11" rx="2" />
                      <path d="M5 15V6a2 2 0 012-2h9" />
                    </svg>
                    <span>{{ $coupon->code }}</span>
                  </button>
                </div>
              @endforeach
            </div>
          @endif

          <ul class="info-perks">
            <li><i class="fa-solid fa-gem"></i>
              <div><b>Hand Embroidered</b>
                <p>Worked by skilled Lucknowi artisans.</p>
              </div>
            </li>
            <li><i class="fa-solid fa-shield-halved"></i>
              <div><b>Secure Payments</b>
                <p>Safe and trusted checkout.</p>
              </div>
            </li>
            <li><i class="fa-solid fa-arrow-right-arrow-left"></i>
              <div><b>Easy Returns</b>
                <p>7-day return and exchange.</p>
              </div>
            </li>
            <li><i class="fa-solid fa-truck-fast"></i>
              <div><b>Pan-India Delivery</b>
                <p>Reliable and tracked.</p>
              </div>
            </li>
          </ul>

          <div class="info-help">
            <div class="help-text">
              <b>Need help choosing?</b>
              <p>Talk to our styling team about colour, set and tailoring.</p>
            </div>
            <div class="help-links">
              <a href="https://wa.me/919911645425" class="help-link"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
              <a href="tel:919911645425" class="help-link"><i class="fa-solid fa-phone"></i> Call Us</a>
            </div>
          </div>

          <div class="accordion-wrapper">
            @if ($details->isNotEmpty())
              <div class="accordion-item active">
                <button type="button" class="accordion-header">
                  <h4>Product Details</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  <ul class="spec-list">
                    @foreach ($details as [$label, $value])
                      <li><span>{{ $label }}</span><b>{{ $value }}</b></li>
                    @endforeach
                  </ul>
                </div>
              </div>
            @endif

            @if ($has($product->description))
              <div class="accordion-item {{ $details->isEmpty() ? 'active' : '' }}">
                <button type="button" class="accordion-header">
                  <h4>Embroidery &amp; Fabric</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  @include('partials.rich-text', ['html' => $product->description])
                </div>
              </div>
            @endif

            @if ($has($product->size_fit) || $sizeChart)
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h4>Size &amp; Fit</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  @include('partials.info-lines', ['text' => $product->size_fit])
                  @if ($sizeChart)
                    <button type="button" class="policy-link" data-model=".size-pop">Open Size Guide <i
                        class="fa-solid fa-arrow-right-long"></i></button>
                  @endif
                </div>
              </div>
            @endif

            @if ($has($product->care_instructions))
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h4>Care Instructions</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  @include('partials.info-lines', ['text' => $product->care_instructions])
                </div>
              </div>
            @endif

            @if ($has($product->shipping_delivery))
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h4>Shipping &amp; Delivery</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  @include('partials.info-lines', ['text' => $product->shipping_delivery])
                </div>
              </div>
            @endif

            @if ($has($product->returns_exchange))
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h4>Returns &amp; Exchange</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  @include('partials.info-lines', ['text' => $product->returns_exchange])
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="detail-secB">
    <div class="container">
      <div class="craft-grid">
        <div class="craft-content">
          <div class="heading">
            <span>Behind This Piece</span>
            <h3>Made by Hand,<br /><span>Stitch by Stitch</span></h3>
            <p>Every Orizaa unstitched set is hand-embroidered by master Chikankari artisans of Lucknow.</p>
          </div>
          <ol class="craft-steps">
            <li><span class="step-no">01</span>
              <div><b>Tepchi: The Foundation Stitch</b>
                <p>A fine running stitch worked on the surface, the first step of most Chikankari motifs.</p>
              </div>
            </li>
            <li><span class="step-no">02</span>
              <div><b>Shadow Work</b>
                <p>Stitched on the reverse side so a soft, shadowy outline shows through on the front.</p>
              </div>
            </li>
            <li><span class="step-no">03</span>
              <div><b>The Lace-Like Net</b>
                <p>Fabric threads are gently drawn apart, never cut, to form tiny net-like openings.</p>
              </div>
            </li>
          </ol>
          <ul class="craft-stats">
            <li><b>Lucknow</b><small>Handcrafted origin</small></li>
            <li><b>3-Piece</b><small>Unstitched set</small></li>
            <li><b>Mul Cotton</b><small>Soft, breathable fabric</small></li>
          </ul>
        </div>
        <div class="craft-visual">
          <figure class="craft-photo">
            <img src="{{ asset('assets/images/new/model1.png') }}"
              alt="Lucknowi chikankari embroidery detail on unstitched fabric" loading="lazy" />
            <figcaption class="craft-cap">Handcrafted in Lucknow</figcaption>
          </figure>
          <div class="craft-badge"><small>Artisan Made</small><b>No two outfits are exactly alike</b></div>
        </div>
      </div>
    </div>
  </section>

  <section class="detail-secC" id="reviews">
    <div class="container">
      <div class="heading">
        <span>Customer Reviews</span>
        <h3>What Our <span>Customers Say</span></h3>
        <p>A little love from the women who wear Orizaa.</p>
      </div>

      @if ($reviewTotal)
        <div class="review-summary">
          <div class="rs-score">
            <b>{{ number_format($product->avg_rating, 1) }}</b><span>/ 5</span>
            <div class="rs-stars">
              @for ($i = 1; $i <= 5; $i++)
                <i class="fa-{{ $i <= round($product->avg_rating) ? 'solid' : 'regular' }} fa-star"></i>
              @endfor
            </div>
            <p>Based on {{ $reviewTotal }} {{ Str::plural('review', $reviewTotal) }}</p>
          </div>
          <ul class="rs-bars">
            @foreach ([5, 4, 3, 2, 1] as $star)
              @php $n = (int) ($ratingCounts[$star] ?? 0); @endphp
              <li><span>{{ $star }} <i class="fa-solid fa-star"></i></span>
                <div class="bar"><i style="width: {{ round($n / $reviewTotal * 100) }}%"></i></div><em>{{ $n }}</em>
              </li>
            @endforeach
          </ul>
          <div class="rs-fit">
            <h5>Bought this piece?</h5>
            <p>Share your experience with other customers.</p>
            <button type="button" class="btn btn-primary" data-model=".review-pop">Write a Review</button>
          </div>
        </div>

        @if ($reviewPhotos->isNotEmpty())
          <div class="review-photos">
            <h5>Customer Photos <span>({{ $reviewPhotos->count() }})</span></h5>
            <div class="rp-grid">
              @foreach ($reviewPhotos as $img)
                @if ($loop->index < 6)
                  @php $more = $loop->index === 5 && $reviewPhotos->count() > 6; @endphp
                  <a href="{{ $photoUrl($img) }}" class="rp-item {{ $more ? 'more' : '' }} glightbox"
                    data-gallery="customer-photos"><img src="{{ $photoUrl($img) }}" alt="Customer photo {{ $loop->iteration }}"
                      loading="lazy" />@if ($more)<span>+{{ $reviewPhotos->count() - 5 }}</span>@endif</a>
                @else
                  <a href="{{ $photoUrl($img) }}" class="glightbox" data-gallery="customer-photos"
                    style="display:none" aria-hidden="true"></a>
                @endif
              @endforeach
            </div>
          </div>
        @endif

        <div class="review-bar">
          <ul class="tab-nav">
            @foreach ($reviewTabs as $n => [$label, $list])
              <li class="{{ $loop->first ? 'active' : '' }}" data-tab="{{ $n }}">{{ $label }}
                ({{ $n === 1 ? $reviewTotal : $list->count() }})</li>
            @endforeach
          </ul>
        </div>

        <div class="tab-nav-content">
          @foreach ($reviewTabs as $n => [$label, $list])
            <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="{{ $n }}">
              @if ($list->isEmpty())
                <p class="rev-empty" style="text-align:center;padding:24px 0">No reviews in this tab yet.</p>
              @else
                <div class="swiper-wrap">
                  <div class="swiper fourSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
                    <div class="swiper-wrapper">
                      @foreach ($list as $review)
                        <div class="swiper-slide">
                          @include('partials.review-card', ['review' => $review, 'gallery' => 'rv-' . $n . '-' . $review->id])
                        </div>
                      @endforeach
                    </div>
                  </div>
                  <div class="swiper-group">
                    <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 5l-7 7 7 7" />
                      </svg></button>
                    <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 5l7 7-7 7" />
                      </svg></button>
                  </div>
                </div>
              @endif
            </div>
          @endforeach
        </div>
      @else
        <div class="review-empty" style="text-align:center;padding:30px 0">
          <p style="margin-bottom:16px">No reviews yet. Be the first to share your experience.</p>
          <button type="button" class="btn btn-primary" data-model=".review-pop">Write a Review</button>
        </div>
      @endif
    </div>
  </section>

  @if ($related->isNotEmpty())
  <section class="detail-secD">
    <div class="container">
      <div class="heading">
        <span>Curated for You</span>
        <h3>You May <span>Also Love</span></h3>
        <p>Our most-loved Lucknowi Chikankari unstitched sets, ready to be tailored your way.</p>
      </div>
      <div class="swiper-wrap">
        <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
          <div class="swiper-wrapper">
            @foreach ($related as $item)
              <div class="swiper-slide">
                @include('partials.product-card', ['c' => $item->toCard()])
              </div>
            @endforeach
          </div>
        </div>
        <div class="swiper-group">
          <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M15 5l-7 7 7 7" />
            </svg></button>
          <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9 5l7 7-7 7" />
            </svg></button>
        </div>
      </div>
    </div>
  </section>
  @endif

  @if ($recentlyViewed->isNotEmpty())
  <section class="detail-secE">
    <div class="container">
      <div class="heading">
        <span>Picked by You</span>
        <h3>Still on Your <span>Mind?</span></h3>
        <p>Revisit the Chikankari sets that caught your eye and find your perfect match.</p>
      </div>
      <div class="swiper-wrap">
        <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
          <div class="swiper-wrapper">
            @foreach ($recentlyViewed as $item)
              <div class="swiper-slide">
                @include('partials.product-card', ['c' => $item->toCard()])
              </div>
            @endforeach
          </div>
        </div>
        <div class="swiper-group">
          <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M15 5l-7 7 7 7" />
            </svg></button>
          <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9 5l7 7-7 7" />
            </svg></button>
        </div>
      </div>
    </div>
  </section>
  @endif

  <!-- STICKY BAR -->
  <div class="detail-sticky" aria-hidden="true">
    <div class="ds-product">
      <img src="{{ $slides->first()['thumb'] }}" alt="{{ $product->name }}" loading="lazy" />
      <div class="ds-text">
        <b>{{ $product->name }}</b>
        <span><strong>₹{{ number_format($product->price) }}</strong>@if ($product->discount_percent)<em>{{ $product->discount_percent }}% OFF</em>@endif</span>
      </div>
    </div>

    <div class="ds-actions">
      <div class="qty-box">
        <button type="button" class="qty-minus" aria-label="Decrease quantity"><i class="fa-solid fa-minus"></i></button>
        <input type="text" class="qty-input" value="1" readonly aria-label="Quantity" />
        <button type="button" class="qty-plus" aria-label="Increase quantity"><i class="fa-solid fa-plus"></i></button>
      </div>

      @if ($product->stock > 0)
        <button type="button" data-id="{{ $product->id }}" data-name="{{ $product->name }}"
          data-qty="{{ max(1, (int) $product->min_qty) }}" data-toast-title="Added to Cart"
          data-toast-text="{{ $product->name }} has been added to your cart." data-toast-type="success"
          class="btn btn-outline-black ds-cart">Add to Cart</button>

        <a href="{{ route('cart') }}" class="btn btn-primary ds-buy">Buy Now</a>
      @else
        <button type="button" class="btn btn-outline-black ds-cart" disabled>Out of Stock</button>
      @endif

      <a href="https://wa.me/919911645425?text={{ urlencode('Hi, I am interested in ' . $product->name . ' (' . $product->sku . ')') }}"
        target="_blank" rel="noopener" class="btn btn-primary btn-wa ds-wa">
        <i class="fa-brands fa-whatsapp"></i>
        <span class="t-desk">Order on WhatsApp</span>
        <span class="t-mob">WhatsApp</span>
      </a>
    </div>
  </div>

  <!-- ===================== REVIEW POP ===================== -->
  <div class="model review-pop">
    <button type="button" class="close" aria-label="Close review">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M5 5l14 14M19 5L5 19" />
      </svg>
    </button>
    <div class="model-body">
      <div class="title">
        <h4>Write a Review</h4>
        <p>{{ $product->name }}</p>
      </div>
      <form class="form review-form" action="{{ route('product.review.store', $product) }}" method="post"
        enctype="multipart/form-data">
        @csrf
        <div class="rf-rate">
          <span>Your Rating</span>
          <div class="rate-input">
            <input type="radio" name="rating" id="rate5" value="5" required />
            <label for="rate5" aria-label="5 stars"><i class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate4" value="4" />
            <label for="rate4" aria-label="4 stars"><i class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate3" value="3" />
            <label for="rate3" aria-label="3 stars"><i class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate2" value="2" />
            <label for="rate2" aria-label="2 stars"><i class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate1" value="1" />
            <label for="rate1" aria-label="1 star"><i class="fa-solid fa-star"></i></label>
          </div>
        </div>
        <div class="form-group">
          <input type="text" id="rvTitle" name="title" placeholder=" " required />
          <label for="rvTitle">Review Title</label>
        </div>
        <div class="form-group">
          <textarea id="rvText" name="review" placeholder=" " required></textarea>
          <label for="rvText">Tell us about the embroidery, fabric and fit</label>
        </div>
        <div class="rf-upload">
          <label class="upload-box" for="rvPhotos">
            <i class="fa-regular fa-image"></i>
            <b>Add Photos <em>(optional)</em></b>
            <span>Up to 5 photos · JPG or PNG · max 5MB each</span>
            <input type="file" id="rvPhotos" name="photos[]" accept="image/*" multiple />
          </label>
          <div class="upload-preview"></div>
        </div>
        <div class="rf-submit">
          <button type="submit" class="btn btn-primary">Submit Review</button>
          <p>
            Your email will not be published. Reviews appear after approval.
          </p>
        </div>
      </form>
    </div>
  </div>

  <!-- ===================== SIZE GUIDE POP ===================== -->
  <div class="model size-pop">
    <button type="button" class="close" aria-label="Close size guide">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M5 5l14 14M19 5L5 19" />
      </svg>
    </button>
    <div class="model-body">
      <div class="title">
        <h4>Suit Size Guide</h4>
        <p>
          Measurements in inches. Choose the size closest to your body
          measurements.
        </p>
      </div>
      <div class="size-table-wrap">
        <table class="size-table">
          <thead>
            <tr>
              <th>Size</th>
              <th>Bust</th>
              <th>Waist</th>
              <th>Shoulder</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>S</td>
              <td>34</td>
              <td>28</td>
              <td>14</td>
            </tr>
            <tr>
              <td>M</td>
              <td>36</td>
              <td>30</td>
              <td>14.5</td>
            </tr>
            <tr>
              <td>L</td>
              <td>38</td>
              <td>32</td>
              <td>15</td>
            </tr>
            <tr>
              <td>XL</td>
              <td>40</td>
              <td>34</td>
              <td>15.5</td>
            </tr>
            <tr>
              <td>XXL</td>
              <td>42</td>
              <td>36</td>
              <td>16</td>
            </tr>
          </tbody>
        </table>
      </div>
      <ul class="size-tips">
        <li><b>Bust:</b> measure around the fullest part of your chest.</li>
        <li>
          <b>Waist:</b> measure around the narrowest part of your waist.
        </li>
        <li>
          <b>Shoulder:</b> measure from one shoulder point to the other across
          the back.
        </li>
        <li>
          Between two sizes? Choose the larger size for a more comfortable fit
          on embroidered pieces.
        </li>
      </ul>
    </div>
  </div>

@endsection

@push('scripts')
  <script>
    $(function () {
      var pad = function (n) {
        return ("0" + n).slice(-2);
      };

      var main = new Swiper(".detailMain", {
        speed: 600,
        navigation: { nextEl: ".g-next", prevEl: ".g-prev" },
        pagination: {
          el: ".gallery-counter",
          type: "fraction",
          formatFractionCurrent: pad,
          formatFractionTotal: pad,
        },
      });

      main.on("slideChange", function () {
        $(".thumb-list button")
          .removeClass("active")
          .eq(main.activeIndex)
          .addClass("active");
      });

      $(".thumb-list button").on("click", function () {
        main.slideTo($(this).index());
      });

      $(".opt-swatch input").on("change", function () {
        $("#colorName").text($(this).data("name"));
      });

      $(".opt-size input").on("change", function () {
        $("#sizeName").text($(this).next().text());
      });

      $(document).on("click", ".qty-plus, .qty-minus", function () {
        var v = parseInt($(this).siblings(".qty-input").val(), 10) || 1;
        v = $(this).hasClass("qty-plus")
          ? Math.min(10, v + 1)
          : Math.max(1, v - 1);
        $(".qty-input").val(v);
      });

      /* ---------- STICKY BAR ---------- */
      var bar = document.querySelector(".detail-sticky");

      if (bar) {
        var DESKTOP_SCROLL = 1200;
        var MOBILE_SCROLL = 300;
        var mq = window.matchMedia("(max-width: 991px)");
        var ticking = false;

        var checkSticky = function () {
          var scrolled = window.pageYOffset || document.documentElement.scrollTop;
          var limit = mq.matches ? MOBILE_SCROLL : DESKTOP_SCROLL;

          bar.classList.toggle("show", scrolled > limit);
          ticking = false;
        };

        var onScroll = function () {
          if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(checkSticky);
          }
        };

        window.addEventListener("scroll", onScroll, { passive: true });
        window.addEventListener("resize", onScroll);
        window.addEventListener("orientationchange", onScroll);

        checkSticky();
      }


      /* ---------- PINCODE CHECK ---------- */
      $(document).on("input", ".pin-form [name=pincode]", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 6);
      });

      $(document).on("submit", ".pin-form", function (e) {
        e.preventDefault();

        var $form = $(this);
        var $btn = $form.find("button[type=submit]");
        var $res = $form.siblings(".pin-result");
        var pin = $.trim($form.find("[name=pincode]").val());

        var show = function (ok, msg) {
          $res.removeClass("ok err").addClass(ok ? "ok" : "err");
          $res.find("i").attr("class", ok ? "fa-solid fa-circle-check" : "fa-solid fa-circle-xmark");
          $res.find("span").text(msg);
        };

        if (!/^\d{6}$/.test(pin)) {
          show(false, "Please enter a valid 6-digit pincode.");
          return;
        }

        $btn.prop("disabled", true).text("Checking...");

        $.ajax({ url: $form.attr("action"), type: "GET", data: { pincode: pin }, dataType: "json" })
          .done(function (r) {
            if (!r.status) {
              show(false, r.message || "Delivery is not available for this pincode.");
              return;
            }
            var place = [r.district, r.state].filter(Boolean).join(", ");
            var msg = "Delivery available" + (place ? " to " + place : "") + " (" + r.pincode + ").";
            if (r.eta_date) msg += " Expected by " + r.eta_date + (r.eta ? " (" + r.eta + ")" : "") + ".";
            else if (r.eta) msg += " Delivery in " + r.eta + ".";
            show(true, msg);
          })
          .fail(function (xhr) {
            var err = xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.pincode;
            show(false, err ? err[0] : xhr.status === 429 ? "Too many attempts. Please try again in a minute." : "Could not check the pincode. Please try again.");
          })
          .always(function () {
            $btn.prop("disabled", false).text("Check");
          });
      });

      GLightbox({
        selector: ".glightbox",
        touchNavigation: true,
        loop: true,
      });
    });
  </script>
@endpush