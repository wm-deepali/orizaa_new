<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Orizaa in Style')</title>
  <!-- ================= Google Fonts ================= -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&amp;display=swap"
    rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.3.0/css/glightbox.min.css" />

  <!-- ================= Vendor CSS ================= -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
  <!-- ================= Project CSS ================= -->
  <link rel="stylesheet" href="{{ asset('assets/font/font.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/sass/header/header.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/sass/footer/footer.css') }}" />
  <!-- ================= Animation / Popup CSS ================= -->
  <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/fancybox.css') }}" />

  @include('layouts.tracking-head')
  @stack('styles')
</head>

<body>

  @include('layouts.tracking-body-top')
  @if(!empty($seo?->body_scripts))
    {!! $seo->body_scripts !!}
  @endif

  <div class="toaster" id="toaster"></div>

  <header>
    <div class="top_header">
      <div class="container-fluid">
        <div class="swiper announcement-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <p>
                <span class="gem"></span>Clearance Sale - Flat 70% Off on
                selected collection<span class="gem"></span>
              </p>
            </div>
            <div class="swiper-slide">
              <p>
                <span class="gem"></span>A Touch of Lucknowi Elegance —
                Handcrafted Chikankari<span class="gem"></span>
              </p>
            </div>
          </div>
        </div>

        <ul class="top-links">
          <li><a href="dashboard.html#tab-2">Track Order</a></li>
          <li><a href="returns-exchange.html">Returns</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>

        <button type="button" class="bar-close" aria-label="Close">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round">
            <path d="M5 5l14 14M19 5L5 19" />
          </svg>
        </button>
      </div>
    </div>

    <div class="container-fluid">
      <div class="header-wrapper">
        <div class="colA">
          <button type="button" class="ham-btn" data-model=".ham-pop" aria-label="Menu">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5"
              stroke-linecap="round">
              <path d="M3 6h18M3 12h18M3 18h18" />
            </svg>
          </button>
          <a href="index.html" class="logo">
            <img src="{{ asset('assets/images/logo2.png') }}" alt="Orizaa in Style" title="Orizaa in Style" />
          </a>
        </div>

        <div class="colB">
          <ul class="menu-list">
            <li class="active"><a href="index.html">Home</a></li>

            <li class="hasMega">
              <a href="all-product-listing.html">
                Shop by Style
                <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 9l6 6 6-6" />
                </svg>
              </a>
              <div class="mega-menu mega-cat">
                <div class="mega-inner">
                  <div class="mega-cols">
                    <div class="mega-col">
                      <h4>Lucknowi Chikankari</h4>
                      <ul>
                        <li>
                          <a
                            href="all-product-listing.html?category=lucknowi-chikankari&sub=traditional-lucknowi-chikankari">Traditional
                            Lucknowi Chikankari</a>
                        </li>
                        <li>
                          <a href="all-product-listing.html?category=lucknowi-chikankari&sub=white-on-white-collection">White-on-White
                            Collection</a>
                        </li>
                        <li>
                          <a href="all-product-listing.html?category=lucknowi-chikankari&sub=timeless-classics">Timeless
                            Classics</a>
                        </li>
                        <li>
                          <a href="all-product-listing.html?category=lucknowi-chikankari&sub=designer-chikankari-suits">Designer
                            Chikankari Suits</a>
                        </li>
                      </ul>
                    </div>
                    <div class="mega-col">
                      <h4>Jaipur Suits Collection</h4>
                      <ul>
                        <li>
                          <a
                            href="all-product-listing.html?category=jaipur-suits-collection&sub=traditional-jaipur-hand-block-prints">Traditional
                            Jaipur Hand Block Prints</a>
                        </li>
                        <li>
                          <a
                            href="all-product-listing.html?category=jaipur-suits-collection&sub=classic-jaipuri-collection">Classic
                            Jaipuri Collection</a>
                        </li>
                        <li>
                          <a
                            href="all-product-listing.html?category=jaipur-suits-collection&sub=designer-jaipur-suit-collection">Designer
                            Jaipur Suit Collection</a>
                        </li>
                        <li>
                          <a
                            href="all-product-listing.html?category=jaipur-suits-collection&sub=exclusive-jaipur-collection">Exclusive
                            Jaipur Collection</a>
                        </li>
                      </ul>
                    </div>
                    <div class="mega-col">
                      <h4>Gujrati Prints Suits</h4>
                      <ul>
                        <li>
                          <a
                            href="all-product-listing.html?category=gujrati-prints-suits&sub=traditional-gujarati-prints">Traditional
                            Gujarati Prints</a>
                        </li>
                        <li>
                          <a
                            href="all-product-listing.html?category=gujrati-prints-suits&sub=exclusive-gujarati-collection">Exclusive
                            Gujarati Collection</a>
                        </li>
                        <li>
                          <a href="all-product-listing.html?category=gujrati-prints-suits&sub=designer-gujarati-suits">Designer
                            Gujarati Suits</a>
                        </li>
                      </ul>
                    </div>
                    <div class="mega-col">
                      <h4>Madhya Pradesh Suits</h4>
                      <ul>
                        <li>
                          <a
                            href="all-product-listing.html?category=madhya-pradesh-suits&sub=traditional-regional-prints">Traditional
                            Regional Prints</a>
                        </li>
                        <li>
                          <a
                            href="all-product-listing.html?category=madhya-pradesh-suits&sub=exclusive-madhya-pradesh-collection">Exclusive
                            Madhya Pradesh Collection</a>
                        </li>
                        <li>
                          <a
                            href="all-product-listing.html?category=madhya-pradesh-suits&sub=designer-madhya-pradesh-suits">Designer
                            Madhya Pradesh Suits</a>
                        </li>
                      </ul>
                    </div>
                    <div class="mega-col">
                      <h4>Bangali Suits Collection</h4>
                      <ul>
                        <li>
                          <a
                            href="all-product-listing.html?category=bangali-suits-collection&sub=traditional-bengali-textiles">Traditional
                            Bengali Textiles</a>
                        </li>
                        <li>
                          <a
                            href="all-product-listing.html?category=bangali-suits-collection&sub=exclusive-bengali-collection">Exclusive
                            Bengali Collection</a>
                        </li>
                        <li>
                          <a
                            href="all-product-listing.html?category=bangali-suits-collection&sub=designer-bengali-suits">Designer
                            Bengali Suits</a>
                        </li>
                      </ul>
                    </div>
                    <div class="mega-col">
                      <h4>All Suits Collection</h4>
                      <ul>
                        <li>
                          <a href="all-product-listing.html?category=all-suits-collection&sub=all-unstitched-suits">All
                            Unstitched Suits</a>
                        </li>
                        <li>
                          <a href="all-product-listing.html?category=all-suits-collection&sub=2-piece-suit-sets">2-Piece
                            Suit Sets</a>
                        </li>
                        <li>
                          <a href="all-product-listing.html?category=all-suits-collection&sub=3-piece-suit-sets">3-Piece
                            Suit Sets</a>
                        </li>
                        <li>
                          <a href="all-product-listing.html?category=all-suits-collection&sub=suit-sets-with-dupatta">Suit
                            Sets with Dupatta</a>
                        </li>
                      </ul>
                    </div>
                  </div>

                  <a href="all-product-listing.html" class="mega-feature">
                    <img src="{{ asset('assets/images/new/cat1.png') }}" alt="Unstitched Suit Sets" loading="lazy" />
                    <span class="feature-text">
                      <span class="feature-label">Handcrafted in Lucknow</span>
                      <span class="feature-desc">Delicate hand embroidery, made to be
                        treasured.</span>
                      <span class="feature-link">
                        Explore All Suits
                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                          stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M3 12h18M15 6l6 6-6 6" />
                        </svg>
                      </span>
                    </span>
                  </a>
                </div>
              </div>
            </li>

            <li class="hasMega">
              <a href="category-listing.html">
                Shop by Collection
                <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 9l6 6 6-6" />
                </svg>
              </a>
              <div class="mega-menu mega-collection">
                <div class="mega-collection-inner">
                  <div class="mega-col mega-occasion">
                    <h4>By Occasions</h4>
                    <ul>
                      <li>
                        <a href="all-product-listing.html?occasion=casual-everyday">Casual /
                          Everyday</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?occasion=office-formal-wear">Office /
                          Formal Wear</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?occasion=party-wear">Party Wear</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?occasion=eid-special">Eid Special</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?occasion=diwali-collection">Diwali
                          Collection</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?occasion=ethnic-wear">Ethnic Wear</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?occasion=wedding-collection">Wedding
                          Collection</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?occasion=haldi-mehendi">Haldi &amp;
                          Mehendi</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?occasion=winter-collection">Winter
                          Collection</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?occasion=summer-collection">Summer
                          Collection</a>
                      </li>
                    </ul>
                  </div>

                  <div class="mega-col mega-pattern">
                    <h4>By Pattern</h4>
                    <ul>
                      <li>
                        <a href="all-product-listing.html?pattern=floral-pattern">Floral
                          Pattern</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=buti-booti-pattern">Buti /
                          Booti Pattern</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=all-over-embroidery">All-Over
                          Embroidery</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=jaal-pattern">Jaal Pattern</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=paisley-buta">Paisley /
                          Buta</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=leaf-pattern">Leaf Pattern</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=vine-bel-pattern">Vine / Bel
                          Pattern</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=geometric-pattern">Geometric
                          Pattern</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=border-pattern">Border
                          Pattern</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=minimal-subtle-pattern">Minimal
                          / Subtle Pattern</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=paseley">Paseley</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?pattern=kairry">Kairry</a>
                      </li>
                    </ul>
                  </div>

                  <div class="mega-col mega-work">
                    <h4>By Work</h4>
                    <ul>
                      <li>
                        <a href="all-product-listing.html?work=hand-embroidered">Hand
                          Embroidered</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=machine-embroidery">Machine
                          Embroidery</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=chikankari-with-mukaish">Chikankari
                          with Mukaish</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=chikankari-with-sequins">Chikankari
                          with Sequins</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=chikankari-with-mirror-work">Chikankari
                          with Mirror Work</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=chikankari-with-zari-work">Chikankari
                          with Zari Work</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=jaali-work">Jaali Work</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=hand-woven">Hand Woven</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=hand-block-print">Hand Block
                          Print</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=hand-block-print-embroidery">Hand
                          Block Print Embroidery</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=hand-block-print-with-banarsi">Hand
                          Block Print with Banarsi</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=pitta-mukesh-work">Pitta Mukesh
                          Work</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=arri-embroidery">Arri
                          Embroidery</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?work=tilla-embroidery">Tilla
                          Embroidery</a>
                      </li>
                    </ul>
                  </div>

                  <div class="mega-col mega-fabric">
                    <h4>By Fabric</h4>
                    <ul>
                      <li>
                        <a href="all-product-listing.html?fabric=cotton">Cotton</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=taj-cotton">Taj Cotton</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=muslin">Muslin</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=mulmul">Mulmul</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=kota-doriya">Kota Doriya</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=chiffon">Chiffon</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=crepe-chiffon">Crepe
                          Chiffon</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=crape">Crape</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=moonga-silk">Moonga Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=raw-silk">Raw Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=paper-silk">Paper Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=maheshwari-silk">Maheshwari
                          Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=tussar-silk">Tussar Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=mango-silk">Mango Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=mulberry-silk">Mulberry
                          Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=kataan-silk">Kataan Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=chandery-silk">Chandery
                          Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=mashru-silk">Mashru Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=modal-silk">Modal Silk</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=mul-chandery">Mul Chandery</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=viscose">Viscose</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=georgette">Georgette</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=faux-georgette">Faux
                          Georgette</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=fine-georgette">Fine
                          Georgette</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=organza">Organza</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=pashmina">Pashmina</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=woolen">Woolen</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?fabric=russian-silk">Russian Silk</a>
                      </li>
                    </ul>
                  </div>

                  <div class="mega-col mega-price">
                    <h4>By Price</h4>
                    <ul>
                      <li>
                        <a href="all-product-listing.html?price=0-2999">Under ₹2,999</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?price=3000-5999">₹3,000 - ₹5,999</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?price=6000-9999">₹6,000 - ₹9,999</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?price=10000-14999">₹10,000 -
                          ₹14,999</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?price=15000-above">₹15,000 &amp;
                          Above</a>
                      </li>
                    </ul>
                  </div>
                </div>

                <div class="mega-strip">
                  <span>Handcrafted in Lucknow · Free shipping across India</span>
                  <a href="all-product-listing.html">
                    Shop All Products
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round">
                      <path d="M3 12h18M15 6l6 6-6 6" />
                    </svg>
                  </a>
                </div>
              </div>
            </li>

            <li>
              <a href="all-product-listing.html?collection=premium-collection">Premium Suits
                Collection</a>
            </li>

            <li class="hasMega hasDrop hide-lg">
              <a href="all-product-listing.html">
                Explore What's Trending
                <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 9l6 6 6-6" />
                </svg>
              </a>
              <div class="mega-menu mega-drop">
                <div class="mega-drop-inner">
                  <div class="mega-col">
                    <ul>
                      <li>
                        <a href="all-product-listing.html?collection=new-arrival">New
                          Arrival</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?collection=best-sellers">Best
                          Sellers</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?collection=premium-collection">Premium
                          Collection</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?collection=exclusive-collection">Exclusive
                          Collection</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?collection=special-offers">Special
                          Offers</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?collection=festive-season-sale">Festive
                          Season Sale</a>
                      </li>
                      <li>
                        <a href="all-product-listing.html?collection=stock-clearance">Stock
                          Clearance</a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </li>

            <li class="hide-lg"><a href="about.html">Our Story</a></li>
          </ul>
        </div>

        <div class="colC">
          <div class="search-box-wrapper">
            <button type="button" class="action-link search-btn" aria-label="Search">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7.5" />
                <path d="M16.5 16.5L21 21" />
              </svg>
            </button>
            <div class="formField">
              <input type="text" class="searchInput" placeholder="Search chikankari suits, unstitched sets..."
                autocomplete="off" />
              <div class="search-results">
                <p class="res-title">Suggestions</p>
                <ul class="res-list">
                  <li data-name="mul cotton chikankari 3-piece unstitched suit white">
                    <a href="product-detail.html">
                      <img src="{{ asset('assets/images/new/best-img1_22_11zon.png')}}"
                        alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White" />
                      <span class="res-text"><b>Mul Cotton Chikankari 3-Piece Unstitched
                          Suit</b><small>Lucknowi Chikankari</small></span>
                      <span class="res-price">₹6,499</span>
                    </a>
                  </li>
                  <li data-name="georgette mukaish chikankari unstitched suit pink">
                    <a href="product-detail.html">
                      <img src="{{ asset('assets/images/new/best-img2_20_11zon.png') }}"
                        alt="Georgette Mukaish Chikankari Unstitched Suit - Pink" />
                      <span class="res-text"><b>Georgette Mukaish Chikankari Unstitched
                          Suit</b><small>Chikankari with Mukaish</small></span>
                      <span class="res-price">₹8,999</span>
                    </a>
                  </li>
                  <li data-name="zari work chikankari wedding unstitched suit wine">
                    <a href="product-detail.html">
                      <img src="{{ asset('assets/images/new/new1_10_11zon.png') }}"
                        alt="Zari Work Chikankari Wedding Unstitched Suit - Wine" />
                      <span class="res-text"><b>Zari Work Chikankari Wedding Unstitched
                          Suit</b><small>Wedding Collection</small></span>
                      <span class="res-price">₹12,499</span>
                    </a>
                  </li>
                </ul>
                <p class="res-empty">
                  No products found. Try a different keyword.
                </p>
                <a href="all-product-listing.html" class="res-all">
                  View all results
                  <i class="fa-solid fa-arrow-right-long"></i>
                </a>
              </div>
            </div>
          </div>

          <div class="account-wrapper">
            <a href="dashboard.html#tab-1" class="action-link account-btn" aria-label="Account">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4.2" />
                <path d="M4 21c0-4.4 3.6-7.5 8-7.5s8 3.1 8 7.5" />
              </svg>
            </a>
            <div class="account-drop">
              <div class="acc-profile">
                <span class="acc-avatar">A</span>
                <div class="acc-info">
                  <h6>Ananya Kapoor</h6>
                  <p>ananya@example.com</p>
                </div>
              </div>
              <ul class="acc-list">
                <li>
                  <a href="dashboard.html#tab-1"><i class="fa-solid fa-table-columns"></i> My
                    Account</a>
                </li>
                <li>
                  <a href="dashboard.html#tab-2"><i class="fa-solid fa-truck-fast"></i> Track
                    Order</a>
                </li>
                <li>
                  <a href="dashboard.html#tab-3"><i class="fa-solid fa-box-open"></i> My Orders</a>
                </li>
                <li>
                  <a href="dashboard.html#tab-4"><i class="fa-regular fa-heart"></i> My Wishlist</a>
                </li>
                <li>
                  <a href="dashboard.html#tab-5"><i class="fa-regular fa-user"></i> My Profile</a>
                </li>
                <li>
                  <a href="contact.html"><i class="fa-solid fa-headset"></i> Contact Us</a>
                </li>
                <li class="acc-out">
                  <a href="javascript:void(0)"><i class="fa-solid fa-right-from-bracket"></i> Sign
                    Out</a>
                </li>
              </ul>
            </div>
          </div>

          <button data-model=".login-pop" class="action-link" aria-label="Wishlist">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
            </svg>
          </button>

          <button data-model=".cart-pop" class="action-link" aria-label="Bag">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 8h14l-1 12.5H6L5 8z" />
              <path d="M8.5 8V6.5a3.5 3.5 0 017 0V8" />
            </svg>
            <span class="count">0</span>
          </button>
        </div>
      </div>
    </div>

    <nav class="quick-nav" aria-label="Quick menu">
      <ul class="quick-nav-list">
        <li>
          <button type="button" class="qn-all" data-model=".ham-pop">
            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2"
              stroke-linecap="round">
              <path d="M3 6h18M3 12h18M3 18h18" />
            </svg>
            All Menu
          </button>
        </li>
        <li>
          <a href="all-product-listing.html?collection=new-arrival">New Arrivals</a>
        </li>
        <li><a href="all-product-listing.html">Shop by Style</a></li>
        <li><a href="category-listing.html">Occasions</a></li>
        <li><a href="category-listing.html">Pattern</a></li>
        <li><a href="category-listing.html">Work</a></li>
        <li><a href="category-listing.html">Fabric</a></li>
        <li>
          <a href="all-product-listing.html?collection=premium-collection">Premium Suits</a>
        </li>
        <li>
          <a href="all-product-listing.html?collection=stock-clearance" class="qn-sale">Sale</a>
        </li>
        <li><a href="about.html">Our Story</a></li>
      </ul>
    </nav>
  </header>

  <main>
    @yield('content')
  </main>

  <footer>
    <div class="footer-wrapper">
      <ul class="footer-top">
        <li>
          <i class="fa-regular fa-gem"></i>
          <div class="content">
            <p>Handcrafted Chikankari</p>
            <span>Lucknowi hand embroidery</span>
          </div>
        </li>
        <li>
          <i class="fa-solid fa-truck-fast"></i>
          <div class="content">
            <p>Pan-India Delivery</p>
            <span>Carefully packed, safely shipped</span>
          </div>
        </li>
        <li>
          <i class="fa-solid fa-rotate-left"></i>
          <div class="content">
            <p>Returns &amp; Exchange</p>
            <span>Hassle-free, as per our policy</span>
          </div>
        </li>
        <li>
          <i class="fa-solid fa-shield-halved"></i>
          <div class="content">
            <p>Secure Payments</p>
            <span>Safe and trusted checkout</span>
          </div>
        </li>
      </ul>
    </div>

    <div class="footer-wrapper-bottom">
      <div class="footer-middle">
        <div class="container">
          <div class="colA">
            <a href="index.html" class="logo"><img src="{{ asset('assets/images/logo2.png') }}" alt="" /></a>
            <p class="brand-desc">
              Orizaa in Style brings you hand-embroidered Lucknowi Chikankari
              unstitched suits and premium collections, inspired by the
              timeless art of Lucknow and ready to be tailored your way.
            </p>
            <ul class="social">
              <li>
                <a href="https://www.instagram.com/orizaa.style/" target="_blank" rel="noopener"
                  aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
              </li>
              <li>
                <a href="https://www.facebook.com/orizaastyle/" target="_blank" rel="noopener" aria-label="Facebook"><i
                    class="fa-brands fa-facebook-f"></i></a>
              </li>
              <li>
                <a href="https://www.youtube.com/@OrizaaStyle" target="_blank" rel="noopener" aria-label="YouTube"><i
                    class="fa-brands fa-youtube"></i></a>
              </li>
              <li>
                <a href="https://wa.me/919911645425" target="_blank" rel="noopener" aria-label="WhatsApp"><i
                    class="fa-brands fa-whatsapp"></i></a>
              </li>
            </ul>
          </div>

          <div class="colB">
            <h5>Shop</h5>
            <ul>
              <li><a href="all-product-listing.html">Chikankari Suits</a></li>
              <li>
                <a href="all-product-listing.html">Premium Collections</a>
              </li>
              <li>
                <a href="all-product-listing.html">Classic Lucknowi</a>
              </li>
              <li><a href="all-product-listing.html">Party Wear</a></li>
              <li>
                <a href="all-product-listing.html">Casual / Everyday</a>
              </li>
              <li><a href="all-product-listing.html">New Arrivals</a></li>
              <li><a href="all-product-listing.html">Stock Clearance</a></li>
            </ul>
          </div>

          <div class="colC">
            <h5>Information</h5>
            <ul>
              <li><a href="about.html">About Us</a></li>
              <li><a href="blog.html">Blogs</a></li>
              <li><a href="contact.html">Contact Us</a></li>
              <li><a href="privacy-policy.html">Privacy Policy</a></li>
              <li>
                <a href="terms-conditions.html">Terms &amp; Conditions</a>
              </li>
              <li><a href="shipping-policy.html">Shipping Policy</a></li>
              <li>
                <a href="refund-cancellation-policy.html">Refund &amp; Cancellation Policy</a>
              </li>
            </ul>
          </div>

          <div class="colD">
            <h5>Customer Care</h5>
            <ul>
              <li><a href="dashboard.html#tab-1">My Account</a></li>
              <li><a href="dashboard.html#tab-3">My Orders</a></li>
              <li><a href="dashboard.html#tab-4">Wishlist</a></li>
              <li><a href="shipping-policy.html">Shipping Information</a></li>
              <li>
                <a href="returns-exchange.html">Returns &amp; Exchange</a>
              </li>
              <li><a href="faqs.html">FAQs</a></li>
            </ul>
          </div>

          <div class="colE">
            <h5>Contact</h5>
            <h6 class="help-title">Need Help? We're Here for You.</h6>
            <p class="desc">
              Get in touch with our team for help with styles, tailoring,
              orders and more.
            </p>

            <form class="form" action="#" method="post">
              <div class="form-group">
                <input type="email" id="footEmail" name="email" placeholder=" " required />
                <label for="footEmail">Enter your email address</label>
              </div>
              <button type="submit" class="sub-btn">
                Join the Orizaa List
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="container">
          <p class="copyright">Copyright &copy; Orizaa in Style</p>

          <p class="credit">
            Design &amp; Developed by
            <a href="javascript:void(0)" target="_blank" rel="noopener">Web Mingo</a>.
          </p>

          <ul class="payment">
            <li><i class="fa-brands fa-cc-visa" aria-label="Visa"></i></li>
            <li>
              <i class="fa-brands fa-cc-mastercard" aria-label="Mastercard"></i>
            </li>
            <li>
              <i class="fa-brands fa-cc-amex" aria-label="American Express"></i>
            </li>
            <li>
              <i class="fa-brands fa-google-pay" aria-label="Google Pay"></i>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <nav class="float-menu" aria-label="Quick navigation">
      <a href="index.html" class="float-link active"><i class="fa-solid fa-house"></i><span>Home</span></a>
      <button type="button" class="float-link" data-model=".ham-pop" aria-label="Menu">
        <i class="fa-solid fa-bars"></i><span>Menu</span>
      </button>
      <a href="dashboard.html#tab-4" class="float-link">
        <i class="fa-regular fa-heart"></i><span>Wishlist</span><b class="f-count">0</b>
      </a>
      <a href="cart.html" class="float-link">
        <i class="fa-solid fa-bag-shopping"></i><span>Bag</span><b class="f-count">0</b>
      </a>
      <a href="dashboard.html#tab-1" class="float-link">
        <i class="fa-regular fa-user"></i><span>Account</span>
      </a>
    </nav>
  </footer>

  <div class="fixed-media">
    <a href="https://wa.me/919911645425" target="_blank" rel="noopener" class="wts" aria-label="Chat on WhatsApp">
      <svg viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path
          d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
      </svg>
    </a>
  </div>

  <!-- ===================== CART POP ===================== -->
  <div class="model cart-pop">
    <button class="close" type="button">
      <p>Close</p>
      <svg width="20" height="20" viewBox="0 0 26 26" fill="none">
        <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
    </button>

    <div class="model-body">
      <div class="cp-head">
        <h3>My Bag <span>3 items</span></h3>
      </div>

      <ul class="cp-list">
        <li class="cp-item">
          <a class="cp-img" href="javascript:void(0);">
            <img src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}"
              alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White" width="96" height="128" loading="lazy" />
          </a>
          <div class="cp-info">
            <span class="cp-cat">White-on-White</span>
            <h4 class="cp-name">
              <a href="javascript:void(0);">Mul Cotton Chikankari 3-Piece Unstitched Suit - White</a>
            </h4>
            <span class="cp-variant">White · 3-Piece Unstitched Set · Mul Cotton</span>
            <div class="cp-price">
              <strong>₹6,499</strong><del>₹7,999</del><span class="cp-off">19% off</span>
            </div>
            <div class="cp-actions">
              <div class="qty" role="group"
                aria-label="Quantity for Mul Cotton Chikankari 3-Piece Unstitched Suit - White">
                <button type="button" class="qty-minus" aria-label="Decrease quantity">
                  <i class="fa-solid fa-minus" aria-hidden="true"></i>
                </button>
                <input type="text" inputmode="numeric" value="1" aria-label="Quantity" />
                <button type="button" class="qty-plus" aria-label="Increase quantity">
                  <i class="fa-solid fa-plus" aria-hidden="true"></i>
                </button>
              </div>
              <button type="button" class="cp-remove">
                <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                Remove
              </button>
            </div>
          </div>
        </li>

        <li class="cp-item">
          <a class="cp-img" href="javascript:void(0);">
            <img src="{{ asset('assets/images/new/best-img2_20_11zon.png') }}"
              alt="Georgette Mukaish Chikankari Unstitched Suit - Pink" width="96" height="128" loading="lazy" />
          </a>
          <div class="cp-info">
            <span class="cp-cat">Mukaish Work</span>
            <h4 class="cp-name">
              <a href="javascript:void(0);">Georgette Mukaish Chikankari Unstitched Suit - Pink</a>
            </h4>
            <span class="cp-variant">Pink · Unstitched Set · Georgette</span>
            <div class="cp-price">
              <strong>₹8,999</strong><del>₹10,999</del><span class="cp-off">18% off</span>
            </div>
            <div class="cp-actions">
              <div class="qty" role="group"
                aria-label="Quantity for Georgette Mukaish Chikankari Unstitched Suit - Pink">
                <button type="button" class="qty-minus" aria-label="Decrease quantity">
                  <i class="fa-solid fa-minus" aria-hidden="true"></i>
                </button>
                <input type="text" inputmode="numeric" value="1" aria-label="Quantity" />
                <button type="button" class="qty-plus" aria-label="Increase quantity">
                  <i class="fa-solid fa-plus" aria-hidden="true"></i>
                </button>
              </div>
              <button type="button" class="cp-remove">
                <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                Remove
              </button>
            </div>
          </div>
        </li>

        <li class="cp-item">
          <a class="cp-img" href="javascript:void(0);">
            <img src="{{ asset('assets/images/new/best-img5_14_11zon.png') }}"
              alt="Floral Chikankari 2-Piece Unstitched Set - Lavender" width="96" height="128" loading="lazy" />
          </a>
          <div class="cp-info">
            <span class="cp-cat">2-Piece Set</span>
            <h4 class="cp-name">
              <a href="javascript:void(0);">Floral Chikankari 2-Piece Unstitched Set - Lavender</a>
            </h4>
            <span class="cp-variant">Lavender · 2-Piece Unstitched Set · Floral Pattern</span>
            <div class="cp-price">
              <strong>₹3,999</strong><del>₹4,999</del><span class="cp-off">20% off</span>
            </div>
            <div class="cp-actions">
              <div class="qty" role="group"
                aria-label="Quantity for Floral Chikankari 2-Piece Unstitched Set - Lavender">
                <button type="button" class="qty-minus" aria-label="Decrease quantity">
                  <i class="fa-solid fa-minus" aria-hidden="true"></i>
                </button>
                <input type="text" inputmode="numeric" value="1" aria-label="Quantity" />
                <button type="button" class="qty-plus" aria-label="Increase quantity">
                  <i class="fa-solid fa-plus" aria-hidden="true"></i>
                </button>
              </div>
              <button type="button" class="cp-remove">
                <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                Remove
              </button>
            </div>
          </div>
        </li>
      </ul>

      <!-- empty state: show when bag is empty, hide .cp-list and .cp-foot -->
      <div class="cp-empty" hidden>
        <span class="cp-empty-icon"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
        <h4>Your bag is empty</h4>
        <p>
          Explore our latest hand-embroidered Chikankari unstitched suits and
          sets.
        </p>
        <a href="/all-products" class="btn btn-primary">Shop Chikankari Suits</a>
      </div>

      <div class="cp-foot">
        <div class="cp-total">
          <span>Subtotal</span>
          <strong>₹19,497</strong>
        </div>
        <p class="cp-note">
          <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
          You have unlocked FREE shipping. Coupons are applied at checkout.
        </p>
        <div class="cp-btns">
          <a href="cart.html" class="btn btn-outline-primary">View Bag</a>
          <a href="checkout.html" class="btn btn-primary">Checkout</a>
        </div>
      </div>
    </div>
  </div>

  <div class="ham-pop">
    <div class="ham-body">
      <div class="ham-top">
        <button type="button" class="ham-back" data-ham-back>
          <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
          <span>Back</span>
        </button>

        <a href="index.html" class="ham-logo">
          <img src="{{ asset('assets/images/logo2.png') }}" alt="Orizaa in Style" title="Orizaa in Style" />
        </a>

        <button class="close close-btn" type="button" aria-label="Close menu">
          <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
      </div>

      <div class="ham-views">
        <!-- MAIN MENU -->
        <div class="ham-view is-active" data-ham-view="main" data-ham-title="Menu">
          <ul class="ham-list">
            <li class="active"><a href="index.html">Home</a></li>
            <li>
              <button type="button" class="ham-link" data-ham-open="style">
                <span class="ham-link-text">Shop by Style</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="collection">
                <span class="ham-link-text">Shop by Collection</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <a href="all-product-listing.html?collection=premium-collection">Premium Suits
                Collection</a>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="trending">
                <span class="ham-link-text">Explore What's Trending</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <a href="all-product-listing.html?collection=stock-clearance">Sale</a>
            </li>
            <li><a href="about.html">Our Story</a></li>
            <li><a href="blog.html">The Orizaa Journal</a></li>
            <li><a href="dashboard.html#tab-2">Track Order</a></li>
            <li><a href="returns-exchange.html">Returns</a></li>
            <li><a href="contact.html">Contact Us</a></li>
          </ul>
        </div>

        <!-- SHOP BY STYLE -->
        <div class="ham-view" data-ham-view="style" data-ham-title="Shop by Style" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Shop by Style</h3>
            <p class="ham-sub">
              Handcrafted unstitched suits, made to be tailored your way.
            </p>
          </div>
          <ul class="ham-list">
            <li>
              <button type="button" class="ham-link" data-ham-open="style-chikankari">
                <span class="ham-link-text">Lucknowi Chikankari</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="style-jaipur">
                <span class="ham-link-text">Jaipur Suits Collection</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="style-gujrati">
                <span class="ham-link-text">Gujrati Prints Suits</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="style-mp">
                <span class="ham-link-text">Madhya Pradesh Suits</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="style-bangali">
                <span class="ham-link-text">Bangali Suits Collection</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="style-all">
                <span class="ham-link-text">All Suits Collection</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <a href="all-product-listing.html">Explore All Suits &rarr;</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="style-chikankari" data-ham-title="Shop by Style" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Lucknowi Chikankari</h3>
            <p class="ham-sub">
              Delicate hand embroidery, handcrafted in Lucknow.
            </p>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?category=lucknowi-chikankari&amp;sub=traditional-lucknowi-chikankari">Traditional
                Lucknowi Chikankari</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=lucknowi-chikankari&amp;sub=white-on-white-collection">White-on-White
                Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=lucknowi-chikankari&amp;sub=timeless-classics">Timeless
                Classics</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=lucknowi-chikankari&amp;sub=designer-chikankari-suits">Designer
                Chikankari Suits</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=lucknowi-chikankari">Explore All Chikankari
                &rarr;</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="style-jaipur" data-ham-title="Shop by Style" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Jaipur Suits Collection</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a
                href="all-product-listing.html?category=jaipur-suits-collection&amp;sub=traditional-jaipur-hand-block-prints">Traditional
                Jaipur Hand Block Prints</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=jaipur-suits-collection&amp;sub=classic-jaipuri-collection">Classic
                Jaipuri Collection</a>
            </li>
            <li>
              <a
                href="all-product-listing.html?category=jaipur-suits-collection&amp;sub=designer-jaipur-suit-collection">Designer
                Jaipur Suit Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=jaipur-suits-collection&amp;sub=exclusive-jaipur-collection">Exclusive
                Jaipur Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=jaipur-suits-collection">Explore All Jaipur Suits
                &rarr;</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="style-gujrati" data-ham-title="Shop by Style" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Gujrati Prints Suits</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?category=gujrati-prints-suits&amp;sub=traditional-gujarati-prints">Traditional
                Gujarati Prints</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=gujrati-prints-suits&amp;sub=exclusive-gujarati-collection">Exclusive
                Gujarati Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=gujrati-prints-suits&amp;sub=designer-gujarati-suits">Designer
                Gujarati Suits</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=gujrati-prints-suits">Explore All Gujarati Suits
                &rarr;</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="style-mp" data-ham-title="Shop by Style" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Madhya Pradesh Suits</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?category=madhya-pradesh-suits&amp;sub=traditional-regional-prints">Traditional
                Regional Prints</a>
            </li>
            <li>
              <a
                href="all-product-listing.html?category=madhya-pradesh-suits&amp;sub=exclusive-madhya-pradesh-collection">Exclusive
                Madhya Pradesh Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=madhya-pradesh-suits&amp;sub=designer-madhya-pradesh-suits">Designer
                Madhya Pradesh Suits</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=madhya-pradesh-suits">Explore All Madhya Pradesh
                Suits &rarr;</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="style-bangali" data-ham-title="Shop by Style" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Bangali Suits Collection</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?category=bangali-suits-collection&amp;sub=traditional-bengali-textiles">Traditional
                Bengali Textiles</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=bangali-suits-collection&amp;sub=exclusive-bengali-collection">Exclusive
                Bengali Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=bangali-suits-collection&amp;sub=designer-bengali-suits">Designer
                Bengali Suits</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=bangali-suits-collection">Explore All Bengali
                Suits &rarr;</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="style-all" data-ham-title="Shop by Style" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">All Suits Collection</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?category=all-suits-collection&amp;sub=all-unstitched-suits">All
                Unstitched Suits</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=all-suits-collection&amp;sub=2-piece-suit-sets">2-Piece
                Suit Sets</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=all-suits-collection&amp;sub=3-piece-suit-sets">3-Piece
                Suit Sets</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=all-suits-collection&amp;sub=suit-sets-with-dupatta">Suit
                Sets with Dupatta</a>
            </li>
            <li>
              <a href="all-product-listing.html?category=all-suits-collection">Explore All Suits
                &rarr;</a>
            </li>
          </ul>
        </div>

        <!-- SHOP BY COLLECTION -->
        <div class="ham-view" data-ham-view="collection" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Shop by Collection</h3>
          </div>
          <ul class="ham-list">
            <li>
              <button type="button" class="ham-link" data-ham-open="collection-occasion">
                <span class="ham-link-text">By Occasions</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="collection-pattern">
                <span class="ham-link-text">By Pattern</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="collection-work">
                <span class="ham-link-text">By Work</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="collection-fabric">
                <span class="ham-link-text">By Fabric</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="collection-price">
                <span class="ham-link-text">By Price</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <a href="all-product-listing.html">Shop All Products &rarr;</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="collection-occasion" data-ham-title="Shop by Collection"
          aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">By Occasions</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?occasion=casual-everyday">Casual / Everyday</a>
            </li>
            <li>
              <a href="all-product-listing.html?occasion=office-formal-wear">Office / Formal Wear</a>
            </li>
            <li>
              <a href="all-product-listing.html?occasion=party-wear">Party Wear</a>
            </li>
            <li>
              <a href="all-product-listing.html?occasion=eid-special">Eid Special</a>
            </li>
            <li>
              <a href="all-product-listing.html?occasion=diwali-collection">Diwali Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?occasion=ethnic-wear">Ethnic Wear</a>
            </li>
            <li>
              <a href="all-product-listing.html?occasion=wedding-collection">Wedding Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?occasion=haldi-mehendi">Haldi &amp; Mehendi</a>
            </li>
            <li>
              <a href="all-product-listing.html?occasion=winter-collection">Winter Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?occasion=summer-collection">Summer Collection</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="collection-pattern" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">By Pattern</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?pattern=floral-pattern">Floral Pattern</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=buti-booti-pattern">Buti / Booti Pattern</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=all-over-embroidery">All-Over Embroidery</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=jaal-pattern">Jaal Pattern</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=paisley-buta">Paisley / Buta</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=leaf-pattern">Leaf Pattern</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=vine-bel-pattern">Vine / Bel Pattern</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=geometric-pattern">Geometric Pattern</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=border-pattern">Border Pattern</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=minimal-subtle-pattern">Minimal / Subtle
                Pattern</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=paseley">Paseley</a>
            </li>
            <li>
              <a href="all-product-listing.html?pattern=kairry">Kairry</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="collection-work" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">By Work</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?work=hand-embroidered">Hand Embroidered</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=machine-embroidery">Machine Embroidery</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=chikankari-with-mukaish">Chikankari with Mukaish</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=chikankari-with-sequins">Chikankari with Sequins</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=chikankari-with-mirror-work">Chikankari with Mirror
                Work</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=chikankari-with-zari-work">Chikankari with Zari
                Work</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=jaali-work">Jaali Work</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=hand-woven">Hand Woven</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=hand-block-print">Hand Block Print</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=hand-block-print-embroidery">Hand Block Print
                Embroidery</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=hand-block-print-with-banarsi">Hand Block Print with
                Banarsi</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=pitta-mukesh-work">Pitta Mukesh Work</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=arri-embroidery">Arri Embroidery</a>
            </li>
            <li>
              <a href="all-product-listing.html?work=tilla-embroidery">Tilla Embroidery</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="collection-fabric" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">By Fabric</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?fabric=cotton">Cotton</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=taj-cotton">Taj Cotton</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=muslin">Muslin</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=mulmul">Mulmul</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=kota-doriya">Kota Doriya</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=chiffon">Chiffon</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=crepe-chiffon">Crepe Chiffon</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=crape">Crape</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=moonga-silk">Moonga Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=raw-silk">Raw Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=paper-silk">Paper Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=maheshwari-silk">Maheshwari Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=tussar-silk">Tussar Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=mango-silk">Mango Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=mulberry-silk">Mulberry Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=kataan-silk">Kataan Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=chandery-silk">Chandery Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=mashru-silk">Mashru Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=modal-silk">Modal Silk</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=mul-chandery">Mul Chandery</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=viscose">Viscose</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=georgette">Georgette</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=faux-georgette">Faux Georgette</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=fine-georgette">Fine Georgette</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=organza">Organza</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=pashmina">Pashmina</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=woolen">Woolen</a>
            </li>
            <li>
              <a href="all-product-listing.html?fabric=russian-silk">Russian Silk</a>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="collection-price" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">By Price</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?price=0-2999">Under ₹2,999</a>
            </li>
            <li>
              <a href="all-product-listing.html?price=3000-5999">₹3,000 - ₹5,999</a>
            </li>
            <li>
              <a href="all-product-listing.html?price=6000-9999">₹6,000 - ₹9,999</a>
            </li>
            <li>
              <a href="all-product-listing.html?price=10000-14999">₹10,000 - ₹14,999</a>
            </li>
            <li>
              <a href="all-product-listing.html?price=15000-above">₹15,000 &amp; Above</a>
            </li>
          </ul>
        </div>

        <!-- EXPLORE WHAT'S TRENDING -->
        <div class="ham-view" data-ham-view="trending" data-ham-title="Explore What's Trending" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Explore What's Trending</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html?collection=new-arrival">New Arrival</a>
            </li>
            <li>
              <a href="all-product-listing.html?collection=best-sellers">Best Sellers</a>
            </li>
            <li>
              <a href="all-product-listing.html?collection=premium-collection">Premium Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?collection=exclusive-collection">Exclusive Collection</a>
            </li>
            <li>
              <a href="all-product-listing.html?collection=special-offers">Special Offers</a>
            </li>
            <li>
              <a href="all-product-listing.html?collection=festive-season-sale">Festive Season Sale</a>
            </li>
            <li>
              <a href="all-product-listing.html?collection=stock-clearance">Stock Clearance</a>
            </li>
          </ul>
        </div>
      </div>

      <div class="ham-bottom">
        <div class="ham-social">
          <a href="https://www.facebook.com/orizaastyle/" target="_blank" rel="noopener" title="Facebook"
            aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/orizaa.style/" target="_blank" rel="noopener" title="Instagram"
            aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>

          <a href="https://www.youtube.com/@OrizaaStyle" target="_blank" rel="noopener" title="YouTube"
            aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          <a href="https://wa.me/919911645425" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp"><i
              class="fa-brands fa-whatsapp"></i></a>
        </div>

        <a href="all-product-listing.html?collection=new-arrival" class="btn btn-primary header-cta">
          <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
          Shop New Arrivals
        </a>
      </div>
    </div>
  </div>

  <!-- ===================== LOGIN POP ===================== -->
  <div class="model login-pop">
    <button class="close" type="button">
      <p>Close</p>
      <svg width="20" height="20" viewBox="0 0 26 26" fill="none">
        <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
    </button>

    <div class="model-body">
      <a href="javascript:void(0);" class="pop-logo" aria-label="Orizaa Home">
        <img src="{{ asset('assets/images/logo.jpeg') }}" alt="" />
      </a>

      <div class="pop-title">
        <h3>Welcome Back</h3>
        <p>
          Login or create an account to track your orders, save your wishlist
          and check out faster.
        </p>
      </div>

      <ul class="tab-nav">
        <li class="active" data-tab="pop-login">Login</li>
        <li data-tab="pop-register">Create Account</li>
      </ul>

      <div class="tab-nav-content">
        <!-- LOGIN -->
        <div class="tabs active" data-tab="pop-login">
          <form class="form pop-form" novalidate>
            <div class="form-group">
              <input type="text" id="popLoginId" name="login_id" placeholder=" " autocomplete="username" />
              <label for="popLoginId">Email or Mobile Number</label>
            </div>
            <div class="form-group">
              <input type="password" id="popLoginPass" name="password" placeholder=" "
                autocomplete="current-password" />
              <label for="popLoginPass">Password</label>
            </div>
            <div class="pop-meta">
              <a href="javascript:void(0);">Forgot password?</a>
            </div>
            <button type="submit" class="btn btn-primary pop-submit">
              Login
            </button>
          </form>

          <div class="pop-divider"><span>or</span></div>

          <button type="button" class="pop-google">
            <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
              <path fill="#EA4335"
                d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
              <path fill="#4285F4"
                d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
              <path fill="#FBBC05"
                d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
              <path fill="#34A853"
                d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
            </svg>
            Continue with Google
          </button>
        </div>

        <!-- CREATE ACCOUNT -->
        <div class="tabs" data-tab="pop-register">
          <form class="form pop-form" novalidate>
            <div class="form-group">
              <input type="text" id="popRegName" name="full_name" placeholder=" " autocomplete="name" />
              <label for="popRegName">Full Name</label>
            </div>
            <div class="form-group">
              <input type="email" id="popRegEmail" name="email" placeholder=" " autocomplete="email" />
              <label for="popRegEmail">Email Address</label>
            </div>
            <div class="pop-row">
              <div class="form-group">
                <input type="tel" id="popRegMobile" name="mobile" placeholder=" " inputmode="numeric" maxlength="10"
                  autocomplete="tel" />
                <label for="popRegMobile">Mobile Number</label>
              </div>
              <div class="form-group">
                <input type="tel" id="popRegAlt" name="alternate_mobile" placeholder=" " inputmode="numeric"
                  maxlength="10" autocomplete="off" />
                <label for="popRegAlt">Alternate (optional)</label>
              </div>
            </div>
            <div class="form-group">
              <input type="password" id="popRegPass" name="password" placeholder=" " autocomplete="new-password" />
              <label for="popRegPass">Create Password</label>
            </div>
            <div class="form-group">
              <input type="password" id="popRegConfirm" name="password_confirmation" placeholder=" "
                autocomplete="new-password" />
              <label for="popRegConfirm">Confirm Password</label>
            </div>
            <button type="submit" class="btn btn-primary pop-submit">
              Create My Account
            </button>
            <p class="pop-note">
              By continuing, you agree to our
              <a href="javascript:void(0);">Terms &amp; Conditions</a> and
              <a href="javascript:void(0);">Privacy Policy</a>.
            </p>
          </form>

          <div class="pop-divider"><span>or</span></div>

          <button type="button" class="pop-google">
            <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
              <path fill="#EA4335"
                d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
              <path fill="#4285F4"
                d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
              <path fill="#FBBC05"
                d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
              <path fill="#34A853"
                d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
            </svg>
            Continue with Google
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================== QUICK VIEW POP ===================== -->
  <div class="model product-view-pop">
    <div class="model-body">
      <button class="close close-btn" type="button" aria-label="Close quick view">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>

      <div class="pvp-grid">
        <div class="pvp-visual">
          <img src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}"
            alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White" />
          <span class="pvp-badge">Bestseller</span>
        </div>

        <div class="pvp-content">
          <div class="pvp-meta">
            <span class="pvp-cat">White-on-White</span>
            <span class="pvp-rate"><i class="fa-solid fa-star"></i> 4.8</span>
          </div>

          <h4 class="pvp-title">
            Mul Cotton Chikankari 3-Piece Unstitched Suit - White
          </h4>

          <div class="pvp-price">
            <span class="price-now">₹6,499</span>
            <del class="price-old">₹7,999</del>
            <span class="price-off">19% OFF</span>
          </div>

          <p class="pvp-desc">
            Hand-embroidered Lucknowi Chikankari on soft mul cotton, supplied
            as an unstitched set so you can get it tailored exactly your way.
          </p>

          <div class="pvp-size">
            <span class="pvp-label">Select Set Type</span>
            <div class="pvp-size-list">
              <input type="radio" name="pvpSet" id="pvpT2" />
              <label for="pvpT2">2-Piece</label>
              <input type="radio" name="pvpSet" id="pvpT3" checked />
              <label for="pvpT3">3-Piece</label>
              <input type="radio" name="pvpSet" id="pvpT4" />
              <label for="pvpT4">With Dupatta</label>
            </div>
          </div>

          <div class="pvp-actions">
            <div class="pvp-qty qty">
              <button type="button" class="qty-minus" aria-label="Decrease quantity">
                <i class="fa-solid fa-minus"></i>
              </button>
              <input type="text" class="qty-input" value="1" readonly />
              <button type="button" class="qty-plus" aria-label="Increase quantity">
                <i class="fa-solid fa-plus"></i>
              </button>
            </div>

            <button type="button" data-id="SKU-C1" data-name="Mul Cotton Chikankari 3-Piece Unstitched Suit - White"
              data-toast-title="Added to Cart"
              data-toast-text="Mul Cotton Chikankari 3-Piece Unstitched Suit - White has been added to your cart."
              data-toast-type="success" class="btn btn-outline-black pvp-cart">
              Add to Cart
            </button>
          </div>

          <a href="cart.html" class="btn btn-primary pvp-buy">
            Buy Now <i class="fa-solid fa-arrow-right-long"></i>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================== OFFER POP ===================== -->
  <div class="model offer-pop">
    <div class="model-body">
      <button class="close close-btn" type="button" aria-label="Close offer">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>

      <div class="op-grid">
        <div class="op-visual">
          <img src="{{ asset('assets/images/new/offer.png') }}" alt="Orizaa welcome offer" loading="lazy" />
          <span class="op-badge"><b>10%</b> Off First Order</span>
        </div>

        <div class="op-content">
          <span class="op-eyebrow">A Little Privilege from Orizaa</span>
          <h4 class="op-title">A Beautiful Beginning</h4>
          <p class="op-desc">
            Discover your first Orizaa piece with a special welcome offer on
            hand-embroidered Chikankari unstitched suits and sets.
          </p>

          <div class="op-price">
            <span class="op-save">Extra 10% Off</span>
            <span class="op-min">on your first order</span>
          </div>

          <div class="op-coupon">
            <span class="op-label">Use Coupon Code</span>
            <div class="op-code-box">
              <span class="op-code">ORIAZA10</span>
              <button type="button" class="op-copy coupon-copy" data-code="ORIAZA10">
                <span>Copy Code</span>
              </button>
            </div>
          </div>

          <ul class="op-points">
            <li>
              <i class="fa-solid fa-check"></i> Valid on all collections
            </li>
            <li>
              <i class="fa-solid fa-check"></i> Free shipping above ₹2,999
            </li>
            <li><i class="fa-solid fa-check"></i> Limited time offer</li>
          </ul>

          <div class="op-btns">
            <a href="category-listing.html" class="btn btn-primary">
              Shop Now <i class="fa-solid fa-arrow-right-long"></i>
            </a>
            <a href="category-listing.html" class="btn btn-outline-primary">View All Offers</a>
          </div>

          <p class="op-note">*Terms &amp; conditions apply.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="model video-pop">
    <div class="model-body">
      <button class="close-video close">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0.75 0.75L23.25 23.25M0.75 23.25L23.25 0.75" stroke="black" stroke-linecap="round"
            stroke-linejoin="round" />
        </svg>
      </button>

      <iframe id="iframe1" allow="autoplay; fullscreen" src=""></iframe>
    </div>
  </div>

  <div class="overlay"></div>

  <!-- ================= jQuery ================= -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-visible/1.2.0/jquery.visible.min.js"
    integrity="sha512-771ZvVCYr4EfUGXr63AcX7thw7EKa6QE1fhxi8JG7mPacB/arC0cyvYPXKUkCrX2sYKnnFCZby3ZZik42jOuSQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.0/jquery-ui.min.js"
    integrity="sha512-MlEyuwT6VkRXExjj8CdBKNgd+e2H+aYZOCUaCrt9KRk6MlZDOs91V1yK22rwm8aCIsb5Ec1euL8f0g58RKT/Pg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.3.0/js/glightbox.min.js"></script>
  <!-- ================= Swiper ================= -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>

  <!-- ================= Project JS ================= -->
  <script src="{{ asset('assets/js/animate.js') }}"></script>
  <script src="{{ asset('assets/js/fancybox.js') }}"></script>
  <script src="{{ asset('assets/js/function.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>


  @stack('scripts')
  @include('layouts.tracking-body-bottom')

</body>

</html>