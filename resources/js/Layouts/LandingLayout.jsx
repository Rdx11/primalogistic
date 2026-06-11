import { Link } from '@inertiajs/react';
import { Truck, Package, Phone, Mail, Menu, X } from 'lucide-react';
import PropTypes from 'prop-types';
import { useState } from 'react';

// Primary color from logo RGB(4, 65, 126)
const PRIMARY_COLOR = '#04417E';
const PRIMARY_HOVER = '#033361';
const PRIMARY_DARK = '#022749';

// Button color - Red RGB(193, 30, 26)
const BUTTON_COLOR = '#C11E1A';
const BUTTON_HOVER = '#9A1815';

const LandingLayout = ({ children }) => {
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

    return (
        <div className="min-h-screen bg-bg-base">
            {/* Navbar */}
            <nav className="text-white shadow-lg sticky top-0 z-50" style={{ background: `linear-gradient(to right, ${PRIMARY_DARK}, ${PRIMARY_COLOR})` }}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex justify-between items-center h-16">
                        {/* Logo */}
                        <Link href="/" className="flex items-center gap-3 hover:opacity-90 transition-opacity">
                            <img 
                                src="/logo/logo_primalogi.png" 
                                alt="Prima Anugerah Logistik Logo" 
                                className="h-10 w-10 object-cover rounded-xl"
                            />
                            <span className="text-lg font-bold hidden sm:block">Prima Anugerah Logistik</span>
                            <span className="text-lg font-bold sm:hidden">Primalogi</span>
                        </Link>

                        {/* Desktop Menu */}
                        <div className="hidden md:flex items-center space-x-1">
                            <Link
                                href="/"
                                className="px-4 py-2 rounded-lg hover:bg-white/10 transition-colors font-medium"
                            >
                                Home
                            </Link>
                            <Link
                                href="/tracking"
                                className="px-4 py-2 rounded-lg hover:bg-white/10 transition-colors font-medium"
                            >
                                Tracking
                            </Link>
                            <a
                                href="/#about"
                                className="px-4 py-2 rounded-lg hover:bg-white/10 transition-colors font-medium"
                            >
                                About
                            </a>
                            <a
                                href="/#layanan"
                                className="px-4 py-2 rounded-lg hover:bg-white/10 transition-colors font-medium"
                            >
                                Services
                            </a>
                            <a
                                href="/#contact"
                                className="ml-4 px-6 py-2 rounded-lg font-semibold transition-all text-white inline-flex items-center gap-2"
                                style={{ backgroundColor: BUTTON_COLOR }}
                                onMouseEnter={(e) => e.currentTarget.style.backgroundColor = BUTTON_HOVER}
                                onMouseLeave={(e) => e.currentTarget.style.backgroundColor = BUTTON_COLOR}
                            >
                                <Phone size={18} />
                                Contact
                            </a>
                        </div>

                        {/* Mobile Menu Button */}
                        <button
                            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
                            className="md:hidden p-2 rounded-lg hover:bg-white/10 transition-colors"
                        >
                            {mobileMenuOpen ? <X size={24} /> : <Menu size={24} />}
                        </button>
                    </div>

                    {/* Mobile Menu */}
                    {mobileMenuOpen && (
                        <div className="md:hidden py-4 border-t border-white/10">
                            <div className="flex flex-col space-y-2">
                                <Link
                                    href="/"
                                    className="px-4 py-2 rounded-lg hover:bg-white/10 transition-colors font-medium"
                                    onClick={() => setMobileMenuOpen(false)}
                                >
                                    Home
                                </Link>
                                <Link
                                    href="/tracking"
                                    className="px-4 py-2 rounded-lg hover:bg-white/10 transition-colors font-medium"
                                    onClick={() => setMobileMenuOpen(false)}
                                >
                                    Tracking
                                </Link>
                                <a
                                    href="/#about"
                                    className="px-4 py-2 rounded-lg hover:bg-white/10 transition-colors font-medium"
                                    onClick={() => setMobileMenuOpen(false)}
                                >
                                    About
                                </a>
                                <a
                                    href="/#layanan"
                                    className="px-4 py-2 rounded-lg hover:bg-white/10 transition-colors font-medium"
                                    onClick={() => setMobileMenuOpen(false)}
                                >
                                    Services
                                </a>
                                <a
                                    href="/#contact"
                                    className="mx-4 px-6 py-2 rounded-lg font-semibold text-center transition-all text-white inline-flex items-center justify-center gap-2"
                                    style={{ backgroundColor: BUTTON_COLOR }}
                                    onMouseEnter={(e) => e.currentTarget.style.backgroundColor = BUTTON_HOVER}
                                    onMouseLeave={(e) => e.currentTarget.style.backgroundColor = BUTTON_COLOR}
                                    onClick={() => setMobileMenuOpen(false)}
                                >
                                    <Phone size={18} />
                                    Contact
                                </a>
                            </div>
                        </div>
                    )}
                </div>
            </nav>

            {/* Main Content */}
            <main>{children}</main>

            {/* Footer */}
            <footer className="text-white" style={{ background: `linear-gradient(to bottom right, ${PRIMARY_DARK}, ${PRIMARY_COLOR})` }}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
                        {/* Company Info */}
                        <div className="col-span-1 md:col-span-2">
                            <div className="flex items-center gap-3 mb-4">
                                <img 
                                    src="/logo/logo_primalogi.png" 
                                    alt="Prima Anugerah Logistik Logo" 
                                    className="h-10 w-10 object-cover rounded-xl"
                                />
                                <span className="text-xl font-bold">Prima Anugerah Logistik</span>
                            </div>
                            <p className="text-blue-100 text-sm leading-relaxed mb-4">
                                Solusi terpercaya untuk pengiriman Anda. 
                                Kami berkomitmen memberikan layanan logistik yang cepat, aman, dan efisien.
                            </p>
                            <div className="flex gap-4">
                                <a href="#" className="text-blue-300 hover:text-white transition-colors">
                                    <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>
                                <a href="#" className="text-blue-300 hover:text-white transition-colors">
                                    <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                    </svg>
                                </a>
                                <a href="#" className="text-blue-300 hover:text-white transition-colors">
                                    <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        {/* Quick Links */}
                        <div>
                            <h4 className="font-semibold text-white mb-4">Quick Links</h4>
                            <ul className="space-y-2 text-sm">
                                <li><a href="/#services" className="text-blue-100 hover:text-white transition-colors">Layanan</a></li>
                                <li><a href="/#about" className="text-blue-100 hover:text-white transition-colors">Tentang Kami</a></li>
                                <li><a href="/tracking" className="text-blue-100 hover:text-white transition-colors">Track Order</a></li>
                                <li><a href="/#contact" className="text-blue-100 hover:text-white transition-colors">Kontak</a></li>
                            </ul>
                        </div>

                        {/* Contact Info */}
                        <div>
                            <h4 className="font-semibold text-white mb-4">Hubungi Kami</h4>
                            <ul className="space-y-3 text-sm">
                                <li className="flex items-start gap-2">
                                    <Phone size={16} className="text-blue-300 mt-0.5 flex-shrink-0" />
                                    <div className="space-y-1">
                                        <div className="text-blue-100">0856-4636-1990</div>
                                        <div className="text-blue-100">0822-2666-7250</div>
                                    </div>
                                </li>
                                <li className="flex items-start gap-2">
                                    <Mail size={16} className="text-blue-300 mt-0.5 flex-shrink-0" />
                                    <span className="text-blue-100 break-all">primaanugerahlogistik@gmail.com</span>
                                </li>
                                <li className="flex items-start gap-2">
                                    <Package size={16} className="text-blue-300 mt-0.5 flex-shrink-0" />
                                    <span className="text-blue-100">Surabaya, Jawa Timur</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {/* Bottom Bar */}
                    <div className="mt-8 pt-8 text-center text-sm text-blue-200" style={{ borderTop: '1px solid rgba(96, 165, 250, 0.3)' }}>
                        <p>&copy; {new Date().getFullYear()} PT Prima Anugerah Logistik. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>
    );
};

LandingLayout.propTypes = {
    children: PropTypes.node.isRequired,
};

export default LandingLayout;
