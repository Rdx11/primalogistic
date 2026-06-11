import PropTypes from 'prop-types';
import { Head } from '@inertiajs/react';
import Navbar from '@/Components/Public/Navbar';
import Footer from '@/Components/Public/Footer';

/**
 * PublicLayout - Layout for public-facing pages (landing page, tracking)
 * Different from AppLayout which has sidebar for internal dashboard
 */
const PublicLayout = ({ children, title }) => {
  return (
    <>
      <Head title={title || 'Prima Anugerah Logistik'} />
      
      <div className="min-h-screen bg-bg-base font-sans antialiased">
        <Navbar />
        
        <main>
          {children}
        </main>
        
        <Footer />
      </div>
    </>
  );
};

PublicLayout.propTypes = {
  children: PropTypes.node.isRequired,
  title: PropTypes.string
};

export default PublicLayout;
