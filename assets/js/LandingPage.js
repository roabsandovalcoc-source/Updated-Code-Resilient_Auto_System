function LandingPage() {
    // Note: We use window.location.href for PHP navigation now
    return (
        <div className="min-h-screen flex flex-col p-6 lg:p-12">
            <header className="flex justify-between items-center w-full max-w-7xl mx-auto fade-in">
                <Logo />
                <button onClick={() => window.location.href='admin.php'} className="text-xs font-mono text-slate-500 hover:text-cyan-400 flex items-center gap-2 border border-transparent hover:border-cyan-900 px-4 py-2 rounded-full transition-all">
                    <i className="ph-bold ph-lock-key"></i> ADMIN ACCESS
                </button>
            </header>

            <main className="flex-1 flex flex-col items-center justify-center mt-12 lg:mt-0 fade-in relative">
                {/* Decorative Elements */}
                <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] border border-white/5 rounded-full animate-[spin_60s_linear_infinite] pointer-events-none"></div>
                
                <div className="text-center mb-20 space-y-8 max-w-5xl mx-auto z-10">
                    <h1 className="text-6xl md:text-9xl font-black text-white leading-[0.9] tracking-tight font-tech">
                        UPGRADE <br/> <span className="text-gradient-cyan text-glow">REALITY</span>
                    </h1>
                </div>
                
                <div className="relative group cursor-pointer animate-float z-10" onClick={() => window.location.href='booking.php'}>
                    <div className="absolute -inset-1 bg-gradient-to-r from-cyan-500 via-blue-500 to-violet-500 rounded-2xl blur opacity-20 group-hover:opacity-75 transition duration-1000 group-hover:duration-200"></div>
                    <div className="relative glass-panel rounded-xl p-1 bg-slate-900/50">
                        <div className="bg-slate-950/80 rounded-lg px-8 py-6 flex items-center gap-6 hover:bg-slate-900 transition-colors">
                            <div className="w-14 h-14 rounded-lg bg-cyan-500 text-slate-950 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform">
                                <i className="ph-bold ph-lightning"></i>
                            </div>
                            <div className="text-left">
                                <h3 className="text-2xl font-bold text-white font-tech tracking-wider group-hover:text-cyan-300 transition-colors">INITIATE BOOKING</h3>
                                <span className="text-xs text-slate-400 font-mono">Studio Launch</span>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    );
}