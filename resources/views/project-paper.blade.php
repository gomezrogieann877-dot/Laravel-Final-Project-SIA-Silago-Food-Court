@extends('layouts.app')

@section('title', 'Final Project Paper - Silago Food Court')

@section('content')
<style>
    /* Styling elements specific to the Project Paper Document view */
    .document-body {
        font-family: 'Times New Roman', Times, Baskerville, Georgia, serif;
        line-height: 1.5;
        font-size: 12pt;
        color: #000000;
    }

    .document-body h1, .document-body h2, .document-body h3, .document-body h4 {
        font-family: 'Times New Roman', Times, Baskerville, Georgia, serif;
        color: #000000;
        font-weight: bold;
    }

    /* Print Setup */
    @media print {
        header, .no-print, .sticky-controls, mobile-nav {
            display: none !important;
        }
        body {
            background: #ffffff !important;
            padding: 0 !important;
            margin: 0 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .page-container {
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            background: #ffffff !important;
            width: 100% !important;
            min-height: auto !important;
        }
        .A4-sheet {
            width: auto !important;
            min-height: auto !important;
            padding: 1in !important;
            margin: 0 !important;
            page-break-after: always;
            box-shadow: none !important;
            background: #ffffff !important;
            border: none !important;
        }
        @page {
            size: A4 portrait;
            margin: 1in;
        }
        .diagram-container {
            page-break-inside: avoid;
        }
    }

    /* Screen Styles simulating Google Doc / MS Word sheets */
    .screen-container {
        max-width: 210mm;
        margin: 0 auto;
    }
    .A4-sheet-screen {
        background: #ffffff;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        min-height: 297mm;
        width: 100%;
        padding: 1in;
        margin-bottom: 24px;
        position: relative;
    }

    /* SVG Diagram aesthetics */
    .diagram-svg {
        background-color: #fafbfc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        width: 100%;
        height: auto;
    }
    .diagram-text {
        font-family: system-ui, -apple-system, sans-serif;
        font-size: 11px;
        font-weight: 600;
        fill: #1e293b;
    }
    .diagram-title {
        font-family: system-ui, -apple-system, sans-serif;
        font-size: 13px;
        font-weight: 800;
        fill: #0f172a;
    }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 no-print">
    <!-- Back to Admin & Print Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white border border-slate-150 p-5 rounded-3xl shadow-sm mb-8">
        <div>
            <span class="text-xs font-black uppercase tracking-wider text-indigo-700 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-100 inline-block mb-1">Academic Submission</span>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">📄 Capstone Documentation Portal</h1>
            <p class="text-xs text-slate-400 font-bold mt-1">Generated dynamically from active database parameters. Safe to customize below and print directly to A4 PDF.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs uppercase tracking-wider px-5 py-3.5 rounded-2xl shadow transition flex items-center gap-1.5 active:translate-y-px">
                <ion-icon name="print-outline" class="text-base"></ion-icon>
                Print / Save A4 PDF
            </button>
            <a href="{{ route('admin.dashboard') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200/60 font-extrabold text-xs uppercase tracking-wider px-5 py-3.5 rounded-2xl transition flex items-center gap-1.5">
                <ion-icon name="arrow-back" class="text-base"></ion-icon>
                Exit Documentation
            </a>
        </div>
    </div>

    <!-- Parameter Configurator Form -->
    <div class="bg-slate-50 border border-slate-200/65 p-6 rounded-3xl mb-8">
        <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider mb-4 flex items-center gap-1.5 text-indigo-700">
            <ion-icon name="options-outline" class="text-base"></ion-icon>
            Dynamic Title Page & Document Configurator
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-[10px] font-black uppercase tracking-wider text-slate-450 mb-1.5">Project System Title</label>
                <input type="text" id="cfg-title" value="SILAGO FOOD COURT ORDERING AND MANAGEMENT SYSTEM" oninput="updatePaperMetadata()" class="w-full bg-white border border-slate-200 outline-none rounded-xl px-3 py-2 text-xs font-bold text-slate-900 focus:ring-1 focus:ring-indigo-600 transition shadow-sm">
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase tracking-wider text-slate-450 mb-1.5">Group Members Names</label>
                <input type="text" id="cfg-members" value="John Manuel Bonifacio, Nene Valenzuela, and Team" oninput="updatePaperMetadata()" class="w-full bg-white border border-slate-200 outline-none rounded-xl px-3 py-2 text-xs font-bold text-slate-900 focus:ring-1 focus:ring-indigo-600 transition shadow-sm">
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase tracking-wider text-slate-450 mb-1.5">Course / Subject Code</label>
                <input type="text" id="cfg-course" value="SFC12 - Capstone Software Engineering & Web Development" oninput="updatePaperMetadata()" class="w-full bg-white border border-slate-200 outline-none rounded-xl px-3 py-2 text-xs font-bold text-slate-900 focus:ring-1 focus:ring-indigo-600 transition shadow-sm">
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase tracking-wider text-slate-450 mb-1.5">Instructor's Title / Name</label>
                <input type="text" id="cfg-instructor" value="Engr. Rodolfo Valenzuela" oninput="updatePaperMetadata()" class="w-full bg-white border border-slate-200 outline-none rounded-xl px-3 py-2 text-xs font-bold text-slate-900 focus:ring-1 focus:ring-indigo-600 transition shadow-sm">
            </div>
        </div>
        <p class="text-[10px] text-slate-400 mt-3.5 font-semibold flex items-center gap-1">
            <ion-icon name="information-circle-outline"></ion-icon>
            Modifying fields above immediately rewrites the Times New Roman Cover Page below. This paper is formatted to exactly comply with font-size 12, spacing 1.5, and 1-inch margins when printed!
        </p>
    </div>
</div>

<!-- Main Sheet Container -->
<div class="document-body bg-slate-100 min-h-screen py-8 pb-16 no-print-bg">
    <div class="screen-container">
        
        <!-- SHEET 1: TITLE PAGE -->
        <div class="A4-sheet-screen A4-sheet" id="sheet-title-page">
            <div class="flex flex-col justify-between h-full text-center py-16" style="min-height: 250mm;">
                <!-- Institution Area -->
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest leading-normal">Republic of the Philippines</h3>
                    <h3 class="text-sm font-bold uppercase tracking-wide leading-normal">Silago Culinary Institute of Technology</h3>
                    <h4 class="text-xs font-medium uppercase tracking-wide text-slate-600">College of Computer Studies and Systems</h4>
                    <p class="text-xs mt-1 italic text-slate-500">Established Silago, Southern Leyte, 2026</p>
                </div>

                <!-- Main Project Title -->
                <div class="my-16">
                    <h1 class="text-3xl font-black tracking-tight leading-normal" id="out-title">SILAGO FOOD COURT ORDERING AND MANAGEMENT SYSTEM</h1>
                    <div class="w-24 h-0.5 bg-black mx-auto my-6"></div>
                    <p class="text-xs uppercase tracking-widest font-semibold italic text-slate-600">A Cloud-Native Multi-Merchant Stall Portal & Transaction Core</p>
                </div>

                <!-- Authors and Submission Metadata -->
                <div class="space-y-6">
                    <div>
                        <p class="text-xs uppercase font-extrabold text-slate-400 mb-1.5">Submitted in partial fulfillment of requirements for</p>
                        <h4 class="text-sm font-bold uppercase" id="out-course">SFC12 - Capstone Software Engineering & Web Development</h4>
                    </div>

                    <div class="pt-4">
                        <p class="text-xs uppercase font-extrabold text-slate-400 mb-1.5">Prepared and Engineered by:</p>
                        <h4 class="text-base font-extrabold" id="out-members">John Manuel Bonifacio, Nene Valenzuela, and Team</h4>
                    </div>

                    <div class="pt-4">
                        <p class="text-xs uppercase font-extrabold text-slate-400 mb-1.3">Instructed and Evaluated by:</p>
                        <h4 class="text-sm font-bold" id="out-instructor">Engr. Rodolfo Valenzuela</h4>
                    </div>
                </div>

                <!-- Date Submitted -->
                <div class="mt-12 text-sm font-bold border-t border-slate-100 pt-5">
                    Date of Submission: <span id="out-date">May 24, 2026</span>
                </div>
            </div>
        </div>

        <!-- SHEET 2: MAIN WORK START -->
        <div class="A4-sheet-screen A4-sheet">
            <!-- SECTION 2: INTRODUCTION -->
            <div class="mb-10 text-justify">
                <h2 class="text-lg font-bold border-b border-black pb-1.5 uppercase mb-4">2. Introduction</h2>
                
                <h3 class="text-sm font-extrabold mb-2">2.1 Background of the Study</h3>
                <p class="mb-4">
                    In traditional municipal centers, food courts represent a major nexus of daily commerce, bringing together diverse culinary vendors and local diners under a shared dining ceiling. The <strong>Silago Food Court</strong>, located in the prominent coastal municipality of Southern Leyte, serves hundreds of daily customers seeking rich local dishes. Traditionally, ordering from multiple culinary stations required customers to stand in several sequential lines, coordinate discrete physical receipts, and repeatedly wait long periods for food preparation. This disconnected process created severe bottlenecks during high-traffic intervals.
                </p>
                <p class="mb-4">
                    To eliminate these coordination overheads, the deployment of a robust multi-vendor system is required. The <strong>Silago Food Court Ordering and Management System</strong> is engineered as a cloud-native Laravel-based transaction platform. It links administrators, independent stall merchants, and system users into a unified online ordering registry to optimize throughput and overall dining convenience.
                </p>

                <h3 class="text-sm font-extrabold mb-2">2.2 Purpose of the System</h3>
                <p class="mb-4">
                    The fundamental purpose of this platform is to provide a comprehensive, secure, and user-friendly transaction engine. Customers use it to view local culinary menus from multiple merchants, build a persistent order cart, select table locations, and securely complete transactions. Independent stall merchants utilize the vendor module to track incoming queues, process order steps in real-time, and manage menu dishes. System administrators maintain global oversight of the business, assigning merchants to stations and authorizing table lists.
                </p>

                <h3 class="text-sm font-extrabold mb-2">2.3 Importance of the Project</h3>
                <p class="mb-4">
                    Deploying the Silago Food Court system optimizes operations for both vendors and customers. For stall operators, automated queue registries eliminate manual pen-and-paper tracking, reducing payment errors and maximizing dish preparation speed. For customers, the platform provides direct transparency over pricing, preparation updates, and historical orders. It serves as an exemplary cloud-framework model showing how modern web technologies can elevate municipal commerce.
                </p>

                <h3 class="text-sm font-extrabold mb-2">2.4 Problems the System Aims to Solve</h3>
                <ul class="list-disc pl-5 space-y-2 mb-4">
                    <li><strong>Queue Inefficiency:</strong> Reduces long waiting lines at individual stations by enabling diners to build unified carts on their mobile devices directly from their respective tables.</li>
                    <li><strong>Merchant Separation:</strong> Integrates independent vendor systems while keeping their accounts, financial tracking, and menu models separate within a shared database.</li>
                    <li><strong>Order Mismatch & Errors:</strong> Eliminates manual mistakes in order specifications and table assignments by utilizing database records with unique system identifiers, structured instructions, and auto-generated payment status trackers.</li>
                </ul>
            </div>

            <!-- SECTION 3: OBJECTIVES OF THE SYSTEM -->
            <div class="mb-10 text-justify">
                <h2 class="text-lg font-bold border-b border-black pb-1.5 uppercase mb-4">3. Objectives of the System</h2>
                
                <h3 class="text-sm font-extrabold mb-2">3.1 General Objective</h3>
                <p class="mb-4">
                    To design, implement, and validate a secure, responsive, full-stack Multi-Merchant food court ordering and management portal for the Silago Food Court that streamlines diner checkouts, simplifies vendor queue fulfillment, and automates administrative control.
                </p>

                <h3 class="text-sm font-extrabold mb-2">3.2 Specific Objectives</h3>
                <ol class="list-decimal pl-5 space-y-2 mb-4">
                    <li>Develop a secure role-based authentication model separating system administrators, merchant stall owners, and public system users.</li>
                    <li>Construct a unified checkout system integrating relational carts and active order status pipelines.</li>
                    <li>Build an intuitive administrative command dashboard supporting culinary stall creation, merchant assignments, user privilege audits, and dish category configurations.</li>
                    <li>Establish a live vendor fulfillment dashboard for assigned stall managers to track pending orders, update cooking phases, and flag dishes.</li>
                    <li>Validate operational safety via unit verification and relational database migration checks under peak request patterns.</li>
                </ol>
            </div>
        </div>

        <!-- SHEET 3: SCOPE & SYSTEM DESCRIPTION -->
        <div class="A4-sheet-screen A4-sheet">
            <!-- SECTION 4: SCOPE AND LIMITATIONS -->
            <div class="mb-10 text-justify">
                <h2 class="text-lg font-bold border-b border-black pb-1.5 uppercase mb-4">4. Scope and Limitations</h2>
                
                <h3 class="text-sm font-extrabold mb-2">4.1 Scope of the System</h3>
                <p class="mb-4">
                    The platform encompasses three core application modules, each designed with specific role access limits:
                </p>
                <div class="pl-4 border-l-2 border-slate-300 space-y-3 mb-4">
                    <p><strong>1. Diners & Customers System:</strong> Browsing available stalls and categories, adding customizable dishes to a shopping cart, specifying table numbers, selecting take-out or dine-in, and monitoring prep progress in real-time.</p>
                    <p><strong>2. Vendor & Merchant Console:</strong> Accessing stall statistics, managing specific system menu coordinates, accepting orders, updating preparation states (Pending, Preparing, Ready, Completed), and updating dish availability.</p>
                    <p><strong>3. Central Administration Room:</strong> Managing users, assigning merchant logs to stalls, updating dish categories, managing global stall registrations, and viewing sales/order counts.</p>
                </div>

                <h3 class="text-sm font-extrabold mb-2">4.2 Limitations and Exclusions</h3>
                <p class="mb-4">
                    While the platform provides full-featured web-based coordinates, several exclusions are noted to establish clear system boundaries:
                </p>
                <ul class="list-disc pl-5 space-y-2 mb-4">
                    <li><strong>Immediate Payment Integrations:</strong> The system logs payment methods (Cash, E-Wallet, Card) but expects manual validation at the stall counter rather than connecting to third-party bank gateways.</li>
                    <li><strong>Delivery Fleet Management:</strong> The system model is strictly limited to dine-in, pickup, or counter takeout. It doesn't track external GPS routes.</li>
                    <li><strong>Automated SMS Gateways:</strong> Real-time status shifts are updated via web-based visual components, not cellular GSM channels.</li>
                </ul>
            </div>

            <!-- SECTION 5: SYSTEM DESCRIPTION -->
            <div class="mb-10 text-justify">
                <h2 class="text-lg font-bold border-b border-black pb-1.5 uppercase mb-4">5. System Description</h2>
                
                <p class="mb-4">
                    The <strong>Silago Food Court Ordering and Management System</strong> is designed around a clean, modular Model-View-Controller (MVC) architecture using Blade views and styled with Tailwind CSS. Security roles ensure a logical separation of functions, ensuring that each user has access only to their permitted features:
                </p>

                <h3 class="text-sm font-extrabold mb-2">5.1 Core Modules & Functionality</h3>
                <ul class="list-disc pl-5 space-y-2 mb-4">
                    <li><strong>User & Security Manager:</strong> Provides reliable login, user registration, default role assignment, and access gate checks before loading pages.</li>
                    <li><strong>Stall Allocation Engine:</strong> Enables admins to register new food stalls, set cover taglines, track current operational states, and assign dedicated stall merchants.</li>
                    <li><strong>Comprehensive Cart System:</strong> Standardizes transactional items using robust relationship models (`Cart` -> `CartItems` -> `MenuItem`).</li>
                    <li><strong>Sequential Order Pipeline:</strong> Translates cart items into persistent transaction states (`pending` -> `preparing` -> `ready` -> `completed`). It provides structured progress tracking for both diners and vendors.</li>
                </ul>
            </div>
        </div>

        <!-- SHEET 4: TECHNOLOGIES & SYSTEM DESIGN -->
        <div class="A4-sheet-screen A4-sheet">
            <!-- SECTION 6: TECHNOLOGIES USED -->
            <div class="mb-10 text-justify">
                <h2 class="text-lg font-bold border-b border-black pb-1.5 uppercase mb-4">6. Technologies Used</h2>
                
                <p class="mb-4">
                    Selecting robust development tools was critical to achieving standard design speeds and ensuring operational reliability. The finalized development stack includes:
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="border border-slate-205 p-3 rounded-2xl bg-slate-50">
                        <strong class="text-xs font-black uppercase text-indigo-700 block mb-1">Core PHP Framework</strong>
                        <p class="text-xs text-slate-600 leading-normal">
                            <strong>Laravel 12.0:</strong> Implements robust routing patterns, convenient Eloquent associations, and convenient controller structures out-of-the-box.
                        </p>
                    </div>
                    <div class="border border-slate-205 p-3 rounded-2xl bg-slate-50">
                        <strong class="text-xs font-black uppercase text-indigo-700 block mb-1">Database Engine</strong>
                        <p class="text-xs text-slate-600 leading-normal">
                            <strong>MySQL:</strong> Stores relational tables, foreign key constraints, and indices to handle structured datasets reliably.
                        </p>
                    </div>
                    <div class="border border-slate-205 p-3 rounded-2xl bg-slate-50">
                        <strong class="text-xs font-black uppercase text-indigo-700 block mb-1">User Presentation Layer</strong>
                        <p class="text-xs text-slate-600 leading-normal">
                            <strong>Tailwind CSS 4.0:</strong> Ensures high-fidelity, adaptive, and fully responsive visual styling across mobile and desktop interfaces.
                        </p>
                    </div>
                    <div class="border border-slate-205 p-3 rounded-2xl bg-slate-50">
                        <strong class="text-xs font-black uppercase text-indigo-700 block mb-1">Interactive Asset Icons</strong>
                        <p class="text-xs text-slate-600 leading-normal">
                            <strong>Ionicons Module CDN:</strong> Loads responsive symbols and vector glyphs to improve visual navigation across modules.
                        </p>
                    </div>
                </div>
            </div>

            <!-- SECTION 7: SYSTEM DESIGN (DIAGRAMS) -->
            <div class="mb-10 text-justify diagram-container">
                <h2 class="text-lg font-bold border-b border-black pb-1.5 uppercase mb-4">7. System Design</h2>
                
                <h3 class="text-sm font-extrabold mb-3">7.1 Use Case Diagram</h3>
                <div class="mb-6 p-2 bg-white rounded-2xl border border-slate-200">
                    <svg viewBox="0 0 800 500" class="diagram-svg">
                        <!-- SVG marker definition -->
                        <defs>
                            <marker id="arrow-uc" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
                                <path d="M 0 0 L 10 5 L 0 10 z" fill="#64748b"/>
                            </marker>
                        </defs>

                        <!-- System Boundary Box -->
                        <rect x="180" y="90" width="440" height="390" rx="16" fill="#f8fafc" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4"/>
                        <text x="400" y="115" text-anchor="middle" class="diagram-title" font-size="11" font-weight="900" fill="#334155" letter-spacing="1">SILAGO SHARED FOOD COURT PLATFORM</text>

                        <!-- CUSTOMER ACTOR (Left) -->
                        <g transform="translate(60, 200)">
                            <circle cx="20" cy="20" r="15" fill="#fef3c7" stroke="#d97706" stroke-width="2.5"/>
                            <line x1="20" y1="35" x2="20" y2="75" stroke="#d97706" stroke-width="2.5"/>
                            <line x1="3" y1="52" x2="37" y2="52" stroke="#d97706" stroke-width="2.5"/>
                            <line x1="20" y1="75" x2="5" y2="105" stroke="#d97706" stroke-width="2.5"/>
                            <line x1="20" y1="75" x2="35" y2="105" stroke="#d97706" stroke-width="2.5"/>
                            <text x="20" y="125" text-anchor="middle" class="diagram-text" font-weight="black" fill="#78350f" font-size="10">Diner / Customer</text>
                        </g>

                        <!-- MERCHANT ACTOR (Right) -->
                        <g transform="translate(720, 200)">
                            <circle cx="20" cy="20" r="15" fill="#ecfdf5" stroke="#059669" stroke-width="2.5"/>
                            <line x1="20" y1="35" x2="20" y2="75" stroke="#059669" stroke-width="2.5"/>
                            <line x1="3" y1="52" x2="37" y2="52" stroke="#059669" stroke-width="2.5"/>
                            <line x1="20" y1="75" x2="5" y2="105" stroke="#059669" stroke-width="2.5"/>
                            <line x1="20" y1="75" x2="35" y2="105" stroke="#059669" stroke-width="2.5"/>
                            <text x="20" y="125" text-anchor="middle" class="diagram-text" font-weight="black" fill="#064e3b" font-size="10">Stall Operator</text>
                        </g>

                        <!-- SYSTEM ADMIN ACTOR (Top Center) -->
                        <g transform="translate(400, 10)">
                            <circle cx="20" cy="18" r="12" fill="#e0e7ff" stroke="#4f46e5" stroke-width="2.5"/>
                            <line x1="20" y1="30" x2="20" y2="55" stroke="#4f46e5" stroke-width="2.5"/>
                            <line x1="5" y1="42" x2="35" y2="42" stroke="#4f46e5" stroke-width="2.5"/>
                            <line x1="20" y1="55" x2="8" y2="80" stroke="#4f46e5" stroke-width="2.5"/>
                            <line x1="20" y1="55" x2="32" y2="80" stroke="#4f46e5" stroke-width="2.5"/>
                            <text x="20" y="98" text-anchor="middle" class="diagram-text" font-weight="black" fill="#1e1b4b" font-size="10">System Admin</text>
                        </g>

                        <!-- DINER USE CASES (Left Column inside boundary) -->
                        <g transform="translate(195, 130)">
                            <ellipse cx="85" cy="18" rx="80" ry="16" fill="#fff" stroke="#f59e0b" stroke-width="1.5"/>
                            <text x="85" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Browse Stalls & Recipes</text>
                            <line x1="-115" y1="120" x2="5" y2="18" stroke="#cbd5e1" stroke-width="1"/>
                        </g>
                        <g transform="translate(195, 180)">
                            <ellipse cx="85" cy="18" rx="80" ry="16" fill="#fff" stroke="#f59e0b" stroke-width="1.5"/>
                            <text x="85" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Filter Menu by Categories</text>
                            <line x1="-115" y1="70" x2="5" y2="18" stroke="#cbd5e1" stroke-width="1"/>
                        </g>
                        <g transform="translate(195, 230)">
                            <ellipse cx="85" cy="18" rx="80" ry="16" fill="#fff" stroke="#f59e0b" stroke-width="1.5"/>
                            <text x="85" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Define Cart Special Notes</text>
                            <line x1="-115" y1="20" x2="5" y2="18" stroke="#cbd5e1" stroke-width="1"/>
                        </g>
                        <g transform="translate(195, 280)">
                            <ellipse cx="85" cy="18" rx="80" ry="16" fill="#fff" stroke="#f59e0b" stroke-width="1.5"/>
                            <text x="85" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Unified Checkout Basket</text>
                            <line x1="-115" y1="-30" x2="5" y2="18" stroke="#cbd5e1" stroke-width="1"/>
                        </g>
                        <g transform="translate(195, 330)">
                            <ellipse cx="85" cy="18" rx="80" ry="16" fill="#fff" stroke="#f59e0b" stroke-width="1.5"/>
                            <text x="85" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Track Order Status Pipeline</text>
                            <line x1="-115" y1="-80" x2="5" y2="18" stroke="#cbd5e1" stroke-width="1"/>
                        </g>

                        <!-- MERCHANT USE CASES (Right Column inside boundary) -->
                        <g transform="translate(425, 130)">
                            <ellipse cx="85" cy="18" rx="80" ry="16" fill="#fff" stroke="#10b981" stroke-width="1.5"/>
                            <text x="85" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Manage Stall Info & Status</text>
                            <line x1="295" y1="120" x2="165" y2="18" stroke="#cbd5e1" stroke-width="1"/>
                        </g>
                        <g transform="translate(425, 180)">
                            <ellipse cx="85" cy="18" rx="80" ry="16" fill="#fff" stroke="#10b981" stroke-width="1.5"/>
                            <text x="85" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Dish & Recipe Listings CRUD</text>
                            <line x1="295" y1="70" x2="165" y2="18" stroke="#cbd5e1" stroke-width="1"/>
                        </g>
                        <g transform="translate(425, 230)">
                            <ellipse cx="85" cy="18" rx="80" ry="16" fill="#fff" stroke="#10b981" stroke-width="1.5"/>
                            <text x="85" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Configure Dish Categories</text>
                            <line x1="295" y1="20" x2="165" y2="18" stroke="#cbd5e1" stroke-width="1"/>
                        </g>
                        <g transform="translate(425, 280)">
                            <ellipse cx="85" cy="18" rx="80" ry="16" fill="#fff" stroke="#10b981" stroke-width="1.5"/>
                            <text x="85" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Manage Culinary Categories</text>
                            <line x1="295" y1="-30" x2="165" y2="18" stroke="#cbd5e1" stroke-width="1"/>
                        </g>
                        <g transform="translate(425, 330)">
                            <ellipse cx="85" cy="18" rx="80" ry="16" fill="#fff" stroke="#10b981" stroke-width="1.5"/>
                            <text x="85" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Fulfill Active Orders Ticket</text>
                            <line x1="295" y1="-80" x2="165" y2="18" stroke="#cbd5e1" stroke-width="1"/>
                        </g>

                        <!-- ADMIN USE CASES (Bottom row inside boundary) -->
                        <g transform="translate(310, 390)">
                            <ellipse cx="90" cy="18" rx="85" ry="16" fill="#fff" stroke="#6366f1" stroke-width="1.5"/>
                            <text x="90" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Manage Culinary Stalls & Owners</text>
                            <line x1="110" y1="-280" x2="90" y2="3" stroke="#cbd5e1" stroke-width="1"/>
                        </g>
                        <g transform="translate(310, 435)">
                            <ellipse cx="90" cy="18" rx="85" ry="16" fill="#fff" stroke="#6366f1" stroke-width="1.5"/>
                            <text x="90" y="21" text-anchor="middle" class="diagram-text" font-size="8.5" font-weight="black" fill="#1e293b">Audit Users, Roles & Privilege</text>
                            <line x1="110" y1="-325" x2="90" y2="3" stroke="#cbd5e1" stroke-width="1"/>
                        </g>
                    </svg>
                </div>
            </div>
        </div>

        <!-- SHEET 5: DIAGRAM CONTINUATIONS (ERD & ARCHITECTURE) -->
        <div class="A4-sheet-screen A4-sheet">
            <div class="mb-10 text-justify diagram-container">
                <h3 class="text-sm font-extrabold mb-3">7.2 System Integration Flowchart (Diner to Merchant Lifecycle)</h3>
                <div class="mb-6 p-2 bg-white rounded-2xl border border-slate-200">
                    <svg viewBox="0 0 760 480" class="diagram-svg">
                        <!-- Markers -->
                        <defs>
                            <marker id="arrow" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                                <path d="M 0 1.5 L 8 5 L 0 8.5 z" fill="#475569"/>
                            </marker>
                        </defs>

                        <!-- Zone Labels -->
                        <rect x="20" y="30" width="720" height="135" rx="12" fill="#fffbeb" stroke="#fef3c7" stroke-width="1.5"/>
                        <text x="35" y="52" class="diagram-title" font-size="10" font-weight="900" fill="#b45309">STAGE A: DINER INTERACTION & BASKET SELECTION</text>

                        <rect x="20" y="175" width="720" height="120" rx="12" fill="#f0fdf4" stroke="#d1fae5" stroke-width="1.5"/>
                        <text x="35" y="195" class="diagram-title" font-size="10" font-weight="900" fill="#047857">STAGE B: RELATIONAL TRANSACTION & BOARD INTEGRATION</text>

                        <rect x="20" y="305" width="720" height="145" rx="12" fill="#f0f9ff" stroke="#e0f2fe" stroke-width="1.5"/>
                        <text x="35" y="325" class="diagram-title" font-size="10" font-weight="900" fill="#0369a1">STAGE C: MERCHANT COOKING LIFECYCLE & RESOLUTION</text>

                        <!-- Flow Elements -->
                        <!-- Node 1 -->
                        <g transform="translate(40, 75)">
                            <rect x="0" y="0" width="130" height="50" rx="8" fill="#fff" stroke="#f59e0b" stroke-width="2"/>
                            <text x="65" y="20" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">1. Choose Table &</text>
                            <text x="65" y="33" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">Browse Specialties</text>
                        </g>
                        <line x1="170" y1="100" x2="210" y2="100" stroke="#475569" stroke-width="1.5" marker-end="url(#arrow)"/>

                        <!-- Node 2 -->
                        <g transform="translate(210, 75)">
                            <rect x="0" y="0" width="130" height="50" rx="8" fill="#fff" stroke="#f59e0b" stroke-width="2"/>
                            <text x="65" y="20" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">2. Append Dishes to</text>
                            <text x="65" y="33" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">Cart with Special Notes</text>
                        </g>
                        <line x1="340" y1="100" x2="380" y2="100" stroke="#475569" stroke-width="1.5" marker-end="url(#arrow)"/>

                        <!-- Node 3: Cylinder representation for DB -->
                        <g transform="translate(380, 70)">
                            <path d="M 0,10 A 65,10 0 0,1 130,10 L 130,50 A 65,10 0 0,1 0,50 Z" fill="#fff" stroke="#4f46e5" stroke-width="2"/>
                            <ellipse cx="65" cy="10" rx="65" ry="10" fill="#e0e7ff" stroke="#4f46e5" stroke-width="2"/>
                            <text x="65" y="28" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">3. Active Session</text>
                            <text x="65" y="40" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">Carts & Items Database</text>
                        </g>
                        <line x1="510" y1="100" x2="550" y2="100" stroke="#475569" stroke-width="1.5" marker-end="url(#arrow)"/>

                        <!-- Node 4: Decision Diamond -->
                        <g transform="translate(560, 65)">
                            <polygon points="65,0 130,35 65,70 0,35" fill="#fff" stroke="#f59e0b" stroke-width="2"/>
                            <text x="65" y="32" text-anchor="middle" class="diagram-text" font-size="8" font-weight="black" fill="#1e293b">4. Unified</text>
                            <text x="65" y="44" text-anchor="middle" class="diagram-text" font-size="8" font-weight="black" fill="#1e293b">Checkout?</text>
                        </g>
                        <line x1="625" y1="135" x2="625" y2="210" stroke="#475569" stroke-width="1.5" marker-end="url(#arrow)"/>
                        <text x="633" y="170" class="diagram-text" font-size="9" font-weight="black" fill="#10b981">YES</text>

                        <!-- Node 5: Checkout Success -->
                        <g transform="translate(560, 210)">
                            <rect x="0" y="0" width="130" height="50" rx="8" fill="#fff" stroke="#10b981" stroke-width="2"/>
                            <text x="65" y="20" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">5. Price Snapshotted,</text>
                            <text x="65" y="33" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">Relational Records Saved</text>
                        </g>
                        <line x1="560" y1="235" x2="510" y2="235" stroke="#475569" stroke-width="1.5" marker-end="url(#arrow)"/>

                        <!-- Node 6 -->
                        <g transform="translate(380, 210)">
                            <rect x="0" y="0" width="130" height="50" rx="8" fill="#fff" stroke="#10b981" stroke-width="2"/>
                            <text x="65" y="20" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">6. Instant Update</text>
                            <text x="65" y="33" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">on Merchant Boards</text>
                        </g>
                        <line x1="380" y1="235" x2="310" y2="235" stroke="#475569" stroke-width="1.5" marker-end="url(#arrow)"/>

                        <!-- Node 7: Decision Diamond -->
                        <g transform="translate(180, 200)">
                            <polygon points="65,0 130,35 65,70 0,35" fill="#fff" stroke="#10b981" stroke-width="2"/>
                            <text x="65" y="32" text-anchor="middle" class="diagram-text" font-size="8" font-weight="black" fill="#1e293b">7. Claim Ticket</text>
                            <text x="65" y="44" text-anchor="middle" class="diagram-text" font-size="8" font-weight="black" fill="#1e293b">to Kitchen?</text>
                        </g>
                        <line x1="245" y1="270" x2="245" y2="340" stroke="#475569" stroke-width="1.5" marker-end="url(#arrow)"/>
                        <text x="253" y="303" class="diagram-text" font-size="9" font-weight="black" fill="#10b981">YES</text>

                        <!-- Node 8 -->
                        <g transform="translate(180, 340)">
                            <rect x="0" y="0" width="130" height="50" rx="8" fill="#fff" stroke="#0284c7" stroke-width="2"/>
                            <text x="65" y="20" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">8. Prep Phase Shifts</text>
                            <text x="65" y="33" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">Pending -> Preparing</text>
                        </g>
                        <line x1="310" y1="365" x2="380" y2="365" stroke="#475569" stroke-width="1.5" marker-end="url(#arrow)"/>

                        <!-- Node 9 -->
                        <g transform="translate(380, 340)">
                            <rect x="0" y="0" width="130" height="50" rx="8" fill="#fff" stroke="#0284c7" stroke-width="2"/>
                            <text x="65" y="20" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">9. Shift prep to Ready</text>
                            <text x="65" y="33" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">& Deliver to Table</text>
                        </g>
                        <line x1="510" y1="365" x2="560" y2="365" stroke="#475569" stroke-width="1.5" marker-end="url(#arrow)"/>

                        <!-- Node 10 -->
                        <g transform="translate(560, 340)">
                            <rect x="0" y="0" width="130" height="50" rx="8" fill="#e0f2fe" stroke="#0284c7" stroke-width="2"/>
                            <text x="65" y="20" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">10. Complete order,</text>
                            <text x="65" y="33" text-anchor="middle" class="diagram-text" font-size="9" font-weight="black" fill="#1e293b">collect pay & Clear Cart</text>
                        </g>
                    </svg>
                </div>

                <h3 class="text-sm font-extrabold mb-3">7.3 Entity Relationship Diagram (ERD) & Database Design</h3>
                <div class="mb-6 p-2 bg-white rounded-2xl border border-slate-200">
                    <svg viewBox="0 0 800 580" class="diagram-svg">
                        <!-- SVG Definitions for clean markers, crowfoot, or dots -->
                        <defs>
                            <marker id="dot" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="6" markerHeight="6">
                                <circle cx="5" cy="5" r="3" fill="#64748b"/>
                            </marker>
                            <marker id="dot-red" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="6" markerHeight="6">
                                <circle cx="5" cy="5" r="3" fill="#ef4444"/>
                            </marker>
                            <marker id="dot-blue" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="6" markerHeight="6">
                                <circle cx="5" cy="5" r="3" fill="#3b82f6"/>
                            </marker>
                            <marker id="dot-green" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="6" markerHeight="6">
                                <circle cx="5" cy="5" r="3" fill="#10b981"/>
                            </marker>
                        </defs>

                        <!-- TABLE 1: users (Top Left) -->
                        <g transform="translate(20, 20)">
                            <rect x="0" y="0" width="165" height="175" rx="8" fill="#fff" stroke="#ef4444" stroke-width="2"/>
                            <rect x="0" y="0" width="165" height="24" rx="8" fill="#fee2e2" stroke="#ef4444" stroke-width="2"/>
                            <text x="12" y="16" class="diagram-text" font-weight="900" font-size="10" fill="#991b1b">users</text>
                            <text x="10" y="42" class="diagram-text" font-size="8" font-family="monospace">🔑 id: BIGINT (PK)</text>
                            <text x="10" y="58" class="diagram-text" font-size="8" font-family="monospace">👤 name: VARCHAR(255)</text>
                            <text x="10" y="74" class="diagram-text" font-size="8" font-family="monospace">✉️ email: VARCHAR(255)</text>
                            <text x="10" y="90" class="diagram-text" font-size="8" font-family="monospace">⭐ role: VARCHAR(50)</text>
                            <text x="10" y="106" class="diagram-text" font-size="8" font-family="monospace">📞 phone: VARCHAR(255)</text>
                            <text x="10" y="122" class="diagram-text" font-size="8" font-family="monospace">🪑 table_no: VARCHAR(255)</text>
                            <text x="10" y="138" class="diagram-text" font-size="8" font-family="monospace">🔗 stall_id: BIGINT (FK)</text>
                            <text x="10" y="154" class="diagram-text" font-size="8" font-family="monospace">🕒 timestamps</text>
                        </g>

                        <!-- TABLE 2: carts (Top Center-Left) -->
                        <g transform="translate(230, 20)">
                            <rect x="0" y="0" width="150" height="90" rx="8" fill="#fff" stroke="#4f46e5" stroke-width="2"/>
                            <rect x="0" y="0" width="150" height="24" rx="8" fill="#e0e7ff" stroke="#4f46e5" stroke-width="2"/>
                            <text x="12" y="16" class="diagram-text" font-weight="900" font-size="10" fill="#1e1b4b">carts</text>
                            <text x="10" y="42" class="diagram-text" font-size="8" font-family="monospace">🔑 id: BIGINT (PK)</text>
                            <text x="10" y="58" class="diagram-text" font-size="8" font-family="monospace">🔗 user_id: BIGINT (FK)</text>
                            <text x="10" y="74" class="diagram-text" font-size="8" font-family="monospace">🕒 timestamps</text>
                        </g>

                        <!-- TABLE 3: cart_items (Top Center-Right) -->
                        <g transform="translate(425, 20)">
                            <rect x="0" y="0" width="165" height="135" rx="8" fill="#fff" stroke="#4f46e5" stroke-width="2"/>
                            <rect x="0" y="0" width="165" height="24" rx="8" fill="#e0e7ff" stroke="#4f46e5" stroke-width="2"/>
                            <text x="12" y="16" class="diagram-text" font-weight="900" font-size="10" fill="#1e1b4b">cart_items</text>
                            <text x="10" y="42" class="diagram-text" font-size="8" font-family="monospace">🔑 id: BIGINT (PK)</text>
                            <text x="10" y="58" class="diagram-text" font-size="8" font-family="monospace">🔗 cart_id: BIGINT (FK)</text>
                            <text x="10" y="74" class="diagram-text" font-size="8" font-family="monospace">🔗 recipe_id: BIGINT (FK)</text>
                            <text x="10" y="90" class="diagram-text" font-size="8" font-family="monospace">🔢 quantity: INT</text>
                            <text x="10" y="106" class="diagram-text" font-size="8" font-family="monospace">💡 notes: VARCHAR(255)</text>
                            <text x="10" y="122" class="diagram-text" font-size="8" font-family="monospace">🕒 timestamps</text>
                        </g>

                        <!-- TABLE 4: orders (Top Right) -->
                        <g transform="translate(620, 20)">
                            <rect x="0" y="0" width="160" height="205" rx="8" fill="#fff" stroke="#3b82f6" stroke-width="2"/>
                            <rect x="0" y="0" width="160" height="24" rx="8" fill="#dbeafe" stroke="#3b82f6" stroke-width="2"/>
                            <text x="12" y="16" class="diagram-text" font-weight="900" font-size="10" fill="#1e40af">orders</text>
                            <text x="10" y="42" class="diagram-text" font-size="8" font-family="monospace">🔑 id: BIGINT (PK)</text>
                            <text x="10" y="58" class="diagram-text" font-size="8" font-family="monospace">🔗 user_id: BIGINT (FK)</text>
                            <text x="10" y="74" class="diagram-text" font-size="8" font-family="monospace">🎫 code: VARCHAR(255)</text>
                            <text x="10" y="90" class="diagram-text" font-size="8" font-family="monospace">🍔 type: ENUM(3)</text>
                            <text x="10" y="106" class="diagram-text" font-size="8" font-family="monospace">🪑 table_no: VARCHAR(255)</text>
                            <text x="10" y="122" class="diagram-text" font-size="8" font-family="monospace">📊 status: ENUM(5)</text>
                            <text x="10" y="138" class="diagram-text" font-size="8" font-family="monospace">💵 total: DECIMAL(10,2)</text>
                            <text x="10" y="154" class="diagram-text" font-size="8" font-family="monospace">💳 method: ENUM(3)</text>
                            <text x="10" y="170" class="diagram-text" font-size="8" font-family="monospace">💰 pay_status: ENUM(3)</text>
                            <text x="10" y="186" class="diagram-text" font-size="8" font-family="monospace">🕒 timestamps</text>
                        </g>

                        <!-- TABLE 5: food_stalls (Bottom Left) -->
                        <g transform="translate(20, 360)">
                            <rect x="0" y="0" width="165" height="140" rx="8" fill="#fff" stroke="#f59e0b" stroke-width="2"/>
                            <rect x="0" y="0" width="165" height="24" rx="8" fill="#fef3c7" stroke="#f59e0b" stroke-width="2"/>
                            <text x="12" y="16" class="diagram-text" font-weight="900" font-size="10" fill="#92400e">food_stalls</text>
                            <text x="10" y="42" class="diagram-text" font-size="8" font-family="monospace">🔑 id: BIGINT (PK)</text>
                            <text x="10" y="58" class="diagram-text" font-size="8" font-family="monospace">🏪 name: VARCHAR(255)</text>
                            <text x="10" y="74" class="diagram-text" font-size="8" font-family="monospace">👤 owner: VARCHAR(255)</text>
                            <text x="10" y="90" class="diagram-text" font-size="8" font-family="monospace">🍕 tagline: VARCHAR(500)</text>
                            <text x="10" y="106" class="diagram-text" font-size="8" font-family="monospace">🖼️ image: LONGTEXT</text>
                            <text x="10" y="122" class="diagram-text" font-size="8" font-family="monospace">📊 status: VARCHAR(50)</text>
                        </g>

                        <!-- TABLE 6: categories (Bottom Center-Left) -->
                        <g transform="translate(230, 360)">
                            <rect x="0" y="0" width="150" height="125" rx="8" fill="#fff" stroke="#10b981" stroke-width="2"/>
                            <rect x="0" y="0" width="150" height="24" rx="8" fill="#d1fae5" stroke="#10b981" stroke-width="2"/>
                            <text x="12" y="16" class="diagram-text" font-weight="900" font-size="10" fill="#065f46">categories</text>
                            <text x="10" y="42" class="diagram-text" font-size="8" font-family="monospace">🔑 id: BIGINT (PK)</text>
                            <text x="10" y="58" class="diagram-text" font-size="8" font-family="monospace">🏷️ name: VARCHAR(255)</text>
                            <text x="10" y="74" class="diagram-text" font-size="8" font-family="monospace">🔗 slug: VARCHAR(255)</text>
                            <text x="10" y="90" class="diagram-text" font-size="8" font-family="monospace">📝 dscr: VARCHAR(1000)</text>
                            <text x="10" y="106" class="diagram-text" font-size="8" font-family="monospace">🕒 timestamps</text>
                        </g>

                        <!-- TABLE 7: menu_items (Bottom Center-Right) -->
                        <g transform="translate(425, 300)">
                            <rect x="0" y="0" width="165" height="185" rx="8" fill="#fff" stroke="#10b981" stroke-width="2"/>
                            <rect x="0" y="0" width="165" height="24" rx="8" fill="#d1fae5" stroke="#10b981" stroke-width="2"/>
                            <text x="12" y="16" class="diagram-text" font-weight="900" font-size="10" fill="#065f46">menu_items</text>
                            <text x="10" y="42" class="diagram-text" font-size="8" font-family="monospace">🔑 id: BIGINT (PK)</text>
                            <text x="10" y="58" class="diagram-text" font-size="8" font-family="monospace">🔗 stall_id: BIGINT (FK)</text>
                            <text x="10" y="74" class="diagram-text" font-size="8" font-family="monospace">🔗 category_id: BIGINT (FK)</text>
                            <text x="10" y="90" class="diagram-text" font-size="8" font-family="monospace">🍟 name: VARCHAR(255)</text>
                            <text x="10" y="106" class="diagram-text" font-size="8" font-family="monospace">📝 description: TEXT</text>
                            <text x="10" y="122" class="diagram-text" font-size="8" font-family="monospace">₱ price: DECIMAL(8,2)</text>
                            <text x="10" y="138" class="diagram-text" font-size="8" font-family="monospace">🖼️ image_path: LONGTEXT</text>
                            <text x="10" y="154" class="diagram-text" font-size="8" font-family="monospace">💡 is_available: BOOLEAN</text>
                            <text x="10" y="170" class="diagram-text" font-size="8" font-family="monospace">🕒 timestamps</text>
                        </g>

                        <!-- TABLE 8: order_items (Bottom Right) -->
                        <g transform="translate(620, 300)">
                            <rect x="0" y="0" width="160" height="170" rx="8" fill="#fff" stroke="#0284c7" stroke-width="2"/>
                            <rect x="0" y="0" width="160" height="24" rx="8" fill="#e0f2fe" stroke="#0284c7" stroke-width="2"/>
                            <text x="12" y="16" class="diagram-text" font-weight="900" font-size="10" fill="#0369a1">order_items</text>
                            <text x="10" y="42" class="diagram-text" font-size="8" font-family="monospace">🔑 id: BIGINT (PK)</text>
                            <text x="10" y="58" class="diagram-text" font-size="8" font-family="monospace">🔗 order_id: BIGINT (FK)</text>
                            <text x="10" y="74" class="diagram-text" font-size="8" font-family="monospace">🔗 recipe_id: BIGINT (FK)</text>
                            <text x="10" y="90" class="diagram-text" font-size="8" font-family="monospace">🍕 name: VARCHAR(255)</text>
                            <text x="10" y="106" class="diagram-text" font-size="8" font-family="monospace">₱ price: DECIMAL(8,2)</text>
                            <text x="10" y="122" class="diagram-text" font-size="8" font-family="monospace">🔢 quantity: INT</text>
                            <text x="10" y="138" class="diagram-text" font-size="8" font-family="monospace">💡 notes: VARCHAR(255)</text>
                            <text x="10" y="154" class="diagram-text" font-size="8" font-family="monospace">🕒 timestamps</text>
                        </g>

                        <!-- Relationships Connectors with clean lines & markers -->
                        <!-- 1. users to carts (1-to-1) -->
                        <path d="M 185,60 L 225,60" stroke="#94a3b8" stroke-width="1.5" marker-start="url(#dot)" marker-end="url(#dot)"/>
                        
                        <!-- 2. users (merchant) to food_stalls -->
                        <path d="M 102.5,195 L 102.5,360" stroke="#ef4444" stroke-width="1.5" stroke-dasharray="3" marker-start="url(#dot-red)" marker-end="url(#dot-red)"/>

                        <!-- 3. food_stalls to menu_items (1-to-many) -->
                        <path d="M 185,430 L 425,430" stroke="#f59e0b" stroke-width="1.5" marker-start="url(#dot)" marker-end="url(#dot)"/>

                        <!-- 4. categories to menu_items (1-to-many) -->
                        <path d="M 380,410 L 425,410" stroke="#10b981" stroke-width="1.5" marker-start="url(#dot-green)" marker-end="url(#dot-green)"/>

                        <!-- 5. carts to cart_items (1-to-many) -->
                        <path d="M 380,60 L 415,60" stroke="#4f46e5" stroke-width="1.5" marker-start="url(#dot)" marker-end="url(#dot)"/>

                        <!-- 6. menu_items to cart_items (many-to-1) -->
                        <path d="M 507.5,300 L 507.5,155" stroke="#94a3b8" stroke-width="1.5" marker-start="url(#dot)" marker-end="url(#dot)"/>

                        <!-- 7. users to orders (1-to-many) -->
                        <path d="M 185,115 L 210,115 L 210,135 L 615,135" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="4" marker-start="url(#dot-blue)" marker-end="url(#dot-blue)"/>

                        <!-- 8. orders to order_items (1-to-many) -->
                        <path d="M 700,225 L 700,300" stroke="#3b82f6" stroke-width="1.5" marker-start="url(#dot-blue)" marker-end="url(#dot-blue)"/>

                        <!-- 9. menu_items to order_items (many-to-1 snapshot) -->
                        <path d="M 590,390 L 620,390" stroke="#0284c7" stroke-width="1.5" stroke-dasharray="2" marker-start="url(#dot)" marker-end="url(#dot)"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- SHEET 6: DATABASE STRUCTURE -->
        <div class="A4-sheet-screen A4-sheet">
            <!-- SECTION 8: DATABASE STRUCTURE -->
            <div class="mb-10 text-justify">
                <h2 class="text-lg font-bold border-b border-black pb-1.5 uppercase mb-4">8. Database Structure</h2>
                <p class="mb-4">
                    The platform relies on highly structured relational integrity, incorporating complete index bounds and strict foreign key deletes (`onDelete('cascade')`). Below are technical schematics for the fundamental tables mapped during system migration:
                </p>

                <h3 class="text-sm font-extrabold mb-2">8.1 Table: users</h3>
                <table class="w-full text-left border-collapse text-xs mb-6 border border-black">
                    <thead>
                        <tr class="bg-gray-100 border-b border-black text-[10px] uppercase font-black">
                            <th class="p-2 border-r border-black" style="width: 20%;">Field</th>
                            <th class="p-2 border-r border-black" style="width: 25%;">Type</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Null</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Key</th>
                            <th class="p-2" style="width: 35%;">Description / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black font-mono">
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">PRI</td>
                            <td class="p-2 font-sans">Automatic incremental primary index key.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">name</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">User's full name or operator's business signage credentials.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">email</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">UNI</td>
                            <td class="p-2 font-sans">Used for login credentials verification & session creation.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">password</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Encrypted password digest utilizing bcrypt hashing algorithms.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">role</td>
                            <td class="p-2 border-r border-black">VARCHAR(50)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">System access token levels: 'admin', 'merchant', 'customer'.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">phone</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Optional active contact digits for order clarifications.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">table_number</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Assigned physical layout table reference for in-hall serving.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">food_stall_id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black">MUL</td>
                            <td class="p-2 font-sans">Foreign Key linking to `food_stalls.id` for merchant accounts. Override onDelete('set null').</td>
                        </tr>
                        <tr>
                            <td class="p-2 border-r border-black">remember_token</td>
                            <td class="p-2 border-r border-black">VARCHAR(100)</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Optional persistent session identification string.</td>
                        </tr>
                    </tbody>
                </table>

                <h3 class="text-sm font-extrabold mb-2">8.2 Table: food_stalls</h3>
                <table class="w-full text-left border-collapse text-xs mb-6 border border-black">
                    <thead>
                        <tr class="bg-gray-100 border-b border-black text-[10px] uppercase font-black">
                            <th class="p-2 border-r border-black" style="width: 20%;">Field</th>
                            <th class="p-2 border-r border-black" style="width: 25%;">Type</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Null</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Key</th>
                            <th class="p-2" style="width: 35%;">Description / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black font-mono">
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">PRI</td>
                            <td class="p-2 font-sans">Primary incremental key.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">name</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Public brand name and shopfront signage indicator.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">owner</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Full name of registered business license applicant.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">tagline</td>
                            <td class="p-2 border-r border-black">VARCHAR(500)</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Promotional description or culinary subtitle.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">image_path</td>
                            <td class="p-2 border-r border-black">LONGTEXT</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Stores direct inline Base64 vector asset representations.</td>
                        </tr>
                        <tr>
                            <td class="p-2 border-r border-black">status</td>
                            <td class="p-2 border-r border-black">ENUM('active','inactive')</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Reflects active or paused operational capabilities.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SHEET 6.5: DATABASE STRUCTURE CONTINUATIONS -->
        <div class="A4-sheet-screen A4-sheet">
            <div class="mb-10 text-justify">
                <h3 class="text-sm font-extrabold mb-2">8.3 Table: categories</h3>
                <table class="w-full text-left border-collapse text-xs mb-6 border border-black">
                    <thead>
                        <tr class="bg-gray-100 border-b border-black text-[10px] uppercase font-black">
                            <th class="p-2 border-r border-black" style="width: 20%;">Field</th>
                            <th class="p-2 border-r border-black" style="width: 25%;">Type</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Null</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Key</th>
                            <th class="p-2" style="width: 35%;">Description / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black font-mono">
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">PRI</td>
                            <td class="p-2 font-sans">Primary incremental key.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">name</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">UNI</td>
                            <td class="p-2 font-sans">Unique category classification name (e.g. Sizzling).</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">slug</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">UNI</td>
                            <td class="p-2 font-sans">URL-safe URL routing key created inside lifecycle saves.</td>
                        </tr>
                        <tr>
                            <td class="p-2 border-r border-black">description</td>
                            <td class="p-2 border-r border-black">TEXT</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Description details mapping the general culinary recipe layout.</td>
                        </tr>
                    </tbody>
                </table>

                <h3 class="text-sm font-extrabold mb-2">8.4 Table: menu_items</h3>
                <table class="w-full text-left border-collapse text-xs border border-black">
                    <thead>
                        <tr class="bg-gray-100 border-b border-black text-[10px] uppercase font-black">
                            <th class="p-2 border-r border-black" style="width: 20%;">Field</th>
                            <th class="p-2 border-r border-black" style="width: 25%;">Type</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Null</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Key</th>
                            <th class="p-2" style="width: 35%;">Description / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black font-mono">
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">PRI</td>
                            <td class="p-2 font-sans">Primary key.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">food_stall_id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">MUL</td>
                            <td class="p-2 font-sans">Linked structure reference targeting `food_stalls.id` with onDelete('cascade').</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">category_id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">MUL</td>
                            <td class="p-2 font-sans">Linked category reference targeting `categories.id` with onDelete('cascade').</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">name</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Clear, readable menu title representation of the dish.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">description</td>
                            <td class="p-2 border-r border-black">TEXT</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Brief ingredient layout or recipe description comments.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">price</td>
                            <td class="p-2 border-r border-black">DECIMAL(8,2)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Accurate transactional price value.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">image_path</td>
                            <td class="p-2 border-r border-black">LONGTEXT</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Base64 encoded string supporting PNG, JPG, or WEBP inline uploads.</td>
                        </tr>
                        <tr>
                            <td class="p-2 border-r border-black">is_available</td>
                            <td class="p-2 border-r border-black">TINYINT(1)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Toggle indicating whether the recipe ingredients are in stock.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SHEET 7: DATABASE CONTINUATIONS & TESTING -->
        <div class="A4-sheet-screen A4-sheet">
            <div class="mb-10 text-justify">
                <h3 class="text-sm font-extrabold mb-2">8.5 Table: orders</h3>
                <table class="w-full text-left border-collapse text-xs border border-black mb-6">
                    <thead>
                        <tr class="bg-gray-100 border-b border-black text-[10px] uppercase font-black">
                            <th class="p-2 border-r border-black" style="width: 20%;">Field</th>
                            <th class="p-2 border-r border-black" style="width: 25%;">Type</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Null</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Key</th>
                            <th class="p-2" style="width: 35%;">Description / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black font-mono">
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">PRI</td>
                            <td class="p-2 font-sans">Incremental Primary Key.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">user_id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">MUL</td>
                            <td class="p-2 font-sans">Foreign link referencing the customer profile on onDelete('cascade').</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">order_number</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">UNI</td>
                            <td class="p-2 font-sans">Alphanumeric unique identifier printed on order receipts.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">order_type</td>
                            <td class="p-2 border-r border-black">ENUM('dine-in','takeout','pickup')</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Fulfillment strategy type parameter (Default 'dine-in').</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">table_number</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">The targeted table destination for delivery of the orders.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">status</td>
                            <td class="p-2 border-r border-black">ENUM('pending','preparing','ready','completed','cancelled')</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">The current state of the order within the preparation pipeline.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">total_amount</td>
                            <td class="p-2 border-r border-black">DECIMAL(10,2)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">The grand total aggregate sum of the cart checkouts.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">payment_method</td>
                            <td class="p-2 border-r border-black">ENUM('cash','e-wallet','card')</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Customer payment method selected.</td>
                        </tr>
                        <tr>
                            <td class="p-2 border-r border-black">payment_status</td>
                            <td class="p-2 border-r border-black">ENUM('pending','paid','failed')</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">The state of financial processing (Default 'pending').</td>
                        </tr>
                    </tbody>
                </table>

                <h3 class="text-sm font-extrabold mb-2">8.6 Table: order_items</h3>
                <table class="w-full text-left border-collapse text-xs border border-black mb-6">
                    <thead>
                        <tr class="bg-gray-100 border-b border-black text-[10px] uppercase font-black">
                            <th class="p-2 border-r border-black" style="width: 20%;">Field</th>
                            <th class="p-2 border-r border-black" style="width: 25%;">Type</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Null</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Key</th>
                            <th class="p-2" style="width: 35%;">Description / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black font-mono">
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">PRI</td>
                            <td class="p-2 font-sans">Primary key identifier.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">order_id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">MUL</td>
                            <td class="p-2 font-sans">Links to `orders.id` with onDelete('cascade') triggers.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">menu_item_id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">MUL</td>
                            <td class="p-2 font-sans">Links to `menu_items.id` with onDelete('cascade') triggers.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">name</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Snapshot name of the dish at matching transaction moment.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">price</td>
                            <td class="p-2 border-r border-black">DECIMAL(8,2)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Snapshot price of the food row (handles pricing drift).</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">quantity</td>
                            <td class="p-2 border-r border-black">INT</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Purchased quantity count matching user choices.</td>
                        </tr>
                        <tr>
                            <td class="p-2 border-r border-black">special_instructions</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Dynamic customer notes (e.g. 'extra chili', 'no onions').</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SHEET 7.5: DATABASE STRUCTURE END & CARTS -->
        <div class="A4-sheet-screen A4-sheet">
            <div class="mb-10 text-justify">
                <h3 class="text-sm font-extrabold mb-2">8.7 Table: carts</h3>
                <table class="w-full text-left border-collapse text-xs border border-black mb-6">
                    <thead>
                        <tr class="bg-gray-100 border-b border-black text-[10px] uppercase font-black">
                            <th class="p-2 border-r border-black" style="width: 20%;">Field</th>
                            <th class="p-2 border-r border-black" style="width: 25%;">Type</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Null</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Key</th>
                            <th class="p-2" style="width: 35%;">Description / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black font-mono">
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">PRI</td>
                            <td class="p-2 font-sans">Primary key identifier of user cart container.</td>
                        </tr>
                        <tr>
                            <td class="p-2 border-r border-black">user_id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">UNI</td>
                            <td class="p-2 font-sans">One-to-one unique reference linking map schema directly to `users.id` with onDelete('cascade').</td>
                        </tr>
                    </tbody>
                </table>

                <h3 class="text-sm font-extrabold mb-2">8.8 Table: cart_items</h3>
                <table class="w-full text-left border-collapse text-xs border border-black mb-10">
                    <thead>
                        <tr class="bg-gray-100 border-b border-black text-[10px] uppercase font-black">
                            <th class="p-2 border-r border-black" style="width: 20%;">Field</th>
                            <th class="p-2 border-r border-black" style="width: 25%;">Type</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Null</th>
                            <th class="p-2 border-r border-black" style="width: 10%;">Key</th>
                            <th class="p-2" style="width: 35%;">Description / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black font-mono">
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">PRI</td>
                            <td class="p-2 font-sans">Primary key identifier for specific item inside a cart.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">cart_id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">MUL</td>
                            <td class="p-2 font-sans">Foreign link targeted at `carts.id` with onDelete('cascade') triggers.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">menu_item_id</td>
                            <td class="p-2 border-r border-black">BIGINT (ULL)</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black">MUL</td>
                            <td class="p-2 font-sans">Foreign link targeted at `menu_items.id` with onDelete('cascade') triggers.</td>
                        </tr>
                        <tr class="border-b border-black">
                            <td class="p-2 border-r border-black">quantity</td>
                            <td class="p-2 border-r border-black">INT</td>
                            <td class="p-2 border-r border-black">NO</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Current desired purchasing count in the active checkout session.</td>
                        </tr>
                        <tr>
                            <td class="p-2 border-r border-black">special_instructions</td>
                            <td class="p-2 border-r border-black">VARCHAR(255)</td>
                            <td class="p-2 border-r border-black">YES</td>
                            <td class="p-2 border-r border-black"></td>
                            <td class="p-2 font-sans">Notes or dynamic options selected for cooking preparation phase.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SHEET 8: IMPLEMENTATION & TESTING -->
        <div class="A4-sheet-screen A4-sheet">
            <div class="mb-10 text-justify">
                <!-- SECTION 9: IMPLEMENTATION AND TESTING -->
                <h2 class="text-lg font-bold border-b border-black pb-1.5 uppercase mb-4">9. Implementation and Testing</h2>
                
                <h3 class="text-sm font-extrabold mb-2">9.1 Development Process</h3>
                <p class="mb-4">
                    The platform's development followed an Agile, iterative workflow. First, database migrations and seeds were constructed to model the core entities of the <strong>Silago Food Court</strong>. Basic authentication was implemented using standard Laravel hashing procedures. The core models and controllers were then created to enable basic crud loops. Finally, specialized merchant controls and clean administrative modules were added.
                </p>

                <h3 class="text-sm font-extrabold mb-2">9.2 Testing Procedures Performed</h3>
                <p class="mb-4">
                    Thorough functional verification was performed on major application paths, including:
                </p>
                <ul class="list-disc pl-5 space-y-2 mb-4">
                    <li><strong>Path Boundary Verification:</strong> Verifying that visitors without matching role permissions are automatically redirected away from sensitive routing coordinates.</li>
                    <li><strong>Transactional Safety Auditing:</strong> Testing cart checkouts to confirm they securely generate order rows with matching detail records.</li>
                    <li><strong>Pagination Performance Tuning:</strong> Testing users list loading patterns during heavy table scans to verify fast render times.</li>
                </ul>

                <h3 class="text-sm font-extrabold mb-2">9.3 Problems Encountered and Solutions Applied</h3>
                <p class="mb-4">
                    During initial data imports, we encountered a <code>MySql QueryException</code> error: <em>"Data truncated for column 'role' at row 1"</em>, triggered by inserting 'merchant' accounts. The root cause was that the default database migration configured the role field as an <code>ENUM('admin', 'customer')</code>, which rejected new operator values. To resolve this without losing historical user data, we created a new database migration that modified the column to a flexible <code>VARCHAR(50) DEFAULT 'customer'</code> type. This change completely resolved the truncation error and supported all roles perfectly.
                </p>
            </div>
        </div>

        <!-- SHEET 8: CONCLUSION & RECOMMENDATIONS -->
        <div class="A4-sheet-screen A4-sheet">
            <!-- SECTION 10: CONCLUSION -->
            <div class="mb-10 text-justify">
                <h2 class="text-lg font-bold border-b border-black pb-1.5 uppercase mb-4">10. Conclusion</h2>
                
                <h3 class="text-sm font-extrabold mb-2">10.1 Project Achievements</h3>
                <p class="mb-4">
                    The system project successfully realized list parameters. The platform provides a beautiful, unified digital checkout portal that enables customers to place orders easily from multiple culinary stalls. Operational silos are resolved by providing independent merchants with dedicated dashboards, and administrators with clear management consoles.
                </p>

                <h3 class="text-sm font-extrabold mb-2">10.2 System Benefits</h3>
                <p class="mb-4">
                    By coordinating stall resources, the system accelerates ordering speeds, protects transaction data, and saves food court administrators time. Automating these manual processes protects local business operations while keeping Southern Leyte's municipal dining modernized.
                </p>

                <h3 class="text-sm font-extrabold mb-2">10.3 Learning Gained During development</h3>
                <p class="mb-4">
                    Building the application reinforced key software development skills. It provided valuable experience in implementing secure middleware gates, designing clean relational schemas with cascade constraints, and resolving runtime database bugs like enum field constraints.
                </p>
            </div>

            <!-- SECTION 11: RECOMMENDATIONS -->
            <div class="mb-10 text-justify">
                <h2 class="text-lg font-bold border-b border-black pb-1.5 uppercase mb-4">11. Recommendations</h2>
                
                <h3 class="text-sm font-extrabold mb-2">11.1 Future Enhancements and Smart Extensions</h3>
                <p class="mb-4">
                    While the platform operates with strong transactional integrity, several additions can further enhance daily operations:
                </p>
                <ol class="list-decimal pl-5 space-y-2 mb-4">
                    <li><strong>Integrated QR Table Generators:</strong> Building an automated, in-app QR code engine that enables admins to instantly download structured table coordinates linked directly to checkout routes.</li>
                    <li><strong>E-Wallet API Pipelines:</strong> Embedding real-time checkout buttons for regional services like GCash, PayMaya, or GCash-QR to automate payment approvals.</li>
                    <li><strong>Push Notification Systems:</strong> Integrating responsive WebSockets or real-time notification alerts so chefs can instantly prompt customer devices when food orders are prepared.</li>
                    <li><strong>AI Specialty Recipe Analytics:</strong> Using data analytics to help stall operators track their popular dishes, predict peak traffic hours, and optimize inventory planning.</li>
                </ol>
            </div>
        </div>

    </div>
</div>

<script>
    // Live update function to bind configurations to paper cover sheet values
    function updatePaperMetadata() {
        const titleVal = document.getElementById('cfg-title').value.toUpperCase();
        const membersVal = document.getElementById('cfg-members').value;
        const courseVal = document.getElementById('cfg-course').value;
        const instructorVal = document.getElementById('cfg-instructor').value;
        
        // Output injection
        document.getElementById('out-title').innerText = titleVal;
        document.getElementById('out-members').innerText = membersVal;
        document.getElementById('out-course').innerText = courseVal;
        document.getElementById('out-instructor').innerText = instructorVal;
    }

    // Capture standard system date to display on load
    document.addEventListener('DOMContentLoaded', () => {
        const d = new Date();
        const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        document.getElementById('out-date').innerText = monthNames[d.getMonth()] + " " + d.getDate() + ", " + d.getFullYear();
    });
</script>
@endsection
