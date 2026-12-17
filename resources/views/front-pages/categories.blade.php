@extends('layouts.app')
@section('title', 'Category Listing | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/listing/listing.css') }}">
@endpush

@section('content')

  <section class="product-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Chikankari Suits</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">Chikankari Suits</span>
          <h1 class="banner-title">Elegance, Woven<br />in Every Detail</h1>
          <p class="banner-desc">
            Discover timeless Lucknowi Chikankari suits, where delicate hand
            embroidery meets contemporary elegance.
          </p>
          <div class="banner-btns">
            <a href="javascript:void(0)" class="btn btn-primary"
              >Shop the Collection</a
            >
            <a href="about.html" class="btn btn-outline-black"
              >Discover Our Craft</a
            >
          </div>
          <p class="banner-note">
            Refined silhouettes · Intricate embroidery · Timeless style
          </p>
        </div>

        <div class="banner-visual">
          <img
            src="{{ asset('assets/images/new/comman-banner.png') }}"
            alt="Chikankari suit editorial"
          />
          <div class="img-tag">
            <span class="tag-gem"></span>
            <span class="tag-text">
              <b>Lucknowi Chikankari</b>
              <small>Delicate hand embroidery</small>
            </span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="product-secB">
    <div class="container">
      <ul class="tab-nav">
        <li data-tab="1" class="active">All Collection</li>
        <li data-tab="2">Chikankari Suits</li>
        <li data-tab="3">Premium Suits</li>
        <li data-tab="4">Bridal &amp; Lehenga</li>
        <li data-tab="5">Party &amp; Festive</li>
        <li data-tab="6">Casual Wear</li>
        <li data-tab="7">Anarkali</li>
        <li data-tab="8">Sharara</li>
      </ul>

      <div class="tab-nav-content">
        <!-- ========== TAB 1 : All Collection ========== -->
        <div class="tabs active" data-tab="1">
          <div class="prod-head">
            <div class="heading">
              <span>The Orizaa Collection</span>
              <h3>Discover Your Kind of <span>Elegance</span></h3>
              <p>
                From delicate Chikankari to statement occasion wear, find
                the style that feels like you.
              </p>
            </div>
          </div>

          <div class="prod-toolbar">
            <p class="prod-count"><b>48</b> Styles</p>
            <div class="prod-tools">
              <button
                type="button"
                class="tool-btn filter-btn"
                data-model=".filter-pop"
              >
                <i class="fa-solid fa-sliders"></i> Filter
              </button>
              <button
                type="button"
                class="tool-btn sort-btn"
                data-model=".sort-pop"
              >
                <i class="fa-solid fa-arrow-down-wide-short"></i> Sort
              </button>
              <div class="prod-sort">
                <label for="prodSort1">Sort By</label>
                <div class="sort-box">
                  <select id="prodSort1">
                    <option value="recommended">Recommended</option>
                    <option value="newest">New Arrivals</option>
                    <option value="sold">Best Selling</option>
                    <option value="low">Price: Low to High</option>
                    <option value="high">Price: High to Low</option>
                    <option value="rating">Customer Rating</option>
                  </select>
                  <i class="fa-solid fa-chevron-down"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="prod-grid">
            <div class="prod_cart">
              <div class="prod-img">
                <a href="product-detail.html" class="prod-link">
                  <img
                    src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}"
                    alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White"
                    loading="lazy"
                  />
                  <img
                    src="{{ asset('assets/images/new/best-img-1h_21_11zon.png') }}"
                    alt=""
                    loading="lazy"
                  />
                </a>
                <span class="prod-badge">Bestseller</span>
                <div class="prod-actions">
                  <button
                    type="button"
                    class="act-btn wish-btn"
                    aria-label="Wishlist"
                  >
                    <i class="fa-regular fa-heart"></i>
                  </button>
                  <button
                    type="button"
                    class="act-btn quick-btn"
                    aria-label="Quick view"
                    data-model=".product-view-pop"
                  >
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
              </div>
              <div class="prod-info">
                <div class="prod-meta">
                  <span class="prod-cat">White-on-White</span>
                  <span class="prod-rate"
                    ><i class="fa-solid fa-star"></i> 4.8</span
                  >
                </div>
                <h5 class="prod-name">
                  <a href="product-detail.html"
                    >Mul Cotton Chikankari 3-Piece Unstitched Suit -
                    White</a
                  >
                </h5>
                <div class="prod-price">
                  <span class="price-now">₹6,499</span>
                  <span class="price-old">₹7,999</span>
                  <span class="price-off">19% OFF</span>
                </div>
                <p class="prod-save">You save ₹1,500</p>
                <div class="prod-btns">
                  <button
                    type="button"
                    data-id="SKU-C1"
                    data-name="Mul Cotton Chikankari 3-Piece Unstitched Suit - White"
                    data-toast-title="Added to Cart"
                    data-toast-text="Mul Cotton Chikankari 3-Piece Unstitched Suit - White has been added to your cart."
                    data-toast-type="success"
                    class="btn btn-outline-black prod-cta"
                  >
                    Add to Cart
                  </button>
                  <a
                    href="product-detail.html"
                    class="btn btn-primary prod-cta"
                    >Buy Now</a
                  >
                </div>
              </div>
            </div>

            <div class="prod_cart">
              <div class="prod-img">
                <a href="product-detail.html" class="prod-link">
                  <img
                    src="{{ asset('assets/images/new/best-img2_20_11zon.png') }}"
                    alt="Georgette Mukaish Chikankari Unstitched Suit - Pink"
                    loading="lazy"
                  />
                  <img
                    src="{{ asset('assets/images/new/best-img-2h_19_11zon.png') }}"
                    alt=""
                    loading="lazy"
                  />
                </a>
                <span class="prod-badge">Bestseller</span>
                <div class="prod-actions">
                  <button
                    type="button"
                    class="act-btn wish-btn"
                    aria-label="Wishlist"
                  >
                    <i class="fa-regular fa-heart"></i>
                  </button>
                  <button
                    type="button"
                    class="act-btn quick-btn"
                    aria-label="Quick view"
                    data-model=".product-view-pop"
                  >
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
              </div>
              <div class="prod-info">
                <div class="prod-meta">
                  <span class="prod-cat">Mukaish Work</span>
                  <span class="prod-rate"
                    ><i class="fa-solid fa-star"></i> 4.7</span
                  >
                </div>
                <h5 class="prod-name">
                  <a href="product-detail.html"
                    >Georgette Mukaish Chikankari Unstitched Suit - Pink</a
                  >
                </h5>
                <div class="prod-price">
                  <span class="price-now">₹8,999</span>
                  <span class="price-old">₹10,999</span>
                  <span class="price-off">18% OFF</span>
                </div>
                <p class="prod-save">You save ₹2,000</p>
                <div class="prod-btns">
                  <button
                    type="button"
                    data-id="SKU-C2"
                    data-name="Georgette Mukaish Chikankari Unstitched Suit - Pink"
                    data-toast-title="Added to Cart"
                    data-toast-text="Georgette Mukaish Chikankari Unstitched Suit - Pink has been added to your cart."
                    data-toast-type="success"
                    class="btn btn-outline-black prod-cta"
                  >
                    Add to Cart
                  </button>
                  <a
                    href="product-detail.html"
                    class="btn btn-primary prod-cta"
                    >Buy Now</a
                  >
                </div>
              </div>
            </div>

            <div class="prod_cart">
              <div class="prod-img">
                <a href="product-detail.html" class="prod-link">
                  <img
                    src="{{ asset('assets/images/new/best-img3_18_11zon.png') }}"
                    alt="Designer Chikankari 3-Piece Unstitched Suit - Black"
                    loading="lazy"
                  />
                  <img
                    src="{{ asset('assets/images/new/best-img-3h_17_11zon.png') }}"
                    alt=""
                    loading="lazy"
                  />
                </a>
                <span class="prod-badge">Bestseller</span>
                <div class="prod-actions">
                  <button
                    type="button"
                    class="act-btn wish-btn"
                    aria-label="Wishlist"
                  >
                    <i class="fa-regular fa-heart"></i>
                  </button>
                  <button
                    type="button"
                    class="act-btn quick-btn"
                    aria-label="Quick view"
                    data-model=".product-view-pop"
                  >
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
              </div>
              <div class="prod-info">
                <div class="prod-meta">
                  <span class="prod-cat">Designer Chikankari</span>
                  <span class="prod-rate"
                    ><i class="fa-solid fa-star"></i> 4.9</span
                  >
                </div>
                <h5 class="prod-name">
                  <a href="product-detail.html"
                    >Designer Chikankari 3-Piece Unstitched Suit - Black</a
                  >
                </h5>
                <div class="prod-price">
                  <span class="price-now">₹11,499</span>
                  <span class="price-old">₹13,999</span>
                  <span class="price-off">18% OFF</span>
                </div>
                <p class="prod-save">You save ₹2,500</p>
                <div class="prod-btns">
                  <button
                    type="button"
                    data-id="SKU-C3"
                    data-name="Designer Chikankari 3-Piece Unstitched Suit - Black"
                    data-toast-title="Added to Cart"
                    data-toast-text="Designer Chikankari 3-Piece Unstitched Suit - Black has been added to your cart."
                    data-toast-type="success"
                    class="btn btn-outline-black prod-cta"
                  >
                    Add to Cart
                  </button>
                  <a
                    href="product-detail.html"
                    class="btn btn-primary prod-cta"
                    >Buy Now</a
                  >
                </div>
              </div>
            </div>

            <div class="prod_cart">
              <div class="prod-img">
                <a href="product-detail.html" class="prod-link">
                  <img
                    src="{{ asset('assets/images/new/best-img4_16_11zon.png') }}"
                    alt="Kota Cotton Jaali Chikankari Unstitched Suit - Green"
                    loading="lazy"
                  />
                  <img
                    src="{{ asset('assets/images/new/best-img-4h_15_11zon.png') }}"
                    alt=""
                    loading="lazy"
                  />
                </a>
                <span class="prod-badge">Bestseller</span>
                <div class="prod-actions">
                  <button
                    type="button"
                    class="act-btn wish-btn"
                    aria-label="Wishlist"
                  >
                    <i class="fa-regular fa-heart"></i>
                  </button>
                  <button
                    type="button"
                    class="act-btn quick-btn"
                    aria-label="Quick view"
                    data-model=".product-view-pop"
                  >
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
              </div>
              <div class="prod-info">
                <div class="prod-meta">
                  <span class="prod-cat">Jaali Work</span>
                  <span class="prod-rate"
                    ><i class="fa-solid fa-star"></i> 4.8</span
                  >
                </div>
                <h5 class="prod-name">
                  <a href="product-detail.html"
                    >Kota Cotton Jaali Chikankari Unstitched Suit - Green</a
                  >
                </h5>
                <div class="prod-price">
                  <span class="price-now">₹5,999</span>
                  <span class="price-old">₹7,499</span>
                  <span class="price-off">20% OFF</span>
                </div>
                <p class="prod-save">You save ₹1,500</p>
                <div class="prod-btns">
                  <button
                    type="button"
                    data-id="SKU-C4"
                    data-name="Kota Cotton Jaali Chikankari Unstitched Suit - Green"
                    data-toast-title="Added to Cart"
                    data-toast-text="Kota Cotton Jaali Chikankari Unstitched Suit - Green has been added to your cart."
                    data-toast-type="success"
                    class="btn btn-outline-black prod-cta"
                  >
                    Add to Cart
                  </button>
                  <a
                    href="product-detail.html"
                    class="btn btn-primary prod-cta"
                    >Buy Now</a
                  >
                </div>
              </div>
            </div>

            <div class="prod_cart">
              <div class="prod-img">
                <a href="product-detail.html" class="prod-link">
                  <img
                    src="{{ asset('assets/images/new/best-img6_12_11zon.png') }}"
                    alt="Zari Work Chikankari Unstitched Suit with Dupatta - Maroon"
                    loading="lazy"
                  />
                  <img
                    src="{{ asset('assets/images/new/best-img-6h_11_11zon.png') }}"
                    alt=""
                    loading="lazy"
                  />
                </a>
                <span class="prod-badge">Bestseller</span>
                <div class="prod-actions">
                  <button
                    type="button"
                    class="act-btn wish-btn"
                    aria-label="Wishlist"
                  >
                    <i class="fa-regular fa-heart"></i>
                  </button>
                  <button
                    type="button"
                    class="act-btn quick-btn"
                    aria-label="Quick view"
                    data-model=".product-view-pop"
                  >
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
              </div>
              <div class="prod-info">
                <div class="prod-meta">
                  <span class="prod-cat">With Dupatta</span>
                  <span class="prod-rate"
                    ><i class="fa-solid fa-star"></i> 4.7</span
                  >
                </div>
                <h5 class="prod-name">
                  <a href="product-detail.html"
                    >Zari Work Chikankari Unstitched Suit with Dupatta -
                    Maroon</a
                  >
                </h5>
                <div class="prod-price">
                  <span class="price-now">₹9,499</span>
                  <span class="price-old">₹11,499</span>
                  <span class="price-off">17% OFF</span>
                </div>
                <p class="prod-save">You save ₹2,000</p>
                <div class="prod-btns">
                  <button
                    type="button"
                    data-id="SKU-C6"
                    data-name="Zari Work Chikankari Unstitched Suit with Dupatta - Maroon"
                    data-toast-title="Added to Cart"
                    data-toast-text="Zari Work Chikankari Unstitched Suit with Dupatta - Maroon has been added to your cart."
                    data-toast-type="success"
                    class="btn btn-outline-black prod-cta"
                  >
                    Add to Cart
                  </button>
                  <a
                    href="product-detail.html"
                    class="btn btn-primary prod-cta"
                    >Buy Now</a
                  >
                </div>
              </div>
            </div>

            <div class="prod_cart">
              <div class="prod-img">
                <a href="product-detail.html" class="prod-link">
                  <img
                    src="{{ asset('assets/images/new/new1_10_11zon.png') }}"
                    alt="Zari Work Chikankari Wedding Unstitched Suit - Wine"
                    loading="lazy"
                  />
                  <img
                    src="{{ asset('assets/images/new/new1h_9_11zon.png') }}"
                    alt=""
                    loading="lazy"
                  />
                </a>
                <span class="prod-badge">New</span>
                <div class="prod-actions">
                  <button
                    type="button"
                    class="act-btn wish-btn"
                    aria-label="Wishlist"
                  >
                    <i class="fa-regular fa-heart"></i>
                  </button>
                  <button
                    type="button"
                    class="act-btn quick-btn"
                    aria-label="Quick view"
                    data-model=".product-view-pop"
                  >
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
              </div>
              <div class="prod-info">
                <div class="prod-meta">
                  <span class="prod-cat">Wedding Collection</span>
                  <span class="prod-rate"
                    ><i class="fa-solid fa-star"></i> 4.8</span
                  >
                </div>
                <h5 class="prod-name">
                  <a href="product-detail.html"
                    >Zari Work Chikankari Wedding Unstitched Suit - Wine</a
                  >
                </h5>
                <div class="prod-price">
                  <span class="price-now">₹12,499</span>
                  <span class="price-old">₹14,999</span>
                  <span class="price-off">17% OFF</span>
                </div>
                <p class="prod-save">You save ₹2,500</p>
                <div class="prod-btns">
                  <button
                    type="button"
                    data-id="SKU-C7"
                    data-name="Zari Work Chikankari Wedding Unstitched Suit - Wine"
                    data-toast-title="Added to Cart"
                    data-toast-text="Zari Work Chikankari Wedding Unstitched Suit - Wine has been added to your cart."
                    data-toast-type="success"
                    class="btn btn-outline-black prod-cta"
                  >
                    Add to Cart
                  </button>
                  <a
                    href="product-detail.html"
                    class="btn btn-primary prod-cta"
                    >Buy Now</a
                  >
                </div>
              </div>
            </div>

            <div class="prod_cart">
              <div class="prod-img">
                <a href="product-detail.html" class="prod-link">
                  <img
                    src="{{ asset('assets/images/new/arrival3_5_11zon.png') }}"
                    alt="Traditional Lucknowi Chikankari 3-Piece Unstitched Suit - Powder Blue"
                    loading="lazy"
                  />
                  <img
                    src="{{ asset('assets/images/new/arrival3h_10_11zon.png') }}"
                    alt=""
                    loading="lazy"
                  />
                </a>
                <span class="prod-badge">New</span>
                <div class="prod-actions">
                  <button
                    type="button"
                    class="act-btn wish-btn"
                    aria-label="Wishlist"
                  >
                    <i class="fa-regular fa-heart"></i>
                  </button>
                  <button
                    type="button"
                    class="act-btn quick-btn"
                    aria-label="Quick view"
                    data-model=".product-view-pop"
                  >
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
              </div>
              <div class="prod-info">
                <div class="prod-meta">
                  <span class="prod-cat">Traditional Lucknowi</span>
                  <span class="prod-rate"
                    ><i class="fa-solid fa-star"></i> 4.9</span
                  >
                </div>
                <h5 class="prod-name">
                  <a href="product-detail.html"
                    >Traditional Lucknowi Chikankari 3-Piece Unstitched Suit
                    - Powder Blue</a
                  >
                </h5>
                <div class="prod-price">
                  <span class="price-now">₹5,499</span>
                  <span class="price-old">₹6,999</span>
                  <span class="price-off">21% OFF</span>
                </div>
                <p class="prod-save">You save ₹1,500</p>
                <div class="prod-btns">
                  <button
                    type="button"
                    data-id="SKU-C14"
                    data-name="Traditional Lucknowi Chikankari 3-Piece Unstitched Suit - Powder Blue"
                    data-toast-title="Added to Cart"
                    data-toast-text="Traditional Lucknowi Chikankari 3-Piece Unstitched Suit - Powder Blue has been added to your cart."
                    data-toast-type="success"
                    class="btn btn-outline-black prod-cta"
                  >
                    Add to Cart
                  </button>
                  <a
                    href="product-detail.html"
                    class="btn btn-primary prod-cta"
                    >Buy Now</a
                  >
                </div>
              </div>
            </div>

            <div class="prod_cart">
              <div class="prod-img">
                <a href="product-detail.html" class="prod-link">
                  <img
                    src="{{ asset('assets/images/new/oriza-img1_4_11zon.png') }}"
                    alt="Hand Embroidered Chikankari 3-Piece Unstitched Suit - Sky Blue"
                    loading="lazy"
                  />
                  <img
                    src="{{ asset('assets/images/new/oriza-img1h_3_11zon.png') }}"
                    alt=""
                    loading="lazy"
                  />
                </a>
                <span class="prod-badge">25% OFF</span>
                <div class="prod-actions">
                  <button
                    type="button"
                    class="act-btn wish-btn"
                    aria-label="Wishlist"
                  >
                    <i class="fa-regular fa-heart"></i>
                  </button>
                  <button
                    type="button"
                    class="act-btn quick-btn"
                    aria-label="Quick view"
                    data-model=".product-view-pop"
                  >
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
              </div>
              <div class="prod-info">
                <div class="prod-meta">
                  <span class="prod-cat">Stock Clearance</span>
                  <span class="prod-rate"
                    ><i class="fa-solid fa-star"></i> 4.8</span
                  >
                </div>
                <h5 class="prod-name">
                  <a href="product-detail.html"
                    >Hand Embroidered Chikankari 3-Piece Unstitched Suit -
                    Sky Blue</a
                  >
                </h5>
                <div class="prod-price">
                  <span class="price-now">₹4,499</span>
                  <span class="price-old">₹5,999</span>
                </div>
                <p class="prod-save">You save ₹1,500</p>
                <div class="prod-btns">
                  <button
                    type="button"
                    data-id="SKU-C9"
                    data-name="Hand Embroidered Chikankari 3-Piece Unstitched Suit - Sky Blue"
                    data-toast-title="Added to Cart"
                    data-toast-text="Hand Embroidered Chikankari 3-Piece Unstitched Suit - Sky Blue has been added to your cart."
                    data-toast-type="success"
                    class="btn btn-outline-black prod-cta"
                  >
                    Add to Cart
                  </button>
                  <a
                    href="product-detail.html"
                    class="btn btn-primary prod-cta"
                    >Buy Now</a
                  >
                </div>
              </div>
            </div>
          </div>

          <div class="load-more">
            <button type="button" class="btn btn-outline-black">
              Load More Styles
            </button>
            <p>Showing 8 of 48 styles</p>
          </div>
        </div>

        <!-- TAB 2 to 8 : same markup as Tab 1 (heading + toolbar + grid + load more) -->
        <div class="tabs" data-tab="2"></div>
        <div class="tabs" data-tab="3"></div>
        <div class="tabs" data-tab="4"></div>
        <div class="tabs" data-tab="5"></div>
        <div class="tabs" data-tab="6"></div>
        <div class="tabs" data-tab="7"></div>
        <div class="tabs" data-tab="8"></div>
      </div>
    </div>
  </section>

  <section class="product-secD">
    <div class="container">
      <div class="sec-head">
        <div class="heading">
          <span>Picked by You</span>
          <h3>Still on Your <span>Mind?</span></h3>
          <p>
            Revisit the Chikankari sets that caught your eye and find your
            perfect match.
          </p>
        </div>
      </div>

      <div class="swiper-wrap">
        <div
          class="swiper fourSlider"
          data-mob="2"
          data-sm="2"
          data-lg="3"
          data-xl="4"
        >
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="prod_cart">
                <div class="prod-img">
                  <a href="product-detail.html" class="prod-link">
                    <img
                      src="{{ asset('assets/images/new/arrival1_9_11zon.png') }}"
                      alt="Floral Chikankari 2-Piece Unstitched Set - Mint"
                      loading="lazy"
                    />
                    <img
                      src="{{ asset('assets/images/new/arrival1h_8_11zon.png') }}"
                      alt=""
                      loading="lazy"
                    />
                  </a>
                  <span class="prod-badge">New</span>
                  <div class="prod-actions">
                    <button
                      type="button"
                      class="act-btn wish-btn"
                      aria-label="Wishlist"
                    >
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn quick-btn"
                      aria-label="Quick view"
                      data-model=".product-view-pop"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="prod-info">
                  <div class="prod-meta">
                    <span class="prod-cat">Floral Pattern</span>
                    <span class="prod-rate"
                      ><i class="fa-solid fa-star"></i> 4.8</span
                    >
                  </div>
                  <h5 class="prod-name">
                    <a href="product-detail.html"
                      >Floral Chikankari 2-Piece Unstitched Set - Mint</a
                    >
                  </h5>
                  <div class="prod-price">
                    <span class="price-now">₹3,499</span>
                    <span class="price-old">₹4,499</span>
                    <span class="price-off">22% OFF</span>
                  </div>
                  <p class="prod-save">You save ₹1,000</p>
                  <div class="prod-btns">
                    <button
                      type="button"
                      data-id="SKU-C12"
                      data-name="Floral Chikankari 2-Piece Unstitched Set - Mint"
                      data-toast-title="Added to Cart"
                      data-toast-text="Floral Chikankari 2-Piece Unstitched Set - Mint has been added to your cart."
                      data-toast-type="success"
                      class="btn btn-outline-black prod-cta"
                    >
                      Add to Cart
                    </button>
                    <a
                      href="product-detail.html"
                      class="btn btn-primary prod-cta"
                      >Buy Now</a
                    >
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="prod_cart">
                <div class="prod-img">
                  <a href="product-detail.html" class="prod-link">
                    <img
                      src="{{ asset('assets/images/new/best-img5_14_11zon.png') }}"
                      alt="Floral Chikankari 2-Piece Unstitched Set - Lavender"
                      loading="lazy"
                    />
                    <img
                      src="{{ asset('assets/images/new/best-img-5h_13_11zon.png') }}"
                      alt=""
                      loading="lazy"
                    />
                  </a>
                  <span class="prod-badge">Bestseller</span>
                  <div class="prod-actions">
                    <button
                      type="button"
                      class="act-btn wish-btn"
                      aria-label="Wishlist"
                    >
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn quick-btn"
                      aria-label="Quick view"
                      data-model=".product-view-pop"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="prod-info">
                  <div class="prod-meta">
                    <span class="prod-cat">2-Piece Set</span>
                    <span class="prod-rate"
                      ><i class="fa-solid fa-star"></i> 4.6</span
                    >
                  </div>
                  <h5 class="prod-name">
                    <a href="product-detail.html"
                      >Floral Chikankari 2-Piece Unstitched Set -
                      Lavender</a
                    >
                  </h5>
                  <div class="prod-price">
                    <span class="price-now">₹3,999</span>
                    <span class="price-old">₹4,999</span>
                    <span class="price-off">20% OFF</span>
                  </div>
                  <p class="prod-save">You save ₹1,000</p>
                  <div class="prod-btns">
                    <button
                      type="button"
                      data-id="SKU-C5"
                      data-name="Floral Chikankari 2-Piece Unstitched Set - Lavender"
                      data-toast-title="Added to Cart"
                      data-toast-text="Floral Chikankari 2-Piece Unstitched Set - Lavender has been added to your cart."
                      data-toast-type="success"
                      class="btn btn-outline-black prod-cta"
                    >
                      Add to Cart
                    </button>
                    <a
                      href="product-detail.html"
                      class="btn btn-primary prod-cta"
                      >Buy Now</a
                    >
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="prod_cart">
                <div class="prod-img">
                  <a href="product-detail.html" class="prod-link">
                    <img
                      src="{{ asset('assets/images/new/arrival4_3_11zon.png') }}"
                      alt="All-Over Embroidery Chikankari Unstitched Suit - Ivory"
                      loading="lazy"
                    />
                    <img
                      src="{{ asset('assets/images/new/arrival4h_4_11zon.png') }}"
                      alt=""
                      loading="lazy"
                    />
                  </a>
                  <span class="prod-badge">New</span>
                  <div class="prod-actions">
                    <button
                      type="button"
                      class="act-btn wish-btn"
                      aria-label="Wishlist"
                    >
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn quick-btn"
                      aria-label="Quick view"
                      data-model=".product-view-pop"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="prod-info">
                  <div class="prod-meta">
                    <span class="prod-cat">All-Over Embroidery</span>
                    <span class="prod-rate"
                      ><i class="fa-solid fa-star"></i> 4.6</span
                    >
                  </div>
                  <h5 class="prod-name">
                    <a href="product-detail.html"
                      >All-Over Embroidery Chikankari Unstitched Suit -
                      Ivory</a
                    >
                  </h5>
                  <div class="prod-price">
                    <span class="price-now">₹6,199</span>
                    <span class="price-old">₹7,749</span>
                    <span class="price-off">20% OFF</span>
                  </div>
                  <p class="prod-save">You save ₹1,550</p>
                  <div class="prod-btns">
                    <button
                      type="button"
                      data-id="SKU-C15"
                      data-name="All-Over Embroidery Chikankari Unstitched Suit - Ivory"
                      data-toast-title="Added to Cart"
                      data-toast-text="All-Over Embroidery Chikankari Unstitched Suit - Ivory has been added to your cart."
                      data-toast-type="success"
                      class="btn btn-outline-black prod-cta"
                    >
                      Add to Cart
                    </button>
                    <a
                      href="product-detail.html"
                      class="btn btn-primary prod-cta"
                      >Buy Now</a
                    >
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="prod_cart">
                <div class="prod-img">
                  <a href="product-detail.html" class="prod-link">
                    <img
                      src="{{ asset('assets/images/new/oriza-img2_2_11zon.png') }}"
                      alt="Minimal Chikankari 2-Piece Unstitched Set - Off White"
                      loading="lazy"
                    />
                    <img
                      src="{{ asset('assets/images/new/oriza-img2h_1_11zon.png') }}"
                      alt=""
                      loading="lazy"
                    />
                  </a>
                  <span class="prod-badge">20% OFF</span>
                  <div class="prod-actions">
                    <button
                      type="button"
                      class="act-btn wish-btn"
                      aria-label="Wishlist"
                    >
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn quick-btn"
                      aria-label="Quick view"
                      data-model=".product-view-pop"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="prod-info">
                  <div class="prod-meta">
                    <span class="prod-cat">Minimal Pattern</span>
                    <span class="prod-rate"
                      ><i class="fa-solid fa-star"></i> 4.7</span
                    >
                  </div>
                  <h5 class="prod-name">
                    <a href="product-detail.html"
                      >Minimal Chikankari 2-Piece Unstitched Set - Off
                      White</a
                    >
                  </h5>
                  <div class="prod-price">
                    <span class="price-now">₹2,999</span>
                    <span class="price-old">₹3,749</span>
                  </div>
                  <p class="prod-save">You save ₹750</p>
                  <div class="prod-btns">
                    <button
                      type="button"
                      data-id="SKU-C10"
                      data-name="Minimal Chikankari 2-Piece Unstitched Set - Off White"
                      data-toast-title="Added to Cart"
                      data-toast-text="Minimal Chikankari 2-Piece Unstitched Set - Off White has been added to your cart."
                      data-toast-type="success"
                      class="btn btn-outline-black prod-cta"
                    >
                      Add to Cart
                    </button>
                    <a
                      href="product-detail.html"
                      class="btn btn-primary prod-cta"
                      >Buy Now</a
                    >
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="prod_cart">
                <div class="prod-img">
                  <a href="product-detail.html" class="prod-link">
                    <img
                      src="{{ asset('assets/images/new/arrival2_7_11zon.png') }}"
                      alt="Leaf Pattern Chikankari Unstitched Suit with Dupatta - Peach"
                      loading="lazy"
                    />
                    <img
                      src="{{ asset('assets/images/new/arrival2h_6_11zon.png') }}"
                      alt=""
                      loading="lazy"
                    />
                  </a>
                  <span class="prod-badge">New</span>
                  <div class="prod-actions">
                    <button
                      type="button"
                      class="act-btn wish-btn"
                      aria-label="Wishlist"
                    >
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn quick-btn"
                      aria-label="Quick view"
                      data-model=".product-view-pop"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="prod-info">
                  <div class="prod-meta">
                    <span class="prod-cat">With Dupatta</span>
                    <span class="prod-rate"
                      ><i class="fa-solid fa-star"></i> 4.7</span
                    >
                  </div>
                  <h5 class="prod-name">
                    <a href="product-detail.html"
                      >Leaf Pattern Chikankari Unstitched Suit with Dupatta
                      - Peach</a
                    >
                  </h5>
                  <div class="prod-price">
                    <span class="price-now">₹4,799</span>
                    <span class="price-old">₹5,999</span>
                    <span class="price-off">20% OFF</span>
                  </div>
                  <p class="prod-save">You save ₹1,200</p>
                  <div class="prod-btns">
                    <button
                      type="button"
                      data-id="SKU-C13"
                      data-name="Leaf Pattern Chikankari Unstitched Suit with Dupatta - Peach"
                      data-toast-title="Added to Cart"
                      data-toast-text="Leaf Pattern Chikankari Unstitched Suit with Dupatta - Peach has been added to your cart."
                      data-toast-type="success"
                      class="btn btn-outline-black prod-cta"
                    >
                      Add to Cart
                    </button>
                    <a
                      href="product-detail.html"
                      class="btn btn-primary prod-cta"
                      >Buy Now</a
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="swiper-group">
          <button type="button" class="btn-prev" aria-label="Previous">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <path d="M15 5l-7 7 7 7" />
            </svg>
          </button>
          <button type="button" class="btn-next" aria-label="Next">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <path d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="product-secC texture">
    <div class="container">
      <div class="art-grid">
        <div class="art-visual">
          <figure class="art-photo">
            <img
              src="{{ asset('assets/images/new/offer.png') }}"
              alt="The Art of Chikankari"
              loading="lazy"
            />
            <figcaption class="art-cap">The Orizaa Edit</figcaption>
          </figure>
        </div>

        <div class="art-content">
          <div class="heading">
            <span>A Signature of Lucknow</span>
            <h3>The Art of Chikankari</h3>
          </div>
          <p>
            A Chikankari suit is more than a silhouette. It is
            craftsmanship, softness and tradition, stitched by hand and
            carried from one celebration to another.
          </p>
          <p>
            Explore timeless Lucknowi pieces thoughtfully selected for
            modern wardrobes and unforgettable occasions.
          </p>
          <div class="btn-group">
            <a href="javascript:void(0)" class="btn btn-primary"
              >Explore the Collection</a
            >
            <a href="our-story.html" class="btn btn-outline-black"
              >Our Story</a
            >
          </div>
          <ul>
            <li>Delicate Embroidery</li>
            <li>Premium Fabrics</li>
            <li>Made to Be Cherished</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="product-secE">
    <div class="container">
      <div class="sec-head">
        <div class="heading">
          <span>Curated for You</span>
          <h3>You May <span>Also Like</span></h3>
          <p>
            Discover more Chikankari pieces selected to complement your
            style.
          </p>
        </div>
      </div>

      <div class="swiper-wrap">
        <div
          class="swiper fourSlider"
          data-mob="2"
          data-sm="2"
          data-lg="3"
          data-xl="4"
        >
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="prod_cart">
                <div class="prod-img">
                  <a href="product-detail.html" class="prod-link">
                    <img
                      src="{{ asset('assets/images/new/new2_8_11zon.png') }}"
                      alt="Embellished Chikankari 3-Piece Unstitched Suit - Emerald"
                      loading="lazy"
                    />
                    <img
                      src="{{ asset('assets/images/new/new2h_7_11zon.png') }}"
                      alt=""
                      loading="lazy"
                    />
                  </a>
                  <span class="prod-badge">New</span>
                  <div class="prod-actions">
                    <button
                      type="button"
                      class="act-btn wish-btn"
                      aria-label="Wishlist"
                    >
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn quick-btn"
                      aria-label="Quick view"
                      data-model=".product-view-pop"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="prod-info">
                  <div class="prod-meta">
                    <span class="prod-cat">Embellished Chikankari</span>
                    <span class="prod-rate"
                      ><i class="fa-solid fa-star"></i> 4.9</span
                    >
                  </div>
                  <h5 class="prod-name">
                    <a href="product-detail.html"
                      >Embellished Chikankari 3-Piece Unstitched Suit -
                      Emerald</a
                    >
                  </h5>
                  <div class="prod-price">
                    <span class="price-now">₹14,999</span>
                    <span class="price-old">₹17,999</span>
                    <span class="price-off">17% OFF</span>
                  </div>
                  <p class="prod-save">You save ₹3,000</p>
                  <div class="prod-btns">
                    <button
                      type="button"
                      data-id="SKU-C17"
                      data-name="Embellished Chikankari 3-Piece Unstitched Suit - Emerald"
                      data-toast-title="Added to Cart"
                      data-toast-text="Embellished Chikankari 3-Piece Unstitched Suit - Emerald has been added to your cart."
                      data-toast-type="success"
                      class="btn btn-outline-black prod-cta"
                    >
                      Add to Cart
                    </button>
                    <a
                      href="product-detail.html"
                      class="btn btn-primary prod-cta"
                      >Buy Now</a
                    >
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="prod_cart">
                <div class="prod-img">
                  <a href="product-detail.html" class="prod-link">
                    <img
                      src="{{ asset('assets/images/new/new3_6_11zon.png') }}"
                      alt="Sequins Work Chikankari Unstitched Suit - Rose Gold"
                      loading="lazy"
                    />
                    <img
                      src="{{ asset('assets/images/new/new3h_5_11zon.png') }}"
                      alt=""
                      loading="lazy"
                    />
                  </a>
                  <span class="prod-badge">New</span>
                  <div class="prod-actions">
                    <button
                      type="button"
                      class="act-btn wish-btn"
                      aria-label="Wishlist"
                    >
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn quick-btn"
                      aria-label="Quick view"
                      data-model=".product-view-pop"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="prod-info">
                  <div class="prod-meta">
                    <span class="prod-cat">Sequins Work</span>
                    <span class="prod-rate"
                      ><i class="fa-solid fa-star"></i> 4.8</span
                    >
                  </div>
                  <h5 class="prod-name">
                    <a href="product-detail.html"
                      >Sequins Work Chikankari Unstitched Suit - Rose
                      Gold</a
                    >
                  </h5>
                  <div class="prod-price">
                    <span class="price-now">₹10,999</span>
                    <span class="price-old">₹12,999</span>
                    <span class="price-off">15% OFF</span>
                  </div>
                  <p class="prod-save">You save ₹2,000</p>
                  <div class="prod-btns">
                    <button
                      type="button"
                      data-id="SKU-C8"
                      data-name="Sequins Work Chikankari Unstitched Suit - Rose Gold"
                      data-toast-title="Added to Cart"
                      data-toast-text="Sequins Work Chikankari Unstitched Suit - Rose Gold has been added to your cart."
                      data-toast-type="success"
                      class="btn btn-outline-black prod-cta"
                    >
                      Add to Cart
                    </button>
                    <a
                      href="product-detail.html"
                      class="btn btn-primary prod-cta"
                      >Buy Now</a
                    >
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="prod_cart">
                <div class="prod-img">
                  <a href="product-detail.html" class="prod-link">
                    <img
                      src="{{ asset('assets/images/new/new4_4_11zon.png') }}"
                      alt="Mirror Work Chikankari Party Wear Unstitched Suit - Midnight Blue"
                      loading="lazy"
                    />
                    <img
                      src="{{ asset('assets/images/new/new4h_3_11zon.png') }}"
                      alt=""
                      loading="lazy"
                    />
                  </a>
                  <span class="prod-badge">New</span>
                  <div class="prod-actions">
                    <button
                      type="button"
                      class="act-btn wish-btn"
                      aria-label="Wishlist"
                    >
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn quick-btn"
                      aria-label="Quick view"
                      data-model=".product-view-pop"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="prod-info">
                  <div class="prod-meta">
                    <span class="prod-cat">Party Wear</span>
                    <span class="prod-rate"
                      ><i class="fa-solid fa-star"></i> 4.7</span
                    >
                  </div>
                  <h5 class="prod-name">
                    <a href="product-detail.html"
                      >Mirror Work Chikankari Party Wear Unstitched Suit -
                      Midnight Blue</a
                    >
                  </h5>
                  <div class="prod-price">
                    <span class="price-now">₹9,799</span>
                    <span class="price-old">₹11,999</span>
                    <span class="price-off">18% OFF</span>
                  </div>
                  <p class="prod-save">You save ₹2,200</p>
                  <div class="prod-btns">
                    <button
                      type="button"
                      data-id="SKU-C18"
                      data-name="Mirror Work Chikankari Party Wear Unstitched Suit - Midnight Blue"
                      data-toast-title="Added to Cart"
                      data-toast-text="Mirror Work Chikankari Party Wear Unstitched Suit - Midnight Blue has been added to your cart."
                      data-toast-type="success"
                      class="btn btn-outline-black prod-cta"
                    >
                      Add to Cart
                    </button>
                    <a
                      href="product-detail.html"
                      class="btn btn-primary prod-cta"
                      >Buy Now</a
                    >
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="prod_cart">
                <div class="prod-img">
                  <a href="product-detail.html" class="prod-link">
                    <img
                      src="{{ asset('assets/images/new/new5_2_11zon.png') }}"
                      alt="Chikankari Haldi and Mehendi Unstitched Suit - Mustard"
                      loading="lazy"
                    />
                    <img
                      src="{{ asset('assets/images/new/new5h_1_11zon.png') }}"
                      alt=""
                      loading="lazy"
                    />
                  </a>
                  <span class="prod-badge">New</span>
                  <div class="prod-actions">
                    <button
                      type="button"
                      class="act-btn wish-btn"
                      aria-label="Wishlist"
                    >
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn quick-btn"
                      aria-label="Quick view"
                      data-model=".product-view-pop"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="prod-info">
                  <div class="prod-meta">
                    <span class="prod-cat">Haldi &amp; Mehendi</span>
                    <span class="prod-rate"
                      ><i class="fa-solid fa-star"></i> 4.6</span
                    >
                  </div>
                  <h5 class="prod-name">
                    <a href="product-detail.html"
                      >Chikankari Haldi &amp; Mehendi Unstitched Suit -
                      Mustard</a
                    >
                  </h5>
                  <div class="prod-price">
                    <span class="price-now">₹8,299</span>
                    <span class="price-old">₹9,999</span>
                    <span class="price-off">17% OFF</span>
                  </div>
                  <p class="prod-save">You save ₹1,700</p>
                  <div class="prod-btns">
                    <button
                      type="button"
                      data-id="SKU-C19"
                      data-name="Chikankari Haldi &amp; Mehendi Unstitched Suit - Mustard"
                      data-toast-title="Added to Cart"
                      data-toast-text="Chikankari Haldi &amp; Mehendi Unstitched Suit - Mustard has been added to your cart."
                      data-toast-type="success"
                      class="btn btn-outline-black prod-cta"
                    >
                      Add to Cart
                    </button>
                    <a
                      href="product-detail.html"
                      class="btn btn-primary prod-cta"
                      >Buy Now</a
                    >
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="prod_cart">
                <div class="prod-img">
                  <a href="product-detail.html" class="prod-link">
                    <img
                      src="{{ asset('assets/images/new/oriza-img5_6_11zon.png') }}"
                      alt="Paisley Buta Chikankari 3-Piece Unstitched Suit - Peach"
                      loading="lazy"
                    />
                    <img
                      src="{{ asset('assets/images/new/oriza-img5h_5_11zon.png') }}"
                      alt=""
                      loading="lazy"
                    />
                  </a>
                  <span class="prod-badge">20% OFF</span>
                  <div class="prod-actions">
                    <button
                      type="button"
                      class="act-btn wish-btn"
                      aria-label="Wishlist"
                    >
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn quick-btn"
                      aria-label="Quick view"
                      data-model=".product-view-pop"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="prod-info">
                  <div class="prod-meta">
                    <span class="prod-cat">Paisley / Buta</span>
                    <span class="prod-rate"
                      ><i class="fa-solid fa-star"></i> 4.6</span
                    >
                  </div>
                  <h5 class="prod-name">
                    <a href="product-detail.html"
                      >Paisley Buta Chikankari 3-Piece Unstitched Suit -
                      Peach</a
                    >
                  </h5>
                  <div class="prod-price">
                    <span class="price-now">₹4,999</span>
                    <span class="price-old">₹6,249</span>
                  </div>
                  <p class="prod-save">You save ₹1,250</p>
                  <div class="prod-btns">
                    <button
                      type="button"
                      data-id="SKU-C20"
                      data-name="Paisley Buta Chikankari 3-Piece Unstitched Suit - Peach"
                      data-toast-title="Added to Cart"
                      data-toast-text="Paisley Buta Chikankari 3-Piece Unstitched Suit - Peach has been added to your cart."
                      data-toast-type="success"
                      class="btn btn-outline-black prod-cta"
                    >
                      Add to Cart
                    </button>
                    <a
                      href="product-detail.html"
                      class="btn btn-primary prod-cta"
                      >Buy Now</a
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="swiper-group">
          <button type="button" class="btn-prev" aria-label="Previous">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <path d="M15 5l-7 7 7 7" />
            </svg>
          </button>
          <button type="button" class="btn-next" aria-label="Next">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <path d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="home-secM texture">
    <div class="container">
      <div class="news-box">
        <div class="news-img">
          <img
            src="{{ asset('assets/images/new/newslater.png') }}"
            alt=""
            loading="lazy"
            onerror="this.remove()"
          />
        </div>

        <div class="news-content">
          <div class="heading">
            <span class="news-eyebrow">Newsletter</span>
            <h3>A Little Elegance in Your Inbox</h3>
            <p>
              Be the first to discover new collections, exclusive offers and
              the latest from Orizaa.
            </p>
          </div>

          <form class="form" action="#" method="post">
@csrf
            <div class="news-row">
              <div class="form-group">
                <input
                  type="email"
                  id="newsEmail"
                  name="email"
                  placeholder=" "
                  required
                />
                <label for="newsEmail">Enter your email address</label>
              </div>
              <button type="submit" class="news-btn">
                Join the Orizaa List
              </button>
            </div>
          </form>

          <ul class="news-perks">
            <li>New arrivals first</li>
            <li>Members-only offers</li>
            <li>Styling inspiration</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

<!-- ===================== FILTER POP ===================== -->
<div class="model filter-pop">
  <button type="button" class="close" aria-label="Close filter">
    <svg
      width="26"
      height="26"
      viewBox="0 0 26 26"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
    >
      <path
        d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
      />
    </svg>
  </button>
  <div class="model-body">
    <div class="title">
      <h4>Filter By</h4>
    </div>

    <div class="f-groups">
      <details class="f-group" open>
        <summary>
          Suit Type <i class="fa-solid fa-chevron-down"></i>
        </summary>
        <ul class="f-list">
          <li>
            <label
              ><input type="checkbox" name="SareeType" value="chikankari" />
              Chikankari</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="SareeType" value="anarkali" />
              Anarkali</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="SareeType" value="sharara" />
              Sharara</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="SareeType" value="gharara" />
              Gharara</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="SareeType" value="palazzo" />
              Palazzo Set</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="SareeType" value="kurta-set" />
              Kurta Set</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="SareeType" value="lehenga" />
              Bridal &amp; Lehenga</label
            >
          </li>
        </ul>
      </details>

      <details class="f-group">
        <summary>Occasion <i class="fa-solid fa-chevron-down"></i></summary>
        <ul class="f-list">
          <li>
            <label
              ><input type="checkbox" name="Occasion" value="wedding" />
              Wedding</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Occasion" value="festive" />
              Festive</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Occasion" value="party" />
              Party</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Occasion" value="casual" />
              Casual</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Occasion" value="everyday" />
              Everyday</label
            >
          </li>
        </ul>
      </details>

      <details class="f-group">
        <summary>Colour <i class="fa-solid fa-chevron-down"></i></summary>
        <ul class="f-list">
          <li>
            <label
              ><input type="checkbox" name="Colour" value="ivory" />
              Ivory</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Colour" value="white" />
              White</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Colour" value="pink" />
              Pink</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Colour" value="peach" />
              Peach</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Colour" value="mint" />
              Mint</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Colour" value="blue" /> Powder
              Blue</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Colour" value="mustard" />
              Mustard</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Colour" value="wine" />
              Wine</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Colour" value="emerald" />
              Emerald</label
            >
          </li>
        </ul>
      </details>

      <details class="f-group">
        <summary>Price <i class="fa-solid fa-chevron-down"></i></summary>
        <ul class="f-list">
          <li>
            <label
              ><input type="checkbox" name="Price" value="0-5000" /> Under
              ₹5,000</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Price" value="5000-10000" />
              ₹5,000 – ₹10,000</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Price" value="10000-15000" />
              ₹10,000 – ₹15,000</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Price" value="15000-25000" />
              ₹15,000 – ₹25,000</label
            >
          </li>
          <li>
            <label
              ><input type="checkbox" name="Price" value="25000+" /> Above
              ₹25,000</label
            >
          </li>
        </ul>
      </details>
    </div>

    <div class="f-foot">
      <button type="button" class="btn btn-outline-primary">
        Clear All
      </button>
      <button type="button" class="btn btn-primary">Apply Filters</button>
    </div>
  </div>
</div>

<!-- ===================== SORT POP ===================== -->
<div class="model sort-pop">
  <button type="button" class="close" aria-label="Close sort">
    <svg
      width="26"
      height="26"
      viewBox="0 0 26 26"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
    >
      <path
        d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
      />
    </svg>
  </button>
  <div class="model-body">
    <div class="title">
      <h4>Sort By</h4>
    </div>
    <ul class="sort-list">
      <li>
        <label
          ><input type="radio" name="SortBy" value="recommended" checked />
          Recommended</label
        >
      </li>
      <li>
        <label
          ><input type="radio" name="SortBy" value="newest" /> New
          Arrivals</label
        >
      </li>
      <li>
        <label
          ><input type="radio" name="SortBy" value="sold" /> Best
          Selling</label
        >
      </li>
      <li>
        <label
          ><input type="radio" name="SortBy" value="low" /> Price: Low to
          High</label
        >
      </li>
      <li>
        <label
          ><input type="radio" name="SortBy" value="high" /> Price: High to
          Low</label
        >
      </li>
      <li>
        <label
          ><input type="radio" name="SortBy" value="rating" /> Customer
          Rating</label
        >
      </li>
    </ul>
  </div>
</div>

@endsection