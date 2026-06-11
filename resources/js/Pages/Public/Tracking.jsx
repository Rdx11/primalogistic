import { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import LandingLayout from '@/Layouts/LandingLayout';

// Primary color from logo
const PRIMARY_COLOR = '#04417E';
const PRIMARY_LIGHT = '#E8EDF5';
const PRIMARY_DARK = '#033361';

export default function Tracking() {
    const [orderCode, setOrderCode] = useState('');
    const [isLoading, setIsLoading] = useState(false);
    const [error, setError] = useState('');

    const handleSubmit = (e) => {
        e.preventDefault();
        
        if (!orderCode.trim()) {
            setError('Silakan masukkan kode order');
            return;
        }

        setError('');
        setIsLoading(true);
        router.visit(`/tracking/${orderCode.trim()}`, {
            onFinish: () => setIsLoading(false),
        });
    };

    const handleInputChange = (e) => {
        setOrderCode(e.target.value.toUpperCase());
        if (error) setError('');
    };

    return (
        <LandingLayout>
            <Head>
                <title>Lacak Pengiriman - Primalogi TMS</title>
                <meta name="description" content="Lacak status pengiriman order Anda secara real-time dengan memasukkan kode order." />
            </Head>

            {/* Main Section */}
            <div className="relative min-h-screen bg-white">
                {/* Decorative Elements */}
                <div className="absolute inset-0 overflow-hidden pointer-events-none">
                    <div className="absolute top-0 right-0 w-96 h-96 rounded-full opacity-5" style={{ background: `radial-gradient(circle, ${PRIMARY_COLOR} 0%, transparent 70%)` }}></div>
                    <div className="absolute bottom-0 left-0 w-96 h-96 rounded-full opacity-5" style={{ background: `radial-gradient(circle, ${PRIMARY_COLOR} 0%, transparent 70%)` }}></div>
                </div>

                {/* Content */}
                <div className="relative z-10 py-12 md:py-20">
                    <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                        {/* Header */}
                        <div className="text-center mb-8 md:mb-12">
                            <div className="inline-flex items-center justify-center mb-6">
                                <div className="relative">
                                    <div className="absolute inset-0 opacity-20 blur-xl rounded-full" style={{ backgroundColor: PRIMARY_COLOR }}></div>
                                    <div className="relative rounded-2xl p-4" style={{ backgroundColor: PRIMARY_LIGHT }}>
                                        <svg className="w-12 h-12" style={{ color: PRIMARY_COLOR }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.5} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.5} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <h1 className="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 tracking-tight" style={{ color: PRIMARY_COLOR }}>
                                Lacak Pengiriman Anda
                            </h1>
                            <p className="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto">
                                Pantau status pengiriman secara real-time kapan saja, dimana saja
                            </p>
                        </div>

                        {/* Main Tracking Card */}
                        <div className="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                            <div className="p-6 md:p-10">
                                <form onSubmit={handleSubmit} className="space-y-6">
                                    {/* Input Section */}
                                    <div>
                                        <label htmlFor="orderCode" className="block text-sm font-medium mb-3" style={{ color: PRIMARY_COLOR }}>
                                            Masukkan Kode Order
                                        </label>
                                        <div className="relative">
                                            <input
                                                id="orderCode"
                                                type="text"
                                                value={orderCode}
                                                onChange={handleInputChange}
                                                placeholder="PML-202606-ABC123"
                                                className={`w-full px-5 py-4 text-lg rounded-xl border-2 transition-all duration-200 focus:outline-none text-gray-900 placeholder:text-gray-400 ${
                                                    error 
                                                        ? 'border-red-300 bg-red-50 focus:border-red-500 focus:ring-4 focus:ring-red-100' 
                                                        : 'border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50'
                                                }`}
                                                disabled={isLoading}
                                                style={{
                                                    fontFamily: 'monospace',
                                                    letterSpacing: '0.5px'
                                                }}
                                            />
                                            {!error && !isLoading && orderCode && (
                                                <div className="absolute right-4 top-1/2 -translate-y-1/2">
                                                    <svg className="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </div>
                                            )}
                                        </div>
                                        
                                        {error ? (
                                            <div className="mt-3 flex items-start gap-2 text-red-600 text-sm bg-red-50 p-3 rounded-lg border border-red-100">
                                                <svg className="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clipRule="evenodd" />
                                                </svg>
                                                <span className="font-medium">{error}</span>
                                            </div>
                                        ) : (
                                            <p className="mt-3 text-sm text-gray-500 flex items-center gap-2">
                                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Format: PML-YYYYMM-XXXXXX
                                            </p>
                                        )}
                                    </div>

                                    {/* Submit Button */}
                                    <button
                                        type="submit"
                                        disabled={isLoading || !orderCode.trim()}
                                        className="w-full py-4 px-6 rounded-xl font-semibold text-white transition-all duration-200 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-3 group"
                                        style={{ 
                                            backgroundColor: PRIMARY_COLOR,
                                            transform: isLoading ? 'scale(0.98)' : 'scale(1)'
                                        }}
                                        onMouseEnter={(e) => !isLoading && (e.currentTarget.style.backgroundColor = PRIMARY_DARK)}
                                        onMouseLeave={(e) => (e.currentTarget.style.backgroundColor = PRIMARY_COLOR)}
                                    >
                                        {isLoading ? (
                                            <>
                                                <svg className="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                <span>Sedang mencari...</span>
                                            </>
                                        ) : (
                                            <>
                                                <span>Lacak Sekarang</span>
                                                <svg className="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                                </svg>
                                            </>
                                        )}
                                    </button>
                                </form>

                                {/* Divider */}
                                <div className="relative my-8">
                                    <div className="absolute inset-0 flex items-center">
                                        <div className="w-full border-t border-gray-200"></div>
                                    </div>
                                    <div className="relative flex justify-center text-sm">
                                        <span className="px-4 bg-white text-gray-500 font-medium">Cara Menggunakan</span>
                                    </div>
                                </div>

                                {/* Quick Steps */}
                                <div className="grid md:grid-cols-3 gap-6">
                                    <div className="flex flex-col items-center text-center p-4 rounded-xl hover:bg-gray-50 transition-colors">
                                        <div className="w-12 h-12 rounded-xl flex items-center justify-center mb-3" style={{ backgroundColor: PRIMARY_LIGHT }}>
                                            <svg className="w-6 h-6" style={{ color: PRIMARY_COLOR }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </div>
                                        <h4 className="font-semibold text-gray-900 mb-1">Masukkan Kode</h4>
                                        <p className="text-sm text-gray-600">Ketik kode order Anda di kolom input</p>
                                    </div>

                                    <div className="flex flex-col items-center text-center p-4 rounded-xl hover:bg-gray-50 transition-colors">
                                        <div className="w-12 h-12 rounded-xl flex items-center justify-center mb-3" style={{ backgroundColor: PRIMARY_LIGHT }}>
                                            <svg className="w-6 h-6" style={{ color: PRIMARY_COLOR }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <h4 className="font-semibold text-gray-900 mb-1">Klik Lacak</h4>
                                        <p className="text-sm text-gray-600">Tekan tombol untuk memulai pencarian</p>
                                    </div>

                                    <div className="flex flex-col items-center text-center p-4 rounded-xl hover:bg-gray-50 transition-colors">
                                        <div className="w-12 h-12 rounded-xl flex items-center justify-center mb-3" style={{ backgroundColor: PRIMARY_LIGHT }}>
                                            <svg className="w-6 h-6" style={{ color: PRIMARY_COLOR }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                            </svg>
                                        </div>
                                        <h4 className="font-semibold text-gray-900 mb-1">Lihat Status</h4>
                                        <p className="text-sm text-gray-600">Pantau detail pengiriman real-time</p>
                                    </div>
                                </div>
                            </div>

                            {/* Help Footer */}
                            <div className="px-6 md:px-10 py-6 border-t border-gray-100" style={{ backgroundColor: PRIMARY_LIGHT }}>
                                <div className="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                                    <div>
                                        <h4 className="font-semibold mb-1" style={{ color: PRIMARY_COLOR }}>
                                            Butuh Bantuan?
                                        </h4>
                                        <p className="text-sm text-gray-600">
                                            Tim kami siap membantu Anda
                                        </p>
                                    </div>
                                    <div className="flex flex-col sm:flex-row gap-3">
                                        <a href="tel:085646361990" className="inline-flex items-center gap-2 px-5 py-2.5 bg-white rounded-lg shadow-sm hover:shadow-md transition-all text-sm font-medium border border-gray-200" style={{ color: PRIMARY_COLOR }}>
                                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            Hubungi Kami
                                        </a>
                                        <a href="mailto:primaanugerahlogistik@gmail.com" className="inline-flex items-center gap-2 px-5 py-2.5 bg-white rounded-lg shadow-sm hover:shadow-md transition-all text-sm font-medium border border-gray-200" style={{ color: PRIMARY_COLOR }}>
                                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            Email Kami
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Trust Indicators */}
                        <div className="mt-8 text-center">
                            <p className="text-gray-500 text-sm mb-4">Dipercaya oleh lebih dari 50+ klien</p>
                            <div className="flex items-center justify-center gap-8 text-gray-600">
                                <div className="flex items-center gap-2">
                                    <svg className="w-5 h-5" style={{ color: PRIMARY_COLOR }} fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                    </svg>
                                    <span className="text-sm font-medium">Aman & Terpercaya</span>
                                </div>
                                <div className="flex items-center gap-2">
                                    <svg className="w-5 h-5" style={{ color: PRIMARY_COLOR }} fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clipRule="evenodd" />
                                    </svg>
                                    <span className="text-sm font-medium">Real-Time Update</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </LandingLayout>
    );
}
