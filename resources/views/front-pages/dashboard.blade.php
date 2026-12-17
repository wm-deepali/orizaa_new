@extends('layouts.app')
@section('title', 'Dashboard | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/dashboard/dashboard.css') }}">
@endpush

@section('content')

  <section class="dash-secA">
    <div class="container">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="index.html">Home</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span class="current">My Account</span>
      </nav>

      <div class="dash-layout">
        <!-- ===== User card ===== -->
        <div class="user-card">
          <!-- if there is image: <span class="avatar"><img src="user.jpg" alt="Ananya Kapoor" /></span> -->
          <span class="avatar">A</span>
          <div class="meta">
            <h4>Ananya Kapoor</h4>
            <p>ananya@example.com</p>
          </div>
        </div>

        <!-- ===== Tab nav ===== -->
        <ul class="tab-nav">
          <li data-tab="1" class="active">
            <i class="fa-solid fa-table-columns" aria-hidden="true"></i>
            Dashboard
          </li>
          <li data-tab="2">
            <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
            Track Order
          </li>
          <li data-tab="3">
            <i class="fa-solid fa-box-open" aria-hidden="true"></i>
            My Orders
            <span class="count">3</span>
          </li>
          <li data-tab="4">
            <i class="fa-regular fa-heart" aria-hidden="true"></i>
            My Wishlist
            <span class="count">3</span>
          </li>
          <li data-tab="5">
            <i class="fa-regular fa-user" aria-hidden="true"></i>
            My Profile
          </li>
        </ul>

        <!-- ===== Tab content ===== -->
        <div class="tab-nav-content">
          <!-- ========== TAB 1: DASHBOARD ========== -->
          <div class="tabs active" data-tab="1">
            <div class="welcome">
              <div class="welcome-text">
                <small class="welcome-tag"
                  >Orizaa Member since Jan 2026</small
                >
                <h2>Welcome back, Ananya!</h2>
                <p>
                  Track your orders, keep your favourite Chikankari styles
                  close and update your details in one place.
                </p>
              </div>
              <a href="all-product-listing.html" class="btn btn-primary">
                Continue Shopping
                <i
                  class="fa-solid fa-arrow-right-long"
                  aria-hidden="true"
                ></i>
              </a>
            </div>

            <div class="stat-grid">
              <div class="stat-card">
                <span class="stat-icon"
                  ><i class="fa-solid fa-box-open" aria-hidden="true"></i
                ></span>
                <div><strong>12</strong><span>Total Orders</span></div>
              </div>
              <div class="stat-card">
                <span class="stat-icon"
                  ><i class="fa-solid fa-truck-fast" aria-hidden="true"></i
                ></span>
                <div><strong>1</strong><span>On the Way</span></div>
              </div>
              <div class="stat-card">
                <span class="stat-icon"
                  ><i
                    class="fa-solid fa-circle-check"
                    aria-hidden="true"
                  ></i
                ></span>
                <div><strong>10</strong><span>Delivered</span></div>
              </div>
              <div class="stat-card">
                <span class="stat-icon"
                  ><i class="fa-solid fa-rotate-left" aria-hidden="true"></i
                ></span>
                <div>
                  <strong>1</strong><span>Cancelled / Returned</span>
                </div>
              </div>
            </div>

            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i
                    class="fa-solid fa-clock-rotate-left"
                    aria-hidden="true"
                  ></i>
                  Recent Orders
                </h3>
                <a
                  href="javascript:void(0);"
                  class="panel-link go-tab"
                  data-go="3"
                >
                  View all orders
                  <i
                    class="fa-solid fa-arrow-right-long"
                    aria-hidden="true"
                  ></i>
                </a>
              </div>

              <div class="recent-list">
                <div class="recent-item">
                  <span class="thumb"
                    ><img
                      src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}"
                      alt=""
                      loading="lazy"
                  /></span>
                  <div class="info">
                    <h4>
                      Mul Cotton Chikankari 3-Piece Unstitched Suit - White
                      + 2 more items
                    </h4>
                    <p>Order #ORZ-20482 · 28 Oct 2026</p>
                  </div>
                  <strong class="amount">₹19,347</strong>
                  <span class="status shipped">Out for Delivery</span>
                  <a
                    href="javascript:void(0);"
                    class="btn btn-outline-primary btn-sm go-tab"
                    data-go="2"
                    >Track</a
                  >
                </div>

                <div class="recent-item">
                  <span class="thumb"
                    ><img
                      src="{{ asset('assets/images/new/best-img3_18_11zon.png') }}"
                      alt=""
                      loading="lazy"
                  /></span>
                  <div class="info">
                    <h4>
                      Designer Chikankari 3-Piece Unstitched Suit - Black
                    </h4>
                    <p>Order #ORZ-20431 · 14 Oct 2026</p>
                  </div>
                  <strong class="amount">₹11,499</strong>
                  <span class="status delivered">Delivered</span>
                  <a
                    href="javascript:void(0);"
                    class="btn btn-outline-primary btn-sm go-tab"
                    data-go="3"
                    >View</a
                  >
                </div>

                <div class="recent-item">
                  <span class="thumb"
                    ><img
                      src="{{ asset('assets/images/new/new4_4_11zon.png') }}"
                      alt=""
                      loading="lazy"
                  /></span>
                  <div class="info">
                    <h4>
                      Mirror Work Chikankari Party Wear Unstitched Suit -
                      Midnight Blue
                    </h4>
                    <p>Order #ORZ-20377 · 03 Oct 2026</p>
                  </div>
                  <strong class="amount">₹9,799</strong>
                  <span class="status cancelled">Cancelled</span>
                  <a
                    href="javascript:void(0);"
                    class="btn btn-outline-primary btn-sm go-tab"
                    data-go="3"
                    >View</a
                  >
                </div>
              </div>

              <!-- EMPTY STATE (backend: orders na ho to ye dikhao)
          <div class="empty-state">
            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
            <h4>No orders yet</h4>
            <p>When you place an order it will show up here.</p>
            <a href="all-product-listing.html" class="btn btn-primary">Start Shopping</a>
          </div> -->
            </div>
          </div>

          <!-- ========== TAB 2: TRACK ORDER ========== -->
          <div class="tabs" data-tab="2">
            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i
                    class="fa-solid fa-magnifying-glass-location"
                    aria-hidden="true"
                  ></i>
                  Track Your Order
                </h3>
              </div>

              <form
                class="form track-form"
                action="/track-order"
                method="get"
              >
                <div class="form-group">
                  <input
                    type="text"
                    id="tr-id"
                    name="order_id"
                    placeholder=" "
                    required
                  />
                  <label for="tr-id">Order ID (e.g. ORZ-20482)</label>
                  <span class="error"></span>
                </div>
                <div class="form-group">
                  <input
                    type="tel"
                    id="tr-phone"
                    name="phone"
                    placeholder=" "
                    required
                  />
                  <label for="tr-phone">Mobile number</label>
                  <span class="error"></span>
                </div>
                <button type="submit" class="btn btn-primary">
                  Track Order
                </button>
              </form>
            </div>

            <div class="dash-panel shipment">
              <div class="ship-top">
                <div>
                  <h4>Order #ORZ-20482</h4>
                  <p>Placed on 28 Oct 2026 · 3 items · ₹19,347</p>
                </div>
                <span class="status shipped">Out for Delivery</span>
              </div>

              <div class="ship-meta">
                <div>
                  <small>Expected Delivery</small
                  ><strong>Today, by 8:00 PM</strong>
                </div>
                <div>
                  <small>Courier Partner</small
                  ><strong>Delhivery Express</strong>
                </div>
                <div>
                  <small>Tracking ID (AWB)</small
                  ><strong>DLV784522109</strong>
                </div>
                <div>
                  <small>Payment</small><strong>Paid Online (UPI)</strong>
                </div>
              </div>

              <ul class="track-steps">
                <li class="done">
                  <span class="dot"
                    ><i class="fa-solid fa-receipt" aria-hidden="true"></i
                  ></span>
                  <h5>Order Placed</h5>
                  <span class="time">28 Oct, 10:42 AM</span>
                </li>
                <li class="done">
                  <span class="dot"
                    ><i
                      class="fa-solid fa-circle-check"
                      aria-hidden="true"
                    ></i
                  ></span>
                  <h5>Confirmed</h5>
                  <span class="time">28 Oct, 11:05 AM</span>
                </li>
                <li class="done">
                  <span class="dot"
                    ><i class="fa-solid fa-box" aria-hidden="true"></i
                  ></span>
                  <h5>Packed</h5>
                  <span class="time">28 Oct, 05:30 PM</span>
                </li>
                <li class="done">
                  <span class="dot"
                    ><i
                      class="fa-solid fa-truck-fast"
                      aria-hidden="true"
                    ></i
                  ></span>
                  <h5>Dispatched</h5>
                  <span class="time">30 Oct, 09:15 AM</span>
                </li>
                <li class="current">
                  <span class="dot"
                    ><i
                      class="fa-solid fa-motorcycle"
                      aria-hidden="true"
                    ></i
                  ></span>
                  <h5>Out for Delivery</h5>
                  <span class="time">03 Nov, 08:40 AM</span>
                </li>
                <li>
                  <span class="dot"
                    ><i class="fa-solid fa-house" aria-hidden="true"></i
                  ></span>
                  <h5>Delivered</h5>
                  <span class="time">Expected today</span>
                </li>
              </ul>

              <div class="ship-log">
                <h5 class="od-title">Delivery Updates</h5>
                <ul class="timeline">
                  <li class="current">
                    <span class="dot"></span>
                    <h5>Out for delivery</h5>
                    <p>
                      Delivery partner is on the way to your address. Please
                      keep your phone reachable.
                    </p>
                    <span class="time"
                      >03 Nov 2026, 08:40 AM · Gurugram Hub</span
                    >
                  </li>
                  <li class="done">
                    <span class="dot"
                      ><i class="fa-solid fa-check" aria-hidden="true"></i
                    ></span>
                    <h5>Arrived at local delivery hub</h5>
                    <p>
                      Your parcel reached the delivery hub nearest to you.
                    </p>
                    <span class="time"
                      >03 Nov 2026, 05:10 AM · Gurugram Hub</span
                    >
                  </li>
                  <li class="done">
                    <span class="dot"
                      ><i class="fa-solid fa-check" aria-hidden="true"></i
                    ></span>
                    <h5>Shipment in transit</h5>
                    <p>Your parcel left the Delhi sorting centre.</p>
                    <span class="time"
                      >02 Nov 2026, 07:25 PM · Delhi Sorting Centre</span
                    >
                  </li>
                  <li class="done">
                    <span class="dot"
                      ><i class="fa-solid fa-check" aria-hidden="true"></i
                    ></span>
                    <h5>Dispatched from Lucknow</h5>
                    <p>Handed over to Delhivery Express.</p>
                    <span class="time"
                      >30 Oct 2026, 09:15 AM · Hazratganj Store,
                      Lucknow</span
                    >
                  </li>
                  <li class="done">
                    <span class="dot"
                      ><i class="fa-solid fa-check" aria-hidden="true"></i
                    ></span>
                    <h5>Steamed, checked &amp; packed</h5>
                    <p>
                      Embroidery checked by hand, steamed and packed in
                      protective covers.
                    </p>
                    <span class="time">28 Oct 2026, 05:30 PM</span>
                  </li>
                  <li class="done">
                    <span class="dot"
                      ><i class="fa-solid fa-check" aria-hidden="true"></i
                    ></span>
                    <h5>Order placed &amp; confirmed</h5>
                    <p>We have received your order.</p>
                    <span class="time">28 Oct 2026, 10:42 AM</span>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <!-- ========== TAB 3: MY ORDERS ========== -->
          <div class="tabs" data-tab="3">
            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                  My Orders
                </h3>
              </div>

              <form
                class="form orders-bar"
                action="/my-orders"
                method="get"
              >
                <div class="form-group has-icon search-icon">
                  <input
                    type="text"
                    id="od-search"
                    name="q"
                    placeholder=" "
                  />
                  <label for="od-search"
                    >Search by order ID or product</label
                  >
                </div>
              </form>

              <!-- ORDER 1: ACTIVE -->
              <div class="order-card">
                <div class="order-head">
                  <div class="oh-id">
                    <strong>#ORZ-20482</strong
                    ><span>Placed on 28 Oct 2026</span>
                  </div>
                  <div class="oh-total">
                    <small>Total</small><b>₹19,347</b>
                  </div>
                  <div class="oh-status">
                    <span class="status shipped">Out for Delivery</span>
                  </div>
                  <button
                    type="button"
                    class="order-toggle"
                    aria-label="Show order details"
                  >
                    <i
                      class="fa-solid fa-chevron-down"
                      aria-hidden="true"
                    ></i>
                  </button>
                </div>

                <div class="order-detail">
                  <div class="od-grid">
                    <div>
                      <h5 class="od-title">Items in this order</h5>
                      <div class="od-items">
                        <div class="od-item">
                          <span class="thumb"
                            ><img
                              src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}"
                              alt=""
                              loading="lazy"
                          /></span>
                          <div class="od-name">
                            <h4>
                              Mul Cotton Chikankari 3-Piece Unstitched Suit
                              - White
                            </h4>
                            <p>White · 3-Piece · Qty 1</p>
                          </div>
                          <strong>₹6,499</strong>
                        </div>
                        <div class="od-item">
                          <span class="thumb"
                            ><img
                              src="{{ asset('assets/images/new/best-img2_20_11zon.png') }}"
                              alt=""
                              loading="lazy"
                          /></span>
                          <div class="od-name">
                            <h4>
                              Georgette Mukaish Chikankari Unstitched Suit -
                              Pink
                            </h4>
                            <p>Pink · Unstitched · Qty 1</p>
                          </div>
                          <strong>₹8,999</strong>
                        </div>
                        <div class="od-item">
                          <span class="thumb"
                            ><img
                              src="{{ asset('assets/images/new/best-img4_16_11zon.png') }}"
                              alt=""
                              loading="lazy"
                          /></span>
                          <div class="od-name">
                            <h4>
                              Kota Cotton Jaali Chikankari Unstitched Suit -
                              Green
                            </h4>
                            <p>Green · Unstitched · Qty 1</p>
                          </div>
                          <strong>₹5,999</strong>
                        </div>
                      </div>

                      <h5 class="od-title">Price details</h5>
                      <div class="od-summary">
                        <p><span>Subtotal</span><span>₹21,497</span></p>
                        <p>
                          <span>Coupon (ORIAZA10)</span
                          ><span class="green">− ₹2,150</span>
                        </p>
                        <p>
                          <span>Shipping</span
                          ><span class="green">Free</span>
                        </p>
                        <p class="total">
                          <span>Total paid</span><span>₹19,347</span>
                        </p>
                      </div>
                    </div>

                    <div>
                      <h5 class="od-title">Order progress</h5>
                      <ul class="timeline">
                        <li class="done">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-check"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Order Placed</h5>
                          <p>We have received your order.</p>
                          <span class="time">28 Oct, 10:42 AM</span>
                        </li>
                        <li class="done">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-check"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Order Confirmed</h5>
                          <p>Our team confirmed your order.</p>
                          <span class="time">28 Oct, 11:05 AM</span>
                        </li>
                        <li class="done">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-check"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Packed</h5>
                          <p>Checked by hand and packed securely.</p>
                          <span class="time">28 Oct, 05:30 PM</span>
                        </li>
                        <li class="done">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-check"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Dispatched</h5>
                          <p>
                            Shipped from Lucknow with Delhivery Express.
                          </p>
                          <span class="time">30 Oct, 09:15 AM</span>
                        </li>
                        <li class="current">
                          <span class="dot"></span>
                          <h5>Out for Delivery</h5>
                          <p>Delivery partner is on the way.</p>
                          <span class="time">03 Nov, 08:40 AM</span>
                        </li>
                        <li>
                          <span class="dot"></span>
                          <h5>Delivered</h5>
                          <p>Expected today, by 8:00 PM.</p>
                        </li>
                      </ul>
                    </div>
                  </div>

                  <div class="od-info">
                    <div class="od-box">
                      <h5 class="od-title">Delivery address</h5>
                      <p>
                        <b>Ananya Kapoor</b><br />B-204, Sunrise Apartments,
                        Sector 56<br />Gurugram, Haryana - 122011<br />Mobile:
                        +91 98111 22334
                      </p>
                    </div>
                    <div class="od-box">
                      <h5 class="od-title">Payment</h5>
                      <p>
                        <b>Paid Online (UPI)</b><br />Transaction ID:
                        TXN84520011<br />Amount: ₹19,347
                      </p>
                    </div>
                    <div class="od-box">
                      <h5 class="od-title">Shipment</h5>
                      <p>
                        <b>Delhivery Express</b><br />AWB: DLV784522109<br />Expected:
                        03 Nov 2026
                      </p>
                    </div>
                  </div>

                  <div class="od-actions">
                    <a
                      href="javascript:void(0);"
                      class="btn btn-primary btn-sm go-tab"
                      data-go="2"
                      ><i
                        class="fa-solid fa-truck-fast"
                        aria-hidden="true"
                      ></i>
                      Track Order</a
                    >
                    <a
                      href="javascript:void(0);"
                      class="btn btn-outline-primary btn-sm"
                      ><i
                        class="fa-solid fa-file-invoice"
                        aria-hidden="true"
                      ></i>
                      Download Invoice</a
                    >
                    <a
                      href="contact.html"
                      class="btn btn-outline-primary btn-sm"
                      ><i
                        class="fa-solid fa-headset"
                        aria-hidden="true"
                      ></i>
                      Need Help?</a
                    >
                  </div>
                </div>
              </div>

              <!-- ORDER 2: DELIVERED -->
              <div class="order-card">
                <div class="order-head">
                  <div class="oh-id">
                    <strong>#ORZ-20431</strong
                    ><span>Placed on 14 Oct 2026</span>
                  </div>
                  <div class="oh-total">
                    <small>Total</small><b>₹11,499</b>
                  </div>
                  <div class="oh-status">
                    <span class="status delivered">Delivered</span>
                  </div>
                  <button
                    type="button"
                    class="order-toggle"
                    aria-label="Show order details"
                  >
                    <i
                      class="fa-solid fa-chevron-down"
                      aria-hidden="true"
                    ></i>
                  </button>
                </div>

                <div class="order-detail">
                  <div class="od-grid">
                    <div>
                      <h5 class="od-title">Items in this order</h5>
                      <div class="od-items">
                        <div class="od-item">
                          <span class="thumb"
                            ><img
                              src="{{ asset('assets/images/new/best-img3_18_11zon.png') }}"
                              alt=""
                              loading="lazy"
                          /></span>
                          <div class="od-name">
                            <h4>
                              Designer Chikankari 3-Piece Unstitched Suit -
                              Black
                            </h4>
                            <p>Black · 3-Piece · Qty 1</p>
                          </div>
                          <strong>₹11,499</strong>
                        </div>
                      </div>

                      <h5 class="od-title">Price details</h5>
                      <div class="od-summary">
                        <p><span>Subtotal</span><span>₹11,499</span></p>
                        <p>
                          <span>Shipping</span
                          ><span class="green">Free</span>
                        </p>
                        <p class="total">
                          <span>Total paid</span><span>₹11,499</span>
                        </p>
                      </div>
                    </div>

                    <div>
                      <h5 class="od-title">Order progress</h5>
                      <ul class="timeline">
                        <li class="done">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-check"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Order Placed</h5>
                          <span class="time">14 Oct, 01:12 PM</span>
                        </li>
                        <li class="done">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-check"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Packed</h5>
                          <span class="time">16 Oct, 06:40 PM</span>
                        </li>
                        <li class="done">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-check"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Dispatched</h5>
                          <p>
                            Shipped from Lucknow with Delhivery Express.
                          </p>
                          <span class="time">17 Oct, 10:05 AM</span>
                        </li>
                        <li class="done">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-check"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Delivered</h5>
                          <p>Parcel handed over to you.</p>
                          <span class="time">21 Oct, 04:20 PM</span>
                        </li>
                      </ul>
                    </div>
                  </div>

                  <div class="od-info">
                    <div class="od-box">
                      <h5 class="od-title">Delivery address</h5>
                      <p>
                        <b>Ananya Kapoor</b><br />B-204, Sunrise Apartments,
                        Sector 56<br />Gurugram, Haryana - 122011
                      </p>
                    </div>
                    <div class="od-box">
                      <h5 class="od-title">Payment</h5>
                      <p>
                        <b>Paid Online (Card)</b><br />Transaction ID:
                        TXN84201377<br />Amount: ₹11,499
                      </p>
                    </div>
                    <div class="od-box">
                      <h5 class="od-title">Shipment</h5>
                      <p>
                        <b>Delhivery Express</b><br />AWB: DLV771340982<br />Delivered:
                        21 Oct 2026
                      </p>
                    </div>
                  </div>

                  <div class="od-actions">
                    <a
                      href="javascript:void(0);"
                      class="btn btn-primary btn-sm"
                      data-model=".review-pop"
                      ><i class="fa-solid fa-star" aria-hidden="true"></i>
                      Write a Review</a
                    >
                    <a
                      href="javascript:void(0);"
                      class="btn btn-outline-primary btn-sm"
                      ><i
                        class="fa-solid fa-rotate-right"
                        aria-hidden="true"
                      ></i>
                      Buy Again</a
                    >
                    <a
                      href="javascript:void(0);"
                      class="btn btn-outline-primary btn-sm"
                      ><i
                        class="fa-solid fa-file-invoice"
                        aria-hidden="true"
                      ></i>
                      Download Invoice</a
                    >
                    <a
                      href="returns-exchange.html"
                      class="btn btn-outline-primary btn-sm"
                      ><i
                        class="fa-solid fa-rotate-left"
                        aria-hidden="true"
                      ></i>
                      Return / Exchange</a
                    >
                  </div>
                </div>
              </div>

              <!-- ORDER 3: CANCELLED -->
              <div class="order-card">
                <div class="order-head">
                  <div class="oh-id">
                    <strong>#ORZ-20377</strong
                    ><span>Placed on 03 Oct 2026</span>
                  </div>
                  <div class="oh-total">
                    <small>Total</small><b>₹9,799</b>
                  </div>
                  <div class="oh-status">
                    <span class="status cancelled">Cancelled</span>
                  </div>
                  <button
                    type="button"
                    class="order-toggle"
                    aria-label="Show order details"
                  >
                    <i
                      class="fa-solid fa-chevron-down"
                      aria-hidden="true"
                    ></i>
                  </button>
                </div>

                <div class="order-detail">
                  <div class="od-grid">
                    <div>
                      <h5 class="od-title">Items in this order</h5>
                      <div class="od-items">
                        <div class="od-item">
                          <span class="thumb"
                            ><img
                              src="{{ asset('assets/images/new/new4_4_11zon.png') }}"
                              alt=""
                              loading="lazy"
                          /></span>
                          <div class="od-name">
                            <h4>
                              Mirror Work Chikankari Party Wear Unstitched
                              Suit - Midnight Blue
                            </h4>
                            <p>Midnight Blue · Unstitched · Qty 1</p>
                          </div>
                          <strong>₹9,799</strong>
                        </div>
                      </div>

                      <h5 class="od-title">Refund details</h5>
                      <div class="od-summary">
                        <p><span>Refund amount</span><span>₹9,799</span></p>
                        <p>
                          <span>Refund to</span
                          ><span>Original payment method</span>
                        </p>
                        <p class="total">
                          <span>Status</span
                          ><span class="green">Refund initiated</span>
                        </p>
                      </div>
                    </div>

                    <div>
                      <h5 class="od-title">Order progress</h5>
                      <ul class="timeline">
                        <li class="done">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-check"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Order Placed</h5>
                          <span class="time">03 Oct, 03:18 PM</span>
                        </li>
                        <li class="cancel">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-xmark"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Order Cancelled</h5>
                          <p>Cancelled by you before dispatch.</p>
                          <span class="time">03 Oct, 05:02 PM</span>
                        </li>
                        <li class="done">
                          <span class="dot"
                            ><i
                              class="fa-solid fa-check"
                              aria-hidden="true"
                            ></i
                          ></span>
                          <h5>Refund Initiated</h5>
                          <p>Amount will reflect in 5-7 working days.</p>
                          <span class="time">04 Oct, 10:30 AM</span>
                        </li>
                      </ul>
                    </div>
                  </div>

                  <div class="od-actions">
                    <a
                      href="javascript:void(0);"
                      class="btn btn-primary btn-sm"
                      ><i
                        class="fa-solid fa-rotate-right"
                        aria-hidden="true"
                      ></i>
                      Buy Again</a
                    >
                    <a
                      href="contact.html"
                      class="btn btn-outline-primary btn-sm"
                      ><i
                        class="fa-solid fa-headset"
                        aria-hidden="true"
                      ></i>
                      Need Help?</a
                    >
                  </div>
                </div>
              </div>

              <!-- EMPTY STATE: <div class="empty-state"> ...dashboard tab wala markup... </div> -->
            </div>
          </div>

          <!-- ========== TAB 4: WISHLIST ========== -->
          <div class="tabs" data-tab="4">
            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i class="fa-regular fa-heart" aria-hidden="true"></i>
                  My Wishlist
                  <span class="muted wish-count">(3 items)</span>
                </h3>
              </div>

              <div class="wish-grid">
                <article class="wish-card">
                  <button
                    type="button"
                    class="wish-remove"
                    aria-label="Remove from wishlist"
                  >
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                  </button>
                  <a href="product-detail.html" class="wish-image">
                    <img
                      src="{{ asset('assets/images/new/new2_8_11zon.png') }}"
                      alt="Embellished Chikankari 3-Piece Unstitched Suit - Emerald"
                      loading="lazy"
                    />
                    <span class="badge">-17%</span>
                  </a>
                  <div class="wish-info">
                    <span class="cat">Embellished Chikankari</span>
                    <h4>
                      <a href="product-detail.html"
                        >Embellished Chikankari 3-Piece Unstitched Suit -
                        Emerald</a
                      >
                    </h4>
                    <div class="wish-price">
                      <strong>₹14,999</strong><del>₹17,999</del
                      ><span class="save">Save ₹3,000</span>
                    </div>
                    <span class="stock in"
                      ><i
                        class="fa-solid fa-circle-check"
                        aria-hidden="true"
                      ></i>
                      In Stock</span
                    >
                    <div class="wish-cta">
                      <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        data-id="SKU-C17"
                        data-name="Embellished Chikankari 3-Piece Unstitched Suit - Emerald"
                        data-toast-title="Added to Bag"
                        data-toast-text="Embellished Chikankari 3-Piece Unstitched Suit - Emerald has been added to your bag."
                        data-toast-type="success"
                      >
                        <i
                          class="fa-solid fa-bag-shopping"
                          aria-hidden="true"
                        ></i>
                        Add to Bag
                      </button>
                      <a
                        href="product-detail.html"
                        class="btn btn-outline-primary btn-sm"
                        >View</a
                      >
                    </div>
                  </div>
                </article>

                <article class="wish-card">
                  <button
                    type="button"
                    class="wish-remove"
                    aria-label="Remove from wishlist"
                  >
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                  </button>
                  <a href="product-detail.html" class="wish-image">
                    <img
                      src="{{ asset('assets/images/new/new1_10_11zon.png') }}"
                      alt="Zari Work Chikankari Wedding Unstitched Suit - Wine"
                      loading="lazy"
                    />
                    <span class="badge">-17%</span>
                  </a>
                  <div class="wish-info">
                    <span class="cat">Wedding Collection</span>
                    <h4>
                      <a href="product-detail.html"
                        >Zari Work Chikankari Wedding Unstitched Suit -
                        Wine</a
                      >
                    </h4>
                    <div class="wish-price">
                      <strong>₹12,499</strong><del>₹14,999</del
                      ><span class="save">Save ₹2,500</span>
                    </div>
                    <span class="stock in"
                      ><i
                        class="fa-solid fa-circle-check"
                        aria-hidden="true"
                      ></i>
                      In Stock</span
                    >
                    <div class="wish-cta">
                      <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        data-id="SKU-C7"
                        data-name="Zari Work Chikankari Wedding Unstitched Suit - Wine"
                        data-toast-title="Added to Bag"
                        data-toast-text="Zari Work Chikankari Wedding Unstitched Suit - Wine has been added to your bag."
                        data-toast-type="success"
                      >
                        <i
                          class="fa-solid fa-bag-shopping"
                          aria-hidden="true"
                        ></i>
                        Add to Bag
                      </button>
                      <a
                        href="product-detail.html"
                        class="btn btn-outline-primary btn-sm"
                        >View</a
                      >
                    </div>
                  </div>
                </article>

                <article class="wish-card out">
                  <button
                    type="button"
                    class="wish-remove"
                    aria-label="Remove from wishlist"
                  >
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                  </button>
                  <a href="product-detail.html" class="wish-image">
                    <img
                      src="{{ asset('assets/images/new/new3_6_11zon.png') }}"
                      alt="Sequins Work Chikankari Unstitched Suit - Rose Gold"
                      loading="lazy"
                    />
                  </a>
                  <div class="wish-info">
                    <span class="cat">Sequins Work</span>
                    <h4>
                      <a href="product-detail.html"
                        >Sequins Work Chikankari Unstitched Suit - Rose
                        Gold</a
                      >
                    </h4>
                    <div class="wish-price">
                      <strong>₹10,999</strong><del>₹12,999</del
                      ><span class="save">Save ₹2,000</span>
                    </div>
                    <span class="stock"
                      ><i
                        class="fa-solid fa-circle-xmark"
                        aria-hidden="true"
                      ></i>
                      Out of Stock</span
                    >
                    <div class="wish-cta">
                      <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        disabled
                      >
                        <i
                          class="fa-regular fa-bell"
                          aria-hidden="true"
                        ></i>
                        Notify Me
                      </button>
                      <a
                        href="product-detail.html"
                        class="btn btn-outline-primary btn-sm"
                        >View</a
                      >
                    </div>
                  </div>
                </article>
              </div>

              <!-- Empty state (JS se tab dikhta hai jab saare items remove ho jayein) -->
              <div class="empty-state wish-empty">
                <i class="fa-regular fa-heart" aria-hidden="true"></i>
                <h4>Your wishlist is empty</h4>
                <p>
                  Save the Chikankari styles you love and find them here.
                </p>
                <a href="all-product-listing.html" class="btn btn-primary"
                  >Explore Collection</a
                >
              </div>
            </div>
          </div>

          <!-- ========== TAB 5: MY PROFILE ========== -->
          <div class="tabs" data-tab="5">
            <!-- Personal details -->
            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i class="fa-regular fa-user" aria-hidden="true"></i>
                  Personal Details
                </h3>
                <button
                  type="button"
                  class="btn btn-outline-primary btn-sm edit-toggle"
                >
                  <span class="t-edit"
                    ><i class="fa-solid fa-pen" aria-hidden="true"></i>
                    Edit</span
                  >
                  <span class="t-close"
                    ><i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    Close</span
                  >
                </button>
              </div>

              <!-- view mode -->
              <div class="view-box">
                <div class="profile-head">
                  <span class="avatar lg">A</span>
                  <div>
                    <h4>Ananya Kapoor</h4>
                    <p>Orizaa member since Jan 2026</p>
                  </div>
                </div>
                <div class="detail-list">
                  <div>
                    <small>Full Name</small>
                    <p>Ananya Kapoor</p>
                  </div>
                  <div>
                    <small>Email</small>
                    <p>ananya@example.com</p>
                  </div>
                  <div>
                    <small>Mobile</small>
                    <p>+91 98111 22334</p>
                  </div>
                  <div>
                    <small>Date of Birth</small>
                    <p>12 Aug 1996</p>
                  </div>
                </div>
              </div>

              <!-- edit mode -->
              <div class="edit-box">
                <form
                  class="form profile-form"
                  action="/profile/update"
                  method="post"
                  enctype="multipart/form-data"
                >
@csrf
                  <div class="avatar-upload">
                    <span class="avatar lg">A</span>
                    <div>
                      <label
                        class="btn btn-outline-primary btn-sm"
                        for="pf-photo"
                        ><i
                          class="fa-solid fa-camera"
                          aria-hidden="true"
                        ></i>
                        Change Photo</label
                      >
                      <input
                        type="file"
                        id="pf-photo"
                        name="photo"
                        accept="image/*"
                        hidden
                      />
                      <p>JPG or PNG, max 2 MB.</p>
                    </div>
                  </div>

                  <div class="form-grid">
                    <div class="form-group">
                      <input
                        type="text"
                        id="pf-name"
                        name="name"
                        value="Ananya Kapoor"
                        placeholder=" "
                        required
                      />
                      <label for="pf-name">Full Name</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input
                        type="email"
                        id="pf-email"
                        name="email"
                        value="ananya@example.com"
                        placeholder=" "
                        readonly
                      />
                      <label for="pf-email">Email</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input
                        type="tel"
                        id="pf-mobile"
                        name="mobile"
                        value="+91 98111 22334"
                        placeholder=" "
                        required
                      />
                      <label for="pf-mobile">Mobile Number</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group has-icon calender-icon">
                      <input
                        type="text"
                        id="pf-dob"
                        name="dob"
                        value="12 Aug 1996"
                        placeholder=" "
                      />
                      <label for="pf-dob">Date of Birth</label>
                      <span class="error"></span>
                    </div>
                  </div>

                  <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                      Save Changes
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-primary edit-cancel"
                    >
                      Cancel
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Saved addresses -->
            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i
                    class="fa-solid fa-location-dot"
                    aria-hidden="true"
                  ></i>
                  Saved Addresses
                </h3>
                <button
                  type="button"
                  class="btn btn-outline-primary btn-sm addr-open"
                >
                  <i class="fa-solid fa-plus" aria-hidden="true"></i> Add
                  New
                </button>
              </div>

              <div class="addr-list">
                <div class="addr-card">
                  <span class="addr-type default">Home · Default</span>
                  <h5>Ananya Kapoor</h5>
                  <p>
                    B-204, Sunrise Apartments, Sector 56, Golf Course
                    Road<br />Gurugram, Haryana - 122011<br />Mobile: +91
                    98111 22334
                  </p>
                  <div class="addr-actions">
                    <a href="javascript:void(0);" class="addr-open"
                      ><i class="fa-solid fa-pen" aria-hidden="true"></i>
                      Edit</a
                    >
                    <a href="javascript:void(0);" class="remove"
                      ><i
                        class="fa-regular fa-trash-can"
                        aria-hidden="true"
                      ></i>
                      Remove</a
                    >
                  </div>
                </div>

                <div class="addr-card">
                  <span class="addr-type">Work</span>
                  <h5>Ananya Kapoor</h5>
                  <p>
                    Tower C, 7th Floor, Sector 62, Near Metro Station<br />Noida,
                    Uttar Pradesh - 201301<br />Mobile: +91 98111 22334
                  </p>
                  <div class="addr-actions">
                    <a href="javascript:void(0);" class="addr-open"
                      ><i class="fa-solid fa-pen" aria-hidden="true"></i>
                      Edit</a
                    >
                    <a href="javascript:void(0);" class="remove"
                      ><i
                        class="fa-regular fa-trash-can"
                        aria-hidden="true"
                      ></i>
                      Remove</a
                    >
                  </div>
                </div>
              </div>

              <!-- add / edit address form -->
              <div class="addr-form">
                <h5 class="od-title">Address details</h5>
                <form
                  class="form address-form"
                  action="/profile/address"
                  method="post"
                >
@csrf
                  <div class="form-grid">
                    <div class="form-group">
                      <input
                        type="text"
                        id="ad-name"
                        name="name"
                        placeholder=" "
                        required
                      />
                      <label for="ad-name">Full Name</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input
                        type="tel"
                        id="ad-mobile"
                        name="mobile"
                        placeholder=" "
                        required
                      />
                      <label for="ad-mobile">Mobile Number</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input
                        type="text"
                        id="ad-pin"
                        name="pincode"
                        placeholder=" "
                        required
                      />
                      <label for="ad-pin">Pincode</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input
                        type="text"
                        id="ad-city"
                        name="city"
                        placeholder=" "
                        required
                      />
                      <label for="ad-city">City</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input
                        type="text"
                        id="ad-state"
                        name="state"
                        placeholder=" "
                        required
                      />
                      <label for="ad-state">State</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input
                        type="text"
                        id="ad-landmark"
                        name="landmark"
                        placeholder=" "
                      />
                      <label for="ad-landmark">Landmark (optional)</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group full">
                      <input
                        type="text"
                        id="ad-line"
                        name="address"
                        placeholder=" "
                        required
                      />
                      <label for="ad-line"
                        >House no., building, street, area</label
                      >
                      <span class="error"></span>
                    </div>
                  </div>

                  <div class="addr-extra">
                    <div class="type-pills">
                      <label class="pill"
                        ><input
                          type="radio"
                          name="type"
                          value="home"
                          checked
                        />
                        <span>Home</span></label
                      >
                      <label class="pill"
                        ><input type="radio" name="type" value="work" />
                        <span>Work</span></label
                      >
                      <label class="pill"
                        ><input type="radio" name="type" value="other" />
                        <span>Other</span></label
                      >
                    </div>
                    <label class="check"
                      ><input type="checkbox" name="is_default" />
                      <span>Make this my default address</span></label
                    >
                  </div>

                  <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                      Save Address
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-primary addr-cancel"
                    >
                      Cancel
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== Sign out ===== -->
        <a
          href="javascript:void(0)"
          class="btn btn-outline-primary logout-btn"
        >
          <i
            class="fa-solid fa-arrow-right-from-bracket"
            aria-hidden="true"
          ></i>
          Sign Out
        </a>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
<script>
      $(function () {
        var $dash = $(".dash-secA");
        var $nav = $dash.find(".tab-nav");
        var $content = $dash.find(".tab-nav-content");

        // ===== Tab activate (common JS par depend nahi) =====
        function activateTab(n) {
          var $li = $nav.children('li[data-tab="' + n + '"]');
          var $target = $content.children('.tabs[data-tab="' + n + '"]');
          if (!$li.length || !$target.length) return false;

          $li.addClass("active").siblings().removeClass("active");
          $target.addClass("active").siblings(".tabs").removeClass("active");

          // tab-nav mobile par scroll hota hai, active tab dikhao
          var el = $li.get(0);
          if (el && el.scrollIntoView && $nav.css("overflow-x") === "auto") {
            $nav.scrollLeft(el.offsetLeft - 20);
          }
          return true;
        }

        function scrollToDash() {
          $("html, body").animate({ scrollTop: $dash.offset().top - 150 }, 300);
        }

        // ===== Hash se tab kholna (dashboard.html#tab-1 ... #tab-5) =====
        function openTabFromHash(scroll) {
          var h = window.location.hash.match(/^#tab-(\d+)$/);
          if (!h) return;
          if (activateTab(h[1]) && scroll) scrollToDash();
        }

        // page load pe (alag-alag timing ke liye 3 baar, safe hai)
        openTabFromHash(false);
        $(window).on("load", function () {
          openTabFromHash(true);
        });
        setTimeout(function () {
          openTabFromHash(false);
        }, 300);

        // hash badle (dashboard par hi header/footer link click ho)
        $(window).on("hashchange", function () {
          openTabFromHash(true);
        });

        // same hash par dobara click karne par bhi kaam kare
        $(document).on("click", 'a[href*="dashboard.html#tab-"]', function () {
          var m = this.getAttribute("href").match(/#tab-(\d+)$/);
          var onDash = /dashboard\.html$/.test(
            window.location.pathname.split("/").pop(),
          );
          if (m && onDash) {
            activateTab(m[1]);
            scrollToDash();
          }
        });

        // tab click par URL hash update (refresh par wahi tab khule)
        $nav.children("li").on("click", function () {
          try {
            history.replaceState(null, "", "#tab-" + $(this).data("tab"));
          } catch (e) {}
        });

        // ===== "View all / Track" links =====
        $(".go-tab").on("click", function () {
          var n = $(this).data("go");
          $nav.children('li[data-tab="' + n + '"]').trigger("click");
          activateTab(n);
          scrollToDash();
        });

        // ===== Order detail: slide up / down (ek time pe ek open) =====
        $(".order-head").on("click", function () {
          var $card = $(this).closest(".order-card");
          $card
            .siblings(".order-card.open")
            .removeClass("open")
            .find(".order-detail")
            .slideUp(300);
          $card.toggleClass("open").find(".order-detail").slideToggle(300);
        });

        // ===== Orders search =====
        $(".orders-bar").on("submit", function (e) {
          e.preventDefault();
        });
        $("#od-search").on("input", function () {
          var q = $.trim($(this).val()).toLowerCase();
          $dash.find(".order-card").each(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(q) > -1);
          });
        });

        // ===== Wishlist: remove =====
        $(".wish-remove").on("click", function () {
          var $card = $(this).closest(".wish-card");
          $card.fadeOut(250, function () {
            $card.remove();
            var n = $(".wish-grid .wish-card").length;
            $(".wish-count").text("(" + n + " items)");
            $nav.children('li[data-tab="4"]').find(".count").text(n);
            if (!n) {
              $(".wish-grid").hide();
              $(".wish-empty").show();
            }
          });
        });

        // ===== Profile: view <-> edit =====
        $(".edit-toggle").on("click", function () {
          var $p = $(this).closest(".dash-panel");
          $(this).toggleClass("is-open");
          $p.find(".view-box").slideToggle(250);
          $p.find(".edit-box").slideToggle(250);
        });
        $(".edit-cancel").on("click", function () {
          $(this).closest(".dash-panel").find(".edit-toggle").trigger("click");
        });

        // ===== Address form open / close =====
        $(".addr-open").on("click", function () {
          $(".addr-form").slideDown(250);
        });
        $(".addr-cancel").on("click", function () {
          $(".addr-form").slideUp(250);
        });
      });
    </script>
@endpush