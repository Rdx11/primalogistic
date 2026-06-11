import { ADVANTAGES } from '@/Constants/homeData';

/**
 * KeunggulanSection - Section displaying company advantages
 * 2x2 grid on desktop, 1-column on mobile
 */
const KeunggulanSection = () => {
  return (
    <section id="keunggulan" className="py-16 bg-bg-surface">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="max-w-2xl mb-10">
          <div className="text-xs font-semibold text-accent-primary uppercase tracking-wider mb-2">
            KEUNGGULAN KAMI
          </div>
          <h2 className="text-lg font-bold text-content-primary mb-3">
            Mengapa Memilih Kami?
          </h2>
          <p className="text-sm text-content-secondary">
            Komitmen kami adalah memberikan layanan terbaik dengan standar kualitas tinggi.
          </p>
        </div>

        {/* Advantages Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          {ADVANTAGES.map((advantage) => {
            const Icon = advantage.icon;
            return (
              <div 
                key={advantage.number}
                className="group bg-bg-elevated border border-border-default rounded-lg p-5 transition-all duration-150 hover:border-accent-primary hover:-translate-y-0.5"
              >
                <div className="flex items-start gap-4">
                  {/* Icon Box */}
                  <div className="flex-shrink-0 w-10 h-10 flex items-center justify-center bg-bg-surface border border-border-default rounded-md group-hover:border-accent-primary transition-colors">
                    <Icon size={18} className="text-accent-primary" />
                  </div>

                  <div className="flex-1">
                    {/* Title & Number */}
                    <div className="flex items-start justify-between mb-2">
                      <h3 className="text-sm font-bold text-content-primary">
                        {advantage.title}
                      </h3>
                      <span className="font-mono text-xs text-accent-primary opacity-30">
                        {advantage.number}
                      </span>
                    </div>

                    {/* Description */}
                    <p className="text-sm text-content-secondary leading-relaxed">
                      {advantage.description}
                    </p>
                  </div>
                </div>
              </div>
            );
          })}
        </div>
      </div>
    </section>
  );
};

export default KeunggulanSection;
