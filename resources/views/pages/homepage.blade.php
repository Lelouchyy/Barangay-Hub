@extends('layouts.homelayout')

@section('content')
    <style>
        /* Hero Section Styles */
        .hero {
            position: relative;
            background:
                linear-gradient(135deg, rgba(79, 70, 229, 0.8) 0%, rgba(59, 130, 246, 0.8) 30%, rgba(6, 182, 212, 0.8) 60%, rgba(16, 185, 129, 0.8) 100%),
                url('{{ asset('images/phflag.jpg') }}') center/cover no-repeat;
            overflow: hidden;
            min-height: 80vh;
            display: flex;
            align-items: center;
            animation: gradientShift 8s ease-in-out infinite;
        }

        @keyframes gradientShift {

            0%,
            100% {
                background:
                    linear-gradient(135deg, rgba(79, 70, 229, 0.8) 0%, rgba(59, 130, 246, 0.8) 30%, rgba(6, 182, 212, 0.8) 60%, rgba(16, 185, 129, 0.8) 100%),
                    url('{{ asset('images/phflag.jpg') }}') center/cover no-repeat;
            }

            33% {
                background:
                    linear-gradient(135deg, rgba(59, 130, 246, 0.8) 0%, rgba(6, 182, 212, 0.8) 30%, rgba(16, 185, 129, 0.8) 60%, rgba(79, 70, 229, 0.8) 100%),
                    url('{{ asset('images/phflag.jpg') }}') center/cover no-repeat;
            }

            66% {
                background:
                    linear-gradient(135deg, rgba(6, 182, 212, 0.8) 0%, rgba(16, 185, 129, 0.8) 30%, rgba(79, 70, 229, 0.8) 60%, rgba(59, 130, 246, 0.8) 100%),
                    url('{{ asset('images/phflag.jpg') }}') center/cover no-repeat;
            }
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1.5" fill="rgba(255,255,255,0.08)"/><circle cx="50" cy="10" r="0.8" fill="rgba(255,255,255,0.12)"/><circle cx="10" cy="90" r="1.2" fill="rgba(255,255,255,0.06)"/><circle cx="90" cy="30" r="0.6" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
            animation: float 6s ease-in-out infinite;
        }

        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: floatingShapes 20s linear infinite;
        }

        .shape:nth-child(1) {
            width: 200px;
            height: 200px;
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 20%;
            right: -75px;
            animation-delay: -5s;
            animation-duration: 25s;
        }

        .shape:nth-child(3) {
            width: 300px;
            height: 300px;
            bottom: -150px;
            left: 25%;
            animation-delay: -10s;
            animation-duration: 30s;
        }

        .shape:nth-child(4) {
            width: 180px;
            height: 180px;
            bottom: 20%;
            right: 30%;
            animation-delay: -15s;
            animation-duration: 22s;
        }

        @keyframes floatingShapes {

            0%,
            100% {
                transform: translateY(0) rotate(0deg) scale(1);
            }

            25% {
                transform: translateY(-30px) rotate(90deg) scale(1.1);
            }

            50% {
                transform: translateY(-60px) rotate(180deg) scale(0.9);
            }

            75% {
                transform: translateY(-30px) rotate(270deg) scale(1.05);
            }
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            position: relative;
            z-index: 10;
            text-align: center;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: bold;
            color: white;
            margin-bottom: 2rem;
            line-height: 1.1;
            animation: fadeInUp 1.2s ease-out 0.3s both;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 3rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
            animation: fadeInUp 1.2s ease-out 0.6s both;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
            animation: fadeInUp 1.2s ease-out 0.9s both;
        }

        .hero-btn {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: white;
            padding: 1rem 2rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 0.75rem;
            font-size: 1.125rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .hero-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .hero-btn:hover::before {
            left: 100%;
        }

        .hero-btn:hover {
            transform: translateY(-3px) scale(1.05);
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .hero-btn svg {
            width: 1.25rem;
            height: 1.25rem;
            transition: transform 0.3s ease;
        }

        .hero-btn:hover svg {
            transform: scale(1.2) rotate(5deg);
        }

        /* Overview Section */
        .overview {
            padding: 4rem 0;
            background: white;
            position: relative;
        }

        .overview::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to bottom, rgba(16, 185, 129, 0.05), transparent);
        }

        .overview-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .overview-title {
            font-size: 2.5rem;
            font-weight: bold;
            text-align: center;
            color: #1a202c;
            margin-bottom: 4rem;
            position: relative;
            animation: fadeInUp 1s ease-out;
        }

        .overview-title::after {
            content: '';
            position: absolute;
            bottom: -1rem;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #10b981);
            border-radius: 2px;
            animation: expandWidth 1.5s ease-out 0.5s both;
        }

        @keyframes expandWidth {
            from {
                width: 0;
            }

            to {
                width: 100px;
            }
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05), 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            border: 1px solid #e5e7eb;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            animation: bounceIn 0.8s ease-out;
            min-height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .card:nth-child(4) {
            animation-delay: 0.4s;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.05), transparent);
            transition: left 0.6s ease;
        }

        .card:hover::before {
            left: 100%;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.1), 0 8px 16px rgba(0, 0, 0, 0.1);
            border-color: #3b82f6;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .card-icon {
            padding: 0.5rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .card:hover .card-icon {
            transform: rotate(10deg) scale(1.1);
        }

        .card-icon.blue {
            background: #dbeafe;
        }

        .card-icon.orange {
            background: #fed7aa;
        }

        .card-icon.green {
            background: #dcfce7;
        }

        .card-icon.purple {
            background: #e9d5ff;
        }

        .card-icon svg {
            width: 1.25rem;
            height: 1.25rem;
        }

        .card-icon.blue svg {
            color: #2563eb;
        }

        .card-icon.orange svg {
            color: #ea580c;
        }

        .card-icon.green svg {
            color: #16a34a;
        }

        .card-icon.purple svg {
            color: #9333ea;
        }

        .card-badge {
            background: #dcfce7;
            color: #166534;
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            animation: pulse 2s infinite;
        }

        .card-label {
            color: #64748b;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .card-value {
            font-size: 1.75rem;
            font-weight: bold;
            color: #1a202c;
            margin-bottom: 0.25rem;
            transition: color 0.3s ease;
        }

        .card:hover .card-value {
            color: #3b82f6;
        }

        .card-description {
            color: #64748b;
            font-size: 0.875rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.125rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .hero-btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }

            .overview-title {
                font-size: 2rem;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }
        }

        .budget-analysis-section {}

        .latest-updates-section {
            margin-top: -30px;
        }
    </style>

    <!-- Hero Section -->
    <section class="hero">
        <div class="floating-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>

        <div class="hero-container">
            <h1 class="hero-title">Building Our Community Together</h1>
            <p class="hero-subtitle">
                Track the progress of development projects and announcements in real-time and also request an barangay
                documents.
                Transparency and accountability for a better barangay.
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="hero-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    View Projects
                </a>
                <a href="#latest-update-section" class="hero-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        width="24" height="24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5L6 9H2v6h4l5 4V5zm10 6a4 4 0 00-4-4h-1v8h1a4 4 0 004-4z" />
                    </svg>
                    View Announcements
                </a>

            </div>
        </div>
    </section>


    {{-- transparency-in-action.blade.php --}}
    <div class="transparency-section">
        <div class="container">
            <div class="section-header">
                <h2>Transparency in Action</h2>
                <p class="section-description">
                    Access online documentand real-time information about barangay projects, and community developments.
                </p>
            </div>

            <div class="features-grid">
                {{-- Project Tracking --}}
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="10"></circle>
                            <circle cx="12" cy="12" r="6"></circle>
                            <circle cx="12" cy="12" r="2"></circle>
                        </svg>
                    </div>
                    <h3>Project Tracking</h3>
                    <p>Monitor progress of ongoing development projects in real-time.</p>
                </div>


                {{-- Community Updates --}}
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3>Community Updates</h3>
                    <p>Stay informed with regular announcements and project updates.</p>
                </div>

                {{-- Online Document Request --}}
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="12" y1="18" x2="12" y2="12"></line>
                            <line x1="9" y1="15" x2="15" y2="15"></line>
                        </svg>
                    </div>
                    <h3>Online Document Request</h3>
                    <p>Request barangay documents online and track your application status easily.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Dynamic Version with Laravel Data --}}
    {{-- 
@if (isset($features) && $features->count() > 0)
<div class="transparency-section">
    <div class="container">
        <div class="section-header">
            <h2>{{ $sectionTitle ?? 'Transparency in Action' }}</h2>
            <p class="section-description">
                {{ $sectionDescription ?? 'Access real-time information about barangay projects, budget allocation, and community developments.' }}
            </p>
        </div>

        <div class="features-grid">
            @foreach ($features as $feature)
            <div class="feature-card">
                <div class="feature-icon">
                    {!! $feature->icon_svg !!}
                </div>
                <h3>{{ $feature->title }}</h3>
                <p>{{ $feature->description }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
--}}

    <style>
        /* Transparency in Action Section Styles */
        .transparency-section {

            padding: 4rem 0;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .section-header h2 {
            font-size: 2.25rem;
            font-weight: 700;
            color: #111827;
            margin: 0 0 1rem 0;
            line-height: 1.2;
        }

        .section-description {
            font-size: 1.125rem;
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: start;
        }

        @media (min-width: 768px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 2.5rem;
            }
        }

        @media (min-width: 1024px) {
            .features-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 3rem;
            }
        }

        .feature-card {
            text-align: center;
            padding: 2rem 1rem;
            opacity: 0;
            transform: translateY(30px);
            animation: slideInUp 0.6s ease-out forwards;
            transition: transform 0.3s ease;
        }

        .feature-card:nth-child(1) {
            animation-delay: 0.2s;
        }

        .feature-card:nth-child(2) {
            animation-delay: 0.4s;
        }

        .feature-card:nth-child(3) {
            animation-delay: 0.6s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 4rem;
            height: 4rem;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem auto;
            transition: all 0.3s ease;
            animation: float 3s ease-in-out infinite;
        }

        .feature-icon:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 25px rgba(14, 165, 233, 0.3);
        }

        .feature-icon svg {
            width: 1.75rem;
            height: 1.75rem;
            color: white;
            stroke-width: 2;
        }

        .feature-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #111827;
            margin: 0 0 1rem 0;
            transition: color 0.3s ease;
        }

        .feature-card:hover h3 {
            color: #0ea5e9;
        }

        .feature-card p {
            font-size: 1rem;
            color: #6b7280;
            line-height: 1.6;
            margin: 0;
            max-width: 280px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Animation Keyframes */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .transparency-section {
                padding: 3rem 0;
            }

            .section-header {
                margin-bottom: 3rem;
            }

            .section-header h2 {
                font-size: 1.875rem;
            }

            .section-description {
                font-size: 1rem;
            }

            .feature-card {
                padding: 1.5rem 1rem;
            }

            .feature-icon {
                width: 3.5rem;
                height: 3.5rem;
                margin-bottom: 1rem;
            }

            .feature-icon svg {
                width: 1.5rem;
                height: 1.5rem;
            }

            .feature-card h3 {
                font-size: 1.125rem;
            }

            .feature-card p {
                font-size: 0.875rem;
            }
        }

        /* Additional hover effects */
        .feature-card {
            position: relative;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #0ea5e9, #0284c7);
            transition: width 0.3s ease;
        }

        .feature-card:hover::before {
            width: 60px;
        }

        /* Staggered float animation for icons */
        .feature-card:nth-child(1) .feature-icon {
            animation-delay: 0s;
        }

        .feature-card:nth-child(2) .feature-icon {
            animation-delay: 0.5s;
        }

        .feature-card:nth-child(3) .feature-icon {
            animation-delay: 1s;
        }


        .loading-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 140px;
        }

        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .error-card {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }
    </style>
    <!-- Replace the Development Overview Section with this Barangay Documents Section -->

    <style>
        /* Barangay Documents Section */
        .documents-section {
            padding: 4rem 0;
            background: white;
            position: relative;
        }

        .documents-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to bottom, rgba(16, 185, 129, 0.05), transparent);
        }

        .documents-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .documents-title {
            font-size: 2.5rem;
            font-weight: bold;
            text-align: center;
            color: #1a202c;
            margin-bottom: 1rem;
            position: relative;
            animation: fadeInUp 1s ease-out;
        }

        .documents-subtitle {
            text-align: center;
            color: #6b7280;
            font-size: 1.125rem;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .documents-title::after {
            content: '';
            position: absolute;
            bottom: -1rem;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #10b981);
            border-radius: 2px;
            animation: expandWidth 1.5s ease-out 0.5s both;
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .document-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07), 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            border: 1px solid #e5e7eb;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            animation: bounceIn 0.8s ease-out;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .document-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .document-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .document-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .document-card:nth-child(4) {
            animation-delay: 0.4s;
        }

        .document-card:nth-child(5) {
            animation-delay: 0.5s;
        }

        .document-card:nth-child(6) {
            animation-delay: 0.6s;
        }

        .document-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.05), transparent);
            transition: left 0.6s ease;
        }

        .document-card:hover::before {
            left: 100%;
        }

        .document-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.15), 0 8px 16px rgba(0, 0, 0, 0.1);
            border-color: #3b82f6;
        }

        .document-icon {
            width: 4rem;
            height: 4rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            font-size: 2rem;
        }

        .document-card:hover .document-icon {
            transform: rotate(10deg) scale(1.1);
        }

        .document-icon.blue {
            background: #dbeafe;
        }

        .document-icon.green {
            background: #dcfce7;
        }

        .document-icon.purple {
            background: #e9d5ff;
        }

        .document-icon.orange {
            background: #fed7aa;
        }

        .document-icon.red {
            background: #fee2e2;
        }

        .document-icon.yellow {
            background: #fef3c7;
        }

        .document-name {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }

        .document-card:hover .document-name {
            color: #3b82f6;
        }

        .document-description {
            color: #6b7280;
            font-size: 0.875rem;
            line-height: 1.5;
            margin-bottom: 1rem;
        }

        .document-requirements {
            background: #f9fafb;
            border-radius: 0.5rem;
            padding: 0.75rem;
            margin-top: auto;
            width: 100%;
        }

        .requirements-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            letter-spacing: 0.05em;
        }

        .requirements-list {
            font-size: 0.75rem;
            color: #9ca3af;
            line-height: 1.4;
        }

        .request-now-section {
            text-align: center;
            padding: 3rem 0 1rem;
            animation: fadeInUp 1s ease-out 0.8s both;
        }

        .request-now-btn {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 1rem 3rem;
            border: none;
            border-radius: 0.75rem;
            font-size: 1.125rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
            position: relative;
            overflow: hidden;
        }

        .request-now-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .request-now-btn:hover::before {
            left: 100%;
        }

        .request-now-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
        }

        .request-now-btn svg {
            width: 1.25rem;
            height: 1.25rem;
            transition: transform 0.3s ease;
        }

        .request-now-btn:hover svg {
            transform: translateX(5px);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3) translateY(50px);
            }

            50% {
                opacity: 1;
                transform: scale(1.05);
            }

            70% {
                transform: scale(0.9);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes expandWidth {
            from {
                width: 0;
            }

            to {
                width: 100px;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .documents-title {
                font-size: 2rem;
            }

            .documents-subtitle {
                font-size: 1rem;
            }

            .documents-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .request-now-btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }
    </style>

    <!-- Barangay Documents Section -->
    <section class="documents-section">
        <div class="documents-container">
            <h2 class="documents-title">Barangay Documents</h2>
            <p class="documents-subtitle">
                Request official barangay documents online. Fast, convenient, and secure.
            </p>

            <div class="documents-grid">
                <!-- Barangay Clearance -->
                <div class="document-card">
                    <div class="document-icon blue">📄</div>
                    <h3 class="document-name">Barangay Clearance</h3>
                    <p class="document-description">
                        Certificate of residency and good moral character within the barangay.
                    </p>
                    <div class="document-requirements">
                        <div class="requirements-title">Requirements</div>
                        <div class="requirements-list">Valid ID, Proof of Residency</div>
                    </div>
                </div>

                <!-- Certificate of Indigency -->
                <div class="document-card">
                    <div class="document-icon green">📋</div>
                    <h3 class="document-name">Certificate of Indigency</h3>
                    <p class="document-description">
                        Certifies financial status for assistance programs and benefits.
                    </p>
                    <div class="document-requirements">
                        <div class="requirements-title">Requirements</div>
                        <div class="requirements-list">Valid ID, Income Statement</div>
                    </div>
                </div>

                <!-- Certificate of Residency -->
                <div class="document-card">
                    <div class="document-icon purple">🏠</div>
                    <h3 class="document-name">Certificate of Residency</h3>
                    <p class="document-description">
                        Official proof of residence within the barangay jurisdiction.
                    </p>
                    <div class="document-requirements">
                        <div class="requirements-title">Requirements</div>
                        <div class="requirements-list">Valid ID, Utility Bill</div>
                    </div>
                </div>

                <!-- Business Permit -->
                <div class="document-card">
                    <div class="document-icon orange">💼</div>
                    <h3 class="document-name">Business Permit</h3>
                    <p class="document-description">
                        Clearance required for business operations in the barangay.
                    </p>
                    <div class="document-requirements">
                        <div class="requirements-title">Requirements</div>
                        <div class="requirements-list">Business Registration, Valid ID</div>
                    </div>
                </div>

                <!-- Building Permit -->
                <div class="document-card">
                    <div class="document-icon red">🏗️</div>
                    <h3 class="document-name">Building Permit</h3>
                    <p class="document-description">
                        Authorization for construction or renovation projects.
                    </p>
                    <div class="document-requirements">
                        <div class="requirements-title">Requirements</div>
                        <div class="requirements-list">Building Plans, Property Title</div>
                    </div>
                </div>


            </div>

            <!-- Request Now Button -->
            <div class="request-now-section">
                <button class="request-now-btn" onclick="openLoginModal()">
                    <span>Request Now</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <script>
        // Function to open login modal
        function openLoginModal() {
            // Check if there's a login modal/button on the page
            const loginBtn = document.getElementById('loginBtn') || document.querySelector('[data-login-trigger]');

            if (loginBtn) {
                // If login button exists, click it to open the modal
                loginBtn.click();
            } else {
                // If no login modal, show SweetAlert
                Swal.fire({
                    title: 'Login Required',
                    html: `
                <div style="text-align: center; padding: 1rem;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🔐</div>
                    <p style="color: #6b7280; margin-bottom: 1.5rem;">
                        Please login to request barangay documents.
                    </p>
                </div>
            `,
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Login Now',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to login page or open login modal
                        // Option 1: If you have a login route
                        window.location.href = '/login';

                        // Option 2: If you have a login modal trigger
                        // const loginModal = document.getElementById('loginModal');
                        // if (loginModal) loginModal.classList.add('active');
                    }
                });
            }
        }
    </script>



    <section class="latest-update-section " id="latest-update-section">
        @include('partials.latest-update')
    </section>

    <section id="projects" class="development-projects-section">
        @include('partials.development-projects')
    </section>


    <script>
        // Firebase Config

        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-PH', {
                style: 'currency',
                currency: 'PHP',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(amount);
        }

        function formatNumber(num) {
            return new Intl.NumberFormat('en-US').format(num);
        }


        function calculateStats(projects, annualBudget) {
            const projectsArray = Object.values(projects);

            const totalProjects = projectsArray.length;
            let ongoingProjects = 0;
            let completedProjects = 0;
            let totalBudgetAllocated = 0;
            let totalMoneySpent = 0;

            projectsArray.forEach(project => {
                // Count ongoing projects
                if (['in_progress', 'ongoing'].includes(project.status)) {
                    ongoingProjects++;
                }

                // Count completed projects
                if (project.status === 'completed') {
                    completedProjects++;
                }

                // Sum budgets and spending
                totalBudgetAllocated += project.budget_allocated || 0;
                totalMoneySpent += project.money_spent || 0;
            });

            const totalAnnualBudget = annualBudget.total_budget || 0;
            const budgetUtilizationPercentage = totalAnnualBudget > 0 ?
                ((totalMoneySpent / totalAnnualBudget) * 100).toFixed(1) :
                0;

            // Calculate growth (you can enhance this logic)
            const projectsGrowth = calculateGrowth(totalProjects);

            return {
                totalProjects,
                ongoingProjects,
                completedProjects,
                totalAnnualBudget,
                totalMoneySpent,
                budgetUtilizationPercentage,
                projectsGrowth
            };
        }

        function calculateGrowth(currentProjects) {
            // Simple growth calculation - you can enhance this
            // For now, returning a random growth between 5-15%
            return Math.floor(Math.random() * 10) + 5;
        }

        function updateOverviewCards(stats) {
            const cardsContainer = document.getElementById('overview-cards');

            cardsContainer.innerHTML = `
        <!-- Total Projects Card -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <div class="card-badge">+${stats.projectsGrowth}% from last year</div>
            </div>
            <div class="card-label">Total Projects</div>
            <div class="card-value">${formatNumber(stats.totalProjects)}</div>
            <div class="card-description">Active and completed</div>
        </div>

        <!-- Ongoing Projects Card -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon orange">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
            <div class="card-label">Ongoing Projects</div>
            <div class="card-value">${formatNumber(stats.ongoingProjects)}</div>
            <div class="card-description">Currently in progress</div>
        </div>

        <!-- Total Budget Card -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
            </div>
            <div class="card-label">Total Budget</div>
            <div class="card-value">${formatCurrency(stats.totalAnnualBudget)}</div>
            <div class="card-description">Allocated for ${new Date().getFullYear()}</div>
        </div>

        <!-- Budget Utilized Card -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon purple">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
            <div class="card-label">Budget Utilized</div>
            <div class="card-value">${stats.budgetUtilizationPercentage}%</div>
            <div class="card-description">${formatCurrency(stats.totalMoneySpent)} spent</div>
        </div>
    `;
        }

        function showErrorCards() {
            const cardsContainer = document.getElementById('overview-cards');

            cardsContainer.innerHTML = `
        <div class="card error-card">
            <div class="card-label">Error</div>
            <div class="card-value">--</div>
            <div class="card-description">Failed to load data</div>
        </div>
        <div class="card error-card">
            <div class="card-label">Error</div>
            <div class="card-value">--</div>
            <div class="card-description">Failed to load data</div>
        </div>
        <div class="card error-card">
            <div class="card-label">Error</div>
            <div class="card-value">--</div>
            <div class="card-description">Failed to load data</div>
        </div>
        <div class="card error-card">
            <div class="card-label">Error</div>
            <div class="card-value">--</div>
            <div class="card-description">Failed to load data</div>
        </div>
    `;
        }



        // Optional: Add refresh button functionality
        function refreshOverviewData() {
            // Show loading state
            const cardsContainer = document.getElementById('overview-cards');
            cardsContainer.innerHTML = `
        <div class="card loading-card">
            <div class="loading-spinner"></div>
            <div class="card-label">Refreshing...</div>
        </div>
        <div class="card loading-card">
            <div class="loading-spinner"></div>
            <div class="card-label">Refreshing...</div>
        </div>
        <div class="card loading-card">
            <div class="loading-spinner"></div>
            <div class="card-label">Refreshing...</div>
        </div>
        <div class="card loading-card">
            <div class="loading-spinner"></div>
            <div class="card-label">Refreshing...</div>
        </div>
    `;

            // Reload data

        }
    </script>
@endsection
