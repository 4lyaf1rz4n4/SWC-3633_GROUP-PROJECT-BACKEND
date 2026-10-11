
@extends('layouts.organiser')

@section('title', 'My Profile')
@section('breadcrumb', 'My Profile')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">ACCOUNT SETTINGS</div>
        <h1>My Profile</h1>
        <p class="subtitle">Manage your organiser account information.</p>
    </div>
</div>

<div class="profile-grid">
    <section class="panel">
        <div class="profile-header">
            <div class="profile-avatar" id="profileAvatar">O</div>
            <div>
                <h2 id="profileHeading">Organiser Name</h2>
                <p class="subtitle">Organiser / Staff</p>
            </div>
        </div>

        <form id="profileForm">
            <div class="form-grid">
                <div class="form-group">
                    <label for="profileName">Full Name</label>
                    <input class="field" id="profileName" name="name" required maxlength="100" value="Organiser Name">
                </div>
                <div class="form-group">
                    <label for="profileEmail">Email Address</label>
                    <input class="field" id="profileEmail" name="email" type="email" required maxlength="150" value="organiser@example.com">
                </div>
                <div class="form-group">
                    <label for="profilePhone">Phone Number</label>
                    <input class="field" id="profilePhone" name="phone" type="tel" maxlength="25" placeholder="Enter phone number">
                </div>
                <div class="form-group">
                    <label for="profileDepartment">Department</label>
                    <input class="field" id="profileDepartment" name="department" maxlength="100" value="Event Operations">
                </div>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-light" id="resetProfile">Reset</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Save Changes</button>
            </div>
        </form>
    </section>

    <aside class="panel">
        <h2>Account Information</h2>
        <p class="subtitle">Your current workspace details.</p>

        <div class="info-row">
            <span>Account Role</span>
            <strong>Organiser / Staff</strong>
        </div>
        <div class="info-row">
            <span>Account Status</span>
            <strong style="color:var(--green)">Active (Demo)</strong>
        </div>
        <div class="info-row">
            <span>Workspace</span>
            <strong>AEvent Management</strong>
        </div>

        <button type="button" class="btn btn-light" id="profileSignOut" style="width:100%;margin-top:20px">
            <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
        </button>
    </aside>
</div>
@endsection
