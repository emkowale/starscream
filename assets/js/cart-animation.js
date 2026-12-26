(function ($) {
  'use strict';

  var cartSelector = '[data-starscream-cart-link]';
  var buttonSelector = '.single_add_to_cart_button, .add_to_cart_button';
  var feedbackTimer;
  var rockTimer;
  var rockCleanupTimer;

  function cartLink() {
    return document.querySelector(cartSelector);
  }

  function cartTarget() {
    var link = cartLink();
    return link && (link.querySelector('i') || link);
  }

  function showFeedback() {
    var current = document.querySelector('.starscream-cart-feedback');
    if (current) current.remove();

    var notice = document.createElement('div');
    notice.className = 'starscream-cart-feedback';
    notice.setAttribute('role', 'status');
    notice.textContent = 'Added to your cart';
    document.body.appendChild(notice);

    window.clearTimeout(feedbackTimer);
    feedbackTimer = window.setTimeout(function () {
      notice.remove();
    }, 3200);
  }

  function bumpCartAndAnimate(button) {
    var link = cartLink();
    var target = cartTarget();
    if (link && target) {
      link.classList.add('starscream-cart-has-items');

      window.clearTimeout(rockTimer);
      window.clearTimeout(rockCleanupTimer);
      target.classList.remove('starscream-cart-rock');
      rockTimer = window.setTimeout(function () {
        var icon = cartTarget();
        if (!icon) return;
        icon.classList.remove('starscream-cart-rock');
        void icon.offsetWidth;
        icon.classList.add('starscream-cart-rock');
        rockCleanupTimer = window.setTimeout(function () {
          icon.classList.remove('starscream-cart-rock');
        }, 2400);
      }, 1320);
    }
  }

  function flyProductToCart(button) {
    var target = cartTarget();
    if (!target) return;

    var source = button.closest('.product')?.querySelector('img') ||
      document.querySelector('.woocommerce-product-gallery img') ||
      button.closest('form')?.querySelector('img');
    if (!source) return;

    var from = source.getBoundingClientRect();
    var to = target.getBoundingClientRect();
    var image = source.cloneNode(true);
    image.className = 'starscream-cart-flying-image';
    image.style.left = (from.left + (from.width - 58) / 2) + 'px';
    image.style.top = (from.top + (from.height - 58) / 2) + 'px';
    document.body.appendChild(image);

    var dx = to.left + to.width / 2 - (from.left + from.width / 2);
    var dy = to.top + to.height / 2 - (from.top + from.height / 2);
    var animation = image.animate([
      { transform: 'translate(0, 0) scale(1)', opacity: 1 },
      { transform: 'translate(' + (dx * .55) + 'px, ' + (dy * .55 - 80) + 'px) scale(.78)', opacity: .92, offset: .55 },
      { transform: 'translate(' + dx + 'px, ' + dy + 'px) scale(.18)', opacity: 0 }
    ], { duration: 1320, easing: 'cubic-bezier(.2, .8, .2, 1)' });
    animation.finished.then(function () { image.remove(); }, function () { image.remove(); });
  }

  function flyQuantityToCart(quantity, button) {
    var target = cartTarget();
    if (!target) return;
    var source = button || document.querySelector('.single_add_to_cart_button');
    var from = source ? source.getBoundingClientRect() : { left: window.innerWidth / 2, top: window.innerHeight / 2, width: 0, height: 0 };
    var to = target.getBoundingClientRect();
    var label = document.createElement('span');
    label.className = 'starscream-cart-flying-quantity';
    label.textContent = '+' + Math.max(parseInt(quantity, 10) || 1, 1);
    label.style.left = (from.left + from.width / 2) + 'px';
    label.style.top = (from.top + from.height / 2) + 'px';
    document.body.appendChild(label);
    var dx = to.left + to.width / 2 - (from.left + from.width / 2);
    var dy = to.top + to.height / 2 - (from.top + from.height / 2);
    var keyframes = [
      { transform: 'translate(-50%, -50%) scale(1)', opacity: 1 },
      { transform: 'translate(' + (dx * .55) + 'px, ' + (dy * .55 - 80) + 'px) scale(1.2)', opacity: 1, offset: .55 },
      { transform: 'translate(' + dx + 'px, ' + dy + 'px) scale(.7)', opacity: 0 }
    ];

    // Keep the cart feedback working in browsers without Web Animations API.
    if (typeof label.animate !== 'function') {
      label.style.transition = 'transform 1.32s cubic-bezier(.2, .8, .2, 1), opacity 1.32s ease';
      window.requestAnimationFrame(function () {
        label.style.transform = 'translate(' + dx + 'px, ' + dy + 'px) scale(.7)';
        label.style.opacity = '0';
      });
      window.setTimeout(function () { label.remove(); }, 1360);
      return;
    }

    try {
      var animation = label.animate(keyframes, { duration: 1320, easing: 'cubic-bezier(.2, .8, .2, 1)' });
      if (animation.finished && typeof animation.finished.then === 'function') {
        animation.finished.then(function () { label.remove(); }, function () { label.remove(); });
      } else {
        window.setTimeout(function () { label.remove(); }, 1360);
      }
    } catch (ignore) {
      label.remove();
    }
  }

  function selectedQuantity(button) {
    var form = button && button.form ? button.form : document.querySelector('form.cart');
    var input = form && form.querySelector('.qty');
    return input ? Math.max(parseInt(input.value, 10) || 1, 1) : 1;
  }

  $(document).on('click', buttonSelector, function () {
    this.classList.add('starscream-cart-adding');
    if (this.form && this.form.classList.contains('cart')) {
      try {
        window.sessionStorage.setItem('starscream_cart_pending', '1');
        window.sessionStorage.setItem('starscream_cart_quantity', String(selectedQuantity(this)));
      } catch (ignore) {}
    }
    window.setTimeout(function (button) {
      button.classList.remove('starscream-cart-adding');
    }, 900, this);
  });

  // Keep the single-product header mounted: the native form submission reloads
  // the document, which makes the top-level menu disappear and reappear.
  $(document).on('submit', 'form.cart', function (event) {
    var form = this;
    var button = form.querySelector('.single_add_to_cart_button');
    var params = window.wc_add_to_cart_params;
    if (!button || !params || !params.wc_ajax_url) return;
    if (form.dataset.starscreamSubmitting === '1') { event.preventDefault(); return; }

    event.preventDefault();
    form.dataset.starscreamSubmitting = '1';
    button.classList.add('loading');

    var data = $(form).serializeArray();
    var variationField = data.find(function (field) { return field.name === 'variation_id'; });
    if (variationField && parseInt(variationField.value, 10) > 0) {
      data = data.filter(function (field) { return field.name !== 'product_id'; });
      data.push({ name: 'product_id', value: variationField.value });
    }
    var productField = data.find(function (field) { return field.name === 'add-to-cart'; });
    if (!productField && button.value) productField = { value: button.value };
    if (productField && !data.some(function (field) { return field.name === 'product_id'; })) {
      data.push({ name: 'product_id', value: productField.value });
    }
    // The AJAX endpoint needs one canonical product identifier. Leaving the
    // submit button's `add-to-cart` field in the payload alongside `product_id`
    // can make some WooCommerce/cache combinations process the add twice.
    data = data.filter(function (field) { return field.name !== 'add-to-cart'; });

    $.ajax({
      type: 'POST',
      url: params.wc_ajax_url.replace('%%endpoint%%', 'add_to_cart'),
      data: $.param(data),
      dataType: 'json'
    }).done(function (response) {
      if (response && !response.error) {
        $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $(button)]);
      } else if (response && response.product_url) {
        window.location = response.product_url;
      }
    }).fail(function () {
      form.submit();
    }).always(function () {
      delete form.dataset.starscreamSubmitting;
      button.classList.remove('loading');
    });
  });

  $(document.body).on('added_to_cart', function (event, fragments, cartHash, button) {
    var addButton = button && button.jquery ? button[0] : button;
    try { flyQuantityToCart(selectedQuantity(addButton), addButton); } catch (ignore) {}
    bumpCartAndAnimate(addButton);
  });

  $(function () {
    var notice = document.querySelector('.woocommerce-message');
    if (notice && /added to your cart/i.test(notice.textContent)) {
      notice.classList.add('starscream-cart-success');
    }
    var pending = false;
    try { pending = window.sessionStorage.getItem('starscream_cart_pending') === '1'; } catch (ignore) {}
    if (!notice || !/added to your cart/i.test(notice.textContent)) return;
    if (!pending) {
      notice.remove();
      return;
    }
    var addButton = document.querySelector('.single_add_to_cart_button');
    var quantity = 1;
    try {
      quantity = parseInt(window.sessionStorage.getItem('starscream_cart_quantity'), 10) || 1;
      window.sessionStorage.removeItem('starscream_cart_pending');
      window.sessionStorage.removeItem('starscream_cart_quantity');
    } catch (ignore) {}
    notice.remove();
    flyQuantityToCart(quantity, addButton);
    bumpCartAndAnimate(addButton);
  });
}(jQuery));
