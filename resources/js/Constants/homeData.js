/**
 * COMPANY DATA FOR PUBLIC HOME PAGE
 * All content for the landing page is centralized here
 */

import { 
  Truck, 
  Route, 
  Package, 
  Warehouse,
  Shield,
  MapPin,
  Globe,
  Users
} from 'lucide-react';

export const COMPANY_INFO = {
  name: 'PT. Prima Anugerah Logistik',
  shortName: 'Prima Anugerah Logistik',
  taglineEn: 'Integrated Logistics Solutions for the Future of Your Business',
  taglineId: 'Solusi Logistik Terpadu untuk Masa Depan Bisnis Anda',
  foundedYear: 2025,
  location: 'Surabaya, Jawa Timur',
  director: 'Lucky Limarta',
  
  contact: {
    email: 'primaanugerahlogistik@gmail.com',
    phone1: {
      name: 'Lucky Limarta',
      number: '0856-4636-1990'
    },
    phone2: {
      name: 'Yuliani Limarta',
      number: '0822-2666-7250'
    },
    address: 'Jalan Raya Pakal Indah 16 Blok B-14, RT.001/RW.001, Kec. Pakal, Kel. Pakal, Surabaya, Jawa Timur'
  },

  stats: [
    {
      label: 'Wilayah Pengiriman',
      value: '12+',
      id: 'coverage'
    },
    {
      label: 'Berdiri',
      value: '2025',
      id: 'founded'
    },
    {
      label: 'Sertifikasi',
      value: 'ISO 9001:2015',
      id: 'certification'
    }
  ]
};

export const SERVICES = [
  {
    number: '01',
    icon: Truck,
    title: 'Trucking Service',
    description: 'Pengiriman barang via darat dengan berbagai jenis armada (Blind Van, CDE, CDD, Fuso, hingga Wingbox)'
  },
  {
    number: '02',
    icon: Route,
    title: 'Distribution Management',
    description: 'Layanan distribusi pintu ke pintu (door-to-door) untuk korporasi dan retail'
  },
  {
    number: '03',
    icon: Package,
    title: 'Customized Logistics',
    description: 'Solusi pengiriman barang khusus atau proyek skala besar (project cargo)'
  },
  {
    number: '04',
    icon: Warehouse,
    title: 'Warehousing',
    description: 'Penyediaan ruang gudang yang aman untuk penyimpanan sementara barang Anda'
  }
];

export const VISI = 'Menjadi mitra logistik strategis yang terdepan dan paling handal dalam mendukung percepatan pembangunan infrastruktur digital nasional melalui layanan distribusi material telekomunikasi yang presisi dan terintegrasi.';

export const MISSIONS = [
  {
    number: '01',
    title: 'Akurasi Distribusi Material',
    description: 'Menjamin ketepatan jumlah, jenis, dan waktu pengiriman material telekomunikasi guna mendukung kelancaran proyek instalasi dan pemeliharaan di seluruh wilayah operasional'
  },
  {
    number: '02',
    title: 'Efisiensi Rantai Pasok',
    description: 'Mengoptimalkan manajemen pergudangan dan transportasi yang efektif untuk menekan lead time pengadaan barang dari gudang pusat hingga ke titik lokasi'
  },
  {
    number: '03',
    title: 'Keamanan & Perlindungan Aset',
    description: 'Menerapkan standar penanganan barang yang ketat untuk menjaga kualitas perangkat telekomunikasi yang sensitif agar tetap dalam kondisi prima hingga tahap aktivasi'
  },
  {
    number: '04',
    title: 'Digitalisasi Logistik',
    description: 'Menyediakan sistem pelacakan barang yang transparan dan dapat diakses secara real-time guna mendukung sinkronisasi data dengan sistem manajemen proyek'
  }
];

export const ADVANTAGES = [
  {
    number: '1',
    icon: Shield,
    title: 'Keamanan Terjamin',
    description: 'Dilengkapi dengan asuransi pengiriman dan pemeliharaan armada secara rutin'
  },
  {
    number: '2',
    icon: MapPin,
    title: 'Tracking System',
    description: 'Pantau posisi barang Anda secara real-time melalui sistem kami'
  },
  {
    number: '3',
    icon: Globe,
    title: 'Jaringan Luas',
    description: 'Memiliki jangkauan pengiriman ke seluruh wilayah Jawa'
  },
  {
    number: '4',
    icon: Users,
    title: 'Tim Profesional',
    description: 'Driver dan staf operasional yang terlatih dan berpengalaman di bidangnya'
  }
];

export const NAV_ITEMS = [
  { label: 'Beranda', href: '#hero', id: 'hero' },
  { label: 'Layanan', href: '#layanan', id: 'layanan' },
  { label: 'Visi & Misi', href: '#visi-misi', id: 'visi-misi' },
  { label: 'Keunggulan', href: '#keunggulan', id: 'keunggulan' },
  { label: 'Kontak', href: '#kontak', id: 'kontak' }
];
