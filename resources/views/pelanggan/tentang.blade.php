
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7f8">
    <title>Tentang Kami | DessertBloom</title>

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
            gap: 27px;
        }

        .nav-links a {
            position: relative;
            font-size: 12px;
            font-weight: 700;
            color: #67515a;
            transition: .3s;
        }

        .nav-links a:not(.nav-button)::after {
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
            padding: 13px 21px;
            border-radius: 30px;
            box-shadow: 0 7px 18px rgba(223, 103, 147, .25);
            transition: .3s;
        }

        .nav-button:hover {
            background: var(--pink-dark);
            transform: translateY(-3px);
        }

        /* HERO */

        .hero {
            position: relative;
            min-height: 620px;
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
            font-size: clamp(46px, 5.5vw, 70px);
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
            height: 440px;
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

        /* BENEFITS */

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

        /* STORY */

        .story-section {
            background: white;
        }

        .story-grid {
            display: grid;
            grid-template-columns: .95fr 1.05fr;
            align-items: center;
            gap: 75px;
        }

        .story-visual {
            position: relative;
        }

        .story-image-frame {
            padding: 10px;
            border-radius: 25px;
            background: white;
            box-shadow: var(--shadow);
            transform: rotate(-2deg);
        }

        .story-image-frame img {
            width: 100%;
            height: 440px;
            object-fit: cover;
            border-radius: 19px;
        }

        .story-floating-image {
            position: absolute;
            width: 170px;
            height: 170px;
            right: -30px;
            bottom: -30px;
            padding: 7px;
            border-radius: 22px;
            background: white;
            box-shadow: var(--shadow);
            transform: rotate(5deg);
        }

        .story-floating-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 16px;
        }

        .story-sticker {
            position: absolute;
            top: 30px;
            left: -20px;
            padding: 13px 18px;
            border-radius: 30px;
            background: var(--pink);
            color: white;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            box-shadow: 0 8px 20px rgba(223,103,147,.25);
        }

        .story-content .eyebrow {
            margin-bottom: 17px;
        }

        .story-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 46px);
            line-height: 1.2;
            margin-bottom: 22px;
        }

        .story-content h2 em {
            color: var(--pink);
        }

        .story-content p {
            color: var(--muted);
            font-size: 13px;
            line-height: 2;
            margin-bottom: 17px;
        }

        .story-quote {
            display: flex;
            gap: 13px;
            align-items: flex-start;
            margin-top: 27px;
            padding: 20px;
            border-radius: 17px;
            background: var(--pink-pale);
            border: 1px solid #f5dce6;
        }

        .quote-icon {
            color: var(--pink);
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            line-height: 1;
        }

        .story-quote p {
            margin: 0;
            color: var(--brown);
            font-family: 'Playfair Display', serif;
            font-size: 15px;
            font-style: italic;
            line-height: 1.7;
        }

        /* PURPOSE */

        .purpose-section {
            position: relative;
            overflow: hidden;
            padding: 85px 8%;
            text-align: center;
            background:
                radial-gradient(circle at 5% 20%, #fbd9e6 0, transparent 28%),
                linear-gradient(125deg, #fff2f6, #fffaf5);
        }

        .purpose-section::before {
            content: "♡";
            position: absolute;
            top: -60px;
            left: 5%;
            color: rgba(223,103,147,.08);
            font-size: 180px;
        }

        .purpose-section::after {
            content: "✿";
            position: absolute;
            bottom: -75px;
            right: 5%;
            color: rgba(223,103,147,.08);
            font-size: 190px;
        }

        .purpose-content {
            position: relative;
            z-index: 1;
            max-width: 780px;
            margin: auto;
        }

        .purpose-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 47px);
            line-height: 1.25;
            margin-bottom: 20px;
        }

        .purpose-content h2 em {
            color: var(--pink);
        }

        .purpose-content p {
            color: var(--muted);
            font-size: 13px;
            line-height: 2;
        }

        /* VALUES */

        .values-section {
            background: var(--cream);
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .value-card {
            position: relative;
            overflow: hidden;
            padding: 32px 27px;
            border: 1px solid rgba(239, 220, 228, .8);
            border-radius: 22px;
            background: white;
            box-shadow: var(--shadow);
            transition: .35s;
        }

        .value-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 23px 45px rgba(92, 48, 66, .14);
        }

        .value-card::after {
            content: "♡";
            position: absolute;
            top: -28px;
            right: 8px;
            color: rgba(223,103,147,.08);
            font-size: 105px;
        }

        .value-icon {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            width: 57px;
            height: 57px;
            margin-bottom: 22px;
            border-radius: 17px;
            background: var(--pink-light);
            font-size: 26px;
        }

        .value-card h3 {
            position: relative;
            z-index: 1;
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin-bottom: 11px;
        }

        .value-card p {
            position: relative;
            z-index: 1;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        /* HOW IT WORKS */

        .steps-section {
            background: white;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step-card {
            position: relative;
            padding: 30px 25px;
            border: 1px solid #f2e1e8;
            border-radius: 22px;
            background: var(--pink-pale);
            text-align: center;
            transition: .3s;
        }

        .step-card:hover {
            transform: translateY(-7px);
            box-shadow: var(--shadow);
            background: white;
        }

        .step-number {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: var(--pink);
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            box-shadow: 0 7px 18px rgba(223,103,147,.25);
        }

        .step-icon {
            font-size: 29px;
            margin-bottom: 13px;
        }

        .step-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .step-card p {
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

        /* FOOTER - SAMA DENGAN BERANDA */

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
                gap: 17px;
            }

            .hero {
                padding-left: 6%;
                padding-right: 6%;
                gap: 35px;
            }

            .story-grid {
                gap: 45px;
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

            .nav-links a {
                font-size: 11px;
            }

            .hero,
            .story-grid {
                grid-template-columns: 1fr;
            }

            .hero {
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

            .story-visual {
                max-width: 530px;
                width: 100%;
                margin: auto;
            }

            .story-content {
                text-align: center;
            }

            .story-quote {
                text-align: left;
            }

            .values-grid,
            .steps-grid {
                grid-template-columns: repeat(2, 1fr);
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

            .nav-links a {
                font-size: 10px;
            }

            .nav-links .nav-button {
                padding: 10px 15px;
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

            .story-image-frame img {
                height: 320px;
            }

            .story-floating-image {
                width: 115px;
                height: 115px;
                right: -5px;
                bottom: -20px;
            }

            .story-sticker {
                left: -5px;
                font-size: 9px;
            }

            .values-grid,
            .steps-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .purpose-section {
                padding: 65px 7%;
            }

            .purpose-content h2 {
                font-size: 32px;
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

    <!-- TOP BAR -->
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
            <a href="{{ route('pelanggan.cek-status') }}" class="nav-button">
                Cek Pesanan ↗
            </a>
        </div>
    </nav>

    <!-- HERO -->
    <header class="hero">

        <div class="hero-content">

            <div class="hero-label">
                <span>✦</span> GET TO KNOW DESSERTBLOOM
            </div>

            <h1>
                More Than
                <em>Just Desserts.</em>
            </h1>

            <p class="hero-description">
                DessertBloom merupakan platform pemesanan dessert
                yang menghadirkan berbagai toko dessert dalam satu tempat.
                Kami ingin membantu pelanggan menemukan dan memesan
                dessert favorit dengan cara yang lebih mudah dan praktis.
            </p>

            <div class="hero-actions">
                <a href="{{ route('pelanggan.daftar-toko') }}" class="btn-primary">
                    Jelajahi Toko <span>→</span>
                </a>

                <a href="#cerita-kami" class="btn-secondary">
                    Cerita Kami ♡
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
                    Satu platform untuk berbagai pilihan dessert.
                </div>
            </div>

        </div>

        <div class="hero-visual">

            <div class="hero-photo-frame">
                <img
                    src="https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1000&q=85"
                    alt="Aneka dessert cantik DessertBloom">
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

    <!-- CERITA KAMI -->
    <section class="section story-section" id="cerita-kami">

        <div class="section-heading">
            <div class="eyebrow">OUR SWEET STORY</div>

            <h2>
                Cerita di Balik
                <em>DessertBloom.</em>
            </h2>

            <p>
                Sebuah platform yang hadir untuk membuat pengalaman
                menemukan dessert menjadi lebih mudah dan menyenangkan.
            </p>
        </div>

        <div class="story-grid">

            <div class="story-visual">

                <div class="story-image-frame">
                    <img
                        src="https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=1000&q=85"
                        alt="Aneka dessert manis">
                </div>

                <div class="story-floating-image">
                    <img
                        src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=500&q=85"
                        alt="Cake cokelat">
                </div>

                <div class="story-sticker">
                    OUR STORY ♡
                </div>

            </div>

            <div class="story-content">

                <div class="eyebrow">A LITTLE BEGINNING</div>

                <h2>
                    Satu Tempat untuk
                    <em>Banyak Rasa.</em>
                </h2>

                <p>
                    Kami memahami bahwa setiap toko dessert memiliki
                    keunikan dan produk andalannya masing-masing.
                    Ada toko yang terkenal dengan cake lembut,
                    brownies cokelat, pudding, hingga dessert box
                    yang menggugah selera.
                </p>

                <p>
                    Namun, menemukan berbagai pilihan dessert dari
                    toko yang berbeda terkadang membutuhkan waktu.
                    Karena itu, DessertBloom hadir sebagai platform
                    yang menghubungkan pelanggan dengan berbagai
                    toko dessert dalam satu tempat.
                </p>

                <p>
                    Melalui DessertBloom, pelanggan dapat menjelajahi
                    toko, melihat pilihan produk, melakukan pemesanan,
                    dan memeriksa status pesanan menggunakan kode pesanan.
                </p>

                <div class="story-quote">
                    <span class="quote-icon">“</span>
                    <p>
                        Kami percaya, hal sederhana seperti menikmati
                        dessert favorit bisa membuat sebuah momen
                        terasa jauh lebih istimewa.
                    </p>
                </div>

            </div>

        </div>

    </section>

    <!-- TUJUAN DESSERTBLOOM -->
    <section class="purpose-section">

        <div class="purpose-content">

            <div class="eyebrow">OUR PURPOSE</div>

            <h2>
                Membuat Setiap Momen
                Terasa <em>Lebih Manis.</em>
            </h2>

            <p>
                DessertBloom hadir untuk memberikan pengalaman
                pemesanan dessert yang lebih praktis sekaligus
                membantu berbagai toko dessert memperkenalkan
                produk mereka kepada lebih banyak pelanggan.
                Kami ingin menjadi penghubung yang memudahkan
                pelanggan menemukan pilihan manis sesuai selera.
            </p>

        </div>

    </section>

    <!-- KEUNGGULAN -->
    <section class="section values-section">

        <div class="section-heading">
            <div class="eyebrow">WHY DESSERTBLOOM?</div>

            <h2>
                Hal Manis yang Membuat Kami
                <em>Berbeda.</em>
            </h2>

            <p>
                Kami ingin menghadirkan pengalaman menemukan
                dan memesan dessert yang nyaman, mudah, dan menyenangkan.
            </p>
        </div>

        <div class="values-grid">

            <article class="value-card">
                <div class="value-icon">🍰</div>

                <h3>Banyak Pilihan</h3>

                <p>
                    Temukan berbagai jenis dessert seperti cake,
                    brownies, pudding, dessert box, dan camilan
                    manis lainnya dari beragam toko.
                </p>
            </article>

            <article class="value-card">
                <div class="value-icon">💗</div>

                <h3>Mudah dan Praktis</h3>

                <p>
                    Jelajahi toko, lihat produk, dan lakukan
                    pemesanan melalui alur yang sederhana
                    tanpa proses yang rumit.
                </p>
            </article>

            <article class="value-card">
                <div class="value-icon">📦</div>

                <h3>Pantau Pesanan</h3>

                <p>
                    Periksa perkembangan pesanan menggunakan
                    kode pesanan yang diperoleh setelah
                    melakukan pemesanan.
                </p>
            </article>

        </div>

    </section>

    <!-- CARA MENGGUNAKAN -->
    <section class="section steps-section">

        <div class="section-heading">
            <div class="eyebrow">SIMPLE & SWEET</div>

            <h2>
                Semudah Itu Menemukan
                <em>Favoritmu.</em>
            </h2>

            <p>
                DessertBloom dirancang agar pelanggan bisa
                menemukan dan memesan dessert melalui langkah
                yang sederhana.
            </p>
        </div>

        <div class="steps-grid">

            <article class="step-card">
                <div class="step-number">01</div>
                <div class="step-icon">🏡</div>
                <h3>Pilih Toko</h3>
                <p>
                    Jelajahi berbagai toko dessert dan temukan
                    toko yang memiliki pilihan sesuai seleramu.
                </p>
            </article>

            <article class="step-card">
                <div class="step-number">02</div>
                <div class="step-icon">🧁</div>
                <h3>Pilih Dessert</h3>
                <p>
                    Lihat berbagai produk, perhatikan detailnya,
                    lalu pilih dessert yang ingin kamu pesan.
                </p>
            </article>

            <article class="step-card">
                <div class="step-number">03</div>
                <div class="step-icon">💌</div>
                <h3>Pantau Pesanan</h3>
                <p>
                    Lakukan pemesanan dan gunakan kode pesanan
                    untuk memeriksa perkembangan pesananmu.
                </p>
            </article>

        </div>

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
