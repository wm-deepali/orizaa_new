@extends('layouts.app')
@section('title', 'Product Detail | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/detail/detail.css') }}">
@endpush

@section('content')

 <section class="detail-secA">
<div class="container">
  <ul class="crumb">
    <li><a href="index.html">Home</a></li>
    <li><i class="fa-solid fa-chevron-right"></i></li>
    <li><a href="javascript:void(0)">All Collections</a></li>
    <li><i class="fa-solid fa-chevron-right"></i></li>
    <li><a href="javascript:void(0)">Chikankari Suits</a></li>
    <li><i class="fa-solid fa-chevron-right"></i></li>
    <li class="current">Mul Cotton Chikankari 3-Piece Unstitched Suit - White</li>
  </ul>

  <div class="detail-layout">
    <div class="detail-gallery">
      <div class="thumb-list">
        <button type="button" class="active" aria-label="View image 1"><img src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}" alt="" loading="lazy" /></button>
        <button type="button" aria-label="View image 2"><img src="{{ asset('assets/images/new/best-img-1h_21_11zon.png') }}" alt="" loading="lazy" /></button>
        <button type="button" aria-label="View image 3"><img src="{{ asset('assets/images/new/model1.png') }}" alt="" loading="lazy" /></button>
        <button type="button" aria-label="View image 4"><img src="{{ asset('assets/images/new/closer1.png') }}" alt="" loading="lazy" /></button>
        <button type="button" aria-label="View embroidery detail"><img src="{{ asset('assets/images/new/closer2.png') }}" alt="" loading="lazy" /></button>
      </div>

      <div class="gallery-main">
        <span class="gallery-tag">Bestseller</span>
        <div class="swiper detailMain">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <a href="{{ asset('assets/images/new/best-img1_22_11zon.png') }}" class="gallery-img glightbox" data-gallery="product"><img src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}" alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White" fetchpriority="high" /></a>
            </div>
            <div class="swiper-slide">
              <a href="{{ asset('assets/images/new/best-img-1h_21_11zon.png') }}" class="gallery-img glightbox" data-gallery="product"><img src="{{ asset('assets/images/new/best-img-1h_21_11zon.png') }}" alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White alternate view" loading="lazy" /></a>
            </div>
            <div class="swiper-slide">
              <a href="{{ asset('assets/images/new/model1.png') }}" class="gallery-img glightbox" data-gallery="product"><img src="{{ asset('assets/images/new/model1.png') }}" alt="Lucknowi chikankari embroidery detail on unstitched fabric" loading="lazy" /></a>
            </div>
            <div class="swiper-slide">
              <a href="{{ asset('assets/images/new/closer1.png') }}" class="gallery-img glightbox" data-gallery="product"><img src="{{ asset('assets/images/new/closer1.png') }}" alt="Tepchi stitch on a hand-embroidered Chikankari suit" loading="lazy" /></a>
            </div>
            <div class="swiper-slide">
              <a href="{{ asset('assets/images/new/closer2.png') }}" class="gallery-img glightbox" data-gallery="product"><img src="{{ asset('assets/images/new/closer2.png') }}" alt="Bakhiya shadow work on a Chikankari suit" loading="lazy" /></a>
            </div>
          </div>
        </div>
        <button type="button" class="g-prev" aria-label="Previous image"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" class="g-next" aria-label="Next image"><i class="fa-solid fa-chevron-right"></i></button>
        <span class="gallery-counter">01 / 05</span>
      </div>
    </div>

    <div class="detail-info">
      <span class="eyebrow">Lucknowi Chikankari</span>
      <h1>Mul Cotton Chikankari 3-Piece Unstitched Suit - White</h1>

      <div class="info-rate">
        <span class="rate-pill"><i class="fa-solid fa-star"></i> 4.8</span>
        <a href="#reviews" class="rate-count">124 Reviews</a>
        <span class="info-sku">SKU: SKU-C1</span>
      </div>

      <div class="info-price">
        <span class="price-now">₹6,499</span>
        <span class="price-old">₹7,999</span>
        <span class="price-off">19% OFF</span>
        <p class="price-tax">Inclusive of all taxes · You save ₹1,500</p>
      </div>

      <p class="info-desc">A hand-embroidered Lucknowi Chikankari unstitched set in soft Mul Cotton, white-on-white. Hand-embroidered in Lucknow and ready to be tailored your way.</p>

      <ul class="info-facts">
        <li><small>Fabric</small><b>Mul Cotton</b></li>
        <li><small>Work</small><b>Hand Chikankari</b></li>
        <li><small>Set Includes</small><b>3-Piece Unstitched Suit</b></li>
        <li><small>Style</small><b>White-on-White</b></li>
      </ul>

      <div class="opt-group">
        <div class="opt-head"><span>Colour</span><b class="opt-value" id="colorName">White</b></div>
        <div class="opt-swatches">
          <label class="opt-swatch" title="White"><input type="radio" name="color" value="white" data-name="White" checked /><span style="--c: #ffffff"></span></label>
          <label class="opt-swatch" title="Pink"><input type="radio" name="color" value="pink" data-name="Pink" /><span style="--c: #f1c4cc"></span></label>
          <label class="opt-swatch" title="Black"><input type="radio" name="color" value="black" data-name="Black" /><span style="--c: #1a1a1a"></span></label>
          <label class="opt-swatch" title="Green"><input type="radio" name="color" value="green" data-name="Green" /><span style="--c: #bfe0cf"></span></label>
          <label class="opt-swatch" title="Lavender"><input type="radio" name="color" value="lavender" data-name="Lavender" /><span style="--c: #d6c8e8"></span></label>
          <label class="opt-swatch" title="Maroon"><input type="radio" name="color" value="maroon" data-name="Maroon" /><span style="--c: #7a1f2b"></span></label>
          <label class="opt-swatch" title="Sky Blue"><input type="radio" name="color" value="blue" data-name="Sky Blue" /><span style="--c: #b9d3ea"></span></label>
          <label class="opt-swatch" title="Peach"><input type="radio" name="color" value="peach" data-name="Peach" /><span style="--c: #f4c7a8"></span></label>
        </div>
      </div>

      <div class="opt-group">
        <div class="opt-head">
          <span>Set</span><b class="opt-value" id="sizeName">3-Piece</b>
          <button type="button" class="size-guide" data-model=".size-pop"><i class="fa-solid fa-ruler"></i> Size Chart</button>
        </div>
        <div class="opt-sizes">
          <label class="opt-size"><input type="radio" name="size" value="2-piece" /><span>2-Piece</span></label>
          <label class="opt-size"><input type="radio" name="size" value="3-piece" checked /><span>3-Piece</span></label>
          <label class="opt-size"><input type="radio" name="size" value="with-dupatta" /><span>With Dupatta</span></label>
        </div>
        <p class="opt-note"><i class="fa-solid fa-circle-info"></i> Unstitched set, tailored your way. Check the size chart and compare it with your own measurements. Between two sizes? Choose the larger one.</p>
      </div>

      <div class="opt-group">
        <label class="opt-switch">
          <input type="checkbox" name="made_to_measure" value="yes" />
          <span class="os-text">Tailored Your Way<small>Get this unstitched set stitched to your measurements</small></span>
          <strong>+ ₹699</strong>
          <span class="os-track"></span>
        </label>
      </div>

      <p class="info-stock"><i class="fa-solid fa-circle"></i><b>In Stock</b><em>Only 4 sets left in White</em></p>

      <div class="info-actions">
        <div class="act-top">
          <div class="qty-box">
            <button type="button" class="qty-minus" aria-label="Decrease quantity"><i class="fa-solid fa-minus"></i></button>
            <input type="text" class="qty-input" value="1" readonly aria-label="Quantity" />
            <button type="button" class="qty-plus" aria-label="Increase quantity"><i class="fa-solid fa-plus"></i></button>
          </div>
        </div>

        <div class="act-row">
          <button type="button" data-id="SKU-C1" data-name="Mul Cotton Chikankari 3-Piece Unstitched Suit - White" data-toast-title="Added to Cart" data-toast-text="Mul Cotton Chikankari 3-Piece Unstitched Suit - White has been added to your cart." data-toast-type="success" class="btn btn-primary">Add to Cart</button>
          <a href="https://wa.me/919911645425" target="_blank" rel="noopener" class="btn btn-primary btn-wa"><i class="fa-brands fa-whatsapp"></i><span>WhatsApp</span></a>
          <button type="button" class="wish-link wish-icon" aria-label="Add to Wishlist"><i class="fa-regular fa-heart"></i></button>
        </div>

        <div class="act-btns">
          <a href="cart.html" class="btn btn-primary">Buy Now</a>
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
        <form class="pin-form" action="#" method="post">
@csrf
          <input type="text" name="pincode" inputmode="numeric" maxlength="6" placeholder="Enter your pincode" aria-label="Pincode" />
          <button type="submit">Check</button>
        </form>
        <p class="pin-result"><i class="fa-solid fa-circle-info"></i><span>Enter your pincode to see delivery time and COD availability.</span></p>
        <ul class="del-points">
          <li><i class="fa-solid fa-truck-fast"></i> Free shipping on orders above ₹2,999</li>
          <li><i class="fa-solid fa-hand-holding-dollar"></i> Cash on Delivery on selected pincodes</li>
          <li><i class="fa-solid fa-arrow-right-arrow-left"></i> Easy 7-day return and exchange</li>
        </ul>
      </div>

      <div class="info-offers">
        <div class="offers-head"><h5>Offers &amp; Coupons</h5></div>
        <div class="offer-row">
          <span class="offer-ico"><i class="fa-solid fa-tag"></i></span>
          <div class="offer-text"><b>Save 10%</b><p>On your first order.</p></div>
          <button type="button" class="coupon-copy" data-copy="ORIAZA10" aria-label="Copy coupon code">
            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="11" height="11" rx="2" /><path d="M5 15V6a2 2 0 012-2h9" /></svg>
            <span>ORIAZA10</span>
          </button>
        </div>
        <div class="offer-row">
          <span class="offer-ico"><i class="fa-solid fa-building-columns"></i></span>
          <div class="offer-text"><b>Save 20%</b><p>On orders above ₹10,000.</p></div>
          <button type="button" class="coupon-copy" data-copy="ORIAZA20" aria-label="Copy coupon code">
            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="11" height="11" rx="2" /><path d="M5 15V6a2 2 0 012-2h9" /></svg>
            <span>ORIAZA20</span>
          </button>
        </div>
      </div>

      <ul class="info-perks">
        <li><i class="fa-solid fa-gem"></i><div><b>Hand Embroidered</b><p>Worked by skilled Lucknowi artisans.</p></div></li>
        <li><i class="fa-solid fa-shield-halved"></i><div><b>Secure Payments</b><p>Safe and trusted checkout.</p></div></li>
        <li><i class="fa-solid fa-arrow-right-arrow-left"></i><div><b>Easy Returns</b><p>7-day return and exchange.</p></div></li>
        <li><i class="fa-solid fa-truck-fast"></i><div><b>Pan-India Delivery</b><p>Reliable and tracked.</p></div></li>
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
        <div class="accordion-item active">
          <button type="button" class="accordion-header"><h4>Product Details</h4><span class="accordion-icon">+</span></button>
          <div class="accordion-content">
            <ul class="spec-list">
              <li><span>Fabric</span><b>Mul Cotton</b></li>
              <li><span>Work</span><b>Hand Chikankari</b></li>
              <li><span>Set Includes</span><b>3-Piece Unstitched Suit</b></li>
              <li><span>Style</span><b>White-on-White</b></li>
              <li><span>Colour</span><b>White</b></li>
              <li><span>Type</span><b>Unstitched, tailored your way</b></li>
              <li><span>Collection</span><b>Customer Favourites</b></li>
              <li><span>Origin</span><b>Lucknow, India</b></li>
            </ul>
          </div>
        </div>

        <div class="accordion-item">
          <button type="button" class="accordion-header"><h4>Embroidery &amp; Fabric</h4><span class="accordion-icon">+</span></button>
          <div class="accordion-content">
            <p>Chikankari is a traditional hand embroidery from Lucknow, worked with fine thread on soft fabrics like cotton, mulmul and georgette. Each piece is stitched by skilled artisans, which is why no two outfits are exactly alike.</p>
          </div>
        </div>

        <div class="accordion-item">
          <button type="button" class="accordion-header"><h4>Size &amp; Fit</h4><span class="accordion-icon">+</span></button>
          <div class="accordion-content">
            <ul class="info-points">
              <li>This is an unstitched set, tailored your way to your own measurements.</li>
              <li>Please check the size chart and compare it with your own measurements.</li>
              <li>If you are between two sizes, choose the larger one for a more comfortable fit.</li>
            </ul>
            <button type="button" class="policy-link" data-model=".size-pop">Open Size Guide <i class="fa-solid fa-arrow-right-long"></i></button>
          </div>
        </div>

        <div class="accordion-item">
          <button type="button" class="accordion-header"><h4>Care Instructions</h4><span class="accordion-icon">+</span></button>
          <div class="accordion-content">
            <ul class="info-points">
              <li>Dry clean for the first wash.</li>
              <li>Later, hand wash gently in cold water with a mild detergent.</li>
              <li>Dry in shade and iron on the reverse side at low heat.</li>
              <li>Store folded in a muslin cloth.</li>
            </ul>
          </div>
        </div>

        <div class="accordion-item">
          <button type="button" class="accordion-header"><h4>Shipping &amp; Delivery</h4><span class="accordion-icon">+</span></button>
          <div class="accordion-content">
            <ul class="info-points">
              <li>Dispatch within 2–4 working days.</li>
              <li>Delivery in 3–7 working days depending on location.</li>
              <li>Tailored orders dispatch in 7–9 days.</li>
              <li>A tracking link is shared by email and SMS.</li>
            </ul>
          </div>
        </div>

        <div class="accordion-item">
          <button type="button" class="accordion-header"><h4>Returns &amp; Exchange</h4><span class="accordion-icon">+</span></button>
          <div class="accordion-content">
            <p>Unused items with original tags can be returned or exchanged within 7 days of delivery. Tailored pieces are not eligible for return.</p>
          </div>
        </div>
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
        <li><span class="step-no">01</span><div><b>Tepchi: The Foundation Stitch</b><p>A fine running stitch worked on the surface, the first step of most Chikankari motifs.</p></div></li>
        <li><span class="step-no">02</span><div><b>Shadow Work</b><p>Stitched on the reverse side so a soft, shadowy outline shows through on the front.</p></div></li>
        <li><span class="step-no">03</span><div><b>The Lace-Like Net</b><p>Fabric threads are gently drawn apart, never cut, to form tiny net-like openings.</p></div></li>
      </ol>
      <ul class="craft-stats">
        <li><b>Lucknow</b><small>Handcrafted origin</small></li>
        <li><b>3-Piece</b><small>Unstitched set</small></li>
        <li><b>Mul Cotton</b><small>Soft, breathable fabric</small></li>
      </ul>
    </div>
    <div class="craft-visual">
      <figure class="craft-photo">
        <img src="{{ asset('assets/images/new/model1.png') }}" alt="Lucknowi chikankari embroidery detail on unstitched fabric" loading="lazy" />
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

  <div class="review-summary">
    <div class="rs-score">
      <b>4.8</b><span>/ 5</span>
      <div class="rs-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
      <p>Based on 124 reviews</p>
    </div>
    <ul class="rs-bars">
      <li><span>5 <i class="fa-solid fa-star"></i></span><div class="bar"><i style="width: 82%"></i></div><em>102</em></li>
      <li><span>4 <i class="fa-solid fa-star"></i></span><div class="bar"><i style="width: 12%"></i></div><em>15</em></li>
      <li><span>3 <i class="fa-solid fa-star"></i></span><div class="bar"><i style="width: 4%"></i></div><em>5</em></li>
      <li><span>2 <i class="fa-solid fa-star"></i></span><div class="bar"><i style="width: 1%"></i></div><em>1</em></li>
      <li><span>1 <i class="fa-solid fa-star"></i></span><div class="bar"><i style="width: 1%"></i></div><em>1</em></li>
    </ul>
    <div class="rs-fit">
      <h5>How does it fit?</h5>
      <div class="fit-meter"><i style="width: 78%"></i><i style="width: 14%"></i><i style="width: 8%"></i></div>
      <ul class="fit-legend">
        <li><span></span>True to size <em>78%</em></li>
        <li><span></span>Runs small <em>14%</em></li>
        <li><span></span>Runs large <em>8%</em></li>
      </ul>
      <button type="button" class="btn btn-primary" data-model=".review-pop">Write a Review</button>
    </div>
  </div>

  <div class="review-photos">
    <h5>Customer Photos <span>(38)</span></h5>
    <div class="rp-grid">
      <a href="{{ asset('assets/images/new/best-img1_22_11zon.png') }}" class="rp-item glightbox" data-gallery="customer-photos"><img src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}" alt="Customer photo 1" loading="lazy" /></a>
      <a href="{{ asset('assets/images/new/best-img-1h_21_11zon.png') }}" class="rp-item glightbox" data-gallery="customer-photos"><img src="{{ asset('assets/images/new/best-img-1h_21_11zon.png') }}" alt="Customer photo 2" loading="lazy" /></a>
      <a href="{{ asset('assets/images/new/model1.png') }}" class="rp-item glightbox" data-gallery="customer-photos"><img src="{{ asset('assets/images/new/model1.png') }}" alt="Customer photo 3" loading="lazy" /></a>
      <a href="{{ asset('assets/images/new/model1-c.png') }}" class="rp-item glightbox" data-gallery="customer-photos"><img src="{{ asset('assets/images/new/model1-c.png') }}" alt="Customer photo 4" loading="lazy" /></a>
      <a href="{{ asset('assets/images/new/closer1.png') }}" class="rp-item glightbox" data-gallery="customer-photos"><img src="{{ asset('assets/images/new/closer1.png') }}" alt="Customer photo 5" loading="lazy" /></a>
      <a href="{{ asset('assets/images/new/closer2.png') }}" class="rp-item more glightbox" data-gallery="customer-photos"><img src="{{ asset('assets/images/new/closer2.png') }}" alt="More customer photos" loading="lazy" /><span>+33</span></a>
    </div>
  </div>

  <div class="review-bar">
    <ul class="tab-nav">
      <li class="active" data-tab="1">All (124)</li>
      <li data-tab="2">With Photos (38)</li>
      <li data-tab="3">5 Star (102)</li>
    </ul>
    <div class="review-sort">
      <select aria-label="Sort reviews">
        <option>Most Recent</option>
        <option>Most Helpful</option>
        <option>Highest Rating</option>
        <option>Lowest Rating</option>
      </select>
    </div>
  </div>

  <div class="tab-nav-content">
    <!-- TAB 1 -->
    <div class="tabs active" data-tab="1">
      <div class="swiper-wrap">
        <div class="swiper fourSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="rev-card">
                <div class="rev-top"><span class="rev-avatar">PS</span><div><h5>Priya Sharma</h5><span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span></div></div>
                <div class="rev-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <h6>The embroidery is even finer in person</h6>
                <p>The chikankari work on my saree is so fine and delicate. The fabric feels soft, and I got compliments all evening at my cousin's wedding.</p>
                <ul class="rev-meta"><li>Set: 3-Piece</li><li>Colour: White</li></ul>
                <div class="rev-photos">
                  <a href="{{ asset('assets/images/new/best-img1_22_11zon.png') }}" class="glightbox" data-gallery="rv-a1"><img src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}" alt="Review photo" loading="lazy" /></a>
                  <a href="{{ asset('assets/images/new/best-img-1h_21_11zon.png') }}" class="glightbox" data-gallery="rv-a1"><img src="{{ asset('assets/images/new/best-img-1h_21_11zon.png') }}" alt="Review photo" loading="lazy" /></a>
                </div>
                <div class="rev-foot"><span class="rev-date">October 2026</span><button type="button" class="rv-helpful"><i class="fa-regular fa-thumbs-up"></i> Helpful (12)</button></div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="rev-card">
                <div class="rev-top"><span class="rev-avatar">NV</span><div><h5>Neha Verma</h5><span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span></div></div>
                <div class="rev-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <h6>Colour exactly like the photos</h6>
                <p>Packaging was neat and the stitching is spotless. The colour looked exactly like the photos, and the fit was perfect without any alteration.</p>
                <ul class="rev-meta"><li>Set: 2-Piece</li><li>Colour: Green</li></ul>
                <div class="rev-photos">
                  <a href="{{ asset('assets/images/new/model1.png') }}" class="glightbox" data-gallery="rv-a2"><img src="{{ asset('assets/images/new/model1.png') }}" alt="Review photo" loading="lazy" /></a>
                </div>
                <div class="rev-foot"><span class="rev-date">October 2026</span><button type="button" class="rv-helpful"><i class="fa-regular fa-thumbs-up"></i> Helpful (8)</button></div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="rev-card">
                <div class="rev-top"><span class="rev-avatar">AK</span><div><h5>Ayesha Khan</h5><span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span></div></div>
                <div class="rev-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i></div>
                <h6>Comfortable all day</h6>
                <p>Lovely embroidery and very comfortable to wear all day. Delivery took a day longer than expected, but the quality made up for it.</p>
                <ul class="rev-meta"><li>Set: With Dupatta</li><li>Colour: Peach</li></ul>
                <div class="rev-foot"><span class="rev-date">September 2026</span><button type="button" class="rv-helpful"><i class="fa-regular fa-thumbs-up"></i> Helpful (5)</button></div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="rev-card">
                <div class="rev-top"><span class="rev-avatar">RM</span><div><h5>Ritu Malhotra</h5><span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span></div></div>
                <div class="rev-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <h6>Perfect for festive days</h6>
                <p>Bought this unstitched set for Diwali puja. Soft, light and it still looked crisp after hours of sitting. Tailored your way, it fit me beautifully.</p>
                <ul class="rev-meta"><li>Set: 3-Piece</li><li>Colour: Lavender</li></ul>
                <div class="rev-photos">
                  <a href="{{ asset('assets/images/new/closer1.png') }}" class="glightbox" data-gallery="rv-a4"><img src="{{ asset('assets/images/new/closer1.png') }}" alt="Review photo" loading="lazy" /></a>
                  <a href="{{ asset('assets/images/new/closer2.png') }}" class="glightbox" data-gallery="rv-a4"><img src="{{ asset('assets/images/new/closer2.png') }}" alt="Review photo" loading="lazy" /></a>
                </div>
                <div class="rev-foot"><span class="rev-date">September 2026</span><button type="button" class="rv-helpful"><i class="fa-regular fa-thumbs-up"></i> Helpful (9)</button></div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-group">
          <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7" /></svg></button>
          <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7" /></svg></button>
        </div>
      </div>
    </div>

    <!-- TAB 2 -->
    <div class="tabs" data-tab="2">
      <div class="swiper-wrap">
        <div class="swiper fourSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="rev-card">
                <div class="rev-top"><span class="rev-avatar">PS</span><div><h5>Priya Sharma</h5><span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span></div></div>
                <div class="rev-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <h6>The embroidery is even finer in person</h6>
                <p>The chikankari work on my saree is so fine and delicate. The fabric feels soft, and I got compliments all evening at my cousin's wedding.</p>
                <ul class="rev-meta"><li>Set: 3-Piece</li><li>Colour: White</li></ul>
                <div class="rev-photos">
                  <a href="{{ asset('assets/images/new/best-img1_22_11zon.png') }}" class="glightbox" data-gallery="rv-b1"><img src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}" alt="Review photo" loading="lazy" /></a>
                  <a href="{{ asset('assets/images/new/best-img-1h_21_11zon.png') }}" class="glightbox" data-gallery="rv-b1"><img src="{{ asset('assets/images/new/best-img-1h_21_11zon.png') }}" alt="Review photo" loading="lazy" /></a>
                </div>
                <div class="rev-foot"><span class="rev-date">October 2026</span><button type="button" class="rv-helpful"><i class="fa-regular fa-thumbs-up"></i> Helpful (12)</button></div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="rev-card">
                <div class="rev-top"><span class="rev-avatar">NV</span><div><h5>Neha Verma</h5><span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span></div></div>
                <div class="rev-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <h6>Colour exactly like the photos</h6>
                <p>Packaging was neat and the stitching is spotless. The colour looked exactly like the photos, and the fit was perfect without any alteration.</p>
                <ul class="rev-meta"><li>Set: 2-Piece</li><li>Colour: Green</li></ul>
                <div class="rev-photos">
                  <a href="{{ asset('assets/images/new/model1.png') }}" class="glightbox" data-gallery="rv-b2"><img src="{{ asset('assets/images/new/model1.png') }}" alt="Review photo" loading="lazy" /></a>
                </div>
                <div class="rev-foot"><span class="rev-date">October 2026</span><button type="button" class="rv-helpful"><i class="fa-regular fa-thumbs-up"></i> Helpful (8)</button></div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="rev-card">
                <div class="rev-top"><span class="rev-avatar">RM</span><div><h5>Ritu Malhotra</h5><span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span></div></div>
                <div class="rev-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <h6>Perfect for festive days</h6>
                <p>Bought this unstitched set for Diwali puja. Soft, light and it still looked crisp after hours of sitting. Tailored your way, it fit me beautifully.</p>
                <ul class="rev-meta"><li>Set: 3-Piece</li><li>Colour: Lavender</li></ul>
                <div class="rev-photos">
                  <a href="{{ asset('assets/images/new/closer1.png') }}" class="glightbox" data-gallery="rv-b3"><img src="{{ asset('assets/images/new/closer1.png') }}" alt="Review photo" loading="lazy" /></a>
                  <a href="{{ asset('assets/images/new/closer2.png') }}" class="glightbox" data-gallery="rv-b3"><img src="{{ asset('assets/images/new/closer2.png') }}" alt="Review photo" loading="lazy" /></a>
                </div>
                <div class="rev-foot"><span class="rev-date">September 2026</span><button type="button" class="rv-helpful"><i class="fa-regular fa-thumbs-up"></i> Helpful (9)</button></div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-group">
          <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7" /></svg></button>
          <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7" /></svg></button>
        </div>
      </div>
    </div>

    <!-- TAB 3 -->
    <div class="tabs" data-tab="3">
      <div class="swiper-wrap">
        <div class="swiper fourSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="rev-card">
                <div class="rev-top"><span class="rev-avatar">PS</span><div><h5>Priya Sharma</h5><span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span></div></div>
                <div class="rev-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <h6>The embroidery is even finer in person</h6>
                <p>The chikankari work on my saree is so fine and delicate. The fabric feels soft, and I got compliments all evening at my cousin's wedding.</p>
                <ul class="rev-meta"><li>Set: 3-Piece</li><li>Colour: White</li></ul>
                <div class="rev-foot"><span class="rev-date">October 2026</span><button type="button" class="rv-helpful"><i class="fa-regular fa-thumbs-up"></i> Helpful (12)</button></div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="rev-card">
                <div class="rev-top"><span class="rev-avatar">NV</span><div><h5>Neha Verma</h5><span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span></div></div>
                <div class="rev-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <h6>Colour exactly like the photos</h6>
                <p>Packaging was neat and the stitching is spotless. The colour looked exactly like the photos, and the fit was perfect without any alteration.</p>
                <ul class="rev-meta"><li>Set: 2-Piece</li><li>Colour: Green</li></ul>
                <div class="rev-foot"><span class="rev-date">October 2026</span><button type="button" class="rv-helpful"><i class="fa-regular fa-thumbs-up"></i> Helpful (8)</button></div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="rev-card">
                <div class="rev-top"><span class="rev-avatar">RM</span><div><h5>Ritu Malhotra</h5><span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span></div></div>
                <div class="rev-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <h6>Perfect for festive days</h6>
                <p>Bought this unstitched set for Diwali puja. Soft, light and it still looked crisp after hours of sitting. Tailored your way, it fit me beautifully.</p>
                <ul class="rev-meta"><li>Set: 3-Piece</li><li>Colour: Lavender</li></ul>
                <div class="rev-foot"><span class="rev-date">September 2026</span><button type="button" class="rv-helpful"><i class="fa-regular fa-thumbs-up"></i> Helpful (9)</button></div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-group">
          <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7" /></svg></button>
          <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7" /></svg></button>
        </div>
      </div>
    </div>
  </div>
</div>
  </section>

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
        <div class="swiper-slide">
          <div class="prod_cart">
            <div class="prod-img">
              <a href="product-detail.html" class="prod-link"><img src="{{ asset('assets/images/new/best-img2_20_11zon.png') }}" alt="Georgette Mukaish Chikankari Unstitched Suit - Pink" loading="lazy" /><img src="{{ asset('assets/images/new/best-img-2h_19_11zon.png') }}" alt="" loading="lazy" /></a>
              <span class="prod-badge">Bestseller</span>
              <div class="prod-actions">
                <button type="button" class="act-btn wish-btn" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                <button type="button" class="act-btn quick-btn" aria-label="Quick view" data-model=".product-view-pop"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="prod-info">
              <div class="prod-meta"><span class="prod-cat">Mukaish Work</span><span class="prod-rate"><i class="fa-solid fa-star"></i> 4.7</span></div>
              <h5 class="prod-name"><a href="product-detail.html">Georgette Mukaish Chikankari Unstitched Suit - Pink</a></h5>
              <div class="prod-price"><span class="price-now">₹8,999</span><span class="price-old">₹10,999</span><span class="price-off">18% OFF</span></div>
              <p class="prod-save">You save ₹2,000</p>
              <div class="prod-btns">
                <button type="button" data-id="SKU-C2" data-name="Georgette Mukaish Chikankari Unstitched Suit - Pink" data-toast-title="Added to Cart" data-toast-text="Georgette Mukaish Chikankari Unstitched Suit - Pink has been added to your cart." data-toast-type="success" class="btn btn-outline-black prod-cta">Add to Cart</button>
                <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="prod_cart">
            <div class="prod-img">
              <a href="product-detail.html" class="prod-link"><img src="{{ asset('assets/images/new/best-img3_18_11zon.png') }}" alt="Designer Chikankari 3-Piece Unstitched Suit - Black" loading="lazy" /><img src="{{ asset('assets/images/new/best-img-3h_17_11zon.png') }}" alt="" loading="lazy" /></a>
              <span class="prod-badge">Bestseller</span>
              <div class="prod-actions">
                <button type="button" class="act-btn wish-btn" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                <button type="button" class="act-btn quick-btn" aria-label="Quick view" data-model=".product-view-pop"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="prod-info">
              <div class="prod-meta"><span class="prod-cat">Designer Chikankari</span><span class="prod-rate"><i class="fa-solid fa-star"></i> 4.9</span></div>
              <h5 class="prod-name"><a href="product-detail.html">Designer Chikankari 3-Piece Unstitched Suit - Black</a></h5>
              <div class="prod-price"><span class="price-now">₹11,499</span><span class="price-old">₹13,999</span><span class="price-off">18% OFF</span></div>
              <p class="prod-save">You save ₹2,500</p>
              <div class="prod-btns">
                <button type="button" data-id="SKU-C3" data-name="Designer Chikankari 3-Piece Unstitched Suit - Black" data-toast-title="Added to Cart" data-toast-text="Designer Chikankari 3-Piece Unstitched Suit - Black has been added to your cart." data-toast-type="success" class="btn btn-outline-black prod-cta">Add to Cart</button>
                <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="prod_cart">
            <div class="prod-img">
              <a href="product-detail.html" class="prod-link"><img src="{{ asset('assets/images/new/best-img4_16_11zon.png') }}" alt="Kota Cotton Jaali Chikankari Unstitched Suit - Green" loading="lazy" /><img src="{{ asset('assets/images/new/best-img-4h_15_11zon.png') }}" alt="" loading="lazy" /></a>
              <span class="prod-badge">Bestseller</span>
              <div class="prod-actions">
                <button type="button" class="act-btn wish-btn" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                <button type="button" class="act-btn quick-btn" aria-label="Quick view" data-model=".product-view-pop"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="prod-info">
              <div class="prod-meta"><span class="prod-cat">Jaali Work</span><span class="prod-rate"><i class="fa-solid fa-star"></i> 4.8</span></div>
              <h5 class="prod-name"><a href="product-detail.html">Kota Cotton Jaali Chikankari Unstitched Suit - Green</a></h5>
              <div class="prod-price"><span class="price-now">₹5,999</span><span class="price-old">₹7,499</span><span class="price-off">20% OFF</span></div>
              <p class="prod-save">You save ₹1,500</p>
              <div class="prod-btns">
                <button type="button" data-id="SKU-C4" data-name="Kota Cotton Jaali Chikankari Unstitched Suit - Green" data-toast-title="Added to Cart" data-toast-text="Kota Cotton Jaali Chikankari Unstitched Suit - Green has been added to your cart." data-toast-type="success" class="btn btn-outline-black prod-cta">Add to Cart</button>
                <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="prod_cart">
            <div class="prod-img">
              <a href="product-detail.html" class="prod-link"><img src="{{ asset('assets/images/new/best-img5_14_11zon.png') }}" alt="Floral Chikankari 2-Piece Unstitched Set - Lavender" loading="lazy" /><img src="{{ asset('assets/images/new/best-img-5h_13_11zon.png') }}" alt="" loading="lazy" /></a>
              <span class="prod-badge">Bestseller</span>
              <div class="prod-actions">
                <button type="button" class="act-btn wish-btn" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                <button type="button" class="act-btn quick-btn" aria-label="Quick view" data-model=".product-view-pop"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="prod-info">
              <div class="prod-meta"><span class="prod-cat">2-Piece Set</span><span class="prod-rate"><i class="fa-solid fa-star"></i> 4.6</span></div>
              <h5 class="prod-name"><a href="product-detail.html">Floral Chikankari 2-Piece Unstitched Set - Lavender</a></h5>
              <div class="prod-price"><span class="price-now">₹3,999</span><span class="price-old">₹4,999</span><span class="price-off">20% OFF</span></div>
              <p class="prod-save">You save ₹1,000</p>
              <div class="prod-btns">
                <button type="button" data-id="SKU-C5" data-name="Floral Chikankari 2-Piece Unstitched Set - Lavender" data-toast-title="Added to Cart" data-toast-text="Floral Chikankari 2-Piece Unstitched Set - Lavender has been added to your cart." data-toast-type="success" class="btn btn-outline-black prod-cta">Add to Cart</button>
                <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="prod_cart">
            <div class="prod-img">
              <a href="product-detail.html" class="prod-link"><img src="{{ asset('assets/images/new/best-img6_12_11zon.png') }}" alt="Zari Work Chikankari Unstitched Suit with Dupatta - Maroon" loading="lazy" /><img src="{{ asset('assets/images/new/best-img-6h_11_11zon.png') }}" alt="" loading="lazy" /></a>
              <span class="prod-badge">Bestseller</span>
              <div class="prod-actions">
                <button type="button" class="act-btn wish-btn" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                <button type="button" class="act-btn quick-btn" aria-label="Quick view" data-model=".product-view-pop"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="prod-info">
              <div class="prod-meta"><span class="prod-cat">With Dupatta</span><span class="prod-rate"><i class="fa-solid fa-star"></i> 4.7</span></div>
              <h5 class="prod-name"><a href="product-detail.html">Zari Work Chikankari Unstitched Suit with Dupatta - Maroon</a></h5>
              <div class="prod-price"><span class="price-now">₹9,499</span><span class="price-old">₹11,499</span><span class="price-off">17% OFF</span></div>
              <p class="prod-save">You save ₹2,000</p>
              <div class="prod-btns">
                <button type="button" data-id="SKU-C6" data-name="Zari Work Chikankari Unstitched Suit with Dupatta - Maroon" data-toast-title="Added to Cart" data-toast-text="Zari Work Chikankari Unstitched Suit with Dupatta - Maroon has been added to your cart." data-toast-type="success" class="btn btn-outline-black prod-cta">Add to Cart</button>
                <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="swiper-group">
      <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7" /></svg></button>
      <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7" /></svg></button>
    </div>
  </div>
</div>
  </section>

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
        <div class="swiper-slide">
          <div class="prod_cart">
            <div class="prod-img">
              <a href="product-detail.html" class="prod-link"><img src="{{ asset('assets/images/new/arrival1_9_11zon.png') }}" alt="Floral Chikankari 2-Piece Unstitched Set - Mint" loading="lazy" /><img src="{{ asset('assets/images/new/arrival1h_8_11zon.png') }}" alt="" loading="lazy" /></a>
              <span class="prod-badge">New</span>
              <div class="prod-actions">
                <button type="button" class="act-btn wish-btn" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                <button type="button" class="act-btn quick-btn" aria-label="Quick view" data-model=".product-view-pop"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="prod-info">
              <div class="prod-meta"><span class="prod-cat">Floral Pattern</span><span class="prod-rate"><i class="fa-solid fa-star"></i> 4.8</span></div>
              <h5 class="prod-name"><a href="product-detail.html">Floral Chikankari 2-Piece Unstitched Set - Mint</a></h5>
              <div class="prod-price"><span class="price-now">₹3,499</span><span class="price-old">₹4,499</span><span class="price-off">22% OFF</span></div>
              <p class="prod-save">You save ₹1,000</p>
              <div class="prod-btns">
                <button type="button" data-id="SKU-C12" data-name="Floral Chikankari 2-Piece Unstitched Set - Mint" data-toast-title="Added to Cart" data-toast-text="Floral Chikankari 2-Piece Unstitched Set - Mint has been added to your cart." data-toast-type="success" class="btn btn-outline-black prod-cta">Add to Cart</button>
                <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="prod_cart">
            <div class="prod-img">
              <a href="product-detail.html" class="prod-link"><img src="{{ asset('assets/images/new/new1_10_11zon.png') }}" alt="Zari Work Chikankari Wedding Unstitched Suit - Wine" loading="lazy" /><img src="{{ asset('assets/images/new/new1h_9_11zon.png') }}" alt="" loading="lazy" /></a>
              <span class="prod-badge">New</span>
              <div class="prod-actions">
                <button type="button" class="act-btn wish-btn" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                <button type="button" class="act-btn quick-btn" aria-label="Quick view" data-model=".product-view-pop"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="prod-info">
              <div class="prod-meta"><span class="prod-cat">Wedding Collection</span><span class="prod-rate"><i class="fa-solid fa-star"></i> 4.8</span></div>
              <h5 class="prod-name"><a href="product-detail.html">Zari Work Chikankari Wedding Unstitched Suit - Wine</a></h5>
              <div class="prod-price"><span class="price-now">₹12,499</span><span class="price-old">₹14,999</span><span class="price-off">17% OFF</span></div>
              <p class="prod-save">You save ₹2,500</p>
              <div class="prod-btns">
                <button type="button" data-id="SKU-C7" data-name="Zari Work Chikankari Wedding Unstitched Suit - Wine" data-toast-title="Added to Cart" data-toast-text="Zari Work Chikankari Wedding Unstitched Suit - Wine has been added to your cart." data-toast-type="success" class="btn btn-outline-black prod-cta">Add to Cart</button>
                <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="prod_cart">
            <div class="prod-img">
              <a href="product-detail.html" class="prod-link"><img src="{{ asset('assets/images/new/oriza-img1_4_11zon.png') }}" alt="Hand Embroidered Chikankari 3-Piece Unstitched Suit - Sky Blue" loading="lazy" /><img src="{{ asset('assets/images/new/oriza-img1h_3_11zon.png') }}" alt="" loading="lazy" /></a>
              <span class="prod-badge">25% OFF</span>
              <div class="prod-actions">
                <button type="button" class="act-btn wish-btn" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                <button type="button" class="act-btn quick-btn" aria-label="Quick view" data-model=".product-view-pop"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="prod-info">
              <div class="prod-meta"><span class="prod-cat">Stock Clearance</span><span class="prod-rate"><i class="fa-solid fa-star"></i> 4.8</span></div>
              <h5 class="prod-name"><a href="product-detail.html">Hand Embroidered Chikankari 3-Piece Unstitched Suit - Sky Blue</a></h5>
              <div class="prod-price"><span class="price-now">₹4,499</span><span class="price-old">₹5,999</span></div>
              <p class="prod-save">You save ₹1,500</p>
              <div class="prod-btns">
                <button type="button" data-id="SKU-C9" data-name="Hand Embroidered Chikankari 3-Piece Unstitched Suit - Sky Blue" data-toast-title="Added to Cart" data-toast-text="Hand Embroidered Chikankari 3-Piece Unstitched Suit - Sky Blue has been added to your cart." data-toast-type="success" class="btn btn-outline-black prod-cta">Add to Cart</button>
                <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="prod_cart">
            <div class="prod-img">
              <a href="product-detail.html" class="prod-link"><img src="{{ asset('assets/images/new/arrival2_7_11zon.png') }}" alt="Leaf Pattern Chikankari Unstitched Suit with Dupatta - Peach" loading="lazy" /><img src="{{ asset('assets/images/new/arrival2h_6_11zon.png') }}" alt="" loading="lazy" /></a>
              <span class="prod-badge">New</span>
              <div class="prod-actions">
                <button type="button" class="act-btn wish-btn" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                <button type="button" class="act-btn quick-btn" aria-label="Quick view" data-model=".product-view-pop"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="prod-info">
              <div class="prod-meta"><span class="prod-cat">With Dupatta</span><span class="prod-rate"><i class="fa-solid fa-star"></i> 4.7</span></div>
              <h5 class="prod-name"><a href="product-detail.html">Leaf Pattern Chikankari Unstitched Suit with Dupatta - Peach</a></h5>
              <div class="prod-price"><span class="price-now">₹4,799</span><span class="price-old">₹5,999</span><span class="price-off">20% OFF</span></div>
              <p class="prod-save">You save ₹1,200</p>
              <div class="prod-btns">
                <button type="button" data-id="SKU-C13" data-name="Leaf Pattern Chikankari Unstitched Suit with Dupatta - Peach" data-toast-title="Added to Cart" data-toast-text="Leaf Pattern Chikankari Unstitched Suit with Dupatta - Peach has been added to your cart." data-toast-type="success" class="btn btn-outline-black prod-cta">Add to Cart</button>
                <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="prod_cart">
            <div class="prod-img">
              <a href="product-detail.html" class="prod-link"><img src="{{ asset('assets/images/new/new4_4_11zon.png') }}" alt="Mirror Work Chikankari Party Wear Unstitched Suit - Midnight Blue" loading="lazy" /><img src="{{ asset('assets/images/new/new4h_3_11zon.png') }}" alt="" loading="lazy" /></a>
              <span class="prod-badge">New</span>
              <div class="prod-actions">
                <button type="button" class="act-btn wish-btn" aria-label="Wishlist"><i class="fa-regular fa-heart"></i></button>
                <button type="button" class="act-btn quick-btn" aria-label="Quick view" data-model=".product-view-pop"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="prod-info">
              <div class="prod-meta"><span class="prod-cat">Party Wear</span><span class="prod-rate"><i class="fa-solid fa-star"></i> 4.7</span></div>
              <h5 class="prod-name"><a href="product-detail.html">Mirror Work Chikankari Party Wear Unstitched Suit - Midnight Blue</a></h5>
              <div class="prod-price"><span class="price-now">₹9,799</span><span class="price-old">₹11,999</span><span class="price-off">18% OFF</span></div>
              <p class="prod-save">You save ₹2,200</p>
              <div class="prod-btns">
                <button type="button" data-id="SKU-C18" data-name="Mirror Work Chikankari Party Wear Unstitched Suit - Midnight Blue" data-toast-title="Added to Cart" data-toast-text="Mirror Work Chikankari Party Wear Unstitched Suit - Midnight Blue has been added to your cart." data-toast-type="success" class="btn btn-outline-black prod-cta">Add to Cart</button>
                <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="swiper-group">
      <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7" /></svg></button>
      <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7" /></svg></button>
    </div>
  </div>
</div>
  </section>

 <!-- STICKY BAR -->
  <div class="detail-sticky" aria-hidden="true">
<div class="ds-product">
  <img src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}" alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White" loading="lazy" />
  <div class="ds-text">
    <b>Mul Cotton Chikankari 3-Piece Unstitched Suit - White</b>
    <span><strong>₹6,499</strong><em>19% OFF</em></span>
  </div>
</div>

<div class="ds-actions">
  <div class="qty-box">
    <button type="button" class="qty-minus" aria-label="Decrease quantity"><i class="fa-solid fa-minus"></i></button>
    <input type="text" class="qty-input" value="1" readonly aria-label="Quantity" />
    <button type="button" class="qty-plus" aria-label="Increase quantity"><i class="fa-solid fa-plus"></i></button>
  </div>

  <button type="button" data-id="SKU-C1" data-name="Mul Cotton Chikankari 3-Piece Unstitched Suit - White" data-toast-title="Added to Cart" data-toast-text="Mul Cotton Chikankari 3-Piece Unstitched Suit - White has been added to your cart." data-toast-type="success" class="btn btn-outline-black ds-cart">Add to Cart</button>

  <a href="cart.html" class="btn btn-primary ds-buy">Buy Now</a>

  <a href="https://wa.me/919911645425" target="_blank" rel="noopener" class="btn btn-primary btn-wa ds-wa">
    <i class="fa-brands fa-whatsapp"></i>
    <span class="t-desk">Order on WhatsApp</span>
    <span class="t-mob">WhatsApp</span>
  </a>
</div>
  </div>

<!-- ===================== REVIEW POP ===================== -->
<div class="model review-pop">
  <button type="button" class="close" aria-label="Close review">
    <svg
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      stroke-width="2"
      stroke-linecap="round"
    >
      <path d="M5 5l14 14M19 5L5 19" />
    </svg>
  </button>
  <div class="model-body">
    <div class="title">
      <h4>Write a Review</h4>
      <p>Noor — Ivory Chikankari Suit</p>
    </div>
    <form
      class="form review-form"
      action="#"
      method="post"
      enctype="multipart/form-data"
    >
@csrf
      <div class="rf-rate">
        <span>Your Rating</span>
        <div class="rate-input">
          <input type="radio" name="rating" id="rate5" value="5" />
          <label for="rate5" aria-label="5 stars"
            ><i class="fa-solid fa-star"></i
          ></label>
          <input type="radio" name="rating" id="rate4" value="4" />
          <label for="rate4" aria-label="4 stars"
            ><i class="fa-solid fa-star"></i
          ></label>
          <input type="radio" name="rating" id="rate3" value="3" />
          <label for="rate3" aria-label="3 stars"
            ><i class="fa-solid fa-star"></i
          ></label>
          <input type="radio" name="rating" id="rate2" value="2" />
          <label for="rate2" aria-label="2 stars"
            ><i class="fa-solid fa-star"></i
          ></label>
          <input type="radio" name="rating" id="rate1" value="1" />
          <label for="rate1" aria-label="1 star"
            ><i class="fa-solid fa-star"></i
          ></label>
        </div>
      </div>
      <div class="form-group">
        <input
          type="text"
          id="rvTitle"
          name="title"
          placeholder=" "
          required
        />
        <label for="rvTitle">Review Title</label>
      </div>
      <div class="form-group">
        <textarea
          id="rvText"
          name="review"
          placeholder=" "
          required
        ></textarea>
        <label for="rvText"
          >Tell us about the embroidery, fabric and fit</label
        >
      </div>
      <div class="rf-row">
        <div class="form-group">
          <input
            type="text"
            id="rvName"
            name="name"
            placeholder=" "
            required
          />
          <label for="rvName">Your Name</label>
        </div>
        <div class="form-group">
          <input
            type="email"
            id="rvEmail"
            name="email"
            placeholder=" "
            required
          />
          <label for="rvEmail">Email Address</label>
        </div>
      </div>
      <div class="rf-upload">
        <label class="upload-box" for="rvPhotos">
          <i class="fa-regular fa-image"></i>
          <b>Add Photos <em>(optional)</em></b>
          <span>Up to 5 photos · JPG or PNG · max 5MB each</span>
          <input
            type="file"
            id="rvPhotos"
            name="photos[]"
            accept="image/*"
            multiple
          />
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
    <svg
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      stroke-width="2"
      stroke-linecap="round"
    >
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

  GLightbox({
    selector: ".glightbox",
    touchNavigation: true,
    loop: true,
  });
});
    </script>
@endpush