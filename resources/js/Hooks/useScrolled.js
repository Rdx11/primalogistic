import { useState, useEffect } from 'react';

/**
 * Custom hook to detect if the page has been scrolled beyond a threshold
 * @param {number} threshold - Scroll position threshold in pixels (default: 50)
 * @returns {boolean} isScrolled - True if scrolled beyond threshold
 */
export const useScrolled = (threshold = 50) => {
  const [isScrolled, setIsScrolled] = useState(false);

  useEffect(() => {
    const handleScroll = () => {
      const scrollPosition = window.scrollY;
      setIsScrolled(scrollPosition > threshold);
    };

    // Check initial scroll position
    handleScroll();

    // Add scroll event listener
    window.addEventListener('scroll', handleScroll);

    // Cleanup
    return () => {
      window.removeEventListener('scroll', handleScroll);
    };
  }, [threshold]);

  return isScrolled;
};
