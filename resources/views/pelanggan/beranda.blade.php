
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7f8">
    <title>DessertBloom | A World of Sweetness</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink: #df6793;
            --pink-dark: #bd416f;
            --pink-light: #fce7ef;
            --pink-pale: #fff5f7;
            --cream: #fffaf5;
            --brown: #49323b;
            --muted: #957d85;
            --white: #ffffff;
            --gold: #c49a65;
            --shadow: 0 18px 50px rgba(92, 48, 66, .09);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--brown);
            background: var(--cream);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            display: block;
            max-width: 100%;
        }

        button {
            font: inherit;
        }

        /* TOP BAR */

        .topbar {
            background: var(--brown);
            color: #fff;
            text-align: center;
            padding: 10px 15px;
            font-size: 10px;
            letter-spacing: 1.7px;
            font-weight: 600;
        }

        .topbar span {
            color: #ffc2d7;
            margin: 0 5px;
        }

        /* NAVIGATION */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 17px 7%;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(223, 103, 147, .10);
            box-shadow: 0 5px 25px rgba(73, 50, 59, .04);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1.2px;
            color: var(--pink);
            white-space: nowrap;
        }

        .logo span {
            color: var(--brown);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-links a {
            position: relative;
            font-size: 12px;
            font-weight: 700;
            color: #67515a;
            transition: .3s;
            white-space: nowrap;
        }

        .nav-links a:not(.nav-button):not(.nav-outline)::after {
            content: "";
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -7px;
            left: 0;
            background: var(--pink);
            transition: .3s;
        }

        .nav-links a:hover {
            color: var(--pink-dark);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links .nav-button {
            background: var(--pink);
            color: white;
            padding: 12px 18px;
            border-radius: 30px;
            box-shadow: 0 7px 18px rgba(223, 103, 147, .25);
            transition: .3s;
        }

        .nav-button:hover {
            background: var(--pink-dark);
            transform: translateY(-3px);
        }

        .nav-links .nav-outline {
            padding: 11px 17px;
            border: 1px solid #e9bfd0;
            border-radius: 30px;
            color: var(--pink-dark);
            transition: .3s;
        }

        .nav-links .nav-outline:hover {
            background: var(--pink-light);
        }

        .nav-logout-form {
            display: inline-flex;
            margin: 0;
        }

        .nav-logout {
            border: none;
            background: transparent;
            color: #67515a;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .nav-logout:hover {
            color: var(--pink-dark);
        }

        /* HERO */

        .hero {
            position: relative;
            min-height: 660px;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 55px;
            padding: 85px 8%;
            overflow: hidden;
            background:
                radial-gradient(circle at 8% 10%, #fbd9e6 0, transparent 30%),
                radial-gradient(circle at 92% 90%, #f9e6d8 0, transparent 32%),
                linear-gradient(125deg, #fff2f6, #fffaf5 70%);
        }

        .hero::before {
            content: "✿";
            position: absolute;
            top: -85px;
            left: 42%;
            font-size: 250px;
            color: rgba(223, 103, 147, .07);
            transform: rotate(-20deg);
        }

        .hero::after {
            content: "♡";
            position: absolute;
            right: 3%;
            bottom: 5%;
            font-size: 150px;
            color: rgba(223, 103, 147, .08);
            transform: rotate(15deg);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            animation: fadeUp .9s ease both;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 18px;
            margin-bottom: 25px;
            border: 1px solid #f5d5e1;
            border-radius: 30px;
            background: rgba(255, 255, 255, .8);
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .hero-label span {
            font-size: 15px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(46px, 5.5vw, 76px);
            line-height: 1.12;
            letter-spacing: -2.5px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .hero h1 em {
            display: block;
            color: var(--pink);
            font-weight: 600;
        }

        .hero-description {
            max-width: 490px;
            color: var(--muted);
            font-size: 14px;
            line-height: 2;
            margin-bottom: 32px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 26px;
            border-radius: 35px;
            background: var(--pink);
            color: white;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 10px 25px rgba(223, 103, 147, .3);
            transition: .3s;
        }

        .btn-primary:hover {
            background: var(--pink-dark);
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(223, 103, 147, .35);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 23px;
            border: 1px solid #eacbd6;
            border-radius: 35px;
            background: rgba(255,255,255,.5);
            color: var(--brown);
            font-size: 12px;
            font-weight: 800;
            transition: .3s;
        }

        .btn-secondary:hover {
            background: white;
            border-color: var(--pink);
            color: var(--pink-dark);
            transform: translateY(-3px);
        }

        .hero-trust {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-top: 38px;
        }

        .trust-icons {
            display: flex;
            align-items: center;
        }

        .trust-icons span {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            margin-right: -8px;
            border: 2px solid white;
            border-radius: 50%;
            background: #f8dce7;
            font-size: 14px;
        }

        .trust-text {
            font-size: 10px;
            color: var(--muted);
            line-height: 1.6;
        }

        .trust-text strong {
            display: block;
            color: var(--brown);
            font-size: 11px;
        }

        /* HERO IMAGE */

        .hero-visual {
            position: relative;
            z-index: 2;
            max-width: 550px;
            width: 100%;
            margin: auto;
            animation: fadeUp 1.1s ease both;
        }

        .hero-photo-frame {
            position: relative;
            padding: 11px;
            border-radius: 220px 220px 35px 35px;
            background: white;
            box-shadow: 0 28px 70px rgba(78, 41, 56, .17);
            transform: rotate(2deg);
        }

        .hero-photo-frame img {
            width: 100%;
            height: 465px;
            object-fit: cover;
            border-radius: 210px 210px 27px 27px;
        }

        .floating-card {
            position: absolute;
            left: -42px;
            bottom: 42px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 16px 20px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(73, 50, 59, .13);
            animation: float 4s ease-in-out infinite;
        }

        .floating-card-icon {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: var(--pink-light);
            font-size: 21px;
        }

        .floating-card strong {
            display: block;
            color: var(--pink-dark);
            font-size: 12px;
            margin-bottom: 4px;
        }

        .floating-card small {
            color: var(--muted);
            font-size: 10px;
        }

        .floating-sticker {
            position: absolute;
            top: 35px;
            right: -25px;
            display: grid;
            place-items: center;
            width: 93px;
            height: 93px;
            border: 5px solid white;
            border-radius: 50%;
            background: var(--pink);
            color: white;
            text-align: center;
            font-size: 10px;
            font-weight: 800;
            line-height: 1.5;
            transform: rotate(12deg);
            box-shadow: 0 9px 25px rgba(73, 50, 59, .15);
        }

        /* BENEFITS STRIP */

        .benefits {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            padding: 25px 8%;
            background: white;
            border-bottom: 1px solid #f5e8ed;
        }

        .benefit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 13px;
            padding: 10px;
            border-right: 1px solid #f2e3e8;
        }

        .benefit:last-child {
            border-right: 0;
        }

        .benefit-icon {
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 14px;
            background: var(--pink-pale);
            color: var(--pink-dark);
            font-size: 20px;
        }

        .benefit strong {
            display: block;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .benefit small {
            color: var(--muted);
            font-size: 10px;
        }

        /* GENERAL SECTION */

        .section {
            padding: 95px 8%;
        }

        .section-heading {
            max-width: 650px;
            margin: 0 auto 48px;
            text-align: center;
        }

        .eyebrow {
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 14px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 47px);
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .section-heading h2 em {
            color: var(--pink);
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        /* CATEGORY */

        .category-section {
            background: white;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 23px;
        }

        .category-card {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            background: white;
            box-shadow: var(--shadow);
            transition: .35s;
        }

        .category-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 23px 45px rgba(92, 48, 66, .14);
        }

        .category-image {
            height: 225px;
            overflow: hidden;
        }

        .category-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .6s;
        }

        .category-card:hover img {
            transform: scale(1.09);
        }

        .category-info {
            position: relative;
            padding: 20px 18px 22px;
            text-align: center;
        }

        .category-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            margin-bottom: 6px;
        }

        .category-info p {
            color: var(--muted);
            font-size: 11px;
        }

        .category-number {
            position: absolute;
            top: -17px;
            left: 50%;
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            transform: translateX(-50%);
            border: 3px solid white;
            border-radius: 50%;
            background: var(--pink);
            color: white;
            font-size: 10px;
            font-weight: 800;
        }

        /* PRODUCT SECTION */

        .product-section {
            position: relative;
            background:
                radial-gradient(circle at 95% 8%, #f8dce7 0, transparent 25%),
                linear-gradient(135deg, #fff7f8, #fffaf5);
        }

        .store-block {
            margin-bottom: 60px;
        }

        .store-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 23px;
            padding-bottom: 17px;
            border-bottom: 1px solid #eed9e1;
        }

        .store-title-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .store-icon {
            display: grid;
            place-items: center;
            width: 45px;
            height: 45px;
            border-radius: 14px;
            background: white;
            box-shadow: 0 5px 18px rgba(73, 50, 59, .07);
            font-size: 20px;
        }

        .store-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
        }

        .store-heading small {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .store-more {
            color: var(--pink-dark);
            font-size: 11px;
            font-weight: 800;
            transition: .3s;
        }

        .store-more:hover {
            transform: translateX(4px);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .product-card {
            overflow: hidden;
            border: 1px solid rgba(239, 220, 228, .8);
            border-radius: 21px;
            background: white;
            box-shadow: 0 8px 25px rgba(73, 50, 59, .06);
            transition: .35s;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(73, 50, 59, .13);
        }

        .product-image {
            position: relative;
            height: 220px;
            overflow: hidden;
            background: var(--pink-light);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .55s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.08);
        }

        .product-label {
            position: absolute;
            top: 13px;
            left: 13px;
            padding: 8px 12px;
            border-radius: 30px;
            background: rgba(255,255,255,.94);
            color: var(--pink-dark);
            font-size: 9px;
            font-weight: 800;
            box-shadow: 0 4px 13px rgba(0,0,0,.06);
        }

        .product-info {
            padding: 19px;
        }

        .product-info h4 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .product-info p {
            min-height: 40px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.8;
            margin-bottom: 13px;
        }

        .product-price {
            color: var(--pink-dark);
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .product-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px;
            border-radius: 30px;
            background: var(--pink-light);
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            transition: .3s;
        }

        .product-link:hover {
            background: var(--pink);
            color: white;
        }

        /* EMPTY STATE */

        .empty-state {
            grid-column: 1 / -1;
            padding: 55px 25px;
            border: 1px dashed #e9b9ca;
            border-radius: 24px;
            background: rgba(255,255,255,.8);
            text-align: center;
        }

        .empty-state .empty-icon {
            display: grid;
            place-items: center;
            width: 75px;
            height: 75px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: var(--pink-light);
            font-size: 34px;
        }

        .empty-state h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            margin-bottom: 9px;
        }

        .empty-state p {
            max-width: 430px;
            margin: auto;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        /* PROMO */

        .promo-section {
            padding: 85px 8%;
            background: white;
        }

        .promo-box {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            overflow: hidden;
            padding: 65px 60px;
            border-radius: 30px;
            background:
                linear-gradient(100deg, rgba(104, 39, 67, .94), rgba(190, 68, 115, .82)),
                url('https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=1400') center/cover;
            color: white;
            box-shadow: 0 20px 50px rgba(190, 68, 115, .2);
        }

        .promo-box::after {
            content: "♡";
            position: absolute;
            right: 24%;
            top: -65px;
            color: rgba(255,255,255,.09);
            font-size: 220px;
            pointer-events: none;
        }

        .promo-content {
            position: relative;
            z-index: 1;
        }

        .promo-eyebrow {
            color: #ffdce9;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 14px;
        }

        .promo-box h2 {
            max-width: 590px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 44px);
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .promo-box p {
            max-width: 560px;
            color: #fce5ed;
            font-size: 12px;
            line-height: 1.9;
        }

        .promo-button {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-shrink: 0;
            padding: 16px 24px;
            border-radius: 35px;
            background: white;
            color: var(--pink-dark);
            font-size: 11px;
            font-weight: 800;
            transition: .3s;
        }

        .promo-button:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }

        /* FOOTER */

        footer {
            padding: 65px 8% 22px;
            background: #49323b;
            color: white;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr;
            gap: 55px;
            margin-bottom: 45px;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            color: #ffb6cf;
            font-size: 30px;
            margin-bottom: 16px;
        }

        .footer-description {
            max-width: 390px;
            color: #e8d5dc;
            font-size: 11px;
            line-height: 2;
        }

        .footer-column h4 {
            margin: 8px 0 20px;
            font-size: 12px;
            letter-spacing: .5px;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            color: #e8d5dc;
            font-size: 11px;
            transition: .3s;
        }

        .footer-links a:hover {
            color: #ffb6cf;
            transform: translateX(4px);
        }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding-top: 22px;
            border-top: 1px solid rgba(255,255,255,.15);
            color: #d8c1ca;
            font-size: 10px;
        }

        .footer-bottom span {
            color: #ffb6cf;
        }

        /* ANIMATIONS */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-9px);
            }
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .navbar {
                padding-left: 5%;
                padding-right: 5%;
            }

            .nav-links {
                gap: 15px;
            }

            .hero {
                padding-left: 6%;
                padding-right: 6%;
                gap: 35px;
            }

            .category-grid,
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 780px) {
            .navbar {
                flex-direction: column;
                gap: 14px;
                padding: 15px 5%;
            }

            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
                gap: 13px 19px;
            }

            .nav-links a,
            .nav-logout {
                font-size: 11px;
            }

            .hero {
                grid-template-columns: 1fr;
                padding: 65px 7%;
                gap: 45px;
            }

            .hero-content {
                text-align: center;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-actions,
            .hero-trust {
                justify-content: center;
            }

            .hero-visual {
                max-width: 500px;
            }

            .hero-photo-frame img {
                height: 390px;
            }

            .floating-card {
                left: -10px;
            }

            .benefits {
                padding: 20px 4%;
            }

            .benefit {
                flex-direction: column;
                text-align: center;
                gap: 8px;
            }

            .section {
                padding: 75px 6%;
            }

            .promo-section {
                padding: 65px 6%;
            }

            .promo-box {
                flex-direction: column;
                align-items: flex-start;
                padding: 45px 35px;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }
        }

        @media (max-width: 520px) {
            .topbar {
                font-size: 9px;
                letter-spacing: 1px;
            }

            .logo {
                font-size: 26px;
            }

            .nav-links {
                gap: 12px 14px;
            }

            .nav-links a,
            .nav-logout {
                font-size: 10px;
            }

            .nav-links .nav-button {
                padding: 10px 15px;
            }

            .nav-links .nav-outline {
                padding: 9px 13px;
            }

            .hero {
                padding: 55px 6%;
            }

            .hero h1 {
                font-size: 43px;
                letter-spacing: -1.5px;
            }

            .hero-description {
                font-size: 12px;
            }

            .hero-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
            }

            .hero-photo-frame img {
                height: 295px;
            }

            .floating-sticker {
                width: 75px;
                height: 75px;
                right: -8px;
                font-size: 9px;
            }

            .floating-card {
                bottom: 20px;
                padding: 11px 13px;
            }

            .floating-card-icon {
                width: 35px;
                height: 35px;
            }

            .floating-card strong {
                font-size: 10px;
            }

            .floating-card small {
                font-size: 9px;
            }

            .benefits {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .benefit {
                flex-direction: row;
                justify-content: flex-start;
                text-align: left;
                padding: 10px 15px;
                border-right: 0;
                border-bottom: 1px solid #f2e3e8;
            }

            .benefit:last-child {
                border-bottom: 0;
            }

            .section {
                padding: 65px 6%;
            }

            .section-heading {
                margin-bottom: 32px;
            }

            .section-heading h2 {
                font-size: 32px;
            }

            .category-grid,
            .product-grid {
                grid-template-columns: 1fr;
                gap: 19px;
            }

            .category-image {
                height: 230px;
            }

            .product-image {
                height: 250px;
            }

            .store-heading {
                align-items: flex-start;
            }

            .store-heading h3 {
                font-size: 19px;
            }

            .store-more {
                font-size: 9px;
                text-align: right;
            }

            .promo-section {
                padding: 55px 6%;
            }

            .promo-box {
                padding: 38px 25px;
                border-radius: 23px;
            }

            .promo-box h2 {
                font-size: 30px;
            }

            .promo-button {
                width: 100%;
            }

            footer {
                padding: 50px 7% 20px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <div class="topbar">
        <span>♡</span> A LITTLE SWEETNESS MAKES EVERY MOMENT SPECIAL <span>♡</span>
    </div>

    <!-- NAVIGATION -->
    <nav class="navbar">

        <a href="{{ route('pelanggan.beranda') }}" class="logo">
            Dessert<span>Bloom.</span>
        </a>

        <div class="nav-links">

            <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
            <a href="{{ route('pelanggan.tentang') }}">Tentang Kami</a>
            <a href="{{ route('pelanggan.daftar-toko') }}">Daftar Toko</a>
            <a href="{{ route('pelanggan.galeri') }}">Galeri</a>
            <a href="{{ route('pelanggan.kontak') }}">Kontak</a>

            @auth
                @if(auth()->user()->role === 'pelanggan')

                    <a href="{{ route('pelanggan.riwayat-pesanan') }}">
                        Riwayat Pesanan
                    </a>

                    <a href="{{ route('pelanggan.cek-status') }}" class="nav-button">
                        Cek Pesanan ↗
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="nav-logout-form">
                        @csrf
                        <button type="submit" class="nav-logout">
                            Logout
                        </button>
                    </form>

                @else

                    <a href="{{ route('pelanggan.cek-status') }}" class="nav-button">
                        Cek Pesanan ↗
                    </a>

                @endif
            @else

                <a href="{{ route('pelanggan.cek-status') }}">
                    Cek Pesanan
                </a>

                <a href="{{ route('login') }}" class="nav-outline">
                    Login
                </a>

                <a href="{{ route('pelanggan.registrasi') }}" class="nav-button">
                    Daftar Akun
                </a>

            @endauth

        </div>
    </nav>

    <!-- HERO -->
    <header class="hero">

        <div class="hero-content">

            <div class="hero-label">
                <span>✦</span> WELCOME TO DESSERTBLOOM
            </div>

            <h1>
                A Little Taste
                <em>of Happiness.</em>
            </h1>

            <p class="hero-description">
                Temukan dunia penuh kelezatan dalam satu tempat.
                Dari cake yang lembut hingga dessert box yang menggoda,
                jelajahi berbagai pilihan dessert istimewa dari toko-toko
                pilihan dan buat setiap momen terasa lebih manis.
            </p>

            <div class="hero-actions">
                <a href="{{ route('pelanggan.daftar-toko') }}" class="btn-primary">
                    Jelajahi Dessert <span>→</span>
                </a>

                <a href="{{ route('pelanggan.tentang') }}" class="btn-secondary">
                    Kenali DessertBloom ♡
                </a>
            </div>

            <div class="hero-trust">
                <div class="trust-icons">
                    <span>🍰</span>
                    <span>🧁</span>
                    <span>🍓</span>
                </div>

                <div class="trust-text">
                    <strong>Made for your sweetest moments</strong>
                    Banyak pilihan dessert dalam satu platform.
                </div>
            </div>

        </div>

        <div class="hero-visual">

            <div class="hero-photo-frame">
                <img
                    src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1000&q=85"
                    alt="Kue cokelat premium DessertBloom">
            </div>

            <div class="floating-card">
                <div class="floating-card-icon">♡</div>
                <div>
                    <strong>Made with Love</strong>
                    <small>Sweetness in every bite</small>
                </div>
            </div>

            <div class="floating-sticker">
                SWEET<br>& LOVELY<br>✿
            </div>

        </div>

    </header>

    <!-- BENEFITS -->
    <div class="benefits">

        <div class="benefit">
            <div class="benefit-icon">🍰</div>
            <div>
                <strong>Beragam Pilihan</strong>
                <small>Banyak dessert favorit</small>
            </div>
        </div>

        <div class="benefit">
            <div class="benefit-icon">♡</div>
            <div>
                <strong>Toko Pilihan</strong>
                <small>Temukan toko dessert</small>
            </div>
        </div>

        <div class="benefit">
            <div class="benefit-icon">✦</div>
            <div>
                <strong>Mudah Dipesan</strong>
                <small>Pesan dessert dengan praktis</small>
            </div>
        </div>

    </div>

    <!-- CATEGORY -->
    <section class="section category-section">

        <div class="section-heading">
            <div class="eyebrow">EXPLORE THE SWEETNESS</div>

            <h2>
                Temukan Dessert
                <em>Favoritmu.</em>
            </h2>

            <p>
                Setiap dessert punya keistimewaannya sendiri.
                Pilih rasa yang kamu suka dan temukan kebahagiaan
                dalam setiap gigitan.
            </p>
        </div>

        <div class="category-grid">

            <article class="category-card">
                <div class="category-image">
                    <img
                        src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=700"
                        alt="Cake lezat"
                        loading="lazy">
                </div>
                <div class="category-info">
                    <span class="category-number">01</span>
                    <h3>Lovely Cakes</h3>
                    <p>Lembut, cantik, dan istimewa.</p>
                </div>
            </article>

            <article class="category-card">
                <div class="category-image">
                    <img
                        src="https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=700"
                        alt="Brownies cokelat"
                        loading="lazy">
                </div>
                <div class="category-info">
                    <span class="category-number">02</span>
                    <h3>Choco Brownies</h3>
                    <p>Cokelat pekat yang menggoda.</p>
                </div>
            </article>

            <article class="category-card">
                <div class="category-image">
                    <img
                        src="https://images.unsplash.com/photo-1488477181946-6428a0291777?w=700"
                        alt="Pudding dessert"
                        loading="lazy">
                </div>
                <div class="category-info">
                    <span class="category-number">03</span>
                    <h3>Sweet Pudding</h3>
                    <p>Manis dan lembut di mulut.</p>
                </div>
            </article>

            <article class="category-card">
                <div class="category-image">
                    <img
                        src="https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=700"
                        alt="Cookies"
                        loading="lazy">
                </div>
                <div class="category-info">
                    <span class="category-number">04</span>
                    <h3>Pretty Cookies</h3>
                    <p>Teman santai paling manis.</p>
                </div>
            </article>

        </div>

    </section>

    <!-- PRODUCTS -->
    <section class="section product-section">

        <div class="section-heading">
            <div class="eyebrow">A SWEET COLLECTION</div>

            <h2>
                Pilihan Manis
                <em>Untukmu.</em>
            </h2>

            <p>
                Temukan berbagai pilihan dessert dari toko-toko
                yang menjadi bagian dari keluarga DessertBloom.
                Ada banyak rasa istimewa yang menunggumu!
            </p>
        </div>

        @forelse(($stores ?? []) as $store)

            <div class="store-block">

                <div class="store-heading">
                    <div class="store-title-wrap">
                        <div class="store-icon">🏡</div>

                        <div>
                            <h3>{{ $store->name }}</h3>
                            <small>Discover something delicious ♡</small>
                        </div>
                    </div>

                    <a
                        href="{{ route('pelanggan.daftar-produk', ['store' => $store->id]) }}"
                        class="store-more">
                        Lihat Semua →
                    </a>
                </div>

                <div class="product-grid">

                    @forelse(($store->products ?? []) as $product)

                        <article class="product-card">

                            <div class="product-image">
                                <img
                                    src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/600x400/fff0f5/c83e76?text=DessertBloom' }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy">

                                <span class="product-label">
                                    ✦ Sweet Selection
                                </span>
                            </div>

                            <div class="product-info">

                                <h4>{{ $product->name }}</h4>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($product->description ?? 'Dessert lezat yang dibuat dengan penuh cinta.', 75) }}
                                </p>

                                <div class="product-price">
                                    Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                                </div>

                                <a
                                    href="{{ route('pelanggan.detail-produk', ['product' => $product->id]) }}"
                                    class="product-link">
                                    Lihat Detail Produk →
                                </a>

                            </div>

                        </article>

                    @empty

                        <div class="empty-state">
                            <div class="empty-icon">🍰</div>
                            <h3>Something Sweet is Coming!</h3>
                            <p>
                                Toko ini belum menambahkan produk.
                                Silakan kunjungi kembali nanti untuk
                                menemukan pilihan dessert yang tersedia.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

        @empty

            <div class="empty-state">
                <div class="empty-icon">🧁</div>
                <h3>A Sweet Collection is Coming!</h3>
                <p>
                    Produk dari toko-toko DessertBloom akan ditampilkan
                    di sini setelah toko dan produknya tersedia.
                    Bersiaplah menemukan banyak pilihan yang manis!
                </p>
            </div>

        @endforelse

    </section>

    <!-- PROMO -->
    <section class="promo-section">

        <div class="promo-box">

            <div class="promo-content">
                <div class="promo-eyebrow">
                    YOUR SWEET JOURNEY STARTS HERE
                </div>

                <h2>
                    Make Your Day
                    A Little Sweeter.
                </h2>

                <p>
                    Sudah siap menemukan dessert favoritmu?
                    Jelajahi berbagai toko, pilih hidangan manis
                    kesukaanmu, dan buat momen spesial menjadi
                    lebih berkesan bersama DessertBloom.
                </p>
            </div>

            <a
                href="{{ route('pelanggan.daftar-toko') }}"
                class="promo-button">
                Explore Dessert <span>→</span>
            </a>

        </div>

    </section>

    <!-- FOOTER -->
    <footer>

        <div class="footer-content">

            <div>
                <div class="footer-logo">DessertBloom.</div>

                <p class="footer-description">
                    A little taste of happiness in every moment.
                    DessertBloom hadir untuk menghubungkan pelanggan
                    dengan berbagai toko dessert dalam satu platform.
                    Temukan rasa favoritmu dan ciptakan momen manis
                    bersama kami.
                </p>
            </div>

            <div class="footer-column">
                <h4>EXPLORE</h4>

                <div class="footer-links">
                    <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
                    <a href="{{ route('pelanggan.tentang') }}">Tentang Kami</a>
                    <a href="{{ route('pelanggan.daftar-toko') }}">Daftar Toko</a>
                    <a href="{{ route('pelanggan.galeri') }}">Galeri Dessert</a>

                    @auth
                        @if(auth()->user()->role === 'pelanggan')
                            <a href="{{ route('pelanggan.riwayat-pesanan') }}">
                                Riwayat Pesanan
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="footer-column">
                <h4>NEED HELP?</h4>

                <div class="footer-links">
                    <a href="{{ route('pelanggan.kontak') }}">Hubungi Kami</a>
                    <a href="{{ route('pelanggan.cek-status') }}">Cek Status Pesanan</a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© 2026 DessertBloom. All rights reserved.</p>
            <p>Made with <span>♥</span> for every sweet moment.</p>
        </div>

    </footer>

</body>
</html>