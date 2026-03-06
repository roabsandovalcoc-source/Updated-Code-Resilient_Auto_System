// Landing Page Component
function LandingPage({ onNavigate }) {
    return (
        <div className="min-h-screen flex flex-col p-6 md:p-10">
            <header className="flex justify-between items-center w-full max-w-7xl mx-auto fade-in">
                <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_15px_rgba(6,182,212,0.5)]">
                        <i className="ph-bold ph-car-profile text-white text-xl"></i>
                    </div>
                    <span className="font-tech font-bold text-2xl tracking-widest text-white">
                        RESILIENT<span className="text-cyan-400">.SYS</span>
                    </span>
                </div>
                <button onClick={() => onNavigate('admin_login')} className="group flex items-center gap-2 px-5 py-2 rounded-full border border-white/10 hover:border-cyan-500/50 bg-white/5 hover:bg-cyan-500/10 transition-all duration-300 backdrop-blur-sm">
                    <span className="text-xs font-bold uppercase tracking-widest text-slate-400 group-hover:text-cyan-300 transition-colors">Admin Portal</span>
                    <i className="ph-bold ph-lock-key text-slate-400 group-hover:text-cyan-400 transition-colors"></i>
                </button>
            </header>

            <main className="flex-1 flex flex-col items-center justify-center mt-8 md:mt-0 fade-in">
                <div className="text-center mb-16 space-y-6 max-w-4xl mx-auto">
                    <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-cyan-500/30 bg-cyan-500/10 backdrop-blur-md">
                        <span className="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                        <span className="text-[10px] font-bold tracking-[0.2em] text-cyan-300 uppercase">System Online</span>
                    </div>
                    <h1 className="text-5xl md:text-8xl font-black text-white leading-tight tracking-tight font-tech uppercase">
                        Upgrade Your <br/>
                        <span className="text-gradient">Reality</span>
                    </h1>
                    <p className="text-slate-400 text-lg max-w-2xl mx-auto font-light leading-relaxed">
                        Experience the synergy of aesthetic precision and material science. Customize your vehicle with our next-generation visualization studio.
                    </p>
                </div>
                
                <div className="w-full max-w-md relative group cursor-pointer" onClick={() => onNavigate('customer')}>
                    <div className="absolute -inset-0.5 bg-gradient-to-r from-cyan-500 to-violet-600 rounded-2xl blur opacity-30 group-hover:opacity-100 transition duration-500"></div>
                    <div className="relative flex items-center gap-6 bg-slate-900 rounded-xl p-8 backdrop-blur-xl transition-all h-full border border-slate-800 hover:bg-slate-800">
                        <div className="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white shadow-lg shadow-cyan-500/20 group-hover:scale-110 transition-transform duration-300">
                            <i className="ph-fill ph-calendar-plus text-3xl"></i>
                        </div>
                        <div className="text-left flex-1">
                            <h3 className="text-2xl font-bold text-white font-tech tracking-wide group-hover:text-cyan-400 transition-colors">INITIATE BOOKING</h3>
                            <p className="text-sm text-slate-400 mt-1">Launch Design Studio & Schedule</p>
                        </div>
                        <div className="text-slate-600 group-hover:text-white group-hover:translate-x-2 transition-all duration-300">
                            <i className="ph-bold ph-caret-right text-2xl"></i>
                        </div>
                    </div>
                </div>
            </main>

            <footer className="text-center py-6 border-t border-white/5 mt-auto fade-in">
                <p className="text-slate-600 text-[10px] uppercase tracking-[0.2em] font-bold">
                    &copy; 2025 Resilient Auto Systems. Engineered for Excellence.
                </p>
            </footer>
        </div>
    );
}
