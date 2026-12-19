$(function () {
  var S = window.SHOP;
  var headers = { "X-CSRF-TOKEN": S.csrf, "Accept": "application/json" };

  var money = function (n) { return "₹" + Math.round(n).toLocaleString("en-IN"); };
  var notify = function (type, title, text) {
    if (typeof window.showToast === "function") window.showToast(title, text || "", type);
    else window.alert((title ? title + ": " : "") + (text || ""));
  };
  var failMessage = function (xhr) {
    var j = xhr.responseJSON || {};
    if (j.errors) return j.errors[Object.keys(j.errors)[0]][0];
    if (j.message) return j.message;
    if (xhr.status === 419) return "Your session expired. Please refresh the page.";
    if (xhr.status === 429) return "Too many attempts. Please try again in a minute.";
    return "Something went wrong. Please try again.";
  };
  var openLogin = function () { $('[data-model=".login-pop"]').first().trigger("click"); };
  var updateCounts = function (n) {
    $('[data-model=".cart-pop"] .count').text(n);
    $('.float-link[href*="cart"] .f-count').text(n);
  };

  /* Shared: called with any cart JSON response (add / remove / qty) */
  window.applyCart = function (r) {
    if (r.cart_count !== undefined) {
      $('[data-model=".cart-pop"] .count').text(r.cart_count);
      $('.float-link[href*="cart"] .f-count').text(r.cart_count);
    }
    if (r.mini_cart_html) $("#miniCartBody").html(r.mini_cart_html);
  };

  /* Core: add to cart. data = {product_id, quantity, ...variant ids, selected_values} */
  var addToCart = function (data, $btn, buyNow, label) {
    if ($btn.data("busy")) return;
    $btn.data("busy", true).prop("disabled", true);
    var old = $btn.text();
    $btn.text("Adding...");

    $.ajax({ url: S.urls.cart, type: "POST", data: data, dataType: "json", headers: headers })
      .done(function (r) {
        if (!r.status) return notify("error", "Could not add to cart", r.message);
        window.applyCart(r);
        if (buyNow) { window.location.href = S.urls.cartPage; return; }
        notify("success", "Added to Cart", (label || "Item") + " has been added to your cart.");
      })
      .fail(function (xhr) { notify("error", "Could not add to cart", failMessage(xhr)); })
      .always(function () { $btn.data("busy", false).prop("disabled", false).text(old); });
  };

  /* ---------- Card: simple products ---------- */
  $(document).on("click", ".js-card-cart, .js-card-buy", function (e) {
    e.preventDefault();
    var $b = $(this);
    addToCart(
      { product_id: $b.data("id"), quantity: parseInt($b.data("qty"), 10) || 1 },
      $b, $b.hasClass("js-card-buy"), $b.data("name")
    );
  });

  /* ---------- Wishlist (cards) ---------- */
  var setHeart = function ($b, added) {
    $b.toggleClass("active", added);
    $b.find("i").attr("class", added ? "fa-solid fa-heart" : "fa-regular fa-heart");
  };

  $(document).on("click", ".js-card-wish", function (e) {
    e.preventDefault();
    e.stopPropagation();
    var $b = $(this);
    if ($b.data("busy")) return;
    $b.data("busy", true);

    $.ajax({ url: S.urls.wishlist, type: "POST", data: { product_id: $b.data("product") }, dataType: "json", headers: headers })
      .done(function (r) {
        if (!r.success) return notify("error", "Wishlist", r.message);
        // same product may appear in several sliders on the page
        setHeart($('.js-card-wish[data-product="' + $b.data("product") + '"]'), r.added);
        $('[data-wish-count], .float-link[href*="tab-4"] .f-count').text(r.count);
        notify("success", "Wishlist", r.message);
      })
      .fail(function (xhr) {
        if (xhr.status === 401) { notify("error", "Wishlist", "Please login to use your wishlist."); openLogin(); return; }
        notify("error", "Wishlist", failMessage(xhr));
      })
      .always(function () { $b.data("busy", false); });
  });

  /* ---------- Quick view ---------- */
  var Q = null; // current product + state

  var pick = function (type, sel) {
    var found = null;
    $.each(Q.variants, function (_, v) {
      if (v.type !== type || !v.values.length) return;
      var fits = v.values.every(function (id) { return sel.indexOf(id) !== -1; });
      if (fits && (!found || v.values.length > found.values.length)) found = v;
    });
    return found;
  };

  var qSelected = function () {
    var ids = [];
    $('#pvpOptions input[type=radio]:checked').each(function () { ids.push(parseInt(this.value, 10)); });
    return ids;
  };

  var qRefresh = function () {
    var sel = qSelected();
    var pv = pick("price", sel), sv = pick("stock", sel), iv = pick("image", sel);

    Q.ids = {};
    $.each({ price_variant_id: pv, image_variant_id: iv, stock_variant_id: sv, sku_variant_id: pick("sku", sel) },
      function (k, row) { if (row) Q.ids[k] = row.id; });

    var price = pv && pv.price !== null ? pv.price : Q.price;
    var mrp = pv && pv.mrp ? pv.mrp : Q.mrp;
    var stock = sv ? sv.stock : Q.stock;
    var unavailable = Q.hasStockVariants && !sv;
    var inStock = !unavailable && stock >= Q.minQty;
    var off = mrp > price ? Math.round((mrp - price) / mrp * 100) : 0;

    $("#pvpPrice").text(money(price));
    $("#pvpOld").text(money(mrp)).toggle(off > 0);
    $("#pvpOff").text(off + "% OFF").toggle(off > 0);
    $("#pvpStock").text(unavailable ? "Unavailable" : inStock ? (stock <= 5 ? "Only " + stock + " left" : "In Stock") : "Out of Stock");
    $("#pvpImg").attr("src", iv && iv.images && iv.images.length ? iv.images[0].full : Q.image);

    $("#pvpCart").prop("disabled", !inStock).text(inStock ? "Add to Cart" : (unavailable ? "Unavailable" : "Out of Stock"));
    $("#pvpBuy").toggle(inStock);

    Q.canBuy = inStock;
    Q.max = Math.max(Q.minQty, Math.min(stock, 1000));
    var q = parseInt($("#pvpQty").val(), 10) || Q.minQty;
    $("#pvpQty").val(Math.min(Math.max(q, Q.minQty), Q.max));
  };

  var qFill = function (p) {
    Q = p;
    Q.variants = $.map(p.variants || [], function (v) { return v; }).map(function (v) {
      return {
        id: v.id, type: v.type, sku: v.sku,
        price: v.price !== null && v.price !== undefined && v.price !== "" ? parseFloat(v.price) : null,
        mrp: v.mrp !== null && v.mrp !== undefined && v.mrp !== "" ? parseFloat(v.mrp) : null,
        stock: v.stock !== null && v.stock !== undefined ? parseInt(v.stock, 10) : null,
        values: (v.values || []).map(function (x) { return parseInt(x, 10); }),
        images: v.images || []
      };
    });

    $("#pvpTitle").text(p.name);
    $("#pvpCat").text(p.category || "");
    $("#pvpDesc").text(p.description || "");
    $("#pvpFull").attr("href", p.url);
    $("#pvpImg").attr({ src: p.image, alt: p.name });
    $("#pvpBadge").text(p.badge || "").toggle(!!p.badge);
    $("#pvpRate").toggle(!!p.rating).find("span").text(p.rating || "");
    $("#pvpQty").val(p.minQty);

    var html = "";
    $.each(p.options, function (_, o) {
      html += '<div class="pvp-size"><span class="pvp-label">' + $("<i>").text(o.name).html() + '</span><div class="pvp-size-list">';
      $.each(o.values, function (i, v) {
        var id = "pvpOpt" + o.id + "_" + v.id;
        html += '<input type="radio" name="pvpAttr' + o.id + '" id="' + id + '" value="' + v.id + '"' + (i === 0 ? " checked" : "") + ' />' +
          '<label for="' + id + '" title="' + $("<i>").text(v.name).html() + '"' +
          (o.swatch ? ' style="background:' + (v.hex || "#ccc") + ';width:28px;height:28px;border-radius:50%;padding:0;font-size:0"' : "") + '>' +
          $("<i>").text(v.name).html() + '</label>';
      });
      html += "</div></div>";
    });
    $("#pvpOptions").html(html);
    qRefresh();
  };

  $(document).on("click", ".js-quick", function () {
    var id = $(this).data("product");
    Q = null;
    $("#pvpTitle").text("Loading...");
    $("#pvpOptions, #pvpDesc, #pvpStock").empty();
    $("#pvpPrice, #pvpOld, #pvpOff, #pvpCat").text("");
    $("#pvpImg").attr("src", "");

    $.ajax({ url: S.urls.quick.replace("__ID__", id), dataType: "json", headers: headers })
      .done(qFill)
      .fail(function (xhr) {
        $(".product-view-pop .close").first().trigger("click");
        notify("error", "Quick view", failMessage(xhr));
      });
  });

  $(document).on("change", "#pvpOptions input[type=radio]", function () { if (Q) qRefresh(); });

  $(document).on("click", ".pvp-plus, .pvp-minus", function () {
    if (!Q) return;
    var q = parseInt($("#pvpQty").val(), 10) || Q.minQty;
    if ($(this).hasClass("pvp-plus")) {
      if (q + 1 > Q.max) return notify("error", "Quantity", "Only " + Q.max + " units available.");
      q++;
    } else {
      if (q - 1 < Q.minQty) { if (Q.minQty > 1) notify("error", "Quantity", "Minimum order quantity is " + Q.minQty + "."); return; }
      q--;
    }
    $("#pvpQty").val(q);
  });

  var qPayload = function () {
    var d = { product_id: Q.id, quantity: parseInt($("#pvpQty").val(), 10) || Q.minQty };
    $.extend(d, Q.ids);
    var sel = qSelected();
    if (sel.length) d.selected_values = sel;
    return d;
  };

  $(document).on("click", "#pvpCart, #pvpBuy", function () {
    if (!Q || !Q.canBuy) return;
    addToCart(qPayload(), $(this), this.id === "pvpBuy", Q.name);
  });


  /* ---------- Mini cart (popup) ---------- */
  var mcBusy = false;
  var cartBase = S.urls.cartPage.replace(/\/$/, "");

  var mcDone = function (r) {
    window.applyCart(r);
    if (r.coupon_removed && r.coupon_message) notify("warning", "Coupon", r.coupon_message);
    if (typeof window.refreshCartPage === "function") window.refreshCartPage();
  };

  $(document).on("click", ".cart-pop .qty-plus, .cart-pop .qty-minus", function () {
    if (mcBusy) return;
    var id = $(this).closest(".cp-item").data("item");
    mcBusy = true;
    $.ajax({
      url: cartBase + "/update-quantity", type: "POST", dataType: "json", headers: headers,
      data: { item_id: id, action: $(this).hasClass("qty-plus") ? "plus" : "minus" }
    })
      .done(function (r) { if (r.status) mcDone(r); })
      .fail(function (xhr) { notify("error", "Bag", failMessage(xhr)); })
      .always(function () { mcBusy = false; });
  });

  $(document).on("click", ".cart-pop .cp-remove", function () {
    if (mcBusy) return;
    var id = $(this).closest(".cp-item").data("item");
    mcBusy = true;
    $.ajax({ url: cartBase + "/remove/" + id, type: "DELETE", dataType: "json", headers: headers })
      .done(function (r) { if (r.status) mcDone(r); })
      .fail(function (xhr) { notify("error", "Bag", failMessage(xhr)); })
      .always(function () { mcBusy = false; });
  });

});