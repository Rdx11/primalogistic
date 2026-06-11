import LandingLayout from '@/Layouts/LandingLayout';
import { Package, MapPin, Clock, CheckCircle2, XCircle, AlertCircle, Truck as TruckIcon } from 'lucide-react';
import { formatDate } from '@/Utils/formatDate';
import PropTypes from 'prop-types';

const PublicTracking = ({ tracking, error, orderCode }) => {
    const getStatusIcon = (status) => {
        switch (status) {
            case 'delivered':
                return <CheckCircle2 className="text-green-500" />;
            case 'cancelled':
                return <XCircle className="text-red-500" />;
            case 'on_delivery':
                return <TruckIcon className="text-blue-500" />;
            default:
                return <Package className="text-slate-400" />;
        }
    };

    const getStatusColor = (status) => {
        switch (status) {
            case 'delivered':
                return 'text-green-600 bg-green-50';
            case 'cancelled':
                return 'text-red-600 bg-red-50';
            case 'on_delivery':
                return 'text-blue-600 bg-blue-50';
            case 'assigned':
                return 'text-purple-600 bg-purple-50';
            case 'confirmed':
                return 'text-sky-600 bg-sky-50';
            default:
                return 'text-amber-600 bg-amber-50';
        }
    };

    return (
        <LandingLayout>
            <div className="min-h-screen bg-slate-50 py-12">
                <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    {/* Header Card */}
                    <div className="bg-white rounded-xl shadow-sm border border-slate-200 p-8 mb-6">
                        <div className="flex items-center gap-4 mb-6">
                            <div className="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                                <Package size={28} className="text-blue-600" />
                            </div>
                            <div>
                                <h1 className="text-2xl font-bold text-slate-900">Tracking Pengiriman</h1>
                                <p className="text-slate-600">Lacak status pengiriman Anda secara real-time</p>
                            </div>
                        </div>

                        {tracking && (
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 bg-slate-50 rounded-lg">
                                <div>
                                    <div className="text-sm text-slate-600 mb-1">Order Code</div>
                                    <div className="text-lg font-mono font-semibold text-slate-900">
                                        {tracking.order_code}
                                    </div>
                                </div>
                                <div>
                                    <span className={`inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold ${getStatusColor(tracking.status)}`}>
                                        {getStatusIcon(tracking.status)}
                                        {tracking.status_label}
                                    </span>
                                </div>
                            </div>
                        )}
                    </div>

                    {/* Error State */}
                    {error && (
                        <div className="bg-red-50 border border-red-200 rounded-xl p-6 mb-6">
                            <div className="flex items-start gap-3">
                                <AlertCircle size={24} className="text-red-600 flex-shrink-0 mt-0.5" />
                                <div>
                                    <h3 className="text-lg font-semibold text-red-900 mb-2">Order Tidak Ditemukan</h3>
                                    <p className="text-red-700 mb-4">{error}</p>
                                    <a 
                                        href="/" 
                                        className="inline-flex items-center gap-2 text-red-600 hover:text-red-700 font-medium"
                                    >
                                        ← Kembali ke Beranda
                                    </a>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Tracking Timeline */}
                    {tracking && (
                        <div className="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
                            <h2 className="text-xl font-bold text-slate-900 mb-6">Timeline Pengiriman</h2>

                            {/* Date Info */}
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8 p-4 bg-slate-50 rounded-lg">
                                <div className="flex items-center gap-3">
                                    <Clock size={20} className="text-slate-400" />
                                    <div>
                                        <div className="text-xs text-slate-600">Dijadwalkan</div>
                                        <div className="text-sm font-semibold text-slate-900">
                                            {tracking.scheduled_at ? formatDate(tracking.scheduled_at) : '-'}
                                        </div>
                                    </div>
                                </div>
                                {tracking.delivered_at && (
                                    <div className="flex items-center gap-3">
                                        <CheckCircle2 size={20} className="text-green-500" />
                                        <div>
                                            <div className="text-xs text-slate-600">Diterima</div>
                                            <div className="text-sm font-semibold text-slate-900">
                                                {formatDate(tracking.delivered_at)}
                                            </div>
                                        </div>
                                    </div>
                                )}
                            </div>

                            {/* Timeline */}
                            <div className="relative">
                                {tracking.timeline && tracking.timeline.length > 0 ? (
                                    <div className="space-y-6">
                                        {tracking.timeline.map((item, index) => (
                                            <div key={index} className="relative pl-8">
                                                {/* Timeline Line */}
                                                {index < tracking.timeline.length - 1 && (
                                                    <div className="absolute left-2.5 top-8 bottom-0 w-0.5 bg-slate-200" />
                                                )}

                                                {/* Timeline Dot */}
                                                <div className={`absolute left-0 top-1 w-5 h-5 rounded-full border-2 flex items-center justify-center
                                                    ${item.status === 'delivered' ? 'bg-green-500 border-green-500' :
                                                      item.status === 'on_delivery' ? 'bg-blue-500 border-blue-500' :
                                                      item.status === 'cancelled' ? 'bg-red-500 border-red-500' :
                                                      'bg-white border-slate-300'
                                                    }`}
                                                >
                                                    {(item.status === 'delivered' || item.status === 'on_delivery') && (
                                                        <div className="w-2 h-2 bg-white rounded-full" />
                                                    )}
                                                </div>

                                                {/* Timeline Content */}
                                                <div className="pb-6">
                                                    <div className="flex items-start justify-between gap-4 mb-1">
                                                        <h3 className="text-base font-semibold text-slate-900">
                                                            {item.status_label}
                                                        </h3>
                                                        <span className="text-xs text-slate-500 flex-shrink-0">
                                                            {formatDate(item.created_at)}
                                                        </span>
                                                    </div>
                                                    {item.notes && (
                                                        <p className="text-sm text-slate-600 mt-1">{item.notes}</p>
                                                    )}
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                ) : (
                                    <div className="text-center py-8 text-slate-500">
                                        Belum ada riwayat tracking
                                    </div>
                                )}
                            </div>
                        </div>
                    )}

                    {/* Help Section */}
                    <div className="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-6">
                        <h3 className="text-lg font-semibold text-blue-900 mb-2">Butuh Bantuan?</h3>
                        <p className="text-blue-700 mb-4">
                            Jika ada pertanyaan tentang pengiriman Anda, silakan hubungi customer service kami.
                        </p>
                        <div className="flex flex-col sm:flex-row gap-3">
                            <a 
                                href="tel:+622112345678" 
                                className="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors"
                            >
                                <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                Hubungi Kami
                            </a>
                            <a 
                                href="/" 
                                className="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-blue-600 px-6 py-3 rounded-lg font-medium transition-colors border border-blue-200"
                            >
                                ← Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </LandingLayout>
    );
};

PublicTracking.propTypes = {
    tracking: PropTypes.shape({
        order_code: PropTypes.string,
        status: PropTypes.string,
        status_label: PropTypes.string,
        scheduled_at: PropTypes.string,
        delivered_at: PropTypes.string,
        timeline: PropTypes.arrayOf(
            PropTypes.shape({
                status: PropTypes.string,
                status_label: PropTypes.string,
                notes: PropTypes.string,
                created_at: PropTypes.string,
            })
        ),
    }),
    error: PropTypes.string,
    orderCode: PropTypes.string.isRequired,
};

PublicTracking.defaultProps = {
    tracking: null,
    error: null,
};

export default PublicTracking;
