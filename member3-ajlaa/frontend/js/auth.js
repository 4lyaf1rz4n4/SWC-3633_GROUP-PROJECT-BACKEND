// Simplified role-based login (placeholder until Member 1's JWT is ready)
function setRole(role, name = '') {
    localStorage.setItem('role', role);
    localStorage.setItem('user_name', name || role);
}

function getRole() {
    return localStorage.getItem('role');
}

function getUserName() {
    return localStorage.getItem('user_name') || 'User';
}

function requireRole(expectedRole) {
    const role = getRole();
    if (role !== expectedRole) {
        alert(`Please log in as ${expectedRole} first.`);
        window.location.href = 'index.html';
        return false;
    }
    return true;
}

function logout() {
    localStorage.removeItem('role');
    localStorage.removeItem('user_name');
    window.location.href = 'index.html';
}