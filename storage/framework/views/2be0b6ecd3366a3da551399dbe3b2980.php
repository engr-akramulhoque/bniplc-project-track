<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0D2B4D">

    <title>Project Documentation | Bangladesh National Insurance PLC</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --navy: #0D2B4D;
            --navy-dark: #081D34;
            --navy-light: #173C5C;
            --teal: #1DB79B;
            --teal-dark: #159F88;
            --gold: #D4AF37;
            --ink: #192B3C;
            --muted: #788796;
            --line: #E5EAF0;
            --surface: #FFFFFF;
            --background: #F4F7FA;
            --success: #159F75;
            --warning: #D99A28;
            --danger: #D65B5B;
            --shadow: 0 8px 30px rgba(13, 43, 77, .055);
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.65;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .container {
            width: min(1440px, calc(100% - 64px));
            margin: auto;
        }

        /* TOP BAR */

        .topbar {
            background: var(--navy-dark);
            color: #DCE7EF;
            padding: 9px 0;
            font-size: 11px;
        }

        .topbar-inner,
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .live-indicator {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #8FE4CB;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
            font-size: 10px;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #35D6A9;
            box-shadow: 0 0 0 4px rgba(53, 214, 169, .12);
        }

        /* HEADER */

        .main-header {
            background: #fff;
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-inner {
            min-height: 76px;
            position: relative;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
            flex-shrink: 1;
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-name {
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.3;
        }

        .brand-subtitle {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.3px;
        }

        .header-navigation {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .header-navigation a {
            color: #657484;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .header-navigation a:hover {
            color: var(--teal-dark);
        }

        .header-tag {
            background: #EAF8F4;
            color: var(--teal-dark);
            padding: 8px 13px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        /* MOBILE MENU CONTROLS */

        .mobile-menu-button {
            display: none;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            padding: 0;
            background: #F1F6F8;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--navy);
        }

        .mobile-menu-button svg {
            width: 21px;
            height: 21px;
        }

        .mobile-menu-button .close-icon {
            display: none;
        }

        .mobile-menu-button[aria-expanded="true"] .menu-icon {
            display: none;
        }

        .mobile-menu-button[aria-expanded="true"] .close-icon {
            display: block;
        }

        .mobile-navigation {
            display: none;
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 88% 20%, rgba(29, 183, 155, .18), transparent 28%),
                linear-gradient(120deg, #0A213A 0%, #103A5A 65%, #0D2B4D 100%);
            color: white;
            padding: 68px 0 90px;
        }

        .hero::before {
            content: "";
            position: absolute;
            right: -80px;
            top: -150px;
            width: 490px;
            height: 490px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
        }

        .hero::after {
            content: "";
            position: absolute;
            right: 35px;
            top: -85px;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 820px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #83DCC8;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .eyebrow-line {
            width: 25px;
            height: 2px;
            background: var(--teal);
        }

        .hero h1 {
            max-width: 750px;
            margin: 19px 0 17px;
            font-family: 'Manrope', sans-serif;
            font-size: clamp(34px, 5vw, 61px);
            line-height: 1.12;
            letter-spacing: -2px;
            font-weight: 800;
        }

        .hero h1 span {
            color: #62D8BB;
        }

        .hero-description {
            max-width: 620px;
            color: #C0D0DD;
            font-size: 14px;
            line-height: 1.9;
        }

        .hero-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 34px;
        }

        .hero-note {
            color: #AFC3D2;
            font-size: 11px;
        }

        .hero-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: var(--teal);
            color: #052D29;
            padding: 12px 18px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 800;
            transition: .2s;
            white-space: nowrap;
        }

        .hero-link:hover {
            background: #53D8B8;
            transform: translateY(-2px);
        }

        /* STATISTICS */

        .statistics-wrap {
            position: relative;
            z-index: 3;
            margin-top: -39px;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 13px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .stat-item {
            padding: 22px 24px;
            border-right: 1px solid var(--line);
        }

        .stat-item:last-child {
            border-right: 0;
        }

        .stat-label {
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .stat-value {
            display: block;
            margin-top: 6px;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 27px;
            font-weight: 800;
            line-height: 1.2;
        }

        .stat-description {
            display: block;
            margin-top: 4px;
            color: #A1ACB7;
            font-size: 10px;
        }

        /* MAIN CONTENT */

        .page-content {
            padding: 65px 0 80px;
        }

        .section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .section-index {
            color: var(--teal-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .section-title {
            margin: 5px 0 0;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            line-height: 1.3;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .section-description {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .section-count {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* FILTER */

        .filter-panel {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 25px;
            padding: 13px;
            background: white;
            border: 1px solid var(--line);
            border-radius: 11px;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .search-box input {
            width: 100%;
            height: 42px;
            padding: 0 14px 0 39px;
            border: 1px solid var(--line);
            border-radius: 7px;
            outline: none;
            background: #FAFBFC;
            color: var(--ink);
            font-size: 12px;
        }

        .search-box input:focus,
        .filter-select:focus {
            border-color: var(--teal);
        }

        .search-symbol {
            position: absolute;
            left: 14px;
            top: 10px;
            color: #98A5B2;
            font-size: 17px;
        }

        .filter-select {
            height: 42px;
            min-width: 145px;
            padding: 0 13px;
            background: #FAFBFC;
            color: #536273;
            border: 1px solid var(--line);
            border-radius: 7px;
            outline: none;
            font-size: 11px;
            font-weight: 700;
        }

        .filter-button {
            height: 42px;
            padding: 0 17px;
            border: 0;
            border-radius: 7px;
            background: var(--navy);
            color: white;
            font-size: 11px;
            font-weight: 700;
        }

        /* PROJECT DOCUMENTATION */

        .project-list {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .project-document {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            scroll-margin-top: 100px;
        }

        .project-header {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: start;
            gap: 20px;
            padding: 25px 27px 21px;
            border-bottom: 1px solid var(--line);
        }

        .project-reference {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 9px;
            color: var(--teal-dark);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .project-reference span {
            padding: 4px 8px;
            background: #EAF8F4;
            border-radius: 4px;
        }

        .project-name {
            margin: 0;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
            line-height: 1.35;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .project-location {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
        }

        .project-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 800;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .project-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-active {
            color: #12845F;
            background: #E8F7F0;
        }

        .status-completed {
            color: #1674B8;
            background: #EAF4FC;
        }

        .status-on_hold {
            color: #B27A17;
            background: #FFF5E2;
        }

        .status-pending {
            color: #7C8793;
            background: #F0F2F4;
        }

        .status-unknown {
            color: #697787;
            background: #F0F2F4;
        }

        .project-overview {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 28px;
            padding: 22px 27px;
            background: #FBFCFD;
            border-bottom: 1px solid var(--line);
        }

        .overview-label {
            display: block;
            margin-bottom: 8px;
            color: #8B98A5;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .progress-number {
            display: flex;
            align-items: baseline;
            gap: 5px;
            margin-bottom: 10px;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 29px;
            font-weight: 800;
            line-height: 1;
        }

        .progress-number small {
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
        }

        .progress-track {
            height: 9px;
            overflow: hidden;
            background: #E8EDF1;
            border-radius: 20px;
        }

        .progress-fill {
            height: 100%;
            border-radius: 20px;
            background: linear-gradient(90deg, #159F88, #40D0AE);
            transition: width .5s ease;
        }

        .progress-caption {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 8px;
            color: #96A2AE;
            font-size: 9px;
        }

        .project-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .meta-item {
            padding-left: 13px;
            border-left: 2px solid #DCE5EC;
            min-width: 0;
        }

        .meta-label {
            display: block;
            color: #98A3AE;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .meta-value {
            display: block;
            margin-top: 4px;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        /* DOCUMENT BODY */

        .document-body {
            padding: 27px;
        }

        .document-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
            gap: 25px;
        }

        .document-section {
            min-width: 0;
        }

        .document-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 13px;
            font-weight: 800;
        }

        .section-icon {
            display: grid;
            place-items: center;
            width: 29px;
            height: 29px;
            flex-shrink: 0;
            background: #EAF8F4;
            color: var(--teal-dark);
            border-radius: 7px;
            font-size: 13px;
        }

        .section-number {
            margin-left: auto;
            color: #A3ADB7;
            font-family: 'DM Sans', sans-serif;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* CATEGORIES */

        .category-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .category-card {
            padding: 14px 15px;
            border: 1px solid var(--line);
            border-radius: 9px;
            background: #fff;
            min-width: 0;
        }

        .category-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
        }

        .category-index {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 25px;
            height: 25px;
            background: #F0F5F8;
            color: var(--navy);
            border-radius: 6px;
            font-size: 9px;
        }

        .category-heading-left {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }

        .category-count {
            color: #A0ABB5;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin: 12px 0 0 34px;
            padding-top: 10px;
            border-top: 1px dashed #E4E9EE;
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            color: #657383;
            font-size: 10px;
        }

        .activity-name {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            min-width: 0;
        }

        .activity-bullet {
            flex-shrink: 0;
            width: 6px;
            height: 6px;
            margin-top: 6px;
            border-radius: 50%;
            background: var(--teal);
        }

        .activity-status {
            flex-shrink: 0;
            color: #8996A2;
            font-size: 9px;
            text-transform: capitalize;
        }

        .empty-message {
            padding: 17px;
            background: #F8FAFB;
            border: 1px dashed #DCE4EA;
            border-radius: 8px;
            color: #96A2AE;
            text-align: center;
            font-size: 10px;
        }

        /* MILESTONE TIMELINE */

        .milestone-list {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .milestone-item {
            position: relative;
            display: grid;
            grid-template-columns: 23px 1fr;
            gap: 12px;
            padding-bottom: 21px;
        }

        .milestone-item:last-child {
            padding-bottom: 0;
        }

        .milestone-marker {
            position: relative;
            display: flex;
            justify-content: center;
        }

        .milestone-marker::after {
            content: "";
            position: absolute;
            top: 17px;
            bottom: -4px;
            width: 1px;
            background: #DCE5E9;
        }

        .milestone-item:last-child .milestone-marker::after {
            display: none;
        }

        .milestone-dot {
            position: relative;
            z-index: 1;
            width: 10px;
            height: 10px;
            margin-top: 4px;
            border: 2px solid var(--teal);
            background: white;
            border-radius: 50%;
        }

        .milestone-dot.done {
            background: var(--teal);
        }

        .milestone-dot.pending {
            border-color: #D5DDE4;
        }

        .milestone-title {
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
            line-height: 1.5;
        }

        .milestone-date {
            margin-top: 4px;
            color: #9BA6B0;
            font-size: 9px;
        }

        .milestone-status {
            display: inline-block;
            margin-top: 6px;
            color: var(--teal-dark);
            font-size: 9px;
            font-weight: 800;
            text-transform: capitalize;
        }

        /* PROJECT UPDATES */

        .updates-section {
            margin-top: 27px;
            padding-top: 24px;
            border-top: 1px solid var(--line);
        }

        .update-card {
            display: grid;
            grid-template-columns: 82px minmax(0, 1fr);
            gap: 16px;
            padding: 15px 0;
            border-bottom: 1px solid #EEF1F4;
        }

        .update-card:last-child {
            border-bottom: 0;
        }

        .update-date {
            align-self: start;
            padding: 9px 7px;
            background: #F2F7F8;
            color: var(--navy);
            border-radius: 7px;
            text-align: center;
        }

        .update-date strong {
            display: block;
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            line-height: 1.2;
        }

        .update-date span {
            color: #8996A2;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .update-title {
            margin: 0;
            color: var(--navy);
            font-size: 12px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .update-description {
            margin: 5px 0 0;
            color: #768493;
            font-size: 10px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .update-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 8px;
            color: #A1ACB6;
            font-size: 9px;
        }

        .published-label {
            color: var(--success);
            font-weight: 800;
            text-transform: uppercase;
        }

        /* PERFORMANCE */

        .performance-section {
            margin-top: 75px;
            padding: 45px;
            overflow: hidden;
            background:
                radial-gradient(circle at 100% 0%, rgba(29, 183, 155, .13), transparent 34%),
                var(--navy);
            border-radius: 17px;
            color: white;
        }

        .performance-section .section-title {
            color: white;
        }

        .performance-section .section-description {
            color: #AFC0CE;
        }

        .performance-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 45px;
            margin-top: 32px;
        }

        .performance-panel {
            min-width: 0;
        }

        .performance-panel-title {
            margin-bottom: 21px;
            color: #C4D4E0;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .ranking-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .ranking-item {
            display: grid;
            grid-template-columns: 28px minmax(0, 1fr) 42px;
            align-items: center;
            gap: 10px;
        }

        .ranking-number {
            color: #7D99AC;
            font-size: 10px;
            font-weight: 800;
        }

        .ranking-name {
            overflow: hidden;
            color: #E1EAF0;
            font-size: 10px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .ranking-track {
            height: 5px;
            margin-top: 6px;
            overflow: hidden;
            background: rgba(255, 255, 255, .12);
            border-radius: 10px;
        }

        .ranking-fill {
            height: 100%;
            background: var(--teal);
            border-radius: 10px;
        }

        .ranking-value {
            color: #76DDC5;
            font-family: 'Manrope', sans-serif;
            font-size: 11px;
            font-weight: 800;
            text-align: right;
        }

        .status-chart-list {
            display: flex;
            flex-direction: column;
            gap: 21px;
        }

        .status-chart-item {
            display: grid;
            grid-template-columns: 90px minmax(0, 1fr) 30px;
            align-items: center;
            gap: 12px;
        }

        .status-chart-label {
            color: #C6D3DE;
            font-size: 10px;
        }

        .status-chart-track {
            height: 8px;
            overflow: hidden;
            background: rgba(255, 255, 255, .13);
            border-radius: 20px;
        }

        .status-chart-fill {
            height: 100%;
            border-radius: 20px;
            background: var(--teal);
        }

        .status-chart-fill.completed {
            background: #62AEEA;
        }

        .status-chart-fill.hold {
            background: var(--gold);
        }

        .status-chart-value {
            color: white;
            font-size: 11px;
            font-weight: 800;
            text-align: right;
        }

        .performance-average {
            display: flex;
            align-items: center;
            gap: 17px;
            margin-top: 28px;
            padding: 19px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 10px;
        }

        .average-number {
            color: #62D8BB;
            font-family: 'Manrope', sans-serif;
            font-size: 31px;
            font-weight: 800;
        }

        .average-text strong {
            display: block;
            color: white;
            font-size: 11px;
        }

        .average-text span {
            color: #A6BBCB;
            font-size: 9px;
        }

        /* GLOBAL JOURNAL */

        .journal-section {
            margin-top: 75px;
        }

        .journal-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .journal-card {
            min-width: 0;
            padding: 20px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 11px;
            transition: .2s;
        }

        .journal-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .journal-project {
            display: inline-block;
            margin-bottom: 13px;
            padding: 5px 8px;
            background: #EAF8F4;
            color: var(--teal-dark);
            border-radius: 4px;
            font-size: 9px;
            font-weight: 800;
        }

        .journal-card h3 {
            margin: 0;
            color: var(--navy);
            font-size: 12px;
            font-weight: 800;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .journal-card p {
            margin: 8px 0 14px;
            color: #788694;
            font-size: 10px;
            line-height: 1.8;
        }

        .journal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 11px;
            border-top: 1px solid #EEF1F4;
            color: #9AA6B1;
            font-size: 9px;
        }

        /* EMPTY STATE */

        .empty-projects {
            padding: 55px 20px;
            background: white;
            border: 1px dashed #D7E0E7;
            border-radius: 12px;
            color: #84919E;
            text-align: center;
        }

        .empty-projects strong {
            display: block;
            margin-bottom: 7px;
            color: var(--navy);
            font-size: 15px;
        }

        /* FOOTER */

        .footer {
            padding: 48px 0 0;
            background: var(--navy-dark);
            color: #A9BBC9;
        }

        .footer-main {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 45px;
            padding-bottom: 38px;
        }

        .footer-brand-area,
        .footer-column {
            min-width: 0;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .footer-logo img {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            padding: 4px;
            background: #fff;
            border-radius: 5px;
            object-fit: contain;
        }

        .footer-brand {
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.5;
        }

        .footer-brand-subtitle {
            display: block;
            margin-top: 3px;
            color: #8197A9;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .footer-description {
            max-width: 340px;
            color: #9EB0BF;
            font-size: 11px;
            line-height: 1.9;
        }

        .footer-column h4 {
            margin: 5px 0 17px;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .footer-links a {
            width: fit-content;
            max-width: 100%;
            color: #A9BBC9;
            font-size: 11px;
            transition: color .2s ease;
        }

        .footer-links a:hover {
            color: #62D8BB;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        .footer-bottom-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            min-height: 62px;
        }

        .footer-copy {
            color: #8DA2B3;
            font-size: 10px;
            line-height: 1.7;
        }

        .footer-bottom-right {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #8DA2B3;
            font-size: 10px;
        }

        /* TABLET */

        @media (max-width: 1000px) {
            .container {
                width: min(100% - 40px, 900px);
            }

            .statistics {
                grid-template-columns: repeat(3, 1fr);
            }

            .stat-item:nth-child(3) {
                border-right: 0;
            }

            .stat-item:nth-child(n+4) {
                border-top: 1px solid var(--line);
            }

            .document-grid {
                grid-template-columns: 1fr 1fr;
                gap: 18px;
            }

            .performance-section {
                padding: 32px;
            }

            .journal-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .header-inner {
                gap: 13px;
            }

            .brand-name {
                font-size: 12px;
            }

            .header-navigation {
                gap: 15px;
            }

            .header-navigation a {
                font-size: 11px;
            }

            .header-tag {
                font-size: 8px;
                padding: 8px;
            }

            .footer-main {
                grid-template-columns: 1.3fr 1fr 1fr;
                gap: 25px;
            }
        }

        /* MOBILE */

        @media (max-width: 760px) {
            .container {
                width: calc(100% - 30px);
            }

            /* TOP BAR */

            .topbar-inner {
                align-items: center;
                justify-content: center;
                text-align: center;
            }

            .topbar-right {
                justify-content: center;
            }

            .topbar-right>span:last-child {
                display: none;
            }

            /* NAVIGATION */

            .header-inner {
                min-height: 68px;
            }

            .brand {
                gap: 9px;
                flex: 1;
            }

            .brand img {
                width: 41px;
                height: 41px;
            }

            .brand-name {
                font-size: 11px;
                line-height: 1.4;
            }

            .brand-subtitle {
                font-size: 7px;
                letter-spacing: .8px;
            }

            .header-navigation,
            .header-tag {
                display: none;
            }

            .mobile-menu-button {
                display: inline-flex;
            }

            .mobile-navigation {
                position: absolute;
                top: 100%;
                right: 0;
                left: 0;
                display: flex;
                flex-direction: column;
                gap: 0;
                padding: 8px 15px 15px;
                background: #fff;
                border-top: 1px solid var(--line);
                border-bottom: 1px solid var(--line);
                box-shadow: 0 12px 20px rgba(13, 43, 77, .09);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transform: translateY(-8px);
                transition: opacity .2s ease, transform .2s ease, visibility .2s ease;
            }

            .mobile-navigation.is-open {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
                transform: translateY(0);
            }

            .mobile-navigation a {
                display: flex;
                align-items: center;
                justify-content: space-between;
                min-height: 46px;
                padding: 10px 5px;
                border-bottom: 1px solid #EEF1F4;
                color: var(--navy);
                font-size: 12px;
                font-weight: 700;
            }

            .mobile-navigation a:last-child {
                border-bottom: 0;
            }

            .mobile-navigation a::after {
                content: "→";
                color: var(--teal-dark);
                font-size: 15px;
            }

            /* HERO */

            .hero {
                padding: 49px 0 70px;
            }

            .hero h1 {
                font-size: 37px;
                letter-spacing: -1.4px;
            }

            .hero-description {
                font-size: 12px;
            }

            .hero-bottom {
                align-items: flex-start;
                flex-direction: column;
            }

            /* STATISTICS */

            .statistics-wrap {
                margin-top: -28px;
            }

            .statistics {
                grid-template-columns: repeat(2, 1fr);
            }

            .stat-item {
                padding: 16px;
                border-bottom: 1px solid var(--line);
            }

            .stat-item:nth-child(odd) {
                border-right: 1px solid var(--line);
            }

            .stat-item:nth-child(even) {
                border-right: 0;
            }

            .stat-item:nth-child(3) {
                border-right: 1px solid var(--line);
            }

            .stat-item:last-child {
                border-bottom: 0;
            }

            .stat-value {
                font-size: 23px;
            }

            /* CONTENT */

            .page-content {
                padding-top: 48px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }

            .section-title {
                font-size: 22px;
            }

            /* FILTER */

            .filter-panel {
                padding: 10px;
            }

            .search-box {
                flex-basis: 100%;
            }

            .filter-select {
                flex: 1;
                min-width: 0;
            }

            .filter-button {
                flex: 1;
            }

            /* PROJECT DOCUMENTATION */

            .project-header {
                grid-template-columns: 1fr;
                gap: 13px;
                padding: 19px 17px;
            }

            .project-name {
                font-size: 18px;
            }

            .project-status {
                justify-self: start;
            }

            .project-overview {
                grid-template-columns: 1fr;
                gap: 22px;
                padding: 19px 17px;
            }

            .project-meta {
                grid-template-columns: repeat(2, 1fr);
            }

            .document-body {
                padding: 20px 17px;
            }

            .document-grid {
                grid-template-columns: 1fr;
                gap: 27px;
            }

            .updates-section {
                margin-top: 24px;
                padding-top: 20px;
            }

            .update-card {
                grid-template-columns: 65px minmax(0, 1fr);
                gap: 11px;
            }

            /* PERFORMANCE */

            .performance-section {
                margin-top: 50px;
                padding: 25px 18px;
            }

            .performance-grid {
                grid-template-columns: 1fr;
                gap: 33px;
            }

            /* JOURNAL */

            .journal-section {
                margin-top: 50px;
            }

            .journal-grid {
                grid-template-columns: 1fr;
            }

            /* FOOTER */

            .footer {
                padding-top: 35px;
            }

            .footer-main {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 30px 22px;
                padding-bottom: 30px;
            }

            .footer-brand-area {
                grid-column: 1 / -1;
            }

            .footer-description {
                max-width: 480px;
            }

            .footer-bottom-inner {
                min-height: auto;
                padding: 17px 0;
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }
        }

        /* SMALL MOBILE */

        @media (max-width: 420px) {
            .container {
                width: calc(100% - 24px);
            }

            .topbar {
                padding: 8px 0;
                font-size: 9px;
            }

            .topbar-right {
                gap: 0;
            }

            .header-inner {
                min-height: 63px;
            }

            .brand img {
                width: 36px;
                height: 36px;
            }

            .brand-name {
                max-width: 220px;
                font-size: 9px;
            }

            .brand-subtitle {
                font-size: 6px;
                letter-spacing: .6px;
            }

            .mobile-menu-button {
                width: 38px;
                height: 38px;
            }

            .footer-main {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .footer-brand-area {
                grid-column: auto;
            }

            .footer-logo img {
                width: 40px;
                height: 40px;
            }

            .footer-bottom-inner {
                gap: 6px;
            }

            .footer-bottom-right {
                flex-wrap: wrap;
                gap: 8px 13px;
            }

            .activity-list {
                margin-left: 5px;
            }

            .status-chart-item {
                grid-template-columns: 75px minmax(0, 1fr) 25px;
                gap: 8px;
            }
        }

        @media (max-width: 320px) {
            .container {
                width: calc(100% - 20px);
            }

            .brand-name {
                max-width: 180px;
                font-size: 8px;
            }

            .brand-subtitle {
                font-size: 5px;
            }

            .hero h1 {
                font-size: 31px;
            }

            .stat-item {
                padding: 13px;
            }

            .project-meta {
                gap: 11px;
            }
        }

        @media print {

            .topbar,
            .main-header,
            .filter-panel,
            .hero-link,
            .footer {
                display: none !important;
            }

            body {
                background: white;
            }

            .project-document,
            .performance-section {
                break-inside: avoid;
                box-shadow: none;
            }

            .container {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <?php
        $statistics = $statistics ?? [];
        $projects = collect($projects ?? []);
        $projectProgress = collect($projectProgress ?? []);
        $statusChart = $statusChart ?? [];

        $totalProjects = (int) data_get($statistics, 'total', 0);
        $activeProjects = (int) data_get($statistics, 'active', 0);
        $completedProjects = (int) data_get($statistics, 'completed', 0);
        $onHoldProjects = (int) data_get($statistics, 'on_hold', 0);
        $averageProgress = (float) ($averageProgress ?? 0);

        $formatDate = function ($date, $format = 'd M Y') {
            if (!$date) {
                return 'Date not available';
            }

            try {
                return \Illuminate\Support\Carbon::parse($date)->format($format);
            } catch (\Throwable $e) {
                return 'Date not available';
            }
        };

        $statusLabel = function ($status) {
            return ucwords(str_replace('_', ' ', (string) ($status ?: 'pending')));
        };

        $statusClass = function ($status) {
            $status = strtolower((string) ($status ?: 'unknown'));

            return in_array($status, ['active', 'completed', 'on_hold', 'pending'])
                ? 'status-' . $status
                : 'status-unknown';
        };

        $progressValue = function ($value) {
            return max(0, min(100, (float) ($value ?? 0)));
        };

        $latestUpdates = $projects
            ->flatMap(function ($project) {
                return collect($project->updates ?? [])->map(function ($update) use ($project) {
                    return [
                        'project' => $project,
                        'update' => $update,
                    ];
                });
            })
            ->sortByDesc(function ($item) {
                return strtotime(
                    (string) (data_get($item, 'update.published_at') ?? (data_get($item, 'update.created_at') ?? '')),
                ) ?:
                    0;
            })
            ->take(9)
            ->values();

        $chartLabels = data_get($statusChart, 'labels', ['Active', 'Completed', 'On Hold']);

        $chartValues = data_get($statusChart, 'values', [$activeProjects, $completedProjects, $onHoldProjects]);

        $chartMaximum = max(1, (int) collect($chartValues)->max());
    ?>

    <!-- TOP BAR -->

    <div class="topbar">
        <div class="container topbar-inner">
            <div>Bangladesh National Insurance PLC</div>

            <div class="topbar-right">
                <span class="live-indicator">
                    <span class="live-dot"></span>
                    Live project monitoring
                </span>

                <span>Project documentation portal</span>
            </div>
        </div>
    </div>

    <!-- RESPONSIVE HEADER -->

    <header class="main-header">

        <div class="container header-inner">

            <a href="<?php echo e(url('/')); ?>" class="brand">
                <img src="https://bniplc.com/website/assets/images/common/bnic_logo.png" alt="BNI PLC Logo">

                <div>
                    <div class="brand-name">
                        BANGLADESH NATIONAL INSURANCE PLC
                    </div>

                    <span class="brand-subtitle">
                        PROJECT DOCUMENTATION PORTAL
                    </span>
                </div>
            </a>

            <!-- DESKTOP NAVIGATION -->

            <nav class="header-navigation">
                <a href="#overview">Overview</a>
                <a href="#projects">Projects</a>
                <a href="#performance">Performance</a>
                <a href="#journal">Updates</a>
            </nav>

            <span class="header-tag">
                DEVELOPMENT MONITORING
            </span>

            <!-- MOBILE MENU BUTTON -->

            <button type="button" class="mobile-menu-button" id="mobileMenuButton" aria-label="Toggle navigation menu"
                aria-expanded="false" aria-controls="mobileNavigation">
                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>

                <svg class="close-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round">
                    <path d="m18 6-12 12M6 6l12 12" />
                </svg>
            </button>

        </div>

        <!-- MOBILE NAVIGATION -->

        <nav class="mobile-navigation" id="mobileNavigation">
            <a href="#overview">Overview</a>
            <a href="#projects">Projects</a>
            <a href="#performance">Performance</a>
            <a href="#journal">Latest Updates</a>
        </nav>

    </header>

    <!-- HERO -->

    <section class="hero" id="overview">
        <div class="container">
            <div class="hero-content">

                <div class="eyebrow">
                    <span class="eyebrow-line"></span>
                    BUILDING & REAL ESTATE DEVELOPMENT
                </div>

                <h1>
                    Project Progress
                    <span>& Documentation.</span>
                </h1>

                <p class="hero-description">
                    A centralized visual documentation platform for tracking
                    development activities, project milestones, approvals and
                    progress across Bangladesh National Insurance PLC projects.
                </p>

                <div class="hero-bottom">
                    <div class="hero-note">
                        Project records and published updates are presented
                        using the latest available backend information.
                    </div>

                    <a href="#projects" class="hero-link">
                        Explore Projects
                        <span>→</span>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- STATISTICS -->

    <div class="container statistics-wrap">

        <div class="statistics">

            <div class="stat-item">
                <span class="stat-label">Total Projects</span>
                <strong class="stat-value"><?php echo e($totalProjects); ?></strong>
                <span class="stat-description">Registered projects</span>
            </div>

            <div class="stat-item">
                <span class="stat-label">Active Projects</span>
                <strong class="stat-value"><?php echo e($activeProjects); ?></strong>
                <span class="stat-description">Currently in progress</span>
            </div>

            <div class="stat-item">
                <span class="stat-label">Completed</span>
                <strong class="stat-value"><?php echo e($completedProjects); ?></strong>
                <span class="stat-description">Successfully completed</span>
            </div>

            <div class="stat-item">
                <span class="stat-label">On Hold</span>
                <strong class="stat-value"><?php echo e($onHoldProjects); ?></strong>
                <span class="stat-description">Temporarily on hold</span>
            </div>

            <div class="stat-item">
                <span class="stat-label">Average Progress</span>
                <strong class="stat-value"><?php echo e(number_format($averageProgress, 1)); ?>%</strong>
                <span class="stat-description">Across all projects</span>
            </div>

        </div>

    </div>

    <!-- MAIN CONTENT -->

    <main class="page-content">

        <div class="container">

            <!-- PROJECT DOCUMENTATION -->

            <section id="projects">

                <div class="section-heading">

                    <div>
                        <div class="section-index">01 / DEVELOPMENT PORTFOLIO</div>

                        <h2 class="section-title">
                            Project Documentation
                        </h2>

                        <p class="section-description">
                            Explore project details, development activities,
                            milestones and published progress reports.
                        </p>
                    </div>

                    <div class="section-count">
                        <?php echo e($projects->count()); ?> project(s) displayed
                    </div>

                </div>

                <!-- SEARCH AND FILTER -->

                <form method="GET" action="<?php echo e(url()->current()); ?>" class="filter-panel">

                    <div class="search-box">
                        <span class="search-symbol">⌕</span>

                        <input type="search" name="search" value="<?php echo e(request('search')); ?>"
                            placeholder="Search project name, code or location...">
                    </div>

                    <select name="status" class="filter-select">
                        <option value="">All Project Status</option>
                        <option value="active" <?php if(request('status') === 'active'): echo 'selected'; endif; ?>>Active</option>
                        <option value="completed" <?php if(request('status') === 'completed'): echo 'selected'; endif; ?>>Completed</option>
                        <option value="on_hold" <?php if(request('status') === 'on_hold'): echo 'selected'; endif; ?>>On Hold</option>
                    </select>

                    <button type="submit" class="filter-button">
                        Apply Filter
                    </button>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->filled('search') || request()->filled('status')): ?>
                        <a href="<?php echo e(url()->current()); ?>" class="filter-button"
                            style="display:inline-flex;align-items:center;background:#EEF2F5;color:#526273;">
                            Reset
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </form>

                <!-- PROJECT LIST -->

                <div class="project-list">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <?php
                            $projectProgressValue = $progressValue($project->progress);
                            $categories = collect($project->categories ?? []);
                            $milestones = collect($project->milestones ?? []);

                            $projectUpdates = collect($project->updates ?? [])
                                ->sortByDesc(function ($update) {
                                    return strtotime((string) ($update->published_at ?? ($update->created_at ?? ''))) ?:
                                        0;
                                })
                                ->values();

                            $projectStatus = $project->status ?? 'unknown';
                        ?>

                        <article class="project-document" id="project-<?php echo e($project->id); ?>">

                            <!-- PROJECT HEADER -->

                            <div class="project-header">

                                <div>

                                    <div class="project-reference">
                                        <span>PROJECT</span>
                                        <?php echo e($project->project_code ?: 'REFERENCE NOT ASSIGNED'); ?>

                                    </div>

                                    <h3 class="project-name">
                                        <?php echo e($project->name); ?>

                                    </h3>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->location): ?>
                                        <div class="project-location">
                                            <span>⌖</span>
                                            <?php echo e($project->location); ?>

                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                </div>

                                <span class="project-status <?php echo e($statusClass($projectStatus)); ?>">
                                    <?php echo e($statusLabel($projectStatus)); ?>

                                </span>

                            </div>

                            <!-- PROJECT OVERVIEW -->

                            <div class="project-overview">

                                <div>

                                    <span class="overview-label">
                                        Overall Project Progress
                                    </span>

                                    <div class="progress-number">
                                        <?php echo e(number_format($projectProgressValue, 1)); ?>%
                                        <small>completed</small>
                                    </div>

                                    <div class="progress-track">
                                        <div class="progress-fill" style="width: <?php echo e($projectProgressValue); ?>%"></div>
                                    </div>

                                    <div class="progress-caption">
                                        <span>Development progress</span>
                                        <span><?php echo e(number_format($projectProgressValue, 1)); ?> / 100%</span>
                                    </div>

                                </div>

                                <div class="project-meta">

                                    <div class="meta-item">
                                        <span class="meta-label">Project Code</span>
                                        <span class="meta-value">
                                            <?php echo e($project->project_code ?: 'N/A'); ?>

                                        </span>
                                    </div>

                                    <div class="meta-item">
                                        <span class="meta-label">Categories</span>
                                        <span class="meta-value">
                                            <?php echo e($categories->count()); ?>

                                        </span>
                                    </div>

                                    <div class="meta-item">
                                        <span class="meta-label">Milestones</span>
                                        <span class="meta-value">
                                            <?php echo e($milestones->count()); ?>

                                        </span>
                                    </div>

                                    <div class="meta-item">
                                        <span class="meta-label">Expected Completion</span>
                                        <span class="meta-value">
                                            <?php echo e($formatDate($project->expected_completion_date, 'd M Y')); ?>

                                        </span>
                                    </div>

                                </div>

                            </div>

                            <!-- DOCUMENT BODY -->

                            <div class="document-body">

                                <div class="document-grid">

                                    <!-- DEVELOPMENT CATEGORIES -->

                                    <div class="document-section">

                                        <div class="document-section-title">
                                            <span class="section-icon">▦</span>
                                            Development Categories

                                            <span class="section-number">
                                                <?php echo e(str_pad($categories->count(), 2, '0', STR_PAD_LEFT)); ?> ITEMS
                                            </span>
                                        </div>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isNotEmpty()): ?>
                                            <div class="category-list">

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php
                                                        $activities = collect($category->activities ?? []);
                                                    ?>

                                                    <div class="category-card">

                                                        <div class="category-heading">

                                                            <div class="category-heading-left">

                                                                <span class="category-index">
                                                                    <?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?>

                                                                </span>

                                                                <span>
                                                                    <?php echo e($category->name ?? 'Development Category'); ?>

                                                                </span>

                                                            </div>

                                                            <span class="category-count">
                                                                <?php echo e($activities->count()); ?> activities
                                                            </span>

                                                        </div>

                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activities->isNotEmpty()): ?>
                                                            <div class="activity-list">

                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <div class="activity-item">

                                                                        <span class="activity-name">
                                                                            <span class="activity-bullet"></span>

                                                                            <span>
                                                                                <?php echo e($activity->name ?? ($activity->title ?? 'Activity')); ?>

                                                                            </span>
                                                                        </span>

                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activity->status ?? false): ?>
                                                                            <span class="activity-status">
                                                                                <?php echo e($statusLabel($activity->status)); ?>

                                                                            </span>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                    </div>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                            </div>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            </div>
                                        <?php else: ?>
                                            <div class="empty-message">
                                                No development categories have been added yet.
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    </div>

                                    <!-- DEVELOPMENT MILESTONES -->

                                    <div class="document-section">

                                        <div class="document-section-title">
                                            <span class="section-icon">◷</span>
                                            Development Milestones

                                            <span class="section-number">
                                                <?php echo e(str_pad($milestones->count(), 2, '0', STR_PAD_LEFT)); ?> ITEMS
                                            </span>
                                        </div>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($milestones->isNotEmpty()): ?>
                                            <?php
                                                $sortedMilestones = $milestones->sortByDesc(function ($milestone) {
                                                    return strtotime(
                                                        (string) ($milestone->created_at ??
                                                            ($milestone->target_date ?? '')),
                                                    ) ?:
                                                        0;
                                                });
                                            ?>

                                            <div class="milestone-list">

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $sortedMilestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php
                                                        $milestoneStatus = strtolower(
                                                            (string) ($milestone->status ?? 'pending'),
                                                        );

                                                        $isDone = in_array($milestoneStatus, [
                                                            'completed',
                                                            'approved',
                                                            'done',
                                                            'published',
                                                        ]);
                                                    ?>

                                                    <div class="milestone-item">

                                                        <div class="milestone-marker">
                                                            <span
                                                                class="milestone-dot <?php echo e($isDone ? 'done' : 'pending'); ?>"></span>
                                                        </div>

                                                        <div>

                                                            <div class="milestone-title">
                                                                <?php echo e($milestone->title ?? ($milestone->name ?? 'Development Milestone')); ?>

                                                            </div>

                                                            <div class="milestone-date">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($milestone->target_date ?? false): ?>
                                                                    Target: <?php echo e($formatDate($milestone->target_date)); ?>

                                                                <?php elseif($milestone->created_at ?? false): ?>
                                                                    Added: <?php echo e($formatDate($milestone->created_at)); ?>

                                                                <?php else: ?>
                                                                    Date not provided
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </div>

                                                            <span class="milestone-status">
                                                                <?php echo e($statusLabel($milestoneStatus)); ?>

                                                            </span>

                                                        </div>

                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            </div>
                                        <?php else: ?>
                                            <div class="empty-message">
                                                No development milestones have been recorded yet.
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    </div>

                                </div>

                                <!-- PROJECT UPDATE RECORDS -->

                                <div class="updates-section">

                                    <div class="document-section-title">
                                        <span class="section-icon">↗</span>
                                        Project Update Records

                                        <span class="section-number">
                                            <?php echo e(str_pad($projectUpdates->count(), 2, '0', STR_PAD_LEFT)); ?> UPDATES
                                        </span>
                                    </div>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $projectUpdates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                        <?php
                                            $updateDate = $update->published_at ?? $update->created_at;
                                        ?>

                                        <div class="update-card">

                                            <div class="update-date">
                                                <strong>
                                                    <?php echo e($formatDate($updateDate, 'd')); ?>

                                                </strong>

                                                <span>
                                                    <?php echo e($formatDate($updateDate, 'M Y')); ?>

                                                </span>
                                            </div>

                                            <div>

                                                <h4 class="update-title">
                                                    <?php echo e($update->title ?? 'Project Development Update'); ?>

                                                </h4>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($update->body ?? false): ?>
                                                    <p class="update-description">
                                                        <?php echo e(\Illuminate\Support\Str::limit(strip_tags($update->body), 240)); ?>

                                                    </p>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                <div class="update-meta">
                                                    <span class="published-label">● Published</span>

                                                    <span>
                                                        <?php echo e($formatDate($updateDate, 'd M Y, h:i A')); ?>

                                                    </span>
                                                </div>

                                            </div>

                                        </div>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>

                                        <div class="empty-message">
                                            No published project updates are available yet.
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <div class="empty-projects">
                            <strong>No projects found</strong>
                            There are currently no projects matching your search criteria.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

            </section>

            <!-- PROJECT PERFORMANCE -->

            <section class="performance-section" id="performance">

                <div class="section-index" style="color:#65DCC0;">
                    02 / PORTFOLIO ANALYTICS
                </div>

                <h2 class="section-title">
                    Development Performance
                </h2>

                <p class="section-description">
                    Graphical overview of development progress and project distribution.
                </p>

                <div class="performance-grid">

                    <!-- PROJECT PROGRESS -->

                    <div class="performance-panel">

                        <div class="performance-panel-title">
                            Project Progress Overview
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($projectProgress->isNotEmpty()): ?>

                            <div class="ranking-list">

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $projectProgress; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $itemProgress = $progressValue(data_get($item, 'progress'));
                                    ?>

                                    <div class="ranking-item">

                                        <span class="ranking-number">
                                            <?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?>

                                        </span>

                                        <div>

                                            <div class="ranking-name">
                                                <?php echo e(data_get($item, 'name', 'Project')); ?>

                                            </div>

                                            <div class="ranking-track">
                                                <div class="ranking-fill" style="width: <?php echo e($itemProgress); ?>%"></div>
                                            </div>

                                        </div>

                                        <span class="ranking-value">
                                            <?php echo e(number_format($itemProgress, 0)); ?>%
                                        </span>

                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </div>
                        <?php else: ?>
                            <div class="empty-message">
                                Project progress data is not available.
                            </div>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    </div>

                    <!-- STATUS DISTRIBUTION -->

                    <div class="performance-panel">

                        <div class="performance-panel-title">
                            Project Status Distribution
                        </div>

                        <div class="status-chart-list">

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $chartLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $chartValue = (int) data_get($chartValues, $index, 0);
                                    $chartWidth = ($chartValue / $chartMaximum) * 100;

                                    $chartClass = match (strtolower((string) $label)) {
                                        'completed' => 'completed',
                                        'on hold', 'on_hold' => 'hold',
                                        default => '',
                                    };
                                ?>

                                <div class="status-chart-item">

                                    <span class="status-chart-label">
                                        <?php echo e($label); ?>

                                    </span>

                                    <div class="status-chart-track">
                                        <div class="status-chart-fill <?php echo e($chartClass); ?>"
                                            style="width: <?php echo e($chartWidth); ?>%"></div>
                                    </div>

                                    <span class="status-chart-value">
                                        <?php echo e($chartValue); ?>

                                    </span>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        </div>

                        <div class="performance-average">

                            <div class="average-number">
                                <?php echo e(number_format($averageProgress, 1)); ?>%
                            </div>

                            <div class="average-text">
                                <strong>Average Development Progress</strong>
                                <span>Based on all non-archived projects</span>
                            </div>

                        </div>

                    </div>

                </div>

            </section>

            <!-- LATEST PROJECT JOURNAL -->

            <section class="journal-section" id="journal">

                <div class="section-heading">

                    <div>
                        <div class="section-index">03 / DEVELOPMENT ACTIVITY LOG</div>

                        <h2 class="section-title">
                            Latest Project Journal
                        </h2>

                        <p class="section-description">
                            Latest published development updates across the project portfolio.
                        </p>
                    </div>

                    <div class="section-count">
                        <?php echo e($latestUpdates->count()); ?> recent update(s)
                    </div>

                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestUpdates->isNotEmpty()): ?>

                    <div class="journal-grid">

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $latestUpdates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $journalProject = data_get($item, 'project');
                                $journalUpdate = data_get($item, 'update');
                                $journalDate = $journalUpdate->published_at ?? $journalUpdate->created_at;
                            ?>

                            <article class="journal-card">

                                <span class="journal-project">
                                    <?php echo e($journalProject->project_code ?: 'PROJECT UPDATE'); ?>

                                </span>

                                <h3>
                                    <?php echo e($journalUpdate->title ?? 'Development Update'); ?>

                                </h3>

                                <p>
                                    <?php echo e(\Illuminate\Support\Str::limit(strip_tags($journalUpdate->body ?? ''), 130)); ?>

                                </p>

                                <div class="journal-footer">

                                    <span>
                                        <?php echo e($journalProject->name); ?>

                                    </span>

                                    <span>
                                        <?php echo e($formatDate($journalDate, 'd M Y')); ?>

                                    </span>

                                </div>

                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    </div>
                <?php else: ?>
                    <div class="empty-message">
                        No published development journal entries are available.
                    </div>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </section>

        </div>

    </main>

    <!-- RESPONSIVE FOOTER -->

    <footer class="footer">

        <div class="container">

            <div class="footer-main">

                <!-- COMPANY INFORMATION -->

                <div class="footer-brand-area">

                    <div class="footer-logo">

                        <img src="https://bniplc.com/website/assets/images/common/bnic_logo.png" alt="BNI PLC Logo">

                        <div>
                            <div class="footer-brand">
                                BANGLADESH NATIONAL INSURANCE PLC
                            </div>

                            <span class="footer-brand-subtitle">
                                PROJECT DOCUMENTATION PORTAL
                            </span>
                        </div>

                    </div>

                    <p class="footer-description">
                        A centralized project development monitoring and
                        documentation platform for Bangladesh National
                        Insurance PLC. Track project milestones, activities
                        and development progress.
                    </p>

                </div>

                <!-- QUICK NAVIGATION -->

                <div class="footer-column">

                    <h4>Quick Navigation</h4>

                    <div class="footer-links">
                        <a href="#overview">Project Overview</a>
                        <a href="#projects">Development Projects</a>
                        <a href="#performance">Project Performance</a>
                        <a href="#journal">Latest Updates</a>
                    </div>

                </div>

                <!-- PROJECT INFORMATION -->

                <div class="footer-column">

                    <h4>Project Monitoring</h4>

                    <div class="footer-links">
                        <a href="#projects">Project Documentation</a>
                        <a href="#projects">Development Milestones</a>
                        <a href="#projects">Project Activities</a>
                        <a href="#journal">Development Journal</a>
                    </div>

                </div>

            </div>

        </div>

        <!-- COPYRIGHT -->

        <div class="footer-bottom">

            <div class="container footer-bottom-inner">

                <div class="footer-copy">
                    © <?php echo e(date('Y')); ?> Bangladesh National Insurance PLC.
                    All rights reserved.
                </div>

                <div class="footer-bottom-right">
                    <span>Building & Real Estate Development</span>
                    <span>Project Monitoring Portal</span>
                </div>

            </div>

        </div>

    </footer>

    <!-- MOBILE NAVIGATION SCRIPT -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const menuButton = document.getElementById('mobileMenuButton');
            const mobileNavigation = document.getElementById('mobileNavigation');

            if (!menuButton || !mobileNavigation) {
                return;
            }

            function closeMenu() {
                menuButton.setAttribute('aria-expanded', 'false');
                mobileNavigation.classList.remove('is-open');
            }

            menuButton.addEventListener('click', function() {

                const isExpanded =
                    menuButton.getAttribute('aria-expanded') === 'true';

                menuButton.setAttribute(
                    'aria-expanded',
                    String(!isExpanded)
                );

                mobileNavigation.classList.toggle('is-open', !isExpanded);

            });

            mobileNavigation.querySelectorAll('a').forEach(function(link) {

                link.addEventListener('click', closeMenu);

            });

            document.addEventListener('click', function(event) {

                if (
                    !menuButton.contains(event.target) &&
                    !mobileNavigation.contains(event.target)
                ) {
                    closeMenu();
                }

            });

            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {
                    closeMenu();
                }

            });

            window.addEventListener('resize', function() {

                if (window.innerWidth > 760) {
                    closeMenu();
                }

            });

        });
    </script>

</body>

</html>
<?php /**PATH D:\Herd\bni-project-track\resources\views/welcome-v1.blade.php ENDPATH**/ ?>