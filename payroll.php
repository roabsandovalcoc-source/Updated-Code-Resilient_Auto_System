<?php
// Payroll System - Resilient Auto
// Standalone payroll page extracted from index.html
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Resilient Auto | Payroll System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Rajdhani:wght@500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/main.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                        tech: ['Rajdhani', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        brand: {
                            dark: '#0B1120',
                            slate: '#1e293b',
                            cyan: '#39B54A',
                            violet: '#818cf8',
                            accent: '#38bdf8',
                        }
                    },
                    animation: {
                        'pulse-slow': 'pulse 6s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 7s ease-in-out infinite',
                        'fade-in-up': 'fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                        'slide-in-left': 'slideInLeft 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                        'slide-in-up': 'slideInUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                        'pop-in': 'popIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-12px)' },
                        },
                        fadeInUp: {
                            '0%': { transform: 'translateY(40px) scale(0.98)', opacity: '0' },
                            '100%': { transform: 'translateY(0) scale(1)', opacity: '1' }
                        },
                        slideInLeft: {
                            '0%': { transform: 'translateX(-40px)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' }
                        },
                        slideInUp: {
                            '0%': { transform: 'translateY(30px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' }
                        },
                        popIn: {
                            '0%': { transform: 'scale(0.8) translateY(10px)', opacity: '0' },
                            '60%': { transform: 'scale(1.02) translateY(-2px)' },
                            '100%': { transform: 'scale(1) translateY(0)', opacity: '1' }
                        },
                    },
                    boxShadow: {
                        'glow-cyan': '0 0 15px rgba(57, 181, 74, 0.25), 0 0 40px rgba(57, 181, 74, 0.05)',
                        'glow-violet': '0 0 15px rgba(139, 92, 246, 0.25), 0 0 40px rgba(139, 92, 246, 0.05)',
                        'glass': '0 8px 32px 0 rgba(0, 0, 0, 0.25)',
                    },
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #0B1120;
            color: #e2e8f0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .admin-bg {
            background-color: #111827;
            background-image: linear-gradient(to bottom right, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.7));
        }

        .bg-grid {
            background-size: 60px 60px;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            mask-image: radial-gradient(circle at center, black 50%, transparent 100%);
        }

        .glass-panel {
            background: rgba(30, 41, 59, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        .glass-card-hover {
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            z-index: 1;
            overflow: hidden;
        }
        .glass-card-hover:hover {
            background: rgba(57, 181, 74, 0.06);
            transform: translateY(-5px) scale(1.01);
            border-color: rgba(57, 181, 74, 0.25);
            box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.3), 0 0 15px rgba(57, 181, 74, 0.1);
        }

        .text-glow { text-shadow: 0 0 15px rgba(57, 181, 74, 0.5); }
        .text-gradient-cyan {
            background: linear-gradient(to right, #39B54A, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .fade-in { animation: fadeIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.3); }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #64748b; }

        .hamburger-btn {
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 44px;
            height: 44px;
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            cursor: pointer;
            z-index: 100;
            transition: all 0.3s ease;
        }
        .hamburger-btn:hover {
            background: rgba(57, 181, 74, 0.1);
            border-color: rgba(57, 181, 74, 0.3);
        }
        .hamburger-btn span {
            display: block; width: 20px; height: 2px; background: #39B54A; margin: 2px 0; transition: all 0.3s ease; border-radius: 2px;
        }
        .hamburger-btn.active span:nth-child(1) { transform: rotate(45deg) translate(4px, 4px); }
        .hamburger-btn.active span:nth-child(2) { opacity: 0; }
        .hamburger-btn.active span:nth-child(3) { transform: rotate(-45deg) translate(4px, -4px); }

        .sidebar-overlay {
            display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px); z-index: 40; opacity: 0; transition: opacity 0.3s ease;
        }
        .sidebar-overlay.active { opacity: 1; }

        .mobile-sidebar {
            position: fixed; top: 0; left: 0; width: 280px; height: 100%;
            transform: translateX(-100%); transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); z-index: 50;
        }
        .mobile-sidebar.active { transform: translateX(0); }

        .responsive-table { display: block; overflow-x: auto; -webkit-overflow-scrolling: touch; }

        @media (max-width: 1024px) {
            .hamburger-btn { display: flex; }
            .sidebar-overlay { display: block; }
            .desktop-sidebar { display: none !important; }
            .admin-main-content { margin-left: 0 !important; }
        }

        @media (max-width: 768px) {
            .responsive-table table { min-width: 600px; }
            .responsive-table th, .responsive-table td { padding: 0.75rem !important; font-size: 0.75rem !important; }
        }

        @media (hover: none) and (pointer: coarse) {
            .touch-btn { min-height: 44px; min-width: 44px; }
            button, a { -webkit-tap-highlight-color: transparent; }
        }
    </style>
</head>

<body class="font-sans">
    <div id="root"></div>

    <script type="text/babel">
        const { useState, useEffect } = React;

        /** Bonus awarded when an employee meets their monthly sales quota */
        const INCENTIVE_BONUS = 2000;

        // ════════════════════════════════════════════════════════════════
        //  LOGO COMPONENT
        // ════════════════════════════════════════════════════════════════
        function Logo() {
            return (
                <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-violet-600 flex items-center justify-center shadow-glow-cyan">
                        <i className="ph-bold ph-car-profile text-white text-xl"></i>
                    </div>
                    <div>
                        <div className="text-sm font-bold text-white font-tech tracking-wider">RESILIENT</div>
                        <div className="text-[9px] text-cyan-400 font-bold tracking-[0.3em] uppercase">Auto Systems</div>
                    </div>
                </div>
            );
        }

        // ════════════════════════════════════════════════════════════════
        //  PAYROLL DASHBOARD COMPONENT
        // ════════════════════════════════════════════════════════════════
        function PayrollDashboard() {
            // ── Employee Data ──
            const [employees, setEmployees] = useState([]);

            // ── Payroll States ──
            const [selectedMonth, setSelectedMonth] = useState(() => {
                const now = new Date();
                return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`;
            });
            const [payrollPeriod, setPayrollPeriod] = useState('first');
            const [payrollPeriodData, setPayrollPeriodData] = useState([]);
            const [payrollFirstHalf, setPayrollFirstHalf] = useState([]);
            const [payrollSecondHalf, setPayrollSecondHalf] = useState([]);

            // ── Mobile Menu ──
            const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

            // ── Database Sync Status ──
            const [dbSyncStatus, setDbSyncStatus] = useState('idle'); // idle | syncing | synced | error
            const [lastSyncTime, setLastSyncTime] = useState(null);

            // ── Navigation items (current page highlighted) ──
            const navItems = [
                { key: 'dashboard', icon: 'squares-four', href: 'index.html?tab=dashboard' },
                { key: 'history', icon: 'clock-counter-clockwise', href: 'index.html?tab=history' },
                { key: 'reports', icon: 'chart-pie-slice', href: 'index.html?tab=reports' },
                { key: 'attendance', icon: 'users', href: 'index.html?tab=attendance' },
                { key: 'performance', icon: 'chart-line-up', href: 'index.html?tab=performance' },
                { key: 'payroll', icon: 'money', href: null },
            ];

            // ── Fetch employees on load ──
            useEffect(() => {
                fetch('api/handler.php?action=get_employees')
                    .then(res => res.json())
                    .then(data => {
                        if (Array.isArray(data) && data.length > 0) setEmployees(data);
                    })
                    .catch(() => {});
            }, []);

            // ── Auto-fetch payroll data when month or period changes ──
            // This also auto-saves all computed payroll to the database
            useEffect(() => {
                if (!selectedMonth) return;
                const [year, month] = selectedMonth.split('-').map(Number);
                const lastDay = new Date(year, month, 0).getDate();

                const start = payrollPeriod === 'first'
                    ? `${year}-${String(month).padStart(2, '0')}-01`
                    : `${year}-${String(month).padStart(2, '0')}-16`;
                const end = payrollPeriod === 'first'
                    ? `${year}-${String(month).padStart(2, '0')}-15`
                    : `${year}-${String(month).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;

                setDbSyncStatus('syncing');

                fetch(`api/handler.php?action=get_payroll_data&start=${start}&end=${end}`)
                    .then(res => res.json())
                    .then(data => {
                        if (Array.isArray(data)) {
                            setPayrollPeriodData(data);
                            setDbSyncStatus('synced');
                            setLastSyncTime(new Date().toLocaleTimeString());
                        }
                    })
                    .catch(err => {
                        console.error('Payroll fetch error:', err);
                        setDbSyncStatus('error');
                    });

                // Fetch both halves for history section
                const firstStart = `${year}-${String(month).padStart(2, '0')}-01`;
                const firstEnd = `${year}-${String(month).padStart(2, '0')}-15`;
                const secondStart = `${year}-${String(month).padStart(2, '0')}-16`;
                const secondEnd = `${year}-${String(month).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;

                fetch(`api/handler.php?action=get_payroll_data&start=${firstStart}&end=${firstEnd}`)
                    .then(res => res.json())
                    .then(data => { if (Array.isArray(data)) setPayrollFirstHalf(data); })
                    .catch(() => {});
                fetch(`api/handler.php?action=get_payroll_data&start=${secondStart}&end=${secondEnd}`)
                    .then(res => res.json())
                    .then(data => { if (Array.isArray(data)) setPayrollSecondHalf(data); })
                    .catch(() => {});
            }, [selectedMonth, payrollPeriod]);

            // ── Recalculate & Save payroll (manual trigger) ──
            const handleRecalculate = () => {
                if (!selectedMonth) return;
                const [year, month] = selectedMonth.split('-').map(Number);
                const lastDay = new Date(year, month, 0).getDate();

                const start = payrollPeriod === 'first'
                    ? `${year}-${String(month).padStart(2, '0')}-01`
                    : `${year}-${String(month).padStart(2, '0')}-16`;
                const end = payrollPeriod === 'first'
                    ? `${year}-${String(month).padStart(2, '0')}-15`
                    : `${year}-${String(month).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;

                setDbSyncStatus('syncing');

                fetch(`api/handler.php?action=get_payroll_data&start=${start}&end=${end}`)
                    .then(res => res.json())
                    .then(data => {
                        if (Array.isArray(data)) {
                            setPayrollPeriodData(data);
                            setDbSyncStatus('synced');
                            setLastSyncTime(new Date().toLocaleTimeString());
                        }
                    })
                    .catch(err => {
                        console.error('Recalculate error:', err);
                        setDbSyncStatus('error');
                    });

                // Also refresh both halves for history
                const firstStart = `${year}-${String(month).padStart(2, '0')}-01`;
                const firstEnd = `${year}-${String(month).padStart(2, '0')}-15`;
                const secondStart = `${year}-${String(month).padStart(2, '0')}-16`;
                const secondEnd = `${year}-${String(month).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;

                fetch(`api/handler.php?action=get_payroll_data&start=${firstStart}&end=${firstEnd}`)
                    .then(r => r.json()).then(d => { if (Array.isArray(d)) setPayrollFirstHalf(d); });
                fetch(`api/handler.php?action=get_payroll_data&start=${secondStart}&end=${secondEnd}`)
                    .then(r => r.json()).then(d => { if (Array.isArray(d)) setPayrollSecondHalf(d); });
            };

            // ── Nav click handler ──
            const handleNavClick = (item) => {
                setMobileMenuOpen(false);
                if (item.href) {
                    window.location.href = item.href;
                }
            };

            // ── Sidebar content (reused for mobile + desktop) ──
            const SidebarContent = ({ isMobile = false }) => (
                <>
                    <div className={`${isMobile ? 'p-4 sm:p-6' : 'p-6 lg:p-8'} border-b border-white/5`}>
                        <Logo />
                    </div>
                    <nav className={`flex-1 ${isMobile ? 'py-4 px-3' : 'py-6 lg:py-8 px-3 lg:px-4'} space-y-1 sm:space-y-2`}>
                        {navItems.map((item, idx) => (
                            <button
                                key={item.key}
                                onClick={() => handleNavClick(item)}
                                className={`w-full flex items-center gap-3 sm:gap-4 px-3 sm:px-4 py-2.5 sm:py-3 text-[10px] sm:text-xs font-bold uppercase tracking-widest rounded-lg transition-all duration-300 touch-btn animate-slide-in-left ${
                                    item.key === 'payroll'
                                        ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 shadow-[0_0_10px_rgba(57,181,74,0.1)]'
                                        : 'hover:bg-white/5 hover:text-white border border-transparent hover:translate-x-1'
                                }`}
                                style={{ animationDelay: `${idx * 50}ms` }}
                            >
                                <i className={`ph-bold ph-${item.icon} text-base sm:text-lg`}></i> {item.key}
                            </button>
                        ))}
                    </nav>
                    <div className={`${isMobile ? 'p-3' : 'p-3 lg:p-4'} border-t border-white/5`}>
                        <button onClick={() => window.location.href = 'index.html?tab=dashboard'} className="flex items-center gap-2 sm:gap-3 text-[10px] sm:text-xs font-bold text-red-400 hover:text-red-300 transition-all duration-300 w-full uppercase tracking-wider p-3 sm:p-4 rounded-lg hover:bg-red-500/10 touch-btn hover:translate-x-1">
                            <i className="ph-bold ph-arrow-left"></i> Back to Dashboard
                        </button>
                    </div>
                </>
            );

            return (
                <div className="flex h-screen overflow-hidden admin-bg text-slate-300 font-sans">
                    {/* Mobile Sidebar Overlay */}
                    <div
                        className={`sidebar-overlay ${mobileMenuOpen ? 'active' : ''}`}
                        onClick={() => setMobileMenuOpen(false)}
                        style={{ display: mobileMenuOpen ? 'block' : 'none' }}
                    ></div>

                    {/* Mobile Sidebar */}
                    <aside className={`mobile-sidebar bg-slate-900/95 backdrop-blur-xl border-r border-white/5 flex flex-col shadow-2xl ${mobileMenuOpen ? 'active' : ''}`}>
                        <SidebarContent isMobile={true} />
                    </aside>

                    {/* Desktop Sidebar */}
                    <aside className="desktop-sidebar w-56 lg:w-72 bg-slate-900/80 backdrop-blur-xl border-r border-white/5 flex-col z-20 shadow-2xl hidden lg:flex">
                        <SidebarContent />
                    </aside>

                    {/* Main Content */}
                    <main className="admin-main-content flex-1 overflow-y-auto lg:ml-0">
                        {/* Top Bar */}
                        <header className="sticky top-0 z-30 bg-slate-900/60 backdrop-blur-xl border-b border-white/5 px-4 sm:px-6 lg:px-8 py-3 sm:py-4 flex justify-between items-center">
                            <div className="flex items-center gap-3 sm:gap-4">
                                <button className={`hamburger-btn ${mobileMenuOpen ? 'active' : ''}`} onClick={() => setMobileMenuOpen(!mobileMenuOpen)}>
                                    <span></span><span></span><span></span>
                                </button>
                                <div>
                                    <h1 className="text-base sm:text-lg lg:text-xl font-bold text-white font-tech flex items-center gap-2">
                                        <i className="ph-bold ph-money text-cyan-400"></i>
                                        PAYROLL SYSTEM
                                    </h1>
                                    <p className="text-[10px] sm:text-xs text-slate-500 font-mono">Resilient Auto • Employee Payroll Management</p>
                                </div>
                            </div>
                            <div className="flex items-center gap-2">
                                {/* Database Sync Status Indicator */}
                                <div className="flex items-center gap-2 mr-2">
                                    {dbSyncStatus === 'syncing' && (
                                        <span className="flex items-center gap-1.5 text-[10px] text-yellow-400 font-mono">
                                            <span className="w-2 h-2 rounded-full bg-yellow-400 animate-pulse"></span> Syncing...
                                        </span>
                                    )}
                                    {dbSyncStatus === 'synced' && (
                                        <span className="flex items-center gap-1.5 text-[10px] text-emerald-400 font-mono" title={`Last synced: ${lastSyncTime}`}>
                                            <span className="w-2 h-2 rounded-full bg-emerald-400"></span> DB Synced
                                        </span>
                                    )}
                                    {dbSyncStatus === 'error' && (
                                        <span className="flex items-center gap-1.5 text-[10px] text-red-400 font-mono">
                                            <span className="w-2 h-2 rounded-full bg-red-400"></span> Sync Error
                                        </span>
                                    )}
                                </div>
                                <a href="index.html?tab=dashboard" className="text-[10px] sm:text-xs text-slate-400 hover:text-cyan-400 transition font-bold uppercase tracking-wider flex items-center gap-1">
                                    <i className="ph-bold ph-arrow-left"></i> Dashboard
                                </a>
                            </div>
                        </header>

                        {/* Payroll Content */}
                        <div className="p-4 sm:p-6 lg:p-8">
                            <div className="space-y-4 sm:space-y-6 max-w-6xl mx-auto animate-fade-in-up">

                                {/* Payroll Period Selector */}
                                <div className="glass-panel rounded-xl p-4 sm:p-6 border border-white/5">
                                    <div className="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                                        <div>
                                            <h3 className="font-bold text-white font-tech text-lg sm:text-xl flex items-center gap-2">
                                                <i className="ph-bold ph-currency-circle-dollar text-emerald-400"></i>
                                                PAYROLL COMPUTATION
                                            </h3>
                                            <p className="text-slate-400 text-xs mt-1">Semi-monthly pay period (15 days) • Daily Rate: ₱500/day</p>
                                        </div>
                                        <div className="flex flex-wrap items-center gap-2">
                                            {/* Month Selector */}
                                            <select
                                                value={selectedMonth}
                                                onChange={(e) => setSelectedMonth(e.target.value)}
                                                className="bg-slate-900 border border-white/10 text-white text-xs rounded-lg px-3 py-2 outline-none focus:border-cyan-500 cursor-pointer"
                                            >
                                                {(() => {
                                                    const months = [];
                                                    const now = new Date();
                                                    for (let i = 0; i < 6; i++) {
                                                        const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
                                                        const val = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
                                                        const label = d.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
                                                        months.push(<option key={val} value={val}>{label}</option>);
                                                    }
                                                    return months;
                                                })()}
                                            </select>
                                            {/* Period Toggle */}
                                            <div className="flex bg-slate-900/50 rounded-lg p-1 border border-white/5">
                                                <button
                                                    onClick={() => setPayrollPeriod('first')}
                                                    className={`px-3 py-1.5 rounded-md text-[10px] font-bold uppercase tracking-widest transition-all ${payrollPeriod === 'first' ? 'bg-emerald-500 text-black' : 'text-slate-400 hover:text-white'}`}
                                                >
                                                    1st - 15th
                                                </button>
                                                <button
                                                    onClick={() => setPayrollPeriod('second')}
                                                    className={`px-3 py-1.5 rounded-md text-[10px] font-bold uppercase tracking-widest transition-all ${payrollPeriod === 'second' ? 'bg-emerald-500 text-black' : 'text-slate-400 hover:text-white'}`}
                                                >
                                                    16th - End
                                                </button>
                                            </div>
                                            {/* Recalculate & Save Button */}
                                            <button
                                                onClick={handleRecalculate}
                                                disabled={dbSyncStatus === 'syncing'}
                                                className="px-3 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-widest transition-all bg-cyan-500/10 text-cyan-400 border border-cyan-500/30 hover:bg-cyan-500/20 hover:border-cyan-500/50 disabled:opacity-50 flex items-center gap-1.5"
                                                title="Recalculate payroll from attendance & sales data and save to database"
                                            >
                                                <i className={`ph-bold ph-arrows-clockwise ${dbSyncStatus === 'syncing' ? 'animate-spin' : ''}`}></i>
                                                {dbSyncStatus === 'syncing' ? 'Saving...' : 'Recalculate & Save'}
                                            </button>
                                        </div>
                                    </div>
                                    {/* Sync info bar */}
                                    {lastSyncTime && (
                                        <div className="mt-3 flex items-center gap-2 text-[10px] text-slate-500 font-mono border-t border-white/5 pt-3">
                                            <i className="ph-bold ph-database text-emerald-500/60"></i>
                                            All payroll data is stored in the database.
                                            Last synced at {lastSyncTime}.
                                            {dbSyncStatus === 'synced' && <span className="text-emerald-400 ml-1">✓ Up to date</span>}
                                        </div>
                                    )}
                                </div>

                                {/* Monthly Summary Cards */}
                                <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    {(() => {
                                        const totalDaysPresent = payrollPeriodData.reduce((sum, p) => sum + (p.daysWorked || 0), 0);
                                        const totalBasePay = payrollPeriodData.reduce((sum, p) => sum + (p.basePay || 0), 0);
                                        const totalBonus = payrollPeriodData.reduce((sum, p) => sum + (p.bonus || 0), 0);

                                        return [
                                            { label: 'Total Days', value: totalDaysPresent, color: 'text-cyan-400', icon: 'ph-calendar-check' },
                                            { label: 'Base Pay', value: `₱${totalBasePay.toLocaleString()}`, color: 'text-emerald-400', icon: 'ph-money' },
                                            { label: 'Bonuses', value: `₱${totalBonus.toLocaleString()}`, color: 'text-yellow-400', icon: 'ph-trophy' },
                                            { label: 'Total Payroll', value: `₱${(totalBasePay + totalBonus).toLocaleString()}`, color: 'text-violet-400', icon: 'ph-wallet' },
                                        ].map((stat, i) => (
                                            <div key={i} className="glass-panel p-3 sm:p-4 rounded-xl border border-white/5">
                                                <div className="flex items-center gap-2 mb-1">
                                                    <i className={`ph-bold ${stat.icon} ${stat.color} text-sm`}></i>
                                                    <span className="text-[9px] sm:text-[10px] text-slate-500 uppercase tracking-widest font-bold">{stat.label}</span>
                                                </div>
                                                <span className={`text-lg sm:text-xl font-tech font-bold ${stat.color}`}>{stat.value}</span>
                                            </div>
                                        ));
                                    })()}
                                </div>

                                {/* Payroll Matrix Table */}
                                <div className="glass-panel rounded-xl sm:rounded-2xl overflow-hidden">
                                    <div className="p-3 sm:p-4 lg:p-6 border-b border-white/5 bg-slate-900/30 flex justify-between items-center">
                                        <h3 className="font-bold text-white font-tech text-base sm:text-lg">PAYROLL MATRIX</h3>
                                        <span className="text-[10px] bg-emerald-500/20 text-emerald-400 px-3 py-1 rounded-full border border-emerald-500/30 font-mono">
                                            {(() => {
                                                const [year, month] = selectedMonth.split('-').map(Number);
                                                const monthName = new Date(year, month - 1).toLocaleDateString('en-US', { month: 'short' });
                                                return payrollPeriod === 'second' ? `${monthName} 16-${new Date(year, month, 0).getDate()}` : `${monthName} 1-15`;
                                            })()}
                                        </span>
                                    </div>
                                    <div className="responsive-table overflow-x-auto">
                                        <table className="w-full text-left text-xs sm:text-sm min-w-[600px]">
                                            <thead className="bg-slate-900/50 text-slate-400 text-[10px] sm:text-xs uppercase font-bold tracking-widest">
                                                <tr>
                                                    <th className="p-3 sm:p-4 lg:p-5">Employee</th>
                                                    <th className="p-3 sm:p-4 lg:p-5 text-center">Daily Rate</th>
                                                    <th className="p-3 sm:p-4 lg:p-5 text-center">Days Present</th>
                                                    <th className="p-3 sm:p-4 lg:p-5 text-right">Base Pay (15 Days)</th>
                                                    <th className="p-3 sm:p-4 lg:p-5 text-right">Bonus</th>
                                                    <th className="p-3 sm:p-4 lg:p-5 text-right">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody className="divide-y divide-slate-700">
                                                {payrollPeriodData.map((emp) => {
                                                    const daysPresent = emp.daysWorked || 0;
                                                    const dailyRate = emp.dailyRate || 500;
                                                    const basePay = emp.basePay || 0;
                                                    const bonus = emp.bonus || 0;
                                                    const total = basePay + bonus;

                                                    return (
                                                        <tr key={emp.id} className="hover:bg-slate-800/50 transition">
                                                            <td className="p-3 sm:p-4 lg:p-5">
                                                                <div className="font-bold text-white text-sm">{emp.name}</div>
                                                                <div className="text-[10px] text-slate-500">{emp.role}</div>
                                                            </td>
                                                            <td className="p-3 sm:p-4 lg:p-5 text-center">
                                                                <span className="font-mono text-emerald-400 font-semibold">₱{dailyRate?.toLocaleString()}</span>
                                                            </td>
                                                            <td className="p-3 sm:p-4 lg:p-5 text-center">
                                                                <span className={`px-2 py-1 rounded font-mono text-xs font-bold ${daysPresent > 0 ? 'bg-cyan-500/20 text-cyan-400' : 'bg-slate-700/50 text-slate-500'}`}>{daysPresent} / 15</span>
                                                            </td>
                                                            <td className="p-3 sm:p-4 lg:p-5 text-right font-mono text-white">₱{basePay.toLocaleString()}</td>
                                                            <td className="p-3 sm:p-4 lg:p-5 text-right font-mono">
                                                                {bonus > 0 ? (
                                                                    <span className="text-yellow-400">+₱{bonus.toLocaleString()}</span>
                                                                ) : (
                                                                    <span className="text-slate-500">-</span>
                                                                )}
                                                            </td>
                                                            <td className="p-3 sm:p-4 lg:p-5 text-right font-mono font-bold text-emerald-400 text-sm sm:text-base">₱{total.toLocaleString()}</td>
                                                        </tr>
                                                    );
                                                })}
                                            </tbody>
                                            <tfoot className="bg-slate-900/50 border-t border-white/10">
                                                <tr>
                                                    <td colSpan="3" className="p-3 sm:p-4 lg:p-5 text-right font-bold text-slate-400 uppercase text-xs tracking-wider">Period Total:</td>
                                                    <td className="p-3 sm:p-4 lg:p-5 text-right font-mono text-sm text-slate-300">
                                                        ₱{payrollPeriodData.reduce((sum, p) => sum + (p.basePay || 0), 0).toLocaleString()}
                                                    </td>
                                                    <td className="p-3 sm:p-4 lg:p-5 text-right font-mono text-sm text-yellow-500">
                                                        +₱{payrollPeriodData.reduce((sum, p) => sum + (p.bonus || 0), 0).toLocaleString()}
                                                    </td>
                                                    <td className="p-3 sm:p-4 lg:p-5 text-right font-mono font-bold text-emerald-400 text-xl sm:text-2xl text-glow">
                                                        ₱{payrollPeriodData.reduce((sum, p) => sum + (p.basePay || 0) + (p.bonus || 0), 0).toLocaleString()}
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    {/* Database persistence status */}
                                    <div className="px-4 sm:px-6 py-3 bg-slate-900/30 border-t border-white/5 flex items-center justify-between">
                                        <div className="flex items-center gap-2 text-[10px] font-mono text-slate-500">
                                            <i className="ph-bold ph-database text-emerald-500/60"></i>
                                            {dbSyncStatus === 'synced' ? (
                                                <span>Payroll records saved to <span className="text-emerald-400">payroll</span> table • {payrollPeriodData.length} employee records</span>
                                            ) : dbSyncStatus === 'syncing' ? (
                                                <span className="text-yellow-400">Saving payroll to database...</span>
                                            ) : (
                                                <span>Payroll data will be saved to database on load</span>
                                            )}
                                        </div>
                                        {lastSyncTime && (
                                            <span className="text-[10px] font-mono text-slate-600">Updated {lastSyncTime}</span>
                                        )}
                                    </div>
                                </div>

                                {/* Monthly Payroll History */}
                                <div className="glass-panel rounded-xl p-4 sm:p-6 border border-white/5">
                                    <h4 className="font-bold text-white font-tech text-sm mb-4 flex items-center gap-2">
                                        <i className="ph-bold ph-chart-bar text-violet-400"></i>
                                        MONTHLY BASE PAY HISTORY (15-Day Periods)
                                    </h4>
                                    <div className="space-y-3">
                                        {(() => {
                                            const [year, month] = selectedMonth.split('-').map(Number);
                                            const monthName = new Date(year, month - 1).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

                                            const firstHalfPay = payrollFirstHalf.reduce((sum, p) => sum + (p.basePay || 0) + (p.bonus || 0), 0);
                                            const secondHalfPay = payrollSecondHalf.reduce((sum, p) => sum + (p.basePay || 0) + (p.bonus || 0), 0);
                                            const firstDays = payrollFirstHalf.reduce((sum, p) => sum + (p.daysWorked || 0), 0);
                                            const secondDays = payrollSecondHalf.reduce((sum, p) => sum + (p.daysWorked || 0), 0);

                                            return (
                                                <div className="bg-slate-900/50 rounded-lg p-4 border border-white/5">
                                                    <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                                                        <span className="font-semibold text-white text-sm">{monthName}</span>
                                                        <div className="flex gap-4 text-xs">
                                                            <div className="text-center">
                                                                <span className="text-slate-500 block">1st - 15th</span>
                                                                <span className="font-mono text-emerald-400 font-bold">₱{firstHalfPay.toLocaleString()}</span>
                                                                <span className="text-slate-600 block text-[10px]">{firstDays} days</span>
                                                            </div>
                                                            <div className="text-center">
                                                                <span className="text-slate-500 block">16th - End</span>
                                                                <span className="font-mono text-emerald-400 font-bold">₱{secondHalfPay.toLocaleString()}</span>
                                                                <span className="text-slate-600 block text-[10px]">{secondDays} days</span>
                                                            </div>
                                                            <div className="text-center border-l border-white/10 pl-4">
                                                                <span className="text-slate-500 block">Month Total</span>
                                                                <span className="font-mono text-violet-400 font-bold">₱{(firstHalfPay + secondHalfPay).toLocaleString()}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            );
                                        })()}
                                    </div>
                                </div>

                                {/* Info Cards */}
                                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div className="glass-panel rounded-xl p-4 border border-white/5">
                                        <div className="flex items-center gap-3">
                                            <i className="ph-bold ph-info text-cyan-400 text-xl"></i>
                                            <div>
                                                <span className="text-white font-semibold text-sm">Standard Daily Rate</span>
                                                <span className="font-mono text-emerald-400 font-bold text-2xl ml-3">₱500</span>
                                                <span className="text-slate-500 text-xs ml-2">per day</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div className="glass-panel rounded-xl p-4 border border-white/5">
                                        <div className="flex items-center gap-3">
                                            <i className="ph-bold ph-trophy text-yellow-400 text-xl"></i>
                                            <div>
                                                <span className="text-white font-semibold text-sm">Incentive Bonus</span>
                                                <span className="font-mono text-yellow-400 font-bold text-2xl ml-3">₱2,000</span>
                                                <span className="text-slate-500 text-xs ml-2">when quota is met</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </main>
                </div>
            );
        }

        // ════════════════════════════════════════════════════════════════
        //  RENDER
        // ════════════════════════════════════════════════════════════════
        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<PayrollDashboard />);
    </script>
</body>
</html>
