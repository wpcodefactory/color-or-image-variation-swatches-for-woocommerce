(() => {
  // src/js/modules/main.js
  var $ = jQuery;
  var alg_wc_civs = {
    term_selector: null,
    original_select_selector: null,
    /**
     * Initiate.
     */
    init: function() {
      this.term_selector = ".alg-wc-civs-term";
      this.original_select_selector = ".alg-wc-civs-original-select select";
      this.sync_terms_and_selects();
      $("body").on("woocommerce_update_variation_values", ".variations_form", function() {
        alg_wc_civs.remove_invalid_attributes();
      });
      alg_wc_civs.update_state();
    },
    /**
     * Gets the dropdown of a term. It is the one next to the swatches, so attribute names in any language work.
     */
    get_select: function(term) {
      var select = $(term).closest(".alg-wc-civs-attribute").siblings(".alg-wc-civs-original-select").find("select");
      if (!select.length) {
        select = $(term).closest("td").find(this.original_select_selector);
      }
      if (!select.length) {
        var id = $(term).attr("data-attribute");
        select = $(this.original_select_selector).filter(function() {
          return this.id === id;
        });
      }
      return select.first();
    },
    /**
     * Gets the terms of a dropdown.
     */
    get_terms: function(select) {
      var terms = $(select).closest(".alg-wc-civs-original-select").siblings(".alg-wc-civs-attribute").find(this.term_selector);
      return terms.length ? terms : $(select).closest("td").find(".alg-wc-civs-attribute " + this.term_selector);
    },
    /**
     * Keeps the elements with a certain value.
     */
    by_value: function(elements, attr, value) {
      return $(elements).filter(function() {
        return $(this).attr(attr) === value;
      });
    },
    /**
     * Removes invalid attributes.
     */
    remove_invalid_attributes: function() {
      $(this.original_select_selector).each(function() {
        var terms = alg_wc_civs.get_terms(this).addClass("disabled");
        $(this).find("option:not([disabled])").each(function() {
          alg_wc_civs.by_value(terms, "data-value", $(this).attr("value")).removeClass("disabled");
        });
      });
      this.update_state();
    },
    /**
     * Tells screen readers and the keyboard which term is chosen, and shows its name when that is on.
     */
    update_state: function() {
      $(".alg-wc-civs-attribute").each(function() {
        var terms = $(this).find(alg_wc_civs.term_selector);
        var active = terms.filter(".active");
        terms.each(function() {
          $(this).attr({
            "aria-checked": $(this).hasClass("active") ? "true" : "false",
            "aria-disabled": $(this).hasClass("disabled") ? "true" : "false",
            tabindex: "-1"
          });
        });
        var first = active.length ? active : terms.not(".disabled");
        (first.length ? first : terms).first().attr("tabindex", "0");
        if ($(this).attr("data-selected-name")) {
          var label = $(this).closest("tr").find("label").first();
          var name = label.find(".alg-wc-civs-selected-name");
          if (!name.length && label.length) {
            name = $('<span class="alg-wc-civs-selected-name"></span>').appendTo(label);
          }
          name.text(active.length ? ": " + active.first().attr("aria-label") : "");
        }
      });
    },
    /**
     * Syncs terms and selects.
     */
    sync_terms_and_selects: function() {
      var term_str = ".alg-wc-civs-attribute " + this.term_selector;
      var select_str = this.original_select_selector;
      jQuery("body").on("click", term_str, function() {
        var select = alg_wc_civs.get_select(this);
        var opt = alg_wc_civs.by_value(select.find("option"), "value", $(this).attr("data-value"));
        if (!$(this).hasClass("active")) {
          if (opt.length || !$(this).hasClass("disabled")) {
            opt.prop("selected", true);
            select.trigger("change");
          } else {
            window.alert(wc_add_to_cart_variation_params.i18n_no_matching_variations_text);
            select.val("").trigger("change");
          }
        } else {
          select.val("").trigger("change");
        }
        alg_wc_civs.remove_invalid_attributes();
      });
      jQuery("body").on("keydown", term_str, function(e) {
        if ("Enter" === e.key || " " === e.key || "Spacebar" === e.key) {
          e.preventDefault();
          $(this).trigger("click");
          return;
        }
        var is_rtl = "rtl" === $(this).css("direction");
        var step = { ArrowDown: 1, ArrowUp: -1, ArrowRight: is_rtl ? -1 : 1, ArrowLeft: is_rtl ? 1 : -1 }[e.key];
        if (!step) {
          return;
        }
        e.preventDefault();
        var terms = $(this).closest(".alg-wc-civs-attribute").find(alg_wc_civs.term_selector).filter(":visible").not(".disabled").add(this);
        var next = terms.eq((terms.index(this) + step + terms.length) % terms.length);
        if (!next.hasClass("active")) {
          next.trigger("click");
        }
        next.trigger("focus");
      });
      jQuery("body").on("change", select_str, function() {
        var terms = alg_wc_civs.get_terms(this);
        var term = alg_wc_civs.by_value(terms, "data-value", $(this).find("option:selected").attr("value"));
        terms.removeClass("active");
        var event = {
          type: "alg_wc_civs_term_click",
          term: null,
          select: $(this),
          active: false
        };
        if (term.length) {
          term.addClass("active");
          event.active = true;
          event.term = term;
        }
        $("body").trigger(event);
        alg_wc_civs.remove_invalid_attributes();
      });
      $(select_str).trigger("change");
    }
  };
  var main_default = alg_wc_civs;

  // src/js/frontend.js
  window.alg_wc_civs = main_default;
  jQuery(function($2) {
    main_default.init();
    $2("body").trigger({
      type: "alg_wc_civs",
      obj: main_default
    });
  });
})();
