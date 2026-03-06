// Main App Component
function App() {
    const [view, setView] = React.useState('landing'); // landing, customer, admin_login, admin_dashboard

    return (
        <div className="w-full h-full">
            {view === 'landing' && <LandingPage onNavigate={setView} />}
            {view === 'customer' && <CustomerPortal onBack={() => setView('landing')} />}
            {view === 'admin_login' && <AdminLogin onLogin={() => setView('admin_dashboard')} onBack={() => setView('landing')} />}
            {view === 'admin_dashboard' && <AdminDashboard onLogout={() => setView('landing')} />}
        </div>
    );
}
