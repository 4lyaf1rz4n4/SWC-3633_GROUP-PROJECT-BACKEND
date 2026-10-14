// Auth helpers — role-based access

function getUserName() {
    return localStorage.getItem('user_name') || 'User';
}

function getUserEmail() {
    return localStorage.getItem('user_email') || '';
}

function getUserRole() {
    return localStorage.getItem('user_role') || '';
}

function getUserId() {
    return localStorage.getItem('user_id') || '';
}

// Map role names — DB uses 'administrator', pages use 'admin'
function requireRole(expectedRole) {
    const userRole = getUserRole();

    // Handle administrator vs admin naming
    const roleMatches =
        userRole === expectedRole ||
        (expectedRole === 'admin' && userRole === 'administrator') ||
        (expectedRole === 'administrator' && userRole === 'admin');

    if (!roleMatches) {
        alert(`Access denied. This page requires ${expectedRole} role.`);
        window.location.href = 'index.html';
        return false;
    }
    return true;
}

function logout() {
    localStorage.removeItem('user_email');
    localStorage.removeItem('user_name');
    localStorage.removeItem('user_role');
    localStorage.removeItem('user_id');
    localStorage.removeItem('token');
    window.location.href = 'index.html';
}