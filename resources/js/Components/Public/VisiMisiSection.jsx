import { CheckCircle2 } from 'lucide-react';
import { VISI, MISSIONS } from '@/Constants/homeData';

/**
 * VisiMisiSection - Section displaying company vision and missions
 * 2-column layout: left for vision, right for missions
 */
const VisiMisiSection = () => {
  return (
    <section id="visi-misi" className="py-16 bg-bg-base border-y border-border-default">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">
          {/* VISI - Left Column */}
          <div>
            <div className="text-xs font-semibold text-accent-primary uppercase tracking-wider mb-4">
              VISI KAMI
            </div>
            
            {/* Decorative quote mark */}
            <div className="relative mb-4">
              <span className="text-6xl font-serif text-accent-primary opacity-20 leading-none">
                "
              </span>
            </div>

            <p className="text-md text-content-primary italic leading-relaxed">
              {VISI}
            </p>
          </div>

          {/* MISI - Right Column */}
          <div>
            <div className="text-xs font-semibold text-accent-primary uppercase tracking-wider mb-4">
              MISI KAMI
            </div>

            <div className="space-y-4">
              {MISSIONS.map((mission, index) => (
                <div 
                  key={mission.number}
                  className="pb-4 border-b border-border-default last:border-b-0"
                >
                  <div className="flex items-start gap-3">
                    {/* Icon */}
                    <div className="flex-shrink-0 mt-0.5">
                      <CheckCircle2 size={16} className="text-accent-primary" />
                    </div>

                    <div className="flex-1">
                      {/* Number & Title */}
                      <div className="flex items-baseline gap-2 mb-1">
                        <span className="font-mono text-xs text-accent-primary opacity-60">
                          {mission.number}
                        </span>
                        <h3 className="text-sm font-bold text-content-primary">
                          {mission.title}
                        </h3>
                      </div>

                      {/* Description */}
                      <p className="text-sm text-content-secondary leading-relaxed">
                        {mission.description}
                      </p>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default VisiMisiSection;
