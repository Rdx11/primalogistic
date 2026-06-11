import PropTypes from 'prop-types';

/**
 * ServiceCard - Card component for displaying a single service
 * @param {string} number - Service number (01, 02, etc)
 * @param {React.Component} icon - Lucide icon component
 * @param {string} title - Service title
 * @param {string} description - Service description
 */
const ServiceCard = ({ number, icon: Icon, title, description }) => {
  return (
    <div className="group bg-bg-elevated border border-border-default rounded-lg p-6 transition-all duration-150 hover:border-accent-primary hover:-translate-y-0.5">
      {/* Icon & Number */}
      <div className="flex items-start justify-between mb-4">
        <div className="w-12 h-12 flex items-center justify-center bg-bg-surface border border-border-default rounded-md group-hover:border-accent-primary transition-colors">
          <Icon size={20} className="text-accent-primary" />
        </div>
        <span className="font-mono text-xl text-accent-primary opacity-30 group-hover:opacity-50 transition-opacity">
          {number}
        </span>
      </div>

      {/* Title */}
      <h3 className="text-md font-bold text-content-primary mb-2">
        {title}
      </h3>

      {/* Description */}
      <p className="text-sm text-content-secondary leading-relaxed">
        {description}
      </p>

      {/* Accent Line */}
      <div className="mt-4 h-0.5 bg-border-default group-hover:bg-accent-primary transition-colors" />
    </div>
  );
};

ServiceCard.propTypes = {
  number: PropTypes.string.isRequired,
  icon: PropTypes.elementType.isRequired,
  title: PropTypes.string.isRequired,
  description: PropTypes.string.isRequired
};

export default ServiceCard;
