@extends('layouts.app')
@section('title', 'Cart | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/cart/cart.css') }}">
@endpush

@section('content')

  <section class="cart-secA">
    <div class="container">
      <div class="cart-top">
        <ol class="cart-steps" aria-label="Checkout progress">
          <li class="step is-active" aria-current="step">
            <span class="step-icon"
              ><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i
            ></span>
            <span class="step-label">Bag</span>
          </li>
          <li class="step">
            <span class="step-icon"
              ><i class="fa-solid fa-location-dot" aria-hidden="true"></i
            ></span>
            <span class="step-label">Address</span>
          </li>
          <li class="step">
            <span class="step-icon"
              ><i class="fa-solid fa-credit-card" aria-hidden="true"></i
            ></span>
            <span class="step-label">Payment</span>
          </li>
        </ol>
        <span class="secure-tag"
          ><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> 100%
          Secure Checkout</span
        >
      </div>

      <div class="cart-head">
        <span class="eyebrow">Your Selection</span>
        <h1>My Bag</h1>
        <p>3 items · <b>₹18,696</b></p>
      </div>

      <div class="cart-layout">
        <div class="cart-main">
          <div class="ship-progress is-done" style="--p: 100%">
            <span class="ship-icon"
              ><i class="fa-solid fa-truck-fast" aria-hidden="true"></i
            ></span>
            <p>
              <b>Free shipping unlocked</b
              ><span>Your order is above ₹2,999</span>
            </p>
            <em>₹149 saved</em>
            <div class="ship-bar"><span></span></div>
          </div>

          <ul class="cart-list">
            <!-- Item 1 -->
            <li class="cart-item">
              <a class="item-img" href="product-detail.html">
                <img
                  src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}"
                  alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White"
                  width="130"
                  height="173"
                  loading="lazy"
                />
              </a>
              <div class="item-info">
                <span class="item-cat">White-on-White</span>
                <h2 class="item-name">
                  <a href="product-detail.html"
                    >Mul Cotton Chikankari 3-Piece Unstitched Suit -
                    White</a
                  >
                </h2>
                <ul class="item-meta">
                  <li>
                    <span>Colour</span
                    ><b><i class="dot" style="--c: #ffffff"></i> White</b>
                  </li>
                  <li><span>Set</span><b>3-Piece</b></li>
                  <li><span>Type</span><b>Unstitched</b></li>
                  <li><span>Tailoring</span><b>Tailored Your Way</b></li>
                </ul>
                <div class="item-price">
                  <strong>₹6,499</strong><del>₹7,999</del
                  ><span class="item-off">19% OFF</span>
                </div>
                <p class="item-extra">+ ₹699 tailoring charge</p>
                <p class="item-stock">
                  <i
                    class="fa-solid fa-circle-exclamation"
                    aria-hidden="true"
                  ></i>
                  Only 4 sets left in White
                </p>
                <p class="item-delivery">
                  <i class="fa-solid fa-truck" aria-hidden="true"></i>
                  Delivery by <b>Fri, 11 Dec</b>
                </p>
                <div class="item-actions">
                  <div
                    class="cart-qty"
                    role="group"
                    aria-label="Quantity for Mul Cotton Chikankari 3-Piece Unstitched Suit - White"
                  >
                    <button
                      type="button"
                      class="qty-minus"
                      aria-label="Decrease quantity"
                    >
                      <i class="fa-solid fa-minus" aria-hidden="true"></i>
                    </button>
                    <input
                      type="text"
                      class="qty-input"
                      value="1"
                      readonly
                      aria-label="Quantity"
                    />
                    <button
                      type="button"
                      class="qty-plus"
                      aria-label="Increase quantity"
                    >
                      <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                  </div>
                  <button type="button" class="item-link">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                    Move to Wishlist
                  </button>
                  <button type="button" class="item-link is-remove">
                    <i
                      class="fa-regular fa-trash-can"
                      aria-hidden="true"
                    ></i>
                    Remove
                  </button>
                </div>
              </div>
              <div class="item-total">
                <span>Item total</span>
                <strong>₹7,198</strong>
              </div>
            </li>

            <!-- Item 2 -->
            <li class="cart-item">
              <a class="item-img" href="product-detail.html">
                <img
                  src="{{ asset('assets/images/new/best-img6_12_11zon.png') }}"
                  alt="Zari Work Chikankari Unstitched Suit with Dupatta - Maroon"
                  width="130"
                  height="173"
                  loading="lazy"
                />
              </a>
              <div class="item-info">
                <span class="item-cat">With Dupatta</span>
                <h2 class="item-name">
                  <a href="product-detail.html"
                    >Zari Work Chikankari Unstitched Suit with Dupatta -
                    Maroon</a
                  >
                </h2>
                <ul class="item-meta">
                  <li>
                    <span>Colour</span
                    ><b><i class="dot" style="--c: #7a1f2b"></i> Maroon</b>
                  </li>
                  <li><span>Set</span><b>With Dupatta</b></li>
                  <li><span>Type</span><b>Unstitched</b></li>
                </ul>
                <div class="item-price">
                  <strong>₹9,499</strong><del>₹11,499</del
                  ><span class="item-off">17% OFF</span>
                </div>
                <p class="item-delivery">
                  <i class="fa-solid fa-truck" aria-hidden="true"></i>
                  Delivery by <b>Wed, 2 Dec</b>
                </p>
                <div class="item-actions">
                  <div
                    class="cart-qty"
                    role="group"
                    aria-label="Quantity for Zari Work Chikankari Unstitched Suit with Dupatta - Maroon"
                  >
                    <button
                      type="button"
                      class="qty-minus"
                      aria-label="Decrease quantity"
                    >
                      <i class="fa-solid fa-minus" aria-hidden="true"></i>
                    </button>
                    <input
                      type="text"
                      class="qty-input"
                      value="1"
                      readonly
                      aria-label="Quantity"
                    />
                    <button
                      type="button"
                      class="qty-plus"
                      aria-label="Increase quantity"
                    >
                      <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                  </div>
                  <button type="button" class="item-link">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                    Move to Wishlist
                  </button>
                  <button type="button" class="item-link is-remove">
                    <i
                      class="fa-regular fa-trash-can"
                      aria-hidden="true"
                    ></i>
                    Remove
                  </button>
                </div>
              </div>
              <div class="item-total">
                <span>Item total</span>
                <strong>₹9,499</strong>
              </div>
            </li>

            <!-- Item 3 -->
            <li class="cart-item">
              <a class="item-img" href="product-detail.html">
                <img
                  src="{{ asset('assets/images/new/best-img5_14_11zon.png') }}"
                  alt="Floral Chikankari 2-Piece Unstitched Set - Lavender"
                  width="130"
                  height="173"
                  loading="lazy"
                />
              </a>
              <div class="item-info">
                <span class="item-cat">2-Piece Set</span>
                <h2 class="item-name">
                  <a href="product-detail.html"
                    >Floral Chikankari 2-Piece Unstitched Set - Lavender</a
                  >
                </h2>
                <ul class="item-meta">
                  <li>
                    <span>Colour</span
                    ><b
                      ><i class="dot" style="--c: #d6c8e8"></i> Lavender</b
                    >
                  </li>
                  <li><span>Set</span><b>2-Piece</b></li>
                  <li><span>Type</span><b>Unstitched</b></li>
                </ul>
                <div class="item-price">
                  <strong>₹3,999</strong><del>₹4,999</del
                  ><span class="item-off">20% OFF</span>
                </div>
                <p class="item-delivery">
                  <i class="fa-solid fa-truck" aria-hidden="true"></i>
                  Delivery by <b>Wed, 2 Dec</b>
                </p>
                <div class="item-actions">
                  <div
                    class="cart-qty"
                    role="group"
                    aria-label="Quantity for Floral Chikankari 2-Piece Unstitched Set - Lavender"
                  >
                    <button
                      type="button"
                      class="qty-minus"
                      aria-label="Decrease quantity"
                    >
                      <i class="fa-solid fa-minus" aria-hidden="true"></i>
                    </button>
                    <input
                      type="text"
                      class="qty-input"
                      value="1"
                      readonly
                      aria-label="Quantity"
                    />
                    <button
                      type="button"
                      class="qty-plus"
                      aria-label="Increase quantity"
                    >
                      <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                  </div>
                  <button type="button" class="item-link">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                    Move to Wishlist
                  </button>
                  <button type="button" class="item-link is-remove">
                    <i
                      class="fa-regular fa-trash-can"
                      aria-hidden="true"
                    ></i>
                    Remove
                  </button>
                </div>
              </div>
              <div class="item-total">
                <span>Item total</span>
                <strong>₹3,999</strong>
              </div>
            </li>
          </ul>

          <a href="all-product-listing.html" class="continue-link">
            <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
            Continue Shopping
          </a>
        </div>

        <aside class="cart-summary" aria-label="Order summary">
          <div class="sum-head">
            <h4>Order Summary</h4>
            <span>3 items</span>
          </div>

          <div class="box coupon-box">
            <h5>
              <i class="fa-solid fa-ticket" aria-hidden="true"></i> Coupons
              &amp; Offers
            </h5>
            <form
              class="form coupon-form"
              action="#"
              method="post"
              novalidate
            >
@csrf
              <div class="form-group">
                <input
                  type="text"
                  id="couponInput"
                  name="coupon"
                  placeholder=" "
                  autocomplete="off"
                />
                <label for="couponInput">Enter coupon code</label>
              </div>
              <button type="submit" class="btn btn-outline-primary">
                Apply
              </button>
            </form>

            <div class="coupon-applied">
              <span class="applied-icon"
                ><i class="fa-solid fa-check" aria-hidden="true"></i
              ></span>
              <div class="applied-text">
                <strong>ORIAZA10 applied</strong>
                <span>You saved ₹2,000 with this coupon</span>
              </div>
              <button
                type="button"
                class="applied-remove"
                aria-label="Remove coupon ORIAZA10"
              >
                Remove
              </button>
            </div>

            <p class="offers-title">Available Offers</p>
            <ul class="offer-list">
              <li class="is-applied">
                <span class="offer-icon"
                  ><i class="fa-solid fa-tag" aria-hidden="true"></i
                ></span>
                <div class="offer-text">
                  <span class="offer-code">ORIAZA10</span>
                  <p>Save 10% on your first order</p>
                </div>
                <span class="offer-state">Applied</span>
              </li>
              <li>
                <span class="offer-icon"
                  ><i
                    class="fa-solid fa-building-columns"
                    aria-hidden="true"
                  ></i
                ></span>
                <div class="offer-text">
                  <span class="offer-code">ORIAZA20</span>
                  <p>Save 20% on orders above ₹10,000</p>
                </div>
                <button
                  type="button"
                  class="offer-apply"
                  data-code="ORIAZA20"
                >
                  Apply
                </button>
              </li>
            </ul>
          </div>

          <div class="box delivery-box">
            <h5>
              <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
              Delivery Details
            </h5>
            <form class="form pin-form" action="#" method="post" novalidate>
@csrf
              <div class="form-group">
                <input
                  type="text"
                  id="cartPin"
                  name="pincode"
                  inputmode="numeric"
                  maxlength="6"
                  placeholder=" "
                  value="110001"
                />
                <label for="cartPin">Pincode</label>
              </div>
              <button type="submit" class="btn btn-outline-primary">
                Check
              </button>
            </form>
            <p class="pin-result">
              <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
              Delivery available. Estimated by <b>Fri, 11 Dec</b>.
            </p>
            <ul class="del-points">
              <li>
                <i class="fa-solid fa-box" aria-hidden="true"></i> Dispatch
                in 2–4 working days
              </li>
              <li>
                <i class="fa-solid fa-gem" aria-hidden="true"></i> Tailored
                orders dispatch in 7–9 days
              </li>
              <li>
                <i
                  class="fa-solid fa-hand-holding-dollar"
                  aria-hidden="true"
                ></i>
                Cash on Delivery available
              </li>
            </ul>
          </div>

          <div class="box price-box">
            <h5>Price Details</h5>
            <dl class="rows">
              <div class="row">
                <dt>Total MRP</dt>
                <dd>₹24,497</dd>
              </div>
              <div class="row is-green">
                <dt>Discount on MRP</dt>
                <dd>−₹4,500</dd>
              </div>
              <div class="row">
                <dt>Tailoring Charge</dt>
                <dd>+₹699</dd>
              </div>
              <div class="row is-green">
                <dt>Coupon (ORIAZA10)</dt>
                <dd>−₹2,000</dd>
              </div>
              <div class="row">
                <dt>Shipping Fee</dt>
                <dd class="is-green"><del>₹149</del> Free</dd>
              </div>
              <div class="row row-total">
                <dt>Total Amount<small>Inclusive of all taxes</small></dt>
                <dd>₹18,696</dd>
              </div>
            </dl>
            <p class="save-chip">
              <i class="fa-solid fa-piggy-bank" aria-hidden="true"></i> You
              are saving ₹6,500 on this order
            </p>
            <a href="checkout.html" class="btn btn-primary place-btn">
              Proceed to Address
              <i
                class="fa-solid fa-arrow-right-long"
                aria-hidden="true"
              ></i>
            </a>
            <ul class="pay-methods" aria-label="Accepted payment methods">
              <li title="Visa">
                <i class="fa-brands fa-cc-visa" aria-hidden="true"></i
                ><span class="sr-only">Visa</span>
              </li>
              <li title="Mastercard">
                <i class="fa-brands fa-cc-mastercard" aria-hidden="true"></i
                ><span class="sr-only">Mastercard</span>
              </li>
              <li title="UPI and Wallets">
                <i
                  class="fa-solid fa-mobile-screen-button"
                  aria-hidden="true"
                ></i
                ><span class="sr-only">UPI</span>
              </li>
              <li title="Net Banking">
                <i
                  class="fa-solid fa-building-columns"
                  aria-hidden="true"
                ></i
                ><span class="sr-only">Net Banking</span>
              </li>
              <li title="Cash on Delivery">
                <i
                  class="fa-solid fa-indian-rupee-sign"
                  aria-hidden="true"
                ></i
                ><span class="sr-only">Cash on Delivery</span>
              </li>
            </ul>
          </div>

          <a href="javascript:void(0)" class="cart-help">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            <span>Need help? <b>Chat with our stylists</b></span>
            <i
              class="fa-solid fa-arrow-right-long go"
              aria-hidden="true"
            ></i>
          </a>
        </aside>
      </div>

      <div class="cart-bar">
        <div class="bar-total">
          <span>Total</span>
          <strong>₹18,696</strong>
        </div>
        <a href="checkout.html" class="btn btn-primary">
          Proceed to Address
          <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- Show this and hide .cart-secA when the bag has no items -->
  <div class="cart-empty" hidden>
    <span class="empty-ico"
      ><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i
    ></span>
    <h2>Your bag is empty</h2>
    <p>
      Looks like you have not added anything yet. Explore our latest
      Lucknowi Chikankari unstitched sets, ready to be tailored your way.
    </p>
    <div class="empty-btns">
      <a href="all-product-listing.html" class="btn btn-primary"
        >Shop Now</a
      >
      <a href="javascript:void(0)" class="btn btn-outline-primary"
        >View New Arrivals</a
      >
    </div>
    <ul class="empty-links">
      <li><a href="javascript:void(0)">Chikankari Suits</a></li>
      <li><a href="javascript:void(0)">2-Piece Sets</a></li>
      <li><a href="javascript:void(0)">With Dupatta</a></li>
      <li><a href="javascript:void(0)">Wedding Collection</a></li>
    </ul>
  </div>

@endsection