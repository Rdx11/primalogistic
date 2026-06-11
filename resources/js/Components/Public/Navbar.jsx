import { useState } from 'react';
import PropTypes from 'prop-types';
import { Link } from '@inertiajs/react';
import { Menu, X } from 'lucide-react';
import { useScrolled } from '@/Hooks/useScrolled';
import { NAV_ITEMS, COMPANY_INFO } from '@/Constants/homeData';

/**
 * Navbar - Sticky navigation bar for public pages
 * Changes background on scroll, includes mobile hamburger menu
 */
const Navbar = () => {
  const [isMenuOpen, setIsMenuOpen] = useState(false);
  const isScrolled = useScrolled(50);

  const handleNavClick = (e, id) => {
    e.preventDefault();
    const element = document.getElementById(id);
    if (element) {
      const offset = 56; // navbar height
      const elementPosition = element.offsetTop - offset;
      window.scrollTo({
        top: elementPosition,
        behavior: 'smooth'
      });
      setIsMenuOpen(false);
    }
  };

  return (
    <nav 
      className={`fixed top-0 left-0 right-0 z-50 transition-all duration-200 ${
        isScrolled 
          ? 'bg-bg-surface border-b border-border-default' 
          : 'bg-transparent'
      }`}
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between h-14">
          {/* Logo */}
          <Link 
            href="/" 
            className="flex items-center gap-3 group"
          >
            <div className="relative w-10 h-10">
              <img 
                src="/logo/logo_primalogi.png" 
                alt="Logo Prima Anugerah Logistik" 
                className="w-full h-full object-cover rounded-lg shadow-sm group-hover:shadow-md transition-all"
              />
            </div>
            <div className="hidden sm:flex flex-col leading-tight">
              <span className="text-sm font-bold text-content-primary">
                Prima Anugerah
              </span>
              <span className="text-xs font-semibold text-content-secondary">
                Logistik
              </span>
            </div>
          </Link>

          {/* Desktop Navigation */}
          <div className="hidden md:flex items-center gap-6">
            {NAV_ITEMS.map((item) => (
              <a
                key={item.id}
                href={item.href}
                onClick={(e) => handleNavClick(e, item.id)}
                className="text-sm font-medium text-content-secondary hover:text-content-primary transition-colors"
              >
                {item.label}
              </a>
            ))}
          </div>

          {/* CTA Button */}
          <div className="hidden md:block">
            <Link
              href="/tracking"
              className="inline-flex items-center gap-2 px-4 py-2 bg-accent-primary hover:bg-accent-hover text-content-primary text-sm font-semibold rounded-md transition-all shadow-sm"
            >
              Lacak Pengiriman
            </Link>
          </div>

          {/* Mobile Menu Button */}
          <button
            onClick={() => setIsMenuOpen(!isMenuOpen)}
            className="md:hidden p-2 rounded-md hover:bg-bg-elevated transition-colors"
            aria-label="Toggle menu"
          >
            {isMenuOpen ? (
              <X size={20} className="text-content-primary" />
            ) : (
              <Menu size={20} className="text-content-primary" />
            )}
          </button>
        </div>
      </div>

      {/* Mobile Navigation */}
      {isMenuOpen && (
        <div className="md:hidden bg-bg-surface border-t border-border-default">
          <div className="px-4 py-3 space-y-1">
            {NAV_ITEMS.map((item) => (
              <a
                key={item.id}
                href={item.href}
                onClick={(e) => handleNavClick(e, item.id)}
                className="block px-4 py-2 text-sm font-medium text-content-secondary hover:text-content-primary hover:bg-bg-elevated rounded-md transition-colors"
              >
                {item.label}
              </a>
            ))}
            <div className="pt-2 mt-2 border-t border-border-default">
              <Link
                href="/tracking"
                className="block w-full px-4 py-2 bg-accent-primary hover:bg-accent-hover text-content-primary text-sm font-semibold rounded-md text-center transition-all"
              >
                Lacak Pengiriman
              </Link>
            </div>
          </div>
        </div>
      )}
    </nav>
  );
};

export default Navbar;
