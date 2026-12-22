/*
 * Lightweight jQuery UI compatibility layer for the Incognito legacy views.
 *
 * The application historically relied on Bootstrap 4's jQuery plugins. The
 * Bootstrap runtime is no longer shipped; this module keeps the existing
 * markup and inline scripts working with the same jQuery plugin methods,
 * data-* attributes and Bootstrap-style custom events.
 */

let installed = false;

export function installLegacyUI(jQuery) {
    const $ = jQuery || window.jQuery;
    if (!$ || !$.fn) {
        return;
    }
    if (installed) {
        return;
    }
    installed = true;

    const ESC_KEY = 27;

    const escapeSelector = function (value) {
        return String(value).replace(/([ #;?%&,.+*~\\':"!^$[\]()=>|/@])/g, '\\$1');
    };

    const isElementVisible = function (el) {
        if (!el || !el.isConnected) {
            return false;
        }
        const style = window.getComputedStyle(el);
        return style.display !== 'none' && style.visibility !== 'hidden';
    };

    const getTargets = function (trigger, attr) {
        const raw = trigger.getAttribute(attr) || trigger.getAttribute('data-target');
        if (!raw) {
            const href = trigger.getAttribute('href');
            if (href && href.indexOf('#') !== -1) {
                const hash = href.slice(href.indexOf('#'));
                if (hash.length > 1) {
                    try {
                        return $(document.querySelector(hash));
                    } catch (e) {
                        return $();
                    }
                }
            }
            return $();
        }
        try {
            const $targets = $(raw);
            return $targets.length ? $targets : $();
        } catch (e) {
            return $();
        }
    };

    /* ----------------------------------------------------------------------
     | Modal
     | -------------------------------------------------------------------- */

    const openModals = [];

    const modalDefaults = function (el) {
        const backdrop = el.getAttribute('data-backdrop');
        const keyboard = el.getAttribute('data-keyboard');
        return {
            backdrop: backdrop === null ? true : (backdrop === 'false' ? false : backdrop),
            keyboard: keyboard === null ? true : keyboard !== 'false',
            show: false,
        };
    };

    const modalState = function (el) {
        let state = $.data(el, 'ink.modal');
        if (!state) {
            state = {
                visible: false,
                options: modalDefaults(el),
                backdrop: null,
                previousActive: null,
                keyHandler: null,
            };
            $.data(el, 'ink.modal', state);
        }
        return state;
    };

    const removeBackdrop = function (state) {
        if (!state.backdrop) {
            return;
        }
        const $backdrop = $(state.backdrop);
        $backdrop.removeClass('show');
        window.setTimeout(function () {
            $backdrop.remove();
        }, 150);
        state.backdrop = null;
    };

    const showModal = function (el, relatedTarget) {
        const $el = $(el);
        const state = modalState(el);
        if (state.visible) {
            return;
        }
        const showEvent = $.Event('show.bs.modal', { relatedTarget: relatedTarget || null });
        $el.trigger(showEvent);
        if (showEvent.isDefaultPrevented()) {
            return;
        }

        state.visible = true;
        state.previousActive = document.activeElement;
        $el.attr('aria-hidden', 'false').css('display', 'block');
        // Force the browser to paint the initial state before adding .show so
        // the CSS transition has a chance to run.
        void el.offsetWidth;
        $el.addClass('show');

        if (state.options.backdrop !== false) {
            const $backdrop = $('<div class="modal-backdrop fade"></div>');
            $backdrop.appendTo(document.body);
            state.backdrop = $backdrop[0];
            void state.backdrop.offsetWidth;
            $backdrop.addClass('show');
            if (state.options.backdrop !== 'static') {
                $backdrop.on('click', function () {
                    hideModal(el);
                });
            }
        }

        $('body').addClass('modal-open');
        if (openModals.indexOf(el) === -1) {
            openModals.push(el);
        }

        state.keyHandler = function (event) {
            if (event.keyCode === ESC_KEY && state.options.keyboard !== false) {
                event.preventDefault();
                hideModal(el);
            }
        };
        document.addEventListener('keydown', state.keyHandler);

        $el.trigger('shown.bs.modal', { relatedTarget: relatedTarget || null });
    };

    const hideModal = function (el) {
        const $el = $(el);
        const state = modalState(el);
        if (!state.visible) {
            return;
        }
        const hideEvent = $.Event('hide.bs.modal');
        $el.trigger(hideEvent);
        if (hideEvent.isDefaultPrevented()) {
            return;
        }

        state.visible = false;
        $el.removeClass('show').attr('aria-hidden', 'true');
        $el.css('display', 'none');

        removeBackdrop(state);
        if (state.keyHandler) {
            document.removeEventListener('keydown', state.keyHandler);
            state.keyHandler = null;
        }

        const index = openModals.indexOf(el);
        if (index !== -1) {
            openModals.splice(index, 1);
        }
        if (!openModals.length) {
            $('body').removeClass('modal-open');
        }
        if (state.previousActive && typeof state.previousActive.focus === 'function' && state.previousActive.isConnected) {
            try {
                state.previousActive.focus();
            } catch (e) {
                // Ignore focus errors from detached or hidden elements.
            }
        }
        state.previousActive = null;

        $el.trigger('hidden.bs.modal');
    };

    $.fn.modal = function (option, relatedTarget) {
        return this.each(function () {
            const state = modalState(this);
            if (typeof option === 'string') {
                if (option === 'show') {
                    showModal(this, relatedTarget);
                } else if (option === 'hide') {
                    hideModal(this);
                } else if (option === 'toggle') {
                    if (state.visible) {
                        hideModal(this);
                    } else {
                        showModal(this, relatedTarget);
                    }
                } else if (option === 'handleUpdate') {
                    if (state.visible) {
                        $(this).css('display', 'block');
                    }
                } else if (option === 'dispose') {
                    if (state.visible) {
                        hideModal(this);
                    }
                    $(this).removeData('ink.modal');
                }
            } else if (typeof option === 'object' && option !== null) {
                state.options = $.extend({}, modalDefaults(this), state.options, option);
                if (option.show) {
                    showModal(this, relatedTarget);
                }
            } else if (option === undefined) {
                // Calling .modal() initializes the modal; only open when the
                // markup requests it.
                const initial = modalDefaults(this);
                if (initial.show) {
                    showModal(this, relatedTarget);
                }
            }
        });
    };

    /* ----------------------------------------------------------------------
     | Dropdown
     | -------------------------------------------------------------------- */

    const dropdownRoot = function (toggle) {
        return toggle.closest('.dropdown, .dropup, .dropper, .dropend, .dropstart, .btn-group') || toggle.parentElement;
    };

    const dropdownMenu = function (root, toggle) {
        if (!root) {
            return null;
        }
        const target = toggle ? (toggle.getAttribute('data-target') || '') : '';
        if (target) {
            try {
                const menu = document.querySelector(target);
                if (menu) {
                    return menu;
                }
            } catch (e) {
                // Ignore invalid selectors from template data.
            }
        }
        const direct = Array.prototype.find.call(root.children || [], function (child) {
            return child.classList && child.classList.contains('dropdown-menu');
        });
        if (direct) {
            return direct;
        }
        return root.querySelector ? root.querySelector('.dropdown-menu') : null;
    };

    const closeDropdown = function (root, toggle) {
        if (!root) {
            return;
        }
        const menu = dropdownMenu(root, toggle);
        root.classList.remove('show');
        if (menu) {
            menu.classList.remove('show');
        }
        const $toggle = $(toggle || root).find('[data-toggle="dropdown"]').addBack('[data-toggle="dropdown"]');
        $toggle.attr('aria-expanded', 'false').trigger('hide.bs.dropdown');
        $toggle.trigger('hidden.bs.dropdown');
    };

    const closeAllDropdowns = function (except) {
        $('.dropdown.show, .dropup.show, .dropper.show, .dropend.show, .dropstart.show, .btn-group.show').each(function () {
            if (this === except) {
                return;
            }
            const toggle = this.querySelector('[data-toggle="dropdown"]');
            closeDropdown(this, toggle);
        });
        $('.dropdown-menu.show').each(function () {
            const root = this.parentElement;
            if (root === except) {
                return;
            }
            $(this).removeClass('show');
            if (root) {
                $(root).removeClass('show').children('[data-toggle="dropdown"]').attr('aria-expanded', 'false');
            }
        });
    };

    const toggleDropdown = function (toggle, force) {
        const root = dropdownRoot(toggle);
        const menu = dropdownMenu(root, toggle);
        if (!root || !menu) {
            return;
        }
        const isOpen = menu.classList.contains('show');
        const shouldOpen = force === undefined ? !isOpen : !!force;
        if (shouldOpen) {
            closeAllDropdowns(root);
            root.classList.add('show');
            menu.classList.add('show');
            $(toggle).attr('aria-expanded', 'true');
            $(toggle).trigger('show.bs.dropdown');
            $(toggle).trigger('shown.bs.dropdown');
        } else if (isOpen) {
            closeDropdown(root, toggle);
        }
    };

    $.fn.dropdown = function (option) {
        return this.each(function () {
            const toggle = this;
            if (typeof option === 'string') {
                if (option === 'toggle') {
                    toggleDropdown(toggle);
                } else if (option === 'show') {
                    toggleDropdown(toggle, true);
                } else if (option === 'hide') {
                    toggleDropdown(toggle, false);
                } else if (option === 'update') {
                    const root = dropdownRoot(toggle);
                    const menu = dropdownMenu(root, toggle);
                    if (!root || !menu) {
                        return;
                    }
                    // Popper positioning is handled by CSS in the compatibility
                    // layer; align right menus that opt into it.
                    if (menu.classList.contains('dropdown-menu-right')) {
                        menu.style.right = '0';
                        menu.style.left = 'auto';
                    }
                }
            } else if (option === undefined || typeof option === 'object') {
                // Data API handles opening/closing. Menu placement is CSS based.
                const root = dropdownRoot(toggle);
                const menu = dropdownMenu(root, toggle);
                if (menu && menu.classList.contains('dropdown-menu-right')) {
                    menu.style.right = '0';
                    menu.style.left = 'auto';
                }
            }
        });
    };

    /* ----------------------------------------------------------------------
     | Tabs / pills
     | -------------------------------------------------------------------- */

    const tabTarget = function (toggle) {
        const target = toggle.getAttribute('data-target');
        let hash = target || toggle.getAttribute('href') || '';
        if (hash) {
            const hashIndex = hash.indexOf('#');
            if (hashIndex !== -1) {
                hash = hash.slice(hashIndex);
            }
            if (hash && hash !== '#') {
                try {
                    return document.querySelector(hash);
                } catch (e) {
                    return null;
                }
            }
        }
        return null;
    };

    const showTab = function (toggle, relatedTarget) {
        if (!toggle || toggle.disabled || toggle.classList.contains('disabled')) {
            return;
        }
        const target = tabTarget(toggle);
        if (!target) {
            return;
        }
        const nav = toggle.closest('.nav, .nav-tabs, .nav-pills, [role="tablist"]') || toggle.parentElement;
        const $nav = $(nav);
        const $toggles = $nav.find('[data-toggle="tab"], [data-toggle="pill"], [role="tab"]');
        const $activeToggle = $toggles.filter('.active').first();
        if ($activeToggle.length && $activeToggle[0] === toggle) {
            return;
        }
        const $target = $(target);
        const $activeTarget = $target.parent().children('.tab-pane.active').first();

        const hideEvent = $.Event('hide.bs.tab', { relatedTarget: toggle });
        $activeToggle.trigger(hideEvent);
        if (hideEvent.isDefaultPrevented()) {
            return;
        }
        const showEvent = $.Event('show.bs.tab', { relatedTarget: $activeToggle[0] || null });
        $(toggle).trigger(showEvent);
        if (showEvent.isDefaultPrevented()) {
            return;
        }

        $toggles.removeClass('active').attr('aria-selected', 'false');
        $(toggle).addClass('active').attr('aria-selected', 'true');
        if ($activeToggle.length) {
            $activeToggle.trigger('hidden.bs.tab', { relatedTarget: toggle });
        }

        const $paneParent = $target.parent();
        if ($paneParent.hasClass('tab-content')) {
            $paneParent.children('.tab-pane').removeClass('active show');
        } else {
            $activeTarget.removeClass('active show');
        }
        $target.addClass('active show');

        if ($activeToggle.length) {
            $activeToggle.trigger('hidden.bs.tab', { relatedTarget: toggle });
        }
        $(toggle).trigger('shown.bs.tab', { relatedTarget: $activeToggle[0] || null });
    };

    $.fn.tab = function (option, relatedTarget) {
        return this.each(function () {
            if (option === 'show' || option === undefined) {
                showTab(this, relatedTarget);
            } else if (option === 'dispose') {
                // No persistent instance state is required.
            }
        });
    };

    /* ----------------------------------------------------------------------
     | Collapse
     | -------------------------------------------------------------------- */

    const collapseTargets = function (trigger) {
        return getTargets(trigger, 'data-target');
    };

    const updateCollapseTrigger = function (target, expanded) {
        $('[data-toggle="collapse"]').each(function () {
            const targets = collapseTargets(this);
            if (targets.index(target) !== -1) {
                $(this).attr('aria-expanded', expanded ? 'true' : 'false');
                if (expanded) {
                    $(this).removeClass('collapsed');
                } else {
                    $(this).addClass('collapsed');
                }
            }
        });
    };

    const collapseParent = function (trigger) {
        const raw = trigger && trigger.getAttribute('data-parent');
        if (!raw) {
            return null;
        }
        if (raw === 'true' || raw === 'false') {
            return null;
        }
        try {
            return document.querySelector(raw);
        } catch (e) {
            return null;
        }
    };

    const showCollapse = function (el, trigger, parent) {
        const $el = $(el);
        if ($el.hasClass('show')) {
            updateCollapseTrigger(el, true);
            return;
        }
        const showEvent = $.Event('show.bs.collapse');
        $el.trigger(showEvent);
        if (showEvent.isDefaultPrevented()) {
            return;
        }

        if (parent) {
            $(parent).find('.collapse.show').each(function () {
                if (this !== el) {
                    hideCollapse(this, null, null);
                }
            });
        }

        $el.addClass('show');
        updateCollapseTrigger(el, true);
        $el.trigger('shown.bs.collapse');
    };

    const hideCollapse = function (el, trigger, parent) {
        const $el = $(el);
        if (!$el.hasClass('show')) {
            updateCollapseTrigger(el, false);
            return;
        }
        const hideEvent = $.Event('hide.bs.collapse');
        $el.trigger(hideEvent);
        if (hideEvent.isDefaultPrevented()) {
            return;
        }
        $el.removeClass('show');
        updateCollapseTrigger(el, false);
        $el.trigger('hidden.bs.collapse');
    };

    const toggleCollapse = function (el, force, trigger, parent) {
        if (force === undefined) {
            force = !$(el).hasClass('show');
        }
        if (force) {
            showCollapse(el, trigger, parent);
        } else {
            hideCollapse(el, trigger, parent);
        }
    };

    $.fn.collapse = function (option, trigger) {
        return this.each(function () {
            const el = this;
            let force;
            let parent = collapseParent(trigger);
            if (typeof option === 'string') {
                if (option === 'show') {
                    force = true;
                } else if (option === 'hide') {
                    force = false;
                } else if (option === 'toggle') {
                    force = undefined;
                } else {
                    return;
                }
            } else if (typeof option === 'object' && option !== null) {
                if (option.parent) {
                    try {
                        parent = typeof option.parent === 'string' ? document.querySelector(option.parent) : option.parent;
                    } catch (e) {
                        parent = null;
                    }
                }
                if (option.toggle === false) {
                    return;
                }
                force = undefined;
            } else {
                force = true;
            }
            toggleCollapse(el, force, trigger, parent);
        });
    };

    /* ----------------------------------------------------------------------
     | Tooltip / Popover
     | -------------------------------------------------------------------- */

    const tooltipConfig = function (el) {
        return $.data(el, 'ink.tooltip.config') || {};
    };

    const positionFloating = function ($tip, el, placement) {
        const offset = $(el).offset();
        const elWidth = $(el).outerWidth() || 0;
        const elHeight = $(el).outerHeight() || 0;
        const tipWidth = $tip.outerWidth() || 0;
        const tipHeight = $tip.outerHeight() || 0;
        const gap = 8;
        let top;
        let left;
        if (placement === 'top') {
            top = offset.top - tipHeight - gap;
            left = offset.left + (elWidth - tipWidth) / 2;
        } else if (placement === 'bottom') {
            top = offset.top + elHeight + gap;
            left = offset.left + (elWidth - tipWidth) / 2;
        } else if (placement === 'left') {
            top = offset.top + (elHeight - tipHeight) / 2;
            left = offset.left - tipWidth - gap;
        } else {
            top = offset.top + (elHeight - tipHeight) / 2;
            left = offset.left + elWidth + gap;
        }
        $tip.css({ top: Math.max(4, top), left: Math.max(4, left) });
    };

    const hideTooltip = function (el) {
        const $tip = $.data(el, 'ink.tooltip.tip');
        if (!$tip) {
            return;
        }
        const hideEvent = $.Event('hide.bs.tooltip');
        $(el).trigger(hideEvent);
        if (hideEvent.isDefaultPrevented()) {
            return;
        }
        $tip.removeClass('show').remove();
        $.removeData(el, 'ink.tooltip.tip');
        $(el).trigger('hidden.bs.tooltip');
    };

    const showTooltip = function (el) {
        const config = tooltipConfig(el);
        if ($.data(el, 'ink.tooltip.tip')) {
            return;
        }
        let title = el.getAttribute('data-original-title');
        if (title === null) {
            title = el.getAttribute('title');
            if (title !== null) {
                el.setAttribute('data-original-title', title);
                el.removeAttribute('title');
            }
        }
        if (!title) {
            return;
        }
        const placement = config.placement || 'top';
        const $tip = $('<div class="ink-tooltip bs-tooltip-' + placement + '" role="tooltip"><div class="tooltip-inner"></div></div>');
        $tip.find('.tooltip-inner').html(title);
        let $container = $('body');
        if (config.container) {
            try {
                const $candidate = $(config.container);
                if ($candidate.length) {
                    $container = $candidate.first();
                }
            } catch (e) {
                $container = $('body');
            }
        }
        $tip.appendTo($container).css({ display: 'block', position: 'absolute' });
        positionFloating($tip, el, placement);
        $.data(el, 'ink.tooltip.tip', $tip);
        $(el).trigger('show.bs.tooltip');
        $(el).trigger('inserted.bs.tooltip');
        $(el).trigger('shown.bs.tooltip');
    };

    const destroyTooltip = function (el) {
        hideTooltip(el);
        $(el).off('.inkTooltip');
        $(el).removeData('ink.tooltip.config');
    };

    const initTooltip = function (el, options) {
        const existing = $.data(el, 'ink.tooltip.config');
        const config = $.extend({
            placement: el.getAttribute('data-placement') || 'top',
            trigger: el.getAttribute('data-trigger') || 'hover focus',
            container: el.getAttribute('data-container') || false,
            html: false,
        }, existing || {}, typeof options === 'object' && options !== null ? options : {});
        $.data(el, 'ink.tooltip.config', config);
        if (existing) {
            return;
        }
        const triggers = String(config.trigger).split(/\s+/);
        const $el = $(el);
        if (triggers.indexOf('hover') !== -1) {
            $el.on('mouseenter.inkTooltip', function () { showTooltip(el); });
            $el.on('mouseleave.inkTooltip', function () { hideTooltip(el); });
        }
        if (triggers.indexOf('focus') !== -1) {
            $el.on('focusin.inkTooltip', function () { showTooltip(el); });
            $el.on('focusout.inkTooltip', function () { hideTooltip(el); });
        }
        if (triggers.indexOf('click') !== -1) {
            $el.on('click.inkTooltip', function (event) {
                event.preventDefault();
                if ($.data(el, 'ink.tooltip.tip')) {
                    hideTooltip(el);
                } else {
                    showTooltip(el);
                }
            });
        }
    };

    $.fn.tooltip = function (option) {
        return this.each(function () {
            if (typeof option === 'string') {
                if (option === 'show') {
                    initTooltip(this, {});
                    showTooltip(this);
                } else if (option === 'hide') {
                    hideTooltip(this);
                } else if (option === 'toggle') {
                    if ($.data(this, 'ink.tooltip.tip')) {
                        hideTooltip(this);
                    } else {
                        initTooltip(this, {});
                        showTooltip(this);
                    }
                } else if (option === 'destroy' || option === 'dispose') {
                    destroyTooltip(this);
                } else if (option === 'enable' || option === 'disable') {
                    // Not used by the legacy views.
                }
            } else {
                initTooltip(this, option);
            }
        });
    };

    const popoverConfig = function (el) {
        return $.data(el, 'ink.popover.config') || {};
    };

    const hidePopover = function (el) {
        const $tip = $.data(el, 'ink.popover.tip');
        if (!$tip) {
            return;
        }
        const hideEvent = $.Event('hide.bs.popover');
        $(el).trigger(hideEvent);
        if (hideEvent.isDefaultPrevented()) {
            return;
        }
        $tip.removeClass('show').remove();
        $.removeData(el, 'ink.popover.tip');
        $(el).trigger('hidden.bs.popover');
    };

    const showPopover = function (el) {
        const config = popoverConfig(el);
        if ($.data(el, 'ink.popover.tip')) {
            return;
        }
        let title = el.getAttribute('data-original-title');
        if (title === null) {
            title = el.getAttribute('title') || '';
            if (title) {
                el.setAttribute('data-original-title', title);
                el.removeAttribute('title');
            }
        }
        let content = el.getAttribute('data-content') || '';
        if (!content && !title) {
            return;
        }
        const placement = config.placement || 'right';
        const $tip = $('<div class="ink-popover bs-popover-' + placement + '" role="tooltip"></div>');
        if (title) {
            $tip.append($('<div class="popover-header"></div>').html(title));
        }
        $tip.append($('<div class="popover-body"></div>').html(content));
        let $container = $('body');
        if (config.container) {
            try {
                const $candidate = $(config.container);
                if ($candidate.length) {
                    $container = $candidate.first();
                }
            } catch (e) {
                $container = $('body');
            }
        }
        $tip.appendTo($container).css({ display: 'block', position: 'absolute' });
        positionFloating($tip, el, placement);
        $tip.addClass('show');
        $.data(el, 'ink.popover.tip', $tip);
        $(el).trigger('show.bs.popover');
        $(el).trigger('shown.bs.popover');
    };

    const destroyPopover = function (el) {
        hidePopover(el);
        $(el).off('.inkPopover');
        $(el).removeData('ink.popover.config');
    };

    const initPopover = function (el, options) {
        const existing = $.data(el, 'ink.popover.config');
        const config = $.extend({
            placement: el.getAttribute('data-placement') || 'right',
            trigger: el.getAttribute('data-trigger') || 'click',
            container: el.getAttribute('data-container') || false,
            html: false,
        }, existing || {}, typeof options === 'object' && options !== null ? options : {});
        $.data(el, 'ink.popover.config', config);
        if (existing) {
            return;
        }
        const triggers = String(config.trigger).split(/\s+/);
        const $el = $(el);
        const toggle = function (event) {
            if (event) {
                event.preventDefault();
            }
            if ($.data(el, 'ink.popover.tip')) {
                hidePopover(el);
            } else {
                showPopover(el);
            }
        };
        if (triggers.indexOf('hover') !== -1) {
            $el.on('mouseenter.inkPopover', function () { showPopover(el); });
            $el.on('mouseleave.inkPopover', function () { hidePopover(el); });
        }
        if (triggers.indexOf('focus') !== -1) {
            $el.on('focusin.inkPopover', function () { showPopover(el); });
            $el.on('focusout.inkPopover', function () { hidePopover(el); });
        }
        if (triggers.indexOf('click') !== -1) {
            $el.on('click.inkPopover', toggle);
        }
    };

    $.fn.popover = function (option) {
        return this.each(function () {
            if (typeof option === 'string') {
                if (option === 'show') {
                    initPopover(this, {});
                    showPopover(this);
                } else if (option === 'hide') {
                    hidePopover(this);
                } else if (option === 'toggle') {
                    if ($.data(this, 'ink.popover.tip')) {
                        hidePopover(this);
                    } else {
                        initPopover(this, {});
                        showPopover(this);
                    }
                } else if (option === 'destroy' || option === 'dispose') {
                    destroyPopover(this);
                }
            } else {
                initPopover(this, option);
            }
        });
    };

    /* ----------------------------------------------------------------------
     | Carousel
     | -------------------------------------------------------------------- */

    const carouselData = function (el) {
        let data = $.data(el, 'ink.carousel');
        if (!data) {
            data = { timer: null, paused: false, interval: 5000, hovering: false };
            $.data(el, 'ink.carousel', data);
        }
        return data;
    };

    const carouselItems = function (el) {
        const inner = el.querySelector('.carousel-inner');
        if (!inner) {
            return $();
        }
        return $(inner).children('.carousel-item');
    };

    const carouselIndicators = function (el) {
        const id = el.id;
        const $list = $(el).find('.carousel-indicators [data-slide-to]');
        if (id) {
            return $('[data-target="#' + escapeSelector(id) + '"][data-slide-to], [data-target="#' + id + '"][data-slide-to]').filter(function () {
                return this.closest('.carousel') === el || !this.closest('.carousel');
            }).length ? $('[data-slide-to]').filter(function () {
                const target = this.getAttribute('data-target');
                return target === '#' + id;
            }) : $list;
        }
        return $list;
    };

    const showCarouselItem = function (el, index, direction) {
        const $items = carouselItems(el);
        if (!$items.length) {
            return;
        }
        const count = $items.length;
        index = ((index % count) + count) % count;
        const $active = $items.filter('.active').first();
        const currentIndex = $active.length ? $items.index($active) : 0;
        if ($active.length && currentIndex === index && $items.filter('.active').length === 1) {
            return;
        }
        const $next = $items.eq(index);
        const slideEvent = $.Event('slide.bs.carousel', {
            relatedTarget: $next[0],
            direction: direction || (index > currentIndex ? 'left' : 'right'),
            from: currentIndex,
            to: index,
        });
        $(el).trigger(slideEvent);
        if (slideEvent.isDefaultPrevented()) {
            return;
        }
        $items.removeClass('active');
        $next.addClass('active');
        carouselIndicators(el).removeClass('active').filter('[data-slide-to="' + index + '"]').addClass('active');
        $(el).trigger('slid.bs.carousel', slideEvent);
    };

    const pauseCarousel = function (el, hovering) {
        const data = carouselData(el);
        if (hovering) {
            data.hovering = true;
        }
        if (data.timer) {
            window.clearInterval(data.timer);
            data.timer = null;
        }
        if (hovering) {
            $(el).trigger('pause.bs.carousel');
        }
    };

    const cycleCarousel = function (el) {
        const data = carouselData(el);
        pauseCarousel(el, false);
        data.hovering = false;
        if (data.interval <= 0) {
            return;
        }
        data.timer = window.setInterval(function () {
            if (data.paused || data.hovering || !document.body.contains(el)) {
                return;
            }
            const $items = carouselItems(el);
            if ($items.length < 2) {
                return;
            }
            const $active = $items.filter('.active').first();
            const index = ($active.length ? $items.index($active) : 0) + 1;
            showCarouselItem(el, index, 'left');
        }, data.interval);
        $(el).trigger('cycle.bs.carousel');
    };

    const initCarousel = function (el, options) {
        const data = carouselData(el);
        const $items = carouselItems(el);
        if (!$items.length) {
            return;
        }
        if (!$items.filter('.active').length) {
            $items.first().addClass('active');
            carouselIndicators(el).removeClass('active').first().addClass('active');
        }
        const config = typeof options === 'object' && options !== null ? options : {};
        if (config.interval !== undefined) {
            data.interval = Number(config.interval);
        } else if (el.getAttribute('data-interval')) {
            data.interval = Number(el.getAttribute('data-interval'));
        }
        const ride = config.ride !== undefined ? config.ride : el.getAttribute('data-ride');
        if (!$.data(el, 'ink.carousel.bound')) {
            $.data(el, 'ink.carousel.bound', true);
            $(el).on('mouseenter.inkCarousel', function () {
                if (el.getAttribute('data-ride') === 'carousel' || data.autoplay) {
                    pauseCarousel(el, true);
                }
            }).on('mouseleave.inkCarousel', function () {
                if (el.getAttribute('data-ride') === 'carousel' || data.autoplay) {
                    cycleCarousel(el);
                }
            });
        }
        data.autoplay = ride === 'carousel' || ride === true || config.ride === 'carousel';
        if (data.autoplay) {
            cycleCarousel(el);
        }
    };

    $.fn.carousel = function (option, arg) {
        return this.each(function () {
            const el = this;
            if (typeof option === 'string') {
                if (option === 'cycle') {
                    carouselData(el).paused = false;
                    cycleCarousel(el);
                } else if (option === 'pause') {
                    carouselData(el).paused = true;
                    pauseCarousel(el, false);
                } else if (option === 'next') {
                    const $items = carouselItems(el);
                    const $active = $items.filter('.active').first();
                    const index = ($active.length ? $items.index($active) : 0) + 1;
                    showCarouselItem(el, index, 'left');
                } else if (option === 'prev') {
                    const $items = carouselItems(el);
                    const $active = $items.filter('.active').first();
                    const index = ($active.length ? $items.index($active) : 0) - 1;
                    showCarouselItem(el, index, 'right');
                } else if (option === 'to') {
                    showCarouselItem(el, Number(arg) || 0);
                } else if (option === 'dispose') {
                    pauseCarousel(el, false);
                    $(el).off('.inkCarousel').removeData('ink.carousel').removeData('ink.carousel.bound');
                }
            } else {
                initCarousel(el, option);
            }
        });
    };

    /* ----------------------------------------------------------------------
     | Scrollspy
     | -------------------------------------------------------------------- */

    const scrollspyUpdate = function (el) {
        const data = $.data(el, 'ink.scrollspy');
        if (!data || !data.target) {
            return;
        }
        let $target;
        try {
            $target = $(data.target);
        } catch (e) {
            return;
        }
        if (!$target.length) {
            return;
        }
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        const offset = data.offset || (typeof data.target === 'string' ? $(data.target).height() : 0) || 0;
        let current = null;
        $target.find('a[href^="#"]').each(function () {
            const id = this.getAttribute('href');
            if (!id || id === '#') {
                return;
            }
            let section;
            try {
                section = document.querySelector(id);
            } catch (e) {
                section = null;
            }
            if (!section) {
                return;
            }
            if (section.offsetTop - offset <= scrollTop + 1) {
                current = this;
            }
        });
        if (!current && $target.find('a[href^="#"]').length) {
            current = $target.find('a[href^="#"]')[0];
        }
        if (current) {
            $target.find('.active').removeClass('active');
            $(current).addClass('active');
            $(current).parent().addClass('active');
        }
    };

    $.fn.scrollspy = function (option) {
        return this.each(function () {
            const el = this;
            if (typeof option === 'string') {
                if (option === 'refresh') {
                    scrollspyUpdate(el);
                } else if (option === 'dispose') {
                    $(window).off('.inkScrollspy' + ($.data(el, 'ink.scrollspy.id') || ''));
                    $(el).removeData('ink.scrollspy');
                }
                return;
            }
            const config = $.extend({ target: null, offset: 10 }, option || {});
            const id = Math.random().toString(36).slice(2);
            $.data(el, 'ink.scrollspy', config);
            $.data(el, 'ink.scrollspy.id', id);
            $(window).off('.inkScrollspy' + id).on('scroll.inkScrollspy' + id, function () {
                scrollspyUpdate(el);
            });
            scrollspyUpdate(el);
        });
    };

    /* ----------------------------------------------------------------------
     | Alert close helper (kept for compatibility with .alert('close'))
     | -------------------------------------------------------------------- */

    $.fn.alert = function (option) {
        return this.each(function () {
            const $el = $(this);
            if (option === 'close') {
                const closeEvent = $.Event('close.bs.alert');
                $el.trigger(closeEvent);
                if (closeEvent.isDefaultPrevented()) {
                    return;
                }
                $el.removeClass('show');
                $el.trigger('closed.bs.alert');
                $el.remove();
            }
        });
    };

    /* ----------------------------------------------------------------------
     | Data API
     | -------------------------------------------------------------------- */

    $(document)
        .on('click.inkDataApi', '[data-toggle="modal"]', function (event) {
            const $targets = getTargets(this, 'data-target');
            if (!$targets.length) {
                return;
            }
            event.preventDefault();
            const isOpen = $targets.first().css('display') !== 'none' && $targets.first().hasClass('show');
            $targets.first().modal(isOpen ? 'hide' : 'show', this);
        })
        .on('click.inkDataApi', '[data-dismiss="modal"]', function (event) {
            event.preventDefault();
            $(this).closest('.modal').modal('hide');
        })
        .on('click.inkDataApi', '[data-dismiss="alert"]', function (event) {
            event.preventDefault();
            const $alert = $(this).closest('.alert');
            if ($alert.length) {
                $alert.alert('close');
            } else {
                $(this).closest('[role="alert"]').remove();
            }
        })
        .on('click.inkDataApi', '[data-toggle="dropdown"]', function (event) {
            event.preventDefault();
            event.stopPropagation();
            toggleDropdown(this);
        })
        .on('click.inkDataApi', '[data-toggle="tab"], [data-toggle="pill"]', function (event) {
            event.preventDefault();
            showTab(this);
        })
        .on('click.inkDataApi', '[data-toggle="collapse"]', function (event) {
            event.preventDefault();
            const triggers = $(this);
            const targets = collapseTargets(this);
            if (!targets.length) {
                return;
            }
            const parent = collapseParent(this);
            targets.each(function () {
                toggleCollapse(this, undefined, triggers[0], parent);
            });
        })
        .on('click.inkDataApi', '[data-toggle="button"]', function (event) {
            event.preventDefault();
            const $btn = $(this);
            const active = !$btn.hasClass('active');
            $btn.toggleClass('active', active).attr('aria-pressed', active ? 'true' : 'false');
        })
        .on('click.inkDataApi', '[data-slide], [data-slide-to]', function (event) {
            const $trigger = $(this);
            let $carousel;
            const target = this.getAttribute('data-target');
            if (target) {
                try {
                    $carousel = $(target);
                } catch (e) {
                    $carousel = $();
                }
            }
            if (!$carousel || !$carousel.length) {
                $carousel = $trigger.closest('.carousel');
            }
            if (!$carousel.length) {
                return;
            }
            event.preventDefault();
            const slide = this.getAttribute('data-slide');
            const slideTo = this.getAttribute('data-slide-to');
            if (slide === 'prev') {
                $carousel.carousel('prev');
            } else if (slide === 'next') {
                $carousel.carousel('next');
            } else if (slideTo !== null) {
                $carousel.carousel('to', Number(slideTo));
            }
        })
        .on('click.inkDataApi', function (event) {
            const $target = $(event.target);
            if ($target.closest('[data-toggle="modal"]').length) {
                return;
            }
            // Close open dropdowns when clicking outside of their root, or on
            // a concrete dropdown item.
            $('.dropdown.show, .dropup.show, .dropper.show, .dropend.show, .dropstart.show, .btn-group.show').each(function () {
                const root = this;
                const $root = $(root);
                if (!root.contains(event.target)) {
                    const toggle = root.querySelector('[data-toggle="dropdown"]');
                    closeDropdown(root, toggle);
                    return;
                }
                const $item = $target.closest('.dropdown-item, .dropdown-menu a, .dropdown-menu button').first();
                if ($item.length && !$item.is('input, select, textarea, label')) {
                    const toggle = root.querySelector('[data-toggle="dropdown"]');
                    closeDropdown(root, toggle);
                }
            });
        })
        .on('keydown.inkDataApi', function (event) {
            if (event.keyCode !== ESC_KEY) {
                return;
            }
            closeAllDropdowns(null);
            $('[data-toggle="tooltip"]').tooltip('hide');
            $('[data-toggle="popover"]').popover('hide');
        })
        .on('focusin.inkDataApi', function (event) {
            const $target = $(event.target);
            $('.dropdown.show, .dropup.show, .dropper.show, .dropend.show, .dropstart.show').each(function () {
                if (!this.contains(event.target)) {
                    closeDropdown(this, this.querySelector('[data-toggle="dropdown"]'));
                }
            });
        });

    /* ----------------------------------------------------------------------
     | Automatic initialization
     | -------------------------------------------------------------------- */

    const boot = function () {
        $('[data-toggle="tooltip"]').tooltip();
        $('[data-toggle="popover"]').popover();
        $('[data-ride="carousel"]').each(function () {
            $(this).carousel();
        });
    };

    // The module is deferred and executes before DOMContentLoaded, after the
    // parser has seen the whole document. Boot immediately, and again on
    // DOM ready as a safety net for scripts that inject markup early.
    boot();
    $(function () {
        boot();
    });

    $.fn.modal._ink = true;
    $.fn.dropdown._ink = true;
    $.fn.tab._ink = true;
    $.fn.collapse._ink = true;
    $.fn.tooltip._ink = true;
    $.fn.popover._ink = true;
    $.fn.carousel._ink = true;
    $.fn.scrollspy._ink = true;
    $.fn.alert._ink = true;
}
