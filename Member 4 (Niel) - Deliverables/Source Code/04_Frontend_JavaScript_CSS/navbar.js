/* ============================================
   EventTix — Shared Navbar Helper
   ============================================ */

function renderCustomerNavbar(activePage = '') {
  const loggedIn = Auth.isLoggedIn();
  const user = Auth.getUser();
  const navLinks = document.getElementById('navLinks');
  if (!navLinks) return;

  let html = `
    <li class="nav-item">
      <a class="nav-link ${activePage === 'events' ? 'active' : ''}" href="events.html">Events</a>
    </li>
  `;

  if (loggedIn) {
    html += `
      <li class="nav-item">
        <a class="nav-link ${activePage === 'bookings' ? 'active' : ''}" href="my-bookings.html">My Bookings</a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle"></i> ${user.name || 'User'}
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="#" onclick="Auth.logout(); return false;">
            <i class="bi bi-box-arrow-right"></i> Logout
          </a></li>
        </ul>
      </li>
    `;
  } else {
    html += `
      <li class="nav-item"><a class="nav-link" href="login.html">Login</a></li>
      <li class="nav-item"><a class="nav-link" href="register.html">Register</a></li>
    `;
  }

  navLinks.innerHTML = html;
}

function updateAdminName() {
  const el = document.getElementById('adminName');
  if (el) el.textContent = Auth.getUser().name || 'Admin';
}

function updateOrganiserName() {
  const el = document.getElementById('organiserName');
  if (el) el.textContent = Auth.getUser().name || 'Organiser';
}