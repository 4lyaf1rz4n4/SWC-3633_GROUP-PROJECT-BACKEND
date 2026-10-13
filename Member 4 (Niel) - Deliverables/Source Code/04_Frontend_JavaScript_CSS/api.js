/* ============================================
   EventTix — Shared API Helper
   ============================================
   
   INI SATU-SATUNYA FAIL yang awak perlu tukar
   bila backend Laravel dah ready.
   
   Cara guna:
   1. Tukar USE_MOCK = false bila backend ready
   2. Update BASE_URL kepada URL backend
   3. Semua page akan auto guna real API
   ============================================ */

// ============================================
// CONFIG
// ============================================
const USE_MOCK = true; // ← Tukar jadi false bila backend ready
const BASE_URL = 'http://localhost:8000/api'; // ← Update bila backend ready

// ============================================
// MOCK DATA (semua dalam satu tempat)
// ============================================
const MOCK = {
  users: [
    { id: 1, name: 'Admin User', email: 'admin@example.com', role: 'admin', joined: '2026-01-15' },
    { id: 2, name: 'Organiser User', email: 'organiser@example.com', role: 'organiser', joined: '2026-02-20' },
    { id: 3, name: 'Test Customer', email: 'test@example.com', role: 'customer', joined: '2026-03-10' },
    { id: 4, name: 'John Doe', email: 'john@example.com', role: 'customer', joined: '2026-04-05' },
    { id: 5, name: 'Sarah Lee', email: 'sarah@example.com', role: 'customer', joined: '2026-05-12' },
    { id: 6, name: 'Mike Tan', email: 'mike@example.com', role: 'organiser', joined: '2026-06-18' },
    { id: 7, name: 'Emily Wong', email: 'emily@example.com', role: 'customer', joined: '2026-07-22' },
    { id: 8, name: 'Daniel Lim', email: 'daniel@example.com', role: 'customer', joined: '2026-08-30' }
  ],

  venues: [
    { id: 1, name: 'KLCC Hall A', address: 'Jalan Ampang', city: 'Kuala Lumpur', capacity: 500, facilities: 'Parking, WiFi, AC' },
    { id: 2, name: 'Stadium Merdeka', address: 'Jalan Stadium', city: 'Kuala Lumpur', capacity: 5000, facilities: 'Parking, Food Court' },
    { id: 3, name: 'Cyberjaya Convention Centre', address: 'Persiaran Multimedia', city: 'Cyberjaya', capacity: 1000, facilities: 'WiFi, AV System, Parking' },
    { id: 4, name: 'The Ritz Ballroom', address: 'Jalan Sultan Ahmad Shah', city: 'Penang', capacity: 200, facilities: 'AC, Stage, Catering' },
    { id: 5, name: 'National Art Gallery', address: 'Jalan Temerloh', city: 'Kuala Lumpur', capacity: 300, facilities: 'AC, Guided Tours' },
    { id: 6, name: 'Putrajaya Lakefront', address: 'Presint 1', city: 'Putrajaya', capacity: 2000, facilities: 'Open Air, Parking' }
  ],

  events: [
    { id: 1, title: 'Tech Conference 2026', description: 'Annual technology conference featuring industry leaders.', date: '2026-11-15', time: '10:00 AM', venue_name: 'KLCC Hall A', venue_location: 'Kuala Lumpur', price: 150.00, available_tickets: 450, capacity: 500, status: 'available' },
    { id: 2, title: 'Rock Concert Night', description: 'An unforgettable night with top local rock bands.', date: '2026-11-20', time: '08:00 PM', venue_name: 'Stadium Merdeka', venue_location: 'Kuala Lumpur', price: 200.00, available_tickets: 25, capacity: 5000, status: 'few_left' },
    { id: 3, title: 'Startup Pitch Day', description: 'Watch aspiring founders pitch to investors.', date: '2026-12-01', time: '02:00 PM', venue_name: 'Cyberjaya Convention Centre', venue_location: 'Cyberjaya', price: 0, available_tickets: 100, capacity: 100, status: 'available' },
    { id: 4, title: 'Jazz & Wine Evening', description: 'Relaxing evening with smooth jazz and fine wine.', date: '2026-12-10', time: '07:30 PM', venue_name: 'The Ritz Ballroom', venue_location: 'Penang', price: 280.00, available_tickets: 0, capacity: 200, status: 'sold_out' },
    { id: 5, title: 'Art Exhibition Opening', description: 'Contemporary art from Malaysian artists.', date: '2026-12-15', time: '11:00 AM', venue_name: 'National Art Gallery', venue_location: 'Kuala Lumpur', price: 30.00, available_tickets: 180, capacity: 300, status: 'available' },
    { id: 6, title: 'Food Festival Weekend', description: 'Two days of amazing local and international cuisine.', date: '2026-12-20', time: '10:00 AM', venue_name: 'Putrajaya Lakefront', venue_location: 'Putrajaya', price: 50.00, available_tickets: 800, capacity: 2000, status: 'available' }
  ],

  bookings: [
    { id: 1001, event_id: 1, event_title: 'Tech Conference 2026', event_date: '2026-11-15', event_time: '10:00 AM', venue_name: 'KLCC Hall A', customer_name: 'John Doe', customer_email: 'john@example.com', quantity: 2, price_per_ticket: 150.00, total_price: 300.00, status: 'confirmed', booked_at: '2026-10-05T14:30:00' },
    { id: 1002, event_id: 2, event_title: 'Rock Concert Night', event_date: '2026-11-20', event_time: '08:00 PM', venue_name: 'Stadium Merdeka', customer_name: 'Sarah Lee', customer_email: 'sarah@example.com', quantity: 1, price_per_ticket: 200.00, total_price: 200.00, status: 'pending', booked_at: '2026-10-08T09:15:00' },
    { id: 1003, event_id: 5, event_title: 'Art Exhibition Opening', event_date: '2026-12-15', event_time: '11:00 AM', venue_name: 'National Art Gallery', customer_name: 'Test Customer', customer_email: 'test@example.com', quantity: 3, price_per_ticket: 30.00, total_price: 90.00, status: 'cancelled', booked_at: '2026-10-01T16:45:00' },
    { id: 1004, event_id: 1, event_title: 'Tech Conference 2026', event_date: '2026-11-15', event_time: '10:00 AM', venue_name: 'KLCC Hall A', customer_name: 'Mike Tan', customer_email: 'mike@example.com', quantity: 3, price_per_ticket: 150.00, total_price: 450.00, status: 'confirmed', booked_at: '2026-10-07T16:45:00' },
    { id: 1005, event_id: 3, event_title: 'Startup Pitch Day', event_date: '2026-12-01', event_time: '02:00 PM', venue_name: 'Cyberjaya Convention Centre', customer_name: 'Emily Wong', customer_email: 'emily@example.com', quantity: 2, price_per_ticket: 0, total_price: 0, status: 'confirmed', booked_at: '2026-10-08T11:20:00' }
  ]
};

// ============================================
// HELPER: mock delay
// ============================================
function mockDelay(ms = 500) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

// ============================================
// HELPER: fetch wrapper (auto-add token)
// ============================================
async function apiFetch(endpoint, options = {}) {
  const token = localStorage.getItem('token');
  const headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    ...(options.headers || {})
  };
  if (token) headers['Authorization'] = `Bearer ${token}`;

  const res = await fetch(`${BASE_URL}${endpoint}`, { ...options, headers });
  const data = await res.json().catch(() => ({}));

  if (!res.ok) {
    // Handle Laravel validation errors
    if (data.errors) {
      const firstError = Object.values(data.errors)[0][0];
      throw new Error(firstError);
    }
    throw new Error(data.message || `Error ${res.status}`);
  }
  return data;
}

// ============================================
// AUTH
// ============================================
const Auth = {
  async login(email, password) {
    if (USE_MOCK) {
      await mockDelay(800);
      const MOCK_USERS = {
        'test@example.com': { password: 'password123', user: { id: 1, name: 'Test Customer', email: 'test@example.com', role: 'customer' } },
        'admin@example.com': { password: 'admin123', user: { id: 2, name: 'Admin User', email: 'admin@example.com', role: 'admin' } },
        'organiser@example.com': { password: 'organiser123', user: { id: 3, name: 'Organiser User', email: 'organiser@example.com', role: 'organiser' } }
      };
      const account = MOCK_USERS[email];
      if (!account || account.password !== password) {
        throw new Error('Invalid email or password');
      }
      return { token: 'fake-jwt-' + Date.now(), user: account.user };
    }
    return apiFetch('/login', { method: 'POST', body: JSON.stringify({ email, password }) });
  },

  async register(data) {
    if (USE_MOCK) {
      await mockDelay(800);
      if (data.email === 'used@example.com') {
        throw new Error('Email already registered');
      }
      return { message: 'Account created', user: { id: 999, ...data, role: 'customer' } };
    }
    return apiFetch('/register', { method: 'POST', body: JSON.stringify(data) });
  },

  saveSession(token, user) {
    localStorage.setItem('token', token);
    localStorage.setItem('user', JSON.stringify(user));
  },

  getUser() {
    return JSON.parse(localStorage.getItem('user') || '{}');
  },

  getToken() {
    return localStorage.getItem('token');
  },

  isLoggedIn() {
    return !!localStorage.getItem('token');
  },

  logout() {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    window.location.href = 'index.html';
  },

  requireLogin(redirectTo = 'index.html') {
    if (!this.isLoggedIn()) {
      window.location.href = redirectTo;
      return false;
    }
    return true;
  },

  requireRole(role, redirectTo = '../index.html') {
    if (!this.isLoggedIn()) {
      window.location.href = redirectTo;
      return false;
    }
    const user = this.getUser();
    if (user.role !== role) {
      alert('❌ Access denied. ' + role + ' only.');
      window.location.href = redirectTo;
      return false;
    }
    return true;
  }
};

// ============================================
// EVENTS
// ============================================
const Events = {
  async list() {
    if (USE_MOCK) {
      await mockDelay(500);
      const custom = JSON.parse(localStorage.getItem('custom_events') || '[]');
      return [...custom, ...MOCK.events];
    }
    return apiFetch('/events');
  },

  async get(id) {
    if (USE_MOCK) {
      await mockDelay(400);
      const event = MOCK.events.find(e => e.id == id);
      if (!event) throw new Error('Event not found');
      return event;
    }
    return apiFetch(`/events/${id}`);
  },

  async create(data) {
    if (USE_MOCK) {
      await mockDelay(800);
      const newEvent = { id: Date.now(), ...data, available_tickets: data.capacity, status: 'available' };
      const custom = JSON.parse(localStorage.getItem('custom_events') || '[]');
      custom.push(newEvent);
      localStorage.setItem('custom_events', JSON.stringify(custom));
      return newEvent;
    }
    return apiFetch('/events', { method: 'POST', body: JSON.stringify(data) });
  },

  async update(id, data) {
    if (USE_MOCK) {
      await mockDelay(600);
      return { id, ...data };
    }
    return apiFetch(`/events/${id}`, { method: 'PUT', body: JSON.stringify(data) });
  },

  async delete(id) {
    if (USE_MOCK) {
      await mockDelay(400);
      return { message: 'Deleted' };
    }
    return apiFetch(`/events/${id}`, { method: 'DELETE' });
  }
};

// ============================================
// VENUES
// ============================================
const Venues = {
  async list() {
    if (USE_MOCK) {
      await mockDelay(400);
      return MOCK.venues;
    }
    return apiFetch('/venues');
  },

  async create(data) {
    if (USE_MOCK) {
      await mockDelay(600);
      const newVenue = { id: Date.now(), ...data };
      MOCK.venues.push(newVenue);
      return newVenue;
    }
    return apiFetch('/venues', { method: 'POST', body: JSON.stringify(data) });
  },

  async update(id, data) {
    if (USE_MOCK) {
      await mockDelay(600);
      return { id, ...data };
    }
    return apiFetch(`/venues/${id}`, { method: 'PUT', body: JSON.stringify(data) });
  }
};

// ============================================
// USERS
// ============================================
const Users = {
  async list() {
    if (USE_MOCK) {
      await mockDelay(400);
      return MOCK.users;
    }
    return apiFetch('/users');
  },

  async create(data) {
    if (USE_MOCK) {
      await mockDelay(600);
      const newUser = { id: Date.now(), ...data, joined: new Date().toISOString().split('T')[0] };
      MOCK.users.push(newUser);
      return newUser;
    }
    return apiFetch('/users', { method: 'POST', body: JSON.stringify(data) });
  },

  async update(id, data) {
    if (USE_MOCK) {
      await mockDelay(600);
      return { id, ...data };
    }
    return apiFetch(`/users/${id}`, { method: 'PUT', body: JSON.stringify(data) });
  },

  async delete(id) {
    if (USE_MOCK) {
      await mockDelay(400);
      return { message: 'Deleted' };
    }
    return apiFetch(`/users/${id}`, { method: 'DELETE' });
  }
};

// ============================================
// BOOKINGS
// ============================================
const Bookings = {
  async listMy() {
    if (USE_MOCK) {
      await mockDelay(500);
      return MOCK.bookings.filter(b => b.customer_email === 'test@example.com');
    }
    return apiFetch('/bookings/my');
  },

  async listAll() {
    if (USE_MOCK) {
      await mockDelay(500);
      return MOCK.bookings;
    }
    return apiFetch('/bookings');
  },

  async create(data) {
    if (USE_MOCK) {
      await mockDelay(1000);
      return { id: Date.now(), ...data, status: 'confirmed' };
    }
    return apiFetch('/bookings', { method: 'POST', body: JSON.stringify(data) });
  },

  async cancel(id) {
    if (USE_MOCK) {
      await mockDelay(600);
      return { message: 'Cancelled' };
    }
    return apiFetch(`/bookings/${id}`, { method: 'DELETE' });
  },

  async updateStatus(id, status) {
    if (USE_MOCK) {
      await mockDelay(600);
      return { id, status };
    }
    return apiFetch(`/bookings/${id}/status`, { method: 'PUT', body: JSON.stringify({ status }) });
  }
};

// ============================================
// DASHBOARD STATS
// ============================================
const Stats = {
  async admin() {
    if (USE_MOCK) {
      await mockDelay(400);
      const custom = JSON.parse(localStorage.getItem('custom_events') || '[]');
      return { users: MOCK.users.length, events: MOCK.events.length + custom.length, venues: MOCK.venues.length, bookings: MOCK.bookings.length };
    }
    return apiFetch('/admin/stats');
  },

  async organiser() {
    if (USE_MOCK) {
      await mockDelay(400);
      return { events: 5, bookings: 87, tickets: 234, revenue: 35100 };
    }
    return apiFetch('/organiser/stats');
  }
};