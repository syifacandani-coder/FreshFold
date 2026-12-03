<?php
require_once 'auth.php';
require_login();

$adminName = (string)($_SESSION['admin_name'] ?? 'Admin');
$letters = preg_split('//u', $adminName, -1, PREG_SPLIT_NO_EMPTY) ?: ['A'];
$adminInitial = mb_strtoupper(implode('', array_slice($letters, 0, 2)), 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>FreshFold — Sistem Laundri</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --green: #176b55;
            --dark: #10513f;
            --soft: #e8f5ef;
            --ink: #20332b;
            --muted: #7c8982;
            --line: #e7ede9;
            --bg: #f7f9f7;
            --white: #fff;
            --orange: #b97b24;
            --blue: #4777bd;
            --red: #c05e4e
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif
        }

        button,
        input,
        select {
            font: inherit
        }

        button {
            cursor: pointer
        }

        .app {
            display: flex;
            min-height: 100vh
        }

        .sidebar {
            width: 245px;
            flex-shrink: 0;
            background: #fff;
            border-right: 1px solid var(--line);
            padding: 25px 17px;
            display: flex;
            flex-direction: column
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 9px 32px
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: var(--green);
            color: white;
            display: grid;
            place-items: center;
            font-size: 22px
        }

        .brand-name {
            font: 800 21px Manrope, sans-serif;
            letter-spacing: -.8px
        }

        .brand-name span {
            color: var(--green)
        }

        .brand-sub {
            font-size: 12px;
            color: var(--muted);
            letter-spacing: 1px;
            margin-top: 2px
        }

        .nav-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.4px;
            color: #a0aaa4;
            margin: 12px 12px
        }

        .nav {
            display: grid;
            gap: 5px
        }

        .nav-btn {
            border: 0;
            background: transparent;
            color: #718078;
            text-align: left;
            padding: 13px 14px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 600
        }

        .nav-btn:hover,
        .nav-btn.active {
            background: var(--soft);
            color: var(--green)
        }

        .nav-btn span {
            display: inline-block;
            width: 28px;
            font-size: 16px
        }

        .side-bottom {
            margin-top: auto
        }

        .help {
            margin: 25px 4px 20px;
            padding: 15px;
            background: #f5f8f5;
            border: 1px solid var(--line);
            border-radius: 14px
        }

        .help b {
            font-size: 12px
        }

        .help p {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.6
        }

        .help button {
            width: 100%;
            background: white;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 9px;
            color: var(--green);
            font-size: 12px;
            font-weight: 700
        }

        .profile {
            border-top: 1px solid var(--line);
            padding: 17px 6px 0;
            display: flex;
            align-items: center;
            gap: 10px
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e5efe8;
            color: var(--green);
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 800
        }

        .profile b {
            font-size: 12px
        }

        .profile small {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-top: 3px
        }

        .main {
            flex: 1;
            min-width: 0
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 34px
        }

        .crumb {
            font-size: 12px;
            color: var(--muted)
        }

        .crumb b {
            color: var(--ink)
        }

        .date {
            background: var(--bg);
            padding: 10px 13px;
            border-radius: 9px;
            color: var(--muted);
            font-size: 12px
        }

        .content {
            max-width: 1450px;
            margin: auto;
            padding: 32px 34px 48px
        }

        .page {
            display: none
        }

        .page.active {
            display: block;
            animation: fade .2s ease
        }

        @keyframes fade {
            from {
                opacity: .5;
                transform: translateY(3px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px
        }

        h1 {
            font: 800 27px Manrope, sans-serif;
            letter-spacing: -.8px;
            margin: 0 0 7px
        }

        .sub {
            font-size: 13px;
            color: var(--muted);
            margin: 0;
            line-height: 1.6
        }

        .primary,
        .secondary {
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 12px;
            font-weight: 700
        }

        .primary {
            border: 0;
            background: var(--green);
            color: white;
            box-shadow: 0 5px 14px #176b5520
        }

        .primary:hover {
            background: var(--dark)
        }

        .secondary {
            border: 1px solid var(--line);
            background: white;
            color: var(--ink)
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 22px
        }

        .stat,
        .panel {
            background: white;
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 8px 28px #203e3008
        }

        .stat {
            padding: 19px
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600
        }

        .stat-icon {
            width: 35px;
            height: 35px;
            border-radius: 11px;
            background: var(--soft);
            color: var(--green);
            display: grid;
            place-items: center;
            font-size: 17px
        }

        .stat-value {
            font: 800 24px Manrope, sans-serif;
            letter-spacing: -.7px;
            margin: 15px 0 6px
        }

        .stat-note {
            font-size: 12px;
            color: var(--muted)
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(260px, .8fr);
            gap: 18px
        }

        .panel {
            padding: 21px;
            min-width: 0
        }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px
        }

        .panel-title {
            font: 800 15px Manrope, sans-serif;
            margin: 0
        }

        .panel-sub {
            font-size: 12px;
            color: var(--muted);
            margin-top: 5px
        }

        .panel-head.collapsible { cursor: pointer; user-select: none; margin-bottom: 0; border-radius: 10px }
        .panel-head.collapsible:focus-visible { outline: 2px solid var(--green); outline-offset: 4px }
        .panel-head.collapsible .chev { font-size: 16px; color: var(--muted); transition: transform .2s; flex-shrink: 0 }
        .panel-head.collapsible.open { margin-bottom: 18px }
        .panel-head.collapsible.open .chev { transform: rotate(180deg) }
        .panel-head.collapsible:hover .chev { color: var(--green) }
        .detail-count { font: 700 11px Manrope, sans-serif; color: var(--green); background: var(--soft); border-radius: 999px; padding: 2px 9px; margin-left: 6px; vertical-align: middle }
        .detail-count:empty { display: none }

        .link {
            border: 0;
            background: transparent;
            color: var(--green);
            font-weight: 700;
            font-size: 12px
        }

        .table-wrap {
            overflow-x: auto
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 590px
        }

        th {
            text-align: left;
            font-size: 12px;
            color: #98a29c;
            padding: 0 10px 12px;
            border-bottom: 1px solid var(--line);
            white-space: nowrap
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #f0f3f1;
            font-size: 13px;
            white-space: nowrap
        }

        tr:last-child td {
            border-bottom: 0
        }

        .order-id {
            font-weight: 800;
            color: var(--green)
        }

        .customer {
            font-weight: 700;
            font-size: 12px
        }

        .muted {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 9px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700
        }

        .status:before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor
        }

        .wait {
            background: #fff3df;
            color: var(--orange)
        }

        .process {
            background: #eaf2ff;
            color: var(--blue)
        }

        .done {
            background: #e8f5ed;
            color: #28764e
        }

        .taken {
            background: #eee;
            color: #68716c
        }

        .unpaid {
            background: #fff0ed;
            color: var(--red)
        }

        .quick {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px
        }

        .quick button {
            border: 1px solid var(--line);
            background: white;
            text-align: left;
            border-radius: 12px;
            padding: 14px
        }

        .quick button:hover {
            border-color: #b6d6c4
        }

        .quick .emoji {
            font-size: 19px;
            margin-bottom: 10px
        }

        .quick b {
            display: block;
            font-size: 12px
        }

        .quick small {
            display: block;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
            margin-top: 5px
        }

        .progress-list {
            display: grid;
            gap: 16px
        }

        .progress-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 8px;
            font-size: 12px
        }

        .progress-bar {
            grid-column: 1/-1;
            height: 7px;
            background: #eef2ef;
            border-radius: 9px;
            overflow: hidden
        }

        .fill {
            height: 100%;
            background: var(--green);
            border-radius: 9px
        }

        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px
        }

        .field,
        .select {
            width: 100%;
            border: 1px solid #e1e9e3;
            background: white;
            border-radius: 10px;
            padding: 12px;
            color: var(--ink);
            outline: none;
            font-size: 12px
        }

        .field:focus,
        .select:focus {
            border-color: #83b59b;
            box-shadow: 0 0 0 3px #176b5510
        }

        .search {
            flex: 1;
            min-width: 200px
        }

        .filter-select {
            width: auto;
            min-width: 155px
        }

        .form-panel {
            max-width: 900px
        }

        .form-title {
            font: 800 13px Manrope, sans-serif;
            margin: 3px 0 16px
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px
        }

        .form-group {
            display: grid;
            gap: 8px
        }

        .form-group label {
            font-size: 12px;
            font-weight: 700;
            color: #53625a
        }

        .form-group.full {
            grid-column: 1/-1
        }

        .spacer {
            height: 27px
        }

        .price-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f2f8f4;
            border: 1px solid #dfede3;
            border-radius: 12px;
            padding: 17px;
            margin-top: 22px
        }

        .price-box span {
            font-size: 12px;
            color: #66776d;
            line-height: 1.7
        }

        .price-box strong {
            font: 800 22px Manrope, sans-serif;
            color: var(--green)
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 21px
        }

        .tracking-hero {
            background: linear-gradient(125deg, #125640, #208064);
            color: white;
            border-radius: 18px;
            padding: 30px;
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            gap: 15px;
            overflow: hidden
        }

        .tracking-hero h2 {
            font: 800 25px Manrope, sans-serif;
            margin: 0 0 10px
        }

        .tracking-hero p {
            color: #d3e9df;
            font-size: 12px;
            line-height: 1.7;
            max-width: 400px
        }

        .tracking-form {
            display: flex;
            gap: 8px;
            max-width: 430px
        }

        .tracking-form input {
            border: 0;
            border-radius: 9px;
            padding: 13px;
            min-width: 0;
            flex: 1;
            font-size: 12px
        }

        .tracking-form button {
            border: 0;
            border-radius: 9px;
            background: #e4f4e9;
            color: var(--dark);
            padding: 0 15px;
            font-size: 12px;
            font-weight: 800
        }

        .laundry-emoji {
            display: grid;
            place-items: center;
            font-size: 85px
        }

        .timeline {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            margin: 25px 0
        }

        .step {
            position: relative;
            text-align: center;
            padding-top: 29px;
            font-size: 12px;
            color: #9aa59e
        }

        .step:before {
            content: '';
            position: absolute;
            top: 0;
            left: calc(50% - 9px);
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #e9eeeb;
            border: 4px solid #e9eeeb;
            z-index: 2
        }

        .step:after {
            content: '';
            position: absolute;
            top: 8px;
            left: 50%;
            width: 100%;
            height: 3px;
            background: #e9eeeb
        }

        .step:last-child:after {
            display: none
        }

        .step.complete {
            color: var(--green);
            font-weight: 700
        }

        .step.complete:before {
            background: var(--green);
            border-color: #d8eee1
        }

        .step.complete:after {
            background: var(--green)
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px
        }

        .info-tile {
            background: #f8faf8;
            border: 1px solid var(--line);
            border-radius: 11px;
            padding: 14px
        }

        .info-tile span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 7px
        }

        .info-tile b {
            font-size: 12px
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 28px 12px;
            font-size: 12px
        }

        .toast {
            position: fixed;
            right: 22px;
            bottom: 22px;
            background: #203b30;
            color: white;
            padding: 13px 17px;
            border-radius: 10px;
            box-shadow: 0 10px 30px #0002;
            font-size: 12px;
            opacity: 0;
            transform: translateY(10px);
            pointer-events: none;
            transition: .2s;
            z-index: 50
        }

        .toast.show {
            opacity: 1;
            transform: none
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: #14251e70;
            display: none;
            place-items: center;
            padding: 20px;
            z-index: 40
        }

        .modal-backdrop.show {
            display: grid
        }

        .modal {
            background: white;
            border-radius: 17px;
            padding: 24px;
            width: min(100%, 430px);
            max-height: 92vh;
            overflow: auto
        }

        .modal h3 {
            font: 800 19px Manrope, sans-serif;
            margin: 0 0 7px
        }

        .modal p {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.5
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 20px
        }

        .mobile-menu {
            display: none
        }

        @media(max-width:1050px) {
            .sidebar {
                width: 215px
            }

            .content {
                padding: 26px 22px
            }

            .topbar {
                padding: 0 22px
            }

            .stats {
                grid-template-columns: repeat(2, 1fr)
            }

            .layout {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:700px) {
            .sidebar {
                position: fixed;
                z-index: 35;
                inset: 0 auto 0 0;
                width: 250px;
                transform: translateX(-105%);
                transition: .25s;
                box-shadow: 10px 0 35px #0001
            }

            .sidebar.open {
                transform: none
            }

            .mobile-menu {
                display: inline-block;
                border: 1px solid var(--line);
                background: white;
                border-radius: 8px;
                padding: 8px;
                margin-right: 10px
            }

            .topbar {
                height: 65px;
                padding: 0 14px
            }

            .content {
                padding: 23px 13px
            }

            .heading {
                align-items: flex-start
            }

            h1 {
                font-size: 22px
            }

            .heading .primary {
                padding: 10px;
                font-size: 12px
            }

            .stat {
                padding: 14px
            }

            .stat-value {
                font-size: 20px
            }

            .stat-top {
                font-size: 12px
            }

            .stat-icon {
                width: 30px;
                height: 30px
            }

            .panel {
                padding: 15px
            }

            .form-grid {
                grid-template-columns: 1fr
            }

            .form-group.full {
                grid-column: auto
            }

            .tracking-hero {
                grid-template-columns: 1fr;
                padding: 22px
            }

            .laundry-emoji {
                display: none
            }

            .tracking-form {
                flex-direction: column
            }

            .tracking-form button {
                padding: 13px
            }

            .info-grid {
                grid-template-columns: 1fr
            }

            .step {
                font-size: 12px
            }

            .date {
                display: none
            }
        }

        .cat {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700
        }

        .cat-Aset { background: #e8f5ed; color: #28764e }
        .cat-Kewajiban { background: #fff0ed; color: var(--red) }
        .cat-Ekuitas { background: #f2eaff; color: #8a65bb }
        .cat-Pendapatan { background: #eaf2ff; color: var(--blue) }
        .cat-Beban { background: #fff3df; color: var(--orange) }

        .btn-sm {
            border: 1px solid var(--line);
            background: white;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
            color: var(--ink)
        }

        .btn-sm:hover { border-color: #b6d6c4 }
        .btn-sm.danger { color: var(--red) }
        .btn-sm.danger:hover { border-color: #e8c3bc; background: #fff7f5 }
        .btn-sm:disabled { opacity: .4; cursor: default }

        .canceled { background: #f1f1f1; color: #8a8f8c }
        .row-actions { display: flex; gap: 6px; flex-wrap: wrap; align-items: center }
        .pager { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; padding: 14px 4px 2px; font-size: 12px; color: var(--muted) }
        .modal.wide { width: min(100%, 580px); max-height: 92vh; overflow: auto }
        .pay-box { border: 1px solid var(--line); border-radius: 12px; padding: 14px; margin-top: 14px; background: #fafcfb }
        .pay-box h4 { margin: 0 0 10px; font: 800 13px Manrope, sans-serif }
        .pay-sum { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 10px }
        .pay-sum div { background: white; border: 1px solid var(--line); border-radius: 10px; padding: 9px 10px; font-size: 12px; color: var(--muted) }
        .pay-sum b { display: block; font-size: 14px; color: var(--ink); margin-top: 3px }
        .pay-hist { display: grid; gap: 6px; margin-bottom: 10px }
        .pay-hist div { display: flex; justify-content: space-between; align-items: center; gap: 8px; font-size: 12px; background: white; border: 1px solid var(--line); border-radius: 9px; padding: 7px 10px }
        .pay-form { display: grid; grid-template-columns: 1.2fr 1fr 1fr; gap: 8px }
        .alert-item { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--line); font-size: 12px; flex-wrap: wrap }
        .alert-item:last-child { border-bottom: 0 }
        .alert-item .grow { flex: 1; min-width: 160px }
        .tabs { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 16px }
        .tab { border: 1px solid var(--line); background: white; border-radius: 10px; padding: 9px 14px; font-size: 12px; font-weight: 700; color: var(--muted) }
        .tab.active { background: var(--soft); color: var(--green); border-color: #b6d6c4 }
        .num { text-align: right; white-space: nowrap }
        .jr-head td { background: #f4f9f6; font-weight: 700 }
        .tag { display: inline-block; font-size: 12px; padding: 2px 7px; border-radius: 20px; background: #eef2ef; color: var(--muted); margin-left: 6px; font-weight: 700 }
        .jr-total td { font-weight: 800; border-top: 2px solid var(--line) }
        .jr-lines td { padding: 4px 4px }
        @media(max-width:700px) { .pay-form { grid-template-columns: 1fr } .pay-sum { grid-template-columns: 1fr } }


        .suggest {
            position: absolute;
            left: 0;
            right: 0;
            top: calc(100% + 4px);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            box-shadow: 0 10px 30px #0002;
            z-index: 20;
            max-height: 230px;
            overflow: auto
        }

        .suggest button {
            display: block;
            width: 100%;
            text-align: left;
            border: 0;
            background: transparent;
            padding: 10px 12px;
            font-size: 12px;
            color: var(--ink)
        }

        .suggest button + button { border-top: 1px solid #f0f3f1 }
        .suggest button:hover { background: var(--soft) }
        .suggest small { display: block; color: var(--muted); font-size: 12px; margin-top: 3px }

        .cust-hint {
            font-size: 12px;
            line-height: 1.6;
            padding: 10px 12px;
            border-radius: 10px;
            background: #f5f8f5;
            border: 1px solid var(--line);
            color: var(--muted)
        }

        .cust-hint.ok { background: #e8f5ed; border-color: #cfe8d9; color: #28764e }
        .cust-hint.new { background: #fff3df; border-color: #f1dfbd; color: var(--orange) }
        .cust-hint button { border: 0; background: transparent; color: inherit; font-weight: 700; text-decoration: underline; padding: 0 0 0 6px; font-size: 12px }

        .step.current:after { background: #e9eeeb }
        .step.current:before { box-shadow: 0 0 0 4px #176b5522 }
        .track-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap }
        .track-code { font: 800 22px Manrope, sans-serif; letter-spacing: -.5px; color: var(--green) }
        .track-msg { font-size: 12px; color: var(--muted); margin-top: 6px; line-height: 1.6 }
        .track-badges { display: flex; gap: 8px; flex-wrap: wrap }
        .monthnav{display:inline-flex;align-items:center;gap:6px;margin-right:6px}
        .monthnav-label{min-width:128px;text-align:center;font-weight:600;font-size:13px;color:var(--ink)}
        .monthnav .btn-sm.on{background:var(--soft);color:var(--green)}
    </style>
</head>

<body>
    <div class="app">
        <aside class="sidebar" id="sidebar">
            <div class="brand">
                <div class="brand-mark">✦</div>
                <div>
                    <div class="brand-name">fresh<span>fold</span></div>
                    <div class="brand-sub">LAUNDRY MANAGEMENT</div>
                </div>
            </div>
            <div class="nav-label">HARIAN</div>
            <nav class="nav">
                <button class="nav-btn active" data-page="dashboard"><span>▦</span>Dashboard</button>
                <button class="nav-btn" data-page="new-order"><span>＋</span>Buat Pesanan</button>
                <button class="nav-btn" data-page="orders"><span>▤</span>Data Pesanan</button>
                <button class="nav-btn" data-page="tracking"><span>⌕</span>Cek Status Laundry</button>
                <button class="nav-btn" data-page="customers"><span>♙</span>Pelanggan</button>
            </nav>
            <div class="nav-label" style="margin-top:22px">KEUANGAN</div>
            <nav class="nav">
                <button class="nav-btn" onclick="setJrTab('cash');navigate('journal')"><span>₪</span>Mutasi Kas</button>
                <button class="nav-btn" data-page="reports"><span>▥</span>Laporan Penjualan</button>
                <button class="nav-btn" data-page="journal"><span>∑</span>Jurnal &amp; Akuntansi</button>
                <button class="nav-btn" data-page="coa"><span>▤</span>Daftar Akun (COA)</button>
            </nav>
            <div class="nav-label" style="margin-top:22px">DATA MASTER</div>
            <nav class="nav">
                <button class="nav-btn" data-page="services"><span>✧</span>Layanan &amp; Harga</button>
                <button class="nav-btn" data-page="employees"><span>♧</span>Karyawan</button>
            </nav>
            <div class="nav-label" style="margin-top:22px">PENGATURAN</div>
            <nav class="nav">
                <button class="nav-btn" data-page="admins"><span>♙</span>Data Admin</button>
                <button class="nav-btn" onclick="logout()" style="color:var(--red)"><span>⎋</span>Keluar</button>
            </nav>
            <div class="side-bottom">
                <div class="help"><b>Butuh bantuan?</b>
                    <p>Kelola pesanan laundry jadi lebih mudah dan teratur.</p><button
                        onclick="toast('Hubungi admin FreshFold untuk bantuan.')">Pusat Bantuan ↗</button>
                </div>
                <div class="profile">
                    <div class="avatar"><?= htmlspecialchars($adminInitial, ENT_QUOTES, 'UTF-8') ?></div>
                    <div><b><?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?></b><small>Administrator</small></div>
                </div>
            </div>
        </aside>
        <main class="main">
            <header class="topbar">
                <div><button class="mobile-menu" id="mobileMenu">☰</button><span class="crumb">Workspace / <b
                            id="breadcrumb">Dashboard</b></span></div>
                <div class="date" id="todayDate"></div>
            </header>
            <div class="content">
                <section class="page active" id="page-dashboard">
                    <div class="heading">
                        <div>
                            <h1>Selamat pagi, Admin! 👋</h1>
                            <p class="sub" id="dashSub">Ini ringkasan aktivitas laundry kamu bulan ini.</p>
                        </div><button class="primary" onclick="navigate('new-order')">＋ Buat Pesanan Baru</button>
                    </div>
                    <div class="stats">
                        <div class="stat">
                            <div class="stat-top">Total Pesanan <span class="stat-icon">▤</span></div>
                            <div class="stat-value" id="statTotal">0</div>
                            <div class="stat-note">Pesanan masuk bulan ini</div>
                        </div>
                        <div class="stat">
                            <div class="stat-top">Sedang Diproses <span class="stat-icon"
                                    style="background:#eaf2ff;color:#5588ce">◷</span></div>
                            <div class="stat-value" id="statProcess">0</div>
                            <div class="stat-note">Belum selesai (bulan ini)</div>
                        </div>
                        <div class="stat">
                            <div class="stat-top">Siap Diambil <span class="stat-icon"
                                    style="background:#fff3df;color:#bd812e">✓</span></div>
                            <div class="stat-value" id="statReady">0</div>
                            <div class="stat-note">Menunggu pelanggan (bulan ini)</div>
                        </div>
                        <div class="stat">
                            <div class="stat-top">Pendapatan Dibayar <span class="stat-icon"
                                    style="background:#f2eaff;color:#8a65bb">↗</span></div>
                            <div class="stat-value" id="statRevenue">Rp0</div>
                            <div class="stat-note">Uang diterima bulan ini</div>
                        </div>
                    </div>
                    <div class="panel" style="margin-bottom:18px">
                        <div class="panel-head">
                            <div>
                                <h3 class="panel-title">Perlu Perhatian <span id="alertCount" class="tag"></span> <button class="btn-sm" type="button" onclick="openPickupReminders()" style="margin-left:8px">Pengingat Pengambilan</button></h3>
                                <div class="panel-sub">Pesanan terlambat, belum diambil, atau belum lunas</div>
                            </div>
                        </div>
                        <div id="alertsList"></div>
                    </div>
                    <div class="layout">
                        <div class="panel">
                            <div class="panel-head">
                                <div>
                                    <h3 class="panel-title">Pesanan Terbaru</h3>
                                    <div class="panel-sub">Transaksi laundry bulan ini</div>
                                </div><button class="link" onclick="navigate('orders')">Lihat semua →</button>
                            </div>
                            <div class="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>NO. PESANAN</th>
                                            <th>PELANGGAN</th>
                                            <th>LAYANAN</th>
                                            <th>TOTAL</th>
                                            <th>STATUS</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recentOrders"></tbody>
                                </table>
                            </div>
                        </div>
                        <div style="display:grid;gap:18px;align-content:start">
                            <div class="panel">
                                <div class="panel-head">
                                    <div>
                                        <h3 class="panel-title">Akses Cepat</h3>
                                        <div class="panel-sub">Menu yang sering digunakan</div>
                                    </div>
                                </div>
                                <div class="quick"><button onclick="navigate('new-order')">
                                        <div class="emoji">🧺</div><b>Pesanan Baru</b><small>Catat laundry masuk</small>
                                    </button><button onclick="navigate('orders')">
                                        <div class="emoji">📋</div><b>Kelola Pesanan</b><small>Perbarui status</small>
                                    </button><button onclick="navigate('tracking')">
                                        <div class="emoji">🔎</div><b>Cek Status</b><small>Lacak pesanan</small>
                                    </button><button onclick="navigate('reports')">
                                        <div class="emoji">📈</div><b>Laporan</b><small>Ringkasan transaksi</small>
                                    </button></div>
                            </div>
                            <div class="panel">
                                <div class="panel-head">
                                    <div>
                                        <h3 class="panel-title">Ringkasan Status</h3>
                                        <div class="panel-sub">Komposisi pesanan bulan ini</div>
                                    </div>
                                </div>
                                <div class="progress-list" id="statusSummary"></div>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="page" id="page-orders">
                    <div class="heading">
                        <div>
                            <h1>Data Pesanan</h1>
                            <p class="sub">Kelola semua transaksi laundry dalam satu tempat.</p>
                        </div><button class="primary" onclick="navigate('new-order')">＋ Pesanan Baru</button>
                    </div>
                    <div class="panel">
                        <div class="filters"><input class="field search" id="orderSearch"
                                placeholder="⌕ Cari nomor pesanan atau nama pelanggan..."><select
                                class="select filter-select" id="statusFilter">
                                <option value="all">Semua Status</option>
                                <option>Menunggu Proses</option>
                                <option>Sedang Diproses</option>
                                <option>Selesai</option>
                                <option>Sudah Diambil</option>
                                <option>Dibatalkan</option>
                            </select><select class="select filter-select" id="payFilter">
                                <option value="all">Semua Pembayaran</option>
                                <option value="Lunas">Lunas</option>
                                <option value="Belum">Belum Lunas</option>
                            </select><div class="monthnav" data-scope="ord"><button type="button" class="btn-sm" title="Bulan sebelumnya" onclick="shiftMonth('ord',-1)">&#8249;</button><span class="monthnav-label"></span><button type="button" class="btn-sm" title="Bulan berikutnya" onclick="shiftMonth('ord',1)">&#8250;</button><button type="button" class="btn-sm" onclick="setMonth('ord',null)">Semua bulan</button></div><input class="field" type="date" id="ordFrom" title="Dari tanggal masuk" style="max-width:150px"><input
                                class="field" type="date" id="ordTo" title="Sampai tanggal masuk" style="max-width:150px"><button
                                class="secondary" type="button" onclick="resetOrderFilters()">Reset</button></div>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>NO. PESANAN</th>
                                        <th>PELANGGAN</th>
                                        <th>LAYANAN</th>
                                        <th>BERAT</th>
                                        <th>TOTAL</th>
                                        <th>STATUS LAUNDRY</th>
                                        <th>PEMBAYARAN</th>
                                        <th>AKSI</th>
                                    </tr>
                                </thead>
                                <tbody id="allOrders"></tbody>
                            </table>
                        </div>
                        <div class="pager" id="ordersPager"></div>
                    </div>
                </section>
                <section class="page" id="page-new-order">
                    <div class="heading">
                        <div>
                            <h1>Buat Pesanan Baru</h1>
                            <p class="sub">Masukkan detail pelanggan dan layanan laundry.</p>
                        </div>
                    </div>
                    <div class="panel form-panel">
                        <form id="orderForm">
                            <h3 class="form-title">Informasi Pelanggan</h3>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="orderPhone">Nomor HP *</label>
                                    <div style="position:relative">
                                        <input class="field" id="orderPhone" inputmode="tel" maxlength="15" autocomplete="off" required
                                            placeholder="Nomor lengkap, atau 3-4 digit terakhir">
                                        <div class="suggest" id="phoneSuggest" style="display:none"></div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="orderName">Nama pelanggan *</label>
                                    <input class="field" id="orderName" maxlength="100" required autocomplete="off" placeholder="Contoh: Rina Putri">
                                </div>
                                <div class="form-group full">
                                    <div class="cust-hint" id="customerHint"></div>
                                </div>
                            </div>
                            <div class="spacer"></div>
                            <h3 class="form-title">Detail Layanan</h3>
                            <div class="form-grid">
                                <select class="select" id="serviceType">
                                    <option value="">Memuat layanan...</option>
                                </select>
                                <div class="form-group"><label for="weight">Berat pakaian (kg) *</label><input
                                        class="field" id="weight" type="number" min="0.1" step="0.1" required
                                        placeholder="Contoh: 3"></div>
                                <div class="form-group"><label for="orderDate">Tanggal masuk *</label><input
                                        class="field" id="orderDate" type="date" required></div>
                                <div class="form-group"><label for="dueDate">Estimasi selesai *</label><input
                                        class="field" id="dueDate" type="date" required></div>
                                <div class="form-group full"><label for="orderNotes">Catatan (opsional)</label><input
                                        class="field" id="orderNotes" placeholder="Contoh: pisahkan pakaian putih">
                                </div>
                            </div>
                            <div class="form-grid" style="margin-top:14px">
                                <div class="form-group"><label for="orderPayNow">Pembayaran</label>
                                    <select class="select" id="orderPayNow" onchange="toggleOrderPayMethod()">
                                        <option value="Belum">Bayar nanti (saat pengambilan)</option>
                                        <option value="Lunas">Lunas sekarang (di awal)</option>
                                    </select></div>
                                <div class="form-group" id="orderPayMethodWrap" style="display:none"><label for="orderPayMethod">Metode pembayaran</label>
                                    <select class="select" id="orderPayMethod"><option>Tunai</option><option>Transfer</option><option>QRIS</option></select></div>
                            </div>
                            <div class="price-box"><span>Estimasi total pembayaran<br><small id="priceDetail">Pilih
                                        layanan dan masukkan berat pakaian.</small></span><strong
                                    id="priceTotal">Rp0</strong></div>
                            <div class="form-actions"><button type="button" class="secondary"
                                    onclick="navigate('orders')">Batal</button><button type="submit"
                                    class="primary">Simpan Pesanan ↗</button></div>
                        </form>
                    </div>
                </section>
                <section class="page" id="page-tracking">
                    <div class="heading">
                        <div>
                            <h1>Cek Status Laundry</h1>
                            <p class="sub">Lacak proses laundry dengan nomor pesanan.</p>
                        </div>
                    </div>
                    <div class="tracking-hero">
                        <div>
                            <h2>Pakaian bersih, hati tenang.</h2>
                            <p>Masukkan nomor pesanan yang diberikan oleh admin untuk melihat status pengerjaan laundry kamu.</p>
                            <form class="tracking-form" id="trackingForm" autocomplete="off"><input id="trackingId"
                                    placeholder="Contoh: LD-001" required><button type="submit">Lacak Pesanan</button>
                            </form>
                        </div>
                        <div class="laundry-emoji">🧺</div>
                    </div>
                    <div id="trackingResult" style="margin-top:20px"></div>
                </section>

                <section class="page" id="page-customers">
                    <div class="heading">
                        <div>
                            <h1>Data Pelanggan</h1>
                            <p class="sub">Tambah, ubah, atau hapus data pelanggan.</p>
                        </div>
                    </div>
                    <div class="panel form-panel" style="margin-bottom:18px">
                        <form id="customerForm">
                            <h3 class="form-title" id="custFormTitle">Tambah Pelanggan</h3>
                            <input type="hidden" id="custId">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="custName">Nama *</label>
                                    <input class="field" id="custName" required maxlength="100" placeholder="Contoh: Rina Putri">
                                </div>
                                <div class="form-group">
                                    <label for="custPhone">Nomor HP *</label>
                                    <input class="field" id="custPhone" required maxlength="20" inputmode="tel" placeholder="Contoh: 081234567890">
                                </div>
                            </div>
                            <div style="margin-top:14px;display:flex;gap:8px">
                                <button class="primary" type="submit">Simpan Pelanggan</button>
                                <button class="secondary" type="button" id="custCancel" style="display:none" onclick="resetCustomerForm()">Batal</button>
                            </div>
                        </form>
                    </div>
                    <div class="panel">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr><th>ID</th><th>NAMA</th><th>NOMOR HP</th><th>TERDAFTAR</th><th>AKSI</th></tr>
                                </thead>
                                <tbody id="customerTable">
                                    <tr><td colspan="5" class="empty">Memuat data pelanggan...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                <section class="page" id="page-employees">
                    <div class="heading">
                        <div>
                            <h1>Data Karyawan</h1>
                            <p class="sub">Kelola data staff dan pekerja laundry.</p>
                        </div>
                    </div>
                    <div class="panel form-panel" style="margin-bottom:18px">
                        <form id="employeeForm">
                            <h3 class="form-title" id="empFormTitle">Tambah Karyawan</h3>
                            <input type="hidden" id="empId">
                            <div class="form-grid">
                                <div class="form-group"><label for="empName">Nama *</label>
                                    <input class="field" id="empName" required maxlength="100" placeholder="Nama karyawan"></div>
                                <div class="form-group"><label for="empPhone">Nomor HP * (maks. 12 karakter)</label>
                                    <input class="field" id="empPhone" required maxlength="12" inputmode="tel" placeholder="08xxxxxxxxxx"></div>
                                <div class="form-group"><label for="empPosition">Jabatan *</label>
                                    <input class="field" id="empPosition" required maxlength="50" placeholder="Contoh: Washer, Kasir"></div>
                                <div class="form-group"><label for="empHire">Tanggal masuk *</label>
                                    <input class="field" id="empHire" type="date" required></div>
                                <div class="form-group"><label for="empStatus">Status</label>
                                    <select class="select" id="empStatus"><option>Aktif</option><option>Nonaktif</option></select></div>
                            </div>
                            <div style="margin-top:14px;display:flex;gap:8px">
                                <button class="primary" type="submit">Simpan Karyawan</button>
                                <button class="secondary" type="button" id="empCancel" style="display:none" onclick="resetEmployeeForm()">Batal</button>
                            </div>
                        </form>
                    </div>
                    <div class="panel">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr><th>ID</th><th>NAMA KARYAWAN</th><th>NOMOR HP</th><th>JABATAN</th><th>TANGGAL MASUK</th><th>STATUS</th><th>AKSI</th></tr>
                                </thead>
                                <tbody id="employeeTable">
                                    <tr><td colspan="7" class="empty">Memuat data karyawan...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                <section class="page" id="page-services">
                    <div class="heading">
                        <div>
                            <h1>Data Layanan</h1>
                            <p class="sub">Atur layanan dan harga. Perubahan harga hanya berlaku untuk pesanan baru.</p>
                        </div>
                    </div>
                    <div class="panel form-panel" style="margin-bottom:18px">
                        <form id="serviceForm">
                            <h3 class="form-title" id="svcFormTitle">Tambah Layanan</h3>
                            <input type="hidden" id="svcId">
                            <div class="form-grid">
                                <div class="form-group"><label for="svcName">Nama layanan *</label>
                                    <input class="field" id="svcName" required maxlength="100" placeholder="Contoh: Cuci Kering"></div>
                                <div class="form-group"><label for="svcPrice">Harga per satuan (Rp) *</label>
                                    <input class="field" id="svcPrice" type="number" min="1" step="any" required placeholder="7000"></div>
                                <div class="form-group"><label for="svcUnit">Satuan *</label>
                                    <input class="field" id="svcUnit" required maxlength="20" value="kg" placeholder="kg / pcs"></div>
                                <div class="form-group"><label for="svcDesc">Keterangan</label>
                                    <input class="field" id="svcDesc" placeholder="Contoh: Estimasi 3 hari"></div>
                            </div>
                            <div style="margin-top:14px;display:flex;gap:8px">
                                <button class="primary" type="submit">Simpan Layanan</button>
                                <button class="secondary" type="button" id="svcCancel" style="display:none" onclick="resetServiceForm()">Batal</button>
                            </div>
                        </form>
                    </div>
                    <div class="panel">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr><th>ID</th><th>NAMA LAYANAN</th><th>HARGA</th><th>SATUAN</th><th>KETERANGAN</th><th>AKSI</th></tr>
                                </thead>
                                <tbody id="serviceTable">
                                    <tr><td colspan="6" class="empty">Memuat data layanan...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                    <section class="page" id="page-coa">
                        <div class="heading">
                            <div>
                                <h1>Chart of Accounts</h1>
                                <p class="sub">Kelola daftar akun keuangan FreshFold dari tabel <b>coa</b>.</p>
                            </div>
                            <div style="display:flex;gap:9px;flex-wrap:wrap">
                                <button class="secondary" onclick="cetakCoa()">🖨 Cetak COA</button>
                                <button class="primary" onclick="showCoaForm()">＋ Tambah Akun</button>
                            </div>
                        </div>

                        <div class="stats" id="coaStats">
                            <div class="stat"><div class="stat-top">Total Akun</div><div class="stat-value" id="coaTotal">0</div><div class="stat-note">Seluruh akun tercatat</div></div>
                            <div class="stat"><div class="stat-top">Aset</div><div class="stat-value" id="coaAset">0</div><div class="stat-note">Saldo normal Debit</div></div>
                            <div class="stat"><div class="stat-top">Kewajiban &amp; Ekuitas</div><div class="stat-value" id="coaKewEk">0</div><div class="stat-note">Saldo normal Kredit</div></div>
                            <div class="stat"><div class="stat-top">Pendapatan &amp; Beban</div><div class="stat-value" id="coaPenBeb">0</div><div class="stat-note">Akun laba rugi</div></div>
                        </div>

                        <div class="panel form-panel" id="coaForm" style="display:none;margin-bottom:18px">
                            <h3 class="form-title" id="coaFormTitle">Tambah Akun</h3>
                            <input type="hidden" id="oldCoaCode">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="coaCode">Kode Akun *</label>
                                    <input class="field" type="text" id="coaCode" maxlength="20" placeholder="Contoh: 1-1100">
                                </div>
                                <div class="form-group">
                                    <label for="coaName">Nama Akun *</label>
                                    <input class="field" type="text" id="coaName" maxlength="100" placeholder="Contoh: Kas">
                                </div>
                                <div class="form-group">
                                    <label for="coaCategory">Kategori *</label>
                                    <select class="select" id="coaCategory">
                                        <option value="Aset">Aset</option>
                                        <option value="Kewajiban">Kewajiban</option>
                                        <option value="Ekuitas">Ekuitas</option>
                                        <option value="Pendapatan">Pendapatan</option>
                                        <option value="Beban">Beban</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="coaBalance">Saldo Normal *</label>
                                    <select class="select" id="coaBalance">
                                        <option value="Debit">Debit</option>
                                        <option value="Kredit">Kredit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="button" class="secondary" onclick="hideCoaForm()">Batal</button>
                                <button type="button" class="primary" onclick="saveCoa()">Simpan Akun</button>
                            </div>
                        </div>

                        <div class="panel">
                            <div class="filters">
                                <input class="field search" id="coaSearch" placeholder="⌕ Cari kode atau nama akun...">
                                <select class="select filter-select" id="coaFilter">
                                    <option value="all">Semua Kategori</option>
                                    <option>Aset</option>
                                    <option>Kewajiban</option>
                                    <option>Ekuitas</option>
                                    <option>Pendapatan</option>
                                    <option>Beban</option>
                                </select>
                            </div>
                            <div class="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>KODE AKUN</th>
                                            <th>NAMA AKUN</th>
                                            <th>KATEGORI</th>
                                            <th>SALDO NORMAL</th>
                                            <th>AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody id="coaTable">
                                        <tr><td colspan="5" class="empty">Memuat data COA...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                    <section class="page" id="page-admins">
                        <div class="heading">
                            <div>
                                <h1>Data Admin</h1>
                                <p class="sub">Tambah admin, ganti password, atau hapus akun.</p>
                            </div>
                        </div>
                        <div class="panel form-panel" style="margin-bottom:18px">
                            <form id="adminForm" autocomplete="off">
                                <h3 class="form-title">Tambah Admin</h3>
                                <div class="form-grid">
                                    <div class="form-group"><label for="admName">Nama lengkap *</label>
                                        <input class="field" id="admName" required maxlength="100" placeholder="Contoh: Dewi Kasir"></div>
                                    <div class="form-group"><label for="admUser">Username *</label>
                                        <input class="field" id="admUser" required maxlength="50" autocomplete="off" placeholder="huruf/angka, min. 3"></div>
                                    <div class="form-group"><label for="admPass">Password * (min. 6 karakter)</label>
                                        <input class="field" id="admPass" type="password" required minlength="6" autocomplete="new-password"></div>
                                </div>
                                <div style="margin-top:14px"><button class="primary" type="submit">Tambah Admin</button></div>
                            </form>
                        </div>
                        <div class="panel">
                            <div class="table-wrap">
                                <table>
                                    <thead><tr><th>ID</th><th>NAMA</th><th>USERNAME</th><th>DIBUAT</th><th>AKSI</th></tr></thead>
                                    <tbody id="adminTable"><tr><td colspan="5" class="empty">Memuat data admin...</td></tr></tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                    <section class="page" id="page-reports">
                        <div class="heading">
                            <div>
                                <h1>Laporan Ringkas</h1>
                                <p class="sub">Ringkasan transaksi dan pembayaran laundry.</p>
                            </div><button class="secondary" onclick="exportCSV()">↓ Unduh CSV</button>
                        </div>
                        <div class="panel" style="margin-bottom:18px">
                            <div class="filters" style="margin-bottom:0">
                                <div class="monthnav" data-scope="rep"><button type="button" class="btn-sm" title="Bulan sebelumnya" onclick="shiftMonth('rep',-1)">&#8249;</button><span class="monthnav-label"></span><button type="button" class="btn-sm" title="Bulan berikutnya" onclick="shiftMonth('rep',1)">&#8250;</button><button type="button" class="btn-sm" onclick="setMonth('rep',null)">Semua bulan</button></div>
                                <input class="field" type="date" id="repFrom" title="Dari tanggal" style="max-width:160px">
                                <input class="field" type="date" id="repTo" title="Sampai tanggal masuk" style="max-width:160px">
                                <select class="select filter-select" id="repPay">
                                    <option value="all">Semua Pembayaran</option>
                                    <option value="Lunas">Lunas</option>
                                    <option value="Belum">Belum Lunas</option>
                                </select>
                                <button class="secondary" type="button" onclick="resetReportFilters()">Reset</button>
                            </div>
                        </div>
                        <div class="stats">
                            <div class="stat">
                                <div class="stat-top">Total Transaksi</div>
                                <div class="stat-value" id="reportOrders">0</div>
                                <div class="stat-note">Pesanan (tidak termasuk batal)</div>
                            </div>
                            <div class="stat">
                                <div class="stat-top">Pendapatan Dibayar</div>
                                <div class="stat-value" id="reportPaid">Rp0</div>
                                <div class="stat-note" id="reportPaidNote">Pembayaran diterima</div>
                            </div>
                            <div class="stat">
                                <div class="stat-top">Belum Dibayar</div>
                                <div class="stat-value" id="reportUnpaid">Rp0</div>
                                <div class="stat-note">Sisa tagihan</div>
                            </div>
                            <div class="stat">
                                <div class="stat-top">Berat Laundry</div>
                                <div class="stat-value" id="reportWeight">0 kg</div>
                                <div class="stat-note">Total pakaian tercatat</div>
                            </div>
                        </div>
                        <div class="panel" style="margin-bottom:18px">
                            <div class="panel-head">
                                <div>
                                    <h3 class="panel-title">Omset</h3>
                                    <div class="panel-sub"><b>Omset</b> = nilai pesanan masuk (tanggal masuk). <b>Diterima</b> = uang yang benar-benar dibayar (tanggal bayar). Pesanan batal tidak dihitung.</div>
                                </div>
                                <div class="tabs" id="omsetTabs" style="margin-bottom:0">
                                    <button class="tab active" data-m="day" onclick="setOmset('day')">Harian</button>
                                    <button class="tab" data-m="week" onclick="setOmset('week')">Mingguan</button>
                                    <button class="tab" data-m="month" onclick="setOmset('month')">Bulanan</button>
                                    <button class="tab" data-m="year" onclick="setOmset('year')">Tahunan</button>
                                </div>
                            </div>
                            <div class="stats" id="omsetStats" style="margin-bottom:16px"></div>
                            <div id="omsetChart" style="display:flex;align-items:flex-end;gap:4px;height:130px;padding:0 2px 6px;border-bottom:1px solid var(--line);margin-bottom:14px;overflow-x:auto"></div>
                            <div class="table-wrap">
                                <table>
                                    <thead><tr><th>PERIODE</th><th class="num">PESANAN</th><th class="num">OMSET</th><th class="num">DITERIMA</th></tr></thead>
                                    <tbody id="omsetTable"></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-head collapsible" id="reportDetailHead" role="button" tabindex="0" aria-expanded="false" aria-controls="reportDetailBody" onclick="toggleReportDetail()" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleReportDetail()}">
                                <div>
                                    <h3 class="panel-title">Rincian Pesanan <span class="detail-count" id="reportDetailCount"></span></h3>
                                    <div class="panel-sub">Sesuai filter tanggal dan pembayaran &middot; klik untuk <span id="reportDetailHint">menampilkan</span></div>
                                </div>
                                <span class="chev" aria-hidden="true">&#9662;</span>
                            </div>
                            <div id="reportDetailBody" hidden>
                            <div class="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>NO. PESANAN</th>
                                            <th>PELANGGAN</th>
                                            <th>TANGGAL MASUK</th>
                                            <th>LAYANAN</th>
                                            <th>BERAT</th>
                                            <th>TOTAL</th>
                                            <th>DIBAYAR</th>
                                            <th>PEMBAYARAN</th>
                                        </tr>
                                    </thead>
                                    <tbody id="reportTable"></tbody>
                                </table>
                            </div>
                            <div class="pager" id="reportPager"></div>
                            </div>
                        </div>
                    </section>
                    <section class="page" id="page-journal">
                        <div class="heading">
                            <div>
                                <h1>Jurnal &amp; Laporan Keuangan</h1>
                                <p class="sub">Pembayaran pesanan otomatis masuk jurnal: Debit Kas/Bank, Kredit Pendapatan Usaha.</p>
                            </div>
                            <div style="display:flex;gap:9px;flex-wrap:wrap">
                                <button class="secondary" onclick="syncJournals()">⟳ Sinkronkan pembayaran lama</button>
                                <button class="secondary" onclick="printMonthlyReport()">Laporan Bulanan</button><button class="secondary" onclick="exportJournalExcel()">⬇ Unduh Excel</button><button class="secondary" onclick="printJournalTab()">🖨 Cetak</button>
                                <button class="primary" onclick="showJournalForm()">＋ Jurnal Manual</button>
                            </div>
                        </div>

                        <div class="panel form-panel" id="journalForm" style="display:none;margin-bottom:18px">
                            <h3 class="form-title">Jurnal Manual</h3>
                            <div class="form-grid">
                                <div class="form-group"><label for="jfDate">Tanggal *</label><input class="field" type="date" id="jfDate"></div>
                                <div class="form-group"><label for="jfDesc">Keterangan *</label><input class="field" id="jfDesc" maxlength="200" placeholder="Contoh: Bayar listrik November"></div>
                            </div>
                            <div class="table-wrap" style="margin-top:12px">
                                <table>
                                    <thead><tr><th>AKUN</th><th>DEBIT</th><th>KREDIT</th><th></th></tr></thead>
                                    <tbody id="jfLines" class="jr-lines"></tbody>
                                    <tfoot><tr class="jr-total"><td>Total <span id="jfBalance" class="tag"></span></td><td id="jfDebit">Rp0</td><td id="jfCredit">Rp0</td><td></td></tr></tfoot>
                                </table>
                            </div>
                            <div class="form-actions">
                                <button type="button" class="secondary" onclick="addJrLine()">＋ Baris</button>
                                <button type="button" class="secondary" onclick="hideJournalForm()">Batal</button>
                                <button type="button" class="primary" onclick="saveJournal()">Simpan Jurnal</button>
                            </div>
                        </div>

                        <div class="panel">
                            <div class="filters">
                                <div class="monthnav" data-scope="jr"><button type="button" class="btn-sm" title="Bulan sebelumnya" onclick="shiftMonth('jr',-1)">&#8249;</button><span class="monthnav-label"></span><button type="button" class="btn-sm" title="Bulan berikutnya" onclick="shiftMonth('jr',1)">&#8250;</button><button type="button" class="btn-sm" onclick="setMonth('jr',null)">Semua bulan</button></div>
                                <input class="field" type="date" id="jrFrom" style="max-width:160px" title="Dari tanggal">
                                <input class="field" type="date" id="jrTo" style="max-width:160px" title="Sampai tanggal">
                                <button class="secondary" type="button" onclick="renderJournalTab()">Terapkan</button>
                                <select class="select filter-select" id="jrLedgerAcc" style="display:none" onchange="renderJournalTab()"></select>
                                <select class="select filter-select" id="jrCashAcc" style="display:none" onchange="renderJournalTab()"></select>
                                <button class="primary" type="button" id="jrCashAdd" style="display:none" onclick="openCashForm()">+ Catat Mutasi Kas</button>
                            </div>
                            <div class="tabs" id="jrTabs">
                                <button class="tab active" data-tab="journal" onclick="setJrTab('journal')">Jurnal Umum</button>
                                <button class="tab" data-tab="ledger" onclick="setJrTab('ledger')">Buku Besar</button>
                                <button class="tab" data-tab="pl" onclick="setJrTab('pl')">Laba Rugi</button>
                                <button class="tab" data-tab="balance" onclick="setJrTab('balance')">Neraca</button>
                                <button class="tab" data-tab="cash" onclick="setJrTab('cash')">Mutasi Kas</button>
                            </div>
                            <div class="table-wrap" id="jrContent"></div>
                        </div>
                    </section>
            </div>
        </main>
    </div>
    <div class="modal-backdrop" id="manageModal">
        <div class="modal wide">
            <h3>Kelola Pesanan</h3>
            <p id="manageInfo"></p>
            <input type="hidden" id="manageId">
            <div class="form-group" style="margin-top:14px">
                <label for="manageStatus">Status laundry</label>
                <select class="select" id="manageStatus">
                    <option>Menunggu Proses</option>
                    <option>Sedang Diproses</option>
                    <option>Selesai</option>
                    <option>Sudah Diambil</option>
                    <option>Dibatalkan</option>
                </select>
            </div>
            <div class="pay-box">
                <h4>Pembayaran</h4>
                <div class="pay-sum" id="paySummary"></div>
                <div class="pay-hist" id="payHistory"></div>
                <div id="payFormWrap">
                    <div class="pay-form" style="grid-template-columns:1fr 1fr">
                        <select class="select" id="payMethod"><option>Tunai</option><option>Transfer</option><option>QRIS</option></select>
                        <input class="field" id="payDate" type="date">
                    </div>
                    <div style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap">
                        <button type="button" class="primary" id="payLunasBtn" onclick="settleRemaining()">Terima Pembayaran Lunas</button>
                    </div>
                </div>
            </div>
            <div class="modal-actions" style="flex-wrap:wrap">
                <button type="button" class="secondary" onclick="printReceiptFromManage()">🖨 Cetak Struk</button>
                <button type="button" class="secondary" onclick="sendReceiptFromManage()">💬 Kirim Struk</button>
                <button type="button" class="secondary" onclick="sendReadyFromManage()">🔔 Info Siap</button>
                <button type="button" class="secondary" onclick="manageEdit()">Edit Data Pesanan</button>
                <button type="button" class="secondary" style="color:var(--red)" onclick="manageDelete()">Hapus Pesanan</button>
                <button type="button" class="secondary" onclick="closeManage()">Tutup</button>
                <button type="button" class="primary" id="manageSave" onclick="saveManage()">Simpan Status</button>
            </div>
        </div>
    </div>
    <div class="modal-backdrop" id="pickupModal">
        <div class="modal wide">
            <h3>Pengingat Pengambilan</h3>
            <p>Laundry yang sudah selesai tapi belum diambil. Klik Kirim untuk membuka WhatsApp dengan pesan pengingat.</p>
            <div style="margin:10px 0"><label for="pkDays" style="font-size:13px">Tampilkan yang sudah selesai lebih dari </label><select class="select" id="pkDays" style="display:inline-block;width:auto" onchange="renderPickupList()"><option value="0">0 hari (semua)</option><option value="2" selected>2 hari</option><option value="4">4 hari</option><option value="7">7 hari</option></select></div>
            <div id="pkList" style="max-height:52vh;overflow:auto"></div>
            <div class="modal-actions"><button type="button" class="secondary" onclick="document.getElementById('pickupModal').classList.remove('show')">Tutup</button></div>
        </div>
    </div>
    <div class="modal-backdrop" id="cashModal">
        <div class="modal">
            <h3>Catat Mutasi Kas</h3>
            <p>Masuk otomatis ke jurnal dan saldo kas.</p>
            <div class="form-grid" style="margin-top:12px">
                <div class="form-group"><label for="cmType">Jenis</label><select class="select" id="cmType" onchange="cashFormType()"><option value="out">Kas Keluar (pengeluaran)</option><option value="in">Kas Masuk (di luar pesanan)</option><option value="move">Pindah Kas / Bank</option></select></div>
                <div class="form-group"><label for="cmDate">Tanggal *</label><input class="field" id="cmDate" type="date"></div>
                <div class="form-group"><label for="cmAcc" id="cmAccLbl">Dari akun</label><select class="select" id="cmAcc"></select></div>
                <div class="form-group"><label for="cmOpp" id="cmOppLbl">Untuk keperluan</label><select class="select" id="cmOpp"></select></div>
                <div class="form-group"><label for="cmAmt">Nominal (Rp) *</label><input class="field" id="cmAmt" type="number" min="1" step="any" placeholder="0"></div>
                <div class="form-group"><label for="cmDesc">Keterangan *</label><input class="field" id="cmDesc" maxlength="150" placeholder="Contoh: Beli deterjen"></div>
            </div>
            <div class="modal-actions">
                <button type="button" class="secondary" onclick="closeCashForm()">Batal</button>
                <button type="button" class="primary" onclick="saveCashForm()">Simpan</button>
            </div>
        </div>
    </div>
    <div class="modal-backdrop" id="editOrderModal">
        <div class="modal wide">
            <h3>Edit Pesanan</h3>
            <p id="editInfo"></p>
            <input type="hidden" id="editOrderId">
            <div class="form-grid" style="margin-top:12px">
                <div class="form-group"><label for="editCustomer">Pelanggan</label><select class="select" id="editCustomer"></select></div>
                <div class="form-group"><label for="editService">Layanan</label><select class="select" id="editService"></select></div>
                <div class="form-group"><label for="editWeight">Berat / jumlah *</label><input class="field" id="editWeight" type="number" min="0.1" step="0.1"></div>
                <div class="form-group"><label for="editDate">Tanggal masuk *</label><input class="field" id="editDate" type="date"></div>
                <div class="form-group"><label for="editDue">Estimasi selesai *</label><input class="field" id="editDue" type="date"></div>
                <div class="form-group"><label>Total baru</label><div class="field" id="editTotal" style="font-weight:800">Rp0</div></div>
            </div>
            <div class="modal-actions">
                <button type="button" class="secondary" onclick="closeEdit()">Batal</button>
                <button type="button" class="primary" id="editSave" onclick="saveEditOrder()">Simpan Perubahan</button>
            </div>
        </div>
    </div>
    <div class="modal-backdrop" id="pwModal">
        <div class="modal">
            <h3>Ganti Password</h3>
            <p id="pwInfo"></p>
            <input type="hidden" id="pwAdminId">
            <div class="form-group" id="pwCurrentWrap" style="margin-top:12px"><label for="pwCurrent">Password saat ini</label>
                <input class="field" id="pwCurrent" type="password" autocomplete="current-password"></div>
            <div class="form-group" style="margin-top:12px"><label for="pwNew">Password baru (min. 6 karakter)</label>
                <input class="field" id="pwNew" type="password" autocomplete="new-password"></div>
            <div class="modal-actions">
                <button type="button" class="secondary" onclick="closePw()">Batal</button>
                <button type="button" class="primary" onclick="savePw()">Simpan Password</button>
            </div>
        </div>
    </div>
    <div class="modal-backdrop" id="receiptModal">
        <div class="modal">
            <h3>Pesanan Berhasil Dibuat ✅</h3>
            <p>Kirim struk ke WhatsApp pelanggan?</p>
            <div id="receiptPreview" style="background:#f2f8f4;border:1px solid #dfede3;border-radius:12px;padding:14px;font-size:12px;line-height:1.7;white-space:pre-wrap;margin-top:12px;max-height:42vh;overflow:auto"></div>
            <div class="modal-actions" style="flex-wrap:wrap">
                <button type="button" class="secondary" onclick="closeReceipt()">Lewati</button>
                <button type="button" class="secondary" onclick="receiptOrder && printReceipt(receiptOrder)">🖨 Cetak Struk</button>
                <button type="button" class="secondary" onclick="receiptOrder && copyMessage(receiptText(receiptOrder))">📋 Salin Pesan</button>
                <button type="button" class="primary" onclick="sendReceiptFromModal()">💬 Kirim ke WhatsApp</button>
            </div>
        </div>
    </div>
    <div class="modal-backdrop" id="readyModal">
        <div class="modal" style="max-height:92vh;overflow:auto">
            <h3>Laundry Sudah Siap 🧺</h3>
            <p>Kirim pemberitahuan ke pelanggan, lengkap dengan pilihan metode pembayaran, nomor rekening, dan QRIS.</p>
            <div id="readyPreview" style="background:#f2f8f4;border:1px solid #dfede3;border-radius:12px;padding:14px;font-size:12px;line-height:1.7;white-space:pre-wrap;margin-top:12px"></div>
            <div id="qrisBox" style="margin-top:14px;text-align:center">
                <img id="qrisImg" src="" alt="QRIS FreshFold" style="max-width:190px;width:100%;border:1px solid var(--line);border-radius:12px;padding:8px;background:#fff" onerror="this.parentNode.style.display='none'">
                <div class="muted" style="margin-top:8px">WhatsApp tidak bisa melampirkan gambar otomatis. Setelah chat terbuka, lampirkan gambar QRIS ini secara manual
                    (<a href="#" id="qrisDownload" download="qris-freshfold.jpeg" style="color:var(--green);font-weight:700">unduh QRIS</a>).</div>
            </div>
            <div class="modal-actions" style="flex-wrap:wrap">
                <button type="button" class="secondary" onclick="closeReady()">Lewati</button>
                <button type="button" class="secondary" onclick="readyOrder && copyMessage(readyText(readyOrder))">📋 Salin Pesan</button>
                <button type="button" class="primary" onclick="sendReadyFromModal()">💬 Kirim ke WhatsApp</button>
            </div>
        </div>
    </div>
    <div class="toast" id="toast"></div>

    <script>
        // Jika sesi habis (API membalas 401), kembali ke halaman login
        const _origFetch = window.fetch;
        window.fetch = async (...args) => {
            const res = await _origFetch(...args);
            if (res.status === 401) location.href = 'login.php';
            return res;
        };

        function logout() {
            if (confirm('Yakin ingin keluar dari FreshFold?')) location.href = 'logout.php';
        }

        const rupiah = n => new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(n);
        const iso = d => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
        const today = new Date(),
            future = new Date();
        future.setDate(future.getDate() + 2);

        document.getElementById('todayDate').textContent = new Intl.DateTimeFormat('id-ID', {
            weekday: 'short',
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        }).format(today);
        document.getElementById('orderDate').value = iso(today);
        document.getElementById('dueDate').value = iso(future);

        let orders = [];
        let customers = [];
        let employees = [];
        let services = [];
        let journalReady = true;
        let selectedCustomerId = null;
        let nameAutoFilled = false;

        // AMBIL DATA DATABASE
        async function loadDatabaseData() {
            try {
                let response = await fetch('api.php?action=get_data');
                let data = await response.json();

                if (data.success) {
                    // 1. Set orders
                    orders = data.orders.map(o => ({
                        dbId: Number(o.id),
                        id: o.id_str,
                        name: o.name,
                        phone: o.phone,
                        service: o.service,
                        weight: Number(o.weight),
                        total: Number(o.total),
                        date: o.date ? o.date.split(' ')[0] : '',
                        due: o.due,
                        status: o.status === 'Menunggu' ? 'Menunggu Proses' : o.status,
                        payment: o.payment || 'Belum Lunas',
                        paid: Number(o.paid || 0),
                        payments: o.payments || [],
                        customerId: Number(o.customer_id),
                        serviceId: Number(o.service_id)
                    }));

                    // 2. Karyawan, layanan
                    employees = data.employees || [];
                    services = data.services || [];
                    journalReady = data.journal !== false;
                    renderEmployees();
                    renderServices();
                    fillServiceSelects();
                    // 3. Render elemen lainnya
                    renderDashboard();
                    renderOrders();
                    renderReports();
                    updatePrice();
                    // Pelanggan
                    customers = data.customers || [];
                    renderCustomers();
                    // segarkan tampilan yang sedang terbuka
                    if (document.getElementById('manageModal').classList.contains('show')) {
                        const mo = orders.find(x => x.dbId === Number(document.getElementById('manageId').value));
                        if (mo) fillManage(mo, false);
                    }
                    if (currentTrackId && document.getElementById('page-tracking').classList.contains('active')) {
                        const tr = orders.find(x => x.dbId === currentTrackId);
                        if (tr) renderTracking(tr, tr.id);
                    }
                }
            } catch (err) {
                console.error("Gagal memuat data dari database:", err);
            }
        }

        const statuses = ['Menunggu Proses', 'Sedang Diproses', 'Selesai', 'Sudah Diambil'];
        const cls = s => ({
            'Menunggu Proses': 'wait',
            'Sedang Diproses': 'process',
            'Selesai': 'done',
            'Sudah Diambil': 'taken',
            'Dibatalkan': 'canceled'
        } [s] || 'wait');
        const dateFmt = d => d ? new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        }).format(new Date(d + 'T00:00:00')) : '-';
        const esc = s => String(s).replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        } [c]));
        const badge = s => `<span class="status ${cls(s)}">${esc(s)}</span>`;
        const payBadge = s => `<span class="status ${s === 'Lunas' ? 'done' : (s === 'Sebagian' ? 'process' : 'unpaid')}">${s === 'Sebagian' ? 'DP / Sebagian' : esc(s)}</span>`;

        function toast(msg) {
            let el = document.getElementById('toast');
            el.textContent = msg;
            el.classList.add('show');
            clearTimeout(window.toastTimer);
            window.toastTimer = setTimeout(() => el.classList.remove('show'), 2600);
        }

        function navigate(page) {
            document.querySelectorAll('.page').forEach(p => p.classList.toggle('active', p.id === 'page-' + page));
            document.querySelectorAll('.nav-btn[data-page]').forEach(b => b.classList.toggle('active', b.dataset.page === page));
            let labels = {
                dashboard: 'Dashboard',
                orders: 'Data Pesanan',
                'new-order': 'Buat Pesanan',
                customers: 'Data Pelanggan',
                employees: 'Data Karyawan',
                services: 'Layanan & Harga',
                coa: 'Daftar Akun (COA)',
                admins: 'Data Admin',
                tracking: 'Cek Status Laundry',
                reports: 'Laporan Penjualan',
                journal: 'Jurnal & Akuntansi'
            };
            document.getElementById('breadcrumb').textContent = labels[page] || 'Dashboard';
            document.getElementById('sidebar').classList.remove('open');
            if (page === 'dashboard') renderDashboard();
            if (page === 'orders') renderOrders();
            if (page === 'reports') renderReports(true);
            if (page === 'admins') loadAdmins();
            if (page === 'journal') loadJournalPage();
            if (page === 'coa') {
                loadCoa();
            }
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        document.querySelectorAll('.nav-btn[data-page]').forEach(b => b.addEventListener('click', () => navigate(b.dataset.page)));
        document.getElementById('mobileMenu').onclick = () => document.getElementById('sidebar').classList.toggle('open');

        const todayIso = () => iso(new Date());
        const dayDiff = (a, b) => Math.round((new Date(a + 'T00:00:00') - new Date(b + 'T00:00:00')) / 86400000);
        const remainOf = o => (o.status === 'Dibatalkan' ? 0 : Math.max(0, o.total - o.paid));
        const ORD_SIZE = 15;
        let ordPage = 1;

        function buildAlerts() {
            const t = todayIso(), list = [];
            orders.forEach(o => {
                if (o.status === 'Dibatalkan') return;
                const due = String(o.due || '').split(' ')[0];
                if (['Menunggu Proses', 'Sedang Diproses'].includes(o.status) && due) {
                    const late = dayDiff(t, due);
                    if (late > 0) list.push({ lv: 1, tag: 'Terlambat', cls: 'unpaid', o, txt: `Lewat estimasi ${late} hari (${dateFmt(due)})` });
                    else if (late === 0) list.push({ lv: 2, tag: 'Jatuh tempo hari ini', cls: 'wait', o, txt: 'Target selesai hari ini' });
                }
                if (o.status === 'Selesai') {
                    const late = due ? dayDiff(t, due) : 0;
                    list.push({ lv: late > 2 ? 2 : 3, tag: 'Belum diambil', cls: 'process', o, txt: (late > 0 ? `Siap sejak ${late} hari lalu` : 'Siap diambil') + (o.payment !== 'Lunas' ? `, sisa ${rupiah(remainOf(o))}` : '') });
                }
                if (o.status === 'Sudah Diambil' && o.payment !== 'Lunas') {
                    list.push({ lv: 2, tag: 'Belum lunas', cls: 'unpaid', o, txt: `Sudah diambil, sisa ${rupiah(remainOf(o))}` });
                }
            });
            return list.sort((a, b) => a.lv - b.lv);
        }

        function renderAlerts() {
            const list = buildAlerts();
            document.getElementById('alertCount').textContent = list.length;
            const box = document.getElementById('alertsList');
            if (!list.length) {
                box.innerHTML = '<div class="empty">Semua aman, tidak ada pesanan yang perlu ditindaklanjuti 🎉</div>';
                return;
            }
            box.innerHTML = list.slice(0, 8).map(a => `<div class="alert-item"><span class="status ${a.cls}">${esc(a.tag)}</span><div class="grow"><b>${esc(a.o.id)}</b> • ${esc(a.o.name)}<div class="muted">${esc(a.txt)}</div></div>${a.tag === 'Belum diambil' ? `<button class="btn-sm" onclick="remindPickup(${a.o.dbId})">Ingatkan</button>` : ''}<button class="btn-sm" onclick="openManage(${a.o.dbId})">Kelola</button></div>`).join('') +
                (list.length > 8 ? `<div class="muted" style="padding-top:10px">dan ${list.length - 8} lainnya. Lihat di Data Pesanan.</div>` : '');
        }

        // Dashboard hanya menampilkan data bulan berjalan. Data lama tetap tersimpan di database
        // dan tetap bisa dilihat di menu Pesanan, Laporan, dan Jurnal.
        function curMonthKey() {
            const d = new Date();
            return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
        }
        function inMonth(dateStr, key) {
            return String(dateStr || '').split(' ')[0].slice(0, 7) === key;
        }
        let dashMonth = curMonthKey();

        // ---- Navigasi bulan (Data Pesanan, Laporan, Jurnal) ----
        const MONTHS_ID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const MN = { ord: { from: 'ordFrom', to: 'ordTo', render: () => renderOrders(true) },
                     rep: { from: 'repFrom', to: 'repTo', render: () => renderReports(true) },
                     jr:  { from: 'jrFrom',  to: 'jrTo',  render: () => { if (document.getElementById('page-journal') && document.getElementById('page-journal').classList.contains('active')) renderJournalTab(); } } };
        const monthState = { ord: curMonthKey(), rep: curMonthKey(), jr: curMonthKey() };
        function monthBounds(key) {
            const [y, m] = key.split('-').map(Number);
            return [iso(new Date(y, m - 1, 1)), iso(new Date(y, m, 0))];
        }
        function monthLabel(key) { const [y, m] = key.split('-').map(Number); return MONTHS_ID[m - 1] + ' ' + y; }
        function paintMonthNav(sc) {
            const el = document.querySelector('.monthnav[data-scope="' + sc + '"]'); if (!el) return;
            const k = monthState[sc];
            el.querySelector('.monthnav-label').textContent = k ? monthLabel(k) : 'Semua bulan';
            el.querySelector('button:last-child').classList.toggle('on', !k);
            el.querySelectorAll('button')[2].disabled = !!k && k >= curMonthKey();
        }
        function setMonth(sc, key, noRender) {
            monthState[sc] = key;
            const c = MN[sc];
            const f = document.getElementById(c.from), t = document.getElementById(c.to);
            if (key) { const [a, b] = monthBounds(key); f.value = a; t.value = b; } else { f.value = ''; t.value = ''; }
            paintMonthNav(sc);
            if (!noRender) c.render();
        }
        function shiftMonth(sc, d) {
            const base = monthState[sc] || curMonthKey();
            const [y, m] = base.split('-').map(Number);
            const nd = new Date(y, m - 1 + d, 1);
            let k = nd.getFullYear() + '-' + String(nd.getMonth() + 1).padStart(2, '0');
            if (k > curMonthKey()) k = curMonthKey();
            setMonth(sc, k);
        }
        // Jika tanggal diubah manual, label bulan menyesuaikan (atau menjadi "Rentang kustom").
        function syncMonthFromInputs(sc) {
            const c = MN[sc], f = document.getElementById(c.from).value, t = document.getElementById(c.to).value;
            let k = null;
            if (f && t && f.slice(0, 7) === t.slice(0, 7)) { const [a, b] = monthBounds(f.slice(0, 7)); if (f === a && t === b) k = f.slice(0, 7); }
            monthState[sc] = k;
            paintMonthNav(sc);
            if (!k) { const el = document.querySelector('.monthnav[data-scope="' + sc + '"] .monthnav-label'); el.textContent = (f || t) ? 'Rentang kustom' : 'Semua bulan'; }
        }
        ['ord', 'rep', 'jr'].forEach(sc => [MN[sc].from, MN[sc].to].forEach(id => document.getElementById(id).addEventListener('change', () => syncMonthFromInputs(sc))));
        ['ord', 'rep', 'jr'].forEach(sc => setMonth(sc, curMonthKey(), true));

        // Pendapatan = uang yang DITERIMA (berdasarkan tanggal pembayaran), bukan tanggal pesanan.
        function paymentDay(o, p) { return String(p.date || o.date || '').split(' ')[0]; }
        function paymentsSum(from, to) {
            let sum = 0;
            orders.forEach(o => {
                if (o.status === 'Dibatalkan') return;
                (o.payments || []).forEach(p => {
                    const d = paymentDay(o, p);
                    if ((!from || d >= from) && (!to || d <= to)) sum += Number(p.amount) || 0;
                });
            });
            return sum;
        }

        // Pergantian bulan: semua tampilan yang sedang di "bulan berjalan" ikut pindah ke bulan baru (angka mulai dari nol).
        let lastMonthKey = curMonthKey();
        function checkMonthRollover() {
            const now = curMonthKey();
            if (now === lastMonthKey) return;
            const prev = lastMonthKey; lastMonthKey = now;
            ['ord', 'rep', 'jr'].forEach(sc => { if (monthState[sc] === prev) setMonth(sc, now, true); paintMonthNav(sc); });
            renderDashboard(); renderOrders(true); renderReports(true);
            if (typeof toast === 'function') toast('Bulan baru dimulai: ' + monthLabel(now) + '. Angka bulan ini mulai dari nol.');
        }

        function renderDashboard() {
            const mk = dashMonth = curMonthKey();
            const monthOrders = orders.filter(o => inMonth(o.date, mk));
            const act = monthOrders.filter(o => o.status !== 'Dibatalkan');
            const monthName = new Date().toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
            const sub = document.getElementById('dashSub');
            if (sub) sub.textContent = 'Ringkasan aktivitas laundry bulan ' + monthName ;
            document.getElementById('statTotal').textContent = act.length;
            document.getElementById('statProcess').textContent = act.filter(o => ['Menunggu Proses', 'Sedang Diproses'].includes(o.status)).length;
            document.getElementById('statReady').textContent = act.filter(o => o.status === 'Selesai').length;
            const [mFrom, mTo] = monthBounds(mk);
            const revenue = paymentsSum(mFrom, mTo); // uang yang diterima pada bulan ini
            document.getElementById('statRevenue').textContent = rupiah(revenue);
            renderAlerts();
            let recent = monthOrders.slice(0, 5);
            document.getElementById('recentOrders').innerHTML = recent.length ? recent.map(o => `<tr><td><span class="order-id">${esc(o.id)}</span></td><td><div class="customer">${esc(o.name)}</div><div class="muted">${esc(o.phone)}</div></td><td>${esc(o.service)}</td><td>${rupiah(o.total)}</td><td>${badge(o.status)}</td></tr>`).join('') : '<tr><td colspan="5" class="empty">Belum ada pesanan bulan ini.</td></tr>';
            document.getElementById('statusSummary').innerHTML = statuses.concat(['Dibatalkan']).map(s => {
                let count = monthOrders.filter(o => o.status === s).length;
                return `<div class="progress-row"><span>${s}</span><span style="color:var(--muted)">${count} pesanan</span><div class="progress-bar"><div class="fill" style="width:${count / Math.max(1, monthOrders.length) * 100}%"></div></div></div>`
            }).join('');
        }

        // Jika halaman dibiarkan terbuka melewati pergantian bulan, dashboard ikut ter-reset otomatis.
        setInterval(checkMonthRollover, 30000);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) checkMonthRollover(); });

        function pagerHtml(total, page, size, fn) {
            if (!total) return '';
            const pages = Math.max(1, Math.ceil(total / size));
            const a = (page - 1) * size + 1, b = Math.min(total, page * size);
            return `<span>Menampilkan ${a}–${b} dari ${total}</span><div class="row-actions"><button class="btn-sm" ${page <= 1 ? 'disabled' : ''} onclick="${fn}(${page - 1})">← Sebelumnya</button><span>Hal ${page}/${pages}</span><button class="btn-sm" ${page >= pages ? 'disabled' : ''} onclick="${fn}(${page + 1})">Berikutnya →</button></div>`;
        }

        function filteredOrders() {
            const q = (document.getElementById('orderSearch').value || '').toLowerCase(),
                f = document.getElementById('statusFilter').value,
                pf = document.getElementById('payFilter').value,
                from = document.getElementById('ordFrom').value,
                to = document.getElementById('ordTo').value;
            return orders.filter(o =>
                (o.id.toLowerCase().includes(q) || o.name.toLowerCase().includes(q) || o.phone.includes(q)) &&
                (f === 'all' || o.status === f) &&
                (pf === 'all' || (pf === 'Lunas' ? o.payment === 'Lunas' : (o.payment !== 'Lunas' && o.status !== 'Dibatalkan'))) &&
                (q || ((!from || o.date >= from) && (!to || o.date <= to))));
        }

        function renderOrders(reset) {
            if (reset === true) ordPage = 1;
            const list = filteredOrders();
            const pages = Math.max(1, Math.ceil(list.length / ORD_SIZE));
            ordPage = Math.min(Math.max(1, ordPage), pages);
            const rows = list.slice((ordPage - 1) * ORD_SIZE, ordPage * ORD_SIZE);
            document.getElementById('allOrders').innerHTML = rows.length ? rows.map(o => `<tr><td><span class="order-id">${esc(o.id)}</span><div class="muted">${dateFmt(o.date)}</div></td><td><div class="customer">${esc(o.name)}</div><div class="muted">${esc(o.phone)}</div></td><td>${esc(o.service)}</td><td>${o.weight} kg</td><td><b>${rupiah(o.total)}</b></td><td>${badge(o.status)}</td><td>${payBadge(o.payment)}${o.payment === 'Sebagian' ? `<div class="muted">Sisa ${rupiah(remainOf(o))}</div>` : ''}</td><td><div class="row-actions"><button class="secondary" style="padding:7px 9px" onclick="openManage(${o.dbId})">Kelola</button><button class="btn-sm" title="Cetak struk" onclick="printReceiptById(${o.dbId})">🖨</button></div></td></tr>`).join('') : '<tr><td colspan="8" class="empty">Pesanan tidak ditemukan.</td></tr>';
            document.getElementById('ordersPager').innerHTML = pagerHtml(list.length, ordPage, ORD_SIZE, 'goOrdersPage');
        }

        function goOrdersPage(p) { ordPage = p; renderOrders(); }

        function resetOrderFilters() {
            document.getElementById('orderSearch').value = '';
            document.getElementById('statusFilter').value = 'all';
            document.getElementById('payFilter').value = 'all';
            setMonth('ord', curMonthKey());
        }

        ['orderSearch'].forEach(id => document.getElementById(id).addEventListener('input', () => renderOrders(true)));
        ['statusFilter', 'payFilter', 'ordFrom', 'ordTo'].forEach(id => document.getElementById(id).addEventListener('change', () => renderOrders(true)));

        function updatePrice() {
            let s = document.getElementById('serviceType'),
                price = Number((s.options[s.selectedIndex] || { dataset: {} }).dataset.price || 0),
                w = Number(document.getElementById('weight').value || 0);
            document.getElementById('priceTotal').textContent = rupiah(Math.round(price * w));
            document.getElementById('priceDetail').textContent = `${rupiah(price)} × ${w || 0} kg`;
        }

        function toggleOrderPayMethod() {
            document.getElementById('orderPayMethodWrap').style.display =
                document.getElementById('orderPayNow').value === 'Lunas' ? '' : 'none';
        }

        document.getElementById('serviceType').addEventListener('change', updatePrice);
        document.getElementById('weight').addEventListener('input', updatePrice);

        document.getElementById('orderForm').addEventListener('submit', async e => {
            e.preventDefault();
            let formData = new URLSearchParams();
            if (selectedCustomerId) {
                formData.append('customer_id', selectedCustomerId);
            } else {
                const newName = document.getElementById('orderName').value.trim();
                const newPhone = document.getElementById('orderPhone').value.trim();
                if (!newName) {
                    toast('Nama pelanggan wajib diisi');
                    return;
                }
                if (onlyDigits(newPhone).length < 9) {
                    toast('Isi nomor HP lengkap, atau pilih pelanggan dari daftar hasil pencarian');
                    return;
                }
                formData.append('name', newName);
                formData.append('phone', newPhone);
            }

            let sel = document.getElementById('serviceType');
            formData.append('service_id', sel.value);
            formData.append('weight', document.getElementById('weight').value);
            formData.append('date', document.getElementById('orderDate').value);
            formData.append('due', document.getElementById('dueDate').value);
            if (document.getElementById('orderPayNow').value === 'Lunas') {
                formData.append('pay_now', 'Lunas');
                formData.append('payment_method', document.getElementById('orderPayMethod').value);
            }

            let price = Number(sel.options[sel.selectedIndex].dataset.price || 0);
            let weight = Number(document.getElementById('weight').value);
            formData.append('total', Math.round(price * weight));

            try {
                let response = await fetch('api.php?action=add_order', {
                    method: 'POST',
                    body: formData
                });
                let result = await response.json();
                if (result.success) {
                    toast(result.message);
                    e.target.reset();
                    toggleOrderPayMethod();
                    resetCustomerPick();
                    document.getElementById('orderDate').value = iso(today);
                    document.getElementById('dueDate').value = iso(future);
                    await loadDatabaseData();
                    navigate('orders');
                    const created = orders.find(o => o.id === result.order_code);
                    if (created) openReceipt(created);
                } else {
                    toast('Gagal menyimpan: ' + result.message);
                }
            } catch (err) {
                toast('Gagal terhubung ke server');
            }
        });
        const REP_SIZE = 20;
        let repPage = 1;

        function filteredReport() {
            const from = document.getElementById('repFrom').value,
                to = document.getElementById('repTo').value,
                pf = document.getElementById('repPay').value;
            return orders.filter(o =>
                (!from || o.date >= from) && (!to || o.date <= to) &&
                (pf === 'all' || (pf === 'Lunas' ? o.payment === 'Lunas' : (o.payment !== 'Lunas' && o.status !== 'Dibatalkan'))));
        }

        function renderReports(reset) {
            if (reset === true) repPage = 1;
            const list = filteredReport();
            const act = list.filter(o => o.status !== 'Dibatalkan');
            document.getElementById('reportOrders').textContent = act.length;
            {
                const f = document.getElementById('repFrom').value, t = document.getElementById('repTo').value;
                document.getElementById('reportPaid').textContent = rupiah(paymentsSum(f, t));
                const n = document.getElementById('reportPaidNote');
                if (n) n.textContent = monthState.rep ? 'Uang diterima ' + monthLabel(monthState.rep) : ((f || t) ? 'Uang diterima pada rentang ini' : 'Uang diterima, semua bulan');
            }
            document.getElementById('reportUnpaid').textContent = rupiah(act.reduce((s, o) => s + remainOf(o), 0));
            document.getElementById('reportWeight').textContent = act.reduce((s, o) => s + o.weight, 0).toLocaleString('id-ID') + ' kg';
            const pages = Math.max(1, Math.ceil(list.length / REP_SIZE));
            repPage = Math.min(Math.max(1, repPage), pages);
            const rows = list.slice((repPage - 1) * REP_SIZE, repPage * REP_SIZE);
            document.getElementById('reportTable').innerHTML = rows.map(o => `<tr><td><span class="order-id">${esc(o.id)}</span></td><td>${esc(o.name)}</td><td>${dateFmt(o.date)}</td><td>${esc(o.service)}</td><td>${o.weight} kg</td><td>${rupiah(o.total)}</td><td>${rupiah(o.paid)}</td><td>${o.status === 'Dibatalkan' ? badge(o.status) : payBadge(o.payment)}</td></tr>`).join('') || '<tr><td colspan="8" class="empty">Belum ada data transaksi.</td></tr>';
            document.getElementById('reportPager').innerHTML = pagerHtml(list.length, repPage, REP_SIZE, 'goReportPage');
            const rc = document.getElementById('reportDetailCount');
            if (rc) rc.textContent = list.length ? list.length + ' pesanan' : '';
            renderOmset();
        }

        function toggleReportDetail() {
            const body = document.getElementById('reportDetailBody');
            const head = document.getElementById('reportDetailHead');
            const open = body.hidden;
            body.hidden = !open;
            head.classList.toggle('open', open);
            head.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.getElementById('reportDetailHint').textContent = open ? 'menyembunyikan' : 'menampilkan';
        }

        // ---------- OMSET HARIAN / MINGGUAN / BULANAN / TAHUNAN ----------
        let omsetMode = 'day';
        function setOmset(m) {
            omsetMode = m;
            document.querySelectorAll('#omsetTabs .tab').forEach(b => b.classList.toggle('active', b.dataset.m === m));
            renderOmset();
        }
        const parseD = d => { const [y, m, dd] = d.split('-').map(Number); return new Date(y, m - 1, dd); };
        const mondayOf = d => { const x = parseD(d); x.setDate(x.getDate() - ((x.getDay() + 6) % 7)); return iso(x); };
        function periodKey(d, mode) {
            if (mode === 'day') return d;
            if (mode === 'week') return mondayOf(d);
            if (mode === 'month') return d.slice(0, 7);
            return d.slice(0, 4);
        }
        function periodLabel(k, mode) {
            if (mode === 'day') return new Intl.DateTimeFormat('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' }).format(parseD(k));
            if (mode === 'week') { const e = parseD(k); e.setDate(e.getDate() + 6); return dateFmt(k) + ' – ' + dateFmt(iso(e)); }
            if (mode === 'month') return new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric' }).format(parseD(k + '-01'));
            return k;
        }
        function periodList(mode, minYear) {
            const t = new Date(), out = [];
            if (mode === 'day') for (let i = 0; i < 30; i++) { const d = new Date(t); d.setDate(t.getDate() - i); out.push(iso(d)); }
            else if (mode === 'week') for (let i = 0; i < 12; i++) { const d = new Date(t); d.setDate(t.getDate() - i * 7); out.push(mondayOf(iso(d))); }
            else if (mode === 'month') for (let i = 0; i < 12; i++) { const d = new Date(t.getFullYear(), t.getMonth() - i, 1); out.push(iso(d).slice(0, 7)); }
            else for (let y = t.getFullYear(); y >= Math.min(minYear, t.getFullYear()); y--) out.push(String(y));
            return out;
        }
        function renderOmset() {
            if (!document.getElementById('omsetTable')) return;
            const mode = omsetMode, data = {};
            let minYear = new Date().getFullYear();
            const add = (k, f, v) => { (data[k] = data[k] || { n: 0, omset: 0, in: 0 })[f] += v; };
            orders.forEach(o => {
                if (o.status === 'Dibatalkan') return;
                const od = String(o.date || '').split(' ')[0];
                if (!od) return;
                minYear = Math.min(minYear, Number(od.slice(0, 4)));
                add(periodKey(od, mode), 'n', 1);
                add(periodKey(od, mode), 'omset', o.total);
                o.payments.forEach(p => {
                    const pd = String(p.date || o.date || '').split(' ')[0] || od;
                    minYear = Math.min(minYear, Number(pd.slice(0, 4)));
                    add(periodKey(pd, mode), 'in', p.amount);
                });
            });
            const keys = periodList(mode, minYear);
            const rows = keys.map(k => ({ k, ...(data[k] || { n: 0, omset: 0, in: 0 }) }));
            const tot = rows.reduce((a, r) => ({ n: a.n + r.n, omset: a.omset + r.omset, in: a.in + r.in }), { n: 0, omset: 0, in: 0 });
            const span = { day: '30 hari terakhir', week: '12 minggu terakhir', month: '12 bulan terakhir', year: 'semua tahun' }[mode];
            const cur = rows[0];
            document.getElementById('omsetStats').innerHTML =
                `<div class="stat"><div class="stat-top">Omset ${{ day: 'Hari Ini', week: 'Minggu Ini', month: 'Bulan Ini', year: 'Tahun Ini' }[mode]}</div><div class="stat-value">${rupiah(cur.omset)}</div><div class="stat-note">${cur.n} pesanan</div></div>` +
                `<div class="stat"><div class="stat-top">Diterima ${{ day: 'Hari Ini', week: 'Minggu Ini', month: 'Bulan Ini', year: 'Tahun Ini' }[mode]}</div><div class="stat-value">${rupiah(cur.in)}</div><div class="stat-note">Uang masuk</div></div>` +
                `<div class="stat"><div class="stat-top">Total Omset</div><div class="stat-value">${rupiah(tot.omset)}</div><div class="stat-note">${span}</div></div>` +
                `<div class="stat"><div class="stat-top">Rata-rata Omset</div><div class="stat-value">${rupiah(Math.round(tot.omset / rows.length))}</div><div class="stat-note">per ${{ day: 'hari', week: 'minggu', month: 'bulan', year: 'tahun' }[mode]}</div></div>`;
            const max = Math.max(1, ...rows.map(r => r.omset));
            document.getElementById('omsetChart').innerHTML = [...rows].reverse().map(r =>
                `<div title="${esc(periodLabel(r.k, mode))}: ${rupiah(r.omset)}" style="flex:1;min-width:${mode === 'day' ? 14 : 28}px;height:100%;display:flex;align-items:flex-end"><div style="width:100%;height:${Math.max(r.omset ? 3 : 1, r.omset / max * 100)}%;background:${r.omset ? 'var(--green)' : 'var(--line)'};border-radius:4px 4px 0 0"></div></div>`).join('');
            document.getElementById('omsetTable').innerHTML = rows.map(r =>
                `<tr><td>${esc(periodLabel(r.k, mode))}</td><td class="num">${r.n}</td><td class="num"><b>${rupiah(r.omset)}</b></td><td class="num">${rupiah(r.in)}</td></tr>`).join('') +
                `<tr class="jr-total"><td>Total (${span})</td><td class="num">${tot.n}</td><td class="num">${rupiah(tot.omset)}</td><td class="num">${rupiah(tot.in)}</td></tr>`;
        }

        function goReportPage(p) { repPage = p; renderReports(); }

        function resetReportFilters() {
            document.getElementById('repPay').value = 'all';
            setMonth('rep', curMonthKey());
        }
        ['repFrom', 'repTo', 'repPay'].forEach(id => document.getElementById(id).addEventListener('change', () => renderReports(true)));

        function exportCSV() {
            const list = filteredReport();
            if (!list.length) { toast('Tidak ada data untuk diunduh'); return; }
            const q = v => '"' + String(v == null ? '' : v).replace(/"/g, '""') + '"';
            const head = ['No. Pesanan', 'Pelanggan', 'No. HP', 'Tanggal Masuk', 'Estimasi Selesai', 'Layanan', 'Berat', 'Total', 'Dibayar', 'Sisa', 'Status', 'Pembayaran'];
            const rows = list.map(o => [o.id, o.name, o.phone, o.date, String(o.due || '').split(' ')[0], o.service, o.weight, o.total, o.paid, remainOf(o), o.status, o.payment]);
            const csv = '﻿' + [head, ...rows].map(r => r.map(q).join(',')).join('\r\n');
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
            a.download = 'laporan-freshfold-' + todayIso() + '.csv';
            document.body.appendChild(a);
            a.click();
            a.remove();
        }

        // ====== LACAK PESANAN ======
        const trackMessages = {
            'Menunggu Proses': 'Pesanan sudah diterima dan sedang menunggu giliran dikerjakan.',
            'Sedang Diproses': 'Cucian sedang dikerjakan.',
            'Selesai': 'Cucian sudah selesai dan siap diambil.',
            'Sudah Diambil': 'Cucian sudah diambil oleh pelanggan.',
            'Dibatalkan': 'Pesanan ini dibatalkan.'
        };

        function findOrderByCode(raw) {
            const q = String(raw || '').trim().toLowerCase();
            if (!q) return null;
            let found = orders.find(o => String(o.id).toLowerCase() === q);
            // boleh mengetik angkanya saja, misalnya 993 untuk LD-993
            if (!found && /^\d+$/.test(q)) {
                found = orders.find(o => String(o.id).toLowerCase() === 'ld-' + q.padStart(3, '0'));
            }
            return found || null;
        }

        function renderTracking(o, query) {
            const box = document.getElementById('trackingResult');
            if (!o) {
                box.innerHTML = `<div class="panel"><div class="empty"><b style="color:var(--ink)">Pesanan tidak ditemukan</b><p>Nomor pesanan <b>${esc(query)}</b> belum terdaftar. Periksa kembali nomornya, contoh: LD-001.</p></div></div>`;
                return;
            }
            const idx = Math.max(0, statuses.indexOf(o.status));
            const steps = statuses.map((st, i) => `<div class="step${i <= idx ? ' complete' : ''}${i === idx ? ' current' : ''}">${esc(st)}</div>`).join('');
            const day = d => dateFmt(String(d || '').split(' ')[0]);
            box.innerHTML = `
                <div class="panel">
                    <div class="track-head">
                        <div>
                            <div class="track-code">${esc(o.id)}</div>
                            <div class="track-msg">${esc(trackMessages[o.status] || '')}</div>
                        </div>
                        <div class="track-badges">${badge(o.status)}${payBadge(o.payment)}</div>
                    </div>
                    ${o.status === 'Dibatalkan' ? '' : `<div class="timeline">${steps}</div>`}
                    <div class="info-grid">
                        <div class="info-tile"><span>Pelanggan</span><b>${esc(o.name)}</b><div class="muted">${esc(o.phone)}</div></div>
                        <div class="info-tile"><span>Layanan</span><b>${esc(o.service)}</b></div>
                        <div class="info-tile"><span>Berat</span><b>${o.weight} kg</b></div>
                        <div class="info-tile"><span>Tanggal Masuk</span><b>${day(o.date)}</b></div>
                        <div class="info-tile"><span>Estimasi Selesai</span><b>${day(o.due)}</b></div>
                        <div class="info-tile"><span>Total</span><b>${rupiah(o.total)}</b></div>
                        <div class="info-tile"><span>Sudah dibayar</span><b>${rupiah(o.paid)}</b><div class="muted">${o.status === 'Dibatalkan' ? '-' : (remainOf(o) > 0 ? 'Sisa ' + rupiah(remainOf(o)) : 'Lunas')}</div></div>
                    </div>
                    <div class="track-actions" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:18px;padding-top:16px;border-top:1px solid var(--line)">
                        ${o.status === 'Menunggu Proses' ? `<button type="button" class="secondary" onclick="quickUpdate(${o.dbId},{status:'Sedang Diproses'})">▶ Mulai Proses</button>` : ''}
                        ${['Menunggu Proses', 'Sedang Diproses'].includes(o.status) ? `<button type="button" class="primary" onclick="quickUpdate(${o.dbId},{status:'Selesai'})">✓ Tandai Selesai</button>` : ''}
                        ${o.status === 'Selesai' ? `<button type="button" class="primary" onclick="quickUpdate(${o.dbId},{status:'Sudah Diambil'})">📦 Tandai Sudah Diambil</button>` : ''}
                        ${o.status !== 'Dibatalkan' && o.payment !== 'Lunas' ? `<button type="button" class="primary" onclick="quickUpdate(${o.dbId},{payment_status:'Lunas'})">💰 ${o.payment === 'Sebagian' ? 'Lunasi Sisa (Tunai)' : 'Tandai Lunas (Tunai)'}</button>` : ''}
                        <button type="button" class="secondary" onclick="openManage(${o.dbId})">Kelola Lengkap</button>
                        <button type="button" class="secondary" onclick="printReceiptById(${o.dbId})">🖨 Cetak Struk</button>
                    </div>
                </div>`;
            currentTrackId = o.dbId;
        }

        let currentTrackId = null;

        // Ubah sebagian status/pembayaran pesanan dari halaman Lacak
        async function quickUpdate(dbId, patch) {
            const o = orders.find(x => x.dbId === Number(dbId));
            if (!o) { toast('Data pesanan tidak ditemukan'); return; }
            const body = new URLSearchParams();
            body.append('order_id', o.dbId);
            body.append('status', patch.status || o.status);
            if (patch.payment_status) body.append('payment_status', patch.payment_status);
            document.querySelectorAll('.track-actions button').forEach(b => b.disabled = true);
            try {
                let res;
                try {
                    res = await fetch('api.php?action=update_order', { method: 'POST', body });
                } catch (netErr) {
                    toast('Tidak bisa menghubungi server (jaringan/hosting)');
                    throw netErr;
                }
                const raw = await res.text();
                let result;
                try {
                    result = JSON.parse(raw);
                } catch (parseErr) {
                    console.error('Balasan api.php bukan JSON (HTTP ' + res.status + '):', raw);
                    toast('Server membalas HTTP ' + res.status + ' bukan JSON. Cek api.php di server (harus versi terbaru).');
                    throw parseErr;
                }
                if (result.auth === false) { location.href = 'login.php'; return; }
                toast(result.success ? result.message : 'Gagal menyimpan: ' + result.message);
                await loadDatabaseData();
                if (result.success && patch.status === 'Selesai') openReady(orders.find(x => x.dbId === o.dbId));
            } catch (err) {
                console.error(err);
            }
            const fresh = orders.find(x => x.dbId === o.dbId);
            if (fresh) renderTracking(fresh, fresh.id);
        }

        document.getElementById('trackingForm').addEventListener('submit', async e => {
            e.preventDefault();
            const query = document.getElementById('trackingId').value.trim();
            document.getElementById('trackingResult').innerHTML = '<div class="panel"><div class="empty">Mencari pesanan...</div></div>';
            await loadDatabaseData(); // ambil data terbaru supaya status yang tampil akurat
            renderTracking(findOrderByCode(query), query);
        });

        // ====== PESANAN VIA NOMOR HP ======
        const onlyDigits = v => String(v || '').replace(/\D/g, '');

        function findCustomerMatches(raw) {
            const q = onlyDigits(raw);
            if (q.length < 3) return [];
            // Pencarian digit terakhir memakai teks apa adanya, nomor lengkap dinormalisasi (08... = 628...)
            const needle = q.length >= 9 ? waNumber(q) : q;
            const list = customers.filter(c => waNumber(c.phone).includes(needle));
            return list.sort((x, y) => Number(waNumber(y.phone).endsWith(needle)) - Number(waNumber(x.phone).endsWith(needle))).slice(0, 6);
        }

        function setCustomerHint(html, type) {
            const el = document.getElementById('customerHint');
            el.className = 'cust-hint' + (type ? ' ' + type : '');
            el.innerHTML = html;
        }

        function defaultCustomerHint() {
            setCustomerHint('Ketik nomor HP lengkap, atau 3-4 digit terakhir untuk mencari pelanggan terdaftar. Nomor yang belum terdaftar akan otomatis didaftarkan saat pesanan disimpan.');
        }

        function hideSuggest() {
            document.getElementById('phoneSuggest').style.display = 'none';
        }

        function pickCustomer(id) {
            const c = customers.find(x => Number(x.id) === Number(id));
            if (!c) return;
            selectedCustomerId = Number(c.id);
            nameAutoFilled = true;
            document.getElementById('orderPhone').value = c.phone;
            const nameInput = document.getElementById('orderName');
            nameInput.value = c.name;
            nameInput.readOnly = true;
            hideSuggest();
            setCustomerHint(`Pelanggan terdaftar: <b>${esc(c.name)}</b> (${esc(c.phone)}) <button type="button" onclick="clearCustomerPick(true)">Ganti</button>`, 'ok');
        }

        function clearCustomerPick(focusPhone) {
            selectedCustomerId = null;
            const nameInput = document.getElementById('orderName');
            nameInput.readOnly = false;
            if (nameAutoFilled) nameInput.value = '';
            nameAutoFilled = false;
            if (focusPhone) {
                document.getElementById('orderPhone').value = '';
                document.getElementById('orderPhone').focus();
            }
            hideSuggest();
            defaultCustomerHint();
        }

        function resetCustomerPick() {
            selectedCustomerId = null;
            nameAutoFilled = false;
            document.getElementById('orderName').readOnly = false;
            hideSuggest();
            defaultCustomerHint();
        }

        document.getElementById('orderPhone').addEventListener('input', () => {
            if (selectedCustomerId) {
                // mengubah nomor = membatalkan pelanggan yang sudah dipilih
                selectedCustomerId = null;
                const nameInput = document.getElementById('orderName');
                nameInput.readOnly = false;
                if (nameAutoFilled) nameInput.value = '';
                nameAutoFilled = false;
            }
            const raw = document.getElementById('orderPhone').value;
            const q = onlyDigits(raw);
            const box = document.getElementById('phoneSuggest');
            const matches = findCustomerMatches(raw);

            // nomor lengkap yang persis sama dengan pelanggan terdaftar: langsung dipilih
            const exact = q.length >= 9 ? matches.find(c => waNumber(c.phone) === waNumber(q)) : null;
            if (exact) {
                pickCustomer(exact.id);
                return;
            }

            if (matches.length) {
                box.innerHTML = matches.map(c => `<button type="button" data-id="${c.id}">${esc(c.name)}<small>${esc(c.phone)}</small></button>`).join('');
                box.style.display = 'block';
                setCustomerHint(`Ditemukan ${matches.length} pelanggan. Pilih dari daftar, atau lanjutkan mengetik nomor lengkap untuk pelanggan baru.`);
            } else {
                hideSuggest();
                if (q.length >= 9) {
                    setCustomerHint('Nomor belum terdaftar. <b>Pelanggan baru</b> akan otomatis didaftarkan saat pesanan disimpan. Isi nama pelanggan di samping.', 'new');
                } else {
                    defaultCustomerHint();
                }
            }
        });

        document.getElementById('phoneSuggest').addEventListener('click', e => {
            const btn = e.target.closest('button[data-id]');
            if (btn) pickCustomer(btn.dataset.id);
        });
        document.addEventListener('click', e => {
            if (!e.target.closest('#orderPhone') && !e.target.closest('#phoneSuggest')) hideSuggest();
        });
        defaultCustomerHint();

        // ====== STRUK WHATSAPP ======
        function waNumber(phone) {
            let d = String(phone || '').replace(/\D/g, '');
            if (d.startsWith('0')) d = '62' + d.slice(1);
            else if (d.startsWith('8')) d = '62' + d;
            return d;
        }

        function waLink(num, text) {
            return 'https://wa.me/' + num + '?text=' + encodeURIComponent(text);
        }

        async function copyMessage(text) {
            try {
                await navigator.clipboard.writeText(text);
            } catch (err) {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.cssText = 'position:fixed;opacity:0';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
            }
            toast('Pesan disalin. Tinggal tempel (Ctrl+V) di chat WhatsApp.');
        }

        function payLabel(o) {
            if (o.payment === 'Lunas') return 'LUNAS';
            if (o.payment === 'Sebagian') return `DP ${rupiah(o.paid)} (sisa ${rupiah(remainOf(o))})`;
            return 'Belum Lunas';
        }

        function receiptText(o) {
            const bar = '='.repeat(28);
            const dash = '-'.repeat(28);
            const row = (k, v) => `${k.padEnd(13)}: ${v}`;
            const paid = o.payment === 'Lunas';
            return [
                '*FRESHFOLD LAUNDRY*',
                '_Pakaian bersih, hati tenang_',
                '',
                `Hai *${o.name}*, pesananmu sudah kami terima dan siap kami urus!`,
                '',
                '```',
                bar,
                '       STRUK PESANAN',
                bar,
                row('No. Pesanan', o.id),
                row('Tgl Masuk', dateFmt(o.date)),
                row('Est. Selesai', dateFmt(o.due)),
                dash,
                row('Layanan', o.service),
                row('Berat', `${o.weight} kg`),
                dash,
                row('TOTAL', rupiah(o.total)),
                row('Pembayaran', payLabel(o)),
                bar,
                '```',
                '',
                paid
                    ? 'Pembayaranmu sudah kami terima. Makasih banyak ya!'
                    : 'Kalau cucianmu sudah selesai, kami kabari lagi ya.',
                'Terima kasih sudah percaya sama FreshFold!',
                '',
                'Salam bersih,',
                '*Tim FreshFold*'
            ].join('\n');
        }

        function sendReceipt(o) {
            const num = waNumber(o.phone);
            if (num.length < 10) {
                toast('Nomor HP pelanggan tidak valid');
                return;
            }
            window.open(waLink(num, receiptText(o)), '_blank');
        }

        // ====== PENGATURAN PEMBAYARAN (ISI DENGAN DATA ASLI) ======
        const PAYMENT_INFO = {
            bankName: 'BCA',
            accountNumber: '123456765',       // contoh: 1234567890
            accountName: 'FreshFold Laundry',              // contoh: FreshFold Laundry
            qrisImage: 'qris.jpeg',                    // file gambar QRIS, taruh di folder yang sama dengan index.php
            qrisUrl: ''                                // opsional: link QRIS yang bisa dibuka publik (jika kosong, QRIS dilampirkan manual)
        };

        function paymentConfigured() {
            return !Object.values(PAYMENT_INFO).some(v => String(v).startsWith('ISI_'));
        }

        function readyText(o) {
            const bar = '='.repeat(28);
            const row = (k, v) => `${k.padEnd(13)}: ${v}`;
            const paid = o.payment === 'Lunas';
            const head = [
                '*LAUNDRY KAMU SUDAH SIAP!*',
                '_Bersih, wangi, rapi, tinggal diambil_',
                '',
                `Hai *${o.name}*, cucianmu sudah selesai dan tinggal menunggu dijemput.`,
                '',
                '```',
                bar,
                row('No. Pesanan', o.id),
                row('Layanan', o.service),
                row('Berat', `${o.weight} kg`),
                row('TOTAL', rupiah(o.total)),
                row('Pembayaran', payLabel(o)),
                bar,
                '```',
                ''
            ];
            if (paid) {
                return head.concat([
                    'Pembayaranmu sudah kami terima, jadi tinggal datang dan bawa pulang cucianmu. Kami tunggu ya!',
                    '',
                    'Terima kasih sudah memilih FreshFold.',
                    '',
                    'Salam bersih,',
                    '*Tim FreshFold*'
                ]).join('\n');
            }
            return head.concat([
                '*Mau bayar pakai apa?*',
                'Balas dengan angka pilihanmu ya:',
                '',
                '*1. Tunai*',
                'Bayar langsung saat ambil cucian.',
                '',
                '*2. Transfer Bank*',
                '```',
                `${PAYMENT_INFO.bankName}`,
                `${PAYMENT_INFO.accountNumber}`,
                `a.n. ${PAYMENT_INFO.accountName}`,
                '```',
                '',
                '*3. QRIS*',
                PAYMENT_INFO.qrisUrl ? `Scan kodenya di sini: ${PAYMENT_INFO.qrisUrl}` : 'Scan kode QRIS yang kami kirim di chat ini.',
                '',
                'Kalau sudah bayar, kirim bukti pembayarannya ke sini ya.',
                '',
                'Terima kasih sudah memilih FreshFold. Ditunggu kedatanganmu!',
                '',
                'Salam bersih,',
                '*Tim FreshFold*'
            ]).join('\n');
        }

        let readyOrder = null;

        function openReady(o) {
            if (!o) return;
            readyOrder = o;
            document.getElementById('readyPreview').textContent = readyText(o).replace(/```\n?|[*_]/g, '');
            const showQris = o.payment !== 'Lunas';
            const box = document.getElementById('qrisBox');
            box.style.display = showQris ? 'block' : 'none';
            if (showQris) {
                document.getElementById('qrisImg').src = PAYMENT_INFO.qrisImage + '?v=' + Date.now();
                document.getElementById('qrisDownload').href = PAYMENT_INFO.qrisImage;
            }
            document.getElementById('readyModal').classList.add('show');
        }

        function closeReady() {
            document.getElementById('readyModal').classList.remove('show');
        }

        function sendReady(o) {
            if (!o) return;
            if (o.payment !== 'Lunas' && !paymentConfigured()) {
                toast('Isi dulu data rekening di PAYMENT_INFO (index.php)');
                return;
            }
            const num = waNumber(o.phone);
            if (num.length < 10) {
                toast('Nomor HP pelanggan tidak valid');
                return;
            }
            window.open(waLink(num, readyText(o)), '_blank');
        }

        function sendReadyFromModal() {
            sendReady(readyOrder);
            closeReady();
        }

        function sendReadyFromManage() {
            const o = orders.find(x => x.dbId === Number(document.getElementById('manageId').value));
            if (o) openReady(o);
        }

        let receiptOrder = null;

        function openReceipt(o) {
            receiptOrder = o;
            document.getElementById('receiptPreview').textContent = receiptText(o).replace(/```\n?|[*_]/g, '');
            document.getElementById('receiptModal').classList.add('show');
        }

        function closeReceipt() {
            document.getElementById('receiptModal').classList.remove('show');
        }

        function sendReceiptFromModal() {
            if (receiptOrder) sendReceipt(receiptOrder);
            closeReceipt();
        }

        function sendReceiptFromManage() {
            const o = orders.find(x => x.dbId === Number(document.getElementById('manageId').value));
            if (o) sendReceipt(o);
        }

        function openManage(id) {
            const o = orders.find(x => x.dbId === Number(id));
            if (!o) {
                toast('Data pesanan tidak ditemukan');
                return;
            }
            document.getElementById('manageId').value = o.dbId;
            document.getElementById('manageStatus').value = o.status;
            fillManage(o, true);
            document.getElementById('manageModal').classList.add('show');
        }

        function fillManage(o) {
            document.getElementById('manageInfo').textContent = `${o.id} • ${o.name} • ${o.service} • ${o.weight} kg`;
            const remain = remainOf(o);
            document.getElementById('paySummary').innerHTML =
                `<div>Total<b>${rupiah(o.total)}</b></div><div>Dibayar<b>${rupiah(o.paid)}</b></div><div>Sisa<b style="color:${remain > 0 ? 'var(--red)' : 'var(--green)'}">${rupiah(remain)}</b></div>`;
            document.getElementById('payHistory').innerHTML = o.payments.length ? o.payments.map(p =>
                `<div><span>${dateFmt(String(p.date || '').split(' ')[0])} • ${esc(p.method)}</span><span><b>${rupiah(p.amount)}</b> <button class="btn-sm danger" title="Hapus pembayaran" onclick="removePayment(${p.id})">✕</button></span></div>`).join('')
                : '<div class="muted" style="background:none;border:0;padding:0">Belum ada pembayaran.</div>';
            const canPay = o.status !== 'Dibatalkan' && remain > 0;
            document.getElementById('payFormWrap').style.display = canPay ? 'block' : 'none';
            if (canPay) {
                document.getElementById('payLunasBtn').textContent = 'Terima Pembayaran Lunas ' + rupiah(remain);
                document.getElementById('payDate').value = todayIso();
            }
        }

        function closeManage() {
            document.getElementById('manageModal').classList.remove('show');
        }

        function manageEdit() { const o = manageOrder(); if (!o) return; closeManage(); openEditOrder(o.dbId); }
        async function manageDelete() {
            const o = manageOrder(); if (!o) return;
            const before = orders.length;
            await deleteOrder(o.dbId);
            if (orders.length < before) closeManage();
        }

        function manageOrder() {
            return orders.find(x => x.dbId === Number(document.getElementById('manageId').value));
        }

        async function saveManage() {
            const btn = document.getElementById('manageSave');
            const idNow = Number(document.getElementById('manageId').value);
            const before = orders.find(x => x.dbId === idNow);
            const wasDone = before && before.status === 'Selesai';
            const newStatus = document.getElementById('manageStatus').value;
            if (newStatus === 'Dibatalkan' && !confirm('Batalkan pesanan ini?')) return;
            btn.disabled = true;
            const r = await api('update_order', { order_id: idNow, status: newStatus });
            btn.disabled = false;
            toast(r.success ? r.message : 'Gagal menyimpan: ' + r.message);
            if (r.success) {
                closeManage();
                await loadDatabaseData();
                if (newStatus === 'Selesai' && !wasDone) openReady(orders.find(x => x.dbId === idNow));
            }
        }

        async function settleRemaining() {
            const o = manageOrder();
            if (!o) return;
            const r = await api('add_payment', {
                order_id: o.dbId, amount: remainOf(o),
                method: document.getElementById('payMethod').value,
                date: document.getElementById('payDate').value || todayIso()
            });
            toast(r.message);
            if (r.success) await loadDatabaseData();
        }

        async function removePayment(pid) {
            if (!confirm('Hapus pembayaran ini? Jurnal otomatisnya juga ikut dihapus.')) return;
            const r = await api('delete_payment', { payment_id: pid });
            toast(r.message);
            if (r.success) await loadDatabaseData();
        }

        function printReceiptFromManage() {
            const o = manageOrder();
            if (o) printReceipt(o);
        }

        function printReceiptById(id) {
            const o = orders.find(x => x.dbId === Number(id));
            if (o) printReceipt(o);
        }

        // ----- edit & hapus pesanan
        function openEditOrder(id) {
            const o = orders.find(x => x.dbId === Number(id));
            if (!o) return;
            document.getElementById('editOrderId').value = o.dbId;
            document.getElementById('editInfo').textContent = `${o.id} • dibayar ${rupiah(o.paid)}`;
            document.getElementById('editCustomer').innerHTML = customers.map(c => `<option value="${c.id}">${esc(c.name)} — ${esc(c.phone)}</option>`).join('');
            document.getElementById('editCustomer').value = o.customerId;
            document.getElementById('editService').innerHTML = serviceOptionsHtml();
            document.getElementById('editService').value = o.serviceId;
            document.getElementById('editWeight').value = o.weight;
            document.getElementById('editDate').value = o.date;
            document.getElementById('editDue').value = String(o.due || '').split(' ')[0];
            updateEditTotal();
            document.getElementById('editOrderModal').classList.add('show');
        }

        function updateEditTotal() {
            const sel = document.getElementById('editService');
            const price = Number((sel.options[sel.selectedIndex] || { dataset: {} }).dataset.price || 0);
            document.getElementById('editTotal').textContent = rupiah(Math.round(price * Number(document.getElementById('editWeight').value || 0)));
        }
        document.getElementById('editService').addEventListener('change', updateEditTotal);
        document.getElementById('editWeight').addEventListener('input', updateEditTotal);

        function closeEdit() {
            document.getElementById('editOrderModal').classList.remove('show');
        }

        async function saveEditOrder() {
            const btn = document.getElementById('editSave');
            btn.disabled = true;
            const r = await api('edit_order', {
                order_id: document.getElementById('editOrderId').value,
                customer_id: document.getElementById('editCustomer').value,
                service_id: document.getElementById('editService').value,
                weight: document.getElementById('editWeight').value,
                date: document.getElementById('editDate').value,
                due: document.getElementById('editDue').value
            });
            btn.disabled = false;
            toast(r.message);
            if (r.success) { closeEdit(); await loadDatabaseData(); }
        }

        async function deleteOrder(id) {
            const o = orders.find(x => x.dbId === Number(id));
            if (!o) return;
            if (!confirm(`Hapus pesanan ${o.id} (${o.name})?\nPembayaran dan jurnal otomatisnya juga ikut terhapus. Tindakan ini tidak bisa dibatalkan.\n\nJika hanya ingin membatalkan, pakai Kelola > Dibatalkan.`)) return;
            const r = await api('delete_order', { order_id: o.dbId });
            toast(r.message);
            if (r.success) await loadDatabaseData();
        }

        document.getElementById('manageModal').addEventListener('click', e => {
            if (e.target.id === 'manageModal') closeManage();
        });
        document.getElementById('readyModal').addEventListener('click', e => {
            if (e.target.id === 'readyModal') closeReady();
        });
        document.getElementById('receiptModal').addEventListener('click', e => {
            if (e.target.id === 'receiptModal') closeReceipt();
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeManage();
                closeReceipt();
                closeReady();
                closeEdit();
                closePw();
            }
        });

        // LOAD DATA SAAT PERTAMA KALI HALAMAN DIBUKA
        loadDatabaseData();


        let coaData = [];

        async function loadCoa() {
            try {
                const response = await fetch('api.php?action=get_coa');
                const data = await response.json();
                if (data.success) {
                    coaData = data.coa || [];
                    renderCoa();
                } else {
                    toast(data.message || 'Gagal memuat data COA');
                }
            } catch (error) {
                console.error(error);
                document.getElementById('coaTable').innerHTML = '<tr><td colspan="5" class="empty">Gagal mengambil data COA dari server.</td></tr>';
            }
        }

        function renderCoa() {
            const table = document.getElementById('coaTable');
            const q = (document.getElementById('coaSearch').value || '').toLowerCase();
            const f = document.getElementById('coaFilter').value;

            document.getElementById('coaTotal').textContent = coaData.length;
            document.getElementById('coaAset').textContent = coaData.filter(a => a.kategori === 'Aset').length;
            document.getElementById('coaKewEk').textContent = coaData.filter(a => ['Kewajiban', 'Ekuitas'].includes(a.kategori)).length;
            document.getElementById('coaPenBeb').textContent = coaData.filter(a => ['Pendapatan', 'Beban'].includes(a.kategori)).length;

            const list = coaData.filter(a =>
                (String(a.kode_akun).toLowerCase().includes(q) || String(a.nama_akun).toLowerCase().includes(q)) &&
                (f === 'all' || a.kategori === f)
            );

            table.innerHTML = list.length ? list.map(a => `
                <tr>
                    <td><span class="order-id">${esc(a.kode_akun)}</span></td>
                    <td><div class="customer">${esc(a.nama_akun)}</div></td>
                    <td><span class="cat cat-${esc(a.kategori)}">${esc(a.kategori)}</span></td>
                    <td>${esc(a.saldo_normal)}</td>
                    <td>
                        <button class="btn-sm" onclick="editCoa(decodeURIComponent('${encodeURIComponent(a.kode_akun)}'))">Edit</button>
                        <button class="btn-sm danger" onclick="deleteCoa(decodeURIComponent('${encodeURIComponent(a.kode_akun)}'))">Hapus</button>
                    </td>
                </tr>`).join('') : '<tr><td colspan="5" class="empty">Akun tidak ditemukan.</td></tr>';
        }


        function cetakCoa() {
            const q = (document.getElementById('coaSearch').value || '').toLowerCase();
            const f = document.getElementById('coaFilter').value;
            const list = coaData.filter(a =>
                (String(a.kode_akun).toLowerCase().includes(q) || String(a.nama_akun).toLowerCase().includes(q)) &&
                (f === 'all' || a.kategori === f)
            );

            if (!list.length) {
                toast('Tidak ada data COA untuk dicetak');
                return;
            }

            const tgl = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date());
            const info = f === 'all' ? 'Semua kategori' : 'Kategori: ' + f;
            const rows = list.map((a, i) => `
                <tr>
                    <td class="c">${i + 1}</td>
                    <td>${esc(a.kode_akun)}</td>
                    <td>${esc(a.nama_akun)}</td>
                    <td>${esc(a.kategori)}</td>
                    <td>${esc(a.saldo_normal)}</td>
                </tr>`).join('');

            const html = `<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Chart of Accounts - FreshFold</title>
<style>
    @page { size: A4; margin: 18mm 15mm }
    * { box-sizing: border-box }
    body { font-family: Arial, Helvetica, sans-serif; color: #20332b; font-size: 12px; margin: 0 }
    .head { border-bottom: 2px solid #176b55; padding-bottom: 10px; margin-bottom: 16px }
    .head h1 { margin: 0 0 4px; font-size: 20px; color: #176b55 }
    .head h2 { margin: 0; font-size: 14px }
    .meta { margin-top: 6px; color: #5d6b64; font-size: 11px }
    table { width: 100%; border-collapse: collapse }
    th { background: #e8f5ef; text-align: left; padding: 8px; border: 1px solid #c9d8cf; font-size: 11px }
    td { padding: 7px 8px; border: 1px solid #dde6e0 }
    td.c { text-align: center; width: 36px }
    tr { page-break-inside: avoid }
    .foot { margin-top: 14px; font-size: 11px; color: #5d6b64 }
</style></head><body>
    <div class="head">
        <h1>FreshFold</h1>
        <h2>Chart of Accounts (COA)</h2>
        <div class="meta">${esc(info)} &bull; Dicetak pada ${esc(tgl)}</div>
    </div>
    <table>
        <thead><tr><th>No</th><th>Kode Akun</th><th>Nama Akun</th><th>Kategori</th><th>Saldo Normal</th></tr></thead>
        <tbody>${rows}</tbody>
    </table>
    <div class="foot">Total: ${list.length} akun</div>
</body></html>`;

            const frame = document.createElement('iframe');
            frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0';
            document.body.appendChild(frame);
            const doc = frame.contentWindow.document;
            doc.open();
            doc.write(html);
            doc.close();

            setTimeout(() => {
                frame.contentWindow.focus();
                frame.contentWindow.print();
                setTimeout(() => frame.remove(), 1500);
            }, 250);
        }

        document.getElementById('coaSearch').addEventListener('input', renderCoa);
        document.getElementById('coaFilter').addEventListener('change', renderCoa);

        // Saldo normal otomatis mengikuti kategori
        document.getElementById('coaCategory').addEventListener('change', e => {
            document.getElementById('coaBalance').value = ['Aset', 'Beban'].includes(e.target.value) ? 'Debit' : 'Kredit';
        });

        function showCoaForm(account = null) {
            document.getElementById('coaForm').style.display = 'block';
            document.getElementById('coaFormTitle').textContent = account ? 'Edit Akun' : 'Tambah Akun';
            document.getElementById('oldCoaCode').value = account ? account.kode_akun : '';
            document.getElementById('coaCode').value = account ? account.kode_akun : '';
            document.getElementById('coaName').value = account ? account.nama_akun : '';
            document.getElementById('coaCategory').value = account ? account.kategori : 'Aset';
            document.getElementById('coaBalance').value = account ? account.saldo_normal : 'Debit';
            document.getElementById('coaCode').focus();
            document.getElementById('coaForm').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function hideCoaForm() {
            document.getElementById('coaForm').style.display = 'none';
            document.getElementById('oldCoaCode').value = '';
        }

        function editCoa(code) {
            const account = coaData.find(a => String(a.kode_akun) === String(code));
            if (account) showCoaForm(account);
        }

        async function saveCoa() {
            const oldCode = document.getElementById('oldCoaCode').value;
            const code = document.getElementById('coaCode').value.trim();
            const name = document.getElementById('coaName').value.trim();

            if (!code || !name) {
                toast('Kode akun dan nama akun wajib diisi');
                return;
            }

            const body = new URLSearchParams();
            body.append('kode_akun', code);
            body.append('nama_akun', name);
            body.append('kategori', document.getElementById('coaCategory').value);
            body.append('saldo_normal', document.getElementById('coaBalance').value);
            if (oldCode) body.append('old_kode_akun', oldCode);

            try {
                const response = await fetch('api.php?action=' + (oldCode ? 'update_coa' : 'add_coa'), {
                    method: 'POST',
                    body
                });
                const result = await response.json();
                toast(result.message || (result.success ? 'Berhasil disimpan' : 'Gagal menyimpan'));
                if (result.success) {
                    hideCoaForm();
                    await loadCoa();
                }
            } catch (err) {
                toast('Gagal terhubung ke server');
            }
        }

        async function deleteCoa(code) {
            if (!confirm('Hapus akun ' + code + '?')) return;

            const body = new URLSearchParams();
            body.append('kode_akun', code);

            try {
                const response = await fetch('api.php?action=delete_coa', {
                    method: 'POST',
                    body
                });
                const result = await response.json();
                toast(result.message || (result.success ? 'Akun dihapus' : 'Gagal menghapus'));
                if (result.success) await loadCoa();
            } catch (err) {
                toast('Gagal terhubung ke server');
            }
        }

        // =====================================================================
        //  FITUR TAMBAHAN: helper API, CRUD, admin, struk cetak, jurnal
        // =====================================================================
        async function api(action, data = {}, method = 'POST') {
            let url = 'api.php?action=' + action, opts = { method };
            if (method === 'POST') {
                const b = new URLSearchParams();
                for (const k in data) b.append(k, data[k]);
                opts.body = b;
            } else if (Object.keys(data).length) {
                url += '&' + new URLSearchParams(data);
            }
            let res, raw;
            try {
                res = await fetch(url, opts);
                raw = await res.text();
            } catch (e) {
                return { success: false, message: 'Tidak bisa menghubungi server' };
            }
            try {
                return JSON.parse(raw);
            } catch (e) {
                console.error('Balasan bukan JSON (HTTP ' + res.status + '):', raw);
                return { success: false, message: 'Server membalas HTTP ' + res.status + ' bukan JSON. Pastikan api.php versi terbaru.' };
            }
        }

        const rowsOrEmpty = (arr, cols, html) => arr.length ? html : `<tr><td colspan="${cols}" class="empty">Belum ada data.</td></tr>`;

        // ---------- PELANGGAN ----------
        function renderCustomers() {
            const t = document.getElementById('customerTable');
            t.innerHTML = rowsOrEmpty(customers, 5, customers.map(c => `<tr>
                <td><b>#CUS-${String(c.id).padStart(3, '0')}</b></td>
                <td><div class="customer">${esc(c.name)}</div></td>
                <td>${esc(c.phone)}</td>
                <td>${esc((c.created_at || '').split(' ')[0])}</td>
                <td><div class="row-actions"><button class="btn-sm" onclick="editCustomer(${c.id})">Edit</button><button class="btn-sm danger" onclick="deleteCustomer(${c.id})">Hapus</button></div></td></tr>`).join(''));
        }
        function resetCustomerForm() {
            document.getElementById('customerForm').reset();
            document.getElementById('custId').value = '';
            document.getElementById('custFormTitle').textContent = 'Tambah Pelanggan';
            document.getElementById('custCancel').style.display = 'none';
        }
        function editCustomer(id) {
            const c = customers.find(x => Number(x.id) === Number(id));
            if (!c) return;
            document.getElementById('custId').value = c.id;
            document.getElementById('custName').value = c.name;
            document.getElementById('custPhone').value = c.phone;
            document.getElementById('custFormTitle').textContent = 'Edit Pelanggan';
            document.getElementById('custCancel').style.display = '';
            document.getElementById('custName').focus();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        async function deleteCustomer(id) {
            const c = customers.find(x => Number(x.id) === Number(id));
            if (!c || !confirm(`Hapus pelanggan ${c.name}?`)) return;
            const r = await api('delete_customer', { id });
            toast(r.message);
            if (r.success) await loadDatabaseData();
        }
        document.getElementById('customerForm').addEventListener('submit', async e => {
            e.preventDefault();
            const id = document.getElementById('custId').value;
            const r = await api(id ? 'update_customer' : 'add_customer', {
                id, name: document.getElementById('custName').value.trim(), phone: document.getElementById('custPhone').value.trim()
            });
            toast(r.message);
            if (r.success) { resetCustomerForm(); await loadDatabaseData(); }
        });

        // ---------- KARYAWAN ----------
        function renderEmployees() {
            const t = document.getElementById('employeeTable');
            t.innerHTML = rowsOrEmpty(employees, 7, employees.map(e => `<tr>
                <td><b>#EMP-${String(e.id).padStart(3, '0')}</b></td>
                <td><div class="customer">${esc(e.name)}</div></td>
                <td>${esc(e.phone)}</td>
                <td>${esc(e.position)}</td>
                <td>${esc(e.hire_date)}</td>
                <td><span class="status ${e.status === 'Aktif' ? 'done' : 'taken'}">${esc(e.status)}</span></td>
                <td><div class="row-actions"><button class="btn-sm" onclick="editEmployee(${e.id})">Edit</button><button class="btn-sm danger" onclick="deleteEmployee(${e.id})">Hapus</button></div></td></tr>`).join(''));
        }
        function resetEmployeeForm() {
            document.getElementById('employeeForm').reset();
            document.getElementById('empId').value = '';
            document.getElementById('empHire').value = todayIso();
            document.getElementById('empFormTitle').textContent = 'Tambah Karyawan';
            document.getElementById('empCancel').style.display = 'none';
        }
        function editEmployee(id) {
            const e = employees.find(x => Number(x.id) === Number(id));
            if (!e) return;
            document.getElementById('empId').value = e.id;
            document.getElementById('empName').value = e.name;
            document.getElementById('empPhone').value = e.phone;
            document.getElementById('empPosition').value = e.position;
            document.getElementById('empHire').value = e.hire_date;
            document.getElementById('empStatus').value = e.status || 'Aktif';
            document.getElementById('empFormTitle').textContent = 'Edit Karyawan';
            document.getElementById('empCancel').style.display = '';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        async function deleteEmployee(id) {
            const e = employees.find(x => Number(x.id) === Number(id));
            if (!e || !confirm(`Hapus karyawan ${e.name}?`)) return;
            const r = await api('delete_employee', { id });
            toast(r.message);
            if (r.success) await loadDatabaseData();
        }
        document.getElementById('employeeForm').addEventListener('submit', async e => {
            e.preventDefault();
            const id = document.getElementById('empId').value;
            const r = await api(id ? 'update_employee' : 'add_employee', {
                id, name: document.getElementById('empName').value.trim(), phone: document.getElementById('empPhone').value.trim(),
                position: document.getElementById('empPosition').value.trim(), hire_date: document.getElementById('empHire').value,
                status: document.getElementById('empStatus').value
            });
            toast(r.message);
            if (r.success) { resetEmployeeForm(); await loadDatabaseData(); }
        });
        document.getElementById('empHire').value = todayIso();

        // ---------- LAYANAN ----------
        function serviceOptionsHtml() {
            return services.length ? services.map(s => `<option value="${s.id}" data-price="${Number(s.price_per_unit)}">${esc(String(s.service_name).trim())} — ${rupiah(Number(s.price_per_unit))}/${esc(s.unit)}</option>`).join('') : '<option value="">Belum ada layanan</option>';
        }
        function fillServiceSelects() {
            const sel = document.getElementById('serviceType');
            const keep = sel.value;
            sel.innerHTML = serviceOptionsHtml();
            if (keep) sel.value = keep;
            if (sel.selectedIndex < 0) sel.selectedIndex = 0;
        }
        function renderServices() {
            const t = document.getElementById('serviceTable');
            t.innerHTML = rowsOrEmpty(services, 6, services.map(s => `<tr>
                <td><b>#SRV-${String(s.id).padStart(3, '0')}</b></td>
                <td><div class="customer">${esc(String(s.service_name).trim())}</div></td>
                <td>${rupiah(Number(s.price_per_unit))}</td>
                <td>${esc(s.unit)}</td>
                <td>${esc(s.description || '-')}</td>
                <td><div class="row-actions"><button class="btn-sm" onclick="editService(${s.id})">Edit</button><button class="btn-sm danger" onclick="deleteService(${s.id})">Hapus</button></div></td></tr>`).join(''));
        }
        function resetServiceForm() {
            document.getElementById('serviceForm').reset();
            document.getElementById('svcId').value = '';
            document.getElementById('svcUnit').value = 'kg';
            document.getElementById('svcFormTitle').textContent = 'Tambah Layanan';
            document.getElementById('svcCancel').style.display = 'none';
        }
        function editService(id) {
            const s = services.find(x => Number(x.id) === Number(id));
            if (!s) return;
            document.getElementById('svcId').value = s.id;
            document.getElementById('svcName').value = String(s.service_name).trim();
            document.getElementById('svcPrice').value = Number(s.price_per_unit);
            document.getElementById('svcUnit').value = s.unit;
            document.getElementById('svcDesc').value = s.description || '';
            document.getElementById('svcFormTitle').textContent = 'Edit Layanan';
            document.getElementById('svcCancel').style.display = '';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        async function deleteService(id) {
            const s = services.find(x => Number(x.id) === Number(id));
            if (!s || !confirm(`Hapus layanan ${String(s.service_name).trim()}?`)) return;
            const r = await api('delete_service', { id });
            toast(r.message);
            if (r.success) await loadDatabaseData();
        }
        document.getElementById('serviceForm').addEventListener('submit', async e => {
            e.preventDefault();
            const id = document.getElementById('svcId').value;
            const r = await api(id ? 'update_service' : 'add_service', {
                id, service_name: document.getElementById('svcName').value.trim(), price_per_unit: document.getElementById('svcPrice').value,
                unit: document.getElementById('svcUnit').value.trim(), description: document.getElementById('svcDesc').value.trim()
            });
            toast(r.message);
            if (r.success) { resetServiceForm(); await loadDatabaseData(); }
        });

        // ---------- ADMIN ----------
        let adminList = [], adminMe = '';
        async function loadAdmins() {
            const r = await api('get_admins', {}, 'GET');
            const t = document.getElementById('adminTable');
            if (!r.success) { t.innerHTML = `<tr><td colspan="5" class="empty">${esc(r.message)}</td></tr>`; return; }
            adminList = r.admins; adminMe = String(r.me);
            t.innerHTML = rowsOrEmpty(adminList, 5, adminList.map(a => {
                const me = String(a.id) === adminMe;
                return `<tr><td><b>#ADM-${String(a.id).padStart(3, '0')}</b></td><td><div class="customer">${esc(a.name)}${me ? ' <span class="tag">Anda</span>' : ''}</div></td><td>${esc(a.username)}</td><td>${esc((a.created_at || '').split(' ')[0])}</td>
                <td><div class="row-actions"><button class="btn-sm" onclick="openPw(${a.id})">Ganti Password</button>${me ? '' : `<button class="btn-sm danger" onclick="deleteAdmin(${a.id})">Hapus</button>`}</div></td></tr>`;
            }).join(''));
        }
        document.getElementById('adminForm').addEventListener('submit', async e => {
            e.preventDefault();
            const r = await api('add_admin', {
                name: document.getElementById('admName').value.trim(), username: document.getElementById('admUser').value.trim(),
                password: document.getElementById('admPass').value
            });
            toast(r.message);
            if (r.success) { e.target.reset(); loadAdmins(); }
        });
        function openPw(id) {
            const a = adminList.find(x => Number(x.id) === Number(id));
            if (!a) return;
            const me = String(a.id) === adminMe;
            document.getElementById('pwAdminId').value = a.id;
            document.getElementById('pwInfo').textContent = `Akun: ${a.username}`;
            document.getElementById('pwCurrentWrap').style.display = me ? 'block' : 'none';
            document.getElementById('pwCurrent').value = '';
            document.getElementById('pwNew').value = '';
            document.getElementById('pwModal').classList.add('show');
        }
        function closePw() { document.getElementById('pwModal').classList.remove('show'); }
        async function savePw() {
            const r = await api('change_admin_password', {
                admin_id: document.getElementById('pwAdminId').value,
                password: document.getElementById('pwNew').value,
                current_password: document.getElementById('pwCurrent').value
            });
            toast(r.message);
            if (r.success) closePw();
        }
        async function deleteAdmin(id) {
            const a = adminList.find(x => Number(x.id) === Number(id));
            if (!a || !confirm(`Hapus admin ${a.username}?`)) return;
            const r = await api('delete_admin', { admin_id: id });
            toast(r.message);
            if (r.success) loadAdmins();
        }

        // ---------- CETAK ----------
        const PRINT_CSS = `@page{size:A4;margin:16mm 14mm}*{box-sizing:border-box}body{font-family:Arial,Helvetica,sans-serif;color:#20332b;font-size:12px;margin:0}h1{margin:0 0 4px;font-size:20px;color:#176b55}h2{margin:0 0 2px;font-size:14px}.meta{color:#5d6b64;font-size:11px;margin-bottom:14px;border-bottom:2px solid #176b55;padding-bottom:8px}table{width:100%;border-collapse:collapse}th{background:#e8f5ef;text-align:left;padding:7px;border:1px solid #c9d8cf;font-size:11px}td{padding:6px 7px;border:1px solid #dde6e0}.num{text-align:right}.jr-head td{background:#f4f9f6;font-weight:700}.jr-total td{font-weight:700}.btn-sm,.tag{display:none}tr{page-break-inside:avoid}.noprint{display:none}h3{font-size:13px;margin:18px 0 6px;color:#176b55}.sign{margin-top:36px;display:flex;justify-content:flex-end}.sign div{width:200px;text-align:center}.sign .line{margin-top:60px;border-top:1px solid #20332b;padding-top:4px}`;
        function printHtml(title, bodyHtml, css) {
            const frame = document.createElement('iframe');
            frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0';
            document.body.appendChild(frame);
            const doc = frame.contentWindow.document;
            doc.open();
            doc.write(`<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>${esc(title)}</title><style>${css || PRINT_CSS}</style></head><body>${bodyHtml}</body></html>`);
            doc.close();
            setTimeout(() => {
                frame.contentWindow.focus();
                frame.contentWindow.print();
                setTimeout(() => frame.remove(), 1500);
            }, 250);
        }

        function printReceipt(o) {
            const line = (k, v, b) => `<div class="r"><span>${esc(k)}</span>${b ? '<b>' : '<span>'}${esc(v)}${b ? '</b>' : '</span>'}</div>`;
            const unit = o.weight > 0 ? rupiah(Math.round(o.total / o.weight)) : '-';
            const pays = o.payments.map(p => line(`${dateFmt(String(p.date || '').split(' ')[0])} ${p.method}`, rupiah(p.amount))).join('');
            const remain = remainOf(o);
            const stamp = o.status === 'Dibatalkan' ? 'DIBATALKAN' : (remain <= 0 ? 'LUNAS' : 'BELUM LUNAS');
            const css = `@page{size:80mm auto;margin:3mm}*{box-sizing:border-box}body{font-family:'Courier New',monospace;font-size:12px;width:74mm;margin:0;color:#000}.c{text-align:center}hr{border:0;border-top:1px dashed #000;margin:6px 0}.r{display:flex;justify-content:space-between;gap:8px}.big{font-size:15px;font-weight:700}.stamp{text-align:center;font-weight:700;border:2px solid #000;padding:3px;margin:8px 0;letter-spacing:2px}`;
            printHtml('Struk ' + o.id, `
                <div class="c big">FRESHFOLD LAUNDRY</div>
                <div class="c">Pakaian bersih, hati tenang</div>
                <hr>
                ${line('No. Pesanan', o.id, true)}
                ${line('Pelanggan', o.name)}
                ${line('No. HP', o.phone)}
                ${line('Tgl Masuk', dateFmt(o.date))}
                ${line('Est. Selesai', dateFmt(String(o.due || '').split(' ')[0]))}
                <hr>
                ${line('Layanan', o.service)}
                ${line(`${o.weight} x ${unit}`, rupiah(o.total))}
                <hr>
                ${line('TOTAL', rupiah(o.total), true)}
                ${pays}
                ${line('Dibayar', rupiah(o.paid))}
                ${line('SISA', rupiah(remain), true)}
                <div class="stamp">${stamp}</div>
                <div class="c">Terima kasih sudah memilih FreshFold!</div>
                <div class="c">Simpan struk ini untuk pengambilan.</div>
                <div class="c" style="margin-top:6px;font-size:10px">${esc(new Date().toLocaleString('id-ID'))}</div>`, css);
        }

        // ---------- JURNAL & LAPORAN KEUANGAN ----------
        let jrTab = 'journal';
        const jrNames = { journal: 'Jurnal Umum', ledger: 'Buku Besar', pl: 'Laporan Laba Rugi', balance: 'Neraca', cash: 'Mutasi Kas' };

        async function ensureCoa() {
            if (coaData.length) return;
            const r = await api('get_coa', {}, 'GET');
            if (r.success) coaData = r.coa || [];
        }
        function loadJournalPage() {
            const f = document.getElementById('jrFrom'), t = document.getElementById('jrTo');
            if (!f.value && !t.value && monthState.jr) setMonth('jr', monthState.jr, true);
            renderJournalTab();
        }
        function setJrTab(t) {
            jrTab = t;
            document.querySelectorAll('#jrTabs .tab').forEach(b => b.classList.toggle('active', b.dataset.tab === t));
            document.getElementById('jrLedgerAcc').style.display = t === 'ledger' ? '' : 'none';
            document.getElementById('jrCashAcc').style.display = t === 'cash' ? '' : 'none';
            document.getElementById('jrCashAdd').style.display = t === 'cash' ? '' : 'none';
            renderJournalTab();
        }
        const jrRange = () => ({ from: document.getElementById('jrFrom').value, to: document.getElementById('jrTo').value });
        const money = n => Number(n) ? rupiah(n) : '';

        async function renderJournalTab() {
            const box = document.getElementById('jrContent');
            box.innerHTML = '<div class="empty">Memuat...</div>';
            await ensureCoa();
            const range = jrRange();
            let html = '';
            if (jrTab === 'journal') {
                const r = await api('get_journals', range, 'GET');
                if (!r.success) { box.innerHTML = `<div class="empty">${esc(r.message)}</div>`; return; }
                let td = 0, tk = 0;
                const body = r.journals.map(j => {
                    const manual = !j.ref_type;
                    let h = `<tr class="jr-head"><td>${dateFmt(j.journal_date)}</td><td>${esc(j.description)}<span class="tag">${manual ? 'Manual' : 'Otomatis'}</span></td><td></td><td class="num">${manual ? `<button class="btn-sm danger" onclick="deleteJournal(${j.id})">Hapus</button>` : ''}</td></tr>`;
                    j.lines.forEach(l => {
                        td += Number(l.debit); tk += Number(l.credit);
                        h += `<tr><td></td><td style="padding-left:${Number(l.credit) > 0 ? 30 : 8}px">${esc(l.kode_akun)} — ${esc(l.nama_akun || '')}</td><td class="num">${money(l.debit)}</td><td class="num">${money(l.credit)}</td></tr>`;
                    });
                    return h;
                }).join('');
                html = `<table><thead><tr><th>TANGGAL</th><th>AKUN / KETERANGAN</th><th class="num">DEBIT</th><th class="num">KREDIT</th></tr></thead><tbody>${body || '<tr><td colspan="4" class="empty">Belum ada jurnal pada periode ini.</td></tr>'}</tbody>${body ? `<tfoot><tr class="jr-total"><td colspan="2">Total</td><td class="num">${rupiah(td)}</td><td class="num">${rupiah(tk)}</td></tr></tfoot>` : ''}</table>`;
            } else if (jrTab === 'balance') {
                // NERACA (Laporan Posisi Keuangan) per tanggal: akumulatif sejak awal pencatatan sampai tanggal akhir.
                const asOf = range.to || todayIso();
                const r = await api('get_trial_balance', { from: '', to: asOf }, 'GET');
                if (!r.success) { box.innerHTML = `<div class="empty">${esc(r.message)}</div>`; return; }
                const rows = r.rows.map(x => ({ ...x, d: Number(x.debit), k: Number(x.credit) })).filter(x => x.d || x.k);
                if (!rows.length) { box.innerHTML = '<div class="empty">Belum ada data untuk menyusun neraca.</div>'; return; }
                const fixedRe = /mesin|peralatan|kendaraan|bangunan|tanah|inventaris|akumulasi/i;
                const dr = x => ({ ...x, v: x.d - x.k }), cr = x => ({ ...x, v: x.k - x.d });
                const aset = rows.filter(x => x.kategori === 'Aset').map(dr);
                const asetLancar = aset.filter(x => !fixedRe.test(x.nama_akun));
                const asetTetap = aset.filter(x => fixedRe.test(x.nama_akun));
                const kewP = rows.filter(x => x.kategori === 'Kewajiban' && /^2-1/.test(x.kode_akun)).map(cr);
                const kewJ = rows.filter(x => x.kategori === 'Kewajiban' && !/^2-1/.test(x.kode_akun)).map(cr);
                const pendTot = rows.filter(x => x.kategori === 'Pendapatan').reduce((s, x) => s + x.k - x.d, 0);
                const bebTot = rows.filter(x => x.kategori === 'Beban').reduce((s, x) => s + x.d - x.k, 0);
                const laba = pendTot - bebTot;
                const eku = [...rows.filter(x => x.kategori === 'Ekuitas').map(cr), { kode_akun: '', nama_akun: laba >= 0 ? 'Laba Berjalan' : 'Rugi Berjalan', v: laba }];
                const sum = a => a.reduce((s, x) => s + x.v, 0);
                const amt = v => v < 0 ? '(' + rupiah(-v) + ')' : rupiah(v);
                const line = x => `<tr><td>${esc(x.kode_akun)}</td><td style="padding-left:22px">${esc(x.nama_akun)}</td><td class="num">${amt(x.v)}</td></tr>`;
                const grp = (title, arr) => arr.length ? `<tr class="jr-head"><td colspan="3">${title}</td></tr>${arr.map(line).join('')}<tr class="jr-total"><td colspan="2">Jumlah ${title}</td><td class="num">${amt(sum(arr))}</td></tr>` : '';
                const totAset = sum(aset), totKe = sum(kewP) + sum(kewJ) + sum(eku);
                const selisih = Math.round((totAset - totKe) * 100) / 100;
                html = `<div class="muted" style="margin-bottom:10px">Posisi keuangan per <b>${dateFmt(asOf)}</b> (akumulatif sejak awal pencatatan).</div>` +
                    `<table><thead><tr><th>KODE</th><th>AKUN</th><th class="num">JUMLAH</th></tr></thead><tbody>` +
                    `<tr class="jr-head"><td colspan="3">ASET</td></tr>${grp('Aset Lancar', asetLancar)}${grp('Aset Tetap (neto)', asetTetap)}` +
                    `<tr class="jr-total"><td colspan="2">TOTAL ASET</td><td class="num">${amt(totAset)}</td></tr>` +
                    `<tr class="jr-head"><td colspan="3">KEWAJIBAN DAN EKUITAS</td></tr>${grp('Kewajiban Jangka Pendek', kewP)}${grp('Kewajiban Jangka Panjang', kewJ)}${grp('Ekuitas', eku)}` +
                    `<tr class="jr-total"><td colspan="2">TOTAL KEWAJIBAN DAN EKUITAS <span class="tag">${selisih === 0 ? 'Seimbang ✓' : 'Tidak seimbang, selisih ' + rupiah(Math.abs(selisih))}</span></td><td class="num">${amt(totKe)}</td></tr>` +
                    `</tbody></table>`;
            } else if (jrTab === 'pl') {
                const r = await api('get_trial_balance', range, 'GET');
                if (!r.success) { box.innerHTML = `<div class="empty">${esc(r.message)}</div>`; return; }
                const rows = r.rows.map(x => ({ ...x, d: Number(x.debit), k: Number(x.credit) })).filter(x => x.d || x.k);
                {
                    const pend = rows.filter(x => x.kategori === 'Pendapatan').map(x => ({ ...x, v: x.k - x.d }));
                    const beb = rows.filter(x => x.kategori === 'Beban').map(x => ({ ...x, v: x.d - x.k }));
                    const sum = a => a.reduce((s, x) => s + x.v, 0);
                    const sect = (title, arr) => `<tr class="jr-head"><td colspan="3">${title}</td></tr>` + (arr.map(x => `<tr><td>${esc(x.kode_akun)}</td><td>${esc(x.nama_akun)}</td><td class="num">${rupiah(x.v)}</td></tr>`).join('') || '<tr><td colspan="3" class="muted">Tidak ada</td></tr>') + `<tr class="jr-total"><td colspan="2">Total ${title}</td><td class="num">${rupiah(sum(arr))}</td></tr>`;
                    const net = sum(pend) - sum(beb);
                    html = `<table><thead><tr><th>KODE</th><th>AKUN</th><th class="num">JUMLAH</th></tr></thead><tbody>${sect('Pendapatan', pend)}${sect('Beban', beb)}<tr class="jr-total"><td colspan="2">${net >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH'}</td><td class="num" style="color:${net >= 0 ? 'var(--green)' : 'var(--red)'}">${rupiah(Math.abs(net))}</td></tr></tbody></table>`;
                }
            } else if (jrTab === 'cash') {
                html = await buildCashMutation(range);
                if (html === null) return;
            } else {
                // BUKU BESAR: per akun, saldo awal, kolom debit/kredit, ref jurnal, saldo berjalan (debit/kredit), jumlah mutasi, saldo akhir.
                const sel = document.getElementById('jrLedgerAcc');
                if (!sel.options.length) sel.innerHTML = '<option value="all">Semua Akun</option>' + coaData.map(a => `<option value="${esc(a.kode_akun)}">${esc(a.kode_akun)} — ${esc(a.nama_akun)}</option>`).join('');
                let blocks;
                if (sel.value === 'all') {
                    const r = await api('get_ledger_all', range, 'GET');
                    if (!r.success) { box.innerHTML = `<div class="empty">${esc(r.message)}</div>`; return; }
                    blocks = r.ledgers || [];
                } else {
                    const r = await api('get_ledger', { kode: sel.value, ...range }, 'GET');
                    if (!r.success) { box.innerHTML = `<div class="empty">${esc(r.message)}</div>`; return; }
                    blocks = [r];
                }
                const refNo = id => 'JU-' + String(id).padStart(4, '0');
                const saldoCells = (n, normal) => {
                    n = Math.round(n * 100) / 100;
                    if (!n) return normal === 'Kredit' ? `<td class="num"></td><td class="num">${rupiah(0)}</td>` : `<td class="num">${rupiah(0)}</td><td class="num"></td>`;
                    return `<td class="num">${n > 0 ? rupiah(n) : ''}</td><td class="num">${n < 0 ? rupiah(-n) : ''}</td>`;
                };
                const block = L => {
                    const a = L.account || {};
                    let net = Number(L.opening) || 0, td = 0, tk = 0, body = '';
                    if (Math.abs(net) > 0.004) body += `<tr class="jr-head"><td>${range.from ? dateFmt(range.from) : ''}</td><td>Saldo awal</td><td></td><td class="num"></td><td class="num"></td>${saldoCells(net, a.saldo_normal)}</tr>`;
                    (L.rows || []).forEach(x => {
                        const d = Number(x.debit), k = Number(x.credit);
                        td += d; tk += k; net += d - k;
                        body += `<tr><td>${dateFmt(x.journal_date)}</td><td>${esc(x.description)}</td><td>${refNo(x.journal_id)}</td><td class="num">${money(d)}</td><td class="num">${money(k)}</td>${saldoCells(net, a.saldo_normal)}</tr>`;
                    });
                    const foot = `<tfoot><tr class="jr-total"><td colspan="3">Jumlah mutasi</td><td class="num">${rupiah(td)}</td><td class="num">${rupiah(tk)}</td><td colspan="2"></td></tr><tr class="jr-total"><td colspan="5">Saldo akhir</td>${saldoCells(net, a.saldo_normal)}</tr></tfoot>`;
                    return `<h3 style="margin:18px 0 8px">${esc(a.kode_akun)} — ${esc(a.nama_akun)} <span class="tag">${esc(a.kategori)} · saldo normal ${esc(a.saldo_normal)}</span></h3>` +
                        `<table><thead><tr><th>TANGGAL</th><th>KETERANGAN</th><th>REF</th><th class="num">DEBIT</th><th class="num">KREDIT</th><th class="num">SALDO DEBIT</th><th class="num">SALDO KREDIT</th></tr></thead><tbody>${body || '<tr><td colspan="7" class="empty">Tidak ada mutasi pada periode ini.</td></tr>'}</tbody>${foot}</table>`;
                };
                html = blocks.length ? blocks.map(block).join('') : '<div class="empty">Belum ada mutasi pada periode ini.</div>';
            }
            box.innerHTML = html;
        }

        // Mutasi Kas: otomatis dari jurnal akun Kas & Bank (pembayaran pesanan + jurnal manual yang menyentuh kas).
        function cashAccounts() {
            const list = coaData.filter(a => a.kategori === 'Aset' && (/^1-1[12]00$/.test(a.kode_akun) || /\b(kas|bank)\b/i.test(a.nama_akun)));
            return list.length ? list : [{ kode_akun: '1-1100', nama_akun: 'Kas' }, { kode_akun: '1-1200', nama_akun: 'Bank BCA' }];
        }
        async function buildCashMutation(range) {
            const box = document.getElementById('jrContent');
            const sel = document.getElementById('jrCashAcc');
            const accs = cashAccounts();
            if (sel.options.length !== accs.length + 1) sel.innerHTML = '<option value="all">Semua Kas & Bank</option>' + accs.map(a => `<option value="${esc(a.kode_akun)}">${esc(a.kode_akun)} — ${esc(a.nama_akun)}</option>`).join('');
            const use = sel.value === 'all' ? accs : accs.filter(a => a.kode_akun === sel.value);
            let opening = 0, rows = [];
            for (const a of use) {
                if (range.from) {
                    const d = new Date(range.from + 'T00:00:00'); d.setDate(d.getDate() - 1);
                    const o = await api('get_ledger', { kode: a.kode_akun, from: '', to: iso(d) }, 'GET');
                    if (!o.success) { box.innerHTML = `<div class="empty">${esc(o.message)}</div>`; return null; }
                    o.rows.forEach(x => { opening += Number(x.debit) - Number(x.credit); });
                }
                const r = await api('get_ledger', { kode: a.kode_akun, ...range }, 'GET');
                if (!r.success) { box.innerHTML = `<div class="empty">${esc(r.message)}</div>`; return null; }
                r.rows.forEach(x => rows.push({ ...x, acc: a.nama_akun }));
            }
            rows.sort((x, y) => String(x.journal_date).localeCompare(String(y.journal_date)));
            let bal = opening, tin = 0, tout = 0;
            const body = rows.map(x => {
                const i = Number(x.debit), o = Number(x.credit);
                tin += i; tout += o; bal += i - o;
                return `<tr><td>${dateFmt(x.journal_date)}</td><td>${esc(x.description)}</td><td>${esc(x.acc)}</td><td class="num" style="color:var(--green)">${money(i)}</td><td class="num" style="color:var(--red)">${money(o)}</td><td class="num">${rupiah(bal)}</td><td class="num noprint">${x.ref_type ? '<span class="tag" title="Hapus lewat Kelola Pesanan (hapus pembayarannya)">Otomatis</span>' : (x.journal_id ? `<button class="btn-sm danger" onclick="deleteJournal(${x.journal_id})">Hapus</button>` : '')}</td></tr>`;
            }).join('');
            const card = (t, v, n) => `<div class="stat"><div class="stat-top">${t}</div><div class="stat-value">${v}</div><div class="stat-note">${n}</div></div>`;
            return `<div class="stats" style="margin-bottom:14px">${card('Saldo Awal', rupiah(opening), 'Sebelum periode ini')}${card('Kas Masuk', rupiah(tin), rows.filter(x => Number(x.debit)).length + ' transaksi')}${card('Kas Keluar', rupiah(tout), rows.filter(x => Number(x.credit)).length + ' transaksi')}${card('Saldo Akhir', rupiah(bal), 'Otomatis dari jurnal')}</div>` +
                `<table><thead><tr><th>TANGGAL</th><th>KETERANGAN</th><th>AKUN</th><th class="num">MASUK</th><th class="num">KELUAR</th><th class="num">SALDO</th><th class="noprint"></th></tr></thead><tbody><tr class="jr-head"><td colspan="5">Saldo awal</td><td class="num">${rupiah(opening)}</td><td class="noprint"></td></tr>${body || '<tr><td colspan="7" class="empty">Tidak ada mutasi kas pada periode ini.</td></tr>'}</tbody></table>`;
        }

        // ---- Input mutasi kas (jurnal manual otomatis seimbang) ----
        const accOpts = (arr, sel) => arr.map(a => `<option value="${esc(a.kode_akun)}"${a.kode_akun === sel ? ' selected' : ''}>${esc(a.nama_akun)}</option>`).join('');
        async function openCashForm() {
            await ensureCoa();
            document.getElementById('cmType').value = 'out';
            document.getElementById('cmDate').value = todayIso();
            ['cmAmt', 'cmDesc'].forEach(id => document.getElementById(id).value = '');
            cashFormType();
            document.getElementById('cashModal').classList.add('show');
        }
        function closeCashForm() { document.getElementById('cashModal').classList.remove('show'); }
        function cashFormType() {
            const t = document.getElementById('cmType').value, cash = cashAccounts(), codes = cash.map(a => a.kode_akun);
            const other = coaData.filter(a => !codes.includes(a.kode_akun));
            const set = (id, h) => document.getElementById(id).innerHTML = h;
            if (t === 'move') {
                document.getElementById('cmAccLbl').textContent = 'Dari';
                document.getElementById('cmOppLbl').textContent = 'Ke';
                set('cmAcc', accOpts(cash, cash[0] && cash[0].kode_akun));
                set('cmOpp', accOpts(cash, cash[1] && cash[1].kode_akun));
            } else if (t === 'in') {
                document.getElementById('cmAccLbl').textContent = 'Masuk ke';
                document.getElementById('cmOppLbl').textContent = 'Sumber';
                set('cmAcc', accOpts(cash));
                set('cmOpp', accOpts(other.filter(a => a.kategori !== 'Beban'), '4-1300'));
            } else {
                document.getElementById('cmAccLbl').textContent = 'Dibayar dari';
                document.getElementById('cmOppLbl').textContent = 'Untuk keperluan';
                set('cmAcc', accOpts(cash));
                set('cmOpp', accOpts(other.filter(a => a.kategori !== 'Pendapatan'), '5-1700'));
            }
        }
        async function saveCashForm() {
            const t = document.getElementById('cmType').value, acc = document.getElementById('cmAcc').value, opp = document.getElementById('cmOpp').value;
            const amt = Number(document.getElementById('cmAmt').value), desc = document.getElementById('cmDesc').value.trim();
            if (!(amt > 0)) { toast('Nominal harus lebih dari 0'); return; }
            if (!desc) { toast('Keterangan wajib diisi'); return; }
            if (t === 'move' && acc === opp) { toast('Akun asal dan tujuan harus berbeda'); return; }
            const lines = t === 'out' ? [{ kode_akun: opp, debit: amt, credit: 0 }, { kode_akun: acc, debit: 0, credit: amt }]
                                      : [{ kode_akun: t === 'move' ? opp : acc, debit: amt, credit: 0 }, { kode_akun: t === 'move' ? acc : opp, debit: 0, credit: amt }];
            const r = await api('add_journal', { date: document.getElementById('cmDate').value, description: desc, lines: JSON.stringify(lines) });
            toast(r.message);
            if (r.success) { closeCashForm(); renderJournalTab(); }
        }

        // ---- Laporan keuangan bulanan (cetak / simpan PDF) ----
        async function printMonthlyReport() {
            const key = monthState.jr || curMonthKey();
            const [from, to] = monthBounds(key);
            toast('Menyiapkan laporan ' + monthLabel(key) + '...');
            await ensureCoa();
            const tb = await api('get_trial_balance', { from, to }, 'GET');
            if (!tb.success) { toast(tb.message || 'Gagal memuat laporan'); return; }
            const rows = tb.rows.map(x => ({ ...x, d: Number(x.debit), k: Number(x.credit) })).filter(x => x.d || x.k);
            const pend = rows.filter(x => x.kategori === 'Pendapatan').map(x => ({ ...x, v: x.k - x.d }));
            const beb = rows.filter(x => x.kategori === 'Beban').map(x => ({ ...x, v: x.d - x.k }));
            const sum = a => a.reduce((s, x) => s + x.v, 0), net = sum(pend) - sum(beb);
            // kas & bank
            const prev = new Date(from + 'T00:00:00'); prev.setDate(prev.getDate() - 1);
            const accRows = [], tx = [];
            for (const a of cashAccounts()) {
                const o = await api('get_ledger', { kode: a.kode_akun, from: '', to: iso(prev) }, 'GET');
                const m = await api('get_ledger', { kode: a.kode_akun, from, to }, 'GET');
                if (!o.success || !m.success) { toast((o.message || m.message) || 'Gagal memuat kas'); return; }
                const open = o.rows.reduce((s, x) => s + Number(x.debit) - Number(x.credit), 0);
                const tin = m.rows.reduce((s, x) => s + Number(x.debit), 0), tout = m.rows.reduce((s, x) => s + Number(x.credit), 0);
                accRows.push({ name: a.nama_akun, open, tin, tout, end: open + tin - tout });
                m.rows.forEach(x => tx.push({ ...x, acc: a.nama_akun }));
            }
            tx.sort((x, y) => String(x.journal_date).localeCompare(String(y.journal_date)));
            const t = k => accRows.reduce((s, x) => s + x[k], 0);
            // pesanan bulan ini
            const mo = orders.filter(o => o.date >= from && o.date <= to && o.status !== 'Dibatalkan');
            const received = paymentsSum(from, to);
            const cancelled = orders.filter(o => o.date >= from && o.date <= to && o.status === 'Dibatalkan').length;
            const kv = (k, v) => `<tr><td>${k}</td><td class="num">${v}</td></tr>`;
            const lr = (title, arr) => `<tr class="jr-head"><td colspan="2">${title}</td></tr>` + (arr.map(x => kv(esc(x.kode_akun) + ' ' + esc(x.nama_akun), rupiah(x.v))).join('') || '<tr><td colspan="2">Tidak ada</td></tr>') + `<tr class="jr-total"><td>Total ${title}</td><td class="num">${rupiah(sum(arr))}</td></tr>`;
            const body = `<h1>FreshFold Laundry</h1><h2>Laporan Keuangan Bulanan</h2><div class="meta">Periode ${monthLabel(key)} (${dateFmt(from)} – ${dateFmt(to)}) &nbsp;|&nbsp; Dicetak ${dateFmt(todayIso())}</div>
                <h3>1. Ringkasan Operasional</h3><table><tbody>${kv('Jumlah pesanan', mo.length + ' pesanan' + (cancelled ? ' (' + cancelled + ' dibatalkan, tidak dihitung)' : ''))}${kv('Total berat / jumlah', mo.reduce((s, o) => s + o.weight, 0).toLocaleString('id-ID'))}${kv('Total nilai pesanan', rupiah(mo.reduce((s, o) => s + o.total, 0)))}${kv('Uang diterima bulan ini (berdasarkan tanggal bayar)', rupiah(received))}${kv('Tagihan belum dibayar (pesanan bulan ini)', rupiah(mo.reduce((s, o) => s + remainOf(o), 0)))}</tbody></table>
                <h3>2. Laba Rugi</h3><table><tbody>${lr('Pendapatan', pend)}${lr('Beban', beb)}<tr class="jr-total"><td>${net >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH'}</td><td class="num">${rupiah(Math.abs(net))}</td></tr></tbody></table>
                <h3>3. Ringkasan Kas &amp; Bank</h3><table><thead><tr><th>Akun</th><th class="num">Saldo Awal</th><th class="num">Masuk</th><th class="num">Keluar</th><th class="num">Saldo Akhir</th></tr></thead><tbody>${accRows.map(a => `<tr><td>${esc(a.name)}</td><td class="num">${rupiah(a.open)}</td><td class="num">${rupiah(a.tin)}</td><td class="num">${rupiah(a.tout)}</td><td class="num">${rupiah(a.end)}</td></tr>`).join('')}<tr class="jr-total"><td>Total</td><td class="num">${rupiah(t('open'))}</td><td class="num">${rupiah(t('tin'))}</td><td class="num">${rupiah(t('tout'))}</td><td class="num">${rupiah(t('end'))}</td></tr></tbody></table>
                <h3>4. Rincian Mutasi Kas</h3><table><thead><tr><th>Tanggal</th><th>Keterangan</th><th>Akun</th><th class="num">Masuk</th><th class="num">Keluar</th></tr></thead><tbody>${tx.map(x => `<tr><td>${dateFmt(x.journal_date)}</td><td>${esc(x.description)}</td><td>${esc(x.acc)}</td><td class="num">${money(x.debit)}</td><td class="num">${money(x.credit)}</td></tr>`).join('') || '<tr><td colspan="5">Tidak ada mutasi kas.</td></tr>'}</tbody></table>
                <div class="sign"><div>Mengetahui,<div class="line">Pemilik / Admin</div></div></div>`;
            printHtml('Laporan Keuangan ' + monthLabel(key), body);
        }

        // ---- Pengingat laundry belum diambil ----
        function pickupAge(o) { const ref = String(o.due || o.date || '').split(' ')[0]; return ref ? Math.max(0, dayDiff(todayIso(), ref)) : 0; }
        function remindedMap() { try { return JSON.parse(localStorage.getItem('ff_reminded') || '{}'); } catch (e) { return {}; } }
        function markReminded(id) { try { const m = remindedMap(); m[id] = todayIso(); localStorage.setItem('ff_reminded', JSON.stringify(m)); } catch (e) { } }
        function pickupText(o) {
            const age = pickupAge(o), rest = remainOf(o);
            return [
                '*CUCIANMU SUDAH SIAP DIAMBIL*',
                '',
                `Hai *${o.name}*, laundry kamu (${o.id}) sudah selesai${age > 0 ? ' sejak ' + age + ' hari lalu' : ''} dan menunggu dijemput.` + (rest > 0 ? ` Sisa pembayaran ${rupiah(rest)}.` : ''),
                '',
                'Mampir kapan pun kamu sempat ya. Kami tunggu!',
                '',
                '*Tim FreshFold*'
            ].join('\n');
        }
        function remindPickup(dbId) {
            const o = orders.find(x => x.dbId === Number(dbId)); if (!o) return;
            const num = waNumber(o.phone);
            if (!num) { toast('Nomor WhatsApp pelanggan tidak valid'); return; }
            window.open(waLink(num, pickupText(o)), '_blank');
            markReminded(o.dbId);
            if (document.getElementById('pickupModal').classList.contains('show')) renderPickupList();
        }
        async function copyPickup(dbId) {
            const o = orders.find(x => x.dbId === Number(dbId)); if (!o) return;
            await copyMessage(pickupText(o)); markReminded(o.dbId); renderPickupList();
        }
        function renderPickupList() {
            const min = Number(document.getElementById('pkDays').value), rem = remindedMap();
            const list = orders.filter(o => o.status === 'Selesai' && pickupAge(o) >= min).sort((a, b) => pickupAge(b) - pickupAge(a));
            document.getElementById('pkList').innerHTML = list.length ? '<table><tbody>' + list.map(o => `<tr><td><b>${esc(o.id)}</b><div class="muted">${esc(o.name)} • ${esc(o.phone)}</div></td><td>${pickupAge(o)} hari${remainOf(o) > 0 ? `<div class="muted">sisa ${rupiah(remainOf(o))}</div>` : ''}</td><td>${rem[o.dbId] ? `<span class="muted">Diingatkan ${dateFmt(rem[o.dbId])}</span>` : ''}</td><td><div class="row-actions"><button class="primary" style="padding:7px 10px" onclick="remindPickup(${o.dbId})">Kirim</button><button class="btn-sm" onclick="copyPickup(${o.dbId})">Salin</button></div></td></tr>`).join('') + '</tbody></table>' : '<div class="empty">Tidak ada laundry yang perlu diingatkan.</div>';
        }
        function openPickupReminders() { renderPickupList(); document.getElementById('pickupModal').classList.add('show'); }

        // ---------- UNDUH EXCEL (.xlsx) untuk Jurnal & Laporan Keuangan ----------
        // File .xlsx dibuat langsung di browser (tanpa library). Isi: Laba Rugi, Neraca, Jurnal Umum, Buku Besar, Mutasi Kas
        // untuk periode yang sedang dipilih di halaman ini.
        const XL_NS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        const XL_REL = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        const XL_HEAD = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        // Style: 1 judul, 2 subjudul, 3 header kiri, 4 header kanan, 5 teks, 6 tanggal, 7 angka hijau, 8 angka merah,
        // 9 angka netral, 10 total, 11 total angka, 12 subjudul bagian / laba, 13 laba angka, 14 teks bungkus
        const XL_STYLES = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><numFmts count="2"><numFmt numFmtId="164" formatCode="dd/mm/yyyy"/><numFmt numFmtId="165" formatCode="#,##0;[Red]-#,##0"/></numFmts><fonts count="7"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="16"/><color rgb="FF176B55"/><name val="Calibri"/></font><font><sz val="10"/><color rgb="FF7C8982"/><name val="Calibri"/></font><font><sz val="11"/><color rgb="FF28764E"/><name val="Calibri"/></font><font><sz val="11"/><color rgb="FFC05E4E"/><name val="Calibri"/></font></fonts><fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF176B55"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFE8F5EF"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="3"><border><left/><right/><top/><bottom/><diagonal/></border><border><left style="thin"><color rgb="FFE0E7E3"/></left><right style="thin"><color rgb="FFE0E7E3"/></right><top style="thin"><color rgb="FFE0E7E3"/></top><bottom style="thin"><color rgb="FFE0E7E3"/></bottom><diagonal/></border><border><left style="thin"><color rgb="FFE0E7E3"/></left><right style="thin"><color rgb="FFE0E7E3"/></right><top style="medium"><color rgb="FF176B55"/></top><bottom style="thin"><color rgb="FFE0E7E3"/></bottom><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="15"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="4" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf><xf numFmtId="3" fontId="5" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf><xf numFmtId="3" fontId="6" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf><xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf><xf numFmtId="0" fontId="2" fillId="3" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="165" fontId="2" fillId="3" borderId="2" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf><xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="165" fontId="2" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>`;

        const xlEsc = s => String(s).replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F]/g, '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        const xlNum = v => { const t = (Math.round((Number(v) || 0) * 100) / 100).toFixed(2); return t.replace(/\.?0+$/, ''); };
        const xlSerial = d => { const [y, m, dd] = String(d).slice(0, 10).split('-').map(Number); return Math.round((Date.UTC(y, m - 1, dd) - Date.UTC(1899, 11, 30)) / 86400000); };
        const X = {
            t: (v, s = 5) => ({ k: 't', v: String(v == null ? '' : v), s }),
            n: (v, s = 9) => ({ k: 'n', v: Number(v) || 0, s }),
            d: (v, s = 6) => ({ k: 'd', v, s }),
            f: (f, v, s = 9) => ({ k: 'f', f, v: Number(v) || 0, s }),
            e: (s = 5) => ({ k: 'e', s })
        };

        function xlSheetXml(rows, widths, o) {
            const hdr = o.header || 1;
            let x = XL_HEAD + '<worksheet xmlns="' + XL_NS + '"><sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>' +
                '<sheetViews><sheetView showGridLines="0" workbookViewId="0"><pane ySplit="' + hdr + '" topLeftCell="A' + (hdr + 1) + '" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>' +
                '<sheetFormatPr defaultRowHeight="15"/><cols>' +
                widths.map((w, i) => '<col min="' + (i + 1) + '" max="' + (i + 1) + '" width="' + w + '" customWidth="1"/>').join('') + '</cols><sheetData>';
            rows.forEach((row, ri) => {
                const r = ri + 1, ht = o.heights && o.heights[r] ? ' ht="' + o.heights[r] + '" customHeight="1"' : '';
                x += '<row r="' + r + '"' + ht + '>';
                row.forEach((c, ci) => {
                    if (!c) return;
                    const ref = String.fromCharCode(65 + ci) + r, st = ' s="' + c.s + '"';
                    if (c.k === 't') x += '<c r="' + ref + '"' + st + ' t="inlineStr"><is><t xml:space="preserve">' + xlEsc(c.v) + '</t></is></c>';
                    else if (c.k === 'n') x += '<c r="' + ref + '"' + st + '><v>' + xlNum(c.v) + '</v></c>';
                    else if (c.k === 'd') x += '<c r="' + ref + '"' + st + '><v>' + xlSerial(c.v) + '</v></c>';
                    else if (c.k === 'e') x += '<c r="' + ref + '"' + st + '/>';
                    else x += '<c r="' + ref + '"' + st + '><f>' + xlEsc(c.f) + '</f><v>' + xlNum(c.v) + '</v></c>';
                });
                x += '</row>';
            });
            x += '</sheetData>';
            if (o.filter) x += '<autoFilter ref="' + o.filter + '"/>';
            return x + '<pageMargins left="0.5" right="0.5" top="0.6" bottom="0.6" header="0.3" footer="0.3"/>' +
                '<pageSetup paperSize="9" orientation="' + (o.landscape ? 'landscape' : 'portrait') + '" fitToWidth="1" fitToHeight="0"/></worksheet>';
        }

        const XL_CRC = (() => { const t = new Uint32Array(256); for (let n = 0; n < 256; n++) { let c = n; for (let k = 0; k < 8; k++) c = c & 1 ? 0xEDB88320 ^ (c >>> 1) : c >>> 1; t[n] = c >>> 0; } return t; })();
        function xlCrc(b) { let c = 0xFFFFFFFF; for (let i = 0; i < b.length; i++) c = XL_CRC[(c ^ b[i]) & 0xFF] ^ (c >>> 8); return (c ^ 0xFFFFFFFF) >>> 0; }
        function xlZip(files) {
            const enc = new TextEncoder(), parts = [], cds = [], now = new Date();
            const dt = ((now.getFullYear() - 1980) << 9) | ((now.getMonth() + 1) << 5) | now.getDate();
            const tm = (now.getHours() << 11) | (now.getMinutes() << 5) | (now.getSeconds() >> 1);
            let off = 0;
            for (const f of files) {
                const nb = enc.encode(f.name), db = enc.encode(f.data), crc = xlCrc(db);
                const lh = new DataView(new ArrayBuffer(30));
                lh.setUint32(0, 0x04034b50, true); lh.setUint16(4, 20, true); lh.setUint16(6, 0x0800, true); lh.setUint16(8, 0, true);
                lh.setUint16(10, tm, true); lh.setUint16(12, dt, true); lh.setUint32(14, crc, true);
                lh.setUint32(18, db.length, true); lh.setUint32(22, db.length, true); lh.setUint16(26, nb.length, true); lh.setUint16(28, 0, true);
                parts.push(new Uint8Array(lh.buffer), nb, db);
                const ch = new DataView(new ArrayBuffer(46));
                ch.setUint32(0, 0x02014b50, true); ch.setUint16(4, 20, true); ch.setUint16(6, 20, true); ch.setUint16(8, 0x0800, true); ch.setUint16(10, 0, true);
                ch.setUint16(12, tm, true); ch.setUint16(14, dt, true); ch.setUint32(16, crc, true);
                ch.setUint32(20, db.length, true); ch.setUint32(24, db.length, true); ch.setUint16(28, nb.length, true);
                ch.setUint32(42, off, true);
                cds.push(new Uint8Array(ch.buffer), nb);
                off += 30 + nb.length + db.length;
            }
            const cdSize = cds.reduce((s, x) => s + x.length, 0), end = new DataView(new ArrayBuffer(22));
            end.setUint32(0, 0x06054b50, true); end.setUint16(8, files.length, true); end.setUint16(10, files.length, true);
            end.setUint32(12, cdSize, true); end.setUint32(16, off, true);
            return new Blob([...parts, ...cds, new Uint8Array(end.buffer)], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
        }
        function xlWorkbook(sheets) {
            let over = '', wb = '', rels = '', dn = '';
            const files = [];
            sheets.forEach((sh, i) => {
                const n = i + 1, q = "'" + sh.name.replace(/'/g, "''") + "'", o = sh.opt || {};
                over += '<Override PartName="/xl/worksheets/sheet' + n + '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
                wb += '<sheet name="' + xlEsc(sh.name) + '" sheetId="' + n + '" r:id="rId' + n + '"/>';
                rels += '<Relationship Id="rId' + n + '" Type="' + XL_REL + '/worksheet" Target="worksheets/sheet' + n + '.xml"/>';
                const m = /^([A-Z]+)(\d+):([A-Z]+)(\d+)$/.exec(o.filter || '');
                if (m) dn += '<definedName name="_xlnm._FilterDatabase" localSheetId="' + i + '" hidden="1">' + xlEsc(q + '!$' + m[1] + '$' + m[2] + ':$' + m[3] + '$' + m[4]) + '</definedName>';
                if (o.header) dn += '<definedName name="_xlnm.Print_Titles" localSheetId="' + i + '">' + xlEsc(q + '!$' + o.header + ':$' + o.header) + '</definedName>';
                files.push({ name: 'xl/worksheets/sheet' + n + '.xml', data: xlSheetXml(sh.rows, sh.widths, o) });
            });
            rels += '<Relationship Id="rId' + (sheets.length + 1) + '" Type="' + XL_REL + '/styles" Target="styles.xml"/>';
            return xlZip([
                { name: '[Content_Types].xml', data: XL_HEAD + '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' + over + '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>' },
                { name: '_rels/.rels', data: XL_HEAD + '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="' + XL_REL + '/officeDocument" Target="xl/workbook.xml"/></Relationships>' },
                { name: 'xl/workbook.xml', data: XL_HEAD + '<workbook xmlns="' + XL_NS + '" xmlns:r="' + XL_REL + '"><sheets>' + wb + '</sheets>' + (dn ? '<definedNames>' + dn + '</definedNames>' : '') + '<calcPr fullCalcOnLoad="1"/></workbook>' },
                { name: 'xl/_rels/workbook.xml.rels', data: XL_HEAD + '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' + rels + '</Relationships>' },
                { name: 'xl/styles.xml', data: XL_STYLES },
                ...files
            ]);
        }

        // Mengambil data dari API yang sama dengan tampilan halaman, lalu menyusun semua sheet.
        async function buildFinanceXlsx() {
            await ensureCoa();
            const range = jrRange(), asOf = range.to || todayIso(), accs = cashAccounts();
            const res = await Promise.all([
                api('get_trial_balance', range, 'GET'),
                api('get_trial_balance', { from: '', to: asOf }, 'GET'),
                api('get_journals', range, 'GET'),
                api('get_ledger_all', range, 'GET'),
                ...accs.map(a => api('get_ledger', { kode: a.kode_akun, ...range }, 'GET'))
            ]);
            const bad = res.find(r => !r.success);
            if (bad) return { error: bad.message || 'Gagal memuat data laporan' };
            const [pl, bs, jr, lg] = res, cashLg = res.slice(4);

            const per = (range.from || range.to) ? (range.from ? dateFmt(range.from) : 'awal') + ' - ' + (range.to ? dateFmt(range.to) : 'sekarang') : 'Semua periode';
            const dibuat = 'dibuat ' + dateFmt(todayIso());
            const sum = a => a.reduce((s, x) => s + x.v, 0);
            const tbRows = r => r.rows.map(x => ({ ...x, d: Number(x.debit), k: Number(x.credit) })).filter(x => x.d || x.k);
            const HT = { 1: 26, 3: 8, 4: 22 };
            const start = (judul, subKet, cols) => [[X.t('FreshFold Laundry', 1)], [X.t(judul + ' - ' + subKet + ' - ' + dibuat, 2)], [], cols.map(c => X.t(c[0], c[1] ? 4 : 3))];
            const sheets = [];

            // 1. Laba Rugi
            {
                const rows = tbRows(pl);
                const pend = rows.filter(x => x.kategori === 'Pendapatan').map(x => ({ ...x, v: x.k - x.d }));
                const beb = rows.filter(x => x.kategori === 'Beban').map(x => ({ ...x, v: x.d - x.k }));
                const r = start('Laporan Laba Rugi', per, [['Kode'], ['Akun'], ['Jumlah (Rp)', 1]]);
                const block = (title, arr, st, label) => {
                    r.push([X.t(title, 12), X.e(12), X.e(12)]);
                    const a = r.length + 1;
                    arr.forEach(x => r.push([X.t(x.kode_akun), X.t(x.nama_akun), X.n(x.v, st)]));
                    if (!arr.length) r.push([X.t('Tidak ada'), X.e(), X.e()]);
                    const b = r.length;
                    r.push([X.e(10), X.t(label, 10), X.f('SUM(C' + a + ':C' + b + ')', sum(arr), 11)]);
                    return r.length;
                };
                const tp = block('PENDAPATAN', pend, 7, 'Total Pendapatan');
                const tb = block('BEBAN', beb, 8, 'Total Beban');
                const net = sum(pend) - sum(beb);
                r.push([X.e(12), X.t(net >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH', 12), X.f('C' + tp + '-C' + tb, net, 13)]);
                sheets.push({ name: 'Laba Rugi', rows: r, widths: [14, 44, 22], opt: { header: 4, heights: HT } });
            }

            // 2. Neraca (akumulatif sampai tanggal akhir)
            {
                const rows = tbRows(bs);
                const fixedRe = /mesin|peralatan|kendaraan|bangunan|tanah|inventaris|akumulasi/i;
                const dr = x => ({ ...x, v: x.d - x.k }), cr = x => ({ ...x, v: x.k - x.d });
                const aset = rows.filter(x => x.kategori === 'Aset').map(dr);
                const asetLancar = aset.filter(x => !fixedRe.test(x.nama_akun)), asetTetap = aset.filter(x => fixedRe.test(x.nama_akun));
                const kewP = rows.filter(x => x.kategori === 'Kewajiban' && /^2-1/.test(x.kode_akun)).map(cr);
                const kewJ = rows.filter(x => x.kategori === 'Kewajiban' && !/^2-1/.test(x.kode_akun)).map(cr);
                const pendTot = rows.filter(x => x.kategori === 'Pendapatan').reduce((s, x) => s + x.k - x.d, 0);
                const bebTot = rows.filter(x => x.kategori === 'Beban').reduce((s, x) => s + x.d - x.k, 0);
                const laba = pendTot - bebTot;
                const eku = [...rows.filter(x => x.kategori === 'Ekuitas').map(cr), { kode_akun: '', nama_akun: laba >= 0 ? 'Laba Berjalan' : 'Rugi Berjalan', v: laba }];
                const r = start('Neraca', 'per ' + dateFmt(asOf), [['Kode'], ['Akun'], ['Jumlah (Rp)', 1]]);
                const grp = (title, arr) => {
                    if (!arr.length) return null;
                    r.push([X.t(title, 12), X.e(12), X.e(12)]);
                    const a = r.length + 1;
                    arr.forEach(x => r.push([X.t(x.kode_akun), X.t(x.nama_akun), X.n(x.v, 9)]));
                    const b = r.length;
                    r.push([X.e(10), X.t('Jumlah ' + title, 10), X.f('SUM(C' + a + ':C' + b + ')', sum(arr), 11)]);
                    return r.length;
                };
                const refs = a => a.filter(Boolean).map(n => 'C' + n).join('+') || '0';
                r.push([X.t('ASET', 12), X.e(12), X.e(12)]);
                const g1 = grp('Aset Lancar', asetLancar), g2 = grp('Aset Tetap (neto)', asetTetap);
                const totAset = sum(aset);
                r.push([X.e(12), X.t('TOTAL ASET', 12), X.f(refs([g1, g2]), totAset, 13)]);
                const rowAset = r.length;
                r.push([X.t('KEWAJIBAN DAN EKUITAS', 12), X.e(12), X.e(12)]);
                const g3 = grp('Kewajiban Jangka Pendek', kewP), g4 = grp('Kewajiban Jangka Panjang', kewJ), g5 = grp('Ekuitas', eku);
                const totKe = sum(kewP) + sum(kewJ) + sum(eku);
                r.push([X.e(12), X.t('TOTAL KEWAJIBAN DAN EKUITAS', 12), X.f(refs([g3, g4, g5]), totKe, 13)]);
                const selisih = Math.round((totAset - totKe) * 100) / 100;
                r.push([X.e(5), X.t(selisih === 0 ? 'Seimbang (aset = kewajiban + ekuitas)' : 'TIDAK SEIMBANG, selisih ' + xlNum(Math.abs(selisih)), 5), X.f('C' + rowAset + '-C' + r.length, selisih, 9)]);
                sheets.push({ name: 'Neraca', rows: r, widths: [14, 44, 22], opt: { header: 4, heights: HT } });
            }

            // 3. Jurnal Umum (datar, satu baris per akun, siap difilter)
            {
                const js = jr.journals.slice().sort((a, b) => String(a.journal_date).localeCompare(String(b.journal_date)) || a.id - b.id);
                const r = start('Jurnal Umum', per, [['Tanggal'], ['No. Bukti'], ['Jenis'], ['Keterangan'], ['Akun'], ['Debit (Rp)', 1], ['Kredit (Rp)', 1]]);
                js.forEach(j => (j.lines || []).forEach(l => r.push([
                    X.d(j.journal_date), X.t('JU-' + String(j.id).padStart(4, '0')), X.t(j.ref_type ? 'Otomatis' : 'Manual'), X.t(j.description, 14),
                    X.t(l.kode_akun + ' - ' + (l.nama_akun || '')),
                    Number(l.debit) ? X.n(l.debit) : X.e(), Number(l.credit) ? X.n(l.credit) : X.e()
                ])));
                if (r.length === 4) r.push([X.t('Belum ada jurnal pada periode ini'), ...Array(6).fill(0).map(() => X.e())]);
                const last = r.length;
                let td = 0, tk = 0;
                js.forEach(j => (j.lines || []).forEach(l => { td += Number(l.debit); tk += Number(l.credit); }));
                r.push([X.e(10), X.e(10), X.e(10), X.e(10), X.t('TOTAL', 10), X.f('SUM(F5:F' + last + ')', td, 11), X.f('SUM(G5:G' + last + ')', tk, 11)]);
                sheets.push({ name: 'Jurnal Umum', rows: r, widths: [12, 12, 11, 42, 34, 18, 18], opt: { header: 4, heights: HT, filter: 'A4:G' + last, landscape: true } });
            }

            // 4. Buku Besar (semua akun yang punya mutasi/saldo awal)
            {
                const r = start('Buku Besar', per, [['Tanggal'], ['Keterangan'], ['Ref'], ['Debit (Rp)', 1], ['Kredit (Rp)', 1], ['Saldo Debit (Rp)', 1], ['Saldo Kredit (Rp)', 1]]);
                const ledgers = lg.ledgers || [];
                const saldo = (n, normal, st = 9) => {
                    n = Math.round(n * 100) / 100;
                    if (!n) return normal === 'Kredit' ? [X.e(), X.n(0, st)] : [X.n(0, st), X.e()];
                    return [n > 0 ? X.n(n, st) : X.e(), n < 0 ? X.n(-n, st) : X.e()];
                };
                ledgers.forEach(L => {
                    const a = L.account || {};
                    r.push([X.t(a.kode_akun + ' - ' + a.nama_akun + ' (' + a.kategori + ', saldo normal ' + a.saldo_normal + ')', 12), ...Array(6).fill(0).map(() => X.e(12))]);
                    let net = Number(L.opening) || 0, td = 0, tk = 0;
                    if (Math.abs(net) > 0.004) r.push([range.from ? X.d(range.from) : X.e(), X.t('Saldo awal'), X.e(), X.e(), X.e(), ...saldo(net, a.saldo_normal)]);
                    const a1 = r.length;
                    (L.rows || []).forEach(x => {
                        const d = Number(x.debit), k = Number(x.credit);
                        td += d; tk += k; net += d - k;
                        r.push([X.d(x.journal_date), X.t(x.description, 14), X.t('JU-' + String(x.journal_id).padStart(4, '0')),
                            d ? X.n(d, 7) : X.e(), k ? X.n(k, 8) : X.e(), ...saldo(net, a.saldo_normal)]);
                    });
                    const b1 = r.length;
                    r.push([X.e(10), X.t('Jumlah mutasi', 10), X.e(10), X.f('SUM(D' + a1 + ':D' + b1 + ')', td, 11), X.f('SUM(E' + a1 + ':E' + b1 + ')', tk, 11), X.e(10), X.e(10)]);
                    const [sd, sk] = saldo(net, a.saldo_normal, 13);
                    r.push([X.e(12), X.t('Saldo akhir', 12), X.e(12), X.e(12), X.e(12), sd.k === 'e' ? X.e(12) : sd, sk.k === 'e' ? X.e(12) : sk]);
                    r.push([]);
                });
                if (!ledgers.length) r.push([X.t('Belum ada mutasi pada periode ini'), ...Array(6).fill(0).map(() => X.e())]);
                sheets.push({ name: 'Buku Besar', rows: r, widths: [12, 42, 11, 17, 17, 18, 18], opt: { header: 4, heights: HT, landscape: true } });
            }

            // 5. Mutasi Kas & Bank
            {
                let opening = 0; const tx = [];
                accs.forEach((a, i) => { opening += Number(cashLg[i].opening) || 0; (cashLg[i].rows || []).forEach(x => tx.push({ ...x, acc: a.nama_akun })); });
                tx.sort((x, y) => String(x.journal_date).localeCompare(String(y.journal_date)));
                const r = start('Mutasi Kas & Bank', per, [['Tanggal'], ['Keterangan'], ['Akun'], ['Masuk (Rp)', 1], ['Keluar (Rp)', 1], ['Saldo (Rp)', 1]]);
                r.push([X.e(), X.t('Saldo awal'), X.e(), X.e(), X.e(), X.n(opening, 9)]);
                let bal = opening, tin = 0, tout = 0;
                tx.forEach(x => {
                    const i = Number(x.debit), o = Number(x.credit);
                    tin += i; tout += o; bal += i - o;
                    r.push([X.d(x.journal_date), X.t(x.description, 14), X.t(x.acc), i ? X.n(i, 7) : X.e(), o ? X.n(o, 8) : X.e(), X.n(bal, 9)]);
                });
                const last = r.length;
                r.push([X.e(10), X.t('TOTAL / SALDO AKHIR', 10), X.e(10), X.f('SUM(D5:D' + last + ')', tin, 11), X.f('SUM(E5:E' + last + ')', tout, 11), X.f('F5+D' + (last + 1) + '-E' + (last + 1), bal, 11)]);
                sheets.push({ name: 'Mutasi Kas', rows: r, widths: [12, 44, 16, 17, 17, 18], opt: { header: 4, heights: HT, filter: 'A4:F' + last, landscape: true } });
            }

            const nama = 'Laporan-Keuangan-FreshFold_' + (range.from || 'awal') + '_sd_' + (range.to || asOf) + '.xlsx';
            return { blob: xlWorkbook(sheets), name: nama };
        }

        async function exportJournalExcel() {
            toast('Menyiapkan file Excel...');
            const out = await buildFinanceXlsx();
            if (out.error) { toast(out.error); return; }
            const a = document.createElement('a');
            a.href = URL.createObjectURL(out.blob);
            a.download = out.name;
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(() => URL.revokeObjectURL(a.href), 4000);
            toast('Excel berhasil diunduh');
        }

        function printJournalTab() {
            const body = document.getElementById('jrContent').innerHTML;
            if (!body.includes('<table')) { toast('Tidak ada data untuk dicetak'); return; }
            const { from, to } = jrRange();
            printHtml(jrNames[jrTab], `<h1>FreshFold</h1><h2>${jrNames[jrTab]}</h2><div class="meta">${jrTab === 'balance' ? 'Per ' + dateFmt(to || todayIso()) : 'Periode ' + dateFmt(from) + ' – ' + dateFmt(to)}</div>${body}`);
        }

        async function syncJournals() {
            if (!confirm('Masukkan pembayaran lama (yang belum punya jurnal) ke jurnal umum?\nSebaiknya dijalankan sekali saja.')) return;
            const r = await api('sync_payment_journals');
            toast(r.message);
            if (r.success) renderJournalTab();
        }
        async function deleteJournal(id) {
            if (!confirm('Hapus jurnal manual ini?')) return;
            const r = await api('delete_journal', { id });
            toast(r.message);
            if (r.success) renderJournalTab();
        }

        // jurnal manual
        async function showJournalForm() {
            await ensureCoa();
            document.getElementById('journalForm').style.display = 'block';
            document.getElementById('jfDate').value = todayIso();
            document.getElementById('jfDesc').value = '';
            document.getElementById('jfLines').innerHTML = '';
            addJrLine(); addJrLine();
            document.getElementById('journalForm').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        function hideJournalForm() { document.getElementById('journalForm').style.display = 'none'; }
        function addJrLine() {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td><select class="select jr-acc">${coaData.map(a => `<option value="${esc(a.kode_akun)}">${esc(a.kode_akun)} — ${esc(a.nama_akun)}</option>`).join('')}</select></td>
                <td><input class="field jr-d" type="number" min="0" step="any" placeholder="0"></td>
                <td><input class="field jr-k" type="number" min="0" step="any" placeholder="0"></td>
                <td><button type="button" class="btn-sm danger" onclick="this.closest('tr').remove();updateJrTotals()">✕</button></td>`;
            tr.querySelectorAll('input').forEach(i => i.addEventListener('input', updateJrTotals));
            document.getElementById('jfLines').appendChild(tr);
        }
        function updateJrTotals() {
            let d = 0, k = 0;
            document.querySelectorAll('#jfLines tr').forEach(tr => {
                d += Number(tr.querySelector('.jr-d').value || 0);
                k += Number(tr.querySelector('.jr-k').value || 0);
            });
            document.getElementById('jfDebit').textContent = rupiah(d);
            document.getElementById('jfCredit').textContent = rupiah(k);
            document.getElementById('jfBalance').textContent = d === k && d > 0 ? 'Seimbang ✓' : 'Belum seimbang';
        }
        async function saveJournal() {
            const lines = [...document.querySelectorAll('#jfLines tr')].map(tr => ({
                kode_akun: tr.querySelector('.jr-acc').value,
                debit: Number(tr.querySelector('.jr-d').value || 0),
                credit: Number(tr.querySelector('.jr-k').value || 0)
            }));
            const r = await api('add_journal', {
                date: document.getElementById('jfDate').value,
                description: document.getElementById('jfDesc').value.trim(),
                lines: JSON.stringify(lines)
            });
            toast(r.message);
            if (r.success) { hideJournalForm(); renderJournalTab(); }
        }

        document.getElementById('editOrderModal').addEventListener('click', e => { if (e.target.id === 'editOrderModal') closeEdit(); });
        document.getElementById('pwModal').addEventListener('click', e => { if (e.target.id === 'pwModal') closePw(); });
    </script>
</body>

</html>