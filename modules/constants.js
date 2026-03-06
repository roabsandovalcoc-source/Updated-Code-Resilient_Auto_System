/* ================================================
   RESILIENT AUTO SYSTEM - Constants Module
   Data Constants, Pricing & Configuration
   ================================================ */

// ============================================
// EMPLOYEE DATA
// ============================================
const INITIAL_EMPLOYEES = [
    { id: 1, name: "Alex Rivera", role: "Master Tinter", dailyRate: 1440, hoursWorked: 88, sales: 32000, quota: 30000, commissionRate: 0.05, status: 'Present', checkIn: '08:55 AM' },
    { id: 2, name: "Sarah Chen", role: "Sales Manager", dailyRate: 1600, hoursWorked: 80, sales: 41000, quota: 40000, commissionRate: 0.03, status: 'Present', checkIn: '09:00 AM' },
    { id: 3, name: "Mike Johnson", role: "Upholstery Tech", dailyRate: 1200, hoursWorked: 80, sales: 15000, quota: 25000, commissionRate: 0.05, status: 'Absent', checkIn: '--' },
    { id: 4, name: "David Kim", role: "Junior Installer", dailyRate: 960, hoursWorked: 75, sales: 12000, quota: 20000, commissionRate: 0.02, status: 'Present', checkIn: '09:15 AM' }
];

const INCENTIVE_BONUS = 2000;

// ============================================
// TINTING SERVICE DATA
// ============================================
const TINT_PRICES = {
    'BLACK SERIES': { sedan: 2500, suv: 3500, van: 4500 },
    'MAGIC SERIES': { sedan: 3000, suv: 4000, van: 5000 },
    'NANO CERAMIC': { sedan: 5500, suv: 6500, van: 7500 }
};

const TINT_DESCRIPTIONS = {
    'BLACK SERIES': 'Standard UV Protection, Privacy',
    'MAGIC SERIES': '95% Heat Rejection, Photochromic',
    'NANO CERAMIC': '99% Heat Rejection, Ultimate Clarity'
};

const TINT_SHADES = ['IR 5', 'IR 15', 'IR 35', 'IR 50', 'IR 70'];

// ============================================
// UPHOLSTERY SERVICE DATA
// ============================================
const UPHOLSTERY_DESIGNS = [
    { id: 'bruce', name: 'Bruce', description: 'Classic diamond stitch pattern' },
    { id: 'ltouch', name: 'L-Touch', description: 'Modern minimalist design' },
    { id: 'prestige', name: 'Prestige', description: 'Premium quilted luxury' },
    { id: 'chito', name: 'Chito', description: 'Executive full coverage' },
];

const UPHOLSTERY_COLORS = [
    { id: 'black', name: 'Onyx', hex: '#1a1a1a' },
    { id: 'red', name: 'Crimson', hex: '#6b1111' },
    { id: 'tan', name: 'Saddle', hex: '#8b5a2b' },
    { id: 'beige', name: 'Ivory', hex: '#e8e4c9' },
    { id: 'grey', name: 'Slate', hex: '#4a5568' },
];

const UPHOLSTERY_PRICES = {
    sedan: { bruce: 6000, ltouch: 7000, prestige: 8000, chito: 10000 },
    suv:   { bruce: 9000, ltouch: 10500, prestige: 12000, chito: 14000 },
    van:   { bruce: 15000, ltouch: 17000, prestige: 19000, chito: 23000 },
};

// ============================================
// VEHICLE TYPES
// ============================================
const VEHICLE_TYPES = [
    { id: 'sedan', name: 'Sedan', icon: 'ph-car' },
    { id: 'suv', name: 'SUV', icon: 'ph-jeep' },
    { id: 'van', name: 'Van', icon: 'ph-van' }
];

// ============================================
// SERVICE TYPES
// ============================================
const SERVICE_TYPES = [
    { id: 'tint', name: 'Window Tinting', description: 'Premium film installation', icon: 'ph-sun-dim' },
    { id: 'upholstery', name: 'Car Upholstery', description: 'Interior transformation', icon: 'ph-armchair' }
];

// ============================================
// NAVIGATION ITEMS
// ============================================
const ADMIN_NAV_ITEMS = [
    { id: 'dashboard', label: 'Dashboard', icon: 'ph-squares-four' },
    { id: 'history', label: 'History', icon: 'ph-clock-counter-clockwise' },
    { id: 'reports', label: 'Reports', icon: 'ph-chart-pie-slice' },
    { id: 'attendance', label: 'Attendance', icon: 'ph-users' },
    { id: 'performance', label: 'Performance', icon: 'ph-trend-up' },
    { id: 'payroll', label: 'Payroll', icon: 'ph-wallet' },
    { id: 'pricing', label: 'Pricing', icon: 'ph-tag' }
];

// ============================================
// STATUS TYPES
// ============================================
const BOOKING_STATUSES = {
    PENDING: { label: 'Pending', color: 'yellow' },
    PROCESSING: { label: 'Processing', color: 'blue' },
    COMPLETED: { label: 'Completed', color: 'green' },
    CANCELLED: { label: 'Cancelled', color: 'red' }
};

// ============================================
// IMAGE PATHS
// ============================================
const IMAGES = {
    vehicles: {
        sedan: 'assets/images/sedan.png',
        suv: 'assets/images/suv.png',
        van: 'assets/images/van.png'
    },
    interiors: {
        sedan: 'assets/images/sedan_interior-.png',
        suv: 'assets/images/suv_interior-.png',
        van: 'assets/images/van-interior-.png'
    }
};

// ============================================
// APP CONFIGURATION
// ============================================
const APP_CONFIG = {
    appName: 'Resilient Auto System',
    version: '2.0.0',
    copyright: '© 2026 Resilient Auto Systems',
    currency: '₱'
};

// ============================================
// ANIMATION CONFIG
// ============================================
const ANIMATION_CONFIG = {
    staggerDelay: 0.05,
    fast: 150,
    normal: 300,
    slow: 500,
    spring: 600
};
