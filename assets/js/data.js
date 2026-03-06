const { useState, useEffect } = React;

// GLOBAL CONSTANTS
window.INITIAL_EMPLOYEES = [
    { id: 1, name: "Alex Rivera", role: "Master Tinter", hourlyRate: 180, hoursWorked: 88, sales: 32000, quota: 30000, commissionRate: 0.05, status: 'Present', checkIn: '08:55 AM' },
    { id: 2, name: "Sarah Chen", role: "Sales Manager", hourlyRate: 200, hoursWorked: 80, sales: 41000, quota: 40000, commissionRate: 0.03, status: 'Present', checkIn: '09:00 AM' },
    { id: 3, name: "Mike Johnson", role: "Upholstery Tech", hourlyRate: 150, hoursWorked: 80, sales: 15000, quota: 25000, commissionRate: 0.05, status: 'Absent', checkIn: '--' },
    { id: 4, name: "David Kim", role: "Junior Installer", hourlyRate: 120, hoursWorked: 75, sales: 12000, quota: 20000, commissionRate: 0.02, status: 'Present', checkIn: '09:15 AM' }
];
window.INCENTIVE_BONUS = 2000;

// REUSABLE COMPONENTS
window.Button = ({ children, onClick, variant = 'primary', className = '' }) => {
    const baseStyle = "font-tech font-bold uppercase tracking-widest py-3 px-6 rounded-lg transition-all duration-300 flex items-center justify-center gap-2 relative overflow-hidden group";
    const variants = {
        primary: "bg-cyan-500/10 hover:bg-cyan-500 text-cyan-400 hover:text-slate-950 border border-cyan-500/50 hover:shadow-[0_0_30px_rgba(57,181,74,0.4)]",
        secondary: "bg-slate-800 hover:bg-slate-700 text-white border border-white/10",
        ghost: "text-slate-400 hover:text-white hover:bg-white/5"
    };
    return (
        <button onClick={onClick} className={`${baseStyle} ${variants[variant]} ${className}`}>
            {children}
        </button>
    );
};

window.Logo = () => (
    <div className="flex items-center gap-3 select-none">
        <div className="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-900 to-slate-900 border border-cyan-500/30 flex items-center justify-center shadow-[0_0_20px_rgba(57,181,74,0.15)]">
            <i className="ph-fill ph-car-profile text-cyan-400 text-xl"></i>
        </div>
        <div className="flex flex-col">
            <span className="font-tech font-bold text-xl tracking-[0.2em] text-white leading-none">RESILIENT<span className="text-cyan-400">.SYS</span></span>
            <span className="text-[9px] text-slate-500 font-mono tracking-widest uppercase">Automotive Intelligence</span>
        </div>
    </div>
);