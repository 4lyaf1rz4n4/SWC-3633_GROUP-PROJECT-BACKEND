
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | AEvent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-user-management.css') }}">

    <style>
        .user-name {
            display:flex; align-items:center; gap:12px; min-width:190px;
        }
        .user-avatar {
            width:40px; height:40px; flex-shrink:0; display:grid;
            place-items:center; border-radius:12px;
            background:var(--light-blue); color:var(--navy);
            font-size:13px; font-weight:700;
        }
        .user-name div { display:flex; flex-direction:column; gap:4px; }
        .user-name strong { color:var(--navy); font-size:12px; }
        .user-name small { color:var(--muted); font-size:11px; }
        .role-badge {
            display:inline-block; padding:6px 10px; border-radius:20px;
            background:var(--pale-blue); color:var(--navy);
            font-size:11px; font-weight:600; white-space:nowrap;
        }
        .form-field input:focus,
        .form-field select:focus {
            outline:2px solid var(--light-blue);
            border-color:#486581;
        }
        .form-container { margin:20px 0; }
        .form-field input, .form-field select {
            width:100%; box-sizing:border-box;
        }
        .alert-message {
            padding:13px 16px; margin:16px 0; border-radius:10px;
            font-size:14px;
        }
        .alert-success { background:#E4F6EC; color:#20744A; }
        .alert-error { background:#FCE8E8; color:#A33A3A; }
        .field-errors { color:#A33A3A; font-size:12px; margin-top:5px; }
        .empty-state { padding:24px; text-align:center; }
        [hidden] { display:none !important; }

        /* ADDED: LOGOUT BUTTON */
        .sidebar-logout-form {
            margin-top:14px;
            width:100%;
        }

        .sidebar-logout-button {
            display:flex;
            align-items:center;
            justify-content:flex-start;
            gap:12px;
            width:100%;
            padding:12px 14px;
            border:1px solid var(--border);
            border-radius:10px;
            background:var(--white);
            color:#62768A;
            font-family:'DM Sans',sans-serif;
            font-size:13px;
            font-weight:600;
            transition:all 0.2s ease;
        }

        .sidebar-logout-button:hover {
            background:var(--pale-blue);
            border-color:var(--light-blue);
            color:var(--navy);
        }

        .sidebar-logout-icon {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:20px;
            font-size:17px;
        }

        @media(max-width:760px) {
            .sidebar-logout-button {
                justify-content:center;
                padding:11px 5px;
            }

            .sidebar-logout-label {
                display:none;
            }
        }

        @media(max-width:600px) {
            .table-wrapper { overflow-x:auto; }
        }
    </style>
</head>

<body>
<div class="app-layout">

    <aside class="sidebar">
        <a href="{{ url('/events') }}" class="brand">
            <span class="brand-icon">A</span>
            <span>AEvent</span>
        </a>

        <p class="nav-label">WORKSPACE</p>

        <nav class="navigation">
            <a href="{{ route('admin.events') }}" class="nav-link">
                <span>▣</span> Event Management
            </a>

            <a href="{{ route('admin.venues') }}" class="nav-link">
                <span>⌂</span> Venue Management
            </a>

            <a href="{{ route('admin.bookings') }}" class="nav-link">
                <span>▤</span> Booking Management
            </a>

            <a href="{{ route('users.index') }}" class="nav-link active">
                <span>♙</span> User Management
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="admin-avatar">A</div>

            <div class="admin-info">
                <strong>Administrator</strong>
                <span>AEvent Admin</span>
            </div>
        </div>

        {{-- ADDED: LOGOUT FORM --}}
        <form action="{{ route('logout') }}"
              method="POST"
              class="sidebar-logout-form"
              onsubmit="return confirm('Are you sure you want to log out?');">

            @csrf

            <button type="submit" class="sidebar-logout-button">
                <span class="sidebar-logout-icon">↪</span>
                <span class="sidebar-logout-label">Logout</span>
            </button>
        </form>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="breadcrumb">Workspace / Management</p>
                <h1>User Management</h1>
            </div>

            <div class="topbar-right">
                <span class="status-dot"></span>
                <span class="admin-label">Administrator</span>
            </div>
        </header>

        <section class="welcome-section">
            <div class="welcome-content">
                <p class="eyebrow">AEVENT MANAGEMENT</p>
                <h2>Manage users, <span>your way.</span></h2>
                <p class="welcome-description">
                    Manage user accounts and access roles from one central workspace.
                </p>
            </div>

            <div class="welcome-decoration">
                <span>♙</span>
            </div>
        </section>

        {{-- SUCCESS / ERROR MESSAGES --}}
        @if(session('success'))
            <div class="alert-message alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-message alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-message alert-error">
                <strong>Please correct the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- STATISTICS FROM DATABASE --}}
        <section class="stats-grid">

            <article class="stat-card">
                <div class="stat-top">
                    <span>Total Users</span>
                    <span class="stat-icon">♙</span>
                </div>
                <h3 id="totalUsers">{{ $users->count() }}</h3>
                <p>Registered user accounts</p>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Administrators</span>
                    <span class="stat-icon">✓</span>
                </div>
                <h3>{{ $users->where('role', 'administrator')->count() }}</h3>
                <p>Accounts with administrator access</p>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Organisers</span>
                    <span class="stat-icon">◷</span>
                </div>
                <h3>{{ $users->where('role', 'organiser')->count() }}</h3>
                <p>Accounts with organiser access</p>
            </article>

        </section>

        <section class="management-panel">

            <div class="panel-heading">
                <div>
                    <p class="eyebrow">USER DIRECTORY</p>
                    <h2>Manage your users</h2>
                    <p>View, add, update and delete registered accounts.</p>
                </div>
            </div>

            <div class="toolbar">

                <label class="search-box">
                    <span>⌕</span>
                    <input type="search"
                           id="searchInput"
                           placeholder="Search name or email..."
                           aria-label="Search users">
                </label>

                <select id="roleFilter" aria-label="Filter by role">
                    <option value="all">All roles</option>
                    <option value="administrator">Administrator</option>
                    <option value="organiser">Organiser</option>
                    <option value="customer">Customer</option>
                </select>

                <button type="button"
                        class="secondary-button"
                        id="resetButton">
                    Reset
                </button>

                <button type="button"
                        class="primary-button"
                        id="addUserButton">
                    <span>＋</span> Add User
                </button>

            </div>

            {{-- ADD / EDIT FORM --}}
            <section class="form-container" id="formContainer" hidden>

                <div class="form-heading">
                    <div>
                        <p class="eyebrow">USER DETAILS</p>
                        <h3 id="formTitle">Add New User</h3>
                    </div>

                    <button type="button"
                            class="close-button"
                            id="closeFormButton"
                            aria-label="Close form">×</button>
                </div>

                <form id="userForm"
                      action="{{ route('users.store') }}"
                      method="POST">

                    @csrf

                    <input type="hidden" id="userId" value="">

                    <div class="form-grid">

                        <div class="form-field">
                            <label for="userName">Full Name *</label>
                            <input type="text"
                                   id="userName"
                                   name="name"
                                   maxlength="255"
                                   required>
                        </div>

                        <div class="form-field">
                            <label for="userEmail">Email Address *</label>
                            <input type="email"
                                   id="userEmail"
                                   name="email"
                                   maxlength="255"
                                   required>
                        </div>

                        <div class="form-field">
                            <label for="userRole">User Role *</label>
                            <select id="userRole" name="role" required>
                                <option value="administrator">Administrator</option>
                                <option value="organiser">Organiser</option>
                                <option value="customer">Customer</option>
                            </select>
                        </div>

                        <div class="form-field" id="passwordField">
                            <label for="userPassword">Password *</label>
                            <input type="password"
                                   id="userPassword"
                                   name="password"
                                   minlength="8"
                                   autocomplete="new-password"
                                   required>
                            <small id="passwordHelp">
                                Minimum 8 characters.
                            </small>
                        </div>

                    </div>

                    <div class="form-actions">
                        <button type="button"
                                class="secondary-button"
                                id="cancelFormButton">
                            Cancel
                        </button>

                        <button type="submit"
                                class="primary-button"
                                id="saveUserButton">
                            Save User
                        </button>
                    </div>

                </form>
            </section>

            <div class="table-heading">
                <div>
                    <h3>All Users</h3>
                    <p>Review account details, roles and available actions.</p>
                </div>

                <span class="record-label" id="recordCount">
                    {{ $users->count() }} records
                </span>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>USER</th>
                            <th>EMAIL ADDRESS</th>
                            <th>ROLE</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody id="userTableBody">
                    @forelse($users as $user)
                        <tr data-id="{{ $user->id }}"
                            data-name="{{ $user->name }}"
                            data-email="{{ $user->email }}"
                            data-role="{{ strtolower($user->role ?? '') }}">

                            <td>
                                <div class="user-name">
                                    <span class="user-avatar">
                                        {{ collect(explode(' ', trim($user->name)))
                                            ->filter()
                                            ->take(2)
                                            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                            ->implode('') }}
                                    </span>

                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                        <small>User ID: {{ $user->id }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="role-badge">
                                    {{ ucfirst($user->role ?? 'unassigned') }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <button type="button"
                                            class="action-button view-action"
                                            data-action="view"
                                            data-id="{{ $user->id }}">
                                        View
                                    </button>

                                    <button type="button"
                                            class="action-button edit-action"
                                            data-action="edit"
                                            data-id="{{ $user->id }}">
                                        Edit
                                    </button>

                                    <form action="{{ url('/users/'.$user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this user permanently?');"
                                          style="display:inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-button delete-action">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="noUsersRow">
                            <td colspan="4">No users found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

                <div class="empty-state" id="emptyState" hidden>
                    <div class="empty-icon">♙</div>
                    <strong>No users found</strong>
                    <p>Try another search or reset the filters.</p>
                </div>

            </div>

            <div class="panel-footer">
                <span>
                    Showing <strong id="visibleCount">{{ $users->count() }}</strong> users
                </span>
                <span>AEvent User Directory</span>
            </div>

        </section>

        <footer class="page-footer">
            <span>© 2026 AEvent. All rights reserved.</span>
            <span>User Management Workspace</span>
        </footer>

    </main>
</div>

{{-- VIEW USER MODAL --}}
<div class="modal-overlay" id="viewModal" hidden>
    <div class="modal-card"
         role="dialog"
         aria-modal="true"
         aria-labelledby="viewModalTitle">

        <div class="modal-heading">
            <div>
                <p class="eyebrow">USER INFORMATION</p>
                <h2 id="viewModalTitle">User Details</h2>
            </div>

            <button type="button"
                    class="close-button"
                    id="closeModalButton"
                    aria-label="Close">×</button>
        </div>

        <div id="viewContent"></div>

        <div class="modal-actions">
            <button type="button"
                    class="secondary-button"
                    id="modalCloseButton">
                Close
            </button>

            <button type="button"
                    class="primary-button"
                    id="modalEditButton">
                Edit User
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
const tableBody = document.getElementById('userTableBody');
let rows = Array.from(tableBody.querySelectorAll('tr[data-id]'));

    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const resetButton = document.getElementById('resetButton');

    const formContainer = document.getElementById('formContainer');
    const userForm = document.getElementById('userForm');
    const userIdInput = document.getElementById('userId');
    const userNameInput = document.getElementById('userName');
    const userEmailInput = document.getElementById('userEmail');
    const userRoleInput = document.getElementById('userRole');
    const userPasswordInput = document.getElementById('userPassword');
    const passwordHelp = document.getElementById('passwordHelp');

    const viewModal = document.getElementById('viewModal');
    const viewContent = document.getElementById('viewContent');

    let currentViewId = null;

function getUserRow(id) {
    return rows.find(row => row.dataset.id === String(id));
}

async function loadUsers() {
    try {
        const response = await fetch('/api/users?per_page=100', {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Failed to load users.');
        }

        const users = result.data.data;

        tableBody.replaceChildren();

        users.forEach(user => {
            const row = document.createElement('tr');

            row.dataset.id = user.id;
            row.dataset.name = user.name;
            row.dataset.email = user.email;
            row.dataset.role = (user.role || '').toLowerCase();

            const initials = user.name.trim()
                .split(/\s+/)
                .slice(0, 2)
                .map(part => part.charAt(0).toUpperCase())
                .join('');

            const nameCell = document.createElement('td');
            const wrapper = document.createElement('div');
            wrapper.className = 'user-name';

            const avatar = document.createElement('span');
            avatar.className = 'user-avatar';
            avatar.textContent = initials;

            const details = document.createElement('div');

            const name = document.createElement('strong');
            name.textContent = user.name;

            const idLabel = document.createElement('small');
            idLabel.textContent = `User ID: ${user.id}`;

            details.append(name, idLabel);
            wrapper.append(avatar, details);
            nameCell.appendChild(wrapper);

            const emailCell = document.createElement('td');
            emailCell.textContent = user.email;

            const roleCell = document.createElement('td');
            const badge = document.createElement('span');
            badge.className = 'role-badge';
            badge.textContent = user.role || 'unassigned';
            roleCell.appendChild(badge);

            const actionsCell = document.createElement('td');
            const actions = document.createElement('div');
            actions.className = 'action-buttons';

            [
                ['View', 'view', 'view-action'],
                ['Edit', 'edit', 'edit-action']
            ].forEach(([label, action, className]) => {
                const button = document.createElement('button');

                button.type = 'button';
                button.className = `action-button ${className}`;
                button.dataset.action = action;
                button.dataset.id = user.id;
                button.textContent = label;

                actions.appendChild(button);
            });

            const deleteButton = document.createElement('button');

            deleteButton.type = 'button';
            deleteButton.className = 'action-button delete-action';
            deleteButton.dataset.id = user.id;
            deleteButton.textContent = 'Delete';

            actions.appendChild(deleteButton);

            actionsCell.appendChild(actions);
            row.append(nameCell, emailCell, roleCell, actionsCell);

            tableBody.appendChild(row);
        });

        rows = Array.from(
            tableBody.querySelectorAll('tr[data-id]')
        );

        document.getElementById('totalUsers').textContent =
            result.data.total;

        filterUsers();

    } catch (error) {
        console.error('Failed to load users:', error);

        alert(
            error.message ||
            'Unable to load users from the API.'
        );
    }
}

async function deleteUser(id) {
    if (!confirm('Delete this user permanently?')) {
        return;
    }

    try {
        const response = await fetch(
            `/api/users/${encodeURIComponent(id)}`,
            {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token())
                }
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Unable to delete user.'
            );
        }

        await loadUsers();

        alert(result.message || 'User deleted successfully.');

    } catch (error) {
        console.error('Delete user error:', error);
        alert(error.message || 'Unable to delete user.');
    }
}

  
    function getUserData(row) {
        return {
            id: row.dataset.id,
            name: row.dataset.name,
            email: row.dataset.email,
            role: row.dataset.role
        };
    }

    function filterUsers() {
        const keyword = searchInput.value.trim().toLowerCase();
        const selectedRole = roleFilter.value;
        let visible = 0;

        rows.forEach(row => {
            const user = getUserData(row);

            const matchesKeyword =
                user.name.toLowerCase().includes(keyword) ||
                user.email.toLowerCase().includes(keyword);

            const matchesRole =
                selectedRole === 'all' || user.role === selectedRole;

            const show = matchesKeyword && matchesRole;
            row.hidden = !show;

            if (show) visible++;
        });

        document.getElementById('recordCount').textContent =
            `${visible} ${visible === 1 ? 'record' : 'records'}`;

        document.getElementById('visibleCount').textContent = visible;
        document.getElementById('emptyState').hidden = visible !== 0;
    }

    function openAddForm() {
        userForm.reset();
        userIdInput.value = '';
        userForm.action = @json(route('users.store'));

        const methodInput = userForm.querySelector('input[name="_method"]');
        if (methodInput) methodInput.remove();

        userPasswordInput.required = true;
        userPasswordInput.disabled = false;
        passwordHelp.textContent = 'Minimum 8 characters.';

        document.getElementById('formTitle').textContent = 'Add New User';
        document.getElementById('saveUserButton').textContent = 'Save User';

        formContainer.hidden = false;
        formContainer.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

        userNameInput.focus();
    }

    function openEditForm(id) {
        const row = getUserRow(id);
        if (!row) return;

        const user = getUserData(row);
        userForm.reset();

        userIdInput.value = user.id;
        userNameInput.value = user.name;
        userEmailInput.value = user.email;
        userRoleInput.value = user.role;
        userPasswordInput.value = '';
        userPasswordInput.disabled = false;
        userPasswordInput.required = false;

        userForm.action = `/users/${encodeURIComponent(user.id)}`;

        let methodInput = userForm.querySelector('input[name="_method"]');

        if (!methodInput) {
            methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            userForm.appendChild(methodInput);
        }

        methodInput.value = 'PUT';

        passwordHelp.textContent =
            'Leave blank to keep the current password.';

        document.getElementById('formTitle').textContent = 'Edit User';
        document.getElementById('saveUserButton').textContent = 'Update User';

        closeViewModal();

        formContainer.hidden = false;
        formContainer.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

        userNameInput.focus();
    }

    function closeForm() {
        formContainer.hidden = true;
        userForm.reset();
        userIdInput.value = '';
        userPasswordInput.disabled = false;
    }

    function openViewModal(id) {
        const row = getUserRow(id);
        if (!row) return;

        const user = getUserData(row);
        currentViewId = user.id;

        viewContent.replaceChildren();

        [
            ['User ID', user.id],
            ['Full Name', user.name],
            ['Email Address', user.email],
            ['Role', user.role]
        ].forEach(([label, value]) => {
            const item = document.createElement('div');
            item.className = 'view-row';

            const labelElement = document.createElement('span');
            labelElement.textContent = label;

            const valueElement = document.createElement('strong');
            valueElement.textContent = value || 'Not assigned';

            item.append(labelElement, valueElement);
            viewContent.appendChild(item);
        });

        viewModal.hidden = false;
    }

    function closeViewModal() {
        viewModal.hidden = true;
        currentViewId = null;
    }

    document.getElementById('addUserButton')
        .addEventListener('click', openAddForm);

    document.getElementById('closeFormButton')
        .addEventListener('click', closeForm);

    document.getElementById('cancelFormButton')
        .addEventListener('click', closeForm);

    searchInput.addEventListener('input', filterUsers);
    roleFilter.addEventListener('change', filterUsers);

    resetButton.addEventListener('click', () => {
        searchInput.value = '';
        roleFilter.value = 'all';
        loadUsers();
    });

    tableBody.addEventListener('click', event => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const id = button.dataset.id;

        if (button.dataset.action === 'view') openViewModal(id);
        if (button.dataset.action === 'edit') openEditForm(id);
    });



tableBody.addEventListener('click', event => {
    const button = event.target.closest('.delete-action');

    if (!button) return;

    const id = button.dataset.id;

    if (id) {
        deleteUser(id);
    }
});

    document.getElementById('closeModalButton')
        .addEventListener('click', closeViewModal);

    document.getElementById('modalCloseButton')
        .addEventListener('click', closeViewModal);

    document.getElementById('modalEditButton')
        .addEventListener('click', () => {
            if (currentViewId !== null) {
                openEditForm(currentViewId);
            }
        });

    viewModal.addEventListener('click', event => {
        if (event.target === viewModal) closeViewModal();
    });

 
userForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    const isEditing = Boolean(userIdInput.value);

    const payload = {
        name: userNameInput.value.trim(),
        email: userEmailInput.value.trim(),
        role: userRoleInput.value
    };

    if (userPasswordInput.value) {
        payload.password = userPasswordInput.value;
    }

    if (!isEditing && !payload.password) {
        alert('Password is required for a new user.');
        return;
    }

    const saveButton = document.getElementById('saveUserButton');
    saveButton.disabled = true;
    saveButton.textContent = isEditing ? 'Updating...' : 'Saving...';

    try {
        const url = isEditing
            ? `/api/users/${encodeURIComponent(userIdInput.value)}`
            : '/api/users';

        const response = await fetch(url, {
            method: isEditing ? 'PUT' : 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token())
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (!response.ok) {
            if (response.status === 422 && result.errors) {
                const messages = Object.values(result.errors).flat();
                throw new Error(messages.join('\n'));
            }

            throw new Error(result.message || 'Unable to save user.');
        }

        closeForm();
        await loadUsers();

        alert(result.message || 'User saved successfully.');

    } catch (error) {
        alert(error.message || 'An unexpected error occurred.');
    } finally {
        saveButton.disabled = false;
        saveButton.textContent = isEditing ? 'Update User' : 'Save User';
    }
});


    loadUsers();
});
</script>

</body>
</html>
