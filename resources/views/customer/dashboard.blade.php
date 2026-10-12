<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Customer Workspace | AEvent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102A43;
            --deep-navy: #071A2B;
            --light-blue: #D9EAF7;
            --pale-blue: #EEF5FA;
            --white: #FFFFFF;
            --text: #243B53;
            --muted: #8293A5;
            --border: #E5ECF2;
            --background: #F7F9FC;
            --green: #267653;
            --red: #B42332;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        button, input, select { font: inherit; }
        button, a { -webkit-tap-highlight-color: transparent; }
        button { cursor: pointer; }
        a { color: inherit; text-decoration: none; }
        [hidden] { display: none !important; }
        .customer-layout { 
    display: flex;
    align-items: stretch;
    min-height: 100vh;
 }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            position: relative;
            inset: 0 auto 0 0;
            z-index: 20;
            display: flex;
            flex-direction: column;
            padding: 30px 20px 20px;
            background: var(--white);
            border-right: 1px solid var(--border);
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            color: var(--navy);
            font-size: 23px;
            font-weight: 700;
            letter-spacing: -0.8px;
        }

        .brand-icon {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            color: white;
            background: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
        }

        .nav-label {
            margin: 43px 10px 15px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .navigation { display: grid; gap: 7px; }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 10px;
            color: #64788B;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-link > span {
            width: 22px;
            text-align: center;
            font-size: 20px;
        }

        .nav-link:hover {
            background: var(--pale-blue);
            color: var(--navy);
        }

        .nav-link.active {
            background: var(--navy);
            color: white;
        }

        .sidebar-spacer { flex: 1; min-height: 35px; }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 15px 5px;
            border-top: 1px solid var(--border);
        }

        .avatar {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 39px;
            height: 39px;
            border-radius: 50%;
            color: var(--navy);
            background: var(--light-blue);
            font-weight: 700;
        }

        .profile-info { min-width: 0; }
        .profile-info strong, .profile-info span { display: block; }
        .profile-info strong { font-size: 12px; }

        .profile-info span {
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .logout-form { width: 100%; }

        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            text-align: left;
            transition: .2s;
        }

        .logout-button:hover {
            background: var(--navy);
            color: white;
        }

        /* MAIN CONTENT */
       .main-content {
    flex: 1;
    min-width: 0;
    min-height: 100vh;
    padding: 35px 42px 25px;
}

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--border);
        }

        .topbar > div:first-child { min-width: 0; }

        .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin: 0 0 9px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
        }

        .breadcrumb .breadcrumb-current {
            color: var(--navy);
            font-weight: 700;
        }

        .topbar h1 {
            margin: 0;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 600;
            line-height: 1.3;
        }

        .customer-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            gap: 9px;
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 30px;
            background: var(--white);
            color: var(--navy);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #2C9466;
        }

        .page-section { max-width: 1350px; margin: 0 auto; }

        .eyebrow {
            margin: 0 0 12px;
            color: #65829D;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        /* WELCOME */
        .welcome-section {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 300px;
            overflow: hidden;
            padding: 43px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(120deg, #102A43, #1B4566);
        }

        .welcome-content { position: relative; z-index: 2; max-width: 540px; }
        .welcome-section .eyebrow { color: #B9D7EB; }

        .welcome-section h2 {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 47px);
            line-height: 1.15;
            font-weight: 500;
        }

        .welcome-section h2 span { color: #A9D4F0; }

        .welcome-description {
            max-width: 440px;
            margin: 17px 0 24px;
            color: #D6E4EF;
            font-size: 13px;
            line-height: 1.9;
        }

        .welcome-decoration {
            position: absolute;
            top: 50%;
            right: 8%;
            transform: translateY(-50%);
            display: grid;
            place-items: center;
            width: 220px;
            height: 220px;
            border: 1px solid #FFFFFF25;
            border-radius: 50%;
        }

        .welcome-decoration::before,
        .welcome-decoration::after {
            position: absolute;
            content: "";
            border: 1px solid #FFFFFF25;
            border-radius: 50%;
        }

        .welcome-decoration::before { inset: 18px; }
        .welcome-decoration::after { inset: 38px; }

        .welcome-decoration span {
            color: #FFFFFF25;
            font-family: 'Playfair Display', serif;
            font-size: 130px;
        }

        /* BUTTONS */
        .primary-button,
        .secondary-button,
        .small-button,
        .text-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .primary-button {
            padding: 13px 19px;
            border: 1px solid var(--navy);
            background: var(--navy);
            color: white;
        }

        .primary-button:hover {
            background: var(--deep-navy);
            transform: translateY(-1px);
        }

        .welcome-section .primary-button {
            border-color: white;
            background: white;
            color: var(--navy);
        }

        .welcome-section .primary-button:hover { background: var(--light-blue); }

        .secondary-button {
            padding: 12px 16px;
            border: 1px solid var(--border);
            background: white;
            color: var(--navy);
        }

        .secondary-button:hover { background: var(--pale-blue); }

        .small-button {
            padding: 9px 12px;
            border: 1px solid var(--border);
            background: white;
            color: var(--navy);
        }

        .small-button:hover {
            border-color: var(--navy);
            background: var(--pale-blue);
        }

        .text-button {
            padding: 8px 0;
            border: 0;
            background: transparent;
            color: var(--navy);
        }

        .text-button:hover { color: #4B789E; }

        /* STATS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin: 25px 0 42px;
        }

        .stat-card {
            padding: 23px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            color: #62788C;
            font-size: 12px;
            font-weight: 600;
        }

        .stat-icon {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--pale-blue);
            color: var(--navy);
            font-size: 19px;
        }

        .stat-card h3 {
            margin: 18px 0 6px;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 600;
        }

        .stat-card p { margin: 0; color: var(--muted); font-size: 11px; }

        /* SECTION HEADINGS */
        .section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
            margin: 35px 0 20px;
        }

        .section-heading h2,
        .page-intro h2 {
            margin: 0;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 600;
        }

        .section-heading p:not(.eyebrow),
        .page-intro > p:last-child {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .page-intro { margin-bottom: 27px; }

        /* TOOLBAR */
        .toolbar { display: flex; gap: 13px; margin-bottom: 18px; }

        .search-box {
            display: flex;
            flex: 1;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 0 15px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
        }

        .search-box > span { color: var(--muted); font-size: 20px; }

        .search-box input {
            width: 100%;
            min-width: 0;
            padding: 14px 0;
            outline: none;
            border: 0;
            background: transparent;
            color: var(--text);
            font-size: 12px;
        }

        .toolbar select {
            max-width: 210px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            outline-color: var(--navy);
            background: white;
            color: var(--text);
            font-size: 12px;
        }

        .category-list {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 24px;
        }

        .category-button {
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 25px;
            background: white;
            color: #64788B;
            font-size: 11px;
            font-weight: 600;
        }

        .category-button:hover { border-color: var(--navy); }

        .category-button.active {
            border-color: var(--navy);
            background: var(--navy);
            color: white;
        }

        /* EVENT CARDS */
        .event-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 19px;
        }

        .event-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: white;
            transition: transform .2s, box-shadow .2s;
        }

        .event-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px #102A430D;
        }

        .event-art {
            position: relative;
            display: flex;
            align-items: flex-end;
            min-height: 145px;
            overflow: hidden;
            padding: 17px;
            background: linear-gradient(135deg, #D9EAF7, #AFCDE3);
        }

        .event-art::after {
            position: absolute;
            top: -30px;
            right: -25px;
            width: 145px;
            height: 145px;
            border: 1px solid #FFFFFF80;
            border-radius: 50%;
            content: "";
        }

        .event-art.music { background: linear-gradient(135deg, #102A43, #577E9D); }
        .event-art.tech { background: linear-gradient(135deg, #D9EAF7, #94BBD8); }
        .event-art.business { background: linear-gradient(135deg, #D8DFE9, #A7B9CF); }
        .event-art.arts { background: linear-gradient(135deg, #C9DDEB, #809FB8); }
        .event-art.life { background: linear-gradient(135deg, #D9E8E6, #A2C3C0); }

        .art-label {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 2;
            padding: 6px 9px;
            border-radius: 20px;
            background: #FFFFFFE8;
            color: var(--navy);
            font-size: 10px;
            font-weight: 700;
        }

        .save-button {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 3;
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 50%;
            background: white;
            color: var(--navy);
            font-size: 20px;
        }

        .save-button.saved { color: var(--red); }

        .art-letter {
            position: absolute;
            right: 20px;
            bottom: -27px;
            color: #FFFFFF75;
            font-family: 'Playfair Display', serif;
            font-size: 125px;
            line-height: 1;
        }

        .event-card-content { padding: 19px; }

        .event-date {
            margin: 0 0 9px;
            color: #6285A2;
            font-size: 10px;
            font-weight: 700;
        }

        .event-card h3,
        .venue-card h3 {
            margin: 0;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 600;
            line-height: 1.4;
        }

        .event-location {
            margin: 10px 0 17px;
            color: var(--muted);
            font-size: 11px;
        }

        .event-card-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
        }

        .event-card-bottom strong { color: var(--navy); font-size: 13px; }

        /* VENUES */
        .venue-card {
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: white;
        }

        .venue-icon {
            display: grid;
            place-items: center;
            width: 45px;
            height: 45px;
            margin-bottom: 23px;
            border-radius: 12px;
            background: var(--pale-blue);
            color: var(--navy);
            font-size: 22px;
        }

        .venue-description {
            margin: 0 0 19px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* BOOKINGS */
        .booking-list { display: grid; gap: 13px; }

        .booking-card {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
        }

        .booking-date {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 57px;
            height: 65px;
            border-radius: 10px;
            background: var(--pale-blue);
            color: var(--navy);
        }

        .booking-date strong {
            align-self: end;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
        }

        .booking-date span { align-self: start; font-size: 10px; font-weight: 700; }

        .booking-info { flex: 1; min-width: 0; }

        .booking-info h3 {
            margin: 0 0 7px;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 18px;
        }

        .booking-info p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .booking-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }

        .booking-status {
            padding: 7px 10px;
            border-radius: 20px;
            background: #E4F5EC;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
        }

        .booking-status.pending { background: #FFF4D6; color: #8A5A00; }
        .booking-status.cancelled { background: #FCE9EB; color: var(--red); }

        .cancel-button { color: var(--red); }

        .cancel-button:hover {
            border-color: var(--red);
            background: #FFF4F4;
        }

        /* EMPTY STATE */
        .empty-state {
            padding: 48px 20px;
            border: 1px dashed #CCD8E2;
            border-radius: 15px;
            background: white;
            text-align: center;
        }

        .empty-icon { margin-bottom: 13px; color: #6D8CA6; font-size: 35px; }

        .empty-state strong {
            display: block;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 21px;
        }

        .empty-state p {
            margin: 10px 0 19px;
            color: var(--muted);
            font-size: 12px;
        }

        .page-footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 10px;
        }
 
.payment-button {
    background: var(--navy);
    border-color: var(--navy);
    color: white;
}

.payment-button:hover {
    background: var(--deep-navy);
    border-color: var(--deep-navy);
    color: white;
}

.receipt-button {
    background: var(--pale-blue);
    border-color: #D9EAF7;
    color: var(--navy);
}

.receipt-button:hover {
    background: var(--light-blue);
    border-color: var(--navy);
}


        /* FLASH MESSAGES */
        .flash-message {
            margin-bottom: 20px;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
        }

        .flash-success {
            border: 1px solid #B7E4CC;
            background: #EAF7EF;
            color: #267653;
        }

        .flash-error {
            border: 1px solid #F1C1C5;
            background: #FFF1F2;
            color: #B42332;
        }

        /* EVENT MODAL */
        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: grid;
            place-items: center;
            overflow-y: auto;
            padding: 20px;
            background: #071A2B99;
        }

        .modal-card {
            width: 100%;
            max-width: 560px;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
            padding: 28px;
            border-radius: 18px;
            background: white;
            box-shadow: 0 25px 80px #071A2B35;
        }

        .modal-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .modal-heading h2 {
            margin: 0;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 27px;
        }

        .close-button {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border: 1px solid var(--border);
            border-radius: 50%;
            background: white;
            color: var(--navy);
            font-size: 23px;
        }

        .modal-category {
            display: inline-block;
            margin-bottom: 12px;
            padding: 7px 10px;
            border-radius: 20px;
            background: var(--pale-blue);
            color: var(--navy);
            font-size: 10px;
            font-weight: 700;
        }

        .modal-description {
            margin: 0 0 20px;
            color: #65798B;
            font-size: 13px;
            line-height: 1.9;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-top: 1px solid var(--border);
            font-size: 12px;
        }

        .detail-row span { color: var(--muted); }

        .detail-row strong {
            color: var(--navy);
            text-align: right;
            overflow-wrap: anywhere;
        }

        .modal-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 23px;
        }

        /* RESPONSIVE */
        @media (max-width: 1150px) {
            .main-content {  margin-left: 0;
    padding: 25px 16px;
 }
            .event-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .welcome-decoration { right: -25px; opacity: .65; }
        }

        @media (max-width: 760px) {
            .sidebar {
                position: relative;
                width: 100%;
                padding: 15px;
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .brand { padding: 0 5px; }
            .nav-label { margin: 20px 5px 10px; }
            .navigation { display: flex; overflow-x: auto; padding-bottom: 5px; }

            .nav-link {
                flex-shrink: 0;
                padding: 10px;
                font-size: 11px;
            }

            .nav-link > span { width: auto; }
            .sidebar-spacer { display: none; }
            .profile { margin-top: 12px; padding-bottom: 8px; }
            .logout-form { width: auto; margin-left: auto; }
            .logout-button { width: auto; margin: 0; }
            .main-content { margin-left: 0; padding: 25px 16px; }
            .topbar h1 { font-size: 25px; }
            .customer-badge { padding: 8px; font-size: 10px; }
            .welcome-section { min-height: 300px; padding: 28px; }
            .welcome-decoration { right: -100px; opacity: .3; }
            .stats-grid { grid-template-columns: 1fr; gap: 12px; margin-bottom: 35px; }
            .stat-card { padding: 18px; }
            .stat-card h3 { margin-top: 10px; }
            .event-grid { grid-template-columns: 1fr; }
            .toolbar { flex-direction: column; }
            .toolbar select { max-width: none; }

            .booking-card {
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 12px;
                padding: 14px;
            }

            .booking-info { flex-basis: calc(100% - 75px); }
            .booking-actions {
                width: 100%;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: flex-end;
                align-items: center;
            }

            .booking-info h3 { font-size: 15px; }
            .page-footer { flex-direction: column; }
        }

/* ===== AEVENT BOOKING MODAL ===== */
.booking-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(7, 26, 43, 0.65);
    backdrop-filter: blur(5px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    z-index: 9999;
}

.booking-modal-overlay.active {
    display: flex;
}

.booking-modal {
    width: 100%;
    max-width: 460px;
    background: #FFFFFF;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 25px 70px rgba(7, 26, 43, 0.3);
    animation: bookingModalIn 0.25s ease;
}

@keyframes bookingModalIn {
    from {
        opacity: 0;
        transform: translateY(15px) scale(0.98);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.booking-modal-header {
    background: #102A43;
    color: #FFFFFF;
    padding: 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.booking-modal-header h2 {
    margin: 0 0 6px;
    font-size: 22px;
    font-weight: 700;
}

.booking-modal-header p {
    margin: 0;
    color: #D9EAF7;
    font-size: 13px;
}

.booking-modal-close {
    width: 36px;
    height: 36px;
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 10px;
    background: rgba(255,255,255,0.1);
    color: #FFFFFF;
    font-size: 22px;
    cursor: pointer;
    flex-shrink: 0;
}

.booking-modal-body {
    padding: 25px;
}

.booking-modal-label {
    display: block;
    color: #102A43;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 9px;
}

.booking-modal-event {
    background: #EEF5FA;
    border: 1px solid #D9EAF7;
    border-radius: 12px;
    padding: 14px;
    margin-bottom: 22px;
    color: #102A43;
    font-weight: 600;
}

.booking-modal-select {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #D9EAF7;
    border-radius: 12px;
    background: #FFFFFF;
    color: #102A43;
    font: inherit;
    outline: none;
    margin-bottom: 22px;
}

.booking-modal-select:focus {
    border-color: #102A43;
    box-shadow: 0 0 0 3px rgba(16, 42, 67, 0.1);
}

.booking-modal-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    background: #EEF5FA;
    padding: 17px;
    border-radius: 12px;
    margin-bottom: 22px;
}

.booking-modal-total span {
    color: #52677D;
    font-size: 13px;
}

.booking-modal-total strong {
    color: #102A43;
    font-size: 21px;
}

.booking-modal-actions {
    display: flex;
    gap: 10px;
}

.booking-modal-actions button {
    flex: 1;
    padding: 13px;
    border-radius: 11px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s ease;
}

.booking-confirm-btn {
    border: 1px solid #102A43;
    background: #102A43;
    color: #FFFFFF;
}

.booking-confirm-btn:hover {
    background: #071A2B;
}

.booking-confirm-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.booking-cancel-btn {
    border: 1px solid #D9EAF7;
    background: #FFFFFF;
    color: #102A43;
}

.booking-cancel-btn:hover {
    background: #EEF5FA;
}

@media (max-width: 480px) {
    .booking-modal-body {
        padding: 20px;
    }

    .booking-modal-header {
        padding: 20px;
    }

    .booking-modal-actions {
        flex-direction: column;
    }
}


    </style>
</head>

<body>
<div class="customer-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a href="{{ url('/customer') }}" class="brand">
            <span class="brand-icon">A</span>
            <span>AEvent</span>
        </a>

        <p class="nav-label">MENU</p>

        <nav class="navigation">
            <a href="{{ url('/customer') }}" class="nav-link" data-page="dashboard">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ url('/events') }}" class="nav-link" data-page="explore">
                <span>⌕</span> Explore Events
            </a>

            <a href="{{ url('/bookings') }}" class="nav-link" data-page="bookings">
                <span>▤</span> My Bookings
            </a>

            <a href="{{ url('/venues') }}" class="nav-link" data-page="venues">
                <span>⌖</span> Venues
            </a>

            <a href="{{ url('/saved-events') }}" class="nav-link" data-page="saved">
                <span>♡</span> Saved Events
            </a>
        </nav>

        <div class="sidebar-spacer"></div>

        <div class="profile">
            <div class="avatar">A</div>
            <div class="profile-info">
                <strong>{{ auth()->user()->name ?? 'Customer' }}</strong>
                <span>Customer Account</span>
            </div>
        </div>

        <form class="logout-form"
              method="POST"
              action="{{ url('/logout') }}"
              onsubmit="return confirm('Are you sure you want to log out?')">
            @csrf

            <button type="submit" class="logout-button">
                <span>↪</span> Logout
            </button>
        </form>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar" id="topbar">
            <div>
                <p class="breadcrumb">
                    <span>Customer Workspace</span>
                    <span aria-hidden="true">/</span>
                    <span class="breadcrumb-current" id="pageBreadcrumb">Dashboard</span>
                </p>

                <h1 id="pageTitle">Dashboard</h1>
            </div>

            <div class="customer-badge">
                <span class="status-dot"></span>
                Customer
            </div>
        </header>

        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="flash-message flash-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        <!-- VALIDATION / ERROR MESSAGES -->
        @if ($errors->any())
            <div class="flash-message flash-error" role="alert">
                <strong>Please check your booking:</strong>

                <ul style="margin:8px 0 0;padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- DASHBOARD -->
        <section class="page-section" id="dashboard" hidden>
            <section class="welcome-section">
                <div class="welcome-content">
                    <p class="eyebrow">YOUR EVENT EXPERIENCE</p>

                    <h2>
                        Discover moments<br>
                        worth <span>remembering.</span>
                    </h2>

                    <p class="welcome-description">
                        Find exciting events, explore new experiences and
                        keep all your bookings in one place.
                    </p>

                    <button type="button" class="primary-button" data-go="explore">
                        Explore Events <span>→</span>
                    </button>
                </div>

                <div class="welcome-decoration">
                    <span>A</span>
                </div>
            </section>

            <section class="stats-grid">
                <article class="stat-card">
                    <div class="stat-top">
                        My Bookings <span class="stat-icon">▤</span>
                    </div>
                    <h3 id="bookingCount">0</h3>
                    <p>Your pending and confirmed bookings</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        Saved Events <span class="stat-icon">♡</span>
                    </div>
                    <h3 id="savedCount">0</h3>
                    <p>Events added to your favourites</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        Available Events <span class="stat-icon">✦</span>
                    </div>
                    <h3 id="eventCount">0</h3>
                    <p>Events available to explore</p>
                </article>
            </section>

            <div class="section-heading">
                <div>
                    <p class="eyebrow">HANDPICKED FOR YOU</p>
                    <h2>Featured Events</h2>
                    <p>Explore experiences you might enjoy.</p>
                </div>

                <button type="button" class="text-button" data-go="explore">
                    View all →
                </button>
            </div>

            <div class="event-grid" id="featuredEvents"></div>

            <div class="section-heading">
                <div>
                    <p class="eyebrow">YOUR ACTIVITY</p>
                    <h2>Upcoming Bookings</h2>
                    <p>Keep track of your selected events.</p>
                </div>

                <button type="button" class="text-button" data-go="bookings">
                    View bookings →
                </button>
            </div>

            <div class="booking-list" id="dashboardBookings"></div>
        </section>

        <!-- EXPLORE EVENTS -->
        <section class="page-section" id="explore" hidden>
            <div class="page-intro">
                <p class="eyebrow">FIND YOUR NEXT EXPERIENCE</p>
                <h2>Explore Events</h2>
                <p>Discover events that match your interests.</p>
            </div>

            <div class="toolbar">
                <label class="search-box">
                    <span>⌕</span>
                    <input type="search"
                           id="eventSearch"
                           placeholder="Search event or location...">
                </label>

                <select id="categoryFilter">
                    <option value="All">All Categories</option>
                    <option value="Music">Music</option>
                    <option value="Technology">Technology</option>
                    <option value="Business">Business</option>
                    <option value="Arts">Arts</option>
                    <option value="Lifestyle">Lifestyle</option>
                </select>
            </div>

            <div class="category-list" id="categoryButtons">
                <button type="button" class="category-button active" data-category="All">
                    All Events
                </button>

                <button type="button" class="category-button" data-category="Music">
                    Music
                </button>

                <button type="button" class="category-button" data-category="Technology">
                    Technology
                </button>

                <button type="button" class="category-button" data-category="Business">
                    Business
                </button>

                <button type="button" class="category-button" data-category="Arts">
                    Arts
                </button>

                <button type="button" class="category-button" data-category="Lifestyle">
                    Lifestyle
                </button>
            </div>

            <div class="event-grid" id="allEvents"></div>

            <div class="empty-state" id="eventEmpty" hidden>
                <div class="empty-icon">⌕</div>
                <strong>No events found</strong>
                <p>Try another search term or category.</p>
            </div>
        </section>

        <!-- BOOKINGS -->
        <section class="page-section" id="bookings" hidden>
            <div class="page-intro">
                <p class="eyebrow">YOUR EVENT PLANS</p>
                <h2>My Bookings</h2>
                <p>Review your event bookings in one place.</p>
            </div>

            <div class="category-list" id="bookingFilters">
                <button type="button"
                        class="category-button active"
                        data-booking-filter="All">
                    All
                </button>

                <button type="button"
                        class="category-button"
                        data-booking-filter="Pending">
                    Pending
                </button>

                <button type="button"
                        class="category-button"
                        data-booking-filter="Confirmed">
                    Confirmed
                </button>

                <button type="button"
                        class="category-button"
                        data-booking-filter="Cancelled">
                    Cancelled
                </button>
            </div>

            <div class="booking-list" id="allBookings"></div>

            <div class="empty-state" id="bookingEmpty" hidden>
                <div class="empty-icon">▤</div>
                <strong>No bookings to display</strong>
                <p>Explore events to find your next experience.</p>

                <button type="button" class="primary-button" data-go="explore">
                    Explore Events
                </button>
            </div>
        </section>

        <!-- VENUES -->
        <section class="page-section" id="venues" hidden>
            <div class="page-intro">
                <p class="eyebrow">EVENT LOCATIONS</p>
                <h2>Explore Venues</h2>
                <p>Discover venues featured in our event listings.</p>
            </div>

            <div class="event-grid" id="venueGrid"></div>
        </section>

        <!-- SAVED EVENTS -->
        <section class="page-section" id="saved" hidden>
            <div class="page-intro">
                <p class="eyebrow">YOUR PERSONAL COLLECTION</p>
                <h2>Saved Events</h2>
                <p>Events you have marked as favourites.</p>
            </div>

            <div class="event-grid" id="savedEvents"></div>

            <div class="empty-state" id="savedEmpty" hidden>
                <div class="empty-icon">♡</div>
                <strong>No saved events yet</strong>
                <p>Use the heart button on an event to save it here.</p>

                <button type="button" class="primary-button" data-go="explore">
                    Explore Events
                </button>
            </div>
        </section>

        <footer class="page-footer">
            <span>© 2026 AEvent. All rights reserved.</span>
            <span>Customer Workspace</span>
        </footer>

    </main>
</div>

<!-- EVENT DETAILS MODAL -->
<div class="modal-overlay" id="eventModal" hidden>
    <section class="modal-card"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modalEventTitle">

        <div class="modal-heading">
            <div>
                <p class="eyebrow">EVENT INFORMATION</p>
                <h2 id="modalEventTitle">Event Details</h2>
            </div>

            <button type="button"
                    class="close-button"
                    id="closeEventModal"
                    aria-label="Close">
                &times;
            </button>
        </div>

        <div class="modal-category" id="modalCategory"></div>
        <p class="modal-description" id="modalDescription"></p>

        <div class="detail-row">
            <span>Date</span>
            <strong id="modalDate"></strong>
        </div>

        <div class="detail-row">
            <span>Time</span>
            <strong id="modalTime"></strong>
        </div>

        <div class="detail-row">
            <span>Venue</span>
            <strong id="modalVenue"></strong>
        </div>

        <div class="detail-row">
            <span>Location</span>
            <strong id="modalLocation"></strong>
        </div>

        <div class="detail-row">
            <span>Ticket price</span>
            <strong id="modalPrice"></strong>
        </div>

        <div class="modal-actions">
            <button type="button" class="secondary-button" id="modalSaveButton">
                ♡ Save Event
            </button>

            <button type="button" class="primary-button" id="modalBookButton">
                Book Now
            </button>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /*
    |--------------------------------------------------------------------------
    | EVENTS FROM DATABASE
    |--------------------------------------------------------------------------
    */

    const events = {{ Illuminate\Support\Js::from(
        $events->map(function ($event) {
            $eventDate = $event->event_date;

            if ($eventDate instanceof \Carbon\CarbonInterface) {
                $eventDate = $eventDate->format('Y-m-d');
            } else {
                $eventDate = substr((string) $eventDate, 0, 10);
            }

            $eventTime = substr((string) $event->start_time, 0, 5);
            $category = (string) ($event->category ?? 'Other');
            $categoryKey = strtolower($category);

            $color = match (true) {
                str_contains($categoryKey, 'music'),
                str_contains($categoryKey, 'concert'),
                str_contains($categoryKey, 'jazz') => 'music',

                str_contains($categoryKey, 'technology'),
                str_contains($categoryKey, 'tech'),
                str_contains($categoryKey, 'conference') => 'tech',

                str_contains($categoryKey, 'business'),
                str_contains($categoryKey, 'startup') => 'business',

                str_contains($categoryKey, 'art'),
                str_contains($categoryKey, 'exhibition') => 'arts',

                str_contains($categoryKey, 'lifestyle'),
                str_contains($categoryKey, 'food'),
                str_contains($categoryKey, 'festival') => 'life',

                default => 'tech',
            };

            return [
                'id' => (int) $event->id,
                'title' => (string) $event->event_name,
                'category' => $category,
                'date' => $eventDate,
                'time' => $eventTime,
                'venue' => (string) (
                    $event->venue?->venue_name ?? 'Venue unavailable'
                ),
                'location' => (string) (
                    $event->venue?->address ?? 'Address not available'
                ),
                'price' => (float) $event->ticket_price,
                'description' => (string) ($event->description ?? ''),
                'color' => $color,
                'available_tickets' => (int) $event->available_tickets,
                'status' => (string) $event->status,
            ];
        })->values()
    ) }};

    /*
    |--------------------------------------------------------------------------
    | VENUES FROM DATABASE
    |--------------------------------------------------------------------------
    */

    const venues = {{ Illuminate\Support\Js::from(
        $venues->map(function ($venue) {
            return [
                'id' => (int) $venue->id,
                'name' => (string) $venue->venue_name,
                'address' => (string) ($venue->address ?? ''),
                'capacity' => (int) $venue->capacity,
                'description' => (string) ($venue->description ?? ''),
                'status' => (string) $venue->status,
            ];
        })->values()
    ) }};

    /*
    |--------------------------------------------------------------------------
    | BOOKINGS FROM DATABASE
    |--------------------------------------------------------------------------
    */

    const databaseBookings = {{ Illuminate\Support\Js::from(
        $bookings->map(function ($booking) {
            $event = $booking->event;
            $eventDate = $event?->event_date;
            $eventTime = $event?->start_time;

            if ($eventDate instanceof \Carbon\CarbonInterface) {
                $eventDate = $eventDate->format('Y-m-d');
            } elseif ($eventDate) {
                $eventDate = substr((string) $eventDate, 0, 10);
            }

            if ($eventTime) {
                $eventTime = substr((string) $eventTime, 0, 5);
            }

            return [
                'id' => (int) $booking->id,
                'eventId' => (int) $booking->event_id,
                'reference' => (string) $booking->booking_reference,
                'tickets' => (int) $booking->quantity,
                'totalAmount' => (float) $booking->total_amount,
                'status' => (string) $booking->booking_status,
                'hasCompletedPayment' => (bool) (
    $booking->has_completed_payment ?? false
),
                'bookedAt' => $booking->booked_at
                    ? $booking->booked_at->toISOString()
                    : null,
                'eventTitle' => (string) (
                    $event?->event_name ?? 'Event unavailable'
                ),
                'eventDate' => $eventDate,
                'eventTime' => $eventTime,
                'venue' => (string) (
                    $event?->venue?->venue_name ?? 'Venue unavailable'
                ),
                'location' => (string) (
                    $event?->venue?->address ?? 'Address unavailable'
                ),
                'ticketPrice' => (float) ($event?->ticket_price ?? 0),
            ];
        })->values()
    ) }};

    /*
    |--------------------------------------------------------------------------
    | APPLICATION STATE
    |--------------------------------------------------------------------------
    | Bookings are read from the database.
    | Only saved events use sessionStorage.
    |--------------------------------------------------------------------------
    */

    const STORAGE_KEY = 'aevent_customer_saved_events_v1';

    let bookings = databaseBookings.map(booking => ({
        ...booking,
        status: String(booking.status || '').toLowerCase()
    }));

    let savedEvents = [];
    let activeCategory = 'All';
    let activeBookingFilter = 'All';
    let selectedEventId = null;

    const $ = id => document.getElementById(id);

    /*
    |--------------------------------------------------------------------------
    | STORAGE FUNCTIONS FOR SAVED EVENTS ONLY
    |--------------------------------------------------------------------------
    */

    function readSavedEvents() {
        try {
            const saved = JSON.parse(
                sessionStorage.getItem(STORAGE_KEY) || '[]'
            );

            savedEvents = Array.isArray(saved)
                ? [...new Set(saved.map(Number).filter(Number.isFinite))]
                : [];
        } catch (error) {
            savedEvents = [];
        }
    }

    function saveSavedEvents() {
        try {
            sessionStorage.setItem(
                STORAGE_KEY,
                JSON.stringify(savedEvents)
            );
        } catch (error) {
            console.warn('Saved events could not be saved.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER FUNCTIONS
    |--------------------------------------------------------------------------
    */

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[char]);
    }

    function formatDate(dateValue) {
        if (!dateValue) {
            return 'Date unavailable';
        }

        const normalizedDate = String(dateValue).substring(0, 10);
        const date = new Date(normalizedDate + 'T12:00:00');

        if (Number.isNaN(date.getTime())) {
            return 'Date unavailable';
        }

        return date.toLocaleDateString('en-MY', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
    }

    function money(price) {
        return 'RM ' + Number(price || 0).toFixed(2);
    }

    function getEvent(id) {
        return events.find(event => Number(event.id) === Number(id));
    }

    function getEventCategory(event) {
        return String(event.category || 'Other');
    }

    function formatStatus(status) {
        const normalized = String(status || '').toLowerCase();

        return normalized.charAt(0).toUpperCase() +
            normalized.slice(1);
    }

    function getBookingDate(booking) {
        return booking.eventDate || getEvent(booking.eventId)?.date || null;
    }

    function getBookingTime(booking) {
        return booking.eventTime || getEvent(booking.eventId)?.time ||
            'Time unavailable';
    }

    function getBookingVenue(booking) {
        return booking.venue || getEvent(booking.eventId)?.venue ||
            'Venue unavailable';
    }

    function getBookingTitle(booking) {
        return booking.eventTitle ||
            getEvent(booking.eventId)?.title ||
            'Event unavailable';
    }

    /*
    |--------------------------------------------------------------------------
    | PAGE NAVIGATION
    |--------------------------------------------------------------------------
    */

    function goToPage(page) {
        const validPages = [
            'dashboard',
            'explore',
            'bookings',
            'venues',
            'saved'
        ];

        if (!validPages.includes(page)) {
            page = 'dashboard';
        }

        document.querySelectorAll('.page-section').forEach(section => {
            section.hidden = section.id !== page;
        });

        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.toggle(
                'active',
                link.dataset.page === page
            );
        });

        const titles = {
            dashboard: 'Dashboard',
            explore: 'Explore Events',
            bookings: 'My Bookings',
            venues: 'Venues',
            saved: 'Saved Events'
        };

        $('pageTitle').textContent = titles[page];
        $('pageBreadcrumb').textContent = titles[page];

        if (page === 'explore') renderEvents();
        if (page === 'bookings') renderBookings();
        if (page === 'saved') renderSaved();
        if (page === 'venues') renderVenues();

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPORT DIRECT URL NAVIGATION
    |--------------------------------------------------------------------------
    */

    function loadPageFromURL() {
        const path = window.location.pathname.replace(/\/+$/, '') || '/';

        const routes = {
            '/customer': 'dashboard',
            '/events': 'explore',
            '/bookings': 'bookings',
            '/venues': 'venues',
            '/saved-events': 'saved'
        };

        goToPage(routes[path] || 'dashboard');
    }

    /*
    |--------------------------------------------------------------------------
    | EVENT CARDS
    |--------------------------------------------------------------------------
    */

    function eventCard(event) {
        const isSaved = savedEvents.includes(Number(event.id));
        const category = getEventCategory(event);
        const soldOut = Number(event.available_tickets) <= 0;

        return `
            <article class="event-card">
                <div class="event-art ${escapeHTML(event.color || 'tech')}">

                    <span class="art-label">
                        ${escapeHTML(category)}
                    </span>

                    <button type="button"
                            class="save-button ${isSaved ? 'saved' : ''}"
                            data-action="save"
                            data-id="${Number(event.id)}"
                            aria-label="${isSaved ? 'Remove saved event' : 'Save event'}">
                        ${isSaved ? '♥' : '♡'}
                    </button>

                    <div class="art-letter">
                        ${escapeHTML(category.charAt(0).toUpperCase())}
                    </div>
                </div>

                <div class="event-card-content">
                    <p class="event-date">
                        ${escapeHTML(formatDate(event.date))}
                    </p>

                    <h3>${escapeHTML(event.title)}</h3>

                    <p class="event-location">
                        ⌖ ${escapeHTML(event.location || event.venue)}
                    </p>

                    <div class="event-card-bottom">
                        <strong>${escapeHTML(money(event.price))}</strong>

                        <button type="button"
                                class="small-button"
                                data-action="details"
                                data-id="${Number(event.id)}">
                            View Details
                        </button>
                    </div>

                    ${soldOut ? `
                        <p class="event-date" style="margin:12px 0 0;color:#B42332;">
                            Sold out
                        </p>
                    ` : ''}
                </div>
            </article>
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | EXPLORE EVENTS
    |--------------------------------------------------------------------------
    */

    function renderEvents() {
        const keyword = $('eventSearch').value.trim().toLowerCase();

        const filtered = events.filter(event => {
            const values = [
                event.title,
                event.location,
                event.venue,
                event.category
            ];

            const matchesKeyword = values.some(value =>
                String(value ?? '').toLowerCase().includes(keyword)
            );

            const category = String(event.category || '').toLowerCase();
            const selectedCategory = activeCategory.toLowerCase();

            const matchesCategory =
                activeCategory === 'All' ||
                category === selectedCategory ||
                (
                    selectedCategory === 'technology' &&
                    category.includes('tech')
                ) ||
                (
                    selectedCategory === 'music' &&
                    (
                        category.includes('concert') ||
                        category.includes('jazz')
                    )
                ) ||
                (
                    selectedCategory === 'arts' &&
                    category.includes('art')
                ) ||
                (
                    selectedCategory === 'lifestyle' &&
                    (
                        category.includes('food') ||
                        category.includes('festival')
                    )
                );

            return matchesKeyword && matchesCategory;
        });

        $('allEvents').innerHTML = filtered.map(eventCard).join('');
        $('eventEmpty').hidden = filtered.length > 0;
        $('allEvents').hidden = filtered.length === 0;
    }

    /*
    |--------------------------------------------------------------------------
    | FEATURED EVENTS
    |--------------------------------------------------------------------------
    */

    function renderFeatured() {
        $('featuredEvents').innerHTML =
            events.slice(0, 3).map(eventCard).join('');
    }

    /*
    |--------------------------------------------------------------------------
    | SAVED EVENTS
    |--------------------------------------------------------------------------
    */

    function renderSaved() {
        const filtered = events.filter(event =>
            savedEvents.includes(Number(event.id))
        );

        $('savedEvents').innerHTML =
            filtered.map(eventCard).join('');

        $('savedEmpty').hidden = filtered.length > 0;
        $('savedEvents').hidden = filtered.length === 0;
    }

    /*
    |--------------------------------------------------------------------------
    | VENUES
    |--------------------------------------------------------------------------
    */

    function renderVenues() {
        const venueGrid = $('venueGrid');

        if (!venues.length) {
            venueGrid.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">⌖</div>
                    <strong>No available venues</strong>
                    <p>There are currently no venues available.</p>
                </div>
            `;
            return;
        }

        venueGrid.innerHTML = venues.map(venue => `
            <article class="venue-card">
                <div class="venue-icon">⌖</div>

                <p class="eyebrow">EVENT VENUE</p>

                <h3>${escapeHTML(venue.name)}</h3>

                <p class="event-location">
                    ⌖ ${escapeHTML(venue.address || 'Address not provided')}
                </p>

                <p class="venue-description">
                    ${escapeHTML(venue.description || 'No description available.')}
                </p>

                <div class="detail-row">
                    <span>Capacity</span>
                    <strong>
                        ${Number(venue.capacity || 0).toLocaleString('en-MY')} people
                    </strong>
                </div>

                <div class="detail-row">
                    <span>Status</span>
                    <strong>${escapeHTML(formatStatus(venue.status))}</strong>
                </div>
            </article>
        `).join('');
    }

    /*
    |--------------------------------------------------------------------------
    | BOOKING CARDS
    |--------------------------------------------------------------------------
    | Booking details are taken from the booking record.
    | The event does not have to be in the published events list.
    |--------------------------------------------------------------------------
    */

    function renderBookingCards(target, list) {
        target.innerHTML = list.map(booking => {
            const dateValue = getBookingDate(booking);
            const normalizedDate = String(dateValue || '').substring(0, 10);
            const date = normalizedDate
                ? new Date(normalizedDate + 'T12:00:00')
                : null;

            const validDate = date && !Number.isNaN(date.getTime());

            const day = validDate
                ? date.toLocaleDateString('en-MY', { day: '2-digit' })
                : '--';

            const month = validDate
                ? date.toLocaleDateString('en-MY', { month: 'short' })
                : 'N/A';

            const tickets = Number(booking.tickets || 0);
            const status = String(booking.status || 'pending').toLowerCase();
            const statusClass = ['pending', 'confirmed', 'cancelled'].includes(status)
                ? status
                : '';

          const canCancel = ['pending', 'confirmed'].includes(status);

const hasPaid = booking.hasCompletedPayment === true;

const canPay = status === 'pending' && !hasPaid;

const paymentUrl =
    "{{ url('/bookings') }}/" +
    encodeURIComponent(String(booking.id)) +
    "/payment";

const receiptUrl =
    "{{ url('/bookings') }}/" +
    encodeURIComponent(String(booking.id)) +
    "/receipt";

            return `
                <article class="booking-card">

                    <div class="booking-date">
                        <strong>${escapeHTML(day)}</strong>
                        <span>${escapeHTML(month)}</span>
                    </div>

                    <div class="booking-info">
                        <h3>${escapeHTML(getBookingTitle(booking))}</h3>

                        <p>
                            ⌖ ${escapeHTML(getBookingVenue(booking))}
                            · ${escapeHTML(getBookingTime(booking))}
                        </p>

                        <p>
                            Reference: ${escapeHTML(booking.reference || 'Unavailable')}
                        </p>

                        <p>
                            ${tickets} ticket(s)
                            · ${escapeHTML(money(booking.totalAmount))}
                        </p>
                    </div>

                    <div class="booking-actions">
                        <span class="booking-status ${statusClass}">
                            ${escapeHTML(formatStatus(status))}
                        </span>
${canPay ? `
    <a href="${paymentUrl}"
       class="small-button payment-button">
        Proceed to Payment →
    </a>
` : ''}

${hasPaid ? `
    <a href="${receiptUrl}"
       class="small-button receipt-button">
        View Receipt
    </a>
` : ''}

${canCancel ? `
    <button type="button"
            class="small-button cancel-button"
            data-action="cancel"
            data-id="${Number(booking.id)}">
        Cancel Booking
    </button>
` : ''}
                      
                    </div>

                </article>
            `;
        }).join('');
    }

    /*
    |--------------------------------------------------------------------------
    | MY BOOKINGS
    |--------------------------------------------------------------------------
    */

    function renderBookings() {
        const filtered = bookings.filter(booking => {
            if (activeBookingFilter === 'All') {
                return true;
            }

            return booking.status.toLowerCase() ===
                activeBookingFilter.toLowerCase();
        });

        renderBookingCards($('allBookings'), filtered);

        $('bookingEmpty').hidden = filtered.length > 0;
        $('allBookings').hidden = filtered.length === 0;
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD BOOKINGS
    |--------------------------------------------------------------------------
    */

    function renderDashboardBookings() {
        const upcoming = bookings.filter(booking =>
            booking.status === 'confirmed' ||
            booking.status === 'pending'
        );

        renderBookingCards(
            $('dashboardBookings'),
            upcoming.slice(0, 3)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD STATISTICS
    |--------------------------------------------------------------------------
    */

    function updateStats() {
        $('bookingCount').textContent = bookings.filter(booking =>
            booking.status === 'confirmed' ||
            booking.status === 'pending'
        ).length;

        $('savedCount').textContent = savedEvents.length;
        $('eventCount').textContent = events.length;
    }

    /*
    |--------------------------------------------------------------------------
    | REFRESH ALL DISPLAYED DATA
    |--------------------------------------------------------------------------
    */

    function renderAll() {
        renderEvents();
        renderFeatured();
        renderBookings();
        renderDashboardBookings();
        renderSaved();
        renderVenues();
        updateStats();
    }

    /*
    |--------------------------------------------------------------------------
    | SAVE OR UNSAVE EVENT
    |--------------------------------------------------------------------------
    */

    function toggleSaved(id) {
        id = Number(id);

        if (!getEvent(id)) {
            return;
        }

        if (savedEvents.includes(id)) {
            savedEvents = savedEvents.filter(item => item !== id);
        } else {
            savedEvents.push(id);
        }

        saveSavedEvents();
        renderAll();

        if (selectedEventId !== null) {
            $('modalSaveButton').textContent =
                savedEvents.includes(Number(selectedEventId))
                    ? '♥ Saved'
                    : '♡ Save Event';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | EVENT DETAILS MODAL
    |--------------------------------------------------------------------------
    */

    function openEventModal(id) {
        const event = getEvent(id);

        if (!event) {
            return;
        }

        selectedEventId = Number(event.id);

        $('modalEventTitle').textContent = event.title;
        $('modalCategory').textContent = getEventCategory(event);
        $('modalDescription').textContent =
            event.description || 'No description available.';

        $('modalDate').textContent = formatDate(event.date);
        $('modalTime').textContent = event.time || 'Time unavailable';
        $('modalVenue').textContent = event.venue || 'Venue unavailable';
        $('modalLocation').textContent =
            event.location || 'Location unavailable';
        $('modalPrice').textContent = money(event.price);

        $('modalSaveButton').textContent =
            savedEvents.includes(Number(event.id))
                ? '♥ Saved'
                : '♡ Save Event';

        $('modalBookButton').disabled =
            String(event.status).toLowerCase() !== 'published' ||
            Number(event.available_tickets) <= 0;

        $('modalBookButton').textContent =
            Number(event.available_tickets) <= 0
                ? 'Sold Out'
                : 'Book Now';

        $('eventModal').hidden = false;
        $('closeEventModal').focus();
    }

    function closeEventModal() {
        $('eventModal').hidden = true;
        selectedEventId = null;
    }

    /*
    |--------------------------------------------------------------------------
    | REAL DATABASE BOOKING
    |--------------------------------------------------------------------------
    | Sends event_id and quantity to Laravel.
    | Laravel validates ticket availability, price and booking status.
    |--------------------------------------------------------------------------
    */


function bookEvent(id) {
    const event = getEvent(id);

    if (!event) return;

    if (String(event.status).toLowerCase() !== 'published') {
        return;
    }

    if (Number(event.available_tickets) <= 0) {
        return;
    }

    selectedBookingEvent = event;

    $('bookingModalEventName').textContent = event.title;

    const quantitySelect = $('bookingTicketQuantity');

    quantitySelect.value = '1';

    Array.from(quantitySelect.options).forEach(option => {
        option.disabled =
            Number(option.value) > Number(event.available_tickets);
    });

    updateBookingTotal();

    $('bookingModalConfirm').disabled = false;
    $('bookingModalConfirm').textContent = 'Confirm Booking';

    // Close the event details modal first.
    $('eventModal').hidden = true;

    // Open the AEvent navy-blue booking modal.
    $('bookingModalOverlay').classList.add('active');

    document.body.style.overflow = 'hidden';
}


/*
|--------------------------------------------------------------------------
| AEVENT NAVY BLUE BOOKING MODAL
|--------------------------------------------------------------------------
*/

let selectedBookingEvent = null;

function updateBookingTotal() {
    if (!selectedBookingEvent) return;

    const quantity = Number($('bookingTicketQuantity').value);
    const total = quantity * Number(selectedBookingEvent.price || 0);

    $('bookingModalTotal').textContent = money(total);
}

function closeBookingModal() {
    $('bookingModalOverlay').classList.remove('active');
    document.body.style.overflow = '';
    selectedBookingEvent = null;
}

$('bookingTicketQuantity').addEventListener('change', updateBookingTotal);

$('bookingModalClose').addEventListener('click', closeBookingModal);

$('bookingModalCancel').addEventListener('click', closeBookingModal);

$('bookingModalOverlay').addEventListener('click', function (event) {
    if (event.target === this) {
        closeBookingModal();
    }
});

$('bookingModalConfirm').addEventListener('click', function () {
    if (!selectedBookingEvent) return;

    const quantity = Number($('bookingTicketQuantity').value);
    const available = Number(selectedBookingEvent.available_tickets);

    if (!Number.isInteger(quantity) || quantity < 1 || quantity > 10) {
        return;
    }

    if (quantity > available) {
        return;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = "{{ route('customer.bookings.store') }}";
    form.hidden = true;

    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    const eventInput = document.createElement('input');
    eventInput.type = 'hidden';
    eventInput.name = 'event_id';
    eventInput.value = String(selectedBookingEvent.id);

    const quantityInput = document.createElement('input');
    quantityInput.type = 'hidden';
    quantityInput.name = 'quantity';
    quantityInput.value = String(quantity);

    form.append(csrf, eventInput, quantityInput);

    $('bookingModalConfirm').disabled = true;
    $('bookingModalConfirm').textContent = 'Processing...';

    document.body.appendChild(form);
    form.submit();
});

document.addEventListener('keydown', function (event) {
    if (
        event.key === 'Escape' &&
        $('bookingModalOverlay').classList.contains('active')
    ) {
        closeBookingModal();
    }
});


    /*
    |--------------------------------------------------------------------------
    | REAL DATABASE BOOKING CANCELLATION
    |--------------------------------------------------------------------------
    | Sends a POST request to Laravel.
    | The server checks booking ownership and current status.
    |--------------------------------------------------------------------------
    */

    function cancelBooking(id) {
        const booking = bookings.find(
            item => Number(item.id) === Number(id)
        );

        if (!booking) {
            window.alert('Booking not found.');
            return;
        }

        if (!['pending', 'confirmed'].includes(booking.status)) {
            window.alert('This booking cannot be cancelled.');
            return;
        }

        const confirmed = window.confirm(
            'Are you sure you want to cancel booking ' +
            (booking.reference || '') + '?'
        );

        if (!confirmed) {
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ url('/bookings') }}/" +
            encodeURIComponent(String(booking.id)) + '/cancel';
        form.hidden = true;

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        form.appendChild(csrf);
        document.body.appendChild(form);
        form.submit();
    }

    /*
    |--------------------------------------------------------------------------
    | SIDEBAR NAVIGATION
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function (event) {
            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            event.preventDefault();
            window.location.href = this.href;
        });
    });

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD SHORTCUTS
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('[data-go]').forEach(button => {
        button.addEventListener('click', function () {
            const routes = {
                dashboard: '/customer',
                explore: '/events',
                bookings: '/bookings',
                venues: '/venues',
                saved: '/saved-events'
            };

            window.location.href =
                routes[this.dataset.go] || '/customer';
        });
    });

    /*
    |--------------------------------------------------------------------------
    | EVENT SEARCH
    |--------------------------------------------------------------------------
    */

    $('eventSearch').addEventListener('input', renderEvents);

    /*
    |--------------------------------------------------------------------------
    | CATEGORY DROPDOWN FILTER
    |--------------------------------------------------------------------------
    */

    $('categoryFilter').addEventListener('change', function () {
        activeCategory = this.value;

        document.querySelectorAll('[data-category]').forEach(button => {
            button.classList.toggle(
                'active',
                button.dataset.category === activeCategory
            );
        });

        renderEvents();
    });

    /*
    |--------------------------------------------------------------------------
    | CATEGORY BUTTON FILTER
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('[data-category]').forEach(button => {
        button.addEventListener('click', function () {
            activeCategory = this.dataset.category;
            $('categoryFilter').value = activeCategory;

            document.querySelectorAll('[data-category]').forEach(item => {
                item.classList.toggle('active', item === button);
            });

            renderEvents();
        });
    });

    /*
    |--------------------------------------------------------------------------
    | BOOKING STATUS FILTER
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('[data-booking-filter]').forEach(button => {
        button.addEventListener('click', function () {
            activeBookingFilter = this.dataset.bookingFilter;

            document.querySelectorAll('[data-booking-filter]').forEach(item => {
                item.classList.toggle('active', item === button);
            });

            renderBookings();
        });
    });

    /*
    |--------------------------------------------------------------------------
    | EVENT CARD ACTIONS
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-action]');

        if (!button) {
            return;
        }

        const id = Number(button.dataset.id);

        if (button.dataset.action === 'save') {
            toggleSaved(id);
        } else if (button.dataset.action === 'details') {
            openEventModal(id);
        } else if (button.dataset.action === 'cancel') {
            cancelBooking(id);
        }
    });

    /*
    |--------------------------------------------------------------------------
    | MODAL SAVE BUTTON
    |--------------------------------------------------------------------------
    */

    $('modalSaveButton').addEventListener('click', function () {
        if (selectedEventId !== null) {
            toggleSaved(selectedEventId);
        }
    });

    /*
    |--------------------------------------------------------------------------
    | MODAL BOOK BUTTON
    |--------------------------------------------------------------------------
    */

    $('modalBookButton').addEventListener('click', function () {
        if (selectedEventId !== null) {
            bookEvent(selectedEventId);
        }
    });

    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL
    |--------------------------------------------------------------------------
    */

    $('closeEventModal').addEventListener('click', closeEventModal);

    $('eventModal').addEventListener('click', function (event) {
        if (event.target === this) {
            closeEventModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !$('eventModal').hidden) {
            closeEventModal();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | INITIALISE CUSTOMER WORKSPACE
    |--------------------------------------------------------------------------
    */

    readSavedEvents();
    renderAll();
    loadPageFromURL();
});
</script>


<!-- AEVENT BOOKING MODAL -->
<div class="booking-modal-overlay" id="bookingModalOverlay">
    <div class="booking-modal" role="dialog"
         aria-modal="true" aria-labelledby="bookingModalTitle">

        <div class="booking-modal-header">
            <div>
                <h2 id="bookingModalTitle">Book Your Event</h2>
                <p>Complete your booking details</p>
            </div>

            <button type="button"
                    class="booking-modal-close"
                    id="bookingModalClose"
                    aria-label="Close booking modal">&times;</button>
        </div>

        <div class="booking-modal-body">
            <label class="booking-modal-label">Selected Event</label>
            <div class="booking-modal-event" id="bookingModalEventName">
                Event name
            </div>

            <label class="booking-modal-label" for="bookingTicketQuantity">
                Number of Tickets
            </label>

            <select class="booking-modal-select" id="bookingTicketQuantity">
                <option value="1">1 Ticket</option>
                <option value="2">2 Tickets</option>
                <option value="3">3 Tickets</option>
                <option value="4">4 Tickets</option>
                <option value="5">5 Tickets</option>
                <option value="6">6 Tickets</option>
                <option value="7">7 Tickets</option>
                <option value="8">8 Tickets</option>
                <option value="9">9 Tickets</option>
                <option value="10">10 Tickets</option>
            </select>

            <div class="booking-modal-total">
                <span>Total Amount</span>
                <strong id="bookingModalTotal">RM 0.00</strong>
            </div>

            <div class="booking-modal-actions">
                <button type="button"
                        class="booking-cancel-btn"
                        id="bookingModalCancel">
                    Cancel
                </button>

                <button type="button"
                        class="booking-confirm-btn"
                        id="bookingModalConfirm">
                    Confirm Booking
                </button>
            </div>
        </div>
    </div>
</div>


</body>
</html>
