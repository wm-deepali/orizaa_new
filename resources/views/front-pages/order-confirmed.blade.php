@extends('layouts.app')
@section('title', 'Thank You for Your Order | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/other/other.css') }}">
@endpush

@section('content')

  <section class="comman-banner order-success">
    <div class="container">
      <div class="success-card">
        <div class="success-icon">
          <svg viewBox="0 0 52 52" aria-hidden="true">
            <circle class="ring" cx="26" cy="26" r="24" fill="none" />
            <path class="tick" fill="none" d="M15 27l7.5 7.5L37 19" />
          </svg>
          <i class="dot d1"></i><i class="dot d2"></i><i class="dot d3"></i>
          <i class="dot d4"></i><i class="dot d5"></i><i class="dot d6"></i>
        </div>

        <span class="status">Order Confirmed</span>
        <h1>Thank You for Choosing Orizaa</h1>
        <p class="msg">
          Your order has been placed successfully. We have sent the
          confirmation to your email, and your Chikankari pieces will be
          packed with care.
        </p>

        <ul class="order-meta">
          <li><span>Order ID</span><strong>#ORZ-20481</strong></li>
          <li><span>Date</span><strong>24 Nov 2026</strong></li>
          <li><span>Payment</span><strong>Paid Online</strong></li>
          <li><span>Delivery by</span><strong>Fri, 11 Dec</strong></li>
        </ul>

        <div class="order-summary">
          <ul class="order-items">
            <li>
              <img
                class="thumb"
                src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}"
                alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White"
                width="52"
                height="69"
                loading="lazy"
              />
              <div class="info">
                <h4>
                  Mul Cotton Chikankari 3-Piece Unstitched Suit - White
                </h4>
                <p>White · 3-Piece · Tailored Your Way · Qty 1</p>
              </div>
              <span class="price">₹7,198</span>
            </li>

            <li>
              <img
                class="thumb"
                src="{{ asset('assets/images/new/best-img6_12_11zon.png') }}"
                alt="Zari Work Chikankari Unstitched Suit with Dupatta - Maroon"
                width="52"
                height="69"
                loading="lazy"
              />
              <div class="info">
                <h4>
                  Zari Work Chikankari Unstitched Suit with Dupatta - Maroon
                </h4>
                <p>Maroon · With Dupatta · Qty 1</p>
              </div>
              <span class="price">₹9,499</span>
            </li>

            <li>
              <img
                class="thumb"
                src="{{ asset('assets/images/new/best-img5_14_11zon.png') }}"
                alt="Floral Chikankari 2-Piece Unstitched Set - Lavender"
                width="52"
                height="69"
                loading="lazy"
              />
              <div class="info">
                <h4>Floral Chikankari 2-Piece Unstitched Set - Lavender</h4>
                <p>Lavender · 2-Piece · Qty 1</p>
              </div>
              <span class="price">₹3,999</span>
            </li>
          </ul>

          <ul class="order-totals">
            <li>
              <span>Subtotal</span>
              <strong>₹20,696</strong>
            </li>
            <li>
              <span>Coupon (ORIAZA10)</span>
              <strong class="is-green">−₹2,000</strong>
            </li>
            <li class="grand">
              <span>Total Paid</span>
              <strong>₹18,696</strong>
            </li>
          </ul>
        </div>

        <div class="btn-grp">
          <a href="dashboard.html" id="trackBtn" class="btn btn-primary">
            <i class="fa-solid fa-box" aria-hidden="true"></i> Track My
            Order
          </a>
          <a
            href="all-product-listing.html"
            id="shopBtn"
            class="btn btn-outline-primary"
          >
            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
            Continue Shopping
          </a>
        </div>
      </div>
    </div>
  </section>

@endsection