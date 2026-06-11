import { ArrowRight } from 'lucide-react';
import { Link } from '@inertiajs/react';

/**
 * CtaBanner - Call-to-action banner section
 * Encourages users to use the tracking system
 */
const CtaBanner = () => {
  return (
    <section id="kontak" className="py-16 bg-bg-elevated border-y border-border-default relative overflow-hidden">
      {/* Subtle dot pattern texture */}
      <div className="absolute inset-0 opacity-5">
        <div 
          className="absolute inset-0" 
          style={{
            backgroundImage: `radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px)`,
            backgroundSize: '20px 20px'
          }}
        />
      </div>

      <div className="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        {/* Heading */}
        <h2 className="text-lg font-bold text-content-primary mb-3">
          Siap Mengirimkan Barang Anda?
        </h2>

        {/* Subtext */}
        <p className="text-base text-content-secondary mb-8 max-w-2xl mx-auto">
          Gunakan sistem tracking kami untuk memantau posisi pengiriman secara real-time. 
          Lacak barang Anda kapan saja, di mana saja.
        </p>

        {/* CTA Button */}
        <Link
          href="/tracking"
          className="inline-flex items-center justify-center gap-2 px-8 py-3 bg-accent-primary hover:bg-accent-hover text-content-primary text-base font-semibold rounded-md transition-all shadow-sm"
        >
          Lacak Pengiriman Sekarang
          <ArrowRight size={18} />
        </Link>
      </div>
    </section>
  );
};

export default CtaBanner;
