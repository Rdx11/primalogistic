import { Truck, ArrowRight } from 'lucide-react';
import { COMPANY_INFO } from '@/Constants/homeData';

/**
 * HeroSection - Main hero section with tagline and CTA buttons
 * Full viewport height with dark background and geometric accents
 */
const HeroSection = () => {
  const handleScrollToLayanan = (e) => {
    e.preventDefault();
    const element = document.getElementById('layanan');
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
    <section id="hero" className="relative min-h-screen flex items-center bg-bg-base overflow-hidden pt-14">
      {/* Diagonal stripe texture background */}
      <div className="absolute inset-0 opacity-5">
        <div 
          className="absolute inset-0" 
          style={{
            backgroundImage: `repeating-linear-gradient(
              45deg,
              transparent,
              transparent 10px,
              rgba(255,255,255,0.03) 10px,
              rgba(255,255,255,0.03) 20px
            )`
          }}
        />
      </div>

      {/* Geometric accent shapes - red and blue */}
      <div className="absolute bottom-0 right-0 w-96 h-96 opacity-10">
        <div className="absolute bottom-0 right-0 w-64 h-64 bg-gradient-to-tl from-red-600 to-transparent rounded-tl-full" />
        <div className="absolute bottom-12 right-12 w-48 h-48 bg-gradient-to-tl from-blue-600 to-transparent rounded-tl-full" />
      </div>

      <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 w-full">
        <div className="max-w-3xl">
          {/* Badge */}
          <div className="inline-flex items-center gap-2 px-3 py-1 border border-border-default rounded-full mb-6 animate-fade-in-up">
            <Truck size={14} className="text-accent-primary" />
            <span className="text-xs text-content-secondary">
              Berdiri sejak {COMPANY_INFO.foundedYear} · {COMPANY_INFO.location}
            </span>
          </div>

          {/* Main Heading */}
          <h1 className="mb-6 animate-fade-in-up" style={{ animationDelay: '50ms' }}>
            <div className="text-3xl sm:text-4xl lg:text-5xl font-bold text-content-primary leading-tight mb-2">
              Solusi Logistik Terpadu
            </div>
            <div className="text-3xl sm:text-4xl lg:text-5xl font-bold text-content-primary leading-tight mb-2">
              untuk Masa Depan
            </div>
            <div className="text-3xl sm:text-4xl lg:text-5xl font-bold text-accent-primary leading-tight">
              Bisnis Anda
            </div>
          </h1>

          {/* Subheading */}
          <p className="text-base text-content-secondary max-w-xl leading-relaxed mb-8 animate-fade-in-up" style={{ animationDelay: '100ms' }}>
            {COMPANY_INFO.name} — perusahaan penyedia layanan pengiriman dan logistik berbasis di Surabaya. 
            Kami mengombinasikan armada yang prima dengan teknologi pelacakan terkini untuk memastikan 
            setiap kiriman sampai di tujuan dengan selamat.
          </p>

          {/* CTA Buttons */}
          <div className="flex flex-col sm:flex-row gap-3 mb-12 animate-fade-in-up" style={{ animationDelay: '150ms' }}>
            <a
              href="/tracking"
              className="inline-flex items-center justify-center gap-2 px-6 py-3 bg-accent-primary hover:bg-accent-hover text-content-primary text-sm font-semibold rounded-md transition-all shadow-sm"
            >
              <Truck size={16} />
              Lacak Pengiriman Saya
            </a>
            <button
              onClick={handleScrollToLayanan}
              className="inline-flex items-center justify-center gap-2 px-6 py-3 bg-transparent hover:bg-bg-elevated border border-border-strong text-content-primary text-sm font-semibold rounded-md transition-all"
            >
              Lihat Layanan Kami
              <ArrowRight size={16} />
            </button>
          </div>

          {/* Stats Row */}
          <div className="flex flex-wrap gap-6 pt-6 border-t border-border-default animate-fade-in-up" style={{ animationDelay: '200ms' }}>
            {COMPANY_INFO.stats.map((stat, index) => (
              <div key={stat.id} className="flex flex-col">
                <div className="text-xl font-bold text-content-primary font-mono">
                  {stat.value}
                </div>
                <div className="text-xs text-content-secondary">
                  {stat.label}
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
};

export default HeroSection;
