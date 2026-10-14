// API base URL
const API_BASE = '/api';

async function apiCall(endpoint, method = 'GET', body = null) {
    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    };

    // Attach token (Sanctum / JWT) if available
    const token = localStorage.getItem('token');
    if (token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    const options = { method, headers };
    if (body) options.body = JSON.stringify(body);

    const res = await fetch(`${API_BASE}${endpoint}`, options);
    const data = await res.json();

    if (!res.ok) {
        const msg = data.message || `HTTP ${res.status}`;
        const err = new Error(msg);
        err.errors = data.errors || null;
        err.status = res.status;
        throw err;
    }
    return data;
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatDate(dateStr, timeStr) {
    if (!dateStr) return 'N/A';
    const d = new Date(dateStr);
    const datePart = d.toLocaleDateString('en-MY', { dateStyle: 'medium' });
    return timeStr ? `${datePart} at ${timeStr}` : datePart;
}

function statusBadge(status) {
    return `<span class="badge badge-${status}">${status}</span>`;
}

function showAlert(containerId, message, type = 'info') {
    const container = document.getElementById(containerId);
    if (!container) return;
    container.innerHTML = `<div class="alert alert-${type}">${escapeHtml(message)}</div>`;
    if (type !== 'error') {
        setTimeout(() => { container.innerHTML = ''; }, 5000);
    }
}