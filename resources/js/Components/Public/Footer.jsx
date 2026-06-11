import { Mail, Phone, MapPin } from 'lucide-react';
import { Link } from '@inertiajs/react';
import { COMPANY_INFO, NAV_ITEMS } from '@/Constants/homeData';

/**
 * Footer - Site footer with company info, navigation, and contact details
 * 3-column layout on desktop, stacks on mobile
 */
const Footer = () => {
  const currentYear = new Date().getFullYear();

  const handleNavClick = (e, id) => {
    e.preventDefault();
    const element = document.getElementById(id);
    if (element) {
      const offset = 56;
      const elementPosition = element.offsetTop - offset;
      window.scrollTo({
        top: elementPosition,
        behavior: 'smooth'
      });
    }
  };

  return (
    <footer className="bg-bg-surface border-t border-border-default">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
          {/* Column 1 - Brand */}
          <div>
            <div className="flex items-center gap-3 mb-4">
              <div className="w-10 h-10">
                <img 
                  src="/logo/logo_primalogi.png" 
                  alt="Logo Prima Anugerah Logistik" 
                  className="w-full h-full object-cover rounded-lg shadow-sm"
                />
              </div>
              <div className="flex flex-col leading-tight">
                <span className="text-sm font-bold text-content-primary">
                  Prima Anugerah
                </span>
                <span className="text-xs font-semibold text-content-secondary">
                  Logistik
                </span>
              </div>
            </div>
            <p className="text-xs text-content-secondary leading-relaxed mb-4">
              {COMPANY_INFO.taglineEn}
            </p>
            <p className="text-xs text-content-muted">
              © {currentYear} {COMPANY_INFO.name}. <br />
              All rights reserved.
            </p>
          </div>

          {/* Column 2 - Navigation */}
          <div>
            <h3 className="text-sm font-semibold text-content-primary mb-4">
              Navigasi
            </h3>
            <ul className="space-y-2">
              {NAV_ITEMS.map((item) => (
                <li key={item.id}>
                  <a
                    href={item.href}
                    onClick={(e) => handleNavClick(e, item.id)}
                    className="text-sm text-content-secondary hover:text-content-primary transition-colors"
                  >
                    {item.label}
                  </a>
                </li>
              ))}
              <li>
                <Link
                  href="/tracking"
                  className="text-sm text-content-secondary hover:text-content-primary transition-colors"
                >
                  Lacak Pengiriman
                </Link>
              </li>
            </ul>
          </div>

          {/* Column 3 - Contact */}
          <div>
            <h3 className="text-sm font-semibold text-content-primary mb-4">
              Hubungi Kami
            </h3>
            <ul className="space-y-3">
              {/* Email */}
              <li className="flex items-start gap-2">
                <Mail size={14} className="text-accent-primary mt-0.5 flex-shrink-0" />
                <a 
                  href={`mailto:${COMPANY_INFO.contact.email}`}
                  className="text-sm text-content-secondary hover:text-content-primary transition-colors"
                >
                  {COMPANY_INFO.contact.email}
                </a>
              </li>

              {/* Phone 1 */}
              <li className="flex items-start gap-2">
                <Phone size={14} className="text-accent-primary mt-0.5 flex-shrink-0" />
                <div className="text-sm text-content-secondary">
                  <div>{COMPANY_INFO.contact.phone1.name}</div>
                  <a 
                    href={`tel:${COMPANY_INFO.contact.phone1.number}`}
                    className="hover:text-content-primary transition-colors"
                  >
                    {COMPANY_INFO.contact.phone1.number}
                  </a>
                </div>
              </li>

              {/* Phone 2 */}
              <li className="flex items-start gap-2">
                <Phone size={14} className="text-accent-primary mt-0.5 flex-shrink-0" />
                <div className="text-sm text-content-secondary">
                  <div>{COMPANY_INFO.contact.phone2.name}</div>
                  <a 
                    href={`tel:${COMPANY_INFO.contact.phone2.number}`}
                    className="hover:text-content-primary transition-colors"
                  >
                    {COMPANY_INFO.contact.phone2.number}
                  </a>
                </div>
              </li>

              {/* Address */}
              <li className="flex items-start gap-2">
                <MapPin size={14} className="text-accent-primary mt-0.5 flex-shrink-0" />
                <p className="text-sm text-content-secondary leading-relaxed">
                  {COMPANY_INFO.contact.address}
                </p>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
