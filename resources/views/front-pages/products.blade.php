@extends('layouts.app')
@section('title', 'All product listing | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/product-listing/product-listing.css') }}">
@endpush

@section('content')

  <section class="listing-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="javascript:void(0)">All Collections</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">All Products</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">All Collections</span>
          <h1 class="banner-title">
            A Curated World<br />of Indian Elegance
          </h1>
          <p class="banner-desc">
            Discover Lucknowi Chikankari suits, statement lehengas and
            celebration-ready ensembles, thoughtfully curated for every
            occasion.
          </p>
          <div class="banner-btns">
            <a href="#listingMain" class="btn btn-primary"
              >Shop the Collection</a
            >
            <a href="chikankari.html" class="btn btn-outline-black"
              >Explore Chikankari</a
            >
          </div>
          <p class="banner-note">
            Refined silhouettes · Intricate embroidery · Timeless style
          </p>
        </div>

        <div class="banner-visual">
          <img
            src="{{ asset('assets/images/new/comman-banner.png') }}"
            alt="Orizaa Chikankari collection"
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

  <section class="listing-main" id="listingMain">
    <div class="container">
      <input
        type="checkbox"
        id="filterToggle"
        class="filter-toggle"
        hidden
      />

      <div class="listing-toolbar">
        <p class="listing-count">
          Showing <b>1–24</b> of <b>128</b> products
        </p>
        <div class="listing-tools">
          <label for="filterToggle" class="tool-btn"
            ><i class="fa-solid fa-sliders"></i> Filter</label
          >
          <div class="view-switch" aria-label="Grid view">
            <button
              type="button"
              class="view-btn"
              data-cols="3"
              aria-label="3 columns"
            >
              <i class="fa-solid fa-table-cells-large"></i>
            </button>
            <button
              type="button"
              class="view-btn active"
              data-cols="4"
              aria-label="4 columns"
            >
              <i class="fa-solid fa-table-cells"></i>
            </button>
          </div>
          <div class="listing-sort">
            <label for="listingSort">Sort By</label>
            <div class="sort-box">
              <select id="listingSort" name="sort">
                <option value="recommended">Recommended</option>
                <option value="newest">Newest Arrivals</option>
                <option value="sold">Best Selling</option>
                <option value="rating">Customer Rating</option>
                <option value="discount">Biggest Discount</option>
                <option value="low">Price: Low to High</option>
                <option value="high">Price: High to Low</option>
              </select>
              <i class="fa-solid fa-chevron-down"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="listing-layout">
        <label
          for="filterToggle"
          class="filter-overlay"
          aria-hidden="true"
        ></label>

        <form
          class="listing-filter"
          id="filterPanel"
          action="#"
          method="get"
          aria-label="Product filters"
        >
          <div class="f-head">
            <div class="f-ttl">
              <span class="f-icon"
                ><i class="fa-solid fa-sliders"></i
              ></span>
              <h4>Filter By</h4>
            </div>
            <button type="reset" class="f-clear">Clear All</button>
            <label
              for="filterToggle"
              class="f-close"
              aria-label="Close filters"
              ><i class="fa-solid fa-xmark"></i
            ></label>
          </div>

          <div class="f-scroll">
            <details class="f-group" open>
              <summary>Availability</summary>
              <div class="f-body f-switches">
                <label class="f-switch"
                  ><input
                    type="checkbox"
                    name="availability"
                    value="in-stock" /><span class="f-text"
                    >In Stock Only</span
                  ><span class="f-track"></span
                ></label>
                <label class="f-switch"
                  ><input
                    type="checkbox"
                    name="availability"
                    value="ready-to-ship" /><span class="f-text"
                    >Ready to Ship<small
                      >Dispatched within 48 hours</small
                    ></span
                  ><span class="f-track"></span
                ></label>
                <label class="f-switch"
                  ><input
                    type="checkbox"
                    name="availability"
                    value="made-to-measure" /><span class="f-text"
                    >Made to Measure<small
                      >Stitched to your size</small
                    ></span
                  ><span class="f-track"></span
                ></label>
              </div>
            </details>

            <details class="f-group" open>
              <summary>Category</summary>
              <div class="f-body f-chips">
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="category"
                    value="chikankari-suits"
                  /><span>Chikankari Suits</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="category"
                    value="premium-suits"
                  /><span>Premium Suits</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="category"
                    value="bridal-lehenga"
                  /><span>Bridal &amp; Lehenga</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="category"
                    value="party-festive"
                  /><span>Party &amp; Festive</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="category"
                    value="casual-wear"
                  /><span>Casual Wear</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="category"
                    value="dupatta-accessories"
                  /><span>Dupattas</span></label
                >
              </div>
            </details>

            <details class="f-group" open>
              <summary>Price</summary>
              <div class="f-body">
                <div class="price-range" data-min="1000" data-max="50000">
                  <div class="range-track">
                    <span class="range-fill"></span>
                  </div>
                  <input
                    type="range"
                    class="range-min"
                    min="1000"
                    max="50000"
                    step="500"
                    value="1000"
                    aria-label="Minimum price"
                  />
                  <input
                    type="range"
                    class="range-max"
                    min="1000"
                    max="50000"
                    step="500"
                    value="50000"
                    aria-label="Maximum price"
                  />
                </div>
                <div class="price-inputs">
                  <label
                    ><span>Min</span><b>₹</b
                    ><input
                      type="number"
                      name="price_min"
                      class="in-min"
                      value="1000"
                      min="1000"
                      max="50000"
                      step="500"
                  /></label>
                  <i class="price-dash"></i>
                  <label
                    ><span>Max</span><b>₹</b
                    ><input
                      type="number"
                      name="price_max"
                      class="in-max"
                      value="50000"
                      min="1000"
                      max="50000"
                      step="500"
                  /></label>
                </div>
              </div>
            </details>

            <details class="f-group" open>
              <summary>Color</summary>
              <div class="f-body f-swatches">
                <label class="f-swatch" title="Ivory"
                  ><input type="checkbox" name="color" value="ivory" /><span
                    style="--c: #f3ecd9"
                  ></span
                ></label>
                <label class="f-swatch" title="White"
                  ><input type="checkbox" name="color" value="white" /><span
                    style="--c: #ffffff"
                  ></span
                ></label>
                <label class="f-swatch" title="Pastel Pink"
                  ><input type="checkbox" name="color" value="pink" /><span
                    style="--c: #f1c4cc"
                  ></span
                ></label>
                <label class="f-swatch" title="Peach"
                  ><input type="checkbox" name="color" value="peach" /><span
                    style="--c: #f4c7a8"
                  ></span
                ></label>
                <label class="f-swatch" title="Mint"
                  ><input type="checkbox" name="color" value="mint" /><span
                    style="--c: #bfe0cf"
                  ></span
                ></label>
                <label class="f-swatch" title="Powder Blue"
                  ><input type="checkbox" name="color" value="blue" /><span
                    style="--c: #b9d3ea"
                  ></span
                ></label>
                <label class="f-swatch" title="Lemon"
                  ><input type="checkbox" name="color" value="lemon" /><span
                    style="--c: #f3e6a2"
                  ></span
                ></label>
                <label class="f-swatch" title="Lavender"
                  ><input
                    type="checkbox"
                    name="color"
                    value="lavender" /><span style="--c: #d6c8e8"></span
                ></label>
                <label class="f-swatch" title="Rose Gold"
                  ><input
                    type="checkbox"
                    name="color"
                    value="rose-gold" /><span style="--c: #d9a38f"></span
                ></label>
                <label class="f-swatch" title="Red"
                  ><input type="checkbox" name="color" value="red" /><span
                    style="--c: #b3202f"
                  ></span
                ></label>
                <label class="f-swatch" title="Wine"
                  ><input type="checkbox" name="color" value="wine" /><span
                    style="--c: #5e1a33"
                  ></span
                ></label>
                <label class="f-swatch" title="Emerald"
                  ><input type="checkbox" name="color" value="green" /><span
                    style="--c: #1f6b4f"
                  ></span
                ></label>
                <label class="f-swatch" title="Navy"
                  ><input type="checkbox" name="color" value="navy" /><span
                    style="--c: #1c2a4a"
                  ></span
                ></label>
                <label class="f-swatch" title="Black"
                  ><input type="checkbox" name="color" value="black" /><span
                    style="--c: #222"
                  ></span
                ></label>
              </div>
            </details>

            <details class="f-group" open>
              <summary>Style</summary>
              <div class="f-body f-list">
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="style"
                    value="anarkali"
                  /><span class="f-box"></span
                  ><span class="f-text">Anarkali</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="style"
                    value="straight"
                  /><span class="f-box"></span
                  ><span class="f-text">Straight Suit</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="style"
                    value="sharara"
                  /><span class="f-box"></span
                  ><span class="f-text">Sharara Set</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="style"
                    value="gharara"
                  /><span class="f-box"></span
                  ><span class="f-text">Gharara Set</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="style"
                    value="palazzo"
                  /><span class="f-box"></span
                  ><span class="f-text">Palazzo Set</span></label
                >
                <label class="f-check"
                  ><input type="checkbox" name="style" value="kurta" /><span
                    class="f-box"
                  ></span
                  ><span class="f-text">Kurta Set</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="style"
                    value="lehenga"
                  /><span class="f-box"></span
                  ><span class="f-text">Lehenga</span></label
                >
                <label class="f-check"
                  ><input type="checkbox" name="style" value="coord" /><span
                    class="f-box"
                  ></span
                  ><span class="f-text">Co-ord Set</span></label
                >
              </div>
            </details>

            <details class="f-group" open>
              <summary>Embroidery Work</summary>
              <div class="f-body f-list">
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="work"
                    value="hand-chikankari"
                  /><span class="f-box"></span
                  ><span class="f-text">Hand Chikankari</span></label
                >
                <label class="f-check"
                  ><input type="checkbox" name="work" value="shadow" /><span
                    class="f-box"
                  ></span
                  ><span class="f-text">Shadow Work</span></label
                >
                <label class="f-check"
                  ><input type="checkbox" name="work" value="jaali" /><span
                    class="f-box"
                  ></span
                  ><span class="f-text">Jaali Work</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="work"
                    value="phanda-murri"
                  /><span class="f-box"></span
                  ><span class="f-text">Phanda &amp; Murri</span></label
                >
                <label class="f-check"
                  ><input type="checkbox" name="work" value="tepchi" /><span
                    class="f-box"
                  ></span
                  ><span class="f-text">Tepchi</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="work"
                    value="bakhiya"
                  /><span class="f-box"></span
                  ><span class="f-text">Bakhiya</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="work"
                    value="zardozi"
                  /><span class="f-box"></span
                  ><span class="f-text">Zardozi</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="work"
                    value="gota-patti"
                  /><span class="f-box"></span
                  ><span class="f-text">Gota Patti</span></label
                >
                <label class="f-check"
                  ><input type="checkbox" name="work" value="mirror" /><span
                    class="f-box"
                  ></span
                  ><span class="f-text">Mirror Work</span></label
                >
                <label class="f-check"
                  ><input type="checkbox" name="work" value="resham" /><span
                    class="f-box"
                  ></span
                  ><span class="f-text">Resham Thread</span></label
                >
              </div>
            </details>

            <details class="f-group">
              <summary>Fabric</summary>
              <div class="f-body f-chips">
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="fabric"
                    value="cotton"
                  /><span>Cotton</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="fabric"
                    value="mulmul"
                  /><span>Mulmul</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="fabric"
                    value="georgette"
                  /><span>Georgette</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="fabric"
                    value="organza"
                  /><span>Organza</span></label
                >
                <label class="f-chip"
                  ><input type="checkbox" name="fabric" value="silk" /><span
                    >Silk</span
                  ></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="fabric"
                    value="chanderi"
                  /><span>Chanderi</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="fabric"
                    value="linen"
                  /><span>Linen</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="fabric"
                    value="velvet"
                  /><span>Velvet</span></label
                >
              </div>
            </details>

            <details class="f-group">
              <summary>Occasion</summary>
              <div class="f-body f-chips">
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="occasion"
                    value="wedding"
                  /><span>Wedding</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="occasion"
                    value="bridal"
                  /><span>Bridal</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="occasion"
                    value="festive"
                  /><span>Festive</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="occasion"
                    value="eid"
                  /><span>Eid</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="occasion"
                    value="party"
                  /><span>Party</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="occasion"
                    value="office"
                  /><span>Workwear</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="occasion"
                    value="everyday"
                  /><span>Everyday</span></label
                >
              </div>
            </details>

            <details class="f-group">
              <summary>Size</summary>
              <div class="f-body f-sizes">
                <label class="f-size"
                  ><input type="checkbox" name="size" value="xs" /><span
                    >XS</span
                  ></label
                >
                <label class="f-size"
                  ><input type="checkbox" name="size" value="s" /><span
                    >S</span
                  ></label
                >
                <label class="f-size"
                  ><input type="checkbox" name="size" value="m" /><span
                    >M</span
                  ></label
                >
                <label class="f-size"
                  ><input type="checkbox" name="size" value="l" /><span
                    >L</span
                  ></label
                >
                <label class="f-size"
                  ><input type="checkbox" name="size" value="xl" /><span
                    >XL</span
                  ></label
                >
                <label class="f-size"
                  ><input type="checkbox" name="size" value="xxl" /><span
                    >XXL</span
                  ></label
                >
                <label class="f-size"
                  ><input type="checkbox" name="size" value="3xl" /><span
                    >3XL</span
                  ></label
                >
                <label class="f-size"
                  ><input type="checkbox" name="size" value="4xl" /><span
                    >4XL</span
                  ></label
                >
                <label class="f-size"
                  ><input type="checkbox" name="size" value="free" /><span
                    >Free</span
                  ></label
                >
              </div>
            </details>

            <details class="f-group">
              <summary>Sleeve</summary>
              <div class="f-body f-chips">
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="sleeve"
                    value="sleeveless"
                  /><span>Sleeveless</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="sleeve"
                    value="short"
                  /><span>Short</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="sleeve"
                    value="three-quarter"
                  /><span>Three-Quarter</span></label
                >
                <label class="f-chip"
                  ><input type="checkbox" name="sleeve" value="full" /><span
                    >Full</span
                  ></label
                >
              </div>
            </details>

            <details class="f-group">
              <summary>Set Includes</summary>
              <div class="f-body f-chips">
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="includes"
                    value="kurta-only"
                  /><span>Kurta Only</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="includes"
                    value="two-piece"
                  /><span>2 Piece</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="includes"
                    value="three-piece"
                  /><span>3 Piece</span></label
                >
                <label class="f-chip"
                  ><input
                    type="checkbox"
                    name="includes"
                    value="with-dupatta"
                  /><span>With Dupatta</span></label
                >
              </div>
            </details>

            <details class="f-group">
              <summary>Customer Rating</summary>
              <div class="f-body f-list">
                <label class="f-check"
                  ><input type="radio" name="rating" value="4.5" /><span
                    class="f-box is-radio"
                  ></span
                  ><span class="f-text f-stars"
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-solid fa-star"></i
                    ><em>4.5 &amp; Above</em></span
                  ></label
                >
                <label class="f-check"
                  ><input type="radio" name="rating" value="4" /><span
                    class="f-box is-radio"
                  ></span
                  ><span class="f-text f-stars"
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-regular fa-star"></i
                    ><em>4.0 &amp; Above</em></span
                  ></label
                >
                <label class="f-check"
                  ><input type="radio" name="rating" value="3" /><span
                    class="f-box is-radio"
                  ></span
                  ><span class="f-text f-stars"
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-solid fa-star"></i
                    ><i class="fa-regular fa-star"></i
                    ><i class="fa-regular fa-star"></i
                    ><em>3.0 &amp; Above</em></span
                  ></label
                >
              </div>
            </details>

            <details class="f-group">
              <summary>Discount</summary>
              <div class="f-body f-list">
                <label class="f-check"
                  ><input type="radio" name="discount" value="10" /><span
                    class="f-box is-radio"
                  ></span
                  ><span class="f-text">10% &amp; Above</span></label
                >
                <label class="f-check"
                  ><input type="radio" name="discount" value="20" /><span
                    class="f-box is-radio"
                  ></span
                  ><span class="f-text">20% &amp; Above</span></label
                >
                <label class="f-check"
                  ><input type="radio" name="discount" value="30" /><span
                    class="f-box is-radio"
                  ></span
                  ><span class="f-text">30% &amp; Above</span></label
                >
                <label class="f-check"
                  ><input type="radio" name="discount" value="40" /><span
                    class="f-box is-radio"
                  ></span
                  ><span class="f-text">40% &amp; Above</span></label
                >
              </div>
            </details>

            <details class="f-group">
              <summary>Collection</summary>
              <div class="f-body f-list">
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="collection"
                    value="new"
                  /><span class="f-box"></span
                  ><span class="f-text">New Arrivals</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="collection"
                    value="best"
                  /><span class="f-box"></span
                  ><span class="f-text">Best Sellers</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="collection"
                    value="signature"
                  /><span class="f-box"></span
                  ><span class="f-text">Signature Edit</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="collection"
                    value="festive"
                  /><span class="f-box"></span
                  ><span class="f-text">Festive Collection</span></label
                >
                <label class="f-check"
                  ><input
                    type="checkbox"
                    name="collection"
                    value="limited"
                  /><span class="f-box"></span
                  ><span class="f-text">Limited Edit</span></label
                >
              </div>
            </details>
          </div>

          <div class="f-foot">
            <button type="reset" class="btn btn-outline-black">
              Clear All
            </button>
            <button type="submit" class="btn btn-primary">
              Apply Filters
            </button>
          </div>
        </form>

        <div class="listing-content">
          <div class="listing-grid" id="listingGrid">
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

          <nav class="listing-pagination" aria-label="Product pages">
            <a
              href="javascript:void(0)"
              class="pg-nav is-disabled"
              aria-disabled="true"
              ><i class="fa-solid fa-arrow-left-long"></i> Previous</a
            >
            <ul>
              <li>
                <a
                  href="javascript:void(0)"
                  class="active"
                  aria-current="page"
                  >01</a
                >
              </li>
              <li><a href="javascript:void(0)">02</a></li>
              <li><a href="javascript:void(0)">03</a></li>
              <li><a href="javascript:void(0)">04</a></li>
              <li class="dots">…</li>
              <li><a href="javascript:void(0)">08</a></li>
            </ul>
            <a href="javascript:void(0)" class="pg-nav"
              >Next <i class="fa-solid fa-arrow-right-long"></i
            ></a>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <section class="listing-recent">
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
            </div>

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
                      >Zari Work Chikankari Wedding Unstitched Suit -
                      Wine</a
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
            </div>

            <div class="swiper-slide">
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

            <div class="swiper-slide">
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
                      >Designer Chikankari 3-Piece Unstitched Suit -
                      Black</a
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

  <section class="listing-journal texture">
    <div class="container">
      <div class="journal-grid">
        <div class="journal-visual">
          <figure class="journal-photo">
            <img
              src="{{ asset('assets/images/new/offer.png') }}"
              alt="The art of dressing for every occasion"
              loading="lazy"
            />
            <figcaption class="journal-cap">The Orizaa Edit</figcaption>
          </figure>
        </div>

        <div class="journal-content">
          <div class="heading">
            <span>The Orizaa Journal</span>
            <h3>The Art of Dressing for Every Occasion</h3>
          </div>
          <p>
            From heirloom-inspired Chikankari to contemporary festive
            silhouettes, discover styles that celebrate Indian craftsmanship
            with a modern point of view.
          </p>
          <div class="btn-group">
            <a href="javascript:void(0)" class="btn btn-primary"
              >Explore the Collection
              <i class="fa-solid fa-arrow-right-long"></i
            ></a>
            <a href="our-story.html" class="btn btn-outline-black"
              >Our Story</a
            >
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="listing-like">
    <div class="container">
      <div class="sec-head">
        <div class="heading">
          <span>Curated for You</span>
          <h3>You May <span>Also Love</span></h3>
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
            </div>

            <div class="swiper-slide">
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
                      >Traditional Lucknowi Chikankari 3-Piece Unstitched
                      Suit - Powder Blue</a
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
            </div>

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

@endsection

@push('scripts')
<script>
      (function () {
        var range = document.querySelector(".price-range");
        if (range) {
          var form = range.closest("form");
          var minR = range.querySelector(".range-min");
          var maxR = range.querySelector(".range-max");
          var fill = range.querySelector(".range-fill");
          var minI = form.querySelector(".in-min");
          var maxI = form.querySelector(".in-max");
          var MIN = parseInt(range.dataset.min, 10);
          var MAX = parseInt(range.dataset.max, 10);
          var GAP = 500;

          function paint() {
            var a = parseInt(minR.value, 10);
            var b = parseInt(maxR.value, 10);
            fill.style.left = ((a - MIN) / (MAX - MIN)) * 100 + "%";
            fill.style.right = 100 - ((b - MIN) / (MAX - MIN)) * 100 + "%";
            minR.style.zIndex = a > MAX - (MAX - MIN) * 0.1 ? 3 : 2;
            maxR.style.zIndex = 2;
          }

          function fromRange(e) {
            var a = parseInt(minR.value, 10);
            var b = parseInt(maxR.value, 10);
            if (b - a < GAP) {
              if (e.target === minR) {
                a = b - GAP;
                minR.value = a;
              } else {
                b = a + GAP;
                maxR.value = b;
              }
            }
            minI.value = a;
            maxI.value = b;
            paint();
          }

          function fromInput() {
            var a = parseInt(minI.value, 10);
            var b = parseInt(maxI.value, 10);
            if (isNaN(a)) a = MIN;
            if (isNaN(b)) b = MAX;
            a = Math.max(MIN, Math.min(a, MAX - GAP));
            b = Math.min(MAX, Math.max(b, a + GAP));
            minI.value = a;
            maxI.value = b;
            minR.value = a;
            maxR.value = b;
            paint();
          }

          minR.addEventListener("input", fromRange);
          maxR.addEventListener("input", fromRange);
          minI.addEventListener("change", fromInput);
          maxI.addEventListener("change", fromInput);
          form.addEventListener("reset", function () {
            setTimeout(function () {
              minR.value = MIN;
              maxR.value = MAX;
              minI.value = MIN;
              maxI.value = MAX;
              paint();
            }, 0);
          });
          paint();
        }

        var grid = document.getElementById("listingGrid");
        var btns = document.querySelectorAll(".view-switch .view-btn");
        if (grid && btns.length) {
          btns.forEach(function (btn) {
            btn.addEventListener("click", function () {
              btns.forEach(function (b) {
                b.classList.remove("active");
              });
              btn.classList.add("active");
              grid.classList.toggle("is-3", btn.dataset.cols === "3");
            });
          });
        }
      })();
    </script>
@endpush