/*
 * Shared Alpine.js helpers for app UI behaviour.
 *
 * The layout <body> uses x-data="appUI" with delegated click/change/input/submit
 * handlers. This replaces the old inline jQuery AJAX scripts while keeping the
 * existing jQuery plugins (validation, Select2, Summernote, DataTables, maps).
 */

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function xmlRequest(url, options = {}) {
    const headers = {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrfToken(),
        ...(options.headers || {}),
    };

    return window.fetch(url, {
        credentials: 'same-origin',
        ...options,
        headers,
    });
}

function imagePreviewNode(url) {
    const link = document.createElement('a');
    link.className = 'parent_images';

    const remove = document.createElement('i');
    remove.className = 'remove-img fa fa-times';

    const image = document.createElement('img');
    image.className = 'img';
    image.src = url;

    const hr = document.createElement('hr');

    link.append(remove, image, hr);

    return link;
}

function docPreviewNode(name) {
    const link = document.createElement('a');

    const remove = document.createElement('i');
    remove.className = 'remove-doc fa fa-times';

    const badge = document.createElement('span');
    badge.className = 'badge badge-secondary';
    badge.textContent = name;

    const hr = document.createElement('hr');

    link.append(remove, badge, hr);

    return link;
}

function loadPluginScripts(root) {
    const $ = window.jQuery;

    if (!$) {
        return;
    }

    const $root = $(root);

    if ($.fn.summernote) {
        $root.find('.summernote, #summernote').each(function () {
            if (!$(this).data('summernote')) {
                $(this).summernote({ tabsize: 2, height: 100 });
            }
        });
    }

    if ($.fn.select2) {
        $root.find('.js-example-basic-single').each(function () {
            if (!$(this).data('select2')) {
                $(this).select2();
            }
        });
    }
}

function alertError(response) {
    return response.text().then((text) => {
        alert(text || 'Sorry, there was a problem!');
    }).catch(() => {
        alert('Sorry, there was a problem!');
    });
}

export function registerAppUI() {
    document.addEventListener('alpine:init', () => {
        if (!window.Alpine) {
            return;
        }

        window.Alpine.data('appUI', () => ({
            init() {
                // Populate districts when a create form re-renders with an old province.
                const province = document.getElementById('province');
                const district = document.getElementById('district');

                if (province && district && province.value && district.options.length <= 1) {
                    this.loadDistricts(province);
                }
            },

            onClick(event) {
                const target = event.target;

                const removeDbImage = target.closest('.remove-db-img');
                if (removeDbImage) {
                    event.preventDefault();
                    this.deleteStoredItem(removeDbImage, 'Image Deleted');
                    return;
                }

                const removeDbDoc = target.closest('.remove-db-doc');
                if (removeDbDoc) {
                    event.preventDefault();
                    this.deleteStoredItem(removeDbDoc, 'Document Deleted');
                    return;
                }

                const removeImage = target.closest('.remove-img');
                if (removeImage) {
                    event.preventDefault();
                    (removeImage.closest('a.parent_images') || removeImage.parentElement)?.remove();
                    return;
                }

                const removeDoc = target.closest('.remove-doc');
                if (removeDoc) {
                    event.preventDefault();
                    (removeDoc.closest('a') || removeDoc.parentElement)?.remove();
                    return;
                }

                const addButton = target.closest('.btn-add');
                if (addButton) {
                    event.preventDefault();
                    this.addFeatureRow(addButton);
                    return;
                }

                const removeButton = target.closest('.btn-remove');
                if (removeButton) {
                    event.preventDefault();
                    removeButton.closest('.entry')?.remove();
                    return;
                }

                const favButton = target.closest('#fav_btn');
                if (favButton) {
                    event.preventDefault();
                    this.toggleFavourite(favButton);
                    return;
                }

                const editButton = target.closest('.edit-button, .edit_btn');
                if (editButton) {
                    // Only handle pages that opt in with data-alpine-edit. Other admin
                    // pages keep their existing inline edit handlers.
                    const target = this.dynamicTarget();
                    const href = editButton.getAttribute('href');
                    if (!target || !href) return;
                    event.preventDefault();
                    this.loadDynamicContent(href, target);
                    return;
                }

                const managerNav = target.closest('#manager_nav');
                if (managerNav) {
                    const panel = document.getElementById('hide_mager_tab');
                    const dynamic = document.getElementById('dynamic_content');
                    if (panel) panel.style.display = '';
                    if (dynamic) dynamic.innerHTML = '';
                    return;
                }

                const floorNav = target.closest('#nav-all-floor, #view-floor-plan');
                if (floorNav) {
                    const panel = document.getElementById('floor-tab');
                    const dynamic = document.getElementById('dynamic-content');
                    if (panel) panel.style.display = '';
                    if (dynamic) dynamic.innerHTML = '';
                }
            },

            dynamicTarget() {
                const target = document.getElementById('dynamic-content')
                    || document.getElementById('dynamic_content');

                return target && target.hasAttribute('data-alpine-edit') ? target : null;
            },

            onChange(event) {
                const target = event.target;

                if (target.id === 'province') {
                    this.loadDistricts(target);
                    return;
                }

                if (target.id === 'district') {
                    this.loadMunicipals(target);
                    return;
                }

                if (target.matches('.upload_img, .upload_img1')) {
                    const file = target.files?.[0];
                    if (!file) return;

                    const previewId = target.classList.contains('upload_img1')
                        ? 'image_preview1'
                        : 'image_preview';
                    const container = document.getElementById(previewId)
                        || document.getElementById('image_preview1')
                        || document.getElementById('image_preview')
                        || document.getElementById('img_preview');

                    if (container) {
                        container.replaceChildren(imagePreviewNode(URL.createObjectURL(file)));
                    }
                    return;
                }

                if (target.matches('.upload_doc')) {
                    const file = target.files?.[0];
                    if (!file) return;

                    const container = document.getElementById(target.dataset.id);
                    if (container) {
                        container.replaceChildren(docPreviewNode(file.name));
                    }
                    return;
                }

                if (target.id === 'upload_file') {
                    const container = document.getElementById('image_preview') || document.querySelector('.image_preview');
                    if (!container) return;

                    if (!target.multiple) {
                        container.replaceChildren();
                    }

                    Array.from(target.files || []).forEach((file) => {
                        container.appendChild(imagePreviewNode(URL.createObjectURL(file)));
                    });
                    return;
                }

                if (target.id === 'upload_doc') {
                    const container = document.getElementById('document_preview');
                    if (!container) return;

                    Array.from(target.files || []).forEach((file) => {
                        container.appendChild(docPreviewNode(file.name));
                    });
                }
            },

            onInput(event) {
                const target = event.target;

                if (target.id === 'current_password') {
                    this.checkPassword(target);
                }
            },

            onSubmit(event) {
                const form = event.target;

                if (form.id !== 'emi_form') {
                    return;
                }

                event.preventDefault();

                const $ = window.jQuery;
                if ($ && typeof $(form).valid === 'function' && !$(form).valid()) {
                    return;
                }

                const params = new URLSearchParams();
                ['total_amount', 'interest_rate', 'period', 'down_payment'].forEach((name) => {
                    const field = form.querySelector(`[name="${name}"]`);
                    if (field) params.append(name, field.value);
                });

                const url = form.getAttribute('action');
                const result = document.getElementById('emi_result');

                xmlRequest(`${url}?${params.toString()}`, {
                    headers: { 'Accept': 'text/html' },
                }).then((response) => {
                    if (!response.ok) return null;
                    return response.text();
                }).then((html) => {
                    if (html === null || !result) return;
                    result.innerHTML = html;
                    result.classList.add('calculate-show-div');
                }).catch((error) => {
                    console.error('EMI calculation failed', error);
                });
            },

            async loadDistricts(select) {
                const form = select.closest('form') || document;
                const district = form.querySelector('#district');
                const municipal = form.querySelector('#municipal');
                const option = select.options[select.selectedIndex];
                const url = option?.dataset.provinceurl;

                if (!district) return;

                district.innerHTML = '<option value="" selected disabled>Choose...</option>';
                if (municipal) {
                    municipal.innerHTML = '<option value="" selected disabled>Choose...</option>';
                }

                if (!url) return;

                try {
                    const response = await xmlRequest(url, { headers: { 'Accept': 'application/json' } });
                    if (!response.ok) return;

                    const data = await response.json();
                    const base = url.replace(/\/province\/[^/]+\/districts\/?$/, '/district/municipals/');

                    data.forEach((item) => {
                        const opt = document.createElement('option');
                        opt.value = item.id;
                        opt.textContent = item.district_name;
                        opt.dataset.url = `${base}${item.id}`;
                        district.appendChild(opt);
                    });
                } catch (error) {
                    console.error('Could not load districts', error);
                }
            },

            async loadMunicipals(select) {
                const form = select.closest('form') || document;
                const municipal = form.querySelector('#municipal') || document.getElementById('municipal');
                const option = select.options[select.selectedIndex];
                const url = option?.dataset.url;

                if (!municipal) return;

                municipal.innerHTML = '<option value="" selected disabled>Choose...</option>';

                if (!url) return;

                try {
                    const response = await xmlRequest(url, { headers: { 'Accept': 'application/json' } });
                    if (!response.ok) return;

                    const data = await response.json();

                    data.forEach((item) => {
                        const opt = document.createElement('option');
                        opt.value = item.id;
                        opt.textContent = item.municipal_name;
                        municipal.appendChild(opt);
                    });
                } catch (error) {
                    console.error('Could not load municipalities', error);
                }
            },

            deleteStoredItem(element, successMessage) {
                const url = element.dataset.url;

                if (!url || !confirm('Are you sure you want to delete this item?')) {
                    return;
                }

                xmlRequest(url, { method: 'DELETE' }).then((response) => {
                    if (!response.ok) {
                        return alertError(response);
                    }

                    const holder = element.closest('a') || element.closest('.db_docs, .db_images') || element.parentElement;
                    holder?.remove();
                    alert(successMessage);
                }).catch((error) => {
                    console.error('Delete failed', error);
                    alert('Sorry, there was a problem!');
                });
            },

            addFeatureRow(button) {
                const form = button.closest('form') || document;
                const controlForm = form.querySelector('.fields') || document.querySelector('.fields');
                const entry = button.closest('.entry');

                if (!controlForm || !entry) return;

                const newEntry = entry.cloneNode(true);
                newEntry.querySelectorAll('input, textarea').forEach((field) => {
                    field.value = '';
                });
                controlForm.appendChild(newEntry);

                controlForm.querySelectorAll('.entry:not(:last-child) .btn-add').forEach((btn) => {
                    btn.classList.remove('btn-add', 'btn-success');
                    btn.classList.add('btn-remove', 'btn-danger');
                    btn.innerHTML = '<span class="fa fa-minus"></span>';
                });
            },

            toggleFavourite(button) {
                const url = button.getAttribute('href');
                if (!url) return;

                xmlRequest(url, {
                    headers: { 'Accept': 'text/html' },
                }).then((response) => {
                    if (!response.ok) return null;
                    return response.text();
                }).then((html) => {
                    if (html === null) return;
                    const holder = document.getElementById('partial_message');
                    if (holder) holder.innerHTML = html;
                    button.classList.toggle('active');
                }).catch((error) => {
                    console.error('Favourite request failed', error);
                });
            },

            loadDynamicContent(url, target) {
                target = target || this.dynamicTarget();

                if (!target) return;

                xmlRequest(url, {
                    headers: { 'Accept': 'text/html' },
                }).then((response) => {
                    if (!response.ok) throw new Error(response.statusText);
                    return response.text();
                }).then((html) => {
                    const floorTab = document.getElementById('floor-tab');
                    if (floorTab) floorTab.style.display = 'none';

                    const managerTab = document.getElementById('hide_mager_tab');
                    if (managerTab) managerTab.style.display = 'none';

                    target.innerHTML = html;
                    loadPluginScripts(target);
                }).catch((error) => {
                    console.error('Could not load edit form', error);
                });
            },

            async checkPassword(input) {
                const value = input.value;
                const errorTag = document.getElementById('error-tag');

                if (!errorTag || !value) return;

                try {
                    const response = await xmlRequest(`/admin/check/password/${encodeURIComponent(value)}`, {
                        headers: { 'Accept': 'application/json, text/plain, */*' },
                    });

                    if (!response.ok) return;

                    const data = await response.text();

                    if (data.trim() === '0') {
                        errorTag.classList.remove('d-none');
                    } else {
                        errorTag.classList.add('d-none');
                    }
                } catch (error) {
                    console.error('Password check failed', error);
                }
            },
        }));
    });
}
