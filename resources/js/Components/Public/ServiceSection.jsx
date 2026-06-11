import ServiceCard from './ServiceCard';
import { SERVICES } from '@/Constants/homeData';

/**
 * ServiceSection - Section displaying all company services
 * 2-column grid on desktop, 1-column on mobile
 */
const ServiceSection = () => {
  return (
    <section id="layanan" className="py-16 bg-bg-surface border-y border-border-default">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="max-w-2xl mb-10">
          <div className="text-xs font-semibold text-accent-primary uppercase tracking-wider mb-2">
            APA YANG KAMI TAWARKAN
          </div>
          <h2 className="text-lg font-bold text-content-primary mb-3">
            Layanan Unggulan Kami
          </h2>
          <p className="text-sm text-content-secondary">
            Kami menyediakan solusi logistik lengkap dari pengiriman darat hingga manajemen gudang.
          </p>
        </div>

        {/* Services Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          {SERVICES.map((service) => (
            <ServiceCard
              key={service.number}
              number={service.number}
              icon={service.icon}
              title={service.title}
              description={service.description}
            />
          ))}
        </div>
      </div>
    </section>
  );
};

export default ServiceSection;
