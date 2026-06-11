import { Head, Link } from '@inertiajs/react';
import LandingLayout from '@/Layouts/LandingLayout';

// Custom primary color from logo RGB(4, 65, 126)
const PRIMARY_COLOR = '#04417E';
const PRIMARY_HOVER = '#033361';
const PRIMARY_LIGHT = '#E8EDF5';
const PRIMARY_LIGHTER = '#F4F7FA';

// Button color - Red RGB(193, 30, 26)
const BUTTON_COLOR = '#C11E1A';
const BUTTON_HOVER = '#9A1815';

export default function Home() {
    return (
        <LandingLayout>
            <Head>
                <title>Primalogi TMS - Solusi Logistik Terpercaya</title>
                <meta name="description" content="PT Prima Anugerah Logistik - Penyedia layanan logistik dan transportasi terpercaya." />
            </Head>

            {/* Hero Section with Full Banner */}
            <section className="relative w-full overflow-hidden">
                {/* Full Width Banner Image */}
                <div className="relative w-full h-[500px] md:h-[600px] lg:h-[700px]">
                    <img
                        src="/banners/banner1.png"
                        alt="Primalogi Transport"
                        className="w-full h-full object-cover"
                    />
                    {/* Overlay Gradient */}
                    <div className="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-transparent"></div>

                    {/* Content Over Banner */}
                    <div className="absolute inset-0 flex items-center">
                        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                            <div className="max-w-2xl text-white space-y-8">
                                <div>
                                    <h1 className="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                                        Solusi Logistik
                                        <span className="block text-white">Terpercaya untuk Anda</span>
                                    </h1>
                                    <p className="text-lg md:text-xl text-gray-100 leading-relaxed">
                                        PT Prima Anugerah Logistik menyediakan layanan pengiriman yang aman, cepat, dan terpercaya di seluruh Indonesia.
                                    </p>
                                </div>

                                <div className="flex flex-col sm:flex-row gap-4">
                                    <Link
                                        href="/tracking"
                                        className="inline-flex items-center justify-center px-8 py-4 text-white font-semibold rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                                        style={{ backgroundColor: BUTTON_COLOR }}
                                        onMouseEnter={(e) => e.currentTarget.style.backgroundColor = BUTTON_HOVER}
                                        onMouseLeave={(e) => e.currentTarget.style.backgroundColor = BUTTON_COLOR}
                                    >
                                        <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                        Lacak Pengiriman
                                    </Link>
                                    <a
                                        href="#layanan"
                                        className="inline-flex items-center justify-center px-8 py-4 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-semibold rounded-lg transition-all duration-200 border-2 border-white/30"
                                    >
                                        Lihat Layanan
                                    </a>
                                </div>

                                {/* Stats */}
                                <div className="grid grid-cols-3 gap-6 pt-8 border-t border-white/20">
                                    <div>
                                        <div className="text-3xl font-bold text-white">500+</div>
                                        <div className="text-sm text-white mt-1">Order Selesai</div>
                                    </div>
                                    <div>
                                        <div className="text-3xl font-bold text-white">50+</div>
                                        <div className="text-sm text-white mt-1">Klien Aktif</div>
                                    </div>
                                    <div>
                                        <div className="text-3xl font-bold text-white">24/7</div>
                                        <div className="text-sm text-white mt-1">Dukungan</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Services Section */}
            <section id="layanan" className="py-20 bg-white">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center mb-16">
                        <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                            Layanan Kami
                        </h2>
                        <p className="text-lg text-gray-600 max-w-2xl mx-auto">
                            Kami menyediakan berbagai layanan logistik untuk memenuhi kebutuhan bisnis Anda
                        </p>
                    </div>

                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {/* Service 1 */}
                        <div className="bg-gradient-to-br from-white to-gray-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border" style={{ borderColor: PRIMARY_LIGHT }}>
                            <div className="w-16 h-16 rounded-lg flex items-center justify-center mb-6" style={{ backgroundColor: PRIMARY_COLOR }}>
                                <svg className="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                            </div>
                            <h3 className="text-xl font-bold text-gray-900 mb-3">
                                Pengiriman
                            </h3>
                            <p className="text-gray-600 leading-relaxed">
                                aman untuk Seluruh Wilayah Indonesia.
                            </p>
                        </div>

                        {/* Service 2 */}
                        <div className="bg-gradient-to-br from-white to-gray-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border" style={{ borderColor: PRIMARY_LIGHT }}>
                            <div className="w-16 h-16 rounded-lg flex items-center justify-center mb-6" style={{ backgroundColor: PRIMARY_COLOR }}>
                                <svg className="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                </svg>
                            </div>
                            <h3 className="text-xl font-bold text-gray-900 mb-3">
                                Armada Lengkap
                            </h3>
                            <p className="text-gray-600 leading-relaxed">
                                Berbagai jenis kendaraan dengan kapasitas berbeda untuk memenuhi kebutuhan pengiriman Anda.
                            </p>
                        </div>

                        {/* Service 3 */}
                        <div className="bg-gradient-to-br from-white to-gray-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border" style={{ borderColor: PRIMARY_LIGHT }}>
                            <div className="w-16 h-16 rounded-lg flex items-center justify-center mb-6" style={{ backgroundColor: PRIMARY_COLOR }}>
                                <svg className="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 className="text-xl font-bold text-gray-900 mb-3">
                                Pengiriman Tepat Waktu
                            </h3>
                            <p className="text-gray-600 leading-relaxed">
                                Komitmen kami untuk memastikan material Anda tiba sesuai jadwal yang telah ditentukan.
                            </p>
                        </div>

                        {/* Service 4 */}
                        <div className="bg-gradient-to-br from-white to-gray-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border" style={{ borderColor: PRIMARY_LIGHT }}>
                            <div className="w-16 h-16 rounded-lg flex items-center justify-center mb-6" style={{ backgroundColor: PRIMARY_COLOR }}>
                                <svg className="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <h3 className="text-xl font-bold text-gray-900 mb-3">
                                Pengiriman Aman
                            </h3>
                            <p className="text-gray-600 leading-relaxed">
                                Driver berpengalaman dan sistem keamanan terjamin untuk melindungi barang Anda.
                            </p>
                        </div>

                        {/* Service 5 */}
                        <div className="bg-gradient-to-br from-white to-gray-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border" style={{ borderColor: PRIMARY_LIGHT }}>
                            <div className="w-16 h-16 rounded-lg flex items-center justify-center mb-6" style={{ backgroundColor: PRIMARY_COLOR }}>
                                <svg className="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 className="text-xl font-bold text-gray-900 mb-3">
                                Real-Time Tracking
                            </h3>
                            <p className="text-gray-600 leading-relaxed">
                                Pantau status pengiriman Anda secara real-time dengan sistem tracking modern.
                            </p>
                        </div>

                        {/* Service 6 */}
                        <div className="bg-gradient-to-br from-white to-gray-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border" style={{ borderColor: PRIMARY_LIGHT }}>
                            <div className="w-16 h-16 rounded-lg flex items-center justify-center mb-6" style={{ backgroundColor: PRIMARY_COLOR }}>
                                <svg className="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <h3 className="text-xl font-bold text-gray-900 mb-3">
                                Customer Support
                            </h3>
                            <p className="text-gray-600 leading-relaxed">
                                Tim customer service kami siap membantu Anda kapan saja untuk menjawab pertanyaan.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {/* Why Choose Us Section */}
            <section id="about" className="py-20" style={{ background: `linear-gradient(to bottom right, ${PRIMARY_LIGHTER}, white)` }}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center mb-16">
                        <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                            Mengapa Memilih Kami?
                        </h2>
                        <p className="text-lg text-gray-600 max-w-2xl mx-auto">
                            Keunggulan yang membuat kami menjadi pilihan terbaik untuk kebutuhan logistik Anda
                        </p>
                    </div>

                    <div className="grid md:grid-cols-2 gap-8">
                        {[
                            // { title: 'Berpengalaman', desc: 'Lebih dari 5 tahun melayani kebutuhan logistik material konstruksi di Jawa Timur.' },
                            // { title: 'Harga Kompetitif', desc: 'Tarif yang transparan dan kompetitif tanpa biaya tersembunyi.' },
                            { title: 'Armada Terawat', desc: 'Kendaraan yang selalu dalam kondisi prima dengan maintenance rutin.' },
                            { title: 'Layanan Profesional', desc: 'Tim yang terlatih dan profesional siap memberikan pelayanan terbaik.' }
                        ].map((item, idx) => (
                            <div key={idx} className="flex gap-4">
                                <div className="flex-shrink-0">
                                    <div className="w-12 h-12 rounded-lg flex items-center justify-center" style={{ backgroundColor: PRIMARY_COLOR }}>
                                        <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 className="text-lg font-bold text-gray-900 mb-2">{item.title}</h3>
                                    <p className="text-gray-600">{item.desc}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* CTA Section */}
            <section id="contact" className="py-20 text-white" style={{ background: `linear-gradient(to bottom right, ${PRIMARY_HOVER}, ${PRIMARY_COLOR})` }}>
                <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 className="text-3xl md:text-4xl font-bold mb-6">
                        Siap Menggunakan Layanan Kami?
                    </h2>
                    <p className="text-lg mb-8 opacity-90">
                        Hubungi kami sekarang untuk konsultasi gratis dan penawaran terbaik
                    </p>
                    <div className="flex flex-col sm:flex-row gap-4 justify-center">
                        <a
                            href="tel:085646361990"
                            className="inline-flex items-center justify-center px-8 py-4 bg-white font-semibold rounded-lg transition-colors duration-200"
                            style={{ color: BUTTON_COLOR }}
                            onMouseEnter={(e) => e.currentTarget.style.backgroundColor = '#f9fafb'}
                            onMouseLeave={(e) => e.currentTarget.style.backgroundColor = 'white'}
                        >
                            <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            Hubungi Kami
                        </a>
                        <Link
                            href="/tracking"
                            className="inline-flex items-center justify-center px-8 py-4 text-white font-semibold rounded-lg transition-all duration-200"
                            style={{ backgroundColor: BUTTON_COLOR }}
                            onMouseEnter={(e) => e.currentTarget.style.backgroundColor = BUTTON_HOVER}
                            onMouseLeave={(e) => e.currentTarget.style.backgroundColor = BUTTON_COLOR}
                        >
                            <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Lacak Pengiriman
                        </Link>
                    </div>
                </div>
            </section>
        </LandingLayout>
    );
}
