import './bootstrap';

import Alpine from 'alpinejs';

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

/**
 * POST JSON, expect JSON. Laravel returns 422/401 with JSON when Accept: application/json.
 */
async function shopJsonRequest(method, url, payload = {}) {
    const opts = {
        method,
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
        },
    };
    if (!['GET', 'HEAD'].includes(method)) {
        opts.body = JSON.stringify(payload);
    }

    const res = await fetch(url, opts);

    const data = await res.json().catch(() => ({}));

    if (res.status === 401) {
        const registerUrl = window.shopRoutes?.register;
        if (registerUrl) {
            window.location.assign(registerUrl);
            return new Promise(() => {});
        }
        throw new Error(data.message || 'Vui lòng đăng nhập hoặc đăng ký.');
    }

    if (!res.ok) {
        let msg = data.message;
        if (!msg && data.errors) {
            msg = Object.values(data.errors)
                .flat()
                .join(' ');
        }
        throw new Error(msg || 'Có lỗi xảy ra.');
    }

    return data;
}

async function shopPostJson(url, payload = {}) {
    return shopJsonRequest('POST', url, payload);
}

async function shopPatchJson(url, payload = {}) {
    return shopJsonRequest('PATCH', url, payload);
}

async function shopDeleteJson(url, payload = {}) {
    return shopJsonRequest('DELETE', url, payload);
}

function shopToast(message, level = 'success') {
    window.dispatchEvent(new CustomEvent('shop-toast', { detail: { message, level } }));
}

function dispatchCartCount(count) {
    window.dispatchEvent(new CustomEvent('shop-cart-count', { detail: { count } }));
}

window.shopPostJson = shopPostJson;
window.shopPatchJson = shopPatchJson;
window.shopDeleteJson = shopDeleteJson;
window.shopToast = shopToast;

window.shopAddToCart = async function shopAddToCart(productId, quantity = 1) {
    const url = window.shopRoutes?.cartAdd;
    if (!url) {
        shopToast('Không tìm thấy đường dẫn giỏ hàng. Vui lòng tải lại trang.', 'error');
        return;
    }
    try {
        const data = await shopPostJson(url, { product_id: productId, quantity });
        shopToast(data.message || 'Đã thêm vào giỏ hàng.');
        if (typeof data.cart_item_count === 'number') {
            dispatchCartCount(data.cart_item_count);
        }
    } catch (e) {
        shopToast(e.message, 'error');
    }
};

window.shopToggleWishlist = async function shopToggleWishlist(productId, onDone) {
    const url = window.shopRoutes?.wishlistToggle;
    if (!url) {
        const registerUrl = window.shopRoutes?.register;
        if (registerUrl) {
            window.location.assign(registerUrl);
        } else {
            shopToast('Vui lòng đăng ký hoặc đăng nhập để dùng yêu thích.', 'error');
        }
        return;
    }
    try {
        const data = await shopPostJson(url, { product_id: productId });
        shopToast(data.message || '');
        if (typeof onDone === 'function') {
            onDone(data.in_wishlist === true);
        }
    } catch (e) {
        shopToast(e.message, 'error');
    }
};

function cartState(initial) {
    return {
        checkout_url: initial.checkout_url,
        items: initial.items,
        subtotal: initial.subtotal,
        subtotal_formatted: initial.subtotal_formatted,
        total_item_quantity: initial.total_item_quantity,
        line_count: initial.line_count,
        shipping_label: initial.shipping_label,
        gift_wrap: initial.gift_wrap,
        gift_wrap_formatted: initial.gift_wrap_formatted,
        tax_amount: initial.tax_amount ?? 0,
        tax_formatted: initial.tax_formatted ?? '0 ₫',
        shipping_formatted: initial.shipping_formatted ?? '0 ₫',
        total: initial.total,
        total_formatted: initial.total_formatted,
        credits: initial.credits,
        summaryLoading: false,
        itemBusy: {},

        get isEmpty() {
            return !this.items?.length;
        },

        applyPayload(p) {
            this.items = p.items;
            this.subtotal = p.subtotal;
            this.subtotal_formatted = p.subtotal_formatted;
            this.total_item_quantity = p.total_item_quantity;
            this.line_count = p.line_count;
            this.gift_wrap = p.gift_wrap;
            this.gift_wrap_formatted = p.gift_wrap_formatted;
            if (p.tax_formatted !== undefined) {
                this.tax_formatted = p.tax_formatted;
            }
            if (p.tax_amount !== undefined) {
                this.tax_amount = p.tax_amount;
            }
            if (p.shipping_formatted !== undefined) {
                this.shipping_formatted = p.shipping_formatted;
            }
            this.total = p.total;
            this.total_formatted = p.total_formatted;
            this.credits = p.credits;
            if (typeof p.cart_item_count === 'number') {
                dispatchCartCount(p.cart_item_count);
            }
        },

        async patchQuantity(item, nextQty) {
            const q = Math.min(Math.max(1, nextQty), item.max_quantity);
            if (q === item.quantity) {
                return;
            }
            this.summaryLoading = true;
            this.itemBusy[item.id] = true;
            try {
                const data = await shopPatchJson(window.shopRoutes.cartUpdate, {
                    item_id: item.id,
                    quantity: q,
                });
                this.applyPayload(data);
            } catch (e) {
                shopToast(e.message, 'error');
            } finally {
                this.summaryLoading = false;
                this.itemBusy[item.id] = false;
            }
        },

        bump(item, delta) {
            this.patchQuantity(item, item.quantity + delta);
        },

        async removeItem(item) {
            this.summaryLoading = true;
            this.itemBusy[item.id] = true;
            try {
                const data = await shopDeleteJson(window.shopRoutes.cartRemove, { item_id: item.id });
                shopToast(data.message || 'Đã xóa.');
                this.applyPayload(data);
            } catch (e) {
                shopToast(e.message, 'error');
            } finally {
                this.summaryLoading = false;
                this.itemBusy[item.id] = false;
            }
        },
    };
}

window.cartState = cartState;

window.Alpine = Alpine;

function adminRevenueRoot() {
    return document.querySelector('[data-revenue-url]');
}

function adminParseJsonAttr(el, name, fallback) {
    if (!el) return fallback;
    const raw = el.getAttribute(name);
    if (!raw) return fallback;
    try {
        return JSON.parse(raw);
    } catch {
        return fallback;
    }
}

function adminFormatVnd(amount) {
    const n = Math.round(Number(amount || 0));
    try {
        return new Intl.NumberFormat('vi-VN').format(n) + ' ₫';
    } catch {
        // fallback
        return String(n) + ' ₫';
    }
}

function adminClamp(n, min, max) {
    return Math.min(max, Math.max(min, n));
}

function adminRevenueChartPayload() {
    const el = document.getElementById('adminRevenueChartData');
    if (el?.textContent) {
        try {
            const data = JSON.parse(el.textContent);
            if (data && typeof data === 'object') {
                return data;
            }
        } catch {
            // fallback to data-* attributes
        }
    }

    const root = adminRevenueRootEl();
    return {
        labels: adminParseJsonAttr(root, 'data-revenue-labels', []),
        totals: adminParseJsonAttr(root, 'data-revenue-totals', []),
        points: adminParseJsonAttr(root, 'data-revenue-points', []),
        max: Number(root?.getAttribute('data-revenue-max') || 1) || 1,
    };
}

function adminSetRevenueChartPayload(data) {
    const el = document.getElementById('adminRevenueChartData');
    if (el && data && typeof data === 'object') {
        el.textContent = JSON.stringify(data);
    }
    const root = adminRevenueRootEl();
    if (!root) {
        return;
    }
    if (Array.isArray(data?.labels)) {
        root.setAttribute('data-revenue-labels', JSON.stringify(data.labels));
    }
    if (Array.isArray(data?.totals)) {
        root.setAttribute('data-revenue-totals', JSON.stringify(data.totals));
    }
    if (Array.isArray(data?.points)) {
        root.setAttribute('data-revenue-points', JSON.stringify(data.points));
    }
    if (typeof data?.max === 'number' || typeof data?.max === 'string') {
        root.setAttribute('data-revenue-max', String(data.max));
    }
}

function adminRevenueData(root) {
    const data = adminRevenueChartPayload();
    const max = Number(data.max ?? root?.getAttribute('data-revenue-max') ?? 1) || 1;

    return {
        labels: Array.isArray(data.labels) ? data.labels : [],
        totals: Array.isArray(data.totals) ? data.totals : [],
        points: Array.isArray(data.points) ? data.points : [],
        max,
    };
}

function adminRevenueRootEl() {
    return document.getElementById('adminRevenueChartHost') || document.querySelector('[data-revenue-url]');
}

function adminGetChartType(root) {
    const t = root?.getAttribute('data-chart-type') || 'bar';
    return t === 'line' ? 'line' : 'bar';
}

function adminSyncChartTypeButtons(type) {
    const barBtn = document.getElementById('adminChartTypeBar');
    const lineBtn = document.getElementById('adminChartTypeLine');
    const active = ['bg-[#006c4e]', 'text-white', 'shadow-sm'];
    const idle = ['text-[#3d4a43]', 'hover:bg-white/90'];
    for (const btn of [barBtn, lineBtn]) {
        if (!btn) continue;
        btn.classList.remove(...active, ...idle, 'is-active');
    }
    const on = type === 'line' ? lineBtn : barBtn;
    const off = type === 'line' ? barBtn : lineBtn;
    if (on) {
        on.classList.add('is-active', ...active);
    }
    if (off) {
        off.classList.add(...idle);
    }
}

function adminSyncYAxis(max) {
    const yMax = document.getElementById('adminRevenueYMax');
    const yMid = document.getElementById('adminRevenueYMid');
    const mid = Math.round(max / 2);
    if (yMax) yMax.textContent = adminFormatVnd(max);
    if (yMid) yMid.textContent = adminFormatVnd(mid);
}

function adminRenderBarChart(root) {
    const svg = document.getElementById('adminRevenueBarSvg');
    const barWrap = document.getElementById('adminRevenueBarWrap');
    if (!(svg instanceof SVGElement)) return;

    const { labels, totals, max } = adminRevenueData(root);
    const n = totals.length;
    if (barWrap) {
        barWrap.classList.add('js-enhanced');
    }
    svg.innerHTML = '';

    const defs = document.createElementNS('http://www.w3.org/2000/svg', 'defs');
    const grad = document.createElementNS('http://www.w3.org/2000/svg', 'linearGradient');
    grad.setAttribute('id', 'adminBarGrad');
    grad.setAttribute('x1', '0%');
    grad.setAttribute('x2', '0%');
    grad.setAttribute('y1', '100%');
    grad.setAttribute('y2', '0%');
    const s1 = document.createElementNS('http://www.w3.org/2000/svg', 'stop');
    s1.setAttribute('offset', '0%');
    s1.setAttribute('style', 'stop-color:#006c4e');
    const s2 = document.createElementNS('http://www.w3.org/2000/svg', 'stop');
    s2.setAttribute('offset', '100%');
    s2.setAttribute('style', 'stop-color:#6ee7b7');
    grad.appendChild(s1);
    grad.appendChild(s2);
    defs.appendChild(grad);
    svg.appendChild(defs);

    for (const y of [8, 20, 32]) {
        const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
        line.setAttribute('x1', '0');
        line.setAttribute('x2', '100');
        line.setAttribute('y1', String(y));
        line.setAttribute('y2', String(y));
        line.setAttribute('stroke', '#93a59b');
        line.setAttribute('stroke-opacity', '0.45');
        line.setAttribute('stroke-width', '0.12');
        line.setAttribute('stroke-dasharray', '0.8 1.2');
        svg.appendChild(line);
    }

    if (n === 0) return;

    const gap = n > 45 ? 0.15 : n > 20 ? 0.35 : 0.55;
    const slot = 100 / n;
    const barW = Math.max(0.25, slot * (1 - gap));

    const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
    g.setAttribute('id', 'adminBarGroup');

    for (let i = 0; i < n; i++) {
        const v = Number(totals[i] || 0);
        const h = max > 0 ? (v / max) * 32 : 0;
        const x = i * slot + (slot - barW) / 2;
        const y = 38 - h;
        const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        rect.setAttribute('x', String(x));
        rect.setAttribute('y', String(y));
        rect.setAttribute('width', String(barW));
        rect.setAttribute('height', String(Math.max(h, 0.05)));
        rect.setAttribute('rx', String(Math.min(barW / 2, 0.9)));
        rect.setAttribute('fill', 'url(#adminBarGrad)');
        rect.setAttribute('class', 'admin-bar-rect');
        rect.setAttribute('data-idx', String(i));
        rect.style.transformOrigin = `${x + barW / 2}px 38px`;
        g.appendChild(rect);
    }
    svg.appendChild(g);

    requestAnimationFrame(() => {
        const rects = g.querySelectorAll('.admin-bar-rect');
        rects.forEach((r, i) => {
            setTimeout(() => {
                r.style.transition = 'transform 0.5s cubic-bezier(0.34, 1.2, 0.64, 1)';
                r.style.transform = 'scaleY(1)';
            }, i * 12);
        });
    });

    adminInitBarChartHover(root, totals, labels);
}

function adminInitBarChartHover(root, totals, labels) {
    const svg = document.getElementById('adminRevenueBarSvg');
    const tooltip = document.getElementById('adminChartTooltip');
    const tooltipTitle = document.getElementById('adminChartTooltipTitle');
    const tooltipValue = document.getElementById('adminChartTooltipValue');
    if (!(svg instanceof SVGElement)) return;

    const show = (idx) => {
        const title = labels?.[idx] ? `Ngày ${labels[idx]}` : 'Doanh thu';
        const value = adminFormatVnd(totals?.[idx] ?? 0);
        if (tooltipTitle) tooltipTitle.textContent = title;
        if (tooltipValue) tooltipValue.textContent = value;
        const rect = svg.querySelector(`[data-idx="${idx}"]`);
        if (tooltip && rect && root) {
            const hostRect = root.getBoundingClientRect();
            const r = rect.getBoundingClientRect();
            tooltip.style.display = '';
            const tRect = tooltip.getBoundingClientRect();
            const left = adminClamp(r.left - hostRect.left + r.width / 2 - tRect.width / 2, 8, hostRect.width - tRect.width - 8);
            const top = adminClamp(r.top - hostRect.top - tRect.height - 8, 8, hostRect.height - tRect.height - 8);
            tooltip.style.left = `${left}px`;
            tooltip.style.top = `${top}px`;
        }
        svg.querySelectorAll('.admin-bar-rect').forEach((el) => {
            el.setAttribute('fill-opacity', el.getAttribute('data-idx') === String(idx) ? '1' : '0.72');
        });
    };

    const hide = () => {
        if (tooltip) tooltip.style.display = 'none';
        svg.querySelectorAll('.admin-bar-rect').forEach((el) => el.setAttribute('fill-opacity', '1'));
    };

    svg.onmousemove = (e) => {
        const rect = svg.getBoundingClientRect();
        const xView = ((e.clientX - rect.left) / rect.width) * 100;
        const n = totals.length;
        const slot = 100 / Math.max(n, 1);
        const idx = adminClamp(Math.floor(xView / slot), 0, n - 1);
        show(idx);
    };
    svg.onmouseleave = hide;
}

window.adminSetRevenueChartType = function adminSetRevenueChartType(type) {
    const root = adminRevenueRootEl();
    if (!root) return;
    const next = type === 'line' ? 'line' : 'bar';
    root.setAttribute('data-chart-type', next);
    adminSyncChartTypeButtons(next);

    const barWrap = document.getElementById('adminRevenueBarWrap');
    const lineWrap = document.getElementById('adminRevenueLineWrap');
    if (barWrap) barWrap.classList.toggle('hidden', next !== 'bar');
    if (lineWrap) lineWrap.classList.toggle('hidden', next !== 'line');

    if (next === 'bar') {
        adminRenderBarChart(root);
    } else {
        adminInitRevenueChartHover(root);
        const line = document.getElementById('adminChartLine');
        if (line instanceof SVGPathElement) {
            adminResetChartLineAnimation(line);
        }
    }
};

function adminRenderRevenuePoints(root, points) {
    const g = document.getElementById('adminChartPoints');
    if (!g) return;
    g.innerHTML = '';

    if (!Array.isArray(points) || points.length === 0) return;

    // Show subtle dots for readability. Keep it light to not clutter.
    for (let i = 0; i < points.length; i++) {
        const p = points[i];
        const cx = Number(p?.x);
        const cy = Number(p?.y);
        if (!Number.isFinite(cx) || !Number.isFinite(cy)) continue;

        const c = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
        c.setAttribute('cx', String(cx));
        c.setAttribute('cy', String(cy));
        c.setAttribute('r', '0.55');
        c.setAttribute('fill', '#191c1d');
        c.setAttribute('fill-opacity', '0.22');
        g.appendChild(c);
    }
}

function adminInitRevenueChartHover(root) {
    const svg = document.getElementById('adminRevenueSvg');
    if (!(svg instanceof SVGElement)) return;

    const cursorLine = document.getElementById('adminChartCursorLine');
    const cursorDot = document.getElementById('adminChartCursorDot');
    const tooltip = document.getElementById('adminChartTooltip');
    const tooltipTitle = document.getElementById('adminChartTooltipTitle');
    const tooltipValue = document.getElementById('adminChartTooltipValue');

    let lastIdx = -1;

    const hide = () => {
        if (cursorLine) cursorLine.style.display = 'none';
        if (cursorDot) cursorDot.style.display = 'none';
        if (tooltip) tooltip.style.display = 'none';
        lastIdx = -1;
    };

    const pickNearestIndex = (points, xView) => {
        // points are in viewBox coordinates (0..100)
        if (!Array.isArray(points) || points.length === 0) return -1;
        let best = 0;
        let bestDist = Infinity;
        for (let i = 0; i < points.length; i++) {
            const dx = Math.abs(Number(points[i]?.x) - xView);
            if (dx < bestDist) {
                bestDist = dx;
                best = i;
            }
        }
        return best;
    };

    const showAtIndex = (idx) => {
        const { labels, totals, points } = adminRevenueData(root);
        if (!Array.isArray(points) || idx < 0 || idx >= points.length) {
            hide();
            return;
        }

        const p = points[idx];
        const x = Number(p?.x);
        const y = Number(p?.y);
        if (!Number.isFinite(x) || !Number.isFinite(y)) {
            hide();
            return;
        }

        if (cursorLine) {
            cursorLine.style.display = '';
            cursorLine.setAttribute('x1', String(x));
            cursorLine.setAttribute('x2', String(x));
        }
        if (cursorDot) {
            cursorDot.style.display = '';
            cursorDot.setAttribute('cx', String(x));
            cursorDot.setAttribute('cy', String(y));
        }

        const title = labels?.[idx] ? String(labels[idx]) : '';
        const value = Number.isFinite(Number(totals?.[idx])) ? adminFormatVnd(totals[idx]) : adminFormatVnd(0);
        if (tooltipTitle) tooltipTitle.textContent = title !== '' ? `Ngày ${title}` : 'Doanh thu';
        if (tooltipValue) tooltipValue.textContent = value;

        if (tooltip) {
            // Position tooltip in DOM pixels, clamped inside the chart host.
            const hostRect = root.getBoundingClientRect();
            const svgRect = svg.getBoundingClientRect();

            const px = ((x / 100) * svgRect.width) + (svgRect.left - hostRect.left);
            const py = ((y / 40) * svgRect.height) + (svgRect.top - hostRect.top);

            tooltip.style.display = '';
            const tRect = tooltip.getBoundingClientRect();

            const left = adminClamp(px + 10, 8, hostRect.width - tRect.width - 8);
            const top = adminClamp(py - (tRect.height + 10), 8, hostRect.height - tRect.height - 8);
            tooltip.style.left = `${left}px`;
            tooltip.style.top = `${top}px`;
        }
    };

    const onMove = (e) => {
        const { points } = adminRevenueData(root);
        if (!Array.isArray(points) || points.length === 0) return;

        // Convert mouse x to viewBox x (0..100) using bounding box.
        const rect = svg.getBoundingClientRect();
        const xPx = (e.clientX - rect.left);
        const xView = (xPx / rect.width) * 100;
        const idx = pickNearestIndex(points, xView);
        if (idx === lastIdx) return;
        lastIdx = idx;
        showAtIndex(idx);
    };

    svg.addEventListener('mousemove', onMove);
    svg.addEventListener('mouseleave', hide);
    svg.addEventListener('touchstart', (e) => {
        if (e.touches?.[0]) {
            onMove(e.touches[0]);
        }
    }, { passive: true });
    svg.addEventListener('touchmove', (e) => {
        if (e.touches?.[0]) {
            onMove(e.touches[0]);
        }
    }, { passive: true });
    svg.addEventListener('touchend', hide, { passive: true });

    // Initial render (points)
    const { points } = adminRevenueData(root);
    adminRenderRevenuePoints(root, points);

    // Ensure line draw animation uses correct path length (avoid broken line on long paths)
    const line = document.getElementById('adminChartLine');
    if (line && line instanceof SVGPathElement) {
        adminResetChartLineAnimation(line);
    }
}

function adminResetChartLineAnimation(pathEl) {
    if (!pathEl) return;
    try {
        const len = pathEl.getTotalLength?.();
        if (Number.isFinite(len) && len > 0) {
            pathEl.style.strokeDasharray = String(len);
            pathEl.style.strokeDashoffset = String(len);
        }
    } catch {
        // ignore
    }
    pathEl.classList.remove('admin-chart-line');
    // Force reflow to restart CSS animation
    // eslint-disable-next-line no-unused-expressions
    pathEl.getBoundingClientRect();
    pathEl.classList.add('admin-chart-line');
}

function adminSyncDaysDropdownSelected(days) {
    const options = document.querySelectorAll('.admin-days-option');
    for (const el of options) {
        const isSel = Number(el.getAttribute('data-days')) === Number(days);
        el.classList.toggle('bg-[#a7f3d0]', isSel);
        el.classList.toggle('text-[#00513a]', isSel);
        el.classList.toggle('hover:bg-[#ecfdf5]', !isSel);
        el.classList.toggle('text-[#191c1d]', !isSel);
    }
}

window.adminUpdateRevenueChart = async function adminUpdateRevenueChart(days) {
    const root = adminRevenueRootEl();
    const url = root?.getAttribute('data-revenue-url');
    if (!url) {
        return;
    }

    const res = await fetch(`${url}?revenue_days=${encodeURIComponent(days)}`, {
        headers: { Accept: 'application/json' },
    });
    const data = await res.json().catch(() => null);
    if (!res.ok || !data) {
        return;
    }

    const line = document.getElementById('adminChartLine');
    const area = document.getElementById('adminChartArea');
    const axis = document.getElementById('adminChartAxis');
    const label = document.getElementById('adminRevenueDaysLabel');

    if (label) {
        label.textContent = data.revenue_days === 90 ? '90 ngày gần nhất' : '30 ngày gần nhất';
    }
    adminSyncDaysDropdownSelected(data.revenue_days);

    if (area && typeof data.chart_area_path === 'string') {
        area.setAttribute('d', data.chart_area_path);
    }
    if (line && typeof data.chart_line_path === 'string') {
        line.setAttribute('d', data.chart_line_path);
        adminResetChartLineAnimation(line);
    }

    if (axis && Array.isArray(data.axis_labels)) {
        axis.innerHTML = '';
        for (const t of data.axis_labels) {
            const span = document.createElement('span');
            span.textContent = String(t);
            axis.appendChild(span);
        }
    }

    if (root) {
        adminSetRevenueChartPayload({
            labels: data.labels ?? [],
            totals: data.totals ?? [],
            points: data.points ?? [],
            max: data.max ?? 1,
        });
        if (typeof data.max === 'number' || typeof data.max === 'string') {
            adminSyncYAxis(Number(data.max) || 1);
        }

        const chartType = adminGetChartType(root);
        if (chartType === 'bar') {
            adminRenderBarChart(root);
        } else {
            const { points } = adminRevenueData(root);
            adminRenderRevenuePoints(root, points);
        }
    }
};

Alpine.start();

function adminInitRevenueCharts() {
    const root = adminRevenueRootEl();
    if (!root) {
        return;
    }

    adminSyncChartTypeButtons(adminGetChartType(root));
    adminSyncYAxis(adminRevenueData(root).max);

    const chartType = adminGetChartType(root);
    const barWrap = document.getElementById('adminRevenueBarWrap');
    const hasServerBars = document.querySelector('#adminBarGroup .admin-bar-rect');

    if (chartType === 'bar') {
        if (hasServerBars) {
            const { labels, totals } = adminRevenueData(root);
            adminInitBarChartHover(root, totals, labels);
        } else {
            adminRenderBarChart(root);
        }
    } else if (barWrap) {
        barWrap.classList.add('hidden');
        const lineWrap = document.getElementById('adminRevenueLineWrap');
        if (lineWrap) {
            lineWrap.classList.remove('hidden');
        }
        adminInitRevenueChartHover(root);
        const line = document.getElementById('adminChartLine');
        if (line instanceof SVGPathElement) {
            adminResetChartLineAnimation(line);
        }
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', adminInitRevenueCharts);
} else {
    adminInitRevenueCharts();
}

async function adminPostFormAsAjax(form, { csrf, reloadPartialUrl, partialContainerId }) {
    const action = form.getAttribute('action') ?? '';
    if (!action) return;

    const fd = new FormData(form);
    const res = await fetch(action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf ?? csrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
            Accept: 'text/html',
        },
        credentials: 'same-origin',
        body: fd,
    });

    if (!res.ok) {
        window.location.reload();
        return;
    }

    const res2 = await fetch(reloadPartialUrl, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
    });
    const html = await res2.text();
    if (!res2.ok) return;
    const temp = document.createElement('div');
    temp.innerHTML = html;
    const next = temp.querySelector(partialContainerId);
    const cur = document.querySelector(partialContainerId);
    if (next && cur) {
        cur.replaceWith(next);
    }
}

function adminInitCategoriesAjaxPagination() {
    const host = document.querySelector('[data-admin-categories-partial-url]');
    if (!host) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    const loadUrl = async (url) => {
        const res = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        const html = await res.text();
        if (!res.ok) return;
        const temp = document.createElement('div');
        temp.innerHTML = html;
        const next = temp.querySelector('#admin-categories-table');
        const cur = document.getElementById('admin-categories-table');
        if (next && cur) {
            cur.replaceWith(next);
        }
    };

    document.addEventListener('click', (e) => {
        const a = e.target?.closest?.('#admin-categories-table a');
        if (!a) return;
        const href = a.getAttribute('href');
        if (!href) return;
        // only intercept pagination links
        if (!href.includes('page=')) return;
        e.preventDefault();

        const url = new URL(href, window.location.origin);
        url.searchParams.set('partial', '1');
        loadUrl(url.toString());
        window.history.replaceState({}, '', href);
    });

    document.addEventListener('submit', async (e) => {
        const form = e.target?.closest?.('#admin-categories-table form');
        if (!form) return;
        const action = form.getAttribute('action') ?? '';
        if (!action.includes('/admin/categories/') || !action.endsWith('/status')) return;
        e.preventDefault();

        const fd = new FormData(form);
        const res = await fetch(action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'text/html',
            },
            credentials: 'same-origin',
            body: fd,
        });
        // Regardless of redirect response, reload only the table section
        const curUrl = new URL(window.location.href);
        curUrl.searchParams.set('partial', '1');
        await loadUrl(curUrl.toString());
    });
}

adminInitCategoriesAjaxPagination();

function adminInitOrdersAjaxPartial() {
    const host = document.querySelector('[data-admin-orders-partial-url]');
    if (!host) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    const loadUrl = async (url) => {
        const res = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        const html = await res.text();
        if (!res.ok) return;
        const temp = document.createElement('div');
        temp.innerHTML = html;
        const next = temp.querySelector('#admin-orders-table');
        const cur = document.getElementById('admin-orders-table');
        if (next && cur) {
            cur.replaceWith(next);
        }
    };

    const buildUrlFromForm = (form, extra = {}) => {
        const action = form.getAttribute('action') || window.location.href;
        const url = new URL(action, window.location.origin);
        const fd = new FormData(form);
        for (const [k, v] of fd.entries()) {
            if (typeof v !== 'string') continue;
            if (v === '') {
                url.searchParams.delete(k);
            } else {
                url.searchParams.set(k, v);
            }
        }
        for (const [k, v] of Object.entries(extra)) {
            if (v === '' || v == null) {
                url.searchParams.delete(k);
            } else {
                url.searchParams.set(k, String(v));
            }
        }
        return url;
    };

    document.addEventListener('click', (e) => {
        // Intercept filter buttons (All/Processing/Shipped) - must not reload whole page
        const filterBtn = e.target?.closest?.('#admin-orders-table form[method="GET"] button[type="submit"][name="status"]');
        if (filterBtn) {
            const form = filterBtn.closest('form');
            if (!form) return;
            e.preventDefault();

            const nextUrl = buildUrlFromForm(form, { status: filterBtn.value ?? '' });
            const ajaxUrl = new URL(nextUrl.toString());
            ajaxUrl.searchParams.set('partial', '1');
            loadUrl(ajaxUrl.toString());
            window.history.replaceState({}, '', nextUrl.toString());
            return;
        }

        const a = e.target?.closest?.('#admin-orders-table a');
        if (!a) return;
        const href = a.getAttribute('href');
        if (!href) return;

        // pagination links only
        if (!href.includes('page=')) return;
        e.preventDefault();

        const url = new URL(href, window.location.origin);
        url.searchParams.set('partial', '1');
        loadUrl(url.toString());
        window.history.replaceState({}, '', href);
    });

    document.addEventListener('submit', async (e) => {
        const form = e.target?.closest?.('form');
        if (!form) return;
        if (!form.closest?.('#admin-orders-table')) return;

        const action = form.getAttribute('action') ?? '';
        if (!action.includes('/admin/orders/')) return;

        e.preventDefault();

        const method = (form.getAttribute('method') ?? 'GET').toUpperCase();
        const fd = new FormData(form);

        if (method === 'GET') {
            const url = buildUrlFromForm(form);
            const ajaxUrl = new URL(url.toString());
            ajaxUrl.searchParams.set('partial', '1');
            await loadUrl(ajaxUrl.toString());
            window.history.replaceState({}, '', url.toString());
            return;
        }

        const res = await fetch(action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'text/html',
            },
            credentials: 'same-origin',
            body: fd,
        });

        if (!res.ok) return;

        const curUrl = new URL(window.location.href);
        curUrl.searchParams.set('partial', '1');
        await loadUrl(curUrl.toString());
    });
}

adminInitOrdersAjaxPartial();

function adminInitUsersAjaxPartial() {
    const host = document.querySelector('[data-admin-users-partial-url]');
    if (!host) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    const loadUrl = async (url) => {
        const res = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        const html = await res.text();
        if (!res.ok) return;
        const temp = document.createElement('div');
        temp.innerHTML = html;
        const next = temp.querySelector('#admin-users-table');
        const cur = document.getElementById('admin-users-table');
        if (next && cur) {
            cur.replaceWith(next);
        }
    };

    document.addEventListener('click', (e) => {
        const a = e.target?.closest?.('#admin-users-table a');
        if (!a) return;
        const href = a.getAttribute('href');
        if (!href) return;

        // pagination links only
        if (!href.includes('page=')) return;
        e.preventDefault();

        const url = new URL(href, window.location.origin);
        url.searchParams.set('partial', '1');
        loadUrl(url.toString());
        window.history.replaceState({}, '', href);
    });

    document.addEventListener('submit', async (e) => {
        const form = e.target?.closest?.('form');
        if (!form) return;
        if (!form.closest?.('#admin-users-table')) return;

        const action = form.getAttribute('action') ?? '';
        if (!action.includes('/admin/users/')) return;

        e.preventDefault();

        const fd = new FormData(form);
        const res = await fetch(action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'text/html',
            },
            credentials: 'same-origin',
            body: fd,
        });

        if (!res.ok) {
            // Fallback: show fresh state if request failed (419/422/etc)
            window.location.reload();
            return;
        }

        const curUrl = new URL(window.location.href);
        curUrl.searchParams.set('partial', '1');
        await loadUrl(curUrl.toString());
    });
}

adminInitUsersAjaxPartial();

// Reliable autosubmit (used by dropdown components)
document.addEventListener('admin-autosubmit', async (e) => {
    const form = e.target?.closest?.('form') ?? e.target;
    if (!(form instanceof HTMLFormElement)) return;

    // Users autosubmit
    if (form.closest?.('#admin-users-table') && (form.getAttribute('action') ?? '').includes('/admin/users/')) {
        const curUrl = new URL(window.location.href);
        curUrl.searchParams.set('partial', '1');
        await adminPostFormAsAjax(form, {
            csrf: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '',
            reloadPartialUrl: curUrl.toString(),
            partialContainerId: '#admin-users-table',
        });
        return;
    }

    // Orders autosubmit
    if (form.closest?.('#admin-orders-table') && (form.getAttribute('action') ?? '').includes('/admin/orders/')) {
        const curUrl = new URL(window.location.href);
        curUrl.searchParams.set('partial', '1');
        await adminPostFormAsAjax(form, {
            csrf: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '',
            reloadPartialUrl: curUrl.toString(),
            partialContainerId: '#admin-orders-table',
        });
    }
});

function adminInitUserEditPageAjax() {
    const form = document.querySelector('[data-admin-user-edit-page] form[data-admin-user-edit-form]');
    if (!(form instanceof HTMLFormElement)) return;

    const noticeHost = document.querySelector('[data-admin-user-edit-notice]');

    const showNotice = (message, level = 'success') => {
        if (!noticeHost) return;
        const cls =
            level === 'error'
                ? 'border-[#ffdad6] bg-[#ffdad6]/60 text-[#93000a]'
                : 'border-[#6ee7b7] bg-[#a7f3d0]/50 text-[#00513a]';
        noticeHost.innerHTML = `<div class="rounded-2xl border ${cls} p-4 font-bold">${String(message ?? '')}</div>`;
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const action = form.getAttribute('action') ?? '';
        if (!action) return;

        const fd = new FormData(form);
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

        const res = await fetch(action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'text/html',
            },
            credentials: 'same-origin',
            body: fd,
        });

        if (res.ok) {
            showNotice('Đã lưu thay đổi.');
            return;
        }

        // If validation fails, server may respond with HTML or redirects; fallback to full reload.
        showNotice('Không thể lưu. Đang tải lại trang để hiển thị lỗi...', 'error');
        window.location.reload();
    });
}

adminInitUserEditPageAjax();
