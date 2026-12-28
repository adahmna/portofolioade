<!DOCTYPE html>
<html dir="ltr" lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Admin Ade Ahmad Maulana</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/extra-libs/multicheck/multicheck.css') }}">
    <link href="{{ asset('backend/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/dist/css/style.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
    <style>
    .notif-bell-wrapper {
        position: relative;
        display: inline-block;
    }

    .notif-badge {
        position: absolute;
        top: -4px;
        right: -6px;
        background: #ef5350;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .notif-badge.d-none {
        display: none !important;
    }

    .notif-dropdown {
        display: none;
        position: absolute;
        right: 0;
        top: 48px;
        width: 320px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        overflow: hidden;
    }

    .notif-dropdown.show {
        display: block;
    }

    .notif-header {
        background: #1e2a3a;
        color: #fff;
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .notif-header span.mark-read {
        font-size: 11px;
        font-weight: 400;
        cursor: pointer;
        color: #90caf9;
        text-decoration: underline;
    }

    .notif-tabs {
        display: flex;
        border-bottom: 1px solid #e0e0e0;
    }

    .notif-tab {
        flex: 1;
        text-align: center;
        padding: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        color: #666;
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
    }

    .notif-tab.active {
        color: #1976d2;
        border-bottom: 2px solid #1976d2;
    }

    .notif-tab.full-width {
        width: 100%;
    }

    .notif-body {
        max-height: 280px;
        overflow-y: auto;
    }

    .notif-item {
        padding: 10px 14px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 12px;
        line-height: 1.5;
    }

    .notif-item:last-child {
        border-bottom: none;
    }

    .notif-item .notif-title {
        font-weight: 600;
        color: #1a237e;
        margin-bottom: 2px;
    }

    .notif-item .notif-sub {
        color: #555;
    }

    .notif-item .notif-time {
        color: #aaa;
        font-size: 11px;
        margin-top: 2px;
    }

    .notif-empty {
        text-align: center;
        padding: 20px;
        color: #aaa;
        font-size: 12px;
    }

    .notif-footer {
        text-align: center;
        padding: 10px;
        border-top: 1px solid #f0f0f0;
    }

    .notif-footer a {
        font-size: 12px;
        color: #1976d2;
        text-decoration: none;
    }

    .tab-content-notif {
        display: none;
    }

    .tab-content-notif.active {
        display: block;
    }

    /* ===== BANNER KONTAK ===== */
    .banner-kontak {
        border-left: 5px solid #25d366;
        background: #f0fff4;
        border-radius: 6px;
        padding: 10px 16px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .banner-kontak .banner-icon {
        font-size: 26px;
    }

    .banner-kontak .banner-text h6 {
        margin: 0 0 2px;
        font-weight: 700;
        font-size: 13px;
        color: #1a3c2a;
    }

    .banner-kontak .banner-text p {
        margin: 0;
        font-size: 12px;
        color: #555;
    }

    .banner-kontak .banner-actions {
        margin-left: auto;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .banner-kontak .btn-wa {
        background: #25d366;
        color: #fff;
        border: none;
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .banner-kontak .btn-wa:hover {
        background: #1ebe5d;
        color: #fff;
    }

    .banner-kontak .btn-email {
        background: #fff;
        color: #555;
        border: 1px solid #ccc;
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .banner-kontak .btn-email:hover {
        background: #f5f5f5;
        color: #333;
    }

    /* ===== END BANNER KONTAK ===== */

    /* ===== HAMBURGER ANIMATION ===== */
    .hamburger-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: background 0.2s;
    }

    .hamburger-btn:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .hamburger-box {
        width: 24px;
        height: 18px;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .hamburger-line {
        display: block;
        width: 100%;
        height: 2px;
        background: #fff;
        border-radius: 2px;
        transition: all 0.35s cubic-bezier(0.645, 0.045, 0.355, 1.000);
        transform-origin: center;
    }

    /* Animasi saat aktif (sidebar mini) */
    .hamburger-btn.is-active .hamburger-line:nth-child(1) {
        transform: translateY(8px) rotate(45deg);
    }

    .hamburger-btn.is-active .hamburger-line:nth-child(2) {
        opacity: 0;
        transform: scaleX(0);
    }

    .hamburger-btn.is-active .hamburger-line:nth-child(3) {
        transform: translateY(-8px) rotate(-45deg);
    }

    /* ===== END HAMBURGER ANIMATION ===== */
    </style>
    <link href="{{ asset('css/admin-mobile.css') }}" rel="stylesheet">
    <style>
    @media (max-width: 767px) {
        .notif-bell-wrapper {
            position: static !important;
        }

        #notifDropdown.notif-dropdown {
            position: fixed !important;
            top: 70px !important;
            left: 10px !important;
            right: 10px !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: none !important;
            margin: 0 !important;
            transform: none !important;
        }

        #notifDropdown .notif-body {
            max-height: 55vh;
            overflow-y: auto;
        }
    }
    </style>
    <style>
    @media (max-width: 767px) {
        .card-body {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .card-body table {
            font-size: 12px;
        }

        .card-body table th,
        .card-body table td {
            padding: 6px 8px !important;
        }
    }
    </style>
    <style>
    @media (max-width: 767px) {
        .produk-thumb {
            width: 38px !important;
            height: 38px !important;
            object-fit: cover;
        }

        .produk-meta {
            font-size: 11px !important;
            line-height: 1.3 !important;
            margin: 0 !important;
        }

        .card-body table {
            width: 100%;
            font-size: 12px;
        }

        .card-body table th,
        .card-body table td {
            padding: 6px 4px !important;
        }

        .card-body table td.text-right,
        .card-body table td.text-center,
        .card-body table th.text-right,
        .card-body table th.text-center {
            white-space: nowrap;
        }

        .card-body table td>div[style*="display:flex"] {
            gap: 6px !important;
            min-width: 110px;
        }

        .ringkasan-table {
            width: 100% !important;
        }

        .ringkasan-table td {
            white-space: nowrap;
        }
    }
    </style>
    <style>
    @media (max-width: 767px) {
        .info-row {
            display: block !important;
        }

        .info-block,
        .info-block.text-right {
            text-align: left !important;
            width: 100% !important;
            margin-bottom: 14px;
        }
    }
    </style>
    <style>
    @media (max-width: 767px) {
        .detail-pesanan-card {
            padding: 16px 12px !important;
            overflow-x: auto;
        }

        .produk-table {
            width: 100% !important;
            font-size: 11.5px !important;
        }

        .produk-table th,
        .produk-table td {
            padding: 8px 4px !important;
            vertical-align: middle;
        }

        .produk-table td.text-right,
        .produk-table td.text-center,
        .produk-table th.text-right,
        .produk-table th.text-center {
            white-space: nowrap !important;
        }

        .produk-table .produk-thumb {
            width: 32px !important;
            height: 32px !important;
        }

        .produk-table .produk-meta {
            display: none !important;
        }

        .produk-table td>div[style*="display:flex"] {
            gap: 6px !important;
        }
    }
    </style>
    <style>
    .topbar,
    header.topbar,
    #main-wrapper>header {
        position: -webkit-sticky !important;
        position: sticky !important;
        top: 0 !important;
        z-index: 1030 !important;
        width: 100% !important;
    }
    </style>
    <style>
    header.topbar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        z-index: 1030 !important;
    }

    @media (max-width: 767px) {
        .page-wrapper {
            margin-left: 0 !important;
        }
    }
    </style>
    <style>
    header.topbar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        z-index: 1030 !important;
    }

    .page-wrapper {
        padding-top: var(--topbar-h, 64px) !important;
        margin-top: 0 !important;
    }
    </style>
    <style>
    :root {
        --kurang: 40px;
    }

    .page-wrapper {
        padding-top: calc(var(--topbar-h, 64px) - var(--kurang)) !important;
    }

    @media (max-width: 767px) {
        .left-sidebar {
            position: fixed !important;
            top: var(--topbar-h, 64px) !important;
            bottom: 0 !important;
            height: auto !important;
            padding-top: 0 !important;
            overflow-y: auto !important;
            z-index: 1020 !important;
        }

        .left-sidebar .scroll-sidebar {
            height: auto !important;
            padding-top: 0 !important;
        }
    }
    </style>
    <style>
    /* ===== SIDEBAR HP: latar diam, hanya menu yang bergerak ===== */
    @media (max-width: 767px) {
        .left-sidebar {
            left: 0 !important;
            transform: none !important;
            transition: none !important;
            background: #1f2630 !important;
            visibility: hidden;
            opacity: 0;
        }

        #main-wrapper.show-sidebar .left-sidebar {
            visibility: visible;
            opacity: 1;
        }

        .left-sidebar #sidebarnav>li,
        .left-sidebar .sidebar-nav>ul>li {
            opacity: 0;
            transform: translateX(-28px);
            transition: opacity .35s ease, transform .35s ease;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li,
        #main-wrapper.show-sidebar .left-sidebar .sidebar-nav>ul>li {
            opacity: 1;
            transform: none;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(1) {
            transition-delay: .10s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(2) {
            transition-delay: .25s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(3) {
            transition-delay: .40s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(4) {
            transition-delay: .55s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(5) {
            transition-delay: .70s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(6) {
            transition-delay: .85s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(7) {
            transition-delay: 1.00s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(8) {
            transition-delay: 1.15s;
        }
    }

    /* ===== LOADING HALAMAN ===== */
    .preloader {
        display: none !important;
    }

    #pageLoader {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(18, 24, 33, .92);
        backdrop-filter: blur(4px);
        opacity: 1;
        visibility: visible;
        transition: opacity .35s ease, visibility .35s ease;
        animation: pl-failsafe 0s linear 10s forwards;
    }

    #pageLoader.pl-hide {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }

    @keyframes pl-failsafe {
        to {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
    }

    .pl-box {
        text-align: center;
    }

    .pl-ring {
        position: relative;
        width: 84px;
        height: 84px;
        margin: 0 auto 18px;
    }

    .pl-ring::before,
    .pl-ring::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 4px solid transparent;
    }

    .pl-ring::before {
        border-top-color: #27a9e3;
        border-right-color: #27a9e3;
        animation: pl-spin 1s linear infinite;
    }

    .pl-ring::after {
        inset: 12px;
        border-bottom-color: #7c5cff;
        border-left-color: #7c5cff;
        animation: pl-spin 1.4s linear infinite reverse;
    }

    .pl-dot {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 14px;
        height: 14px;
        margin: -7px 0 0 -7px;
        border-radius: 50%;
        background: linear-gradient(135deg, #27a9e3, #7c5cff);
        animation: pl-pulse 1s ease-in-out infinite;
    }

    .pl-text {
        color: #e8eef5;
        font-size: 13px;
        letter-spacing: 3px;
        text-transform: uppercase;
        animation: pl-fade 1.4s ease-in-out infinite;
    }

    @keyframes pl-spin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes pl-pulse {

        0%,
        100% {
            transform: scale(.7);
            opacity: .7;
        }

        50% {
            transform: scale(1.3);
            opacity: 1;
        }
    }

    @keyframes pl-fade {

        0%,
        100% {
            opacity: .45;
        }

        50% {
            opacity: 1;
        }
    }
    </style>
    <style>
    html,
    body {
        overflow-x: clip !important;
        overflow-y: visible !important;
        height: auto !important;
    }

    header.topbar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        z-index: 1030 !important;
    }
    </style>
    <style>
    /* scroll-konten-hp */
    @media (max-width: 767px) {

        html,
        body {
            height: 100% !important;
            overflow: hidden !important;
        }

        body .page-wrapper {
            position: fixed !important;
            top: var(--topbar-h, 64px) !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            margin: 0 !important;
            padding-top: 0 !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            -webkit-overflow-scrolling: touch;
        }
    }

    /* ===== LOADING MEWAH (sama dengan customer) ===== */
    #pageLoader {
        flex-direction: column !important;
        background: radial-gradient(circle at 50% 40%, #1f2736 0%, #0b0f17 72%) !important;
        backdrop-filter: none !important;
        transition: opacity .5s ease, visibility .5s ease !important;
    }

    .pl-logo {
        position: relative;
        width: 128px;
        height: 128px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .pl-logo::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: conic-gradient(from 0deg, transparent 0deg, #F8694A 120deg, #ffd27a 200deg, transparent 300deg);
        -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 4px), #000 calc(100% - 3px));
        mask: radial-gradient(farthest-side, transparent calc(100% - 4px), #000 calc(100% - 3px));
        animation: plSpin 1.4s linear infinite;
    }

    .pl-logo::after {
        content: "";
        position: absolute;
        inset: 10px;
        border-radius: 50%;
        border: 1px solid rgba(255, 210, 122, .25);
        animation: plSpin 3s linear infinite reverse;
    }

    .pl-logo img {
        width: 74px;
        height: auto;
        border-radius: 12px;
        animation: plGlow 1.8s ease-in-out infinite;
    }

    .pl-brand {
        margin-top: 26px;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 6px;
        text-transform: uppercase;
        background: linear-gradient(90deg, #b88a3b 0%, #ffe9a8 40%, #F8694A 60%, #b88a3b 100%);
        background-size: 220% auto;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
        animation: plShine 2.4s linear infinite;
    }

    .pl-sub {
        margin-top: 8px;
        font-size: 11px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(232, 238, 245, .55);
    }

    .pl-bar {
        position: relative;
        width: 150px;
        height: 3px;
        margin-top: 22px;
        border-radius: 3px;
        overflow: hidden;
        background: rgba(255, 255, 255, .1);
    }

    .pl-bar::after {
        content: "";
        position: absolute;
        top: 0;
        left: -45%;
        width: 45%;
        height: 100%;
        border-radius: 3px;
        background: linear-gradient(90deg, transparent, #F8694A, #ffd27a);
        animation: plBar 1.3s ease-in-out infinite;
    }

    @keyframes plSpin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes plGlow {

        0%,
        100% {
            filter: drop-shadow(0 0 4px rgba(248, 105, 74, .35));
            transform: scale(.96);
        }

        50% {
            filter: drop-shadow(0 0 16px rgba(255, 210, 122, .8));
            transform: scale(1.04);
        }
    }

    @keyframes plShine {
        to {
            background-position: -220% center;
        }
    }

    @keyframes plBar {
        to {
            left: 100%;
        }
    }
    </style>
    <style>
    /* perbaikan-titik3 */
    @media (max-width: 767px) {
        header.topbar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            z-index: 1050 !important;
        }

        header.topbar .navbar-collapse,
        header.topbar .navbar-nav,
        header.topbar .topbartoggler {
            position: relative;
            z-index: 1051;
        }

        body .page-wrapper {
            z-index: 1 !important;
        }

        .left-sidebar {
            z-index: 1040 !important;
        }
    }
    </style>
    <style>
    /* titik3-manual */
    @media (max-width: 767px) {
        header.topbar .navbar-collapse {
            display: none !important;
        }

        header.topbar .navbar-collapse.dd-buka {
            display: flex !important;
            position: absolute !important;
            top: 100% !important;
            left: 0 !important;
            right: 0 !important;
            height: auto !important;
            justify-content: flex-end;
            align-items: center;
            padding: 8px 16px !important;
            background: #11161d !important;
            box-shadow: 0 6px 14px rgba(0, 0, 0, .35);
            z-index: 1052 !important;
        }

        header.topbar .topbartoggler {
            position: relative;
            z-index: 1053 !important;
            pointer-events: auto !important;
        }
    }
    </style>
    <style>
    /* titik3-kartu */
    @media (max-width: 767px) {

        header.topbar .topbartoggler,
        header.topbar .topbartoggler:focus,
        header.topbar .topbartoggler:active,
        header.topbar .topbartoggler:hover {
            background: transparent !important;
            box-shadow: none !important;
            outline: none !important;
            color: #fff !important;
        }

        html body header.topbar .navbar-collapse.dd-buka {
            display: flex !important;
            position: fixed !important;
            top: calc(var(--topbar-h, 62px) + 8px) !important;
            right: 10px !important;
            left: auto !important;
            width: auto !important;
            height: auto !important;
            align-items: center !important;
            gap: 16px;
            padding: 8px 16px !important;
            background: #1f2630 !important;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 14px !important;
            box-shadow: 0 10px 28px rgba(0, 0, 0, .45) !important;
            z-index: 1052 !important;
            animation: ddTurun .25s ease both;
        }

        header.topbar .navbar-collapse.dd-buka .navbar-nav {
            flex-direction: row !important;
            align-items: center;
            margin: 0 !important;
        }
    }

    @keyframes ddTurun {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }
    </style>
    <style>
    /* notif-lebar-hp */
    @media (max-width: 767px) {
        html body header.topbar .navbar-collapse.dd-buka {
            padding: 6px 12px !important;
            gap: 12px !important;
            border-radius: 12px !important;
        }

        html body header.topbar .notif-bell-wrapper {
            position: static !important;
        }

        html body #notifDropdown.notif-dropdown {
            position: fixed !important;
            top: calc(var(--topbar-h, 62px) + 64px) !important;
            left: 10px !important;
            right: 10px !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: none !important;
            margin: 0 !important;
            transform: none !important;
            z-index: 1060 !important;
            border-radius: 12px !important;
        }

        html body #notifDropdown .notif-body {
            max-height: 55vh !important;
            overflow-y: auto !important;
        }

        html body #notifDropdown .notif-header span.mark-read,
        html body #notifDropdown .notif-header a {
            white-space: nowrap;
        }
    }
    </style>
    <style>
    /* notif-samakan-profil */
    @media (max-width: 767px) {
        html body header.topbar #notifDropdown.notif-dropdown {
            left: auto !important;
            right: 10px !important;
            width: 280px !important;
            max-width: calc(100vw - 20px) !important;
        }
    }

    /* titik3-warna-tetap */
    html body header.topbar .navbar-header a.topbartoggler,
    html body header.topbar .navbar-header a.topbartoggler:hover,
    html body header.topbar .navbar-header a.topbartoggler:focus,
    html body header.topbar .navbar-header a.topbartoggler:focus-visible,
    html body header.topbar .navbar-header a.topbartoggler:active,
    html body header.topbar .navbar-header a.topbartoggler.collapsed,
    html body header.topbar .navbar-header a.topbartoggler[aria-expanded="true"],
    html body header.topbar .navbar-header a.topbartoggler[aria-expanded="false"] {
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
        outline: none !important;
        color: #fff !important;
        -webkit-tap-highlight-color: transparent !important;
    }

    html body header.topbar .navbar-header a.topbartoggler i,
    html body header.topbar .navbar-header a.topbartoggler:active i,
    html body header.topbar .navbar-header a.topbartoggler:focus i {
        color: #fff !important;
        background: transparent !important;
    }

    html body header.topbar .navbar-header a.topbartoggler .waves-ripple {
        display: none !important;
    }
    </style>
    <!-- ADMIN-GLOW-CSS-START -->
    <style>
    :root {
        --ag-1: #27a9e3;
        --ag-2: #7c5cff;
        --ag-ease: cubic-bezier(.22, 1, .36, 1);
    }

    @keyframes agUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes agSlide {
        from {
            opacity: 0;
            transform: translateX(-14px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes agPop {
        from {
            opacity: 0;
            transform: translateY(-6px) scale(.98);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes agFlow {
        to {
            background-position: 200% 0;
        }
    }

    /* ----- latar halaman ----- */
    body,
    .page-wrapper {
        background: linear-gradient(180deg, #eef2f7 0%, #f7f9fc 100%) !important;
    }

    /* ----- topbar: garis gradasi bergerak ----- */
    header.topbar {
        box-shadow: 0 4px 18px rgba(0, 0, 0, .25);
    }

    header.topbar::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--ag-1), var(--ag-2), var(--ag-1));
        background-size: 200% 100%;
        animation: agFlow 6s linear infinite;
        pointer-events: none;
    }

    /* ----- sidebar ----- */
    @media (min-width: 768px) {
        .left-sidebar {
            background: linear-gradient(180deg, #1b2330 0%, #141a25 100%) !important;
            box-shadow: 4px 0 24px rgba(0, 0, 0, .18);
        }
    }

    .sidebar-nav .sidebar-link {
        transition: background .25s ease, box-shadow .25s ease, padding-left .25s ease;
    }

    .sidebar-nav .sidebar-link i {
        transition: transform .25s ease;
    }

    .sidebar-nav .sidebar-link:hover {
        background: rgba(39, 169, 227, .13) !important;
        box-shadow: inset 3px 0 0 var(--ag-1);
    }

    .sidebar-nav .sidebar-link:hover i {
        transform: scale(1.18);
    }

    .sidebar-nav .sidebar-link.active,
    .sidebar-nav #sidebarnav>.sidebar-item.selected>.sidebar-link {
        background: linear-gradient(90deg, var(--ag-1), #4f8cff) !important;
        box-shadow: 0 6px 16px rgba(39, 169, 227, .35);
    }

    .sidebar-nav .has-arrow::after {
        transition: transform .3s ease;
    }

    /* submenu: item masuk bergantian saat dibuka */
    .sidebar-nav .first-level.in>li,
    .sidebar-nav .first-level.show>li {
        animation: agSlide .35s var(--ag-ease) both;
    }

    .sidebar-nav .first-level.in>li:nth-child(1),
    .sidebar-nav .first-level.show>li:nth-child(1) {
        animation-delay: .04s;
    }

    .sidebar-nav .first-level.in>li:nth-child(2),
    .sidebar-nav .first-level.show>li:nth-child(2) {
        animation-delay: .09s;
    }

    .sidebar-nav .first-level.in>li:nth-child(3),
    .sidebar-nav .first-level.show>li:nth-child(3) {
        animation-delay: .14s;
    }

    .sidebar-nav .first-level.in>li:nth-child(4),
    .sidebar-nav .first-level.show>li:nth-child(4) {
        animation-delay: .19s;
    }

    .sidebar-nav .first-level.in>li:nth-child(5),
    .sidebar-nav .first-level.show>li:nth-child(5) {
        animation-delay: .24s;
    }

    /* ----- judul halaman ----- */
    .page-titles .text-themecolor {
        background: linear-gradient(90deg, var(--ag-1), var(--ag-2));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent !important;
        font-weight: 700;
    }

    /* ----- kartu ----- */
    .page-wrapper .card {
        border-top-width: 0 !important;
        border-right-width: 0 !important;
        border-bottom-width: 0 !important;
        border-radius: 14px !important;
        box-shadow: 0 6px 22px rgba(31, 45, 61, .07) !important;
        transition: transform .3s var(--ag-ease), box-shadow .3s ease;
    }

    .page-wrapper .card:not(:has(table)):not(:has(form)):hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 34px rgba(31, 45, 61, .15) !important;
    }

    .page-wrapper .card-header:first-child {
        border-radius: 14px 14px 0 0 !important;
    }

    .page-wrapper .alert {
        border-radius: 12px !important;
    }

    /* ----- tombol, tabel, input ----- */
    .page-wrapper .btn {
        border-radius: 10px;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .page-wrapper .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, .15);
    }

    .page-wrapper .table tbody tr {
        transition: background .2s ease;
    }

    .page-wrapper .table tbody tr:hover {
        background: rgba(39, 169, 227, .07);
    }

    .page-wrapper .form-control {
        border-radius: 10px;
        transition: box-shadow .2s ease, border-color .2s ease;
    }

    .page-wrapper .form-control:focus {
        border-color: var(--ag-1);
        box-shadow: 0 0 0 3px rgba(39, 169, 227, .2);
    }

    /* ----- dropdown notifikasi ----- */
    .notif-dropdown.show {
        animation: agPop .25s var(--ag-ease) both;
    }

    /* ----- konten muncul bertahap saat halaman dibuka ----- */
    .page-wrapper .container-fluid>.page-titles,
    .page-wrapper .container-fluid> :not(.row) {
        animation: agUp .6s var(--ag-ease) both;
    }

    .page-wrapper .container-fluid>.row:not(.page-titles)>[class*="col-"] {
        animation: agUp .6s var(--ag-ease) both;
        animation-delay: calc(var(--i, 0) * 70ms);
    }

    .container-fluid>.row>[class*="col-"]:nth-child(1) {
        --i: 1;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(2) {
        --i: 2;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(3) {
        --i: 3;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(4) {
        --i: 4;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(5) {
        --i: 5;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(6) {
        --i: 6;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(7) {
        --i: 7;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(8) {
        --i: 8;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(9) {
        --i: 9;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(10) {
        --i: 10;
    }

    @media (prefers-reduced-motion: reduce) {

        *,
        *::before,
        *::after {
            animation: none !important;
            transition: none !important;
        }
    }
    </style>
    <!-- ADMIN-GLOW-CSS-END -->
    <!-- ADMIN-MOBILE-FIX-CSS-START -->
    <style>
    /* ===== BERANDA: konten di tengah-tengah (HP + desktop) ===== */
    .is-beranda {
        --jarak: 16px;
    }

    .is-beranda .page-wrapper .container-fluid {
        display: flex !important;
        flex-direction: column;
        min-height: calc(100vh - var(--topbar-h, 64px) - 70px);
        padding-top: 0 !important;
    }

    .is-beranda .page-wrapper .page-titles {
        margin: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        min-height: 0 !important;
        flex: 0 0 auto;
    }

    .is-beranda .page-wrapper .container-fluid>.page-titles+* {
        margin-top: auto !important;
    }

    .is-beranda .page-wrapper .container-fluid> :last-child {
        margin-bottom: auto !important;
    }

    .is-beranda .page-wrapper .container-fluid>.row:not(.page-titles)>[class*="col-"] {
        margin-bottom: var(--jarak) !important;
    }

    .is-beranda .page-wrapper .container-fluid>.row:not(.page-titles) {
        margin-bottom: 4px;
    }

    @media (max-width: 767px) {
        .is-beranda .page-wrapper .container-fluid {
            min-height: calc(100vh - var(--topbar-h, 64px) - 60px);
        }
    }
    </style>
    <!-- ADMIN-MOBILE-FIX-CSS-END -->
    <!-- SIDEBAR-ANIM-START -->
    <style>
    /* Animasi item sidebar saat hamburger diklik (desktop = sama kayak HP) */
    @keyframes sbItemIn {
        from {
            opacity: 0;
            transform: translateX(-28px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .sb-anim .left-sidebar #sidebarnav>li {
        animation: sbItemIn .35s ease both;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(1) {
        animation-delay: .10s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(2) {
        animation-delay: .25s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(3) {
        animation-delay: .40s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(4) {
        animation-delay: .55s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(5) {
        animation-delay: .70s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(6) {
        animation-delay: .85s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(7) {
        animation-delay: 1.00s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(8) {
        animation-delay: 1.15s;
    }

    /* latar sidebar diam, nggak ikut bergerak */
    @media (min-width: 768px) {
        .left-sidebar {
            background: #1b2330 !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sb-anim .left-sidebar #sidebarnav>li {
            animation: none !important;
        }
    }
    </style>
    <script>
    (function() {
        var timer;

        function jalan() {
            var w = document.getElementById('main-wrapper');
            if (!w) return;
            w.classList.remove('sb-anim');
            void w.offsetWidth; // restart animasi
            w.classList.add('sb-anim');
            clearTimeout(timer);
            timer = setTimeout(function() {
                w.classList.remove('sb-anim');
            }, 2200);
        }
        document.addEventListener('click', function(e) {
            if (e.target.closest && e.target.closest('#hamburgerToggle, .nav-toggler')) jalan();
        });
    })();
    </script>
    <!-- SIDEBAR-ANIM-END -->
    <!-- HAMBURGER-TENGAH-START -->
    <style>
    /* Hamburger desktop: rata tengah vertikal di header */
    @media (min-width: 768px) {
        html body header.topbar .navbar-collapse {
            align-items: center !important;
        }

        html body header.topbar .navbar-nav.float-left {
            align-items: center !important;
        }

        html body header.topbar .nav-link.sidebartoggler {
            display: flex !important;
            align-items: center !important;
            height: var(--topbar-h, 64px) !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            line-height: 1 !important;
        }

        html body header.topbar .hamburger-btn {
            margin: 0 !important;
        }
    }
    </style>
    <!-- HAMBURGER-TENGAH-END -->
    <link rel="stylesheet" href="{{ asset('css/animasi.css') }}?v={{ filemtime(public_path('css/animasi.css')) }}">
<style id="PROFIL-SMOOTH">
@keyframes profilMasuk {
  from { opacity: 0; translate: 0 -10px; scale: .95; }
  to   { opacity: 1; translate: 0 0;     scale: 1; }
}
.dropdown-menu.user-dd.show {
  transform-origin: top right;
  animation: profilMasuk .28s cubic-bezier(.2,.8,.2,1) both !important;
}
@media (prefers-reduced-motion: reduce) {
  .dropdown-menu.user-dd.show { animation: none !important; }
}
</style>
<style id="profil-radius-v2">
/* kotak profil: sudut membulat seperti kotak notifikasi */
.dropdown-menu.user-dd {
    border-radius: 8px !important;
    overflow: hidden !important;
}

@media (max-width: 767px) {
    .dropdown-menu.user-dd {
        border-radius: 12px !important;
    }
}
</style><style id="notif-hp-pas-v1">
@media (max-width: 767px) {
    /* kartu titik tiga jadi acuan posisi yang pasti untuk kotak notifikasi */
    html body header.topbar .navbar-collapse.dd-buka {
        will-change: transform;
    }

    /* kotak notifikasi: tepat di bawah kartu, rata kanan */
    html body header.topbar .navbar-collapse.dd-buka #notifDropdown.notif-dropdown {
        position: fixed !important;
        top: calc(100% + 8px) !important;
        right: 0 !important;
        left: auto !important;
        width: 280px !important;
        max-width: calc(100vw - 20px) !important;
        margin: 0 !important;
    }

    /* isi dibatasi supaya footer tetap kelihatan di layar pendek */
    html body header.topbar .navbar-collapse.dd-buka #notifDropdown .notif-body {
        max-height: max(120px, calc(100vh - var(--topbar-h, 54px) - 250px)) !important;
        overflow-y: auto !important;
    }
}
</style>
<style>
.dx { --dx-ease: cubic-bezier(.22, 1, .36, 1); }
.dx * { box-sizing: border-box; }
.dx-hero { position: relative; overflow: hidden; border-radius: 18px; padding: 26px 28px; color: #fff; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; background: linear-gradient(120deg, #1b2330, #27407a, #7c5cff, #27a9e3); background-size: 300% 300%; animation: dxBg 12s ease infinite, dxIn .7s var(--dx-ease) both; box-shadow: 0 14px 36px rgba(39, 64, 122, .35); }
.dx-blob { position: absolute; border-radius: 50%; filter: blur(2px); opacity: .22; background: #fff; animation: dxFloat 9s ease-in-out infinite; pointer-events: none; }
.dx-blob.b1 { width: 160px; height: 160px; right: -30px; top: -50px; }
.dx-blob.b2 { width: 90px; height: 90px; right: 28%; bottom: -30px; animation-delay: -3s; }
.dx-blob.b3 { width: 60px; height: 60px; left: 38%; top: 10px; animation-delay: -6s; }
.dx-hero h2 { margin: 6px 0 2px; font-weight: 800; font-size: 26px; color: #fff; position: relative; }
.dx-hero p { margin: 0; opacity: .85; font-size: 13px; position: relative; }
.dx-live { display: inline-flex; align-items: center; gap: 7px; font-size: 11px; font-weight: 700; letter-spacing: 2px; background: rgba(255, 255, 255, .16); padding: 4px 10px; border-radius: 20px; position: relative; }
.dx-live i { width: 8px; height: 8px; border-radius: 50%; background: #3dffb0; animation: dxPulse 1.6s ease-out infinite; }
.dx-clock { text-align: right; position: relative; }
.dx-clock #dxJam { font-size: 34px; font-weight: 800; letter-spacing: 2px; font-variant-numeric: tabular-nums; }
.dx-clock #dxTgl { font-size: 12px; opacity: .85; }
.dx-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 18px; }
.dx-stat { position: relative; overflow: hidden; border-radius: 16px; padding: 18px; color: #fff; background: linear-gradient(135deg, var(--c1), var(--c2)); box-shadow: 0 10px 26px rgba(31, 45, 61, .18); transition: transform .3s var(--dx-ease), box-shadow .3s ease; }
.dx-stat:hover { transform: translateY(-6px) scale(1.02); box-shadow: 0 18px 38px rgba(31, 45, 61, .28); }
.dx-stat::after { content: ""; position: absolute; width: 120px; height: 120px; right: -30px; bottom: -40px; border-radius: 50%; background: rgba(255, 255, 255, .16); transition: transform .5s var(--dx-ease); }
.dx-stat:hover::after { transform: scale(1.5); }
.dx-stat .ik { width: 44px; height: 44px; border-radius: 12px; background: rgba(255, 255, 255, .2); display: flex; align-items: center; justify-content: center; font-size: 20px; animation: dxBob 3.2s ease-in-out infinite; }
.dx-stat .nilai { margin-top: 14px; font-size: 26px; font-weight: 800; line-height: 1.1; font-variant-numeric: tabular-nums; word-break: break-all; }
.dx-stat .label { font-size: 12px; opacity: .9; letter-spacing: .5px; margin-top: 2px; }

.dx-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 16px; margin-top: 18px; }
.dx-card { background: #fff; border-radius: 16px; padding: 18px; box-shadow: 0 6px 22px rgba(31, 45, 61, .08); transition: transform .3s var(--dx-ease), box-shadow .3s ease; min-width: 0; }
.dx-card:hover { transform: translateY(-4px); box-shadow: 0 14px 32px rgba(31, 45, 61, .14); }
.dx-card h5 { margin: 0 0 12px; font-size: 14px; font-weight: 700; color: #1b2330; display: flex; align-items: center; gap: 8px; }
.dx-card h5 i { color: #27a9e3; }
.c8 { grid-column: span 8; } .c4 { grid-column: span 4; } .c6 { grid-column: span 6; } .c7 { grid-column: span 7; } .c5 { grid-column: span 5; } .c12 { grid-column: span 12; }
.dx-chart { position: relative; height: 270px; }
.dx-kosong { height: 100%; display: flex; align-items: center; justify-content: center; color: #a0a8b8; font-size: 13px; }

.dx-list { list-style: none; margin: 0; padding: 0; }
.dx-list li { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f0f2f6; font-size: 13px; }
.dx-list li:last-child { border-bottom: 0; }
.dx-list .kiri { min-width: 0; }
.dx-list .kode { font-weight: 700; color: #1b2330; }
.dx-list .waktu { font-size: 11px; color: #9aa3b5; }
.dx-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; color: #fff; white-space: nowrap; }
.dx-stok { width: 100%; }
.dx-stok .baris { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; }
.dx-bar { height: 7px; border-radius: 6px; background: #eef1f6; overflow: hidden; margin-bottom: 14px; }
.dx-bar span { display: block; height: 100%; width: 0; border-radius: 6px; transition: width 1.2s var(--dx-ease); }

.dx-rv { opacity: 0; transform: translateY(26px); transition: opacity .7s var(--dx-ease), transform .7s var(--dx-ease); transition-delay: var(--d, 0ms); }
.dx-rv.on { opacity: 1; transform: none; }

@keyframes dxBg { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
@keyframes dxFloat { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-18px, 22px); } }
@keyframes dxPulse { 0% { box-shadow: 0 0 0 0 rgba(61, 255, 176, .7); } 100% { box-shadow: 0 0 0 10px rgba(61, 255, 176, 0); } }
@keyframes dxBob { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-4px); } }
@keyframes dxIn { from { opacity: 0; transform: translateY(-14px); } to { opacity: 1; transform: none; } }

@media (max-width: 991px) { .dx-stats { grid-template-columns: repeat(2, 1fr); } .c8, .c4, .c6, .c7, .c5 { grid-column: span 12; } }
@media (max-width: 480px) { .dx-stats { grid-template-columns: 1fr 1fr; gap: 10px; } .dx-stat .nilai { font-size: 19px; } .dx-hero h2 { font-size: 20px; } .dx-clock #dxJam { font-size: 26px; } .dx-clock { text-align: left; } }
@media (prefers-reduced-motion: reduce) { .dx *, .dx *::before, .dx *::after { animation: none !important; transition: none !important; } .dx-rv { opacity: 1; transform: none; } }
</style>
<style>.thumb{width:56px;height:40px;object-fit:cover;border-radius:6px;background:#27407a;display:block}form.aksi{display:inline}.grafik{display:flex;align-items:flex-end;gap:10px;height:170px}.grafik div{flex:1;text-align:center}.grafik span{display:block;background:linear-gradient(#27a9e3,#7c5cff);border-radius:6px 6px 0 0;min-height:3px}@media(max-width:900px){.dx-stats{grid-template-columns:1fr}.c8,.c4{grid-column:span 12}}</style>
</head>
<body class="{{ request()->routeIs('admin.dashboard') ? 'is-beranda' : '' }}">
<div id="pageLoader"><div class="pl-logo"><img src="{{ asset('favicon.svg') }}" alt=""></div><div class="pl-brand">Ade Ahmad Maulana</div><div class="pl-sub">Mohon tunggu sebentar</div><div class="pl-bar"></div></div>
<div class="preloader"><div class="lds-ripple"><div class="lds-pos"></div><div class="lds-pos"></div></div></div>
<div id="main-wrapper">
<header class="topbar" data-navbarbg="skin5"><nav class="navbar top-navbar navbar-expand-md navbar-dark">
  <div class="navbar-header" data-logobg="skin5">
    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
    <a class="navbar-brand" href="{{ route('admin.dashboard') }}"><b class="logo-icon p-l-10"><img src="{{ asset('favicon.svg') }}" alt="Logo A" class="light-logo" width="32" height="32"></b><span class="logo-text" style="padding-left:8px;font-weight:700">Ade Ahmad Maulana</span></a>
  </div>
  <div class="navbar-collapse collapse" data-navbarbg="skin5">
    <ul class="navbar-nav float-left mr-auto"><li class="nav-item d-none d-md-block"><a class="nav-link sidebartoggler waves-effect waves-dark" href="javascript:void(0)" data-sidebartype="mini-sidebar" id="hamburgerToggle"><button class="hamburger-btn" id="hamburgerBtn" tabindex="-1" aria-label="Menu"><span class="hamburger-box"><span class="hamburger-line"></span><span class="hamburger-line"></span><span class="hamburger-line"></span></span></button></a></li></ul>
    <ul class="navbar-nav float-right">
      @php $notif = \App\Models\Message::latest('id')->take(5)->get(); @endphp
      <li class="nav-item" style="position:relative;margin-right:10px;display:flex;align-items:center">
        <div class="notif-bell-wrapper" id="notifBellWrapper">
          <a href="javascript:void(0)" id="notifBellBtn" class="nav-link waves-effect waves-dark" style="padding:0 8px" aria-label="Notifikasi"><i class="fas fa-bell" style="color:#fff;font-size:20px"></i>@if ($notif->count())<span class="notif-badge">{{ $notif->count() }}</span>@endif</a>
          <div class="notif-dropdown" id="notifDropdown">
            <div class="notif-header"><span>Pesan terbaru ({{ $notif->count() }})</span></div>
            <div class="notif-body">
              @forelse ($notif as $n)
                <a href="{{ route('admin.pesan') }}" style="display:block;padding:10px 16px;border-bottom:1px solid #f0f2f6;color:#1b2330"><b>{{ $n->nama }}</b><br><small>{{ \Illuminate\Support\Str::limit($n->pesan, 45) }}</small></a>
              @empty
                <div class="notif-empty">Belum ada pesan</div>
              @endforelse
            </div>
            <div class="notif-footer"><a href="{{ route('admin.pesan') }}"><i class="fas fa-envelope"></i> Lihat Semua Pesan</a></div>
          </div>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Akun"><i class="mdi mdi-account-circle font-24"></i></a>
        <div class="dropdown-menu dropdown-menu-right user-dd animated">
          <div class="d-flex no-block align-items-center p-3 bg-dark text-white mb-2">
            <i class="mdi mdi-account-circle" style="font-size:50px"></i>
            <div class="ml-2"><h4 class="mb-0">{{ auth()->user()->name }}</h4><p class="mb-0">{{ auth()->user()->email }}</p></div>
          </div>
          <a class="dropdown-item" href="#" onclick="event.preventDefault();document.getElementById('keluar').submit()"><i class="fa fa-power-off m-r-5 m-l-5"></i> Keluar</a>
        </div>
      </li>
    </ul>
  </div>
</nav></header>
<aside class="left-sidebar" data-sidebarbg="skin5"><div class="scroll-sidebar"><nav class="sidebar-nav"><ul id="sidebarnav" class="p-t-30">

@foreach ([
    ['admin.dashboard', 'admin.dashboard', 'mdi-view-dashboard', 'Dashboard'],
    ['admin.proyek.index', 'admin.proyek.*', 'mdi-folder', 'Proyek'],
    ['admin.pesan', 'admin.pesan', 'mdi-email', 'Pesan'],
    ['admin.blog.index', 'admin.blog.*', 'mdi-newspaper', 'Blog'],
    ['beranda', 'beranda', 'mdi-web', 'Lihat website']
] as [$rute, $pola, $ikon, $label])

  <li class="sidebar-item {{ request()->routeIs($pola) ? 'selected' : '' }}"><a class="sidebar-link waves-effect waves-dark sidebar-link {{ request()->routeIs($pola) ? 'active' : '' }}" href="{{ route($rute) }}"><i class="mdi {{ $ikon }}"></i><span class="hide-menu">{{ $label }}</span></a></li>
  @endforeach
  <li class="sidebar-item"><a class="sidebar-link waves-effect waves-dark" href="#" onclick="event.preventDefault();document.getElementById('keluar').submit()"><i class="mdi mdi-logout"></i><span class="hide-menu">Logout</span></a></li>
</ul></nav></div></aside>
<div class="page-wrapper"><div class="container-fluid">
  @if (session('sukses'))<div class="alert alert-success">{{ session('sukses') }}</div>@endif
  @foreach ($errors->all() as $e)<div class="alert alert-danger">{{ $e }}</div>@endforeach
@if (request()->routeIs('admin.dashboard'))
  <div class="row page-titles"><div class="col-md-5 align-self-center"><h4 class="text-themecolor">@yield('judul', 'Dashboard')</h4></div></div>
@endif
  @yield('isi')
</div>
<footer class="footer text-center">&copy; {{ date('Y') }} Ade Ahmad Maulana</footer>
</div>
</div>
<form id="keluar" method="post" action="{{ route('admin.logout') }}">@csrf</form>
<script src="{{ asset('backend/libs/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ asset('backend/libs/popper.js/dist/umd/popper.min.js') }}"></script>
<script src="{{ asset('backend/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('backend/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
<script src="{{ asset('backend/dist/js/waves.js') }}"></script>
<script src="{{ asset('backend/dist/js/sidebarmenu.js') }}"></script>
<script src="{{ asset('backend/dist/js/custom.min.js') }}"></script>
<script src="{{ asset('js/animasi.js') }}"></script>
<script>
addEventListener('load', () => document.getElementById('pageLoader').classList.add('pl-hide'));
$('#hamburgerToggle').on('click', function () { $('#hamburgerBtn').toggleClass('is-active'); });
$('#notifBellBtn').on('click', function (e) {
    e.stopPropagation();

    // Hilangkan angka notifikasi saat ikon lonceng diklik
    $('.notif-badge').addClass('d-none');

    // Tetap buka/tutup dropdown seperti sebelumnya
    $('#notifDropdown').toggleClass('show');
});
$(document).on('click', function (e) { if (!$(e.target).closest('#notifBellWrapper').length) $('#notifDropdown').removeClass('show'); });
</script>
@stack('scripts')
{{-- @include('partials.admin-hp') --}}
<script id="FIX-CELAH">
(function () {
    var bar = document.querySelector('header.topbar');
    var side = document.querySelector('.left-sidebar');
    if (!bar || !side) return;
    function pas() {
        if (window.innerWidth > 767) { side.style.removeProperty('top'); return; }
        var bawah = bar.getBoundingClientRect().bottom;
        side.style.setProperty('margin-top', '0', 'important');
        side.style.setProperty('top', bawah + 'px', 'important');
        var selisih = side.getBoundingClientRect().top - bawah;
        if (selisih) side.style.setProperty('top', (bawah - selisih) + 'px', 'important');
    }
    pas();
    window.addEventListener('load', pas);
    window.addEventListener('resize', pas);
    document.addEventListener('click', function () { setTimeout(pas, 50); }, true);
})();
</script>
<style id="FIX-LONCENG">
/* ikon orang dan titik tiga disembunyikan */
html body #main-wrapper header.topbar li.nav-item.dropdown,
html body #main-wrapper header.topbar .topbartoggler { display: none !important; }

@media (max-width: 767px) {
    html body #main-wrapper header.topbar .navbar-collapse,
    html body #main-wrapper header.topbar .navbar-collapse.dd-buka {
        display: flex !important;
        position: absolute !important;
        top: 0 !important;
        bottom: 0 !important;
        right: 12px !important;
        left: auto !important;
        width: auto !important;
        height: auto !important;
        align-items: center !important;
        padding: 0 !important;
        background: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
        animation: none !important;
        transform: none !important;
        will-change: auto !important;
        z-index: 1055 !important;
    }
    html body #main-wrapper header.topbar .navbar-collapse .navbar-nav {
        flex-direction: row !important;
        margin: 0 !important;
    }
    html body #main-wrapper header.topbar #notifDropdown.notif-dropdown {
        position: fixed !important;
        top: calc(var(--topbar-h, 62px) + 8px) !important;
        right: 10px !important;
        left: auto !important;
        width: 280px !important;
        max-width: calc(100vw - 20px) !important;
        margin: 0 !important;
    }
}
</style>
<style id="FIX-RAPI">
/* jarak tombol Tambah proyek dengan kotak tabel */
html body .page-wrapper .container-fluid .card { margin-top: 20px !important; }

/* tabel selalu selebar kotaknya */
html body .page-wrapper .card .card-body { width: 100% !important; overflow-x: auto !important; }
html body .page-wrapper .card table { display: table !important; width: 100% !important; min-width: 100% !important; }
html body .page-wrapper .card table thead { display: table-header-group !important; }
html body .page-wrapper .card table tbody { display: table-row-group !important; }
html body .page-wrapper .card table tr { display: table-row !important; }
html body .page-wrapper .card table th,
html body .page-wrapper .card table td { display: table-cell !important; }

/* nama dekat dengan logo A */
html body header.topbar .navbar-brand { justify-content: flex-start !important; }
html body header.topbar .navbar-brand .logo-icon { margin: 0 !important; padding-right: 0 !important; }
html body header.topbar .navbar-brand .logo-text { margin: 0 !important; padding-left: 2px !important; }
</style>
<style id="FIX-MENU">
@media (max-width: 767px) {
    html body .left-sidebar #sidebarnav { padding-top: 6px !important; }
    html body .left-sidebar #sidebarnav > li { margin: 0 !important; padding-top: 0 !important; padding-bottom: 0 !important; }
    html body .left-sidebar #sidebarnav > li > a.sidebar-link {
        height: auto !important;
        min-height: 0 !important;
        padding: 11px 16px !important;
        line-height: 22px !important;
    }
}
</style>
<script id="FIX-MENU-JS">
(function () {
    var wrap = document.getElementById('main-wrapper');
    var burger = document.querySelector('header.topbar .nav-toggler');
    if (!wrap || !burger) return;
    window.addEventListener('click', function (e) {
        if (window.innerWidth > 767 || !wrap.classList.contains('show-sidebar')) return;
        if (burger.contains(e.target) || e.target.closest('.left-sidebar a')) return;
        e.preventDefault();
        e.stopPropagation();
        burger.click();
    }, true);
})();
</script>
<style id="FIX-DESKTOP">
@media (min-width: 768px) {
    html body #main-wrapper .left-sidebar {
        width: 250px !important;
        transform: none !important;
        transition: transform .3s ease !important;
    }
    html body #main-wrapper .page-wrapper {
        margin-left: 250px !important;
        transition: margin-left .3s ease !important;
    }
    html body.menu-tutup #main-wrapper .left-sidebar { transform: translateX(-100%) !important; }
    html body.menu-tutup #main-wrapper .page-wrapper { margin-left: 0 !important; }
    html body #main-wrapper .left-sidebar .hide-menu { display: inline !important; opacity: 1 !important; }
    html body #main-wrapper .left-sidebar #sidebarnav { padding-top: 6px !important; }
    html body #main-wrapper .left-sidebar #sidebarnav > li > a.sidebar-link { padding: 11px 16px !important; }
    html body header.topbar .hamburger-btn { width: 42px; height: 42px; border-radius: 8px; }
    html body header.topbar .hamburger-btn.is-active { background: #ff6b3d !important; }
}
html body .page-wrapper img { max-width: 100%; }
html body .page-wrapper .form-control { max-width: 100%; }
html body .page-wrapper h1 { font-size: clamp(22px, 4vw, 34px); }
</style>
<script id="FIX-DESKTOP-JS">
(function () {
    var btn = document.getElementById('hamburgerBtn');
    var tog = document.getElementById('hamburgerToggle');
    if (!btn || !tog) return;
    function sinkron() {
        btn.classList.toggle('is-active', document.body.classList.contains('menu-tutup'));
    }
    window.addEventListener('click', function (e) {
        if (window.innerWidth <= 767 || !tog.contains(e.target)) return;
        e.preventDefault();
        e.stopPropagation();
        document.body.classList.toggle('menu-tutup');
        sinkron();
    }, true);
    sinkron();
})();
</script>
<script src="{{ asset('js/muncul.js') }}"></script>
<style id="ADMIN-LOGO-HP">
@media (max-width: 767px) {
    html body header.topbar .navbar-brand .logo-text { display: none !important; }
}
</style>
<script id="ADMIN-PESAN-ID">
(function () {
    function pesan(el) {
        var v = el.validity;
        if (v.valueMissing) {
            if (el.type === 'file') return 'Silakan pilih file.';
            if (el.type === 'checkbox') return 'Centang kotak ini untuk melanjutkan.';
            if (el.type === 'radio' || el.tagName === 'SELECT') return 'Silakan pilih salah satu.';
            return 'Kolom ini wajib diisi.';
        }
        if (v.typeMismatch && el.type === 'email') return 'Masukkan email yang benar, contoh: nama@gmail.com';
        if (v.typeMismatch && el.type === 'url') return 'Masukkan alamat web yang benar, contoh: https://contoh.com';
        if (v.typeMismatch || v.patternMismatch) return 'Format isian belum sesuai.';
        if (v.tooShort) return 'Isian minimal ' + el.minLength + ' karakter.';
        if (v.rangeUnderflow) return 'Nilai minimal ' + el.min + '.';
        if (v.rangeOverflow) return 'Nilai maksimal ' + el.max + '.';
        if (v.stepMismatch || v.badInput) return 'Masukkan nilai yang benar.';
        return '';
    }
    document.addEventListener('invalid', function (e) {
        e.target.setCustomValidity('');
        e.target.setCustomValidity(pesan(e.target));
    }, true);
    function reset(e) { if (e.target.setCustomValidity) e.target.setCustomValidity(''); }
    document.addEventListener('input', reset, true);
    document.addEventListener('change', reset, true);
})();
</script>
<script src="{{ asset('js/notif-admin.js') }}"></script>
</body>
</html>
